<?php
/**
 * Garuda Lite — widget khas tema (DESAIN39, 27 Nov 2026).
 *
 * Dua widget WordPress sungguhan untuk area Sidebar:
 *  - Garuda Lite Popular Posts: 4 pos populer yang sama dengan kartu
 *    sidebar dan band bawah (garuda_lite_popular_posts_query), pos 01
 *    bergambar featured besar, 02+ teks saja.
 *  - Garuda Lite Recent Posts: pos terbaru menurut tanggal (sticky
 *    diabaikan supaya urutan murni kronologis), baris teks gaya tema.
 * Keduanya memakai kelas CSS tema yang sudah ada (.widget,
 * .widget-title, .pop, .row) — tidak ada gaya visual baru.
 *
 * @package Garuda Lite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Widget "Garuda Lite Popular Posts". */
class Garuda_Lite_Popular_Posts_Widget extends WP_Widget {
	/** Daftarkan widget. */
	public function __construct() {
		parent::__construct(
			'garuda_lite_popular_posts',
			__( 'Garuda Lite Popular Posts', 'garuda-lite' ),
			array(
				'description'                 => __( 'Garuda Lite popular posts: post 01 with a large image, the rest text only.', 'garuda-lite' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/** Tampilkan widget di depan. */
	public function widget( $args, $instance ) {
		$title  = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Popular Posts', 'garuda-lite' );
		$number = isset( $instance['number'] ) ? max( 1, min( 8, (int) $instance['number'] ) ) : 4;
		echo wp_kses_post( $args['before_widget'] );
		if ( $title ) {
			echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $title ) ) . wp_kses_post( $args['after_title'] );
		}
		garuda_lite_popular_posts_list( $number );
		echo wp_kses_post( $args['after_widget'] );
	}

	/** Formulir pengaturan di wp-admin. */
	public function form( $instance ) {
		$title  = isset( $instance['title'] ) ? $instance['title'] : __( 'Popular Posts', 'garuda-lite' );
		$number = isset( $instance['number'] ) ? (int) $instance['number'] : 4;
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'garuda-lite' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts:', 'garuda-lite' ); ?></label>
			<input id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" min="1" max="8" step="1" value="<?php echo esc_attr( $number ); ?>" size="3">
		</p>
		<?php
	}

	/** Simpan pengaturan. */
	public function update( $new_instance, $old_instance ) {
		$instance           = array();
		$instance['title']  = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['number'] = isset( $new_instance['number'] ) ? max( 1, min( 8, (int) $new_instance['number'] ) ) : 4;
		return $instance;
	}
}

/** Widget "Garuda Lite Recent Posts". */
class Garuda_Lite_Recent_Posts_Widget extends WP_Widget {
	/** Daftarkan widget. */
	public function __construct() {
		parent::__construct(
			'garuda_lite_recent_posts',
			__( 'Garuda Lite Recent Posts', 'garuda-lite' ),
			array(
				'description'                 => __( 'Garuda Lite latest posts: text rows with title, author and date.', 'garuda-lite' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/** Tampilkan widget di depan. */
	public function widget( $args, $instance ) {
		$title     = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'garuda-lite' );
		$number    = isset( $instance['number'] ) ? max( 1, min( 10, (int) $instance['number'] ) ) : 5;
		$show_date = ! isset( $instance['show_date'] ) || ! empty( $instance['show_date'] );
		$q         = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => $number,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( ! $q->have_posts() ) {
			return;
		}
		echo wp_kses_post( $args['before_widget'] );
		if ( $title ) {
			echo wp_kses_post( $args['before_title'] ) . esc_html( apply_filters( 'widget_title', $title ) ) . wp_kses_post( $args['after_title'] );
		}
		while ( $q->have_posts() ) {
			$q->the_post();
			?>
			<a class="row" href="<?php the_permalink(); ?>">
				<span class="row-main">
					<span class="ttl"><?php the_title(); ?></span>
					<?php if ( $show_date ) { ?><span class="meta"><?php echo esc_html( get_the_author() ); ?> • <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span><?php } ?>
				</span>
			</a>
			<?php
		}
		wp_reset_postdata();
		echo wp_kses_post( $args['after_widget'] );
	}

	/** Formulir pengaturan di wp-admin. */
	public function form( $instance ) {
		$title     = isset( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'garuda-lite' );
		$number    = isset( $instance['number'] ) ? (int) $instance['number'] : 5;
		$show_date = ! isset( $instance['show_date'] ) || ! empty( $instance['show_date'] );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'garuda-lite' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts:', 'garuda-lite' ); ?></label>
			<input id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" min="1" max="10" step="1" value="<?php echo esc_attr( $number ); ?>" size="3">
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>" value="1">
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>"><?php esc_html_e( 'Show author and date', 'garuda-lite' ); ?></label>
		</p>
		<?php
	}

	/** Simpan pengaturan. */
	public function update( $new_instance, $old_instance ) {
		$instance              = array();
		$instance['title']     = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['number']    = isset( $new_instance['number'] ) ? max( 1, min( 10, (int) $new_instance['number'] ) ) : 5;
		$instance['show_date'] = ! empty( $new_instance['show_date'] ) ? 1 : 0;
		return $instance;
	}
}
