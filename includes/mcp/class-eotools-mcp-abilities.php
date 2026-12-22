<?php
/**
 * Registry of EO Tools abilities.
 *
 * Holds every ability shipped by EO Tools, stores which ones the administrator
 * enabled, and registers only the enabled ones with the Abilities API.
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp;

use EoTools\Includes\Mcp\Abilities\Eotools_Mcp_Ability;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Eotools_Mcp_Abilities {

	const CATEGORY     = 'eo-tools';
	const STATE_OPTION = 'eo_tools_mcp_abilities_state';

	/**
	 * @var Eotools_Mcp_Ability[]|null EO Tools abilities, keyed by ability name.
	 */
	private static $abilities = null;

	/**
	 * @var Abilities\Eotools_Mcp_Ability_Third_Party[]|null Abilities of other plugins, keyed by ability name.
	 */
	private static $third_party = null;

	public static function init() {
		add_action( 'wp_abilities_api_categories_init', array( __CLASS__, 'register_category' ) );
		add_action( 'wp_abilities_api_init', array( __CLASS__, 'register_abilities' ) );
		add_filter( 'eo_tools_mcp_tools', array( __CLASS__, 'add_tools' ) );
	}

	/**
	 * Admin groups, in display order.
	 *
	 * @return array Labels keyed by group slug.
	 */
	public static function get_groups() {
		$groups = array(
			'help'     => __( 'Aide', 'eo-tools' ),
			'content'  => __( 'Contenus', 'eo-tools' ),
			'site'     => __( 'Modèles du site', 'eo-tools' ),
			'styles'   => __( 'Styles et polices', 'eo-tools' ),
			'preview'  => __( 'Aperçu et vérification', 'eo-tools' ),
			'media'    => __( 'Médias', 'eo-tools' ),
			'blocks'   => __( 'Blocs', 'eo-tools' ),
			'plugins'  => __( 'Extensions', 'eo-tools' ),
			'updates'  => __( 'Mises à jour', 'eo-tools' ),
			'code'     => __( 'Code (snippets)', 'eo-tools' ),
			'seo'      => __( 'SEO', 'eo-tools' ),
			'settings' => __( 'Réglages WordPress', 'eo-tools' ),
			'users'    => __( 'Utilisateurs', 'eo-tools' ),
			'cookies'  => __( 'Cookies', 'eo-tools' ),
			'landing'  => __( 'Pages d\x27atterrissage', 'eo-tools' ),
		);

		/**
		 * Filters the admin groups of the EO Tools abilities, in display order.
		 *
		 * The abilities of other plugins have their own groups (see get_third_party_groups()).
		 *
		 * @param string[] $groups Labels keyed by group slug.
		 */
		return (array) apply_filters( 'eo_tools_mcp_ability_groups', $groups );
	}

	/**
	 * Admin groups of the abilities of other plugins: one per ability category.
	 *
	 * @return string[] Labels keyed by group slug ("ext:<category>").
	 */
	public static function get_third_party_groups() {
		$groups = array();
		foreach ( self::get_third_party() as $ability ) {
			$groups[ $ability->get_group() ] = $ability->get_group_label();
		}

		return $groups;
	}

	/**
	 * Risk levels, from the safest to the most sensitive.
	 *
	 * Every ability belongs to exactly one level, shown in the admin so that an
	 * administrator can turn a whole level off (e.g. everything sensitive).
	 *
	 * @return array[] Label and description keyed by level.
	 */
	public static function get_risk_levels() {
		return array(
			Eotools_Mcp_Ability::RISK_READ      => array(
				'label'       => __( 'Lecture', 'eo-tools' ),
				'description' => __( 'L\'IA consulte le site. Elle ne modifie rien.', 'eo-tools' ),
			),
			Eotools_Mcp_Ability::RISK_WRITE     => array(
				'label'       => __( 'Écriture', 'eo-tools' ),
				'description' => __( 'L\'IA crée ou modifie des brouillons et ajoute des médias. Rien ne change pour vos visiteurs.', 'eo-tools' ),
			),
			Eotools_Mcp_Ability::RISK_SENSITIVE => array(
				'label'       => __( 'Sensible', 'eo-tools' ),
				'description' => __( 'L\'IA touche au site en ligne : elle prépare des modifications que vous validez (contenus publiés, modèles, styles, code), installe des extensions (elle ne les active ou désactive qu\'avec votre autorisation temporaire), modifie les réglages WordPress (en gardant l\'ancienne valeur), et fait les mises à jour avec retour automatique en cas de problème.', 'eo-tools' ),
			),
		);
	}

	/**
	 * Short descriptions shown on the admin cards, keyed by ability name.
	 *
	 * @return string[]
	 */
	public static function get_summaries() {
		return array(
			'eo-tools/list-examples'           => __( 'Répond à « Que peux-tu faire pour moi ? » avec les exemples de l\'onglet « Que demander à l\'IA ? ».', 'eo-tools' ),
			'eo-tools/list-posts'              => __( 'Parcourt vos articles et pages pour trouver un contenu.', 'eo-tools' ),
			'eo-tools/get-post'                => __( 'Lit un article ou une page, avec ses blocs.', 'eo-tools' ),
			'eo-tools/create-draft-post'       => __( 'Rédige un nouvel article, enregistré en brouillon.', 'eo-tools' ),
			'eo-tools/create-draft-page'       => __( 'Crée une nouvelle page, enregistrée en brouillon.', 'eo-tools' ),
			'eo-tools/update-draft'            => __( 'Modifie un brouillon. Les contenus publiés ne sont jamais touchés.', 'eo-tools' ),
			'eo-tools/propose-update'          => __( 'Propose une modification d\'un contenu publié, que vous appliquez ou rejetez.', 'eo-tools' ),
			'eo-tools/list-templates'          => __( 'Liste les modèles du site : pages, en-tête, pied de page…', 'eo-tools' ),
			'eo-tools/get-template'            => __( 'Lit le contenu d\'un modèle ou d\'une partie de modèle.', 'eo-tools' ),
			'eo-tools/propose-template-update' => __( 'Propose une modification d\'un modèle (en-tête, pied de page…), que vous validez.', 'eo-tools' ),
			'eo-tools/get-styles'              => __( 'Lit les styles du site : couleurs, polices, tailles, espacements.', 'eo-tools' ),
			'eo-tools/propose-styles-update'   => __( 'Propose de nouveaux styles (palette, typo…), que vous prévisualisez et validez.', 'eo-tools' ),
			'eo-tools/search-fonts'            => __( 'Cherche une police dans Google Fonts.', 'eo-tools' ),
			'eo-tools/install-font'            => __( 'Installe une police Google Fonts, hébergée sur le site (RGPD).', 'eo-tools' ),
			'eo-tools/check-render'            => __( 'Vérifie le rendu d\'une page et signale les erreurs visibles.', 'eo-tools' ),
			'eo-tools/search-images'           => __( 'Cherche des photos libres et gratuites (Openverse, sinon Wikimedia Commons).', 'eo-tools' ),
			'eo-tools/import-image'            => __( 'Ajoute une image à la médiathèque (Openverse, adresse, SVG, image générée).', 'eo-tools' ),
			'eo-tools/update-media'            => __( 'Propose le texte alternatif, le titre et la légende des images de la médiathèque, que vous appliquez ou rejetez.', 'eo-tools' ),
			'eo-tools/list-blocks'             => __( 'Liste les blocs disponibles (WordPress et EO Blocks).', 'eo-tools' ),
			'eo-tools/get-block'               => __( 'Lit le mode d\'emploi d\'un bloc et ses réglages.', 'eo-tools' ),
			'eo-tools/list-plugins'            => __( 'Liste les extensions installées et leur état.', 'eo-tools' ),
			'eo-tools/search-plugins'          => __( 'Cherche des extensions gratuites sur wordpress.org.', 'eo-tools' ),
			'eo-tools/install-plugin'          => __( 'Installe une extension de wordpress.org, sans l\'activer : vous l\'activez vous-même.', 'eo-tools' ),
			'eo-tools/request-elevation'       => __( 'Demande le droit d\'activer ou de désactiver des extensions pour un temps limité. Rien ne se passe sans votre validation.', 'eo-tools' ),
			'eo-tools/activate-plugin'         => __( 'Active une extension, seulement pendant une autorisation que vous avez validée.', 'eo-tools' ),
			'eo-tools/deactivate-plugin'       => __( 'Désactive une extension, seulement pendant une autorisation que vous avez validée.', 'eo-tools' ),
			'eo-tools/get-plugin-settings'     => __( 'Lit les réglages d\'une extension prise en charge (Contact Form 7, Yoast SEO, SEOKEY, Wordfence, cookies d\'EO Tools…).', 'eo-tools' ),
			'eo-tools/update-plugin-settings'  => __( 'Modifie les réglages d\'une extension prise en charge. Les clés secrètes restent saisies par vous.', 'eo-tools' ),
			'eo-tools/check-updates'           => __( 'Liste les mises à jour disponibles (WordPress, extensions, thèmes).', 'eo-tools' ),
			'eo-tools/update-site'             => __( 'Met à jour le site, avec retour automatique à l\'ancienne version en cas de problème.', 'eo-tools' ),
			'eo-tools/list-snippets'           => __( 'Liste les snippets de code du site et leur état.', 'eo-tools' ),
			'eo-tools/get-snippet'             => __( 'Lit le code d\'un snippet.', 'eo-tools' ),
			'eo-tools/read-source'             => __( 'Lit le code du thème et des extensions, sans rien modifier.', 'eo-tools' ),
			'eo-tools/search-source'           => __( 'Cherche un texte dans le code du thème et des extensions.', 'eo-tools' ),
			'eo-tools/propose-snippet'         => __( 'Propose du code CSS, JS ou PHP en dernier recours, que vous activez vous-même.', 'eo-tools' ),
			'eo-tools/audit-site-seo'          => __( 'Fait le bilan SEO du site : réglages, indexation, contenus, erreurs 404.', 'eo-tools' ),
			'eo-tools/audit-post-seo'          => __( 'Fait l\'audit SEO détaillé d\'une page ou d\'un article : balises, titres, liens, requête cible.', 'eo-tools' ),
			'eo-tools/list-seo-issues'         => __( 'Liste les contenus touchés par un problème SEO (méta description absente, contenu orphelin…).', 'eo-tools' ),
			'eo-tools/propose-redirections'    => __( 'Propose des redirections 301 pour les adresses en erreur 404, que vous validez.', 'eo-tools' ),
			'eo-tools/propose-term-seo'        => __( 'Propose le SEO des catégories et étiquettes (titre, description, noindex, texte de présentation), que vous validez.', 'eo-tools' ),
			'eo-tools/get-settings'            => __( 'Lit les réglages WordPress : titre, langue, fuseau horaire, lecture, permaliens…', 'eo-tools' ),
			'eo-tools/update-settings'         => __( 'Modifie les réglages WordPress. Les adresses du site et les rôles d\'administration restent protégés.', 'eo-tools' ),
			'eo-tools/create-user'             => __( 'Demande la création d\'un compte (éditeur au maximum), créé seulement après votre validation.', 'eo-tools' ),
			'eo-tools/scan-cookies'            => __( 'Scanne les cookies du site avec le gestionnaire de cookies d\'EO Tools et les ajoute à la liste.', 'eo-tools' ),
			'eo-tools/update-cookies'          => __( 'Modifie la liste des cookies affichée aux visiteurs et enregistre sa validation dans le rapport de consentements.', 'eo-tools' ),
			'eo-tools/get-landing-pages'       => __( 'Lit les pages d\x27atterrissage : modes actifs, modèles à modifier, apparence de la connexion, pages Linktree.', 'eo-tools' ),
			'eo-tools/update-landing-pages'    => __( 'Active ou désactive Maintenance, Prochainement, 404, connexion et inscription, et règle les couleurs de la connexion (anciennes valeurs gardées).', 'eo-tools' ),
			'eo-tools/create-page-from-model'  => __( 'Crée un brouillon de page Linktree à compléter.', 'eo-tools' ),
		);
	}

	/**
	 * Abilities of a risk level.
	 *
	 * @param string $risk Risk level.
	 * @return Eotools_Mcp_Ability[]
	 */
	public static function get_by_risk( $risk ) {
		return array_filter(
			self::get_all(),
			function ( $ability ) use ( $risk ) {
				return $ability->get_risk() === $risk;
			}
		);
	}

	/**
	 * Every ability the administrator manages: EO Tools' own, then those of other plugins.
	 *
	 * @return Eotools_Mcp_Ability[] Keyed by ability name.
	 */
	public static function get_all() {
		return array_merge( self::get_own(), self::get_third_party() );
	}

	/**
	 * Abilities of other plugins relayed by EO Tools.
	 *
	 * A plugin registers its abilities itself with the Abilities API. EO Tools relays
	 * those that declare `meta.eo_tools`:
	 *
	 *     'meta' => array(
	 *         'mcp'      => array( 'public' => false ), // Served by EO Tools only.
	 *         'eo_tools' => array(
	 *             'risk'     => 'read', // read | write | sensitive (anything else counts as sensitive).
	 *             'summary'  => '…',    // One or two lines for the administrator.
	 *             'provider' => 'WPshop',
	 *         ),
	 *     ),
	 *
	 * They are shown in the Abilities tab (one group per ability category), follow
	 * the toggles and risk levels, and are served on the EO Tools MCP server when
	 * enabled. Abilities without `meta.eo_tools` are never relayed.
	 *
	 * Empty while the abilities are being registered (the other plugins may not have
	 * registered theirs yet): not cached then.
	 *
	 * @return Abilities\Eotools_Mcp_Ability_Third_Party[] Keyed by ability name.
	 */
	public static function get_third_party() {
		if ( null !== self::$third_party ) {
			return self::$third_party;
		}

		if ( ! function_exists( 'wp_get_abilities' ) || doing_action( 'wp_abilities_api_init' ) ) {
			return array();
		}

		self::$third_party = array();
		foreach ( wp_get_abilities() as $name => $ability ) {
			if ( $ability instanceof \WP_Ability && Abilities\Eotools_Mcp_Ability_Third_Party::is_relayed( $ability ) ) {
				self::$third_party[ $name ] = new Abilities\Eotools_Mcp_Ability_Third_Party( $ability );
			}
		}

		return self::$third_party;
	}

	/**
	 * Abilities shipped by EO Tools (and added with the `eo_tools_mcp_ability_classes` filter).
	 *
	 * @return Eotools_Mcp_Ability[] Keyed by ability name.
	 */
	public static function get_own() {
		if ( null !== self::$abilities ) {
			return self::$abilities;
		}

		$classes = array(
			Abilities\Eotools_Mcp_Ability_List_Examples::class,
			Abilities\Eotools_Mcp_Ability_List_Posts::class,
			Abilities\Eotools_Mcp_Ability_Get_Post::class,
			Abilities\Eotools_Mcp_Ability_Create_Draft_Post::class,
			Abilities\Eotools_Mcp_Ability_Create_Draft_Page::class,
			Abilities\Eotools_Mcp_Ability_Update_Draft::class,
			Abilities\Eotools_Mcp_Ability_Propose_Update::class,
			Abilities\Eotools_Mcp_Ability_List_Templates::class,
			Abilities\Eotools_Mcp_Ability_Get_Template::class,
			Abilities\Eotools_Mcp_Ability_Propose_Template_Update::class,
			Abilities\Eotools_Mcp_Ability_Get_Styles::class,
			Abilities\Eotools_Mcp_Ability_Propose_Styles_Update::class,
			Abilities\Eotools_Mcp_Ability_Search_Fonts::class,
			Abilities\Eotools_Mcp_Ability_Install_Font::class,
			Abilities\Eotools_Mcp_Ability_Check_Render::class,
			Abilities\Eotools_Mcp_Ability_Search_Images::class,
			Abilities\Eotools_Mcp_Ability_Import_Image::class,
			Abilities\Eotools_Mcp_Ability_Update_Media::class,
			Abilities\Eotools_Mcp_Ability_List_Blocks::class,
			Abilities\Eotools_Mcp_Ability_Get_Block::class,
			Abilities\Eotools_Mcp_Ability_List_Plugins::class,
			Abilities\Eotools_Mcp_Ability_Search_Plugins::class,
			Abilities\Eotools_Mcp_Ability_Install_Plugin::class,
			Abilities\Eotools_Mcp_Ability_Request_Elevation::class,
			Abilities\Eotools_Mcp_Ability_Activate_Plugin::class,
			Abilities\Eotools_Mcp_Ability_Deactivate_Plugin::class,
			Abilities\Eotools_Mcp_Ability_Get_Plugin_Settings::class,
			Abilities\Eotools_Mcp_Ability_Update_Plugin_Settings::class,
			Abilities\Eotools_Mcp_Ability_Check_Updates::class,
			Abilities\Eotools_Mcp_Ability_Update_Site::class,
			Abilities\Eotools_Mcp_Ability_List_Snippets::class,
			Abilities\Eotools_Mcp_Ability_Get_Snippet::class,
			Abilities\Eotools_Mcp_Ability_Read_Source::class,
			Abilities\Eotools_Mcp_Ability_Search_Source::class,
			Abilities\Eotools_Mcp_Ability_Propose_Snippet::class,
			Abilities\Eotools_Mcp_Ability_Audit_Site_Seo::class,
			Abilities\Eotools_Mcp_Ability_Audit_Post_Seo::class,
			Abilities\Eotools_Mcp_Ability_List_Seo_Issues::class,
			Abilities\Eotools_Mcp_Ability_Propose_Redirections::class,
			Abilities\Eotools_Mcp_Ability_Propose_Term_Seo::class,
			Abilities\Eotools_Mcp_Ability_Get_Settings::class,
			Abilities\Eotools_Mcp_Ability_Update_Settings::class,
			Abilities\Eotools_Mcp_Ability_Create_User::class,
			Abilities\Eotools_Mcp_Ability_Scan_Cookies::class,
			Abilities\Eotools_Mcp_Ability_Update_Cookies::class,
			Abilities\Eotools_Mcp_Ability_Get_Landing_Pages::class,
			Abilities\Eotools_Mcp_Ability_Update_Landing_Pages::class,
			Abilities\Eotools_Mcp_Ability_Create_Page_From_Model::class,
		);

		/**
		 * Filters the ability classes provided by EO Tools.
		 *
		 * @param string[] $classes Class names extending Eotools_Mcp_Ability.
		 */
		$classes = (array) apply_filters( 'eo_tools_mcp_ability_classes', $classes );

		self::$abilities = array();
		foreach ( $classes as $class ) {
			if ( is_string( $class ) && is_subclass_of( $class, Eotools_Mcp_Ability::class ) ) {
				$ability                                = new $class();
				self::$abilities[ $ability->get_name() ] = $ability;
			}
		}

		return self::$abilities;
	}

	/**
	 * @param string $name Ability name.
	 * @return Eotools_Mcp_Ability|null
	 */
	public static function get( $name ) {
		$abilities = self::get_all();

		return isset( $abilities[ $name ] ) ? $abilities[ $name ] : null;
	}

	public static function is_enabled( Eotools_Mcp_Ability $ability ) {
		$state = get_option( self::STATE_OPTION, array() );

		if ( is_array( $state ) && isset( $state[ $ability->get_name() ] ) ) {
			return (bool) $state[ $ability->get_name() ];
		}

		return $ability->is_enabled_by_default();
	}

	/**
	 * Enables or disables abilities.
	 *
	 * @param string[] $names   Ability names.
	 * @param bool     $enabled New state.
	 */
	public static function set_enabled( $names, $enabled ) {
		$state = get_option( self::STATE_OPTION, array() );
		$state = is_array( $state ) ? $state : array();

		foreach ( (array) $names as $name ) {
			if ( null !== self::get( $name ) ) {
				$state[ $name ] = (bool) $enabled;
			}
		}

		update_option( self::STATE_OPTION, $state, false );
	}

	/**
	 * @return Eotools_Mcp_Ability[]
	 */
	public static function get_enabled() {
		return array_filter( self::get_all(), array( __CLASS__, 'is_enabled' ) );
	}

	public static function register_category() {
		wp_register_ability_category(
			self::CATEGORY,
			array(
				'label'       => __( 'EO Tools', 'eo-tools' ),
				'description' => __( 'Abilities fournies par EO Tools pour gérer les contenus du site.', 'eo-tools' ),
			)
		);
	}

	/**
	 * Registers the enabled EO Tools abilities. Those of other plugins are registered by their plugin.
	 */
	public static function register_abilities() {
		foreach ( array_filter( self::get_own(), array( __CLASS__, 'is_enabled' ) ) as $ability ) {
			wp_register_ability( $ability->get_name(), $ability->get_registration_args( self::CATEGORY ) );
		}
	}

	/**
	 * Exposes the enabled abilities as tools on the EO Tools MCP server.
	 *
	 * @param string[] $tools Ability names.
	 * @return string[]
	 */
	public static function add_tools( $tools ) {
		foreach ( self::get_enabled() as $ability ) {
			if ( wp_has_ability( $ability->get_name() ) ) {
				$tools[] = $ability->get_name();
			}
		}

		return $tools;
	}
}
