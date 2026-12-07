<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once(dirname(__FILE__)."/Amis_con.php");
class C_rubric extends Amis_con {

	function __construct(){
		parent::__construct();
	   $this->num_id = 0;
		
	}
	
	public function showRubric(){

		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$data['rb'] = $this->rb->getRbWithUsed();
		
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = "";
		}				
		//echo $this->rb->db->last_query(); echo "<br>";
		$this->output($this->config->item('amp_path').'v_showRubric',$data);
	}
	public function insert_rubric(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('rbName',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('rbdName[]',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('rbMin[]',' ','trim|required|xss_clean|numeric|max_length[4]');
		$this->form_validation->set_rules('rbMax[]',' ','trim|required|xss_clean|numeric|max_length[4]');
		//print_r($this->input->post()); die;
		//echo $this->form_validation->run();die;
		if($this->form_validation->run()==FALSE){
			$this->db->trans_begin();
			$rbdName = $this->input->post('rbdName');
			$rbdId = $this->input->post('rbdId');
			$min = $this->input->post('rbMin');
			$max = $this->input->post('rbMax');

			$this->load->model($this->config->item("amp_path")."M_rubric","rb");
			$this->load->model($this->config->item("amp_path")."M_rubric_detail","rbd");
			$this->rb->rb_name = $this->input->post('rbName');
			$this->rb->rb_num = count($rbdName);
			//-- Warming array form---//
			foreach($min as $kmin=>$rmin){
				if($rmin < $this->rb->rb_min || is_null($this->rb->rb_min)){
					$this->rb->rb_min = $rmin;
				}
				if($max[$kmin] > $this->rb->rb_max || is_null($this->rb->rb_max)){
					$this->rb->rb_max = $max[$kmin];
				}
			}//find max , min in rubric
			

			if($this->db->trans_status() === FALSE){
				$this->db->trans_rollback();
			}else{
				$this->db->trans_commit();
			}
			
		}
		
		$this->update();
		if($this->num_id != 0){
			$this->rb->rb_id = $this->input->post('rbId');
			$this->rb->update();

			foreach($rbdName as $krbd=>$rrbdName){
				$this->rbd->rbd_id = $rbdId[$krbd];
				$this->rbd->rbd_name = $rrbdName;
				$this->rbd->rbd_seq = ($krbd+1);
				$this->rbd->rbd_rb_id = $this->input->post('rbId');
				$this->rbd->rbd_min = $min[$krbd];
				$this->rbd->rbd_max = $max[$krbd];
				$this->rbd->update();
			}
		}else{
			$this->rb->insert();
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>บันทึกสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
			foreach($rbdName as $krbd=>$rrbdName){
				$this->rbd->rbd_name = $rrbdName;
				$this->rbd->rbd_seq = ($krbd+1);
				$this->rbd->rbd_rb_id = $this->rb->last_insert_id;
				$this->rbd->rbd_min = $min[$krbd];
				$this->rbd->rbd_max = $max[$krbd];
				$this->rbd->insert();
			}
		}

		
		redirect($this->config->item("amp_path")."c_rubric/showRubric");
	}
	
	public function delete_rubric(){
		$this->db->trans_begin();
		
		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$this->rb->rb_id = $this->input->post('rbId');
		$this->rb->delete();
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>ลบสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
		
		$this->load->model($this->config->item("amp_path")."M_rubric_detail","rbd");
		$this->rbd->rbd_rb_id = $this->input->post('rbId');
		$this->rbd->deleteByRb();
		
		if($this->db->trans_status() === FALSE){
			$this->db->trans_rollback();
		}else{
			$this->db->trans_commit();
		}
		
		redirect($this->config->item("amp_path")."c_rubric/showRubric");
	}
		//กำลังโค้ดส่วน update
	public function update(){
		$rb_id = $this->input->post('rbId');

		$this->num_id = $rb_id;
		
		//echo json_encode($rb_id);
		//return $this->num_id;
		
		// $rb_num = $this->input->post('rbNum');
		// $rb_name = $this->input->post('rbName');
		// $rb_max = $this->input->post('rbMax');
		// $rb_min = $this->input->post('rbMin');
		 //echo "a ".$rb_id.$rb_num.$rb_name.$rb_max.$rb_min;die;
		// $this->load->model($this->config->item('amp_path').'M_rubric','rb');
		 //$data['rs_rb'] = $this->rb->get_all();

		// if ($rb_id) {
		// 	$this->rb->rb_id = $rb_id;
		// 	$this->rb->rb_num = $rb_num;
		// 	$this->rb->rb_name = $rb_name;
		// 	$this->rb->rb_max = $rb_max;
		// 	$this->rb->rb_min = $rb_min;
		// 	$data['qu_rb'] = $this->rb->get_by_key();
		 //}
		
		
		//redirect($this->config->item("amp_path")."c_rubric/showRubric");
	}

	public function edit($rb_id){
		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$data['rb'] = $this->rb->getRbWithUsed();
		
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = "";
		}				
		
		
		$this->rb->rb_id = $rb_id;
		$data['rb_name'] = $this->rb->get_by_id($rb_id);
		$data['rbd'] = $this->rb->get_by_rbd_id();
		//echo $this->srb->db->last_query(); echo "<br>";
		$data['num_id'] = $rb_id;
		$this->output($this->config->item('amp_path').'v_showRubric',$data);
	}

}
?>