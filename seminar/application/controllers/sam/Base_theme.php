<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Base_theme
* Base Data of theme managaement
* @Author Chatchai , Wachiraporn
* @Create Date 2560-09-18
* @Update Date 2562-01-16
*/

class Base_theme extends Sms_controller
{
	/*
	* __construct
	* Can use various methods of the parent class
	* @input -
	* @output Show data to view
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	public function __construct(){
        parent::__construct();

    }//end __construct

	/* 
	* index
	* Load data to view
	* @input -
	* @output show data of theme seminar to view 
	* @author chatchai , Wachiraporn
	* @Create Date 2560-09-18
	* @Update date 2562-01-16
	*/
	public function index(){
		//echo "Welcom SE-Seminar system";
		$this->load->model($this->config->item("sms_folder")."M_sms_theme","mth");
		$this->data["rs_theme"] = $this->mth->get_all();
		//$this->data["rs_theme"] = $this->mth->get_theme();
		HR_gendate_yeartype_date(date('Y-m-d'),3,$start_date,$end_date);
		list($start_year, $start_month, $start_day) = explode("-", $start_date);
		
		$this->data["start_year"] = $start_year+543;
		$thm_year = $this->data["rs_year"] = $this->mth->get_year();
			foreach($thm_year->result() as $key=> $year){
				$this->data["rs_thm_year"][$key] = $this->mth->get_thm_year($year->thm_year);
			}
		
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_theme",$this->data);
	}//end index
	
	/* 
	* insert_thm
	* Insert data theme to theme table
	* @input thm_title ,thm_year,thm_id
	* @output -
	* @author chatchai , Wachiraporn
	* @Create Date 2560-09-18
	* @Update date 2562-01-16
	*/
	public function insert_thm(){
		$title = $this->input->post("title");//$title : is a theme name
		$year = $this->input->post("year");//$year : is a academic year
		$this->load->model($this->config->item("sms_folder")."M_sms_theme","addthm");
		
		$this->addthm->thm_title = $title;
		$this->addthm->thm_year = $year;

		
		$thm_id = $this->input->post("thm_id"); //$thm_id : is a theme id 
		$thm_active = $this->input->post("thm_active");
		$theme = $this->addthm->get_theme();
		$count = 0;
				
		foreach($theme->result() as $row){ //loop $result as $row
			if($row->thm_title == $title){//if thm_title == title,count ++
				$count++;
			}//end if
		}//end foreach
		
		echo $thm_id;
		if($count == 0){  // check count 
			if($thm_id == ''){ //check $thm_id is blank ,insert theme
				$this->addthm->insert();//insert
				redirect($this->config->item("sms_folder").'base_theme');
			}else{
				$this->addthm->thm_id = $thm_id;
				$this->addthm->thm_active = $thm_active; //$thm_active: status is Y or N 
				$this->addthm->update();
				redirect($this->config->item("sms_folder").'base_theme');
			}//end else if
		}else{
			redirect($this->config->item("sms_folder").'base_theme');
		}//end else if
		
	}//end insert_thm
	
	/* 
	* update
	* update data theme to theme table
	* @input title 
	* @output -
	* @author chatchai nak-orn , Wachiraporn
	* @Create Date 2560-09-18
	* @Update date 2562-01-16
	*/	
	public function update($thm_id){
		$this->load->model($this->config->item('sms_folder').'M_sms_theme', 'upthm');
		$data["rs_theme"] = $this->upthm->get_all();

		$thm_year = $data["rs_year"] = $this->upthm->get_year();
			foreach($thm_year->result() as $key=> $year){
				$data["rs_thm_year"][$key] = $this->upthm->get_thm_year($year->thm_year);
			}//end foreach
		
		if ($thm_id) { // if it is $thm_id  
			$this->upthm->thm_id = $thm_id;//get thm_id = thm_id
			$data['qu_thm'] = $this->upthm->get_by_key();//data is qu_thm = get_by_key

			//pre($data['qu_thm']->result());  โชว์้ข้อมูลที่เรียก
			//echo $this->upthm->db_SMS->last_query();
			
		}//end if
		$this->load->model($this->config->item('sms_folder').'M_sms_theme', 'upthm');
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_theme",$data);
	}//end update
	
	/* 
	* delete
	* delete data theme to theme table
	* @input thm_id
	* @output -
	* @author chatchai nak-orn , Wachiraporn
	* @Create Date 2560-09-18
	* @Update date 2562-01-16
	*/
	public function delete($thm_id){
		
		$this->load->model($this->config->item('sms_folder').'M_sms_theme', 'del');
		
		$this->del->thm_id = $thm_id;
		$this->del->delete();
		
		redirect($this->config->item("sms_folder").'base_theme'); 
	}//end delete

}//end class Ses_controller

?>
