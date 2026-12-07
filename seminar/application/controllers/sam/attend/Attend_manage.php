<?php  
/* Class Attend_school
 * Controller for Manage attendence school
 * @author: Teerawat
 * @Create Date: 2561-10-29
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_manage extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn asch_input
 * Display manage attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-29
*/
	function asch_manage(){
			//$data["message"] = "";
			$this->load->model($this->sys_path.'/M_attend_school','attend');
			$this->load->model($this->sys_path.'/M_finish_school','finish');
			$this->load->model($this->sys_path.'/M_attend_status','att_sta');
			$this->load->model($this->sys_path.'/M_attend_late_time','att_late');
			$date_now = date("Y-m-d");
			//$late_time = $this->att_late->get_late_time_by_date($date_now);
			// $data['rs_std'] = $this->attend->get_all_student()->result();
			$start_date = $date_now." "."00:00:00";
			$end_date = $date_now." "."23:59:59";
			$ss_date = $this->input->post("ss_date") ? $this->input->post("ss_date") : $date_now;
			
			// $data['rs_year'] = $this->attend->get_all_std_year()->result();
			// $data['rs_acyear'] = '';//$this->attend->get_all_ac_year()->result();
			// $data['rs_sta'] = $this->att_sta->get_all()->result();
			/* search */
			if(!empty($this->input->post("ss_date"))){
				// echo $ss_date;
				$data['rs_attend'] = $this->attend->get_attend_daily($ss_date)->result();
				
				// echo $this->attend->db->last_query();
				// $data['start_date'] = splitDateForm1($this->input->post("start_date"));
				// $data['end_date'] = splitDateForm1($this->input->post("end_date"));
				// $data['std_acyear'] = $this->input->post("std_acyear");
				// $data['std_year'] = $this->input->post("std_year");
				// $data['std_group'] = $this->input->post("std_group");
				// $data['as_id'] = $this->input->post("as_id_search");
				// $data['rs_attend'] = $this->attend->get_attend_std($data['start_date'],$data['end_date'],$data['std_acyear'],$data['std_year'],$data['std_group'],$data['as_id'])->result();			
				$this->output($this->sys_path.'/v_asch_manage',$data);
			/* insert */
			//}else if(!empty($this->input->post("std_code"))){
			//}else if(!empty($this->input->post("std_code"))){
				/* $std_code = $this->input->post("std_code");
				$std_id = $this->attend->get_std_by_code($std_code)->row_array();
				$att_type = $this->input->post("att_type");
				if(!empty($att_type) && $att_type != 1){//เช็คการเลือก มาเรียน และมาสาย
					$this->finish->fsch_std_id = $std_id['std_id'];
					$fsch_datetime = $this->input->post("asch_datetime");
					$fini_id = $this->finish->get_finish_by_std_id(splitDateForm1($fsch_datetime))->result();
					if(empty($fini_id)){//เวลาเลิกเรียน
						if($att_type == "finish"){
							$this->attend->asch_std_id = $std_id['std_id'];
							$att_id = $this->attend->get_attend_by_std_id(splitDateForm1($fsch_datetime))->result();
							$this->finish->fsch_datetime = splitDateForm1($fsch_datetime)." ".$this->input->post("attend_time");
							$this->finish->fsch_as_id = 1;
							$this->finish->fsch_tran = $this->input->post("asch_tran");
							$this->finish->fsch_status = "Y";
							$this->finish->insert();
							$start_date = splitDateForm1($fsch_datetime)." "."00:00:00";
							$end_date = splitDateForm1($fsch_datetime)." "."23:59:59";
							$data['fsch_datetime'] = $fsch_datetime;
							$data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
						
						}
						
						if(empty($att_type) || empty($att_id)){//เวลาเข้าเรียน
							$this->attend->asch_std_id = $std_id['std_id'];
							$asch_datetime = $this->input->post("asch_datetime");
							$att_id = $this->attend->get_attend_by_std_id(splitDateForm1($fsch_datetime))->result();
							if(empty($att_id)){
								$attend_time = $this->input->post("attend_time");
								$as_id = $this->input->post("as_id");
								if($as_id <= 2){
									$this->attend->asch_as_id = $this->check_late_time($attend_time,splitDateForm1($asch_datetime));
									$this->attend->asch_tran = $this->input->post("asch_tran");
								}else{
									$this->attend->asch_as_id = $as_id;
									$this->attend->asch_tran = 0;
									$attend_time = "00:00:00";
								}
								$this->attend->asch_datetime = splitDateForm1($asch_datetime)." ".$attend_time;
								$this->attend->asch_status = "Y";
								$this->attend->insert();
							}
							$start_date = splitDateForm1($asch_datetime)." "."00:00:00";
							$end_date = splitDateForm1($asch_datetime)." "."23:59:59";
							$data['asch_datetime'] = $asch_datetime;
							$data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
						} */
					// }else{
						//$data["message"] = "นักเรียนลงเวลาเลิกเรียนแล้ว";
						// $data['fsch_datetime'] = $fsch_datetime;
						// $data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
					// }
					
				// }else if($att_type==1){ //เช็คการเลือก ลา และขาด
					// $this->attend->asch_std_id = $std_id['std_id'];
					// $att_id = $this->attend->get_attend_by_std_id(splitDateForm1($this->input->post("asch_datetime")))->result();
					// if(empty($att_id)){
						// $asch_datetime = $this->input->post("asch_datetime");
						// $this->attend->asch_std_id = $std_id['std_id'];
						// $this->attend->asch_as_id = $this->input->post("as_id");
						// $this->attend->asch_tran = 0;
						// $this->attend->asch_datetime = splitDateForm1($asch_datetime)." "."00:00:00";
						// $this->attend->asch_status = "Y";
						// $this->attend->insert();
						// $this->finish->fsch_std_id = $std_id['std_id'];
						// $this->finish->fsch_as_id = $this->input->post("as_id");
						// $this->finish->fsch_tran = 0;
						// $this->finish->fsch_datetime = splitDateForm1($asch_datetime)." "."00:00:00";
						// $this->finish->fsch_status = "Y";
						// $this->finish->insert();
					// }
				// }
				// echo json_encode($data);
			}else{
				// echo $ss_date;
				$data['rs_attend'] = $this->attend->get_attend_daily($ss_date)->result();
				// pre($data);
				$this->output($this->sys_path.'/v_asch_manage',$data);
			}
			
			
	}//asch_manage
	
/* delete student attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-07
*/	
	function delete_attend(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$this->load->model($this->sys_path.'/M_finish_school','finish');
		$this->attend->asch_id = $this->input->post("asch_id");
		$this->attend->delete();
		$this->finish->fsch_id = $this->input->post("fsch_id");
		$this->finish->delete();
		$data="delete";
		echo json_encode($data);
	}

/* update student attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-12
*/	
	function update_time_attend(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$this->load->model($this->sys_path.'/M_finish_school','finish');
		
		
			//if(!empty($this->input->post("asch_time"))){
				$date = $this->input->post("asch_date");
				$time = $this->input->post("asch_datetime");
				$this->attend->asch_id = $this->input->post("asch_id");
				$this->attend->asch_status = "Y";
				if($this->input->post("as_id") <= 2){
					$this->attend->asch_as_id = $this->check_late_time($time,$date);
					$asch_datetime = $date." ".$time;
					$this->attend->asch_tran = $this->input->post("asch_tran");
				}else{
					$asch_datetime = $date." "."00:00:00";
					$this->attend->asch_as_id = $this->input->post("as_id");
					$this->attend->asch_tran = 0;
				}
				$this->attend->asch_datetime = $asch_datetime;
				$this->attend->update_time_attend();
			//}
			//if(!empty($this->input->post("fsch_time"))){
				$date = $this->input->post("asch_date");
				$time = $this->input->post("fsch_datetime");
				$this->finish->fsch_id = $this->input->post("fsch_id");
				$this->finish->fsch_status = "Y";
				if($this->input->post("as_id") <= 2){
					$this->finish->fsch_as_id = $this->input->post("as_id");
					$fsch_datetime = $date." ".$time;
					$this->finish->fsch_tran = $this->input->post("fsch_tran");
				}else{
					$fsch_datetime = $date." "."00:00:00";
					$this->finish->fsch_as_id = $this->input->post("as_id");
					$this->finish->fsch_tran = 0;
				}
				$this->finish->fsch_datetime = $fsch_datetime;
				$this->finish->update_time_finish();
			//}
		
		$data="update";
		echo json_encode($data);
	}
	
/* get attend status with ajax
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-20
*/	
	function get_attend_status(){
		$this->load->model($this->sys_path.'/M_attend_status','att_sta');
		$data = $this->att_sta->get_all()->result();
		echo json_encode($data);
	}
	
	function get_date_latest_year1(){
		// echo $this->sys_path;
		$this->load->model('sam/M_sms_session','mss');
		
		$selected = $this->input->post('selected');
		// $selected = '2018';
		$arr = $this->mss->get_date_latest_year()->result();
		$option_result = [];
		$option_array = [];
		foreach($arr as $row){
			
			$option_array[$row->ss_date] = fullDateTH3($row->ss_date);
			// array_push($option_result,$row->ss_date ."=>". fullDateTH3($row->ss_date));
			
		}
		// pre($option_array);
		$data = form_dropdown("ss_date",$option_array	,$selected ,' id="ss_date" class="form-control" ');
		$this->json_data['dropdown_coAcY'] = $data;
		$this->json_data['error'] = 0;
		echo json_encode($this->json_data);
		
	} 
	
	function get_date_latest_year()
	{
		// echo $this->sys_path;
		$this->load->model('sam/M_sms_session', 'mss');

		$selected = $this->input->post('selected');
		// $selected = '2018';
		$arr = $this->mss->get_date_latest_year()->result();
		$option_result = [];
		foreach ($arr as $row) {
			$option_result += [$row->ss_date => fullDateTH3($row->ss_date)];
		}

		$data = form_dropdown("ss_date", $option_result, $selected, ' id="ss_date" class="form-control" ');
		$this->json_data['dropdown_coAcY'] = $data;
		$this->json_data['error'] = 0;
		echo json_encode($this->json_data);
	} // get_dropdown_coAcY	onchange="get_coTmId()"
	
	/* get attend status with ajax
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-20sd
*/
	function get_attend_detail_by_date()
	{
		$this->load->model($this->sys_path . '/M_attend_school', 'attend');
		$this->attend->asch_datetime = $this->input->post('asch_datetime');
		$data = $this->attend->get_attend_detail_by_date()->result();
		// $data = 'test';
		// pre($data);
		echo json_encode($data);
	}
	function update_status()
	{
		$this->load->model($this->sys_path . '/M_attend_school', 'attend');
		$this->attend->asch_as_id = $this->input->post('asch_as_id');
		$this->attend->asch_id = $this->input->post('asch_id');
		$this->attend->update_status();
	}
	
}
?>
