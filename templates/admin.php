<?php
/**
 * The settings screen. Included by SettingsPage::render().
 *
 * @var \Cwpp\Admin\Fields $fields Prints the form fields.
 * @var array{group: string, presets: string[], structure: string, slug: string, home: string, pretty: bool, site_slash: bool, posts_page: string, example: string, child: string, old_urls: string[], can_test: bool} $view
 * @var array<string, bool> $is_on Switches by settings key.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

use Cwpp\Plugin;
use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

$has_posts_page = '' !== $view['posts_page'];

// Rows of the preview: label and path. A child page may not exist yet.
$url_rows = [
	'page'  => [ __( 'Page', 'change-wp-page-permalinks' ), $view['example'] ],
	'child' => [ __( 'Child page', 'change-wp-page-permalinks' ), '' !== $view['child'] ? $view['child'] : $view['example'] . '/' . _x( 'child-page', 'example slug', 'change-wp-page-permalinks' ) ],
];
if ( $has_posts_page ) {
	$url_rows['posts'] = [ __( 'Posts page', 'change-wp-page-permalinks' ), $view['posts_page'] ];
}
?>
<div class="cwpp-admin">
	<header class="cwpp-header">
		<div class="cwpp-brand">
			<span class="cwpp-brand__icon dashicons dashicons-admin-links" aria-hidden="true"></span>
			<h1 class="cwpp-brand__name">WP Page Permalink Extension</h1>
			<span class="cwpp-brand__version"><?php echo esc_html( CWPP_VERSION ); ?></span>
		</div>
		<div class="cwpp-header__links">
			<a class="cwpp-header__link" href="<?php echo esc_url( Plugin::docs_url() ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-book" aria-hidden="true"></span><span><?php esc_html_e( 'Documentation', 'change-wp-page-permalinks' ); ?></span></a>
			<a class="cwpp-header__link" href="https://wordpress.org/support/plugin/change-wp-page-permalinks/" target="_blank" rel="noopener"><span class="dashicons dashicons-sos" aria-hidden="true"></span><span><?php esc_html_e( 'Support', 'change-wp-page-permalinks' ); ?></span></a>
		</div>
	</header>

	<div class="wrap cwpp-wrap">
		<?php // WordPress moves admin notices below this line. ?>
		<hr class="wp-header-end">

		<?php if ( ! $view['pretty'] ) : ?>
			<div class="notice notice-warning inline">
				<p>
					<?php esc_html_e( 'Your site uses plain permalinks (?page_id=123), so these settings have no effect yet. Choose any other permalink structure first.', 'change-wp-page-permalinks' ); ?>
					<a href="<?php echo esc_url( admin_url( 'options-permalink.php' ) ); ?>"><?php esc_html_e( 'Open Permalinks', 'change-wp-page-permalinks' ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<div class="cwpp-layout">
			<main class="cwpp-main">
				<section class="cwpp-preview" aria-labelledby="cwpp-preview-title"
					data-home="<?php echo esc_attr( $view['home'] ); ?>"
					data-site-slash="<?php echo $view['site_slash'] ? '1' : ''; ?>">
					<div class="cwpp-preview__head">
						<h2 id="cwpp-preview-title" class="cwpp-title"><?php esc_html_e( 'Your URLs', 'change-wp-page-permalinks' ); ?></h2>
						<?php if ( $view['can_test'] ) : ?>
							<div class="cwpp-test" hidden>
								<span id="cwpp-test-hint" class="cwpp-test__hint" hidden><?php esc_html_e( 'Save your changes to test the new URLs.', 'change-wp-page-permalinks' ); ?></span>
								<button type="button" class="button cwpp-test__button" aria-describedby="cwpp-test-hint"><?php esc_html_e( 'Test URLs', 'change-wp-page-permalinks' ); ?></button>
							</div>
						<?php endif; ?>
					</div>
					<dl class="cwpp-urls">
						<?php foreach ( $url_rows as $row => [ $label, $row_path ] ) : ?>
							<div class="cwpp-urls__row" data-row="<?php echo esc_attr( $row ); ?>">
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd class="cwpp-urls__url">
									<span data-url="<?php echo 'posts' === $row ? 'posts' : 'page'; ?>" data-path="<?php echo esc_attr( rawurldecode( $row_path ) ); ?>"></span>
									<a class="cwpp-urls__open" target="_blank" rel="noopener" hidden>
										<span class="dashicons dashicons-external" aria-hidden="true"></span>
										<span class="screen-reader-text"><?php esc_html_e( 'Open the page in a new tab', 'change-wp-page-permalinks' ); ?></span>
									</a>
								</dd>
								<dd class="cwpp-urls__result" aria-live="polite">
									<?php if ( 'child' === $row && '' === $view['child'] ) : ?>
										<span class="cwpp-badge"><?php esc_html_e( 'Example', 'change-wp-page-permalinks' ); ?></span>
									<?php endif; ?>
								</dd>
							</div>
						<?php endforeach; ?>
					</dl>
					<noscript><p><?php esc_html_e( 'Turn on JavaScript to see a preview of your URLs.', 'change-wp-page-permalinks' ); ?></p></noscript>
				</section>

				<form id="cwpp-form" method="post" autocomplete="off" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>">
					<?php settings_fields( $view['group'] ); ?>

					<section class="cwpp-section">
						<div class="cwpp-section__header">
							<h2 class="cwpp-title"><?php esc_html_e( 'Page URLs', 'change-wp-page-permalinks' ); ?></h2>
							<p><?php esc_html_e( 'Applies to all pages. Posts and other content keep their URLs.', 'change-wp-page-permalinks' ); ?></p>
						</div>

						<div class="cwpp-field">
							<label class="cwpp-field__label" for="cwpp-structure"><?php esc_html_e( 'Page URL Structure', 'change-wp-page-permalinks' ); ?></label>
							<div class="cwpp-field__control">
								<div class="cwpp-url-input">
									<span class="cwpp-url-input__prefix" title="<?php echo esc_attr( $view['home'] ); ?>"><?php echo esc_html( untrailingslashit( (string) preg_replace( '#^https?://#', '', $view['home'] ) ) ); ?></span>
									<input type="text" id="cwpp-structure" class="code" name="<?php echo esc_attr( $fields->name( Settings::STRUCTURE ) ); ?>" value="<?php echo esc_attr( $view['structure'] ); ?>" placeholder="/%pagename%" autocomplete="off" autocapitalize="off" spellcheck="false" aria-describedby="cwpp-structure-error cwpp-structure-help">
								</div>
								<p id="cwpp-structure-error" class="cwpp-error" role="alert" hidden></p>
								<div class="cwpp-presets" role="group" aria-label="<?php esc_attr_e( 'Common structures', 'change-wp-page-permalinks' ); ?>" hidden>
									<button type="button" class="cwpp-preset" data-structure=""><?php esc_html_e( 'No extension', 'change-wp-page-permalinks' ); ?></button>
									<?php foreach ( $view['presets'] as $extension ) : ?>
										<button type="button" class="cwpp-preset cwpp-preset--code" data-structure="<?php echo esc_attr( '/' . Settings::PAGE_TAG . $extension ); ?>"><?php echo esc_html( $extension ); ?></button>
									<?php endforeach; ?>
								</div>
								<p id="cwpp-structure-help" class="cwpp-help">
									<?php
									printf(
										/* translators: 1: the %pagename% tag, 2: example structure. */
										esc_html__( '%1$s is the page name. You can add folders too, as in %2$s. Leave the field empty for the WordPress default.', 'change-wp-page-permalinks' ),
										'<code>' . esc_html( Settings::PAGE_TAG ) . '</code>',
										'<code>/pages/' . esc_html( Settings::PAGE_TAG ) . '.html</code>'
									);
									?>
								</p>
								<p id="cwpp-php-note" class="cwpp-note" hidden><?php esc_html_e( 'Some servers look for a real file when a URL ends in .php. Look at the URL test after you save: it tells you if yours does.', 'change-wp-page-permalinks' ); ?></p>
							</div>
						</div>

						<?php if ( $view['site_slash'] ) : ?>
							<div class="cwpp-field">
								<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::PAGE_NO_SLASH ); ?>"><?php esc_html_e( 'Remove Trailing Slash', 'change-wp-page-permalinks' ); ?></label>
								<div class="cwpp-field__control">
									<?php $fields->toggle( Settings::PAGE_NO_SLASH, $is_on[ Settings::PAGE_NO_SLASH ], 'cwpp-page-slash-help' ); ?>
									<p id="cwpp-page-slash-help" class="cwpp-help"><?php esc_html_e( 'Your permalinks end with a slash. Turn this on to end page URLs without one.', 'change-wp-page-permalinks' ); ?></p>
								</div>
							</div>
						<?php else : ?>
							<?php $fields->keep( Settings::PAGE_NO_SLASH, $is_on[ Settings::PAGE_NO_SLASH ] ? '1' : '' ); ?>
						<?php endif; ?>

						<div class="cwpp-field">
							<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::REDIRECT_OLD ); ?>"><?php esc_html_e( 'Redirect Old URLs', 'change-wp-page-permalinks' ); ?></label>
							<div class="cwpp-field__control">
								<?php // Sent when the switch is off: it is on by default. ?>
								<?php $fields->keep( Settings::REDIRECT_OLD, '0' ); ?>
								<?php $fields->toggle( Settings::REDIRECT_OLD, $is_on[ Settings::REDIRECT_OLD ], 'cwpp-old-help' ); ?>
								<p id="cwpp-old-help" class="cwpp-help"><?php esc_html_e( 'When you change the structure, send visitors and search engines from the old page URLs to the new ones (301 redirect).', 'change-wp-page-permalinks' ); ?></p>
								<p class="cwpp-help cwpp-old" <?php echo $view['old_urls'] ? '' : 'hidden'; ?>>
									<?php esc_html_e( 'Old structures:', 'change-wp-page-permalinks' ); ?>
									<span class="cwpp-old__list">
										<?php foreach ( $view['old_urls'] as $old_structure ) : ?>
											<code><?php echo esc_html( $old_structure ); ?></code>
										<?php endforeach; ?>
									</span>
								</p>
							</div>
						</div>
					</section>

					<section class="cwpp-section">
						<div class="cwpp-section__header">
							<h2 class="cwpp-title"><?php esc_html_e( 'Posts Page URL', 'change-wp-page-permalinks' ); ?></h2>
							<p><?php esc_html_e( 'The page that lists your latest posts can have a URL of its own.', 'change-wp-page-permalinks' ); ?></p>
						</div>

						<?php if ( $has_posts_page ) : ?>
							<div class="cwpp-field">
								<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::POSTS_CUSTOM_SLUG ); ?>"><?php esc_html_e( 'Use a Custom URL', 'change-wp-page-permalinks' ); ?></label>
								<div class="cwpp-field__control">
									<?php $fields->toggle( Settings::POSTS_CUSTOM_SLUG, $is_on[ Settings::POSTS_CUSTOM_SLUG ], 'cwpp-custom-help' ); ?>
									<p id="cwpp-custom-help" class="cwpp-help"><?php esc_html_e( 'Off: the posts page follows the structure above, like any other page.', 'change-wp-page-permalinks' ); ?></p>
								</div>
							</div>

							<div class="cwpp-field" data-needs-custom>
								<label class="cwpp-field__label" for="cwpp-slug"><?php esc_html_e( 'Custom Slug', 'change-wp-page-permalinks' ); ?></label>
								<div class="cwpp-field__control">
									<div class="cwpp-url-input">
										<span class="cwpp-url-input__prefix" title="<?php echo esc_attr( $view['home'] ); ?>"><?php echo esc_html( (string) preg_replace( '#^https?://#', '', $view['home'] ) ); ?></span>
										<input type="text" id="cwpp-slug" class="code" name="<?php echo esc_attr( $fields->name( Settings::POSTS_SLUG ) ); ?>" value="<?php echo esc_attr( $view['slug'] ); ?>" placeholder="blog" autocomplete="off" autocapitalize="off" spellcheck="false" aria-describedby="cwpp-slug-help">
									</div>
									<p id="cwpp-slug-help" class="cwpp-help">
										<?php
										printf(
											/* translators: 1 and 2: example slugs. */
											esc_html__( 'For example %1$s or %2$s, without folders.', 'change-wp-page-permalinks' ),
											'<code>blog</code>',
											'<code>news.html</code>'
										);
										?>
									</p>
								</div>
							</div>

							<div class="cwpp-field" data-needs-custom>
								<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::POSTS_REDIRECT ); ?>"><?php esc_html_e( 'Redirect the Original URL', 'change-wp-page-permalinks' ); ?></label>
								<div class="cwpp-field__control">
									<?php $fields->toggle( Settings::POSTS_REDIRECT, $is_on[ Settings::POSTS_REDIRECT ], 'cwpp-redirect-help' ); ?>
									<p id="cwpp-redirect-help" class="cwpp-help"><?php esc_html_e( 'Send visitors and search engines from the original URL to the custom one (301 redirect).', 'change-wp-page-permalinks' ); ?></p>
								</div>
							</div>

							<?php if ( $view['site_slash'] ) : ?>
								<div class="cwpp-field">
									<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::POSTS_NO_SLASH ); ?>"><?php esc_html_e( 'Remove Trailing Slash', 'change-wp-page-permalinks' ); ?></label>
									<div class="cwpp-field__control">
										<?php $fields->toggle( Settings::POSTS_NO_SLASH, $is_on[ Settings::POSTS_NO_SLASH ], 'cwpp-posts-slash-help' ); ?>
										<p id="cwpp-posts-slash-help" class="cwpp-help"><?php esc_html_e( 'End the posts page URL without a slash.', 'change-wp-page-permalinks' ); ?></p>
									</div>
								</div>
								<?php $fields->keep( Settings::POSTS_ADD_SLASH, $is_on[ Settings::POSTS_ADD_SLASH ] ? '1' : '' ); ?>
							<?php else : ?>
								<div class="cwpp-field" data-needs-custom>
									<label class="cwpp-field__label" for="<?php echo esc_attr( Settings::POSTS_ADD_SLASH ); ?>"><?php esc_html_e( 'Add Trailing Slash', 'change-wp-page-permalinks' ); ?></label>
									<div class="cwpp-field__control">
										<?php $fields->toggle( Settings::POSTS_ADD_SLASH, $is_on[ Settings::POSTS_ADD_SLASH ], 'cwpp-posts-slash-help' ); ?>
										<p id="cwpp-posts-slash-help" class="cwpp-help"><?php esc_html_e( 'End the posts page URL with a slash. Your other permalinks have none.', 'change-wp-page-permalinks' ); ?></p>
									</div>
								</div>
								<?php $fields->keep( Settings::POSTS_NO_SLASH, $is_on[ Settings::POSTS_NO_SLASH ] ? '1' : '' ); ?>
							<?php endif; ?>
						<?php else : ?>
							<div class="cwpp-empty">
								<p><?php esc_html_e( 'Your homepage shows your latest posts, so there is no separate posts page. Choose a static homepage and a posts page to use these settings.', 'change-wp-page-permalinks' ); ?></p>
								<a class="button" href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><?php esc_html_e( 'Open Reading Settings', 'change-wp-page-permalinks' ); ?></a>
							</div>
							<?php
							foreach ( [ Settings::POSTS_CUSTOM_SLUG, Settings::POSTS_REDIRECT, Settings::POSTS_NO_SLASH, Settings::POSTS_ADD_SLASH ] as $key ) {
								$fields->keep( $key, $is_on[ $key ] ? '1' : '' );
							}
							$fields->keep( Settings::POSTS_SLUG, $view['slug'] );
							?>
						<?php endif; ?>
					</section>

					<div class="cwpp-savebar">
						<div class="cwpp-savebar__status" role="status" aria-live="polite"></div>
						<span class="cwpp-savebar__hint" hidden>
							<?php
							/* translators: %s: keyboard shortcut, Ctrl+S or ⌘S. */
							echo esc_html( sprintf( __( 'Press %s to save', 'change-wp-page-permalinks' ), 'Ctrl+S' ) );
							?>
						</span>
						<?php submit_button( __( 'Save Changes', 'change-wp-page-permalinks' ), 'primary', 'cwpp-save', false ); ?>
					</div>
				</form>

				<section class="cwpp-section">
					<div class="cwpp-section__header">
						<h2 class="cwpp-title"><?php esc_html_e( 'Common Questions', 'change-wp-page-permalinks' ); ?></h2>
					</div>
					<div class="cwpp-faq">
						<details>
							<summary><?php esc_html_e( 'A page shows "not found" after I changed the structure.', 'change-wp-page-permalinks' ); ?></summary>
							<p><?php esc_html_e( 'Clear your caching plugin first. Then click Save Changes here again: it always rebuilds the rewrite rules, even when nothing changed.', 'change-wp-page-permalinks' ); ?></p>
						</details>
						<details>
							<summary><?php esc_html_e( 'What happens to links to my old page URLs?', 'change-wp-page-permalinks' ); ?></summary>
							<p><?php esc_html_e( 'With Redirect Old URLs on, they go to the new ones. This works for every structure your pages had since version 2.0.1, and for the WordPress default.', 'change-wp-page-permalinks' ); ?></p>
						</details>
						<details>
							<summary><?php esc_html_e( 'Can I use an extension on some pages only?', 'change-wp-page-permalinks' ); ?></summary>
							<p><?php esc_html_e( 'No. WordPress has one structure for all pages.', 'change-wp-page-permalinks' ); ?></p>
						</details>
						<details>
							<summary><?php esc_html_e( 'How do I go back to the default URLs?', 'change-wp-page-permalinks' ); ?></summary>
							<p><?php esc_html_e( 'Choose No extension and save, or deactivate the plugin.', 'change-wp-page-permalinks' ); ?></p>
						</details>
					</div>
				</section>
			</main>

			<aside class="cwpp-sidebar" aria-label="<?php esc_attr_e( 'Help and support', 'change-wp-page-permalinks' ); ?>">
				<div class="cwpp-card">
					<h2 class="cwpp-title"><?php esc_html_e( 'Documentation', 'change-wp-page-permalinks' ); ?></h2>
					<p><?php esc_html_e( 'Every feature and setting, explained step by step.', 'change-wp-page-permalinks' ); ?></p>
					<ul>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'getting-started/quick-start.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Quick start', 'change-wp-page-permalinks' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'settings/settings-screen.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Settings reference', 'change-wp-page-permalinks' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'help/faq.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FAQ', 'change-wp-page-permalinks' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'help/troubleshooting.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Troubleshooting', 'change-wp-page-permalinks' ); ?></a></li>
					</ul>
				</div>
				<div class="cwpp-card">
					<h2 class="cwpp-title"><?php esc_html_e( 'Buy me a coffee!', 'change-wp-page-permalinks' ); ?></h2>
					<p><?php esc_html_e( 'This plugin is free. If it is useful to you, a donation supports its development. You can donate via PayPal.', 'change-wp-page-permalinks' ); ?></p>
					<div class="cwpp-coffee">
						<label for="cwpp-coffee-amount" class="screen-reader-text"><?php esc_html_e( 'Amount', 'change-wp-page-permalinks' ); ?></label>
						<select id="cwpp-coffee-amount">
							<?php foreach ( range( 5, 15 ) as $amount ) : ?>
								<option value="<?php echo esc_attr( $amount . 'usd' ); ?>" <?php selected( 10, $amount ); ?>>$<?php echo esc_html( (string) $amount ); ?></option>
							<?php endforeach; ?>
							<option value=""><?php esc_html_e( 'Custom', 'change-wp-page-permalinks' ); ?></option>
						</select>
						<a class="button button-primary cwpp-coffee__button" href="https://www.paypal.me/iamsayan/10usd" data-link="https://www.paypal.me/iamsayan/" target="_blank" rel="noopener"><?php esc_html_e( 'Buy me a coffee!', 'change-wp-page-permalinks' ); ?></a>
					</div>
				</div>
				<div class="cwpp-card">
					<h2 class="cwpp-title"><?php esc_html_e( 'Spread the word', 'change-wp-page-permalinks' ); ?></h2>
					<p><?php esc_html_e( 'A review or a share helps others find the plugin.', 'change-wp-page-permalinks' ); ?></p>
					<div class="cwpp-share">
						<a class="button" href="https://wordpress.org/support/plugin/change-wp-page-permalinks/reviews/?filter=5#new-post" target="_blank" rel="noopener"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php esc_html_e( 'Rate 5 stars', 'change-wp-page-permalinks' ); ?></a>
						<a class="button cwpp-share__icon" href="https://twitter.com/intent/tweet?text=Check%20out%20WP%20Page%20Permalink%20Extension%2C%20a%20%23WordPress%20plugin%20that%20adds%20.html%20or%20any%20other%20extension%20to%20page%20URLs.&amp;url=https%3A%2F%2Fwordpress.org%2Fplugins%2Fchange-wp-page-permalinks%2F&amp;via=im_sayaan" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on X', 'change-wp-page-permalinks' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on X', 'change-wp-page-permalinks' ); ?></span></a>
						<a class="button cwpp-share__icon" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fwordpress.org%2Fplugins%2Fchange-wp-page-permalinks%2F" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on Facebook', 'change-wp-page-permalinks' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.026 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.49 0-1.955.93-1.955 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on Facebook', 'change-wp-page-permalinks' ); ?></span></a>
					</div>
				</div>
				<div class="cwpp-card">
					<h2 class="cwpp-title"><?php esc_html_e( 'More plugins by the author', 'change-wp-page-permalinks' ); ?></h2>
					<ul>
						<li><a href="https://wordpress.org/plugins/wp-last-modified-info/" target="_blank" rel="noopener">WP Last Modified Info</a></li>
						<li><a href="https://wordpress.org/plugins/wp-auto-republish/" target="_blank" rel="noopener">RevivePress</a></li>
						<li><a href="https://wordpress.org/plugins/remove-wp-meta-tags/" target="_blank" rel="noopener">Easy Header Footer</a></li>
						<li><a href="https://wordpress.org/plugins/migrate-wp-cron-to-action-scheduler/" target="_blank" rel="noopener">Advanced Cron Scheduler</a></li>
						<li><a href="https://wordpress.org/plugins/simple-posts-ticker/" target="_blank" rel="noopener">Simple Posts Ticker</a></li>
					</ul>
				</div>
				<p class="cwpp-credits">Developed with <span class="cwpp-credits__heart">♥</span> by <a href="https://www.sayandatta.co.in" target="_blank" rel="noopener">Sayan Datta</a> · <a href="https://www.sayandatta.co.in/contact/" target="_blank" rel="noopener">Hire Me</a> · <a href="https://github.com/iamsayan/change-wp-page-permalinks" target="_blank" rel="noopener">GitHub</a> · <a href="https://translate.wordpress.org/projects/wp-plugins/change-wp-page-permalinks" target="_blank" rel="noopener">Translate</a></p>
			</aside>
		</div>
	</div>
</div>
