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
 * Form requirement of the mod_techproject plugin.
 *
 * @package mod_techproject
 * @author Valery Fremaux (France) (admin@www.ethnoinformatique.fr)
 * Contributors: LUU Tao Meng, So Gerard (parts of treelib.php), Guillaume Magnien, Olivier Petit
 * @license http://www.gnu.org/copyleft/gpl.html GNU Public License
 * @copyright  2013 Valery Fremaux
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->libdir.'/formslib.php');

/**
 * Requirement Form class.
 */
class Requirement_Form extends moodleform {
    /** @var mixed Mode. */
    protected $mode;

    /** @var mixed Project. */
    protected $project;

    /** @var mixed Current. */
    protected $current;

    /** @var array Editoroptions. */
    public $editoroptions;

    /**
     * Constructor.
     * @param mixed $action
     * @param mixed $project
     * @param mixed $mode
     * @param int $reqid
     */
    public function __construct($action, &$project, $mode, $reqid) {
        global $DB;

        $this->mode = $mode;
        $this->project = $project;
        if ($reqid) {
            $this->current = $DB->get_record('techproject_requirement', ['id' => $reqid]);
        }
        parent::__construct($action);
    }

    /**
     * Form definition.
     */
    public function definition() {
        global $COURSE, $DB;

        $mform = $this->_form;

        $modcontext = context_module::instance($this->project->cmid);

        $maxfiles = 99;                // TODO: add some setting.
        $maxbytes = $COURSE->maxbytes; // TODO: add some setting.
        $this->editoroptions = ['trusttext' => true,
                                          'subdirs' => false,
                                          'maxfiles' => $maxfiles,
                                          'maxbytes' => $maxbytes,
                                          'context' => $modcontext];

        $currentgroup = 0 + groups_get_course_group($COURSE);

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('hidden', 'fatherid');
        $mform->setType('fatherid', PARAM_INT);

        $mform->addElement('hidden', 'reqid');
        $mform->setType('reqid', PARAM_INT);

        $mform->addElement('hidden', 'work');
        $mform->setType('work', PARAM_TEXT);
        $mform->setDefault('work', $this->mode);

        $mform->addElement('text', 'abstract', get_string('requirementtitle', 'techproject'), ['size' => "100%"]);
        $mform->setType('abstract', PARAM_CLEANHTML);

        $strengthes = techproject_get_options('strength', $this->project->id);
        $strengthoptions = [];
        foreach ($strengthes as $astrength) {
            $strengthoptions[$astrength->code] = '['.$astrength->code.'] '.$astrength->label;
        }
        $mform->addElement('select', 'strength', get_string('strength', 'techproject'), $strengthoptions);
        $mform->addHelpButton('strength', 'strength', 'techproject');

        $heavynesses = techproject_get_options('heavyness', $this->project->id);
        $heavynessoptions = [];
        foreach ($heavynesses as $aheavyness) {
            $heavynessoptions[$aheavyness->code] = '['.$aheavyness->code.'] '.$aheavyness->label;
        }
        $mform->addElement('select', 'heavyness', get_string('heavyness', 'techproject'), $heavynessoptions);
        $mform->addHelpButton('heavyness', 'heavyness', 'techproject');

        $mform->addElement('editor', 'description_editor', get_string('description', 'techproject'), null, $this->editoroptions);

        if ($this->project->projectusesspecs && $this->mode == 'update') {
            $specifications = techproject_get_tree_options('techproject_specification', $this->project->id, $currentgroup);
            $selection = $DB->get_records_select_menu(
                'techproject_spec_to_req',
                "reqid = {$this->current->id}",
                [''],
                'specid, reqid'
            );
            $reqs = [];
            if (!empty($specifications)) {
                foreach ($specifications as $aspecification) {
                    $shortabstract = shorten_text(format_string($aspecification->abstract), 90);
                    $linkedspecs[$aspecification->id] = $aspecification->ordering.' - '.$shortabstract;
                }
            }
            $label = get_string('assignedspecs', 'techproject');
            $select = $mform->addElement('select', 'spectoreq', $label, $linkedspecs, ['size' => 8]);
            $select->setMultiple(true);
            $mform->addHelpButton('spectoreq', 'spec_to_req', 'techproject');
        }

        $this->add_action_buttons(true);
    }

    /**
     * Set data.
     * @param array $defaults
     */
    public function set_data($defaults) {

        $context = context_module::instance($this->project->cmid);

        $draftideditor = file_get_submitted_draft_itemid('description_editor');
        $currenttext = file_prepare_draft_area(
            $draftideditor,
            $context->id,
            'mod_techproject',
            'description_editor',
            $defaults->id,
            ['subdirs' => true],
            $defaults->description
        );
        $defaults = file_prepare_standard_editor(
            $defaults,
            'description',
            $this->editoroptions,
            $context,
            'mod_techproject',
            'requirementdescription',
            $defaults->id
        );
        $defaults->description = ['text' => $currenttext,
                                       'format' => $defaults->descriptionformat,
                                       'itemid' => $draftideditor];

        parent::set_data($defaults);
    }
}
