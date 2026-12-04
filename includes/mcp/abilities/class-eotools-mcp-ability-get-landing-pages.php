<?php
/**
 * Ability: read the "Pages d'atterrissage" screen of EO Tools.
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp\Abilities;

use EoTools\Includes\Mcp\Eotools_Mcp_Landing_Pages;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read-only state of the landing pages.
 */
class Eotools_Mcp_Ability_Get_Landing_Pages extends Eotools_Mcp_Ability {

	public function get_slug() {
		return 'get-landing-pages';
	}

	public function get_label() {
		return __( 'Lire les pages d\'atterrissage', 'eo-tools' );
	}

	public function get_description() {
		return __( 'Lit l\'écran « Pages d\'atterrissage » d\'EO Tools : modes Prochainement et Maintenance, page 404, pages de connexion et d\'inscription, modèles de pages (Linktree). Pour chaque page : active ou non, adresse d\'aperçu. Les pages Prochainement, Maintenance et 404 sont des modèles de blocs : leur "template.id" s\'utilise avec eo-tools/get-template et eo-tools/propose-template-update pour en modifier le contenu. Les pages de connexion et d\'inscription sont celles de WordPress (wp-login.php), habillées par EO Tools : message d\'accueil (composition synchronisée, en lecture seule ici), apparence ("login_look" : couleurs vides = couleur du thème "theme_accent"), et un résumé de la sécurité (nombres de règles) que seul un humain modifie. Les pages créées depuis un modèle sont des pages normales : eo-tools/get-post, eo-tools/update-draft (brouillon) ou eo-tools/propose-update (publiée).', 'eo-tools' );
	}

	public function get_group() {
		return 'landing';
	}

	public function get_risk() {
		return self::RISK_READ;
	}

	public function get_input_schema() {
		return array(
			'type'                 => 'object',
			'properties'           => array(
				'include_messages' => array(
					'type'        => 'boolean',
					'default'     => true,
					'description' => __( 'Inclure le contenu (blocs) des messages d\x27accueil des pages de connexion et d\x27inscription.', 'eo-tools' ),
				),
			),
			'additionalProperties' => false,
		);
	}

	public function has_permission( $input ) {
		return current_user_can( 'manage_options' );
	}

	public function execute( $input ) {
		return Eotools_Mcp_Landing_Pages::get_state( ! isset( $input['include_messages'] ) || ! empty( $input['include_messages'] ) );
	}
}
