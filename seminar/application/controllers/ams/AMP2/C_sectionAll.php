<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_SectionAll extends Amis_con {
	private $json_data = array("status"=>false);

	function __construct(){
		parent::__construct();
	}

	public function showSectionAll($afId=0,$cnfm=0,$saSeq=0,$saId=null){

		$data['cnfm'] = $cnfm;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->get_by_key();
		$data['af'] = $qu->row();

		$this->load->model($this->config->item("amp_path")."M_model_type","mdt");
		$data['mdt'] = $this->mdt->getAll();

		if(!empty($saId)){
			$this->load->model($this->config->item("amp_path")."M_section_all","sa");
			$this->sa->sa_id =$saId;
			$data['data'] = $this->sa->get_by_key();
		} else {
			$data['saSeq'] = $saSeq;
		}
		$this->output_fancy($this->config->item('amp_path').'v_showSectionAll',$data);
	}

	public function insert_sectionAll(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		//$this->form_validation->set_rules('saNo',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('saTopic',' ','trim|required');
		$this->form_validation->set_rules('afId',' ','trim|required');
		$this->form_validation->set_rules('saSeq',' ','trim|required');
		$this->form_validation->set_rules('saWeight',' ','numeric|trim|required');

		if($this->form_validation->run()){

			$this->load->model($this->config->item("amp_path")."M_section_all","sa");
			if(!$this->input->post('saId')){
				$this->sa->sa_af_id = $this->input->post('afId');

				$this->sa->sa_seq = $this->input->post('saSeq');
				$this->sa->sa_topic = $this->input->post('saTopic');
				$this->sa->sa_explains = $this->input->post('saExplains');
				$this->sa->sa_weight = $this->input->post('saWeight');

				$this->sa->insert();
			} else {
				$this->sa->sa_id = $this->input->post('saId');
				$this->sa->sa_af_id = $this->input->post('afId');
				$this->sa->sa_seq = $this->input->post('saSeq');
				$this->sa->sa_topic = $this->input->post('saTopic');
				$this->sa->sa_explains = $this->input->post('saExplains');
				$this->sa->sa_weight = $this->input->post('saWeight');
				$this->sa->sa_af_id = $this->input->post('afId');

				$this->sa->update();
			}
		}
		 $s = $this->input->post('afId');
		// redirect($this->config->item('amp_path')."c_formAssess/defineAssessForm/".$s);
		echo "<script>parent.window.location.reload();</script>";
	}

	public function delete_sectionAll(){
		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_id = $this->input->post('saId');
		$this->sa->delete();

		$this->json_data['status'] = true;
		echo json_encode($this->json_data);
	}

}
