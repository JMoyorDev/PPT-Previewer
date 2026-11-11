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
 * Activity form for the PPT Previewer module.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * Form for adding and editing PPT Previewer activities.
 */
class mod_pptpreviewer_mod_form extends moodleform_mod {

    /**
     * Define the activity form.
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('text', 'name', get_string('name'), ['size' => 64]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        $this->standard_intro_elements();

        $mform->addElement(
            'filemanager',
            'pptfile',
            get_string('pptfile', 'mod_pptpreviewer'),
            null,
            ['subdirs' => 0, 'accepted_types' => ['.pptx'], 'maxfiles' => 1]
        );

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * Prepare the uploaded presentation file manager for editing.
     *
     * @param array $defaultvalues Default form values
     */
    public function data_preprocessing(&$defaultvalues) {
        if (empty($this->current->instance)) {
            return;
        }

        $context = context_module::instance($this->current->coursemodule);
        $draftitemid = file_get_submitted_draft_itemid('pptfile');
        file_prepare_draft_area(
            $draftitemid,
            $context->id,
            'mod_pptpreviewer',
            'pptfile',
            $this->current->id,
            ['subdirs' => 0, 'accepted_types' => ['.pptx'], 'maxfiles' => 1]
        );
        $defaultvalues['pptfile'] = $draftitemid;
    }
}
