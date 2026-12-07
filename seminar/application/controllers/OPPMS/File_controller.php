<?php
  // ทำการทดสอบการใช้งาน lib cloc
include_once('Oppms_controller.php');
class File_controller extends OPPMs_Controller {

  function __construct(){
    parent::__construct();
    $this->load->model('OPPMS/M_ppm_programfile');
  }

	function index(){
    $program_id = 1;
    $this->M_ppm_programfile->pf_pg_id = $program_id;
    $data["filedata"] = $this->M_ppm_programfile->GetAllFileByProgramId();
		$this->output("OPPMS/test/v_test_cloc.php",$data);
  }

  function input_file($pg_id){

  	// $pg_id = $this->input->post('pg_id');
    $path_file = '/var/www/uploads/tsp58/ppms/';
    $my_folder = $path_file."/".$this->session->userdata("UsLogin");
    $program_id = $pg_id;
    $my_program_folder = $my_folder."/".$program_id;

    if (!file_exists($my_folder)) {
        mkdir($my_folder, 0777);
    }
    if (!file_exists($my_program_folder)) {
        mkdir($my_program_folder, 0777);
    }
    $config['upload_path'] = $my_program_folder;
    $config['allowed_types'] = "*";
    $this->load->library("upload", $config);

    if ( ! $this->upload->do_upload("file"))
    {

      print_r($_FILES);
      $error = array("error" => $this->upload->display_errors());
      print_r($error);
    }
    else
    {
    	
      $data = array("upload_data" => $this->upload->data());
      $this->M_ppm_programfile->pf_file_name  = $data["upload_data"]["file_name"];
      $this->M_ppm_programfile->pf_file_type  = $data["upload_data"]["file_type"];
      $this->M_ppm_programfile->pf_file_path  = $data["upload_data"]["file_path"];
      $this->M_ppm_programfile->pf_full_path  = $data["upload_data"]["full_path"];
      $this->M_ppm_programfile->pf_orig_name  = $data["upload_data"]["orig_name"];
      $this->M_ppm_programfile->pf_file_ext   = $data["upload_data"]["file_ext"];
      $this->M_ppm_programfile->pf_file_size  = $data["upload_data"]["file_size"];
      $this->M_ppm_programfile->pf_pg_id      = $program_id;
      $id = $this->M_ppm_programfile->InsertProgramfile();
    }
    $jsondata = array("id"  => $id);
    echo json_encode($jsondata);
  }

  function remove_file(){
    $path_file = '/var/www/uploads/tsp58/ppms/';
    $my_folder = $path_file."/".$this->session->userdata("UsLogin");
    $program_id = $this->input->post("pg_id");
	$fileid = $this->input->post("id");
    $my_program_folder = $my_folder."/".$program_id;

    $this->M_ppm_programfile->pf_id = $fileid;
    $file_detail = $this->M_ppm_programfile->GetFileById()->row();
    $file = $my_program_folder."/".$file_detail->pf_file_name;
    if (!unlink($file)){
      echo json_encode(array("status" => "error"));
    }
    else{
      $this->M_ppm_programfile->pf_id = $fileid;
      $this->M_ppm_programfile->RemoveProgramfile();
      echo json_encode(array("status" => "success"));
    }
  }

  function clearfile(){
    $path_file = 'var/www/uploads/tsp58/ppms';
    $my_folder = $path_file."/".$this->session->userdata("UsLogin");
    $program_id = 0;
    $my_program_folder = $my_folder."/".$program_id;
    $this->rmdir_recursive($my_program_folder);
  }

  private function rmdir_recursive($dir) {
    $it = new RecursiveDirectoryIterator($dir);
    $it = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
    foreach($it as $file) {
        if ('.' === $file->getBasename() || '..' ===  $file->getBasename()) continue;
        if ($file->isDir()) rmdir($file->getPathname());
        else unlink($file->getPathname());
    }
    rmdir($dir);
  }

  function calculate_programfile(){
    $program_id_b = 0;
    $program_id_a = 1;
    $userid = "56160140";
    $path_file = 'var/www/uploads/tsp58/ppms';
    $path_program = $path_file."/".$userid."/".$program_id_a;
    $path_cloc = '/home/oppmsuser';
    $command = "perl ".$path_cloc."/cloc-1.70.pl --json ".$path_program;
    $result = shell_exec($command);
    $data = json_decode($result);
    echo $result;
  }
}
?>
