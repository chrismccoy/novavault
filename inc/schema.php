<?php
/**
 * Schema.org JSON-LD for the homepage: WebSite plus an ItemList of downloads.
 */

/**
 * Convert a stored string to plain text for JSON-LD.
 */
function novavault_schema_text( $value ) {
	return trim( wp_strip_all_tags( html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * Build the JSON-LD graph for the homepage.
 */
function novavault_get_schema_graph() {
	$home      = home_url( '/' );
	$limit     = absint( apply_filters( 'novavault_schema_item_limit', 50 ) );
	$downloads = array_slice( novavault_get_downloads(), 0, $limit > 0 ? $limit : 50 );
	$list_name = trim( novavault_get_mod( 'hero_heading' ) . ' ' . novavault_get_mod( 'hero_highlight' ) );
	$items     = [];

	foreach ( $downloads as $index => $download ) {
		$url = '' !== $download['view_url'] ? $download['view_url'] : $download['file_url'];

		$work = array_filter(
			[
				'@type'          => 'CreativeWork',
				'name'           => novavault_schema_text( $download['title'] ),
				'description'    => novavault_schema_text( $download['prose'] ),
				'url'            => '' !== $url ? $url : $home . '#download-' . $download['slug'],
				'encodingFormat' => '' !== $download['mime'] ? $download['mime'] : $download['extension'],
				'contentSize'    => $download['size'],
				'version'        => $download['version'],
				'genre'          => $download['category_name'],
				'dateCreated'    => $download['date'],
			]
		);

		$items[] = [
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'item'     => $work,
		];
	}

	$graph = [
		'@context' => 'https://schema.org',
		'@graph'   => [
			array_filter(
				[
					'@type'       => 'WebSite',
					'@id'         => $home . '#website',
					'url'         => $home,
					'name'        => novavault_schema_text( get_bloginfo( 'name' ) ),
					'description' => novavault_schema_text( get_bloginfo( 'description' ) ),
					'inLanguage'  => get_bloginfo( 'language' ),
				]
			),
			array_filter(
				[
					'@type'           => 'ItemList',
					'@id'             => $home . '#downloads',
					'name'            => novavault_schema_text( '' !== $list_name ? $list_name : get_bloginfo( 'name' ) ),
					'numberOfItems'   => count( novavault_get_downloads() ),
					'itemListElement' => $items,
				]
			),
		],
	];

	/**
	 * Filter the homepage JSON-LD graph before output.
	 */
	return (array) apply_filters( 'novavault_schema_graph', $graph, $downloads );
}

/**
 * Print the JSON-LD script on the homepage.
 */
function novavault_output_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$json = wp_json_encode(
		novavault_get_schema_graph(),
		JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);

	if ( false === $json ) {
		return;
	}

	wp_print_inline_script_tag( $json, [ 'type' => 'application/ld+json' ] );
}
