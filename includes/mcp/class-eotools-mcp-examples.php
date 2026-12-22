<?php
/**
 * Examples of what to ask the AI, in plain words, grouped by need.
 *
 * Shown in EO Tools > MCP > "Que demander à l'IA ?" and given to the AI by
 * eo-tools/list-examples. An example is only listed
 * when the abilities it needs exist on this site and are enabled.
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Eotools_Mcp_Examples {

	/**
	 * What happens on the site when the example is used.
	 */
	const EFFECT_READ     = 'read';
	const EFFECT_DRAFT    = 'draft';
	const EFFECT_VALIDATE = 'validate';
	const EFFECT_DIRECT   = 'direct';

	/**
	 * Effects, from the safest to the one that acts at once.
	 *
	 * @return array[] Label and description keyed by effect.
	 */
	public static function get_effects() {
		return array(
			self::EFFECT_READ     => array(
				'label'       => __( 'Consulte seulement', 'eo-tools' ),
				'description' => __( 'L\'IA regarde et vous répond. Rien ne change.', 'eo-tools' ),
			),
			self::EFFECT_DRAFT    => array(
				'label'       => __( 'Crée un brouillon', 'eo-tools' ),
				'description' => __( 'Vos visiteurs ne voient rien tant que vous ne publiez pas.', 'eo-tools' ),
			),
			self::EFFECT_VALIDATE => array(
				'label'       => __( 'Vous validez avant', 'eo-tools' ),
				'description' => __( 'L\'IA prépare, vous acceptez ou refusez dans EO Tools.', 'eo-tools' ),
			),
			self::EFFECT_DIRECT   => array(
				'label'       => __( 'Agit directement', 'eo-tools' ),
				'description' => __( 'Le changement est fait tout de suite sur le site.', 'eo-tools' ),
			),
		);
	}

	/**
	 * Every example, available on this site or not.
	 *
	 * `needs` lists the abilities the example uses. An item that is an array is
	 * a choice: one of its abilities is enough. `class` (optional) is a PHP class that must exist.
	 *
	 * @return array[] Topics keyed by slug: label, icon (dashicon), examples (text, effect, needs).
	 */
	private static function get_all() {
		$topics = array(
			'write'    => array(
				'label'    => __( 'Écrire', 'eo-tools' ),
				'icon'     => 'edit',
				'examples' => array(
					array(
						'text'   => __( 'Rédige un article sur [votre sujet], avec un ton simple et chaleureux.', 'eo-tools' ),
						'effect' => self::EFFECT_DRAFT,
						'needs'  => array( 'eo-tools/create-draft-post' ),
					),
					array(
						'text'   => __( 'Crée une page pour présenter [votre service].', 'eo-tools' ),
						'effect' => self::EFFECT_DRAFT,
						'needs'  => array( 'eo-tools/create-draft-page' ),
					),
					array(
						'text'   => __( 'Relis la page [nom de la page] et corrige les fautes.', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/get-post', 'eo-tools/propose-update' ),
					),
					array(
						'text'   => __( 'Crée une page Linktree avec les liens de mes réseaux sociaux.', 'eo-tools' ),
						'effect' => self::EFFECT_DRAFT,
						'needs'  => array( 'eo-tools/create-page-from-model', 'eo-tools/update-draft' ),
					),
				),
			),
			'seo'      => array(
				'label'    => __( 'Être mieux trouvé sur Google', 'eo-tools' ),
				'icon'     => 'search',
				'examples' => array(
					array(
						'text'   => __( 'Fais le bilan SEO de mon site et dis-moi quoi corriger en premier.', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( array( 'eo-seo/audit-site', 'eo-tools/audit-site-seo' ) ),
					),
					array(
						'text'   => __( 'D\'après les chiffres de Google, quelles pages dois-je améliorer en priorité ?', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'eo-seo/list-opportunities' ),
					),
					array(
						'text'   => __( 'Propose un meilleur titre et une meilleure description Google pour la page [nom de la page].', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( array( 'eo-seo/propose-seo', 'eo-tools/propose-update' ) ),
					),
					array(
						'text'   => __( 'Trouve les liens cassés de mon site et propose des redirections.', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array(
							array( 'eo-seo/list-404', 'eo-tools/audit-site-seo' ),
							array( 'eo-seo/propose-redirections', 'eo-tools/propose-redirections' ),
						),
					),
				),
			),
			'design'   => array(
				'label'    => __( 'Changer le design', 'eo-tools' ),
				'icon'     => 'art',
				'examples' => array(
					array(
						'text'   => __( 'Propose des couleurs plus douces pour mon site.', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/get-styles', 'eo-tools/propose-styles-update' ),
					),
					array(
						'text'   => __( 'Trouve une police plus moderne pour mes titres et montre-moi le résultat.', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/search-fonts', 'eo-tools/install-font', 'eo-tools/propose-styles-update' ),
					),
					array(
						'text'   => __( 'Ajoute notre numéro de téléphone dans le pied de page : [numéro].', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/get-template', 'eo-tools/propose-template-update' ),
					),
					array(
						'text'   => __( 'Vérifie que la page [nom de la page] s\'affiche correctement.', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'eo-tools/check-render' ),
					),
				),
			),
			'images'   => array(
				'label'    => __( 'Gérer les images', 'eo-tools' ),
				'icon'     => 'format-image',
				'examples' => array(
					array(
						'text'   => __( 'Montre-moi des photos libres de droits sur le thème [votre thème].', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'eo-tools/search-images' ),
					),
					array(
						'text'   => __( 'Trouve une photo libre de droits pour illustrer la page [nom de la page].', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/search-images', 'eo-tools/import-image', 'eo-tools/propose-update' ),
					),
					array(
						'text'   => __( 'Décris les images qui n\'ont pas de texte alternatif, pour Google et les personnes malvoyantes.', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( array( 'eo-seo/list-issues', 'eo-tools/audit-site-seo' ), 'eo-tools/update-media' ),
					),
				),
			),
			'maintain' => array(
				'label'    => __( 'Entretenir le site', 'eo-tools' ),
				'icon'     => 'update',
				'examples' => array(
					array(
						'text'   => __( 'Y a-t-il des mises à jour à faire sur mon site ?', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'eo-tools/check-updates' ),
					),
					array(
						'text'   => __( 'Mets à jour les extensions de mon site.', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'eo-tools/check-updates', 'eo-tools/update-site' ),
					),
					array(
						'text'   => __( 'Quelle extension gratuite me conseilles-tu pour [votre besoin] ?', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'eo-tools/search-plugins' ),
					),
					array(
						'text'   => __( 'Affiche une page de maintenance pendant que je travaille sur le site.', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'eo-tools/update-landing-pages' ),
					),
				),
			),
			'settings' => array(
				'label'    => __( 'Régler le site', 'eo-tools' ),
				'icon'     => 'admin-settings',
				'examples' => array(
					array(
						'text'   => __( 'Cherche les cookies utilisés par mon site et mets la liste à jour.', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'eo-tools/scan-cookies' ),
					),
					array(
						'text'   => __( 'Change l\'adresse qui reçoit les messages du formulaire de contact : [adresse e-mail].', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'eo-tools/get-plugin-settings', 'eo-tools/update-plugin-settings' ),
						'class'  => 'WPCF7_ContactForm',
					),
					array(
						'text'   => __( 'Change le slogan du site : [votre slogan].', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'eo-tools/update-settings' ),
					),
					array(
						'text'   => __( 'Crée un compte éditeur pour [prénom, nom et adresse e-mail].', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'eo-tools/create-user' ),
					),
				),
			),
			'shop'     => array(
				'label'    => __( 'Gérer la boutique', 'eo-tools' ),
				'icon'     => 'cart',
				'examples' => array(
					array(
						'text'   => __( 'Quels produits ne sont pas à jour entre Dolibarr et la boutique ?', 'eo-tools' ),
						'effect' => self::EFFECT_READ,
						'needs'  => array( 'wpshop/list-sync-status' ),
					),
					array(
						'text'   => __( 'Mets la boutique à jour avec les produits modifiés dans Dolibarr.', 'eo-tools' ),
						'effect' => self::EFFECT_DIRECT,
						'needs'  => array( 'wpshop/list-sync-status', 'wpshop/sync' ),
					),
					array(
						'text'   => __( 'Prépare la fiche d\'un nouveau produit : [nom, prix et description].', 'eo-tools' ),
						'effect' => self::EFFECT_VALIDATE,
						'needs'  => array( 'wpshop/propose-products' ),
					),
				),
			),
		);

		/**
		 * Filters the examples of what to ask the AI, grouped by topic.
		 *
		 * @param array[] $topics Topics keyed by slug: label, icon (dashicon without prefix),
		 *                        examples (text, effect: read|draft|validate|direct, needs: ability names).
		 */
		return (array) apply_filters( 'eo_tools_mcp_examples', $topics );
	}

	/**
	 * Examples that work on this site. Topics left without example are removed.
	 *
	 * @param bool $for_user Also leave out what the current user may not do.
	 * @return array[] Same format as get_all().
	 */
	public static function get_available( $for_user = false ) {
		$enabled = Eotools_Mcp_Abilities::get_enabled();
		if ( $for_user ) {
			$enabled = array_filter(
				$enabled,
				function ( $ability ) {
					return $ability->has_permission( array() );
				}
			);
		}
		$effects = self::get_effects();
		$topics  = array();

		foreach ( self::get_all() as $slug => $topic ) {
			if ( empty( $topic['label'] ) || empty( $topic['examples'] ) || ! is_array( $topic['examples'] ) ) {
				continue;
			}

			$topic['icon']     = ! empty( $topic['icon'] ) ? $topic['icon'] : 'lightbulb';
			$topic['examples'] = array_filter(
				$topic['examples'],
				function ( $example ) use ( $enabled, $effects ) {
					return ! empty( $example['text'] )
						&& isset( $example['effect'], $effects[ $example['effect'] ] )
						&& ( empty( $example['class'] ) || class_exists( $example['class'] ) )
						&& self::has_abilities( isset( $example['needs'] ) ? (array) $example['needs'] : array(), $enabled );
				}
			);

			if ( $topic['examples'] ) {
				$topics[ $slug ] = $topic;
			}
		}

		return $topics;
	}

	/**
	 * @param array $needs   Ability names; an array item means "one of these".
	 * @param array $enabled Enabled abilities, keyed by name.
	 * @return bool
	 */
	private static function has_abilities( $needs, $enabled ) {
		foreach ( $needs as $need ) {
			if ( ! array_intersect_key( array_flip( (array) $need ), $enabled ) ) {
				return false;
			}
		}

		return true;
	}
}
