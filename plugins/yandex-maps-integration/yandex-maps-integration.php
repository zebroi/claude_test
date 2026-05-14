<?php
/**
 * Plugin Name: Yandex Maps Integration
 * Description: Yandex Maps JavaScript API 3.x integration for equestrian_location CPT.
 *              Provides [el_map] shortcode (single pin) and [el_map_cluster] shortcode (clustered archive).
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

defined( 'ABSPATH' ) || exit;

define( 'EL_MAPS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'EL_MAPS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'EL_YANDEX_API_KEY',  '1cc8e10c-3ed2-469d-ba59-6dc3bc21c9f5' );

require_once EL_MAPS_PLUGIN_DIR . 'includes/enqueue.php';
require_once EL_MAPS_PLUGIN_DIR . 'includes/shortcodes.php';
require_once EL_MAPS_PLUGIN_DIR . 'includes/map-data.php';
