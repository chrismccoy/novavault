<?php
/**
 * Demo content importer
 */

/**
 * Meta key that marks demo posts, attachments and terms.
 */
const NOVAVAULT_DEMO_META = '_novavault_demo';

/**
 * Option that stores the Customizer values replaced by the import.
 */
const NOVAVAULT_DEMO_BACKUP_OPTION = 'novavault_demo_theme_mods_backup';

/**
 * Count the demo content currently installed.
 */
function novavault_demo_status() {
	$downloads = get_posts(
		[
			'post_type'   => NOVAVAULT_POST_TYPE,
			'post_status' => 'any',
			'numberposts' => 500,
			'fields'      => 'ids',
			'meta_key'    => NOVAVAULT_DEMO_META,
		]
	);
	$files     = get_posts(
		[
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 500,
			'fields'      => 'ids',
			'meta_key'    => NOVAVAULT_DEMO_META,
		]
	);
	$terms     = get_terms(
		[
			'taxonomy'   => NOVAVAULT_TAXONOMY,
			'hide_empty' => false,
			'fields'     => 'ids',
			'meta_key'   => NOVAVAULT_DEMO_META,
		]
	);

	return [
		'downloads'  => count( $downloads ),
		'files'      => count( $files ),
		'categories' => is_wp_error( $terms ) ? 0 : count( $terms ),
		'customizer' => false !== get_option( NOVAVAULT_DEMO_BACKUP_OPTION ),
	];
}

/**
 * Whether any demo content is installed.
 */
function novavault_demo_is_installed() {
	$status = novavault_demo_status();

	return $status['downloads'] > 0 || $status['files'] > 0 || $status['categories'] > 0 || $status['customizer'];
}

/**
 * Allow every demo file type during the import, whatever the current user's capabilities.
 */
function novavault_demo_allow_mimes( $mimes ) {
	foreach ( novavault_get_allowed_upload_types() as $extension => $mime ) {
		if ( ! isset( $mimes[ $extension ] ) ) {
			$mimes[ $extension ] = $mime;
		}
	}

	return $mimes;
}

/**
 * Build the bytes for a placeholder file.
 */
function novavault_demo_file_contents( $extension ) {
	$notice = sprintf( __( 'NovaVault demo placeholder (.%s). This is not a real product file.', 'novavault' ), $extension );

	if ( 'csv' === $extension ) {
		return "creator_id,country,tool,monthly_downloads\n1001,NL,Figma,42\n1002,US,Blender,17\n1003,JP,Ableton,8\n";
	}

	if ( 'pdf' === $extension ) {
		$text    = '(' . str_replace( [ '\\', '(', ')' ], [ '\\\\', '\\(', '\\)' ], $notice ) . ')';
		$stream  = 'BT /F1 14 Tf 72 720 Td ' . $text . ' Tj ET';
		$objects = [
			'<< /Type /Catalog /Pages 2 0 R >>',
			'<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
			'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
			'<< /Length ' . strlen( $stream ) . " >>\nstream\n" . $stream . "\nendstream",
			'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
		];
		$pdf     = "%PDF-1.4\n";
		$offsets = [];

		foreach ( $objects as $index => $object ) {
			$offsets[] = strlen( $pdf );
			$pdf      .= ( $index + 1 ) . " 0 obj\n" . $object . "\nendobj\n";
		}

		$xref = strlen( $pdf );
		$pdf .= 'xref' . "\n0 " . ( count( $objects ) + 1 ) . "\n0000000000 65535 f \n";

		foreach ( $offsets as $offset ) {
			$pdf .= sprintf( "%010d 00000 n \n", $offset );
		}

		return $pdf . 'trailer << /Size ' . ( count( $objects ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";
	}

	if ( 'zip' === $extension && class_exists( 'ZipArchive' ) ) {
		$path = wp_tempnam( 'novavault-demo.zip' );
		$zip  = new ZipArchive();

		if ( $path && true === $zip->open( $path, ZipArchive::OVERWRITE ) ) {
			$zip->addFromString( 'README.txt', $notice . "\n" );
			$zip->close();
			$contents = (string) file_get_contents( $path );
			wp_delete_file( $path );

			return $contents;
		}
	}

	return $notice . "\n";
}

/**
 * Create the shared placeholder attachments.
 */
function novavault_demo_create_files() {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$ids = [];

	add_filter( 'upload_mimes', 'novavault_demo_allow_mimes' );

	foreach ( novavault_demo_get_file_types() as $extension ) {
		$name   = 'novavault-demo-' . $extension . '.' . $extension;
		$upload = wp_upload_bits( $name, null, novavault_demo_file_contents( $extension ) );

		if ( ! empty( $upload['error'] ) ) {
			remove_filter( 'upload_mimes', 'novavault_demo_allow_mimes' );

			return new WP_Error( 'novavault_demo_upload', sprintf( __( 'Could not create %1$s: %2$s', 'novavault' ), $name, $upload['error'] ) );
		}

		$type = wp_check_filetype( $upload['file'] );
		$id   = wp_insert_attachment(
			[
				'post_title'     => sprintf( __( 'Demo file (%s)', 'novavault' ), strtoupper( $extension ) ),
				'post_mime_type' => $type['type'] ? $type['type'] : 'application/octet-stream',
				'post_status'    => 'inherit',
				'guid'           => $upload['url'],
			],
			$upload['file'],
			0,
			true
		);

		if ( is_wp_error( $id ) ) {
			remove_filter( 'upload_mimes', 'novavault_demo_allow_mimes' );
			return $id;
		}

		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		update_post_meta( $id, NOVAVAULT_DEMO_META, 1 );

		$ids[ $extension ] = (int) $id;
	}

	remove_filter( 'upload_mimes', 'novavault_demo_allow_mimes' );

	return $ids;
}

/**
 * Create the demo categories, reusing categories that already exist with the same slug.
 */
function novavault_demo_create_categories() {
	$ids = [];

	foreach ( novavault_demo_get_categories() as $slug => $name ) {
		$existing = get_term_by( 'slug', $slug, NOVAVAULT_TAXONOMY );

		if ( $existing instanceof WP_Term ) {
			$ids[ $slug ] = (int) $existing->term_id;
			continue;
		}

		$term = wp_insert_term( $name, NOVAVAULT_TAXONOMY, [ 'slug' => $slug ] );

		if ( is_wp_error( $term ) ) {
			return $term;
		}

		add_term_meta( (int) $term['term_id'], NOVAVAULT_DEMO_META, 1, true );

		$icons = novavault_demo_get_category_icons();

		if ( isset( $icons[ $slug ] ) ) {
			update_term_meta( (int) $term['term_id'], 'novavault_icon', $icons[ $slug ] );
		}

		$ids[ $slug ] = (int) $term['term_id'];
	}

	return $ids;
}

/**
 * Save the demo Customizer values, keeping a backup of the values they replace.
 */
function novavault_demo_apply_customizer() {
	$values = novavault_demo_get_customizer();

	if ( false === get_option( NOVAVAULT_DEMO_BACKUP_OPTION ) ) {
		$backup = [
			'saved'   => [],
			'missing' => [],
		];

		foreach ( array_keys( $values ) as $key ) {
			$current = get_theme_mod( 'novavault_' . $key, null );

			if ( null === $current ) {
				$backup['missing'][] = $key;
			} else {
				$backup['saved'][ $key ] = $current;
			}
		}

		update_option( NOVAVAULT_DEMO_BACKUP_OPTION, $backup, false );
	}

	foreach ( $values as $key => $value ) {
		set_theme_mod( 'novavault_' . $key, $value );
	}
}

/**
 * Put back the Customizer values saved before the import.
 */
function novavault_demo_restore_customizer() {
	$backup = get_option( NOVAVAULT_DEMO_BACKUP_OPTION );

	if ( ! is_array( $backup ) ) {
		return;
	}

	foreach ( (array) ( $backup['saved'] ?? [] ) as $key => $value ) {
		set_theme_mod( 'novavault_' . $key, $value );
	}

	foreach ( (array) ( $backup['missing'] ?? [] ) as $key ) {
		remove_theme_mod( 'novavault_' . $key );
	}

	delete_option( NOVAVAULT_DEMO_BACKUP_OPTION );
}

/**
 * Import the demo catalog.
 */
function novavault_demo_import( $replace = false ) {
	if ( novavault_demo_is_installed() ) {
		if ( ! $replace ) {
			return new WP_Error( 'novavault_demo_exists', __( 'Demo content is already installed. Remove it first, or choose "Replace".', 'novavault' ) );
		}

		novavault_demo_remove( false );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 );
	}

	wp_defer_term_counting( true );

	$terms = novavault_demo_create_categories();
	$files = is_wp_error( $terms ) ? $terms : novavault_demo_create_files();

	if ( is_wp_error( $files ) ) {
		wp_defer_term_counting( false );
		novavault_demo_remove( false );

		return $files;
	}

	$downloads = novavault_demo_get_downloads();
	$now       = time();
	$created   = 0;

	foreach ( $downloads as $index => $item ) {
		$slug    = sanitize_title( $item['title'] );
		$post_id = wp_insert_post(
			[
				'post_type'     => NOVAVAULT_POST_TYPE,
				'post_status'   => 'publish',
				'post_title'    => $item['title'],
				'post_name'     => $slug,
				'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $now - ( $index + 1 ) * 7 * HOUR_IN_SECONDS ),
				'meta_input'    => array_filter(
					[
						NOVAVAULT_DEMO_META      => 1,
						'_novavault_file_id'     => ( '' !== $item['file'] && isset( $files[ $item['file'] ] ) ) ? $files[ $item['file'] ] : 0,
						'_novavault_prose'       => $item['prose'],
						'_novavault_view_url'    => $item['view'] ? 'https://example.com/demo/' . $slug : '',
						'_novavault_size'        => $item['size'],
						'_novavault_version'     => $item['version'],
						'_novavault_extension'   => $item['ext'],
						'_novavault_label'       => $item['label'],
						'_novavault_label_color' => '' !== $item['label'] ? novavault_demo_get_label_color( $item['label'] ) : '',
						'_novavault_downloads'   => $item['downloads'],
						'_novavault_icon'        => $item['icon'],
						'_novavault_icon_color'  => $item['color'],
					]
				),
			],
			true
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		if ( isset( $terms[ $item['cat'] ] ) ) {
			wp_set_object_terms( $post_id, [ $terms[ $item['cat'] ] ], NOVAVAULT_TAXONOMY );
		}

		++$created;
	}

	wp_defer_term_counting( false );
	novavault_demo_apply_customizer();

	novavault_schedule_cache_rebuild();

	return [
		'downloads'  => $created,
		'files'      => count( $files ),
		'categories' => count( novavault_demo_get_categories() ),
	];
}

/**
 * Delete all demo content and restore the Customizer values.
 */
function novavault_demo_remove( $restore_customizer = true ) {
	$deleted = [
		'downloads'  => 0,
		'files'      => 0,
		'categories' => 0,
	];

	$post_types = [
		'downloads' => [ NOVAVAULT_POST_TYPE, 'any' ],
		'files'     => [ 'attachment', 'inherit' ],
	];

	foreach ( $post_types as $count_key => $type ) {
		do {
			$before = $deleted[ $count_key ];
			$ids    = get_posts(
				[
					'post_type'   => $type[0],
					'post_status' => $type[1],
					'numberposts' => 100,
					'fields'      => 'ids',
					'meta_key'    => NOVAVAULT_DEMO_META,
				]
			);

			foreach ( $ids as $id ) {
				$result = 'attachment' === $type[0] ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );

				if ( $result ) {
					++$deleted[ $count_key ];
				}
			}
		} while ( ! empty( $ids ) && $deleted[ $count_key ] > $before );
	}

	$terms = get_terms(
		[
			'taxonomy'   => NOVAVAULT_TAXONOMY,
			'hide_empty' => false,
			'fields'     => 'ids',
			'meta_key'   => NOVAVAULT_DEMO_META,
		]
	);

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term_id ) {
			if ( true === wp_delete_term( (int) $term_id, NOVAVAULT_TAXONOMY ) ) {
				++$deleted['categories'];
			}
		}
	}

	if ( $restore_customizer ) {
		novavault_demo_restore_customizer();
	}

	novavault_schedule_cache_rebuild();

	return $deleted;
}

/**
 * Add Appearance NovaVault Demo.
 */
function novavault_demo_register_admin_page() {
	add_theme_page(
		__( 'NovaVault Demo Content', 'novavault' ),
		__( 'NovaVault Demo', 'novavault' ),
		'manage_options',
		'novavault-demo',
		'novavault_demo_render_admin_page'
	);
}

/**
 * Print the demo content screen.
 */
function novavault_demo_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$status = novavault_demo_status();
	$result  = isset( $_GET['novavault_demo'] ) ? sanitize_key( wp_unslash( $_GET['novavault_demo'] ) ) : '';
	$message = isset( $_GET['novavault_demo_message'] ) ? sanitize_text_field( wp_unslash( $_GET['novavault_demo_message'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NovaVault Demo Content', 'novavault' ); ?></h1>

		<?php if ( 'imported' === $result ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View site', 'novavault' ); ?></a></p></div>
		<?php elseif ( 'removed' === $result ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
		<?php elseif ( 'error' === $result ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Fill the site with a fictional asset store ("Driftline"): 36 downloads across 8 categories and 14 file types, with badges, versions, sizes, download counts, icons, colours and preview links, plus matching Customizer text.', 'novavault' ); ?></p>
		<p><?php esc_html_e( 'Everything the importer creates is tagged. Removing it deletes only that content and puts your previous Customizer values back. Downloads you created yourself are never touched.', 'novavault' ); ?></p>

		<h2><?php esc_html_e( 'Installed demo content', 'novavault' ); ?></h2>
		<table class="widefat striped" style="max-width:480px">
			<tbody>
				<tr><th scope="row"><?php esc_html_e( 'Downloads', 'novavault' ); ?></th><td><?php echo esc_html( number_format_i18n( $status['downloads'] ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Placeholder files', 'novavault' ); ?></th><td><?php echo esc_html( number_format_i18n( $status['files'] ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Categories', 'novavault' ); ?></th><td><?php echo esc_html( number_format_i18n( $status['categories'] ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Customizer values', 'novavault' ); ?></th><td><?php echo esc_html( $status['customizer'] ? __( 'Demo values applied', 'novavault' ) : __( 'Your own values', 'novavault' ) ); ?></td></tr>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'Import', 'novavault' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="novavault_demo_import" />
			<?php wp_nonce_field( 'novavault_demo_import', 'novavault_demo_nonce' ); ?>
			<?php if ( novavault_demo_is_installed() ) : ?>
				<p>
					<label>
						<input type="checkbox" name="novavault_demo_replace" value="1" />
						<?php esc_html_e( 'Replace the demo content that is already installed', 'novavault' ); ?>
					</label>
				</p>
			<?php endif; ?>
			<?php submit_button( __( 'Import demo content', 'novavault' ), 'primary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Remove', 'novavault' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="novavault_demo_remove" />
			<?php wp_nonce_field( 'novavault_demo_remove', 'novavault_demo_nonce' ); ?>
			<?php submit_button( __( 'Remove demo content', 'novavault' ), 'delete', 'submit', false, novavault_demo_is_installed() ? [] : [ 'disabled' => 'disabled' ] ); ?>
		</form>

		<p class="description"><?php esc_html_e( 'Command line: wp novavault demo import [--replace] | wp novavault demo remove | wp novavault demo status', 'novavault' ); ?></p>
	</div>
	<?php
}

/**
 * Check the capability and nonce for a demo form submission.
 */
function novavault_demo_verify_request( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage demo content.', 'novavault' ), '', [ 'response' => 403 ] );
	}

	check_admin_referer( $action, 'novavault_demo_nonce' );
}

/**
 * Redirect back to the demo screen with a result.
 */
function novavault_demo_redirect( $result, $message ) {
	wp_safe_redirect(
		add_query_arg(
			[
				'page'                   => 'novavault-demo',
				'novavault_demo'         => $result,
				'novavault_demo_message' => rawurlencode( $message ),
			],
			admin_url( 'themes.php' )
		)
	);
	exit;
}

/**
 * Handle the Import button.
 */
function novavault_demo_handle_import() {
	novavault_demo_verify_request( 'novavault_demo_import' );

	$replace = ! empty( $_POST['novavault_demo_replace'] );
	$result  = novavault_demo_import( $replace );

	if ( is_wp_error( $result ) ) {
		novavault_demo_redirect( 'error', $result->get_error_message() );
	}

	novavault_demo_redirect(
		'imported',
		sprintf(
			__( 'Imported %1$d downloads in %2$d categories with %3$d placeholder files.', 'novavault' ),
			$result['downloads'],
			$result['categories'],
			$result['files']
		)
	);
}

/**
 * Handle the Remove button.
 */
function novavault_demo_handle_remove() {
	novavault_demo_verify_request( 'novavault_demo_remove' );

	$result = novavault_demo_remove();

	novavault_demo_redirect(
		'removed',
		sprintf(
			__( 'Removed %1$d downloads, %2$d files and %3$d categories. Your Customizer values are restored.', 'novavault' ),
			$result['downloads'],
			$result['files'],
			$result['categories']
		)
	);
}

/**
 * Make sure WP-CLI runs as an administrator, so category assignment and uploads are allowed.
 */
function novavault_demo_cli_set_user() {
	if ( get_current_user_id() ) {
		return;
	}

	$admins = get_users(
		[
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		]
	);

	if ( empty( $admins ) ) {
		WP_CLI::error( 'No administrator account found. Run the command with --user=<admin>.' );
	}

	wp_set_current_user( (int) $admins[0] );
}

/**
 * Import the NovaVault demo catalog.
 *
 * ## OPTIONS
 *
 * [--replace]
 * : Remove existing demo content first.
 *
 * ## EXAMPLES
 *
 *     wp novavault demo import
 *     wp novavault demo import --replace
 */
function novavault_demo_cli_import( $args, $assoc_args ) {
	novavault_demo_cli_set_user();

	$result = novavault_demo_import( ! empty( $assoc_args['replace'] ) );

	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}

	WP_CLI::success( sprintf( 'Imported %d downloads in %d categories with %d placeholder files.', $result['downloads'], $result['categories'], $result['files'] ) );
}

/**
 * Remove the NovaVault demo content and restore the Customizer values.
 *
 * ## EXAMPLES
 *
 *     wp novavault demo remove
 */
function novavault_demo_cli_remove() {
	novavault_demo_cli_set_user();

	$result = novavault_demo_remove();

	WP_CLI::success( sprintf( 'Removed %d downloads, %d files and %d categories. Customizer values restored.', $result['downloads'], $result['files'], $result['categories'] ) );
}

/**
 * Show how much demo content is installed.
 *
 * ## EXAMPLES
 *
 *     wp novavault demo status
 */
function novavault_demo_cli_status() {
	$status = novavault_demo_status();

	WP_CLI::log( sprintf( 'Downloads: %d', $status['downloads'] ) );
	WP_CLI::log( sprintf( 'Placeholder files: %d', $status['files'] ) );
	WP_CLI::log( sprintf( 'Categories: %d', $status['categories'] ) );
	WP_CLI::log( sprintf( 'Customizer: %s', $status['customizer'] ? 'demo values applied' : 'own values' ) );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'novavault demo import', 'novavault_demo_cli_import' );
	WP_CLI::add_command( 'novavault demo remove', 'novavault_demo_cli_remove' );
	WP_CLI::add_command( 'novavault demo status', 'novavault_demo_cli_status' );
}
