<?php
/**
 * Configure the Banner settings page.
 *
 * @package EasyBanner
 * @since 1.0.0
 */

namespace EasyBanner;

defined( 'ABSPATH' ) || exit;

/**
 * Banner settings class.
 *
 * Implements the Banner settings page.
 */
class Banner_Settings extends Settings {

	const FIELD_GROUP = 'banner_fields';
	const CAPABILITY  = 'edit_pages';

	/**
	 * Set up actions.
	 */
	public static function hooks() {
		parent::hooks();
		add_filter( 'option_page_capability_' . static::FIELD_GROUP, [ get_called_class(), 'capability' ] );
	}

	/**
	 * The capability needed to save the Banner settings.
	 *
	 * WordPress requires manage_options by default, which would stop
	 * the users who can open the page from saving it.
	 *
	 * @return string
	 */
	public static function capability() {
		return static::CAPABILITY;
	}

	/**
	 * Add Banner submenu page.
	 */
	public static function register_menu() {
		// phpcs:ignore WordPress.WP.Capabilities.Undetermined -- CAPABILITY is a constant.
		add_options_page( __( 'Easy Banner', 'easy-banner' ), __( 'Easy Banner', 'easy-banner' ), static::CAPABILITY, 'easy-banner', [ get_called_class(), 'page' ] );
	}

	/**
	 * Configure Banner settings.
	 */
	public static function register_settings() {
		add_settings_section(
			'banner_section',
			false,
			false,
			static::FIELD_GROUP
		);

		$fields = [
			[
				'uid'       => 'easy_banner_enabled',
				'label'     => __( 'Enabled', 'easy-banner' ),
				'section'   => 'banner_section',
				'type'      => 'checkbox',
				'value'     => 1,
				'label_for' => 'easy_banner_enabled',
				'args'      => [ 'sanitize_callback' => 'absint' ],
			],
			[
				'uid'         => 'easy_banner_title',
				'label'       => __( 'Title', 'easy-banner' ),
				'section'     => 'banner_section',
				'type'        => 'text',
				'placeholder' => __( 'Don’t Forget', 'easy-banner' ),
				'label_for'   => 'easy_banner_title',
				'args'        => [ 'sanitize_callback' => 'sanitize_text_field' ],
			],
			[
				'uid'         => 'easy_banner_description',
				'label'       => __( 'Description', 'easy-banner' ),
				'section'     => 'banner_section',
				'type'        => 'text',
				'placeholder' => __( 'Lorem ipsum…', 'easy-banner' ),
				'label_for'   => 'easy_banner_description',
				'args'        => [ 'sanitize_callback' => 'sanitize_text_field' ],
			],
			[
				'uid'         => 'easy_banner_link',
				'label'       => __( 'Link', 'easy-banner' ),
				'section'     => 'banner_section',
				'type'        => 'url',
				'placeholder' => 'https://www.example.com/',
				'label_for'   => 'easy_banner_link',
				'args'        => [ 'sanitize_callback' => 'esc_url_raw' ],
			],
			[
				'uid'         => 'easy_banner_link_text',
				'label'       => __( 'Link Text', 'easy-banner' ),
				'section'     => 'banner_section',
				'type'        => 'text',
				'placeholder' => __( 'Read Me', 'easy-banner' ),
				'label_for'   => 'easy_banner_link_text',
				'args'        => [ 'sanitize_callback' => 'sanitize_text_field' ],
			],
		];

		self::configure_fields( $fields, static::FIELD_GROUP );
	}
}

add_action( 'plugins_loaded', [ '\EasyBanner\Banner_Settings', 'hooks' ] );
