<?php
/*
	Description for Model : da_template_config for insert update delete
	Last Update By : Piyabut Normphachit
	Last Update : 
*/
?>
<?php 
	include_once('Oppms_model.php');
	class Da_ppm_template_config extends OPPMS_Model {
		public $tmp_id;
		public $tmp_seq;
		public $tmp_name;
		
		public $tmps_id;
		public $tmps_seq;
		public $tmps_pspt_id;
		public $tmps_tmp_id;
		//###################################################################
        /*
        Funtion Name : InsertTemplateAndReId
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : Insert new template
		Referent : 1.Admin
		Variable : 
        */
        public function InsertTemplateAndReId(){
            $sql = 'INSERT INTO '.$this->oppms_db.'.ppm_templates (tmp_seq,tmp_name) VALUES (?,?)';
            $this->oppms->query($sql,array($this->tmp_seq,$this->tmp_name));
			return $this->oppms->insert_id();
        }
    //#######################################################################
	
	//###################################################################
        /*
        Funtion Name : InsertTemplatePsp
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 27/08/2558 16.15
		Role : Insert all templatePsp
		Referent : 1.Admin
		Variable : 
        */ 
        public function InsertTemplatePsp(){
            $sql = 'INSERT INTO '.$this->oppms_db.'.ppm_template_psp (tmps_seq,tmps_pspt_id,tmps_tmp_id) VALUES (?,?,?)';
            $this->oppms->query($sql,array($this->tmps_seq,$this->tmps_pspt_id,$this->tmps_tmp_id));
        }
    //#######################################################################
	
	//###################################################################
        /*
        Funtion Name : DeleteTemplateById
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 26/08/2558 15.51
		Role : Delete Template form id 
		Referent : 1.Admin
		Variable : 
        */
        public function DeleteTemplateById(){
            $sql = 'DELETE FROM '.$this->oppms_db.'.ppm_templates WHERE tmp_id = ?';
            $this->oppms->query($sql,array($this->tmp_id));
			$sql = 'DELETE FROM '.$this->oppms_db.'.ppm_template_psp WHERE tmps_tmp_id = ?';
			$this->oppms->query($sql,array($this->tmp_id));
        }
		//#######################################################################
		
		//###################################################################
        /*
        Funtion Name : UpdateTemplateSeq
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 29/08/2558 16.10
		Role : Update template sequence
		Referent : 1.Admin
		Variable : 
        */ 
        public function UpdateTemplateSeq(){
            $sql = 'UPDATE '.$this->oppms_db.'.ppm_templates SET tmp_seq = ? WHERE tmp_id = ?';
            $this->oppms->query($sql,array($this->tmp_seq,$this->tmp_id));
        }
		//#######################################################################
		
		//###################################################################
        /*
        Funtion Name : DeleteTemplatePspById
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 29/08/2558 17.10
		Role : Delete all template psp by template id
		Referent : 1.Admin
		Variable : 
        */ 
        public function DeleteTemplatePspById(){
            $sql = 'DELETE FROM '.$this->oppms_db.'.ppm_template_psp WHERE tmps_tmp_id = ?';
            $this->oppms->query($sql,array($this->tmp_id));
        }
		//#######################################################################
		
		//###################################################################
        /*
        Funtion Name : UpdateTemplateName
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 29/08/2558 17.10
		Role : Update name of template.
		Referent : 1.Admin
		Variable : 
        */ 
        public function UpdateTemplateName(){
            $sql = 'UPDATE '.$this->oppms_db.'.ppm_templates SET tmp_name = ? WHERE tmp_id = ?';
            $this->oppms->query($sql,array($this->tmp_name,$this->tmp_id));
        }
		//#######################################################################

	}
?>