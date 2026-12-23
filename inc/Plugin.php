<?php
/**
 * Plugin bootstrap.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp;

use Cwpp\Admin\AdminNotice;
use Cwpp\Admin\PluginLinks;
use Cwpp\Admin\SettingsPage;
use Cwpp\Rewrite\Attachments;
use Cwpp\Rewrite\OldUrls;
use Cwpp\Rewrite\PageStructure;
use Cwpp\Rewrite\PostsPage;
use Cwpp\Rewrite\RuleFlusher;
use Cwpp\Rewrite\TrailingSlash;
use Cwpp\Rewrite\UrlTest;

defined( 'ABSPATH' ) || exit;

/**
 * Builds the services and handles activation and deactivation.
 */
final class Plugin {

	/**
	 * Address of the documentation. The only place to change if it moves.
	 */
	private const DOCS_URL = 'https://github.com/iamsayan/change-wp-page-permalinks/blob/master/docs/';

	/**
	 * Register every service.
	 */
	public function register(): void {
		foreach ( $this->services() as $service ) {
			$service->register();
		}
	}

	/**
	 * The services, sharing one Settings object.
	 *
	 * @return Service[]
	 */
	private function services(): array {
		$settings = new Settings();
		$old_urls = new OldUrls( $settings );

		$services = [
			new PageStructure( $settings ),
			new TrailingSlash( $settings ),
			new PostsPage( $settings ),
			new Attachments( $settings ),
			$old_urls,
			new UrlTest(),
			new RuleFlusher(),
		];

		if ( is_admin() ) {
			$services[] = new SettingsPage( $settings, $old_urls );
			$services[] = new AdminNotice();
			$services[] = new PluginLinks();
		}

		return $services;
	}

	/**
	 * Rebuild the rewrite rules with the plugin's structure.
	 *
	 * @param bool $network_wide Whether the plugin is activated for the whole network.
	 */
	public static function activate( $network_wide = false ): void {
		self::reset_rules( (bool) $network_wide );
	}

	/**
	 * Rebuild the rewrite rules without the plugin's structure.
	 *
	 * @param bool $network_wide Whether the plugin is deactivated for the whole network.
	 */
	public static function deactivate( $network_wide = false ): void {
		self::reset_rules( (bool) $network_wide );
	}

	/**
	 * Drop the stored rules. WordPress builds them again on the next request,
	 * when the plugin is fully loaded (or gone), which flush_rewrite_rules()
	 * cannot do from this request.
	 *
	 * @param bool $network_wide Whether to do it on every site of the network.
	 */
	private static function reset_rules( bool $network_wide ): void {
		if ( ! $network_wide || ! is_multisite() ) {
			RuleFlusher::flush();
			return;
		}

		$site_ids = get_sites(
			[
				'fields' => 'ids',
				'number' => 0,
			]
		);

		foreach ( $site_ids as $site_id ) {
			switch_to_blog( $site_id );
			RuleFlusher::flush();
			restore_current_blog();
		}
	}

	/**
	 * Address of a docs page.
	 *
	 * @param string $page Path inside docs/, for example "help/faq.md".
	 */
	public static function docs_url( string $page = 'README.md' ): string {
		return self::DOCS_URL . $page;
	}
}
