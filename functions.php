<?php
/**
 * Garuda Lite — fungsi tema.
 * Hybrid Gutenberg-ready: tanpa Elementor, tanpa jQuery.
 * Dioptimalkan untuk Core Web Vitals (CSS kritis + CSS non-kritis async,
 * JS vanilla defer, preload gambar utama, font self-host lokal,
 * sizes gambar isi selebar kolom artikel dan sizes gambar utama
 * selebar gabungan kolom kiri + kolom artikel tengah (v1.3.16), kandidat srcset 650w + 700w untuk HP retina,
 * saringan srcset anti-resize-bengkak) dan SEO.
 *
 * @package Garuda Lite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'GARUDA_LITE_VERSION', '1.0.0' );

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/schema.php';
require get_template_directory() . '/inc/widgets.php';

function garuda_lite_setup() {
	load_theme_textdomain( 'garuda-lite', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'wp-block-styles' );
	// Ukuran gambar pas kebutuhan layout: cegah gambar raksasa memperlambat LCP.
	add_image_size( 'garuda-lite-hero', 960, 540, true );   // kartu pilar besar 16:9
	add_image_size( 'garuda-lite-mini', 208, 208, true );   // pendamping 104px (2x retina)
	add_image_size( 'garuda-lite-popular', 112, 112, true ); // sidebar populer 56px (2x)
	add_image_size( 'garuda-lite-popular-big', 600, 338, true ); // sidebar populer #01 besar 16:9 ~300px (2x)
	add_image_size( 'garuda-lite-related', 152, 152, true ); // terkait 76px di kanan (2x)
	add_image_size( 'garuda-lite-content', 820, 9999, false ); // v1.3.10: isi artikel selebar kolom 820px
	add_image_size( 'garuda-lite-content-650', 650, 9999, false ); // v1.3.11: kandidat dekat kebutuhan HP retina (slot 324 CSS px x DSF 2 = 648px); untuk unggahan lama buat berkasnya sekali lewat regenerasi aman — lihat readme.txt
	add_image_size( 'garuda-lite-content-700', 700, 9999, false ); // v1.3.12: kandidat tepat di atas kebutuhan perangkat ~658px (PageSpeed segar sesudah 1.3.11) — 650w sedikit terlalu kecil sehingga browser lompat ke 900w/714w; regenerasi sama seperti 650w — lihat readme.txt
	// v1.3.10: lebar isi baku WordPress = lebar kolom artikel
	// (860 - padding 40). Dipakai WP untuk sizes bawaan gambar isi
	// dan sematan, supaya tidak ada gambar isi yang ditawarkan
	// lebih lebar dari kolom tampilannya.
	$GLOBALS['content_width'] = 820;
	register_nav_menus( array(
		'primary' => __( 'Main Menu (drawer — via hamburger & left icon rail)', 'garuda-lite' ),
		'footer'  => __( 'Footer Menu', 'garuda-lite' ),
		'legal'   => __( 'Legal Menu (Privacy / Terms — drawer & footer base)', 'garuda-lite' ),
	) );
}
add_action( 'after_setup_theme', 'garuda_lite_setup' );

/* v1.0.13: varian terang logo untuk mode gelap. Logo situs (custom logo)
   memakai teks navy + tagline abu-abu yang menyatu dengan header gelap
   (laporan pemilik 30 Nov 00:32 — teks "PEZMP3" + "FREE LEGAL MUSIC"
   tidak terlihat di HP mode gelap). Filter ini mengeluarkan varian
   terang di dalam satu <a class="custom-logo-link"> yang sama dan CSS
   [data-theme] memilih mana yang tampil. Filter CSS invert() TIDAK
   dipakai: ia ikut membalik warna bar. v1.0.14 (perintah pemilik
   30 Nov ~01:00): sumber varian terang bisa dipilih di Customizer
   (Site Identity > Dark mode logo); bila kosong, dipakai aset tema
   assets/img/logo-pezmp3-light.webp (teks putih besar tanpa tagline,
   bar equalizer warnanya SAMA). Dimensi <img> mengikuti berkas yang
   dipakai (aset bawaan 1934×261). */
function garuda_lite_dark_logo_html( $html ) {
	if ( '' === $html || false === strpos( $html, 'custom-logo' ) ) {
		return $html;
	}
	$src = ''; $w = 1934; $h = 261;
	$dark_id = (int) get_theme_mod( 'garuda_lite_dark_logo', 0 );
	if ( $dark_id > 0 ) {
		$img_data = wp_get_attachment_image_src( $dark_id, 'full' );
		if ( is_array( $img_data ) && ! empty( $img_data[0] ) ) {
			$src = $img_data[0]; $w = (int) $img_data[1]; $h = (int) $img_data[2];
		}
	}
	if ( '' === $src ) {
		$src = get_template_directory_uri() . '/assets/img/logo-pezmp3-light.webp';
	}
	$img   = '<img width="' . $w . '" height="' . $h . '" src="' . esc_url( $src ) . '" class="custom-logo custom-logo-dark" alt="" aria-hidden="true" decoding="async">';
	$pos   = strrpos( $html, '</a>' );
	if ( false !== $pos ) {
		$html = substr_replace( $html, $img, $pos, 0 );
	}
	return $html;
}
add_filter( 'get_custom_logo', 'garuda_lite_dark_logo_html' );

function garuda_lite_widgets() {
	register_sidebar( array(
		'name' => __( 'Sidebar', 'garuda-lite' ), 'id' => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h3 class="widget-title section-head">', 'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => __( 'Footer (optional)', 'garuda-lite' ), 'id' => 'footer-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>',
	) );
	/* DESAIN39 (27 Nov 2026): widget khas tema — kelasnya di inc/widgets.php. */
	register_widget( 'Garuda_Lite_Popular_Posts_Widget' );
	register_widget( 'Garuda_Lite_Recent_Posts_Widget' );
}
add_action( 'widgets_init', 'garuda_lite_widgets' );

/** Satu CSS + satu JS vanilla (defer). Tanpa jQuery di front-end. */
function garuda_lite_assets() {
	$css = get_template_directory() . '/style.css';
	$js  = get_template_directory() . '/assets/js/main.js';
	wp_enqueue_style( 'garuda-lite-style', get_stylesheet_uri(), array(), file_exists( $css ) ? filemtime( $css ) : GARUDA_LITE_VERSION );
	wp_enqueue_script( 'garuda-lite-main', get_template_directory_uri() . '/assets/js/main.js', array(), file_exists( $js ) ? filemtime( $js ) : GARUDA_LITE_VERSION, true );
	// Label tombol sub-menu drawer untuk main.js (aria-label saat buka/tutup).
	wp_localize_script( 'garuda-lite-main', 'garudaLiteMain', array(
		'openSubMenu'  => __( 'Open sub-menu', 'garuda-lite' ),
		'closeSubMenu' => __( 'Close sub-menu', 'garuda-lite' ),
	) );
	// v1.3.9: strategi defer resmi WP (>= 6.3); filter script_loader_tag
	// di bawah tetap menjadi cadangan untuk WP lama.
	if ( function_exists( 'wp_script_add_data' ) ) { wp_script_add_data( 'garuda-lite-main', 'strategy', 'defer' ); }
	// v1.3.10: Plus Jakarta Sans SELF-HOST — @font-face lokal
	// dicetak inline menempel pada stylesheet utama (tanpa
	// permintaan jaringan tambahan, tanpa Google Fonts sama
	// sekali). Berkasnya font variabel subset latin yang sama
	// dengan yang dulu disajikan Google; bobot yang
	// dideklarasikan sama persis: 400;600;700;800. Preload di
	// garuda_lite_preload_local_font(). Nama setting kini jujur:
	// garuda_lite_local_fonts ("pakai font lokal tema"); nilai lama
	// dibaca lewat garuda_lite_local_fonts_enabled().
	if ( garuda_lite_local_fonts_enabled() ) {
		garuda_lite_add_local_font_faces();
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	// v1.3.9: CSS non-kritis (panel daftar isi, tag, navigasi pos,
	// artikel terkait, komentar — semua di bawah lipatan / sesuai
	// permintaan) dimuat ASYNC khusus halaman singular; lihat
	// garuda_lite_async_style_tag(). Halaman lain tidak memuatnya sama
	// sekali karena komponennya tidak ada di sana.
	if ( is_singular() ) {
		$def = get_template_directory() . '/assets/css/deferred.css';
		wp_enqueue_style( 'garuda-lite-deferred', get_template_directory_uri() . '/assets/css/deferred.css', array( 'garuda-lite-style' ), file_exists( $def ) ? filemtime( $def ) : GARUDA_LITE_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'garuda_lite_assets' );

/** URL berkas font lokal tema (satu-satunya sumber font). */
function garuda_lite_local_font_url() {
	return get_template_directory_uri() . '/assets/fonts/plus-jakarta-sans-latin.woff2';
}

/**
 * v1.3.10 — @font-face Plus Jakarta Sans SELF-HOST.
 * Berkas assets/fonts/plus-jakarta-sans-latin.woff2 adalah font
 * variabel (sumbu wght 200-800) subset latin — berkas yang sama
 * persis dengan yang disajikan fonts.gstatic.com untuk subset
 * latin (27.348 byte). Empat deklarasi bobot yang dipakai tema
 * (400;600;700;800 — sama dengan URL Google Fonts lama) menunjuk
 * ke berkas yang sama, dengan font-display:swap dan
 * unicode-range latin yang sama seperti CSS Google, jadi
 * tampilan akhir identik; yang hilang hanya perjalanan ke CDN
 * Google yang menghambat render (~780 ms di PageSpeed).
 */
function garuda_lite_add_local_font_faces() {
	$url = garuda_lite_local_font_url();
	$range = 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD';
	$css = '';
	foreach ( array( 400, 600, 700, 800 ) as $w ) {
		$css .= sprintf(
			'@font-face{font-family:"Plus Jakarta Sans";font-style:normal;font-weight:%d;font-display:swap;src:url("%s") format("woff2");unicode-range:%s}',
			$w, $url, $range
		);
	}
	wp_add_inline_style( 'garuda-lite-style', $css );
}

/** v1.3.10 — Preload berkas font lokal (dipakai render pertama:
 *  teks isi 400 + judul 800 berasal dari berkas variabel yang
 *  sama, jadi cukup SATU preload). Tanpa crossorigin anonymous
 *  preload font tidak dipakai ulang browser, jadi wajib ada. */
function garuda_lite_preload_local_font() {
	if ( ! garuda_lite_local_fonts_enabled() ) { return; }
	printf( '<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin="anonymous">' . "\n", esc_url( garuda_lite_local_font_url() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL di-escape esc_url.
}
add_action( 'wp_head', 'garuda_lite_preload_local_font', 1 );

/** Lebar tampil gambar ISI artikel: HP kolom penuh dikurangi
 *  gutter simetris 18px + 18px, desktop selebar kolom artikel
 *  (820px). Gambar utama memakai garuda_lite_hero_sizes() sendiri:
 *  sejak v1.3.13 gambar utama tampil selebar KOLOM TENGAH
 *  tata letak tiga kolom (bukan lagi lebar penuh seperti
 *  v1.3.11/1.3.12), dan di HP/tablet selebar kolom tunggal. */
function garuda_lite_content_sizes() {
	return '(max-width: 760px) calc(100vw - 36px), 820px';
}

/**
 * v1.3.10 — Gambar isi tidak lagi ditawarkan lebih besar dari
 * kolom tampilannya (PageSpeed "sajikan gambar dalam ukuran
 * yang pas", hemat ~55 KiB di artikel contoh: tangkapan layar
 * dan infografik yang lebar aslinya 1000px+ menerima sizes
 * bawaan WP berbasis lebar berkas penuh, sehingga browser
 * mengunduh kandidat terbesar). Kini gambar isi apa pun yang
 * lebar tampil/srcset-nya di atas 820px menerima
 * garuda_lite_content_sizes(); browser memilih kandidat srcset yang
 * pas (mis. 820/1024 di desktop, ~600 di HP retina) — kualitas
 * visual sama, berkas yang diunduh lebih kecil. Ukuran bernama
 * milik tema (hero/mini/popular/related/thumbnail) TIDAK
 * diubah: sizes-nya sudah pas dengan tampilannya masing-masing.
 */
function garuda_lite_cap_content_image_sizes( $sizes, $size, $image_src, $image_meta, $attachment_id ) {
	$width = 0;
	if ( is_array( $size ) ) {
		$width = isset( $size[0] ) ? (int) $size[0] : 0;
	} elseif ( is_string( $size ) && is_array( $image_meta ) ) {
		if ( 'full' === $size && ! empty( $image_meta['width'] ) ) {
			$width = (int) $image_meta['width'];
		} elseif ( isset( $image_meta['sizes'][ $size ]['width'] ) ) {
			$width = (int) $image_meta['sizes'][ $size ]['width'];
		} else {
			return $sizes; // ukuran tema / tidak dikenal: biarkan.
		}
	}
	if ( $width > 820 ) {
		return garuda_lite_content_sizes();
	}
	return $sizes;
}
add_filter( 'wp_calculate_image_sizes', 'garuda_lite_cap_content_image_sizes', 20, 5 );

/**
 * v1.3.11 — Saring kandidat srcset yang KONTRAproduktif: berkas
 * hasil resize yang ukuran berkasnya lebih besar dari (atau sama
 * dengan) berkas aslinya tidak pernah disajikan. Kasus nyata dari
 * penyelidikan PageSpeed: infografik asli 900px — kandidat 768w-nya
 * 88.644 byte, LEBIH BESAR dari berkas asli 900w (86.018 byte),
 * sehingga browser yang "menghemat" dengan memilih 768w justru
 * mengunduh lebih banyak daripada memilih aslinya. Ukuran berkas
 * diperiksa di sisi server (metadata lampiran + berkas di disk)
 * saat srcset dibangun. Berkas asli selalu disimpan; kandidat di
 * luar folder unggahan, atau yang berkasnya tidak ditemukan /
 * tidak terbaca, dibiarkan apa adanya (gagal terbuka).
 */
function garuda_lite_filter_srcset_bloated( $sources, $size_array, $image_src, $image_meta, $attachment_id ) {
	if ( empty( $sources ) || ! is_array( $sources ) || empty( $image_meta['file'] ) ) {
		return $sources;
	}
	$uploads = wp_upload_dir( null, false );
	if ( empty( $uploads['basedir'] ) || empty( $uploads['baseurl'] ) ) {
		return $sources;
	}
	$full_path = $uploads['basedir'] . '/' . ltrim( $image_meta['file'], '/' );
	if ( ! file_exists( $full_path ) ) {
		return $sources;
	}
	$full_size = filesize( $full_path );
	if ( ! $full_size ) {
		return $sources;
	}
	$baseurl = rtrim( $uploads['baseurl'], '/' );
	foreach ( $sources as $width => $source ) {
		if ( empty( $source['url'] ) ) { continue; }
		$url_path = strtok( $source['url'], '?' );
		if ( 0 !== strpos( $url_path, $baseurl ) ) { continue; } // di luar unggahan: biarkan.
		$rel  = ltrim( substr( $url_path, strlen( $baseurl ) ), '/' );
		$path = $uploads['basedir'] . '/' . $rel;
		if ( $path === $full_path ) { continue; } // berkas asli: selalu simpan.
		if ( file_exists( $path ) ) {
			$size = filesize( $path );
			if ( false !== $size && $size >= $full_size ) {
				unset( $sources[ $width ] );
			}
		}
	}
	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'garuda_lite_filter_srcset_bloated', 20, 5 );

/** Performa: matikan emoji, XML-RPC pingback header, dan script bawaan yang tidak dipakai. */
function garuda_lite_performance_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
}
add_action( 'init', 'garuda_lite_performance_cleanup' );

/**
 * Setiap formulir pencarian di halaman memakai id unik.
 *
 * get_search_form() dipakai di beberapa tempat sekaligus (kolom header,
 * bilah pencarian, halaman hasil pencarian, 404). Tanpa ini, semua salinan
 * memakai id yang sama dan label "for" menjadi ambigu.
 */
function garuda_lite_unique_search_form_ids( $form ) {
	static $n = 0;
	++$n;
	$form = str_replace( 'id="garuda-lite-search-field"', 'id="garuda-lite-search-field-' . $n . '"', $form );
	$form = str_replace( 'for="garuda-lite-search-field"', 'for="garuda-lite-search-field-' . $n . '"', $form );
	return $form;
}
add_filter( 'get_search_form', 'garuda_lite_unique_search_form_ids' );

/** Script JS tema + comment-reply dimuat dengan defer (tanpa memblokir render). */
function garuda_lite_defer_main_script( $tag, $handle ) {
	if ( in_array( $handle, array( 'garuda-lite-main', 'comment-reply' ), true ) && false === strpos( $tag, 'defer' ) && false === strpos( $tag, 'async' ) ) {
		$tag = str_replace( '<script ', '<script defer ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'garuda_lite_defer_main_script', 10, 2 );

/** Ukuran tampil gambar utama — dipakai atribut sizes <img> DAN
 *  imagesizes preload supaya selalu sinkron (v1.3.9).
 *  v1.3.13: gambar utama artikel selebar KOLOM ARTIKEL
 *  (kolom tengah); v1.3.14: hanya Popular Posts rata atas
 *  dengan gambar, Daftar Isi di bawah gambar.
 *  v1.3.16: perintah pemilik — gambar unggulan RATA KIRI
 *  dengan Daftar Isi: gambar membentang kolom kiri + kolom
 *  tengah (tepi kiri gambar = tepi kiri sidebar Daftar Isi,
 *  tepi kanan gambar = tepi kanan kolom artikel), Popular
 *  Posts tetap rata atas dengan gambar. Lebar tampil dihitung
 *  dari CSS tema sendiri (dan diverifikasi render Chromium):
 *  HP/tablet (<=1024px) tidak berubah dari v1.3.11 — kolom
 *  tunggal: 100vw - 38px di HP, 100vw - 57px sampai 1024px.
 *  (Desktop: lihat garuda_lite_hero_sizes() — sejak v1.3.16 gambar
 *  utama membentang kolom kiri + kolom tengah.)
 *  Desktop 1025-1279px: rentang gambar = kolom kiri 219px +
 *  gap 28px + kolom tengah; lebar img = 100vw - scrollbar
 *  15px - rel ikon 58px - padding wadah 40px - kolom kanan
 *  270px - gap 28px - bingkai gambar 2px = 100vw - 413px
 *  (612px di 1025, 866px di 1279).
 *  Desktop 1280-1312px: kolom kiri/kanan membesar (242/300px,
 *  gap 2x30px) = 100vw - 445px (835px di 1280, 867px di 1312).
 *  Desktop >=1313px: wadah terkunci 1240px, rentang gambar
 *  tetap 870px (242 + 30 + 598).
 *  (Desain pemilik 27 Nov 2026: TOC 190→219px / 210→242px,
 *  gap 20→28px / 22→30px; rumus lama 100vw-405px / 100vw-437px /
 *  876px tidak berlaku lagi.)
 *  Beranda: kartu pilar ~460px di desktop; HP selebar kolom. */
function garuda_lite_hero_sizes( $context = 'single' ) {
	if ( 'front' === $context ) {
		return '(max-width: 760px) calc(100vw - 36px), 460px';
	}
	return '(max-width: 760px) calc(100vw - 38px), (max-width: 1024px) calc(100vw - 57px), (max-width: 1279px) calc(100vw - 413px), (max-width: 1312px) calc(100vw - 445px), 870px';
}

/** Gambar utama = LCP: fetchpriority=high + eager + sizes yang pas
 *  untuk gambar garuda-lite-hero di beranda DAN halaman singular (v1.3.9;
 *  sebelumnya hanya beranda, dan halaman artikel bisa kena
 *  loading="lazy" bawaan WP pada gambar LCP-nya). */
function garuda_lite_hero_fetchpriority( $attr, $attachment, $size ) {
	if ( 'garuda-lite-hero' === $size && ( is_front_page() || is_singular() ) ) {
		$attr['fetchpriority'] = 'high';
		$attr['loading'] = 'eager';
		if ( empty( $attr['sizes'] ) ) {
			$attr['sizes'] = garuda_lite_hero_sizes( is_front_page() ? 'front' : 'single' );
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'garuda_lite_hero_fetchpriority', 10, 3 );

/**
 * v1.3.9 — Preload gambar utama (LCP) di <head>.
 * Featured image halaman singular (artikel / halaman statis) dan
 * gambar pilar pertama beranda di-preload dengan fetchpriority
 * tinggi, imagesrcset + imagesizes yang sama dengan <img>-nya,
 * dan type MIME lampiran (lampiran WebP tetap ter-preload sebagai
 * WebP). Tanpa featured image, tidak ada yang dicetak.
 */
function garuda_lite_preload_hero_image() {
	$thumb_id = 0;
	if ( is_singular() ) {
		$thumb_id = (int) get_post_thumbnail_id( get_queried_object_id() );
	} elseif ( is_front_page() ) {
		// Sama dengan urutan pilar di front-page.php: sticky dulu,
		// lalu terbaru — pos pertama query itu adalah pilar besar.
		$args = array( 'posts_per_page' => 1, 'ignore_sticky_posts' => false, 'no_found_rows' => true, 'fields' => 'ids' );
		$sticky = get_option( 'sticky_posts' );
		if ( ! empty( $sticky ) ) { $args['post__in'] = $sticky; }
		$first = get_posts( $args );
		if ( $first ) { $thumb_id = (int) get_post_thumbnail_id( $first[0] ); }
	}
	if ( ! $thumb_id ) { return; }
	$src = wp_get_attachment_image_src( $thumb_id, 'garuda-lite-hero' );
	if ( ! $src ) { return; }
	$tag = sprintf( '<link rel="preload" as="image" fetchpriority="high" href="%s"', esc_url( $src[0] ) );
	$srcset = wp_get_attachment_image_srcset( $thumb_id, 'garuda-lite-hero' );
	if ( $srcset ) {
		$tag .= sprintf( ' imagesrcset="%s" imagesizes="%s"', esc_attr( $srcset ), esc_attr( garuda_lite_hero_sizes( is_front_page() ? 'front' : 'single' ) ) );
	}
	$mime = get_post_mime_type( $thumb_id );
	if ( $mime && 0 === strpos( $mime, 'image/' ) ) {
		$tag .= sprintf( ' type="%s"', esc_attr( $mime ) );
	}
	echo $tag . ">\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- semua nilai di-escape di atas.
}
add_action( 'wp_head', 'garuda_lite_preload_hero_image', 2 );

/**
 * v1.3.9 — CSS non-render-blocking: CSS non-kritis tema
 * (garuda-lite-deferred) dimuat async dengan pola
 * media="print" yang beralih ke "all" saat selesai dimuat, plus
 * salinan <noscript> supaya tanpa JS tampilannya tetap lengkap.
 * CSS utama tema (garuda-lite-style) TIDAK diubah — ia memuat semua
 * gaya render pertama. Font memakai display=swap seperti semula.
 */
function garuda_lite_async_style_tag( $tag, $handle ) {
	if ( 'garuda-lite-deferred' !== $handle ) { return $tag; }
	$async = str_replace( "media='all'", 'media="print" onload="this.media=\'all\';this.onload=null;"', $tag );
	if ( $async === $tag ) {
		$async = str_replace( 'media="all"', "media='print' onload=\"this.media='all';this.onload=null;\"", $tag );
	}
	if ( $async === $tag ) { return $tag; }
	return $async . '<noscript>' . $tag . '</noscript>';
}
add_filter( 'style_loader_tag', 'garuda_lite_async_style_tag', 10, 2 );

/** Panjang excerpt ringkas untuk kartu pilar. */
function garuda_lite_excerpt_length() { return 22; }
add_filter( 'excerpt_length', 'garuda_lite_excerpt_length' );
function garuda_lite_excerpt_more() { return '…'; }
add_filter( 'excerpt_more', 'garuda_lite_excerpt_more' );

/** Label kategori pertama sebuah pos (pill di kartu). */
function garuda_lite_first_category( $post_id = null ) {
	$cats = get_the_category( $post_id ? $post_id : get_the_ID() );
	return ! empty( $cats ) ? $cats[0] : null;
}

/**
 * Kategori unggulan: baris beranda, drawer, rel ikon, sidebar, menu cadangan.
 * Diatur lewat Customizer (slug dipisah koma, bawaan guide,statistics,news);
 * hanya kategori yang benar-benar ada yang dikembalikan, sesuai urutan.
 */
function garuda_lite_featured_categories() {
	$raw = get_theme_mod( 'garuda_lite_featured_categories', 'guide,statistics,news' );
	$slugs = array_filter( array_map( 'trim', explode( ',', (string) $raw ) ) );
	$terms = array();
	foreach ( $slugs as $slug ) {
		$term = get_category_by_slug( sanitize_title( $slug ) );
		if ( $term ) { $terms[] = $term; }
	}
	return $terms;
}

/** Ikon rel kiri untuk satu slug kategori (ikon khusus untuk slug bawaan,
 *  ikon dokumen generik untuk slug lain). */
function garuda_lite_rail_category_icon( $slug ) {
	$icons = array(
		'guide'      => '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.7A1.7 1.7 0 0 0 5 19.7z"/><path d="M5 16.5V19.5A1.5 1.5 0 0 0 6.5 21H19v-3"/>',
		'statistics' => '<path d="M4 20h16"/><path d="M7 20v-6M11.5 20V9M16 20v-9M20 20V5"/>',
		'news'       => '<path d="M4 6.5A1.5 1.5 0 0 1 5.5 5H18v13.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 4 18.5z"/><path d="M18 9h2v8.5a2.5 2.5 0 0 1-2 2.5"/><path d="M7.5 9h7M7.5 12.5h7M7.5 16h4"/>',
	);
	if ( isset( $icons[ $slug ] ) ) { return $icons[ $slug ]; }
	return '<path d="M6 3.5h8L19 8.5V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1z"/><path d="M13.5 3.5V9H19"/><path d="M8.5 13h7M8.5 16.5h7"/>';
}

/**
 * Ikon butir menu drawer (28 Nov 2026, pekerja E — ikon menu drawer):
 * SATU set kecil SVG inline (20 ikon umum), gaya garis yang sama dengan
 * ikon tema lain (viewBox 24, stroke currentColor 1.5, ujung membulat).
 * BUKAN font ikon, BUKAN gambar per ikon — tidak ada permintaan HTTP
 * tambahan dan tidak ada beban loading yang berarti; warnanya mengikuti
 * warna teks tema lewat currentColor (CSS .drawer-menu-icon memakai
 * --garuda-lite-muted = #616161 di mode terang).
 * Kunci = nilai field 'icon' di JSON Menu Sederhana; '' = otomatis,
 * 'none' = tanpa ikon. Daftar inilah yang diterima sanitizer (lihat
 * garuda_lite_parse_simple_menu) — nilai di luar daftar dibuang.
 */
function garuda_lite_menu_icons() {
	return array(
		'home'     => array( 'label' => __( 'Home', 'garuda-lite' ), 'svg' => '<path d="M3.5 10.8 12 3.5l8.5 7.3"/><path d="M5.5 9.5V20a.8.8 0 0 0 .8.8h4.2V14h3v6.8h4.2a.8.8 0 0 0 .8-.8V9.5"/>' ),
		'info'     => array( 'label' => __( 'Info', 'garuda-lite' ), 'svg' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5"/><path d="M12 7.8h.01"/>' ),
		'mail'     => array( 'label' => __( 'Mail', 'garuda-lite' ), 'svg' => '<rect x="3.5" y="5.5" width="17" height="13" rx="1.5"/><path d="M4.5 7.5 12 13l7.5-5.5"/>' ),
		'music'    => array( 'label' => __( 'Music', 'garuda-lite' ), 'svg' => '<path d="M9 18.5V6l10-2v12.5"/><circle cx="6.8" cy="18.5" r="2.2"/><circle cx="16.8" cy="16.5" r="2.2"/>' ),
		'chart'    => array( 'label' => __( 'Chart', 'garuda-lite' ), 'svg' => '<path d="M4 20h16"/><path d="M7 20v-6M11.5 20V9M16 20v-9M20 20V5"/>' ),
		'news'     => array( 'label' => __( 'News', 'garuda-lite' ), 'svg' => '<path d="M4 6.5A1.5 1.5 0 0 1 5.5 5H18v13.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 4 18.5z"/><path d="M18 9h2v8.5a2.5 2.5 0 0 1-2 2.5"/><path d="M7.5 9h7M7.5 12.5h7M7.5 16h4"/>' ),
		'tag'      => array( 'label' => __( 'Tag', 'garuda-lite' ), 'svg' => '<path d="M3.5 3.5H11l8.5 8.5-7 7L3.5 10z"/><circle cx="8" cy="8" r="1.4"/>' ),
		'folder'   => array( 'label' => __( 'Folder', 'garuda-lite' ), 'svg' => '<path d="M3.5 6.5A1.5 1.5 0 0 1 5 5h4l2 2.5h8A1.5 1.5 0 0 1 20.5 9v9.5a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18.5z"/>' ),
		'link'     => array( 'label' => __( 'Link', 'garuda-lite' ), 'svg' => '<path d="M10 14a4 4 0 0 0 6 .4l2.5-2.5a4 4 0 0 0-5.6-5.6L11.5 7.7"/><path d="M14 10a4 4 0 0 0-6-.4l-2.5 2.5a4 4 0 0 0 5.6 5.6l1.4-1.4"/>' ),
		'search'   => array( 'label' => __( 'Search', 'garuda-lite' ), 'svg' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/>' ),
		'doc'      => array( 'label' => __( 'Document', 'garuda-lite' ), 'svg' => '<path d="M6 3.5h8L19 8.5V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1z"/><path d="M13.5 3.5V9H19"/><path d="M8.5 13h7M8.5 16.5h7"/>' ),
		'book'     => array( 'label' => __( 'Book', 'garuda-lite' ), 'svg' => '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.7A1.7 1.7 0 0 0 5 19.7z"/><path d="M5 16.5V19.5A1.5 1.5 0 0 0 6.5 21H19v-3"/>' ),
		'user'     => array( 'label' => __( 'User', 'garuda-lite' ), 'svg' => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20c.8-3.2 3.6-5 7-5s6.2 1.8 7 5"/>' ),
		'star'     => array( 'label' => __( 'Star', 'garuda-lite' ), 'svg' => '<path d="M12 3.5 14.7 9l6 .6-4.5 4 1.2 5.9L12 16.4l-5.4 3.1L7.8 13.6 3.3 9.6l6-.6z"/>' ),
		'download' => array( 'label' => __( 'Download', 'garuda-lite' ), 'svg' => '<path d="M12 4v11"/><path d="M7.5 11.5 12 16l4.5-4.5"/><path d="M4.5 19.5h15"/>' ),
		'globe'    => array( 'label' => __( 'Globe', 'garuda-lite' ), 'svg' => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17"/><path d="M12 3.5c2.6 2.4 3.9 5.3 3.9 8.5s-1.3 6.1-3.9 8.5c-2.6-2.4-3.9-5.3-3.9-8.5S9.4 5.9 12 3.5z"/>' ),
		'video'    => array( 'label' => __( 'Video', 'garuda-lite' ), 'svg' => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10.5 21 7v10l-5-3.5"/>' ),
		'image'    => array( 'label' => __( 'Image', 'garuda-lite' ), 'svg' => '<rect x="3.5" y="4.5" width="17" height="15" rx="2"/><circle cx="9" cy="10" r="1.8"/><path d="M4.5 18.5 10 13l3.5 3.5L16 14l4.5 4.5"/>' ),
		'chat'     => array( 'label' => __( 'Chat', 'garuda-lite' ), 'svg' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.6A8.5 8.5 0 1 1 21 11.5z"/>' ),
		'calendar' => array( 'label' => __( 'Calendar', 'garuda-lite' ), 'svg' => '<rect x="3.5" y="5" width="17" height="15.5" rx="1.5"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/>' ),
	);
}

/** SVG lengkap satu ikon menu drawer ('' bila kunci tak dikenal /
 *  'none' — pemanggil memutuskan sendiri "tanpa ikon"). Dekoratif
 *  (aria-hidden) karena label teksnya sudah ada. */
function garuda_lite_menu_icon_svg( $key ) {
	$icons = garuda_lite_menu_icons();
	if ( ! isset( $icons[ $key ] ) ) { return ''; }
	return '<svg class="drawer-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $key ]['svg'] . '</svg>';
}

/** Ikon OTOMATIS satu butir dari jenis + judul + URL + slug kategori.
 *  Dipakai ketiga jalur drawer (Menu Sederhana, menu WP 'primary',
 *  fallback) supaya butir yang sama mendapat ikon yang sama di mana
 *  pun ia tampil. Aturan: halaman → kata kunci judul umum (Home,
 *  About, Contact, dst., Indonesia + Inggris); kategori → slug yang
 *  dikenal, sisanya 'tag'; tautan → mailto 'mail', kata kunci label,
 *  sisanya 'link'. */
function garuda_lite_menu_default_icon_key( $type, $label, $url = '', $slug = '' ) {
	$label_lc = function_exists( 'mb_strtolower' ) ? mb_strtolower( (string) $label, 'UTF-8' ) : strtolower( (string) $label );
	$url_lc   = strtolower( (string) $url );
	if ( 'category' === $type ) {
		$by_slug = array(
			'guide' => 'book', 'panduan' => 'book', 'statistics' => 'chart', 'statistik' => 'chart',
			'news' => 'news', 'berita' => 'news', 'ai-music' => 'music', 'music' => 'music', 'musik' => 'music',
			'video' => 'video', 'photo' => 'image', 'foto' => 'image', 'image' => 'image', 'gambar' => 'image',
			'download' => 'download', 'unduh' => 'download', 'tools' => 'folder', 'tutorial' => 'book',
		);
		if ( isset( $by_slug[ $slug ] ) ) { return $by_slug[ $slug ]; }
	}
	// Kata kunci judul/label (dicocokkan sebagai kata, bukan awalan).
	$words = array(
		'home'     => array( 'home', 'beranda' ),
		'info'     => array( 'about', 'tentang', 'kami', 'profil', 'profile' ),
		'mail'     => array( 'contact', 'kontak', 'hubungi', 'mail', 'email', 'surat' ),
		'search'   => array( 'search', 'cari', 'pencarian' ),
		'music'    => array( 'music', 'musik', 'lagu', 'mp3' ),
		'news'     => array( 'news', 'berita', 'kabar' ),
		'chart'    => array( 'statistics', 'statistik', 'data', 'chart', 'grafik' ),
		'book'     => array( 'guide', 'panduan', 'tutorial', 'belajar', 'kursus' ),
		'download' => array( 'download', 'unduh', 'unduhan' ),
		'video'    => array( 'video', 'tonton' ),
		'image'    => array( 'photo', 'foto', 'gambar', 'galeri', 'gallery' ),
		'calendar' => array( 'calendar', 'kalender', 'jadwal', 'event', 'acara' ),
		'chat'     => array( 'chat', 'obrolan', 'diskusi', 'forum', 'komentar' ),
		'user'     => array( 'author', 'penulis', 'member', 'anggota', 'akun' ),
		'star'     => array( 'featured', 'unggulan', 'populer', 'popular', 'terbaik' ),
		'folder'   => array( 'arsip', 'archive', 'kategori', 'category' ),
	);
	foreach ( $words as $icon => $keys ) {
		foreach ( $keys as $word ) {
			if ( preg_match( '/\b' . preg_quote( $word, '/' ) . '\b/u', $label_lc ) ) { return $icon; }
		}
	}
	if ( 'link' === $type ) {
		if ( 0 === strpos( $url_lc, 'mailto:' ) ) { return 'mail'; }
		return 'link';
	}
	if ( 'category' === $type ) { return 'tag'; }
	if ( '' !== $url_lc && ( '/' === $url_lc || home_url( '/' ) === $url || home_url() === $url ) ) { return 'home'; }
	return 'doc';
}

/** SVG ikon tampil satu butir Menu Sederhana: pilihan eksplisit bila
 *  ada ('none' → ''), bila tidak → ikon otomatis. $label/$url diambil
 *  dari judul/nama saat ini bila tidak diberikan. */
function garuda_lite_menu_item_icon_svg( $item, $label = '', $url = '' ) {
	if ( ! is_array( $item ) ) { return ''; }
	if ( isset( $item['icon'] ) && 'none' === $item['icon'] ) { return ''; }
	if ( isset( $item['icon'] ) && '' !== $item['icon'] ) {
		return garuda_lite_menu_icon_svg( sanitize_key( $item['icon'] ) );
	}
	if ( '' === $label ) {
		list( $url2, $label2 ) = garuda_lite_simple_menu_item_url_label( $item );
		if ( '' === $url ) { $url = $url2; }
		$label = $label2;
	}
	$slug = '';
	if ( 'category' === $item['type'] ) {
		$term = get_term( (int) $item['id'], 'category' );
		if ( $term && ! is_wp_error( $term ) ) { $slug = $term->slug; }
	}
	return garuda_lite_menu_icon_svg( garuda_lite_menu_default_icon_key( $item['type'], $label, $url, $slug ) );
}

/** SVG ikon tampil satu butir menu WP 'primary' (objek WP_Post menu):
 *  kategori → slug, halaman → judul, tautan kustom → URL/label. */
function garuda_lite_wp_menu_item_icon_svg( $item ) {
	$type = 'link';
	$slug = '';
	if ( 'category' === $item->object ) {
		$type = 'category';
		$term = get_term( (int) $item->object_id, 'category' );
		if ( $term && ! is_wp_error( $term ) ) { $slug = $term->slug; }
	} elseif ( 'page' === $item->object ) {
		$type = 'page';
	}
	return garuda_lite_menu_icon_svg( garuda_lite_menu_default_icon_key( $type, $item->title, $item->url, $slug ) );
}

/**
 * Apakah font lokal tema dipakai. Setting baru garuda_lite_local_fonts;
 * bila belum pernah disimpan, pakai nilai lama garuda_lite_google_fonts
 * bila ada, lalu nilai lama tema pendahulu (theme_mods_pezmp3),
 * lalu bawaan true.
 */
function garuda_lite_local_fonts_enabled() {
	$new = get_theme_mod( 'garuda_lite_local_fonts', null );
	if ( null !== $new ) { return (bool) $new; }
	$old = get_theme_mod( 'garuda_lite_google_fonts', null );
	if ( null !== $old ) { return (bool) $old; }
	$old_mods = get_option( 'theme_mods_pezmp3' );
	if ( is_array( $old_mods ) && array_key_exists( 'pezmp3_google_fonts', $old_mods ) ) {
		return (bool) $old_mods['pezmp3_google_fonts'];
	}
	return true;
}

/**
 * Baris hak cipta footer: teks Customizer bila diisi, bila tidak
 * "© <tahun> <nama situs> — <deskripsi>". DESAIN35 (27 Nov 2026):
 * dipakai footer.php DAN drawer HP (header.php) — satu sumber,
 * jangan digandakan.
 */
function garuda_lite_footer_copy_html() {
	$txt = get_theme_mod( 'garuda_lite_footer_text', '' );
	if ( $txt ) {
		printf( '<span class="footer-copy">%s</span>', esc_html( $txt ) );
		return;
	}
	printf(
		'<span class="footer-copy">© %s %s — %s</span>',
		esc_html( date_i18n( 'Y' ) ),
		esc_html( get_bloginfo( 'name' ) ),
		esc_html( get_bloginfo( 'description' ) )
	);
}

/**
 * Kredit tema di footer: terlihat, menaut ke Garuda Website, bisa dilepas
 * lewat Customizer ("Tampilkan kredit tema") atau filter
 * garuda_lite_show_footer_credit.
 */
function garuda_lite_footer_credit_html() {
	$show = apply_filters( 'garuda_lite_show_footer_credit', (bool) get_theme_mod( 'garuda_lite_show_credit', true ) );
	if ( ! $show ) { return; }
	printf(
		'<span class="footer-credit"><a href="%s">%s</a></span>',
		esc_url( 'https://www.garuda.website/' ),
		esc_html__( 'Theme by Garuda Website', 'garuda-lite' )
	);
}

/** Waktu baca (menit, dibulatkan ke atas, minimum 1) dari isi pos saat ini. */
function garuda_lite_reading_time( $post_id = null ) {
	$raw = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$words = str_word_count( wp_strip_all_tags( (string) $raw ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/** Menu cadangan bila Menu Utama belum dibuat: Home + kategori unggulan. */
function garuda_lite_fallback_menu() {
	echo '<ul>';
	printf( '<li class="%s"><a href="%s">%s%s</a></li>', is_front_page() ? 'current-menu-item' : '', esc_url( home_url( '/' ) ), garuda_lite_menu_icon_svg( 'home' ), esc_html__( 'Home', 'garuda-lite' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
	foreach ( garuda_lite_featured_categories() as $term ) {
		printf( '<li><a href="%s">%s%s</a></li>', esc_url( get_category_link( $term ) ), garuda_lite_menu_icon_svg( garuda_lite_menu_default_icon_key( 'category', $term->name, '', $term->slug ) ), esc_html( $term->name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
	}
	echo '</ul>';
}
function garuda_lite_fallback_menu_drawer() { garuda_lite_fallback_menu(); }

/** Tombol ketuk buka/tutup sub-menu di drawer (chevron tipis). Dipakai
 *  render menu sederhana di bawah DAN menu WP 'primary' (lewat filter
 *  walker_nav_menu_start_el). Tautan induk TIDAK diubah — ketuk tombol
 *  inilah yang membuka/menutup; tombol adalah <button> asli (keyboard:
 *  Tab + Enter/Spasi) dengan aria-expanded + data-label. */
function garuda_lite_drawer_sub_toggle_html( $label ) {
	return sprintf(
		'<button type="button" class="drawer-sub-toggle" aria-expanded="false" data-label="%s" aria-label="%s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>',
		esc_attr( $label ),
		esc_attr( sprintf( __( 'Open sub-menu %s', 'garuda-lite' ), $label ) )
	);
}

/** Tambah tombol sub-menu pada butir menu WP 'primary' yang punya anak.
 *  Hanya untuk lokasi 'primary' (drawer) — menu Footer/Legal tak diubah. */
function garuda_lite_drawer_sub_toggle( $item_output, $item, $depth, $args ) {
	if ( ! is_object( $args ) || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $item_output;
	}
	if ( empty( $item->classes ) || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $item_output;
	}
	return $item_output . garuda_lite_drawer_sub_toggle_html( $item->title );
}
add_filter( 'walker_nav_menu_start_el', 'garuda_lite_drawer_sub_toggle', 10, 4 );

/** Sisipkan ikon SVG di kiri label tiap butir menu WP 'primary' (drawer).
 *  Hanya lokasi 'primary' — menu Footer/Legal tak diubah. Ikon otomatis
 *  dari jenis + judul + URL butir (lihat garuda_lite_wp_menu_item_icon_svg);
 *  disisipkan tepat sesudah tag <a> pembuka supaya tetap di dalam tautan.
 *  Prioritas 9: jalan SEBELUM filter tombol sub-menu (10) yang menempel
 *  sesudah </a>. */
function garuda_lite_drawer_wp_menu_icon( $item_output, $item, $depth, $args ) {
	if ( ! is_object( $args ) || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $item_output;
	}
	$icon = garuda_lite_wp_menu_item_icon_svg( $item );
	if ( '' === $icon ) { return $item_output; }
	return preg_replace( '/(<a[^>]*>)/', '$1' . $icon, $item_output, 1 );
}
add_filter( 'walker_nav_menu_start_el', 'garuda_lite_drawer_wp_menu_icon', 9, 4 );

/** Butir menu sederhana yang tersimpan (sudah divalidasi parser). */
function garuda_lite_simple_menu_items() {
	return garuda_lite_parse_simple_menu( get_theme_mod( 'garuda_lite_simple_menu', '' ) );
}

/** URL + label tampil satu butir menu sederhana (label halaman/kategori
 *  selalu dari judul/nama saat ini). */
function garuda_lite_simple_menu_item_url_label( $item ) {
	if ( 'page' === $item['type'] ) {
		return array( get_permalink( (int) $item['id'] ), get_the_title( (int) $item['id'] ) );
	}
	if ( 'category' === $item['type'] ) {
		$term = get_term( (int) $item['id'], 'category' );
		return array( $term && ! is_wp_error( $term ) ? get_category_link( $term ) : '', $term && ! is_wp_error( $term ) ? $term->name : $item['label'] );
	}
	return array( $item['url'], $item['label'] );
}

/** Menu utama di drawer.
 *  Bila Menu Sederhana terisi → render butir tersimpan (maks 2 tingkat),
 *  tiap butir dengan ikon SVG di kiri label (pilihan per butir, atau
 *  otomatis bila tidak dipilih — lihat garuda_lite_menu_item_icon_svg).
 *  Bila kosong → wp_nav_menu 'primary' seperti sebelumnya, kini dengan
 *  depth 2 + tombol sub-menu, supaya anak menu yang disusun di editor
 *  WP pun tampil — butirnya pun berikon otomatis lewat filter
 *  garuda_lite_drawer_wp_menu_icon. Bila 'primary' belum dibuat →
 *  fallback lama (Home + kategori unggulan) tetap bekerja, berikon. */
function garuda_lite_drawer_menu_html() {
	$items = garuda_lite_simple_menu_items();
	if ( ! empty( $items ) ) {
		$by_parent = array( '' => array() );
		foreach ( $items as $item ) {
			$parent = isset( $item['parent'] ) ? $item['parent'] : '';
			if ( ! isset( $by_parent[ $parent ] ) ) { $by_parent[ $parent ] = array(); }
			$by_parent[ $parent ][] = $item;
		}
		echo '<ul>';
		foreach ( $by_parent[''] as $item ) {
			$key      = garuda_lite_menu_item_key( $item );
			$children = isset( $by_parent[ $key ] ) ? $by_parent[ $key ] : array();
			list( $url, $label ) = garuda_lite_simple_menu_item_url_label( $item );
			$current = '';
			if ( 'page' === $item['type'] && is_page( (int) $item['id'] ) ) { $current = ' current-menu-item'; }
			if ( 'category' === $item['type'] && is_category( (int) $item['id'] ) ) { $current = ' current-menu-item'; }
			printf(
				'<li class="menu-item%s%s"><a href="%s">%s%s</a>',
				! empty( $children ) ? ' menu-item-has-children' : '',
				esc_attr( $current ),
				esc_url( $url ),
				garuda_lite_menu_item_icon_svg( $item, $label, $url ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
				esc_html( $label )
			);
			if ( ! empty( $children ) ) {
				echo garuda_lite_drawer_sub_toggle_html( $label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML tombol dari tema sendiri.
				echo '<ul class="sub-menu">';
				foreach ( $children as $child ) {
					list( $curl, $clabel ) = garuda_lite_simple_menu_item_url_label( $child );
					$ccurrent = '';
					if ( 'page' === $child['type'] && is_page( (int) $child['id'] ) ) { $ccurrent = ' current-menu-item'; }
					if ( 'category' === $child['type'] && is_category( (int) $child['id'] ) ) { $ccurrent = ' current-menu-item'; }
					printf( '<li class="menu-item%s"><a href="%s">%s%s</a></li>', esc_attr( $ccurrent ), esc_url( $curl ), garuda_lite_menu_item_icon_svg( $child, $clabel, $curl ), esc_html( $clabel ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
				}
				echo '</ul>';
			}
			echo '</li>';
		}
		echo '</ul>';
		return;
	}
	wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 2, 'fallback_cb' => 'garuda_lite_fallback_menu_drawer' ) );
}

/** Cari URL halaman dari beberapa slug kandidat; '' bila tidak ditemukan. */
function garuda_lite_page_url_by_slugs( $slugs ) {
	foreach ( (array) $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) { return get_permalink( $page ); }
	}
	return '';
}

/**
 * Tautan legal — SELALU tampil (dasar drawer + baris terbawah footer).
 * Privacy Policy dan Terms of Use tidak boleh hilang hanya karena halaman
 * privasi WP belum ditetapkan atau slug halamannya berbeda: dicari dari
 * beberapa slug umum, terakhir jatuh ke alamat slug baku situs.
 */
function garuda_lite_legal_links_html() {
	if ( has_nav_menu( 'legal' ) ) {
		wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'depth' => 1 ) );
		return;
	}
	echo '<ul>';
	$privacy = get_privacy_policy_url();
	if ( ! $privacy ) {
		$privacy = garuda_lite_page_url_by_slugs( array( 'privacy-policy', 'privacy', 'kebijakan-privasi' ) );
	}
	if ( ! $privacy ) { $privacy = home_url( '/privacy-policy/' ); }
	printf( '<li><a href="%s">%s</a></li>', esc_url( $privacy ), esc_html__( 'Privacy Policy', 'garuda-lite' ) );
	$terms = garuda_lite_page_url_by_slugs( array( 'terms-of-use', 'terms-and-conditions', 'terms', 'syarat-dan-ketentuan' ) );
	if ( ! $terms ) { $terms = home_url( '/terms-of-use/' ); }
	printf( '<li><a href="%s">%s</a></li>', esc_url( $terms ), esc_html__( 'Terms of Use', 'garuda-lite' ) );
	$sitemap = get_page_by_path( 'sitemap' );
	if ( $sitemap ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $sitemap ) ), esc_html__( 'Sitemap', 'garuda-lite' ) );
	}
	echo '</ul>';
}

/**
 * Ikon sosial (SVG inline, tanpa font ikon) dari Customizer.
 * DESAIN35-lipatan (27 Nov 2026, perintah pemilik ~19:04, "Untuk
 * memunculkannya, Link nya buat #"): kelima platform SELALU dirender
 * — yang URL Customizer-nya kosong memakai href="#" dengan class
 * is-empty (gaya redup .social-row .social-icon.is-empty di
 * style.css), yang URL-nya diisi memakai URL itu (target _blank,
 * rel noopener) seperti sebelumnya. JANGAN mengarang URL akun apa
 * pun — yang kosong tetap #. Dipakai bersama footer desktop DAN
 * drawer, jadi ikon # muncul di keduanya.
 */
function garuda_lite_social_links_html() {
	$defs = array(
		'facebook'  => array( 'Facebook', 'M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.6 1.3-3.6 3.7V11H8.2v3h2.5v7h2.8z' ),
		'instagram' => array( 'Instagram', '' ),
		'x'         => array( 'X', 'M17.8 4h2.7l-6 6.8L21.5 20h-5.5l-4.3-5.6L6.7 20H4l6.4-7.3L3.7 4h5.7l3.9 5.1L17.8 4zm-1 14.3h1.5L8.5 5.6H6.9l9.9 12.7z' ),
		'youtube'   => array( 'YouTube', 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.2V8.8L15.5 12 10 15.2z' ),
		'telegram'  => array( 'Telegram', 'M21.9 4.6 18.8 19c-.2 1-.8 1.2-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-4.6 8.4-7.6c.4-.3-.1-.5-.6-.2L7.6 13.2 3.1 11.8c-1-.3-1-1 .2-1.4l17.5-6.7c.8-.3 1.5.2 1.1 1.5z' ),
	);
	$out = '';
	foreach ( $defs as $key => $def ) {
		$url = get_theme_mod( 'garuda_lite_social_' . $key, '' );
		if ( 'instagram' === $key ) {
			$svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor" stroke="none"/></svg>';
		} else {
			$svg = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="' . esc_attr( $def[1] ) . '"/></svg>';
		}
		if ( ! $url ) {
			$out .= sprintf( '<a href="#" class="social-icon is-empty" aria-label="%s">%s</a>', esc_attr( $def[0] ), $svg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
		} else {
			$out .= sprintf( '<a href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( $def[0] ), $svg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
		}
	}
	echo '<div class="social-row">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
}


/** DESAIN34 (27 Nov 2026, band Popular Posts disetujui pemilik ~16:10):
 *  query "populer" — N pos terbanyak komentarnya, jatuh ke N pos terbaru
 *  bila belum ada komentar sama sekali. Satu-satunya sumber pilihan pos
 *  populer, dipakai kartu sidebar (v1.3.8, tetap bergambar di pos 01)
 *  DAN grid teks-saja band bawah beranda — supaya keduanya tidak pernah
 *  berbeda isinya. DESAIN39: jumlah pos diparameterisasi ($count, baku 4)
 *  untuk widget Garuda Lite Popular Posts; pemanggil lama tanpa argumen
 *  tetap mendapat 4. */
function garuda_lite_popular_posts_query( $count = 4 ) {
	$count = max( 1, min( 8, (int) $count ) );
	$pop = new WP_Query( array( 'posts_per_page' => $count, 'orderby' => 'comment_count', 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $pop->have_posts() ) {
		$pop = new WP_Query( array( 'posts_per_page' => $count, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	}
	return $pop;
}

/** DESAIN34: grid "Popular Posts" TEKS-SAJA untuk band bawah beranda —
 *  4 pos yang sama dengan kartu sidebar (garuda_lite_popular_posts_query),
 *  tanpa thumbnail apa pun: label "in Kategori", judul, penulis • tanggal.
 *  Dipakai HANYA di front-page.php; single post tetap memakai kartu
 *  bergambar garuda_lite_popular_posts_card(). */
function garuda_lite_popular_posts_text_grid() {
	$pop = garuda_lite_popular_posts_query();
	if ( ! $pop->have_posts() ) { return; }
	?>
	<section class="pop-band" aria-label="<?php esc_attr_e( 'Popular Posts', 'garuda-lite' ); ?>">
		<div class="sec-head"><h2 class="section-head"><?php esc_html_e( 'Popular Posts', 'garuda-lite' ); ?></h2></div>
		<div class="pop-grid">
		<?php while ( $pop->have_posts() ) { $pop->the_post(); ?>
			<a class="pop-grid-item" href="<?php the_permalink(); ?>">
				<?php $pc = garuda_lite_first_category(); if ( $pc ) { printf( '<span class="pop-grid-cat">%s %s</span>', esc_html__( 'in', 'garuda-lite' ), esc_html( $pc->name ) ); } ?>
				<span class="pop-grid-ttl"><?php the_title(); ?></span>
				<span class="pop-grid-meta"><?php echo esc_html( get_the_author() ); ?> • <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
			</a>
		<?php } wp_reset_postdata(); ?>
		</div>
	</section>
	<?php
}

/** v1.0.4 (keputusan pemilik 28 Nov 2026 ~20:12): query "Editor's Pick" —
 *  4 pos terbaru yang diberi tag "Editor's Pick" (slug editors-pick).
 *  TIDAK ada fallback: bila belum ada pos bertag itu, kueri kosong dan
 *  grid tidak dirender sama sekali (band sembunyi sampai pemilik menag
 *  artikel pilar). Dipakai HANYA di front-page.php. */
function garuda_lite_editors_pick_query( $count = 4 ) {
	$count = max( 1, min( 8, (int) $count ) );
	return new WP_Query( array( 'posts_per_page' => $count, 'tag' => 'editors-pick', 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
}

/** v1.0.4: grid "Editor's Pick" TEKS-SAJA untuk band bawah beranda —
 *  markup + kelas CSS SAMA dengan grid Popular Posts (pop-band/pop-grid)
 *  supaya tampilannya identik; yang berbeda hanya judul dan sumber pos
 *  (tag, bukan komentar terbanyak). Dipakai HANYA di front-page.php. */
function garuda_lite_editors_pick_text_grid() {
	$pick = garuda_lite_editors_pick_query();
	if ( ! $pick->have_posts() ) { return; }
	?>
	<section class="pop-band" aria-label="<?php esc_attr_e( 'Editor\'s Pick', 'garuda-lite' ); ?>">
		<div class="sec-head"><h2 class="section-head"><?php esc_html_e( 'Editor\'s Pick', 'garuda-lite' ); ?></h2></div>
		<div class="pop-grid">
		<?php while ( $pick->have_posts() ) { $pick->the_post(); ?>
			<a class="pop-grid-item" href="<?php the_permalink(); ?>">
				<?php $pc = garuda_lite_first_category(); if ( $pc ) { printf( '<span class="pop-grid-cat">%s %s</span>', esc_html__( 'in', 'garuda-lite' ), esc_html( $pc->name ) ); } ?>
				<span class="pop-grid-ttl"><?php the_title(); ?></span>
				<span class="pop-grid-meta"><?php echo esc_html( get_the_author() ); ?> • <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
			</a>
		<?php } wp_reset_postdata(); ?>
		</div>
	</section>
	<?php
}

/** Daftar butir "Popular Posts" (DESAIN39): loop yang sama dipakai kartu
 *  sidebar dan widget Garuda Lite Popular Posts, supaya keduanya selalu
 *  identik — pos 01 bergambar featured besar bila punya thumbnail,
 *  02+ teks saja. */
function garuda_lite_popular_posts_list( $count = 4 ) {
	$pop = garuda_lite_popular_posts_query( $count );
	$pn = 1;
	while ( $pop->have_posts() ) {
		$pop->the_post();
		/* v1.3.8: pos 01 bergambar besar bila punya featured image. */
		$pop_hero = ( 1 === $pn && has_post_thumbnail() );
		?>
		<a class="pop<?php if ( $pop_hero ) { echo ' pop-first'; } ?>" href="<?php the_permalink(); ?>">
			<?php if ( $pop_hero ) { ?><span class="pop-hero"><?php the_post_thumbnail( 'garuda-lite-popular-big', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ); ?></span><?php } ?>
			<span class="pop-no"><?php echo esc_html( sprintf( '%02d', $pn++ ) ); ?></span>
			<span class="pop-main">
				<?php $pc = garuda_lite_first_category(); ?>
				<span class="pop-meta"><?php echo esc_html( get_the_date( 'M j' ) ); ?><?php if ( $pc ) { echo ' — ' . esc_html__( 'in', 'garuda-lite' ) . ' ' . esc_html( $pc->name ); } ?></span>
				<span class="pop-ttl"><?php the_title(); ?></span>
				<span class="pop-exc"><?php echo esc_html( get_the_excerpt() ); ?></span>
			</span>
		</a>
		<?php
	}
	wp_reset_postdata();
}

/** Daftar butir "Recent Posts" (v1.0.5, keputusan pemilik 28 Nov 2026
 *  ~20:18 — samakan dengan Popular Posts): markup SAMA persis dengan
 *  garuda_lite_popular_posts_list() — pos 01 bergambar featured besar,
 *  02+ teks saja, nomor, tanggal + kategori, judul, cuplikan. Bedanya
 *  hanya sumber pos: terbaru menurut tanggal, bukan komentar terbanyak.
 *  Dipakai widget Garuda Lite Recent Posts. */
function garuda_lite_recent_posts_list( $count = 4, $exclude = 0 ) {
	$count = max( 1, min( 10, (int) $count ) );
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => $count, 'post__not_in' => $exclude ? array( (int) $exclude ) : array(), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	$pn = 1;
	while ( $q->have_posts() ) {
		$q->the_post();
		/* v1.0.5: pos 01 bergambar besar bila punya featured image. */
		$pop_hero = ( 1 === $pn && has_post_thumbnail() );
		?>
		<a class="pop<?php if ( $pop_hero ) { echo ' pop-first'; } ?>" href="<?php the_permalink(); ?>">
			<?php if ( $pop_hero ) { ?><span class="pop-hero"><?php the_post_thumbnail( 'garuda-lite-popular-big', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ); ?></span><?php } ?>
			<span class="pop-no"><?php echo esc_html( sprintf( '%02d', $pn++ ) ); ?></span>
			<span class="pop-main">
				<?php $pc = garuda_lite_first_category(); ?>
				<span class="pop-meta"><?php echo esc_html( get_the_date( 'M j' ) ); ?><?php if ( $pc ) { echo ' — ' . esc_html__( 'in', 'garuda-lite' ) . ' ' . esc_html( $pc->name ); } ?></span>
				<span class="pop-ttl"><?php the_title(); ?></span>
				<span class="pop-exc"><?php echo esc_html( get_the_excerpt() ); ?></span>
			</span>
		</a>
		<?php
	}
	wp_reset_postdata();
}

/** Kartu "Popular Posts" (v1.3.8): pos 01 bergambar
 *  featured besar bila punya thumbnail; 02-04 teks saja. Satu-satunya
 *  sumber markup kartu ini — dipakai sidebar.php (beranda/arsip) dan
 *  single.php (sidebar kanan artikel, v1.3.12) supaya keduanya selalu
 *  identik. DESAIN34: di beranda kartu ini TIDAK lagi dirender dari
 *  sidebar.php (pindah ke grid band bawah, teks-saja) — single post dan
 *  arsip tidak berubah. */
function garuda_lite_popular_posts_card() {
	?>
	<div class="side-card">
		<h3 class="section-head"><?php esc_html_e( 'Popular Posts', 'garuda-lite' ); ?></h3>
		<?php garuda_lite_popular_posts_list(); ?>
	</div>
	<?php
}

/** Kartu "Recent Posts" (v1.0.10, perintah pemilik 28 Nov 2026
 *  ~21:52 — tampil di bawah Popular Posts di halaman artikel):
 *  markup SAMA persis dengan garuda_lite_popular_posts_card()
 *  supaya kedua kartu di kolom kanan artikel selalu identik.
 *  $exclude = ID artikel yang sedang dibaca, supaya artikel itu
 *  tidak muncul di daftarnya sendiri. */
function garuda_lite_recent_posts_card( $exclude = 0 ) {
	?>
	<div class="side-card">
		<h3 class="section-head"><?php esc_html_e( 'Recent Posts', 'garuda-lite' ); ?></h3>
		<?php garuda_lite_recent_posts_list( 4, $exclude ); ?>
	</div>
	<?php
}

/** Breadcrumb semantik (juga dipakai schema BreadcrumbList). */
function garuda_lite_breadcrumbs() {
	if ( is_front_page() ) { return; }
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'garuda-lite' ) . '"><ol>';
	printf( '<li><a href="%s">%s</a> ›</li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'garuda-lite' ) );
	if ( is_singular( 'post' ) ) {
		$cat = garuda_lite_first_category();
		if ( $cat ) {
			printf( '<li><a href="%s">%s</a> ›</li>', esc_url( get_category_link( $cat ) ), esc_html( $cat->name ) );
		}
		printf( '<li aria-current="page">%s</li>', esc_html( wp_trim_words( get_the_title(), 8, '…' ) ) );
	} elseif ( is_category() ) {
		printf( '<li aria-current="page">%s</li>', esc_html( single_cat_title( '', false ) ) );
	} elseif ( is_search() ) {
		printf( '<li aria-current="page">%s</li>', esc_html__( 'Search results', 'garuda-lite' ) );
	} elseif ( is_404() ) {
		printf( '<li aria-current="page">404</li>' );
	} else {
		printf( '<li aria-current="page">%s</li>', esc_html( get_the_title() ) );
	}
	echo '</ol></nav>';
}

/** Pola blok Gutenberg bawaan tema. */
function garuda_lite_register_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'garuda-lite', array( 'label' => __( 'Garuda Lite', 'garuda-lite' ) ) );
	}
}
add_action( 'init', 'garuda_lite_register_patterns' );

/**
 * v1.2.0 — Header/footer SATU untuk semua halaman.
 * Tema ini memakai templat PHP klasik di semua halaman (beranda, artikel,
 * arsip, halaman, pencarian, 404) yang semuanya memanggil header.php dan
 * footer.php yang sama, dengan Menu Utama (lokasi 'primary') yang sama.
 * Templat blok (templates/*.html + parts/*.html) SENGAJA tidak lagi disertakan:
 * blok Navigasi di dalamnya tidak memakai Menu Utama klasik dan jatuh ke
 * daftar halaman bawaan WordPress, sehingga header artikel/arsip berbeda
 * dari beranda. Saat tema diaktifkan, sisa kustomisasi templat blok milik
 * tema ini di Site Editor dibersihkan supaya tidak menimpa templat PHP.
 */
function garuda_lite_purge_block_template_customizations() {
	foreach ( array( 'wp_template', 'wp_template_part' ) as $type ) {
		$items = get_posts( array(
			'post_type' => $type, 'post_status' => 'any',
			'posts_per_page' => -1, 'fields' => 'ids',
			'tax_query' => array( array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				'taxonomy' => 'wp_theme', 'field' => 'slug',
				'terms' => get_stylesheet(),
			) ),
		) );
		foreach ( (array) $items as $item_id ) {
			wp_delete_post( $item_id, true );
		}
	}
}
add_action( 'after_switch_theme', 'garuda_lite_purge_block_template_customizations' );

/**
 * v1.2.0 — Arsip kategori/tag HANYA menampilkan posting miliknya.
 * Kueri utama ditegaskan kembali ke term yang sedang dibuka, supaya arsip
 * tidak pernah jatuh menampilkan seluruh posting dari semua kategori.
 */
function garuda_lite_enforce_archive_filter( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) { return; }
	if ( $query->is_category() ) {
		$term = get_queried_object();
		if ( $term && isset( $term->term_id ) ) {
			$query->set( 'cat', $term->term_id );
			$query->set( 'post_type', 'post' );
		}
	} elseif ( $query->is_tag() ) {
		$term = get_queried_object();
		if ( $term && isset( $term->term_id ) ) {
			$query->set( 'tag_id', $term->term_id );
			$query->set( 'post_type', 'post' );
		}
	}
}
add_action( 'pre_get_posts', 'garuda_lite_enforce_archive_filter' );

/**
 * v1.3.1 — Daftar isi TIDAK PERNAH tampil inline di dalam artikel.
 *
 * Akar masalah yang tersisa di live v1.2.0: kotak "Table of Contents"
 * (12 tautan, dari heading pertama sampai "References", muncul sesudah
 * paragraf pembuka / sebelum heading pertama) BUKAN blok Gutenberg dan
 * BUKAN isi pos — kotak itu disuntikkan plugin TOC (Easy Table of
 * Contents / Table of Contents Plus dan sejenisnya) lewat filter
 * `the_content`, jadi filter render_block v1.2.0 tidak pernah melihatnya,
 * dan penyembunyian CSS + penghapusan JS saja tidak cukup (CSS bisa
 * kalah urutan muat / cache, JS berjalan sesudah render).
 *
 * Perbaikan berlapis di sisi server (kotak tidak pernah sampai ke HTML):
 * 1. render_block: semua blok TOC dari plugin mana pun tidak dirender.
 * 2. the_content prioritas 9999 (SESUDAH plugin menyuntikkan kotaknya):
 *    kotak TOC dibuang dari HTML isi dengan DOMDocument.
 * 3. Shortcode TOC ([toc] / [ez-toc]) dinetralkan jadi string kosong.
 * 4. Aset CSS/JS plugin TOC tidak dimuat di halaman artikel.
 * CSS (style.css) dan JS (main.js) tetap membuang sisa apa pun sebagai
 * lapis terakhir. Daftar isi artikel HANYA lewat tombol sticky kanan +
 * panel "Contents" (lihat single.php).
 */
function garuda_lite_strip_inline_toc_block( $block_content, $block ) {
	if ( ! is_singular() ) { return $block_content; }
	$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
	if ( '' === $name ) { return $block_content; }
	if ( false !== strpos( $name, 'table-of-contents' )
		|| false !== strpos( $name, 'table_of_contents' )
		|| preg_match( '#/toc($|[-/])#', $name ) ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'garuda_lite_strip_inline_toc_block', 10, 2 );

/** Judul-judul yang menandai sebuah kotak daftar isi inline. */
function garuda_lite_toc_titles() {
	return array( 'table of contents', 'contents', 'daftar isi' );
}

/** Apakah id/class sebuah elemen menandai wadah TOC plugin? */
function garuda_lite_is_toc_marker( $value ) {
	$value = strtolower( (string) $value );
	if ( '' === $value ) { return false; }
	$tokens = preg_split( '/[^a-z0-9]+/', $value );
	if ( $tokens && in_array( 'toc', $tokens, true ) ) { return true; } // token persis "toc"
	$patterns = array(
		'ez-toc', 'ez_toc', 'eztoc', 'toc-container', 'toc_container',
		'table-of-contents', 'table_of_contents', 'lwptoc', 'simpletoc',
		'garuda-lite-inline-toc', 'rank-math-toc', 'rank_math_toc',
		'ub-table-of-contents', 'ht-toc', 'aioseo-toc', 'toc-title',
		'toc_title', 'toc-list', 'toc_list', 'toc-wrap', 'toc_wrap',
	);
	foreach ( $patterns as $pat ) {
		if ( false !== strpos( $value, $pat ) ) { return true; }
	}
	return false;
}

/**
 * Buang kotak TOC dari HTML isi pos (filter the_content, prioritas 9999).
 * Jalan pintas: bila tidak ada penanda TOC sama sekali, isi dikembalikan
 * apa adanya tanpa parsing DOM.
 */
function garuda_lite_strip_inline_toc_from_content( $content ) {
	if ( is_admin() || ! is_singular( array( 'post', 'page' ) ) ) { return $content; }
	if ( ! in_the_loop() || ! is_main_query() ) { return $content; }
	$markers = array( 'ez-toc', 'ez_toc', 'toc_container', 'toc-container',
		'table-of-contents', 'table_of_contents', 'lwptoc', 'simpletoc',
		'toc_title', 'toc_list', 'Table of Contents', 'Daftar Isi' );
	$found = false;
	foreach ( $markers as $m ) {
		if ( false !== stripos( $content, $m ) ) { $found = true; break; }
	}
	// Pola judul "Contents" + daftar tautan jangkar juga ditangani DOM di bawah;
	// tanpa penanda di atas dan tanpa kata Contents, tidak ada yang dibuang.
	if ( ! $found && false === stripos( $content, 'Contents' ) ) { return $content; }
	if ( ! class_exists( 'DOMDocument' ) ) { return $content; }

	$prev = libxml_use_internal_errors( true );
	$doc = new DOMDocument();
	$loaded = $doc->loadHTML( '<?xml encoding="utf-8" ?><div id="garuda-lite-toc-strip-root">' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	if ( ! $loaded ) { libxml_clear_errors(); libxml_use_internal_errors( $prev ); return $content; }
	$root = $doc->getElementById( 'garuda-lite-toc-strip-root' );
	if ( ! $root ) {
		$xpath = new DOMXPath( $doc );
		$found_nodes = $xpath->query( '//*[@id="garuda-lite-toc-strip-root"]' );
		if ( $found_nodes && $found_nodes->length > 0 ) { $root = $found_nodes->item( 0 ); }
	}
	if ( ! $root ) { libxml_clear_errors(); libxml_use_internal_errors( $prev ); return $content; }

	// Lapis 1: buang semua elemen berpenanda TOC (id/class plugin).
	$remove = array();
	foreach ( $doc->getElementsByTagName( '*' ) as $el ) {
		if ( $el === $root ) { continue; }
		if ( garuda_lite_is_toc_marker( $el->getAttribute( 'id' ) )
			|| garuda_lite_is_toc_marker( $el->getAttribute( 'class' ) ) ) {
			$remove[] = $el;
		}
	}
	foreach ( $remove as $el ) {
		if ( $el->parentNode ) { $el->parentNode->removeChild( $el ); }
	}

	// Lapis 2: judul TOC (h2-h4 / p.toc_title) + daftar tautan jangkar
	// sesudahnya dibuang bersama; bila judul ada di dalam sebuah wadah,
	// wadahnya yang dibuang.
	$titles = garuda_lite_toc_titles();
	$heads = array();
	foreach ( array( 'h2', 'h3', 'h4', 'p' ) as $tag ) {
		foreach ( $doc->getElementsByTagName( $tag ) as $h ) { $heads[] = $h; }
	}
	foreach ( $heads as $h ) {
		if ( ! $h->parentNode ) { continue; }
		$text = strtolower( trim( preg_replace( '/\s+/', ' ', $h->textContent ) ) );
		$text = rtrim( $text, ':.' );
		// Judul TOC+ berbentuk "Contents [show]" / "Table of Contents [hide]".
		$text = trim( preg_replace( '/\[(show|hide|tampilkan|sembunyikan)\]$/', '', $text ) );
		if ( ! in_array( $text, $titles, true ) ) { continue; }
		$next = $h->nextSibling;
		while ( $next && ! ( $next instanceof DOMElement ) ) { $next = $next->nextSibling; }
		$is_list = $next && in_array( strtolower( $next->tagName ), array( 'ul', 'ol' ), true );
		if ( $is_list ) {
			$links = $next->getElementsByTagName( 'a' );
			$anchors = 0;
			foreach ( $links as $a ) {
				if ( 0 === strpos( (string) $a->getAttribute( 'href' ), '#' ) ) { $anchors++; }
			}
			if ( $links->length > 0 && $anchors * 2 >= $links->length ) {
				if ( $next->parentNode ) { $next->parentNode->removeChild( $next ); }
				if ( $h->parentNode ) { $h->parentNode->removeChild( $h ); }
				continue;
			}
		}
		// Judul TOC tanpa daftar (wadahnya sudah dibuang di lapis 1, atau
		// judul berdiri sendiri dari TOC+ mode ringkas): buang judulnya.
		if ( 'p' === strtolower( $h->tagName ) || false !== stripos( $h->getAttribute( 'class' ), 'toc' ) ) {
			$h->parentNode->removeChild( $h );
		}
	}

	$out = '';
	foreach ( $root->childNodes as $child ) { $out .= $doc->saveHTML( $child ); }
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	// Pengaman: jangan pernah mengosongkan isi artikel karena parsing.
	if ( '' === trim( wp_strip_all_tags( $out ) ) && '' !== trim( wp_strip_all_tags( $content ) ) ) {
		return $content;
	}
	return $out;
}
add_filter( 'the_content', 'garuda_lite_strip_inline_toc_from_content', 9999 );

/** Aset plugin TOC tidak dimuat di halaman artikel/halaman statis. */
function garuda_lite_dequeue_toc_plugin_assets() {
	if ( ! is_singular( array( 'post', 'page' ) ) ) { return; }
	$handles = array( 'ez-toc', 'ez_toc', 'eztoc', 'toc-plus', 'tocplus',
		'toc', 'lwptoc', 'lwptoc-styles', 'simpletoc', 'ub-toc' );
	foreach ( $handles as $h ) {
		wp_dequeue_style( $h );
		wp_dequeue_script( $h );
	}
}
add_action( 'wp_enqueue_scripts', 'garuda_lite_dequeue_toc_plugin_assets', 999 );

/**
 * v1.3.3 — Label kolom (data-label) untuk tabel bertumpuk di HP.
 *
 * Di HP, style.css menampilkan setiap baris tabel artikel sebagai kartu
 * bertumpuk dan setiap sel menampilkan label kolomnya lewat
 * `td::before { content: attr(data-label) }` — tanpa geser horizontal,
 * tanpa kolom terpotong. Fungsi ini mengisi atribut data-label itu di
 * server dari baris judul tabel (thead, atau baris pertama yang berisi
 * th), supaya label sudah ada di HTML sebelum JavaScript berjalan.
 * main.js mengisi label yang sama sebagai cadangan. Berlaku untuk
 * SEMUA tabel di isi pos/halaman (tabel polos maupun blok Gutenberg
 * .wp-block-table), bukan hanya satu tabel tertentu. Tabel tanpa baris
 * judul dibiarkan apa adanya (selnya tetap bertumpuk tanpa label).
 */
function garuda_lite_add_table_data_labels( $content ) {
	if ( is_admin() || '' === trim( (string) $content ) ) { return $content; }
	if ( false === stripos( $content, '<table' ) ) { return $content; }
	if ( ! class_exists( 'DOMDocument' ) ) { return $content; }
	$prev = libxml_use_internal_errors( true );
	$doc = new DOMDocument();
	$loaded = $doc->loadHTML( '<?xml encoding="utf-8" ?><div id="garuda-lite-label-root">' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	if ( ! $loaded ) { libxml_clear_errors(); libxml_use_internal_errors( $prev ); return $content; }
	$root = $doc->getElementById( 'garuda-lite-label-root' );
	if ( ! $root ) {
		$xpath = new DOMXPath( $doc );
		$found_nodes = $xpath->query( '//*[@id="garuda-lite-label-root"]' );
		if ( $found_nodes && $found_nodes->length > 0 ) { $root = $found_nodes->item( 0 ); }
	}
	if ( ! $root ) { libxml_clear_errors(); libxml_use_internal_errors( $prev ); return $content; }
	$changed = false;
	foreach ( $doc->getElementsByTagName( 'table' ) as $table ) {
		$labels = array();
		$header_row = null;
		$theads = $table->getElementsByTagName( 'thead' );
		if ( $theads->length > 0 ) {
			$head_trs = $theads->item( 0 )->getElementsByTagName( 'tr' );
			if ( $head_trs->length > 0 ) {
				foreach ( $head_trs->item( 0 )->childNodes as $cell ) {
					if ( $cell instanceof DOMElement ) {
						$ctag = strtolower( $cell->tagName );
						if ( 'th' === $ctag || 'td' === $ctag ) {
							$labels[] = trim( preg_replace( '/\s+/', ' ', $cell->textContent ) );
						}
					}
				}
			}
		}
		if ( empty( $labels ) ) {
			$all_tr = $table->getElementsByTagName( 'tr' );
			if ( $all_tr->length > 0 ) {
				$first_tr = $all_tr->item( 0 );
				$has_th = false;
				$first_labels = array();
				foreach ( $first_tr->childNodes as $cell ) {
					if ( $cell instanceof DOMElement ) {
						$ctag = strtolower( $cell->tagName );
						if ( 'th' === $ctag || 'td' === $ctag ) {
							$first_labels[] = trim( preg_replace( '/\s+/', ' ', $cell->textContent ) );
							if ( 'th' === $ctag ) { $has_th = true; }
						}
					}
				}
				if ( $has_th ) { $labels = $first_labels; $header_row = $first_tr; }
			}
		}
		if ( empty( $labels ) ) { continue; }
		$cls = (string) $table->getAttribute( 'class' );
		if ( false === strpos( $cls, 'garuda-lite-stacked' ) ) {
			$table->setAttribute( 'class', trim( $cls . ' garuda-lite-stacked' ) );
			$changed = true;
		}
		if ( $header_row ) {
			$rcls = (string) $header_row->getAttribute( 'class' );
			if ( false === strpos( $rcls, 'garuda-lite-head-row' ) ) {
				$header_row->setAttribute( 'class', trim( $rcls . ' garuda-lite-head-row' ) );
				$changed = true;
			}
		}
		foreach ( $table->getElementsByTagName( 'tr' ) as $tr ) {
			if ( $header_row && $tr === $header_row ) { continue; }
			$in_thead = false;
			$node = $tr->parentNode;
			while ( $node && $node !== $table ) {
				if ( $node instanceof DOMElement && 'thead' === strtolower( $node->tagName ) ) { $in_thead = true; break; }
				$node = $node->parentNode;
			}
			if ( $in_thead ) { continue; }
			$idx = 0;
			foreach ( $tr->childNodes as $cell ) {
				if ( ! ( $cell instanceof DOMElement ) ) { continue; }
				$ctag = strtolower( $cell->tagName );
				if ( 'th' !== $ctag && 'td' !== $ctag ) { continue; }
				if ( ! $cell->hasAttribute( 'data-label' ) && isset( $labels[ $idx ] ) && '' !== $labels[ $idx ] ) {
					$cell->setAttribute( 'data-label', $labels[ $idx ] );
					$changed = true;
				}
				$span = (int) $cell->getAttribute( 'colspan' );
				$idx += ( $span > 1 ) ? $span : 1;
			}
		}
	}
	if ( ! $changed ) { libxml_clear_errors(); libxml_use_internal_errors( $prev ); return $content; }
	$out = '';
	foreach ( $root->childNodes as $child ) { $out .= $doc->saveHTML( $child ); }
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	if ( '' === trim( wp_strip_all_tags( $out ) ) && '' !== trim( wp_strip_all_tags( $content ) ) ) {
		return $content;
	}
	return $out;
}
add_filter( 'the_content', 'garuda_lite_add_table_data_labels', 25 );
