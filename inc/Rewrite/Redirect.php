<?php
/**
 * Permanent redirects.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

defined( 'ABSPATH' ) || exit;

/**
 * Sends a visitor to the new address of a page.
 */
final class Redirect {

	/**
	 * Redirect with status 301 and stop. Keeps campaign tags and other
	 * parameters of the visitor's link.
	 *
	 * @param string $target Address on this site.
	 * @return never
	 */
	public static function to( string $target ): void {
		$query = map_deep( wp_unslash( $_GET ), 'sanitize_text_field' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only copied to the new address.
		if ( $query ) {
			$target = add_query_arg( urlencode_deep( $query ), $target );
		}

		wp_safe_redirect( $target, 301, 'WP Page Permalink Extension' );
		exit;
	}
}
