<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ugm-skip" href="#konten">Lompat ke konten</a>
<header class="ugm-header">
	<div class="ugm-container ugm-header__bar">
		<a class="ugm-header__logo" href="https://ugm.ac.id">
			<img src="<?php echo esc_url(get_template_directory_uri() . '/ugm/img/logo-horizontal-stackup-putih.svg'); ?>" alt="Universitas Gadjah Mada" width="210" height="61">
		</a>
		<span class="ugm-header__divider" aria-hidden="true"></span>
		<a class="ugm-header__title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
		<button class="ugm-nav-toggle" aria-expanded="false" aria-controls="ugm-nav">Menu</button>
	</div>
	<nav class="ugm-nav" id="ugm-nav" aria-label="Menu utama">
		<div class="ugm-container">
			<?php // depth 2: kit mendukung satu tingkat submenu
			wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'depth' => 2, 'fallback_cb' => false]); ?>
		</div>
	</nav>
</header>
<main id="konten" class="ugm-main">
	<div class="ugm-container">
