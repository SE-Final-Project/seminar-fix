<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class C_test_upload extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		$this->load->model($this->config->item('sms_folder').'m_sms_post_paper', 'post');
		$data['post'] = $this->post->get_all();
		$data['post'] = $this->post->get_paper();
		$this->output($this->config->item("sms_folder"). "info_doc/v_info_test");
	}

	public function add(){
		$URL = "https://10.10.10.10/segroup/index.php/sms/doc_post_document";
		$pos_paper = $this->input->post('pos_paper');
		$pos_summary = $this->input->post('pos_summary');
		$pos_presentation = $this->input->post('pos_presentation');
		
		
		$this->load->model($this->config->item('sms_folder').'da_sms_post_paper', 'insert_data');
		//$this->output($this->config->item("sms_folder")."da_status",'insert_data');
		$this->insert_data->pos_paper = $pos_paper;
		$this->insert_data->pos_summary = $pos_summary;
		$this->insert_data->pos_presentation = $pos_presentation;


		$this->insert_data->Insert();
		header('Location: '.$URL);
	  //$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}
	
	
	public function upload_save(){
		// file upload input name
		$pos_presentation 	= 	$this->input->post('pos_presentation[]');
		$pos_summary 	= 	$this->input->post('pos_summary[]');
		$pos_paper 	= 	$this->input->post('pos_paper[]');		
		
		
		if(insert){
			//======================= insert upload  =====================//
			$valid_file=true;
			if($_FILES['pos_presentation[]']['name'] && $_FILES['pos_summary[]']['name'] && $_FILES['pos_paper[]']['name'])
			{
				//if no errors...
				if(!$_FILES['pos_presentation[]']['error'] && $_FILES['pos_summary[]']['error'] && $_FILES['pos_paper[]']['error'])
				{
					//now is the time to modify the future file name and validate the file
					$new_presen_name = strtolower($_FILES['pos_presentation[]']['tmp_name']); //rename file
					$new_summary_name = strtolower($_FILES['pos_summary[]']['tmp_name']); //rename file
					$new_paper_name = strtolower($_FILES['pos_paper[]']['tmp_name']); //rename file
					
					
					if($_FILES['pos_presentation[]']['size'] && $_FILES['pos_summary[]']['size'] && $_FILES['pos_paper[]']['size'] > (1024000)) //can't be larger than 1 MB
					{
						$valid_file = false;
						$message = 'ขออภัย! ไฟล์ของคุณมีขนาดใหญ่เกินไป';
					}
					//if the file has passed the test
					if($valid_file)
					{
						//cut string 2 path 
						$_FILES['pos_presentation[]']['name'];
						$_FILES['pos_summary[]']['name'];
						$_FILES['pos_paper[]']['name'];
						
						$cutname_present=explode(".",$_FILES['pos_presentation[]']['name']); //เก็บใส่อาเรย์ [0][1]
						$cutname_summary=explode(".",$_FILES['pos_summary[]']['name']); //เก็บใส่อาเรย์ [0][1]
						$cutname_paper=explode(".",$_FILES['pos_paper[]']['name']); //เก็บใส่อาเรย์ [0][1]
						
						$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1
						$random=rand(1,9999999999); //สร้างตัวแปรเก็บค่าแรนดอมจาก 1 - 9999999999 
						$new_name_paper=$date.$random.".".$cutname[1]; //ตัด นามสกุลไฟล์ออกมา เพื่อเอามาต่อจากที่เราสร้างชื่อใหม่ให้ไฟล์นั้น
						$new_name_summary=$date.$random.".".$cutname[1]; //ตัด นามสกุลไฟล์ออกมา เพื่อเอามาต่อจากที่เราสร้างชื่อใหม่ให้ไฟล์นั้น
						$new_name_presentation=$date.$random.".".$cutname[1]; //ตัด นามสกุลไฟล์ออกมา เพื่อเอามาต่อจากที่เราสร้างชื่อใหม่ให้ไฟล์นั้น
						
						///* Config Path Upload All system*/
							//$config['upload_base_path']			= '../../uploads/scisite/graduate/';	
							//$config['module_thesis']				= 'thesis/';
							//$config['thesis_vt03']				= 'vt03/';
						$file_paper = $this->config->item("upload_paper").$new_name_paper;
						$file_summary = $this->config->item("upload_summary").$new_name_summary;
						$file_presentation = $this->config->item("upload_presentation").$new_name_presentation ;
						
							
						//คัดลอกไฟล์ไปยัง path ที่เราต้องการเก็บ
						copy($_FILES['pos_presentation[]']['tmp_name'],$file_paper);
						copy($_FILES['pos_summary[]']['tmp_name'],$file_summary);
						copy($_FILES['pos_paper[]']['tmp_name'],$file_presentation);
						
						$message = 'อัปโหลดไฟล์เสร็จสิ้น';
						
						//insert into upload table 
						$this->up->pos_presentation 	= $_FILES['pos_presentation[]']['name'];
						$this->up->pos_summary 			= $_FILES['pos_summary[]']['name'];
						$this->up->pos_paper 			= $_FILES['pos_paper[]']['name'];
						
						$this->up->new_presentation	= $file_presentation; 
						$this->up->new_summary 	= $file_summary; 
						$this->up->new_paper 	= $file_paper; 
						
						$this->up->pos_type_presentation	= $_FILES['pos_presentation[]']['type'];
						$this->up->pos_type_summary	= $_FILES['pos_summary[]']['type'];
						$this->up->pos_type_paper	= $_FILES['pos_paper[]']['type'];
						
						$this->up->path_paper		= $this->config->item("upload_paper");
						$this->up->path_summary		= $this->config->item("upload_summary");
						$this->up->path_presentation		= $this->config->item("upload_presentation");
						$this->up->pos_date_upload 		= date("Y-m-d");
						//$this->up->up_fd_id 	= NULL;
						//$this->up->up_editor 	= $this->session->userdata('UsID');
						
						$ls = $this->up->insert();		
												
					}
				}else{
					//set that to be the returned message
					$message = 'ขออภัย!  คุณไม่สามารถอัปโหลดไฟล์ที่เลือกได้:  '.$_FILES['up_oname']['error'];
				}	
			}	
				//------------------------------- insert update --------------------------------------->
				
		}else{
		
			//======================= update upload  =====================//
			if ($this->input->post('up_id')!=""){
			
				$this->up->up_id = $this->input->post('up_id');
				//บันทึกอัพโหลด
				$valid_file=true;
				if($_FILES['up_oname']['name'])
				{
					//if no errors...
					if(!$_FILES['up_oname']['error'])
					{
						//now is the time to modify the future file name and validate the file
						$new_file_name = strtolower($_FILES['up_oname']['tmp_name']); //rename file
						if($_FILES['up_oname']['size'] > (1024000)) //can't be larger than 1 MB
						{
							$valid_file = false;
							$message = 'Oops!  Your file\'s size is to large.';
						}
						//if the file has passed the test
						if($valid_file)
						{
							//cut string 2 path 
							$_FILES['up_oname']['name'];
							$cutname=explode(".",$_FILES['up_oname']['name']); //เก็บใส่อาเรย์ [0][1]
							
							$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1
							$random=rand(1,9999999999); //สร้างตัวแปรเก็บค่าแรนดอมจาก 1 - 9999999999 
							$new_namefiles=$date.$random.".".$cutname[1];
							
							///* Config Path Upload All system*/
							//$config['upload_base_path']			= '../../uploads/scisite/graduate/';	
							//$config['module_thesis']				= 'thesis/';
							//$config['thesis_vt03']				= 'vt03/';
							$file_upload = $this->config->item('uploads_dir').$new_namefiles; 

							//คัดลอกไฟล์ไปยัง path ที่เราต้องการเก็บ
							copy($_FILES['up_oname']['tmp_name'],$file_upload);

							$message = 'อัปโหลดไฟล์เสร็จเรียบร้อย';
							
							//update table for update
							$this->up->up_id		= $this->input->post('up_id');;
							$this->up->up_oname 	= $_FILES['up_oname']['name'];
							$this->up->up_nname 	= $new_namefiles; 
							$this->up->up_type 		= $_FILES['up_oname']['type'];
							$this->up->up_path 		= $this->config->item('upload_base_path').$this->config->item('module_thesis').$this->config->item('thesis_vt03');
							$this->up->up_date 		= date("Y-m-d");
							$this->up->up_fd_id 	= NULL;
							$this->up->up_editor 	= $this->session->userdata('UsID');

						
							$this->up->update_file();	
							
						}
					}else{
						//set that to be the returned message
						$message = 'Ooops!  Your upload triggered the following error:  '.$_FILES['up_oname']['error'];
					}	
				}
				
				
			}	
		}
 
	// read file 
	function openFile_5($fileTmp) {
		// $fileTmp = ชื่อไฟล์และนามสกุลไฟล์
		echo $pathFolder = 'thesis/vt03'; //ที่อยู่ของไฟล์ 
		
		readFiles($pathFolder,$fileTmp); 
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




		//ฟังก์ชัน unlink() delete ไฟล์ ด้วยฟังก์ชัน unlink() รูปแบบ unlink(filename) filename คือ ที่อยู่ของไฟล์

		$file = "c:\\test.txt"; //path จนถึงชื่อไฟล์และนามสกุล

		if (unlink($file)){
			echo ("deleted $file");
		}else{
			echo ("error");
		}
			} //End public function upload_save()
		
	
	
	
	
	}//end class Ses_controller

?>
