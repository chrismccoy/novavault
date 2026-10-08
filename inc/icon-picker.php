<?php
/**
 * Font Awesome icon picker for the download Icon field and the category Icon field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current admin screen shows an icon field.
 */
function novavault_icon_picker_is_screen() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen ) {
		return false;
	}

	if ( 'post' === $screen->base && NOVAVAULT_POST_TYPE === $screen->post_type ) {
		return true;
	}

	return in_array( $screen->base, [ 'edit-tags', 'term' ], true ) && NOVAVAULT_TAXONOMY === $screen->taxonomy;
}

/**
 * Print an icon picker field: text input with preview, Pick and Clear buttons.
 */
function novavault_icon_picker_field( $id, $name, $value ) {
	$value = novavault_sanitize_icon_class( $value );
	?>
	<span class="novavault-icon-picker">
		<span class="novavault-icon-picker__row">
			<span class="<?php echo esc_attr( 'novavault-icon-picker__input-wrap' . ( '' !== $value ? ' novavault-icon-picker__input-wrap--has-icon' : '' ) ); ?>">
				<i class="<?php echo esc_attr( trim( 'novavault-icon-picker__preview ' . $value ) ); ?>" aria-hidden="true"></i>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php esc_attr_e( 'No icon selected', 'novavault' ); ?>" class="novavault-icon-picker__input" autocomplete="off" />
			</span>
			<button type="button" class="button novavault-icon-picker__open" data-target="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Pick', 'novavault' ); ?></button>
			<button type="button" class="button novavault-icon-picker__clear" data-target="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Clear', 'novavault' ); ?></button>
		</span>
	</span>
	<?php
}

/**
 * Enqueue the picker on the download edit screen and the download category screens.
 */
function novavault_icon_picker_enqueue( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, [ 'post.php', 'post-new.php', 'edit-tags.php', 'term.php' ], true ) || ! novavault_icon_picker_is_screen() ) {
		return;
	}

	wp_enqueue_style( 'novavault-font-awesome', NOVAVAULT_FONT_AWESOME_URL, [], null );
	wp_enqueue_style(
		'novavault-icon-picker',
		get_theme_file_uri( 'assets/css/icon-picker.css' ),
		[ 'novavault-font-awesome' ],
		novavault_icon_picker_asset_version( 'assets/css/icon-picker.css' )
	);
	wp_enqueue_script(
		'novavault-icon-picker',
		get_theme_file_uri( 'assets/js/icon-picker.js' ),
		[ 'jquery' ],
		novavault_icon_picker_asset_version( 'assets/js/icon-picker.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);
	wp_localize_script(
		'novavault-icon-picker',
		'novavaultIconPicker',
		[
			'i18n' => [
				'noResults' => __( 'No icons found.', 'novavault' ),
			],
		]
	);
}

/**
 * Cache-busting version for a picker asset, resolved from the child or parent theme.
 */
function novavault_icon_picker_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	return file_exists( $path ) ? (string) filemtime( $path ) : (string) NOVAVAULT_VERSION;
}

/**
 * Print the picker modal in the admin footer of the screens that use it.
 */
function novavault_icon_picker_modal() {
	if ( ! novavault_icon_picker_is_screen() ) {
		return;
	}
	?>
	<div id="novavault-icon-picker-modal" class="novavault-icon-picker__modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="novavault-icon-picker-title">
		<div class="novavault-icon-picker__box">
			<div class="novavault-icon-picker__header">
				<h2 id="novavault-icon-picker-title"><?php esc_html_e( 'Select Icon', 'novavault' ); ?></h2>
				<button type="button" class="novavault-icon-picker__close" aria-label="<?php esc_attr_e( 'Close', 'novavault' ); ?>">&times;</button>
			</div>
			<div class="novavault-icon-picker__search">
				<label for="novavault-icon-picker-search" class="screen-reader-text"><?php esc_html_e( 'Search icons', 'novavault' ); ?></label>
				<input type="search" id="novavault-icon-picker-search" placeholder="<?php esc_attr_e( 'Search icons... (e.g. home, user, cart)', 'novavault' ); ?>" autocomplete="off" />
			</div>
			<div class="novavault-icon-picker__body">
				<div id="novavault-icon-picker-grid" class="novavault-icon-picker__grid"></div>
			</div>
		</div>
	</div>
	<?php
}
