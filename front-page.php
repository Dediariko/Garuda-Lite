<?php
/**
 * Garuda Lite — Homepage:
 * 1) Artikel Pilar: 1 kartu besar bergambar + 3 pendamping TEKS
 *    (tanpa thumbnail — gaya teks pinned post: label "in Kategori"
 *    polos, judul, meta penulis • tanggal). Sumber: posting sticky
 *    lebih dulu, dilengkapi posting terbaru.
 * 2) Baris artikel per kategori Guide / Statistics / News — judul +
 *    meta penulis • tanggal saja, TANPA label "in Kategori" (label
 *    dihapus Guide di v1.0.5, Statistics + News di v1.0.9 — keputusan
 *    pemilik 27 Nov 2026 ~17:29), tanpa thumbnail dan TANPA nomor
 *    01/02/03 (dilepas 27 Nov 2026 — lihat ../catatan-nomor-010203.md).
 *    3) Sidebar: Tentang, Kategori, Populer.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

/* Reading Settings: a static front page shows its own content as the
 * homepage; the pillar layout below is for "Your latest posts". */
if ( is_front_page() && is_page() ) {
	?>
<main id="garuda-lite-main" class="wrap wrap-page">
	<?php while ( have_posts() ) { the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page' ); ?>>
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<div class="entry-content"><?php the_content(); ?></div>
		<?php wp_link_pages( array( 'before' => '<nav class="pagination" aria-label="' . esc_attr__( 'Post pages', 'garuda-lite' ) . '">', 'after' => '</nav>' ) ); ?>
	</article>
	<?php } ?>
</main>
<?php
	get_footer();
	return;
}

$pillar_ids = array();
$sticky = get_option( 'sticky_posts' );
$pillar_args = array( 'posts_per_page' => 4, 'ignore_sticky_posts' => false, 'no_found_rows' => true );
if ( ! empty( $sticky ) ) { $pillar_args['post__in'] = $sticky; }
$pillar = new WP_Query( $pillar_args );
if ( $pillar->post_count < 4 ) {
	$need = 4 - $pillar->post_count;
	$have = wp_list_pluck( $pillar->posts, 'ID' );
	$fill = new WP_Query( array( 'posts_per_page' => $need, 'post__not_in' => $have, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	$pillar->posts = array_merge( $pillar->posts, $fill->posts );
	$pillar->post_count = count( $pillar->posts );
}
$pillar_ids = wp_list_pluck( $pillar->posts, 'ID' );
?>
<main id="garuda-lite-main" class="wrap wrap-home">
	<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?><?php $garuda_lite_desc = get_bloginfo( 'description' ); if ( $garuda_lite_desc ) { echo ' — ' . esc_html( $garuda_lite_desc ); } ?></h1>
	<div class="home-main">
	<?php if ( ! empty( $pillar->posts ) ) : $first = $pillar->posts[0]; ?>
		<section aria-label="<?php esc_attr_e( 'Pinned Post', 'garuda-lite' ); ?>">
			<div class="sec-head"><h2 class="section-head"><?php esc_html_e( 'Pinned Post', 'garuda-lite' ); ?></h2></div>
			<div class="pillar-grid">
				<?php $first_thumb = has_post_thumbnail( $first ); ?>
				<article class="pillar-main pinned-card<?php if ( $first_thumb ) { echo ' has-thumb'; } ?>">
					<?php if ( $first_thumb ) { ?>
						<a href="<?php echo esc_url( get_permalink( $first ) ); ?>"><?php echo get_the_post_thumbnail( $first, 'garuda-lite-hero', array( 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'async', 'sizes' => garuda_lite_hero_sizes( 'front' ) ) ); ?></a>
					<?php } ?>
					<div class="body">
						<?php /* Kartu pinned — "in Kategori", judul, kutipan, tanggal. */ $c = garuda_lite_first_category( $first->ID ); if ( $c ) { printf( '<p class="pin-cat">%s <a href="%s">%s</a></p>', esc_html__( 'in', 'garuda-lite' ), esc_url( get_category_link( $c ) ), esc_html( $c->name ) ); } ?>
						<h3><a href="<?php echo esc_url( get_permalink( $first ) ); ?>"><?php echo esc_html( get_the_title( $first ) ); ?></a></h3>
						<p class="excerpt"><?php echo esc_html( get_the_excerpt( $first ) ); ?></p>
						<div class="meta"><?php echo esc_html( get_the_date( 'M j, Y', $first ) ); ?></div>
					</div>
				</article>
				<div class="pillar-side">
				<?php for ( $i = 1; $i < count( $pillar->posts ); $i++ ) { $p = $pillar->posts[ $i ]; ?>
					<article class="card mini-card">
						<div class="mini-body">
							<?php $c = garuda_lite_first_category( $p->ID ); if ( $c ) { printf( '<p class="pin-cat">%s <a href="%s">%s</a></p>', esc_html__( 'in', 'garuda-lite' ), esc_url( get_category_link( $c ) ), esc_html( $c->name ) ); } ?>
							<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
							<div class="meta"><?php echo esc_html( get_the_author_meta( 'display_name', $p->post_author ) ); ?> • <?php echo esc_html( get_the_date( '', $p ) ); ?></div>
						</div>
					</article>
				<?php } ?>
				</div>
			</div>
		</section>
	<?php endif; wp_reset_postdata(); ?>

	<?php
	// Baris per kategori unggulan (diatur lewat Customizer).
	// DESAIN34 (27 Nov 2026, keputusan pemilik ~16:09): tiap seksi jadi
	// grid 2 kolom + Load more — mula-mula 4 butir tampil, sisanya ada
	// di DOM (kelas .row--extra) dan ditampilkan tombol "Load more posts"
	// (main.js; tanpa JS semua butir tetap terlihat karena kelas
	// .cat-block--collapsed hanya ditambah JS saat init, dan tombol
	// tetap tersembunyi lewat atribut hidden).
	foreach ( garuda_lite_featured_categories() as $term ) {
		$slug = $term->slug;
		$q = new WP_Query( array(
			'cat' => $term->term_id, 'posts_per_page' => 8,
			'post__not_in' => $pillar_ids, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
		) );
		if ( ! $q->have_posts() ) { wp_reset_postdata(); continue; }
		$total = $q->post_count;
		$i = 0;
		?>
		<section class="cat-block" id="cat-<?php echo esc_attr( $slug ); ?>" aria-label="<?php echo esc_attr( $term->name ); ?>">
			<div class="sec-head">
				<h2 class="section-head"><?php echo esc_html( $term->name ); ?></h2>
				<a class="more" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php esc_html_e( 'View all →', 'garuda-lite' ); ?></a>
			</div>
			<div class="rows" id="rows-<?php echo esc_attr( $slug ); ?>">
			<?php while ( $q->have_posts() ) { $q->the_post(); $i++; ?>
				<a class="row<?php if ( $i > 4 ) { echo ' row--extra'; } ?>" href="<?php the_permalink(); ?>">
					<span class="row-main">
						<?php /* DESAIN35 (27 Nov 2026, keputusan pemilik ~17:29):
						       label "in Kategori" DIHAPUS dari baris seksi
						       (Guide sudah dihapus v1.0.5; Statistics +
						       News di sini) — baris kini judul + meta saja.
						       Label .pin-cat kartu pinned/mini-card TETAP. */ ?>
						<span class="ttl"><?php the_title(); ?></span>
						<span class="meta"><?php echo esc_html( get_the_author() ); ?> • <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
					</span>
				</a>
			<?php } ?>
			</div>
			<?php if ( $total > 4 ) { ?>
			<button type="button" class="load-more" hidden aria-expanded="false" aria-controls="rows-<?php echo esc_attr( $slug ); ?>"><?php esc_html_e( 'Load more posts', 'garuda-lite' ); ?></button>
			<?php } ?>
		</section>
		<?php wp_reset_postdata();
	}
	?>
	</div>
	<?php get_sidebar(); ?>
</main>
<?php /* DESAIN34 (keputusan pemilik 27 Nov 2026 ~16:10 — konsep band
       Popular Posts disetujui): band selebar penuh di bawah area seksi
       (di LUAR .wrap yang max-width 1200px): grid Popular Posts
       teks-saja, 0 thumbnail. Popular Posts PINDAH dari sidebar ke
       band ini (sidebar.php). Strip langganan + footer 3 kolom v1.0.7
       TIDAK dibawa — keduanya masih ditunda pemilik. */ ?>
<div class="home-band">
	<div class="home-band-inner">
		<?php garuda_lite_popular_posts_text_grid(); ?>
	</div>
</div>
<?php get_footer(); ?>
