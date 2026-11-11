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
 * Privacy subsystem implementation for the PPT Previewer activity module.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_pptpreviewer\privacy;

defined('MOODLE_INTERNAL') || die();

/**
 * Declares that PPT Previewer does not store personal data.
 */
class provider implements \core_privacy\local\metadata\null_provider {

    /**
     * Explain why this plugin does not store personal data.
     *
     * @return string The language string identifier for the privacy reason
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
