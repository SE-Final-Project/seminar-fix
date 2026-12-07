<?php
include_once('Oppms_controller.php');
class Service_android extends OPPMs_Controller{

	function __construct() {
		parent::__construct();
    $this->load->model("OPPMS/M_ppm_service_android");
	}

  function graph_cycle(){
    //detail
    $pg_id = 3619;
    $this->M_ppm_service_android->pg_id = $pg_id;
    $data["details"] = $this->M_ppm_service_android->getDetail()->row();
    $data["details"]->success = true;
    $data["details"]->languages = array();
    foreach ($this->M_ppm_service_android->getLanguage()->result() as $key => $value) {
      $data["details"]->languages[] = $value->lang_name;
    }
    $data["graphData"] = $this->M_ppm_service_android->getData()->result();
    echo json_encode($data,JSON_NUMERIC_CHECK);
  }

	function send_quick(){
		$this->oppms = $this->load->database('oppms',TRUE);
		$this->oppms->query("INSERT INTO quick(id,name) VALUES(?,?)",array($this->input->post("id"),$this->input->post("name")));
		$data["result"] = "success";
		echo json_encode($data);
	}

}
