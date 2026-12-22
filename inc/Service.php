<?php
/**
 * Service contract.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp;

defined( 'ABSPATH' ) || exit;

/**
 * A part of the plugin that adds its own hooks.
 */
interface Service {

	/**
	 * Add the hooks.
	 */
	public function register(): void;
}
