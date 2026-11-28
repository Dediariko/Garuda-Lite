<?php /** Garuda Lite — 404. */ if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="garuda-lite-main" class="wrap wrap-single">
	<div>
		<?php garuda_lite_breadcrumbs(); ?>
		<div class="empty-state">
			<h1 class="error-code">404</h1>
			<h2><?php esc_html_e( 'Page not found', 'garuda-lite' ); ?></h2>
			<p><?php esc_html_e( 'The address you opened does not exist or has been moved. Find articles from here:', 'garuda-lite' ); ?></p>
			<?php get_search_form(); ?>
			<p class="back-home"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← Back to home', 'garuda-lite' ); ?></a></p>
		</div>
	</div>
</main>
<?php get_footer(); ?>
