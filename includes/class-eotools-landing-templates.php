<?php
/**
 * Landing pages shown instead of the site (Coming soon, Maintenance, 404):
 * block templates registered by EO Tools and edited in the site editor.
 *
 * EO Tools only decides when to show them (toggles, 503, administrator
 * bypass, preview); their content belongs to WordPress' templates.
 *
 * @package EoTools
 */

namespace EoTools\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Coming soon, Maintenance and 404 pages as block templates.
 */
class Eotools_Landing_Templates {

	/**
	 * Option holding the landing pages settings.
	 */
	const OPTION = 'eo_tools_landing_pages_settings';

	/**
	 * Hook into WordPress.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_templates' ) );
	}

	/**
	 * Landing page types rendered from a block template.
	 *
	 * @return array<string, array{slug: string, title: string, description: string}>
	 */
	public static function get_types() {
		return array(
			'coming_soon' => array(
				'slug'        => 'eo-coming-soon',
				'title'       => __( 'Bientôt disponible (EO Tools)', 'eo-tools' ),
				'description' => __( 'Affiché aux visiteurs à la place du site quand le mode « Prochainement » d\'EO Tools est actif.', 'eo-tools' ),
			),
			'maintenance' => array(
				'slug'        => 'eo-maintenance',
				'title'       => __( 'Maintenance (EO Tools)', 'eo-tools' ),
				'description' => __( 'Affiché aux visiteurs à la place du site quand le mode « Maintenance » d\'EO Tools est actif.', 'eo-tools' ),
			),
			'404'         => array(
				'slug'        => 'eo-404',
				'title'       => __( 'Page 404 (EO Tools)', 'eo-tools' ),
				'description' => __( 'Affiché quand une page est introuvable et que la page 404 d\'EO Tools est active.', 'eo-tools' ),
			),
		);
	}

	/**
	 * Landing page types that can be turned on or off.
	 *
	 * @return string[]
	 */
	public static function get_modes() {
		return array( 'coming_soon', 'maintenance', 'login', 'register', '404' );
	}

	/**
	 * Whether a landing page is on.
	 *
	 * @param string $type Landing page type.
	 * @return bool
	 */
	public static function is_active( $type ) {
		$settings = get_option( self::OPTION, array() );

		return ! empty( $settings[ $type ]['active'] );
	}

	/**
	 * Turn a landing page on or off. Coming soon and Maintenance replace the
	 * whole site, so turning one on turns the other off.
	 *
	 * @param string $type   Landing page type.
	 * @param bool   $active On or off.
	 * @return array Updated settings.
	 */
	public static function set_active( $type, $active ) {
		$settings = get_option( self::OPTION, array() );
		$settings = is_array( $settings ) ? $settings : array();

		if ( $active && 'coming_soon' === $type ) {
			$settings['maintenance']['active'] = false;
		} elseif ( $active && 'maintenance' === $type ) {
			$settings['coming_soon']['active'] = false;
		}
		$settings[ $type ]['active'] = (bool) $active;

		update_option( self::OPTION, $settings );

		return $settings;
	}

	/**
	 * Default texts. Titles and descriptions typed in the former settings
	 * fields are kept as the default content of the templates.
	 *
	 * @param string $type Landing page type.
	 * @return array{title: string, description: string}
	 */
	public static function get_texts( $type ) {
		$defaults = array(
			'coming_soon' => array(
				'title'       => __( 'Bientôt disponible', 'eo-tools' ),
				'description' => __( 'Notre nouveau site est en cours de création. Restez à l\'écoute !', 'eo-tools' ),
			),
			'maintenance' => array(
				'title'       => __( 'Site en maintenance', 'eo-tools' ),
				'description' => __( 'Nous effectuons actuellement des opérations de maintenance. Nous serons de retour très rapidement.', 'eo-tools' ),
			),
			'login'       => array(
				'title'       => __( 'Connexion', 'eo-tools' ),
				'description' => __( 'Veuillez vous connecter pour accéder au site.', 'eo-tools' ),
			),
			'register'    => array(
				'title'       => __( 'Inscription', 'eo-tools' ),
				'description' => __( 'Créez votre compte pour accéder à nos services.', 'eo-tools' ),
			),
			'404'         => array(
				'title'       => __( 'Page non trouvée', 'eo-tools' ),
				'description' => __( 'Désolé, la page que vous recherchez n\'existe pas ou a été déplacée.', 'eo-tools' ),
			),
		);

		$texts    = isset( $defaults[ $type ] ) ? $defaults[ $type ] : array(
			'title'       => '',
			'description' => '',
		);
		$settings = get_option( self::OPTION, array() );

		foreach ( array( 'title', 'description' ) as $key ) {
			if ( ! empty( $settings[ $type ][ $key ] ) && is_string( $settings[ $type ][ $key ] ) ) {
				$texts[ $key ] = $settings[ $type ][ $key ];
			}
		}

		return $texts;
	}

	/**
	 * Turn a former description (plain text with basic Markdown) into
	 * paragraph blocks.
	 *
	 * @param string $text Description.
	 * @param bool   $centered Center the paragraphs.
	 * @return string Block markup.
	 */
	public static function description_to_blocks( $text, $centered = true ) {
		$text   = str_replace( array( "\r\n", "\r" ), "\n", (string) $text );
		$blocks = array();

		foreach ( preg_split( '/\n\s*\n/', $text ) as $paragraph ) {
			$paragraph = trim( $paragraph );
			if ( '' === $paragraph ) {
				continue;
			}
			// Headings and list markers of the former Markdown-like syntax.
			$paragraph = preg_replace( '/^\s*(#{1,3}|[-*])\s+/m', '', $paragraph );
			$paragraph = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $paragraph );
			$paragraph = preg_replace( '/(?<![*\w])\*(?!\s)(.+?)\*/', '<em>$1</em>', $paragraph );
			$paragraph = wp_kses(
				$paragraph,
				array(
					'a'      => array( 'href' => true ),
					'strong' => array(),
					'em'     => array(),
					'br'     => array(),
				)
			);
			$paragraph = str_replace( "\n", '<br>', $paragraph );

			$blocks[] = $centered
				? '<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->' . "\n" . '<p class="has-text-align-center">' . $paragraph . '</p>' . "\n" . '<!-- /wp:paragraph -->'
				: '<!-- wp:paragraph -->' . "\n" . '<p>' . $paragraph . '</p>' . "\n" . '<!-- /wp:paragraph -->';
		}

		return implode( "\n\n", $blocks );
	}

	/**
	 * Default content of a landing template.
	 *
	 * @param string $type Landing page type.
	 * @return string Block markup.
	 */
	public static function get_default_content( $type ) {
		$type  = (string) $type; // Array keys turn '404' into an integer.
		$texts = self::get_texts( $type );

		ob_start();
		include EO_TOOLS_PATH . 'includes/templates/landing-template-content.php';
		return trim( ob_get_clean() );
	}

	/**
	 * Register the templates. Block themes only: a classic theme has no
	 * site editor, render() then uses the default content.
	 */
	public static function register_templates() {
		if ( ! self::is_editable() ) {
			return;
		}

		foreach ( self::get_types() as $type => $data ) {
			register_block_template(
				'eo-tools//' . $data['slug'],
				array(
					'title'       => $data['title'],
					'description' => $data['description'],
					'content'     => self::get_default_content( $type ),
				)
			);
		}
	}

	/**
	 * Whether the templates can be edited in the site editor.
	 *
	 * @return bool
	 */
	public static function is_editable() {
		return function_exists( 'register_block_template' ) && wp_is_block_theme();
	}

	/**
	 * Template of a type: the version customized in the site editor if any,
	 * else the one registered by EO Tools.
	 *
	 * @param string $type Landing page type.
	 * @return \WP_Block_Template|null
	 */
	public static function get_template( $type ) {
		$types = self::get_types();
		if ( ! isset( $types[ $type ] ) || ! self::is_editable() ) {
			return null;
		}

		$templates = get_block_templates( array( 'slug__in' => array( $types[ $type ]['slug'] ) ) );

		return $templates ? reset( $templates ) : null;
	}

	/**
	 * Site editor URL of a type's template.
	 *
	 * @param string $type Landing page type.
	 * @return string Empty when the template cannot be edited.
	 */
	public static function get_edit_url( $type ) {
		$template = self::get_template( $type );
		if ( ! $template ) {
			return '';
		}

		return add_query_arg(
			array(
				'p'      => rawurlencode( '/wp_template/' . $template->id ),
				'canvas' => 'edit',
			),
			admin_url( 'site-editor.php' )
		);
	}

	/**
	 * Output a landing page as a full document, through WordPress' own block
	 * template canvas (wp_head, wp_footer, block styles).
	 *
	 * @param string $type Landing page type.
	 */
	public static function render( $type ) {
		global $_wp_current_template_content, $_wp_current_template_id;

		$template = self::get_template( $type );
		$types    = self::get_types();

		if ( $template ) {
			$_wp_current_template_id      = $template->id;
			$_wp_current_template_content = $template->content;
		} else {
			$_wp_current_template_id      = 'eo-tools//' . ( isset( $types[ $type ] ) ? $types[ $type ]['slug'] : $type );
			$_wp_current_template_content = self::get_default_content( $type );
		}

		if ( 'coming_soon' === $type || 'maintenance' === $type ) {
			$title = self::get_texts( $type )['title'];
			add_filter(
				'pre_get_document_title',
				static function () use ( $title ) {
					return $title . ' – ' . get_bloginfo( 'name' );
				},
				99 // After SEO plugins: the page replaces the whole site.
			);
			add_filter( 'wp_robots', 'wp_robots_no_robots' );
		}

		// Same head setup as locate_block_template(): viewport and title tags.
		add_action( 'wp_head', '_block_template_viewport_meta_tag', 0 );
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		add_action( 'wp_head', '_block_template_render_title_tag', 1 );

		nocache_headers();
		include ABSPATH . WPINC . '/template-canvas.php';
	}
}
