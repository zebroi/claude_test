<?php
defined( 'ABSPATH' ) || exit;

/**
 * Builds the JS data payload for a single location map.
 *
 * @param int $post_id
 * @return array|null  null if coordinates are missing
 */
function el_maps_single_data( int $post_id ): ?array {
	$lat = get_field( 'latitude', $post_id );
	$lng = get_field( 'longitude', $post_id );

	if ( ! $lat || ! $lng ) {
		return null;
	}

	return [
		'lat'         => (float) $lat,
		'lng'         => (float) $lng,
		'title'       => get_the_title( $post_id ),
		'address'     => (string) get_field( 'address', $post_id ),
		'rating'      => (float) get_field( 'rating_score', $post_id ),
		'reviewCount' => (int)   get_field( 'review_count', $post_id ),
		'url'         => get_permalink( $post_id ),
		'yandexId'    => (string) get_field( 'yandex_id', $post_id ),
	];
}

/**
 * Builds the JS data payload for a clustered archive map.
 * Accepts an optional WP_Query to allow filtering by taxonomy on archive pages.
 *
 * @param WP_Query|null $query  defaults to the current query
 * @return array
 */
function el_maps_cluster_data( ?WP_Query $query = null ): array {
	if ( $query === null ) {
		// Re-run the current archive query without paging limits so ALL pins are on the map
		$args = [
			'post_type'      => 'equestrian_location',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		];

		// Carry over taxonomy filters from the current URL
		$tax_map = [
			'el_region'      => get_query_var( 'el_region' ),
			'el_city'        => get_query_var( 'el_city' ),
			'el_category'    => get_query_var( 'el_category' ),
			'el_subcategory' => get_query_var( 'el_subcategory' ),
		];

		$tax_query = [];
		foreach ( $tax_map as $taxonomy => $term_slug ) {
			if ( $term_slug ) {
				$tax_query[] = [
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $term_slug,
				];
			}
		}
		if ( $tax_query ) {
			$args['tax_query'] = $tax_query;
		}

		$query = new WP_Query( $args );
	}

	$locations = [];
	foreach ( $query->posts as $post_id ) {
		$data = el_maps_single_data( (int) $post_id );
		if ( $data ) {
			$locations[] = $data;
		}
	}

	return $locations;
}
