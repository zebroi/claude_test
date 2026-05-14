<?php
/**
 * Plugin Name: Equestrian Locations
 * Description: Registers the equestrian_location CPT and all associated taxonomies (region, city, el_category, el_subcategory).
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/post-type.php';
require_once __DIR__ . '/includes/taxonomies.php';
require_once __DIR__ . '/includes/rewrite-rules.php';
