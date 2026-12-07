<?PHP
/*
* c_formAssess
* Display input from create assess form
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/amis_con.php");

class C_FormAssess extends Amis_con {
	private $json_data = array("status"=>false);
	
	function __construct(){
		parent::__construct();
		echo 'hello';
		die;
	}
	
	public function showFormAssess(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$data['af'] = $this->af->getAFWithDFPWithASR();
		
		if($this->input->server('REQUEST_METHOD')==='POST' && $this->input->post('afId')){
			$this->af->af_id = $this->input->post('afId');
			$data['data'] = $this->af->get_by_key();
		}

		$this->load->model($this->config->item("amp_path")."M_textsection","ts");
		$data['ts'] = $this->ts->get_options('N');

		$this->output($this->config->item('amp_path').'v_showFormAssess',$data);
	}
	
	public function defineAssessForm($afId=0,$find=""){
		$this->load->model($this->config->item("amp_path")."M_Ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();
		
		$data['find'] = $find;
		
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_Section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_Section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_Section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_Section_text","stxt");

		$this->output($this->config->item('amp_path').'v_showAssessAll',$data);
	}
	
	public function confirmFormAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afId',' ','trim|required|xss_clean');

		if($this->form_validation->run() == true){
			$this->load->model($this->config->item("amp_path")."M_assess_form","af");
			
			if($this->input->post('afId')){
				$this->af->af_id = $this->input->post('afId');
				$this->af->af_confirm = 1;
				$this->af->af_show = 1;
				
				$this->af->confirmAssessForm();
			}
		}
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}
	public function insert_formAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afTopic',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('afName',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('afExplains',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('afDetail',' ','trim|xss_clean');
		$this->form_validation->set_rules('tsId',' ','trim|required|xss_clean');
		

		if($this->form_validation->run()){
			$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
			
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
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $this->input->post('afId');
		$this->af->delete();
		
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	public function showExAss($afId=0){
		//$afId = $this->input->post('afId');
	
		$this->load->model($this->config->item("amp_path")."M_Ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$qu = $this->af->getSsByAf();
		$data['ss'] = $qu->result();
		
		$qu = $this->af->getRbByAf();
		$data['rb'] = $qu->result();
		
		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();
		
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_Section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_Section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_Section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_Section_text","stxt");

		$this->output($this->config->item('amp_path').'v_showExAss',$data);
	}
}
