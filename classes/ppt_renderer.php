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
 * Prepares activity and file data for the presentation page renderable.
 *
 * @package    mod_pptpreviewer
 */
class ppt_renderer {

    /**
     * Prepares the data consumed by \mod_pptpreviewer\output\page.
     *
     * @param \stdClass $instance Activity instance record.
     * @param \stdClass $cm Course module record.
     * @return array
     */
            public static function prepare_data(\stdClass $instance, \stdClass $cm): array {
        $context = \context_module::instance((int)$cm->id);
        $filemanager = new file_manager($context, (int)$instance->pptfile);

        $url = $filemanager->get_file_url();
        $downloadurl = $filemanager->get_download_url();
        $metadata = $filemanager->get_file_metadata();
        if ($url === null || $downloadurl === null || $metadata === null) {
            throw new \moodle_exception('filenotfound', 'error');
        }

        return [
            'pptxurl' => $url->out(false),
            'downloadurl' => $downloadurl->out(false),
            'title' => format_string($instance->name),
            'intro' => format_module_intro('pptpreviewer', $instance, (int)$cm->id),
            'filename' => $metadata['filename'],
            'filesize' => $metadata['filesize'],
        ];
    }
}

