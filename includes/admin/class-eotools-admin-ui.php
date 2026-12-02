<?php
/**
 * Shared interface pieces of the EO Tools screens (same look as EO SEO).
 *
 * @package EoTools
 */

namespace EoTools\Includes\Admin;

use EoTools\Includes\Mcp\Eotools_Mcp_Ai_Drafts;
use EoTools\Includes\Mcp\Eotools_Mcp_Elevation;
use EoTools\Includes\Mcp\Eotools_Mcp_Proposal_Types;
use EoTools\Includes\Mcp\Eotools_Mcp_Proposals;
use EoTools\Includes\Mcp\Eotools_Mcp_Seo_Changes;
use EoTools\Includes\Mcp\Eotools_Mcp_Snippets;
use EoTools\Includes\Mcp\Eotools_Mcp_Styles;
use EoTools\Includes\Mcp\Eotools_Mcp_Templates;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Top bar with the navigation between the EO Tools screens, page head, counters.
 */
class Eotools_Admin_Ui {

	/**
	 * Screens styled with the shared interface (the cookies and 404 screens keep their own look).
	 */
	const SCREENS = array( 'eo-tools', 'eo-tools-landing-pages', Eotools_Mcp_Page::PAGE_SLUG );

	/**
	 * Counters of the MCP screen, computed once per request.
	 *
	 * @var array|null
	 */
	private static $mcp_counts = null;

	/**
	 * Whether an admin page hook belongs to a screen styled with the shared interface.
	 *
	 * @param string $hook Admin page hook.
	 * @return bool
	 */
	public static function is_ui_screen( $hook ) {
		foreach ( self::SCREENS as $slug ) {
			if ( 'toplevel_page_' . $slug === $hook || '_page_' . $slug === substr( $hook, - strlen( '_page_' . $slug ) ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Enqueues the shared stylesheet.
	 */
	public static function enqueue() {
		wp_enqueue_style( 'eo-tools-admin-ui', EO_TOOLS_URL . 'assets/css/admin-ui.css', array(), EO_TOOLS_VERSION );
	}

	/**
	 * What waits for a human in EO Tools > MCP.
	 *
	 * @return array{pending: int, snippets: int, elevations: int}
	 */
	public static function mcp_counts() {
		if ( null !== self::$mcp_counts ) {
			return self::$mcp_counts;
		}

		$templates = current_user_can( Eotools_Mcp_Templates::CAPABILITY ) ? Eotools_Mcp_Templates::get_all_pending() : array();
		$styles    = current_user_can( Eotools_Mcp_Styles::CAPABILITY ) ? Eotools_Mcp_Styles::get_pending() : null;

		self::$mcp_counts = array(
			'pending'    => count( Eotools_Mcp_Ai_Drafts::get_waiting() )
				+ count( Eotools_Mcp_Proposals::get_all_pending() )
				+ count( $templates )
				+ ( $styles ? 1 : 0 )
				+ count( Eotools_Mcp_Seo_Changes::get_all_for_user() )
				+ Eotools_Mcp_Proposal_Types::count_pending( Eotools_Mcp_Proposal_Types::get_all_pending() ),
			'snippets'   => Eotools_Mcp_Snippets::user_can() ? Eotools_Mcp_Snippets::count_waiting() : 0,
			'elevations' => Eotools_Mcp_Elevation::user_can() ? count( Eotools_Mcp_Elevation::get_by_status( Eotools_Mcp_Elevation::STATUS_PENDING ) ) : 0,
		);

		return self::$mcp_counts;
	}

	/**
	 * Screens of the navigation.
	 *
	 * @return array<string, array{label: string, count: int}> Keyed by page slug.
	 */
	public static function screens() {
		$counts = self::mcp_counts();

		return array(
			'eo-tools'                   => array(
				'label' => __( 'Tableau de bord', 'eo-tools' ),
				'count' => 0,
			),
			Eotools_Mcp_Page::PAGE_SLUG  => array(
				'label' => __( 'MCP', 'eo-tools' ),
				'count' => $counts['pending'] + $counts['snippets'] + $counts['elevations'],
			),
			'eo-tools-landing-pages'     => array(
				'label' => __( 'Pages d\'atterrissage', 'eo-tools' ),
				'count' => 0,
			),
			'eo-tools-404-errors'        => array(
				'label' => __( '404-Erreur', 'eo-tools' ),
				'count' => 0,
			),
			'eo-tools-cookies'           => array(
				'label' => __( 'Gestion des cookies', 'eo-tools' ),
				'count' => 0,
			),
		);
	}

	/**
	 * URL of an EO Tools screen.
	 *
	 * @param string $slug Page slug.
	 * @param array  $args Query arguments.
	 * @return string
	 */
	public static function page_url( $slug, $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => $slug ), $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Prints the header of a screen.
	 *
	 * @param string $current Current page slug.
	 * @param string $title   Title of the screen.
	 * @param string $intro   Short introduction.
	 */
	public static function header( $current, $title, $intro = '' ) {
		$screens = current_user_can( 'manage_options' ) ? self::screens() : array();
		include EO_TOOLS_PATH . 'includes/admin/views/partials/html-admin-header.php';
	}

	/**
	 * Prints a secondary navigation (tabs of a screen) as a segmented control.
	 *
	 * @param string $page    Page slug.
	 * @param array  $tabs    Tabs: slug => array{label: string, count?: int}.
	 * @param string $current Current tab.
	 * @param string $label   Accessible name of the navigation.
	 */
	public static function subnav( $page, $tabs, $current, $label ) {
		?>
		<nav class="eot-subnav" aria-label="<?php echo esc_attr( $label ); ?>">
			<?php foreach ( $tabs as $slug => $tab ) : ?>
				<a href="<?php echo esc_url( self::page_url( $page, array( 'tab' => $slug ) ) ); ?>" class="eot-subnav__link<?php echo $slug === $current ? ' is-current' : ''; ?>"<?php echo $slug === $current ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $tab['label'] ); ?>
					<?php if ( ! empty( $tab['count'] ) ) : ?>
						<span class="eot-count"><?php echo esc_html( number_format_i18n( $tab['count'] ) ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<?php
	}
}
