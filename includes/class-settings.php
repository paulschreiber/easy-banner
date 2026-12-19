<?php
/**
 * Base class for settings pages.
 *
 * @package EasyBanner
 * @since 1.0.0
 */

namespace EasyBanner;

defined( 'ABSPATH' ) || exit;

/**
 * Settings base class.
 *
 * Implements common functions for settings (field setup and callbacks, notices, page rendering).
 */
class Settings {

	/**
	 * Set up actions.
	 */
	public static function hooks() {
		add_action( 'admin_menu', [ get_called_class(), 'register_menu' ] );
		add_action( 'admin_init', [ get_called_class(), 'register_settings' ] );
	}

	/**
	 * Add and register settings fields.
	 *
	 * @param array  $fields Settings fields.
	 * @param string $group Settings group name.
	 */
	public static function configure_fields( $fields, $group ) {
		if ( ! is_array( $fields ) ) {
			return;
		}

		foreach ( $fields as $field_data ) {
			$label = $field_data['label'] ?? '';
			$args  = $field_data['args'] ?? [];
			add_settings_field( $field_data['uid'], $label, [ 'EasyBanner\Settings', 'field_callback' ], $group, $field_data['section'], $field_data );
			register_setting( $group, $field_data['uid'], $args );
		}
	}

	/**
	 * Print a settings field.
	 *
	 * @param array $args Field properties (uid, label, placeholder, etc.).
	 */
	public static function field_callback( $args ) {
		$placeholder = $args['placeholder'] ?? '';
		$value       = $args['value'] ?? '';

		switch ( $args['type'] ) {
			case 'checkbox':
				echo '<input name="' . esc_attr( $args['uid'] ) . '" id="' . esc_attr( $args['uid'] ) . '" type="' . esc_attr( $args['type'] ) . '" value="' . esc_attr( $value ) . '" ' . checked( $value, get_option( $args['uid'] ), false ) . '/>';
				if ( isset( $args['title'] ) && $args['title'] ) {
					echo '<label for="' . esc_attr( $args['uid'] ) . '">' . esc_html( $args['title'] ) . '</label>';
				}
				break;
			case 'url':
			case 'number':
			case 'tel':
			case 'password':
			case 'email':
			case 'text':
				$prefix = $args['prefix'] ?? '';
				if ( $prefix ) {
					echo '<span class="prefix">' . esc_html( $prefix ) . '</span>';
				}
				echo '<input size="50" name="' . esc_attr( $args['uid'] ) . '" id="' . esc_attr( $args['uid'] ) . '" type="' . esc_attr( $args['type'] ) . '" placeholder="' . esc_attr( $placeholder ) . '" value="' . esc_attr( get_option( $args['uid'] ) ) . '" />';
				break;
		}
	}

	/**
	 * Render the settings page.
	 */
	public static function page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
					settings_fields( static::FIELD_GROUP );
					do_settings_sections( static::FIELD_GROUP );
					submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
