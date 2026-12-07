<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/../../UMS/UMS_Controller.php");
class Attend_con extends UMS_Controller {

	public $sys_dir;//$system_directory
	public $module;
	function __construct(){
		parent::__construct();
		$this->module = '/attend';
		$this->sys_dir = $this->config->item("sms_folder");
	}
	
	function check_late_time($time,$date=""){
		$time = strtotime($time);
		$this->load->model($this->sys_path.'/M_attend_late_time','att_late');
		$as_id = 1;
		if($date == ""){
			$date = date("Y-m-d");
		}
		$late_time = $this->att_late->get_late_time_by_date($date)->row_array();
		
		if(!empty($late_time)){
			$result = strtotime($late_time['alt_time']) - $time;
			if($result<0){
				$as_id = 2;
			}
		}else{
			$late_time = $this->att_late->get_late_time_default()->row_array();
			$result = strtotime($late_time['alt_time']) - $time;
			if($result<0){
				$as_id = 2;
			}
		}
		return $as_id;
	}
	
}
?>
