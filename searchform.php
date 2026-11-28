<?php /** Garuda Lite — formulir pencarian (dipakai lewat get_search_form()). */ if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
	<label class="screen-reader-text" for="garuda-lite-search-field"><?php esc_html_e( 'Search articles', 'garuda-lite' ); ?></label>
	<input type="search" id="garuda-lite-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles…', 'garuda-lite' ); ?>">
	<button type="submit"><?php esc_html_e( 'Search', 'garuda-lite' ); ?></button>
</form>
