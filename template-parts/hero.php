<?php
/**
 * Hero: eyebrow, heading, text and category filter bar.
 */

$args = wp_parse_args(
	$args,
	[
		'terms' => [],
	]
);

$novavault_badge     = novavault_get_mod( 'hero_badge' );
$novavault_eyebrow   = novavault_get_mod( 'hero_eyebrow' );
$novavault_heading   = novavault_get_mod( 'hero_heading' );
$novavault_highlight = novavault_get_mod( 'hero_highlight' );
$novavault_prose     = novavault_get_mod( 'hero_prose' );

if ( '' === $novavault_heading && '' === $novavault_highlight ) {
	$novavault_heading = get_bloginfo( 'name' );
}
?>
<section class="text-center mx-auto mb-10 motion-safe:animate-pop-in" aria-labelledby="novavault-hero-title">
	<?php if ( '' !== $novavault_eyebrow ) : ?>
		<p class="<?php echo esc_attr( 'inline-flex items-center gap-2 bg-white/5 border border-white/10 rounded-full pr-4 py-1.5 text-xs font-bold tracking-wider uppercase mb-6 ' . ( '' !== $novavault_badge ? 'pl-2' : 'pl-4' ) ); ?>">
			<?php if ( '' !== $novavault_badge ) : ?>
				<span class="bg-gradient-to-r from-emerald-400 to-teal-300 text-black px-2.5 py-0.5 rounded-full"><?php echo esc_html( $novavault_badge ); ?></span>
			<?php endif; ?>
			<span class="text-zinc-300"><?php echo esc_html( $novavault_eyebrow ); ?></span>
			<span class="w-2 h-2 rounded-full bg-emerald-400 motion-safe:animate-pulse" aria-hidden="true"></span>
		</p>
	<?php endif; ?>

	<h1 id="novavault-hero-title" class="max-w-4xl mx-auto text-6xl md:text-8xl font-extrabold tracking-[-0.05em] leading-[.95]">
		<?php echo esc_html( $novavault_heading ); ?>
		<?php if ( '' !== $novavault_highlight ) : ?>
			<?php if ( '' !== $novavault_heading ) : ?>
				<br />
			<?php endif; ?>
			<span class="grad-text"><?php echo esc_html( $novavault_highlight ); ?></span>
		<?php endif; ?>
	</h1>

	<?php if ( '' !== $novavault_prose ) : ?>
		<p class="text-zinc-400 mt-6 text-lg max-w-xl mx-auto">
			<?php echo esc_html( $novavault_prose ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $args['terms'] ) ) : ?>
		<div id="novavault-filters" class="flex flex-wrap justify-center gap-2 mt-8" role="group" aria-label="<?php esc_attr_e( 'Filter downloads by category', 'novavault' ); ?>" hidden>
			<button type="button" data-filter="all" aria-pressed="true" class="filter-btn glass px-4 py-2.5 rounded-full text-sm font-bold hover:bg-white/10">
				<?php esc_html_e( 'All', 'novavault' ); ?>
			</button>
			<?php foreach ( $args['terms'] as $novavault_term ) : ?>
				<button type="button" data-filter="<?php echo esc_attr( $novavault_term['slug'] ); ?>" aria-pressed="false" class="filter-btn glass px-4 py-2.5 rounded-full text-sm font-bold hover:bg-white/10">
					<?php if ( '' !== $novavault_term['icon'] ) : ?>
						<i class="<?php echo esc_attr( $novavault_term['icon'] ); ?> mr-1.5" aria-hidden="true"></i>
					<?php endif; ?>
					<?php echo esc_html( $novavault_term['name'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
