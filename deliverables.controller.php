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
 * Deliverables.controller of the mod_techproject plugin.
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

// Controller.

if ($work == 'dodelete') {

    $delivid = required_param('delivid', PARAM_INT);
    $oldrecord = $DB->get_record('techproject_deliverable', ['id' => $delivid]);
    techproject_tree_delete($delivid, 'techproject_deliverable');
    $event = \mod_techproject\event\deliverable_deleted::create_from_deliverable($project, $context, $oldrecord, $currentgroupid);
    $event->trigger();

} else if ($work == 'domove' || $work == 'docopy') {

    $ids = required_param_array('ids', PARAM_INT);
    $to = required_param('to', PARAM_ALPHA);

    switch ($to) {
        case 'requs': {
            $table2 = 'techproject_requirement';
            $redir = 'requirement';
            break;
        }

        case 'specs': {
            $table2 = 'techproject_specification';
            $redir = 'specification';
            break;
        }

        case 'tasks': {
            $table2 = 'techproject_task';
            $redir = 'task';
            break;
        }

        case 'deliv': {
            $table2 = 'techproject_deliverable';
            $redir = 'deliverable';
            break;
        }
    }
    techproject_tree_copy_set($ids, 'techproject_deliverable', $table2);
    $event = \mod_techproject\event\deliverable_mutated::create_from_deliverable($project, $context, $olddeliverable,
                                                                                 $currentgroupid, $redir);
    $event->trigger();

    if ($work == 'domove') {
        // Bounce to deleteitems.
        $work = 'dodeleteitems';
        $withredirect = 1;
    } else {
        $redirecturl = new moodle_url('/mod/techproject/view.php', ['id' => $cm->id, 'view' => $redir.'s']);
        redirect($redirecturl, get_string('redirectingtoview', 'techproject').get_string($redir, 'techproject'));
    }
}

if ($work == 'dodeleteitems') {

    $ids = required_param_array('ids', PARAM_INT);

    foreach ($ids as $anitem) {
        // Save record for further cleanups and propagation.
        $oldrecord = $DB->get_record('techproject_deliverable', ['id' => $anitem]);
        $childs = $DB->get_records('techproject_deliverable', ['fatherid' => $anitem]);

        // Update fatherid in childs.
        $sql = "
            UPDATE
                {techproject_deliverable}
            SET
                fatherid = ?
            WHERE
                fatherid = $anitem
        ";
        $DB->execute($sql, [$oldrecord->fatherid]);
        $DB->delete_records('techproject_deliverable', ['id' => $anitem]);

        // Delete all related records.

        $DB->delete_records('techproject_task_to_deliv', ['delivid' => $anitem]);
    }

    $event = \mod_techproject\event\deliverable_deleted::create_from_deliverable($project, $context, $oldrecord, $currentgroupid);
    $event->trigger();

    if (isset($withredirect) && $withredirect) {
        $redirecturl = new moodle_url('/mod/techproject/view.php', ['id' => $cm->id, 'view' => $redir.'s']);
        redirect($redirecturl, get_string('redirectingtoview', 'techproject').' : '.get_string($redir, 'techproject'));
    }

} else if ($work == 'doclearall') {

    // Delete all records. POWERFUL AND DANGEROUS COMMAND.
    $DB->delete_records('techproject_deliverable', ['projectid' => $project->id]);
    $event = \mod_techproject\event\deliverable_cleared::create_for_group($project, $context, $currentgroupid);
    $event->trigger();

} else if ($work == 'doexport') {

    $ids = required_param_array('ids', PARAM_INT);
    $idlist = implode("','", $ids);

    $select = "
        id IN ('$idlist')
    ";

    $deliverables = $DB->get_records_select('techproject_deliverable', $select);
    $worktypes = techproject_get_options('delivstatus', $this->project->id);

    include_once($CFG->dirroot.'/mod/techproject/xmllib.php');

    $xmldelivstatusses = recordstoxml($delivstatusses, 'deliv_status_option', '', false, 'techproject');
    $xml = recordstoxml($deliverables, 'deliverable', $xmldelivstatusses, true, null);
    $escaped = str_replace('<', '&lt;', $xml);
    $escaped = str_replace('>', '&gt;', $escaped);
    echo $OUTPUT->heading(get_string('xmlexport', 'techproject'));
    echo $OUTPUT->simple_box("<pre>$escaped</pre>");
    $viewurl = new moodle_url('/mod/techproject/view.php', ['view' => 'deliverables', 'id' => $cm->id]);
    echo $OUTPUT->continue_button($viewurl);
    return;

} else if ($work == 'up') {
    $delivid = required_param('delivid', PARAM_INT);
    techproject_tree_up($project, $currentgroupid, $delivid, 'techproject_deliverable');
} else if ($work == 'down') {
    $delivid = required_param('delivid', PARAM_INT);
    techproject_tree_down($project, $currentgroupid, $delivid, 'techproject_deliverable');
} else if ($work == 'left') {
    $delivid = required_param('delivid', PARAM_INT);
    techproject_tree_left($project, $currentgroupid, $delivid, 'techproject_deliverable');
} else if ($work == 'right') {
    $delivid = required_param('delivid', PARAM_INT);
    techproject_tree_right($project, $currentgroupid, $delivid, 'techproject_deliverable');
}

