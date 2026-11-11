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
 * Data for the PPT Previewer viewer page.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026 LearnX
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page implements \renderable, \templatable {

    /** @var string URL of the presentation to display. */
    protected $ppturl;

    /** @var string URL for downloading the original presentation. */
    protected $downloadurl;

    /** @var string Activity title. */
    protected $title;

    /** @var string Activity introduction. */
    protected $intro;

    /**
     * Create viewer page data.
     *
     * @param array $presentationdata Data returned by ppt_renderer::prepare_data().
     */
    public function __construct(array $presentationdata) {
        $this->ppturl = $presentationdata['pptxurl'];
        $this->downloadurl = $presentationdata['downloadurl'];
        $this->title = $presentationdata['title'];
        $this->intro = $presentationdata['intro'];
    }

    /**
     * Export data for the Mustache viewer template.
     *
     * @param \renderer_base $output Renderer used to format the introduction.
     * @return array
     */
    public function export_for_template(\renderer_base $output) {
        return [
            'ppturl' => $this->ppturl,
            'downloadurl' => $this->downloadurl,
            'title' => $this->title,
            'intro' => $output->format_text($this->intro, FORMAT_HTML),
        ];
    }
}
