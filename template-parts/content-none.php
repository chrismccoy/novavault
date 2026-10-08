<?php
/**
 * Empty states
 */

$args = wp_parse_args(
	$args,
	[
		'has_downloads' => false,
		'visible'       => true,
	]
);
?>
<div id="novavault-empty" class="glass rounded-card p-10 text-center bg-vault-card/90" <?php echo $args['visible'] ? '' : 'hidden'; ?>>
	<div class="w-14 h-14 mx-auto mb-5 rounded-2xl grid place-items-center text-2xl text-white bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 shadow-lg shadow-fuchsia-500/30" aria-hidden="true">
		<i class="fa-solid fa-box-open"></i>
	</div>
	<?php if ( $args['has_downloads'] ) : ?>
		<h2 class="font-extrabold text-xl tracking-tight"><?php esc_html_e( 'No downloads match', 'novavault' ); ?></h2>
		<p class="text-sm text-zinc-400 mt-1.5"><?php esc_html_e( 'Try another category or search term.', 'novavault' ); ?></p>
	<?php else : ?>
		<h2 class="font-extrabold text-xl tracking-tight"><?php esc_html_e( 'No downloads yet', 'novavault' ); ?></h2>
		<p class="text-sm text-zinc-400 mt-1.5"><?php esc_html_e( 'New files will appear here as soon as they are published.', 'novavault' ); ?></p>
		<?php if ( current_user_can( 'edit_posts' ) ) : ?>
			<p class="mt-6">
				<a class="inline-flex items-center gap-2 bg-white text-black font-extrabold rounded-2xl px-5 py-3 text-sm hover:shadow-[0_0_25px_-5px_rgba(255,255,255,.6)] transition" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . NOVAVAULT_POST_TYPE ) ); ?>">
					<i class="fa-solid fa-plus" aria-hidden="true"></i>
					<?php esc_html_e( 'Add a download', 'novavault' ); ?>
				</a>
			</p>
		<?php endif; ?>
	<?php endif; ?>
</div>
