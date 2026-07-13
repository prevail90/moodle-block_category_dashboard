<?php
defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'block_category_dashboard/masterdriverroleshortname',
        get_string('settings:masterdriverroleshortname', 'block_category_dashboard'),
        get_string('settings:masterdriverroleshortname_desc', 'block_category_dashboard'),
        'masterdriver',
        PARAM_ALPHANUMEXT
    ));

    $settings->add(new admin_setting_configtext(
        'block_category_dashboard/templatescategoryid',
        get_string('settings:templatescategoryid', 'block_category_dashboard'),
        get_string('settings:templatescategoryid_desc', 'block_category_dashboard'),
        0,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtextarea(
        'block_category_dashboard/custombuttons',
        get_string('settings:custombuttons', 'block_category_dashboard'),
        get_string('settings:custombuttons_desc', 'block_category_dashboard'),
        '',
        PARAM_RAW_TRIMMED,
        60,
        8
    ));
}
