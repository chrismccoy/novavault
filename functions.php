<?php
/**
 * Theme functions and definitions.
 */

define( 'NOVAVAULT_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'NOVAVAULT_POST_TYPE', 'novavault_download' );
define( 'NOVAVAULT_TAXONOMY', 'novavault_download_category' );
define( 'NOVAVAULT_FONT_AWESOME_URL', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css' );
define( 'NOVAVAULT_FONT_AWESOME_SRI', 'sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==' );

if ( ! isset( $content_width ) ) {
	$content_width = 1280;
}

require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/meta-box.php';
require get_template_directory() . '/inc/category-icons.php';
require get_template_directory() . '/inc/icon-picker.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/cache.php';
require get_template_directory() . '/inc/schema.php';
require get_template_directory() . '/inc/rest.php';
require get_template_directory() . '/inc/redirects.php';

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require get_template_directory() . '/inc/demo-data.php';
	require get_template_directory() . '/inc/demo-importer.php';

	add_action( 'admin_menu', 'novavault_demo_register_admin_page' );
	add_action( 'admin_post_novavault_demo_import', 'novavault_demo_handle_import' );
	add_action( 'admin_post_novavault_demo_remove', 'novavault_demo_handle_remove' );
}

add_action( 'after_setup_theme', 'novavault_setup' );
add_action( 'wp_enqueue_scripts', 'novavault_scripts' );
add_action( 'wp_enqueue_scripts', 'novavault_dequeue_block_styles', 100 );
add_filter( 'style_loader_tag', 'novavault_font_awesome_sri', 10, 2 );
add_filter( 'wp_resource_hints', 'novavault_resource_hints', 10, 2 );
add_filter( 'wp_preload_resources', 'novavault_preload_resources' );
add_filter( 'posts_pre_query', 'novavault_skip_main_query', 10, 2 );

add_action( 'init', 'novavault_register_post_type' );
add_action( 'init', 'novavault_register_taxonomy' );
add_action( 'init', 'novavault_register_meta' );
add_action( 'init', 'novavault_register_term_meta' );
add_action( NOVAVAULT_TAXONOMY . '_add_form_fields', 'novavault_category_add_icon_field' );
add_action( NOVAVAULT_TAXONOMY . '_edit_form_fields', 'novavault_category_edit_icon_field' );
add_action( 'created_' . NOVAVAULT_TAXONOMY, 'novavault_save_category_icon' );
add_action( 'edited_' . NOVAVAULT_TAXONOMY, 'novavault_save_category_icon' );
add_action( 'add_meta_boxes_' . NOVAVAULT_POST_TYPE, 'novavault_add_meta_boxes' );
add_action( 'save_post_' . NOVAVAULT_POST_TYPE, 'novavault_save_download_meta', 10, 2 );
add_action( 'admin_enqueue_scripts', 'novavault_admin_scripts' );
add_action( 'admin_enqueue_scripts', 'novavault_icon_picker_enqueue' );
add_action( 'admin_footer', 'novavault_icon_picker_modal' );
add_filter( 'upload_mimes', 'novavault_upload_mimes' );
add_filter( 'wp_check_filetype_and_ext', 'novavault_check_filetype', 10, 5 );
add_filter( 'enter_title_here', 'novavault_title_placeholder', 10, 2 );

add_action( 'customize_register', 'novavault_customize_register' );

add_action( 'save_post_' . NOVAVAULT_POST_TYPE, 'novavault_flush_cache_on_save', 20, 2 );
add_action( 'deleted_post', 'novavault_flush_cache_on_deleted', 10, 2 );
add_action( 'edit_attachment', 'novavault_flush_cache_for_attachment' );
add_action( 'created_' . NOVAVAULT_TAXONOMY, 'novavault_schedule_cache_rebuild' );
add_action( 'edited_' . NOVAVAULT_TAXONOMY, 'novavault_schedule_cache_rebuild' );
add_action( 'delete_' . NOVAVAULT_TAXONOMY, 'novavault_schedule_cache_rebuild' );
add_action( 'update_option_home', 'novavault_schedule_cache_rebuild' );
add_action( 'update_option_siteurl', 'novavault_schedule_cache_rebuild' );
add_action( 'after_switch_theme', 'novavault_delete_cache', 9 );
add_action( 'after_switch_theme', 'novavault_flush_cache' );
add_action( 'switch_theme', 'novavault_delete_cache' );

add_action( 'wp_head', 'novavault_output_schema', 20 );
add_action( 'rest_api_init', 'novavault_register_rest_routes' );

add_action( 'template_redirect', 'novavault_redirect_to_front', 1 );
add_action( 'after_setup_theme', 'novavault_disable_feed_links' );
add_filter( 'wp_sitemaps_enabled', '__return_false' );
add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );
add_filter( 'wp_headers', 'novavault_remove_pingback_header' );
