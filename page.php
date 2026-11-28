<?php /** Garuda Lite — halaman statis (Privacy Policy, Terms of Use, dll). */ if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="garuda-lite-main" class="wrap wrap-single">
	<div>
	<?php while ( have_posts() ) { the_post(); ?>
		<?php garuda_lite_breadcrumbs(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) { ?><figure class="featured"><?php the_post_thumbnail( 'garuda-lite-hero', array( 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'async', 'sizes' => garuda_lite_hero_sizes( 'single' ) ) ); ?></figure><?php } ?>
			<div class="entry-content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
		</article>
		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
	<?php } ?>
	</div>
</main>
<?php get_footer(); ?>
