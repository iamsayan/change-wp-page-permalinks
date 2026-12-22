<?php
/**
 * Custom URL of the posts page.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;
use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Gives the static posts page (Settings → Reading) its own slug.
 */
final class PostsPage implements Service {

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
		add_action( 'init', [ $this, 'add_rules' ] );
		add_filter( 'page_link', [ $this, 'filter_link' ], 10, 3 );
		add_action( 'template_redirect', [ $this, 'redirect' ], 5 );
	}

	/**
	 * ID of the posts page, or 0 when the front page shows the latest posts.
	 */
	public static function id(): int {
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			return 0;
		}

		$id = (int) get_option( 'page_for_posts' );

		return (int) get_option( 'page_on_front' ) === $id ? 0 : $id;
	}

	/**
	 * The custom slug in use, or an empty string.
	 */
	private function slug(): string {
		global $wp_rewrite;

		if ( ! $wp_rewrite->using_permalinks() || ! $this->settings->is_on( Settings::POSTS_CUSTOM_SLUG ) || 0 === self::id() ) {
			return '';
		}

		return $this->settings->posts_slug();
	}

	/**
	 * Add the rewrite rules of the custom slug.
	 */
	public function add_rules(): void {
		global $wp_rewrite;

		$slug = $this->slug();
		if ( '' === $slug ) {
			return;
		}

		// WordPress looks for a rule that starts with "index.php/" as it is, so the
		// root is not escaped. It also adds the "^" itself.
		$base  = $wp_rewrite->root . preg_quote( $slug, '#' );
		$query = 'index.php?page_id=' . self::id();

		add_rewrite_rule( $base . '/?$', $query, 'top' );
		add_rewrite_rule( $base . '/' . $wp_rewrite->pagination_base . '/([0-9]+)/?$', $query . '&paged=$matches[1]', 'top' );
	}

	/**
	 * Filter the permalink of the posts page.
	 *
	 * WordPress treats it as "home" when it redirects, but as "page" when it
	 * builds the link. Use "home" for both, so they agree on the slash.
	 *
	 * @param mixed      $link    Permalink.
	 * @param int|string $post_id Page ID.
	 * @param bool       $sample  Whether it is the editor's sample permalink.
	 * @return mixed
	 */
	public function filter_link( $link, $post_id = 0, $sample = false ) {
		global $wp_rewrite;

		$posts_page = self::id();
		if ( ! is_string( $link ) || $sample || 0 === $posts_page || (int) $post_id !== $posts_page || ! $wp_rewrite->using_permalinks() ) {
			return $link;
		}

		$slug = $this->slug();
		if ( '' !== $slug ) {
			return home_url( user_trailingslashit( $wp_rewrite->root . rawurlencode( $slug ), 'home' ) );
		}

		// A plain "?page_id=" link, for example of a draft.
		if ( false !== strpos( $link, '?' ) ) {
			return $link;
		}

		return user_trailingslashit( untrailingslashit( $link ), 'home' );
	}

	/**
	 * Send visitors of the original posts page URL to the custom one.
	 */
	public function redirect(): void {
		global $wp, $wp_rewrite;

		$slug = $this->slug();
		if ( '' === $slug || ! $this->settings->is_on( Settings::POSTS_REDIRECT ) || ! is_home() || is_feed() || is_preview() ) {
			return;
		}

		$request  = rawurldecode( (string) $wp->request );
		$original = rawurldecode( str_replace( Settings::PAGE_TAG, (string) get_page_uri( self::id() ), $wp_rewrite->get_page_permastruct() ) );
		$original = (string) preg_replace( '#^' . preg_quote( $wp_rewrite->root, '#' ) . '#', '', $original );

		// Both URLs are the same: redirecting would never end.
		if ( $original === $slug ) {
			return;
		}

		$pattern = '#^' . preg_quote( $original, '#' ) . '(?:/' . preg_quote( $wp_rewrite->pagination_base, '#' ) . '/([0-9]+))?$#';
		if ( ! preg_match( $pattern, $request, $matches ) ) {
			return;
		}

		$target = (string) get_permalink( self::id() );
		if ( ! empty( $matches[1] ) ) {
			$target = user_trailingslashit( trailingslashit( $target ) . $wp_rewrite->pagination_base . '/' . $matches[1], 'paged' );
		}

		// Keep campaign tags and other parameters of the visitor's link.
		$query = map_deep( wp_unslash( $_GET ), 'sanitize_text_field' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only copied to the new address.
		if ( $query ) {
			$target = add_query_arg( urlencode_deep( $query ), $target );
		}

		wp_safe_redirect( $target, 301, 'WP Page Permalink Extension' );
		exit;
	}
}
