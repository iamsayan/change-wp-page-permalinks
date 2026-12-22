<?php
/**
 * Page permalink structure.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Rewrite;

use Cwpp\Service;
use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Gives WordPress the custom structure of page URLs.
 */
final class PageStructure implements Service {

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
		add_action( 'init', [ $this, 'apply' ], -1 );

		// WP_Rewrite::init() forgets the structure when code changes the permalink
		// structure, or the category or tag base, which have no action of their
		// own. Set it again, in case the rules are rebuilt in the same request.
		add_action( 'permalink_structure_changed', [ $this, 'apply' ] );
		add_filter( 'root_rewrite_rules', [ $this, 'apply_before_page_rules' ] );
	}

	/**
	 * Set the structure on WP_Rewrite.
	 */
	public function apply(): void {
		global $wp_rewrite;

		$structure = $this->settings->page_structure();
		if ( '' === $structure || ! $wp_rewrite->using_permalinks() ) {
			return;
		}

		$wp_rewrite->page_structure = $wp_rewrite->root . $structure;
	}

	/**
	 * Set the structure while WordPress builds the rules. The rules of pages
	 * come after the root rules.
	 *
	 * @param mixed $rules Root rules, returned unchanged.
	 * @return mixed
	 */
	public function apply_before_page_rules( $rules ) {
		$this->apply();

		return $rules;
	}
}
