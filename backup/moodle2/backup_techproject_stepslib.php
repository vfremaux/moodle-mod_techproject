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
 * Define all the backup steps that will be used by the backup_techproject_activity_task
 *
 * @package    mod_techproject
 * @subpackage techproject
 * @copyright  2010 onwards Valery Fremaux {valery.fremaux@gmail.com}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

/**
 * Define the complete label structure for backup, with file and id annotations
 * @SuppressWarnings(PHPMD.LongClassName)
 */
class backup_techproject_activity_structure_step extends backup_activity_structure_step {

    /**
     * Define structure.
     * @return mixed
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function define_structure() {

        // To know if we are including userinfo.
        $userinfo = $this->get_setting_value('userinfo');

        // Define each element separated.
        $techproject = new backup_nested_element('techproject', ['id'], [
            'name', 'intro', 'introformat', 'projectstart', 'assessmentstart', 'projectend',
            'timecreated', 'timemodified', 'allowdeletewhenassigned', 'timeunit', 'costunit', 'guestsallowed',
            'guestscanuse', 'ungroupedsees', 'grade', 'teacherusescriteria', 'allownotifications',
            'autogradingenabled', 'autogradingweight', 'enablecvs', 'useriskcorrection', 'projectusesrequs',
            'projectusesspecs', 'projectusesdelivs', 'projectusesvalidations', 'xslfilter', 'cssfilter']);

        $globaldomains = new backup_nested_element('globaldomains');
        $globalqualifier = new backup_nested_element('globalqualifier', ['id'], [
            'domain', 'code', 'label', 'description']);

        $heading = new backup_nested_element('heading', ['id'], [
            'groupid', 'title', 'abstract', 'rationale', 'environment', 'organisation', 'department']);

        $requirements = new backup_nested_element('requirements');
        $requirement = new backup_nested_element('requirement', ['id'], [
            'fatherid', 'ordering', 'groupid', 'userid', 'created',
            'modified', 'lastuserid', 'abstract', 'description', 'descriptionformat', 'strength', 'heavyness']);

        $specifications = new backup_nested_element('specifications');
        $specification = new backup_nested_element('specification', ['id'], [
            'fatherid', 'ordering', 'groupid', 'userid',
            'created', 'modified', 'lastuserid', 'abstract', 'description', 'descriptionformat',
            'priority', 'severity', 'complexity']);

        $tasks = new backup_nested_element('tasks');
        $task = new backup_nested_element('task', ['id'], [
            'fatherid', 'ordering', 'owner', 'assignee', 'groupid', 'userid',
            'created', 'modified', 'lastuserid', 'abstract', 'description',
            'descriptionformat', 'worktype', 'status', 'costrate', 'planned', 'done',
            'used', 'quoted', 'spent', 'risk', 'milestoneid', 'taskstartenable',
            'taskstart', 'taskendenable', 'taskend']);

        $milestones = new backup_nested_element('milestones');
        $milestone = new backup_nested_element('milestone', ['id'], [
            'ordering', 'groupid', 'userid', 'created', 'modified', 'lastuserid',
            'abstract', 'description', 'descriptionformat', 'covered', 'cost', 'timetocomplete', 'deadline',
            'deadlineenable']);

        $deliverables = new backup_nested_element('deliverables');
        $deliverable = new backup_nested_element('deliverable', ['id'], [
            'fatherid', 'ordering', 'groupid', 'userid', 'created', 'modified',
            'lastuserid', 'abstract', 'description', 'descriptionformat', 'status', 'milestoneid',
            'localfile', 'url']);

        $validations = new backup_nested_element('validations');
        $validationsession = new backup_nested_element('validationsession', ['id'], [
            'groupid', 'datecreated', 'dateclosed', 'createdby', 'untracked',
            'missing', 'buggy', 'toenhance', 'refused', 'accepted']);

        $validationsessions = new backup_nested_element('validationsessions');
        $validationsession = new backup_nested_element('validationsession', ['id'], [
            'groupid', 'datecreated', 'dateclosed', 'createdby', 'untracked', 'missing', 'buggy', 'toenhance', 'refused', 'accepted']);
        $validationresults = new backup_nested_element('validationresults');
        $validationresult = new backup_nested_element('validationresult', ['id'], [
            'groupid', 'reqid', 'validatorid', 'validationsessionid', 'lastchangedate', 'status', 'comment']);

        $links = new backup_nested_element('links');
        $spectoreqs = new backup_nested_element('spectoreqs');
        $spectoreq = new backup_nested_element('spectoreq', ['id'], ['groupid', 'specid', 'reqid']);
        $tasktospecs = new backup_nested_element('tasktospecs');
        $tasktospec = new backup_nested_element('tasktospec', ['id'], ['groupid', 'taskid', 'specid']);
        $tasktodelivs = new backup_nested_element('tasktodelivs');
        $tasktodeliv = new backup_nested_element('tasktodeliv', ['id'], ['groupid', 'taskid', 'delivid']);
        $taskdeps = new backup_nested_element('taskdeps');
        $taskdep = new backup_nested_element('taskdep', ['id'], ['groupid', 'master', 'slave']);

        $domains = new backup_nested_element('domains');
        $qualifier = new backup_nested_element('qualifier', ['id'], ['domain', 'code', 'label', 'description']);

        $assessments = new backup_nested_element('assessments');
        $assessment = new backup_nested_element('assessment', ['id'], ['groupid', 'userid', 'itemid', 'itemclass',
                                                                                 'criterion', 'grade']);

        $criteria = new backup_nested_element('criteria');
        $criterion = new backup_nested_element('criterion', ['id'], ['criterion', 'label', 'weight', 'isfree']);

        // Build the tree.

        $techproject->add_child($globaldomains);
        $globaldomains->add_child($globalqualifier);

        $techproject->add_child($heading);

        $techproject->add_child($requirements);
        $requirements->add_child($requirement);

        $techproject->add_child($specifications);
        $specifications->add_child($specification);

        $techproject->add_child($tasks);
        $tasks->add_child($task);

        $techproject->add_child($milestones);
        $milestones->add_child($milestone);

        $techproject->add_child($deliverables);
        $deliverables->add_child($deliverable);

        $techproject->add_child($validationsessions);
        $validationsessions->add_child($validationsession);
        $validationsession->add_child($validationresults);
        $validationresults->add_child($validationresult);

        $techproject->add_child($links);
        $links->add_child($spectoreqs);
        $spectoreqs->add_child($spectoreq);

        $links->add_child($tasktospecs);
        $tasktospecs->add_child($tasktospec);

        $links->add_child($tasktodelivs);
        $tasktodelivs->add_child($tasktodeliv);

        $techproject->add_child($assessments);
        $assessments->add_child($assessment);

        $techproject->add_child($criteria);
        $criteria->add_child($criterion);

        // Define sources.
        $techproject->set_source_table('techproject', ['id' => backup::VAR_ACTIVITYID]);
        $sql = "
            SELECT
                *
            FROM
                {techproject_qualifier}
            WHERE
                'projectid' = :projectid
        ";
        $globalqualifier->set_source_sql($sql, ['projectid' => ['sqlparam' => 0]]);

        if ($userinfo) {
            $heading->set_source_table('techproject_heading', ['projectid' => backup::VAR_ACTIVITYID]);
            $requirement->set_source_table('techproject_requirement', ['projectid' => backup::VAR_ACTIVITYID]);
            $specification->set_source_table('techproject_specification', ['projectid' => backup::VAR_ACTIVITYID]);
            $task->set_source_table('techproject_task', ['projectid' => backup::VAR_ACTIVITYID]);
            $milestone->set_source_table('techproject_milestone', ['projectid' => backup::VAR_ACTIVITYID]);
            $deliverable->set_source_table('techproject_deliverable', ['projectid' => backup::VAR_ACTIVITYID]);

            $spectoreq->set_source_table('techproject_spec_to_req', ['projectid' => backup::VAR_ACTIVITYID]);
            $tasktospec->set_source_table('techproject_task_to_spec', ['projectid' => backup::VAR_ACTIVITYID]);
            $tasktodeliv->set_source_table('techproject_task_to_deliv', ['projectid' => backup::VAR_ACTIVITYID]);
            $taskdep->set_source_table('techproject_task_dependency', ['projectid' => backup::VAR_ACTIVITYID]);

            $assessment->set_source_table('techproject_assessment', ['projectid' => backup::VAR_ACTIVITYID]);

            $validationsession->set_source_table('techproject_valid_session', ['projectid' => backup::VAR_ACTIVITYID]);
            $params = ['projectid' => backup::VAR_ACTIVITYID, 'validationsessionid' => backup::VAR_PARENTID];
            $validationresult->set_source_table('techproject_valid_state', $params);

            // We need take default and local qualifiers.
            $sql = "
                SELECT
                    *
                FROM
                    {techproject_qualifier}
                WHERE
                    projectid = :projectid OR
                    projectid = 0
            ";
            $qualifier->set_source_sql($sql, ['projectid' => backup::VAR_ACTIVITYID]);

        } else {
            $qualifier->set_source_table('techproject_qualifier', ['projectid' => ['sqlparam' => 0]]);
        }

        // Define id annotations.
        $requirement->annotate_ids('user', 'userid');
        $requirement->annotate_ids('user', 'lastuserid');
        $specification->annotate_ids('user', 'userid');
        $specification->annotate_ids('user', 'lastuserid');
        $task->annotate_ids('user', 'owner');
        $task->annotate_ids('user', 'assignee');
        $task->annotate_ids('user', 'userid');
        $task->annotate_ids('user', 'lastuserid');
        $milestone->annotate_ids('user', 'userid');
        $milestone->annotate_ids('user', 'lastuserid');
        $deliverable->annotate_ids('user', 'userid');
        $assessment->annotate_ids('user', 'userid');
        $validationresult->annotate_ids('user', 'validatorid');

        $requirement->annotate_ids('group', 'groupid');
        $specification->annotate_ids('group', 'groupid');
        $task->annotate_ids('group', 'groupid');
        $milestone->annotate_ids('group', 'groupid');
        $deliverable->annotate_ids('group', 'groupid');
        $spectoreq->annotate_ids('group', 'groupid');
        $tasktospec->annotate_ids('group', 'groupid');
        $tasktodeliv->annotate_ids('group', 'groupid');
        $taskdep->annotate_ids('group', 'groupid');
        $validationsession->annotate_ids('group', 'groupid');
        $validationresult->annotate_ids('group', 'groupid');
        $assessment->annotate_ids('group', 'groupid');

        // Define file annotations.
        $techproject->annotate_files('mod_techproject', 'intro', null); // This file area hasn't itemid.
        $techproject->annotate_files('mod_techproject', 'abstract', null); // This file area hasn't itemid.
        $techproject->annotate_files('mod_techproject', 'rationale', null); // This file area hasn't itemid.
        $techproject->annotate_files('mod_techproject', 'environment', null); // This file area hasn't itemid.
        $requirement->annotate_files('mod_techproject', 'requirementdescription', 'id');
        $specification->annotate_files('mod_techproject', 'specificationdescription', 'id');
        $task->annotate_files('mod_techproject', 'taskdescription', 'id');
        $milestone->annotate_files('mod_techproject', 'milestonedescription', 'id');
        $deliverable->annotate_files('mod_techproject', 'deliverabledescription', 'id');
        $techproject->annotate_files('mod_techproject', 'localfile', null);
        $techproject->annotate_files('mod_techproject', 'xslfilter', null); // This file area hasn't itemid.
        $techproject->annotate_files('mod_techproject', 'cssfilter', null); // This file area hasn't itemid.

        // Return the root element (techproject), wrapped into standard activity structure.
        return $this->prepare_activity_structure($techproject);
    }
}
