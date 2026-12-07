<?php
/*
* Android_REST_API
*
* @author Poobes
* @Create Date 2561-05-10
*/
?>

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Android_REST_API extends Sms_controller {

	public function __construct() {
	parent::__construct();
		$this->load->model($this->config->item("sms_folder")."M_sms_preview","msp");
    	$this->load->model($this->config->item("sms_folder")."m_sms_android_login", "mlg");
		// $this->load->model($this->config->item("sms_folder")."m_sms_evaluation", "mms");
  	}
///////////////////////////////////////////mix
  	public function get_login($Ln_id,$Ln_password){
  		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
  		$lg_person = $this->mlg->get_login($Ln_id,$Ln_password);

  		$numrow = 0;
  		foreach ($lg_person->result() as $value) {
  			$numrow++;
  			if($numrow > 0){
  				$arr["message"] = "true";
  				$arr["IdUser"] = $value->UsID;
  				$arr["UsName"] = $value->UsName;
  				$arr["WgID"] = $value->WgID;
  				$arr["WgNameT"] = $value->WgNameT;
  			}
  		}
  		if ($numrow == 0) {
  			$arr["message"] = "false";
  			$arr["IdUser"] = "0";
  			$arr["UsName"] = "0";
  			$arr["WgID"] = "0";
  			$arr["WgNameT"] = "0";
  			$arr["Error"] = "Incorrect Username and Password";
  		}
  		echo json_encode($arr);
  	}

  	public function search($ps_year,$ps_id_catecgory){
  		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
  		$this->load->model($this->config->item('sms_folder')."m_sms_preview","pv");
  		$year = $ps_year-543;
		if($ps_id_catecgory == "Journal"){
			$rs_jn = $this->pv->getJournal($year);
			// echo "<pre>";
			// print_r($rs_jn->result());
			// echo "</pre>";
			echo json_encode($rs_jn->result() );
		}else if($ps_id_catecgory == "Proceedings"){
			$rs_pc = $this->pv->getProceeding($year);
			echo json_encode($rs_pc->result() );
			// echo "<pre>";
			// print_r($rs_pc->result());
			// echo "</pre>";
		}
	}
	public function search_ionic($ps_year,$ps_id_catecgory){
  		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
  		$this->load->model($this->config->item('sms_folder')."m_sms_preview","pv");
  		$year = $ps_year-543;
		if($ps_id_catecgory == "Journal"){
			$rs_jn = $this->pv->getJournal($year);
			$arr = array();
			foreach($rs_jn->result() as $row){
				$data = array(
							'jou_index' => $row->jou_index,
							'jou_title' => $row->jou_title
				 		);
				array_push($arr, $data);
			}
			echo json_encode($arr);
		}else if($ps_id_catecgory == "Proceedings"){
			$rs_pc = $this->pv->getProceeding($year);
			$arr = array();
			foreach($rs_pc->result() as $row){
				$data = array(
							'jou_index' => $row->pro_index,
							'jou_title' => $row->pro_title
				 		);
				array_push($arr, $data);
			}
			echo json_encode($arr);
		}
	}

	public function dateStatusNisit()
	{
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
		$date_nisit = $this->mlg->get_date_status();
		$arr = array();
		foreach($date_nisit->result() as $row){
			$data = array(
						'ss_id' => $row->ss_id,
						'ss_date' => fullDateTH3($row->ss_date),
						'num_nisit' => $row->num_nisit
			 		);
			array_push($arr, $data);
		}
		echo json_encode($arr);
	}

	public function listStudentDate($id){
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
        // $id = $this->input->
        $list_student = $this->mlg->get_student_date($id);
				$arr = array();
				foreach($list_student->result() as $row){
					$data = array(
								'ss_id' => $row->ss_id,
								'ss_date' => fullDateTH3($row->ss_date),
								'ps_name' => $row->ps_name
					 		);
					array_push($arr, $data);
				}
				echo json_encode($arr);
        // echo json_encode($list_student->result());
	}

	public function listStudentGroup($id){
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
        // $id = $this->input->
        $list_student = $this->mlg->get_student_group($id);
        echo json_encode($list_student->result());
	}

	public function listStudentGroupData($ps_id){
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
        $data_student = $this->mlg->get_show_data_nisit($ps_id);
        $jou = $this->mlg->get_jou($ps_id)->result();
        $pro = $this->mlg->get_pro($ps_id)->result();
        $catecgory = 0;
        if($jou != null){
        	$catecgory = 1;
        }else if($pro != null){
        	$catecgory = 2;
        }
        $arr = array();
        if($catecgory == 1){
        	foreach ($jou as $jou_value) {
				foreach($data_student->result() as $row){
					$data = array(
								'ps_code' => $row->ps_code,
								'ps_name' => $row->ps_name,
								'gp_master_name' => $row->gp_master_name,
								'thm_title' => $row->thm_title,
								'ss_date' => fullDateTH3($row->ss_date),
								'ps_seq' => $row->ps_seq,
								'jou_name' => $jou_value->jou_title
					 		);
					array_push($arr, $data);
				}
        	}
		}else if($catecgory == 2){
			foreach ($pro as $pro_value) {
				foreach($data_student->result() as $row){
					$data = array(
								'ps_code' => $row->ps_code,
								'ps_name' => $row->ps_name,
								'gp_master_name' => $row->gp_master_name,
								'thm_title' => $row->thm_title,
								'ss_date' => fullDateTH3($row->ss_date),
								'ps_seq' => $row->ps_seq,
								'jou_name' => $pro_value->pro_name
					 		);
					array_push($arr, $data);
				}
			}
		}
		echo json_encode($arr);
	}

	public function get_ps_details_ajax($id){
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS, HEAD");
        header ('Content-type: application/json; charset=utf-8');
		$this->load->model($this->config->item("sms_folder")."M_student_index3","msi");
	    $qu_ps_detail = $this->msi->get_ps_details($id)->result();
	    //pre($qu_ps_detail);
	    $arr = array();
	    foreach($qu_ps_detail as $row){
	    	if($row->jou_id != ""){
	    		$data = array(
					'thm_title' => $row->thm_title,
					'gp_master_name' => $row->gp_master_name,
					'jou_index' => $row->jou_index,
					'jou_title' => $row->jou_title
		 		);
				array_push($arr, $data);
	    	}
	    	else if($row->pro_id != ""){
	    		$data = array(
					'thm_title' => $row->thm_title,
					'gp_master_name' => $row->gp_master_name,
					'jou_index' => $row->pro_index,
					'jou_title' => $row->pro_title
		 		);
				array_push($arr, $data);
	    	}
	    }

	    echo json_encode($arr);
  }
  //เอาtheme อาจารย์
  public function get_theme_teacher($id){
  	$theme = $this->mlg->get_theme_teacher($id);
			echo json_encode( $theme->result() );
  }
  public function get_groupnisit_theme($id,$thm_id){
  	$theme = $this->mlg->get_nisit_group_theme($id,$thm_id);
			echo json_encode($theme->result());
  }
//////////////////////////////////////////////////

		//mean
		public function get_topic($id){
			header('Access-Control-Allow-Origin: *');

			$topic = $this->mlg->get_topic($id);
			echo json_encode($arrayName = array('datamean' => $topic->result() ));
		}

		//thud
		public function get_theme($id){
			header('Access-Control-Allow-Origin: *');

			$theme = $this->mlg->get_theme($id);
			echo json_encode($arrayName = array('datathud' => $theme->result() ));
		}

		public function get_jame(){
			header('Access-Control-Allow-Origin: *');

			$theme = $this->mlg->get_jame($id);
			echo json_encode($arrayName = array('datajame' => $theme->result() ));
		}
		//mean
		// public function get_theme($id){
		// 	header('Access-Control-Allow-Origin: *');
		// 	$id = 1;
		// 	$theme = $this->mlg->get_theme($id);
		// 	echo json_encode($arrayName = array('datathud' => $theme->result() ));
		// }

		//petch
		public function get_preview(){
			header('Access-Control-Allow-Origin: *');
			$id = 1;
			$year = $this->msp->get_year();
			echo json_encode($arrayName = array('datathud' => $year->result() ));
		}
		public function get_student(){
			header('Access-Control-Allow-Origin: *');
			$person = $this->mlg->get_person();
			// pre($person);
			echo json_encode($arrayName = array('ps_id' => $person->result() ));
		}


}

?>
