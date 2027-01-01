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
 * Form milestone of the mod_techproject plugin.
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
 * Milestone Form class.
 */
class Milestone_Form extends moodleform {
    /** @var mixed Mode. */
    protected $mode;
    /** @var mixed Current. */
    protected $current;
    /** @var mixed Project. */
    protected $project;
    /** @var array Editoroptions. */
    public $editoroptions;

    /**
     * Constructor.
     * @param mixed $action
     * @param mixed $project
     * @param mixed $mode
     * @param int $mileid
     */
    public function __construct($action, &$project, $mode, $mileid) {
        global $DB;

        $this->mode = $mode;
        $this->project = $project;
        if ($mileid) {
            $this->current = $DB->get_record('techproject_milestone', ['id' => $mileid]);
        }
        parent::__construct($action);
    }

    /**
     * Form definition.
     */
    public function definition() {
        global $COURSE;

        $mform = $this->_form;

        $currentgroup = 0 + groups_get_course_group($COURSE);

        $modcontext = context_module::instance($this->project->cmid);

        $maxfiles = 99;                // TODO: add some setting.
        $maxbytes = $COURSE->maxbytes; // TODO: add some setting.
        $this->editoroptions = ['trusttext' => true,
                                          'subdirs' => false,
                                          'maxfiles' => $maxfiles,
                                          'maxbytes' => $maxbytes,
                                          'context' => $modcontext];

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'milestoneid');
        $mform->setType('milestoneid', PARAM_INT);
        $mform->addElement('hidden', 'work');
        $mform->setType('work', PARAM_TEXT);
        $mform->setDefault('work', $this->mode);

        $mform->addElement('text', 'abstract', get_string('milestonetitle', 'techproject'), ['size' => "100%"]);
        $mform->setType('abstract', PARAM_CLEANHTML);

        $mform->addElement(
            'editor',
            'description_editor',
            get_string('description', 'techproject'),
            null,
            $this->editoroptions
        );

        $startyear = date('Y', time());
        $attrs = ['optional' => true, 'startyear' => $startyear];
        $mform->addElement('date_time_selector', 'deadline', get_string('deadline', 'techproject'), $attrs);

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
            'milestonedescription',
            $defaults->id
        );
        $defaults->description = ['text' => $currenttext,
                                       'format' => $defaults->descriptionformat,
                                       'itemid' => $draftideditor];

        parent::set_data($defaults);
    }
}
