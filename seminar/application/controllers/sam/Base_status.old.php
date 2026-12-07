<?php
include('Sms_controller.php');

class Base_status extends Sms_controller{

	public function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_status", "st");
	}

	public function index(){
		$data["rs_st"] = $this->st->get_all();
		$data["rs_fw"] = $this->st->get_flow();
		//$data["st"] = $this->st->insert_status();
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}

	public function insert_status(){
		$st_fw_id = $this->input->post('fw_id');
		$st_title = $this->input->post('title');
		$st_code = $this->input->post('code');
		$st_part = $this->input->post('part');
		//$st_seq = $this->input->post('seq');
		$st_active = $this->input->post('active');
		//echo 'Flow '.$st_fw_id.'<br>title '.$st_title.'<br>code '.$st_code.'<br>part '.$st_part.'<br>active '.$st_active; die;

		$this->load->model($this->config->item('sms_folder').'da_sms_status','st');
		//$this->output($this->config->item("sms_folder")."da_status",'status');
		$this->st->st_fw_id = $st_fw_id;
		//$this->st->st_seq = $st_seq;
		$this->st->st_title = $st_title;
		$this->st->st_code = $st_code;
		$this->st->st_part = $st_part;
		$this->st->st_active = $st_active;
		//$this->st->st_datetime = date("Y-m-d h:i:s");

		$st_id = $this->input->post('st_id');
		if($st_id){
			$this->st->st_id = $st_id;
			$this->st->update();
		}else{
			$this->st->insert();
		}


		//ไม่ใช้แบบนี้นะ #P'Nun  ถ้าต้องการเรียก redirect
		//$URL = "https://10.51.4.15/segroup/index.php/sms/base_status";
		//header('Location: '.$URL);
		//ใช้แบบนี้
		redirect($this->config->item("sms_folder")."base_status","refresh"); //ชื่อ controller/ชื่อ fn ที่ต้องการเรียก
	  //$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}

	public function update($st_id,$st_fw_id,$st_active,$st_seq){
		$data['rs_st'] = $this->st->get_all();

		if ($st_id) {
			$this->st->st_id = $st_id;
			$this->st->st_fw_id = $st_fw_id;
			$this->st->st_active = $st_active;
			$this->st->st_seq = $st_seq;
			$data['qu_st'] = $this->st->get_by_key();
		}
		//redirect($this->config->item("sms_folder").'base_status',$data);
		$data["rs_fw"] = $this->st->get_flow();
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}

	public function delete($st_id){
		//echo $st_id;die;
		$this->st->st_id = $st_id;
		$this->st->delete();
		redirect($this->config->item("sms_folder").'base_status'); //ชื่อ controller/ชื่อ fn ที่ต้องการเรียก
	}


}//end class Ses_controller

?>
