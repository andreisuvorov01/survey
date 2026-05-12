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
 * Library functions for local_survey plugin.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Get a survey by ID.
 *
 * @param int $surveyid The survey ID.
 * @return object|false The survey record or false if not found.
 */
function local_survey_get_survey($surveyid) {
    global $DB;
    return $DB->get_record('local_survey_surveys', ['id' => $surveyid]);
}

/**
 * Get all questions for a survey.
 *
 * @param int $surveyid The survey ID.
 * @return array Array of question records.
 */
function local_survey_get_questions($surveyid) {
    global $DB;
    return $DB->get_records('local_survey_questions', ['surveyid' => $surveyid], 'id ASC');
}

/**
 * Get a single question by ID.
 *
 * @param int $questionid The question ID.
 * @return object|false The question record or false if not found.
 */
function local_survey_get_question($questionid) {
    global $DB;
    return $DB->get_record('local_survey_questions', ['id' => $questionid]);
}

/**
 * Check if a user has already submitted answers to a survey.
 *
 * @param int $surveyid The survey ID.
 * @param int $userid The user ID.
 * @return bool True if already submitted, false otherwise.
 */
function local_survey_has_submitted($surveyid, $userid) {
    global $DB;
    return $DB->record_exists('local_survey_answers', ['surveyid' => $surveyid, 'userid' => $userid]);
}

/**
 * Check if a survey is currently active (within date range).
 *
 * @param object $survey The survey object.
 * @return bool True if active, false otherwise.
 */
function local_survey_is_active($survey) {
    $now = time();
    
    // Check start date.
    if ($survey->timestart > 0 && $now < $survey->timestart) {
        return false;
    }
    
    // Check end date.
    if ($survey->timeend > 0 && $now > $survey->timeend) {
        return false;
    }
    
    return true;
}

/**
 * Get all active surveys (system-wide for all authenticated users).
 *
 * @return array Array of survey records.
 */
function local_survey_get_all_active_surveys() {
    global $DB;
    
    $now = time();
    
    // Get all active surveys (system-wide, course = 0).
    $sql = "SELECT s.*
              FROM {local_survey_surveys} s
             WHERE s.course = 0
               AND (s.timestart = 0 OR s.timestart <= :now1)
               AND (s.timeend = 0 OR s.timeend >= :now2)
          ORDER BY s.timecreated DESC";
    
    $params = ['now1' => $now, 'now2' => $now];
    
    return $DB->get_records_sql($sql, $params);
}

/**
 * Get surveys available to a student (system-wide surveys).
 *
 * @param int $userid The user ID.
 * @return array Array of survey records.
 */
function local_survey_get_student_surveys($userid) {
    // For system-wide surveys, return all active surveys.
    return local_survey_get_all_active_surveys();
}

/**
 * Get all surveys (for admin).
 *
 * @return array Array of survey records.
 */
function local_survey_get_all_surveys() {
    global $DB;
    
    $sql = "SELECT s.*,
                   (SELECT COUNT(DISTINCT userid) FROM {local_survey_answers} a WHERE a.surveyid = s.id) as responsecount
              FROM {local_survey_surveys} s
          ORDER BY s.timecreated DESC";
    
    return $DB->get_records_sql($sql);
}

/**
 * Create a new survey.
 *
 * @param object $data Survey data.
 * @return int The new survey ID.
 */
function local_survey_create_survey($data) {
    global $DB, $USER;
    
    $now = time();
    
    $survey = new stdClass();
    $survey->course = $data->course ?? 0;
    $survey->name = $data->name;
    $survey->intro = $data->intro ?? '';
    $survey->timestart = $data->timestart ?? 0;
    $survey->timeend = $data->timeend ?? 0;
    $survey->timecreated = $now;
    $survey->timemodified = $now;
    
    $surveyid = $DB->insert_record('local_survey_surveys', $survey);
    
    // Trigger event.
    $event = \local_survey\event\survey_created::create([
        'objectid' => $surveyid,
        'context' => context_system::instance(),
        'other' => ['name' => $survey->name],
    ]);
    $event->trigger();
    
    return $surveyid;
}

/**
 * Update an existing survey.
 *
 * @param object $data Survey data with id property.
 * @return bool True on success.
 */
function local_survey_update_survey($data) {
    global $DB;
    
    $survey = $DB->get_record('local_survey_surveys', ['id' => $data->id], '*', MUST_EXIST);
    
    $survey->name = $data->name;
    $survey->intro = $data->intro ?? '';
    $survey->timestart = $data->timestart ?? 0;
    $survey->timeend = $data->timeend ?? 0;
    $survey->timemodified = time();
    
    $result = $DB->update_record('local_survey_surveys', $survey);
    
    // Trigger event.
    $event = \local_survey\event\survey_updated::create([
        'objectid' => $survey->id,
        'context' => context_system::instance(),
        'other' => ['name' => $survey->name],
    ]);
    $event->trigger();
    
    return $result;
}

/**
 * Delete a survey and all its questions and answers.
 *
 * @param int $surveyid The survey ID.
 * @return bool True on success.
 */
function local_survey_delete_survey($surveyid) {
    global $DB;
    
    $survey = $DB->get_record('local_survey_surveys', ['id' => $surveyid], '*', MUST_EXIST);
    
    // Delete answers first.
    $DB->delete_records('local_survey_answers', ['surveyid' => $surveyid]);
    
    // Delete questions.
    $DB->delete_records('local_survey_questions', ['surveyid' => $surveyid]);
    
    // Delete survey.
    $DB->delete_records('local_survey_surveys', ['id' => $surveyid]);
    
    // Trigger event.
    $event = \local_survey\event\survey_deleted::create([
        'objectid' => $surveyid,
        'context' => context_system::instance(),
        'other' => ['name' => $survey->name],
    ]);
    $event->trigger();
    
    return true;
}

/**
 * Save a question for a survey.
 *
 * @param int $surveyid The survey ID.
 * @param object $questiondata Question data.
 * @return int The question ID.
 */
function local_survey_save_question($surveyid, $questiondata) {
    global $DB;
    
    $question = new stdClass();
    $question->surveyid = $surveyid;
    $question->type = $questiondata->type;
    $question->name = $questiondata->name;
    
    // Store options as JSON for single/multiple choice types.
    if (in_array($questiondata->type, ['single', 'multiple']) && !empty($questiondata->options)) {
        $question->options = json_encode($questiondata->options);
    } else {
        $question->options = null;
    }
    
    $question->timemodified = time();
    
    if (!empty($questiondata->id)) {
        $question->id = $questiondata->id;
        $DB->update_record('local_survey_questions', $question);
        return $question->id;
    } else {
        return $DB->insert_record('local_survey_questions', $question);
    }
}

/**
 * Delete a question.
 *
 * @param int $questionid The question ID.
 * @return bool True on success.
 */
function local_survey_delete_question($questionid) {
    global $DB;
    
    // Delete answers for this question.
    $DB->delete_records('local_survey_answers', ['questionid' => $questionid]);
    
    // Delete the question.
    return $DB->delete_records('local_survey_questions', ['id' => $questionid]);
}

/**
 * Save user answers for a survey.
 *
 * @param int $surveyid The survey ID.
 * @param int $userid The user ID.
 * @param array $answers Array of answers (questionid => answer).
 * @return bool True on success.
 */
function local_survey_save_answers($surveyid, $userid, $answers) {
    global $DB;
    
    $now = time();
    
    foreach ($answers as $questionid => $answer) {
        $record = new stdClass();
        $record->surveyid = $surveyid;
        $record->questionid = $questionid;
        $record->userid = $userid;
        
        // For multiple choice, store as JSON array.
        if (is_array($answer)) {
            $record->answer = json_encode($answer);
        } else {
            $record->answer = $answer;
        }
        
        $record->timecreated = $now;
        
        $DB->insert_record('local_survey_answers', $record);
    }
    
    // Trigger event.
    $survey = $DB->get_record('local_survey_surveys', ['id' => $surveyid]);
    $event = \local_survey\event\survey_submitted::create([
        'objectid' => $surveyid,
        'context' => context_system::instance(),
        'relateduserid' => $userid,
        'other' => ['name' => $survey->name],
    ]);
    $event->trigger();
    
    return true;
}

/**
 * Get all answers for a survey.
 *
 * @param int $surveyid The survey ID.
 * @return array Array of answer records.
 */
function local_survey_get_answers($surveyid) {
    global $DB;
    return $DB->get_records('local_survey_answers', ['surveyid' => $surveyid]);
}

/**
 * Get answers for a specific question.
 *
 * @param int $questionid The question ID.
 * @return array Array of answer records.
 */
function local_survey_get_question_answers($questionid) {
    global $DB;
    return $DB->get_records('local_survey_answers', ['questionid' => $questionid]);
}

/**
 * Get response count for a survey.
 *
 * @param int $surveyid The survey ID.
 * @return int Number of unique respondents.
 */
function local_survey_get_response_count($surveyid) {
    global $DB;
    return $DB->count_records_sql(
        "SELECT COUNT(DISTINCT userid) FROM {local_survey_answers} WHERE surveyid = ?",
        [$surveyid]
    );
}

/**
 * Get question statistics for a survey.
 *
 * @param int $surveyid The survey ID.
 * @return array Array of statistics per question.
 */
function local_survey_get_question_statistics($surveyid) {
    global $DB;
    
    $questions = local_survey_get_questions($surveyid);
    $stats = [];
    
    foreach ($questions as $question) {
        $answers = local_survey_get_question_answers($question->id);
        
        // For percentage calculation, count unique users who answered this question.
        $uniqueusers = [];
        foreach ($answers as $answer) {
            $uniqueusers[$answer->userid] = true;
        }
        $respondents = count($uniqueusers);
        
        $stat = new stdClass();
        $stat->question = $question;
        $stat->total = $respondents;
        $stat->responses = [];
        
        if ($question->type === 'single' || $question->type === 'multiple') {
            $options = json_decode($question->options, true) ?? [];
            $counts = array_fill_keys($options, 0);
            
            foreach ($answers as $answer) {
                if ($question->type === 'single') {
                    // For single choice, count each user's answer once.
                    // If a user selected multiple options (invalid), only count first one.
                    $selected = $answer->answer;
                    if (isset($counts[$selected])) {
                        $counts[$selected]++;
                    }
                } else {
                    // Multiple choice - answer is JSON array.
                    $selected = json_decode($answer->answer, true) ?? [];
                    foreach ($selected as $option) {
                        if (isset($counts[$option])) {
                            $counts[$option]++;
                        }
                    }
                }
            }
            
            foreach ($options as $option) {
                $responsestat = new stdClass();
                $responsestat->option = $option;
                $responsestat->count = $counts[$option];
                // For multiple choice, percentage can exceed 100%
                // For single choice, percentage is based on respondents
                if ($question->type === 'multiple') {
                    // For multiple, calculate percentage based on total answers (not unique users)
                    $responsestat->percentage = $respondents > 0 ? round(($counts[$option] / $respondents) * 100, 1) : 0;
                } else {
                    $responsestat->percentage = $respondents > 0 ? round(($counts[$option] / $respondents) * 100, 1) : 0;
                }
                $stat->responses[] = $responsestat;
            }
        } else {
            // Text questions - collect all text answers.
            foreach ($answers as $answer) {
                $stat->responses[] = $answer->answer;
            }
        }
        
        $stats[] = $stat;
    }
    
    return $stats;
}

/**
 * Get the status of a survey for a user.
 *
 * @param object $survey The survey object.
 * @param int $userid The user ID.
 * @return string Status string: 'completed', 'available', 'notstarted', 'expired'.
 */
function local_survey_get_status($survey, $userid) {
    $now = time();
    
    if (local_survey_has_submitted($survey->id, $userid)) {
        return 'completed';
    }
    
    if ($survey->timestart > 0 && $now < $survey->timestart) {
        return 'notstarted';
    }
    
    if ($survey->timeend > 0 && $now > $survey->timeend) {
        return 'expired';
    }
    
    return 'available';
}

/**
 * Extend navigation for the plugin.
 *
 * @param global_navigation $navigation The navigation object.
 */
function local_survey_extend_navigation(global_navigation $navigation) {
    global $PAGE, $USER;
    
    // Only show to logged in users.
    if (!isloggedin() || isguestuser()) {
        return;
    }
    
    // Check if user can view surveys.
    $systemcontext = context_system::instance();
    if (!has_capability('local/survey:view', $systemcontext)) {
        return;
    }
    
    // Add main node.
    $url = new moodle_url('/local/survey/index.php');
    $node = navigation_node::create(
        get_string('pluginname', 'local_survey'),
        $url,
        navigation_node::TYPE_CUSTOM,
        null,
        'local_survey',
        new pix_icon('i/survey', '')
    );
    
    if ($node) {
        $navigation->add_node($node);
    }
}

/**
 * Get the question type display name.
 *
 * @param string $type The question type.
 * @return string The display name.
 */
function local_survey_get_question_type_name($type) {
    $types = [
        'single' => get_string('questiontype_single', 'local_survey'),
        'multiple' => get_string('questiontype_multiple', 'local_survey'),
        'text' => get_string('questiontype_text', 'local_survey'),
    ];
    
    return $types[$type] ?? $type;
}

/**
 * Serves the plugin files.
 *
 * @param stdClass $course Course object
 * @param stdClass $cm Course module object
 * @param context $context Context
 * @param string $filearea File area
 * @param array $args Extra arguments
 * @param bool $forcedownload Whether to force download
 * @param array $options Additional options
 * @return bool False if file not found
 */
function local_survey_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    return false;
}


