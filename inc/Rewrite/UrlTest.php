<?php
/**
 * URL test.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Tells the settings screen which page WordPress shows at a URL.
 *
 * The screen opens the site's own URLs in the browser with ?cwpp_test=…. The
 * answer has a header with the page ID, so the screen can tell a page from a
 * server that never asked WordPress. The ID is public information.
 */
final class UrlTest implements Service {

	public const PARAMETER = 'cwpp_test';
	public const HEADER    = 'X-Cwpp-Page';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'wp', [ $this, 'send_header' ] );
	}

	/**
	 * Send the ID of the page, or 0 when nothing was found.
	 */
	public function send_header(): void {
		if ( ! isset( $_GET[ self::PARAMETER ] ) || is_admin() || headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Changes nothing.
			return;
		}

		nocache_headers();
		header( self::HEADER . ': ' . ( is_404() ? 0 : get_queried_object_id() ) );
	}
}
