<?php
/**
 * Form fields of the settings screen.
 *
 * @package Cwpp
 */

declare( strict_types=1 );

namespace Cwpp\Admin;

use Cwpp\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Prints the form fields that templates/admin.php repeats.
 */
final class Fields {

	/**
	 * Print a switch.
	 *
	 * @param string $key         Settings key.
	 * @param bool   $checked     Whether it is on.
	 * @param string $description ID of the help text.
	 */
	public function toggle( string $key, bool $checked, string $description ): void {
		?>
		<span class="cwpp-toggle">
			<input type="checkbox" class="cwpp-toggle__input" role="switch" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $this->name( $key ) ); ?>" value="1" aria-describedby="<?php echo esc_attr( $description ); ?>" <?php checked( $checked ); ?>>
			<span class="cwpp-toggle__track" aria-hidden="true"></span>
		</span>
		<?php
	}

	/**
	 * Send a setting that has no field on this site, so saving keeps it.
	 *
	 * @param string $key   Settings key.
	 * @param string $value Saved value.
	 */
	public function keep( string $key, string $value ): void {
		if ( '' !== $value ) {
			printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $this->name( $key ) ), esc_attr( $value ) );
		}
	}

	/**
	 * Form field name of a setting.
	 *
	 * @param string $key Settings key.
	 */
	public function name( string $key ): string {
		return Settings::OPTION . '[' . $key . ']';
	}
}
