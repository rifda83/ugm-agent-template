<?php

/**
 * @file plugins/themes/ugmTheme/UgmThemePlugin.inc.php
 *
 * UGM theme for OJS 3.3: child of the Default theme.
 * Brand source of truth: ugm-agent-template/brand/tokens.css and brand/logo-usage.md.
 */

import('lib.pkp.classes.plugins.ThemePlugin');

class UgmThemePlugin extends ThemePlugin {

	public function init() {
		$this->setParent('defaultthemeplugin');
		// Huruf dan warna header ditetapkan brand UGM: sembunyikan pilihan Default theme agar pengelola tidak mengira bisa mengubahnya.
		$this->removeOption('typography');
		$this->removeOption('baseColour');
		// Foto di belakang logo putih tidak sesuai aturan (di atas foto wajib simbol blok): header tetap biru polos.
		$this->removeOption('useHomepageImageAsHeader');

		// Parent LESS derives header, nav and button colours from @bg-base (needs a literal colour for darken()/lighten()):
		// must equal --ugm-biru in styles/tokens.css (checked by scripts/check_brand.py). Fonts pass through as CSS variables.
		$this->modifyStyle('stylesheet', ['addLessVariables' => join("\n", [
			// LESS butuh warna literal (lighten() dsb.); nilai = token di brand/tokens.css, dicek scripts/check_brand.py
			'@bg-base: #083D62;', // --ugm-biru
			'@primary: #083D62;', // --ugm-biru: tautan, tombol, header penampil PDF
			'@yes: #1E7B34;', // --ugm-status-sukses
			'@no: #B3261E;', // --ugm-status-galat
			'@font: var(--ugm-font-teks);',
			'@font-heading: var(--ugm-font-judul);',
			'@font-site-title: var(--ugm-font-brand);',
		])]);
		$this->removeStyle('font'); // parent's Noto Sans/Lato/Lora option fonts are replaced by UGM fonts

		// shortcut: Albert Sans + Open Sans from Google Fonts (OFL); self-host them if the journal must not call external CDNs.
		$this->addStyle(
			'ugmWebFonts',
			'https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;600&family=Open+Sans:wght@600&display=swap',
			['baseUrl' => '']
		);
		$this->addStyle('ugmGama', 'styles/gama.css');
		$this->addStyle('ugmTokens', 'styles/tokens.css');
		$this->addStyle('ugmTheme', 'styles/ugm.css', ['priority' => STYLE_SEQUENCE_LAST]);

		HookRegistry::register('TemplateManager::display', [$this, 'assignThemeUrl']);
	}

	/** Expose the theme's base URL (UGM logo files) and the footer link columns (search.ugm.ac.id pattern) to templates. */
	public function assignThemeUrl($hookName, $args) {
		$args[0]->assign('ugmThemeUrl', Application::get()->getRequest()->getBaseUrl() . '/' . $this->getPluginPath());
		$t = fn($key) => __('plugins.themes.ugmTheme.footer.' . $key);
		$args[0]->assign('ugmFooterKolom', [
			$t('kemitraan') => [
				$t('alumni') => 'https://alumni.ugm.ac.id/',
				$t('internasional') => 'https://oia.ugm.ac.id/',
			],
			$t('tentang') => [
				$t('sambutan') => 'https://ugm.ac.id/id/tentang-ugm/3689-sambutan.rektor',
				$t('sejarah') => 'https://ugm.ac.id/id/tentang-ugm/1356-sejarah',
				$t('visimisi') => 'https://ugm.ac.id/id/tentang-ugm/1359-visi.dan.misi',
			],
			$t('pendaftaran') => [
				$t('penerimaan') => 'https://um.ugm.ac.id/',
				$t('programInternasional') => 'https://ugm.ac.id/id/akademik/3619-program.internasional',
				$t('peta') => 'https://ugm.ac.id/en/about-us/1428-campus.map',
			],
		]);
		return false;
	}

	public function getDisplayName() {
		return __('plugins.themes.ugmTheme.name');
	}

	public function getDescription() {
		return __('plugins.themes.ugmTheme.description');
	}
}
