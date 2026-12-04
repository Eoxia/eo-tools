<?php
/**
 * EO Tools landing pages for the AI: state of the "Pages d'atterrissage"
 * screen, modes on/off, look of the login screens, pages from a model.
 *
 * Same data and same code as the screen (Eotools_Landing_Templates,
 * Eotools_Login_Screen, Eotools_Page_Models). Page contents are edited with
 * the generic abilities: templates (get-template, propose-template-update)
 * and pages (get-post, update-draft, propose-update). Security settings and
 * custom CSS stay human-only.
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp;

use EoTools\Includes\Eotools_Landing_Templates;
use EoTools\Includes\Eotools_Login_Screen;
use EoTools\Includes\Eotools_Page_Models;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Landing pages helper of the MCP abilities.
 */
class Eotools_Mcp_Landing_Pages {

	/**
	 * Look settings the AI may change (custom CSS excluded: code is human-only).
	 */
	const LOOK_KEYS = array( 'accent', 'accent_text', 'background', 'card', 'text', 'radius' );

	/**
	 * Labels of the landing page types.
	 *
	 * @return string[]
	 */
	public static function get_labels() {
		return array(
			'coming_soon' => __( 'Mode Prochainement (le site est remplacé par une page d\'attente)', 'eo-tools' ),
			'maintenance' => __( 'Mode Maintenance (le site est remplacé par une page de maintenance, code 503)', 'eo-tools' ),
			'login'       => __( 'Page de connexion (wp-login.php habillée aux couleurs du site)', 'eo-tools' ),
			'register'    => __( 'Page d\'inscription (wp-login.php habillée aux couleurs du site)', 'eo-tools' ),
			'404'         => __( 'Page 404 d\'EO Tools (remplace celle du thème)', 'eo-tools' ),
		);
	}

	/**
	 * Everything the screen shows.
	 *
	 * @param bool $include_messages Include the welcome messages markup.
	 * @return array
	 */
	public static function get_state( $include_messages = true ) {
		$labels   = self::get_labels();
		$settings = get_option( Eotools_Landing_Templates::OPTION, array() );
		$settings = is_array( $settings ) ? $settings : array();
		$pages    = array();

		foreach ( array( 'coming_soon', 'maintenance', '404' ) as $type ) {
			$template = Eotools_Landing_Templates::get_template( $type );
			$pages[]  = array(
				'type'        => $type,
				'label'       => $labels[ $type ],
				'active'      => Eotools_Landing_Templates::is_active( $type ),
				'template'    => $template ? array(
					'id'         => $template->id,
					'customized' => 'custom' === $template->source,
				) : null,
				'preview_url' => add_query_arg( 'eo_preview_landing_page', $type, home_url( '/' ) ),
			);
		}

		$screens = array();
		foreach ( array( 'login', 'register' ) as $screen ) {
			$post               = Eotools_Login_Screen::get_message_post( $screen );
			$screens[ $screen ] = array(
				'type'        => $screen,
				'label'       => $labels[ $screen ],
				'active'      => Eotools_Landing_Templates::is_active( $screen ),
				'preview_url' => Eotools_Login_Screen::get_preview_url( $screen ),
				'message'     => array(
					'synced_pattern_id' => $post ? $post->ID : null,
					'content'           => $include_messages ? ( $post ? $post->post_content : Eotools_Login_Screen::get_default_message( $screen ) ) : null,
				),
				'security'    => self::security_summary( $settings, $screen ),
			);
		}
		$screens['register']['registration_open'] = (bool) get_option( 'users_can_register' );

		$look   = Eotools_Login_Screen::get_style();
		$models = array();
		foreach ( Eotools_Page_Models::get_models() as $key => $model ) {
			$models[] = array(
				'model'       => $key,
				'title'       => $model['title'],
				'description' => $model['description'],
				'pages'       => array_map(
					static function ( $page ) {
						return array(
							'id'                    => $page->ID,
							'title'                 => get_the_title( $page ),
							'status'                => $page->post_status,
							'url'                   => 'publish' === $page->post_status ? get_permalink( $page ) : get_preview_post_link( $page ),
							'without_header_footer' => Eotools_Page_Models::BLANK_TEMPLATE === get_page_template_slug( $page ),
						);
					},
					Eotools_Page_Models::get_model_pages( $key )
				),
			);
		}

		return array(
			'templates_editable' => Eotools_Landing_Templates::is_editable(),
			'pages'              => $pages,
			'login_screens'      => array_values( $screens ),
			'login_look'         => array_merge(
				array_intersect_key( $look, array_flip( self::LOOK_KEYS ) ),
				array(
					'theme_accent'   => Eotools_Login_Screen::get_theme_accent(),
					'has_custom_css' => '' !== $look['css'],
				)
			),
			'page_models'        => $models,
			'blank_template'     => Eotools_Page_Models::has_blank_template(),
		);
	}

	/**
	 * Security settings of a screen, as counts: the AI does not change them.
	 *
	 * @param array  $settings Landing pages settings.
	 * @param string $screen   'login' or 'register'.
	 * @return array
	 */
	private static function security_summary( $settings, $screen ) {
		$config  = isset( $settings[ $screen ] ) && is_array( $settings[ $screen ] ) ? $settings[ $screen ] : array();
		$rules   = isset( $config['email_rules'] ) ? array_filter( array_map( 'trim', explode( ',', (string) $config['email_rules'] ) ) ) : array();
		$summary = array(
			'email_filtering_active' => ! empty( $config['email_filtering_active'] ),
			'email_rules'            => count( $rules ),
			'ip_rules'               => isset( $config['ip_rules'] ) && is_array( $config['ip_rules'] ) ? count( $config['ip_rules'] ) : 0,
		);
		if ( 'register' === $screen ) {
			$summary['inherits_login_rules'] = ! isset( $config['inherit_login_rules'] ) || ! empty( $config['inherit_login_rules'] );
		}

		return $summary;
	}

	/**
	 * Turn modes on or off and change the look of the login screens. Checked
	 * first: when a value is refused, nothing changes.
	 *
	 * @param array $modes      Type => on/off.
	 * @param array $look       Look settings (LOOK_KEYS).
	 * @param bool  $reset_look Go back to the theme colors.
	 * @return array|\WP_Error Changes with the previous values.
	 */
	public static function update( $modes, $look, $reset_look ) {
		$modes = is_array( $modes ) ? $modes : array();
		$look  = is_array( $look ) ? $look : array();

		$unknown = array_diff( array_keys( $modes ), Eotools_Landing_Templates::get_modes() );
		if ( $unknown ) {
			/* translators: %s: list of names. */
			return new \WP_Error( 'eo_tools_unknown_mode', sprintf( __( 'Page inconnue : %s. Rien n\'a été modifié.', 'eo-tools' ), implode( ', ', $unknown ) ) );
		}
		if ( ! empty( $modes['coming_soon'] ) && ! empty( $modes['maintenance'] ) ) {
			return new \WP_Error( 'eo_tools_exclusive_modes', __( 'Les modes Prochainement et Maintenance ne peuvent pas être actifs ensemble. Rien n\'a été modifié.', 'eo-tools' ) );
		}
		foreach ( array( 'accent', 'accent_text', 'card', 'text' ) as $key ) {
			if ( isset( $look[ $key ] ) && '' !== $look[ $key ] && ! sanitize_hex_color( $look[ $key ] ) ) {
				/* translators: 1: setting name, 2: value. */
				return new \WP_Error( 'eo_tools_invalid_color', sprintf( __( 'Couleur invalide pour %1$s : %2$s (format attendu : #rrggbb). Rien n\'a été modifié.', 'eo-tools' ), $key, $look[ $key ] ) );
			}
		}

		$result = array(
			'changed'  => array(),
			'previous' => array(),
			'warnings' => array(),
		);

		foreach ( $modes as $type => $active ) {
			$type   = (string) $type;
			$before = Eotools_Landing_Templates::is_active( $type );
			if ( (bool) $active === $before ) {
				continue;
			}
			// Coming soon and Maintenance are exclusive: turning one on turns the other off.
			$other        = array(
				'coming_soon' => 'maintenance',
				'maintenance' => 'coming_soon',
			);
			$other_was_on = $active && isset( $other[ $type ] ) && Eotools_Landing_Templates::is_active( $other[ $type ] );

			$result['previous']['modes'][ $type ] = $before;
			Eotools_Landing_Templates::set_active( $type, (bool) $active );
			$result['changed']['modes'][ $type ] = (bool) $active;

			if ( $other_was_on ) {
				$result['previous']['modes'][ $other[ $type ] ] = true;
				$result['changed']['modes'][ $other[ $type ] ]  = false;
			}
		}
		if ( ! empty( $result['changed']['modes']['register'] ) && ! get_option( 'users_can_register' ) ) {
			$result['warnings'][] = __( 'Les inscriptions sont fermées sur ce site (Réglages > Général, « Tout le monde peut s\'enregistrer ») : la page d\'inscription n\'est pas accessible tant qu\'elles le restent.', 'eo-tools' );
		}

		$current = Eotools_Login_Screen::get_style();
		if ( $reset_look || $look ) {
			$new = $reset_look
				? array_merge( Eotools_Login_Screen::get_style_defaults(), array( 'css' => $current['css'] ) )
				: Eotools_Login_Screen::sanitize_style( array_merge( $current, array_intersect_key( $look, array_flip( self::LOOK_KEYS ) ) ) );

			$before = array_intersect_key( $current, array_flip( self::LOOK_KEYS ) );
			$after  = array_intersect_key( $new, array_flip( self::LOOK_KEYS ) );
			if ( $before !== $after ) {
				update_option( Eotools_Login_Screen::STYLE_OPTION, $new, false );
				$result['previous']['login_look'] = $before;
				$result['changed']['login_look']  = $after;
			}
		}

		if ( ! $result['changed'] ) {
			$result['warnings'][] = __( 'Aucun changement : les valeurs demandées sont déjà en place.', 'eo-tools' );
		}

		return $result;
	}

	/**
	 * Create a draft page from a model.
	 *
	 * @param string $model                 Model key.
	 * @param bool   $without_header_footer Use the template without header and footer.
	 * @param string $title                 Page title.
	 * @return array|\WP_Error
	 */
	public static function create_page( $model, $without_header_footer, $title ) {
		$page_id = Eotools_Page_Models::create_page( $model, $without_header_footer, sanitize_text_field( $title ) );
		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}

		$result = array(
			'id'                    => $page_id,
			'title'                 => get_the_title( $page_id ),
			'status'                => 'draft',
			'preview_url'           => get_preview_post_link( $page_id ),
			'edit_url'              => get_edit_post_link( $page_id, 'raw' ),
			'without_header_footer' => Eotools_Page_Models::BLANK_TEMPLATE === get_page_template_slug( $page_id ),
		);
		if ( $without_header_footer && ! $result['without_header_footer'] ) {
			$result['warning'] = __( 'Le thème n\'est pas un thème à blocs : la page garde l\'en-tête et le pied de page du site.', 'eo-tools' );
		}

		return $result;
	}
}
