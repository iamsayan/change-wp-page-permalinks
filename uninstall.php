<?php
/**
 * Deletes the plugin's options, on every site of a network.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

( static function (): void {
	$delete_options = static function (): void {
		$options = [
			'cwpp_cus_extension',
			'cwpp_old_structures',
			'cwpp_plugin_installed_time',
			'cwpp_plugin_dismiss_rating_notice',
			'cwpp_plugin_no_thanks_rating_notice',
			'cwpp_plugin_dismissed_time',
			'cwpp_plugin_installed_time_donate',
			'cwpp_plugin_dismiss_donate_notice',
			'cwpp_plugin_no_thanks_donate_notice',
			'cwpp_plugin_dismissed_time_donate',
		];

		foreach ( $options as $option ) {
			delete_option( $option );
		}
	};

	if ( ! is_multisite() ) {
		$delete_options();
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
		$delete_options();
		restore_current_blog();
	}
} )();
