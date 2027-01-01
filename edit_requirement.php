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
 * Edit requirement of the mod_techproject plugin.
 *
 * @package mod_techproject
 * @author Valery Fremaux (France) (admin@www.ethnoinformatique.fr)
 * Date 2008/03/03
 * Contributors: LUU Tao Meng, So Gerard (parts of treelib.php), Guillaume Magnien, Olivier Petit
 * @license http://www.gnu.org/copyleft/gpl.html GNU Public License
 * @copyright  2013 Valery Fremaux
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->dirroot.'/mod/techproject/forms/form_requirement.class.php');

$requid = optional_param('requid', '', PARAM_INT);

$mode = ($requid) ? 'update' : 'add';

$url = new moodle_url('/mod/techproject/view.php', ['id' => $id]).'#node'.$requid;
$mform = new Requirement_Form($url, $project, $mode, $requid);

if ($mform->is_cancelled()) {
    redirect($url);
}

if ($data = $mform->get_data()) {
    $data->groupid = $currentgroupid;
    $data->projectid = $project->id;
    $data->userid = $USER->id;
    $data->modified = time();
    $data->descriptionformat = $data->description_editor['format'];
    $data->description = $data->description_editor['text'];
    $data->lastuserid = $USER->id;

    // Editors pre save processing.
    $draftideditor = file_get_submitted_draft_itemid('description_editor');
    $data->description = file_save_draft_area_files(
        $draftideditor,
        $context->id,
        'mod_techproject',
        'requirementdescription',
        $data->id,
        ['subdirs' => true],
        $data->description
    );
    $data = file_postupdate_standard_editor(
        $data,
        'description',
        $mform->editoroptions,
        $context,
        'mod_techproject',
        'requirementdescription',
        $data->id
    );

    if ($data->reqid) {
        $data->id = $data->reqid; // Id is course module id.
        $DB->update_record('techproject_requirement', $data);
        $event = \mod_techproject\event\requirement_updated::create_from_requirement($project, $context, $data, $currentgroupid);
        $event->trigger();

        if (!empty($data->spectoreq)) {
            // Removes previous mapping.
            $params = ['projectid' => $project->id, 'groupid' => $currentgroupid, 'reqid' => $data->id];
            $DB->delete_records('techproject_spec_to_req', $params);
            // Stores new mapping.
            foreach ($data->spectoreq as $aspec) {
                $amap = new StdClass();
                $amap->id = 0;
                $amap->projectid = $project->id;
                $amap->groupid = $currentgroupid;
                $amap->specid = $aspec;
                $amap->reqid = $data->id;
                $res = $DB->insert_record('techproject_spec_to_req', $amap);
            }
        }
    } else {
        $data->created = time();
        $data->ordering = techproject_tree_get_max_ordering(
            $project->id,
            $currentgroupid,
            'techproject_requirement',
            true,
            $data->fatherid
        ) + 1;
        unset($data->id); // Id is course module id.
        $data->id = $DB->insert_record('techproject_requirement', $data);
        $event = \mod_techproject\event\requirement_created::create_from_requirement($project, $context, $data, $currentgroupid);
        $event->trigger();

        if ($project->allownotifications) {
            techproject_notify_new_requirement($project, $cm->id, $data, $currentgroupid);
        }
        if ($data->fatherid) {
            techproject_tree_updateordering($data->fatherid, 'techproject_requirement', true);
        }
    }
    redirect($url);
}

echo $pagebuffer;
if ($mode == 'add') {
    $requirement = new StdClass();
    $requirement->fatherid = required_param('fatherid', PARAM_INT);
    $reqtitle = ($requirement->fatherid) ? 'addsubrequ' : 'addrequ';
    $requirement->id = $cm->id; // Course module.
    $requirement->projectid = $project->id;
    $requirement->descriptionformat = FORMAT_HTML;
    $requirement->description = '';

    echo $OUTPUT->heading(get_string($reqtitle, 'techproject'));
} else {
    if (!$requirement = $DB->get_record('techproject_requirement', ['id' => $requid])) {
        throw new moodle_exception('errorrequirement', 'techproject');
    }
    $requirement->reqid = $requirement->id;
    $requirement->id = $cm->id;

    echo $OUTPUT->heading(get_string('updaterequ', 'techproject'));
}

$mform->set_data($requirement);
$mform->display();
