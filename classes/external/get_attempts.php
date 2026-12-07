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
use mod_quiz\quiz_attempt;

/**
 * Finished attempts of one quiz with everything Koreki needs to correct them.
 *
 * Deliberately without e-mail or other identity fields: Koreki shows the name to the teacher only and
 * keeps it on the teacher's device; attempts are matched back by attempt id and slot.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_attempts extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module id of the quiz'),
        ]);
    }

    /**
     * Reads the attempts.
     *
     * @param int $cmid
     * @return array
     */
    public static function execute(int $cmid): array {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');

        $params = self::validate_parameters(self::execute_parameters(), ['cmid' => $cmid]);
        $cm = get_coursemodule_from_id('quiz', $params['cmid'], 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        helper::require_use();
        require_capability('mod/quiz:viewreports', $context);

        $rows = $DB->get_records('quiz_attempts',
            ['quiz' => $cm->instance, 'state' => quiz_attempt::FINISHED, 'preview' => 0], 'userid, attempt');

        $attempts = [];
        foreach ($rows as $row) {
            $ao = quiz_attempt::create($row->id);
            $user = \core_user::get_user($row->userid);
            $slots = [];
            foreach ($ao->get_slots() as $slot) {
                $slots[] = self::slot_data($ao->get_question_attempt($slot), $slot, $context);
            }
            $attempts[] = [
                'attemptid' => (int) $row->id,
                'attempt' => (int) $row->attempt,
                'userid' => (int) $row->userid,
                'fullname' => $user ? fullname($user) : '',
                'timefinish' => (int) $row->timefinish,
                'sumgrades' => $row->sumgrades === null ? null : round((float) $row->sumgrades, 5),
                'slots' => $slots,
            ];
        }
        return [
            'quizname' => format_string($cm->name, true, ['context' => $context]),
            'attempts' => $attempts,
        ];
    }

    /**
     * One question of one attempt.
     *
     * @param \question_attempt $qa
     * @param int $slot
     * @param \context_module $context
     * @return array
     */
    private static function slot_data(\question_attempt $qa, int $slot, \context_module $context): array {
        $question = $qa->get_question();
        $qtype = $question->get_type_name();
        $drawing = '';
        if ($qtype === 'essay') {
            $answer = (string) $qa->get_last_qt_var('answer', '');
            $format = (int) $qa->get_last_qt_var('answerformat', FORMAT_HTML);
            $response = in_array($format, [FORMAT_PLAIN, FORMAT_MARKDOWN]) ? $answer : html_to_text($answer, 0, false);
        } else if ($qtype === 'drawing') {
            // Freehand drawing (ETH): the answer is the SVG itself; its summary only says "no summary".
            $drawing = (string) $qa->get_last_qt_var('answer', '');
            $response = '';
        } else {
            $response = (string) $qa->get_response_summary();
        }
        $graderinfo = property_exists($question, 'graderinfo') ? (string) $question->graderinfo : '';
        $mark = $qa->get_mark();
        return [
            'slot' => $slot,
            'questionid' => (int) $qa->get_question_id(),
            'qtype' => $qtype,
            // Ask the behaviour too: Freehand drawing is graded by hand without saying so in its type.
            'autograded' => !$question->qtype->is_manual_graded() && $qa->get_behaviour_name() !== 'manualgraded',
            'name' => $question->name,
            'questiontext' => html_to_text($question->questiontext, 0, false),
            'graderinfo' => html_to_text($graderinfo, 0, false),
            'maxmark' => (float) $qa->get_max_mark(),
            'mark' => $mark === null ? null : round((float) $mark, 5),
            'state' => (string) $qa->get_state(),
            'response' => $response,
            'attachments' => $qtype === 'essay' ? count($qa->get_last_qt_files('attachments', $context->id)) : 0,
            // Images vanish in html_to_text; Koreki tells the teacher it cannot see them.
            'images' => preg_match_all('/<img\b/i', $question->questiontext . $graderinfo),
            'drawing' => $drawing,
        ];
    }

    /**
     * Describes the result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'quizname' => new external_value(PARAM_TEXT, 'Quiz name'),
            'attempts' => new external_multiple_structure(new external_single_structure([
                'attemptid' => new external_value(PARAM_INT, 'Attempt id'),
                'attempt' => new external_value(PARAM_INT, 'Number of the attempt of this user'),
                'userid' => new external_value(PARAM_INT, 'User id'),
                'fullname' => new external_value(PARAM_TEXT, 'Full name'),
                'timefinish' => new external_value(PARAM_INT, 'Time the attempt was submitted'),
                'sumgrades' => new external_value(PARAM_FLOAT, 'Sum of marks, empty while a question is ungraded'),
                'slots' => new external_multiple_structure(new external_single_structure([
                    'slot' => new external_value(PARAM_INT, 'Slot'),
                    'questionid' => new external_value(PARAM_INT, 'Question id (differs between attempts for random questions)'),
                    'qtype' => new external_value(PARAM_PLUGIN, 'Question type'),
                    'autograded' => new external_value(PARAM_BOOL, 'Moodle grades this question type itself'),
                    'name' => new external_value(PARAM_TEXT, 'Question name'),
                    'questiontext' => new external_value(PARAM_RAW, 'Question text (plain)'),
                    'graderinfo' => new external_value(PARAM_RAW, 'Information for graders (plain)'),
                    'maxmark' => new external_value(PARAM_FLOAT, 'Max mark'),
                    'mark' => new external_value(PARAM_FLOAT, 'Current mark, empty if not graded'),
                    'state' => new external_value(PARAM_ALPHANUMEXT, 'Question state'),
                    'response' => new external_value(PARAM_RAW, 'Response (plain text, or summary for other types)'),
                    'attachments' => new external_value(PARAM_INT, 'Number of attached files'),
                    'images' => new external_value(PARAM_INT, 'Number of images in question text and grader information'),
                    'drawing' => new external_value(PARAM_RAW, 'SVG of a freehand drawing answer, empty for other types'),
                ])),
            ])),
        ]);
    }
}
