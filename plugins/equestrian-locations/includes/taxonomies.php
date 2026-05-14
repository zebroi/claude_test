<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'el_register_taxonomies' );

function el_register_taxonomies(): void {

	// Region — top-level geographic grouping
	register_taxonomy( 'el_region', 'equestrian_location', [
		'labels'            => [
			'name'              => 'Регионы',
			'singular_name'     => 'Регион',
			'search_items'      => 'Найти регион',
			'all_items'         => 'Все регионы',
			'edit_item'         => 'Редактировать регион',
			'update_item'       => 'Обновить регион',
			'add_new_item'      => 'Добавить регион',
			'new_item_name'     => 'Название нового региона',
			'menu_name'         => 'Регионы',
		],
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => [ 'slug' => 'region', 'with_front' => false ],
		'query_var'         => true,
	] );

	// City — second-level geographic grouping (64% fill rate; blank entries are skipped on import)
	register_taxonomy( 'el_city', 'equestrian_location', [
		'labels'            => [
			'name'              => 'Города',
			'singular_name'     => 'Город',
			'search_items'      => 'Найти город',
			'all_items'         => 'Все города',
			'edit_item'         => 'Редактировать город',
			'update_item'       => 'Обновить город',
			'add_new_item'      => 'Добавить город',
			'new_item_name'     => 'Название нового города',
			'menu_name'         => 'Города',
		],
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => [ 'slug' => 'city', 'with_front' => false ],
		'query_var'         => true,
	] );

	// Category — mapped from Рубрика (multi-value, e.g. "Спорт / Конный спорт, Отдых и туризм / Туризм")
	register_taxonomy( 'el_category', 'equestrian_location', [
		'labels'            => [
			'name'          => 'Рубрики',
			'singular_name' => 'Рубрика',
			'menu_name'     => 'Рубрики',
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => false,
		'rewrite'           => [ 'slug' => 'category', 'with_front' => false ],
		'query_var'         => true,
	] );

	// Subcategory — mapped from Подрубрика (multi-value)
	register_taxonomy( 'el_subcategory', 'equestrian_location', [
		'labels'            => [
			'name'          => 'Подрубрики',
			'singular_name' => 'Подрубрика',
			'menu_name'     => 'Подрубрики',
		],
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => false,
		'rewrite'           => [ 'slug' => 'subcategory', 'with_front' => false ],
		'query_var'         => true,
	] );
}
