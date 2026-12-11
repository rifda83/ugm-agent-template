<?php
// Identitas aplikasi untuk layout UGM. Nama aplikasi diambil dari APP_NAME di .env.
return [
    // Menu utama: label => URL relatif. Item aktif ditandai otomatis (aria-current).
    'menu' => [
        'Beranda' => '/',
        'Contoh Komponen' => '/ugm-contoh',
    ],

    // Footer, kolom kiri: identitas unit pengelola.
    'unit' => 'Nama Unit', // TODO: nama unit pengelola
    'alamat' => [
        'Bulaksumur, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281',
    ],
    // TODO: kontak unit. Jangan pakai kontak UGM pusat untuk aplikasi unit. Baris kosong tidak ditampilkan.
    'email' => null,
    'telepon' => null,

    // Footer, kolom tautan: judul kolom => [label => URL]. Bawaan: tautan UGM seperti search.ugm.ac.id.
    'footer_kolom' => [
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
    ],
    // Bilah bawah footer: label => URL.
    'footer_bawah' => [
        'Kebijakan Privasi' => 'https://www.ugm.ac.id/en/policy',
        'Kontak' => 'https://www.ugm.ac.id/en/contact',
    ],
];
