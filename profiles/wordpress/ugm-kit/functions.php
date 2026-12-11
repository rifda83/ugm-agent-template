<?php
// Tema UGM Kit: memuat file kit (ugm/) apa adanya. Jangan tulis warna di sini; pakai var(--ugm-*).
const UGM_ALAMAT_DEFAULT = "Bulaksumur, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281";
// Kolom tautan footer bila lokasi menu "Footer" kosong: tautan UGM seperti footer search.ugm.ac.id.
const UGM_FOOTER_KOLOM = [
	'Kemitraan' => [
		'Alumni' => 'https://alumni.ugm.ac.id/',
		'Hubungan Internasional' => 'https://oia.ugm.ac.id/',
	],
	'Tentang UGM' => [
		'Sambutan Rektor' => 'https://ugm.ac.id/id/tentang-ugm/3689-sambutan.rektor',
		'Sejarah' => 'https://ugm.ac.id/id/tentang-ugm/1356-sejarah',
		'Visi dan Misi' => 'https://ugm.ac.id/id/tentang-ugm/1359-visi.dan.misi',
	],
	'Pendaftaran' => [
		'Penerimaan Mahasiswa' => 'https://um.ugm.ac.id/',
		'Program Internasional' => 'https://ugm.ac.id/id/akademik/3619-program.internasional',
		'Peta Kampus' => 'https://ugm.ac.id/en/about-us/1428-campus.map',
	],
];

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	register_nav_menus(['primary' => 'Menu utama', 'footer' => 'Footer (item teratas = judul kolom, sub-item = tautan)']);
});

add_action('wp_enqueue_scripts', function () {
	$u = get_template_directory_uri() . '/ugm';
	$v = wp_get_theme()->get('Version');
	// shortcut: Albert Sans/Open Sans dari Google Fonts; host sendiri bila situs tidak boleh memanggil CDN eksternal
	wp_enqueue_style('ugm-webfonts', 'https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;600&family=Open+Sans:wght@600&display=swap', [], null);
	wp_enqueue_style('ugm-tokens', "$u/css/tokens.css", [], $v);
	wp_enqueue_style('ugm-fonts', "$u/css/fonts.css", ['ugm-tokens'], $v);
	wp_enqueue_style('ugm', "$u/css/ugm.css", ['ugm-fonts'], $v);
	wp_enqueue_style('ugm-kit', get_stylesheet_uri(), ['ugm'], $v); // kelas khusus WordPress
	wp_enqueue_script('ugm', "$u/js/ugm.js", [], $v, true);
});

// Identitas unit di footer: Tampilan › Sesuaikan › Identitas Situs
add_action('customize_register', function ($c) {
	$c->add_setting('ugm_alamat', ['default' => UGM_ALAMAT_DEFAULT, 'sanitize_callback' => 'sanitize_textarea_field']);
	$c->add_control('ugm_alamat', ['label' => 'Alamat di footer', 'section' => 'title_tagline', 'type' => 'textarea']);
	$c->add_setting('ugm_email', ['default' => '', 'sanitize_callback' => 'sanitize_email']);
	$c->add_control('ugm_email', ['label' => 'Email unit di footer', 'section' => 'title_tagline', 'type' => 'email']);
	$c->add_setting('ugm_telepon', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
	$c->add_control('ugm_telepon', ['label' => 'Telepon unit di footer', 'section' => 'title_tagline', 'type' => 'text']);
});

/** Kolom footer: [judul => [label => URL]] dari menu lokasi "footer", atau UGM_FOOTER_KOLOM bila kosong. */
function ugm_footer_kolom() {
	$lokasi = get_nav_menu_locations();
	$items = empty($lokasi['footer']) ? [] : (wp_get_nav_menu_items($lokasi['footer']) ?: []);
	$judul = $kolom = [];
	foreach ($items as $i) if (!$i->menu_item_parent) $judul[$i->ID] = $i->title;
	foreach ($items as $i) if (isset($judul[$i->menu_item_parent])) $kolom[$judul[$i->menu_item_parent]][$i->title] = $i->url;
	return $kolom ?: UGM_FOOTER_KOLOM;
}
