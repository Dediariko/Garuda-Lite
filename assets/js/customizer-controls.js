/* Garuda Lite — Customizer: sinkronisasi kotak centang kategori unggulan.
 * Satu centang per kategori; pilihan disalin ke input tersembunyi yang
 * terikat ke setting (nilai tersimpan tetap string slug dipisah koma,
 * sesuai urutan centang dari atas ke bawah). Perubahan input tersembunyi
 * memicu event change supaya Customizer menandai setting kotor dan
 * pratinjau ikut segar (transport refresh, seperti kontrol tema lain).
 * Vanilla JS, tanpa jQuery. */
(function () {
	'use strict';

	function sync(list, fire) {
		var inputs = list.querySelectorAll('input[type="checkbox"]');
		var checked = [];
		var i;
		for (i = 0; i < inputs.length; i++) {
			var row = inputs[i].closest('li');
			if (row) {
				row.classList.toggle('is-checked', inputs[i].checked);
			}
			if (inputs[i].checked) {
				checked.push(inputs[i].value);
			}
		}
		var wrap = list.closest('.garuda-lite-cat-checks-wrap');
		if (!wrap) {
			return;
		}
		var hidden = wrap.querySelector('.garuda-lite-cat-checks-value');
		if (hidden) {
			var next = checked.join(',');
			if (hidden.value !== next) {
				hidden.value = next;
				if (fire) {
					hidden.dispatchEvent(new Event('change', { bubbles: true }));
				}
			}
		}
		var summary = wrap.querySelector('.garuda-lite-cat-checks-summary');
		if (summary) {
			var template = wrap.getAttribute('data-summary-template') || '%1$d of %2$d categories selected';
			summary.textContent = template.replace('%1$d', String(checked.length)).replace('%2$d', String(inputs.length));
		}
	}

	function init() {
		var lists = document.querySelectorAll('.garuda-lite-cat-checks');
		var i;
		for (i = 0; i < lists.length; i++) {
			sync(lists[i], false);
		}
	}

	/* Delegasi: tetap jalan bila Customizer merender ulang kontrol. */
	document.addEventListener('change', function (event) {
		var target = event.target;
		if (target && target.matches && target.matches('.garuda-lite-cat-checks input[type="checkbox"]')) {
			var list = target.closest('.garuda-lite-cat-checks');
			if (list) {
				sync(list, true);
			}
		}
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();

/* Garuda Lite — Customizer: kontrol Menu Sederhana.
 * Satu JSON di input tersembunyi (setting garuda_lite_simple_menu):
 * [{type:'page'|'category'|'link', id|url, label, parent, icon}] —
 * urutan array = urutan tampil di drawer; parent = kunci butir induk
 * lain ('' = tingkat atas); icon = kunci ikon ('' = otomatis,
 * 'none' = tanpa ikon). Centang baru masuk di akhir; hapus-centang
 * mengeluarkan butir (anaknya jadi tingkat atas). Tautan kustom dan
 * kategori anak (AJAX, nonce + manage_categories) ditambahkan lewat
 * tombol di kontrol. Vanilla JS, tanpa jQuery. */
(function () {
	'use strict';

	function keyOf(item) {
		if (!item || !item.type) { return ''; }
		if (item.type === 'link') { return 'link:' + (item.url || ''); }
		return item.type + ':' + (item.id || 0);
	}

	function readItems(wrap) {
		var hidden = wrap.querySelector('.garuda-lite-menu-value');
		if (!hidden || !hidden.value) { return []; }
		try {
			var parsed = JSON.parse(hidden.value);
			return Array.isArray(parsed) ? parsed : [];
		} catch (e) {
			return [];
		}
	}

	function writeItems(wrap, items, fire) {
		var hidden = wrap.querySelector('.garuda-lite-menu-value');
		if (!hidden) { return; }
		var next = items.length ? JSON.stringify(items) : '';
		if (hidden.value !== next) {
			hidden.value = next;
			if (fire) {
				hidden.dispatchEvent(new Event('change', { bubbles: true }));
			}
		}
	}

	function updateSummary(wrap, items) {
		var summary = wrap.querySelector('.garuda-lite-menu-summary');
		if (!summary) { return; }
		var subs = 0;
		var i;
		for (i = 0; i < items.length; i++) {
			if (items[i].parent) { subs++; }
		}
		if (!items.length) {
			summary.textContent = wrap.getAttribute('data-summary-empty') || 'Empty menu — the drawer uses the WordPress Main Menu.';
			return;
		}
		var template = wrap.getAttribute('data-summary-template') || '%1$d butir menu';
		var text = template.replace('%1$d', String(items.length));
		if (subs) {
			var subsTemplate = wrap.getAttribute('data-summary-subs') || ', %1$d sub-menus';
			text += subsTemplate.replace('%1$d', String(subs));
		}
		summary.textContent = text + '.';
	}

	/* Ikon menu: daftar dilokalkan PHP (garudaLiteMenuData.icons:
	 * {kunci: {label, svg}}). Pratinjau di panel memakai cerminan
	 * sisi-JS dari garuda_lite_menu_default_icon_key (PHP) — render
	 * sesungguhnya di drawer memakai PHP, jadi pratinjau hanya
	 * indikatif bila labelnya tidak mengandung kata kunci yang dikenal. */
	function menuIcons() {
		var data = window.garudaLiteMenuData || {};
		return data.icons || {};
	}

	function iconSvg(key) {
		var icons = menuIcons();
		return (icons[key] && icons[key].svg) || '';
	}

	function hasWord(label, word) {
		var esc = word.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
		return new RegExp('(^|[^A-Za-z0-9_])' + esc + '([^A-Za-z0-9_]|$)').test(label);
	}

	function defaultIconKey(item) {
		var label = (item.label || '').toLowerCase();
		var url = (item.url || '').toLowerCase();
		var i, j;
		if (item.type === 'category') {
			var byLabel = { 'guide': 'book', 'panduan': 'book', 'statistics': 'chart', 'statistik': 'chart', 'news': 'news', 'berita': 'news', 'ai music': 'music', 'music': 'music', 'musik': 'music', 'video': 'video', 'tools': 'folder', 'download': 'download', 'unduh': 'download', 'foto': 'image', 'gambar': 'image' };
			if (byLabel[label]) { return byLabel[label]; }
		}
		var words = [
			['home', ['home', 'beranda']],
			['info', ['about', 'tentang', 'kami', 'profil', 'profile']],
			['mail', ['contact', 'kontak', 'hubungi', 'mail', 'email', 'surat']],
			['search', ['search', 'cari', 'pencarian']],
			['music', ['music', 'musik', 'lagu', 'mp3']],
			['news', ['news', 'berita', 'kabar']],
			['chart', ['statistics', 'statistik', 'data', 'chart', 'grafik']],
			['book', ['guide', 'panduan', 'tutorial', 'belajar', 'kursus']],
			['download', ['download', 'unduh', 'unduhan']],
			['video', ['video', 'tonton']],
			['image', ['photo', 'foto', 'gambar', 'galeri', 'gallery']],
			['calendar', ['calendar', 'kalender', 'jadwal', 'event', 'acara']],
			['chat', ['chat', 'obrolan', 'diskusi', 'forum', 'komentar']],
			['user', ['author', 'penulis', 'member', 'anggota', 'akun']],
			['star', ['featured', 'unggulan', 'populer', 'popular', 'terbaik']],
			['folder', ['arsip', 'archive', 'kategori', 'category']]
		];
		for (i = 0; i < words.length; i++) {
			for (j = 0; j < words[i][1].length; j++) {
				if (hasWord(label, words[i][1][j])) { return words[i][0]; }
			}
		}
		if (item.type === 'link') {
			if (url.indexOf('mailto:') === 0) { return 'mail'; }
			return 'link';
		}
		if (item.type === 'category') { return 'tag'; }
		return 'doc';
	}

	function resolveIconKey(item) {
		if (!item) { return ''; }
		if (item.icon === 'none') { return ''; }
		if (item.icon) { return item.icon; }
		return defaultIconKey(item);
	}

	function updateIconPreview(row, item) {
		if (!row) { return; }
		var preview = row.querySelector('.garuda-lite-menu-icon-preview');
		if (!preview) { return; }
		var key = resolveIconKey(item);
		preview.innerHTML = key ? iconSvg(key) : '';
	}

	function buildIconRow(item) {
		var data = window.garudaLiteMenuData || {};
		var icons = menuIcons();
		var iconRow = document.createElement('span');
		iconRow.className = 'garuda-lite-menu-icon-row';
		var preview = document.createElement('span');
		preview.className = 'garuda-lite-menu-icon-preview';
		var key = resolveIconKey(item);
		preview.innerHTML = key ? iconSvg(key) : '';
		iconRow.appendChild(preview);
		var iconLabel = document.createElement('label');
		iconLabel.className = 'garuda-lite-menu-icon-label';
		iconLabel.textContent = (data.iconLabel || 'Icon:') + ' ';
		var select = document.createElement('select');
		select.className = 'garuda-lite-menu-icon';
		select.setAttribute('aria-label', 'Icon for ' + (item.label || ''));
		var optAuto = document.createElement('option');
		optAuto.value = '';
		optAuto.textContent = data.iconAutoLabel || 'Automatic';
		select.appendChild(optAuto);
		var optNone = document.createElement('option');
		optNone.value = 'none';
		optNone.textContent = data.iconNoneLabel || 'No icon';
		select.appendChild(optNone);
		var k;
		for (k in icons) {
			if (!Object.prototype.hasOwnProperty.call(icons, k)) { continue; }
			var opt = document.createElement('option');
			opt.value = k;
			opt.textContent = icons[k].label || k;
			select.appendChild(opt);
		}
		select.value = item.icon || '';
		iconLabel.appendChild(select);
		iconRow.appendChild(iconLabel);
		return iconRow;
	}

	function rebuildOrder(wrap, items) {
		var list = wrap.querySelector('.garuda-lite-menu-order');
		if (!list) { return; }
		while (list.firstChild) { list.removeChild(list.firstChild); }
		var tops = [];
		var i, j;
		for (i = 0; i < items.length; i++) {
			if (!items[i].parent) { tops.push(items[i]); }
		}
		for (i = 0; i < items.length; i++) {
			var item = items[i];
			var key = keyOf(item);
			var row = document.createElement('li');
			row.className = 'garuda-lite-menu-order-row';
			row.setAttribute('data-key', key);
			var label = document.createElement('span');
			label.className = 'garuda-lite-menu-order-label';
			label.textContent = item.label || '';
			row.appendChild(label);
			var select = document.createElement('select');
			select.className = 'garuda-lite-menu-parent';
			select.setAttribute('aria-label', 'Parent for ' + (item.label || ''));
			var optTop = document.createElement('option');
			optTop.value = '';
			optTop.textContent = 'Menu utama';
			select.appendChild(optTop);
			for (j = 0; j < tops.length; j++) {
				var parentKey = keyOf(tops[j]);
				if (parentKey === key) { continue; }
				var opt = document.createElement('option');
				opt.value = parentKey;
				opt.textContent = tops[j].label || '';
				if (item.parent === parentKey) { opt.selected = true; }
				select.appendChild(opt);
			}
			row.appendChild(select);
			var remove = document.createElement('button');
			remove.type = 'button';
			remove.className = 'garuda-lite-menu-remove';
			remove.setAttribute('aria-label', 'Remove ' + (item.label || '') + ' from the menu');
			remove.textContent = '×';
			row.appendChild(remove);
			row.appendChild(buildIconRow(item));
			list.appendChild(row);
		}
		updateSummary(wrap, items);
	}

	/* Samakan butir tersimpan dengan keadaan centang: centang baru
	 * masuk di akhir; hapus-centang mengeluarkan butir dan anaknya
	 * naik jadi tingkat atas. */
	function syncFromCheckboxes(wrap) {
		var items = readItems(wrap);
		var byKey = {};
		var i;
		for (i = 0; i < items.length; i++) { byKey[keyOf(items[i])] = items[i]; }
		var inputs = wrap.querySelectorAll('.garuda-lite-menu-check-input');
		var checkedKeys = {};
		for (i = 0; i < inputs.length; i++) {
			var input = inputs[i];
			var key = input.getAttribute('data-key') || '';
			var row = input.closest('li');
			if (row) { row.classList.toggle('is-checked', input.checked); }
			if (!input.checked) { continue; }
			checkedKeys[key] = true;
			if (!byKey[key]) {
				var item = { type: input.getAttribute('data-type'), label: input.getAttribute('data-label') || '', parent: '' };
				if (item.type === 'link') { item.url = input.getAttribute('data-url') || ''; }
				else { item.id = parseInt(input.getAttribute('data-id') || '0', 10); }
				items.push(item);
				byKey[key] = item;
			}
		}
		var kept = [];
		for (i = 0; i < items.length; i++) {
			var it = items[i];
			if (it.type === 'link') { kept.push(it); continue; }
			if (checkedKeys[keyOf(it)]) { kept.push(it); }
		}
		var keptKeys = {};
		for (i = 0; i < kept.length; i++) { keptKeys[keyOf(kept[i])] = true; }
		for (i = 0; i < kept.length; i++) {
			if (kept[i].parent && !keptKeys[kept[i].parent]) { kept[i].parent = ''; }
		}
		return kept;
	}

	function initMenu() {
		var wraps = document.querySelectorAll('.garuda-lite-menu-wrap');
		var i;
		for (i = 0; i < wraps.length; i++) {
			var items = syncFromCheckboxes(wraps[i]);
			writeItems(wraps[i], items, false);
			rebuildOrder(wraps[i], items);
		}
	}

	document.addEventListener('change', function (event) {
		var target = event.target;
		if (!target || !target.matches) { return; }
		var wrap = target.closest ? target.closest('.garuda-lite-menu-wrap') : null;
		if (!wrap) { return; }
		if (target.matches('.garuda-lite-menu-check-input')) {
			var items = syncFromCheckboxes(wrap);
			writeItems(wrap, items, true);
			rebuildOrder(wrap, items);
		} else if (target.matches('.garuda-lite-menu-parent')) {
			var all = readItems(wrap);
			var row = target.closest('.garuda-lite-menu-order-row');
			var key = row ? row.getAttribute('data-key') : '';
			var k;
			for (k = 0; k < all.length; k++) {
				if (keyOf(all[k]) === key) { all[k].parent = target.value; break; }
			}
			writeItems(wrap, all, true);
			rebuildOrder(wrap, all);
		} else if (target.matches('.garuda-lite-menu-icon')) {
			/* Ganti ikon: simpan + segarkan pratinjau saja (tanpa
			 * rebuild agar fokus tetap di dropdown). */
			var iconItems = readItems(wrap);
			var iconRow = target.closest('.garuda-lite-menu-order-row');
			var iconKey = iconRow ? iconRow.getAttribute('data-key') : '';
			var m;
			var iconItem = null;
			for (m = 0; m < iconItems.length; m++) {
				if (keyOf(iconItems[m]) === iconKey) {
					iconItems[m].icon = target.value;
					iconItem = iconItems[m];
					break;
				}
			}
			writeItems(wrap, iconItems, true);
			updateIconPreview(iconRow, iconItem);
		}
	});

	document.addEventListener('click', function (event) {
		var target = event.target;
		if (!target || !target.matches) { return; }
		var wrap = target.closest ? target.closest('.garuda-lite-menu-wrap') : null;
		if (!wrap) { return; }
		if (target.matches('.garuda-lite-menu-remove')) {
			var row = target.closest('.garuda-lite-menu-order-row');
			var key = row ? row.getAttribute('data-key') : '';
			var input = wrap.querySelector('.garuda-lite-menu-check-input[data-key="' + key.replace(/"/g, '') + '"]');
			if (input) {
				input.checked = false;
			}
			var items = syncFromCheckboxes(wrap);
			if (!input) {
				/* Tautan kustom: tidak ada centang — buang dari JSON. */
				items = readItems(wrap).filter(function (it) { return keyOf(it) !== key; });
			}
			writeItems(wrap, items, true);
			rebuildOrder(wrap, items);
		} else if (target.matches('.garuda-lite-menu-add-link')) {
			var labelInput = wrap.querySelector('.garuda-lite-menu-link-label');
			var urlInput = wrap.querySelector('.garuda-lite-menu-link-url');
			var msg = wrap.querySelector('.garuda-lite-menu-link-msg');
			var label = labelInput ? labelInput.value.trim() : '';
			var url = urlInput ? urlInput.value.trim() : '';
			var ok = label !== '' && (/^https?:\/\//i.test(url) || url.charAt(0) === '/');
			if (!ok) {
				if (msg) {
					msg.textContent = 'Isi label dan URL yang sah (https://… atau berawalan /).';
					msg.classList.add('is-error');
				}
				return;
			}
			var list = readItems(wrap);
			var linkKey = 'link:' + url;
			var exists = list.some(function (it) { return keyOf(it) === linkKey; });
			if (!exists) {
				list.push({ type: 'link', url: url, label: label, parent: '' });
			}
			writeItems(wrap, list, true);
			rebuildOrder(wrap, list);
			if (labelInput) { labelInput.value = ''; }
			if (urlInput) { urlInput.value = ''; }
			if (msg) {
				msg.textContent = exists ? 'Tautan itu sudah ada di menu.' : 'Tautan ditambahkan ke menu.';
				msg.classList.remove('is-error');
			}
		} else if (target.matches('.garuda-lite-menu-create-cat')) {
			var nameInput = wrap.querySelector('.garuda-lite-menu-newcat-name');
			var parentSelect = wrap.querySelector('.garuda-lite-menu-newcat-parent');
			var catMsg = wrap.querySelector('.garuda-lite-menu-newcat-msg');
			var name = nameInput ? nameInput.value.trim() : '';
			var parentId = parentSelect ? parseInt(parentSelect.value || '0', 10) : 0;
			var data = window.garudaLiteMenuData || {};
			if (!name) {
				if (catMsg) {
					catMsg.textContent = 'Isi dulu nama kategorinya.';
					catMsg.classList.add('is-error');
				}
				return;
			}
			if (!data.ajaxUrl || !data.nonce) {
				if (catMsg) {
					catMsg.textContent = 'AJAX Customizer tidak tersedia — simpan dulu, lalu buat kategori dari Posts > Categories.';
					catMsg.classList.add('is-error');
				}
				return;
			}
			target.disabled = true;
			if (catMsg) {
				catMsg.textContent = 'Membuat kategori…';
				catMsg.classList.remove('is-error');
			}
			fetch(data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: new URLSearchParams({ action: 'garuda_lite_create_category', nonce: data.nonce, name: name, parent: String(parentId) })
			}).then(function (resp) { return resp.json(); }).then(function (json) {
				target.disabled = false;
				if (!json || !json.success || !json.data) {
					if (catMsg) {
						catMsg.textContent = (json && json.data && json.data.message) ? json.data.message : 'Category creation failed.';
						catMsg.classList.add('is-error');
					}
					return;
				}
				var term = json.data;
				/* 1) Tambah baris centang ke daftar kategori + opsi induk. */
				var catList = wrap.querySelector('.garuda-lite-menu-cats');
				if (catList) {
					var li = document.createElement('li');
					li.className = 'garuda-lite-menu-check is-checked is-empty';
					var lab = document.createElement('label');
					var cb = document.createElement('input');
					cb.type = 'checkbox';
					cb.className = 'garuda-lite-menu-check-input';
					cb.setAttribute('data-key', 'category:' + term.id);
					cb.setAttribute('data-type', 'category');
					cb.setAttribute('data-id', String(term.id));
					cb.setAttribute('data-label', term.name);
					cb.checked = true;
					lab.appendChild(cb);
					var nm = document.createElement('span');
					nm.className = 'garuda-lite-menu-name';
					nm.textContent = term.name;
					lab.appendChild(nm);
					var ct = document.createElement('span');
					ct.className = 'garuda-lite-menu-count';
					ct.textContent = '(0)';
					lab.appendChild(ct);
					var pill = document.createElement('span');
					pill.className = 'garuda-lite-menu-empty';
					pill.textContent = 'empty';
					lab.appendChild(pill);
					li.appendChild(lab);
					catList.appendChild(li);
				}
				if (parentSelect) {
					var opt = document.createElement('option');
					opt.value = String(term.id);
					opt.textContent = term.name;
					parentSelect.appendChild(opt);
				}
				/* 2) Masukkan ke menu; bila induknya sudah di menu, jadikan
				 *    sub-menu dari induk itu (sesuai pilihan "Induk" tadi). */
				var items = syncFromCheckboxes(wrap);
				var newKey = 'category:' + term.id;
				var parentKey = parentId ? 'category:' + parentId : '';
				var p;
				for (p = 0; p < items.length; p++) {
					if (keyOf(items[p]) === newKey && parentKey) {
						var parentInMenu = items.some(function (it) { return keyOf(it) === parentKey && !it.parent; });
						if (parentInMenu) { items[p].parent = parentKey; }
					}
				}
				writeItems(wrap, items, true);
				rebuildOrder(wrap, items);
				if (nameInput) { nameInput.value = ''; }
				if (catMsg) {
					catMsg.textContent = 'Category "' + term.name + '" created and added to the menu.';
					catMsg.classList.remove('is-error');
				}
			}).catch(function () {
				target.disabled = false;
				if (catMsg) {
					catMsg.textContent = 'Category creation failed (network).';
					catMsg.classList.add('is-error');
				}
			});
		}
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initMenu);
	} else {
		initMenu();
	}
})();
