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

require('../../config.php');

$id = optional_param('id', 0, PARAM_INT);
$p = optional_param('p', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('pptpreviewer', $id, 0, false, MUST_EXIST);
} else if ($p) {
    $cm = get_coursemodule_from_instance('pptpreviewer', $p, 0, false, MUST_EXIST);
} else {
    throw new \moodle_exception('missingparameter', 'error', '', 'id or p');
}

$course = get_course($cm->course);
$instance = \mod_pptpreviewer\manager::get_instance((int)$cm->instance);
$context = \context_module::instance($cm->id);

require_login($course, true, $cm);
require_capability('mod/pptpreviewer:view', $context);

$presentationdata = \mod_pptpreviewer\ppt_renderer::prepare_data($instance, $cm);

$PAGE->set_url('/mod/pptpreviewer/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($instance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);
$PAGE->requires->css(new moodle_url('/mod/pptpreviewer/styles/viewer.css'));
$PAGE->requires->js_call_amd('mod_pptpreviewer/viewer', 'init', [$presentationdata['pptxurl']]);

$event = \mod_pptpreviewer\event\course_module_viewed::create([
    'objectid' => $instance->id,
    'context' => $context,
    'courseid' => $course->id,
]);
$event->add_record_snapshot('course_modules', $cm);
$event->add_record_snapshot('course', $course);
$event->trigger();

$completion = new completion_info($course);
$completion->set_module_viewed($cm);

$renderable = new \mod_pptpreviewer\output\page($presentationdata);
$renderer = $PAGE->get_renderer('mod_pptpreviewer');

echo $OUTPUT->header();
echo $renderer->render_page($renderable);
echo $OUTPUT->footer();
