<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'el_maps_enqueue_assets' );

function el_maps_enqueue_assets(): void {
	// Only load on pages that will render a map shortcode
	if ( ! el_maps_page_has_map() ) {
		return;
	}

	// Yandex Maps JS API 3.x — loaded asynchronously
	wp_enqueue_script(
		'ymaps3',
		'https://api-maps.yandex.ru/3.x/?apikey=' . EL_YANDEX_API_KEY . '&lang=ru_RU',
		[],
		null,
		true
	);

	wp_enqueue_script(
		'el-maps',
		EL_MAPS_PLUGIN_URL . 'assets/js/el-maps.js',
		[ 'ymaps3' ],
		'1.0.0',
		true
	);

	wp_enqueue_style(
		'el-maps',
		EL_MAPS_PLUGIN_URL . 'assets/css/el-maps.css',
		[],
		'1.0.0'
	);
}

/**
 * Returns true if the current page contains a map shortcode or is a single equestrian_location.
 */
function el_maps_page_has_map(): bool {
	if ( is_singular( 'equestrian_location' ) ) {
		return true;
	}

	global $post;
	if ( $post && has_shortcode( $post->post_content, 'el_map' ) ) {
		return true;
	}
	if ( $post && has_shortcode( $post->post_content, 'el_map_cluster' ) ) {
		return true;
	}

	// Archive pages for the CPT always show the cluster map
	if ( is_post_type_archive( 'equestrian_location' ) ) {
		return true;
	}
	if ( is_tax( [ 'el_region', 'el_city', 'el_category', 'el_subcategory' ] ) ) {
		return true;
	}

	return false;
}
