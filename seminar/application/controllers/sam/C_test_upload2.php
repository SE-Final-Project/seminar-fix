<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class C_test_upload2 extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		$this->load->model($this->config->item('sms_folder').'m_test_upload', 'post');
		$data['post'] = $this->post->get_all();
		//$data['post'] = $this->post->get_paper();
		$this->output($this->config->item("sms_folder"). "info_doc/v_info_test");
	}

	public function add(){
		$URL = "https://10.10.10.10/segroup/index.php/sms/c_test_upload2";
		$pos_paper = $this->input->post('pos_paper');
		$pos_summary = $this->input->post('pos_summary');
		$pos_presentation = $this->input->post('pos_presentation');
		
		
		$this->load->model($this->config->item('sms_folder').'da_test_upload2', 'insert_data');
		//$this->output($this->config->item("sms_folder")."da_status",'insert_data');
		$this->insert_data->pos_paper = $pos_paper;
		$this->insert_data->pos_summary = $pos_summary;
		$this->insert_data->pos_presentation = $pos_presentation;


		$this->insert_data->insert();
		$this->insert_data->upload_save();
		header('Location: '.$URL);
	  //$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}
	
	public function upload_save(){
		// file upload input name
		//echo $pos_presentation 	= 	$this->input->post('pos_presentation'); 
		
		
	
		//======================= insert upload  =====================//
		$valid_file=true;
		if($_FILES['pos_presentation']['name'])
		{
			
			//if no errors...
		
			if(!$_FILES['pos_presentation']['error'])
			{
				//now is the time to modify the future file name and validate the file
				$new_file_name = strtolower($_FILES['pos_presentation']['tmp_name']); //rename file
				if($_FILES['pos_presentation']['size'] > (1024000)) //can't be larger than 1 MB
				{
					$valid_file = false;
					$message = 'Oops!  Your file\'s size is to large.';
				}
				//if the file has passed the test
				if($valid_file)
				{
					//cut string 2 path 
					$_FILES['pos_presentation']['name'];
					$cutname=explode(".",$_FILES['pos_presentation']['name']); //เก็บใส่อาเรย์ [0][1]
					
					$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1
					$random=rand(1,9999999999); //สร้างตัวแปรเก็บค่าแรนดอมจาก 1 - 9999999999 
					$new_namefiles=$date.$random.".".$cutname[1]; //ตัด นามสกุลไฟล์ออกมา เพื่อเอามาต่อจากที่เราสร้างชื่อใหม่ให้ไฟล์นั้น
					
					///* Config Path Upload All system*/
						//$config['upload_base_path']			= '../../uploads/scisite/graduate/';	
						//$config['module_thesis']				= 'thesis/';
						//$config['thesis_vt03']				= 'vt03/';
					$file_upload = $this->config->item('upload_presentation').$new_namefiles;

					//คัดลอกไฟล์ไปยัง path ที่เราต้องการเก็บ
					copy($_FILES['pos_presentation']['tmp_name'],$file_upload);
					
					$message = 'Congratulations!  Your file was accepted.';
					
					//insert into upload table 
					$this->load->model($this->config->item('sms_folder').'m_test_upload', 'up');
					$this->up->pos_id	= "";
					$this->up->pos_presentation 	= $_FILES['pos_presentation']['name'];
					$this->up->pos_npresentation 	= $new_namefiles; 
					$typefile = explode("/",$_FILES['pos_presentation']['type']);
					//echo $typefile[1];
					$this->up->pos_type_presentation 		= $typefile[1];
					//$this->up->up_path 		= $this->config->item('upload_presentation');
					$this->up->pos_date_upload 		= date("Y-m-d");
					
					//$this->up->up_editor 	= $this->session->userdata('UsID');
				
					$ls = $this->up->insert();		
											
				}
			}else{
				//set that to be the returned message
				$message = 'Ooops!  Your upload triggered the following error:  '.$_FILES['pos_presentation']['error'];
			}	
		}		

	//this function must be in function helper
	function readFiles($pathFolder, $fileTmp) {
		$path = '/var/www/uploads/scisite/graduate/'.$pathFolder.'/'.$fileTmp;
		$settype1 = pathinfo($path);
		$set = $settype1['extension'];
		if ($set == "pdf") {
			$typeset = "application/pdf";
		}
		if ($set == "js") {
			$typeset = "application/x-javascript";
		}
		if ($set == "json") {
			$typeset = "application/json";
		}
		if (($set == "doc") || ($set == "docx")) {
			$typeset = "application/msword";
		}
		if ((($set == "jpg") || ($set == "jpeg")) || ($set == "jpe")) {
			$typeset = "image/jpg";
		}
		if ((($set == "xls") || ($set == "xlm")) || ($set == "xld")) {
			$typeset = "application/vnd.ms-excel";
		}
		if (($set == "ppt") || ($set == "pps")) {
			$typeset = "application/vnd.ms-powerpoint";
		}
		if ($set == "rtf") {
			$typeset = "application/rtf";
		}
		if ($set == "txt") {
			$typeset = "text/plain";
		}
		if ($set == "zip") {
			$typeset = "application/zip";
		}
		$hr = 'Content-type:'.' /'.$typeset;
		header($hr);
		ob_clean();
		flush(); 
		readfile($path);
	} //CREATE BY TONPOR 11052014 for get files from under application

	} //End public function upload_save()
	
	
} //End class
?>