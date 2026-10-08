<?php
/**
 * REST endpoint that returns rendered download cards for "Load more" and for filtering past the first page.
 */

/**
 * Register the novavault/v1/cards route.
 */
function novavault_register_rest_routes() {
	register_rest_route(
		'novavault/v1',
		'/cards',
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'novavault_rest_get_cards',
			'permission_callback' => '__return_true',
			'args'                => [
				'offset'   => [
					'type'    => 'integer',
					'default' => 0,
					'minimum' => 0,
				],
				'per_page' => [
					'type'    => 'integer',
					'default' => novavault_get_downloads_per_page(),
					'minimum' => 1,
					'maximum' => 100,
				],
				'v'        => [
					'type'    => 'string',
					'default' => '',
					'pattern' => '^[a-f0-9]{0,32}$',
				],
			],
		]
	);
}

/**
 * Return one page of rendered cards.
 */
function novavault_rest_get_cards( $request ) {
	$cache     = novavault_get_downloads_cache();
	$downloads = $cache['items'];
	$total     = count( $downloads );
	$offset    = (int) $request->get_param( 'offset' );
	$per_page  = (int) $request->get_param( 'per_page' );
	$version   = (string) $request->get_param( 'v' );
	$current   = novavault_get_downloads_version();

	if ( '' !== $version && $version !== $current ) {
		return new WP_Error(
			'novavault_stale_list',
			__( 'The download list has changed. Reload the list.', 'novavault' ),
			[
				'status'  => 409,
				'version' => $current,
				'total'   => $total,
			]
		);
	}

	if ( ! in_array( $per_page, novavault_get_allowed_page_sizes(), true ) ) {
		return new WP_Error(
			'novavault_invalid_page_size',
			__( 'Unsupported page size.', 'novavault' ),
			[ 'status' => 400 ]
		);
	}

	if ( $offset > $total ) {
		return new WP_Error(
			'novavault_offset_out_of_range',
			__( 'Offset is past the end of the download list.', 'novavault' ),
			[
				'status' => 400,
				'total'  => $total,
			]
		);
	}

	$slice  = array_slice( $downloads, $offset, $per_page );
	$loaded = $offset + count( $slice );

	ob_start();
	novavault_the_cards( $slice );
	$html = (string) ob_get_clean();

	$response = new WP_REST_Response(
		[
			'html'    => $html,
			'total'   => $total,
			'next'    => ( ! empty( $slice ) && $loaded < $total ) ? $loaded : null,
			'version' => $current,
		]
	);

	if ( '' !== $version ) {
		/**
		 * Filter how long shared caches may keep a versioned cards response, in seconds.
		 */
		$max_age = absint( apply_filters( 'novavault_rest_cards_versioned_max_age', DAY_IN_SECONDS ) );
	} else {
		/**
		 * Filter how long browsers and shared caches may keep an unversioned cards response, in seconds.
		 */
		$max_age = absint( apply_filters( 'novavault_rest_cards_max_age', 5 * MINUTE_IN_SECONDS ) );
	}

	$response->header( 'Cache-Control', 'public, max-age=' . $max_age );

	return $response;
}
