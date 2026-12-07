<?php  
/* Class Attend_school
 * Controller for attendence school
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_school extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn asch_input
 * Display attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
	function asch_input(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		//echo $this->input->post("date");die;
		if(!empty($this->input->post("date"))){
			$this->attend->insert_all(date("Y-m-d"));
		}
		$this->attend->asch_update_time = date("Y-m-d");
		$att_today = $this->attend->get_attend_today()->result();
		// echo "<pre>";
		// print_r($att_today);die;
		if(!empty($att_today)){
			$start_date = date("Y-m-d")." "."00:00:00";
			$end_date = date("Y-m-d")." "."12:00:00";
			$data['rs_attend'] = $this->attend->get_attend_daily_present($start_date,$end_date)->result();
			$data['rs_std'] = $this->attend->get_all_student()->result();
			$this->output($this->sys_path.'/v_asch_input',$data);
		}else{
			if(!empty($this->attend->get_attend_today_status()->result())){
				$start_date = date("Y-m-d")." "."00:00:00";
				$end_date = date("Y-m-d")." "."12:00:00";
				$data['rs_attend'] = $this->attend->get_attend_daily_present($start_date,$end_date)->result();
				$data['rs_std'] = $this->attend->get_all_student()->result();
				$this->output($this->sys_path.'/v_asch_input',$data);
			}else{
				$this->output($this->sys_path.'/v_asch_input_start');
			}
		}
	}//asch_input
	
/* fn asch_input_mc
 * Display attendence school by machine
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2562-01-07
*/
	function asch_input_mc(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		if(!empty($this->input->post("date"))){
			$this->attend->insert_all(date("Y-m-d"));
		}
		$this->attend->asch_update_time = date("Y-m-d");
		$att_today = $this->attend->get_attend_today()->result();
		// echo "<pre>";
		// print_r($att_today);die;
		if(!empty($att_today)){
			$start_date = date("Y-m-d")." "."00:00:00";
			$end_date = date("Y-m-d")." "."23:00:00";
			$data['rs_attend'] = $this->attend->get_attend_daily_present($start_date,$end_date)->result();
			$data['rs_std'] = $this->attend->get_all_student()->result();
			$this->output($this->sys_path.'/v_asch_input_mc',$data);
		}else{
			if(!empty($this->attend->get_attend_today_status()->result())){
				$start_date = date("Y-m-d")." "."00:00:00";
				$end_date = date("Y-m-d")." "."23:00:00";
				$data['rs_attend'] = $this->attend->get_attend_daily_present($start_date,$end_date)->result();
				$data['rs_std'] = $this->attend->get_all_student()->result();
				$this->output($this->sys_path.'/v_asch_input_mc',$data);
			}else{
				$this->output($this->sys_path.'/v_asch_input_start');
			}
		}
	}//asch_input
	
	
/* fn add_attend
 * insert student attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/	
	function add_attend(){
		$data['arr_img'] = array();//array ของรูป นร
		$data['arr_info'] = array();//array ของข้อมูล นร
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$std_code = $this->input->post("std_code");
		$data['rs_attend'] = $this->attend->get_std_by_code($std_code)->row_array();
		$this->attend->asch_std_id = $data['rs_attend']['ps_id'];
		$rs_at = $this->attend->get_attend_by_std_id(date("Y-m-d"))->row_array();
		$this->attend->asch_id = $rs_at['asch_id'];
		//pre($data['rs_attend']);die;
		if(!empty($data['rs_attend'])){
			$img = rg_openPhoto($std_code.".png");
			$std_info = $data['rs_attend']['ps_name']."<br>".$data['rs_attend']['gp_master_name']."<br>".$this->input->post("fullTime");
			// $std_info = $data['rs_attend']['ps_name']."<br>".$data['rs_attend']['gp_master_name']."<br>".$this->input->post("fullTime");
			if(!empty($this->input->post("arr_img"))){
				$data['arr_img'] = $this->input->post("arr_img"); 
				$data['arr_info'] = $this->input->post("arr_info"); 
				//pre($data['arr_img']);//;die;
				if(count($data['arr_img']) > 2){ //มากกว่า 3 รูป 
					//pre($data['arr_img']);
					array_shift($data['arr_img']); //นำรูปแรกออก 
					array_shift($data['arr_info']); //นำข้อมูลแรกออก 
					//die;
				}
			}
			array_push($data['arr_img'],$img); //เพิ่มรูป นร 
			array_push($data['arr_info'],$std_info); //เพิ่มข้อมูล นร  
			// pre($this->input->post());
			// pre($data['arr_img']);
			// die;
			$time = $this->input->post("fullTime");
			$this->attend->asch_tran = $this->input->post("asch_tran");
			$this->attend->asch_datetime = $this->input->post("asch_datetime");
			$this->attend->asch_as_id = $this->check_late_time($time);
			$this->attend->asch_status = "Y";
			$this->attend->update_time_attend();
			// pre($data['rs_attend']);
		}
		echo json_encode($data);
	}//add_attend
	
}
?>
