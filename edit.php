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
 * Create/edit survey page.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('classes/form/survey_form.php');
require_once($CFG->dirroot . '/local/survey/lib.php');

// Get parameters.
$id = optional_param('id', 0, PARAM_INT);

// Require login.
require_login();

// Set up system context.
$systemcontext = context_system::instance();
$PAGE->set_context($systemcontext);
$PAGE->set_url('/local/survey/edit.php', ['id' => $id]);
$PAGE->set_title($id ? get_string('editsurvey', 'local_survey') : get_string('createsurvey', 'local_survey'));
$PAGE->set_heading($id ? get_string('editsurvey', 'local_survey') : get_string('createsurvey', 'local_survey'));

// Check capability.
if (!is_siteadmin() && !has_capability('local/survey:manage', $systemcontext)) {
    throw new moodle_exception('accessdenied', 'local_survey');
}

// Load survey if editing.
$survey = null;
if ($id) {
    $survey = local_survey_get_survey($id);
    if (!$survey) {
        throw new moodle_exception('surveynotfound', 'local_survey');
    }
}

// Load existing questions.
$existingquestions = [];
if ($survey) {
    $existingquestionsraw = local_survey_get_questions($survey->id);
    foreach ($existingquestionsraw as $q) {
        $q->options = json_decode($q->options, true) ?? [];
        $existingquestions[] = $q;
    }
}

// Prepare form data.
$formdata = new stdClass();
if ($survey) {
    $formdata->id = $survey->id;
    $formdata->course = $survey->course;
    $formdata->name = $survey->name;
    $formdata->intro = $survey->intro;
    $formdata->timestart = $survey->timestart;
    $formdata->timeend = $survey->timeend;
} else {
    $formdata->course = 0;
}

// Create form.
$mform = new \local_survey\form\survey_form(null, [
    'survey' => $survey,
    'questions' => $existingquestions,
]);

$mform->set_data($formdata);

// Handle form submission.
if ($mform->is_cancelled()) {
    redirect(new moodle_url('/local/survey/admin/index.php'));
} else if ($data = $mform->get_data()) {
    $surveydata = new stdClass();
    $surveydata->course = 0;
    $surveydata->name = $data->name;
    $surveydata->intro = $data->intro['text'] ?? $data->intro ?? '';
    $surveydata->timestart = $data->timestart ?? 0;
    $surveydata->timeend = $data->timeend ?? 0;
    
    if ($id) {
        $surveydata->id = $id;
        local_survey_update_survey($surveydata);
        $DB->delete_records('local_survey_questions', ['surveyid' => $id]);
        $surveyid = $id;
    } else {
        $surveyid = local_survey_create_survey($surveydata);
    }
    
    // Use raw POST data for questions since they are rendered as static HTML.
    $rawdata = data_submitted();
    $questions = \local_survey\form\survey_form::get_questions_from_data((array)$rawdata);
    
    foreach ($questions as $questiondata) {
        $question = new stdClass();
        $question->type = $questiondata['type'];
        $question->name = $questiondata['name'];
        
        if (in_array($questiondata['type'], ['single', 'multiple']) && !empty($questiondata['options'])) {
            $question->options = $questiondata['options'];
        }
        
        local_survey_save_question($surveyid, $question);
    }
    
    redirect(
        new moodle_url('/local/survey/admin/index.php'),
        get_string('savesuccess', 'local_survey'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Output the page.
$PAGE->requires->js_call_amd('local_survey/dynamic_survey', 'init');
echo $OUTPUT->header();
echo $OUTPUT->heading($id ? get_string('editsurvey', 'local_survey') : get_string('createsurvey', 'local_survey'));

// Display form.
$mform->display();

echo $OUTPUT->footer();
