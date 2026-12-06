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
 * Web service "Koreki" of local_koreki.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_koreki_list_quizzes' => [
        'classname' => \local_koreki\external\list_quizzes::class,
        'description' => 'Quizzes in my courses whose reports I may see, with the number of finished and ungraded attempts.',
        'type' => 'read',
        'capabilities' => 'local/koreki:use, mod/quiz:viewreports',
    ],
    'local_koreki_get_attempts' => [
        'classname' => \local_koreki\external\get_attempts::class,
        'description' => 'Finished attempts of a quiz with question text, type, max mark, response and grader information per slot.',
        'type' => 'read',
        'capabilities' => 'local/koreki:use, mod/quiz:viewreports',
    ],
    'local_koreki_grade' => [
        'classname' => \local_koreki\external\grade::class,
        'description' => 'Sets mark and comment of one question in one finished attempt, like the manual grading page.',
        'type' => 'write',
        'capabilities' => 'local/koreki:use, mod/quiz:grade',
    ],
];

$services = [
    'Koreki' => [
        'functions' => [
            'local_koreki_list_quizzes',
            'local_koreki_get_attempts',
            'local_koreki_grade',
            'core_webservice_get_site_info',
        ],
        'shortname' => 'local_koreki',
        'requiredcapability' => 'local/koreki:use',
        'restrictedusers' => 0,
        'enabled' => 1,
    ],
];
