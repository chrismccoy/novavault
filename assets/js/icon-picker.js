/**
 * Icon picker
 *
 * Font Awesome picker modal for the download Icon field and the category Icon field.
 */
(function ($) {
	'use strict';

	var ICONS = [
		'fa-address-book', 'fa-address-card', 'fa-anchor', 'fa-apple-whole', 'fa-asterisk',
		'fa-atom', 'fa-award', 'fa-baby', 'fa-bacon', 'fa-bacteria',
		'fa-bag-shopping', 'fa-ban', 'fa-ban-smoking', 'fa-bandage', 'fa-barcode',
		'fa-bars', 'fa-bars-progress', 'fa-baseball', 'fa-baseball-bat-ball', 'fa-basket-shopping',
		'fa-basketball', 'fa-bath', 'fa-battery-empty', 'fa-battery-full', 'fa-bed',
		'fa-bed-pulse', 'fa-beer-mug-empty', 'fa-bell', 'fa-bezier-curve', 'fa-bicycle',
		'fa-binoculars', 'fa-biohazard', 'fa-bitcoin-sign', 'fa-blog', 'fa-bolt',
		'fa-bolt-lightning', 'fa-bomb', 'fa-bone', 'fa-bong', 'fa-book',
		'fa-book-open', 'fa-bookmark', 'fa-bottle-droplet', 'fa-bottle-water', 'fa-bowl-food',
		'fa-bowl-rice', 'fa-bowling-ball', 'fa-box', 'fa-box-archive', 'fa-box-open',
		'fa-brain', 'fa-bread-slice', 'fa-bridge', 'fa-briefcase', 'fa-briefcase-medical',
		'fa-broom', 'fa-brush', 'fa-bucket', 'fa-bug', 'fa-bugs',
		'fa-building', 'fa-bullhorn', 'fa-bullseye', 'fa-burger', 'fa-bus',
		'fa-calculator', 'fa-calendar', 'fa-camera', 'fa-camera-retro', 'fa-campground',
		'fa-candy-cane', 'fa-cannabis', 'fa-capsules', 'fa-car', 'fa-car-battery',
		'fa-car-burst', 'fa-carrot', 'fa-cart-plus', 'fa-cart-shopping', 'fa-cash-register',
		'fa-cat', 'fa-certificate', 'fa-chair', 'fa-chalkboard', 'fa-chalkboard-user',
		'fa-champagne-glasses', 'fa-charging-station', 'fa-chart-line', 'fa-chart-pie', 'fa-check',
		'fa-cheese', 'fa-chess', 'fa-child', 'fa-children', 'fa-church',
		'fa-circle-play', 'fa-city', 'fa-clapperboard', 'fa-clipboard', 'fa-clock',
		'fa-cloud', 'fa-cloud-arrow-down', 'fa-code', 'fa-code-branch', 'fa-coins',
		'fa-comment', 'fa-comments', 'fa-compass', 'fa-compass-drafting', 'fa-compress',
		'fa-computer', 'fa-cookie', 'fa-cookie-bite', 'fa-copy', 'fa-couch',
		'fa-cow', 'fa-credit-card', 'fa-crop-simple', 'fa-cross', 'fa-crow',
		'fa-crown', 'fa-crutch', 'fa-cube', 'fa-cubes', 'fa-database',
		'fa-desktop', 'fa-diamond', 'fa-dice', 'fa-display', 'fa-dna',
		'fa-dog', 'fa-dollar-sign', 'fa-dove', 'fa-download', 'fa-dragon',
		'fa-draw-polygon', 'fa-droplet', 'fa-drum', 'fa-dumbbell', 'fa-dumpster',
		'fa-dumpster-fire', 'fa-dungeon', 'fa-egg', 'fa-eject', 'fa-elevator',
		'fa-envelope', 'fa-envelope-open-text', 'fa-eraser', 'fa-ethernet', 'fa-exclamation',
		'fa-explosion', 'fa-eye', 'fa-face-angry', 'fa-face-grimace', 'fa-face-grin',
		'fa-face-laugh', 'fa-fan', 'fa-faucet', 'fa-faucet-drip', 'fa-fax',
		'fa-feather', 'fa-file', 'fa-file-audio', 'fa-file-code', 'fa-file-csv',
		'fa-file-excel', 'fa-file-image', 'fa-file-lines', 'fa-file-pdf', 'fa-file-powerpoint',
		'fa-file-video', 'fa-file-word', 'fa-file-zipper', 'fa-film', 'fa-fingerprint',
		'fa-fire', 'fa-fire-burner', 'fa-fire-extinguisher', 'fa-fish', 'fa-flag',
		'fa-flag-usa', 'fa-flask', 'fa-floppy-disk', 'fa-folder', 'fa-font',
		'fa-football', 'fa-frog', 'fa-gamepad', 'fa-gas-pump', 'fa-gauge',
		'fa-gavel', 'fa-gear', 'fa-gears', 'fa-gem', 'fa-genderless',
		'fa-ghost', 'fa-gift', 'fa-gifts', 'fa-glass-water', 'fa-glasses',
		'fa-globe', 'fa-golf-ball-tee', 'fa-graduation-cap', 'fa-grip', 'fa-guitar',
		'fa-gun', 'fa-hammer', 'fa-hand', 'fa-handcuffs', 'fa-hands',
		'fa-handshake', 'fa-hard-drive', 'fa-hashtag', 'fa-headphones', 'fa-headphones-simple',
		'fa-headset', 'fa-heart', 'fa-helicopter', 'fa-highlighter', 'fa-hippo',
		'fa-hockey-puck', 'fa-horse', 'fa-horse-head', 'fa-hospital', 'fa-hot-tub-person',
		'fa-hotdog', 'fa-hotel', 'fa-hourglass', 'fa-house', 'fa-house-fire',
		'fa-hurricane', 'fa-i-cursor', 'fa-ice-cream', 'fa-icicles', 'fa-icons',
		'fa-id-badge', 'fa-id-card', 'fa-igloo', 'fa-image', 'fa-images',
		'fa-inbox', 'fa-info', 'fa-jar', 'fa-jedi', 'fa-jet-fighter',
		'fa-joint', 'fa-key', 'fa-keyboard', 'fa-laptop', 'fa-laptop-code',
		'fa-layer-group', 'fa-leaf', 'fa-lemon', 'fa-lightbulb', 'fa-link',
		'fa-lock', 'fa-lungs', 'fa-magnet', 'fa-magnifying-glass', 'fa-map',
		'fa-mars', 'fa-martini-glass', 'fa-mask', 'fa-mask-ventilator', 'fa-medal',
		'fa-memory', 'fa-message', 'fa-microchip', 'fa-microphone', 'fa-microphone-lines',
		'fa-microscope', 'fa-mitten', 'fa-mobile', 'fa-mobile-screen', 'fa-money-bill',
		'fa-money-bills', 'fa-money-check', 'fa-moon', 'fa-mosquito', 'fa-motorcycle',
		'fa-mountain', 'fa-mug-hot', 'fa-music', 'fa-newspaper', 'fa-note-sticky',
		'fa-object-group', 'fa-oil-can', 'fa-oil-well', 'fa-otter', 'fa-pager',
		'fa-paint-roller', 'fa-paintbrush', 'fa-palette', 'fa-paper-plane', 'fa-paperclip',
		'fa-passport', 'fa-paste', 'fa-pause', 'fa-paw', 'fa-peace',
		'fa-pen', 'fa-pen-nib', 'fa-pen-ruler', 'fa-pencil', 'fa-person',
		'fa-phone', 'fa-photo-film', 'fa-piggy-bank', 'fa-pills', 'fa-pizza-slice',
		'fa-plane', 'fa-play', 'fa-plug', 'fa-plus', 'fa-poo',
		'fa-poo-storm', 'fa-poop', 'fa-power-off', 'fa-prescription', 'fa-prescription-bottle',
		'fa-print', 'fa-pump-soap', 'fa-puzzle-piece', 'fa-question', 'fa-radiation',
		'fa-radio', 'fa-rainbow', 'fa-ranking-star', 'fa-receipt', 'fa-recycle',
		'fa-reply', 'fa-restroom', 'fa-retweet', 'fa-ribbon', 'fa-ring',
		'fa-road', 'fa-robot', 'fa-rocket', 'fa-rug', 'fa-ruler',
		'fa-sailboat', 'fa-school', 'fa-scissors', 'fa-screwdriver', 'fa-scroll',
		'fa-server', 'fa-shapes', 'fa-share', 'fa-shield', 'fa-shield-halved',
		'fa-ship', 'fa-shirt', 'fa-shop', 'fa-shop-lock', 'fa-shop-slash',
		'fa-shower', 'fa-shrimp', 'fa-shuffle', 'fa-signature', 'fa-sink',
		'fa-skull', 'fa-skull-crossbones', 'fa-sleigh', 'fa-sliders', 'fa-smog',
		'fa-smoking', 'fa-snowflake', 'fa-snowman', 'fa-snowplow', 'fa-soap',
		'fa-socks', 'fa-spa', 'fa-spider', 'fa-spoon', 'fa-spray-can',
		'fa-stairs', 'fa-stamp', 'fa-stapler', 'fa-star', 'fa-stethoscope',
		'fa-stop', 'fa-stopwatch', 'fa-store', 'fa-store-slash', 'fa-suitcase',
		'fa-sun', 'fa-swatchbook', 'fa-syringe', 'fa-table', 'fa-table-cells',
		'fa-tablet', 'fa-tablets', 'fa-tag', 'fa-tags', 'fa-tape',
		'fa-taxi', 'fa-teeth', 'fa-teeth-open', 'fa-tent', 'fa-tents',
		'fa-terminal', 'fa-thermometer', 'fa-thumbs-down', 'fa-thumbs-up', 'fa-thumbtack',
		'fa-ticket', 'fa-timeline', 'fa-toilet', 'fa-toilet-paper', 'fa-toilet-portable',
		'fa-toilets-portable', 'fa-toolbox', 'fa-tooth', 'fa-tornado', 'fa-tractor',
		'fa-traffic-light', 'fa-trailer', 'fa-train', 'fa-transgender', 'fa-trash',
		'fa-tree', 'fa-trophy', 'fa-truck', 'fa-tv', 'fa-umbrella',
		'fa-unlock', 'fa-upload', 'fa-user', 'fa-users', 'fa-utensils',
		'fa-van-shuttle', 'fa-vault', 'fa-vest', 'fa-video', 'fa-virus',
		'fa-viruses', 'fa-volcano', 'fa-volleyball', 'fa-vr-cardboard', 'fa-walkie-talkie',
		'fa-wallet', 'fa-wand-magic', 'fa-wand-magic-sparkles', 'fa-warehouse', 'fa-water',
		'fa-wave-square', 'fa-wheelchair', 'fa-whiskey-glass', 'fa-wifi', 'fa-wind',
		'fa-wine-bottle', 'fa-wine-glass', 'fa-worm', 'fa-wrench', 'fa-x-ray'
	];

	var STYLE = /(^|\s)(fa|fas|far|fab|fal|fad|fa-solid|fa-regular|fa-brands|fa-light|fa-thin|fa-duotone)(\s|$)/;
	var activeInput = null;

	function strings() {
		return (window.novavaultIconPicker && window.novavaultIconPicker.i18n) || {};
	}

	function withStylePrefix(iconClass) {
		iconClass = $.trim(String(iconClass || '')).replace(/\s+/g, ' ').toLowerCase();

		if (!iconClass) {
			return '';
		}

		return STYLE.test(iconClass) ? iconClass : 'fa-solid ' + iconClass;
	}

	function renderGrid(icons) {
		var $grid = $('#novavault-icon-picker-grid').empty();

		if (!icons.length) {
			$('<p class="novavault-icon-picker__no-results"></p>').text(strings().noResults || 'No icons found.').appendTo($grid);
			return;
		}

		var fragment = document.createDocumentFragment();

		$.each(icons, function (i, iconClass) {
			var button = document.createElement('button');
			var glyph = document.createElement('i');
			var label = document.createElement('span');

			button.type = 'button';
			button.className = 'novavault-icon-picker__icon';
			button.setAttribute('data-icon', iconClass);
			button.title = iconClass;
			glyph.className = withStylePrefix(iconClass);
			glyph.setAttribute('aria-hidden', 'true');
			label.textContent = iconClass.replace('fa-', '');
			button.appendChild(glyph);
			button.appendChild(label);
			fragment.appendChild(button);
		});

		$grid[0].appendChild(fragment);
	}

	function updatePreview($field, value) {
		var iconClass = withStylePrefix(value);

		$field.find('.novavault-icon-picker__preview').attr('class', 'novavault-icon-picker__preview' + (iconClass ? ' ' + iconClass : ''));
		$field.find('.novavault-icon-picker__input-wrap').toggleClass('novavault-icon-picker__input-wrap--has-icon', !!iconClass);
	}

	function setIcon($input, value) {
		if (!$input.length) {
			return;
		}

		$input.val(withStylePrefix(value));
		$input[0].dispatchEvent(new Event('input', { bubbles: true }));
		$input[0].dispatchEvent(new Event('change', { bubbles: true }));
	}

	function openModal($input) {
		var $modal = $('#novavault-icon-picker-modal');

		activeInput = $input;
		$('#novavault-icon-picker-search').val('');
		renderGrid(ICONS);
		$modal.fadeIn(150);
		$('#novavault-icon-picker-search').trigger('focus');
	}

	function closeModal() {
		$('#novavault-icon-picker-modal').fadeOut(150);

		if (activeInput) {
			activeInput.trigger('focus');
		}
	}

	function init() {
		var $modal = $('#novavault-icon-picker-modal');

		if (!$modal.length) {
			return;
		}

		$(document).on('click.novavaultIconPicker', '.novavault-icon-picker__open', function (e) {
			e.preventDefault();
			openModal($('#' + $(this).data('target')));
		});

		$(document).on('click.novavaultIconPicker', '.novavault-icon-picker__clear', function (e) {
			e.preventDefault();
			setIcon($('#' + $(this).data('target')), '');
		});

		$(document).on('input.novavaultIconPicker change.novavaultIconPicker', '.novavault-icon-picker__input', function () {
			updatePreview($(this).closest('.novavault-icon-picker'), $(this).val());
		});

		$modal.on('click', function (e) {
			if (e.target === this || $(e.target).closest('.novavault-icon-picker__close').length) {
				closeModal();
			}
		});

		$(document).on('keydown.novavaultIconPicker', function (e) {
			if ('Escape' === e.key && $modal.is(':visible')) {
				closeModal();
			}
		});

		$('#novavault-icon-picker-search').on('input', function () {
			var query = $.trim($(this).val()).toLowerCase();

			renderGrid(query ? ICONS.filter(function (iconClass) {
				return iconClass.indexOf(query) !== -1;
			}) : ICONS);
		});

		$('#novavault-icon-picker-grid').on('click', '.novavault-icon-picker__icon', function () {
			if (activeInput) {
				setIcon(activeInput, $(this).data('icon'));
			}

			closeModal();
		});

		$(document).ajaxSuccess(function (event, xhr, settings) {
			if (settings && 'string' === typeof settings.data && -1 !== settings.data.indexOf('action=add-tag')) {
				$('#addtag .novavault-icon-picker').each(function () {
					updatePreview($(this), '');
				});
			}
		});
	}

	$(init);
})(jQuery);
