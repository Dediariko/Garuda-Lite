<?php /** Garuda Lite — header + drawer HP. */ if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#garuda-lite-main"><?php esc_html_e( 'Skip to content', 'garuda-lite' ); ?></a>

<div class="menu-overlay" id="garudaLiteOverlay"></div>
<aside class="drawer" id="garudaLiteDrawer" aria-hidden="true" aria-label="<?php esc_attr_e( 'Menu', 'garuda-lite' ); ?>">
	<div class="drawer-head">
		<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php } ?>
		<button type="button" class="icon-btn drawer-close" id="garudaLiteCloseMenu" aria-label="<?php esc_attr_e( 'Close menu', 'garuda-lite' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
		</button>
	</div>
	<div class="drawer-scroll">
	<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Main menu', 'garuda-lite' ); ?>">
		<?php garuda_lite_drawer_menu_html(); ?>
	</nav>
	<div class="drawer-sep" role="presentation"></div>
	<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Categories', 'garuda-lite' ); ?>">
		<ul>
		<?php foreach ( garuda_lite_featured_categories() as $t ) { ?>
			<li><a href="<?php echo esc_url( get_category_link( $t ) ); ?>"><?php echo garuda_lite_menu_icon_svg( garuda_lite_menu_default_icon_key( 'category', $t->name, '', $t->slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema. ?><?php echo esc_html( $t->name ); ?><span class="count"><?php echo esc_html( $t->count ); ?></span></a></li>
		<?php } ?>
		</ul>
	</nav>
	<?php /* DESAIN35-lipatan (27 Nov 2026, keputusan pemilik ~18:15,
	       screenshot bertanda): blok hak cipta + kredit tema PINDAH
	       dari akhir .drawer-scroll ke PALING BAWAH drawer, di dalam
	       .drawer-bottom di bawah baris legal — menyamai urutan footer
	       desktop (sosial → legal → hak cipta paling bawah).
	       Susunan drawer kini: nav utama → nav kategori → (ruang
	       kosong, .drawer-scroll flex:1) → .drawer-bottom: ikon
	       sosial → legal (Privacy/Terms, tetap 1×) → hak cipta +
	       kredit tema PALING BAWAH, dengan garis pemisah di atasnya
	       seperti footer desktop. */ ?>
	</div>
	<div class="drawer-bottom">
		<?php garuda_lite_social_links_html(); ?>
		<nav class="drawer-legal" aria-label="<?php esc_attr_e( 'Legal', 'garuda-lite' ); ?>">
			<?php garuda_lite_legal_links_html(); ?>
		</nav>
		<div class="drawer-foot">
			<?php garuda_lite_footer_copy_html(); ?>
			<?php garuda_lite_footer_credit_html(); ?>
		</div>
	</div>
</aside>

<?php
/* Penulis untuk ikon profil (header + rel kiri): penulis artikel yang
   sedang dibuka; di halaman lain, penulis posting terbaru. */
$garuda_lite_author_id = 0;
if ( is_singular( 'post' ) ) {
	$garuda_lite_author_id = (int) get_post_field( 'post_author', get_the_ID() );
} else {
	$garuda_lite_latest = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish', 'fields' => 'ids' ) );
	if ( $garuda_lite_latest ) { $garuda_lite_author_id = (int) get_post_field( 'post_author', $garuda_lite_latest[0] ); }
}
$garuda_lite_author_url = $garuda_lite_author_id ? get_author_posts_url( $garuda_lite_author_id ) : '';
?>
<nav class="side-rail" aria-label="<?php esc_attr_e( 'Desktop menu (left icon rail)', 'garuda-lite' ); ?>">
	<a class="side-rail-item<?php echo is_front_page() ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php esc_attr_e( 'Home', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Home', 'garuda-lite' ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 10.8 12 3.5l8.5 7.3"/><path d="M5.5 9.5V20a.8.8 0 0 0 .8.8h4.2V14h3v6.8h4.2a.8.8 0 0 0 .8-.8V9.5"/></svg>
	</a>
	<button type="button" class="side-rail-item" id="garudaLiteRailMenuBtn" title="<?php esc_attr_e( 'Menu', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Menu', 'garuda-lite' ); ?>" aria-expanded="false" aria-controls="garudaLiteDrawer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
	</button>
	<button type="button" class="side-rail-item" id="garudaLiteRailSearchBtn" title="<?php esc_attr_e( 'Search', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'garuda-lite' ); ?>" aria-expanded="false" aria-controls="garudaLiteSearchbar">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
	</button>
	<?php if ( $garuda_lite_author_url ) { ?>
	<a class="side-rail-item" href="<?php echo esc_url( $garuda_lite_author_url ); ?>" title="<?php esc_attr_e( 'Author profile', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Author profile', 'garuda-lite' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M5 20c.8-3.2 3.6-5 7-5s6.2 1.8 7 5"/></svg>
	</a>
	<?php } ?>
	<span class="side-rail-sep" role="presentation"></span>
	<?php
	foreach ( garuda_lite_featured_categories() as $garuda_lite_term ) {
		$garuda_lite_active = is_category( $garuda_lite_term->term_id ) || ( is_singular( 'post' ) && in_category( $garuda_lite_term->term_id ) );
		printf(
			'<a class="side-rail-item%s" href="%s" title="%s" aria-label="%s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg></a>',
			$garuda_lite_active ? ' is-active' : '',
			esc_url( get_category_link( $garuda_lite_term ) ),
			esc_attr( $garuda_lite_term->name ),
			esc_attr( $garuda_lite_term->name ),
			garuda_lite_rail_category_icon( $garuda_lite_term->slug ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema.
		);
	}
	?>
	<span class="side-rail-spacer" role="presentation"></span>
	<button type="button" class="side-rail-item" id="garudaLiteRailDarkToggle" title="<?php esc_attr_e( 'Dark', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Dark mode', 'garuda-lite' ); ?>" aria-pressed="false">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13.2A8.2 8.2 0 1 1 10.8 4 6.6 6.6 0 0 0 20 13.2z"/></svg>
	</button>
	<button type="button" class="side-rail-item" id="garudaLiteRailShareBtn" title="<?php esc_attr_e( 'Share', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Share', 'garuda-lite' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v11"/><path d="M8 5.5 12 2l4 3.5"/><path d="M5 11v8.2A1.8 1.8 0 0 0 6.8 21h10.4a1.8 1.8 0 0 0 1.8-1.8V11"/></svg>
	</button>
	<button type="button" class="side-rail-item" id="garudaLiteRailTopBtn" title="<?php esc_attr_e( 'Back to top', 'garuda-lite' ); ?>" aria-label="<?php esc_attr_e( 'Back to top', 'garuda-lite' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V5"/><path d="M6 10.5 12 4l6 6.5"/></svg>
	</button>
</nav>

<header class="site-header">
	<button type="button" class="icon-btn burger" id="garudaLiteMenuBtn" aria-label="<?php esc_attr_e( 'Menu', 'garuda-lite' ); ?>" aria-expanded="false" aria-controls="garudaLiteDrawer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
	</button>
	<div class="site-branding">
		<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php } ?>
	</div>
	<div class="head-search">
		<?php get_search_form(); ?>
	</div>
	<div class="head-actions">
		<button type="button" class="icon-btn head-search-toggle" id="garudaLiteSearchBtn" aria-label="<?php esc_attr_e( 'Search articles', 'garuda-lite' ); ?>" aria-expanded="false" aria-controls="garudaLiteSearchbar">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
		</button>
		<button type="button" class="icon-btn" id="garudaLiteDarkToggle" aria-label="<?php esc_attr_e( 'Dark mode', 'garuda-lite' ); ?>" aria-pressed="false">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13.2A8.2 8.2 0 1 1 10.8 4 6.6 6.6 0 0 0 20 13.2z"/></svg>
		</button>
		<?php if ( $garuda_lite_author_url ) { ?>
		<a class="icon-btn head-profile" href="<?php echo esc_url( $garuda_lite_author_url ); ?>" aria-label="<?php esc_attr_e( 'Author profile', 'garuda-lite' ); ?>" title="<?php esc_attr_e( 'Author profile', 'garuda-lite' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M5 20c.8-3.2 3.6-5 7-5s6.2 1.8 7 5"/></svg>
		</a>
		<?php } ?>
	</div>
</header>
<div class="searchbar" id="garudaLiteSearchbar">
	<?php get_search_form(); ?>
</div>
