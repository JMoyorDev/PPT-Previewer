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
 * Provides access to the PowerPoint file stored for an activity.
 *
 * @package    mod_pptpreviewer
 */
class file_manager {

    /**
     * Gets the presentation file and its pluginfile URLs.
     *
     * The pluginfile URLs must be served by the module's pluginfile callback,
     * which is responsible for enforcing access to the activity file.
     *
     * @param int $cmid Course module ID.
     * @return array|null File URLs and metadata, or null if no PPTX is available.
     */
    public static function get_presentation_file(int $cmid): ?array {
        $cm = get_coursemodule_from_id('pptpreviewer', $cmid, 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        $instance = manager::get_instance((int)$cm->instance);
        $itemid = (int)$instance->pptfile;
        $files = get_file_storage()->get_area_files(
            $context->id,
            'mod_pptpreviewer',
            'pptfile',
            $itemid,
            'filename',
            false
        );

        foreach ($files as $file) {
            if (strtolower(pathinfo($file->get_filename(), PATHINFO_EXTENSION)) !== 'pptx') {
                continue;
            }

            $url = \moodle_url::make_pluginfile_url(
                $context->id,
                'mod_pptpreviewer',
                'pptfile',
                $itemid,
                $file->get_filepath(),
                $file->get_filename()
            );
            $downloadurl = \moodle_url::make_pluginfile_url(
                $context->id,
                'mod_pptpreviewer',
                'pptfile',
                $itemid,
                $file->get_filepath(),
                $file->get_filename(),
                true
            );

            return [
                'url' => $url,
                'downloadurl' => $downloadurl,
                'filename' => $file->get_filename(),
                'filesize' => $file->get_filesize(),
            ];
        }

        return null;
    }
}
