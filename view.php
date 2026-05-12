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
 * Take survey page - displays survey questions for user to answer.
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
$PAGE->set_url('/local/survey/view.php', ['id' => $id]);
$PAGE->set_title(format_string($survey->name));
$PAGE->set_heading(format_string($survey->name));

// Check capability.
require_capability('local/survey:submit', $systemcontext);

// Check if survey is active.
if (!local_survey_is_active($survey)) {
    throw new moodle_exception('surveynotavailable', 'local_survey');
}

// Check if user has already submitted.
if (local_survey_has_submitted($survey->id, $USER->id)) {
    redirect(
        new moodle_url('/local/survey/index.php'),
        get_string('alreadycompleted', 'local_survey'),
        null,
        \core\output\notification::NOTIFY_WARNING
    );
}

// Get questions.
$questions = local_survey_get_questions($survey->id);

if (empty($questions)) {
    throw new moodle_exception('noquestions', 'local_survey');
}

// Handle form submission.
if (data_submitted() && confirm_sesskey()) {
    $answers = [];
    
    foreach ($questions as $question) {
        $fieldname = 'question_' . $question->id;
        
        if ($question->type === 'multiple') {
            // Multiple choice - can be array.
            $answer = optional_param_array($fieldname, [], PARAM_TEXT);
        } else {
            $answer = optional_param($fieldname, '', PARAM_TEXT);
        }
        
        // Validate that required fields are filled.
        if (empty($answer) && $question->type !== 'text') {
            continue;
        }
        
        $answers[$question->id] = $answer;
    }
    
    // Save answers.
    if (!empty($answers)) {
        local_survey_save_answers($survey->id, $USER->id, $answers);
        
        redirect(
            new moodle_url('/local/survey/index.php'),
            get_string('submitsuccess', 'local_survey'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
}

// Start output.
echo $OUTPUT->header();

// Survey header card.
echo html_writer::start_div('survey-card mb-4');
echo html_writer::start_div('survey-card-header' . (empty(trim($survey->intro)) ? ' survey-card-header--no-intro' : ''));
echo html_writer::tag('h3', format_string($survey->name));
echo html_writer::end_div();

// Display survey intro only if not empty.
if (!empty(trim($survey->intro))) {
    echo html_writer::start_div('survey-card-body');
    echo html_writer::div(format_text($survey->intro), 'survey-intro');
    echo html_writer::end_div(); // End card body
}

echo html_writer::end_div(); // End card

// Start form.
echo html_writer::start_tag('form', [
    'method' => 'post',
    'action' => $PAGE->url->out(false),
    'class' => 'survey-form'
]);

echo html_writer::empty_tag('input', [
    'type' => 'hidden',
    'name' => 'sesskey',
    'value' => sesskey()
]);

// Display questions.
$questionnumber = 1;
foreach ($questions as $question) {
    echo html_writer::start_div('question-block');
    
    // Question header with number and text.
    echo html_writer::start_div('d-flex align-items-center mb-3');
    echo html_writer::span($questionnumber, 'question-block__number');
    echo html_writer::tag('h5', format_string($question->name), ['class' => 'question-block__text mb-0']);
    echo html_writer::end_div();
    
    // Question type badge.
    $typename = local_survey_get_question_type_name($question->type);
    echo html_writer::span($typename, 'question-block__type');
    
    $fieldname = 'question_' . $question->id;
    
    switch ($question->type) {
        case 'single':
            // Single choice - radio buttons wrapped in labels.
            $options = json_decode($question->options, true) ?? [];
            foreach ($options as $index => $option) {
                $radioid = $fieldname . '_' . $index;
                // Use label wrapping to make entire area clickable
                echo '<label for="' . $radioid . '" class="answer-option">';
                echo html_writer::empty_tag('input', [
                    'type' => 'radio',
                    'name' => $fieldname,
                    'id' => $radioid,
                    'value' => $option,
                    'class' => 'mr-2'
                ]);
                echo $option;
                echo '</label>';
            }
            break;
            
        case 'multiple':
            // Multiple choice - checkboxes wrapped in labels.
            $options = json_decode($question->options, true) ?? [];
            echo html_writer::tag('p', get_string('multiple_select_hint', 'local_survey'), 
                ['class' => 'text-muted small mb-2']);
            foreach ($options as $index => $option) {
                $checkboxid = $fieldname . '_' . $index;
                // Use label wrapping to make entire area clickable
                echo '<label for="' . $checkboxid . '" class="answer-option">';
                echo html_writer::empty_tag('input', [
                    'type' => 'checkbox',
                    'name' => $fieldname . '[]',
                    'id' => $checkboxid,
                    'value' => $option,
                    'class' => 'mr-2'
                ]);
                echo $option;
                echo '</label>';
            }
            break;
            
        case 'text':
            // Text answer - textarea.
            echo html_writer::tag('textarea', '', [
                'name' => $fieldname,
                'id' => $fieldname,
                'rows' => 5,
                'class' => 'form-control',
                'placeholder' => get_string('text_answer_placeholder', 'local_survey')
            ]);
            break;
    }
    
    echo html_writer::end_div(); // End question-block
    $questionnumber++;
}

// Submit button.
echo html_writer::start_div('survey-form__actions mt-4 d-flex gap-2');
echo html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('submit_survey', 'local_survey'),
    'class' => 'btn btn-survey-primary btn-lg'
]);

// Back link.
$backurl = new moodle_url('/local/survey/index.php');
echo html_writer::link($backurl, get_string('back', 'local_survey'), ['class' => 'btn btn-survey-outline btn-lg']);
echo html_writer::end_div();

echo html_writer::end_tag('form');

echo $OUTPUT->footer();
