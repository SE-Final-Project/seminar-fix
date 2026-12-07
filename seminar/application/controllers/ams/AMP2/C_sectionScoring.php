<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_sectionScoring extends Amis_con {

	public function __construct(){
		
        parent::__construct();
		$this->load->model($this->config->item('amp_path').'M_section_scoring',"ss");
		$this->load->model($this->config->item("amp_path")."M_scoring_rubric","srb");
    }
	public function showSectionScoring(){
		
		
		$data['ss'] = $this->ss->getSsWithUsed();
		$data['rb'] = $this->srb->get_detail();
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = " ";
		}	
		echo $this->ss->db->last_query(); echo "<br>";
		$data['srbId']=0;
		$this->output($this->config->item('amp_path').'v_showSectionScoring',$data);
	}
	
	public function insert_sectionScoring(){
		$val1 = $this->input->post('srbId');
		//echo $val1;
		$data['srbId']=$val1;
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('ssName',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('srbName[]',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('ssScore[]',' ','trim|required|xss_clean|numeric|max_length[4]');
		
		if($this->form_validation->run() == FALSE){
			
			$this->db->trans_begin();
			$srbName = $this->input->post('srbName');
			//$aa = $this->input->post('ssName');
			$score = $this->input->post('ssScore');
			$this->load->model($this->config->item('amp_path').'M_section_scoring',"ss");
			$this->ss->ss_name = $this->input->post('ssName');
			$this->ss->ss_num_srb = count($score);
			
			
		$this->check();
		if($val1 != 0){
			$this->ss->ss_id = $val1;
			$this->ss->update();
			$this->load->model($this->config->item('amp_path').'M_scoring_rubric',"srb");
			
				$this->srb->srb_ss_id = $val1;
				$this->srb->delete_srb_ss_id();
			
			foreach($srbName as $ksrb=>$rsrbName){
				$this->srb->srb_name = $rsrbName;
				$this->srb->srb_seq = ($ksrb+1);
				$this->srb->srb_score = $score[$ksrb];
				$this->srb->srb_ss_id = $val1;
				$this->srb->insert();
			}
			
		}else{	
			$this->ss->insert();
			$this->load->model($this->config->item('amp_path').'M_scoring_rubric',"srb");
			foreach($srbName as $ksrb=>$rsrbName){
				$this->srb->srb_name = $rsrbName;
				$this->srb->srb_seq = ($ksrb+1);
				$this->srb->srb_score = $score[$ksrb];
				$this->srb->srb_ss_id = $this->ss->last_insert_id;
				
				$this->srb->insert();
				$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>บันทึกสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
			}
			if($this->db->trans_status() === FALSE){
				$this->db->trans_rollback();
			}else{
				$this->db->trans_commit();
			}
			
		}
			
		}
		redirect($this->config->item("amp_path")."c_sectionScoring/showSectionScoring");
		
	}
	
	public function delete_sectionScoring(){
		
		$this->db->trans_begin();
		
		//$this->load->model($this->config->item("amp_path")."M_section_scoring","ss");
		$this->ss->ss_id = $this->input->post('ssId');
		$this->ss->delete();
		
			$this->session->set_flashdata('msg','<div class="alert alert-dismissable alert-success">
						<i class="ti ti-check"></i>&nbsp; <strong>ลบสำเร็จ</strong>
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					</div>');
		
		
		$this->srb->srb_ss_id = $this->input->post('ssId');
		$this->srb->deleteBySs();
		
		if($this->db->trans_status() === FALSE){
			$this->db->trans_rollback();
		}else{
			$this->db->trans_commit();
		}
		
		redirect($this->config->item("amp_path")."C_sectionScoring/showSectionScoring");
	}
	public function update($ss_id){
		//echo $ss_id;
		 $data['ss'] = $this->ss->getSsWithUsed();
		 //$data['gs'] = $this->ss->getscore();
		 $srbName = $this->input->post('srbName');
			//$aa = $this->input->post('ssName');
			$score = $this->input->post('ssScore');
			
			$this->ss->ss_name = $this->input->post('ssName');
			$this->ss->ss_num_srb = count($score);
		 if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = " ";
		}
		
		if($ss_id != NULL){
			$this->ss->ss_id = $ss_id;
			$data['qu_ss'] = $this->ss->get_by_key();
		}
		
		$this->output($this->config->item('amp_path').'v_showSectionScoring',$data);
			
		}
	public function aa($ss_id){
		$data['srbId']=$ss_id;
		$data['ss'] = $this->ss->getSsWithUsed();
		if($this->session->flashdata('msg')!=null){ 
		   $data['msgSystem'] = $this->session->flashdata('msg');
		}else{
			$data['msgSystem'] = " ";
		}
		
		$this->srb->srb_ss_id = $ss_id;
		$data['rb'] = $this->srb->get_detail();
		$data['srb'] = $this->srb->get_by_key();
		//echo $this->srb->db->last_query(); echo "<br>";
		$this->output($this->config->item('amp_path').'v_showSectionScoring',$data);
	}
	public function check(){
		$ss_id = $this->input->post('rbId');

		$this->num_id = $ss_id;
		
	}
}