<?php
/** Garuda Lite — blog index (Posts page / latest posts home). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="garuda-lite-main" class="wrap wrap-archive">
	<h1 class="archive-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	<?php if ( have_posts() ) { ?>
		<div class="list-grid">
		<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/content', 'list' ); } ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => __( '← Previous', 'garuda-lite' ), 'next_text' => __( 'Next →', 'garuda-lite' ) ) ); ?>
	<?php } else { ?>
		<p><?php esc_html_e( 'No posts found.', 'garuda-lite' ); ?></p>
	<?php } ?>
</main>
<?php get_footer(); ?>
