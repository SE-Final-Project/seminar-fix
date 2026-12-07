<?php 
include_once("Oppms_controller.php");
    class Qui_test extends OPPMs_Controller{
		function index(){
		 $this->load->model("OPPMS/M_ppm_phase");
		 $phase = $this->M_ppm_phase->GetAllPhase();
		// var_dump($phase);
		 $this->load->model('OPPMS/M_ppm_report_plansum');
		 $data = $this->M_ppm_report_plansum->GetPhase(1);
		 //var_dump($data);
		 foreach ($phase as $key => $value   ) {
		 	echo $value['phs_name'];
		 	foreach ($data as $key => $value) {
		 		echo $value['pphs_pspt_id']." ";
		 	}
		 	echo "<br>";
		 }
			//foreach ($phase->result() as  $value) {
			//	echo $value->phs_name."<br>";
			//}
		}
	}
?>