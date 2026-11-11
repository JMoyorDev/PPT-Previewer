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

namespace mod_pptpreviewer\output;

defined('MOODLE_INTERNAL') || die();

/**
 * Renderer for PPT Previewer activity output.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026 LearnX
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class renderer extends \plugin_renderer_base {

    /**
     * Render the presentation viewer.
     *
     * @param \mod_pptpreviewer\output\page $page Viewer page data.
     * @return string
     */
    public function render_page(\mod_pptpreviewer\output\page $page) {
        return $this->render_from_template(
            'mod_pptpreviewer/viewer',
            $page->export_for_template($this)
        );
    }
}
