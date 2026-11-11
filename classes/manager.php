<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace mod_pptpreviewer;

defined('MOODLE_INTERNAL') || die();

/**
 * Provides access to PPT Previewer activity records.
 *
 * @package    mod_pptpreviewer
 */
class manager {

    /**
     * Gets an activity instance by its database ID.
     *
     * @param int $instanceid Activity instance ID.
     * @return \stdClass
     */
    public static function get_instance(int $instanceid): \stdClass {
        global $DB;

        return $DB->get_record('pptpreviewer', ['id' => $instanceid], '*', MUST_EXIST);
    }

    /**
     * Gets the activity instance associated with a course module.
     *
     * @param int $cmid Course module ID.
     * @return \stdClass
     */
    public static function get_instance_by_cmid(int $cmid): \stdClass {
        $cm = get_coursemodule_from_id('pptpreviewer', $cmid, 0, false, MUST_EXIST);

        return self::get_instance((int)$cm->instance);
    }

        /**
     * Checks whether a course module has a stored PPTX presentation.
     *
     * @param int $cmid Course module ID.
     * @return bool
     */
    public static function has_presentation(int $cmid): bool {
        $instance = self::get_instance_by_cmid($cmid);
        $context = \context_module::instance($cmid);

        return (new file_manager($context, (int)$instance->pptfile))->has_file();
    }
}
