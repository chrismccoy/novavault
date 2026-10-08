<?php
/**
 * Download card.
 */

$args = wp_parse_args(
	$args,
	[
		'download' => [],
	]
);

if ( empty( $args['download'] ) ) {
	return;
}

$novavault_d        = $args['download'];
$novavault_title_id = 'novavault-title-' . $novavault_d['id'];
$novavault_ext      = novavault_format_extension( $novavault_d['extension'] );
?>
<article
	id="<?php echo esc_attr( 'download-' . $novavault_d['slug'] ); ?>"
	class="card glass rounded-card p-6 flex flex-col bg-vault-card/90"
	style="<?php echo esc_attr( novavault_get_card_style( $novavault_d['color'] ) ); ?>"
	data-novavault-card
	data-cat="<?php echo esc_attr( $novavault_d['category_slug'] ); ?>"
	data-search="<?php echo esc_attr( $novavault_d['search'] ); ?>"
	aria-labelledby="<?php echo esc_attr( $novavault_title_id ); ?>"
>
	<div class="spot" aria-hidden="true"></div>
	<div class="flex items-start justify-between mb-5">
		<div class="icon-tile w-14 h-14 rounded-2xl grid place-items-center text-2xl text-white" aria-hidden="true">
			<i class="<?php echo esc_attr( $novavault_d['icon'] ); ?>"></i>
		</div>
		<?php if ( '' !== $novavault_ext || '' !== $novavault_d['label'] ) : ?>
			<div class="flex gap-2 items-center">
				<?php if ( '' !== $novavault_ext ) : ?>
					<span class="text-[11px] font-black px-2.5 py-1 rounded-lg bg-white/5 border border-white/10">
						<span class="sr-only"><?php esc_html_e( 'Format:', 'novavault' ); ?></span>
						<?php echo esc_html( $novavault_ext ); ?>
					</span>
				<?php endif; ?>
				<?php if ( '' !== $novavault_d['label'] ) : ?>
					<span class="text-[11px] font-extrabold px-2.5 py-1 rounded-lg text-black" style="<?php echo esc_attr( novavault_get_label_style( $novavault_d['label_color'] ) ); ?>"><?php echo esc_html( $novavault_d['label'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<h2 id="<?php echo esc_attr( $novavault_title_id ); ?>" class="font-extrabold text-xl tracking-tight">
		<?php echo esc_html( $novavault_d['title'] ); ?>
	</h2>

	<?php if ( '' !== $novavault_d['prose'] ) : ?>
		<p class="text-sm text-zinc-400 mt-1.5"><?php echo esc_html( $novavault_d['prose'] ); ?></p>
	<?php endif; ?>

	<?php novavault_card_meta( $novavault_d ); ?>

	<div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent my-5" aria-hidden="true"></div>

	<div class="flex gap-2 mt-auto">
		<?php if ( '' !== $novavault_d['file_url'] ) : ?>
			<a
				href="<?php echo esc_url( $novavault_d['file_url'] ); ?>"
				download
				class="btn-dl shine flex-1 bg-white text-black font-extrabold rounded-2xl py-3 text-sm motion-safe:active:scale-95 transition flex items-center justify-center gap-2"
				data-novavault-download
				data-title="<?php echo esc_attr( wp_strip_all_tags( $novavault_d['title'] ) ); ?>"
			>
				<span class="progress" aria-hidden="true"></span>
				<i class="fa-solid fa-download relative" aria-hidden="true"></i>
				<span class="relative label" data-novavault-label><?php esc_html_e( 'Download', 'novavault' ); ?></span>
				<span class="sr-only"><?php echo esc_html( $novavault_d['title'] ); ?></span>
			</a>
		<?php else : ?>
			<span class="btn-dl flex-1 bg-white/5 border border-white/10 text-zinc-500 font-extrabold rounded-2xl py-3 text-sm flex items-center justify-center gap-2 cursor-not-allowed" aria-disabled="true">
				<i class="fa-solid fa-ban relative" aria-hidden="true"></i>
				<span class="relative"><?php esc_html_e( 'Unavailable', 'novavault' ); ?></span>
			</span>
		<?php endif; ?>

		<?php if ( '' !== $novavault_d['view_url'] ) : ?>
			<a
				href="<?php echo esc_url( $novavault_d['view_url'] ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				class="w-[52px] rounded-2xl bg-white/5 border border-white/10 grid place-items-center hover:bg-white/15 transition"
				title="<?php esc_attr_e( 'Preview', 'novavault' ); ?>"
			>
				<i class="fa-regular fa-eye" aria-hidden="true"></i>
				<span class="sr-only">
					<?php
					printf(
						/* translators: %s: download title. */
						esc_html__( 'Preview %s (opens in a new tab)', 'novavault' ),
						esc_html( $novavault_d['title'] )
					);
					?>
				</span>
			</a>
		<?php endif; ?>
	</div>
</article>
