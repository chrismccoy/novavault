<?php
/**
 * Download details meta box, meta registration, admin assets and upload types.
 */

/**
 * Meta fields stored on each download.
 */
function novavault_get_download_meta_fields() {
	return [
		'_novavault_file_id'     => [
			'type'     => 'integer',
			'sanitize' => 'absint',
		],
		'_novavault_prose'       => [
			'type'     => 'string',
			'sanitize' => 'sanitize_textarea_field',
		],
		'_novavault_view_url'    => [
			'type'     => 'string',
			'sanitize' => 'novavault_sanitize_url',
		],
		'_novavault_size'        => [
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
		],
		'_novavault_version'     => [
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
		],
		'_novavault_extension'   => [
			'type'     => 'string',
			'sanitize' => 'novavault_sanitize_extension',
		],
		'_novavault_label'       => [
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
		],
		'_novavault_label_color' => [
			'type'     => 'string',
			'sanitize' => 'novavault_sanitize_label_color',
		],
		'_novavault_downloads'   => [
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
		],
		'_novavault_icon'        => [
			'type'     => 'string',
			'sanitize' => 'novavault_sanitize_icon_class',
		],
		'_novavault_icon_color'  => [
			'type'     => 'string',
			'sanitize' => 'novavault_sanitize_icon_color',
		],
	];
}

/**
 * Register download meta with sanitize and auth callbacks.
 */
function novavault_register_meta() {
	foreach ( novavault_get_download_meta_fields() as $meta_key => $field ) {
		register_post_meta(
			NOVAVAULT_POST_TYPE,
			$meta_key,
			[
				'type'              => $field['type'],
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => $field['sanitize'],
				'auth_callback'     => 'novavault_meta_auth_callback',
			]
		);
	}
}

/**
 * Allow meta edits only for users who can edit the download.
 */
function novavault_meta_auth_callback( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', (int) $post_id );
}

/**
 * Register the Download Details meta box.
 */
function novavault_add_meta_boxes() {
	add_meta_box(
		'novavault-download-details',
		__( 'Download Details', 'novavault' ),
		'novavault_render_download_meta_box',
		NOVAVAULT_POST_TYPE,
		'normal',
		'high'
	);
}

/**
 * Change the title placeholder on the download edit screen.
 */
function novavault_title_placeholder( $placeholder, $post ) {
	if ( NOVAVAULT_POST_TYPE === $post->post_type ) {
		return __( 'Download title', 'novavault' );
	}

	return $placeholder;
}

/**
 * Print the Download Details meta box.
 */
function novavault_render_download_meta_box( $post ) {
	$file_id    = (int) get_post_meta( $post->ID, '_novavault_file_id', true );
	$file_path  = $file_id ? get_attached_file( $file_id ) : '';
	$file_name  = $file_path ? wp_basename( $file_path ) : '';
	$icon       = novavault_sanitize_icon_class( get_post_meta( $post->ID, '_novavault_icon', true ) );
	$color      = novavault_sanitize_icon_color( get_post_meta( $post->ID, '_novavault_icon_color', true ) );
	$colors     = novavault_get_icon_colors();
	$label      = (string) get_post_meta( $post->ID, '_novavault_label', true );
	$label_col  = novavault_sanitize_label_color( get_post_meta( $post->ID, '_novavault_label_color', true ) );
	$label_cols = novavault_get_label_colors();
	$terms      = get_terms(
		[
			'taxonomy'   => NOVAVAULT_TAXONOMY,
			'hide_empty' => false,
			'orderby'    => 'name',
		]
	);
	$current    = get_the_terms( $post, NOVAVAULT_TAXONOMY );
	$current_id = ( is_array( $current ) && isset( $current[0] ) ) ? (int) $current[0]->term_id : 0;
	$text_field = [
		'_novavault_size'      => [
			'label'       => __( 'Size', 'novavault' ),
			'placeholder' => novavault_get_file_size_label( $file_id ),
			'help'        => __( 'Shown as typed, e.g. "248 MB". Leave blank to use the attached file size.', 'novavault' ),
		],
		'_novavault_version'   => [
			'label'       => __( 'Version', 'novavault' ),
			'placeholder' => '4.2.0',
			'help'        => __( 'A "v" is added in front when the version starts with a number.', 'novavault' ),
		],
		'_novavault_extension' => [
			'label'       => __( 'Extension', 'novavault' ),
			'placeholder' => novavault_get_file_extension( $file_id ),
			'help'        => __( 'Letters and numbers only, e.g. "fig". Leave blank to use the attached file extension.', 'novavault' ),
		],
		'_novavault_label'     => [
			'label'       => __( 'Label', 'novavault' ),
			'placeholder' => __( 'Bestseller', 'novavault' ),
			'help'        => __( 'Badge next to the extension. Leave blank to hide it.', 'novavault' ),
		],
		'_novavault_downloads' => [
			'label'       => __( 'Download count', 'novavault' ),
			'placeholder' => '18.2k',
			'help'        => __( 'Shown as typed. Leave blank to hide it.', 'novavault' ),
		],
	];

	wp_nonce_field( 'novavault_save_download', 'novavault_download_nonce' );
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'File', 'novavault' ); ?></th>
				<td>
					<input type="hidden" id="novavault_file_id" name="novavault_file_id" value="<?php echo esc_attr( $file_id ? (string) $file_id : '' ); ?>" />
					<p id="novavault-file-name" data-empty="<?php esc_attr_e( 'No file selected.', 'novavault' ); ?>">
						<?php echo esc_html( '' !== $file_name ? $file_name : __( 'No file selected.', 'novavault' ) ); ?>
					</p>
					<p>
						<button type="button" class="button" id="novavault-file-select" data-title="<?php esc_attr_e( 'Choose download file', 'novavault' ); ?>" data-button="<?php esc_attr_e( 'Use this file', 'novavault' ); ?>">
							<?php esc_html_e( 'Select file', 'novavault' ); ?>
						</button>
						<button type="button" class="button-link button-link-delete" id="novavault-file-remove"<?php echo $file_id ? '' : ' hidden'; ?>>
							<?php esc_html_e( 'Remove file', 'novavault' ); ?>
						</button>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="novavault_category"><?php esc_html_e( 'Category', 'novavault' ); ?></label></th>
				<td>
					<select id="novavault_category" name="novavault_category">
						<option value="0"><?php esc_html_e( '— None —', 'novavault' ); ?></option>
						<?php if ( ! is_wp_error( $terms ) ) : ?>
							<?php foreach ( $terms as $term ) : ?>
								<option value="<?php echo esc_attr( (string) $term->term_id ); ?>" <?php selected( $current_id, (int) $term->term_id ); ?>><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<p class="description">
						<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=' . NOVAVAULT_TAXONOMY . '&post_type=' . NOVAVAULT_POST_TYPE ) ); ?>"><?php esc_html_e( 'Manage categories', 'novavault' ); ?></a>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="novavault_prose"><?php esc_html_e( 'Description', 'novavault' ); ?></label></th>
				<td>
					<textarea id="novavault_prose" name="_novavault_prose" rows="3" class="large-text"><?php echo esc_textarea( (string) get_post_meta( $post->ID, '_novavault_prose', true ) ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="novavault_view_url"><?php esc_html_e( 'View URL', 'novavault' ); ?></label></th>
				<td>
					<input type="url" id="novavault_view_url" name="_novavault_view_url" class="large-text" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_novavault_view_url', true ) ); ?>" placeholder="https://" />
					<p class="description"><?php esc_html_e( 'Link for the eye button. Leave blank to hide it.', 'novavault' ); ?></p>
				</td>
			</tr>
			<tr>
				<td colspan="2" class="novavault-pairs">
					<div class="novavault-pair">
						<?php novavault_render_meta_text_field( $post, '_novavault_size', $text_field['_novavault_size'] ); ?>
						<?php novavault_render_meta_text_field( $post, '_novavault_version', $text_field['_novavault_version'] ); ?>
					</div>
				</td>
			</tr>
			<tr>
				<td colspan="2" class="novavault-pairs">
					<div class="novavault-pair">
						<?php novavault_render_meta_text_field( $post, '_novavault_extension', $text_field['_novavault_extension'] ); ?>
						<?php novavault_render_meta_text_field( $post, '_novavault_downloads', $text_field['_novavault_downloads'] ); ?>
					</div>
				</td>
			</tr>
			<tr>
				<td colspan="2" class="novavault-pairs">
					<div class="novavault-pair">
						<?php novavault_render_meta_text_field( $post, '_novavault_label', $text_field['_novavault_label'] ); ?>
						<div class="novavault-field">
							<label for="novavault_label_color"><?php esc_html_e( 'Label colour', 'novavault' ); ?></label>
							<div class="novavault-field__inline">
								<select id="novavault_label_color" name="_novavault_label_color">
									<?php foreach ( $label_cols as $slug => $option ) : ?>
										<option value="<?php echo esc_attr( $slug ); ?>" data-from="<?php echo esc_attr( $option['from'] ); ?>" data-to="<?php echo esc_attr( $option['to'] ); ?>" <?php selected( $label_col, $slug ); ?>><?php echo esc_html( $option['label'] ); ?></option>
									<?php endforeach; ?>
								</select>
								<span id="novavault-label-preview" data-empty="<?php esc_attr_e( 'Label', 'novavault' ); ?>" style="<?php echo esc_attr( 'display:inline-block;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:800;color:#000;' . novavault_get_label_style( $label_col ) ); ?>"><?php echo esc_html( '' !== $label ? $label : __( 'Label', 'novavault' ) ); ?></span>
							</div>
						</div>
					</div>
				</td>
			</tr>
			<tr>
				<td colspan="2" class="novavault-pairs">
					<div class="novavault-pair">
						<div class="novavault-field">
							<label for="novavault_icon"><?php esc_html_e( 'Icon', 'novavault' ); ?></label>
							<?php novavault_icon_picker_field( 'novavault_icon', '_novavault_icon', $icon ); ?>
							<p class="description"><?php esc_html_e( 'Pick an icon, or type Font Awesome 6 classes such as "fa-brands fa-react". Invalid values fall back to a file icon.', 'novavault' ); ?></p>
						</div>
						<div class="novavault-field">
							<label for="novavault_icon_color"><?php esc_html_e( 'Icon colour', 'novavault' ); ?></label>
							<div class="novavault-field__inline">
								<select id="novavault_icon_color" name="_novavault_icon_color">
									<?php foreach ( $colors as $slug => $option ) : ?>
										<option value="<?php echo esc_attr( $slug ); ?>" data-from="<?php echo esc_attr( $option['from'] ); ?>" data-to="<?php echo esc_attr( $option['to'] ); ?>" <?php selected( $color, $slug ); ?>><?php echo esc_html( $option['label'] ); ?></option>
									<?php endforeach; ?>
								</select>
								<span id="novavault-icon-preview" aria-hidden="true" style="<?php echo esc_attr( 'display:inline-grid;place-items:center;width:40px;height:40px;border-radius:12px;font-size:18px;color:#fff;background-image:linear-gradient(to bottom right,' . $colors[ $color ]['from'] . ',' . $colors[ $color ]['to'] . ');' ); ?>">
									<i class="<?php echo esc_attr( '' !== $icon ? $icon : 'fa-solid fa-file' ); ?>"></i>
								</span>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Print one labelled text field for the paired meta box rows.
 */
function novavault_render_meta_text_field( $post, $meta_key, $field ) {
	$id = ltrim( $meta_key, '_' );
	?>
	<div class="novavault-field">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $meta_key ); ?>" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, $meta_key, true ) ); ?>" placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>" />
		<p class="description"><?php echo esc_html( $field['help'] ); ?></p>
	</div>
	<?php
}

/**
 * Save the Download Details meta box.
 */
function novavault_save_download_meta( $post_id, $post ) {
	if ( ! isset( $_POST['novavault_download_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['novavault_download_nonce'] ) ), 'novavault_save_download' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( NOVAVAULT_POST_TYPE !== $post->post_type || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$file_id = isset( $_POST['novavault_file_id'] ) ? absint( wp_unslash( $_POST['novavault_file_id'] ) ) : 0;

	if ( $file_id && 'attachment' !== get_post_type( $file_id ) ) {
		$file_id = 0;
	}

	if ( $file_id ) {
		update_post_meta( $post_id, '_novavault_file_id', $file_id );
	} else {
		delete_post_meta( $post_id, '_novavault_file_id' );
	}

	foreach ( novavault_get_download_meta_fields() as $meta_key => $field ) {
		if ( '_novavault_file_id' === $meta_key ) {
			continue;
		}

		$raw   = isset( $_POST[ $meta_key ] ) ? wp_unslash( $_POST[ $meta_key ] ) : '';
		$value = call_user_func( $field['sanitize'], is_string( $raw ) ? $raw : '' );

		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}

	$taxonomy = get_taxonomy( NOVAVAULT_TAXONOMY );

	if ( $taxonomy && current_user_can( $taxonomy->cap->assign_terms ) && isset( $_POST['novavault_category'] ) ) {
		$term_id = absint( wp_unslash( $_POST['novavault_category'] ) );

		if ( $term_id && term_exists( $term_id, NOVAVAULT_TAXONOMY ) ) {
			wp_set_object_terms( $post_id, [ $term_id ], NOVAVAULT_TAXONOMY );
		} else {
			wp_set_object_terms( $post_id, [], NOVAVAULT_TAXONOMY );
		}
	}
}

/**
 * Load the media picker and meta box script on download edit screens.
 */
function novavault_admin_scripts( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || NOVAVAULT_POST_TYPE !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'novavault-font-awesome', NOVAVAULT_FONT_AWESOME_URL, [], null );
	wp_register_style( 'novavault-admin-meta-box', false, [], NOVAVAULT_VERSION );
	wp_enqueue_style( 'novavault-admin-meta-box' );
	wp_add_inline_style(
		'novavault-admin-meta-box',
		'#novavault-download-details .novavault-pairs{padding-left:0;padding-right:0}'
		. '#novavault-download-details .novavault-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 24px}'
		. '#novavault-download-details .novavault-field label{display:block;font-weight:600;margin-bottom:6px}'
		. '#novavault-download-details .novavault-field input[type=text]{width:100%}'
		. '#novavault-download-details .novavault-field .description{margin-top:4px}'
		. '#novavault-download-details .novavault-field__inline{display:flex;align-items:center;gap:10px}'
		. '@media (max-width:782px){#novavault-download-details .novavault-pair{grid-template-columns:1fr}}'
	);
	wp_enqueue_script(
		'novavault-admin-meta-box',
		get_template_directory_uri() . '/assets/js/admin-meta-box.js',
		[ 'media-editor' ],
		novavault_get_asset_version( 'assets/js/admin-meta-box.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);
}

/**
 * Allow the extra download file types for users who can upload files.
 */
function novavault_upload_mimes( $mimes ) {
	if ( ! current_user_can( 'upload_files' ) ) {
		return $mimes;
	}

	foreach ( novavault_get_allowed_upload_types() as $extension => $mime ) {
		if ( ! isset( $mimes[ $extension ] ) ) {
			$mimes[ $extension ] = $mime;
		}
	}

	return $mimes;
}

/**
 * Accept the extra download types when WordPress cannot match their real content type.
 */
function novavault_check_filetype( $data, $file, $filename, $mimes, $real_mime = false ) {
	if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
		return $data;
	}

	if ( ! current_user_can( 'upload_files' ) ) {
		return $data;
	}

	$allowed   = novavault_get_allowed_upload_types();
	$extension = strtolower( (string) pathinfo( (string) $filename, PATHINFO_EXTENSION ) );

	if ( isset( $allowed[ $extension ] ) ) {
		$data['ext']  = $extension;
		$data['type'] = $allowed[ $extension ];
	}

	return $data;
}
