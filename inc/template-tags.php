<?php
/**
 * Template tags
 */

if ( ! function_exists( 'novavault_skip_link' ) ) :
	/**
	 * Print the skip-to-content link.
	 */
	function novavault_skip_link() {
		?>
		<a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-white focus:text-black focus:rounded-full focus:px-5 focus:py-3 focus:text-sm focus:font-semibold" href="#primary">
			<?php esc_html_e( 'Skip to content', 'novavault' ); ?>
		</a>
		<?php
	}
endif;

if ( ! function_exists( 'novavault_brand' ) ) :
	/**
	 * Print the brand block: bolt tile, title and tagline.
	 */
	function novavault_brand() {
		$title   = novavault_get_mod( 'brand_title' );
		$tagline = novavault_get_mod( 'brand_tagline' );

		if ( '' === $title ) {
			$title = get_bloginfo( 'name' );
		}
		?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 rounded-2xl" rel="home">
			<span class="w-11 h-11 rounded-xl grid place-items-center bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 text-white text-lg shadow-lg shadow-fuchsia-500/30" aria-hidden="true">
				<i class="fa-solid fa-bolt"></i>
			</span>
			<span>
				<span class="block font-extrabold tracking-tight text-lg leading-none"><?php echo esc_html( $title ); ?></span>
				<?php if ( '' !== $tagline ) : ?>
					<span class="block text-[11px] text-transparent bg-clip-text bg-gradient-to-r from-violet-300 to-pink-300 tracking-[.2em] uppercase font-bold"><?php echo esc_html( $tagline ); ?></span>
				<?php endif; ?>
			</span>
		</a>
		<?php
	}
endif;

if ( ! function_exists( 'novavault_search_form' ) ) :
	/**
	 * Print the download search form.
	 */
	function novavault_search_form( $context = 'desktop' ) {
		$is_mobile = ( 'mobile' === $context );
		$input_id  = $is_mobile ? 'novavault-search-mobile' : 'novavault-search-desktop';
		$classes   = $is_mobile
			? 'md:hidden flex w-full items-center gap-2 text-sm bg-black/40 border border-white/10 rounded-full px-2 py-1.5 pl-4 mb-12 focus-within:border-fuchsia-400/60 transition'
			: 'hidden md:flex items-center gap-2 text-sm bg-black/40 border border-white/10 rounded-full px-2 py-1.5 pl-4 w-80 focus-within:border-fuchsia-400/60 transition';
		$input_cls = 'bg-transparent outline-none placeholder:text-zinc-600 w-full min-w-0 text-sm';
		?>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $classes ); ?>" data-novavault-search>
			<label for="<?php echo esc_attr( $input_id ); ?>" class="sr-only"><?php esc_html_e( 'Search downloads', 'novavault' ); ?></label>
			<i class="fa-solid fa-magnifying-glass text-zinc-500" aria-hidden="true"></i>
			<input
				id="<?php echo esc_attr( $input_id ); ?>"
				type="search"
				name="q"
				placeholder="<?php esc_attr_e( 'Search files, tags...', 'novavault' ); ?>"
				autocomplete="off"
				class="<?php echo esc_attr( $input_cls ); ?>"
				data-novavault-search-input
			/>
			<button type="submit" class="bg-white text-black rounded-full px-4 py-1.5 font-bold hover:bg-gradient-to-r hover:from-violet-200 hover:to-pink-200 transition">
				<?php esc_html_e( 'Search', 'novavault' ); ?>
			</button>
		</form>
		<?php
	}
endif;

if ( ! function_exists( 'novavault_version_pill' ) ) :
	/**
	 * Print the top-bar pill (label, optional link, icon). Hidden when the label is blank.
	 */
	function novavault_version_pill() {
		$label = novavault_get_mod( 'pill_label' );

		if ( '' === $label ) {
			return;
		}

		$url     = novavault_get_mod( 'pill_url' );
		$icon    = novavault_sanitize_icon_class( novavault_get_mod( 'pill_icon' ) );
		$classes = 'rounded-full px-5 py-2.5 text-sm font-bold bg-white/5 border border-white/10 inline-flex items-center shrink-0';
		?>
		<?php if ( '' !== $url ) : ?>
			<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $classes . ' hover:border-white/30 hover:bg-white/10 transition' ); ?>" target="_blank" rel="noopener noreferrer">
		<?php else : ?>
			<span class="<?php echo esc_attr( $classes ); ?>">
		<?php endif; ?>
			<?php if ( '' !== $icon ) : ?>
				<i class="<?php echo esc_attr( $icon ); ?> mr-2" aria-hidden="true"></i>
			<?php endif; ?>
			<?php echo esc_html( $label ); ?>
			<?php if ( '' !== $url ) : ?>
				<span class="sr-only"><?php esc_html_e( '(opens in a new tab)', 'novavault' ); ?></span>
			<?php endif; ?>
		<?php if ( '' !== $url ) : ?>
			</a>
		<?php else : ?>
			</span>
		<?php endif; ?>
		<?php
	}
endif;

if ( ! function_exists( 'novavault_the_cards' ) ) :
	/**
	 * Print download cards. Used by index.php and the "Load more" REST endpoint.
	 */
	function novavault_the_cards( $downloads ) {
		foreach ( $downloads as $download ) {
			// One template part for every card: cards differ only in data, not structure.
			get_template_part( 'template-parts/download-card', null, [ 'download' => $download ] );
		}
	}
endif;

if ( ! function_exists( 'novavault_card_meta' ) ) :
	/**
	 * Print the size, version and download-count row of a card.
	 */
	function novavault_card_meta( $download ) {
		$version = novavault_format_version( $download['version'] );

		if ( '' === $download['size'] && '' === $version && '' === $download['downloads'] ) {
			return;
		}
		?>
		<div class="flex items-center gap-4 text-xs text-zinc-500 mt-4 font-semibold">
			<?php if ( '' !== $download['size'] ) : ?>
				<span><i class="fa-solid fa-hard-drive mr-1.5" aria-hidden="true"></i><span class="sr-only"><?php esc_html_e( 'Size:', 'novavault' ); ?> </span><?php echo esc_html( $download['size'] ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $version ) : ?>
				<span><i class="fa-solid fa-tag mr-1.5" aria-hidden="true"></i><span class="sr-only"><?php esc_html_e( 'Version:', 'novavault' ); ?> </span><?php echo esc_html( $version ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $download['downloads'] ) : ?>
				<span class="ml-auto"><i class="fa-solid fa-download mr-1.5" aria-hidden="true"></i><span class="sr-only"><?php esc_html_e( 'Downloads:', 'novavault' ); ?> </span><?php echo esc_html( $download['downloads'] ); ?></span>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'novavault_footer_credit' ) ) :
	/**
	 * Print the footer line: brand, current year and optional note with shield icon.
	 */
	function novavault_footer_credit() {
		$title = novavault_get_mod( 'brand_title' );
		$note  = novavault_get_mod( 'footer_note' );

		if ( '' === $title ) {
			$title = get_bloginfo( 'name' );
		}

		printf(
			esc_html__( '%1$s © %2$s', 'novavault' ),
			esc_html( $title ),
			esc_html( wp_date( 'Y' ) )
		);

		if ( '' !== $note ) {
			echo ' — ' . esc_html( $note );
			echo ' <i class="fa-solid fa-shield-halved text-emerald-400 ml-1" aria-hidden="true"></i>';
		}
	}
endif;

