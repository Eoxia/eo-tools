<?php
/**
 * Ability: propose the alternative text, title and caption of media.
 *
 * The texts can be seen by visitors (featured images, new insertions), so they
 * wait in EO Tools > MCP > À valider and only a human applies them. The slug
 * stays "update-media": MCP clients keep the tool list they first received.
 * Only the media library changes: images already placed in a content keep the
 * text of their block (changed with eo-tools/propose-update).
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp\Abilities;

use EoTools\Includes\Mcp\Eotools_Mcp_Proposals;
use EoTools\Includes\Mcp\Eotools_Mcp_Seo_Changes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Eotools_Mcp_Ability_Update_Media extends Eotools_Mcp_Ability {

	const MAX_ITEMS = 50;

	public function get_slug() {
		return 'update-media';
	}

	public function get_label() {
		return __( 'Proposer les textes des médias', 'eo-tools' );
	}

	public function get_description() {
		return __( 'Propose le texte alternatif, le titre et la légende de médias de la médiathèque (50 au plus par appel). Les modifications attendent la validation de l\'utilisateur dans EO Tools > MCP > À valider : vous ne pouvez pas les appliquer. Proposer à nouveau pour le même média complète la proposition en attente. Trouvez les images sans texte alternatif avec eo-tools/list-seo-issues (type "media_without_alt") et regardez chaque image avant de la décrire : le texte alternatif décrit ce que montre l\'image, en une phrase courte, sans « image de » ni bourrage de mots-clés ; vide pour une image purement décorative. Le texte de la médiathèque sert pour les images mises en avant et les nouvelles insertions ; les images déjà placées dans un contenu gardent le texte de leur bloc (eo-tools/propose-update pour les corriger).', 'eo-tools' );
	}

	public function get_group() {
		return 'media';
	}

	public function get_risk() {
		return self::RISK_SENSITIVE;
	}

	public function get_input_schema() {
		return array(
			'type'                 => 'object',
			'properties'           => array(
				'items' => array(
					'type'        => 'array',
					'minItems'    => 1,
					'maxItems'    => self::MAX_ITEMS,
					'description' => __( 'Médias à modifier. Seuls les champs donnés sont proposés.', 'eo-tools' ),
					'items'       => array(
						'type'                 => 'object',
						'properties'           => array(
							'id'      => array(
								'type'        => 'integer',
								'minimum'     => 1,
								'description' => __( 'Identifiant du média.', 'eo-tools' ),
							),
							'alt'     => array(
								'type'        => 'string',
								'description' => __( 'Texte alternatif (images seulement).', 'eo-tools' ),
							),
							'title'   => array(
								'type'        => 'string',
								'description' => __( 'Titre du média dans la médiathèque.', 'eo-tools' ),
							),
							'caption' => array(
								'type'        => 'string',
								'description' => __( 'Légende.', 'eo-tools' ),
							),
						),
						'required'             => array( 'id' ),
						'additionalProperties' => false,
					),
				),
			),
			'required'             => array( 'items' ),
			'additionalProperties' => false,
		);
	}

	public function has_permission( $input ) {
		return current_user_can( 'upload_files' );
	}

	public function execute( $input ) {
		$proposed = array();
		$errors   = array();

		foreach ( array_slice( (array) $input['items'], 0, self::MAX_ITEMS ) as $item ) {
			$id    = isset( $item['id'] ) ? (int) $item['id'] : 0;
			$media = get_post( $id );

			if ( ! $media || 'attachment' !== $media->post_type ) {
				/* translators: %d: attachment ID. */
				$errors[] = sprintf( __( 'Média %d introuvable.', 'eo-tools' ), $id );
				continue;
			}
			if ( ! current_user_can( 'edit_post', $id ) ) {
				/* translators: %d: attachment ID. */
				$errors[] = sprintf( __( 'Média %d : vous n\'avez pas le droit de le modifier.', 'eo-tools' ), $id );
				continue;
			}

			// Checked now so that the AI hears about wrong values.
			$changes = array();
			if ( isset( $item['alt'] ) ) {
				if ( wp_attachment_is_image( $id ) ) {
					$changes['alt'] = sanitize_text_field( (string) $item['alt'] );
				} else {
					/* translators: %d: attachment ID. */
					$errors[] = sprintf( __( 'Média %d : ce n\'est pas une image, texte alternatif ignoré.', 'eo-tools' ), $id );
				}
			}
			if ( isset( $item['title'] ) && '' !== trim( (string) $item['title'] ) ) {
				$changes['title'] = sanitize_text_field( (string) $item['title'] );
			}
			if ( isset( $item['caption'] ) ) {
				$changes['caption'] = wp_kses_post( (string) $item['caption'] );
			}
			if ( ! $changes ) {
				continue;
			}

			// Completes the pending change of the same media.
			$key     = 'media:' . $id;
			$pending = Eotools_Mcp_Seo_Changes::find( Eotools_Mcp_Seo_Changes::KIND_MEDIA, $key );
			$data    = $pending ? $pending['data'] : array(
				'id'      => $id,
				'name'    => get_the_title( $media ),
				'changes' => array(),
				'before'  => Eotools_Mcp_Seo_Changes::media_snapshot( $id ),
			);
			$data['changes'] = array_merge( $data['changes'], $changes );

			$stored = Eotools_Mcp_Seo_Changes::add( Eotools_Mcp_Seo_Changes::KIND_MEDIA, $key, $data );
			if ( is_wp_error( $stored ) ) {
				$errors[] = $stored->get_error_message();
				break;
			}

			$proposed[] = array_merge( array( 'id' => $id ), $data['changes'] );
		}

		return array(
			'proposed'       => $proposed,
			'errors'         => $errors,
			'validation_url' => Eotools_Mcp_Proposals::admin_url(),
			'message'        => $proposed ? __( 'Textes proposés, rien n\'a encore changé sur le site. Donnez le lien de validation à l\'utilisateur : il les applique ou les rejette depuis EO Tools > MCP > À valider. Les images déjà placées dans un contenu gardent le texte alternatif de leur bloc.', 'eo-tools' ) : __( 'Aucune modification proposée.', 'eo-tools' ),
		);
	}
}
