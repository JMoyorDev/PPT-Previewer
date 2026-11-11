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

namespace mod_pptpreviewer\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Event triggered when a PPT Previewer activity is viewed.
 *
 * @package    mod_pptpreviewer
 */
class course_module_viewed extends \core\event\course_module_viewed {

    /**
     * Initialises the event metadata.
     *
     * @return void
     */
    protected function init(): void {
        $this->data['objecttable'] = 'pptpreviewer';
        $this->data['crud'] = 'r';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }

    /**
     * Returns a description of the event.
     *
     * @return string
     */
    public function get_description(): string {
        return "The user with id '{$this->userid}' viewed the PPT Previewer activity "
            . "with course module id '{$this->context->instanceid}'.";
    }

    /**
     * Returns the URL of the viewed activity.
     *
     * @return \moodle_url
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/mod/pptpreviewer/view.php', ['id' => $this->context->instanceid]);
    }

    /**
     * Returns the mapping used to restore this event.
     *
     * @return array
     */
    public static function get_objectid_mapping(): array {
        return ['db' => 'pptpreviewer', 'restore' => 'pptpreviewer'];
    }
}
