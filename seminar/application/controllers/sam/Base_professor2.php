<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Base_professor2 extends Sms_controller
{
	function __construct(){
        parent::__construct();
		$this->load->model($this->config->item("sms_folder")."M_sms_professor","pro");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","person");
    }

	public function index(){
		
	}
	public function detail($ps_id,$gp_id,$pre_id){
	//	$this->load->model($this->config->item("sms_folder")."M_sms_professor","pro");
		$qp = 0;
		$this->load->model("sam/M_sms_group","group");
		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		
		if($session_group == $this->config->item("act_advisor")){
			$session_usId = $this->session->userdata("UsID");
			$qu_master = $this->group->search_master($session_usId)->row_array();
		
			if ($session_usId == $qu_master["gp_master"]){
				$this->load->model("sam/M_sms_adviser","adviser");
				$this->adviser->get_all($session_usId);
				
				//$data["rs_sa"] = $this->group->search_master($session_usId);
				$data["rs_sa"] = $this->group->get_group($session_usId);
				
				$this->load->model($this->config->item("sms_folder")."M_sms_professor","bp");
				
				
				
					if ($ps_id) {
						$this->bp->ps_person_id = $ps_id;
						$data["rs_pro"] = $this->bp->get_details($session_usId,$gp_id,$ps_id,$pre_id);
						/* echo "<pre>";
						echo $this->bp->db_SMS->last_query(); echo "<br>";
						echo "</pre>"; */  
					}
						$this->output($this->config->item("sms_folder")."info_base/v_info_base_professor2",$data);
			
			}else {
				echo "else2";
				}

		}else {
			echo "NO";
		}
		
		
	
	}
public function update(){
	/*echo $pre_comment;
	die;*/
	
	$comment = $this->input->post("pre_comment");
	$status = $this->input->post("status");
	$pre_id = $this->input->post("pre_id");
	$ps_id = $this->input->post("ps_id");
	/* Start update flow and  status */
	$this->person->ps_id = $ps_id; #Person ID
			if($status == 'Y'){
				$this->person->ps_fw_id = '2'; #Flow
				$this->person->ps_st_id = '18'; #Status ss
				$this->person->updateflow(); /*Function Update(flow and status)*/
			}else{
				$this->person->ps_fw_id = '1'; #Flow
				$this->person->ps_st_id = '34'; #Status non-ss
				$this->person->updateflow(); /*Function Update(flow and status)*/
			}
	/*-----End update flow-----*/
	
	$this->pro->pre_id = $pre_id;
	$this->pro->pre_status = $status;
	$this->pro->pre_comment = $comment;
	$this->pro->update_comment();
	$this->pro->update_status();
	header("Location: https://10.51.4.17/TSP57/SEMs/index.php/sam/base_professor");
}
public function download_file($fileTmp)
	{
		
		$fileType = substr($fileTmp,strpos($fileTmp,".")+1);//cut string to get Type file
		
			
		switch($fileType){
			case "docx" :
				$path = $this->config->item('uploads_dir')."seminar/paper/".$fileTmp;
				break;
			case "pptx" :
				$path = $this->config->item('uploads_dir')."seminar/presentation/".$fileTmp;
				break;
			case "pdf" :
				$path = $this->config->item('uploads_dir')."seminar/paper/".$fileTmp;
				break;
		}
		
		$settype1 = pathinfo($path);
			$set=$settype1['extension'];
			
			$mimes = array(	
				'gif'	=>	'image/gif',
				'jpeg'	=>	'image/jpeg',
				'jpg'	=>	'image/jpeg',
				'jpe'	=>	'image/jpeg',
				'png'	=>	'image/png',
				'doc'	=>	'application/msword',
				'docx'	=>	'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
				'xlsx'	=>	'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
				'zip'	=>  'application/zip',
				'rar'   =>  'application/rar',
				'tar'	=>	'application/x-tar',
				'pdf'	=>	'application/pdf'
			);
			
		
			$hr = 'Content-type:'.' /'.$mimes[$set];
			header($hr);
  			ob_clean();
  		    flush();
			readfile($path);
			
	}

}//end class Ses_controller

?>