<?php
namespace theme_ugm\output;

/** Renderer Boost + data untuk template navbar/footer UGM. */
class core_renderer extends \theme_boost\output\core_renderer {
    public function standard_head_html() {
        // shortcut: Albert Sans/Open Sans dari Google Fonts; host sendiri bila situs tidak boleh memanggil CDN eksternal
        return parent::standard_head_html()
            . '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;600&family=Open+Sans:wght@600&display=swap">';
    }

    public function ugm_logo_header() {
        return $this->image_url('logo-horizontal-stackup-putih', 'theme_ugm')->out(false);
    }

    /** Logo Tengah Stack-Up putih untuk panel login. */
    public function ugm_logo_tengah() {
        return $this->image_url('logo-tengah-stackup-putih', 'theme_ugm')->out(false);
    }

    /** Halaman login tanpa logo unggahan admin: pakai logo UGM biru (form login berlatar putih). */
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        $url = parent::get_logo_url($maxwidth, $maxheight);
        if (!$url && $this->page->pagelayout === 'login') {
            $url = $this->image_url('logo-horizontal-stackup', 'theme_ugm');
        }
        return $url;
    }

    public function ugm_site_name() {
        global $SITE;
        return format_string($SITE->fullname, true, ['context' => \context_system::instance()]);
    }

    /** Data footer UGM (pola search.ugm.ac.id) dari pengaturan tema; teks di-escape oleh Mustache. */
    public function ugm_footer() {
        $c = get_config('theme_ugm');
        $kolom = [];
        $baris = preg_split('/\R/', $c->footerkolom ?? get_string('footerkolomdefault', 'theme_ugm'));
        foreach ($baris as $b) {
            $bagian = array_map('trim', explode('|', $b));
            if (count($bagian) !== 3 || !($url = clean_param($bagian[2], PARAM_URL))) {
                continue; // baris kosong atau tidak valid dilewati
            }
            $kolom[$bagian[0]][] = ['label' => $bagian[1], 'url' => $url];
        }
        $alamat = $c->alamat ?? get_string('alamatdefault', 'theme_ugm');
        return [
            'logo' => $this->image_url('logo-horizontal-stackup-putih', 'theme_ugm')->out(false),
            'unit' => ($c->unit ?? '') !== '' ? $c->unit : get_string('unitdefault', 'theme_ugm'),
            'alamat' => array_values(array_filter(array_map('trim', preg_split('/\R/', $alamat)), 'strlen')),
            'email' => $c->email ?? '',
            'telepon' => $c->telepon ?? '',
            'adakontak' => !empty($c->email) || !empty($c->telepon),
            'kolom' => array_map(fn($j, $t) => ['judul' => $j, 'tautan' => $t], array_keys($kolom), $kolom),
            'tahun' => date('Y'),
        ];
    }
}
