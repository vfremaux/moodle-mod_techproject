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
 * Backup techproject activity task of the mod_techproject plugin.
 *
 * @package    mod_techproject
 * @copyright  2010 onwards Valery Fremaux {@link }
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->dirroot.'/mod/techproject/backup/moodle2/backup_techproject_settingslib.php'); // Because it exists (must).
require_once($CFG->dirroot.'/mod/techproject/backup/moodle2/backup_techproject_stepslib.php'); // Because it exists (must).

/**
 * techproject backup task that provides all the settings and steps to perform one
 * complete backup of the activity
 */
class backup_techproject_activity_task extends backup_activity_task {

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
        // Choice only has one structure step.
        $this->add_step(new backup_techproject_activity_structure_step('techproject_structure', 'techproject.xml'));
    }

    /**
     * Code the transformations to perform in the activity in
     * order to get transportable (encoded) links
     */
    public static function encode_content_links($content) {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');

        // Link to the list of techprojects.
        $search = "/(".$base."\/mod\/techproject\/index.php\?id\=)([0-9]+)/";
        $content = preg_replace($search, '$@TECHPROJECTINDEX*$2@$', $content);

        // Link to techproject view by moduleid.
        $search = "/(".$base."\/mod\/techproject\/view.php\?id\=)([0-9]+)/";
        $content = preg_replace($search, '$@TECHPROJECTVIEWBYID*$2@$', $content);

        return $content;
    }
}
