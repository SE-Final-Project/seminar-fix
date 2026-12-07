<?php
	include_once('Oppms_controller.php');
    class Inessential_file_by_sam extends PPMS_Controller{
		function showtamplate(){
			$this->output('OPPMS/admin/v_show_template_config.php');
		}
		function show_view(){
            $this->output('OPPMS/v_test_sam.php');
        }
		
		function show_view2(){
			//print_r($this->input->post('SS'));
			$TypePsp = $this->input->post('SS');
			$seq = 1;
			foreach($TypePsp as $Loop){
				++$sql;
				echo 'Index='.$Loop.' Seq='.$sql.'<br>';
				
			}
            //$this->output('PPMS/v_test_sam.php');
        }
	
	
	
	
		
	}
?>