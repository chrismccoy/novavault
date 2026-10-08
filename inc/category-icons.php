<?php
/**
 * Font Awesome icon field for download categories.
 */

/**
 * Register the category icon term meta.
 */
function novavault_register_term_meta() {
	register_term_meta(
		NOVAVAULT_TAXONOMY,
		'novavault_icon',
		[
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => false,
			'sanitize_callback' => 'novavault_sanitize_icon_class',
			'auth_callback'     => 'novavault_term_meta_auth_callback',
		]
	);
}

/**
 * Allow term meta edits only for users who can edit the term.
 */
function novavault_term_meta_auth_callback( $allowed, $meta_key, $term_id ) {
	return current_user_can( 'edit_term', (int) $term_id );
}

/**
 * Print the icon field on the Add Category form.
 */
function novavault_category_add_icon_field() {
	wp_nonce_field( 'novavault_save_category_icon', 'novavault_category_icon_nonce' );
	?>
	<div class="form-field term-novavault-icon-wrap">
		<label for="novavault_category_icon"><?php esc_html_e( 'Icon', 'novavault' ); ?></label>
		<?php novavault_icon_picker_field( 'novavault_category_icon', 'novavault_category_icon', '' ); ?>
		<p><?php esc_html_e( 'Shown before the name on the filter pill. Pick an icon, or type Font Awesome 6 classes. Leave blank for no icon.', 'novavault' ); ?></p>
	</div>
	<?php
}

/**
 * Print the icon field on the Edit Category screen.
 */
function novavault_category_edit_icon_field( $term ) {
	$icon = novavault_sanitize_icon_class( get_term_meta( $term->term_id, 'novavault_icon', true ) );
	?>
	<tr class="form-field term-novavault-icon-wrap">
		<th scope="row"><label for="novavault_category_icon"><?php esc_html_e( 'Icon', 'novavault' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'novavault_save_category_icon', 'novavault_category_icon_nonce' ); ?>
			<?php novavault_icon_picker_field( 'novavault_category_icon', 'novavault_category_icon', $icon ); ?>
			<p class="description"><?php esc_html_e( 'Shown before the name on the filter pill. Pick an icon, or type Font Awesome 6 classes. Leave blank for no icon.', 'novavault' ); ?></p>
		</td>
	</tr>
	<?php
}

/**
 * Save the category icon when a category is created or edited.
 */
function novavault_save_category_icon( $term_id ) {
	if ( ! isset( $_POST['novavault_category_icon_nonce'], $_POST['novavault_category_icon'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['novavault_category_icon_nonce'] ) ), 'novavault_save_category_icon' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}

	$icon = novavault_sanitize_icon_class( sanitize_text_field( wp_unslash( $_POST['novavault_category_icon'] ) ) );

	if ( '' === $icon ) {
		delete_term_meta( $term_id, 'novavault_icon' );
	} else {
		update_term_meta( $term_id, 'novavault_icon', $icon );
	}
}
