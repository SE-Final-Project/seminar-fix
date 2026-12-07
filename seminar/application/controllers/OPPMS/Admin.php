


<?php
	/*
		Description for Controller/Model/View : View สำหรับ Admin
		Last Update By :  Rakchon Noipathom
		Last Update : 08/11/2558
	*/
?>
<?php
    include_once("Oppms_controller.php");
    class Admin extends OPPMs_Controller{
	//###########################################################################
	/*
		Function Name : __construct
		Creator : Piyapan Nansathid
		Last Edit By :  Anupun Suwankornkij
		Last Update : 03/09/2558
		Role : set model
		References : -
		Variable : -

	*/
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_language');
			$this->load->model('OPPMS/M_ppm_defect_type');
			$this->load->model('OPPMS/Da_ppm_language');
			$this->load->model('OPPMS/Da_ppm_group');
			$this->load->model('OPPMS/M_ppm_template_config');
			$this->load->model('OPPMS/M_ppm_phase');
			$this->load->model('OPPMS/M_ppm_psp_type');
			$this->load->model('OPPMS/M_ppm_psp_phase');
			$this->load->model('OPPMS/M_ppm_feedback');
			$this->load->model('OPPMS/M_ppm_parts_type');
			$this->load->model('OPPMS/M_ppm_parts_size');
			$this->load->model('OPPMS/M_ppm_real_size');
			$this->load->model('OPPMS/M_ppm_real_size');
			$this->load->model('OPPMS/M_ppm_part_lang_type');
			$this->load->model('OPPMS/M_ppm_group');
		}

	//############################################################################

	//###########################################################################
    /*
        Function Name : index
		Creator : Rakchon Noipathom
		Last Edit By : Rakchon Noipathom
		Last Update : 24/09/2558
		Role : view all manage of admin
		References : -
		Variable : -

    */
		function index(){

			$this->output('OPPMS/admin/v_index');
		}

	//###########################################################################

    //###########################################################################
    /*
        Function Name : SettingLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Nutchapon
		Last Update : 15/08/2560
		Role : show Language
		References : -
		Variable : -

    */
		function ConfigLanguage(){
			$data['language'] = $this->M_ppm_language->GetLanguageByOrderName();
			$this->output('OPPMS/admin/v_language_g',$data);
		}

    //############################################################################

    // ###########################################################################
    /*
        Function Name :AddLanguage
		Creator : Piyapan Nansathid
		Last Edit By :
		Last Update : 22/08/2558
		Role : add language
		References : -
		Variable : $language = data from view file name v_config_language.php by post tag from

    */
		function AddLanguage(){
			$language = $this->input->post('d_language');
			$this->Da_ppm_language->lang_name = $language;
			$this->Da_ppm_language->InsertsLang();
			$lasdata = $this->M_ppm_language->GetLanguageByLastUpdate();

			foreach ($lasdata->result() as  $value) {
				$id = $value->lang_id;
				$name = $value->lang_name;
			}

			$jsondata = array(
				"Namelanguage"  => $name,
				"Idlanguage" => $id
			);
			echo json_encode($jsondata);

		}



    //############################################################################

    //############################################################################
    /*
        Function Name :DeleteLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Piyapan Nansathid
		Last Update : 03/09/2558
		Role : Delete data type language
		References : -
		Variable : $id =  data check fill for delete all data

    */
		function DeleteLanguage(){
			$this->Da_ppm_language->lang_id = $this->input->post("id_language");
			$this->Da_ppm_language->Deletelang();
		}
    //############################################################################

     //###########################################################################
    /*
        Function Name :EditeLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Piyapan Nansathid
		Last Update : 03/09/2558
		Role : Edite data type language by id
		References : -
		Variable : $id =  data check fill for delete all data
    */
		function EditeLanguage($id){
			$language = $this->input->post('e_language');
			$this->Da_ppm_language->lang_id = $id;
			$this->Da_ppm_language->lang_name = $language;
			$this->Da_ppm_language->UpdateLang();
		}

	//############################################################################

	//########################################################
	/*--------------------------------------
		Function Name : ConfigDefectType
		Creator : Pharnuwat Phetampai
		Last Edit By : Pharnuwat Phetampai
		Last Update : 06/09/2558
		Role : show type of all defect
		References : Insert, Update, Delete type of defect
		Variable : -
	---------------------------------------*/
		public function ConfigDefectType()
		{
			$data['obj'] = $this->M_ppm_defect_type->GetAllDefectType();
			$this->output('OPPMS/admin/v_admin_defect_type',$data);
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : InsertDefectType
		Last Edit By : Manatsawin Sangon
		Last Update : 18/09/2560
		Role : add type of defect
		References : ConfigDefectType
		Variable : $seq = count num of defect type
	---------------------------------------*/
		public function InsertDefectType()
		{

			$this->M_ppm_defect_type->dft_number = $this->input->post("dft_number");
			$this->M_ppm_defect_type->dft_name = $this->input->post("dft_name");
			$this->M_ppm_defect_type->dft_desc = $this->input->post("dft_desc");
			$this->M_ppm_defect_type->dft_seq = $this->input->post("dft_seq");

			$id = $this->M_ppm_defect_type->InsertDefectType();
			$last = $this->M_ppm_defect_type->GetDefectType();

			foreach ($last->result() as  $value) {
				$id = $value->dft_id;
				$name = $value->dft_name;
				$number = $value->dft_number;
				$desc = $value->dft_desc;
			}

			$dft = array(
				"Defectid" => $id,
				"Defectname" => $name,
				"Defectnumber" => $number,
				"Defectdesc" => $desc
			);
		echo json_encode($dft);
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : DeleteDefectType
		Last Edit By : Manatsawin Sangon
		Last Update : 18/09/2560
		Role : Delete defect type
		References : ConfigDefectType
		Variable : -
	---------------------------------------*/
		public function DeleteDefectType(){

			$this->M_ppm_defect_type->dft_id = $this->input->post("dft_id");
			$this->M_ppm_defect_type->DeleteDefectType();

		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : EditDefectType
		Last Edit By : Manatsawin Sangon
		Last Update : 18/09/2560
		Role : edit type of defect
		References : ConfigDefectType
		Variable : $dft_number = show defect type
				   $dft_name = show name of defect type
				   $dft_desc = show detail of defect
				   $dft_id = show defect id
	---------------------------------------*/
		public function EditDefectType($dft_id){
			$dft_number = $this->input->post('dft_number');
			$dft_id = $this->input->post('dft_id');
			$dft_name = $this->input->post('dft_name');
			$dft_desc = $this->input->post('dft_desc');

			$this->M_ppm_defect_type->dft_id = $dft_id;
			$this->M_ppm_defect_type->dft_number = $dft_number;
			$this->M_ppm_defect_type->dft_name = $dft_name;
			$this->M_ppm_defect_type->dft_desc = $dft_desc;
			$this->M_ppm_defect_type->UpdateDefectType();
			redirect('OPPMS/admin/ConfigDefectType');
		}
	//########################################################

//---------------------------------------------------------------------------------------------------------------------------------

	//########################################################
	/*--------------------------------------
		Function Name : ConfigTemplate
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 22/08/2558
		Role : Show template or create new template
		References : -
		Variable : -
	---------------------------------------*/
		public function ConfigTemplate(){
			$data['Templates'] = $this->M_ppm_template_config->GetAllTemplates()->result(); /* Error */
			$this->output('OPPMS/admin/v_show_template_config',$data);
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : LoadTemplate
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 27/08/2558
		Role : load template data for manage by id template by ajax
		References : -
		Variable : -
	---------------------------------------*/
		public function LoadTemplate(){
			$this->M_ppm_template_config->tmp_id = $this->input->post('tmp_id');
			$data['psp_type'] = $this->M_ppm_template_config->GetAllPspType()->result();
			$data['all_in_template'] = $this->M_ppm_template_config->GetTemplatePspById()->result();
			if(!isset($data['all_in_template'])){
			}
			$this->output("OPPMS/admin/v_show_template_config",$data);
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : InsertTemplate
		Creator : Piyabut Normphachit
		Last Edit By : Rakchon	Noipathom
		Last Update : 28/08/2558 15.42
		Role : โชว์หน้าการสร้าง template
		References : -
		Variable : -
	---------------------------------------*/
		public function InsertTemplate(){
				$maxSeq_result = $this->M_ppm_template_config->GetMaxSeqTemplates();
				if($maxSeq_result->num_rows()>0){
					$this->M_ppm_template_config->tmp_seq = $maxSeq_result->row()->tmp_seq;
					$this->M_ppm_template_config->tmp_seq += 1;
					$this->M_ppm_template_config->tmp_name = $this->input->post("name_template");
					}

				else {
					$this->M_ppm_template_config->tmp_seq = 1;
					$this->M_ppm_template_config->tmp_name = $this->input->post("name_template");
				}
				$this->M_ppm_template_config->tmp_id = $this->M_ppm_template_config->InsertTemplateAndReId();
			$data = $this->M_ppm_template_config->GetTemplateById();

			echo $data->row()->tmp_name.",".$data->row()->tmp_id;
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : RecordTemplate
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 29/08/2558 16.16
		Role : บันทึกการสลับ template
		References : -
		Variable : -
	---------------------------------------*/
		public function RecordTemplateSeq(){
			$template_id = $this->input->post('all_id_template');
			if(isset($template_id)){
				$seq = 0;
				foreach($template_id as $loop){
					$this->M_ppm_template_config->tmp_id = $loop;
					$this->M_ppm_template_config->tmp_seq = ++$seq;
					$this->M_ppm_template_config->UpdateTemplateSeq();
				}
			}
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : RecordTemplatePspSeq
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 29/08/2558 16.50
		Role : บันทึกการสลับ template Psp
		References : -
		Variable : -
	---------------------------------------*/
		public function RecordTemplatePspSeq(){
			$this->M_ppm_template_config->tmp_id = $this->input->post('id_template');
			// input template id
			$this->M_ppm_template_config->tmp_name = $this->input->post('name_template');
			$template_psp_id = $this->input->post('id_psp_all');
			// input array template psp id
			$this->M_ppm_template_config->UpdateTemplateName();

			if(isset($template_psp_id)){
				$this->M_ppm_template_config->tmps_tmp_id = $this->input->post('id_template');
				$this->M_ppm_template_config->UpdateTemplateName();
				$this->M_ppm_template_config->DeleteTemplatePspById();
				$seq = 0;
			print_r($template_psp_id);
				foreach($template_psp_id as $loop){
					$this->M_ppm_template_config->tmps_seq = ++$seq;
					$this->M_ppm_template_config->tmps_pspt_id = $loop;
					$this->M_ppm_template_config->InsertTemplatePsp();
				}
			}

		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Function Name : DeleteTemplate
		Creator : Rakchon Noipathom
		Last Edit By : Rakchon Noipathom
		Last Update : 26/08/2558 16.00
		Role : ลบ template
		References : -
		Variable : -
	---------------------------------------*/
		public function DeleteTemplate(){
			$this->M_ppm_template_config->tmp_id = $this->input->post('id_template');
			$this->M_ppm_template_config->DeleteTemplateById();
		}
	//########################################################

	//###########################################################################
	/*
		Function Name : ConfigPhase
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 09/09/2558
		Role : แสดงเฟสการทำงานสหรับ Admin
		References : InsertPhase, EditPhase, DeletePhase
		Variable : -
	*/
		function ConfigPhase(){
			$data['phase'] = $this->M_ppm_phase->GetAllPhase();
			$this->output('OPPMS/admin/v_admin_phase', $data);

		}
	//############################################################################

	//###########################################################################
	/*
		Function Name : InsertPhase
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 09/09/2558
		Role : เพิ่มเฟสการทำงานสหรับ Admin
		References : ConfigPhase
		Variable : -
	*/
		function InsertPhase(){
			$this->M_ppm_phase->phs_name = $this->input->post("phase_name");
			$this->M_ppm_phase->phs_seq = $this->input->post("phase_seq");
			$this->M_ppm_phase->phs_id = $this->M_ppm_phase->InsertPhase();
			$json = array(
				"phase_id" => $this->M_ppm_phase->phs_id
			);
			echo json_encode($json);

		}
	//############################################################################

	//###########################################################################
	/*
		Function Name : EditPhase
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 09/09/2558
		Role : แก้ไขเฟสการทำงานสหรับ Admin
		References : ConfigPhase
		Variable : -
	*/
		function EditPhase(){
			$phs_name = $this->input->post('phs_name');
			$phs_id = $this->input->post('phs_id');


			$this->M_ppm_phase->phs_id = $phs_id;
			$this->M_ppm_phase->phs_name = $phs_name;
			$this->M_ppm_phase->UpdatePhase();
		}
	//############################################################################

	//###########################################################################
	/*
		Function Name : DeletePhase
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 09/09/2558
		Role : Delete phase for admin
		References : ConfigPhase
		Variable : -
	*/
		function DeletePhase(){
			echo $this->M_ppm_phase->phs_id = $this->input->post("phase_id");
			$this->M_ppm_phase->DeletePhase();
		}
	//############################################################################


	//###########################################################################
	/*
		Function Name : ConfigPspType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 13/09/2558
		Role : Show all php page in this system
		References : -
		Variable : -
	*/
		function ConfigPspType(){
			$data['psp'] = $this->M_ppm_psp_type->GetAllPsp()->result();
			$this->output('OPPMS/admin/v_admin_psp_type',$data);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : InsertPspType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 13/09/2558
		Role : Create php
		References : -
		Variable : -
	*/
		function InsertPspType(){
			$this->M_ppm_psp_type->pspt_name = $this->input->post("psp_name");
			$this->M_ppm_psp_type->pspt_seq = $this->input->post("count");
			$this->M_ppm_psp_type->pspt_id = $this->M_ppm_psp_type->InsertPsp();

			$json = array(
				"psp_names" => $this->M_ppm_psp_type->pspt_name,
				"psp_id" => $this->M_ppm_psp_type->pspt_id
			);
			echo json_encode($json);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : LoadEditPspType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 13/09/2558
		Role : Get data for edit
		References : -
		Variable : -
	*/
		function LoadEditPspType(){
			$this->M_ppm_psp_type->pspt_id = $this->input->post("idpsp");
			$this->M_ppm_psp_phase->pphs_pspt_id = $this->input->post("idpsp");
 			$data['namepsp'] = $this->M_ppm_psp_type->GetPspById()->row();
			$data['phase'] = $this->M_ppm_phase->GetAllPhase();
			$data['dataphase'] = $this->M_ppm_psp_phase->GetPspPhase()->result();
			$this->load->view('OPPMS/admin/v_admin_edit_psp_type',$data);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : EditPspType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 20/09/2558
		Role : แก้ไข php type
		References : -
		Variable : -
	*/
		function EditPspType(){
			// m_ppm_psp_type//
			$this->M_ppm_psp_type->pspt_name = $this->input->post("namepsp");
			$this->M_ppm_psp_type->pspt_id = $this->input->post("id_php_type");

			$phase = $this->input->post("id_phase_all");
			$seq = 0;
			$this->M_ppm_psp_type->UpdatePsp();
			$this->M_ppm_psp_phase->pphs_pspt_id = $this->input->post("id_php_type");
			$this->M_ppm_psp_phase->DeletePspPhase();
			foreach($phase as $loop){
				$this->M_ppm_psp_phase->pphs_seq = ++$seq;
				$this->M_ppm_psp_phase->pphs_phs_id = $loop;
				$this->M_ppm_psp_phase->InsertPspPhase();
			}

		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : DeletePspType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 13/09/2558
		Role : ลบ php
		References : -
		Variable : -
	*/
		function DeletePspType(){
			$this->M_ppm_psp_type->pspt_id = $this->input->post("idpsp");
			$this->M_ppm_psp_type->DeletePsp();
			$this->M_ppm_psp_phase->pphs_pspt_id = $this->input->post("");
			$this->M_ppm_psp_phase->DeletePspPhase();
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : ConfigUserFeedback
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 26/09/2558
		Role : หน้าเสนอปัญหาของระบบ ของ user
		References : -
		Variable : -
	*/
		function ConfigUserFeedback(){
			$this->output('OPPMS/admin/v_admin_send_feedback');
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : InsertUserFeedback
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 26/09/2558
		Role : เพิ่มปัญหาของระบบ
		References : -
		Variable : -
	*/
		function InsertUserFeedback(){
			$this->M_ppm_feedback->fb_name = $this->input->post("name");
			$this->M_ppm_feedback->fb_desc = $this->input->post("desc");
			$this->M_ppm_feedback->fb_date = date("Y-m-d");
			$this->M_ppm_feedback->fb_fbs_id = 1;
			$this->M_ppm_feedback->InsertUserFeedback();
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : ConfigAdminFeedback
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 26/09/2558
		Role : แสดง Feedback
		References : InsertFeedback, EditFeedback
		Variable : -
	*/
		function ConfigAdminFeedback(){
			$data['feedback'] = $this->M_ppm_feedback->GetAllFeedback();
			$this->output('OPPMS/admin/v_admin_feedback', $data);

		}
	//############################################################################

	//###########################################################################
	/*
		Function Name : EditAdminFeedback
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 26/09/2558
		Role : แสดง Feedback
		References : InsertFeedback, EditFeedback
		Variable : -
	*/
		function EditAdminFeedback(){
			$this->M_ppm_feedback->fb_solution = $this->input->post("solution");
			$this->M_ppm_feedback->fb_id = $this->input->post("id_feedback");
			if(strlen($this->M_ppm_feedback->fb_solution) == 0){
				$this->M_ppm_feedback->fb_fbs_id = 1;
			}
			if(strlen($this->M_ppm_feedback->fb_solution) > 0){
				$this->M_ppm_feedback->fb_fbs_id = 2;
			}

			$this->M_ppm_feedback->UpdateAdminFeedback();
			echo $this->M_ppm_feedback->fb_fbs_id;
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : LoadSolutionFeedback
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 28/10/2558
		Role : โหลดข้อมูลที่แก้ไขปัญหา Feedback
		References : -
		Variable : -
	*/
		function LoadSolutionFeedback(){
			$this->M_ppm_feedback->fb_id = $this->input->post("id_feedback");
			$data = $this->M_ppm_feedback->GetFeedback()->row();
			$json = array(
				"solution" => $data->fb_solution
			);
			echo json_encode($json);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : IndexPartType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558
		Role : แสดงหน้าเลือก PartType RealSize และ PartType
		References : -
		Variable : -
	*/
		function IndexPartType(){
			$this->output('OPPMS/admin/v_admin_index_parts');
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : ConfigPartType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 06/11/2558
		Role : โชว์หน้า ประเภท ทั้งหมดที่มีในระบบ
		References : -
		Variable : -
	*/
		function ConfigPartType(){
			//$data['check_type'] = $current;
			$data['language'] = $this->M_ppm_language->GetLanguageByOrderName()->result();
			$partslang = $this->M_ppm_part_lang_type->GetLanguageByPartType();
			$data['type'] = $this->M_ppm_part_lang_type->get_lang_IDtype()->result();

			foreach ($partslang->result() as  $value) {
				$id[] = $value->plt_ptt_id;
				$name[]= $value->lang_name;
			}

			$data['jsondata'] = array(
				"languagename"  => $name,
				"partstypeid" => $id
			);


			$this->output('OPPMS/admin/v_admin_parts_type',$data);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : InsertPartType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 06/11/2558
		Role : สร้างประเภท
		References : -
		Variable : -
	*/
		function InsertPartType(){
			$this->M_ppm_parts_type->ptt_name = $this->input->post('name_parttype');
			$jsonparttype = array(
				"id_partstype" => $this->M_ppm_parts_type->InsertPartType()
			);
			echo json_encode($jsonparttype);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : UpdatePartType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 07/11/2558
		Role : Load data PartType By id
		References : -
		Variable : -
	*/
		function UpdatePartType(){
			$this->M_ppm_parts_type->ptt_id = $this->input->post("id_parttype");
			$this->M_ppm_parts_type->ptt_name = $this->input->post("name_parttype");
			$this->M_ppm_parts_type->UpdatePartType();
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : DeletePartType
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 06/11/2558
		Role : ลบประเภท
		References : -
		Variable : -
	*/
		function DeletePartType(){
			$this->M_ppm_parts_type->ptt_id = $this->input->post("id_part");
			//$this->M_ppm_part_lang_type->ptt_id = $this->input->post("id_part");
			$this->M_ppm_parts_size->pts_ptt_id = $this->input->post("id_part");
			$this->M_ppm_parts_type->DeletePartType();
			//$this->M_ppm_part_lang_type->DeletePartLang();
			$this->M_ppm_parts_size->DeletePartSizeByPartsTypeId();
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : IndexPartSize
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558
		Role : เลือกภาษา ที่ทำการ config ในส่วนค่าขนาดใน calulate และ อื่นๆ
		References : -
		Variable : -
	*/
		function IndexPartSize(){
			$data['language'] = $this->M_ppm_language->GetLanguageByOrderName()->result();
			$this->output("OPPMS/admin/v_admin_index_parts_size",$data);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : ConfigPartSize
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558
		Role : ทำการ config ในส่วนค่าขนาดใน calulate และ อื่นๆ  ในภาษาที่ถูกเลือก
		References : -
		Variable : Id ภาษาที่ได้เลือก
	*/
		function ConfigPartSize($id_language){
			$this->M_ppm_language->lang_id = $id_language;
			$this->M_ppm_parts_size->pts_lang_id = $id_language;
			$this->M_ppm_part_lang_type->plt_lang_id = $id_language;
			$data['language'] = $this->M_ppm_language->GetLanguageById()->row();
			$data['PartsSize'] = $this->M_ppm_parts_size->GetPartsSizeByLangId()->result();
			//$data['PartsType'] = $this->m_ppm_parts_type->GetAllPartType()->result();
			$data['PartsType'] = $this->M_ppm_part_lang_type->GetPartLangByIdLanguage()->result();
			$data['RealSize'] = $this->M_ppm_real_size->GetAllRealSize()->result();
			/* echo "<pre>";
			print_r($data['language']);
			echo "</pre>";
			die; */
			$this->output("OPPMS/admin/v_admin_parts_size",$data);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : UpdatePartSize
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558
		Role : ทำการลบข้อมูลเก่าแล้ว เพิ่มข้อมูล ในส่วนค่าขนาดใน calulate และ อื่นๆ  ในภาษาที่ถูกเลือก
		References : -
		Variable : -
	*/
		function UpdatePartSize(){
			$this->M_ppm_parts_size->pts_lang_id = $this->input->post("lang_id");
			$this->M_ppm_parts_size->DeletePartSize();

			foreach($this->input->post("obj_data") as $index){
				$this->M_ppm_parts_size->pts_ptt_id = $index['ptt_id'];
				$this->M_ppm_parts_size->pts_rs_id = $index['rs_id'];
				$this->M_ppm_parts_size->pts_size = $index['pts_size'];
				$this->M_ppm_parts_size->InsertPartSize();
			}

		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : ConfigRealSize
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 10/11/2558
		Role : แสดงขนาดของโปรแกรม
		References : InsertRealSize, UpdateRealSize, DeleteRealSize
		Variable : -
	*/
		function ConfigRealSize(){
			$data['obj'] = $this->M_ppm_real_size->GetAllRealSize()->result_array();
			$this->output('OPPMS/admin/v_admin_real_size', $data);
		}
	//###########################################################################

	function testSW(){
		$this->output('OPPMS/stopwatch/v_stopwatch');
	}

	//###########################################################################
	/*
		Function Name : InsertRealSize
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 10/11/2558
		Role : เพิ่มขนาดของโปรแกรม
		References : ConfigRealSize
		Variable : -
	*/
		function InsertRealSize(){
			$this->M_ppm_real_size->rs_name = $this->input->post('rs_name');
			$this->M_ppm_real_size->rs_id = $this->M_ppm_real_size->InsertRealSize();
			$json = array(
			"real_size_id" => $this->M_ppm_real_size->rs_id,
			"rs_name" => $this->input->post('rs_name')
			);
			echo json_encode($json);
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : UpdateRealSize
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 10/11/2558
		Role : แก้ไขขนาดของโปรแกรม
		References : ConfigRealSize
		Variable : -
	*/
		function EditRealSize(){
			$rs_name = $this->input->post('real_name');
			$rs_id = $this->input->post('real_size_id');
			$this->M_ppm_real_size->rs_id = $rs_id;
			$this->M_ppm_real_size->rs_name = $rs_name;
			$this->M_ppm_real_size->UpdateRealSize();
		}
	//###########################################################################

	//###########################################################################
	/*
		Function Name : DeleteRealSize
		Creator : Padon Mungsanti
		Last Edit By :  Padon Mungsanti
		Last Update : 10/11/2558
		Role : ลบขนาดของโปรแกรม
		References : ConfigRealSize
		Variable : -
	*/
		function DeleteRealSize(){
			$this->M_ppm_real_size->rs_id = $this->input->post("real_size_id");
			$this->M_ppm_parts_size->pts_rs_id = $this->input->post("real_size_id");
			$this->M_ppm_real_size->DeleteRealSize();
			$this->M_ppm_parts_size->DeletePartSizeByRealSizeId();
		}
	//###########################################################################

	    //###########################################################################
    /*
        Function Name : SettingLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Piyapan Nansathid
		Last Update : 22/08/2558
		Role : show Language
		References : -
		Variable : -

    */
		function ConfigGroup(){
			$data['Group'] = $this->M_ppm_group->GetGroupByOrderName();
			$this->output('OPPMS/admin/v_group',$data);
		}

    //############################################################################

	  // ###########################################################################
    /*
        Function Name :AddGroup
		Creator : Piyapan Nansathid
		Last Edit By :
		Last Update : 22/08/2558
		Role : add language
		References : -
		Variable : $language = data from view file name v_config_language.php by post tag from

    */
		function AddGroup(){
			$grp_name = $this->input->post('d_language');
			$this->Da_ppm_group->grp_name = $grp_name;
			$this->Da_ppm_group->InsertGroup();
			$lasdata = $this->M_ppm_group->GetGroupByLastUpdate();

			foreach ($lasdata->result() as  $value) {
				$id = $value->grp_id;
				$name = $value->grp_name;
			}

			$jsondata = array(
				"Namelanguage"  => $name,
				"Idlanguage" => $id
			);
			echo json_encode($jsondata);
		}

	    //############################################################################
    /*
        Function Name :DeleteLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Piyapan Nansathid
		Last Update : 03/09/2558
		Role : Delete data type language
		References : -
		Variable : $id =  data check fill for delete all data

    */
		function DeleteGroup(){
			$this->Da_ppm_group->grp_id = $this->input->post("id_language");
			$this->Da_ppm_group->DeleteGroup();
			redirect('OPPMS/admin/ConfigLanguage');
		}

		 //###########################################################################
    /*
        Function Name :EditeLanguage
		Creator : Piyapan Nansathid
		Last Edit By : Piyapan Nansathid
		Last Update : 03/09/2558
		Role : Edite data type language by id
		References : -
		Variable : $id =  data check fill for delete all data
    */
		function EditGroup($id){

			$language  = $this->input->post('e_lang');
			$id = $this->input->post('grp_id');

			$this->Da_ppm_group->grp_id = $id;
			$this->Da_ppm_group->grp_name = $language;
			$this->Da_ppm_group->UpdateGroup();


		}
	//############################################################################
}
?>
