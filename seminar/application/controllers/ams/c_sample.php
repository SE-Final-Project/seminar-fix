<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/ams_controller.php");

class C_sample extends Ams_controller
{
	public function __construct(){
        parent::__construct();
		
    }
	public function text_section(){
		//echo "echo from text_section method";
		$this->load->model('ams/m_textsection','st');
		$data['test'] = $this->st->getAll();
		$this->output('ams/v_sample',$data); 
	}
public function insert(){
	   $this->load->model('ams/m_textsection','st');
	   $this->st->ts_name = $this->input->post('ts_name');
	   $this->st->insert();
	   $this->text_section();
	   //die;
}

public function delete_ts($ts_id){
	   $this->load->model('ams/m_textsection','st');
	   $this->st->ts_id = $ts_id;
	   $this->st->delete();
	   $this->text_section();
	   //die;
}

public function update_view($id){
	   $this->load->model('ams/m_textsection','st');
	   $this->st->ts_id = $id;
		$data['test'] = $this->st->get_by_key()->result();
		
		$this->output('ams/v_sample-edit',$data); 
	   //die;
}

public function update(){
	   $this->load->model('ams/m_textsection','st');
	   $this->st->ts_id =  $this->input->post('ts_id');
	   $this->st->ts_name =  $this->input->post('ts_name');
	   $this->st->update();
	   $this->text_section();
	   //die;
}


	
	//$this->output('ams/v_welcome',$data);

}//end class Ses_controller

?>