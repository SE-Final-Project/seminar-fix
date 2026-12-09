<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function start_output_buffering()
{
	ob_start(null, 4096); // same as php.ini output_buffering=4096
}
