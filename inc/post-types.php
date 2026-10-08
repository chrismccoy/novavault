<?php
/**
 * Download post type and download category taxonomy.
 */

/**
 * Register the download post type.
 */
function novavault_register_post_type() {
	$labels = [
		'name'                  => _x( 'Downloads', 'post type general name', 'novavault' ),
		'singular_name'         => _x( 'Download', 'post type singular name', 'novavault' ),
		'menu_name'             => _x( 'Downloads', 'admin menu', 'novavault' ),
		'name_admin_bar'        => _x( 'Download', 'add new on admin bar', 'novavault' ),
		'add_new'               => _x( 'Add New', 'download', 'novavault' ),
		'add_new_item'          => __( 'Add New Download', 'novavault' ),
		'new_item'              => __( 'New Download', 'novavault' ),
		'edit_item'             => __( 'Edit Download', 'novavault' ),
		'view_item'             => __( 'View Download', 'novavault' ),
		'all_items'             => __( 'All Downloads', 'novavault' ),
		'search_items'          => __( 'Search Downloads', 'novavault' ),
		'not_found'             => __( 'No downloads found.', 'novavault' ),
		'not_found_in_trash'    => __( 'No downloads found in Trash.', 'novavault' ),
		'filter_items_list'     => __( 'Filter downloads list', 'novavault' ),
		'items_list_navigation' => __( 'Downloads list navigation', 'novavault' ),
		'items_list'            => __( 'Downloads list', 'novavault' ),
		'item_published'        => __( 'Download published.', 'novavault' ),
		'item_updated'          => __( 'Download updated.', 'novavault' ),
	];

	register_post_type(
		NOVAVAULT_POST_TYPE,
		[
			'labels'              => $labels,
			'description'         => __( 'Files listed on the homepage.', 'novavault' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => false,
			'menu_position'       => 20,
			'menu_icon'           => 'dashicons-download',
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'supports'            => [ 'title' ],
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'can_export'          => true,
			'delete_with_user'    => false,
		]
	);
}

/**
 * Register the download category taxonomy.
 */
function novavault_register_taxonomy() {
	$labels = [
		'name'                       => _x( 'Download Categories', 'taxonomy general name', 'novavault' ),
		'singular_name'              => _x( 'Download Category', 'taxonomy singular name', 'novavault' ),
		'menu_name'                  => __( 'Categories', 'novavault' ),
		'all_items'                  => __( 'All Categories', 'novavault' ),
		'edit_item'                  => __( 'Edit Category', 'novavault' ),
		'view_item'                  => __( 'View Category', 'novavault' ),
		'update_item'                => __( 'Update Category', 'novavault' ),
		'add_new_item'               => __( 'Add New Category', 'novavault' ),
		'new_item_name'              => __( 'New Category Name', 'novavault' ),
		'search_items'               => __( 'Search Categories', 'novavault' ),
		'popular_items'              => __( 'Popular Categories', 'novavault' ),
		'separate_items_with_commas' => __( 'Separate categories with commas', 'novavault' ),
		'add_or_remove_items'        => __( 'Add or remove categories', 'novavault' ),
		'choose_from_most_used'      => __( 'Choose from the most used categories', 'novavault' ),
		'not_found'                  => __( 'No categories found.', 'novavault' ),
		'back_to_items'              => __( '&larr; Back to Categories', 'novavault' ),
	];

	register_taxonomy(
		NOVAVAULT_TAXONOMY,
		[ NOVAVAULT_POST_TYPE ],
		[
			'labels'             => $labels,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => false,
			'show_tagcloud'      => false,
			'show_in_quick_edit' => false,
			'show_admin_column'  => true,
			'meta_box_cb'        => false,
			'hierarchical'       => false,
			'rewrite'            => false,
			'query_var'          => false,
		]
	);
}
