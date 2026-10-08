<?php
/**
 * Theme setup and front-end asset loading.
 */

/**
 * Register theme supports and load translations.
 */
function novavault_setup() {
	load_theme_textdomain( 'novavault', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);
}

/**
 * Enqueue front-end styles and scripts.
 */
function novavault_scripts() {
	wp_enqueue_style(
		'novavault-style',
		get_template_directory_uri() . '/assets/css/theme.css',
		[],
		novavault_get_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_style( 'novavault-font-awesome', NOVAVAULT_FONT_AWESOME_URL, [], null );

	if ( is_front_page() ) {
		wp_enqueue_script(
			'novavault-downloads',
			get_template_directory_uri() . '/assets/js/downloads.js',
			[],
			novavault_get_asset_version( 'assets/js/downloads.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'novavault-downloads',
			'novavaultDownloads',
			[
				'restUrl' => rest_url( 'novavault/v1/cards' ),
				'perPage' => novavault_get_downloads_per_page(),
				'maxPage' => max( novavault_get_allowed_page_sizes() ),
				'total'   => count( novavault_get_downloads() ),
				'version' => novavault_get_downloads_version(),
				'strings' => [
					'results'  => __( 'Downloads shown: %d', 'novavault' ),
					'started'  => __( 'Download started', 'novavault' ),
					'onItsWay' => __( '%s is on its way to your device.', 'novavault' ),
					'starting' => __( 'Starting…', 'novavault' ),
					'download' => __( 'Download', 'novavault' ),
				],
			]
		);
	}
}

/**
 * Remove block editor styles on the front end. The theme renders no blocks.
 */
function novavault_dequeue_block_styles() {
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
}

/**
 * Preload Font Awesome CDN early.
 */
function novavault_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = [
			'href'        => 'https://cdnjs.cloudflare.com',
			'crossorigin' => 'anonymous',
		];
	}

	return $urls;
}

/**
 * Preload the Latin subset of the self-hosted font.
 */
function novavault_preload_resources( $resources ) {
	$resources[] = [
		'href'        => get_template_directory_uri() . '/assets/fonts/plus-jakarta-sans-latin.woff2',
		'as'          => 'font',
		'type'        => 'font/woff2',
		'crossorigin' => 'anonymous',
	];

	return $resources;
}

/**
 * Skip Posts on the main blog query
 */
function novavault_skip_main_query( $posts, $query ) {
	if ( null !== $posts || is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return $posts;
	}

	return [];
}

/**
 * Add Integrity attributes to the Font Awesome stylesheet tag.
 */
function novavault_font_awesome_sri( $html, $handle ) {
	if ( 'novavault-font-awesome' !== $handle ) {
		return $html;
	}

	$attributes = sprintf(
		' integrity="%s" crossorigin="anonymous" referrerpolicy="no-referrer" href=',
		esc_attr( NOVAVAULT_FONT_AWESOME_SRI )
	);

	return preg_replace( '/\shref=/', $attributes, $html, 1 );
}
