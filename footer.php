<?php /** Garuda Lite — footer (1.0.0): dari atas ke bawah HANYA baris ikon sosial, baris legal (Privacy Policy / Terms) tepat di atas hak cipta, lalu baris hak cipta paling bawah; TIDAK ada lagi baris tautan Home/kategori di footer. */ if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<footer class="site-footer">
	<div class="footer-inner">
		<?php /* (perintah pemilik): baris tautan footer
		       "Home, Guide, Statistics, News" DIHAPUS — di footer
		       hanya ada Privacy Policy dan Terms beserta ikon
		       sosial dan hak cipta. Menu lokasi 'footer' tidak
		       lagi dirender di sini. Susunan footer
		       (, perintah pemilik — Privacy Policy tepat
		       di atas hak cipta): (1) baris ikon sosial di
		       atas, (2) baris legal "Privacy Policy, Terms and
		       Conditions" TEPAT di atas hak cipta, (3) baris
		       hak cipta PALING BAWAH dengan garis pemisah di
		       atasnya. */ ?>
		<?php garuda_lite_social_links_html(); ?>
		<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal', 'garuda-lite' ); ?>">
			<?php garuda_lite_legal_links_html(); ?>
		</nav>
		<?php if ( is_active_sidebar( 'footer-1' ) ) { dynamic_sidebar( 'footer-1' ); } ?>
		<?php garuda_lite_footer_copy_html(); ?>
		<?php garuda_lite_footer_credit_html(); ?>
	</div>
</footer>
<nav class="mobile-bar" aria-label="<?php esc_attr_e( 'Mobile bottom navigation', 'garuda-lite' ); ?>">
	<a class="mobile-bar-item" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 10.8 12 3.5l8.5 7.3"/><path d="M5.5 9.5V20a.8.8 0 0 0 .8.8h4.2V14h3v6.8h4.2a.8.8 0 0 0 .8-.8V9.5"/></svg>
		<span><?php esc_html_e( 'Home', 'garuda-lite' ); ?></span>
	</a>
	<button type="button" class="mobile-bar-item" id="garudaLiteBarSearchBtn" aria-expanded="false" aria-controls="garudaLiteSearchbar">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
		<span><?php esc_html_e( 'Search', 'garuda-lite' ); ?></span>
	</button>
	<button type="button" class="mobile-bar-item" id="garudaLiteBarMenuBtn" aria-expanded="false" aria-controls="garudaLiteDrawer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="5.5" cy="5.5" r="1.6"/><circle cx="12" cy="5.5" r="1.6"/><circle cx="18.5" cy="5.5" r="1.6"/><circle cx="5.5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="18.5" cy="12" r="1.6"/><circle cx="5.5" cy="18.5" r="1.6"/><circle cx="12" cy="18.5" r="1.6"/><circle cx="18.5" cy="18.5" r="1.6"/></svg>
		<span><?php esc_html_e( 'Menu', 'garuda-lite' ); ?></span>
	</button>
	<button type="button" class="mobile-bar-item" id="garudaLiteBarDarkToggle" aria-pressed="false">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13.2A8.2 8.2 0 1 1 10.8 4 6.6 6.6 0 0 0 20 13.2z"/></svg>
		<span><?php esc_html_e( 'Dark', 'garuda-lite' ); ?></span>
	</button>
	<button type="button" class="mobile-bar-item" id="garudaLiteBarTopBtn" aria-label="<?php esc_attr_e( 'Back to top', 'garuda-lite' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V5"/><path d="M6 10.5 12 4l6 6.5"/></svg>
		<span><?php esc_html_e( 'Go Top', 'garuda-lite' ); ?></span>
	</button>
</nav>
<?php wp_footer(); ?>
</body>
</html>
