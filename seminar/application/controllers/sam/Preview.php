<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
/*
* Preview
* Search for seminar Documents
* @author Chatchai,Khemjira
* @Create Date 2560-12-19
* @Update Date 2562-02-28
*/
class Preview extends Sms_controller
{
	public function __construct(){
        parent::__construct();
        $this->load->model($this->config->item('sms_folder')."m_sms_preview","msp");
    }
	/* index
	*	Load data to view
	*	input : -
	*	output : show data preview seminar
	*	author : chatchai
	*	date :	19/12/2560
	*/
	public function index(){
		if(!$this->session->userdata('UsID')){
			redirect('sam/public_preview');
			return;
		}
		$data['rs_year'] = $this->msp->getYearPerson();
		$year = $data['rs_year']->result();
		$data['rs_jn'] = $this->msp->getJournal($year[0]->ps_year);
		$data['rs_pc'] = $this->msp->getProceeding($year[0]->ps_year);
		$this->output($this->config->item("sms_folder"). "info_preview/v_info_preview",$data);
		// echo $this->config->item('upload_paper');
	}//end fns

	public function public_search(){
		redirect('sam/public_preview');
	}

	/*search
	*	search document for seminar
	*	input : year
	*	output : show document
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-28
	*/
	public function search(){
		$data['rs_year'] = $this->msp->getYearPerson();
		$year = $this->input->post('ps_year');

		$data['rs_jn'] = $this->msp->getJournal($year);

		$data['rs_pc'] = $this->msp->getProceeding($year);
		$data['search_year'] = $year;
		$this->output($this->config->item("sms_folder"). "info_preview/v_info_preview",$data);
	}//end fns

	/* download
	*	download file pdf from database
	*	input :ps_id,$oc_id,type
	*	output : download file pdf from database
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-28
	*/
	public function download($id,$doc_id,$type){
		$path = $this->config->item('upload_paper'); #paper address
		$data['pre'] = $this->msp->getDownloadDoc($id,$doc_id,$type);
		// pre($data['pre']->result());
		foreach ($data['pre']->result() as $row) {
				$jou = $row->jou_datetime;
				$pro = $row->pro_datetime;
				if($row->pro_title == NULL || $jou > $pro){ #download journal pdf file
					$filename = $row->doc_name.".pdf";
					$download_file = $path.$filename;
					// echo $download_file;
					if(!empty($filename)){
						if(file_exists($download_file)){
					      // Getting file extension.
					      $extension = explode('.',$filename);
					      $extension = $extension[count($extension)-1];
					      // For Gecko browsers
					      header('Content-Transfer-Encoding: binary');
					      header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
					      // Supports for download resume
					      header('Accept-Ranges: bytes');
					      // Calculate File size
					      header('Content-Length: ' . filesize($download_file));
					      header('Content-Encoding: none');
					      // Change the mime type if the file is not PDF
					      header('Content-Type: application/'.$extension);
					      // Make the browser display the Save As dialog
					      header('Content-Disposition: attachment; filename=' . $filename);
					      readfile($download_file);
					      exit;
					    }else{
					      echo 'File does not exists on given path';
					    }
					}
					//echo $row->ps_id.' '.$row->jou_title.' '.$filename;
				}else{ #download proceeding pdf file
					$filename = $row->pdo_name.".pdf";
					$download_file = $path.$filename;
					//echo realpath('uploads/sem/seminar/').$download_file;
					if(!empty($filename)){
						if(file_exists($download_file)){
					      // Getting file extension.
					      $extension = explode('.',$filename);
					      $extension = $extension[count($extension)-1];
					      // For Gecko browsers
					      header('Content-Transfer-Encoding: binary');
					      header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
					      // Supports for download resume
					      header('Accept-Ranges: bytes');
					      // Calculate File size
					      header('Content-Length: ' . filesize($download_file));
					      header('Content-Encoding: none');
					      // Change the mime type if the file is not PDF
					      header('Content-Type: application/'.$extension);
					      // Make the browser display the Save As dialog
					      header('Content-Disposition: attachment; filename=' . $filename);
					      readfile($download_file);
					      exit;
					    }else{
					      echo 'File does not exists on given path';
					    }
					}
					//echo $row->ps_id.' '.$row->pro_title.' '.$filename;
				}
			// echo $row->ps_id;
		}
	}//end fns

	/* 	download_ppt
	*	download file pdf from database
	*	input : ps_id
	*	output : show data of theme seminar to view
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-28
	*/
	public function download_ppt($id){
		$path = $path = $this->config->item('upload_presentation');
		$data['pre'] = $this->msp->getDownloadPPT($id);
		foreach ($data['pre']->result() as $row) {
					$type = $row->ppt_type;
					$filename = $row->ppt_name.'.'.$type;
					$download_file = $path.$filename;
					$extension = explode('.',$filename);
					$extension = $extension[count($extension)-1];
					header('Content-Description: File Transfer');
		      header('Content-Transfer-Encoding: binary');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Pragma: public');
					header('Expires: 0');
		      header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
		      // Supports for download resume
		      header('Accept-Ranges: bytes');
		      // Calculate File size
		      header('Content-Length: ' . filesize($download_file));
		      header('Content-Encoding: none');
		      // Change the mime type if the file is not PDF
		      header('Content-Type: application/'.$extension);
		      // Make the browser display the Save As dialog
		      header('Content-Disposition: attachment; filename=' . $filename);
					ob_clean();
					flush();
		      readfile($download_file);
		      exit;
					//echo $row->ps_id.' '.$row->jou_title.' '.$filename;
		}
	}//end fns

	/*check_teacher
	*	Check sesion group
	*	input : GpID
	*	output : true or false
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-28
	*/
	public function check_teacher(){
		$session_group = $this->session->userdata("GpID");
		if ($session_group != '10004') {
			echo json_encode('true');
		} else {
			echo json_encode('false');
		}
	}

	/* get_preson_not_submit_jou_pro_ajax
	*	show person isn't submit journal & proceeding
	*	@input : ps_year
	*	@output : show data of person
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-28
	*/
	public function get_preson_not_submit_jou_pro_ajax(){
		$year = $this->input->post('ps_year');
		$rs_preson_not_submit_jou_pro = $this->msp->get_preson_not_submit_jou_pro($year);
		$rs_preson_not_submit_jou_pro = $rs_preson_not_submit_jou_pro->result();
		echo json_encode($rs_preson_not_submit_jou_pro);
	}

}//end class Ses_controller

?>
