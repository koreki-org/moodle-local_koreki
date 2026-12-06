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
 * English strings of local_koreki.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['error_markrange'] = 'The mark must be between 0 and {$a}.';
$string['error_noslot'] = 'This question does not exist in the attempt.';
$string['error_notapplied'] = 'Moodle did not store the mark.';
$string['error_notfinished'] = 'Only finished attempts can be graded.';
$string['koreki:use'] = 'Use the web service Koreki';
$string['pluginname'] = 'Koreki';
$string['privacy:metadata'] = 'The plugin stores no personal data in Moodle.';
$string['privacy:metadata:koreki'] = 'Teachers fetch finished quiz attempts into their own Koreki to correct them and send marks back. Koreki runs on the teacher\'s device or the school\'s server.';
$string['privacy:metadata:koreki:fullname'] = 'Full name of the student, shown to the teacher only.';
$string['privacy:metadata:koreki:mark'] = 'Current mark of each question.';
$string['privacy:metadata:koreki:response'] = 'Response of each question of the attempt.';
$string['status'] = 'Status';
$string['status_desc'] = '<ul><li>Web services enabled: {$a->webservices}</li><li>Protocol REST enabled: {$a->rest}</li><li>Service "Koreki" enabled: {$a->service}</li><li>Role "Koreki": {$a->role}</li></ul><p>Teachers get access by the system role <a href="{$a->assignurl}">Koreki</a>. They create their token themselves under Profile › Preferences › Security keys. Which quizzes they may read and grade is still decided by their role in the course.</p>';
$string['statusno'] = '❌ no';
$string['statusyes'] = '✅ yes';
