<?php
/** Garuda Lite — Customizer: tautan sosial, teks footer, font lokal, kategori unggulan, kredit tema. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Sanitasi daftar slug kategori: dipisah koma, tiap slug dibersihkan,
 *  dideduplikasi (urutan dipertahankan), dan hanya slug kategori yang
 *  benar-benar ada yang disimpan — slug tak dikenal diabaikan. */
function garuda_lite_sanitize_category_slugs( $value ) {
	$slugs = array_filter( array_map( 'trim', explode( ',', (string) $value ) ) );
	$clean = array();
	foreach ( $slugs as $slug ) {
		$slug = sanitize_title( $slug );
		if ( '' === $slug || in_array( $slug, $clean, true ) ) { continue; }
		if ( function_exists( 'get_category_by_slug' ) && ! get_category_by_slug( $slug ) ) { continue; }
		$clean[] = $slug;
	}
	return implode( ',', $clean );
}

/** ================================================================
 * Menu Sederhana (27 Nov 2026, keputusan pemilik ~21:27):
 * setting terstruktur JSON `garuda_lite_simple_menu` — daftar butir
 * {type: page|category|link, id|url, label, parent, icon} — yang
 * dirender drawer bila terisi. Bila kosong, drawer memakai wp_nav_menu
 * 'primary' persis seperti sebelumnya (lihat
 * garuda_lite_drawer_menu_html() di functions.php). Menu Footer dan
 * Legal TIDAK disentuh. Kedalaman maksimal 2 tingkat: butir yang
 * parent-nya sudah punya parent kehilangan parent-nya (jadi induk).
 * Field 'icon' (28 Nov 2026, pekerja E): kunci dari daftar
 * garuda_lite_menu_icons() di functions.php, 'none' = tanpa ikon,
 * ''/tidak ada = ikon otomatis dari jenis + judul butir; nilai di
 * luar daftar dibuang parser (jatuh ke otomatis).
 * ================================================================ */

/** Kunci unik satu butir menu: 'page:12', 'category:5', atau 'link:<url>'. */
function garuda_lite_menu_item_key( $item ) {
	if ( ! is_array( $item ) || empty( $item['type'] ) ) { return ''; }
	if ( 'link' === $item['type'] ) {
		return 'link:' . ( isset( $item['url'] ) ? (string) $item['url'] : '' );
	}
	return $item['type'] . ':' . (int) ( isset( $item['id'] ) ? $item['id'] : 0 );
}

/** Normalisasi + validasi daftar butir menu dari nilai mentah (JSON
 *  atau array). Butir yang targetnya tidak ada dibuang; label halaman/
 *  kategori selalu diambil dari judul/nama saat ini (label tersimpan
 *  untuk keduanya diabaikan); label tautan wajib ada; URL tautan wajib
 *  http(s) atau berawalan '/'. Parent harus menunjuk butir lain yang
 *  dirinya sendiri induk (parent kosong) — kalau tidak, parent dibuang. */
function garuda_lite_parse_simple_menu( $raw ) {
	if ( is_string( $raw ) ) {
		if ( '' === trim( $raw ) ) { return array(); }
		$decoded = json_decode( $raw, true );
		if ( ! is_array( $decoded ) ) { return array(); }
		$raw = $decoded;
	}
	if ( ! is_array( $raw ) ) { return array(); }
	$items = array();
	$keys  = array();
	$known_icons = array_keys( garuda_lite_menu_icons() );
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) || empty( $row['type'] ) ) { continue; }
		if ( count( $items ) >= 30 ) { break; }
		if ( 'page' === $row['type'] ) {
			$id   = (int) ( isset( $row['id'] ) ? $row['id'] : 0 );
			$post = $id ? get_post( $id ) : null;
			if ( ! $post || 'page' !== $post->post_type || 'publish' !== $post->post_status ) { continue; }
			$item = array( 'type' => 'page', 'id' => $id, 'label' => get_the_title( $post ), 'parent' => '' );
		} elseif ( 'category' === $row['type'] ) {
			$id   = (int) ( isset( $row['id'] ) ? $row['id'] : 0 );
			$term = $id ? get_term( $id, 'category' ) : null;
			if ( ! $term || is_wp_error( $term ) ) { continue; }
			$item = array( 'type' => 'category', 'id' => $id, 'label' => $term->name, 'parent' => '' );
		} elseif ( 'link' === $row['type'] ) {
			$url   = isset( $row['url'] ) ? esc_url_raw( trim( (string) $row['url'] ) ) : '';
			$label = isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : '';
			if ( '' === $url || '' === $label ) { continue; }
			if ( 0 !== strpos( $url, 'http://' ) && 0 !== strpos( $url, 'https://' ) && 0 !== strpos( $url, '/' ) ) { continue; }
			$item = array( 'type' => 'link', 'url' => $url, 'label' => $label, 'parent' => '' );
		} else {
			continue;
		}
		// Ikon per butir: hanya kunci yang dikenal, 'none', atau ''
		// (otomatis) yang disimpan — nilai lain dibuang (otomatis).
		$icon = isset( $row['icon'] ) ? sanitize_key( (string) $row['icon'] ) : '';
		if ( '' !== $icon && 'none' !== $icon && ! in_array( $icon, $known_icons, true ) ) { $icon = ''; }
		$item['icon'] = $icon;
		$key = garuda_lite_menu_item_key( $item );
		if ( '' === $key || isset( $keys[ $key ] ) ) { continue; }
		$keys[ $key ] = true;
		// Parent mentah disimpan dulu; divalidasi pada putaran kedua.
		$item['_parent_raw'] = isset( $row['parent'] ) ? (string) $row['parent'] : '';
		$items[] = $item;
	}
	// Putaran kedua: parent sah hanya bila menunjuk butir lain yang
	// dirinya induk (parent mentahnya kosong) — kedalaman maks 2.
	$top = array();
	foreach ( $items as $item ) {
		if ( '' === $item['_parent_raw'] ) { $top[ garuda_lite_menu_item_key( $item ) ] = true; }
	}
	foreach ( $items as $i => $item ) {
		$parent = $item['_parent_raw'];
		if ( '' !== $parent && $parent !== garuda_lite_menu_item_key( $item ) && isset( $top[ $parent ] ) ) {
			$items[ $i ]['parent'] = $parent;
		}
		unset( $items[ $i ]['_parent_raw'] );
	}
	return array_values( $items );
}

/** Sanitasi setting menu sederhana: hasil parse di-encode ulang ke JSON. */
function garuda_lite_sanitize_simple_menu( $value ) {
	$items = garuda_lite_parse_simple_menu( $value );
	if ( empty( $items ) ) { return ''; }
	return wp_json_encode( $items );
}

if ( class_exists( 'WP_Customize_Control' ) ) {
	/**
	 * Kontrol Customizer multi-centang untuk kategori unggulan.
	 *
	 * WordPress tidak punya kontrol multi-centang bawaan, jadi kontrol ini
	 * merender satu kotak centang per kategori (nama + jumlah posting)
	 * dan menyinkronkan pilihan ke satu input tersembunyi yang terikat
	 * ke setting — nilai tersimpan TETAP string slug dipisah koma
	 * (mis. 'guide,statistics,news'), sama seperti sebelumnya, sehingga
	 * nilai live lama langsung terbaca sebagai centang tercentang tanpa
	 * migrasi. Urutan daftar = urutan tampil di beranda: kategori yang
	 * sudah terpilih tampil dulu sesuai urutan tersimpan, sisanya
	 * alfabetis; centang baru masuk di akhir urutan.
	 */
	class Garuda_Lite_Featured_Categories_Control extends WP_Customize_Control {
		public $type = 'garuda_lite_featured_categories';

		public function render_content() {
			$cats = get_categories( array( 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC' ) );
			$selected = array_filter( array_map( 'trim', explode( ',', (string) $this->value() ) ) );
			$by_slug = array();
			foreach ( $cats as $cat ) { $by_slug[ $cat->slug ] = $cat; }
			// Terpilih dulu (sesuai urutan tersimpan), lalu sisanya alfabetis.
			$ordered = array();
			foreach ( $selected as $slug ) {
				if ( isset( $by_slug[ $slug ] ) ) { $ordered[] = $by_slug[ $slug ]; unset( $by_slug[ $slug ] ); }
			}
			foreach ( $cats as $cat ) {
				if ( isset( $by_slug[ $cat->slug ] ) ) { $ordered[] = $cat; }
			}
			$checked_count = 0;
			foreach ( $ordered as $cat ) {
				if ( in_array( $cat->slug, $selected, true ) ) { $checked_count++; }
			}
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( '' !== $this->description ) { ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php } ?>
			<div class="garuda-lite-cat-checks-wrap" data-summary-template="<?php echo esc_attr__( '%1$d of %2$d categories selected', 'garuda-lite' ); ?>">
				<?php if ( empty( $ordered ) ) { ?>
					<p class="garuda-lite-cat-checks-none"><?php esc_html_e( 'No categories on this site yet.', 'garuda-lite' ); ?></p>
				<?php } else { ?>
					<ul class="garuda-lite-cat-checks">
						<?php foreach ( $ordered as $cat ) {
							$is_checked = in_array( $cat->slug, $selected, true );
							$is_empty = (int) $cat->count < 1;
							?>
							<li class="garuda-lite-cat-check<?php echo $is_checked ? ' is-checked' : ''; ?><?php echo $is_empty ? ' is-empty' : ''; ?>">
								<label>
									<input type="checkbox" class="garuda-lite-cat-check-input" value="<?php echo esc_attr( $cat->slug ); ?>"<?php checked( $is_checked ); ?>>
									<span class="garuda-lite-cat-name"><?php echo esc_html( $cat->name ); ?></span>
									<span class="garuda-lite-cat-count">(<?php echo (int) $cat->count; ?>)</span>
									<?php if ( $is_empty ) { ?>
										<span class="garuda-lite-cat-empty"><?php esc_html_e( 'empty', 'garuda-lite' ); ?></span>
									<?php } ?>
								</label>
							</li>
						<?php } ?>
					</ul>
					<p class="garuda-lite-cat-checks-summary"><?php printf( esc_html__( '%1$d of %2$d categories selected', 'garuda-lite' ), $checked_count, count( $ordered ) ); ?></p>
				<?php } ?>
				<input type="hidden" class="garuda-lite-cat-checks-value" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>">
			</div>
			<?php
		}
	}
}

if ( class_exists( 'WP_Customize_Control' ) ) {
	/**
	 * Kontrol Customizer Menu Sederhana.
	 *
	 * Pengguna mencentang halaman + kategori yang masuk menu, menambah
	 * tautan kustom (label + URL), lalu di "Susunan menu" menentukan
	 * induk tiap butir (pilihan "Menu utama" = tingkat atas, atau salah
	 * satu butir induk lain = sub-menu). Nilai tersimpan SATU JSON
	 * di setting `garuda_lite_simple_menu` (lihat
	 * garuda_lite_sanitize_simple_menu): urutan array = urutan tampil,
	 * butir baru masuk di akhir. Daftar centang dirender dari
	 * halaman/kategori yang ADA saat panel dibuka; kategori baru yang
	 * dibuat lewat tombol "Buat kategori" ditambahkan ke daftar oleh JS
	 * tanpa memuat ulang panel (AJAX garuda_lite_create_category).
	 * Ikon per butir (28 Nov 2026): di tiap baris "Susunan menu" ada
	 * dropdown ikon + pratinjau kecil — "Otomatis" memakai ikon dari
	 * jenis + judul butir, "Tanpa ikon" menyembunyikan ikon butir itu.
	 */
	class Garuda_Lite_Simple_Menu_Control extends WP_Customize_Control {
		public $type = 'garuda_lite_simple_menu';

		public function render_content() {
			$items    = garuda_lite_parse_simple_menu( $this->value() );
			$selected = array();
			foreach ( $items as $item ) { $selected[ garuda_lite_menu_item_key( $item ) ] = $item; }
			$subs_count = 0;
			foreach ( $items as $item ) { if ( ! empty( $item['parent'] ) ) { $subs_count++; } }
			$summary_text = empty( $items )
				? __( 'Empty menu — the drawer uses the WordPress Main Menu.', 'garuda-lite' )
				: sprintf( __( '%1$d menu items', 'garuda-lite' ), count( $items ) )
					. ( $subs_count ? sprintf( __( ', %1$d sub-menus', 'garuda-lite' ), $subs_count ) : '' ) . '.';
			$pages = get_pages( array( 'sort_column' => 'menu_order,post_title', 'post_status' => 'publish' ) );
			$cats  = get_categories( array( 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC' ) );
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( '' !== $this->description ) { ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php } ?>
			<div class="garuda-lite-menu-wrap" data-summary-empty="<?php echo esc_attr__( 'Empty menu — the drawer uses the WordPress Main Menu.', 'garuda-lite' ); ?>" data-summary-template="<?php echo esc_attr__( '%1$d menu items', 'garuda-lite' ); ?>" data-summary-subs="<?php echo esc_attr__( ', %1$d sub-menus', 'garuda-lite' ); ?>">
				<h4 class="garuda-lite-menu-subhead"><?php esc_html_e( 'Pages', 'garuda-lite' ); ?></h4>
				<?php if ( empty( $pages ) ) { ?>
					<p class="garuda-lite-menu-none"><?php esc_html_e( 'No pages published yet.', 'garuda-lite' ); ?></p>
				<?php } else { ?>
					<ul class="garuda-lite-menu-checks">
						<?php foreach ( $pages as $page ) {
							$key = 'page:' . (int) $page->ID;
							?>
							<li class="garuda-lite-menu-check<?php echo isset( $selected[ $key ] ) ? ' is-checked' : ''; ?>">
								<label>
									<input type="checkbox" class="garuda-lite-menu-check-input" data-key="<?php echo esc_attr( $key ); ?>" data-type="page" data-id="<?php echo (int) $page->ID; ?>" data-label="<?php echo esc_attr( get_the_title( $page ) ); ?>"<?php checked( isset( $selected[ $key ] ) ); ?>>
									<span class="garuda-lite-menu-name"><?php echo esc_html( get_the_title( $page ) ); ?></span>
								</label>
							</li>
						<?php } ?>
					</ul>
				<?php } ?>
				<h4 class="garuda-lite-menu-subhead"><?php esc_html_e( 'Categories', 'garuda-lite' ); ?></h4>
				<?php if ( empty( $cats ) ) { ?>
					<p class="garuda-lite-menu-none"><?php esc_html_e( 'No categories on this site yet.', 'garuda-lite' ); ?></p>
				<?php } else { ?>
					<ul class="garuda-lite-menu-checks garuda-lite-menu-cats">
						<?php foreach ( $cats as $cat ) {
							$key      = 'category:' . (int) $cat->term_id;
							$is_empty = (int) $cat->count < 1;
							?>
							<li class="garuda-lite-menu-check<?php echo isset( $selected[ $key ] ) ? ' is-checked' : ''; ?><?php echo $is_empty ? ' is-empty' : ''; ?>">
								<label>
									<input type="checkbox" class="garuda-lite-menu-check-input" data-key="<?php echo esc_attr( $key ); ?>" data-type="category" data-id="<?php echo (int) $cat->term_id; ?>" data-label="<?php echo esc_attr( $cat->name ); ?>"<?php checked( isset( $selected[ $key ] ) ); ?>>
									<span class="garuda-lite-menu-name"><?php echo esc_html( $cat->name ); ?></span>
									<span class="garuda-lite-menu-count">(<?php echo (int) $cat->count; ?>)</span>
									<?php if ( $is_empty ) { ?>
										<span class="garuda-lite-menu-empty"><?php esc_html_e( 'empty', 'garuda-lite' ); ?></span>
									<?php } ?>
								</label>
							</li>
						<?php } ?>
					</ul>
				<?php } ?>
				<h4 class="garuda-lite-menu-subhead"><?php esc_html_e( 'Custom links', 'garuda-lite' ); ?></h4>
				<label class="garuda-lite-menu-field-label"><?php esc_html_e( 'Label', 'garuda-lite' ); ?>
					<input type="text" class="garuda-lite-menu-link-label" placeholder="<?php esc_attr_e( 'e.g. Complete Guide', 'garuda-lite' ); ?>">
				</label>
				<label class="garuda-lite-menu-field-label"><?php esc_html_e( 'URL', 'garuda-lite' ); ?>
					<input type="text" class="garuda-lite-menu-link-url" placeholder="https://…">
				</label>
				<button type="button" class="button garuda-lite-menu-add-link"><?php esc_html_e( 'Add link', 'garuda-lite' ); ?></button>
				<p class="garuda-lite-menu-link-msg" aria-live="polite"></p>
				<h4 class="garuda-lite-menu-subhead"><?php esc_html_e( 'Create a child category', 'garuda-lite' ); ?></h4>
				<p class="garuda-lite-menu-hint"><?php esc_html_e( 'The new category is created on this site right away and appears in the checkbox list above — then it can be made a sub-menu under "Menu order".', 'garuda-lite' ); ?></p>
				<label class="garuda-lite-menu-field-label"><?php esc_html_e( 'New category name', 'garuda-lite' ); ?>
					<input type="text" class="garuda-lite-menu-newcat-name" placeholder="<?php esc_attr_e( 'e.g. Beginner Guide', 'garuda-lite' ); ?>">
				</label>
				<label class="garuda-lite-menu-field-label"><?php esc_html_e( 'Parent (category)', 'garuda-lite' ); ?>
					<select class="garuda-lite-menu-newcat-parent">
						<option value="0"><?php esc_html_e( '— No parent (top-level category) —', 'garuda-lite' ); ?></option>
						<?php foreach ( $cats as $cat ) { ?>
							<option value="<?php echo (int) $cat->term_id; ?>"><?php echo esc_html( $cat->name ); ?></option>
						<?php } ?>
					</select>
				</label>
				<button type="button" class="button garuda-lite-menu-create-cat"><?php esc_html_e( 'Create category', 'garuda-lite' ); ?></button>
				<p class="garuda-lite-menu-newcat-msg" aria-live="polite"></p>
				<h4 class="garuda-lite-menu-subhead"><?php esc_html_e( 'Menu order', 'garuda-lite' ); ?></h4>
				<p class="garuda-lite-menu-hint"><?php esc_html_e( 'Top-to-bottom order is the display order in the drawer. Choose a parent to make an item a sub-menu (maximum one level).', 'garuda-lite' ); ?></p>
				<ul class="garuda-lite-menu-order">
					<?php foreach ( $items as $item ) {
						$key = garuda_lite_menu_item_key( $item );
						?>
						<li class="garuda-lite-menu-order-row" data-key="<?php echo esc_attr( $key ); ?>">
							<span class="garuda-lite-menu-order-label"><?php echo esc_html( $item['label'] ); ?></span>
							<select class="garuda-lite-menu-parent" aria-label="<?php echo esc_attr( sprintf( __( 'Parent for %s', 'garuda-lite' ), $item['label'] ) ); ?>">
								<option value=""><?php esc_html_e( 'Main menu', 'garuda-lite' ); ?></option>
								<?php foreach ( $items as $parent ) {
									$parent_key = garuda_lite_menu_item_key( $parent );
									if ( $parent_key === $key || '' !== $parent['parent'] ) { continue; }
									?>
									<option value="<?php echo esc_attr( $parent_key ); ?>"<?php selected( $item['parent'], $parent_key ); ?>><?php echo esc_html( $parent['label'] ); ?></option>
								<?php } ?>
							</select>
							<button type="button" class="garuda-lite-menu-remove" aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from the menu', 'garuda-lite' ), $item['label'] ) ); ?>">×</button>
							<span class="garuda-lite-menu-icon-row">
								<span class="garuda-lite-menu-icon-preview"><?php echo garuda_lite_menu_item_icon_svg( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema. ?></span>
								<label class="garuda-lite-menu-icon-label"><?php esc_html_e( 'Icon:', 'garuda-lite' ); ?>
									<select class="garuda-lite-menu-icon" aria-label="<?php echo esc_attr( sprintf( __( 'Icon for %s', 'garuda-lite' ), $item['label'] ) ); ?>">
										<option value=""><?php esc_html_e( 'Automatic', 'garuda-lite' ); ?></option>
										<option value="none"<?php selected( $item['icon'], 'none' ); ?>><?php esc_html_e( 'No icon', 'garuda-lite' ); ?></option>
										<?php foreach ( garuda_lite_menu_icons() as $icon_key => $icon_def ) { ?>
											<option value="<?php echo esc_attr( $icon_key ); ?>"<?php selected( $item['icon'], $icon_key ); ?>><?php echo esc_html( $icon_def['label'] ); ?></option>
										<?php } ?>
									</select>
								</label>
							</span>
						</li>
					<?php } ?>
				</ul>
				<p class="garuda-lite-menu-summary"><?php echo esc_html( $summary_text ); ?></p>
				<input type="hidden" class="garuda-lite-menu-value" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>">
			</div>
			<?php
		}
	}
}

/** AJAX Customizer: buat kategori baru (benar-benar di DB, bukan teks).
 *  Hanya untuk pengguna yang boleh mengelola kategori; nonce
 *  'garuda-lite-menu'. Dipakai tombol "Buat kategori" di kontrol menu. */
function garuda_lite_ajax_create_category() {
	check_ajax_referer( 'garuda-lite-menu', 'nonce' );
	if ( ! current_user_can( 'manage_categories' ) ) {
		wp_send_json_error( array( 'message' => __( 'You do not have permission to manage categories.', 'garuda-lite' ) ), 403 );
	}
	$name   = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$parent = isset( $_POST['parent'] ) ? (int) $_POST['parent'] : 0;
	if ( '' === $name ) {
		wp_send_json_error( array( 'message' => __( 'Enter the category name first.', 'garuda-lite' ) ) );
	}
	if ( $parent > 0 ) {
		$parent_term = get_term( $parent, 'category' );
		if ( ! $parent_term || is_wp_error( $parent_term ) ) { $parent = 0; }
	}
	$result = wp_insert_term( $name, 'category', array( 'parent' => $parent ) );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => $result->get_error_message() ) );
	}
	$term = get_term( (int) $result['term_id'], 'category' );
	wp_send_json_success( array(
		'id'     => (int) $term->term_id,
		'slug'   => $term->slug,
		'name'   => $term->name,
		'parent' => (int) $term->parent,
		'count'  => (int) $term->count,
		'url'    => get_category_link( $term ),
	) );
}
add_action( 'wp_ajax_garuda_lite_create_category', 'garuda_lite_ajax_create_category' );

/** CSS + JS panel Customizer untuk kontrol centang kategori (hanya di
 *  panel Customizer, bukan di front-end). */
function garuda_lite_customize_controls_assets() {
	$css = get_template_directory() . '/assets/css/customizer-controls.css';
	$js  = get_template_directory() . '/assets/js/customizer-controls.js';
	wp_enqueue_style( 'garuda-lite-customizer-controls', get_template_directory_uri() . '/assets/css/customizer-controls.css', array( 'customize-controls' ), file_exists( $css ) ? filemtime( $css ) : GARUDA_LITE_VERSION );
	wp_enqueue_script( 'garuda-lite-customizer-controls', get_template_directory_uri() . '/assets/js/customizer-controls.js', array( 'customize-controls' ), file_exists( $js ) ? filemtime( $js ) : GARUDA_LITE_VERSION, true );
	/* Menu Sederhana: nonce + URL AJAX untuk tombol "Buat kategori",
	 * + daftar ikon untuk dropdown ikon per butir (JS membangun baris
	 * "Susunan menu" beserta pratinjaunya dari data ini). */
	$menu_icons = array();
	foreach ( garuda_lite_menu_icons() as $icon_key => $icon_def ) {
		$menu_icons[ $icon_key ] = array(
			'label' => $icon_def['label'],
			'svg'   => garuda_lite_menu_icon_svg( $icon_key ),
		);
	}
	wp_localize_script( 'garuda-lite-customizer-controls', 'garudaLiteMenuData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'garuda-lite-menu' ),
		'icons'   => $menu_icons,
		'iconAutoLabel' => __( 'Automatic', 'garuda-lite' ),
		'iconNoneLabel' => __( 'No icon', 'garuda-lite' ),
		'iconLabel'     => __( 'Icon:', 'garuda-lite' ),
	) );
}
add_action( 'customize_controls_enqueue_scripts', 'garuda_lite_customize_controls_assets' );

function garuda_lite_customize_register( $wp_customize ) {
	/* v1.0.14: Logo mode gelap (perintah pemilik 30 Nov ~01:00).
	 * Logo terang (mode terang) memakai pengaturan bawaan WordPress
	 * Site Identity > Logo; logo gelap memakai pengaturan ini.
	 * Bila kosong, tema memakai aset bawaan
	 * assets/img/logo-pezmp3-light.webp (lihat filter
	 * garuda_lite_dark_logo_html() di functions.php). */
	if ( class_exists( 'WP_Customize_Media_Control' ) ) {
		$wp_customize->add_setting( 'garuda_lite_dark_logo', array(
			'default' => 0, 'sanitize_callback' => 'absint', 'transport' => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'garuda_lite_dark_logo', array(
			'label' => __( 'Dark mode logo', 'garuda-lite' ),
			'section' => 'title_tagline', 'mime_type' => 'image',
			'description' => __( 'Shown instead of the site logo in dark mode. Empty = the bundled light Pezmp3 logo.', 'garuda-lite' ),
		) ) );
	}
	$wp_customize->add_section( 'garuda_lite_options', array(
		'title'    => __( 'Garuda Lite — Social & Footer', 'garuda-lite' ),
		'priority' => 30,
	) );
	$socials = array(
		'facebook'  => 'Facebook URL',
		'instagram' => 'Instagram URL',
		'x'         => 'X (Twitter) URL',
		'youtube'   => 'YouTube URL',
		'telegram'  => 'Telegram URL',
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( 'garuda_lite_social_' . $key, array(
			'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh',
		) );
		$wp_customize->add_control( 'garuda_lite_social_' . $key, array(
			'label' => $label, 'section' => 'garuda_lite_options', 'type' => 'url',
			'description' => __( 'Only profiles with a URL show an icon in the drawer & footer.', 'garuda-lite' ),
		) );
	}
	$wp_customize->add_setting( 'garuda_lite_footer_text', array(
		'default' => '', 'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'garuda_lite_footer_text', array(
		'label' => __( 'Footer text (empty = site name + description)', 'garuda-lite' ),
		'section' => 'garuda_lite_options', 'type' => 'text',
	) );
	$wp_customize->add_setting( 'garuda_lite_about_text', array(
		'default' => '', 'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'garuda_lite_about_text', array(
		'label' => __( '"About" text in the homepage sidebar (empty = site description)', 'garuda-lite' ),
		'section' => 'garuda_lite_options', 'type' => 'textarea',
	) );
	$wp_customize->add_setting( 'garuda_lite_local_fonts', array(
		'default' => true, 'sanitize_callback' => 'wp_validate_boolean',
	) );
	$wp_customize->add_control( 'garuda_lite_local_fonts', array(
		'label' => __( 'Use the theme’s local Plus Jakarta Sans (self-hosted, no Google Fonts; turn off for the fastest system font)', 'garuda-lite' ),
		'section' => 'garuda_lite_options', 'type' => 'checkbox',
		'description' => __( 'This setting replaces the old misleading name; the old value is still read if the new setting has never been saved.', 'garuda-lite' ),
	) );
	$wp_customize->add_setting( 'garuda_lite_featured_categories', array(
		'default' => 'guide,statistics,news', 'sanitize_callback' => 'garuda_lite_sanitize_category_slugs',
	) );
	if ( class_exists( 'Garuda_Lite_Featured_Categories_Control' ) ) {
		$wp_customize->add_control( new Garuda_Lite_Featured_Categories_Control( $wp_customize, 'garuda_lite_featured_categories', array(
			'label' => __( 'Featured categories', 'garuda-lite' ),
			'section' => 'garuda_lite_options',
			'description' => __( 'Check the categories shown as rows on the homepage, drawer, icon rail, and sidebar — top-to-bottom order is the display order. Empty categories (0 posts) show no row until they have posts. Uncheck all to hide all category rows. Changes apply after Publish.', 'garuda-lite' ),
		) ) );
	} else {
		// Cadangan bila kelas kontrol tak termuat: kolom teks lama, nilai sama.
		$wp_customize->add_control( 'garuda_lite_featured_categories', array(
			'label' => __( 'Featured categories (slugs, comma-separated)', 'garuda-lite' ),
			'section' => 'garuda_lite_options', 'type' => 'text',
			'description' => __( 'Homepage, drawer, icon rail, and sidebar rows show these categories in order. Empty it to hide all category rows.', 'garuda-lite' ),
		) );
	}
	$wp_customize->add_setting( 'garuda_lite_show_credit', array(
		'default' => true, 'sanitize_callback' => 'wp_validate_boolean',
	) );
	$wp_customize->add_control( 'garuda_lite_show_credit', array(
		'label' => __( 'Show the theme credit in the footer ("Theme by Garuda Website")', 'garuda-lite' ),
		'section' => 'garuda_lite_options', 'type' => 'checkbox',
		'description' => __( 'The credit can also be removed via the garuda_lite_show_footer_credit filter.', 'garuda-lite' ),
	) );

	/* Menu Sederhana — SECTION SENDIRI (bukan di "Social & Footer"):
	 * isinya satu kontrol besar (centang halaman + kategori, tautan
	 * kustom, buat kategori anak, susunan + induk). Section sendiri
	 * dipilih supaya kontrol yang panjang ini tidak mendorong kontrol
	 * Social & Footer dan supaya pemilik langsung menemukannya dengan
	 * nama "Menu". */
	$wp_customize->add_section( 'garuda_lite_menu', array(
		'title'    => __( 'Garuda Lite — Simple Menu', 'garuda-lite' ),
		'priority' => 31,
	) );
	$wp_customize->add_setting( 'garuda_lite_simple_menu', array(
		'default' => '', 'sanitize_callback' => 'garuda_lite_sanitize_simple_menu', 'transport' => 'refresh',
	) );
	if ( class_exists( 'Garuda_Lite_Simple_Menu_Control' ) ) {
		$wp_customize->add_control( new Garuda_Lite_Simple_Menu_Control( $wp_customize, 'garuda_lite_simple_menu', array(
			'label' => __( 'Simple Menu', 'garuda-lite' ),
			'section' => 'garuda_lite_menu',
			'description' => __( 'Check the pages and categories to include in the main menu (drawer). Under "Menu order", choose a parent to make an item a sub-menu, and pick its icon (Automatic = from the item type + title, or choose your own, or "No icon"). If this setting is empty, the drawer shows the WordPress Main Menu (Appearance > Menus) as usual — including the menu already filled in on this site. Changes apply after Publish.', 'garuda-lite' ),
		) ) );
	}
}
add_action( 'customize_register', 'garuda_lite_customize_register' );
