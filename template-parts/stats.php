<?php
/**
 * Optional stat cards under the hero.
 */

$novavault_stats = novavault_get_stats();

if ( empty( $novavault_stats ) ) {
	return;
}

$novavault_grid    = novavault_get_stats_grid_classes( count( $novavault_stats ) );
$novavault_accents = [ '#a78bfa', '#f472b6', '#34d399' ];
?>
<dl class="<?php echo esc_attr( 'grid ' . $novavault_grid . ' mx-auto gap-3 mb-12 text-center' ); ?>">
	<?php foreach ( $novavault_stats as $novavault_index => $novavault_stat ) : ?>
		<div class="stat-card glass rounded-2xl py-5 relative overflow-hidden flex flex-col-reverse" style="<?php echo esc_attr( '--accent:' . $novavault_accents[ $novavault_index % 3 ] ); ?>">
			<dt class="text-[11px] text-zinc-500 uppercase tracking-[.2em] font-bold"><?php echo esc_html( $novavault_stat['prose'] ); ?></dt>
			<dd class="font-black text-3xl">
				<?php
				echo str_replace(
					'★',
					'<span class="text-amber-400 text-2xl">★</span>',
					esc_html( $novavault_stat['heading'] )
				);
				?>
			</dd>
		</div>
	<?php endforeach; ?>
</dl>
