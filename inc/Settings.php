<?php
/**
 * Plugin settings.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp;

defined( 'ABSPATH' ) || exit;

/**
 * Reads and cleans the settings option.
 *
 * The option name and the cwpp_* keys of 1.x never change, so sites keep their
 * settings after an update.
 */
final class Settings {

	public const OPTION = 'cwpp_cus_extension';

	public const STRUCTURE         = 'cwpp_custom_extension';
	public const PAGE_NO_SLASH     = 'cwpp_auto_escape_slash_page_cb';
	public const POSTS_NO_SLASH    = 'cwpp_auto_escape_slash_static_cb';
	public const POSTS_ADD_SLASH   = 'cwpp_auto_add_slash';
	public const POSTS_CUSTOM_SLUG = 'cwpp_add_rewrite_rule_cb';
	public const POSTS_SLUG        = 'cwpp_add_rewrite_rule';
	public const POSTS_REDIRECT    = 'cwpp_enable_auto_redirect';
	public const REDIRECT_OLD      = 'cwpp_redirect_old_urls';

	public const TOGGLES = [
		self::PAGE_NO_SLASH,
		self::POSTS_NO_SLASH,
		self::POSTS_ADD_SLASH,
		self::POSTS_CUSTOM_SLUG,
		self::POSTS_REDIRECT,
		self::REDIRECT_OLD,
	];

	/**
	 * Switches that are on until they are turned off. Turned off, they are
	 * saved as "0".
	 */
	private const ON_BY_DEFAULT = [ self::REDIRECT_OLD ];

	/**
	 * The tag WordPress replaces with the path of the page.
	 */
	public const PAGE_TAG = '%pagename%';

	/**
	 * Whether a checkbox setting is on.
	 *
	 * @param string $key One of the TOGGLES.
	 */
	public function is_on( string $key ): bool {
		$options = $this->all();

		if ( ! isset( $options[ $key ] ) ) {
			return in_array( $key, self::ON_BY_DEFAULT, true );
		}

		return ! empty( $options[ $key ] );
	}

	/**
	 * The custom page structure, for example "%pagename%.html" (no leading
	 * slash), or an empty string when pages use the WordPress default.
	 */
	public function page_structure(): string {
		$options   = $this->all();
		$structure = self::clean_structure( $options[ self::STRUCTURE ] ?? '' ) ?? '';

		/**
		 * Filters the page permalink structure.
		 *
		 * @since 2.0.0
		 * @param string $structure Structure with %pagename%, or an empty string for the default.
		 */
		$structure = apply_filters( 'cwpp/page_structure', $structure );

		return self::clean_structure( $structure ) ?? '';
	}

	/**
	 * The saved custom slug of the posts page.
	 */
	public function posts_slug(): string {
		$options = $this->all();

		return self::clean_slug( $options[ self::POSTS_SLUG ] ?? '' );
	}

	/**
	 * Clean a page structure.
	 *
	 * ".html" is accepted as a short form of "/%pagename%.html". Everything
	 * that is not safe in a URL and in a rewrite rule is removed.
	 *
	 * @param mixed $value Raw value.
	 * @return string|null Structure without a leading slash, an empty string for
	 *                     the WordPress default, null when it cannot be used.
	 */
	public static function clean_structure( $value ): ?string {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $value ) {
			return '';
		}

		if ( '.' === $value[0] && false === strpos( $value, '%' ) ) {
			$value = self::PAGE_TAG . $value;
		}

		$parts = explode( self::PAGE_TAG, $value );
		if ( 2 !== count( $parts ) ) {
			return null;
		}

		$before = self::clean_path( $parts[0] );
		$after  = self::clean_path( $parts[1] );

		// WordPress adds "index.php/" itself on servers without URL rewriting.
		$before = (string) preg_replace( '#^/*index\.php/#', '', $before );

		// No "//" and no "." or ".." folders.
		$structure = (string) preg_replace( '#(^|/)\.+(?=/)#', '$1', $before . self::PAGE_TAG . $after );
		$structure = trim( (string) preg_replace( '#/+#', '/', $structure ), '/' );

		return self::PAGE_TAG === $structure ? '' : $structure;
	}

	/**
	 * Clean the custom slug of the posts page. Extensions ("blog.html") and
	 * letters of any language are allowed, folders are not.
	 *
	 * @param mixed $value Raw value.
	 */
	public static function clean_slug( $value ): string {
		$value = is_string( $value ) ? $value : '';

		return trim( str_replace( '/', '', self::clean_path( $value ) ), '.-' );
	}

	/**
	 * Keep only letters, digits and - _ . ~ / in a part of a URL path.
	 *
	 * @param string $path Raw path.
	 */
	private static function clean_path( string $path ): string {
		$path = wp_check_invalid_utf8( rawurldecode( $path ) );
		$path = (string) preg_replace( '/\s+/u', '-', trim( wp_strip_all_tags( $path ) ) );

		return (string) preg_replace( '#[^\p{L}\p{M}\p{N}\-_.~/]+#u', '', $path );
	}

	/**
	 * Clean the submitted settings (Settings API sanitize callback).
	 *
	 * Keeps the previous structure when the new one cannot be used, and
	 * explains every problem with add_settings_error().
	 *
	 * @param mixed $input Submitted value.
	 * @return array<string, string>
	 */
	public function sanitize( $input ): array {
		$input  = is_array( $input ) ? $input : [];
		$output = [];

		$structure = self::clean_structure( $input[ self::STRUCTURE ] ?? '' );
		if ( null === $structure ) {
			$structure = self::clean_structure( $this->all()[ self::STRUCTURE ] ?? '' ) ?? '';
			$this->error(
				'structure',
				sprintf(
					/* translators: 1: the %pagename% tag, 2: example structure. */
					__( 'The page URL structure was not changed: it needs %1$s once, as in %2$s.', 'change-wp-page-permalinks' ),
					self::PAGE_TAG,
					'/' . self::PAGE_TAG . '.html'
				)
			);
		}
		$output[ self::STRUCTURE ] = '' === $structure ? '' : '/' . $structure;

		foreach ( self::TOGGLES as $key ) {
			if ( ! empty( $input[ $key ] ) ) {
				$output[ $key ] = '1';
			} elseif ( isset( $input[ $key ] ) && in_array( $key, self::ON_BY_DEFAULT, true ) ) {
				$output[ $key ] = '0';
			}
		}

		$output[ self::POSTS_SLUG ] = self::clean_slug( $input[ self::POSTS_SLUG ] ?? '' );
		if ( isset( $output[ self::POSTS_CUSTOM_SLUG ] ) && '' === $output[ self::POSTS_SLUG ] ) {
			unset( $output[ self::POSTS_CUSTOM_SLUG ] );
			$this->error( 'slug', __( 'The custom posts page URL was turned off: it needs a slug.', 'change-wp-page-permalinks' ) );
		}

		return $output;
	}

	/**
	 * Report a problem with the submitted settings.
	 *
	 * @param string $code    Error code.
	 * @param string $message Plain text message.
	 */
	private function error( string $code, string $message ): void {
		if ( function_exists( 'add_settings_error' ) ) {
			add_settings_error( self::OPTION, 'cwpp_' . $code, esc_html( $message ) );
		}
	}

	/**
	 * The saved option.
	 *
	 * @return array<string, mixed>
	 */
	private function all(): array {
		$options = get_option( self::OPTION );

		return is_array( $options ) ? $options : [];
	}
}
