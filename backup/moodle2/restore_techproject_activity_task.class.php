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
 * Restore techproject activity task of the mod_techproject plugin.
 *
 * @package mod_techproject
 * @subpackage backup-moodle2
 * @copyright 2012 Valery Fremaux
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->dirroot.'/mod/techproject/backup/moodle2/restore_techproject_stepslib.php'); // Because it exists (must).

/**
 * label restore task that provides all the settings and steps to perform one
 * complete restore of the activity
 */
class restore_techproject_activity_task extends restore_activity_task {

    /**
     * Define (add) particular settings this activity can have
     */
    protected function define_my_settings() {
        // No particular settings for this activity.
        assert(1);
    }

    /**
     * Define (add) particular steps this activity can have
     */
    protected function define_my_steps() {
        // Techproject only has one structure step.
        $this->add_step(new restore_techproject_activity_structure_step('techproject_structure', 'techproject.xml'));
    }

    /**
     * Define the contents in the activity that must be
     * processed by the link decoder
     */
    public static function define_decode_contents() {
        $contents = [];

        $contents[] = new restore_decode_content('techproject', ['intro'], 'techproject');
        $contents[] = new restore_decode_content('techproject_heading', ['abstract'], 'techproject');
        $contents[] = new restore_decode_content('techproject_heading', ['rationale'], 'techproject');
        $contents[] = new restore_decode_content('techproject_heading', ['environment'], 'techproject');
        $contents[] = new restore_decode_content('techproject_requirement', ['description'], 'techproject');
        $contents[] = new restore_decode_content('techproject_specification', ['description'], 'techproject');
        $contents[] = new restore_decode_content('techproject_task', ['description'], 'techproject');
        $contents[] = new restore_decode_content('techproject_milestone', ['description'], 'techproject');
        $contents[] = new restore_decode_content('techproject_deliverable', ['description'], 'techproject');
        $contents[] = new restore_decode_content('techproject_valid_state', ['comment'], 'techproject');

        return $contents;
    }

    /**
     * Define the decoding rules for links belonging
     * to the activity to be executed by the link decoder
     */
    public static function define_decode_rules() {
        $rules = [];

        $rules[] = new restore_decode_rule('TECHPROJECTINDEX', '/mod/techproject/index.php?id=$1', 'course');
        $rules[] = new restore_decode_rule('TECHPROJECTVIEWBYID', '/mod/techproject/view.php?id=$1', 'course_module');

        return [];
    }

    /**
     * Define the restore log rules that will be applied
     * by the {@link restore_logs_processor} when restoring
     * label logs. It must return one array
     * of {@link restore_log_rule} objects
     */
    public static function define_restore_log_rules() {
        $rules = [];

        $rules[] = new restore_log_rule('techproject', 'add', 'view.php?id={course_module}', '{techproject}');
        $rules[] = new restore_log_rule('techproject', 'update', 'view.php?id={course_module}', '{techproject}');
        $rules[] = new restore_log_rule('techproject', 'view', 'view.php?id={course_module}', '{techproject}');
        $rules[] = new restore_log_rule('techproject', 'grade', 'view.php?id={course_module}', '{techproject}');

        return $rules;
    }

    /**
     * Define the restore log rules that will be applied
     * by the {@link restore_logs_processor} when restoring
     * course logs. It must return one array
     * of {@link restore_log_rule} objects
     *
     * Note this rules are applied when restoring course logs
     * by the restore final task, but are defined here at
     * activity level. All them are rules not linked to any module instance (cmid = 0)
     */
    public static function define_restore_log_rules_for_course() {
        $rules = [];

        $rules[] = new restore_log_rule('techproject', 'view all', 'index.php?id={course}', null);

        return $rules;
    }
}
