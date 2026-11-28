/* Garuda Lite — vanilla JS, tanpa jQuery. Drawer HP, pencarian, mode gelap, daftar isi tersembunyi. */
(function () {
  'use strict';
  var root = document.documentElement;

  /* Mode gelap: simpan pilihan, hormati prefers-color-scheme */
  try {
    var saved = localStorage.getItem('garuda-lite-theme');
    if (saved) root.setAttribute('data-theme', saved);
  } catch (e) {}
  (function () {
    var isDark = root.getAttribute('data-theme') === 'dark' ||
      (!root.getAttribute('data-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
    ['garudaLiteDarkToggle', 'garudaLiteBarDarkToggle', 'garudaLiteRailDarkToggle'].forEach(function (id) {
      var b = document.getElementById(id);
      if (b) b.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    });
  })();
  function toggleDark() {
    var isDark = root.getAttribute('data-theme') === 'dark' ||
      (!root.getAttribute('data-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
    var next = isDark ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('garuda-lite-theme', next); } catch (e) {}
    ['garudaLiteDarkToggle', 'garudaLiteBarDarkToggle', 'garudaLiteRailDarkToggle'].forEach(function (id) {
      var b = document.getElementById(id);
      if (b) b.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
    });
  }
  ['garudaLiteDarkToggle', 'garudaLiteBarDarkToggle', 'garudaLiteRailDarkToggle'].forEach(function (id) {
    var b = document.getElementById(id);
    if (b) b.addEventListener('click', toggleDark);
  });

  /* Drawer HP: kunci halaman belakang, scroll hanya di dalam drawer */
  var drawer = document.getElementById('garudaLiteDrawer');
  var overlay = document.getElementById('garudaLiteOverlay');
  var openBtn = document.getElementById('garudaLiteMenuBtn');
  var closeBtn = document.getElementById('garudaLiteCloseMenu');
  function openMenu() {
    if (!drawer) return;
    drawer.classList.add('open');
    drawer.setAttribute('aria-hidden', 'false');
    if (overlay) overlay.classList.add('open');
    document.body.classList.add('garuda-lite-locked');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
    if (closeBtn) closeBtn.focus();
  }
  function closeMenu() {
    if (!drawer) return;
    drawer.classList.remove('open');
    drawer.setAttribute('aria-hidden', 'true');
    if (overlay) overlay.classList.remove('open');
    document.body.classList.remove('garuda-lite-locked');
    if (openBtn) { openBtn.setAttribute('aria-expanded', 'false'); openBtn.focus(); }
  }
  if (openBtn) openBtn.addEventListener('click', openMenu);
  if (closeBtn) closeBtn.addEventListener('click', closeMenu);
  if (overlay) overlay.addEventListener('click', closeMenu);

  /* Sub-menu drawer (Menu Sederhana + menu WP 'primary'): ketuk tombol
     chevron di samping tautan induk untuk buka/tutup. Tautan induk
     sendiri tidak diubah (tetap menavigasi). Tombol <button> asli:
     keyboard Tab + Enter/Spasi; aria-expanded + label ikut berubah. */
  document.addEventListener('click', function (ev) {
    var btn = ev.target && ev.target.closest ? ev.target.closest('.drawer-sub-toggle') : null;
    if (!btn) return;
    var li = btn.closest('li');
    if (!li) return;
    var open = li.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    var label = btn.getAttribute('data-label') || '';
    var gl = window.garudaLiteMain || {};
    btn.setAttribute('aria-label', (open ? (gl.closeSubMenu || 'Close sub-menu') : (gl.openSubMenu || 'Open sub-menu')) + ' ' + label);
  });
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') { closeMenu(); closeToc(); var sb = document.getElementById('garudaLiteSearchbar'); if (sb) sb.classList.remove('open'); }
  });

  /* Bilah pencarian (tombol header saja sejak v1.3.18 — tombol
     Search di sticky bar HP dihilangkan atas perintah pemilik) */
  var searchbar = document.getElementById('garudaLiteSearchbar');
  function toggleSearch(scrollTop) {
    if (!searchbar) return;
    var open = searchbar.classList.toggle('open');
    ['garudaLiteSearchBtn', 'garudaLiteBarSearchBtn'].forEach(function (id) {
      var b = document.getElementById(id);
      if (b) b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    if (open) {
      if (scrollTop) window.scrollTo({ top: 0, behavior: 'smooth' });
      var inp = searchbar.querySelector('input[type="search"]');
      if (inp) inp.focus();
    }
  }
  var searchBtn = document.getElementById('garudaLiteSearchBtn');
  if (searchBtn && searchbar) searchBtn.addEventListener('click', function () { toggleSearch(false); });
  /* Sticky bar HP: tombol Menu membuka drawer yang sama */
  var barMenuBtn = document.getElementById('garudaLiteBarMenuBtn');
  if (barMenuBtn) barMenuBtn.addEventListener('click', openMenu);

  /* Rel ikon kiri DESKTOP: Menu membuka drawer yang sama; Search fokus ke
     kolom pencarian inline di header (di layar sempit: buka bilah pencarian);
     panah = ke atas. */
  var railMenuBtn = document.getElementById('garudaLiteRailMenuBtn');
  if (railMenuBtn) railMenuBtn.addEventListener('click', openMenu);
  var railSearchBtn = document.getElementById('garudaLiteRailSearchBtn');
  if (railSearchBtn) railSearchBtn.addEventListener('click', function () {
    var headInp = document.querySelector('.head-search input[type="search"]');
    if (headInp && window.matchMedia('(min-width: 761px)').matches) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
      headInp.focus();
    } else { toggleSearch(true); }
  });
  var railTopBtn = document.getElementById('garudaLiteRailTopBtn');
  if (railTopBtn) railTopBtn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* Sticky bar HP: tombol Search membuka bilah pencarian */
  var barSearchBtn = document.getElementById('garudaLiteBarSearchBtn');
  if (barSearchBtn && searchbar) barSearchBtn.addEventListener('click', function () { toggleSearch(true); });

  /* Sticky bar HP: tombol Go Top — gulir halus kembali ke atas halaman */
  var barTopBtn = document.getElementById('garudaLiteBarTopBtn');
  if (barTopBtn) barTopBtn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* Penanda seksi akhir artikel: "In Short" dibungkus
     jadi kotak ringkasan; FAQ / Methodology / References diberi kelas gaya. */
  document.querySelectorAll('.entry-content h2').forEach(function (h) {
    var t = h.textContent.trim().toLowerCase();
    if (t === 'in short') {
      var box = document.createElement('div');
      box.className = 'in-short';
      h.parentNode.insertBefore(box, h);
      box.appendChild(h);
      var n = box.nextSibling;
      while (n && !(n.nodeType === 1 && (n.tagName === 'UL' || n.tagName === 'OL'))) n = n.nextSibling;
      if (n) box.appendChild(n);
    } else if (t.indexOf('frequently asked questions') === 0 || t === 'faq') { h.classList.add('faq-h'); }
    else if (t === 'methodology') { h.classList.add('meth-h'); }
    else if (t === 'references' || t === 'referensi') {
      h.classList.add('refs-h');
      var l = h.nextElementSibling;
      if (l && (l.tagName === 'UL' || l.tagName === 'OL')) l.classList.add('refs-list');
    }
  });
  var faqH = document.querySelector('.entry-content h2.faq-h');
  if (faqH) {
    var el = faqH.nextElementSibling;
    while (el && el.tagName !== 'H2') { if (el.tagName === 'H3') el.classList.add('faq-q'); el = el.nextElementSibling; }
  }

  if (entryEl) {
    /* Tabel artikel: setiap sel diberi label kolomnya (data-label dari
       thead / baris th pertama — biasanya sudah diisi server oleh
       functions.php; ini cadangan untuk isi yang lolos dari filter itu),
       lalu tabel polos dibungkus .garuda-lite-table-scroll. Di HP (style.css
       v1.3.3) tabel tampil BERTUMPUK sebagai kartu: tanpa geser
       horizontal, semua kolom terbaca penuh dengan labelnya masing-
       masing di dalam gutter artikel. */
    entryEl.querySelectorAll('table').forEach(function (tbl) {
      var labels = [];
      var headRow = null;
      var theadRow = tbl.querySelector('thead tr');
      if (theadRow) {
        theadRow.querySelectorAll('th, td').forEach(function (c) {
          labels.push(c.textContent.trim().replace(/\s+/g, ' '));
        });
      } else {
        var firstRow = tbl.querySelector('tr');
        if (firstRow && firstRow.querySelector('th')) {
          headRow = firstRow;
          firstRow.querySelectorAll('th, td').forEach(function (c) {
            labels.push(c.textContent.trim().replace(/\s+/g, ' '));
          });
        }
      }
      if (labels.length) {
        tbl.classList.add('garuda-lite-stacked');
        if (headRow) headRow.classList.add('garuda-lite-head-row');
        tbl.querySelectorAll('tr').forEach(function (tr) {
          if (tr === headRow || tr.closest('thead')) return;
          var idx = 0;
          tr.querySelectorAll('th, td').forEach(function (cell) {
            if (!cell.hasAttribute('data-label') && labels[idx]) {
              cell.setAttribute('data-label', labels[idx]);
            }
            var span = parseInt(cell.getAttribute('colspan') || '1', 10);
            idx += (isNaN(span) || span < 1) ? 1 : span;
          });
        });
      }
      if (tbl.closest('.garuda-lite-table-scroll, .wp-block-table')) return;
      var wrap = document.createElement('div');
      wrap.className = 'garuda-lite-table-scroll';
      tbl.parentNode.insertBefore(wrap, tbl);
      wrap.appendChild(tbl);
    });
  }

  /* Daftar isi: (desktop >=1025px) sidebar KIRI sticky di bawah
     gambar utama; (HP/tablet <=1024px) tombol fixed di tepi kanan
     layar + panel "Contents" meluncur dari kanan. Kedua daftar
     diisi dari heading yang sama. Penomoran hierarkis ala List
     of Domains: H2 = 1. 2. 3. ...; H3 = sub-butir 4.1, 4.2, ... */
  var tocBtn = document.getElementById('garudaLiteTocBtn');
  var tocPanel = document.getElementById('garudaLiteTocPanel');
  var tocList = document.getElementById('garudaLiteTocList');
  var tocSide = document.getElementById('garudaLiteTocSidebar');
  var tocListSide = document.getElementById('garudaLiteTocListSide');
  var tocOverlay = document.getElementById('garudaLiteTocOverlay');
  var tocClose = document.getElementById('garudaLiteTocClose');
  function closeToc() {
    if (tocPanel) { tocPanel.classList.remove('open'); tocPanel.setAttribute('aria-hidden', 'true'); }
    if (tocOverlay) tocOverlay.classList.remove('open');
    document.body.classList.remove('garuda-lite-locked');
    if (tocBtn) tocBtn.setAttribute('aria-expanded', 'false');
  }
  function openToc() {
    if (!tocPanel) return;
    tocPanel.classList.add('open');
    tocPanel.setAttribute('aria-hidden', 'false');
    if (tocOverlay) tocOverlay.classList.add('open');
    document.body.classList.add('garuda-lite-locked');
    if (tocBtn) tocBtn.setAttribute('aria-expanded', 'true');
    if (tocClose) tocClose.focus();
  }
  if (tocBtn && tocPanel && tocList) {
    var heads = document.querySelectorAll('.entry-content h2, .entry-content h3');
    if (heads.length < 2) {
      tocBtn.hidden = true;
      tocBtn.style.display = 'none';
      if (tocSide) { tocSide.hidden = true; tocSide.style.display = 'none'; }
    } else {
      tocBtn.hidden = false;
      if (tocSide) tocSide.hidden = false;
      var main = 0, sub = 0;
      heads.forEach(function (h, i) {
        if (!h.id) h.id = 'garuda-lite-sec-' + (i + 1);
        var isSub = h.tagName === 'H3';
        var num;
        if (isSub) { sub++; num = (main > 0 ? main + '.' + sub : sub + '.'); }
        else { main++; sub = 0; num = main + '.'; }
        var li = document.createElement('li');
        li.className = isSub ? 'toc-item toc-item-sub' : 'toc-item';
        var a = document.createElement('a');
        a.href = '#' + h.id;
        var ns = document.createElement('span');
        ns.className = 'toc-num';
        ns.textContent = num;
        a.appendChild(ns);
        a.appendChild(document.createTextNode(h.textContent.trim()));
        a.addEventListener('click', closeToc);
        li.appendChild(a);
        tocList.appendChild(li);
        if (tocListSide) tocListSide.appendChild(li.cloneNode(true));
      });
      tocBtn.addEventListener('click', function () {
        if (tocPanel.classList.contains('open')) closeToc(); else openToc();
      });
      if (tocClose) tocClose.addEventListener('click', closeToc);
      if (tocOverlay) tocOverlay.addEventListener('click', closeToc);
      document.addEventListener('click', function (ev) {
        if (tocPanel.classList.contains('open') && !tocPanel.contains(ev.target) && ev.target !== tocBtn && !tocBtn.contains(ev.target)) closeToc();
      });
    }
  }

  /* DESAIN34 (27 Nov 2026, keputusan pemilik ~16:09): Load more per
     seksi beranda. Butir di luar 4 pertama (.row--extra) disembunyikan
     HANYA bila JS jalan — kelas .cat-block--collapsed ditambah di sini
     saat init; tanpa JS kelas itu tidak ada, jadi semua butir tetap
     terlihat (fail-open) dan tombol tetap tersembunyi lewat atribut
     hidden di markup. Klik: tampilkan sisanya di tempat, tombol hilang. */
  document.querySelectorAll('.cat-block .load-more').forEach(function (btn) {
    var block = btn.closest('.cat-block');
    if (!block) return;
    block.classList.add('cat-block--collapsed');
    btn.hidden = false;
    btn.addEventListener('click', function () {
      block.classList.remove('cat-block--collapsed');
      block.classList.add('cat-block--expanded');
      btn.setAttribute('aria-expanded', 'true');
      btn.hidden = true;
    });
  });
})();
