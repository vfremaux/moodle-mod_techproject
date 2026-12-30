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
 * Global Search Engine for Moodle
 *
 * @package mod_techproject
 * @author Valery Fremaux [valery.fremaux@gmail.com] > 1.8
 * Date 2008/03/31
 * @license http://www.gnu.org/copyleft/gpl.html GNU Public License
 *
 * document handling for techproject activity module
 * @copyright  2013 Valery Fremaux
 */

namespace mod_techproject\local\search;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

use StdClass;
use local_search\document;

/**
 * a class for representing searchable information
 *
 */
class techproject_entry_document extends document {
    /**
     * constructor
     * @param objectref $entry
     * @param int $courseid
     * @param int $contextid
     */
    public function __construct(&$entry, $courseid, $contextid) {
        // Generic information.
        $doc = new StdClass();
        $doc->docid     = $entry['id'];
        $doc->documenttype  = 'techproject';
        $doc->itemtype      = $entry['entry_type'];
        $doc->contextid     = $contextid;

        $doc->title     = $entry['abstract'];
        $doc->author    = ($entry['userid']) ? @$entry['author'] : '';
        $doc->contents  = strip_tags($entry['description']);
        $doc->date      = '';
        $doc->url       = document_wrapper::make_link($entry['projectid'], $entry['id'], $entry['entry_type'], $entry['groupid']);

        // Module specific information.
        $data = new StdClass();
        $data->techproject = $entry['projectid'];
        parent::__construct($doc, $data, $courseid, $entry['groupid'], $entry['userid'], "mod/techproject");
    }
}
