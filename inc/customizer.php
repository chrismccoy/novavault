<?php
/**
 * Customizer settings for the top bar, hero, stats and footer.
 */

/**
 * Customizer controls, grouped by section.
 */
function novavault_get_customizer_controls() {
	$controls = [
		'brand_title'    => [
			'section' => 'novavault_top_bar',
			'label'   => __( 'Brand title', 'novavault' ),
			'type'    => 'text',
		],
		'brand_tagline'  => [
			'section' => 'novavault_top_bar',
			'label'   => __( 'Brand tagline', 'novavault' ),
			'type'    => 'text',
		],
		'pill_label'     => [
			'section'     => 'novavault_top_bar',
			'label'       => __( 'Pill label', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'Leave blank to hide the pill.', 'novavault' ),
		],
		'pill_url'       => [
			'section'     => 'novavault_top_bar',
			'label'       => __( 'Pill link', 'novavault' ),
			'type'        => 'url',
			'description' => __( 'Opens in a new tab. Leave blank for plain text.', 'novavault' ),
		],
		'pill_icon'      => [
			'section'     => 'novavault_top_bar',
			'label'       => __( 'Pill icon', 'novavault' ),
			'type'        => 'icon',
			'description' => __( 'Font Awesome 6 classes, e.g. "fa-brands fa-github". Leave blank for no icon.', 'novavault' ),
		],
		'hero_badge'     => [
			'section'     => 'novavault_hero',
			'label'       => __( 'Eyebrow badge', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'Small highlighted word before the eyebrow text. Leave blank to hide it.', 'novavault' ),
		],
		'hero_eyebrow'   => [
			'section'     => 'novavault_hero',
			'label'       => __( 'Eyebrow', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'Leave blank to hide it.', 'novavault' ),
		],
		'hero_heading'   => [
			'section'     => 'novavault_hero',
			'label'       => __( 'Heading', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'First line of the heading.', 'novavault' ),
		],
		'hero_highlight' => [
			'section'     => 'novavault_hero',
			'label'       => __( 'Heading highlight', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'Second line, in gradient text. Leave both heading fields blank to use the site title.', 'novavault' ),
		],
		'hero_prose'     => [
			'section'     => 'novavault_hero',
			'label'       => __( 'Text', 'novavault' ),
			'type'        => 'textarea',
			'description' => __( 'Leave blank to hide it.', 'novavault' ),
		],
		'per_page'       => [
			'section'     => 'novavault_grid',
			'label'       => __( 'Downloads per page', 'novavault' ),
			'type'        => 'number',
			'description' => __( 'Cards shown before the "Load more" button, and added by each click. 1 to 100.', 'novavault' ),
			'input_attrs' => [
				'min'  => 1,
				'max'  => 100,
				'step' => 1,
			],
		],
		'footer_note'    => [
			'section'     => 'novavault_footer',
			'label'       => __( 'Footer note', 'novavault' ),
			'type'        => 'text',
			'description' => __( 'Shown after the year with a shield icon. Leave blank to hide both.', 'novavault' ),
		],
	];

	foreach ( [ 1, 2, 3 ] as $index ) {
		$controls[ 'stat_' . $index . '_heading' ] = [
			'section' => 'novavault_stats',
			'label'   => sprintf( __( 'Card %d heading', 'novavault' ), $index ),
			'type'    => 'text',
		];
		$controls[ 'stat_' . $index . '_prose' ]   = [
			'section'     => 'novavault_stats',
			'label'       => sprintf( __( 'Card %d text', 'novavault' ), $index ),
			'type'        => 'text',
			'description' => __( 'Leave heading and text blank to hide this card.', 'novavault' ),
		];
	}

	return $controls;
}

/**
 * Get the sanitize callback for a control type.
 */
function novavault_get_customizer_sanitizer( $type ) {
	$map = [
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'novavault_sanitize_url',
		'icon'     => 'novavault_sanitize_icon_class',
		'number'   => 'novavault_sanitize_per_page',
	];

	return isset( $map[ $type ] ) ? $map[ $type ] : 'sanitize_text_field';
}

/**
 * Register the NovaVault panel, sections, settings and controls.
 */
function novavault_customize_register( $wp_customize ) {
	$defaults = novavault_get_theme_mod_defaults();

	$wp_customize->add_panel(
		'novavault',
		[
			'title'    => __( 'NovaVault', 'novavault' ),
			'priority' => 30,
		]
	);

	$sections = [
		'novavault_top_bar' => __( 'Top bar', 'novavault' ),
		'novavault_hero'    => __( 'Hero', 'novavault' ),
		'novavault_stats'   => __( 'Stat cards', 'novavault' ),
		'novavault_grid'    => __( 'Downloads grid', 'novavault' ),
		'novavault_footer'  => __( 'Footer', 'novavault' ),
	];

	foreach ( $sections as $section_id => $title ) {
		$wp_customize->add_section(
			$section_id,
			[
				'title' => $title,
				'panel' => 'novavault',
			]
		);
	}

	foreach ( novavault_get_customizer_controls() as $key => $control ) {
		$setting_id = 'novavault_' . $key;

		$wp_customize->add_setting(
			$setting_id,
			[
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'transport'         => 'refresh',
				'sanitize_callback' => novavault_get_customizer_sanitizer( $control['type'] ),
			]
		);

		$wp_customize->add_control(
			$setting_id,
			[
				'label'       => $control['label'],
				'description' => isset( $control['description'] ) ? $control['description'] : '',
				'section'     => $control['section'],
				'type'        => 'icon' === $control['type'] ? 'text' : $control['type'],
				'input_attrs' => isset( $control['input_attrs'] ) ? $control['input_attrs'] : [],
			]
		);
	}
}
