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
 * Language strings for local_survey plugin.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Surveys';
$string['pluginname_help'] = 'This plugin allows creating and taking surveys with multiple question types.';

// General strings.
$string['survey'] = 'Survey';
$string['surveys'] = 'Surveys';
$string['surveylist'] = 'Available Surveys';
$string['addsurvey'] = 'Add survey';
$string['editsurvey'] = 'Edit survey';
$string['deletesurvey'] = 'Delete survey';
$string['createsurvey'] = 'Create new survey';
$string['managesurveys'] = 'Manage surveys';

// Survey form fields.
$string['surveyname'] = 'Survey name';
$string['surveyname_help'] = 'Enter the name of the survey.';
$string['surveyintro'] = 'Description';
$string['surveyintro_help'] = 'Enter a description or introduction for the survey.';
$string['timestart'] = 'Start date';
$string['timestart_help'] = 'The date when the survey becomes available. Leave unchecked for immediate availability.';
$string['timeend'] = 'End date';
$string['timeend_help'] = 'The date when the survey closes. Leave unchecked for no end date.';
$string['course'] = 'Course';
$string['course_help'] = 'Select the course this survey belongs to.';

// Question types.
$string['question'] = 'Question';
$string['questions'] = 'Questions';
$string['addquestion'] = 'Add question';
$string['deletequestion'] = 'Delete question';
$string['questiontext'] = 'Question text';
$string['questiontext_help'] = 'Enter the text of the question.';
$string['questiontextplaceholder'] = 'Enter question text';
$string['questiontype'] = 'Question type';
$string['questiontype_help'] = 'Select the type of answer expected for this question.';
$string['questiontype_single'] = 'Single choice';
$string['questiontype_multiple'] = 'Multiple choice';
$string['questiontype_text'] = 'Text answer';
$string['questionoptions'] = 'Answer options';
$string['questionoptions_help'] = 'Enter the possible answer options for this question.';
$string['addoption'] = 'Add option';
$string['deleteoption'] = 'Delete option';
$string['option'] = 'Option';
$string['optionplaceholder'] = 'Enter option text';

// Status strings.
$string['status_completed'] = 'Completed';
$string['status_available'] = 'Available';
$string['status_notstarted'] = 'Not started yet';
$string['status_expired'] = 'Expired';
$string['takesurvey'] = 'Take survey';
$string['viewresults'] = 'View results';
$string['viewanswers'] = 'View answers';
$string['responses'] = 'Responses';
$string['responsecount'] = '{$a} responses';
$string['noresponses'] = 'No responses yet';
$string['available'] = 'Available now';
$string['back'] = 'Back';

// Actions.
$string['submit'] = 'Submit';
$string['savechanges'] = 'Save changes';
$string['cancel'] = 'Cancel';
$string['confirmdelete'] = 'Are you sure you want to delete this survey? All questions and answers will be permanently deleted.';
$string['confirmdeletequestion'] = 'Are you sure you want to delete this question?';
$string['deletesuccess'] = 'Survey deleted successfully.';
$string['savesuccess'] = 'Survey saved successfully.';
$string['submitsuccess'] = 'Your responses have been submitted successfully.';
$string['alreadycompleted'] = 'You have already completed this survey.';
$string['submit_survey'] = 'Submit survey';
$string['multiple_select_hint'] = 'You can select multiple options';
$string['text_answer_placeholder'] = 'Enter your answer here...';

// Messages.
$string['nosurveys'] = 'There are no surveys available at this time.';
$string['noquestions'] = 'This survey has no questions.';
$string['alreadycompleted'] = 'You have already completed this survey.';
$string['surveynotavailable'] = 'This survey is not currently available.';
$string['surveynotfound'] = 'Survey not found.';
$string['accessdenied'] = 'You do not have permission to access this page.';
$string['mustselectcourse'] = 'Please select a course for the survey.';
$string['atleastonequestion'] = 'You must add at least one question to the survey.';
$string['atleastoneoption'] = 'Choice questions must have at least one option.';
$string['error:endbeforestart'] = 'End date must be after start date.';

// Table headers.
$string['surveynameheader'] = 'Survey name';
$string['courseheader'] = 'Course';
$string['startdateheader'] = 'Start date';
$string['enddateheader'] = 'End date';
$string['statusheader'] = 'Status';
$string['responsesheader'] = 'Responses';
$string['actionsheader'] = 'Actions';
$string['questionheader'] = 'Question';
$string['typeheader'] = 'Type';
$string['optionheader'] = 'Option';
$string['countheader'] = 'Count';
$string['percentageheader'] = 'Percentage';
$string['answerheader'] = 'Answer';

// Results page.
$string['surveyresults'] = 'Survey results';
$string['totalrespondents'] = 'Total respondents: {$a}';
$string['textanswers'] = 'Text answers';
$string['noanswers'] = 'No answers yet.';

// Admin page.
$string['adminpagetitle'] = 'Survey Administration';
$string['allsurveys'] = 'All surveys';

// Capabilities.
$string['survey:view'] = 'View surveys';
$string['survey:submit'] = 'Submit survey responses';
$string['survey:manage'] = 'Create and manage surveys';
$string['survey:viewreports'] = 'View survey results and reports';

// Event strings.
$string['eventsurveycreated'] = 'Survey created';
$string['eventsurveyupdated'] = 'Survey updated';
$string['eventsurveydeleted'] = 'Survey deleted';
$string['eventsurveysubmitted'] = 'Survey submitted';

// Privacy API.
$string['privacy:metadata:survey_answers'] = 'Stores user answers to survey questions.';
$string['privacy:metadata:survey_answers:userid'] = 'The ID of the user who submitted the answer.';
$string['privacy:metadata:survey_answers:answer'] = 'The answer text or selected option(s).';
$string['privacy:metadata:survey_answers:timecreated'] = 'The time when the answer was submitted.';
