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

$id = required_param('id', PARAM_INT);
$course = get_course($id);
require_login($course);

$context = \context_course::instance($course->id);
require_capability('mod/pptpreviewer:view', $context);

$modinfo = get_fast_modinfo($course);
$instances = $modinfo->get_instances_of('pptpreviewer');
$activities = [];
foreach ($instances as $cm) {
    if (!$cm->uservisible) {
        continue;
    }
    $activities[] = html_writer::tag(
        'li',
        html_writer::link(
            new moodle_url('/mod/pptpreviewer/view.php', ['id' => $cm->id]),
            format_string($cm->name)
        )
    );
}

$strplural = get_string('modulenameplural', 'pptpreviewer');
$PAGE->set_url('/mod/pptpreviewer/index.php', ['id' => $course->id]);
$PAGE->set_context($context);
$PAGE->set_title(format_string($course->shortname) . ': ' . $strplural);
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_pagelayout('incourse');

echo $OUTPUT->header();
echo $OUTPUT->heading($strplural);
if ($activities) {
    echo html_writer::tag('ul', implode('', $activities), ['class' => 'pptpreviewer-list']);
} else {
    echo $OUTPUT->notification(get_string('nothingtodisplay'), 'info');
}
echo $OUTPUT->footer();
