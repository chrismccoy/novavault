<?php
/**
 * Cache for downloads and filter categories.
 */

/**
 * Delete the cached lists
 */
function novavault_delete_cache() {
	foreach ( novavault_get_cache_keys() as $key ) {
		delete_option( $key );
	}
}

/**
 * Rebuild the cached lists
 */
function novavault_flush_cache() {
	novavault_get_downloads( true );
	novavault_get_filter_terms( true );
}

/**
 * Cache Rebuild
 */
function novavault_schedule_cache_rebuild() {
	if ( false === has_action( 'shutdown', 'novavault_run_scheduled_rebuild' ) ) {
		add_action( 'shutdown', 'novavault_run_scheduled_rebuild' );
	}
}

/**
 * Run the rebuild scheduled by novavault_schedule_cache_rebuild().
 */
function novavault_run_scheduled_rebuild() {
	remove_action( 'shutdown', 'novavault_run_scheduled_rebuild' );
	novavault_flush_cache();
}

/**
 * Schedule a rebuild after a download is saved, skipping autosaves, revisions and new empty drafts.
 */
function novavault_flush_cache_on_save( $post_id, $post ) {
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status ) {
		return;
	}

	novavault_schedule_cache_rebuild();
}

/**
 * Check whether an attachment is the file of a cached download.
 */
function novavault_is_download_file( $attachment_id ) {
	$attachment_id = (int) $attachment_id;

	foreach ( novavault_get_downloads() as $download ) {
		if ( $attachment_id === $download['file_id'] ) {
			return true;
		}
	}

	return false;
}

/**
 * Schedule a rebuild when an attachment used by a download is edited.
 */
function novavault_flush_cache_for_attachment( $attachment_id ) {
	if ( novavault_is_download_file( $attachment_id ) ) {
		novavault_schedule_cache_rebuild();
	}
}

/**
 * Schedule a rebuild after a download, or a file used by one, is permanently deleted.
 */
function novavault_flush_cache_on_deleted( $post_id, $post ) {
	if ( NOVAVAULT_POST_TYPE === $post->post_type ) {
		novavault_schedule_cache_rebuild();
		return;
	}

	if ( 'attachment' === $post->post_type ) {
		novavault_flush_cache_for_attachment( $post_id );
	}
}
