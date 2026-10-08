<?php
/**
 * Site footer
 */

?>
	<footer class="site-footer text-center text-white-600 text-sm mt-16">
		<?php novavault_footer_credit(); ?>
	</footer>
</div>

<div
	id="novavault-toast"
	class="fixed bottom-6 right-6 translate-y-24 opacity-0 motion-safe:transition-all motion-safe:duration-500 glass !bg-vault-toast/95 rounded-2xl p-4 flex gap-3 items-center max-w-sm z-50 shadow-2xl pointer-events-none"
	role="status"
	aria-live="polite"
	aria-atomic="true"
>
	<div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 grid place-items-center shrink-0" aria-hidden="true">
		<i class="fa-solid fa-check text-white"></i>
	</div>
	<div>
		<p id="novavault-toast-title" class="font-bold text-sm"></p>
		<p id="novavault-toast-message" class="text-xs text-zinc-400"></p>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
