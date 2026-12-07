<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Ams_controller.php");

class C_base_data extends Ams_controller
{
	public function __construct(){
        parent::__construct();
		
    }


	public function text_section(){
		//echo "echo from text_section method";
		$this->load->model('ams/m_textsection','st');
		$data['test'] = $this->st->getAll();
		$this->output('ams/v_welcome',$data); 
	}
	
	public function pref_test(){
		//echo "echo from text_section method";
		
		$this->output('ams/v_welcome-test');  
	}

	public function insert(){
		print_r($this->input->post());
		die;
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
	public function example_dynamic_view(){
		//echo $this->config->item('ams_bt_add_plus');
		$db = $this->load->database("ams",true);
		$af = $db->query('SELECT * FROM se_ams.amis_assess_form')->result();
		foreach ($af as $key => $value) {
			$sa[$value->af_id] = $db->query('SELECT * FROM se_ams.amis_section_all WHERE sa_af_id = "'.$value->af_id.'"')->result();
		}
		//$this->output('ams/v_sample-dynamic');
	}

	public function ajax_data(){
		$flag = $this->input->post('id');
		$select_id = $this->input->post('select_id');
		if($flag == 1){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 1 and select_id = $select_id
				  </label>";
		}else if($flag==2){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 2 and select_id = $select_id
				  </label>";
		}else if($flag==3){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 3 and select_id = $select_id
				  </label>";
		}else if($flag==4){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 4 and select_id = $select_id
				  </label>";
		}


	}

	public function ajax_data2(){
		$flag = $this->input->post('id');
		$select_id = $this->input->post('select_id');
		if($flag == 1){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 1 and select_id = $select_id
				  </label>";
		}else if($flag==2){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 2 and select_id = $select_id
				  </label>";
		}else if($flag==3){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 3 and select_id = $select_id
				  </label>";
		}else if($flag==4){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 4 and select_id = $select_id
				  </label>";
		}


	}

	
	//$this->output('ams/v_welcome',$data);

}//end class Ses_controller

?>