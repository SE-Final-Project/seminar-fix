<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");
/*
 *C_TextSection
 *Show, Update, Insert and Delete
 *@author Atcharaya Sarasan
 *@date 2562-01-11
*/
class Text_section extends Amis_con {
	function __construct(){
		parent::__construct();
	}
/* 
 *show_text_section
 *เรียกหน้า
 *@input -
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-11 
*/
 
	public function show_text_section(){
		$this->load->model($this->config->item("amp_path")."M_textsection","ts");

		$data['is_show_insert'] = true;
		$data['type'] = "show";
		$data['ts'] = $this->ts->get_textsection_with_used();
		if($this->session->flashdata('msg')!=null){
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = "";
		}			
		$this->output($this->config->item('amp_path').'v_showTextSection',$data);
	}
/* 
 *insert_text_section
 *insert data
 *@input tsName
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-11 
*/
	public function insert_text_section(){
		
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
		redirect($this->config->item("amp_path")."c_textSection/show_text_section");
	}
	
/* 
 *update
 *update data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-21 
*/	
	public function update($ts_id){
		
		$this->load->model($this->config->item('amp_path').'M_textsection', 'ts');
		$data['ts'] = $this->ts->get_textsection_with_used();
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
		
		$this->output($this->config->item('amp_path').'v_showTextSection',$data);
		
	}

/* 
 *update
 *update data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-21 
*/	
	public function update_text_section(){
		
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
		redirect($this->config->item("amp_path")."c_textSection/show_text_section");
	}

/* 
 *show_data
 *show data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-21 
*/
	public function show_data($ts_id){
		
		$data['ts'] = $this->ts->get_textsection_with_used();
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
 *delete_text_section
 *delete data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@update date 2562-01-21 
*/
	public function delete_text_section(){
		$this->load->model($this->config->item("amp_path")."M_textsection","ts");
		$this->ts->ts_id = $this->input->post('tsId');
		$this->ts->delete();
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>ลบสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
		redirect($this->config->item("amp_path")."c_textSection/show_text_section");
	}
	

}
