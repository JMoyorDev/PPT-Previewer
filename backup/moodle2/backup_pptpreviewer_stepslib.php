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
 * Backup structure step for the PPT Previewer activity module.
 *
 * @package    mod_pptpreviewer
 * @category   backup
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Defines the activity structure and related files for backup.
 */
class backup_pptpreviewer_activity_structure_step extends backup_activity_structure_step {

    /**
     * Define the activity structure for the backup.
     *
     * @return backup_nested_element
     */
    protected function define_structure() {
        $pptpreviewer = new backup_nested_element('pptpreviewer', ['id'], [
            'name',
            'pptfile',
            'intro',
            'introformat',
            'timecreated',
            'timemodified',
        ]);
        $pptpreviewer->set_source_table('pptpreviewer', ['id' => backup::VAR_ACTIVITYID]);
        $pptpreviewer->annotate_files('mod_pptpreviewer', 'intro', null);
        $pptpreviewer->annotate_files('mod_pptpreviewer', 'pptfile', 'id');

        return $this->prepare_activity_structure($pptpreviewer);
    }
}
