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
        $this->setAdminUser();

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
        $record = manager::get_instance((int)$instance->id);
        $itemid = (int)$record->pptfile;

        $this->assertGreaterThan(0, $itemid);

        get_file_storage()->create_file_from_string([
            'contextid' => $context->id,
            'component' => file_manager::COMPONENT,
            'filearea' => file_manager::FILEAREA,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => 'lecture.pptx',
            'userid' => $USER->id,
        ], 'test presentation contents');

        $filemanager = new file_manager($context, $itemid);
        $metadata = $filemanager->get_file_metadata();

        $this->assertTrue($filemanager->has_file());
        $this->assertNotNull($metadata);
        $this->assertSame('lecture.pptx', $metadata['filename']);
        $this->assertSame(strlen('test presentation contents'), $metadata['filesize']);
        $this->assertInstanceOf(\moodle_url::class, $filemanager->get_file_url());
        $this->assertInstanceOf(\moodle_url::class, $filemanager->get_download_url());
        $this->assertStringContainsString('/pluginfile.php/', $filemanager->get_file_url()->out(false));
        $this->assertStringContainsString(
            '/pptfile/' . $itemid . '/',
            $filemanager->get_file_url()->out(false)
        );
        $this->assertStringContainsString('forcedownload=1', $filemanager->get_download_url()->out(false));
        $this->assertTrue(manager::has_presentation((int)$cm->id));
    }

    /**
     * Tests that no presentation is reported when no file has been uploaded.
     *
     * @return void
     */
    public function test_no_presentation_without_file(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $instance = $this->getDataGenerator()->create_module('pptpreviewer', [
            'course' => $course->id,
        ]);
        $cm = get_coursemodule_from_instance(
            'pptpreviewer',
            $instance->id,
            $course->id,
            false,
            MUST_EXIST
        );

        $this->assertFalse(manager::has_presentation((int)$cm->id));
    }
}