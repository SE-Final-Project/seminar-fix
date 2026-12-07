<?php
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_SectionModelType extends Amis_con {

	function __construct(){
		parent::__construct();
	}

	public function showSectionModelType($saId="",$cnfm=0,$smdtSeq=0,$smdtId=null){

		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_id = $saId;
		$data['sa'] = $this->sa->get_by_key()->row();

		$this->load->model($this->config->item("amp_path")."M_model_type","mdt");
		$qu = $this->mdt->getAll();
		$data['mdt'] = $qu->result();
		/*
		$this->load->model($this->config->item("amp_path")."M_model","md");
		$qu = $this->md->get_options(false);
		$data['md'] = $qu;
		*/
		$this->load->model($this->config->item("amp_path")."M_model","md");
		$data['md'] = $this->md->get_option();

		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$qu = $this->rb->get_options(false);
			$data['rb'] = $qu;





		$data['cnfm'] = $cnfm;

		if(!empty($smdtId)){
			$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");
			$this->smdt->smdt_id =$smdtId;
			$data['data'] = $this->smdt->get_by_key();
		} else {
			$data['smdtSeq'] = $smdtSeq;
		}

		$this->output_fancy($this->config->item('amp_path').'v_showSectionModelType',$data);
	}
	public function getSectionSsWithRb(){
		$cnfm = $this->input->post('cnfm');

		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		$ssId = $this->input->post('ssId');
		$qu = $this->ss->get_options(false);
		if($cnfm == 0){
			$attr = "id='ssId' onchange='getSectionSsWithRb();' class='chzn-select' ";
			$this->json_data['ss'] = form_dropdown("ssId",$qu,$ssId,$attr);
		}else{
			$attr = "class='chzn-select' disabled='disabled' ";
			$this->json_data['ss'] = form_dropdown("",$qu,$ssId,$attr).form_hidden('ssId',$ssId);
		}

		$this->ss->ss_id = (empty($ssId))?key($qu):$ssId;
		$qu = $this->ss->get_by_key();
		if($qu->num_rows() == 1){
			$this->load->model($this->config->item("amp_path")."m_rubric","rb");
			$rbId = $this->input->post('rbId');
			$this->rb->rb_num = $qu->row()->ss_num_srb;
			$qu = $this->rb->get_optionsWithNumSs(false);

			if($cnfm == 0){
				$attr = "id='rbId' onchange='getSectionSsWithRb();' class='chzn-select' ";
				$this->json_data['rb'] = form_dropdown("rbId",$qu,$rbId,$attr);
			}else{
				$attr = "class='chzn-select' disabled='disabled' ";
				$this->json_data['rb'] = form_dropdown("",$qu,$rbId,$attr).form_hidden('rbId',$rbId);
			}
		} else {
			$attr = "id='rbId' onchange='getSectionSsWithRb();' class='chzn-select' ";
			$this->json_data['rb'] = form_dropdown("rbId",array(),"",$attr);
		}

		$this->json_data['status'] = true;
		echo json_encode($this->json_data);
	}
	public function insert_sectionModelType(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('saId',' ','trim|required');
		$this->form_validation->set_rules('mdtId',' ','trim|required');
		$this->form_validation->set_rules('smdtSeq',' ','trim|required');

		var_dump($this->form_validation->run());
		//if($this->form_validation->run()){
			//echo 'if';

			$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");
			$this->smdt->smdt_sa_id = $this->input->post('saId');
			$this->smdt->smdt_af_id = $this->input->post('afId');
			$this->smdt->smdt_mdt_id = $this->input->post('mdtId');
			$this->smdt->smdt_seq = 1;
			// $this->smdt->smdt_seq = $this->input->post('smdtSeq');
			// echo $this->input->post('smdtSeq');

			switch($this->input->post('mdtId')){
				case 1 :
					$this->smdt->smdt_formation = $this->input->post('formation');
					$this->smdt->smdt_rb_id = $this->input->post('rbId');
					$this->smdt->smdt_ss_id = $this->input->post('ssId');
				break;
				case 2 :
					$this->smdt->smdt_formation = $this->input->post('formation');
					$this->smdt->smdt_ss_id = $this->input->post('ssId');
				break;
				case 3 :
					$this->smdt->smdt_formation = 1;
					$this->smdt->smdt_rb_id = $this->input->post('rbId');
				break;
				case 4 :
					$this->smdt->smdt_formation = 2;
				break;
				default : //default by type 1 radio
					$this->smdt->smdt_formation = $this->input->post('formation');
					$this->smdt->smdt_rb_id = $this->input->post('rbId');
					$this->smdt->smdt_ss_id = $this->input->post('ssId');
				break;
			}
			$this->smdt->smdt_md_id = $this->input->post('mdId');

			$smdtId = $this->input->post('smdtId');
			if(empty($smdtId)){
				echo 'insert';
				$this->smdt->insert();
			}else{
				echo 'update';
				$this->smdt->smdt_id = $smdtId;
				$this->smdt->update();
			}
		//}

		$s = $this->input->post('afId');
		//redirect($this->config->item('amp_path')."c_formAssess/defineAssessForm/".$s);
		echo "<script>parent.window.location.reload();</script>";
	}
	public function delete_sectionModelType(){
		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");
		$this->smdt->smdt_id = $this->input->post('smdtId');
		$this->smdt->delete();

		$this->json_data['status'] = true;

		echo json_encode($this->json_data);
	}
}
?>
