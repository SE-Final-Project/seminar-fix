<?php
include_once('Oppms_controller.php');
    class Trung extends OPPMS_Controller{
		function show(){
			$this->output('OPPMS/test/rung.php');
		}
		function show_view(){
            $this->output('OPPMS/admin/v_create_template');
        }
	}
?>