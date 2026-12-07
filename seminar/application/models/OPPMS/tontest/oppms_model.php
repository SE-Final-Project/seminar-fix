<?php 
	/*
		Description for Controller/Model/View : Main_Model
		Last Update By : Pharnuwat Phetampai
		Last Update : 23/08/2015
	*/
	//########################################################
	/*--------------------------------------
		Funtion Name : main_model
		Creater : Mongkol Niyomrattana
		Last Edit By : Pharnuwat Phetampai
		Last Update : 23/08/2558
		Role :  other model  extends Main_model
		Referent : 
		Variable : 	
	---------------------------------------*/
	class OPPMS_Model extends CI_Model{
		function __construct(){
			parent::__construct();
			$this->ums = $this->load->database('ums', TRUE);
			$this->oppms = $this->load->database('oppms',TRUE);
			$this->oppms_db = $this->oppms->database;
		} 
		
	}
	//########################################################
?>