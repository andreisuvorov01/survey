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
 * Survey submitted event class.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_survey\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Event triggered when a user submits survey responses.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class survey_submitted extends \core\event\base {

    /**
     * Initialize the event.
     */
    protected function init() {
        $this->data['objecttable'] = 'local_survey_surveys';
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }

    /**
     * Get the event name.
     *
     * @return string The event name.
     */
    public static function get_name() {
        return get_string('eventsurveysubmitted', 'local_survey');
    }

    /**
     * Get the event description.
     *
     * @return string The event description.
     */
    public function get_description() {
        return "The user with id '{$this->userid}' submitted responses to the survey with id '{$this->objectid}' " .
               "in the course with id '{$this->courseid}'.";
    }

    /**
     * Get the event URL.
     *
     * @return \moodle_url The event URL.
     */
    public function get_url() {
        return new \moodle_url('/local/survey/view.php', ['id' => $this->objectid]);
    }

    /**
     * Get the legacy log data.
     *
     * @return array Legacy log data.
     */
    protected function get_legacy_logdata() {
        return [
            $this->courseid,
            'local_survey',
            'submit survey',
            'view.php?id=' . $this->objectid,
            $this->other['name'] ?? '',
            $this->objectid
        ];
    }
}
