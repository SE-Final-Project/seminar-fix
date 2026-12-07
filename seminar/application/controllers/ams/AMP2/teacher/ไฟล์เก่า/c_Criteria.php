<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");
class C_criteria extends Main_con {
	function __construct(){
		parent::__construct();
	   $this->load->model($this->config->item("amp_path_regist")."m_rubric","MR");
	   $this->load->model($this->config->item("amp_path_regist")."m_rubric_detail","MRD");
	}
	
	public function listCriteria(){
		$data['MR'] = $this->MR->getAll();
		$this->output($this->config->item('amp_path_regist').'v_listCriteria',$data);
	}
	
	public function createCriteria(){
		$this->output_fancy($this->config->item('amp_path_regist').'v_createC',null);
	}
	
	public function insertC(){
		$rb_name = $this->input->post('name_criteria'); 
		$numLevel = $this->input->post('intTextBox');
		
		$this->MR->rb_id = "";
		$this->MR->rb_num = $numLevel;
		$this->MR->rb_name = $rb_name;
		$this->MR->rb_max = "0";
		$this->MR->rb_min = "0";
		$this->MR->rb_confirm = "0";
		$this->MR->insert();
		$rbd_rb_id = $this->MR->last_insert_id;
		//$numLevel = $this->input->post('intTextBox');
		$num=1;
		$max = 0;
		$min = 1000000000000;
		for($i=1;$i<=$numLevel;$i++){
			$rbd_name = $this->input->post('name_rd_'.$i);
			$rbd_min = $this->input->post('rd_min_'.$i);
			$rbd_max = $this->input->post('rd_max_'.$i);
			if($rbd_name!=null && $rbd_min!=null && $rbd_max!=null){
				$this->MRD->rbd_id = "";
				$this->MRD->rbd_seq = $num;
				$this->MRD->rbd_name = $rbd_name;
				$this->MRD->rbd_min = $rbd_min;
				$this->MRD->rbd_max = $rbd_max;
				$this->MRD->rbd_rb_id = $rbd_rb_id;
				$this->MRD->insert();
				$num++;
			}else{}
			
			if($rbd_max > $max){
				$max = $rbd_max;
			}
			if($rbd_min < $min){
				$min = $rbd_min;
			}
		}
		//for
		$this->MR->rb_id = $rbd_rb_id;
		$this->MR->rb_num = $numLevel;
		$this->MR->rb_name = $rb_name;
		$this->MR->rb_max = $max;
		$this->MR->rb_min = $min;
		$this->MR->md_confirm = "0";
		$this->MR->update();
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	public function deleteC(){
		$this->MR->rb_id = $this->input->post('rb_id');
		$this->MR->delete();
	}
	
	public function confirmC()
	{	
		$this->MR->rb_id = $this->input->post('rb_id');
		$this->MR->get_by_key(true);
		$this->MR->rb_confirm = "1";
		
		$this->MR->update();
		//redirect('AMP/regist/c_model/listModel','refresh');
	} 
	
	public function editC($rb_id){
		$data['MR'] = $this->MR->get_by_id($rb_id);
		//print_r($data['MR']->result());
		$countNum = $this->MR->getNum($rb_id);
		//print_r($countNum);
		$data['num'] = $countNum[0]['rb_num']; 
		//print_r($data['num']);
		//echo $countNum[0]['rb_num']; 
		$data['MRD'] = $this->MRD->get_by_rbd_id($rb_id);
		//print_r($data['MRD']->result());
		$this->output_fancy($this->config->item('amp_path_regist').'v_editC',$data);
	}
}
?>