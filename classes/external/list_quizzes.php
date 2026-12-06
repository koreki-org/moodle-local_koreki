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

namespace local_koreki\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_koreki\helper;

/**
 * Quizzes the teacher can fetch into Koreki: in their own courses, visible to them, reports allowed.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class list_quizzes extends external_api {

    /**
     * No parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /**
     * Lists the quizzes.
     *
     * @return array
     */
    public static function execute(): array {
        global $DB;
        self::validate_context(\context_system::instance());
        helper::require_use();

        $quizzes = [];
        foreach (enrol_get_my_courses(['fullname', 'shortname']) as $course) {
            $coursecontext = \context_course::instance($course->id);
            foreach (get_fast_modinfo($course)->get_instances_of('quiz') as $cm) {
                if (!$cm->uservisible || !has_capability('mod/quiz:viewreports', $cm->context)) {
                    continue;
                }
                $where = ['quiz' => $cm->instance, 'state' => 'finished', 'preview' => 0];
                // Moodle leaves the sum of an attempt empty while any of its questions still lacks a mark.
                $ungraded = $DB->count_records_select('quiz_attempts',
                    'quiz = :quiz AND state = :state AND preview = :preview AND sumgrades IS NULL', $where);
                $quizzes[] = [
                    'cmid' => (int) $cm->id,
                    'name' => format_string($cm->name, true, ['context' => $cm->context]),
                    'courseid' => (int) $course->id,
                    'coursename' => format_string($course->fullname, true, ['context' => $coursecontext]),
                    'finished' => $DB->count_records('quiz_attempts', $where),
                    'ungraded' => $ungraded,
                ];
            }
        }
        return ['quizzes' => $quizzes];
    }

    /**
     * Describes the result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'quizzes' => new external_multiple_structure(new external_single_structure([
                'cmid' => new external_value(PARAM_INT, 'Course module id of the quiz'),
                'name' => new external_value(PARAM_TEXT, 'Quiz name'),
                'courseid' => new external_value(PARAM_INT, 'Course id'),
                'coursename' => new external_value(PARAM_TEXT, 'Course name'),
                'finished' => new external_value(PARAM_INT, 'Number of finished attempts (no previews)'),
                'ungraded' => new external_value(PARAM_INT, 'Finished attempts with at least one question still to grade'),
            ])),
        ]);
    }
}
