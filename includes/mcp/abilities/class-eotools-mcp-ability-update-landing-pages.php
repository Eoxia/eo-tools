<?php
/**
 * Ability: turn the EO Tools landing pages on or off and change the look of
 * the login screens, applied immediately (previous values returned).
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp\Abilities;

use EoTools\Includes\Mcp\Eotools_Mcp_Landing_Pages;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modes and login look of the landing pages.
 */
class Eotools_Mcp_Ability_Update_Landing_Pages extends Eotools_Mcp_Ability {

	public function get_slug() {
		return 'update-landing-pages';
	}

	public function get_label() {
		return __( 'Activer les pages d\'atterrissage et régler l\'apparence de la connexion', 'eo-tools' );
	}

	public function get_description() {
		return __( 'Active ou désactive les pages d\'atterrissage d\'EO Tools ("modes") et règle l\'apparence des pages de connexion et d\'inscription ("login_look"), appliqué immédiatement sur le site en ligne. Lisez d\'abord l\'état avec eo-tools/get-landing-pages. Présentez les changements à l\'utilisateur et obtenez son accord avant de les appliquer, surtout pour "coming_soon" et "maintenance" : ils remplacent tout le site pour les visiteurs (les administrateurs connectés voient toujours le site), et un seul des deux peut être actif. "register" n\'a d\'effet que si les inscriptions sont ouvertes (réglage users_can_register). Couleurs au format #rrggbb ; une chaîne vide reprend la couleur du thème ("accent") ou un texte automatique ("accent_text"). "reset_login_look": true revient aux couleurs du thème. Le CSS personnalisé et la sécurité (règles IP et e-mail) ne sont pas modifiables par l\'IA. Si une valeur est refusée, rien n\'est modifié. La réponse donne les anciennes valeurs ("previous"), pour pouvoir revenir en arrière.', 'eo-tools' );
	}

	public function get_group() {
		return 'landing';
	}

	public function get_risk() {
		return self::RISK_SENSITIVE;
	}

	public function get_input_schema() {
		$color = array(
			'type'    => 'string',
			'pattern' => '^(#[0-9a-fA-F]{6}|#[0-9a-fA-F]{3}|)$',
		);

		return array(
			'type'                 => 'object',
			'properties'           => array(
				'modes'            => array(
					'type'                 => 'object',
					'description'          => __( 'Pages à activer (true) ou désactiver (false). Ex. {"maintenance": true}.', 'eo-tools' ),
					'properties'           => array(
						'coming_soon' => array( 'type' => 'boolean' ),
						'maintenance' => array( 'type' => 'boolean' ),
						'login'       => array( 'type' => 'boolean' ),
						'register'    => array( 'type' => 'boolean' ),
						'404'         => array( 'type' => 'boolean' ),
					),
					'additionalProperties' => false,
				),
				'login_look'       => array(
					'type'                 => 'object',
					'description'          => __( 'Apparence des pages de connexion et d\'inscription. Seuls les champs indiqués changent.', 'eo-tools' ),
					'properties'           => array(
						'accent'      => array_merge( $color, array( 'description' => __( 'Couleur principale : fond de la page et bouton. Vide = couleur du thème.', 'eo-tools' ) ) ),
						'accent_text' => array_merge( $color, array( 'description' => __( 'Texte du bouton. Vide = blanc ou noir selon la couleur principale.', 'eo-tools' ) ) ),
						'background'  => array(
							'type' => 'string',
							'enum' => array( 'gradient', 'solid' ),
						),
						'card'        => array_merge( $color, array( 'description' => __( 'Fond de la carte du formulaire.', 'eo-tools' ) ) ),
						'text'        => array_merge( $color, array( 'description' => __( 'Texte de la carte.', 'eo-tools' ) ) ),
						'radius'      => array(
							'type'        => 'integer',
							'minimum'     => 0,
							'maximum'     => 40,
							'description' => __( 'Arrondi de la carte, en pixels.', 'eo-tools' ),
						),
					),
					'additionalProperties' => false,
				),
				'reset_login_look' => array(
					'type'        => 'boolean',
					'default'     => false,
					'description' => __( 'Revenir aux couleurs du thème (le CSS personnalisé est gardé).', 'eo-tools' ),
				),
			),
			'additionalProperties' => false,
		);
	}

	public function has_permission( $input ) {
		return current_user_can( 'manage_options' );
	}

	public function execute( $input ) {
		return Eotools_Mcp_Landing_Pages::update(
			isset( $input['modes'] ) ? (array) $input['modes'] : array(),
			isset( $input['login_look'] ) ? (array) $input['login_look'] : array(),
			! empty( $input['reset_login_look'] )
		);
	}
}
