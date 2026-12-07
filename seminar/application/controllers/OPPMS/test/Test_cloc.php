<?php
  // ทำการทดสอบการใช้งาน lib cloc
include_once('Oppms_controller.php');
class Test_cloc extends OPPMs_Controller {

  function __construct(){
    parent::__construct();
    $this->load->model('OPPMS/M_ppm_programfile');
    $this->load->model('OPPMS/M_ppm_loc');
    $this->load->model('OPPMS/M_ppm_loc_diff');
  }

	function index(){
    $program_id = 1;
    $this->M_ppm_programfile->pf_pg_id = $program_id;
    $data["filedata"] = $this->M_ppm_programfile->GetAllFileByProgramId();
    $this->oppms = $this->load->database('oppms',TRUE);
    $data["words"] = $this->oppms->query("SELECT dfl_desc as text,count(*) as weight FROM ppm_defect_log WHERE dfl_desc is not NULL GROUP BY dfl_desc HAVING weight != 1 AND text != ''")->result();
		$this->output("OPPMS/test/v_test_cloc.php",$data);
  }

  function input_file(){


    $path_file = '/var/www/upload/ppms';
    $my_folder = $path_file."/".$this->session->userdata("UsLogin");
    $program_id = 1;
    $my_program_folder = $my_folder."/".$program_id;

    if (!file_exists($my_folder)) {
        mkdir($my_folder, 0777);
    }
    if (!file_exists($my_program_folder)) {
        mkdir($my_program_folder, 0777);
    }
    $config['upload_path'] = $my_program_folder;
    $config['allowed_types'] = '*';
    $this->load->library('upload', $config);

    if ( ! $this->upload->do_upload('file'))
    {
      print_r($_FILES);
      $error = array('error' => $this->upload->display_errors());
      print_r($error);
    }
    else
    {
      $data = array('upload_data' => $this->upload->data());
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
    echo json_encode(array('id' => $id));
  }

  function remove_file(){
    $program_id = 1;
    $fileid = $this->input->post("id");
    $path_file = '/var/www/upload/ppms';
    $my_folder = $path_file."/".$this->session->userdata("UsLogin");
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
    $path_file = '/var/www/upload/ppms';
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

  function calculate_programfile($pg_id){
    if(isset($pg_id)){
      $program_id = $pg_id;
      $userid = "56160140";
      $path_file = '/var/www/upload/ppms';
      $path_program = $path_file."/".$userid."/".$program_id;
      $path_cloc = '/home/oppmsuser';
      $command = "perl ".$path_cloc."/cloc-1.72.pl --json ".$path_program;
      $result = shell_exec($command);
      $data = json_decode($result);
      echo $result;
      $this->M_ppm_loc->ploc_pg_id = $pg_id;
      foreach($data as $language => $detail) {
        if($language != "header" && $language != "SUM"){
          $this->M_ppm_loc->ploc_language = $language;
          $this->M_ppm_loc->ploc_num_files = $detail->nFiles;
          $this->M_ppm_loc->ploc_blank = $detail->blank;
          $this->M_ppm_loc->ploc_comment = $detail->comment;
          $this->M_ppm_loc->ploc_loc = $detail->code;
          // $this->M_ppm_loc->InsertLOC();
        }
      }
    }
  }

  function calculate_diff_programfile($pg_id1,$pg_id2){
    if(isset($pg_id1) && isset($pg_id2)){
      $program_id1 = $pg_id1;
      $program_id2 = $pg_id2;
      $userid = "56160140";
      $path_file = '/var/www/upload/ppms';
      $path_program1 = $path_file."/".$userid."/".$program_id1;
      $path_program2 = $path_file."/".$userid."/".$program_id2;
      $path_cloc = '/home/oppmsuser';
      $command = "perl ".$path_cloc."/cloc-1.72.pl --json --diff ".$path_program1." ".$path_program2;
      $result = shell_exec($command);
      $data = json_decode($result);
      $data->cmd = $command;
      $data->str = $result;
      echo json_encode($data);
      //$this->pre($data);
      // echo json_encode($data);

      // $this->M_ppm_loc_diff->dloc_pg_id1 = $pg_id1;
      // $this->M_ppm_loc_diff->dloc_pg_id2 = $pg_id2;
      // $this->M_ppm_loc_diff->dloc_language =
      // $this->M_ppm_loc_diff->dloc_same =
      // $this->M_ppm_loc_diff->dloc_modify =
      // $this->M_ppm_loc_diff->dloc_add =
      // $this->M_ppm_loc_diff->dloc_delete =


    }
  }
  private function pre($data){
    echo "<pre>";
    print_r($data);
    echo "</pre>";
  }


}

?>
