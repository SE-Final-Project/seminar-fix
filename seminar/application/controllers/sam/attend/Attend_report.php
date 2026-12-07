<?php  
/* Class Attend_report
 * Controller for report attendence school
 * @author: Teerawat
 * @Create Date: 2561-10-12
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_report extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module.'/';
	}
	
/* fn asch_report
 * Search attendence school
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-24
 * @Update Date: 2562-02-05	Sompun Sitthichai 
*/
	function asch_report(){
		$this->load->model($this->sys_path.'/M_attend_report','attend');
		// $start_date = date("Y-m-d")." "."00:00:00"; 
		// $end_date = date("Y-m-d")." "."23:59:59";
		$this->load->model($this->sys_path.'/M_attend_report','map'); 
		
		$data['rs_report_test'] = $this->map->get_report_test();
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		// $data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
		$data['rs_attend'] = $this->attend->get_attend_std($start_date_edu,$end_date_edu)->result();
		$data['rs_sum'] = $this->attend->summary_daily_class($start_date_edu,$end_date_edu)->result();
		
		$array = array();
        $array_status = array();
        foreach ($data['rs_attend'] as $row) {
            $array[$row->ps_id]['ps_name'] = $row->ps_name;
            $array[$row->ps_id]['ps_code'] = $row->ps_code;
            $array[$row->ps_id]['status'][$row->as_id] = $row->as_status;
            if ($row->as_id == NULL) {
                continue;
            }
            $array_status[$row->as_id] = $row->as_th;
        }
		
		//ใช้ค้นหา
		if(!empty($this->input->post("start_date"))){
			$data['start_date'] = splitDateForm1($this->input->post("start_date"));
			$data['end_date'] = splitDateForm1($this->input->post("end_date"));
			$data['std_acyear'] = $this->input->post("std_acyear");
			$data['std_year'] = $this->input->post("std_year");
			$data['std_group'] = $this->input->post("std_group");
			$data['rs_attend'] = $this->attend->get_attend_std($data['start_date'],$data['end_date'],$data['std_acyear'],$data['std_year'],$data['std_group'])->result();
			// echo $this->attend->db->last_query();
			$data['rs_sum'] = $this->attend->summary_daily_class($data['start_date'],$data['end_date'],$data['std_acyear'],$data['std_year'],$data['std_group'])->result(); 
		}
		
		// if(!empty($this->input->post("ach_date"))){
			// $data['ach_date_data'] = $this->input->post("ach_date");
		// }else{
			// $data['ach_date_data'] = '';
		// }
		
		$data['rs_report_data'] = $array;
        $data['rs_status'] = $array_status;
		
		$data['rs_year'] = $this->attend->get_all_std_year()->result();
		
		// $data['rs_acyear'] = $this->attend->get_all_ac_year()->result();
		// pre($data['rs_report_data']);
		// pre($data['rs_status']);
		$this->output($this->sys_path.'/v_asch_search',$data);
	}//asch_report

/* fn get_std_year_by_std_acyear
 * get student year after select student ac_year(ปีการศึกษา)
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-24
*/
	function get_std_year_by_std_acyear(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$ac_year = $this->input->post("ac_year");
		$data = $this->attend->get_std_year_by_std_acyear($ac_year)->result();
		echo json_encode($data);
	}//get_std_year_by_std_acyear
	
/* fn get_std_group_by_std_year
 * get student group after select student year
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-24
*/
	function get_std_group_by_std_year(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		$syId = $this->input->post("syId");
		$data = $this->attend->get_std_group_by_std_year($syId)->result();
		echo json_encode($data);
	}//get_std_group_by_std_year
	
/* fn asch_search
 * search attend
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-10-24
*/
	function asch_search(){
		$this->load->model($this->sys_path.'/M_attend_school','attend');
		
		$start_date = splitDateForm1($this->input->post("start_date"));
		$end_date = splitDateForm1($this->input->post("end_date"));
		$std_acyear = $this->input->post("std_acyear");
		$std_year = $this->input->post("std_year");
		$std_group = $this->input->post("std_group");
		$data['rs_attend'] = $this->attend->get_attend_std($start_date,$end_date,$std_acyear,$std_year,$std_group)->result();
		//$data['rs_year'] = $this->attend->get_all_std_year()->result();
		// $data['rs_acyear'] = $this->attend->get_all_ac_year()->result();
		
		
		// pre($data['rs_report_test']);
		// pre($data['rs_attend']);die;
		$this->output($this->sys_path.'/v_asch_search',$data);
		
	}//asch_search

/* fn rep_nstudent_daily_astatus 
 * Report daily attend status summary  number of students by date
 * @input: date 
 * @output: 
 * @author: Sompun Sitthichai
 * @Create Date: 2561-11-21
*/
	function rep_nstudent_daily_astatus(){
		$end_date = date("Y-m-d");
		$start_date = date('Y-m-d', strtotime('-7 days') );
 		$data['sg_ac_year'] = '' ;
		$data['sg_sy_id'] = '' ;
		$data['sg_name'] = '' ;
		
		$this->load->model($this->sys_path.'/M_attend_report','mrep');
 
		$data['start_date'] = splitDateDb3($start_date ,'/') ;
		$data['end_date'] = splitDateDb3($end_date ,'/') ;
			
		if( $this->input->post( ) )
		{	
			// post( ) =>Array ( [start_date] => 21/11/2561 [end_date] => 21/11/2561 [std_acyear] => [std_year] => [std_group] => [add] => ค้นหา )
			$start_date_th = $this->input->post('start_date') ;
			$end_date_th = $this->input->post('end_date');
			$end_date = splitDateForm1($end_date_th,"-");
			$start_date = splitDateForm1($start_date_th,"-");
			$data['sg_ac_year']  = $this->input->post('sg_ac_year') ;
			$data['sg_sy_id']  = $this->input->post('sg_sy_id') ;
			$data['sg_name']  = $this->input->post('sg_name') ;
			
			$data['start_date'] = $start_date_th;
			$data['end_date'] =	$end_date_th;		
			
		} // if post( )

		$data['search_condition'] = $this->search_condition($data);
		
		$data['rs_attend'] = $this->mrep->summary_daily($start_date, $end_date, $data['sg_ac_year'], $data['sg_sy_id'], $data['sg_name'] );
		$data['json_attend'] = json_encode( $data['rs_attend']->result_array() );
		
	// echo $this->mrep->db->last_query();	
		$this->output($this->sys_path.'/v_rep_nstudent_daily_astatus',$data);	
	} // rep_nstudent_daily_astatus
	
	function search_condition( $data = '' ){ 
		$this->load->model($this->sys_path.'/M_attend_report','marep');
		$data['rs_acyear'] = $this->marep->search_sg_ac_year(true);
		return $this->load->view($this->sys_path.'/v_search_condition',$data,true);	
	} // search_condition	 
	
	function update_daily_status()
	{
		// วันที่จะประมวลสถานะ
		$thisdate = $this->input->post('thisdate'); 
		$this->load->model($this->sys_path.'/M_attend_report','mrep');
		$this->mrep->insert_daily_absent($thisdate);
		
	}// update_daily_status

	function nstudent_daily_astatus(){

		$end_date = date("Y-m-d");
		$start_date = date('Y-m-d', strtotime('-7 days') );
		$sg_ac_year = '' ;
		$sg_sy_id = '' ;
		$sg_name = '' ;
			
		$this->load->model($this->sys_path.'/M_attend_report','mrep');
		if( $this->input->post( ) )
		{	 
			// post( ) =>Array ( [start_date] => 21/11/2561 [end_date] => 21/11/2561 [std_acyear] => [std_year] => [std_group] => [add] => ค้นหา )
			$start_date_th = $this->input->post('start_date') ;
			$end_date_th = $this->input->post('end_date');
			$end_date = splitDateForm1($end_date_th,"-");
			$start_date = splitDateForm1($start_date_th,"-");
			
			$sg_ac_year = $this->input->post('sg_ac_year') ;
			$sg_sy_id = $this->input->post('sg_sy_id') ;
			$sg_name = $this->input->post('sg_name') ;
			
		} // if post( )
		$start_datetime = $start_date.' 00:00:00';
		$end_datetime = $end_date.' 23:59:59';		

		$rs = $this->mrep->summary_daily($start_date, $end_date, $sg_ac_year,$sg_sy_id,$sg_name );
		echo json_encode( $rs->result_array() );
 
	} // rep_nstudent_daily_astatus
	
	/* export excel ส่งไฟล์ */
	function get_atten_report_excel(){
		$this->load->model($this->sys_path.'/M_attend_report','mrep');
		$rs_stu = $this->mrep->get_all_stu_year()->result(); //ปีการศึกษาปัจจุบัน
		// $rs_atn_stu = $this->mrep->get_atten_report($ps_id)->result(); //ปีการศึกษาปัจจุบัน
		
		$array_stu = array();
        $array_status = array();
		foreach($rs_stu as $row){
			$array_stu[$row->ps_id]['name'] = $row->ps_name;
			$array_stu[$row->ps_id]['code'] = $row->ps_code;
			$rs_atn_stu = $this->mrep->get_atten_report($row->ps_id)->result();
			foreach($rs_atn_stu as $row_date){
				$array_stu[$row->ps_id][$row_date->stu_date]['date'] = $row_date->as_th;
			}
			//$array_stu[$row->ps_id]['date'] = $row->stu_date;
		}
		$data['rs_date'] = $rs_date = $this->mrep->get_date_year()->result();
		$data['rs_stu_date'] = $array_stu;
		$this->data['export_type'] = "excel";
		ob_clean();
		$this->load->view($this->sys_path.'/v_report_excel',$data);	
		// v_report_excel
		// pre($array_stu);
	}
	
	
	/* get data popup */
	
	function get_popup($date_pop){
		$this->load->model($this->sys_path.'/M_attend_report','attend');
		
		// $data['ach_date_data'] = $this->input->post("ach_date");
		$data['ach_date_data'] = $date_pop;
		
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		// $data['rs_attend'] = $this->attend->get_attend_daily($start_date,$end_date)->result();
		$data['rs_attend'] = $this->attend->get_status_pop($data['ach_date_data'])->result();
		$array = array();
        $array_status = array();
        foreach ($data['rs_attend'] as $row) {
            $array[$row->ps_id]['ps_name'] = $row->ps_name;
            $array[$row->ps_id]['ps_code'] = $row->ps_code;
            $array[$row->ps_id]['status'][$row->as_id] = $row->as_status;
            if ($row->as_id == NULL) {
                continue;
            }
            $array_status[$row->as_id] = $row->as_th;
        }
		
		$data['rs_report_data'] = $array;
        $data['rs_status'] = $array_status;
		// $data['status'] = 'success';
		// pre($data);
		$data['rs_person_pop'] = $this->attend->get_person_popup($data['ach_date_data'])->result();
		
		echo $this->load->view('template/fancy', '', true);
		echo $this->load->view('template/javascript', '', true);
		return $this->load->view($this->sys_path.'/v_report_popup',$data);
		
		// return $data;
		// $this->get_popup_view($data);
	}
	
	
	
}
?>
