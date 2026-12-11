<?php get_header(); ?>
<?php if (is_404()) : ?>
	<h1>Halaman tidak ditemukan</h1>
	<p>Halaman yang Anda cari tidak ada atau sudah dipindahkan. <a href="<?php echo esc_url(home_url('/')); ?>">Kembali ke beranda</a>.</p>
	<?php get_search_form(); get_footer(); return; ?>
<?php endif; ?>
<?php if (!is_singular()) : ?>
	<h1><?php echo is_archive() ? wp_strip_all_tags(get_the_archive_title()) : (is_search() ? 'Hasil pencarian' : 'Tulisan terbaru'); ?></h1>
<?php endif; ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<article <?php post_class(); ?>>
		<?php if (is_singular()) : the_title('<h1>', '</h1>'); the_content();
		else : the_title('<h2><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); the_excerpt(); endif; ?>
	</article>
<?php endwhile; the_posts_pagination(); else : ?>
	<p>Belum ada konten.</p>
<?php endif; ?>
<?php get_footer(); ?>
