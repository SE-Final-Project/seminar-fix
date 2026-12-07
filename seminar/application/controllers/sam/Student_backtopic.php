<!--
	Student_backtopic
	increase detail after upload document
	@author Tiptara,Khemjira
	@Create Date 2560-12-19
	@Update Date 2562-02-31
-->
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Student_backtopic extends Sms_controller
{
	var $check = 0;
	public function __construct(){
    parent::__construct();
		$this->load->model($this->config->item('sms_folder').'m_sms_pre_doc', 'mspd');
		$this->load->model($this->config->item("sms_folder")."m_sms_theme", "mst");

    }
  /*
	* index
	* load data of paper
	* @input data of paper
	* @output submit paper success
	* @author Tiptara,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-31
	*/
	public function index(){
		$data["check"] = $this->check;
		$this->load->model($this->config->item("sms_folder")."m_sms_pre_paper","mspp");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","msp");
		$this->load->model($this->config->item("sms_folder")."m_sms_pre_doc","mspd");
		$this->load->model($this->config->item("sms_folder")."m_sms_country","msc");
		$data["rs_prep"] = $this->mspp->get_all(); //doc 1
		$data["rs_prep1"] = $this->mspp->get_check(); // doc2
		$data["rs_thm"] = $this->mst->get_all(); // to table them
		$data["rs_doc"] = $this->mspd->get_all(); // doc
		$data["rs_pres"] = $this->msp->get_all()->result_array(); //persos is student
		$data["rs_country"] = $this->msc->get_country(); //to table country
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->msp->get_student_by_id($ps_person_id)->row_array();
		$check_p = 0;
		foreach($data["rs_prep1"]->result() as $key => $value){
			//echo "4";
			if(($qu_person["ps_id"] == $value->pre_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->pre_status == 'Y'){
					$check_p = 1;
				}
				else{
					$check_p = 2;
				}
			}
		}
			$this->output($this->config->item("sms_folder")."info_topic/v_info_previous_topic",$data);
	}

}//end class Ses_controller
?>
