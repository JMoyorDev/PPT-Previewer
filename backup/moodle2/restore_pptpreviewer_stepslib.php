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
 * Restore structure step for the PPT Previewer activity module.
 *
 * @package    mod_pptpreviewer
 * @category   backup
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Defines how PPT Previewer activity data and files are restored.
 */
class restore_pptpreviewer_activity_structure_step extends restore_activity_structure_step {

    /**
     * Define the structure paths used during restore.
     *
     * @return array
     */
    protected function define_structure() {
        $paths = [];
        $paths[] = new restore_path_element('pptpreviewer', '/activity/pptpreviewer');

        return $this->prepare_activity_structure($paths);
    }

    /**
     * Restore a PPT Previewer activity instance.
     *
     * @param array $data Restored activity data
     */
    protected function process_pptpreviewer($data) {
        global $DB;

        $data = (object)$data;
        $oldid = $data->id;
        $data->course = $this->get_courseid();
        $data->pptfile = 0;
        $newitemid = $DB->insert_record('pptpreviewer', $data);
        $DB->set_field('pptpreviewer', 'pptfile', $newitemid, ['id' => $newitemid]);
        $this->apply_activity_instance($newitemid);
    }

    /**
     * Restore files associated with the activity.
     */
    protected function after_execute() {
        $this->add_related_files('mod_pptpreviewer', 'intro', null);
        $this->add_related_files('mod_pptpreviewer', 'pptfile', 'pptpreviewer');
    }
}
