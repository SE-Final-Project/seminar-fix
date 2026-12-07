<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
	
	class C_whan extends Amis_con {
		function __construct(){
			parent::__construct();
		}
		function index(){
			//$this->load->view(v_whan.php);
			$this->output($this->config->item('amp_path').'v_whan');
		}
	}
	
	
	?>