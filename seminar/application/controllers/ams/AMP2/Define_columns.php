<?php
/*
* C_model
* Show data from database
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class Define_columns extends Amis_con {

	function __construct(){
		parent::__construct();
	}
/* showModel
* load model and check session to view
* @input -
* @output All data of student
* @Pimsiri Tiposod
* @Create Date 2560-11-21, update Date 2562-01-28
*/
	public function show_model(){
		$this->load->model($this->config->item("amp_path")."M_model","md");
		$data['type'] = "show";
		$data['md'] = $this->md->get_model_with_used();
		////////////
		if($this->session->flashdata('msg')!=null){
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = "";
		}

		$this->output($this->config->item('amp_path').'v_showModel',$data);
	}///////////////////////
/* insert_model
* insert form to database
* @input -
* @output save mdName mdQuestion mdRubric
* @Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	public function insert_model(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('mdName',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('mdQuestion',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('mdRubric',' ','trim|required|xss_clean');


			$this->load->model($this->config->item("amp_path")."M_model","md");
			$this->md->md_name = $this->input->post('mdName');
			$this->md->md_question_header = $this->input->post('mdQuestion');
			$this->md->md_rubric_header = $this->input->post('mdRubric');
			$this->md->insert();

		///////////////////////////////
		$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>บันทึกสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
		//////////////////////////////////////
		redirect($this->config->item("amp_path")."C_model/show_model");
	}
	/* delete_model
* delete_model
* @input -
* @output delete mdName mdQuestion mdRubric in database
* @Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	public function delete_model(){
		$this->load->model($this->config->item("amp_path")."M_model","md");
		$this->md->md_id = $this->input->post('mdId');
		$this->md->delete();
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>ลบสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');

		redirect($this->config->item("amp_path")."C_model/show_model");
	}

	/* update
* update model
* @input -
* @output update mdName mdQuestion mdRubric when edit
* @Pimsiri Tiposod
* @Create Date 2560-11-21
	*/
public function edit($md_id){
	$this->load->model($this->config->item("amp_path")."M_model","md");
	$data['type'] = "update";
	$data['md'] = $this->md->get_model_with_used();
	$data['edit_md'] = $this->md->get_by_id($md_id)->result();
	$this->output($this->config->item('amp_path').'v_showModel',$data);
}

	public function update()
 {
	 $this->load->model($this->config->item("amp_path")."M_model","md");
	 $this->md->md_id = $this->input->post('md_id');
	 $this->md->md_name = $this->input->post('mdName');
	 $this->md->md_question_header = $this->input->post('mdQuestion');
	 $this->md->md_rubric_header = $this->input->post('mdRubric');

 	$this->md->update();

 // $this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
	// 		 <i class="ti ti-check"></i>&nbsp; <strong>แก้ไขสำเร็จ</strong>
	// 		 <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
	// 	 </div>');

	 redirect($this->config->item("amp_path")."C_model/show_model");

 }

		function get_row_ajax($id)
		 {
			 $this->load->model($this->config->item("amp_path")."M_model","md");


			 $this->md->md_id = $id;
			 echo json_encode($this->md->get_by_key()->row());
		 }

/* function test(){
	 $this->load->model($this->config->item("amp_path")."M_model","md");

		 echo "TEST";
		 //redirect($this->config->item("amp_path")."C_model/showModel");
 }*/




}






?>
