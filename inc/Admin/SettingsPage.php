<?php
/**
 * Settings screen.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Admin;

use Cwpp\Rewrite\PostsPage;
use Cwpp\Rewrite\RuleFlusher;
use Cwpp\Service;
use Cwpp\Settings;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Settings → WP Page Extension: registers, shows and saves the settings.
 */
final class SettingsPage implements Service {

	public const SLUG       = 'wp-page-permalink-extension';
	public const SCREEN     = 'settings_page_' . self::SLUG;
	public const CAPABILITY = 'manage_options';

	private const GROUP       = 'cwpp_plugin_settings_fields';
	private const AJAX_ACTION = 'cwpp_save_settings';

	/**
	 * Extensions offered as buttons.
	 */
	private const PRESETS = [ '.html', '.htm', '.php', '.asp', '.aspx', '.shtml' ];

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
		add_action( 'admin_menu', [ $this, 'add_page' ] );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, [ $this, 'save' ] );
	}

	/**
	 * Address of the settings screen.
	 */
	public static function url(): string {
		return admin_url( 'options-general.php?page=' . self::SLUG );
	}

	/**
	 * Add the page to the Settings menu.
	 */
	public function add_page(): void {
		add_options_page(
			__( 'WP Page Permalink Extension', 'change-wp-page-permalinks' ),
			__( 'WP Page Extension', 'change-wp-page-permalinks' ),
			self::CAPABILITY,
			self::SLUG,
			[ $this, 'render' ]
		);
	}

	/**
	 * Register the option. Every way of saving it goes through
	 * Settings::sanitize().
	 */
	public function register_setting(): void {
		register_setting(
			self::GROUP,
			Settings::OPTION,
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this->settings, 'sanitize' ],
				'show_in_rest'      => false,
			]
		);
	}

	/**
	 * Load the assets on the settings screen only.
	 *
	 * @param string $hook_suffix Current screen.
	 */
	public function enqueue( $hook_suffix = '' ): void {
		if ( self::SCREEN !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'cwpp-admin', CWPP_URL . 'assets/css/admin.css', [ 'dashicons' ], CWPP_VERSION );
		wp_enqueue_script( 'cwpp-admin', CWPP_URL . 'assets/js/admin.js', [], CWPP_VERSION, true );

		$data = [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'action'  => self::AJAX_ACTION,
			'i18n'    => [
				'unsaved' => __( 'You have unsaved changes.', 'change-wp-page-permalinks' ),
				'saving'  => __( 'Saving…', 'change-wp-page-permalinks' ),
				'saved'   => __( 'Changes saved.', 'change-wp-page-permalinks' ),
				'partly'  => __( 'Saved, but some settings need your attention.', 'change-wp-page-permalinks' ),
				'failed'  => __( 'The changes were not saved. Reload the page and try again.', 'change-wp-page-permalinks' ),
				'noTag'   => __( 'Add %pagename% once, where the page name goes.', 'change-wp-page-permalinks' ),
			],
		];

		wp_add_inline_script( 'cwpp-admin', 'window.cwppAdmin = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
	}

	/**
	 * Save the settings (AJAX). Without JavaScript the form goes to options.php.
	 */
	public function save(): void {
		check_ajax_referer( self::GROUP . '-options' );

		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_send_json_error( [ 'message' => __( 'Sorry, you are not allowed to change these settings.', 'change-wp-page-permalinks' ) ], 403 );
		}

		// Settings::sanitize() cleans it; update_option() runs it.
		$input = isset( $_POST[ Settings::OPTION ] ) ? wp_unslash( $_POST[ Settings::OPTION ] ) : []; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_option( Settings::OPTION, $input );

		// Also when nothing changed, so saving again repairs broken rules.
		RuleFlusher::flush();

		$notices = array_column( get_settings_errors( Settings::OPTION ), 'message' );
		$warning = $this->slug_conflict();
		if ( '' !== $warning ) {
			$notices[] = esc_html( $warning );
		}

		wp_send_json_success(
			[
				// Plain text for the script, which adds it with textContent.
				'notices'   => array_map(
					static fn( string $notice ): string => wp_specialchars_decode( $notice, ENT_QUOTES ),
					array_values( array_unique( $notices ) )
				),
				'structure' => $this->saved_structure(),
				'slug'      => $this->settings->posts_slug(),
				'slugOn'    => $this->settings->is_on( Settings::POSTS_CUSTOM_SLUG ),
			]
		);
	}

	/**
	 * Warn when the custom posts page URL hides another page or post.
	 */
	private function slug_conflict(): string {
		$slug = $this->settings->posts_slug();
		if ( '' === $slug || ! $this->settings->is_on( Settings::POSTS_CUSTOM_SLUG ) ) {
			return '';
		}

		foreach ( array_unique( [ $slug, (string) preg_replace( '/\..*$/', '', $slug ) ] ) as $name ) {
			foreach ( [ 'page', 'post' ] as $post_type ) {
				$post = get_page_by_path( $name, OBJECT, $post_type );
				if ( ! $post instanceof WP_Post || PostsPage::id() === $post->ID || 'publish' !== $post->post_status ) {
					continue;
				}

				if ( untrailingslashit( (string) get_permalink( $post ) ) === home_url( '/' . $slug ) ) {
					return sprintf(
						/* translators: %s: title of a page or post. */
						__( '"%s" has the same URL as your posts page, so visitors can no longer open it. Choose another slug.', 'change-wp-page-permalinks' ),
						wp_strip_all_tags( get_the_title( $post ) )
					);
				}
			}
		}

		return '';
	}

	/**
	 * The structure as shown in the field: with a leading slash, or empty.
	 */
	private function saved_structure(): string {
		$options   = get_option( Settings::OPTION );
		$structure = Settings::clean_structure( is_array( $options ) ? ( $options[ Settings::STRUCTURE ] ?? '' ) : '' );

		return $structure ? '/' . $structure : '';
	}

	/**
	 * Print the settings screen.
	 */
	public function render(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		global $wp_rewrite;

		$posts_page_id = PostsPage::id();

		$view = [
			'group'      => self::GROUP,
			'presets'    => self::PRESETS,
			'structure'  => $this->saved_structure(),
			'slug'       => $this->settings->posts_slug(),
			'home'       => untrailingslashit( home_url() ) . '/' . $wp_rewrite->root,
			'pretty'     => $wp_rewrite->using_permalinks(),
			'site_slash' => (bool) $wp_rewrite->use_trailing_slashes,
			'posts_page' => $posts_page_id ? (string) get_page_uri( $posts_page_id ) : '',
			'example'    => $this->example_page(),
		];

		$is_on = [];
		foreach ( Settings::TOGGLES as $key ) {
			$is_on[ $key ] = $this->settings->is_on( $key );
		}

		$fields = new Fields();

		require CWPP_PATH . 'templates/admin.php';
	}

	/**
	 * Path of a real page for the preview.
	 */
	private function example_page(): string {
		$skip  = array_filter( [ (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ] );
		$pages = get_posts(
			[
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 1,
				'orderby'     => 'ID',
				'order'       => 'ASC',
				'exclude'     => $skip,
			]
		);

		return $pages ? (string) get_page_uri( $pages[0] ) : 'sample-page';
	}
}
