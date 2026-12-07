<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 8-9-2016
 */
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Mc extends Sms_controller
{
	public function __construct(){
        parent::__construct();
        $this->load->model($this->config->item("sms_folder")."m_sms_mc","mc");
        $this->load->model($this->config->item("sms_folder")."m_sms_ranking", "ss");
    }//end construct
	
	//function index is get value from 'M_sms_mc.php' to 'v_info_mc'
	
	public function index(){
		
		$this->data["rs_date"] = $this->mc->get_date();
		$this->data["rs_date1"] = $this->mc->get_date()->result_array();
		$this->data["rs_mc"] = $this->mc->get_table();
		$this->data["rs_mc1"] = $this->mc->get_table()->result_array();
		$this->data["rs_du"] = $this->mc->duration_mc();	
		$this->data["qt_mc"] =  json_encode($this->data);
		$this->output($this->config->item("sms_folder")."info_mc/v_info_mc",$this->data);	
	}//end function index

	public function delete($mc_id){
		//echo $st_id;die;
		$this->mc->mc_id = $mc_id;
		$this->mc->delete();
		redirect($this->config->item("sms_folder").'mc'); //ชื่อ controller/ชื่อ fn ที่ต้องการเรียก
	}
	
	
	public function check_person(){
		$date = $this->input->post("date");
		
		$this->mc->ss_id = $date;

		$data = $this->mc->get_person();
		
		echo json_encode($data->result());
	}
	

	public function insert_mc(){
		$date = $this->input->post('date');
		$duration = $this->input->post("mc_dur_id");
		//$part = explode('-',$date);
		//$date_ss = "$part[0]-$part[1]-$part[2]";
		$this->ss->ss_date = $date;
		$rs_mc = $this->ss->get_all_s();
		//pre($rs_mc->result());
		
		foreach ($rs_mc->result() as $value) {
			//$val = $value->date;
			$session = $this->ss->search_session($date);
			//echo $value->ss_date." = ";
		}
		
		pre($session->result());
		//die;
		$ps_gp = $this->mc->last_insert_id;
		
	   	$person = $this->input->post('data_mc1');
	   	//$status = $this->input->post('data_mc2');
		//$session = $this->input->post('data_mc3');
		
		//$this->mc->db->trans_begin();
	   	//pre($person);
		for($i=0;$i<count($person);$i++){
			$this->mc->mc_date = $date;
			$this->mc->mc_ps_id = $person[$i];
	        $this->mc->mc_ss_id = $session;
	        $this->mc->mc_dur = $duration;
			$this->mc->insert();
		}

		
		//$con= count($status);
		//echo $con.'//'.$date_ss.'<br>4. '.$person.'<br>5. '.$status.'<br>6. '.$session.'<br>7. '.$duration; 
		/*for($i=0;$i<100;$i++){
			$this->mc->mc_date = $date_ss ;
			$this->mc->mc_ps_id = $person[$i] ;
			$this->mc->mc_dur = $duration ;
			$check[$i] = $this->mc->get_date_mc()->num_rows();
			$per[$i] = $this->mc->get_person_mc()->num_rows();
			if($date_ss == $check[$i] < 4){
				if($person[$i] == $per[$i] < 4){
					$this->mc->mc_date = $date_ss;
					$this->mc->mc_ps_id = $person[$i];
					//$this->mc->mc_st_id = 1;
					$this->mc->mc_ss_id = $session[$i];
					//$this->mc->mc_status = 'Y';
					$this->mc->mc_dur = $duration;
					//echo $date_ss.'<br>4. '.$person[$i].'<br>5. '.$status[$i].'<br>6. '.$session[$i].'<br>7. '.$duration; 
					$this->mc->insert();
					
				}
			}
		}*/
		//$status = false;
		//if ($this->mc->db->trans_status() === FALSE)
		//{
	   //     $this->mc->db->trans_rollback();
		//}
		//else
		//{
		//	$status = true;
	    //	$this->mc->db->trans_commit();
		//}
			
		//	echo json_encode(array('status'=>$status));
			//redirect($this->config->item("sms_folder").'mc');
	}//end fns
	

}//end class Ses_controller

?>
