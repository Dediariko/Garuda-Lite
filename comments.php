<?php /** Garuda Lite — komentar. */ if ( ! defined( 'ABSPATH' ) ) { exit; } if ( post_password_required() ) { return; } ?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) { ?>
		<h2 class="comments-title"><?php printf( esc_html( _nx( '%1$s Comment', '%1$s Comments', get_comments_number(), 'comments title', 'garuda-lite' ) ), esc_html( number_format_i18n( get_comments_number() ) ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 32 ) ); ?></ol>
		<?php the_comments_pagination( array( 'prev_text' => __( '← Previous', 'garuda-lite' ), 'next_text' => __( 'Next →', 'garuda-lite' ) ) ); ?>
	<?php } ?>
	<?php if ( ! comments_open() && get_comments_number() ) { printf( '<p class="no-comments">%s</p>', esc_html__( 'Comments are closed.', 'garuda-lite' ) ); } ?>
	<?php
	/* Formulir komentar (pekerja C, 28 Nov 2026): label + placeholder
	   Indonesia mengikuti string yang sudah ada di berkas ini
	   ("Komentar ditutup."). Atribut required mengikuti opsi inti
	   require_name_email seperti bawaan comment_form() — bukan hardcode. */
	$gl_req      = get_option( 'require_name_email' );
	$gl_commenter = wp_get_current_commenter();
	$gl_consent  = empty( $gl_commenter['comment_author_email'] ) ? '' : ' checked="checked"';
	$gl_aria_req = $gl_req ? " aria-required='true' required" : '';
	comment_form( array(
		'title_reply'       => __( 'Leave a comment', 'garuda-lite' ),
		'title_reply_to'    => __( 'Reply to %s', 'garuda-lite' ),
		'cancel_reply_link' => __( 'Cancel reply', 'garuda-lite' ),
		'label_submit'      => __( 'Post Comment', 'garuda-lite' ),
		'comment_field'     => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Comment', 'garuda-lite' ) . '</label><textarea id="comment" name="comment" cols="45" rows="5" maxlength="65525" placeholder="' . esc_attr__( 'Write your comment…', 'garuda-lite' ) . '"' . $gl_aria_req . '></textarea></p>',
		'fields'            => array(
			'author' => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Name', 'garuda-lite' ) . '</label><input id="author" name="author" type="text" value="' . esc_attr( $gl_commenter['comment_author'] ) . '" size="30" maxlength="245" autocomplete="name" placeholder="' . esc_attr__( 'Your name', 'garuda-lite' ) . '"' . $gl_aria_req . ' /></p>',
			'email'  => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Email', 'garuda-lite' ) . '</label><input id="email" name="email" type="email" value="' . esc_attr( $gl_commenter['comment_author_email'] ) . '" size="30" maxlength="100" autocomplete="email" placeholder="' . esc_attr__( 'Your email address', 'garuda-lite' ) . '"' . $gl_aria_req . ' /></p>',
			'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $gl_consent . ' /> <label for="wp-comment-cookies-consent">' . esc_html__( 'Save my name, email, and website in this browser for the next time I comment.', 'garuda-lite' ) . '</label></p>',
			'url'    => '<p class="comment-form-url"><label for="url">' . esc_html__( 'Website', 'garuda-lite' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $gl_commenter['comment_author_url'] ) . '" size="30" maxlength="200" autocomplete="url" placeholder="' . esc_attr__( 'https://example.com (optional)', 'garuda-lite' ) . '" /></p>',
		),
	) );
	?>
</div>
