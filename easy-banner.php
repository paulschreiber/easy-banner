<?php
/**
 * Easy Banner
 *
 * @package     EasyBanner
 * @author      Paul Schreiber
 * @copyright   2020 Paul Schreiber
 * @license     GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Easy Banner
 * Text Domain:       easy-banner
 * Description:       Simple banner plugin.
 * Author:            Paul Schreiber
 * Version:           1.1
 * Requires PHP:      7.4
 * Requires at least: 6.3
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

defined( 'ABSPATH' ) || exit;

/*
 * Include classes.
 */
require_once __DIR__ . '/includes/class-banner.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-banner-settings.php';
