<?php
/**
 * Links on the Plugins screen.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Admin;

use Cwpp\Plugin;
use Cwpp\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Adds links to the plugin's row on the Plugins screen.
 */
final class PluginLinks implements Service {

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_filter( 'plugin_action_links_' . CWPP_BASENAME, [ $this, 'action_links' ] );
		add_filter( 'plugin_row_meta', [ $this, 'meta_links' ], 10, 2 );
	}

	/**
	 * Add the Settings link.
	 *
	 * @param mixed $links Links of the row.
	 * @return mixed
	 */
	public function action_links( $links ) {
		if ( ! is_array( $links ) || ! current_user_can( SettingsPage::CAPABILITY ) ) {
			return $links;
		}

		$settings = sprintf( '<a href="%s">%s</a>', esc_url( SettingsPage::url() ), esc_html__( 'Settings', 'change-wp-page-permalinks' ) );

		return array_merge( [ 'settings' => $settings ], $links );
	}

	/**
	 * Add the documentation, support and donate links.
	 *
	 * @param mixed  $links Links of the row.
	 * @param string $file  Plugin of the row.
	 * @return mixed
	 */
	public function meta_links( $links, $file = '' ) {
		if ( ! is_array( $links ) || CWPP_BASENAME !== $file ) {
			return $links;
		}

		$pages = [
			Plugin::docs_url()                => __( 'Documentation', 'change-wp-page-permalinks' ),
			'https://wordpress.org/support/plugin/change-wp-page-permalinks/' => __( 'Support', 'change-wp-page-permalinks' ),
			'https://www.paypal.me/iamsayan/' => __( 'Donate', 'change-wp-page-permalinks' ),
		];

		foreach ( $pages as $url => $label ) {
			$links[] = sprintf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_html( $label ) );
		}

		return $links;
	}
}
