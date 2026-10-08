<?php
/**
 * Single page lockdown: every front-end URL except the homepage redirects to the homepage; missing files get a 404.
 */

/**
 * Check whether a request path looks like a missing file
 */
function novavault_is_file_request( $path ) {
	$extension = strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );

	if ( '' === $extension || 1 !== preg_match( '/^[a-z0-9]{1,8}$/', $extension ) ) {
		return false;
	}

	/**
	 * Filter the extensions that are treated as pages (redirected to the homepage) rather than files (404).
	 */
	$page_extensions = (array) apply_filters( 'novavault_page_extensions', [ 'html', 'htm', 'php', 'asp', 'aspx', 'jsp', 'cfm' ] );

	return ! in_array( $extension, $page_extensions, true );
}

/**
 * Answer a request for a missing file with a small plain-text 404
 */
function novavault_send_file_not_found() {
	/**
	 * Filter how long browsers and shared caches may keep a missing-file 404, in seconds. Return 0 to send no cache header.
	 */
	$max_age = absint( apply_filters( 'novavault_missing_file_max_age', HOUR_IN_SECONDS ) );

	status_header( 404 );

	if ( ! headers_sent() ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );

		if ( $max_age > 0 ) {
			header( 'Cache-Control: public, max-age=' . $max_age );
		}
	}

	echo esc_html__( 'Not found', 'novavault' );
	exit;
}

/**
 * Handle every front end request that is not the first page of the homepage.
 */
function novavault_redirect_to_front() {
	global $wp;

	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_customize_preview() || is_robots() || is_favicon() ) {
		return;
	}

	$path = trim( (string) $wp->request, '/' );

	if ( '' === $path && is_front_page() && ! is_paged() && ! is_search() && ! is_feed() ) {
		return;
	}

	/**
	 * Filter whether the current request is allowed to skip the homepage redirect.
	 */
	if ( apply_filters( 'novavault_skip_redirect', false ) ) {
		return;
	}

	if ( novavault_is_file_request( $path ) ) {
		novavault_send_file_not_found();
	}

	/**
	 * Filter the HTTP status used for the homepage redirect.
	 */
	$status = absint( apply_filters( 'novavault_redirect_status', 301 ) );

	/**
	 * Filter how long browsers and shared caches may keep the redirect, in seconds. Return 0 to send no cache header.
	 */
	$max_age = absint( apply_filters( 'novavault_redirect_max_age', DAY_IN_SECONDS ) );

	if ( $max_age > 0 && ! headers_sent() ) {
		header( 'Cache-Control: public, max-age=' . $max_age );
	}

	wp_safe_redirect( home_url( '/' ), $status ? $status : 301, 'NovaVault' );
	exit;
}

/**
 * Remove feed and RSD links from the page head, since those URLs redirect.
 */
function novavault_disable_feed_links() {
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'rsd_link' );
}

/**
 * Remove the X-Pingback header, since pingbacks are closed.
 */
function novavault_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );

	return $headers;
}
