<?php
defined( 'ABSPATH' ) || exit;

add_shortcode( 'el_map',         'el_shortcode_single_map' );
add_shortcode( 'el_map_cluster', 'el_shortcode_cluster_map' );

// Auto-inject cluster map at the top of CPT archive pages
add_action( 'loop_start', 'el_auto_inject_archive_map' );

/**
 * [el_map] — single location pin, used on singular equestrian_location pages.
 *
 * Usage:  [el_map post_id="123" height="400px"]
 * When post_id is omitted, uses the current post.
 *
 * @param array $atts
 * @return string  HTML
 */
function el_shortcode_single_map( array $atts ): string {
	$atts = shortcode_atts(
		[
			'post_id' => get_the_ID(),
			'height'  => '400px',
			'zoom'    => '16',
		],
		$atts,
		'el_map'
	);

	$data = el_maps_single_data( (int) $atts['post_id'] );
	if ( ! $data ) {
		return '';
	}

	$map_id    = 'el-map-single-' . (int) $atts['post_id'];
	$json_data = wp_json_encode( $data );

	ob_start();
	?>
	<div
		id="<?php echo esc_attr( $map_id ); ?>"
		class="el-map el-map--single"
		style="height: <?php echo esc_attr( $atts['height'] ); ?>;"
		data-map-type="single"
		data-location="<?php echo esc_attr( $json_data ); ?>"
		data-zoom="<?php echo esc_attr( $atts['zoom'] ); ?>"
	></div>
	<?php
	return ob_get_clean();
}

/**
 * [el_map_cluster] — clustered map of all visible locations.
 *
 * Usage:  [el_map_cluster height="500px"]
 *
 * @param array $atts
 * @return string  HTML
 */
function el_shortcode_cluster_map( array $atts ): string {
	$atts = shortcode_atts(
		[
			'height' => '500px',
			'zoom'   => '4',
		],
		$atts,
		'el_map_cluster'
	);

	$locations = el_maps_cluster_data();
	if ( empty( $locations ) ) {
		return '';
	}

	$map_id    = 'el-map-cluster-' . uniqid();
	$json_data = wp_json_encode( $locations );

	ob_start();
	?>
	<div
		id="<?php echo esc_attr( $map_id ); ?>"
		class="el-map el-map--cluster"
		style="height: <?php echo esc_attr( $atts['height'] ); ?>;"
		data-map-type="cluster"
		data-locations="<?php echo esc_attr( $json_data ); ?>"
		data-zoom="<?php echo esc_attr( $atts['zoom'] ); ?>"
	></div>
	<?php
	return ob_get_clean();
}

/**
 * Auto-injects a cluster map before the post loop on CPT archive and taxonomy pages.
 *
 * @param WP_Query $query
 */
function el_auto_inject_archive_map( WP_Query $query ): void {
	if ( ! $query->is_main_query() ) {
		return;
	}
	if ( ! is_post_type_archive( 'equestrian_location' ) &&
	     ! is_tax( [ 'el_region', 'el_city', 'el_category', 'el_subcategory' ] ) ) {
		return;
	}

	// Prevent duplicate output (loop_start fires more than once in some themes)
	static $rendered = false;
	if ( $rendered ) {
		return;
	}
	$rendered = true;

	echo el_shortcode_cluster_map( [ 'height' => '480px' ] ); // phpcs:ignore WordPress.Security.EscapeOutput
}
