<?php 
	/*
		Description for Controller/Model/View :
		Last Update By : Chotiros Buncharoen
		Last Update : 22/09/2558 
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class MainReport extends OPPMs_Controller {
		
		//########################################################
		/*--------------------------------------
			Funtion Name : __construct
			Creater : Chotiros Buncharoen
			Last Edit By : Anupun Suwankornkij
			Last Update : 01/10/2558
			Role : เป็น contruct ของ Report
			Referent : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();
			//$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_mainreport');
			$this->load->model('OPPMS/M_ppm_export_defect_log');
			
		}

		function index($pg_id){	
			$estimate = $this->M_ppm_mainreport->GetEstimateByProgramId($pg_id)->row();
			$data["timesec"] = $this->M_ppm_mainreport->Selecttimeperphase($pg_id)->result();
			$data["nameuser"] = $this->M_ppm_export_defect_log->GetUmuser($pg_id)->result();
			$sum =0;
			foreach($data["timesec"] as $row){
				$sum+=$row->timesec;
				// echo $row->timesec."<br>";
			}
			$data["timepersent"] = number_format($sum/$estimate->timeest*100,0);
			$this->output('OPPMS/report/v_allreport',$data);
		
		}
		
	}
?>