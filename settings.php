<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Settings of local_koreki: status overview.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_koreki', get_string('pluginname', 'local_koreki'));

    if ($ADMIN->fulltree) {
        global $DB;
        $yes = get_string('statusyes', 'local_koreki');
        $no = get_string('statusno', 'local_koreki');
        $protocols = explode(',', (string) get_config('core', 'webserviceprotocols'));
        $roleid = $DB->get_field('role', 'id', ['shortname' => \local_koreki\helper::ROLE_SHORTNAME]);
        $status = (object) [
            'webservices' => empty($CFG->enablewebservices) ? $no : $yes,
            'rest' => in_array('rest', $protocols) ? $yes : $no,
            'service' => $DB->record_exists('external_services',
                ['shortname' => \local_koreki\helper::SERVICE_SHORTNAME, 'enabled' => 1]) ? $yes : $no,
            'role' => $roleid ? $yes : $no,
            'assignurl' => (new moodle_url('/admin/roles/assign.php',
                ['contextid' => context_system::instance()->id, 'roleid' => (int) $roleid]))->out(false),
        ];
        $settings->add(new admin_setting_heading('local_koreki/status',
            get_string('status', 'local_koreki'), get_string('status_desc', 'local_koreki', $status)));
    }

    $ADMIN->add('localplugins', $settings);
}
