<?php
defined('MOODLE_INTERNAL') || die();

class block_category_dashboard extends block_base {
    public function init() {
        $this->title = get_string('pluginname', 'block_category_dashboard');
    }

    public function has_config() {
        return true;
    }

    public function applicable_formats() {
        return ['my' => true];
    }

    public function get_content() {
        global $USER, $OUTPUT, $DB, $CFG;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';

        // Load profile fields so we can use custom shortname 'unitid'.
        require_once($CFG->dirroot . '/user/profile/lib.php');
        profile_load_custom_fields($USER);

        $categories = [];
        $profilefield = get_config('block_category_dashboard', 'usercategoryfield') ?: 'unitid';

        // If the user has the configured profile field, use it as their category.
        if (!empty($USER->profile) && isset($USER->profile[$profilefield])) {
            $usercategoryid = intval($USER->profile[$profilefield]);
            if ($usercategoryid > 0) {
                $categories['usercategory'] = $usercategoryid;
            }
        }

        $templatecategoryid = intval(get_config('block_category_dashboard', 'templatescategoryid'));
        if ($templatecategoryid > 0) {
            $categories['templates'] = $templatecategoryid;
        }

        $buttons = [];
        foreach ($categories as $key => $catid) {
            if (empty($catid)) {
                continue;
            }
            $cat = $DB->get_record('course_categories', ['id' => $catid], '*', IGNORE_MISSING);
            if (!$cat) {
                continue;
            }
            $label = get_string($key, 'block_category_dashboard');
            $url = new moodle_url('/course/index.php', ['categoryid' => $catid]);
            $buttons[] = html_writer::link($url, $label, ['class' => 'btn btn-primary m-1']);
        }

        if (empty($buttons)) {
            $this->content->text = html_writer::div(get_string('nobuttons', 'block_category_dashboard'));
        } else {
            $this->content->text = implode(' ', $buttons);
        }

        return $this->content;
    }
}
