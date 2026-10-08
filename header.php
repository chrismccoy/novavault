<?php
/**
 * Site header
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="dark">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen text-zinc-100 antialiased overflow-x-hidden' ); ?>>
<?php wp_body_open(); ?>
<?php novavault_skip_link(); ?>
<div class="fixed inset-0 -z-10 pointer-events-none" aria-hidden="true">
	<div class="absolute -top-32 -left-32 w-[550px] h-[550px] bg-violet-600/40 blur-[130px] rounded-full motion-safe:animate-float"></div>
	<div class="absolute top-10 right-[-120px] w-[520px] h-[520px] bg-pink-500/30 blur-[130px] rounded-full motion-safe:animate-float-2"></div>
	<div class="absolute bottom-[-200px] left-1/3 w-[620px] h-[520px] bg-amber-500/20 blur-[140px] rounded-full motion-safe:animate-float"></div>
	<div class="absolute inset-0 dot-grid"></div>
</div>

<div class="relative max-w-content mx-auto px-6 py-8">
	<header class="site-header glass rounded-2xl px-4 py-3 flex items-center justify-between gap-4 mb-6 md:mb-12 shadow-[0_20px_60px_-20px_rgba(0,0,0,.8)]">
		<?php novavault_brand(); ?>
		<?php novavault_search_form( 'desktop' ); ?>
		<?php novavault_version_pill(); ?>
	</header>
	<?php novavault_search_form( 'mobile' ); ?>
