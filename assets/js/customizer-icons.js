/**
 * DS Nice Chronicles — sélecteur d'icônes du Customizer.
 */
(function (api, $) {
	'use strict';

	var cfg = window.dsNiceChroniclesIcons || {};
	var PAGE = 240; // icônes affichées à la fois
	var dataPromise = null;

	// Charge la liste une seule fois, à la première ouverture.
	function loadData() {
		if (!dataPromise) {
			dataPromise = $.getJSON(cfg.url);
		}
		return dataPromise;
	}

	// « solid fa-rocket » -> « fas fa-rocket » (classes Font Awesome natives).
	function faClass(value) {
		var map = { solid: 'fas', regular: 'far', brands: 'fab' };
		var parts = String(value || '').trim().split(/\s+/);
		var style = map[parts[0]] ? map[parts[0]] : 'fas';
		var name = parts.filter(function (p) { return p.indexOf('fa-') === 0; })[0];
		return name ? style + ' ' + name : '';
	}

	function normalize(s) {
		return String(s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
	}

	api.controlConstructor['ds-icon'] = api.Control.extend({
		ready: function () {
			var control = this;
			var $c = control.container;
			var $preview = $c.find('.ds-icon-preview');
			var $toggle = $c.find('.ds-icon-toggle');
			var $panel = $c.find('.ds-icon-panel');
			var $search = $c.find('.ds-icon-search');
			var $cat = $c.find('.ds-icon-category');
			var $grid = $c.find('.ds-icon-grid');
			var $status = $c.find('.ds-icon-status');
			var $more = $c.find('.ds-icon-more');
			var icons = [];
			var results = [];
			var shown = 0;
			var ready = false;

			function updatePreview() {
				var cls = faClass(control.setting.get());
				$preview.empty();
				if (cls) {
					$preview.append($('<i>').addClass(cls));
					$c.find('.ds-icon-clear').show();
				} else {
					$preview.append($('<span class="ds-icon-none">').text(cfg.i18n.none));
					$c.find('.ds-icon-clear').hide();
				}
				$grid.find('.ds-icon-item').each(function () {
					var on = $(this).data('value') === control.setting.get();
					$(this).toggleClass('is-selected', on).attr('aria-selected', on ? 'true' : 'false');
				});
			}

			function renderMore() {
				var current = control.setting.get();
				var frag = document.createDocumentFragment();
				results.slice(shown, shown + PAGE).forEach(function (ic) {
					var b = document.createElement('button');
					b.type = 'button';
					b.className = 'ds-icon-item' + (ic.c === current ? ' is-selected' : '');
					b.setAttribute('role', 'option');
					b.setAttribute('aria-selected', ic.c === current ? 'true' : 'false');
					b.setAttribute('title', ic.l + ' (' + ic.c + ')');
					b.setAttribute('aria-label', ic.l);
					b.dataset.value = ic.c;
					var i = document.createElement('i');
					i.className = faClass(ic.c);
					i.setAttribute('aria-hidden', 'true');
					b.appendChild(i);
					frag.appendChild(b);
				});
				$grid[0].appendChild(frag);
				shown = Math.min(shown + PAGE, results.length);
				$more.prop('hidden', shown >= results.length);
				$status.text(results.length ? cfg.i18n.count.replace('%1$d', shown).replace('%2$d', results.length) : cfg.i18n.noResult);
			}

			function filter() {
				var q = normalize($search.val()).split(/\s+/).filter(Boolean);
				var cat = $cat.val();
				results = icons.filter(function (ic) {
					if (cat && ic.k.indexOf(cat) === -1) { return false; }
					return q.every(function (w) { return ic._s.indexOf(w) !== -1; });
				});
				shown = 0;
				$grid.empty();
				renderMore();
			}

			function open() {
				$panel.prop('hidden', false);
				$toggle.attr('aria-expanded', 'true').text(cfg.i18n.close);
				if (ready) { $search.trigger('focus'); return; }
				$status.text(cfg.i18n.loading);
				loadData().done(function (data) {
					icons = data.icons.map(function (ic) {
						ic._s = normalize(ic.s + ' ' + ic.l);
						return ic;
					});
					data.categories.forEach(function (cat) {
						$cat.append($('<option>').val(cat.id).text(cat.l));
					});
					ready = true;
					filter();
					$search.trigger('focus');
				}).fail(function () {
					$status.text(cfg.i18n.error);
				});
			}

			function close() {
				$panel.prop('hidden', true);
				$toggle.attr('aria-expanded', 'false').text(cfg.i18n.choose);
			}

			$toggle.on('click', function () {
				if ($panel.prop('hidden')) { open(); } else { close(); }
			});
			$c.find('.ds-icon-clear').on('click', function () { control.setting.set(''); });
			$more.on('click', renderMore);
			$cat.on('change', filter);
			var t;
			$search.on('input', function () { clearTimeout(t); t = setTimeout(filter, 150); });
			$grid.on('click', '.ds-icon-item', function () {
				control.setting.set($(this).data('value'));
				close();
				$toggle.trigger('focus');
			});

			control.setting.bind(updatePreview);
			updatePreview();
		}
	});
})(wp.customize, jQuery);
