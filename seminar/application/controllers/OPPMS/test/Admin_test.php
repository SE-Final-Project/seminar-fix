<?php
	include_once("Oppms_controller.php");
    class Admin_test extends OPPMs_Controller{
	//###########################################################################
	/*
		Funtion Name :SettingLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 22/08/2558 
		Role : show Language
		Referent : -
		Variable : -
					
	*/
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_defect_type');
			$this->load->model('OPPMS/Da_ppm_language');
		}
		   
	//############################################################################		
    //###########################################################################
    /*
        Funtion Name :SettingLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 22/08/2558 
		Role : show Language
		Referent : -
		Variable : -
					
    */
        
           
    //############################################################################
    // ###########################################################################
     /*
        Funtion Name :AddLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 22/08/2558 
		Role : add language
		Referent : -
		Variable : $language =  data frome view file name v_config_language.php by post tag from 
					
    */
       
            
       
    //############################################################################
    //############################################################################
        /*
        Funtion Name :DeleteLanguageLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 22/08/2558 
		Role : Delete data type language
		Referent : -
		Variable : $id =  data check fill for delete all data
					
    */

    //############################################################################
    /*
        Funtion Name :DeleteLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 23/08/2558 
		Role : Edite data type language by id
		Referent : -
		Variable : $id =  data check fill for delete all data
    */
	
    
	//############################################################################
    /*
        Funtion Name : ShowTemplateConfig
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.55
		Role : Show and manage all template.
		Referent : -
		Variable : 
					
    */
       
        
    //############################################################################
    

		
		//########################################################
		/*--------------------------------------
			Funtion Name : ShowDefect
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 22/08/2558 13:48
			Role : -
			Referent : -
			Variable : -
		---------------------------------------*/ 
		public function ConfigDefectType()
		{
			$this->load->model('OPPMS/M_ppm_defect_type', 'obj');
			$data['obj'] = $this->obj->GetAllDefectType();
			$this->output('OPPMS/admin/v_admin_defect_type_management',$data);
		}
		//########################################################	
		
		//########################################################
		/*--------------------------------------
			Funtion Name : InsertDefectType
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 22/08/2558 13:48
			Role : add defect type
			Referent : -
			Variable : -
		---------------------------------------*/ 
		public function InsertDefectType()
		{
			$this->M_ppm_defect_type->dft_number = $this->input->post("dft_number");
			$this->M_ppm_defect_type->dft_name = $this->input->post("dft_name");
			$this->M_ppm_defect_type->dft_desc = $this->input->post("dft_desc");
			$this->M_ppm_defect_type->dft_seq = '';
			$this->M_ppm_defect_type->InsertDefectType();
			redirect('OPPMS/test/admin_test/ConfigDefectType');
		}
		//########################################################		

		//########################################################
		/*--------------------------------------
			Funtion Name : DelDefectType
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 22/08/2558 13:48
			Role : -
			Referent : -
			Variable : -
		---------------------------------------*/ 
		public function DeleteDefectType($dft_id){
			$this->load->model('OPPMS/M_ppm_defect_type', 'obj');
            $this->obj->dft_id = $dft_id;
            $this->obj->DeleteDefectType();
            redirect('OPPMS/test/admin_test/ConfigDefectType');
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Funtion Name : EditDefectType
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 22/08/2558 
			Role : -
			Referent : -
			Variable : -
		---------------------------------------*/ 
		public function EditDefectType()
		{
			$dft_number = $this->input->post('dft_number');
			$dft_id   = $this->input->post('dft_id');
			$dft_name = $this->input->post('dft_name');
			$dft_desc = $this->input->post('dft_desc');
			
			$this->load->model('OPPMS/M_ppm_defect_type', 'editdefect');
			$this->editdefect->dft_id = $dft_id;
			$this->editdefect->dft_number = $dft_number;		
			$this->editdefect->dft_name = $dft_name;
			$this->editdefect->dft_desc = $dft_desc;
			
			$this->editdefect->UpdateDefectType();
			header('location:http://10.16.64.86/TSP56/index.php/OPPMS/test/admin_test/ConfigDefectType');
		}
		//########################################################	
		
	}
	
?>