<?php
/**
 * Native login and registration screens (wp-login.php), dressed with the
 * site's identity.
 *
 * The forms stay the WordPress ones, so captcha and security plugins keep
 * working. EO Tools adds the site logo, the theme's colors and fonts
 * (theme.json) and a welcome message edited as a synced pattern.
 *
 * @package EoTools
 */

namespace EoTools\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Native wp-login.php screens dressed by EO Tools: look, welcome message.
 */
class Eotools_Login_Screen {

	/**
	 * Option mapping a screen (login, register) to its synced pattern ID.
	 */
	const MESSAGES_OPTION = 'eo_tools_login_messages';

	/**
	 * Admin-post action opening (and creating if needed) a welcome message.
	 */
	const EDIT_ACTION = 'eo_tools_edit_login_message';

	/**
	 * Option holding the look of the login and registration screens.
	 */
	const STYLE_OPTION = 'eo_tools_login_style';

	/**
	 * Admin-post action saving that look.
	 */
	const STYLE_ACTION = 'eo_tools_save_login_style';

	/**
	 * Hook into WordPress.
	 */
	public static function init() {
		add_action( 'login_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
		add_action( 'login_head', array( __CLASS__, 'print_font_faces' ) );
		add_filter( 'login_headerurl', array( __CLASS__, 'header_url' ) );
		add_filter( 'login_headertext', array( __CLASS__, 'header_text' ) );
		add_filter( 'login_message', array( __CLASS__, 'welcome_message' ) );
		add_action( 'admin_post_' . self::EDIT_ACTION, array( __CLASS__, 'handle_edit_message' ) );
		add_filter( 'login_body_class', array( __CLASS__, 'body_class' ) );
		add_action( 'admin_post_' . self::STYLE_ACTION, array( __CLASS__, 'handle_save_style' ) );
	}

	/**
	 * Screen of the current wp-login.php request.
	 *
	 * @return string 'register' or 'login'.
	 */
	public static function current_screen() {
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only routing, as wp-login.php does.

		return 'register' === $action ? 'register' : 'login';
	}

	/**
	 * Whether EO Tools dresses the current wp-login.php screen: the matching
	 * landing page is active, or an administrator previews it.
	 *
	 * @return bool
	 */
	public static function is_dressed() {
		if ( isset( $_GET['eo_preview'] ) && current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- preview flag only.
			return true;
		}

		$settings = get_option( Eotools_Landing_Templates::OPTION, array() );

		return ! empty( $settings[ self::current_screen() ]['active'] );
	}

	/**
	 * Preview URL of a screen.
	 *
	 * @param string $screen 'login' or 'register'.
	 * @return string
	 */
	public static function get_preview_url( $screen ) {
		$url = 'register' === $screen ? wp_registration_url() : wp_login_url();

		return add_query_arg( 'eo_preview', '1', $url );
	}

	/**
	 * Logo links to the site instead of wordpress.org.
	 *
	 * @param string $url Header URL.
	 * @return string
	 */
	public static function header_url( $url ) {
		return self::is_dressed() ? home_url( '/' ) : $url;
	}

	/**
	 * Logo text is the site name instead of "Powered by WordPress".
	 *
	 * @param string $text Header text.
	 * @return string
	 */
	public static function header_text( $text ) {
		return self::is_dressed() ? get_bloginfo( 'name' ) : $text;
	}

	/**
	 * Fonts of the theme (theme.json font faces).
	 */
	public static function print_font_faces() {
		if ( self::is_dressed() && function_exists( 'wp_print_font_faces' ) ) {
			wp_print_font_faces();
		}
	}

	/**
	 * Read a resolved global style value.
	 *
	 * @param array $styles Global styles.
	 * @param array $path   Keys.
	 * @return string
	 */
	private static function style_value( $styles, $path ) {
		foreach ( $path as $key ) {
			if ( ! is_array( $styles ) || ! isset( $styles[ $key ] ) ) {
				return '';
			}
			$styles = $styles[ $key ];
		}

		return is_string( $styles ) ? $styles : '';
	}

	/**
	 * CSS declaration, or nothing when the value is empty or unsafe.
	 *
	 * @param string $property CSS property.
	 * @param string $value    CSS value.
	 * @return string
	 */
	private static function declaration( $property, $value ) {
		if ( '' === $value ) {
			return '';
		}
		$declaration = safecss_filter_attr( $property . ':' . $value );

		return $declaration ? $declaration . ';' : '';
	}

	/**
	 * Valid CSS color, or an empty string.
	 *
	 * @param string $value Color.
	 * @return string
	 */
	private static function color( $value ) {
		$value = trim( (string) $value );

		return preg_match( '/^(#[0-9a-f]{3,8}|(rgba?|hsla?)\([0-9.,%\s\/]+\))$/i', $value ) ? $value : '';
	}

	/**
	 * Text color readable on a hex background.
	 *
	 * @param string $color Background color.
	 * @return string
	 */
	private static function contrast_text( $color ) {
		if ( ! preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $color, $m ) ) {
			return '#fff';
		}
		$hex               = 3 === strlen( $m[1] ) ? preg_replace( '/(.)/', '$1$1', $m[1] ) : $m[1];
		list( $r, $g, $b ) = array_map( 'hexdec', str_split( $hex, 2 ) );

		return ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) > 165 ? '#1d2327' : '#fff';
	}

	/**
	 * Look of wp-login.php: a card on a background in the accent color,
	 * theme font and logo. Colors come from the "Apparence" panel, else from
	 * the theme (theme.json).
	 */
	public static function enqueue_styles() {
		if ( ! self::is_dressed() ) {
			return;
		}

		self::enqueue_message_block_styles();
		wp_enqueue_style( 'eo-tools-login-screen', EO_TOOLS_URL . 'assets/css/login-screen.css', array( 'login' ), EO_TOOLS_VERSION );

		$style  = self::get_style();
		$styles = function_exists( 'wp_get_global_styles' )
			? wp_get_global_styles( array(), array( 'transforms' => array( 'resolve-variables' ) ) )
			: array();

		$accent      = $style['accent'] ? $style['accent'] : self::get_theme_accent();
		$accent_text = $style['accent_text'];
		if ( '' === $accent_text && '' === $style['accent'] ) {
			$accent_text = self::color( self::style_value( $styles, array( 'elements', 'button', 'color', 'text' ) ) );
		}

		$vars = '--eo-login-card:' . $style['card'] . ';--eo-login-text:' . $style['text'] . ';--eo-login-card-radius:' . $style['radius'] . 'px;';
		if ( '' !== $accent ) {
			$vars .= '--eo-login-accent:' . $accent . ';--eo-login-accent-text:' . ( $accent_text ? $accent_text : self::contrast_text( $accent ) ) . ';';
		}
		$font = self::declaration( 'font-family', self::style_value( $styles, array( 'typography', 'fontFamily' ) ) );
		if ( $font ) {
			$vars .= '--eo-login-font:' . substr( $font, strlen( 'font-family:' ), -1 ) . ';';
		}
		$radius = self::declaration( 'border-radius', self::style_value( $styles, array( 'elements', 'button', 'border', 'radius' ) ) );
		if ( $radius ) {
			$vars .= '--eo-login-radius:' . substr( $radius, strlen( 'border-radius:' ), -1 ) . ';';
		}

		$css = 'body.login{' . $vars . '}';

		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$logo    = $logo_id ? wp_get_attachment_image_src( $logo_id, 'medium' ) : false;
		if ( $logo ) {
			$css .= '#login > h1 a{background-image:url(' . esc_url_raw( $logo[0] ) . ');background-size:contain;background-position:center;width:100%;max-width:260px;height:72px}';
		} else {
			// No logo: show the site name instead of the WordPress logo.
			$css .= '#login > h1 a{background:none;width:auto;height:auto;text-indent:0;font-size:24px;line-height:1.3;font-weight:700;color:var(--eo-login-accent)}';
		}

		if ( '' !== $style['css'] ) {
			$css .= "\n/* EO Tools: CSS personnalisé */\n" . $style['css'];
		}

		wp_add_inline_style( 'eo-tools-login-screen', $css );
	}

	/**
	 * Default look of the login and registration screens. An empty color
	 * means "from the theme" (accent) or "automatic" (button text).
	 *
	 * @return array{accent: string, accent_text: string, background: string, card: string, text: string, radius: int, css: string}
	 */
	public static function get_style_defaults() {
		return array(
			'accent'      => '',
			'accent_text' => '',
			'background'  => 'gradient',
			'card'        => '#ffffff',
			'text'        => '#1d2327',
			'radius'      => 24,
			'css'         => '',
		);
	}

	/**
	 * Saved look, merged with the defaults.
	 *
	 * @return array{accent: string, accent_text: string, background: string, card: string, text: string, radius: int, css: string}
	 */
	public static function get_style() {
		$saved = get_option( self::STYLE_OPTION, array() );

		return self::sanitize_style( is_array( $saved ) ? array_merge( self::get_style_defaults(), $saved ) : self::get_style_defaults() );
	}

	/**
	 * Sanitize the look settings.
	 *
	 * @param array $input Raw values.
	 * @return array
	 */
	public static function sanitize_style( $input ) {
		$defaults = self::get_style_defaults();
		$style    = array();

		foreach ( array( 'accent', 'accent_text', 'card', 'text' ) as $key ) {
			$value         = isset( $input[ $key ] ) ? sanitize_hex_color( trim( (string) $input[ $key ] ) ) : '';
			$style[ $key ] = $value ? $value : ( in_array( $key, array( 'card', 'text' ), true ) ? $defaults[ $key ] : '' );
		}

		$style['background'] = isset( $input['background'] ) && 'solid' === $input['background'] ? 'solid' : 'gradient';
		$style['radius']     = isset( $input['radius'] ) ? max( 0, min( 40, (int) $input['radius'] ) ) : $defaults['radius'];
		// Stylesheet text only: no markup can close the <style> element.
		$style['css'] = isset( $input['css'] ) ? trim( wp_strip_all_tags( str_replace( '<', '', (string) $input['css'] ) ) ) : '';

		return $style;
	}

	/**
	 * Accent color from the theme: theme.json button background, else the
	 * primary or accent palette color.
	 *
	 * @return string Empty when the theme gives none.
	 */
	public static function get_theme_accent() {
		$styles = function_exists( 'wp_get_global_styles' )
			? wp_get_global_styles( array(), array( 'transforms' => array( 'resolve-variables' ) ) )
			: array();

		$accent = self::color( self::style_value( $styles, array( 'elements', 'button', 'color', 'background' ) ) );
		if ( '' === $accent && function_exists( 'wp_get_global_settings' ) ) {
			$palette = wp_get_global_settings( array( 'color', 'palette' ) );
			foreach ( array( 'theme', 'custom' ) as $origin ) {
				foreach ( ( isset( $palette[ $origin ] ) && is_array( $palette[ $origin ] ) ) ? $palette[ $origin ] : array() as $entry ) {
					if ( isset( $entry['slug'], $entry['color'] ) && in_array( $entry['slug'], array( 'primary', 'accent-1', 'accent' ), true ) ) {
						$accent = self::color( $entry['color'] );
						break 2;
					}
				}
			}
		}

		return $accent;
	}

	/**
	 * Body class for a plain background.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		if ( self::is_dressed() && 'solid' === self::get_style()['background'] ) {
			$classes[] = 'eo-login-bg-solid';
		}

		return $classes;
	}

	/**
	 * Save the look from the "Apparence" panel (or reset it).
	 */
	public static function handle_save_style() {
		check_admin_referer( self::STYLE_ACTION );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Vous n\'avez pas la permission de faire cela.', 'eo-tools' ), '', array( 'response' => 403 ) );
		}

		if ( ! empty( $_POST['reset'] ) ) {
			delete_option( self::STYLE_OPTION );
		} else {
			$input = isset( $_POST['eo_login_style'] ) && is_array( $_POST['eo_login_style'] ) ? wp_unslash( $_POST['eo_login_style'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitize_style() below.
			// Custom CSS follows the core "Additional CSS" capability.
			if ( ! current_user_can( 'edit_css' ) ) {
				$input['css'] = self::get_style()['css'];
			}
			update_option( self::STYLE_OPTION, self::sanitize_style( $input ), false );
		}

		wp_safe_redirect( add_query_arg( 'eo_login_style', 'saved', admin_url( 'admin.php?page=eo-tools-landing-pages' ) ) . '#eo-lp-style-panel' );
		exit;
	}

	/**
	 * Synced pattern holding the welcome message of a screen.
	 *
	 * @param string $screen 'login' or 'register'.
	 * @return \WP_Post|null
	 */
	public static function get_message_post( $screen ) {
		$ids = get_option( self::MESSAGES_OPTION, array() );
		if ( empty( $ids[ $screen ] ) ) {
			return null;
		}
		$post = get_post( (int) $ids[ $screen ] );

		return ( $post && 'wp_block' === $post->post_type && 'trash' !== $post->post_status ) ? $post : null;
	}

	/**
	 * Default welcome message: the title and description typed in the
	 * former settings fields.
	 *
	 * @param string $screen 'login' or 'register'.
	 * @return string Block markup.
	 */
	public static function get_default_message( $screen ) {
		$texts = Eotools_Landing_Templates::get_texts( $screen );

		return '<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->' . "\n"
			. '<h2 class="wp-block-heading has-text-align-center">' . esc_html( $texts['title'] ) . '</h2>' . "\n"
			. '<!-- /wp:heading -->' . "\n\n"
			. Eotools_Landing_Templates::description_to_blocks( $texts['description'] );
	}

	/**
	 * Rendered welcome message of the current screen, cached: it is rendered
	 * before the <head> is printed so the styles of its blocks load there.
	 *
	 * @var string|null
	 */
	private static $message_html = null;

	/**
	 * Render the welcome message of the current screen.
	 *
	 * @return string Empty when there is none.
	 */
	private static function render_message() {
		if ( null !== self::$message_html ) {
			return self::$message_html;
		}

		self::$message_html = '';

		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only routing.
		if ( ! in_array( $action, array( 'login', 'register' ), true ) ) {
			return '';
		}

		$screen  = self::current_screen();
		$post    = self::get_message_post( $screen );
		$content = $post ? ( 'publish' === $post->post_status ? $post->post_content : '' ) : self::get_default_message( $screen );
		if ( '' !== trim( $content ) ) {
			self::$message_html = do_blocks( $content );
		}

		return self::$message_html;
	}

	/**
	 * Styles the blocks of the welcome message need, which wp-login.php does
	 * not load: block library CSS (each rendered block enqueues its own),
	 * theme.json presets (.has-white-color…) and layout, block supports.
	 */
	private static function enqueue_message_block_styles() {
		if ( '' === self::render_message() ) {
			return;
		}

		wp_enqueue_style( 'wp-block-library' );

		$css = '';
		if ( function_exists( 'wp_get_global_stylesheet' ) ) {
			$css .= wp_get_global_stylesheet( array( 'variables', 'presets', 'base-layout-styles' ) );
		}
		if ( function_exists( 'wp_style_engine_get_stylesheet_from_context' ) ) {
			$css .= wp_style_engine_get_stylesheet_from_context( 'block-supports', array( 'optimize' => true ) );
		}
		if ( '' !== $css ) {
			wp_register_style( 'eo-tools-login-blocks', false, array( 'wp-block-library' ), EO_TOOLS_VERSION );
			wp_add_inline_style( 'eo-tools-login-blocks', $css );
			wp_enqueue_style( 'eo-tools-login-blocks' );
		}
	}

	/**
	 * Welcome message above the native form.
	 *
	 * @param string $message Messages already set by WordPress or plugins.
	 * @return string
	 */
	public static function welcome_message( $message ) {
		if ( ! self::is_dressed() ) {
			return $message;
		}

		$html = self::render_message();

		return '' === $html ? $message : '<div class="eo-login-message">' . $html . '</div>' . $message;
	}

	/**
	 * Open the welcome message of a screen in the editor, creating its synced
	 * pattern from the default message the first time.
	 */
	public static function handle_edit_message() {
		$screen = isset( $_GET['screen'] ) && 'register' === $_GET['screen'] ? 'register' : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below.
		check_admin_referer( self::EDIT_ACTION . '_' . $screen );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Vous n\'avez pas la permission de faire cela.', 'eo-tools' ), '', array( 'response' => 403 ) );
		}

		$post = self::get_message_post( $screen );
		if ( ! $post ) {
			$title = 'register' === $screen
				? __( 'Message de la page d\'inscription (EO Tools)', 'eo-tools' )
				: __( 'Message de la page de connexion (EO Tools)', 'eo-tools' );

			$post_id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => 'wp_block',
						'post_status'  => 'publish',
						'post_title'   => $title,
						'post_content' => self::get_default_message( $screen ),
					)
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				wp_die( esc_html( $post_id->get_error_message() ) );
			}

			$ids            = get_option( self::MESSAGES_OPTION, array() );
			$ids[ $screen ] = $post_id;
			update_option( self::MESSAGES_OPTION, $ids, false );
			$post = get_post( $post_id );
		}

		wp_safe_redirect( admin_url( 'post.php?post=' . $post->ID . '&action=edit' ) );
		exit;
	}

	/**
	 * URL opening the welcome message editor.
	 *
	 * @param string $screen 'login' or 'register'.
	 * @return string
	 */
	public static function get_edit_message_url( $screen ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action' => self::EDIT_ACTION,
					'screen' => $screen,
				),
				admin_url( 'admin-post.php' )
			),
			self::EDIT_ACTION . '_' . $screen
		);
	}
}
