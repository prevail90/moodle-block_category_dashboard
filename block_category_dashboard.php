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
        global $USER, $DB;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';

        $templatecategoryid = (int) get_config('block_category_dashboard', 'templatescategoryid');
        $roleshortname = trim((string) get_config('block_category_dashboard', 'masterdriverroleshortname'));
        if ($roleshortname === '') {
            $roleshortname = 'masterdriver';
        }

        $buttons = [];

        foreach (self::get_role_categories($USER->id, $roleshortname, $templatecategoryid) as $cat) {
            $url = new moodle_url('/course/index.php', ['categoryid' => $cat->id]);
            $buttons[] = html_writer::link($url, format_string($cat->name), ['class' => 'btn btn-primary m-1']);
        }

        if ($templatecategoryid > 0) {
            $cat = $DB->get_record('course_categories', ['id' => $templatecategoryid], '*', IGNORE_MISSING);
            if ($cat) {
                $url = new moodle_url('/course/index.php', ['categoryid' => $templatecategoryid]);
                $buttons[] = html_writer::link($url, get_string('templates', 'block_category_dashboard'),
                    ['class' => 'btn btn-primary m-1']);
            }
        }

        foreach (self::get_custom_buttons() as $button) {
            $buttons[] = html_writer::link($button['url'], $button['label'], ['class' => 'btn btn-primary m-1']);
        }

        if (empty($buttons)) {
            $this->content->text = html_writer::div(get_string('nobuttons', 'block_category_dashboard'));
        } else {
            $this->content->text = implode(' ', $buttons);
        }

        return $this->content;
    }

    /**
     * Get course categories where the user has the configured role assigned directly.
     *
     * @param int $userid User ID.
     * @param string $roleshortname Role shortname to match.
     * @param int $excludedcategoryid Category ID to omit from role-derived buttons.
     * @return stdClass[]
     */
    private static function get_role_categories(int $userid, string $roleshortname, int $excludedcategoryid): array {
        global $DB;

        $params = [
            'userid' => $userid,
            'roleshortname' => $roleshortname,
            'contextlevel' => CONTEXT_COURSECAT,
        ];

        $excludesql = '';
        if ($excludedcategoryid > 0) {
            $excludesql = 'AND cc.id <> :excludedcategoryid';
            $params['excludedcategoryid'] = $excludedcategoryid;
        }

        $sql = "SELECT DISTINCT cc.id, cc.name, cc.sortorder
                  FROM {role_assignments} ra
                  JOIN {role} r ON r.id = ra.roleid
                  JOIN {context} ctx ON ctx.id = ra.contextid
                  JOIN {course_categories} cc ON cc.id = ctx.instanceid
                 WHERE ra.userid = :userid
                   AND r.shortname = :roleshortname
                   AND ctx.contextlevel = :contextlevel
                       $excludesql
              ORDER BY cc.sortorder ASC, cc.name ASC";

        return array_values($DB->get_records_sql($sql, $params));
    }

    /**
     * Get manually configured dashboard buttons.
     *
     * Each non-empty line can be either "Label|https://example.com" or just a URL.
     *
     * @return array[]
     */
    private static function get_custom_buttons(): array {
        $configuredbuttons = (string) get_config('block_category_dashboard', 'custombuttons');
        if (trim($configuredbuttons) === '') {
            return [];
        }

        $buttons = [];
        $lines = preg_split('/\R/', $configuredbuttons);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $label = '';
            $url = $line;
            if (strpos($line, '|') !== false) {
                [$label, $url] = array_map('trim', explode('|', $line, 2));
            }

            $url = self::clean_custom_button_url($url);
            if ($url === '') {
                continue;
            }

            if ($label === '') {
                $label = get_string('custombutton', 'block_category_dashboard');
            }

            $buttons[] = [
                'label' => format_string($label),
                'url' => $url,
            ];
        }

        return $buttons;
    }

    /**
     * Clean absolute URLs and Moodle-local paths.
     *
     * @param string $url Configured button URL.
     * @return string Cleaned URL, or empty string when invalid.
     */
    private static function clean_custom_button_url(string $url): string {
        if (strpos($url, '/') === 0) {
            return clean_param($url, PARAM_LOCALURL);
        }

        return clean_param($url, PARAM_URL);
    }
}
