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
 * Restore task for the PPT Previewer activity module.
 *
 * @package    mod_pptpreviewer
 * @category   backup
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/pptpreviewer/backup/moodle2/restore_pptpreviewer_stepslib.php');

/**
 * Provides the steps to restore one PPT Previewer activity.
 */
class restore_pptpreviewer_activity_task extends restore_activity_task {

    /**
     * Define activity-specific restore settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define the step that restores activity data and files.
     */
    protected function define_my_steps() {
        $this->add_step(new restore_pptpreviewer_activity_structure_step(
            'pptpreviewer_structure',
            'pptpreviewer.xml'
        ));
    }
}
