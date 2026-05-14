<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'el_register_post_type' );

function el_register_post_type(): void {
	register_post_type( 'equestrian_location', [
		'labels'             => [
			'name'               => 'Площадки',
			'singular_name'      => 'Площадка',
			'add_new'            => 'Добавить площадку',
			'add_new_item'       => 'Добавить новую площадку',
			'edit_item'          => 'Редактировать площадку',
			'new_item'           => 'Новая площадка',
			'view_item'          => 'Посмотреть площадку',
			'search_items'       => 'Найти площадку',
			'not_found'          => 'Площадки не найдены',
			'not_found_in_trash' => 'Площадок в корзине нет',
			'all_items'          => 'Все площадки',
			'menu_name'          => 'Площадки',
		],
		'public'             => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-location',
		'menu_position'      => 5,
		'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'has_archive'        => 'location',
		'rewrite'            => [ 'slug' => 'location', 'with_front' => false ],
		'query_var'          => true,
	] );
}
