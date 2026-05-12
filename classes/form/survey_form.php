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
 * Survey form class for creating/editing surveys.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_survey\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form class for creating and editing surveys.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class survey_form extends \moodleform {

    /**
     * Form definition.
     */
    public function definition() {
        global $DB, $USER;

        $mform = $this->_form;
        
        // Get custom data.
        $survey = $this->_customdata['survey'] ?? null;
        $questions = $this->_customdata['questions'] ?? [];

        // Hidden field for survey ID (when editing).
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        // Surveys are system-wide (university level), no course selection needed.
        $mform->addElement('hidden', 'course', 0);
        $mform->setType('course', PARAM_INT);

        // Survey name.
        $mform->addElement('text', 'name', get_string('surveyname', 'local_survey'), 
            ['size' => 64, 'maxlength' => 255]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addHelpButton('name', 'surveyname', 'local_survey');
        $mform->addRule('name', null, 'required', null, 'client');

        // Survey description.
        $mform->addElement('editor', 'intro', get_string('surveyintro', 'local_survey'), 
            ['rows' => 10, 'cols' => 60]);
        $mform->setType('intro', PARAM_RAW);
        $mform->addHelpButton('intro', 'surveyintro', 'local_survey');

        // Start date.
        $mform->addElement('date_time_selector', 'timestart', get_string('timestart', 'local_survey'), 
            ['optional' => true]);
        $mform->addHelpButton('timestart', 'timestart', 'local_survey');

        // End date.
        $mform->addElement('date_time_selector', 'timeend', get_string('timeend', 'local_survey'), 
            ['optional' => true]);
        $mform->addHelpButton('timeend', 'timeend', 'local_survey');

        // Questions section header.
        $mform->addElement('header', 'questionsheader', get_string('questions', 'local_survey'));

        // Container for questions - JavaScript will add/remove questions here.
        $mform->addElement('html', '<div id="questions-container">');

        // Add questions using Moodle form elements (so they get submitted).
        // We always add at least one question (empty) for new surveys.
        if (empty($questions)) {
            // For new surveys, add one empty question.
            $this->add_question_elements($mform, 0);
        } else {
            // For editing, add existing questions.
            foreach ($questions as $index => $question) {
                $this->add_question_elements($mform, $index, $question);
            }
        }

        $mform->addElement('html', '</div>');

        // Hidden field to track question count.
        $mform->addElement('hidden', 'questioncount', count($questions) > 0 ? count($questions) : 1);
        $mform->setType('questioncount', PARAM_INT);

        // Button to add question (will be handled by JavaScript).
        $mform->addElement('html', '<button type="button" id="add-question-btn" class="btn btn-secondary" style="margin-bottom: 1rem;">' . 
            get_string('addquestion', 'local_survey') . '</button>');

        // Action buttons.
        $this->add_action_buttons(true, get_string('savechanges', 'local_survey'));
    }

    /**
     * Add question elements to the form using Moodle Form API.
     *
     * @param MoodleQuickForm $mform The form object.
     * @param int $index The question index.
     * @param object|null $question Existing question data (if editing).
     */
    protected function add_question_elements(&$mform, $index, $question = null) {
        $prefix = "question_{$index}_";
        
        // Get default values.
        $defaultname = '';
        $defaulttype = 'single';
        if ($question) {
            $defaultname = $question->name ?? '';
            $defaulttype = $question->type ?? 'single';
        }
        
        // Build complete HTML for the question block.
        $html = '<div class="question-item card mb-3 p-3" data-question-index="' . $index . '" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 4px;">';
        
        // Question text field.
        $html .= '<div class="mb-2">';
        $html .= '<label for="id_' . $prefix . 'name" class="d-block mb-1">' . get_string('questiontext', 'local_survey') . '</label>';
        $html .= '<input type="text" name="' . $prefix . 'name" id="id_' . $prefix . 'name" ';
        $html .= 'class="form-control question-text-input" size="64" placeholder="' . get_string('questiontextplaceholder', 'local_survey') . '" ';
        $html .= 'value="' . s($defaultname) . '">';
        $html .= '</div>';
        
        // Question type select.
        $types = [
            'single' => get_string('questiontype_single', 'local_survey'),
            'multiple' => get_string('questiontype_multiple', 'local_survey'),
            'text' => get_string('questiontype_text', 'local_survey'),
        ];
        $optionshtml = '';
        foreach ($types as $type => $label) {
            $selected = ($type === $defaulttype) ? ' selected' : '';
            $optionshtml .= '<option value="' . $type . '"' . $selected . '>' . $label . '</option>';
        }
        $html .= '<div class="mb-2">';
        $html .= '<label for="id_' . $prefix . 'type" class="d-block mb-1">' . get_string('questiontype', 'local_survey') . '</label>';
        $html .= '<select name="' . $prefix . 'type" id="id_' . $prefix . 'type" class="form-control question-type-select">';
        $html .= $optionshtml;
        $html .= '</select>';
        $html .= '</div>';
        
        // Options container.
        $html .= '<div class="options-container mb-2" data-question-index="' . $index . '"' . 
                 ($defaulttype === 'text' ? ' style="display:none;"' : '') . '>';
        
        // Add options.
        if ($question && in_array($question->type ?? '', ['single', 'multiple'])) {
            $optionsdata = $question->options ?? [];
            // Options might be already an array or a JSON string
            if (is_array($optionsdata)) {
                $options = $optionsdata;
            } else {
                $options = json_decode($optionsdata, true) ?? [];
            }
        } else {
            $options = [''];
        }
        
        foreach ($options as $optindex => $option) {
            $optprefix = $prefix . 'option_' . $optindex . '_';
            $html .= '<div class="option-item mb-2 d-flex align-items-center" style="gap: 0.5rem;">';
            $html .= '<input type="text" name="' . $optprefix . 'value" ';
            $html .= 'class="form-control option-input" placeholder="' . get_string('optionplaceholder', 'local_survey') . '" ';
            $html .= 'value="' . s($option) . '">';
            $html .= '<button type="button" class="delete-option-btn" style="background: linear-gradient(135deg, #dc2626, #b91c1c); border: none; color: white; font-weight: 700; width: 32px; height: 32px; padding: 0; border-radius: 6px; cursor: pointer; font-size: 1.2rem;">&times;</button>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        
        // Add option button and delete question button.
        $html .= '<div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">';
        $html .= '<button type="button" class="btn btn-sm btn-outline-secondary add-option-btn" data-question-index="' . $index . '">';
        $html .= get_string('addoption', 'local_survey') . '</button>';
        $html .= '<button type="button" class="btn btn-sm btn-danger delete-question-btn" style="background: linear-gradient(135deg, #dc2626, #b91c1c); border: none; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 6px; transition: all 0.2s;">';
        $html .= '🗑 ' . get_string('deletequestion', 'local_survey') . '</button>';
        $html .= '</div>';
        
        // Close container.
        $html .= '</div>';
        
        $mform->addElement('html', $html);
        
        // Add hidden element to track question presence.
        $mform->addElement('hidden', $prefix . 'present', 1);
        $mform->setType($prefix . 'present', PARAM_INT);
    }

    /**
     * Form validation.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array Array of errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        
        // Validate dates.
        if (!empty($data['timestart']) && !empty($data['timeend'])) {
            if ($data['timestart'] >= $data['timeend']) {
                $errors['timeend'] = get_string('error:endbeforestart', 'local_survey');
            }
        }
        
        // Get raw submitted data for questions since they are rendered as static HTML.
        $rawdata = data_submitted();
        $alldata = array_merge((array)$data, (array)$rawdata);
        
        // Validate that at least one question has text.
        $hasvalidquestions = false;
        
        foreach ($alldata as $key => $value) {
            if (preg_match('/^question_(\d+)_name$/', $key, $matches)) {
                if (!empty(trim($value))) {
                    $hasvalidquestions = true;
                    break;
                }
            }
        }
        
        if (!$hasvalidquestions) {
            $errors['name'] = get_string('atleastonequestion', 'local_survey');
        }
        
        return $errors;
    }

    /**
     * Get questions data from form submission.
     *
     * @param array $data Submitted form data.
     * @return array Array of question data.
     */
    public static function get_questions_from_data($data) {
        $questions = [];
        
        // Find all question indices.
        $questionindices = [];
        foreach ($data as $key => $value) {
            if (preg_match('/^question_(\d+)_name$/', $key, $matches)) {
                $questionindices[] = (int)$matches[1];
            }
        }
        
        $questionindices = array_unique($questionindices);
        
        foreach ($questionindices as $index) {
            $namekey = "question_{$index}_name";
            $typekey = "question_{$index}_type";
            
            if (empty($data[$namekey])) {
                continue;
            }
            
            $question = [
                'name' => $data[$namekey],
                'type' => $data[$typekey] ?? 'text',
                'options' => [],
            ];
            
            // Extract options for choice questions.
            if (in_array($question['type'], ['single', 'multiple'])) {
                $options = [];
                foreach ($data as $key => $value) {
                    if (preg_match('/^question_' . $index . '_option_(\d+)_value$/', $key, $matches)) {
                        if (!empty(trim($value))) {
                            $options[] = $value;
                        }
                    }
                }
                $question['options'] = $options;
            }
            
            $questions[] = $question;
        }
        
        return $questions;
    }
}
