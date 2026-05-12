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
 * Student page - displays list of available surveys.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->libdir . '/tablelib.php');
require_once($CFG->dirroot . '/local/survey/lib.php');

// Require login.
require_login(null, false);

// Set up page context.
$systemcontext = context_system::instance();
$PAGE->set_context($systemcontext);
$PAGE->set_url('/local/survey/index.php');
$PAGE->set_title(get_string('pluginname', 'local_survey'));
$PAGE->set_heading(get_string('pluginname', 'local_survey'));

// Check capability.
require_capability('local/survey:view', $systemcontext);

// Get surveys available to this user (system-wide).
$surveys = local_survey_get_student_surveys($USER->id);

// Start output.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('surveylist', 'local_survey'));

if (empty($surveys)) {
    // No surveys available.
    echo $OUTPUT->notification(get_string('nosurveys', 'local_survey'), 'info');
} else {
    // Create table.
    $table = new flexible_table('local_survey_student_list');
    $table->define_columns([
        'name',
        'timestart',
        'timeend',
        'status',
        'actions'
    ]);
    $table->define_headers([
        get_string('surveynameheader', 'local_survey'),
        get_string('startdateheader', 'local_survey'),
        get_string('enddateheader', 'local_survey'),
        get_string('statusheader', 'local_survey'),
        get_string('actionsheader', 'local_survey')
    ]);
    $table->define_baseurl($PAGE->url);
    $table->set_attribute('class', 'generaltable table table-striped');
    $table->setup();

    // Add data to table.
    foreach ($surveys as $survey) {
        $row = [];
        
        // Survey name.
        $row[] = format_string($survey->name);
        
        // Start date.
        if ($survey->timestart > 0) {
            $row[] = userdate($survey->timestart, get_string('strftimedatetime', 'langconfig'));
        } else {
            $row[] = get_string('available', 'local_survey');
        }
        
        // End date.
        if ($survey->timeend > 0) {
            $row[] = userdate($survey->timeend, get_string('strftimedatetime', 'langconfig'));
        } else {
            $row[] = '-';
        }
        
        // Status.
        $status = local_survey_get_status($survey, $USER->id);
        switch ($status) {
            case 'completed':
                $statusstr = html_writer::tag('span', get_string('status_completed', 'local_survey'), 
                    ['class' => 'badge badge-success']);
                break;
            case 'available':
                $statusstr = html_writer::tag('span', get_string('status_available', 'local_survey'), 
                    ['class' => 'badge badge-info']);
                break;
            case 'notstarted':
                $statusstr = html_writer::tag('span', get_string('status_notstarted', 'local_survey'), 
                    ['class' => 'badge badge-warning']);
                break;
            case 'expired':
                $statusstr = html_writer::tag('span', get_string('status_expired', 'local_survey'), 
                    ['class' => 'badge badge-secondary']);
                break;
            default:
                $statusstr = $status;
        }
        $row[] = $statusstr;
        
        // Actions.
        if ($status === 'available') {
            $viewurl = new moodle_url('/local/survey/view.php', ['id' => $survey->id]);
            $row[] = html_writer::link($viewurl, get_string('takesurvey', 'local_survey'), 
                ['class' => 'btn btn-primary btn-sm']);
        } else {
            $row[] = '-';
        }
        
        $table->add_data($row);
    }
    
    $table->finish_output();
}

echo $OUTPUT->footer();
