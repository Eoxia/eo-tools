<?php
/**
 * Page models: ready-made pages (block patterns, block styles and block
 * templates) that are edited with the native WordPress editor.
 *
 * @package EoTools
 */

namespace EoTools\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Eotools_Page_Models {

	/**
	 * Pattern category of every EO Tools pattern.
	 */
	const PATTERN_CATEGORY = 'eo-tools';

	/**
	 * Slug of the "page without header and footer" template.
	 */
	const BLANK_TEMPLATE = 'eo-page-blank';

	/**
	 * Post meta storing the model a page was created from.
	 */
	const META_KEY = '_eo_tools_page_model';

	/**
	 * Admin-post action used to create a page from a model.
	 */
	const CREATE_ACTION = 'eo_tools_create_page_model';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_block_styles' ) );
		add_action( 'init', array( __CLASS__, 'register_patterns' ) );
		add_action( 'init', array( __CLASS__, 'register_templates' ) );
		add_action( 'admin_post_' . self::CREATE_ACTION, array( __CLASS__, 'handle_create' ) );
	}

	/**
	 * Page models offered in EO Tools.
	 *
	 * @return array<string, array{title: string, description: string, pattern: string, page_title: string}>
	 */
	public static function get_models() {
		return array(
			'linktree' => array(
				'title'       => __( 'Page de liens (Linktree)', 'eo-tools' ),
				'description' => __( 'Une page mobile qui rassemble vos liens utiles : à mettre dans la bio de vos réseaux sociaux, sur une carte de visite ou un QR code.', 'eo-tools' ),
				'pattern'     => 'eo-tools/linktree',
				'page_title'  => __( 'Liens', 'eo-tools' ),
			),
		);
	}

	/**
	 * Block style variations used by the patterns. Themes can restyle them
	 * through theme.json (styles.blocks.core/group.variations).
	 */
	public static function register_block_styles() {
		register_block_style(
			'core/group',
			array(
				'name'       => 'eo-linktree',
				'label'      => __( 'Page de liens', 'eo-tools' ),
				'style_data' => array(
					'spacing' => array(
						'padding' => array(
							'top'    => 'clamp(2rem, 8vw, 4rem)',
							'bottom' => 'clamp(2rem, 8vw, 4rem)',
							'left'   => '1.25rem',
							'right'  => '1.25rem',
						),
					),
				),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'       => 'eo-link-card',
				'label'      => __( 'Carte de lien', 'eo-tools' ),
				'style_data' => array(
					'border'  => array(
						'color'  => 'rgba(127, 127, 127, 0.3)',
						'radius' => '14px',
						'style'  => 'solid',
						'width'  => '1px',
					),
					'spacing' => array(
						'padding' => array(
							'top'    => '1rem',
							'bottom' => '1rem',
							'left'   => '1.25rem',
							'right'  => '1.25rem',
						),
					),
					// The first link of the card makes the whole card clickable.
					'css'     => 'position:relative;transition:border-color .2s ease;&:hover{border-color:currentColor}&:focus-within{border-color:currentColor}& a::after{content:"";position:absolute;inset:0;border-radius:inherit}',
				),
			)
		);
	}

	/**
	 * Patterns offered when a page is created (Pages > Add).
	 */
	public static function register_patterns() {
		register_block_pattern_category(
			self::PATTERN_CATEGORY,
			array(
				'label'       => __( 'EO Tools', 'eo-tools' ),
				'description' => __( 'Modèles de pages prêts à l\'emploi fournis par EO Tools.', 'eo-tools' ),
			)
		);

		register_block_pattern(
			'eo-tools/linktree',
			array(
				'title'       => __( 'Page de liens (Linktree)', 'eo-tools' ),
				'description' => __( 'Logo, accroche, réseaux sociaux, boutons d\'action, liens vers vos sites et coordonnées.', 'eo-tools' ),
				'categories'  => array( self::PATTERN_CATEGORY ),
				'keywords'    => array( 'linktree', 'liens', 'bio', 'qr code' ),
				'postTypes'   => array( 'page' ),
				'blockTypes'  => array( 'core/post-content' ),
				'filePath'    => EO_TOOLS_PATH . 'includes/patterns/linktree.php',
			)
		);
	}

	/**
	 * Templates the page editor offers in "Template". Block themes only: a
	 * classic theme has no site editor to edit them.
	 */
	public static function register_templates() {
		if ( ! function_exists( 'register_block_template' ) || ! wp_is_block_theme() ) {
			return;
		}

		register_block_template(
			'eo-tools//' . self::BLANK_TEMPLATE,
			array(
				'title'       => __( 'Page sans en-tête ni pied de page', 'eo-tools' ),
				'description' => __( 'Affiche uniquement le contenu de la page, sans l\'en-tête ni le pied de page du site. Idéal pour une page de liens.', 'eo-tools' ),
				'post_types'  => array( 'page' ),
				'content'     => self::get_blank_template_content(),
			)
		);
	}

	/**
	 * Content of the blank template: the page content only.
	 *
	 * @return string
	 */
	public static function get_blank_template_content() {
		return '<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->' . "\n"
			. '<main class="wp-block-group"><!-- wp:post-content {"layout":{"type":"constrained"}} /--></main>' . "\n"
			. '<!-- /wp:group -->';
	}

	/**
	 * URL of the admin action creating a page from a model.
	 *
	 * @param string $model     Model key.
	 * @param bool   $blank     Use the template without header and footer.
	 * @return string
	 */
	public static function get_create_url( $model, $blank = false ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action' => self::CREATE_ACTION,
					'model'  => $model,
					'blank'  => $blank ? '1' : '0',
				),
				admin_url( 'admin-post.php' )
			),
			self::CREATE_ACTION . '_' . $model
		);
	}

	/**
	 * Whether the blank template can be used on this site.
	 *
	 * @return bool
	 */
	public static function has_blank_template() {
		return function_exists( 'register_block_template' ) && wp_is_block_theme();
	}

	/**
	 * Pages created from a model.
	 *
	 * @param string $model Model key.
	 * @return \WP_Post[]
	 */
	public static function get_model_pages( $model ) {
		return get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 20,
				'meta_key'       => self::META_KEY,
				'meta_value'     => $model,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
	}

	/**
	 * Create a draft page from a model, then open it in the editor.
	 */
	public static function handle_create() {
		$model  = isset( $_GET['model'] ) ? sanitize_key( wp_unslash( $_GET['model'] ) ) : '';
		$models = self::get_models();

		if ( ! isset( $models[ $model ] ) ) {
			wp_die( esc_html__( 'Modèle de page inconnu.', 'eo-tools' ), '', array( 'response' => 400 ) );
		}

		check_admin_referer( self::CREATE_ACTION . '_' . $model );

		if ( ! current_user_can( 'publish_pages' ) ) {
			wp_die( esc_html__( 'Vous n\'avez pas la permission de faire cela.', 'eo-tools' ), '', array( 'response' => 403 ) );
		}

		$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( $models[ $model ]['pattern'] );
		if ( ! $pattern || empty( $pattern['content'] ) ) {
			wp_die( esc_html__( 'Le modèle de page est introuvable.', 'eo-tools' ) );
		}

		$postarr = array(
			'post_type'    => 'page',
			'post_status'  => 'draft',
			'post_title'   => $models[ $model ]['page_title'],
			'post_content' => $pattern['content'],
			'meta_input'   => array( self::META_KEY => $model ),
		);

		if ( ! empty( $_GET['blank'] ) && self::has_blank_template() ) {
			// Meta rather than page_template: wp_insert_post() only accepts the theme's own templates.
			$postarr['meta_input']['_wp_page_template'] = self::BLANK_TEMPLATE;
		}

		$page_id = wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $page_id ) ) {
			wp_die( esc_html( $page_id->get_error_message() ) );
		}

		wp_safe_redirect( get_edit_post_link( $page_id, 'raw' ) );
		exit;
	}
}
