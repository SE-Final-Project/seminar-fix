<?php
	/*
		Description for Controller : Controller for operator manage estimate
		Last Update By : Anupun Suwankornkij
		Last Update : 09/11/2558
	*/
?>
<?php
	require('Oppms_controller.php');
	class Estimate extends OPPMs_Controller {

		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_estimate');
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_parts_type');
			$this->load->model('OPPMS/M_ppm_parts_size');
			$this->load->model('OPPMS/M_ppm_real_size');
			$this->load->model('OPPMS/M_ppm_reused_parts');
			$this->load->model('OPPMS/M_ppm_parts_additions');
			$this->load->model('OPPMS/M_ppm_project_language');
		}
		//########################################################
		/*--------------------------------------
			Function Name : Index
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 07/11/2558
			Role : show estimate for index
			References : -
			Variable : -
		---------------------------------------*/
		function index($id_program=0,$id_pspt=0){
			if (!isset($id_program) || !isset($id_pspt)){
				  redirect("OPPMS/project");
			}else{
				$this->M_ppm_program->pg_id = $id_program;
				$status = $this->M_ppm_program->CheckStatusProgram()->result();
				if($status[0]->pg_pgs_id==1){
					$this->CheckProgramUser($id_program);
					$part['name_type'] = $this->M_ppm_parts_type->GetAllPartType()->result(); // parttype
					$part['rel_size'] = $this->M_ppm_real_size->GetAllRealSize()->result(); // realsize
					$part['part_size'] = $this->M_ppm_parts_size->GetAllPartsSize()->result(); // partsize
					//echo json_encode($part['part_size']);
					//This is Source LOC Before for Program
					$this->M_ppm_program->pg_id = $id_program;
					$id_project = $this->M_ppm_program->GetProjectByProgramId()->result();
					$this->M_ppm_program->pg_pj_id = $id_project[0]->pg_pj_id;
					$this->M_ppm_project_language->pl_pj_id = $id_project[0]->pg_pj_id;
					
					/*
					$jsondata = array(
						"Namelanguage"  => $name,
						"Idlanguage" => $id
					);
					*/

					
					
					$part['pg_language'] = $this->M_ppm_project_language->GetAllLanguage()->result(); // language
					//echo json_encode($part['pg_language']);
					$part['before_pg'] = $this->M_ppm_program->GetBeforeProgramByProgramId()->result();
					if($part['before_pg']!= NULL){
						$this->M_ppm_program->pg_id = $part['before_pg'][0]->pg_id;
						$part['detail_before'] = $this->M_ppm_program->GetDetailProgramByProgramId()->result();
						$this->M_ppm_estimate->psp_pg_id =  $part['before_pg'][0]->pg_id;
						$part['before_pg'] = $this->M_ppm_estimate->GetEstimateByProgram()->result();
						$size['loc_before'] = $part['before_pg'];
						/* $this->M_ppm_program->pg_id = array(0);
						$this->M_ppm_estimate->psp_pg_id = array(0);
						$size['loc_before'] = $part['before_pg'];
						print_r($size['loc_before']);
						die; */
					}else{
						//$ebits = ini_get('error_reporting');
						//error_reporting($ebits ^ E_NOTICE);
						$this->M_ppm_program->pg_id = array(0);
						$this->M_ppm_estimate->psp_pg_id = array(0);
						$size['loc_before'] = $part['before_pg'];
					}					
					//End This is Source LOC Before for Program
					$data['id_program'] = $id_program;
					$data['id_pspt'] = $id_pspt;
					$data['v_size'] = $this->load->view("OPPMS/estimate/v_size_estimate",$size,true);
					$data['v_part'] = $this->load->view("OPPMS/estimate/v_part_addition",$part,true);
					$this->output("OPPMS/estimate/v_estimate",$data);

				}else if($status[0]->pg_pgs_id==2){
					redirect("OPPMS/stopwatch/tools/".$id_program);
				}else if($status[0]->pg_pgs_id==3){
					redirect("OPPMS/project");
				}

			}
		}
		//########################################################
		/*--------------------------------------
			Function Name : InsertEstimate
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 21/10/2558
			Role : Insert estmate each psp
			References : -
			Variable : -
		---------------------------------------*/
		function InsertEstimate($id_program,$id_pspt){
			$hour=strval($this->input->post("time_hr"));
			$min = strval($this->input->post("time_min"));
			$time = $hour . ":" .$min.":0";
			$this->M_ppm_estimate->psp_pg_id = $id_program;
			$this->M_ppm_estimate->psp_time_e = $time;
			$psp_id = $this->M_ppm_estimate->InsertEstimate();
			if ($id_pspt == 2){
				$check = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				// $this->M_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("show_total");
				$this->M_ppm_estimate->UpdateEstimate();
			}else if ($id_pspt == 3){
				$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("show_total");
				// $this->m_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->UpdateEstimate();
				$index=0;
				$name_est_add = $this->input->post("name_est_add");
				$lang_est_add = $this->input->post("lang_est_add");
				$type_est_add = $this->input->post("type_est_add");
				$rel_est_add = $this->input->post("rel_est_add");
				$item_est_add = $this->input->post("item_est_add");
				$size_est_add = $this->input->post("size_est_add");
				$nr_est_add = $this->input->post("NR_est_add");
				foreach ($name_est_add as $row){
					$this->M_ppm_parts_additions->pa_name = $row;
					$this->M_ppm_parts_additions->pa_size_e = $size_est_add[$index];
					$this->M_ppm_parts_additions->pa_item_e = $item_est_add[$index];
					$this->M_ppm_parts_additions->pa_nrs = $nr_est_add[$index];
					$this->M_ppm_parts_additions->pts_lang_id = $lang_est_add[$index];
					$this->M_ppm_parts_additions->pts_ptt_id = $type_est_add[$index];
					$this->M_ppm_parts_additions->pts_rs_id = $rel_est_add[$index];
					$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
					$this->M_ppm_parts_additions->InsertEstimateAdd();
					$index++;
				}

				$index=0;
				$name_est_rs = $this->input->post("name_est_rs");
				$size_est_rs = $this->input->post("size_est_rs");
				if(isset($name_est_rs)){
					foreach($name_est_rs as $row ){
						$this->M_ppm_reused_parts->rp_name = $row;
						$this->M_ppm_reused_parts->rp_size_e = $size_est_rs[$index];
						$this->M_ppm_reused_parts->rp_psp_id = $psp_id;
						$this->M_ppm_reused_parts->InsertEstimateReused();
						$index++;
					}
				}
			}else if ($id_pspt == 4){
				$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->UpdateEstimate();
				$index=0;
				$name_est_add = $this->input->post("name_est_add");
				$lang_est_add = $this->input->post("lang_est_add");
				$type_est_add = $this->input->post("type_est_add");
				$rel_est_add = $this->input->post("rel_est_add");
				$item_est_add = $this->input->post("item_est_add");
				$size_est_add = $this->input->post("size_est_add");
				$nr_est_add = $this->input->post("NR_est_add");
				foreach ($name_est_add as $row){
					$this->M_ppm_parts_additions->pa_name = $row;
					$this->M_ppm_parts_additions->pa_size_e = $size_est_add[$index];
					$this->M_ppm_parts_additions->pa_item_e = $item_est_add[$index];
					$this->M_ppm_parts_additions->pa_nrs = $nr_est_add[$index];
					$this->M_ppm_parts_additions->pts_lang_id = $lang_est_add[$index];
					$this->M_ppm_parts_additions->pts_ptt_id = $type_est_add[$index];
					$this->M_ppm_parts_additions->pts_rs_id = $rel_est_add[$index];
					$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
					$this->M_ppm_parts_additions->InsertEstimateAdd();
					$index++;
				}

				$index=0;
				$name_est_rs = $this->input->post("name_est_rs");
				$size_est_rs = $this->input->post("size_est_rs");
				if(isset($name_est_rs)){
					foreach($name_est_rs as $row ){
						$this->M_ppm_reused_parts->rp_name = $row;
						$this->M_ppm_reused_parts->rp_size_e = $size_est_rs[$index];
						$this->M_ppm_reused_parts->rp_psp_id = $psp_id;
						$this->M_ppm_reused_parts->InsertEstimateReused();
						$index++;
					}
				}
			}else if ($id_pspt == 5){
				$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->UpdateEstimate();
				$index=0;
				$name_est_add = $this->input->post("name_est_add");
				$lang_est_add = $this->input->post("lang_est_add");
				$type_est_add = $this->input->post("type_est_add");
				$rel_est_add = $this->input->post("rel_est_add");
				$item_est_add = $this->input->post("item_est_add");
				$size_est_add = $this->input->post("size_est_add");
				$nr_est_add = $this->input->post("NR_est_add");
				foreach ($name_est_add as $row){
					$this->M_ppm_parts_additions->pa_name = $row;
					$this->M_ppm_parts_additions->pa_size_e = $size_est_add[$index];
					$this->M_ppm_parts_additions->pa_item_e = $item_est_add[$index];
					$this->M_ppm_parts_additions->pa_nrs = $nr_est_add[$index];
					$this->M_ppm_parts_additions->pts_lang_id = $lang_est_add[$index];
					$this->M_ppm_parts_additions->pts_ptt_id = $type_est_add[$index];
					$this->M_ppm_parts_additions->pts_rs_id = $rel_est_add[$index];
					$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
					$this->M_ppm_parts_additions->InsertEstimateAdd();
					$index++;
				}

				$index=0;
				$name_est_rs = $this->input->post("name_est_rs");
				$size_est_rs = $this->input->post("size_est_rs");
				if(isset($name_est_rs)){
					foreach($name_est_rs as $row ){
						$this->M_ppm_reused_parts->rp_name = $row;
						$this->M_ppm_reused_parts->rp_size_e = $size_est_rs[$index];
						$this->M_ppm_reused_parts->rp_psp_id = $psp_id;
						$this->M_ppm_reused_parts->InsertEstimateReused();
						$index++;
					}
				}
			}else if ($id_pspt == 6){
				$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->UpdateEstimate();
				$index=0;
				$name_est_add = $this->input->post("name_est_add");
				$lang_est_add = $this->input->post("lang_est_add");
				$type_est_add = $this->input->post("type_est_add");
				$rel_est_add = $this->input->post("rel_est_add");
				$item_est_add = $this->input->post("item_est_add");
				$size_est_add = $this->input->post("size_est_add");
				$nr_est_add = $this->input->post("NR_est_add");
				foreach ($name_est_add as $row){
					$this->M_ppm_parts_additions->pa_name = $row;
					$this->M_ppm_parts_additions->pa_size_e = $size_est_add[$index];
					$this->M_ppm_parts_additions->pa_item_e = $item_est_add[$index];
					$this->M_ppm_parts_additions->pa_nrs = $nr_est_add[$index];
					$this->M_ppm_parts_additions->pts_lang_id = $lang_est_add[$index];
					$this->M_ppm_parts_additions->pts_ptt_id = $type_est_add[$index];
					$this->M_ppm_parts_additions->pts_rs_id = $rel_est_add[$index];
					$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
					$this->M_ppm_parts_additions->InsertEstimateAdd();
					$index++;
				}

				$index=0;
				$name_est_rs = $this->input->post("name_est_rs");
				$size_est_rs = $this->input->post("size_est_rs");
				if(isset($name_est_rs)){
					foreach($name_est_rs as $row ){
						$this->M_ppm_reused_parts->rp_name = $row;
						$this->M_ppm_reused_parts->rp_size_e = $size_est_rs[$index];
						$this->M_ppm_reused_parts->rp_psp_id = $psp_id;
						$this->M_ppm_reused_parts->InsertEstimateReused();
						$index++;
					}
				}
			}
			redirect('OPPMS/program/EditStatusProgram/'.$id_program.'/2');
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : EditLOC
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 26/10/2558
			Role : Edit line of code for estimate program
			References : -
			Variable : -
		---------------------------------------*/
		function EditLOC(){
			//$this->M_ppm_estimate->psp_loc_a=$this->input->post('total_size');
			$this->M_ppm_estimate->psp_loc_a=$this->input->post('show_total');
			$this->M_ppm_estimate->psp_pg_id=$this->input->post('pg_id');
			$this->M_ppm_estimate->UpdateLOC();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetLOCTotalSize
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 07/11/2558
			Role : Get all size line of code for 1 program
			References : -
			Variable : -
		---------------------------------------*/
		function GetLOCTotalSize(){
			$this->M_ppm_estimate->psp_pg_id=$this->input->post('pg_id');
			$all_estimate = $this->M_ppm_estimate->GetEstimateByProgram()->row();
			echo $all_estimate->psp_loc_e;

		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetPartEstimate
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 07/11/2558
			Role : Get data Part_estimate by id program
			References : -
			Variable : -
		---------------------------------------*/
		function GetPartEstimate(){
			$this->M_ppm_estimate->psp_pg_id=$this->input->post('pg_id');
			$all_part_estimate = $this->M_ppm_estimate->GetPartEstimateByPgId()->result_array();
			echo json_encode($all_part_estimate);
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetReusePartEstimate
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 08/11/2558
			Role : Get data Reuse_part for estimate by id program
			References : -
			Variable : -
		---------------------------------------*/
		function GetReusePartEstimate(){
			$this->M_ppm_estimate->psp_pg_id=$this->input->post('pg_id');
			$all_part_reuse_estimate = $this->M_ppm_estimate->GetReusePartEstimateByPgId()->result_array();
			echo json_encode($all_part_reuse_estimate);
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : EditLOCTotalSize
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 07/11/2558
			Role : Edit new line of code by id program
			References : -
			Variable : -
		---------------------------------------*/
		function EditLOCTotalSize(){
			$this->M_ppm_estimate->psp_pg_id=$this->input->post('pg_id');
			$this->M_ppm_estimate->psp_addition_a=$this->input->post('add');
			$this->M_ppm_estimate->psp_modify_a=$this->input->post('edit');
			$this->M_ppm_estimate->psp_delete_a=$this->input->post('del');
			$this->M_ppm_estimate->psp_reuse_a=$this->input->post('reuse');
			$this->M_ppm_estimate->UpdateLOCTotalSize();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertActualPartEstimate
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 10/11/2558
			Role : Insert actual for part_estimate by id program
			References : -
			Variable : -
		---------------------------------------*/
		function InsertActualPartEstimate($id_program,$id_pspt){
			$this->M_ppm_estimate->psp_loc_base = $this->input->post("base_size");
				$this->M_ppm_estimate->psp_delete_e = $this->input->post("delete_size");
				$this->M_ppm_estimate->psp_addition_e = $this->input->post("add_size");
				$this->M_ppm_estimate->psp_modify_e = $this->input->post("mod_size");
				$this->M_ppm_estimate->psp_reuse_e = $this->input->post("reuse_size");
				$this->M_ppm_estimate->psp_loc_e = $this->input->post("total_size");
				$this->M_ppm_estimate->UpdateEstimate();
				$index=0;
				$name_est_add = $this->input->post("name_est_add");
				$lang_est_add = $this->input->post("lang_est_add");
				$type_est_add = $this->input->post("type_est_add");
				$rel_est_add = $this->input->post("rel_est_add");
				$item_est_add = $this->input->post("item_est_add");
				$size_est_add = $this->input->post("size_est_add");
				$nr_est_add = $this->input->post("NR_est_add");
				foreach ($name_est_add as $row){
					$this->M_ppm_parts_additions->pa_name = $row;
					$this->M_ppm_parts_additions->pa_size_e = $size_est_add[$index];
					$this->M_ppm_parts_additions->pa_item_e = $item_est_add[$index];
					$this->M_ppm_parts_additions->pa_nrs = $nr_est_add[$index];
					$this->M_ppm_parts_additions->pts_lang_id = $lang_est_add[$index];
					$this->M_ppm_parts_additions->pts_ptt_id = $type_est_add[$index];
					$this->M_ppm_parts_additions->pts_rs_id = $rel_est_add[$index];
					$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
					$this->M_ppm_parts_additions->InsertActualEstimateAdd();
					$index++;
				}

				/* $index=0;
				$name_est_rs = $this->input->post("name_est_rs");
				$size_est_rs = $this->input->post("size_est_rs"); */
				/* if(isset($name_est_rs)){
					foreach($name_est_rs as $row ){
						$this->M_ppm_reused_parts->rp_name = $row;
						$this->M_ppm_reused_parts->rp_size_e = $size_est_rs[$index];
						$this->M_ppm_reused_parts->rp_psp_id = $psp_id;
						$this->M_ppm_reused_parts->DeleteActualEstimateAdd();
						$index++;
					}
				} */
				redirect('OPPMS/report/myreport/'.$id_program);
			
			/* $pg_id = $this->input->post('pg_id');
			$psp_id = $this->input->post('psp_id'); */
			//$ap = $this->input->post('data_actual_part');
			//$apn = $this->input->post('data_actual_part_new');
			//$ar = $this->input->post('data_actual_reused');
			//$arn = $this->input->post('data_actual_reused_new');

			/* if($this->input->post('data_actual_part') != NULL){
				$this->M_ppm_parts_additions->pa_id = $row['pa_id'];
				$this->M_ppm_parts_additions->pa_size_a = $row['size'];
				$this->M_ppm_parts_additions->pa_item_a = $row['item'];
				$this->M_ppm_parts_additions->UpdateEstimatePart();
			} */
			//$this->M_ppm_parts_additions->pa_psp_id = $psp_id;
			//$this->M_ppm_parts_additions->DeleteActualEstimateAdd();
			//if($this->input->post('data_actual_part_new') != NULL){
				/* foreach($apn as $row2){
					$this->M_ppm_parts_additions->pa_name = $row2['name_add'];
					$this->M_ppm_parts_additions->pa_size_a = $row2['size_add'];
					$this->M_ppm_parts_additions->pa_item_a = $row2['item_add'];
					$this->M_ppm_parts_additions->InsertActualEstimateAdd();
				}
			} */
			/* if($this->input->post('data_actual_reused') != NULL){
				foreach($ar as $row3){
					$this->M_ppm_reused_parts->rp_id = $row3['re_rp_id'];
					$this->M_ppm_reused_parts->rp_size_a = $row3['re_size'];
					$this->M_ppm_reused_parts->UpdateEstimateReused();
				}
			} */
			/* $this->M_ppm_reused_parts->rp_psp_id = $psp_id;
			$this->M_ppm_reused_parts->DeleteActualEstimateReuse();
			if($this->input->post('data_actual_reused_new') != NULL){
				foreach($arn as $row4){
					$this->M_ppm_reused_parts->rp_name = 	$row4['re_name_add'];
					$this->M_ppm_reused_parts->rp_size_a = 	$row4['re_size_add'];
					$this->M_ppm_reused_parts->rp_psp_id = 	$row4['re_psp_id_add'];
					$this->M_ppm_reused_parts->InsertActualEstimateReuse();
				}
			} */
		}
		//########################################################
	}
?>
