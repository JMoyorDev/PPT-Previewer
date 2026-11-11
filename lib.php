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
 * Library of interface functions and constants for the PPT Previewer module.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Return the features supported by the PPT Previewer activity module.
 *
 * @param string $feature FEATURE_xx constant
 * @return mixed True if the feature is supported, null if unknown
 */
function pptpreviewer_supports($feature) {
    switch ($feature) {
        case FEATURE_COMPLETION_TRACKS_VIEWS:
        case FEATURE_BACKUP_MOODLE2:
            return true;
        default:
            return null;
    }
}

/**
 * Add a new PPT Previewer activity instance.
 *
 * @param stdClass $data Form data
 * @param moodleform_mod|null $mform Activity form
 * @return int The new activity instance ID
 */
function pptpreviewer_add_instance($data, $mform = null) {
    global $DB;

    $now = time();
    $draftitemid = isset($data->pptfile) ? $data->pptfile : 0;
    $data->pptfile = 0;
    $data->timecreated = $now;
    $data->timemodified = $now;
    $data->id = $DB->insert_record('pptpreviewer', $data);
    $data->pptfile = $data->id;
    $DB->set_field('pptpreviewer', 'pptfile', $data->pptfile, ['id' => $data->id]);

    if ($draftitemid) {
        $context = context_module::instance($data->coursemodule);
        file_save_draft_area_files(
            $draftitemid,
            $context->id,
            'mod_pptpreviewer',
            'pptfile',
            $data->pptfile,
            ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['.pptx']]
        );
    }

    return $data->id;
}

/**
 * Update an existing PPT Previewer activity instance.
 *
 * @param stdClass $data Form data
 * @param moodleform_mod|null $mform Activity form
 * @return bool
 */
function pptpreviewer_update_instance($data, $mform = null) {
    global $DB;

    $data->id = $data->instance;
    $draftitemid = isset($data->pptfile) ? $data->pptfile : 0;
    $data->pptfile = $data->id;
    $data->timemodified = time();
    $DB->update_record('pptpreviewer', $data);

    if ($draftitemid) {
        $context = context_module::instance($data->coursemodule);
        file_save_draft_area_files(
            $draftitemid,
            $context->id,
            'mod_pptpreviewer',
            'pptfile',
            $data->pptfile,
            ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['.pptx']]
        );
    }

    return true;
}

/**
 * Delete a PPT Previewer activity instance and its stored files.
 *
 * @param int $id Activity instance ID
 * @return bool
 */
function pptpreviewer_delete_instance($id) {
    global $DB;

    if (!$instance = $DB->get_record('pptpreviewer', ['id' => $id])) {
        return false;
    }

    $cm = get_coursemodule_from_instance('pptpreviewer', $id, $instance->course, false, IGNORE_MISSING);
    if ($cm) {
        $context = context_module::instance($cm->id);
        $fs = get_file_storage();
        $fs->delete_area_files($context->id, 'mod_pptpreviewer', 'pptfile', $instance->pptfile);
        $fs->delete_area_files($context->id, 'mod_pptpreviewer', 'intro', 0);
    }

    $DB->delete_records('pptpreviewer', ['id' => $id]);
    return true;
}

/**
 * Serve files from the PPT Previewer activity file areas.
 *
 * @param stdClass $course Course record
 * @param stdClass $cm Course module record
 * @param context_module $context Module context
 * @param string $filearea File area name
 * @param array $args Remaining file path arguments
 * @param bool $forcedownload Whether the file must be downloaded
 * @param array $options Additional send_stored_file options
 * @return bool
 */
function pptpreviewer_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $DB;

    if ($context->contextlevel !== CONTEXT_MODULE || $filearea !== 'pptfile' || !$cm ||
            $context->instanceid != $cm->id || $cm->modname !== 'pptpreviewer' || $cm->course != $course->id) {
        return false;
    }

    require_login($course, true, $cm);
    require_capability('mod/pptpreviewer:view', $context);

    if (empty($args)) {
        return false;
    }

    $itemid = (int)array_shift($args);
    $instance = $DB->get_record('pptpreviewer', ['id' => $cm->instance, 'course' => $course->id]);
    if (!$instance || $itemid <= 0 || $itemid !== (int)$instance->pptfile) {
        return false;
    }

    $filename = array_pop($args);
    if (!$filename) {
        return false;
    }

    $filepath = empty($args) ? '/' : '/' . implode('/', $args) . '/';
    $file = get_file_storage()->get_file(
        $context->id,
        'mod_pptpreviewer',
        'pptfile',
        $itemid,
        $filepath,
        $filename
    );
    if (!$file || $file->is_directory() || strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'pptx') {
        return false;
    }

    send_stored_file($file, 0, 0, $forcedownload, $options);
    return true;
}
