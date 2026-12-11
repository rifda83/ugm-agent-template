	</div>
</main>
<footer class="ugm-footer">
	<div class="ugm-container ugm-footer__grid">
		<div>
			<a class="ugm-footer__logo" href="https://ugm.ac.id">
				<img src="<?php echo esc_url(get_template_directory_uri() . '/ugm/img/logo-horizontal-stackup-putih.svg'); ?>" alt="Universitas Gadjah Mada" width="210" height="61">
			</a>
			<p class="ugm-footer__unit"><?php bloginfo('name'); ?></p>
			<address>
				<p><?php echo nl2br(esc_html(get_theme_mod('ugm_alamat', UGM_ALAMAT_DEFAULT))); ?></p>
				<?php $email = get_theme_mod('ugm_email'); $telepon = get_theme_mod('ugm_telepon'); ?>
				<?php if ($email || $telepon) : ?>
				<ul class="ugm-footer__kontak">
					<?php if ($email) : ?><li class="ugm-ikon-email"><span class="ugm-sr-only">Email:</span> <a href="<?php echo esc_url('mailto:' . antispambot($email)); ?>"><?php echo esc_html(antispambot($email)); ?></a></li><?php endif; ?>
					<?php if ($telepon) : ?><li class="ugm-ikon-telepon"><span class="ugm-sr-only">Telepon:</span> <?php echo esc_html($telepon); ?></li><?php endif; ?>
				</ul>
				<?php endif; ?>
			</address>
		</div>
		<?php foreach (ugm_footer_kolom() as $judul => $tautan) : ?>
		<div>
			<h2 class="ugm-footer__judul"><?php echo esc_html($judul); ?></h2>
			<ul>
				<?php foreach ($tautan as $label => $url) : ?><li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li><?php endforeach; ?>
			</ul>
		</div>
		<?php endforeach; ?>
	</div>
	<div class="ugm-footer__bawah">
		<div class="ugm-container">
			<p>© <?php echo esc_html(wp_date('Y')); ?> Universitas Gadjah Mada</p>
			<ul>
				<li><a href="<?php echo esc_url(get_privacy_policy_url() ?: 'https://www.ugm.ac.id/en/policy'); ?>">Kebijakan Privasi</a></li>
				<li><a href="https://www.ugm.ac.id/en/contact">Kontak</a></li>
			</ul>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
