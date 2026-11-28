<?php /** Garuda Lite — hasil pencarian. */ if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="garuda-lite-main" class="wrap">
	<div>
		<?php garuda_lite_breadcrumbs(); ?>
		<header class="archive-head">
			<h1><?php printf( esc_html__( 'Search results: %s', 'garuda-lite' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
		</header>
		<?php if ( have_posts() ) { ?>
			<div class="post-list">
			<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/content', 'list' ); } ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php } else { ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'No results found', 'garuda-lite' ); ?></h2>
				<p><?php esc_html_e( 'Try different keywords:', 'garuda-lite' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php } ?>
	</div>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
