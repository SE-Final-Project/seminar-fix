<?php  
/* Class Attend_graph
 * Controller for attendence graph
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_graph extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn index
 * test graph
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2562-04-04
*/
	function index(){
		$this->load->model($this->sys_path.'/M_attend_report','attend');
		$data['th_month']=array(
							"0"=>"",
							"01"=>"มกราคม",
							"02"=>"กุมภาพันธ์",
							"03"=>"มีนาคม",
							"04"=>"เมษายน",
							"05"=>"พฤษภาคม",
							"06"=>"มิถุนายน", 
							"07"=>"กรกฎาคม",
							"08"=>"สิงหาคม",
							"09"=>"กันยายน",
							"10"=>"ตุลาคม",
							"11"=>"พฤศจิกายน",
							"12"=>"ธันวาคม"                 
						);
		//echo date("m");
		$start_date = "2019-".date("m")."-01"." "."00:00:00"; 
		$end_date = "2019-".date("m")."-30"." "."23:59:59";
		$start_date = "2019-03-01"." "."00:00:00"; 
		$end_date = "2019-03-30"." "."23:59:59";
		$data['arr_cat'] = array();
		$arr_absent = array();
		$arr_present = array();
		$arr_late = array();
		$arr_sick_leave = array();
		$arr_personal_leave = array();
		$data['arr_data'] = array();
		$data['rs_attend'] = $this->attend->summary_daily($start_date, $end_date)->result();
		//array_push($arr_data,array("name"=>"absent","data"=>array()));
		//pre($arr_data);die;
		pre($data['rs_attend']);die;
		//$data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
		
		$data['rs_attend'] = $this->attend->get_attend_std($start_date,$end_date)->result();
		$data['rs_sum'] = $this->attend->summary_daily_class($start_date,$end_date)->result();
		// pre($data['rs_sum']);
		pre($data['rs_attend']);
		die;
		foreach($data['rs_sum'] as $val){
			array_push($arr_present,(int)$val->num_present);
			array_push($arr_absent,(int)$val->num_absent);
			array_push($arr_late,(int)$val->num_late);
			array_push($arr_sick_leave,(int)$val->num_sick_leave);
			array_push($arr_personal_leave,(int)$val->num_personal_leave);
			$std_class = $val->year." / ".$val->class;
			array_push($data['arr_cat'],$std_class);
		}
		// pre($arr_present);
		// die;
		//array_push($data['arr_data'],array("name"=>"มาเรียน","data"=>$arr_present));
		array_push($data['arr_data'],array("name"=>"สาย","data"=>$arr_late));
		array_push($data['arr_data'],array("name"=>"ขาด","data"=>$arr_absent));
		array_push($data['arr_data'],array("name"=>"ลาป่วย","data"=>$arr_sick_leave));
		array_push($data['arr_data'],array("name"=>"ลากิจ","data"=>$arr_personal_leave));
		
		
		 // pre($data['arr_cat']);
		 // pre($data['arr_data']);
		 // die;
		$this->output($this->sys_path.'/v_asch_graph',$data);
	}//index
	
	function get_summary(){
		$data['arr_cat'] = array();
		$arr_absent = array();
		$arr_present = array();
		$arr_late = array();
		$arr_sick_leave = array();
		$arr_personal_leave = array();
		$data['arr_data'] = array();
		$this->load->model($this->sys_path.'/M_attend_report','attend');
		$month = $this->input->post("month");
		$year = $this->input->post("year");
		$start_date = $year."-".$month."-01"." "."00:00:00"; 
		$end_date = $year."-".$month."-30"." "."23:59:59";
		$rs_summary = $this->attend->summary_daily_class($start_date,$end_date)->result();
		$data['rs_attend'] = $this->attend->get_attend_std($start_date,$end_date)->result();
		foreach($rs_summary as $val){
			array_push($arr_present,(int)$val->num_present);
			array_push($arr_absent,(int)$val->num_absent);
			array_push($arr_late,(int)$val->num_late);
			array_push($arr_sick_leave,(int)$val->num_sick_leave);
			array_push($arr_personal_leave,(int)$val->num_personal_leave);
			$std_class = $val->year." / ".$val->class;
			array_push($data['arr_cat'],$std_class);
		}
		// pre($arr_present);
		// die;
		//array_push($data['arr_data'],array("name"=>"มาเรียน","data"=>$arr_present));
		array_push($data['arr_data'],array("name"=>"สาย","data"=>$arr_late));
		array_push($data['arr_data'],array("name"=>"ขาด","data"=>$arr_absent));
		array_push($data['arr_data'],array("name"=>"ลาป่วย","data"=>$arr_sick_leave));
		array_push($data['arr_data'],array("name"=>"ลากิจ","data"=>$arr_personal_leave));
		
		echo json_encode($data);
	}
	
	public function service11(){
		$year = $this->input->post("param");

		$this->javascript();
		$this->fancy();
		//pre($data['std_about']->result());
		//$this->load->view($this->tqf_v.'dashboard_tqf/reg_service11',$data);
		$this->load->view($this->sys_path.'/v_asch_graph_iframe');
	}
	
	
}
?>
