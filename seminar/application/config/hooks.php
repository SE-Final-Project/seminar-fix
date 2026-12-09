<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/

// Buffer output the way php.ini output_buffering=4096 did before this app moved to a bare php:8.4 image whose php.ini has
// no output_buffering line. With buffering off, any byte printed before a header (a BOM, text before the opening php tag,
// extra blank lines after the closing php tag) makes session_start(), redirect() and the status codes of show_error() fail.
// See hooks/output_buffering.php.
$hook['pre_system'][] = array('class' => '', 'function' => 'start_output_buffering', 'filename' => 'output_buffering.php', 'filepath' => 'hooks');
