<?php
defined('MOODLE_INTERNAL') || die();

/** SCSS utama: preset Boost + token UGM (CSS custom properties) + gaya UGM. */
function theme_ugm_get_main_scss_content($theme) {
    global $CFG;
    require_once($CFG->dirroot . '/theme/boost/lib.php');
    return theme_boost_get_main_scss_content($theme) . "\n"
        . file_get_contents(__DIR__ . '/style/tokens.css') . "\n"
        . file_get_contents(__DIR__ . '/scss/ugm.scss');
}

/** Variabel Bootstrap/Boost sebelum kompilasi. */
function theme_ugm_get_pre_scss($theme) {
    return file_get_contents(__DIR__ . '/scss/pre.scss');
}
