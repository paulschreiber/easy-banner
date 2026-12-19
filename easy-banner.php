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
 * Plugin Name: Easy Banner
 * Description: Simple banner plugin.
 * Author:      Paul Schreiber
 * Version:     1.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * Include classes.
 */
require_once __DIR__ . '/includes/class-banner.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-banner-settings.php';
