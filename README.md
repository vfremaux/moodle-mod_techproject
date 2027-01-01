moodle-mod_techproject
======================

A module for teaching and handling technical project management using an IEEE procedure.

Version information
===================

Checkout the branch matching your moodle installation.

Featuring
=========

Techproject is a Very Complete pedagogic tool for project learning in a technical environement and
methodology. It can be used either for real project handling or just for teaching with groups of
project students.

Techproject handles and records a set of "description entities" that follows the usual IEEE project developement track : 

1 - Requirement spécification and elicitaiton

2 - Product specification

3 - Realization tasks scheduled into ...

4 - Project miletones ... for making ....

5 - Deliverables that finally will be checked for recevability within ...

6 - Validation sessions

Each description entity unless Milestone and Validation session are tree-shaped and can be used for continuous 
refinement description. This will help students and teacher to drive the refinement process while making a conception, from 
a rough description to a more detailed view.

Cross linking and completion propagation
========================================

Each entity can be linked to other entities from other trees (i.e. Requirepents can be bound to specification) thus tracking coverage and 
work completion. Completion and costs indicators propagate up in the task tree and transversaly up to inital requirements to display
a full project coverage view.

Tasks can be assigned to people so individual workplans can be tracked. 

Using groups
============

The Techproject uses the Moodle course groups to separate a course audience in several project teams, each one
evoluating at his own speed in the same techproject instance. Data can be easily copied from a tree to another, or a from a gorup to another group.

2025011400 (X.X.0004)
==================

Search documents : aligned with the local_search document wrapper model (<component>\local\search\document_wrapper). Fixes document class names and namespaces, undefined variables, get_content_for_index() signature, db_names() format, document types constants (now plain literals) and access checks.

2025011400 (X.X.0005)
Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.
Coding style: MOODLE_INTERNAL checks are added or moved before the first instruction of the included PHP files.

2025011400 (X.X.0006)
Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused variables...). No
functional change.

2025011400 (X.X.0007)
Coding style: multi-line calls, class braces, control structures and switch cases now follow the PSR12 rules. No
functional change.
