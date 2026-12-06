<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * The Exam Heartbeat entry in the quiz Results menu.
 *
 * @package    quiz_examheartbeat
 * @author     Nexterday (https://github.com/Nexterday)
 * @copyright  2026 Nexterday
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
if (!class_exists('quiz_default_report') && file_exists($CFG->dirroot . '/mod/quiz/report/default.php')) {
    require_once($CFG->dirroot . '/mod/quiz/report/default.php');
}

/**
 * Puts the Exam Heartbeat dashboard and report in the Results menu of a quiz.
 *
 * The report has no page of its own. It sends the user to the live dashboard while learners are sitting, and
 * to the exam report once everyone has finished.
 *
 * @package    quiz_examheartbeat
 * @author     Nexterday (https://github.com/Nexterday)
 * @copyright  2026 Nexterday
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class quiz_examheartbeat_report extends quiz_default_report {
    /**
     * Sends the user to the right place.
     *
     * @param stdClass $quiz The quiz.
     * @param stdClass $cm The course module.
     * @param stdClass $course The course.
     * @return bool
     */
    public function display($quiz, $cm, $course) {
        global $DB;
        if (!core_component::get_component_directory('local_examheartbeat')) {
            throw new moodle_exception('missingdependency', 'quiz_examheartbeat');
        }
        $context = context_module::instance($cm->id);
        require_capability('local/examheartbeat:view', $context);

        $live = $DB->count_records_select(
            'local_examheartbeat_session',
            'quizid = :quizid AND status <> :finished AND lastbeat > :recent',
            ['quizid' => $quiz->id, 'finished' => 'finished', 'recent' => time() - 300]
        );
        $any = $DB->record_exists('local_examheartbeat_session', ['quizid' => $quiz->id]);
        $params = ['cmid' => $cm->id];
        if (!$live && $any && has_capability('local/examheartbeat:report', $context)) {
            $params['open'] = 'report';
        }
        redirect(new moodle_url('/local/examheartbeat/monitor.php', $params));
        return true;
    }
}
