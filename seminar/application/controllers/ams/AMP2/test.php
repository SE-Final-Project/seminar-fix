<?php
class test extends CI_Controller
{
		function __construct()
		{
			parent::__construct();
		}
		public function select()
		{
			
			$this->load->model('M_test','nook');
			$data['idname']=$this->nook->selectdb();
			$this->load->view('v_test',$data);
		}
		public function adddb()
		{
			$name=$this->input->post('Name');
			$this->load->model('M_test','nook');
			$this->nook->insertdb($name);
			$this->load->model('M_test','nook');
			$data['idname']=$this->nook->selectdb();
			$this->load->view('v_test',$data);
		}
		public function deletedb()
		{
			$id=$this->input->get('id');
			$this->load->model('M_test','nook');
			$this->nook->deletedb($id);
			$this->load->model('M_test','nook');
			$data['idname']=$this->nook->selectdb();
			$this->load->view('v_test',$data);
		}
		public function showedit()
		{
			$data['name']=$this->input->get('name');
			$data['id']=$this->input->get('id');
			$this->load->model('M_test','nook');
			$data['idname']=$this->nook->selectdb();
			$this->load->view('v_edit',$data);
		}
		public function editdb()
		{
			$name=$this->input->post('Name');
			$id=$this->input->get('id');
			$this->load->model('M_test','nook');
			$this->nook->editdb($id,$name);
			
			$this->load->model('M_test','nook');
			$data['idname']=$this->nook->selectdb();
			$this->load->view('v_test',$data);
		}
}
?>