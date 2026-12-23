<?php
/**
 * Media attachment pages.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;
use Cwpp\Settings;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Keeps the attachment pages of media files working with a custom structure.
 *
 * WordPress puts a file attached to the page /about.html at
 * /about.html/photo/, and a file attached to nothing at /photo/. Neither
 * matches a rewrite rule once the structure of pages has changed.
 */
final class Attachments implements Service {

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
		add_filter( 'attachment_link', [ $this, 'filter_link' ], 20, 2 );
		add_filter( 'request', [ $this, 'filter_request' ] );
	}

	/**
	 * Whether pages use a custom structure.
	 */
	private function is_active(): bool {
		global $wp_rewrite;

		return $wp_rewrite->using_permalinks() && '' !== $this->settings->page_structure();
	}

	/**
	 * Link a file attached to a page as if it was a child page:
	 * /about/photo.html.
	 *
	 * @param mixed      $link          Permalink.
	 * @param int|string $attachment_id Attachment ID.
	 * @return mixed
	 */
	public function filter_link( $link, $attachment_id = 0 ) {
		global $wp_rewrite;

		// Links with "?" are plain on purpose, an empty one is turned off.
		if ( ! is_string( $link ) || '' === $link || false !== strpos( $link, '?' ) || ! $this->is_active() ) {
			return $link;
		}

		$attachment = get_post( (int) $attachment_id );
		if ( ! $attachment instanceof WP_Post || ! $attachment->post_parent || 'page' !== get_post_type( $attachment->post_parent ) ) {
			return $link;
		}

		$path = str_replace( Settings::PAGE_TAG, (string) get_page_uri( $attachment ), $wp_rewrite->get_page_permastruct() );

		return home_url( user_trailingslashit( $path, 'page' ) );
	}

	/**
	 * Find the file of a /photo/ request that is attached to nothing.
	 *
	 * @param mixed $query_vars Query variables of the request.
	 * @return mixed
	 */
	public function filter_request( $query_vars ) {
		global $wp;

		if ( ! is_array( $query_vars ) || ! $this->is_active() ) {
			return $query_vars;
		}

		// Only requests that WordPress reads as a post, category or page name,
		// or cannot read at all.
		$known = array_diff( array_keys( $query_vars ), [ 'name', 'category_name', 'pagename', 'page', 'error' ] );
		$slug  = (string) $wp->request;
		if ( $known || '' === $slug || false !== strpos( $slug, '/' ) ) {
			return $query_vars;
		}

		$attachment = get_page_by_path( $slug, OBJECT, 'attachment' );
		if ( ! $attachment instanceof WP_Post || $attachment->post_parent ) {
			return $query_vars;
		}

		// A page, post or category at this URL comes first.
		// get_page_by_path() can return an attachment for any post type.
		$page = empty( $query_vars['pagename'] ) ? null : get_page_by_path( $query_vars['pagename'] );
		if ( $page instanceof WP_Post && 'page' === $page->post_type ) {
			return $query_vars;
		}
		$post = empty( $query_vars['name'] ) ? null : get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post instanceof WP_Post && 'post' === $post->post_type ) {
			return $query_vars;
		}
		if ( ! empty( $query_vars['category_name'] ) && get_category_by_slug( $slug ) ) {
			return $query_vars;
		}

		return [ 'attachment_id' => $attachment->ID ];
	}
}
