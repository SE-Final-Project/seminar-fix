<?php  
/* Class Attend_student
 * Controller attendence student for parents
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_student extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn astd_report
 * Display attendence student for parents
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-27
*/
	function astd_report(){
		$std_code = "6113391025";// ฟิกไว้ ค่อยลบออก
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$this->load->model($this->sys_path.'/M_attend_report','att_std');
		$date_now = date("Y-m-d");
		$start_date = $date_now." "."00:00:00";
		$end_date = $date_now." "."23:59:59";
		$std_id = $this->attend->get_std_by_code($std_code)->row_array();
		if(!empty($this->input->post("start_date"))){
			$data['start_date'] = splitDateForm1($this->input->post("start_date"));
			$data['end_date'] = splitDateForm1($this->input->post("end_date"));
			$start_date = $data['start_date'];
			$end_date = $data['end_date'];
		}
		//echo $std_id;die;
		if(!empty($std_id['std_id'])){
			$data['rs_astd'] = $this->att_std->get_attend_daily($start_date,$end_date,$std_id['std_id'])->result();
		}else{
			$data['rs_astd'] = "";
		}
		//pre($data['rs_astd']);die;
		$this->output($this->sys_path.'/v_astd_report',$data);
	}//astd_report
	
/* fn astd_summary_report
 * Display attendence student for parents
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-12-6
*/
	function astd_summary_report(){
		$std_code = "6113391025";// ฟิกไว้ ค่อยลบออก
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$this->load->model($this->sys_path.'/M_attend_report','att_std');
		$date_now = date("Y-m-d");
		$start_date = $date_now." "."00:00:00";
		$end_date = $date_now." "."23:59:59";
		$std_id = $this->attend->get_std_by_code($std_code)->row_array();
		if(!empty($this->input->post("start_date"))){
			$data['start_date'] = splitDateForm1($this->input->post("start_date"));
			$data['end_date'] = splitDateForm1($this->input->post("end_date"));
			$start_date = $data['start_date'];
			$end_date = $data['end_date'];
		}
		//echo $std_id;die;
		if(!empty($std_id['std_id'])){
			$data['rs_astd'] = $this->att_std->summary_report_by_std($start_date,$end_date,$std_id['std_id'])->result();
		}else{
			$data['rs_astd'] = "";
		}
		//pre($data['rs_astd']);die;
		$this->output($this->sys_path.'/v_astd_summary_report',$data);
	}//astd_summary_report
	
}
?>
