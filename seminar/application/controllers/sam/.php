<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
include_once('Oppms_controller.php');
class Student_index3JSON extends Sms_controller{

	public function __construct(){
    parent::__construct();
    $this->load->model($this->config->item("sms_folder")."M_student_index3","msi");
  }

	public function index(){
		$this->output($this->config->item("sms_folder")."index/v_seminar_student_new");
	}//end index()

  public function get_ps_details_ajax($id){
	 
   
    $qu_ps_detail = $this->msi->get_ps_details($id);
   
    echo json_encode($qu_ps_detail);
  }
  
  
  

}//end class Sms_controller