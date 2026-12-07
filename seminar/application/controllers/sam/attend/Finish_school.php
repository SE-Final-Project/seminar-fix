<?php  
/* Class Attend_finish_school
 * Controller for attendence school
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Finish_school extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn fsch_input
 * Display finish school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-5
*/
	function fsch_input(){
		$this->load->model($this->sys_path.'/M_finish_school','finish');
		$start_date = date("Y-m-d")." "."00:00:00";
		$end_date = date("Y-m-d")." "."23:59:59";
		$data['rs_finish'] = $this->finish->get_finish_daily($start_date,$end_date)->result();
		$data['rs_std'] = $this->finish->get_all_student()->result();
		$this->output($this->sys_path.'/v_fsch_input',$data);
	}//fsch_input
	
/* fn fsch_input_mc
 * Display finish school by machine
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2562-01-07
*/
	function fsch_input_mc(){
		$this->load->model($this->sys_path.'/M_finish_school','finish');
		$start_date = date("Y-m-d")." "."00:00:00";
		$end_date = date("Y-m-d")." "."23:59:59";
		$data['rs_finish'] = $this->finish->get_finish_daily($start_date,$end_date)->result();
		$data['rs_std'] = $this->finish->get_all_student()->result();
		$this->output($this->sys_path.'/v_fsch_input_mc',$data);
	}//fsch_input
	
	
/* fn add_finish
 * insert student finishence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-5
*/	
	function add_finish(){
		$data['arr_img'] = array();//array ของรูป นร
		$data['arr_info'] = array();//array ของข้อมูล นร
		$this->load->model($this->sys_path.'/M_finish_school','finish');
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$std_code = $this->input->post("std_code");
		$data['rs_finish'] = $this->finish->get_std_by_code($std_code)->row_array();
		$this->finish->fsch_std_id = $data['rs_finish']['ps_id'];
		//pre($data['rs_finish']);die;
		if(!empty($data['rs_finish'])){
			$img = rg_openPhoto($std_code.".png");
			$std_info = $data['rs_finish']['ps_name']."<br>".$data['rs_finish']['gp_master_name']."<br>".$this->input->post("fullTime");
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
			//pre($data['arr_img']);
			//die;
			
			$this->attend->asch_std_id = $data['rs_finish']['ps_id'];
			$att_id = $this->attend->get_attend_by_std_id(date("Y-m-d"))->result();
			$time = $this->input->post("fullTime");
			$this->finish->fsch_tran = $this->input->post("fsch_tran");
			$this->finish->fsch_datetime = $this->input->post("fsch_datetime");
			$this->finish->fsch_as_id = $this->check_late_time($time);
			$this->finish->fsch_status = "Y";
			
			$this->finish->insert();
			if(empty($att_id)){//เวลาเข้าเรียน
				$this->attend->asch_tran = $this->input->post("fsch_tran");
				$this->attend->asch_datetime = $this->input->post("fsch_datetime");
				$this->attend->asch_as_id = $this->check_late_time($time);
				$this->attend->asch_status = "Y";
				$this->attend->insert();
				
			}
			//pre($data['rs_finish']);
		}
		
		echo json_encode($data);
	}//add_finish
	
}
?>
