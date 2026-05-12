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
 * Privacy provider for local_survey plugin.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_survey\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use core_privacy\local\request\transform;

/**
 * Privacy provider implementation for local_survey.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {

    /**
     * Returns metadata about stored personal data.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection A listing of user data stored through this system.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_survey_answers',
            [
                'userid' => 'privacy:metadata:survey_answers:userid',
                'answer' => 'privacy:metadata:survey_answers:answer',
                'timecreated' => 'privacy:metadata:survey_answers:timecreated',
            ],
            'privacy:metadata:survey_answers'
        );

        return $collection;
    }

    /**
     * Get the list of contexts that contain user information for the specified user.
     *
     * @param int $userid The user to search.
     * @return contextlist The list of contexts used in this plugin.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();

        $sql = "SELECT ctx.id
                  FROM {local_survey_answers} sa
                  JOIN {local_survey_surveys} ss ON sa.surveyid = ss.id
                  JOIN {context} ctx ON ctx.instanceid = ss.course
                                   AND ctx.contextlevel = :contextlevel
                 WHERE sa.userid = :userid";

        $params = [
            'contextlevel' => CONTEXT_SYSTEM,
            'userid' => $userid,
        ];

        $contextlist->add_from_sql($sql, $params);

        return $contextlist;
    }

    /**
     * Get the list of users who have data within a context.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        // System-wide surveys - all users in system context.
        if ($context->contextlevel === CONTEXT_SYSTEM) {
            $sql = "SELECT DISTINCT sa.userid
                      FROM {local_survey_answers} sa";

            $userlist->add_from_sql('userid', $sql, []);
        }
    }

    /**
     * Export all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;

        foreach ($contextlist->get_contexts() as $context) {
            // Get all answers for this user (system-wide surveys).
            $sql = "SELECT sa.*, ss.name as surveyname, sq.name as questionname, sq.type as questiontype
                      FROM {local_survey_answers} sa
                      JOIN {local_survey_surveys} ss ON sa.surveyid = ss.id
                      JOIN {local_survey_questions} sq ON sa.questionid = sq.id
                     WHERE sa.userid = :userid
                  ORDER BY ss.id, sq.id";

            $answers = $DB->get_records_sql($sql, ['userid' => $userid]);

            if (!empty($answers)) {
                $surveydata = [];
                foreach ($answers as $answer) {
                    $surveydata[$answer->surveyid]['name'] = $answer->surveyname;
                    $surveydata[$answer->surveyid]['answers'][] = [
                        'question' => $answer->questionname,
                        'type' => $answer->questiontype,
                        'answer' => $answer->answer,
                        'submitted' => transform::datetime($answer->timecreated),
                    ];
                }

                foreach ($surveydata as $surveyid => $data) {
                    writer::with_context($context)->export_data(
                        [get_string('pluginname', 'local_survey'), $surveyid],
                        (object)$data
                    );
                }
            }
        }
    }

    /**
     * Delete all data for all users in the specified context.
     *
     * @param \context $context The specific context to delete data for.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;

        // System-wide surveys - delete all answers.
        if ($context->contextlevel === CONTEXT_SYSTEM) {
            $DB->delete_records('local_survey_answers', []);
        }
    }

    /**
     * Delete all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts and user information to delete information for.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;

        // Delete all user's answers (system-wide).
        $DB->delete_records('local_survey_answers', ['userid' => $userid]);
    }

    /**
     * Delete multiple users within a single context.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();

        if ($context->contextlevel === CONTEXT_SYSTEM) {
            $userids = $userlist->get_userids();

            if (!empty($userids)) {
                list($userinsql, $userinparams) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
                $DB->delete_records_select('local_survey_answers', "userid $userinsql", $userinparams);
            }
        }
    }
}
