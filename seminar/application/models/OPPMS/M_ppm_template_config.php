<?php
	/*
	Description for Model : m_template_config for get value
	Last Update By : Piyabut Normphachit
	Last Update : 
	*/
include_once('Da_ppm_template_config.php');
    class M_ppm_template_config extends Da_ppm_template_config{
	
	
    //###################################################################
        /*
        Funtion Name : GetAllTemplate
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : get all templates
		Referent : 1.Admin
		Variable : 
        */
        public function GetAllTemplates(){
            $sql = 'SELECT * FROM '.$this->oppms_db.'.ppm_templates ORDER BY tmp_seq'; /* Error */
            return $this->oppms->query($sql,array());
        }
    //#######################################################################
	
	//#######################################################################
        /*
        Funtion Name : GetTemplatePspById
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 23/08/2558 15.46
		Role : get all template with tmp_id
		Referent : 1.Admin
		Variable : 
        */
        public function GetTemplatePspById(){
            $sql = 'SELECT * FROM '.$this->ppms_db.'.ppm_templates 
			LEFT JOIN '.$this->oppms_db.'.ppm_template_psp ON tmp_id = tmps_tmp_id
			LEFT JOIN '.$this->oppms_db.'.ppm_psp_type ON tmps_pspt_id = pspt_id
			WHERE tmp_id = ? ORDER BY tmps_seq';
            return $this->oppms->query($sql,array($this->tmp_id));
		}
    //#######################################################################
	
	//#######################################################################
        /*
        Funtion Name : GetAllPspType
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 23/08/2558 19.32
		Role : get all PSP type
		Referent : 1.Admin
		Variable : 
        */
        public function GetAllPspType(){
            $sql = 'SELECT * FROM '.$this->oppms_db.'.ppm_psp_type ORDER BY pspt_seq';
            return $this->oppms->query($sql,array());
        }
    //#######################################################################
    
		//###################################################################
        /*
        Funtion Name : GetMaxSeqTemplate
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 26/08/2558 13.30
		Role : Get max seq of templates
		Referent : 1.Admin
		Variable : 
        */
        public function GetMaxSeqTemplates(){
            $sql = 'SELECT MAX(tmp_seq) AS tmp_seq FROM '.$this->oppms_db.'.ppm_templates';
			$result = $this->oppms->query($sql,array());
			return $result;
        }
    //#######################################################################
	
	//#######################################################################
        /*
        Funtion Name : GetTemplateById
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 28/08/2558 17.36
		Role : get template by id
		Referent : 1.Admin
		Variable : 
        */
        public function GetTemplateById(){
            $sql = 'SELECT * FROM '.$this->oppms_db.'.ppm_templates WHERE tmp_id = ?';
            return $this->oppms->query($sql,array($this->tmp_id));
        }
    //#######################################################################
	
    }
?>