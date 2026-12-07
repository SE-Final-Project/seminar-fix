<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_TextSection extends Amis_con {
	function __construct(){
		parent::__construct();
	}
	public function showTextSection(){
		$this->load->model($this->config->item("amp_path")."M_textsection","ts");

		$data['is_show_insert'] = true;
		$data['type'] = "show";
		$data['ts'] = $this->ts->getTsWithUsed();
		if($this->session->flashdata('msg')!=null){
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = "";
		}				
		$this->output($this->config->item('amp_path').'v_showTextSection',$data);
	}

	public function insert_textSection(){
		
		$tsName = $this->input->post("tsName"); 

		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('tsName','tsName','trim|required');
		
		if($this->form_validation->run()){
			$this->load->model($this->config->item("amp_path")."M_textsection","ts");
			$this->ts->ts_name = $this->input->post('tsName'); 
			$this->ts->insert();
		}
		$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>บันทึกสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						</div>');
		redirect($this->config->item("amp_path")."c_textSection/showTextSection");
	}
	
	public function update($ts_id){
		
		$this->load->model($this->config->item('amp_path').'M_textsection', 'ts');
		$data['ts'] = $this->ts->getTsWithUsed();
		$tsName = $this->input->post('tsName');
		$data['type'] = "update";
			
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = " ";
		}
		
		if($ts_id != NULL){
			$this->ts->ts_id = $ts_id;
			$data['qu_ts'] = $this->ts->get_by_key();
		}
		/*echo "<pre>";
		print_r($data['qu_ts']->result());
		echo "</pre>";
		die;*/
		//redirect($this->config->item("amp_path")."c_textSection/showTextSection",$data);
		$this->output($this->config->item('amp_path').'v_showTextSection',$data);
		
	}
	
	public function update_textSection(){
		
		$tsName = $this->input->post("tsName"); 
		$tsId = $this->input->post("tsId"); 

		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('tsName','tsName','trim|required');
		$this->form_validation->set_rules('tsId','tsId','trim|required');
		
		if($this->form_validation->run()){
			$this->load->model($this->config->item("amp_path")."M_textsection","ts");
			$this->ts->ts_name = $this->input->post('tsName'); 
			$this->ts->ts_id = $this->input->post('tsId'); 
			$this->ts->update();
		}
		$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>บันทึกสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						</div>');
		redirect($this->config->item("amp_path")."c_textSection/showTextSection");
	}
	
	public function aa($ts_id){
		
		$data['ts'] = $this->ts->getTsWithUsed();
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = " ";
		}
		
		$this->ts->srb_ts_id = $ts_id;
		$data['rb'] = $this->srb->get_detail();
		$data['srb'] = $this->srb->get_by_key();
		//echo $this->srb->db->last_query(); echo "<br>";
		$this->output($this->config->item('amp_path').'v_showSectionScoring',$data);
	}
	/*
	public function update($ts_id){
		$this->load->model($this->config->item('amp_path').'M_textsection', 'ts');
		$this->ts->ts_id = $this->input->post('tsId');
		
		if ($thm_id) {
			$this->upthm->thm_id = $thm_id;
			$data['qu_thm'] = $this->upthm->get_by_key();
		}
		redirect($this->config->item("amp_path")."c_textSection/showTextSection");
		
		
		$this->load->model($this->config->item('amp_path').'M_textsection', 'ts');
		$data['ts'] = $this->ts->getTsWithUsed();
				
			
		if ($ts_id) {
			$this->ts->ts_id = $ts_id;
			$data['ts'] = $this->ts->get_by_key();
			
		}
		redirect($this->config->item("amp_path")."C_textSection/showTextSection",$data);
	}*/
	
	public function delete_textSection(){
		$this->load->model($this->config->item("amp_path")."M_textsection","ts");
		$this->ts->ts_id = $this->input->post('tsId');
		$this->ts->delete();
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>ลบสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
		redirect($this->config->item("amp_path")."c_textSection/showTextSection");
	}
	

}
