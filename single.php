<?php
/** Garuda Lite — artikel tunggal:
 *    label kategori polos "in Kategori", judul besar, dek (excerpt manual
 *    bila ada), byline penulis
 *  SATU baris kecil (avatar bulat 28px + nama 13px +
 *  "Updated: ... · ... min read" 12px abu-abu + ikon share tipis di kanan),
 *  judul/dek/byline SELEBAR PENUH di atas, lalu (v1.3.16,
 *  desktop >=1025px) TIGA KOLOM dalam DUA baris: baris atas
 *  berisi gambar utama yang RATA KIRI dengan Daftar Isi
 *  (membentang kolom KIRI + TENGAH — tepi kiri gambar sejajar
 *  tepi kiri sidebar Daftar Isi, tepi kanan gambar sejajar
 *  tepi kanan kolom artikel) dan Popular Posts di KANAN yang
 *  bagian atasnya RATA dengan bagian atas gambar; baris bawah
 *  berisi daftar isi sebagai sidebar KIRI sticky yang atasnya
 *  sejajar AWAL BADAN artikel (di BAWAH gambar — klarifikasi
 *  pemilik v1.3.14: hanya Popular Posts yang rata atas dengan
 *  gambar, Daftar Isi tetap di bawah gambar seperti v1.3.12)
 *  dan badan artikel di TENGAH. Di HP/tablet (<=1024px) tidak
 *  ada sidebar kiri — daftar isi tetap lewat tombol tepi kanan +
 *  panel "Contents" seperti sebelumnya, dan Popular Posts tampil
 *  bertumpuk di bawah artikel. Isi artikel: paragraf pembuka,
 *  "In Short", H2/H3, infografik, FAQ, Methodology, References
 *  (semua dari isi pos), tag, terkait (SELALU 4 pos: kategori
 *  sama dulu, dilengkapi pos terbaru kategori lain bila kurang
 *  — v1.3.7), komentar. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<main id="garuda-lite-main" class="wrap wrap-single">
	<div class="single-layout">
	<?php while ( have_posts() ) { the_post(); ?>
		<?php garuda_lite_breadcrumbs(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>
			<div class="single-head">
			<?php $c = garuda_lite_first_category(); if ( $c ) { printf( '<p class="pin-cat">%s <a href="%s">%s</a></p>', esc_html__( 'in', 'garuda-lite' ), esc_url( get_category_link( $c ) ), esc_html( $c->name ) ); } ?>
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) { printf( '<p class="entry-dek">%s</p>', esc_html( get_the_excerpt() ) ); } ?>
			<div class="byline post-meta">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 28, '', '', array( 'class' => 'byline-avatar', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
				<div class="byline-text">
					<span class="byline-name"><?php the_author(); ?></span>
					<span class="byline-sub"><?php
						printf(
							/* translators: 1: tanggal diperbarui, 2: menit baca */
							esc_html__( 'Updated: %1$s · %2$d min read', 'garuda-lite' ),
							esc_html( get_the_modified_date( 'M j, Y' ) ),
							(int) garuda_lite_reading_time()
						);
					?></span>
				</div>
				<button type="button" class="byline-share" id="garudaLiteBylineShareBtn" title="<?php esc_attr_e( 'Share', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Share', 'garuda-lite' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v11"/><path d="M8 5.5 12 2l4 3.5"/><path d="M5 11v8.2A1.8 1.8 0 0 0 6.8 21h10.4a1.8 1.8 0 0 0 1.8-1.8V11"/></svg>
				</button>
			</div>
			</div>
			<div class="single-columns">
			<?php /* v1.3.14: gambar utama + caption di pembungkus
			       .single-hero sendiri (anak langsung .single-columns,
			       BUKAN lagi di dalam .single-body seperti v1.3.13).
			       v1.3.16: di desktop CSS menaruhnya membentang
			       kolom KIRI + TENGAH di BARIS 1 (rata kiri dengan
			       Daftar Isi); Daftar Isi + badan artikel mulai di
			       BARIS 2 (di bawah gambar), Popular Posts
			       membentang dari baris 1 (rata atas dengan
			       gambar). Di HP/tablet urutan tampil tidak
			       berubah: gambar sesudah byline, sebelum isi. */ ?>
			<?php if ( has_post_thumbnail() ) { ?>
				<div class="single-hero">
					<figure class="featured"><?php the_post_thumbnail( 'garuda-lite-hero', array( 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'async', 'sizes' => garuda_lite_hero_sizes( 'single' ) ) ); ?></figure>
					<?php $cap = get_the_post_thumbnail_caption(); if ( $cap ) { printf( '<p class="caption">%s</p>', esc_html( $cap ) ); } ?>
				</div>
			<?php } ?>
				<aside class="toc-sidebar" id="garudaLiteTocSidebar" aria-label="<?php esc_attr_e( 'Table of contents', 'garuda-lite' ); ?>">
					<h4 class="toc-side-title"><?php esc_html_e( 'Contents', 'garuda-lite' ); ?></h4>
					<ol id="garudaLiteTocListSide"></ol>
				</aside>
				<div class="single-body">
			<div class="entry-content toc-zone">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<nav class="pagination" aria-label="' . esc_attr__( 'Post pages', 'garuda-lite' ) . '">', 'after' => '</nav>' ) ); ?>
			</div>
			<?php the_tags( '<div class="tags">', '', '</div>' ); ?>

		<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'garuda-lite' ); ?>">
			<?php previous_post_link( '%link', '← %title' ); ?>
			<?php next_post_link( '%link', '%title →' ); ?>
		</nav>

		<?php
		/* Terkait SELALU 4 pos (v1.3.7): ambil dari kategori artikel
		   dulu; bila kurang dari 4, lengkapi dengan pos terbaru dari
		   kategori lain (tanpa mengulang pos ini / yang sudah diambil),
		   supaya seksi tetap tampil walau kategori artikel hanya berisi
		   pos ini saja. Bila seluruh situs kurang dari 5 pos, tampil
		   sebanyak yang ada. */
		$rel_cats = wp_get_post_categories( get_the_ID() );
		$rel_ids  = array();
		if ( $rel_cats ) {
			$rel_q = new WP_Query( array(
				'posts_per_page' => 4, 'post__not_in' => array( get_the_ID() ),
				'category__in' => $rel_cats, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
				'fields' => 'ids',
			) );
			$rel_ids = $rel_q->posts;
		}
		if ( count( $rel_ids ) < 4 ) {
			$rel_fill = new WP_Query( array(
				'posts_per_page' => 4 - count( $rel_ids ),
				'post__not_in' => array_merge( array( get_the_ID() ), $rel_ids ),
				'ignore_sticky_posts' => true, 'no_found_rows' => true,
				'fields' => 'ids',
			) );
			$rel_ids = array_merge( $rel_ids, $rel_fill->posts );
		}
		$rel = $rel_ids ? new WP_Query( array(
			'post__in' => $rel_ids, 'orderby' => 'post__in',
			'posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
		) ) : null;
		if ( $rel && $rel->have_posts() ) { ?>
		<section class="related" aria-label="<?php esc_attr_e( 'You may like these posts', 'garuda-lite' ); ?>">
			<div class="sec-head"><h2 class="section-head"><?php esc_html_e( 'You may like these posts', 'garuda-lite' ); ?></h2></div>
			<div class="related-list">
			<?php $rn = 1; while ( $rel->have_posts() ) { $rel->the_post(); ?>
				<a class="rel-card" href="<?php the_permalink(); ?>">
					<span class="rel-no"><?php echo esc_html( sprintf( '%02d', $rn++ ) ); ?></span>
					<span class="rel-main">
						<span class="rel-ttl"><?php the_title(); ?></span>
						<span class="rel-exc"><?php echo esc_html( get_the_excerpt() ); ?></span>
						<span class="rel-dt"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
					</span>
					<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'garuda-lite-related', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ); } ?>
				</a>
			<?php } ?>
			</div>
		</section>
		<?php } wp_reset_postdata(); ?>

		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
				</div>
				<aside class="single-pop" aria-label="<?php esc_attr_e( 'Sidebar', 'garuda-lite' ); ?>">
					<?php garuda_lite_popular_posts_card(); ?>
					<?php /* v1.0.10: Recent Posts di bawah Popular Posts — perintah pemilik 28 Nov ~21:52. */ garuda_lite_recent_posts_card( get_the_ID() ); ?>
				</aside>
			</div>
		</article>
	<?php } ?>
	</div>
</main>
<?php /* Daftar isi HP/tablet (<=1024px): tombol menempel di tepi
       kanan layar, mengambang di atas teks + panel "Contents"
       meluncur dari kanan (di luar <main> agar fixed tidak
       terpotong). Di desktop (>=1025px) tombol ini disembunyikan
       CSS — daftar isi tampil sebagai sidebar kiri sticky di
       dalam .single-columns (lihat style.css v1.3.12). */ ?>
<button type="button" class="toc-btn" id="garudaLiteTocBtn" aria-label="<?php esc_attr_e( 'Open table of contents', 'garuda-lite' ); ?>" aria-expanded="false" aria-controls="garudaLiteTocPanel" hidden>
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13"/><circle cx="3.5" cy="6" r="1.3" fill="currentColor" stroke="none"/><circle cx="3.5" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="3.5" cy="18" r="1.3" fill="currentColor" stroke="none"/></svg>
</button>
<div class="toc-overlay" id="garudaLiteTocOverlay"></div>
<div class="toc-panel" id="garudaLiteTocPanel" role="navigation" aria-label="<?php esc_attr_e( 'Table of contents', 'garuda-lite' ); ?>" aria-hidden="true">
	<div class="toc-head">
		<h4><?php esc_html_e( 'Contents', 'garuda-lite' ); ?></h4>
		<button type="button" class="toc-close" id="garudaLiteTocClose" aria-label="<?php esc_attr_e( 'Close table of contents', 'garuda-lite' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
		</button>
	</div>
	<ol id="garudaLiteTocList"></ol>
</div>
<?php get_footer(); ?>
