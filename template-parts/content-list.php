<?php /** Garuda Lite — kartu daftar artikel (arsip & pencarian). */ if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card list-card' ); ?>>
	<?php if ( has_post_thumbnail() ) { ?>
		<?php /* v1.0.16 (perintah pemilik 30 Nov ~01:47): thumbnail selebar kartu, 16:9 — ukuran hero 960×540, bukan mini 208×208. */ ?>
		<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'garuda-lite-hero', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></a>
	<?php } ?>
	<div>
		<?php $c = garuda_lite_first_category(); if ( $c ) { printf( '<p class="pin-cat">%s <a href="%s">%s</a></p>', esc_html__( 'in', 'garuda-lite' ), esc_url( get_category_link( $c ) ), esc_html( $c->name ) ); } ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="meta"><?php the_author(); ?> <span aria-hidden="true">•</span> <?php echo esc_html( get_the_date() ); ?></div>
		<p class="excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
