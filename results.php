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
 * Results page - displays survey results and statistics.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/local/survey/lib.php');

// Get parameters.
$id = required_param('id', PARAM_INT);

// Require login.
require_login();

// Get survey.
$survey = local_survey_get_survey($id);
if (!$survey) {
    throw new moodle_exception('surveynotfound', 'local_survey');
}

// Set up system context.
$systemcontext = context_system::instance();
$PAGE->set_context($systemcontext);
$PAGE->set_url('/local/survey/results.php', ['id' => $id]);
$PAGE->set_title(get_string('surveyresults', 'local_survey') . ': ' . format_string($survey->name));
$PAGE->set_heading(get_string('surveyresults', 'local_survey'));

// Check capability.
if (!has_capability('local/survey:viewreports', $systemcontext) && !is_siteadmin()) {
    throw new moodle_exception('accessdenied', 'local_survey');
}

// Get statistics.
$stats = local_survey_get_question_statistics($survey->id);
$responsecount = local_survey_get_response_count($survey->id);

// Start output.
echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($survey->name));

// Display survey intro.
if (!empty($survey->intro)) {
    echo html_writer::div(format_text($survey->intro), 'survey-intro mb-4 p-3 bg-light rounded');
}

// Display total respondents.
echo html_writer::tag('p', get_string('totalrespondents', 'local_survey', $responsecount), 
    ['class' => 'total-respondents mb-4 font-weight-bold lead']);

if (empty($stats)) {
    echo $OUTPUT->notification(get_string('noresponses', 'local_survey'), 'info');
} else {
    // Display statistics for each question.
    foreach ($stats as $stat) {
        echo html_writer::start_div('question-results mb-4 p-3 border rounded bg-white');
        
        // Question text.
        echo html_writer::tag('h5', format_string($stat->question->name), ['class' => 'question-text mb-3 font-weight-bold']);
        
        // Question type.
        $typename = local_survey_get_question_type_name($stat->question->type);
        echo html_writer::tag('p', get_string('questiontype', 'local_survey') . ': ' . $typename, 
            ['class' => 'question-type text-muted mb-3']);
        
        if ($stat->question->type === 'single' || $stat->question->type === 'multiple') {
            // Choice questions - display table.
            if (!empty($stat->responses)) {
                $table = new html_table();
                $table->head = [
                    get_string('optionheader', 'local_survey'),
                    get_string('countheader', 'local_survey'),
                    get_string('percentageheader', 'local_survey')
                ];
                $table->attributes['class'] = 'table table-striped table-bordered';
                
                foreach ($stat->responses as $response) {
                    $row = new html_table_row([
                        format_string($response->option),
                        $response->count,
                        $response->percentage . '%'
                    ]);
                    $table->data[] = $row;
                }
                
                echo html_writer::table($table);
            }
        } else {
            // Text questions - display list of answers.
            echo html_writer::tag('h6', get_string('textanswers', 'local_survey'), ['class' => 'mb-3']);
            
            if (!empty($stat->responses)) {
                echo html_writer::start_tag('ul', ['class' => 'list-group']);
                foreach ($stat->responses as $response) {
                    echo html_writer::tag('li', format_string($response), 
                        ['class' => 'list-group-item']);
                }
                echo html_writer::end_tag('ul');
            } else {
                echo html_writer::tag('p', get_string('noanswers', 'local_survey'), 
                    ['class' => 'text-muted']);
            }
        }
        
        echo html_writer::end_div();
    }
}

// Back button.
$backurl = new moodle_url('/local/survey/admin/index.php');
echo html_writer::link($backurl, get_string('back', 'local_survey'), ['class' => 'btn btn-secondary mt-3']);

echo $OUTPUT->footer();
