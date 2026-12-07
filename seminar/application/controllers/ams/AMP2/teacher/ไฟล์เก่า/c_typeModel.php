<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");
class C_typeModel extends Main_con {
	
	function __construct(){
		parent::__construct();
	   $this->load->model($this->config->item("amp_path_regist")."M_type_model","MTM");
	   //$this->load->model($this->config->item("amp_path_regist")."m_gen_level","m_GEN_LTC");
	}
	
	public function listType(){
		$data['MTM'] = $this->MTM->getAll();
		print_r($data['MTM']->result());
		$this->output($this->config->item('amp_path_regist').'v_listType',$data);
	}
	
	public function addType(){
		echo $mdt_name = $this->input->post('mdt_name');
		echo "<br/>".$mdt_name_eng = $this->input->post('mdt_name_eng');
		
		$this->MTM->mdt_id = "";
		$this->MTM->mdt_name = $mdt_name;
		$this->MTM->mdt_name_eng = $mdt_name_eng;
		$this->MTM->insert();
		
		redirect($this->config->item("amp_path_regist")."c_typeModel/listType",'refresh');
		
	}
	
	public function deleteType($mdt_id){
		$this->MTM->mdt_id = $this->input->post('mdt_id');
		$this->MTM->delete();
	}
	
	public function editTypeModel($mdt_id){
		$data['MTM'] = $this->MTM->get_by_id($mdt_id);
		$this->output_fancy($this->config->item('amp_path_regist').'v_editTypeModel.php',$data);
	}
	
	public function updateTypeModel(){
		$mdt_id = $this->input->post('mdt_id');
		$mdt_name = $this->input->post('mdt_name');
		$mdt_name_eng = $this->input->post('mdt_name_eng');
		
		$this->MTM->mdt_id = $mdt_id;
		$this->MTM->mdt_name = $mdt_name;
		$this->MTM->mdt_name_eng = $mdt_name_eng;
		$this->MTM->update();
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
}
?>