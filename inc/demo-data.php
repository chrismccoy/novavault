<?php
/**
 * Demo content for the NovaVault demo importer: a fictional "Driftline" asset store.
 */

/**
 * Customizer values for the demo site, keyed without the novavault_ prefix.
 */
function novavault_demo_get_customizer() {
	return [
		'brand_title'    => 'Driftline',
		'brand_tagline'  => __( 'Creative assets', 'novavault' ),
		'pill_label'     => __( 'Changelog', 'novavault' ),
		'pill_url'       => 'https://example.com/changelog',
		'pill_icon'      => 'fa-solid fa-code-branch',
		'hero_badge'     => __( 'Fresh', 'novavault' ),
		'hero_eyebrow'   => __( '36 new drops this month', 'novavault' ),
		'hero_heading'   => __( 'Assets that', 'novavault' ),
		'hero_highlight' => __( 'ship with you.', 'novavault' ),
		'hero_prose'     => __( 'Design kits, code, fonts, sound and 3D. Versioned, checksum-verified and ready for commercial work.', 'novavault' ),
		'stat_1_heading' => '1.2M',
		'stat_1_prose'   => __( 'Downloads', 'novavault' ),
		'stat_2_heading' => '4.8★',
		'stat_2_prose'   => __( 'Avg. rating', 'novavault' ),
		'stat_3_heading' => '8',
		'stat_3_prose'   => __( 'Categories', 'novavault' ),
		'footer_note'    => __( 'Demo content: all products are fictional', 'novavault' ),
	];
}

/**
 * Demo download categories, keyed by slug.
 */
function novavault_demo_get_categories() {
	return [
		'design'    => __( 'Design', 'novavault' ),
		'code'      => __( 'Code', 'novavault' ),
		'docs'      => __( 'Docs', 'novavault' ),
		'media'     => __( 'Media', 'novavault' ),
		'audio'     => __( 'Audio', 'novavault' ),
		'fonts'     => __( 'Fonts', 'novavault' ),
		'3d'        => __( '3D', 'novavault' ),
		'templates' => __( 'Templates', 'novavault' ),
	];
}

/**
 * Font Awesome icons for the demo categories, keyed by slug.
 */
function novavault_demo_get_category_icons() {
	return [
		'design'    => 'fa-solid fa-palette',
		'code'      => 'fa-solid fa-code',
		'docs'      => 'fa-solid fa-file-lines',
		'media'     => 'fa-solid fa-clapperboard',
		'audio'     => 'fa-solid fa-headphones',
		'fonts'     => 'fa-solid fa-font',
		'3d'        => 'fa-solid fa-cube',
		'templates' => 'fa-solid fa-layer-group',
	];
}

/**
 * Label badge colour for a demo label.
 */
function novavault_demo_get_label_color( $label ) {
	$map = [
		'Bestseller' => 'amber',
		'Updated'    => 'sky',
		'Free'       => 'emerald',
		'Pro'        => 'pink',
		'Course'     => 'violet',
		'Soon'       => 'violet',
		'New'        => 'white',
	];

	return isset( $map[ $label ] ) ? $map[ $label ] : 'white';
}

/**
 * Placeholder files attached to demo downloads, keyed by file extension. One file per type is shared by all demo downloads of that type.
 */
function novavault_demo_get_file_types() {
	return [ 'fig', 'sketch', 'psd', 'zip', 'pdf', 'key', 'xlsx', 'csv', 'docx', 'mp4', 'mkv', 'mp3', 'wav', 'blend' ];
}

/**
 * Demo downloads, newest first.
 */
function novavault_demo_get_downloads() {
	return [
		[ 'title' => 'Aurora UI Kit Pro', 'cat' => 'design', 'file' => 'fig', 'ext' => 'fig', 'label' => 'Bestseller', 'size' => '248 MB', 'version' => '4.2.0', 'downloads' => '18.2k', 'icon' => 'fa-solid fa-pen-nib', 'color' => 'violet', 'prose' => '320+ components, Figma + Tailwind tokens, dark mode ready.', 'view' => true ],
		[ 'title' => 'Next.js SaaS Boilerplate', 'cat' => 'code', 'file' => 'zip', 'ext' => 'zip', 'label' => 'Updated', 'size' => '84 MB', 'version' => '3.2.1', 'downloads' => '32.4k', 'icon' => 'fa-solid fa-code', 'color' => 'sky', 'prose' => 'Auth, Stripe, Prisma, email and a full Tailwind design system.', 'view' => true ],
		[ 'title' => 'Q3 Growth Report 2026', 'cat' => 'docs', 'file' => 'pdf', 'ext' => 'pdf', 'label' => 'Free', 'size' => '12.4 MB', 'version' => '2026.3', 'downloads' => '9.1k', 'icon' => 'fa-solid fa-file-lines', 'color' => 'amber', 'prose' => 'Investor-grade analytics, charts and a Notion template.', 'view' => false ],
		[ 'title' => 'Cinematic LUTs Pack', 'cat' => 'media', 'file' => 'mp4', 'ext' => 'cube', 'label' => 'Pro', 'size' => '1.2 GB', 'version' => '2.0', 'downloads' => '7.8k', 'icon' => 'fa-solid fa-clapperboard', 'color' => 'rose', 'prose' => '45 film-grade LUTs for Premiere, DaVinci and Final Cut.', 'view' => true ],
		[ 'title' => 'Lo-fi Beats Vol. 3', 'cat' => 'audio', 'file' => 'mp3', 'ext' => 'mp3', 'label' => 'New', 'size' => '420 MB', 'version' => '3.0', 'downloads' => '22.8k', 'icon' => 'fa-solid fa-headphones', 'color' => 'pink', 'prose' => '60 royalty-free loops at 70 to 90 BPM, stems included.', 'view' => true ],
		[ 'title' => 'Satoshi Display Family', 'cat' => 'fonts', 'file' => 'zip', 'ext' => 'otf', 'label' => 'Bestseller', 'size' => '6.2 MB', 'version' => '2.0', 'downloads' => '30.1k', 'icon' => 'fa-solid fa-font', 'color' => 'lime', 'prose' => '10 weights with italics, variable axis and web fonts.', 'view' => true ],
		[ 'title' => '3D Abstract Shapes', 'cat' => '3d', 'file' => 'blend', 'ext' => 'blend', 'label' => 'New', 'size' => '860 MB', 'version' => '1.8', 'downloads' => '5.3k', 'icon' => 'fa-solid fa-cube', 'color' => 'emerald', 'prose' => '120 4K renders plus Blender source, commercial license.', 'view' => false ],
		[ 'title' => 'Notion Life OS', 'cat' => 'templates', 'file' => 'zip', 'ext' => 'notion', 'label' => 'Free', 'size' => '2.4 MB', 'version' => '4.0', 'downloads' => '52.3k', 'icon' => 'fa-solid fa-layer-group', 'color' => 'pink', 'prose' => 'Goals, habits, projects and journal in one linked workspace.', 'view' => true ],
		[ 'title' => 'API Masterclass Videos', 'cat' => 'media', 'file' => 'mkv', 'ext' => 'mkv', 'label' => 'Course', 'size' => '4.6 GB', 'version' => '2026', 'downloads' => '11.7k', 'icon' => 'fa-solid fa-circle-play', 'color' => 'indigo', 'prose' => '14 hours from REST to GraphQL, caching, webhooks and a certificate.', 'view' => true ],
		[ 'title' => 'React Dashboard Components', 'cat' => 'code', 'file' => 'zip', 'ext' => 'tsx', 'label' => 'Bestseller', 'size' => '22 MB', 'version' => '7.4.0', 'downloads' => '27.3k', 'icon' => 'fa-brands fa-react', 'color' => 'cyan', 'prose' => '80 typed components: charts, tables, filters and auth screens.', 'view' => true ],
		[ 'title' => 'Mono Wireframe System', 'cat' => 'design', 'file' => 'sketch', 'ext' => 'sketch', 'label' => '', 'size' => '96 MB', 'version' => '2.1', 'downloads' => '6.4k', 'icon' => 'fa-solid fa-table-cells', 'color' => 'sky', 'prose' => 'Grayscale wireframe library with 600 responsive blocks.', 'view' => false ],
		[ 'title' => 'Pitch Deck Template', 'cat' => 'docs', 'file' => 'key', 'ext' => 'key', 'label' => 'Pro', 'size' => '54 MB', 'version' => '3.0', 'downloads' => '15.6k', 'icon' => 'fa-solid fa-chart-line', 'color' => 'orange', 'prose' => '40 investor-ready slides for Keynote with editable charts.', 'view' => true ],
		[ 'title' => 'Cinematic Sound Effects', 'cat' => 'audio', 'file' => 'wav', 'ext' => 'wav', 'label' => 'Pro', 'size' => '2.1 GB', 'version' => '1.6', 'downloads' => '9.9k', 'icon' => 'fa-solid fa-wave-square', 'color' => 'teal', 'prose' => '1,200 whooshes, hits and risers in 24-bit / 96 kHz.', 'view' => true ],
		[ 'title' => 'Low-poly Nature Kit', 'cat' => '3d', 'file' => 'blend', 'ext' => 'blend', 'label' => '', 'size' => '310 MB', 'version' => '2.3', 'downloads' => '8.1k', 'icon' => 'fa-solid fa-tree', 'color' => 'lime', 'prose' => 'Trees, rocks and terrain tiles, game-engine ready.', 'view' => false ],
		[ 'title' => 'Gradient Mesh Backgrounds', 'cat' => 'design', 'file' => 'psd', 'ext' => 'psd', 'label' => 'New', 'size' => '1.4 GB', 'version' => '1.0', 'downloads' => '2.1k', 'icon' => 'fa-solid fa-palette', 'color' => 'fuchsia', 'prose' => '50 layered 8K gradients with editable colour stops.', 'view' => true ],
		[ 'title' => 'Startup Financial Model', 'cat' => 'docs', 'file' => 'xlsx', 'ext' => 'xlsx', 'label' => 'Bestseller', 'size' => '2.2 MB', 'version' => '5.1', 'downloads' => '21.0k', 'icon' => 'fa-solid fa-table', 'color' => 'emerald', 'prose' => 'Three-statement model with SaaS metrics and scenarios.', 'view' => false ],
		[ 'title' => 'Geist Mono Variable', 'cat' => 'fonts', 'file' => 'zip', 'ext' => 'ttf', 'label' => 'Free', 'size' => '1.1 MB', 'version' => '1.4', 'downloads' => '16.5k', 'icon' => 'fa-solid fa-i-cursor', 'color' => 'sky', 'prose' => 'Monospaced variable font tuned for code editors.', 'view' => true ],
		[ 'title' => 'Python Data Pipelines', 'cat' => 'code', 'file' => 'zip', 'ext' => 'py', 'label' => '', 'size' => '5.8 MB', 'version' => '1.9.2', 'downloads' => '8.8k', 'icon' => 'fa-brands fa-python', 'color' => 'lime', 'prose' => 'ETL recipes with Airflow, dbt and DuckDB examples.', 'view' => true ],
		[ 'title' => 'Drone Footage: Coastlines', 'cat' => 'media', 'file' => 'mp4', 'ext' => 'mp4', 'label' => 'New', 'size' => '8.3 GB', 'version' => '1.0', 'downloads' => '1.5k', 'icon' => 'fa-solid fa-video', 'color' => 'cyan', 'prose' => '32 clips in 5.3K ProRes and H.265, log and graded.', 'view' => true ],
		[ 'title' => 'Podcast Intro Pack', 'cat' => 'audio', 'file' => 'mp3', 'ext' => 'mp3', 'label' => 'Free', 'size' => '64 MB', 'version' => '1.0', 'downloads' => '4.4k', 'icon' => 'fa-solid fa-microphone', 'color' => 'amber', 'prose' => '20 intros and outros with vocal-friendly mixes.', 'view' => false ],
		[ 'title' => 'VR Showroom Scene', 'cat' => '3d', 'file' => 'zip', 'ext' => 'glb', 'label' => 'Pro', 'size' => '1.9 GB', 'version' => '1.1', 'downloads' => '1.2k', 'icon' => 'fa-solid fa-vr-cardboard', 'color' => 'indigo', 'prose' => 'Baked-lighting product showroom for WebXR and Unity.', 'view' => true ],
		[ 'title' => 'Resume Template Pack', 'cat' => 'templates', 'file' => 'docx', 'ext' => 'docx', 'label' => '', 'size' => '9.6 MB', 'version' => '2.5', 'downloads' => '14.9k', 'icon' => 'fa-solid fa-id-card', 'color' => 'cyan', 'prose' => '12 ATS-friendly layouts for Word and Google Docs.', 'view' => false ],
		[ 'title' => 'Iconic 2400 Line Icons', 'cat' => 'design', 'file' => 'zip', 'ext' => 'svg', 'label' => 'Updated', 'size' => '38 MB', 'version' => '5.0.3', 'downloads' => '41.9k', 'icon' => 'fa-solid fa-icons', 'color' => 'amber', 'prose' => '2,400 icons on a 24px grid in SVG, Figma and icon font.', 'view' => true ],
		[ 'title' => 'WordPress Block Starter', 'cat' => 'code', 'file' => 'zip', 'ext' => 'zip', 'label' => 'Free', 'size' => '3.1 MB', 'version' => '0.9.0', 'downloads' => '4.2k', 'icon' => 'fa-brands fa-wordpress', 'color' => 'indigo', 'prose' => 'Block theme scaffold with patterns and a build script.', 'view' => true ],
		[ 'title' => 'API Design Handbook', 'cat' => 'docs', 'file' => 'pdf', 'ext' => 'pdf', 'label' => '', 'size' => '8.9 MB', 'version' => '1.2', 'downloads' => '6.1k', 'icon' => 'fa-solid fa-book', 'color' => 'violet', 'prose' => '220 pages on naming, versioning, errors and pagination.', 'view' => false ],
		[ 'title' => 'Stock Photo Bundle: Urban', 'cat' => 'media', 'file' => 'zip', 'ext' => 'jpg', 'label' => '', 'size' => '2.7 GB', 'version' => '3.1', 'downloads' => '19.4k', 'icon' => 'fa-solid fa-camera', 'color' => 'orange', 'prose' => '400 high-resolution street and architecture photos.', 'view' => true ],
		[ 'title' => 'Handwritten Script Duo', 'cat' => 'fonts', 'file' => 'zip', 'ext' => 'woff2', 'label' => 'New', 'size' => '3.8 MB', 'version' => '1.0', 'downloads' => '820', 'icon' => 'fa-solid fa-signature', 'color' => 'rose', 'prose' => 'Script and sans pairing with 300 alternates.', 'view' => true ],
		[ 'title' => 'UI Sound Kit', 'cat' => 'audio', 'file' => 'wav', 'ext' => 'wav', 'label' => '', 'size' => '18 MB', 'version' => '2.2', 'downloads' => '7.0k', 'icon' => 'fa-solid fa-music', 'color' => 'violet', 'prose' => '150 taps, toggles and notifications for apps.', 'view' => false ],
		[ 'title' => 'Isometric Room Builder', 'cat' => '3d', 'file' => 'blend', 'ext' => 'blend', 'label' => 'Updated', 'size' => '540 MB', 'version' => '3.0.1', 'downloads' => '6.6k', 'icon' => 'fa-solid fa-shapes', 'color' => 'orange', 'prose' => '200 modular pieces to compose isometric interiors.', 'view' => true ],
		[ 'title' => 'Market Research Dataset', 'cat' => 'docs', 'file' => 'csv', 'ext' => 'csv', 'label' => 'Updated', 'size' => '146 MB', 'version' => '2026.09', 'downloads' => '3.7k', 'icon' => 'fa-solid fa-chart-pie', 'color' => 'sky', 'prose' => 'Survey responses from 40,000 creators, cleaned and labelled.', 'view' => false ],
		[ 'title' => 'Motion Graphics Toolkit', 'cat' => 'media', 'file' => 'zip', 'ext' => 'aep', 'label' => 'Bestseller', 'size' => '3.4 GB', 'version' => '4.0', 'downloads' => '13.2k', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'color' => 'fuchsia', 'prose' => '900 titles, transitions and lower thirds for After Effects.', 'view' => true ],
		[ 'title' => 'Email Newsletter Kit', 'cat' => 'templates', 'file' => 'zip', 'ext' => 'html', 'label' => 'Updated', 'size' => '7.3 MB', 'version' => '1.7', 'downloads' => '3.1k', 'icon' => 'fa-solid fa-envelope-open-text', 'color' => 'teal', 'prose' => '24 responsive email templates tested in 60 clients.', 'view' => true ],
		[ 'title' => 'Brand Identity Starter', 'cat' => 'design', 'file' => 'fig', 'ext' => 'fig', 'label' => 'Free', 'size' => '64 MB', 'version' => '1.3', 'downloads' => '12.7k', 'icon' => 'fa-brands fa-figma', 'color' => 'rose', 'prose' => 'Logo grid, type scale, colour system and brand book pages.', 'view' => false ],
		[ 'title' => 'Postgres Schema Pack', 'cat' => 'code', 'file' => 'zip', 'ext' => 'sql', 'label' => '', 'size' => '480 KB', 'version' => '2.0', 'downloads' => '3.3k', 'icon' => 'fa-solid fa-database', 'color' => 'teal', 'prose' => 'Multi-tenant SaaS schema with migrations and seed data.', 'view' => false ],
		[ 'title' => 'Wedding Invitation Suite', 'cat' => 'templates', 'file' => 'psd', 'ext' => 'psd', 'label' => '', 'size' => '720 MB', 'version' => '1.0', 'downloads' => '', 'icon' => 'fa-solid fa-envelope', 'color' => 'pink', 'prose' => 'Invitations, RSVP cards and menus in print-ready layers.', 'view' => false ],
		[ 'title' => 'Game UI Kit (coming soon)', 'cat' => 'design', 'file' => '', 'ext' => 'fig', 'label' => 'Soon', 'size' => '', 'version' => '', 'downloads' => '', 'icon' => 'fa-solid fa-gamepad', 'color' => 'fuchsia', 'prose' => 'HUDs, inventories and menus for fantasy and sci-fi games.', 'view' => false ],
	];
}
