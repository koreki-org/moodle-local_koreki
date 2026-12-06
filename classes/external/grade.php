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
use core_external\external_single_structure;
use core_external\external_value;
use local_koreki\helper;
use mod_quiz\quiz_attempt;

/**
 * Sets mark and comment of one question in one finished attempt — the same way as the page "Manual grading":
 * process_submitted_actions with the fields of the grading form; Moodle then recomputes sum, quiz grade
 * and gradebook and the event appears in the log.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class grade extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'attemptid' => new external_value(PARAM_INT, 'Attempt id'),
            'slot' => new external_value(PARAM_INT, 'Slot'),
            'mark' => new external_value(PARAM_FLOAT, 'Mark'),
            'comment' => new external_value(PARAM_RAW, 'Comment (HTML); empty keeps the current comment', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Grades one question.
     *
     * @param int $attemptid
     * @param int $slot
     * @param float $mark
     * @param string $comment
     * @return array
     */
    public static function execute(int $attemptid, int $slot, float $mark, string $comment = ''): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');
        require_once($CFG->libdir . '/filelib.php');

        $params = self::validate_parameters(self::execute_parameters(),
            ['attemptid' => $attemptid, 'slot' => $slot, 'mark' => $mark, 'comment' => $comment]);
        $ao = quiz_attempt::create($params['attemptid']);
        $context = \context_module::instance($ao->get_cmid());
        self::validate_context($context);
        helper::require_use();
        require_capability('mod/quiz:grade', $context);

        if (!$ao->is_finished() || $ao->is_preview()) {
            throw new \moodle_exception('error_notfinished', 'local_koreki');
        }
        if (!in_array($params['slot'], $ao->get_slots())) {
            throw new \moodle_exception('error_noslot', 'local_koreki');
        }
        $qa = $ao->get_question_attempt($params['slot']);
        $max = (float) $qa->get_max_mark();
        if ($params['mark'] < 0 || $params['mark'] > $max) {
            throw new \moodle_exception('error_markrange', 'local_koreki', '', $max);
        }

        // The grading form always sends the comment along; an empty one would delete the current comment.
        $commenttext = $params['comment'];
        $commentformat = FORMAT_HTML;
        if ($commenttext === '') {
            [$current, $currentformat] = $qa->get_manual_comment();
            $commenttext = (string) $current;
            $commentformat = $currentformat === null ? FORMAT_HTML : (int) $currentformat;
        }

        $commentfield = $qa->get_behaviour_field_name('comment');
        $post = [
            'slots' => (string) $params['slot'],
            $commentfield => $commenttext,
            // The grading form always sends a draft area for files with the comment.
            // Without it Moodle silently drops the whole step (question_attempt::process_response_files).
            $commentfield . ':itemid' => file_get_unused_draft_itemid(),
            $qa->get_behaviour_field_name('commentformat') => $commentformat,
            $qa->get_behaviour_field_name('mark') => $params['mark'],
            $qa->get_behaviour_field_name('maxmark') => $max,
            $qa->get_behaviour_field_name('minfraction') => $qa->get_min_fraction(),
            $qa->get_behaviour_field_name('maxfraction') => $qa->get_max_fraction(),
            $qa->get_control_field_name('sequencecheck') => $qa->get_sequence_check_count(),
        ];
        $ao->process_submitted_actions(time(), false, $post);

        $ao = quiz_attempt::create($params['attemptid']);
        $qa = $ao->get_question_attempt($params['slot']);
        if ($qa->get_mark() === null || abs((float) $qa->get_mark() - $params['mark']) > 0.00001) {
            // Never fail silently: Koreki must know that the mark did not arrive.
            throw new \moodle_exception('error_notapplied', 'local_koreki');
        }
        \mod_quiz\event\question_manually_graded::create([
            'objectid' => $qa->get_question_id(),
            'courseid' => $ao->get_courseid(),
            'context' => $context,
            'other' => ['quizid' => $ao->get_quizid(), 'attemptid' => $ao->get_attemptid(), 'slot' => $params['slot']],
        ])->trigger();

        $sum = $ao->get_sum_marks();
        return [
            'mark' => round((float) $qa->get_mark(), 5),
            'state' => (string) $qa->get_state(),
            'sumgrades' => $sum === null ? null : round((float) $sum, 5),
        ];
    }

    /**
     * Describes the result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'mark' => new external_value(PARAM_FLOAT, 'Stored mark'),
            'state' => new external_value(PARAM_ALPHANUMEXT, 'Question state'),
            'sumgrades' => new external_value(PARAM_FLOAT, 'New sum of marks of the attempt, empty while a question is ungraded'),
        ]);
    }
}
