<?php
/** Garuda Lite — Schema.org JSON-LD ringan untuk SEO (Article, BreadcrumbList, WebSite). */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function garuda_lite_schema_output() {
	if ( is_admin() ) { return; }
	$graph = array();
	$site_url = home_url( '/' );
	$graph[] = array(
		'@type' => 'WebSite', '@id' => $site_url . '#website',
		'url' => $site_url, 'name' => get_bloginfo( 'name' ),
		'potentialAction' => array(
			'@type' => 'SearchAction',
			'target' => array( '@type' => 'EntryPoint', 'urlTemplate' => $site_url . '?s={search_term_string}' ),
			'query-input' => 'required name=search_term_string',
		),
	);
	if ( is_singular( 'post' ) ) {
		global $post;
		$img = get_the_post_thumbnail_url( $post, 'full' );
		$article = array(
			'@type' => 'Article', 'mainEntityOfPage' => get_permalink( $post ),
			'headline' => get_the_title( $post ),
			'datePublished' => get_the_date( 'c', $post ),
			'dateModified' => get_the_modified_date( 'c', $post ),
			'author' => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ) ),
			'publisher' => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => $site_url ),
		);
		if ( $img ) { $article['image'] = $img; }
		$graph[] = $article;
		$items = array( array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site_url ) );
		$cats = get_the_category( $post->ID );
		$pos = 2;
		if ( ! empty( $cats ) ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $pos++, 'name' => $cats[0]->name, 'item' => get_category_link( $cats[0] ) );
		}
		$items[] = array( '@type' => 'ListItem', 'position' => $pos, 'name' => get_the_title( $post ), 'item' => get_permalink( $post ) );
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	}
	if ( empty( $graph ) ) { return; }
	$data = array( '@context' => 'https://schema.org', '@graph' => $graph );
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'garuda_lite_schema_output', 5 );
