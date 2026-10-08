<?php
/**
 * Helper functions
 */

/**
 * Default values for every Customizer setting, keyed without the novavault_ prefix.
 */
function novavault_get_theme_mod_defaults() {
	static $defaults = [];

	$locale = determine_locale();

	if ( isset( $defaults[ $locale ] ) ) {
		return $defaults[ $locale ];
	}

	$defaults[ $locale ] = [
		'brand_title'    => 'NovaVault',
		'brand_tagline'  => __( 'Premium assets', 'novavault' ),
		'pill_label'     => 'v3.2.1',
		'pill_url'       => '',
		'pill_icon'      => 'fa-brands fa-github',
		'hero_badge'     => __( 'New', 'novavault' ),
		'hero_eyebrow'   => __( '24 files dropped this week', 'novavault' ),
		'hero_heading'   => __( 'Downloads that', 'novavault' ),
		'hero_highlight' => __( 'feel alive.', 'novavault' ),
		'hero_prose'     => __( 'UI kits, 3D packs, reports & video. Blazing CDN, versioned, checksum-verified.', 'novavault' ),
		'stat_1_heading' => '128K',
		'stat_1_prose'   => __( 'Downloads', 'novavault' ),
		'stat_2_heading' => '4.9★',
		'stat_2_prose'   => __( 'Rating', 'novavault' ),
		'stat_3_heading' => '99.99%',
		'stat_3_prose'   => __( 'Uptime', 'novavault' ),
		'footer_note'    => __( 'All checksums verified', 'novavault' ),
		'per_page'       => '60',
	];

	return $defaults[ $locale ];
}

/**
 * Get a NovaVault Customizer value with its default applied.
 */
function novavault_get_mod( $key ) {
	$defaults = novavault_get_theme_mod_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return trim( (string) get_theme_mod( 'novavault_' . $key, $default ) );
}

/**
 * Get a cache-busting version for a theme asset.
 */
function novavault_get_asset_version( $relative_path ) {
	$path = get_template_directory() . '/' . ltrim( $relative_path, '/' );

	return file_exists( $path ) ? (string) filemtime( $path ) : (string) NOVAVAULT_VERSION;
}

/**
 * Icon tile colours available to downloads: gradient stops and the card glow colour.
 */
function novavault_get_icon_colors() {
	static $filtered = null;

	if ( null !== $filtered ) {
		return $filtered;
	}

	$colors = [
		'violet'  => [
			'label' => __( 'Violet', 'novavault' ),
			'from'  => '#8b5cf6',
			'to'    => '#7e22ce',
			'glow'  => '#a78bfa',
		],
		'sky'     => [
			'label' => __( 'Sky', 'novavault' ),
			'from'  => '#38bdf8',
			'to'    => '#1d4ed8',
			'glow'  => '#38bdf8',
		],
		'amber'   => [
			'label' => __( 'Amber', 'novavault' ),
			'from'  => '#fbbf24',
			'to'    => '#ea580c',
			'glow'  => '#fbbf24',
		],
		'rose'    => [
			'label' => __( 'Rose', 'novavault' ),
			'from'  => '#f43f5e',
			'to'    => '#b91c1c',
			'glow'  => '#fb7185',
		],
		'emerald' => [
			'label' => __( 'Emerald', 'novavault' ),
			'from'  => '#34d399',
			'to'    => '#0f766e',
			'glow'  => '#34d399',
		],
		'indigo'  => [
			'label' => __( 'Indigo', 'novavault' ),
			'from'  => '#6366f1',
			'to'    => '#6d28d9',
			'glow'  => '#818cf8',
		],
		'fuchsia' => [
			'label' => __( 'Fuchsia', 'novavault' ),
			'from'  => '#d946ef',
			'to'    => '#be185d',
			'glow'  => '#e879f9',
		],
		'teal'    => [
			'label' => __( 'Teal', 'novavault' ),
			'from'  => '#2dd4bf',
			'to'    => '#0e7490',
			'glow'  => '#2dd4bf',
		],
		'orange'  => [
			'label' => __( 'Orange', 'novavault' ),
			'from'  => '#fb923c',
			'to'    => '#dc2626',
			'glow'  => '#fb923c',
		],
		'lime'    => [
			'label' => __( 'Lime', 'novavault' ),
			'from'  => '#a3e635',
			'to'    => '#15803d',
			'glow'  => '#a3e635',
		],
		'cyan'    => [
			'label' => __( 'Cyan', 'novavault' ),
			'from'  => '#22d3ee',
			'to'    => '#0369a1',
			'glow'  => '#22d3ee',
		],
		'pink'    => [
			'label' => __( 'Pink', 'novavault' ),
			'from'  => '#ec4899',
			'to'    => '#be123c',
			'glow'  => '#f472b6',
		],
	];

	/**
	 * Filter the icon tile colours offered in the download meta box.
	 */
	$filtered = (array) apply_filters( 'novavault_icon_colors', $colors );

	return $filtered;
}

/**
 * Sanitize an icon colour slug against the colour list.
 */
function novavault_sanitize_icon_color( $value ) {
	$colors = novavault_get_icon_colors();
	$value  = sanitize_key( (string) $value );

	if ( isset( $colors[ $value ] ) ) {
		return $value;
	}

	$keys = array_keys( $colors );

	return isset( $keys[0] ) ? (string) $keys[0] : '';
}

/**
 * Convert a #rrggbb colour to an rgba() string.
 */
function novavault_hex_to_rgba( $hex, $alpha ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 1 !== preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
		return 'rgba(255, 255, 255, ' . $alpha . ')';
	}

	return sprintf( 'rgba(%d, %d, %d, %s)', hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

/**
 * CSS custom properties for a card in the given icon colour.
 */
function novavault_get_card_style( $slug ) {
	$colors = novavault_get_icon_colors();
	$color  = $colors[ novavault_sanitize_icon_color( $slug ) ];

	return sprintf(
		'--glow:%1$s;--glow-soft:%2$s;--glow-strong:%3$s;--tile-from:%4$s;--tile-to:%5$s;--tile-shadow:%6$s',
		$color['glow'],
		novavault_hex_to_rgba( $color['glow'], '0.22' ),
		novavault_hex_to_rgba( $color['glow'], '0.7' ),
		$color['from'],
		$color['to'],
		novavault_hex_to_rgba( $color['from'], '0.4' )
	);
}

/**
 * Badge colours for the download label.
 */
function novavault_get_label_colors() {
	static $filtered = null;

	if ( null !== $filtered ) {
		return $filtered;
	}

	$colors = [
		'white'   => [
			'label' => __( 'White', 'novavault' ),
			'from'  => '#ffffff',
			'to'    => '#ffffff',
		],
		'amber'   => [
			'label' => __( 'Amber', 'novavault' ),
			'from'  => '#fcd34d',
			'to'    => '#fb923c',
		],
		'sky'     => [
			'label' => __( 'Sky', 'novavault' ),
			'from'  => '#7dd3fc',
			'to'    => '#67e8f9',
		],
		'emerald' => [
			'label' => __( 'Emerald', 'novavault' ),
			'from'  => '#6ee7b7',
			'to'    => '#bef264',
		],
		'pink'    => [
			'label' => __( 'Pink', 'novavault' ),
			'from'  => '#e879f9',
			'to'    => '#f472b6',
		],
		'violet'  => [
			'label' => __( 'Violet', 'novavault' ),
			'from'  => '#c4b5fd',
			'to'    => '#d8b4fe',
		],
	];

	/**
	 * Filter the label badge colours offered in the download meta box.
	 */
	$filtered = (array) apply_filters( 'novavault_label_colors', $colors );

	return $filtered;
}

/**
 * Sanitize a label colour slug against the label colour list.
 */
function novavault_sanitize_label_color( $value ) {
	$colors = novavault_get_label_colors();
	$value  = sanitize_key( (string) $value );

	if ( isset( $colors[ $value ] ) ) {
		return $value;
	}

	$keys = array_keys( $colors );

	return isset( $keys[0] ) ? (string) $keys[0] : '';
}

/**
 * Inline background style for a label badge.
 */
function novavault_get_label_style( $slug ) {
	$colors = novavault_get_label_colors();
	$color  = $colors[ novavault_sanitize_label_color( $slug ) ];

	return sprintf( 'background-image:linear-gradient(to right,%1$s,%2$s)', $color['from'], $color['to'] );
}

/**
 * Sanitize a URL for storage.
 */
function novavault_sanitize_url( $value ) {
	return esc_url_raw( trim( (string) $value ) );
}

/**
 * Sanitize a Font Awesome class string
 */
function novavault_sanitize_icon_class( $value ) {
	$value = strtolower( trim( preg_replace( '/\s+/', ' ', (string) $value ) ) );

	if ( 1 === preg_match( '/^fa-[a-z0-9-]+$/', $value ) && ! in_array( $value, [ 'fa-solid', 'fa-regular', 'fa-brands' ], true ) ) {
		$value = 'fa-solid ' . $value;
	}

	if ( 1 === preg_match( '/^fa-(solid|regular|brands) fa-[a-z0-9-]+$/', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * Sanitize a file extension
 */
function novavault_sanitize_extension( $value ) {
	$value = strtolower( (string) $value );
	$value = preg_replace( '/[^a-z0-9]/', '', $value );

	return substr( (string) $value, 0, 10 );
}

/**
 * Format an extension for display, e.g. "fig" becomes ".FIG".
 */
function novavault_format_extension( $extension ) {
	return '' === $extension ? '' : '.' . strtoupper( $extension );
}

/**
 * Format a version for display, e.g. "4.2.0" becomes "v4.2.0".
 */
function novavault_format_version( $version ) {
	$version = trim( (string) $version );

	if ( '' !== $version && ctype_digit( substr( $version, 0, 1 ) ) ) {
		return 'v' . $version;
	}

	return $version;
}

/**
 * Get the extension of an attachment's file.
 */
function novavault_get_file_extension( $file_id ) {
	$path = $file_id ? get_attached_file( $file_id ) : '';

	if ( ! $path ) {
		return '';
	}

	return novavault_sanitize_extension( pathinfo( $path, PATHINFO_EXTENSION ) );
}

/**
 * Get a human-readable size for an attachment's file.
 */
function novavault_get_file_size_label( $file_id ) {
	if ( ! $file_id ) {
		return '';
	}

	$meta = wp_get_attachment_metadata( $file_id );
	$size = ( is_array( $meta ) && ! empty( $meta['filesize'] ) ) ? (int) $meta['filesize'] : 0;

	if ( 0 === $size ) {
		$path = get_attached_file( $file_id );
		$size = ( $path && file_exists( $path ) ) ? (int) filesize( $path ) : 0;
	}

	if ( 0 === $size ) {
		return '';
	}

	$label = size_format( $size, $size >= GB_IN_BYTES ? 1 : 0 );

	return $label ? (string) $label : '';
}

/**
 * Lowercase a string with multibyte support when available.
 */
function novavault_lowercase( $value ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $value, 'UTF-8' ) : strtolower( $value );
}

/**
 * Build the display data for one download.
 */
function novavault_build_download( $post ) {
	$file_id   = (int) get_post_meta( $post->ID, '_novavault_file_id', true );
	$file_url  = $file_id ? (string) wp_get_attachment_url( $file_id ) : '';
	$extension = novavault_sanitize_extension( get_post_meta( $post->ID, '_novavault_extension', true ) );
	$size      = trim( (string) get_post_meta( $post->ID, '_novavault_size', true ) );
	$icon      = novavault_sanitize_icon_class( get_post_meta( $post->ID, '_novavault_icon', true ) );
	$terms     = get_the_terms( $post, NOVAVAULT_TAXONOMY );
	$term      = ( is_array( $terms ) && isset( $terms[0] ) ) ? $terms[0] : null;

	if ( '' === $extension ) {
		$extension = novavault_get_file_extension( $file_id );
	}

	if ( '' === $size ) {
		$size = novavault_get_file_size_label( $file_id );
	}

	$download = [
		'id'            => (int) $post->ID,
		'file_id'       => $file_id,
		'slug'          => (string) $post->post_name,
		'title'         => get_the_title( $post ),
		'prose'         => (string) get_post_meta( $post->ID, '_novavault_prose', true ),
		'file_url'      => $file_url,
		'mime'          => $file_id ? (string) get_post_mime_type( $file_id ) : '',
		'view_url'      => (string) get_post_meta( $post->ID, '_novavault_view_url', true ),
		'size'          => $size,
		'version'       => (string) get_post_meta( $post->ID, '_novavault_version', true ),
		'extension'     => $extension,
		'label'         => (string) get_post_meta( $post->ID, '_novavault_label', true ),
		'downloads'     => (string) get_post_meta( $post->ID, '_novavault_downloads', true ),
		'icon'          => '' !== $icon ? $icon : 'fa-solid fa-file',
		'color'         => novavault_sanitize_icon_color( get_post_meta( $post->ID, '_novavault_icon_color', true ) ),
		'label_color'   => novavault_sanitize_label_color( get_post_meta( $post->ID, '_novavault_label_color', true ) ),
		'category_slug' => $term ? (string) $term->slug : '',
		'category_name' => $term ? (string) $term->name : '',
		'date'          => (string) get_post_time( 'c', true, $post ),
	];

	$download['search'] = novavault_lowercase(
		implode(
			' ',
			array_filter(
				[
					$download['prose'],
					$download['extension'],
					$download['label'],
					$download['version'],
					$download['category_name'],
				]
			)
		)
	);

	if ( '' === $download['slug'] ) {
		$download['slug'] = 'download-' . $download['id'];
	}

	return $download;
}

/**
 * Option names that hold the cached lists.
 */
function novavault_get_cache_keys() {
	return [ 'novavault_downloads_cache', 'novavault_filter_terms_cache' ];
}

/**
 * Get the attachment ID stored on a download.
 */
function novavault_get_download_file_id( $post ) {
	return (int) get_post_meta( $post->ID, '_novavault_file_id', true );
}

/**
 * Load the cached download list and its version, rebuilding it when missing
 */
function novavault_get_downloads_cache( $refresh = false ) {
	static $cache = null;

	if ( ! $refresh ) {
		if ( null !== $cache ) {
			return $cache;
		}

		$stored = get_option( 'novavault_downloads_cache' );

		if ( is_array( $stored ) && isset( $stored['version'], $stored['items'] ) && is_array( $stored['items'] ) ) {
			$cache = $stored;

			return $cache;
		}
	}

	/**
	 * Filter the maximum number of downloads listed on the homepage.
	 */
	$limit = absint( apply_filters( 'novavault_downloads_limit', 500 ) );

	$posts = get_posts(
		[
			'post_type'        => NOVAVAULT_POST_TYPE,
			'post_status'      => 'publish',
			'numberposts'      => $limit > 0 ? $limit : 500,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'no_found_rows'    => true,
			'suppress_filters' => false,
		]
	);

	$file_ids = array_unique( array_filter( array_map( 'novavault_get_download_file_id', $posts ) ) );

	if ( ! empty( $file_ids ) ) {
		_prime_post_caches( $file_ids, false, true );
	}

	$items = array_map( 'novavault_build_download', $posts );
	$cache = [
		'version' => substr( md5( (string) wp_json_encode( $items ) ), 0, 12 ),
		'items'   => $items,
	];

	update_option( 'novavault_downloads_cache', $cache, false );

	return $cache;
}

/**
 * Get every published download.
 */
function novavault_get_downloads( $refresh = false ) {
	return novavault_get_downloads_cache( $refresh )['items'];
}

/**
 * Get the version of the cached download list. Changes whenever any card data changes.
 */
function novavault_get_downloads_version() {
	return substr( md5( novavault_get_downloads_cache()['version'] . '|' . novavault_get_downloads_per_page() ), 0, 12 );
}

/**
 * Page sizes the cards endpoint accepts
 */
function novavault_get_allowed_page_sizes() {
	return array_values( array_unique( [ novavault_get_downloads_per_page(), 100 ] ) );
}

/**
 * Number of cards rendered with the page; the rest load through the REST endpoint.
 */
function novavault_get_downloads_per_page() {
	$per_page = novavault_sanitize_per_page( novavault_get_mod( 'per_page' ) );

	/**
	 * Filter how many download cards are rendered per page or per "Load more" request.
	 */
	$per_page = absint( apply_filters( 'novavault_downloads_per_page', $per_page ) );

	return max( 1, min( 100, $per_page ) );
}

function novavault_sanitize_per_page( $value ) {
	$value = is_numeric( $value ) ? (int) $value : 0;

	return $value > 0 ? min( 100, $value ) : 60;
}

/**
 * Get the download categories that have published downloads
 */
function novavault_get_filter_terms( $refresh = false ) {
	static $terms = null;

	if ( ! $refresh ) {
		if ( null !== $terms ) {
			return $terms;
		}

		$cached = get_option( 'novavault_filter_terms_cache' );

		if ( is_array( $cached ) ) {
			$terms = $cached;

			return $terms;
		}
	}

	$found = get_terms(
		[
			'taxonomy'   => NOVAVAULT_TAXONOMY,
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		]
	);

	$terms = [];

	if ( ! is_wp_error( $found ) ) {
		foreach ( $found as $term ) {
			$terms[] = [
				'slug' => (string) $term->slug,
				'name' => (string) $term->name,
				'icon' => novavault_sanitize_icon_class( get_term_meta( $term->term_id, 'novavault_icon', true ) ),
			];
		}
	}

	update_option( 'novavault_filter_terms_cache', $terms, false );

	return $terms;
}

/**
 * Get the stat cards that have content.
 */
function novavault_get_stats() {
	$stats = [];

	foreach ( [ 1, 2, 3 ] as $index ) {
		$heading = novavault_get_mod( 'stat_' . $index . '_heading' );
		$prose   = novavault_get_mod( 'stat_' . $index . '_prose' );

		if ( '' !== $heading || '' !== $prose ) {
			$stats[] = [
				'heading' => $heading,
				'prose'   => $prose,
			];
		}
	}

	return $stats;
}

/**
 * Get the grid classes for the stats row based on how many stats are shown.
 */
function novavault_get_stats_grid_classes( $count ) {
	if ( 1 === $count ) {
		return 'grid-cols-1 max-w-[14rem]';
	}

	if ( 2 === $count ) {
		return 'grid-cols-2 max-w-md';
	}

	return 'grid-cols-3 max-w-2xl';
}

/**
 * Extra upload types needed for the download formats
 */
function novavault_get_allowed_upload_types() {
	$types = [
		'fig'    => 'application/octet-stream',
		'blend'  => 'application/x-blender',
		'mkv'    => 'video/x-matroska',
		'sketch' => 'application/octet-stream',
		'zip'    => 'application/zip',
		'psd'    => 'image/vnd.adobe.photoshop',
	];

	/**
	 * Filter the extra upload types allowed for downloads.
	 */
	return (array) apply_filters( 'novavault_allowed_mimes', $types );
}
