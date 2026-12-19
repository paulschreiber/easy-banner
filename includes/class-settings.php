<?php
/**
 * Base class for settings pages.
 *
 * @package EasyBanner
 * @since 1.0.0
 */

namespace EasyBanner;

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
	 * @param array $fields Settings fields.
	 * @param array $group Settings group name.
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
			case 'upload':
				$image_id = get_option( $args['uid'], null ) ?? $value;

				if ( $value ) {
					delete_option( $args['uid'] );
				}

				echo '<div class="upload-wrapper">';
				echo '<input type="hidden" class="imageid" name="' . esc_attr( $args['uid'] ) . '" id="' . esc_attr( $args['uid'] ) . '" value="' . esc_attr( $image_id ) . '" />';
				echo '<input type="button" class="button upload" id="' . esc_attr( 'upload_' . $args['uid'] ) . '" value="Select Image" />';
				echo '<input type="button" class="button remove" id="remove_banner_image" value="Remove Image"';
				if ( ! $image_id ) {
					echo ' disabled="disabled"';
				}
				echo '" />';

				if ( $image_id ) {
					echo wp_kses_post( wp_get_attachment_image( $image_id, 'thumbnail', false, [ 'class' => 'image-thumbnail' ] ) );
				}

				echo '</div>';
				break;
			case 'multitext':
				$value_list = get_option( $args['uid'] );
				if ( ! is_array( $value_list ) ) {
					$value_list = [ '' ];
				}
				$value_list_length = count( $value_list );
				$index             = 1;

				echo '<div id="' . esc_attr( $args['uid'] . '_wrapper' ) . '">';
				foreach ( $value_list as $value ) {
					echo '<div><input size="50" class="multitext" name="' . esc_attr( $args['uid'] ) . '[]" type="text" placeholder="' . esc_attr( $placeholder ) . '" value="' . esc_attr( $value ) . '" />';
					if ( $index++ < $value_list_length ) {
						echo '<input type="button" class="button remove" value="Remove" />';
					} else {
						echo '<input type="button" class="button add" id="' . esc_attr( 'add_' . $args['uid'] ) . '" value="Add" />';
					}
					echo '</div>';
				}
				echo '</div>';
				break;
			case 'textarea':
				echo '<textarea cols="50" rows="5" name="' . esc_attr( $args['uid'] ) . '" id="' . esc_attr( $args['uid'] ) . '" type="' . esc_attr( $args['type'] ) . '" placeholder="' . esc_attr( $placeholder ) . '">' . esc_textarea( get_option( $args['uid'] ) ) . '</textarea>';
				break;
			case 'radio':
				$first_item_shown = 0;
				foreach ( $args['options'] as $value => $label ) {
					$field_id = $args['uid'] . '_' . sanitize_html_class( $value );
					if ( $first_item_shown++ ) {
						echo '<br />';
					}
					echo '<input id="' . esc_attr( $field_id ) . '" type="radio" name="' . esc_attr( $args['uid'] ) . '" value="' . esc_attr( $value ) . '"' . checked( $value, get_option( $args['uid'] ), false ) . ' />';
					echo '<label for="' . esc_attr( $field_id ) . '">' . esc_html( $label ) . '</label>';
				}
				break;
			case 'select':
				echo '<select id="' . esc_attr( $args['uid'] ) . '" name="' . esc_attr( $args['uid'] ) . '">';
				foreach ( $args['options'] as $value => $label ) {
					echo '<option value="' . esc_attr( $value ) . '"' . selected( $value, get_option( $args['uid'] ), false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				break;
		}
	}

	/**
	 * Render the settings page.
	 */
	public static function page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( static::PAGE_TITLE ); ?></h1>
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
