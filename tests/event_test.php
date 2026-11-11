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
 * Tests the activity viewed event.
 *
 * @package    mod_pptpreviewer
 * @covers     \mod_pptpreviewer\event\course_module_viewed
 */
final class event_test extends \advanced_testcase {

    /**
     * Tests the event metadata and activity URL.
     *
     * @return void
     */
    public function test_course_module_viewed(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $instance = $this->getDataGenerator()->create_module('pptpreviewer', [
            'course' => $course->id,
            'name' => 'Lecture slides',
        ]);
        $cm = get_coursemodule_from_instance(
            'pptpreviewer',
            $instance->id,
            $course->id,
            false,
            MUST_EXIST
        );
        $event = \mod_pptpreviewer\event\course_module_viewed::create([
            'objectid' => $instance->id,
            'context' => \context_module::instance($cm->id),
            'courseid' => $course->id,
        ]);

        $data = $event->get_data();

        $this->assertSame('pptpreviewer', $data['objecttable']);
        $this->assertSame('r', $data['crud']);
        $this->assertSame(\core\event\base::LEVEL_PARTICIPATING, $data['edulevel']);
        $this->assertSame(
            '/mod/pptpreviewer/view.php?id=' . $cm->id,
            $event->get_url()->out_as_local_url()
        );
        $this->assertSame(
            ['db' => 'pptpreviewer', 'restore' => 'pptpreviewer'],
            \mod_pptpreviewer\event\course_module_viewed::get_objectid_mapping()
        );
    }
}
