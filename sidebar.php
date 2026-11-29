<?php /** Garuda Lite — sidebar: kartu bawaan Tentang + Kategori SELALU tampil
 *  di atas widget (DESAIN39, 27 Nov 2026). Keduanya adalah chrome tetap
 *  tema — bila hanya dirender saat sidebar-1 kosong (perilaku standar
 *  WordPress), menambahkan widget pertama akan menghapusnya tanpa
 *  peringatan. Widget dari Appearance > Widgets tampil DI BAWAH kartu
 *  bawaan. Popular Posts: kartu bawaan hanya di halaman non-beranda
 *  (beranda memakai band bawah) dan tidak dirender bila widget
 *  Garuda Lite Popular Posts sudah aktif — supaya tidak ganda. */ if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<aside class="site-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'garuda-lite' ); ?>">
	<div class="side-card">
		<h3 class="section-head"><?php printf( esc_html__( 'About %s', 'garuda-lite' ), esc_html( get_bloginfo( 'name' ) ) ); ?></h3>
		<p><?php $a = get_theme_mod( 'garuda_lite_about_text', '' ); echo $a ? wp_kses_post( $a ) : esc_html( get_bloginfo( 'description' ) ); ?></p>
	</div>
	<div class="side-card">
		<h3 class="section-head"><?php esc_html_e( 'Categories', 'garuda-lite' ); ?></h3>
		<ul class="cat-list">
		<?php foreach ( garuda_lite_featured_categories() as $t ) { ?>
			<li><a href="<?php echo esc_url( get_category_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?><span class="count"><?php echo esc_html( $t->count ); ?></span></a></li>
		<?php } ?>
		</ul>
	</div>
	<?php /* DESAIN34: Popular Posts TIDAK lagi di sidebar beranda — ia pindah
	       ke grid teks-saja di band bawah (front-page.php). Kondisional ini
	       hanya berlaku di beranda: arsip/indeks/pencarian tetap menampilkan
	       kartu ini di sidebar, dan single post tidak memakai sidebar.php
	       sama sekali (ia memanggil garuda_lite_popular_posts_card() dan —
	       sejak v1.0.10 — garuda_lite_recent_posts_card() langsung di
	       single.php:140), jadi single post tetap persis seperti semula.
	       DESAIN39: kartu tidak dirender bila widget Garuda Lite Popular Posts
	       aktif — isinya sama, jangan digandakan. */
	if ( ! is_front_page() && ! is_active_widget( false, false, 'garuda_lite_popular_posts' ) ) { garuda_lite_popular_posts_card(); } ?>
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) { dynamic_sidebar( 'sidebar-1' ); } ?>
</aside>
