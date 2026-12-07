<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_FormAssess extends Amis_con {
	private $json_data = array("status"=>false);

	function __construct(){
		parent::__construct();
	}

	public function showFormAssess(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$data['af'] = $this->af->getAFWithDFPWithASR();
		print_r($this->input->post('afId'));
		if($this->input->post('afId')){
			echo $this->input->post('afId');
			$this->af->af_id = $this->input->post('afId');
			$data['data'] = $this->af->get_by_key();
		}

		$this->load->model($this->config->item("amp_path")."M_textsection","ts");
		$data['ts'] = $this->ts->get_options('N');

		$this->output($this->config->item('amp_path').'v_showFormAssess',$data);
	}

	public function editForm(){

	}

	public function defineAssessForm($afId=0,$find=""){
		$this->load->model($this->config->item("amp_path")."M_ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		$data['afid'] = $afId;

		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$data['find'] = $find;

		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_showAssessAll',$data);


	}

	public function insertAccessForm(){

	}

	public function confirmFormAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afId',' ','trim|required');

		if($this->form_validation->run() == true){
			$this->load->model($this->config->item("amp_path")."M_assess_form","af");

			if($this->input->post('afId')){
				$this->af->af_id = $this->input->post('afId');
				$this->af->af_confirm = 1;
				$this->af->af_show = 1;

				$this->af->confirmAssessForm();
			}
		}
		// redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}


	// public function confirmFormAssess(){
	// 	$this->load->library('form_validation');
	// 	$this->form_validation->set_error_delimiters('<font color="red">','</font>');
	// 	$this->form_validation->set_rules('afId',' ','trim|required|xss_clean');

	// 		$this->load->model($this->config->item("amp_path")."M_assess_form","af");

	// 			$this->af->af_id = $this->input->post('afId');
	// 			$this->af->af_confirm = 1;
	// 			$this->af->af_show = 1;

	// 			$this->af->confirmAssessForm();

	// }
	public function insert_formAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afTopic',' ','trim|required');
		$this->form_validation->set_rules('afName',' ','trim|required');
		$this->form_validation->set_rules('afExplains',' ','trim|required');
		$this->form_validation->set_rules('afDetail',' ','trim');
		$this->form_validation->set_rules('tsId',' ','trim|required');

		if($this->form_validation->run()){
			$this->load->model($this->config->item("amp_path")."M_assess_form","af");

			if(!$this->input->post('afId')){
				$this->af->af_name = $this->input->post('afName');
				$this->af->af_topic = $this->input->post('afTopic');
				$this->af->af_detail = $this->input->post('afDetail');
				$this->af->af_explains = $this->input->post('afExplains');
				$this->af->af_date = date("Y-m-d");
				$this->af->af_confirm = 0;
				$this->af->af_show = 0;
				$this->af->af_ts_id = $this->input->post('tsId');

				$this->af->insert();
			} else {
				$this->af->af_id = $this->input->post('afId');
				$this->af->af_name = $this->input->post('afName');
				$this->af->af_topic = $this->input->post('afTopic');
				$this->af->af_detail = $this->input->post('afDetail');
				$this->af->af_explains = $this->input->post('afExplains');
				$this->af->af_date = date("Y-m-d");
				$this->af->af_confirm = $this->input->post('cf');
				$this->af->af_show = $this->input->post('show');
				$this->af->af_ts_id = $this->input->post('tsId');

				$this->af->update();
			}
		}
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	public function copyFormAssess(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$afId = $this->af->af_id = $this->input->post('afId');
		$this->af->doCopyAssessForm();
		$sa = $this->af->getSecForCopyModelType()->result_array();
		foreach($sa as $rowSa){
			$this->af->Old_sa_id = $rowSa['sa_id'];
			$this->af->doCopySectionAll(); // copy section all
			$this->af->doCopyModelType(); //copy model type
		}//end step 1

		$mdt = $this->af->getModelTypeForCopyQT()->result_array();
		foreach($mdt as $rowMdt){
			$this->af->New_sa_id = $rowMdt['new_sa_id'];
			$this->af->New_mdt_id = $rowMdt['new_smdt_id'];
			$this->af->Old_sa_id = $rowMdt['old_sa_id'];
			$this->af->Old_mdt_id = $rowMdt['old_smdt_id'];
			$type = $rowMdt['type'];
			$this->af->doCopyQt($type);
			//step 2 copy question

			$before = $this->af->BeforeUpdateParentQT($type)->result_array();
			foreach($before as $rowUp){
				$this->af->New_parent_id = $rowUp['new_id'];
				$this->af->New_sa_id = $rowUp['new_sa'];
				$this->af->New_mdt_id = $rowUp['new_mdt'];
				$this->af->Old_parent_id = $rowUp['oldId'];
				$this->af->updateParentQT($type);
			}//step 3 update parent question

		}
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	public function delete_formAssess(){
		//$this->af->af_id = $this->input->post('afId');
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $this->input->post('afId');
		$this->af->delete();
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	public function showExAss($afId=0){
		//$afId = $this->input->post('afId');

		$this->load->model($this->config->item("amp_path")."M_ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();

		$qu = $this->af->getSsByAf();
		$data['ss'] = $qu->result();

		$qu = $this->af->getRbByAf();
		$data['rb'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_showExAss',$data);
	}

	function checkName(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af"); //load model
		$this->af->af_name = $this->input->post('afName');

		$qu = $this->af->getRowName();
		$row = $qu->num_rows();
		if($row > 0){
			echo "true";
		}else{
			echo "false";
		}

	}
	public function editWeight(){
		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		$result=false;
		$id = $this->input->post('pk');
		$name = $this->input->post('name');
		$val = $this->input->post('value');
		if($id){
			switch($name){
				case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
				$modelQt = $this->sro;
				break;
				case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
				$modelQt = $this->scb;
				break;
				case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
				$modelQt = $this->srn;
				break;
				case 4 : //4 คือคำถาม ปลายเปิด-ระบุข้อความ ชนิด Text
				$modelQt = $this->stxt;
				break;
				default : //ตั้งค่าพื้นฐานไว้ที่ Radio
				$modelQt = $this->sro;
				break;
			}

			$modelQt->sqtmdt_id = $id;
			$modelQt->get_by_key(true);
			$modelQt->db->trans_start();
			$modelQt->sqtmdt_weight = $val;
			$modelQt->update();

			if ($modelQt->db->trans_complete() === FALSE)
			{
				$modelQt->db->trans_rollback();
			}
			else
			{
				$modelQt->db->trans_commit();
				$result = true;
			}
		}
		echo json_encode(array('status_send'=>$result,'msg_query'=>$modelQt->db->last_query()));
	}
}
