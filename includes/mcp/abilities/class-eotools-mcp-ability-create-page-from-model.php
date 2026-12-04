<?php
/**
 * Ability: create a draft page from an EO Tools page model (Linktree).
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp\Abilities;

use EoTools\Includes\Eotools_Page_Models;
use EoTools\Includes\Mcp\Eotools_Mcp_Landing_Pages;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Draft page from a page model.
 */
class Eotools_Mcp_Ability_Create_Page_From_Model extends Eotools_Mcp_Ability {

	public function get_slug() {
		return 'create-page-from-model';
	}

	public function get_label() {
		return __( 'Créer une page depuis un modèle (Linktree)', 'eo-tools' );
	}

	public function get_description() {
		return __( 'Crée un brouillon de page depuis un modèle de page d\'EO Tools, comme le bouton « Créer une page » de l\'écran Pages d\'atterrissage. "linktree" = page de liens pour la bio des réseaux sociaux, une carte de visite ou un QR code : logo, accroche, réseaux sociaux, boutons, cartes de liens et coordonnées, avec des textes d\'exemple à remplacer. "without_header_footer": true (par défaut) affiche la page sans l\'en-tête ni le pied de page du site (thèmes à blocs). Remplissez ensuite la page avec eo-tools/get-post puis eo-tools/update-draft : gardez les blocs et leurs styles (cartes "is-style-eo-link-card"), remplacez les textes, liens, réseaux sociaux et coordonnées par les vraies informations, retirez ce qui ne sert pas. La page reste un brouillon : l\'utilisateur la publie.', 'eo-tools' );
	}

	public function get_group() {
		return 'landing';
	}

	public function get_risk() {
		return self::RISK_WRITE;
	}

	public function get_input_schema() {
		return array(
			'type'                 => 'object',
			'properties'           => array(
				'model'                 => array(
					'type'    => 'string',
					'enum'    => array_keys( Eotools_Page_Models::get_models() ),
					'default' => 'linktree',
				),
				'title'                 => array(
					'type'        => 'string',
					'description' => __( 'Titre de la page (son adresse en découle). Par défaut : « Liens ».', 'eo-tools' ),
				),
				'without_header_footer' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'additionalProperties' => false,
		);
	}

	public function has_permission( $input ) {
		return current_user_can( 'publish_pages' );
	}

	public function execute( $input ) {
		return Eotools_Mcp_Landing_Pages::create_page(
			isset( $input['model'] ) ? (string) $input['model'] : 'linktree',
			! isset( $input['without_header_footer'] ) || ! empty( $input['without_header_footer'] ),
			isset( $input['title'] ) ? (string) $input['title'] : ''
		);
	}
}
