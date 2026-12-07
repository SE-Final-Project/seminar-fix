<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class Assess_formpp extends Amis_con 
{
	public function __construct(){
		parent::__construct();
		
		
	}
	public function index(){
		$this->load->model($this->config->item( "amp_path" ).'m_poppy_assess.php','ass');
		$data['rsass']=$this->ass->selectassess_form();
		$data['rssec']=$this->ass->select_amis_text_section();

		
	$this->output($this->config->item( "amp_path" ).'v_assess_formpp.php',$data);
	
	}	
	public function insert(){
		
		$af_topic = $this->input->post('af_topic');
		$af_name = $this->input->post('af_name');
		$af_detail = $this->input->post('af_detail');
		$af_explains = $this->input->post('af_explains');
		$af_date = $this->input->post('af_date');
		$af_ts_id = $this->input->post('af_ts_id');
		$af_confirm = $this->input->post('af_confirm');
		$af_show = $this->input->post('af_show');
		
		$this->load->model($this->config->item( "amp_path" ).'da_assess_formpp','ass');
		
		$this->ass->af_topic = $af_topic;
		$this->ass->af_name = $af_name;
		$this->ass->af_detail = $af_detail;
		$this->ass->af_explains = $af_explains;
		$this->ass->af_date = $af_date;
		$this->ass->af_ts_id = $af_ts_id;
		$this->ass->af_confirm = $af_confirm;
		$this->ass->af_show = $af_show;
		
		$this->ass->insert();
		redirect($this->config->item('amp_path')."assess_poppy");
		
	}
	/*
	public function delete()
		{
		$this->load->model($this->config->item( "hds_folder" ).'da_projrct_code','Proc');
		$this->Proc->del = $this->input->post('pc_id');
		$this->Proc->deleteprojrct();
		redirect("hds/projrct_code");
		//header('location: https://10.51.4.15/smegroup/index.php/hds/category ');
	} */
}
?>