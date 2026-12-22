<?php
/**
 * Rewrite rules refresh.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;
use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Rebuilds the rewrite rules when something they depend on changes.
 *
 * There is no public way to start this: versions before 2.0.0 had an AJAX
 * action that any logged-in user could call (CVE-2025-14172).
 */
final class RuleFlusher implements Service {

	/**
	 * Options the rules depend on: the plugin's own and the posts page.
	 */
	private const OPTIONS = [ Settings::OPTION, 'show_on_front', 'page_for_posts', 'page_on_front' ];

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		foreach ( self::OPTIONS as $option ) {
			add_action( 'add_option_' . $option, [ self::class, 'flush' ] );
			add_action( 'update_option_' . $option, [ self::class, 'flush' ] );
			add_action( 'delete_option_' . $option, [ self::class, 'flush' ] );
		}
	}

	/**
	 * Drop the stored rules. WordPress builds them again on the next request,
	 * with the new settings.
	 */
	public static function flush(): void {
		delete_option( 'rewrite_rules' );
	}
}
