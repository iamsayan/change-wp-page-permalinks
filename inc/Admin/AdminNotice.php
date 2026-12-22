<?php
/**
 * Rating and donation notices.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Admin;

use Cwpp\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Asks administrators for a review, and later for a donation. Shows one
 * notice at a time, only on the Dashboard, Plugins and settings screens.
 */
final class AdminNotice implements Service {

	private const NONCE  = 'cwpp_notice';
	private const ACTION = 'cwpp_notice_action';

	/**
	 * The notices, in order: days to wait after install, days to wait after
	 * "maybe later" and the options that store the answer (names from 1.x).
	 */
	private const NOTICES = [
		'rating' => [
			'delay'     => 10,
			'snooze'    => 14,
			'dismissed' => 'cwpp_plugin_dismiss_rating_notice',
			'snoozed'   => 'cwpp_plugin_no_thanks_rating_notice',
			'time'      => 'cwpp_plugin_dismissed_time',
		],
		'donate' => [
			'delay'     => 15,
			'snooze'    => 15,
			'dismissed' => 'cwpp_plugin_dismiss_donate_notice',
			'snoozed'   => 'cwpp_plugin_no_thanks_donate_notice',
			'time'      => 'cwpp_plugin_dismissed_time_donate',
		],
	];

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_notices', [ $this, 'render' ] );
		add_action( 'admin_init', [ $this, 'handle_answer' ] );
	}

	/**
	 * Print the notice that is due, if any.
	 */
	public function render(): void {
		$screen = get_current_screen();
		if ( ! $screen
			|| ! in_array( $screen->id, [ 'dashboard', 'plugins', SettingsPage::SCREEN ], true )
			|| ! current_user_can( SettingsPage::CAPABILITY ) ) {
			return;
		}

		foreach ( array_keys( self::NOTICES ) as $type ) {
			if ( $this->is_due( $type ) ) {
				$this->print_notice( $type );
				return;
			}
		}
	}

	/**
	 * Whether a notice should be shown now.
	 *
	 * @param string $type Notice: "rating" or "donate".
	 */
	private function is_due( string $type ): bool {
		/**
		 * Filters whether to hide the rating or the donation notice.
		 *
		 * @since 2.0.0
		 * @param bool   $hide Whether to hide it.
		 * @param string $type "rating" or "donate".
		 */
		if ( apply_filters( 'cwpp/hide_notice', false, $type ) ) {
			return false;
		}

		$notice = self::NOTICES[ $type ];
		if ( time() - $this->installed_time() < $notice['delay'] * DAY_IN_SECONDS ) {
			return false;
		}

		if ( '1' !== get_option( $notice['dismissed'] ) ) {
			return true;
		}

		return '1' === get_option( $notice['snoozed'] )
			&& time() - (int) get_option( $notice['time'] ) >= $notice['snooze'] * DAY_IN_SECONDS;
	}

	/**
	 * Print a notice.
	 *
	 * @param string $type Notice: "rating" or "donate".
	 */
	private function print_notice( string $type ): void {
		if ( 'rating' === $type ) {
			$message = __( 'Is WP Page Permalink Extension useful to you? A review on WordPress.org helps others find it.', 'change-wp-page-permalinks' );
			$button  = __( 'Write a review', 'change-wp-page-permalinks' );
			$url     = 'https://wordpress.org/support/plugin/change-wp-page-permalinks/reviews/#new-post';
			$done    = __( 'I already did', 'change-wp-page-permalinks' );
		} else {
			$message = __( 'WP Page Permalink Extension is free. If it saves you time, a small donation supports its development.', 'change-wp-page-permalinks' );
			$button  = __( 'Donate', 'change-wp-page-permalinks' );
			$url     = 'https://www.paypal.me/iamsayan/';
			$done    = __( 'I already donated', 'change-wp-page-permalinks' );
		}
		?>
		<div class="notice notice-info">
			<p><?php echo esc_html( $message ); ?></p>
			<p>
				<a class="button" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $button ); ?></a>
				<a class="button button-link" href="<?php echo esc_url( $this->answer_url( $type, 'later' ) ); ?>"><?php esc_html_e( 'Maybe later', 'change-wp-page-permalinks' ); ?></a>
				&nbsp;
				<a class="button button-link" href="<?php echo esc_url( $this->answer_url( $type, 'dismiss' ) ); ?>"><?php echo esc_html( $done ); ?></a>
				&nbsp;
				<a class="button button-link" href="<?php echo esc_url( $this->answer_url( $type, 'dismiss' ) ); ?>"><?php esc_html_e( 'Do not show again', 'change-wp-page-permalinks' ); ?></a>
			</p>
		</div>
		<?php
	}

	/**
	 * Link that stores an answer.
	 *
	 * @param string $type   Notice: "rating" or "donate".
	 * @param string $answer "later" or "dismiss".
	 */
	private function answer_url( string $type, string $answer ): string {
		return add_query_arg(
			[
				self::ACTION => $type . '-' . $answer,
				'_wpnonce'   => wp_create_nonce( self::NONCE ),
			]
		);
	}

	/**
	 * Store the answer to a notice.
	 */
	public function handle_answer(): void {
		if ( ! isset( $_GET[ self::ACTION ] ) || ! is_string( $_GET[ self::ACTION ] ) ) {
			return;
		}

		check_admin_referer( self::NONCE );

		if ( ! current_user_can( SettingsPage::CAPABILITY ) ) {
			return;
		}

		$parts  = explode( '-', sanitize_key( wp_unslash( $_GET[ self::ACTION ] ) ) );
		$notice = self::NOTICES[ $parts[0] ] ?? null;
		$answer = $parts[1] ?? '';

		if ( null !== $notice && in_array( $answer, [ 'later', 'dismiss' ], true ) ) {
			update_option( $notice['dismissed'], '1', false );
			update_option( $notice['snoozed'], 'later' === $answer ? '1' : '0', false );
			update_option( $notice['time'], time(), false );
		}

		wp_safe_redirect( remove_query_arg( [ self::ACTION, '_wpnonce' ] ) );
		exit;
	}

	/**
	 * When the plugin was first used. Stored on the first call.
	 */
	private function installed_time(): int {
		$time = (int) get_option( 'cwpp_plugin_installed_time' );

		if ( $time <= 0 ) {
			$time = time();
			update_option( 'cwpp_plugin_installed_time', $time, false );
		}

		return $time;
	}
}
