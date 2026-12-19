<?php
/**
 * Remove plugin data on uninstall.
 *
 * @package EasyBanner
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$easy_banner_options = [
	'easy_banner_enabled',
	'easy_banner_title',
	'easy_banner_description',
	'easy_banner_link',
	'easy_banner_link_text',
];

foreach ( $easy_banner_options as $easy_banner_option ) {
	delete_option( $easy_banner_option );
}
