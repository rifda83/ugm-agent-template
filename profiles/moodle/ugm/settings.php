<?php
defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext('theme_ugm/unit',
        get_string('unit', 'theme_ugm'), get_string('unit_desc', 'theme_ugm'), get_string('unitdefault', 'theme_ugm')));
    $settings->add(new admin_setting_configtextarea('theme_ugm/alamat',
        get_string('alamat', 'theme_ugm'), get_string('alamat_desc', 'theme_ugm'), get_string('alamatdefault', 'theme_ugm')));
    $settings->add(new admin_setting_configtext('theme_ugm/email',
        get_string('email', 'theme_ugm'), get_string('email_desc', 'theme_ugm'), '', PARAM_EMAIL));
    $settings->add(new admin_setting_configtext('theme_ugm/telepon',
        get_string('telepon', 'theme_ugm'), get_string('telepon_desc', 'theme_ugm'), '', PARAM_TEXT));
    $settings->add(new admin_setting_configtextarea('theme_ugm/footerkolom',
        get_string('footerkolom', 'theme_ugm'), get_string('footerkolom_desc', 'theme_ugm'), get_string('footerkolomdefault', 'theme_ugm')));
}
