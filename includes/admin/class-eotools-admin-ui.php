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
	 * Prints the header of a screen: top bar, then title and introduction.
	 *
	 * The tools of EO Tools are unrelated, so the top bar does not link them together:
	 * it only shows the tabs of the current screen when it has some (MCP).
	 *
	 * @param string $title   Title of the screen.
	 * @param string $intro   Short introduction.
	 * @param array  $tabs    Tabs of the screen: slug => array{label: string, count?: int}. Empty: no navigation.
	 * @param string $page    Page slug the tabs belong to.
	 * @param string $current Current tab.
	 */
	public static function header( $title, $intro = '', $tabs = array(), $page = '', $current = '' ) {
		include EO_TOOLS_PATH . 'includes/admin/views/partials/html-admin-header.php';
	}
}
