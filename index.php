<?php
/**
 * Homepage: hero, filter bar, stat cards and the download grid.
 */

get_header();

$novavault_downloads = novavault_get_downloads();
$novavault_first     = array_slice( $novavault_downloads, 0, novavault_get_downloads_per_page() );
?>

<main id="primary" class="site-main">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		[
			'terms' => novavault_get_filter_terms(),
		]
	);

	get_template_part( 'template-parts/stats' );
	?>

	<?php if ( ! empty( $novavault_downloads ) ) : ?>
		<section aria-label="<?php esc_attr_e( 'Downloads', 'novavault' ); ?>">
			<div id="novavault-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
				<?php novavault_the_cards( $novavault_first ); ?>
			</div>
			<?php if ( count( $novavault_downloads ) > count( $novavault_first ) ) : ?>
				<div class="flex justify-center mt-8">
					<button type="button" id="novavault-load-more" class="rounded-full px-6 py-2.5 text-sm font-bold bg-white/5 border border-white/10 hover:border-white/30 hover:bg-white/10 transition" hidden>
						<i class="fa-solid fa-arrow-down mr-2" aria-hidden="true"></i><?php esc_html_e( 'Load more', 'novavault' ); ?>
					</button>
				</div>
			<?php endif; ?>
			<p id="novavault-results-status" class="sr-only" role="status" aria-live="polite"></p>
		</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/content-none',
		null,
		[
			'has_downloads' => ! empty( $novavault_downloads ),
			'visible'       => empty( $novavault_downloads ),
		]
	);
	?>
</main>

<?php
get_footer();
