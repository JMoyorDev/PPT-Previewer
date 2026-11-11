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
 * Tests activity management and presentation file retrieval.
 *
 * @package    mod_pptpreviewer
 * @covers     \mod_pptpreviewer\manager
 * @covers     \mod_pptpreviewer\file_manager
 */
final class manager_test extends \advanced_testcase {

    /**
     * Tests retrieving a newly created activity by course module ID.
     *
     * @return void
     */
    public function test_get_instance_by_cmid(): void {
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

        $record = manager::get_instance_by_cmid((int)$cm->id);

        $this->assertSame((int)$instance->id, (int)$record->id);
        $this->assertSame('Lecture slides', $record->name);
    }

    /**
     * Tests retrieval of PPTX URLs and file metadata.
     *
     * @return void
     */
    public function test_get_presentation_file(): void {
        global $USER;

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
        $context = \context_module::instance($cm->id);

        get_file_storage()->create_file_from_string([
            'contextid' => $context->id,
            'component' => 'mod_pptpreviewer',
            'filearea' => 'pptfile',
            'itemid' => (int)$instance->pptfile,
            'filepath' => '/',
            'filename' => 'lecture.pptx',
            'userid' => $USER->id,
        ], 'test presentation contents');

        $file = file_manager::get_presentation_file((int)$cm->id);

        $this->assertNotNull($file);
        $this->assertSame('lecture.pptx', $file['filename']);
        $this->assertSame(strlen('test presentation contents'), $file['filesize']);
        $this->assertInstanceOf(\moodle_url::class, $file['url']);
        $this->assertInstanceOf(\moodle_url::class, $file['downloadurl']);
        $this->assertStringContainsString('/pluginfile.php/', $file['url']->out(false));
        $this->assertStringContainsString(
            '/pptfile/' . (int)$instance->pptfile . '/',
            $file['url']->out(false)
        );
        $this->assertStringContainsString('forcedownload=1', $file['downloadurl']->out(false));
        $this->assertTrue(manager::has_presentation((int)$cm->id));
    }
}
