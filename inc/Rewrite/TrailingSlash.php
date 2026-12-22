<?php
/**
 * Trailing slashes.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;
use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Adds or removes the slash at the end of page and posts page URLs.
 */
final class TrailingSlash implements Service {

	/**
	 * Settings.
	 *
	 * @var Settings
	 */
	private Settings $settings;

	/**
	 * Constructor.
	 *
	 * @param Settings $settings Settings.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_filter( 'user_trailingslashit', [ $this, 'filter' ], 66, 2 );
	}

	/**
	 * Filter user_trailingslashit(), which builds links and the addresses
	 * WordPress redirects to.
	 *
	 * @param mixed  $url  URL or path.
	 * @param string $type Kind of URL: "page", "home" (the posts page) or another.
	 * @return mixed
	 */
	public function filter( $url, $type = '' ) {
		global $wp_rewrite;

		if ( ! is_string( $url ) || ! $wp_rewrite->using_permalinks() ) {
			return $url;
		}

		$site_has_slash = (bool) $wp_rewrite->use_trailing_slashes;

		if ( 'home' === $type ) {
			if ( $site_has_slash && $this->settings->is_on( Settings::POSTS_NO_SLASH ) ) {
				return untrailingslashit( $url );
			}

			if ( ! $site_has_slash
				&& $this->settings->is_on( Settings::POSTS_ADD_SLASH )
				&& $this->settings->is_on( Settings::POSTS_CUSTOM_SLUG )
				&& '' !== $this->settings->posts_slug() ) {
				return trailingslashit( $url );
			}

			return $url;
		}

		if ( $site_has_slash
			&& $this->settings->is_on( Settings::PAGE_NO_SLASH )
			&& ( 'page' === $type || $this->is_page_attachment( $type ) ) ) {
			return untrailingslashit( $url );
		}

		return $url;
	}

	/**
	 * Whether the URL is the media file page being viewed, attached to a page.
	 * Those URLs follow the page structure, so they follow its slash too.
	 *
	 * @param string $type Kind of URL.
	 */
	private function is_page_attachment( $type ): bool {
		if ( 'single' !== $type || '' === $this->settings->page_structure() || ! did_action( 'wp' ) || ! is_attachment() ) {
			return false;
		}

		return 'page' === get_post_type( (int) wp_get_post_parent_id( get_queried_object_id() ) );
	}
}
