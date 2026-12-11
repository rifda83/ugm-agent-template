import forms from '@tailwindcss/forms';

// Tailwind + UGM: warna/huruf diarahkan ke token UGM (public/ugm/css/tokens.css), bukan HEX.
const ugm = (v) => `var(--ugm-${v})`;
const shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: [ugm('font-teks')],
            },
            colors: {
                ugm: {
                    biru: ugm('biru'), 'biru-gelap': ugm('biru-gelap'), kuning: ugm('kuning'), hitam: ugm('hitam'),
                    'abu-tua': ugm('abu-tua'), 'abu-muda': ugm('abu-muda'), putih: ugm('putih'),
                },
                // Komponen Breeze memakai indigo untuk fokus/aktif: arahkan ke biru UGM (50–200 = latar terang).
                indigo: Object.fromEntries(shades.map((k) => [k, k <= 200 ? ugm('abu-muda') : ugm('biru')])),
            },
        },
    },

    plugins: [forms],
};
