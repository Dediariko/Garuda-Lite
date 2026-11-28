<?php /** Garuda Lite — templat cadangan (daftar blog). */ if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="garuda-lite-main" class="wrap">
	<div>
		<?php if ( is_home() && ! is_front_page() ) { printf( '<header class="archive-head"><h1>%s</h1></header>', esc_html( single_post_title( '', false ) ) ); } ?>
		<?php if ( have_posts() ) { ?>
			<div class="post-list">
			<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/content', 'list' ); } ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( '← Previous', 'garuda-lite' ), 'next_text' => __( 'Next →', 'garuda-lite' ) ) ); ?>
		<?php } else { ?>
			<div class="empty-state"><h2><?php esc_html_e( 'No posts yet', 'garuda-lite' ); ?></h2><p><?php esc_html_e( 'Content will appear here once published.', 'garuda-lite' ); ?></p></div>
		<?php } ?>
	</div>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
