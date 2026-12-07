<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_modelType extends Amis_con {
	
	function __construct(){
		parent::__construct();
	}
	
	public function showModelType(){
		$this->load->model($this->config->item("amp_path")."M_type_model","mdt");
		$data['modelType'] = $this->mdt->getAll();
		$this->output($this->config->item('amp_path_regist').'v_showModelType',$data);
	}
}
?>