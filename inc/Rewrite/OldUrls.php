<?php
/**
 * Redirects from old page URLs.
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
 * Remembers the structures pages had before, and sends their URLs to the
 * current ones. Only when WordPress finds nothing at the old URL, so content
 * that now lives there is never hidden.
 */
final class OldUrls implements Service {

	/**
	 * Option with the previous structures, the newest first.
	 */
	public const OPTION = 'cwpp_old_structures';

	/**
	 * How many structures to remember.
	 */
	private const LIMIT = 10;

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
		add_action( 'update_option_' . Settings::OPTION, [ $this, 'remember' ], 10, 2 );

		// Before redirect_canonical() (10), which only guesses.
		add_action( 'template_redirect', [ $this, 'redirect' ], 5 );
	}

	/**
	 * Remember the structure that was just replaced.
	 *
	 * @param mixed $old_value Previous settings.
	 * @param mixed $value     New settings.
	 */
	public function remember( $old_value, $value = null ): void {
		$old = $this->structure_of( $old_value );
		if ( '' === $old || $this->structure_of( $value ) === $old ) {
			return;
		}

		$structures = array_values( array_unique( array_merge( [ $old ], $this->saved() ) ) );
		update_option( self::OPTION, array_slice( $structures, 0, self::LIMIT ), false );
	}

	/**
	 * Previous structures, without the current one. The WordPress default is
	 * always the last, because every site had it once.
	 *
	 * @return string[]
	 */
	public function structures(): array {
		$current    = $this->settings->page_structure();
		$structures = array_merge( $this->saved(), [ Settings::PAGE_TAG ] );

		return array_values( array_diff( $structures, [ '' === $current ? Settings::PAGE_TAG : $current ] ) );
	}

	/**
	 * Redirect a "not found" request for an old page URL.
	 */
	public function redirect(): void {
		global $wp, $wp_rewrite;

		if ( ! is_404() || ! $wp_rewrite->using_permalinks() || ! $this->settings->is_on( Settings::REDIRECT_OLD ) ) {
			return;
		}

		$request = rawurldecode( (string) $wp->request );
		if ( '' === $request ) {
			return;
		}

		foreach ( $this->structures() as $structure ) {
			$target = $this->find( $request, $structure );
			if ( '' !== $target ) {
				Redirect::to( $target );
			}
		}
	}

	/**
	 * Current URL of the page that had this URL with an old structure.
	 *
	 * @param string $request   Requested path, decoded.
	 * @param string $structure Old structure.
	 * @return string URL, or an empty string.
	 */
	private function find( string $request, string $structure ): string {
		global $wp_rewrite;

		// Page 2 of the posts page, of a page split into parts, and of comments.
		$paged   = '(?:/((?:(?:' . preg_quote( $wp_rewrite->pagination_base, '#' ) . '/)|(?:' . preg_quote( $wp_rewrite->comments_pagination_base, '#' ) . '-))?[0-9]+))?';
		$pattern = '#^' . str_replace( preg_quote( Settings::PAGE_TAG, '#' ), '(.+?)', preg_quote( $structure, '#' ) ) . $paged . '$#u';
		if ( ! preg_match( $pattern, $request, $matches ) ) {
			return '';
		}

		// get_page_by_path() can return an attachment, and pages visitors may not see.
		$page = get_page_by_path( $matches[1] );
		if ( ! $page instanceof WP_Post || 'page' !== $page->post_type || 'publish' !== $page->post_status ) {
			return '';
		}

		$target = (string) get_permalink( $page );

		if ( ! empty( $matches[2] ) ) {
			// Only the posts page has "/page/2".
			$is_posts_part = 0 === strpos( $matches[2], $wp_rewrite->pagination_base . '/' );
			if ( ( PostsPage::id() === $page->ID ) !== $is_posts_part ) {
				return '';
			}
			$target = user_trailingslashit( trailingslashit( $target ) . $matches[2], $is_posts_part ? 'paged' : 'single_paged' );
		}

		// The page itself is not found: redirecting would never end.
		$current = untrailingslashit( rawurldecode( $target ) );
		if ( untrailingslashit( rawurldecode( home_url( $wp_rewrite->root . $request ) ) ) === $current ) {
			return '';
		}

		return $target;
	}

	/**
	 * The saved list, cleaned.
	 *
	 * @return string[]
	 */
	private function saved(): array {
		$structures = get_option( self::OPTION );
		if ( ! is_array( $structures ) ) {
			return [];
		}

		return array_values( array_filter( array_map( [ Settings::class, 'clean_structure' ], $structures ) ) );
	}

	/**
	 * The structure in a settings value.
	 *
	 * @param mixed $options Settings.
	 */
	private function structure_of( $options ): string {
		return Settings::clean_structure( is_array( $options ) ? ( $options[ Settings::STRUCTURE ] ?? '' ) : '' ) ?? '';
	}
}
