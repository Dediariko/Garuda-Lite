<?php /** Garuda Lite — arsip (kategori/tag/tanggal/penulis). */ if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="garuda-lite-main" class="wrap">
	<div>
		<?php garuda_lite_breadcrumbs(); ?>
		<header class="archive-head">
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
		</header>
		<?php if ( have_posts() ) { ?>
			<div class="post-list">
			<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/content', 'list' ); } ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( '← Previous', 'garuda-lite' ), 'next_text' => __( 'Next →', 'garuda-lite' ) ) ); ?>
		<?php } else { ?>
			<div class="empty-state"><h2><?php esc_html_e( 'No posts yet', 'garuda-lite' ); ?></h2><p><?php esc_html_e( 'This category is still empty.', 'garuda-lite' ); ?></p></div>
		<?php } ?>
	</div>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
