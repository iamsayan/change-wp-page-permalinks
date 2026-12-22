<?php
/**
 * Plugin Name:       WP Page Permalink Extension
 * Plugin URI:        https://wordpress.org/plugins/change-wp-page-permalinks/
 * Description:       Add an extension such as .html, .htm, .php or .aspx to the URLs of your WordPress pages, or set your own page permalink structure.
 * Version:           2.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Sayan Datta
 * Author URI:        https://www.sayandatta.co.in
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       change-wp-page-permalinks
 * Domain Path:       /languages
 *
 * WP Page Permalink Extension is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * WP Page Permalink Extension is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with WP Page Permalink Extension. If not, see <https://www.gnu.org/licenses/>.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

define( 'CWPP_VERSION', '2.0.0' );
define( 'CWPP_FILE', __FILE__ );
define( 'CWPP_PATH', plugin_dir_path( __FILE__ ) );
define( 'CWPP_URL', plugin_dir_url( __FILE__ ) );
define( 'CWPP_BASENAME', plugin_basename( __FILE__ ) );

require_once CWPP_PATH . 'vendor/autoload.php';

register_activation_hook( __FILE__, [ Cwpp\Plugin::class, 'activate' ] );
register_deactivation_hook( __FILE__, [ Cwpp\Plugin::class, 'deactivate' ] );

( new Cwpp\Plugin() )->register();
