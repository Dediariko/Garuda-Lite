<?php
/**
 * Title: Garuda Lite — Pillar + Category Rows
 * Slug: garuda-lite/pillar-and-rows
 * Categories: garuda-lite, query
 * Description: Homepage: pillar Query Loop (featured post) then article rows without thumbnails. In front-page PHP this layout renders automatically; this pattern is for use in the block editor / Site Editor.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<!-- wp:heading --><h2 class="wp-block-heading"><?php echo esc_html__( 'Pillar Article', 'garuda-lite' ); ?></h2><!-- /wp:heading -->
<!-- wp:query {"queryId":1,"query":{"perPage":4,"postType":"post","order":"desc","orderBy":"date","sticky":"only"}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
		<!-- wp:post-featured-image {"isLink":true} /-->
		<!-- wp:post-terms {"term":"category"} /-->
		<!-- wp:post-title {"isLink":true,"level":3} /-->
		<!-- wp:post-excerpt /-->
		<!-- wp:post-author {"showAvatar":false,"showBio":false} /-->
		<!-- wp:post-date /-->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<!-- wp:heading --><h2 class="wp-block-heading"><?php echo esc_html__( 'Latest posts', 'garuda-lite' ); ?></h2><!-- /wp:heading -->
<!-- wp:query {"queryId":2,"query":{"perPage":4,"postType":"post","order":"desc","orderBy":"date"}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:post-title {"isLink":true,"level":3} /-->
		<!-- wp:post-date /-->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
