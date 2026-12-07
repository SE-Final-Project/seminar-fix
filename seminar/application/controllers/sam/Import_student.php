<?php
/*
* Import_student
* Base Data of student managaement
* @Author Kamonchanok ,Tiptara ,Wachiraporn
* @Create Date 2559-09-27
* @Update Date 2562-02-15
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // call main display 

class Import_student extends Sms_controller{

  /*
  * __construct
  * Can use various methods of the parent class
  * @input -
  * @output Show data to view
  * @author Tiptara ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function __construct(){
    parent::__construct();
  }// end Construct

  /*
  * index
  * Input index and chack 
  * @input number index
  * @output  alert pass or not pass
  * @author Tiptara Akaboon ,Wachiraporn
  * @Create Date 2560-10-16
  * @Update Date 2562-02-15
  */
  public function index(){ 
    $this->load->model($this->config->item("sms_folder")."m_import_student","im_std");
    $this->load->model($this->config->item("sms_folder")."m_sms_person","im_person");
    //$data['rs_year'] = $this->im_person->get_year();
    //$data['rs_std'] = '';
    //$data['rs_ps_std'] = '';
    $data['ps_year'] = date('Y');
    $data['rs_year'] = $this->im_person->get_year();
    $data['rs_std'] = $this->im_std->get_student();
    $data['rs_ps_std'] = $this->im_std->get_std_system($data['ps_year']);
    $this->output($this->config->item("sms_folder")."info_import_student/v_info_import_student",$data);
  }// end index

  /*
  * search_student
  * search student
  * @input all
  * @output  name and studentid
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function search_student(){
    $this->load->model($this->config->item("sms_folder")."m_import_student","im_std");
    $this->load->model($this->config->item("sms_folder")."m_sms_person","im_person");

    $ps_year = $this->input->post('ps_year');
    $data['ps_year'] = $ps_year;
    //echo $ps_year; die;
    //$this->im_std->ps_year = $ps_year;
    $data['rs_year'] = $this->im_person->get_year();
    $data['rs_std'] = $this->im_std->get_student();
    $data['rs_ps_std'] = $this->im_std->get_std_system($ps_year);
    //print_r($data['rs_ps_std']);
	//print_r ();

    $this->output($this->config->item("sms_folder")."info_import_student/v_info_import_student",$data);
  }// end search_student

  /*
  * save_person
  * save person
  * @input 
  * @output  
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function save_person(){
    $this->load->model($this->config->item("sms_folder")."m_import_student","im_std");
    $this->load->model($this->config->item("sms_folder")."m_sms_person","im_person");
    $arr_person = $this->input->post("ps");
    $ps_year = $this->input->post("year");

    $person = $arr_person;//explode(",",$arr_person[0]);

    foreach($person as $ps){
        //$person = explode(",",$ps);
        // echo $ps."<br/>";
        $qu_student = $this->im_std->get_student_by_usid($ps)->row_array();
  
    if(!empty($qu_student["UsID"])){
          //echo "ps->".$qu_student["UsName"]."<br/>";
          /*verify student form sms_person*/
          $qu_check_student = $this->im_person->get_student_by_psid($ps,$ps_year)->row_array();
          if(empty($qu_check_student["ps_person_id"])){
            $this->im_person->ps_id = '';
            $this->im_person->ps_person_id = $qu_student["UsID"];
			$usPsCode = preg_replace('/[^\p{L}\p{N}\s]/u', '', $qu_student["UsPsCode"]);
            $this->im_person->ps_code = $usPsCode;
            $this->im_person->ps_name = $qu_student["UsName"];
            $this->im_person->ps_time = '1';
            $this->im_person->ps_seq = '0';
            $this->im_person->ps_st_id = '3';
            $this->im_person->ps_fw_id = '4';
            $this->im_person->ps_gp_id = '0'; /*no specify group*/
            $this->im_person->ps_year = $ps_year;
            $this->im_person->ps_grade = 'W';
            $this->im_person->ps_status = 'W';
            $this->im_person->ps_ref = 'N';
            $this->im_person->ps_datetime = date('Y:m:d HH:mm:ss');
            $this->im_person->insert();
          }//if check ps_person_id
        }//if check UsID
    }//end foreach ps
    redirect($this->config->item("sms_folder").'import_student');
  }//end save_person
  
  /*
  * test_add_std
  * test add std 
  * @input -
  * @output  
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function test_add_std($value='')
  {
  	pre($this->input->post('ps'));
  }//end test_add
  
  /*
  * delete_person
  * delete person
  * @input -
  * @output  -
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function delete_person($ps_id){
		
		$this->load->model($this->config->item("sms_folder")."m_sms_person","im_person");
		$this->im_person->ps_id = $ps_id;
		$this->im_person->delete();
		echo $ps_id;
//print_r($this->im_person);		die;
		 redirect($this->config->item("sms_folder").'import_student');
	}//end delete_serson

}//End class
?>
