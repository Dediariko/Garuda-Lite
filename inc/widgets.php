<?php
/**
 * Garuda Lite — widget khas tema (DESAIN39, 27 Nov 2026).
 *
 * Dua widget WordPress sungguhan untuk area Sidebar:
 *  - Garuda Lite Popular Posts: 4 pos populer yang sama dengan kartu
 *    sidebar dan band bawah (garuda_lite_popular_posts_query), pos 01
 *    bergambar featured besar, 02+ teks saja.
 *  - Garuda Lite Recent Posts: pos terbaru menurut tanggal (sticky
 *    diabaikan supaya urutan murni kronologis), tampil SAMA dengan
 *    Popular Posts: pos 01 bergambar featured besar, 02+ teks saja,
 *    nomor, tanggal + kategori, judul, cuplikan (v1.0.5).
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
		echo $args['before_widget'];
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title'];
		}
		garuda_lite_popular_posts_list( $number );
		echo $args['after_widget'];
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
				'description'                 => __( 'Garuda Lite latest posts: post 01 with a large image, the rest text only.', 'garuda-lite' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/** Tampilkan widget di depan (v1.0.5: tampil sama dengan Popular Posts). */
	public function widget( $args, $instance ) {
		$title  = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'garuda-lite' );
		$number = isset( $instance['number'] ) ? max( 1, min( 10, (int) $instance['number'] ) ) : 4;
		echo $args['before_widget'];
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title'];
		}
		garuda_lite_recent_posts_list( $number );
		echo $args['after_widget'];
	}

	/** Formulir pengaturan di wp-admin. */
	public function form( $instance ) {
		$title  = isset( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'garuda-lite' );
		$number = isset( $instance['number'] ) ? (int) $instance['number'] : 4;
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'garuda-lite' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts:', 'garuda-lite' ); ?></label>
			<input id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" min="1" max="10" step="1" value="<?php echo esc_attr( $number ); ?>" size="3">
		</p>
		<?php
	}

	/** Simpan pengaturan. */
	public function update( $new_instance, $old_instance ) {
		$instance           = array();
		$instance['title']  = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['number'] = isset( $new_instance['number'] ) ? max( 1, min( 10, (int) $new_instance['number'] ) ) : 4;
		return $instance;
	}
}
