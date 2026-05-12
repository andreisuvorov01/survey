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
 * Admin page - displays all surveys with management options.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_once($CFG->libdir . '/tablelib.php');
require_once($CFG->dirroot . '/local/survey/lib.php');

// Require login.
require_login();

// Set up page context.
$systemcontext = context_system::instance();
$PAGE->set_context($systemcontext);
$PAGE->set_url('/local/survey/admin/index.php');
$PAGE->set_title(get_string('adminpagetitle', 'local_survey'));
$PAGE->set_heading(get_string('adminpagetitle', 'local_survey'));

// Check capability - must be site admin or have manage capability.
if (!is_siteadmin() && !has_capability('local/survey:manage', $systemcontext)) {
    throw new moodle_exception('accessdenied', 'local_survey');
}

// Handle delete action.
$delete = optional_param('delete', 0, PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

if ($delete) {
    $survey = $DB->get_record('local_survey_surveys', ['id' => $delete], '*', MUST_EXIST);
    
    if ($confirm && confirm_sesskey()) {
        // Delete the survey.
        local_survey_delete_survey($delete);
        redirect(new moodle_url('/local/survey/admin/index.php'), 
            get_string('deletesuccess', 'local_survey'), 
            null, 
            \core\output\notification::NOTIFY_SUCCESS);
    } else {
        // Show confirmation page.
        echo $OUTPUT->header();
        echo $OUTPUT->heading(get_string('deletesurvey', 'local_survey'));
        
        $confirmurl = new moodle_url('/local/survey/admin/index.php', 
            ['delete' => $delete, 'confirm' => 1, 'sesskey' => sesskey()]);
        $cancelurl = new moodle_url('/local/survey/admin/index.php');
        
        echo $OUTPUT->confirm(
            get_string('confirmdelete', 'local_survey') . '<br><br>' . format_string($survey->name),
            $confirmurl,
            $cancelurl
        );
        echo $OUTPUT->footer();
        exit;
    }
}

// Get all surveys.
$surveys = local_survey_get_all_surveys();

// Start output.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('allsurveys', 'local_survey'));

// Add "Create new survey" button.
$createurl = new moodle_url('/local/survey/edit.php');
echo html_writer::link($createurl, get_string('createsurvey', 'local_survey'), 
    ['class' => 'btn btn-primary mb-3']);

// Link back to student page.
$studenturl = new moodle_url('/local/survey/index.php');
echo html_writer::link($studenturl, get_string('surveys', 'local_survey'), 
    ['class' => 'btn btn-secondary mb-3 ml-2']);

if (empty($surveys)) {
    // No surveys.
    echo $OUTPUT->notification(get_string('nosurveys', 'local_survey'), 'info');
} else {
    // Create table.
    $table = new flexible_table('local_survey_admin_list');
    $table->define_columns([
        'id',
        'name',
        'timestart',
        'timeend',
        'responses',
        'actions'
    ]);
    $table->define_headers([
        'ID',
        get_string('surveynameheader', 'local_survey'),
        get_string('startdateheader', 'local_survey'),
        get_string('enddateheader', 'local_survey'),
        get_string('responsesheader', 'local_survey'),
        get_string('actionsheader', 'local_survey')
    ]);
    $table->define_baseurl($PAGE->url);
    $table->set_attribute('class', 'generaltable table table-striped');
    $table->setup();

    // Add data to table.
    foreach ($surveys as $survey) {
        $row = [];
        
        // ID.
        $row[] = $survey->id;
        
        // Survey name.
        $row[] = format_string($survey->name);
        
        // Start date.
        if ($survey->timestart > 0) {
            $row[] = userdate($survey->timestart, get_string('strftimedatetime', 'langconfig'));
        } else {
            $row[] = '-';
        }
        
        // End date.
        if ($survey->timeend > 0) {
            $row[] = userdate($survey->timeend, get_string('strftimedatetime', 'langconfig'));
        } else {
            $row[] = '-';
        }
        
        // Response count.
        $row[] = $survey->responsecount ?? 0;
        
        // Actions.
        $actions = [];
        
        // Edit link.
        $editurl = new moodle_url('/local/survey/edit.php', ['id' => $survey->id]);
        $actions[] = html_writer::link($editurl, 
            $OUTPUT->pix_icon('t/edit', get_string('editsurvey', 'local_survey')),
            ['title' => get_string('editsurvey', 'local_survey')]);
        
        // Results link.
        $resultsurl = new moodle_url('/local/survey/results.php', ['id' => $survey->id]);
        $actions[] = html_writer::link($resultsurl, 
            $OUTPUT->pix_icon('t/preview', get_string('viewresults', 'local_survey')),
            ['title' => get_string('viewresults', 'local_survey')]);
        
        // Delete link.
        $deleteurl = new moodle_url('/local/survey/admin/index.php', ['delete' => $survey->id]);
        $actions[] = html_writer::link($deleteurl, 
            $OUTPUT->pix_icon('t/delete', get_string('deletesurvey', 'local_survey')),
            ['title' => get_string('deletesurvey', 'local_survey')]);
        
        $row[] = implode(' ', $actions);
        
        $table->add_data($row);
    }
    
    $table->finish_output();
}

echo $OUTPUT->footer();
