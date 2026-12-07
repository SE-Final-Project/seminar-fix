<?php
/*
* Seminar_ranking
* Base Data of samninar person
* @author Patipan
* @Create Date 2561-02-01
*/
?>
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); require_once(dirname(__FILE__)."/Amis_con.php");
class C_Define_SR extends Amis_con {

	function __construct(){
		parent::__construct();
		$this->db2 = $this->load->database('ams' , TRUE);
	}

	public function showDefinePeriod(){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");

		$data['dfp'] = $this->dfp->qryDfpWithAsr();
		// echo "<pre>";
		// print_r($data['dfp']->result());
		// echo "</pre>";
		$data['dfpp'] = $this->dfp->getassess_form();
		$this->load->model($this->config->item("amp_path")."m_assess_form","af");
		// รายงานแบบประเมินที่ถูกสร้าง select
		// $temp = $this->af->query('select * from amis_assess_form where af_confirm = 1');
		// $data['af'] = $temp;
		$data['af'] = $this->af->get_option('N');


		//// ปีการศึกษา

		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssY");
		$data['ssY'] = $this->ssY->get_yoption();
		$data['ss_y'] = $this->ssY->get_year();
		// echo "<pre>";
		// print_r($data["ss_y"]->result());
		// echo "</pre>";

		//รอบที่
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssD");
		$data['ssD'] = $this->ssD->get_doption();
		foreach ($data['ss_y']->result() as $key => $year) {
			$data['ss_d'] = $this->ssD->get_date($year->ss_year);
		}

		//กลุ่ม
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssGp");
		$data['ssGp'] = $this->ssGp->get_gpoption();



		//$data['acY'] = $this->db2->query("SELECT tc_name FROM co_time_config WHERE 1");

		//$data['acY'] = $this->db2->query("SELECT * FROM `ami2sr_year_temp`");
		//print_r($data['acY']);
		//echo "<pre>";
		//print_r($data['dfp']);
		//echo "</pre>";
		$dfpId = $this->input->post("dfpId");
		if(!empty($dfpId)){
			$this->dfp->dfp_id = $dfpId;
			$data['data'] = $this->dfp->get_by_key()->row();
		}

		$this->output($this->config->item('amp_path').'v_showDefinePeriod',$data);
	}
	public function editDefinePreiod($rdfpID){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$data["edt_dfp"] = $this->dfp->editqryDfpWithAsr($rdfpID);
		die;

	}
	public function showDefinePeriod2(){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");

		$data['dfp'] = $this->dfp->qryDfpWithAsr();

		$this->load->model($this->config->item("amp_path")."m_assess_form","af");
		// รายงานแบบประเมินที่ถูกสร้าง select
		$data['af'] = $this->af->get_option('N');


		//// ปีการศึกษา

		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssY");
		$data['ssY'] = $this->ssY->get_yoption();


		//รอบที่
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssD");
		$data['ssD'] = $this->ssD->get_doption();
		//กลุ่ม
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssGp");
		$data['ssGp'] = $this->ssGp->get_gpoption();

		//$data['acY'] = $this->db2->query("SELECT tc_name FROM co_time_config WHERE 1");

		//$data['acY'] = $this->db2->query("SELECT * FROM `ami2sr_year_temp`");
		//print_r($data['acY']);
		//echo "<pre>";
		//print_r($data['dfp']);
		//echo "</pre>";
		$dfpId = $this->input->post("dfpId");
		if(!empty($dfpId)){
			$this->dfp->dfp_id = $dfpId;
			$data['data'] = $this->dfp->get_by_key()->row();
		}

		$this->output($this->config->item('amp_path').'v_showDefinePeriod2',$data);
	}
	/*
	* seminar_by_year_ajax
	* Round of the seminar
	* @input year
	* @output round of year
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	function round_session(){

		$year = $this->input->post("year");

		echo "<option value='1' >1</option>";
		echo "<option value='2' >2</option>";

	}
	// END round_session()
	/*
	* seminar_by_year_ajax
	* Round of the seminar person
	* @input round
	* @output round of date
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	function round_session_person(){
		$this->load->model($this->config->item("amp_path")."m_Assess_form","af");
		$round = $this->input->post("round");
		$session_person = $this->af->round_session_person($round);
		echo "รายชื่อนิสิต  <br>";
		foreach($session_person->result() as $row){
		echo $row->	ps_name ."<br>";
		}
	}
 // END  round_session_person()
 /*
 * seminar_by_group
 * Round of the seminar group
 * @input group
 * @output list teacher at the seminar.
 * @author Patipan
 * @Create Date 2560-09-16
 */
	function round_session_group(){
		$this->load->model($this->config->item("amp_path")."m_Assess_form","af");
		$round = $this->input->post("group");
		$session_group = $this->af->round_session_group($round);
		echo "รายชื่ออาจารย์  <br>";
		foreach($session_group->result() as $row){

		echo "<input type = 'checkbox'>&nbsp".$row->gp_master ."<br>";

		}
	}
 // END  round_session_group()
 /*
 * @input group
 * @output group of day
 * @author Patipan
 * @Create Date 2560-09-16
 */
	public function getStudent(){
		$acY = $this->input->post("acY");
		echo $acY; die();
		if($acY){
			$sql = "SELECT * FROM co_student as abs
					LEFT JOIN co_matching ON mc_stu_id = stu_affairs_id
					LEFT JOIN co_organization ON mc_or_id = or_id
					LEFT JOIN co_time_config ON stu_tc_id = tc_id
					WHERE mc_st_id IN (4) AND tc_id = $acY";

			$std_list = $this->db2->query($sql);
			if($std_list->num_rows()){
				foreach($std_list->result()	as $index => $val){
					echo "<li><span>$val->or_name_th : $val->stu_name</span></li>";
				}
			}else{
				echo "<li>ไม่พบนักศึกษา</li>";
			}
		}
	}
//END getStudent()
/*
* seminar_by_group
* insert define period
* @input dfpId
* @output
* @author Patipan
* @Create Date 2560-09-16
*/
	public function insert_definePeriod(){


		$dfpId = $this->input->post("dfpId");

		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		if(empty($dfpId)){
			// $this->form_validation->set_rules('afId',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('flag',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('flag2',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('preAss',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('acY',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('numdoc',' ','trim|required|xss_clean');
			// $this->form_validation->set_rules('edition',' ','trim|required|xss_clean');


			//$this->form_validation->set_rules('tmId',' ','trim|required|xss_clean');
			if($this->input->post("preAss") == 1){
				// $this->form_validation->set_rules('dstart','Date in dd-mm-yyyy','trim|required|xss_clean');
				// $this->form_validation->set_rules('dend','Date in dd-mm-yyyy','trim|required|xss_clean');
				// $this->form_validation->set_rules('dfinish','Date in dd-mm-yyyy','trim|required|xss_clean');
				// $this->form_validation->set_rules('enforce','Date in dd-mm-yyyy','trim|required|xss_clean');
			}
		}else{
			//$this->form_validation->set_rules('dfpId','','trim|required|xss_clean');
		}

		//if($this->form_validation->run()){
		if(true){

			//$year = $this->db2->query("SELECT * FROM `ami2sr_year_temp` WHERE yearId = '".$this->input->post("acY")."'");
			//echo $this->db2->last_query();

			$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
			echo $year = $this->input->post('ssYId');
			$preAss = 0; //$this->input->post("preAss");
			$flag = $this->input->post("flag");
			$flag2 = 0;//$this->input->post("flag2");
			$numdoc = 0;//$this->input->post("numdoc");
			$edition = 0;//$this->input->post("edition");
			$temp = (explode("/", $this->input->post('start')));
			$start = $temp[2]."-".$temp[0]."-".$temp[1];
			$temp = (explode("/", $this->input->post('end_show')));
			$end_show = $temp[2]."-".$temp[0]."-".$temp[1];
			$temp = (explode("/", $this->input->post('end')));
			$end = $temp[2]."-".$temp[0]."-".$temp[1];
			$this->dfp->db->trans_begin();
			//$enforce = $this->input->post("enforce");
			if(empty($dfpId)){
				$this->dfp->dfp_year = $year;
				$this->dfp->dfp_tm_id = 0;//$this->input->post("tmId");
				$this->dfp->dfp_flag = $flag;
				$this->dfp->dfp_flag2 = $flag2;
				$this->dfp->dfp_pre_assess = $preAss;
				$this->dfp->dfp_number = $numdoc;
				$this->dfp->dfp_edition = $edition;
				$this->dfp->dfp_date_enforce = $end;

				$this->dfp->dfp_af_id = $this->input->post("afId");
				$this->dfp->dfp_tc_id = $this->input->post("ssDId");
				echo $this->input->post("afId");


				$this->dfp->dfp_date_start = $start;
				$this->dfp->dfp_date_end = $end_show;
				$this->dfp->dfp_date_close = $end;

				$this->dfp->insert();//die;

			}else{
				//$this->dfp->dfp_date_end = splitDateForm3($this->input->post("dend"),'-');
				$this->dfp->dfp_date_close = splitDateForm3($this->input->post("dfinish"),'-');
				$this->dfp->dfp_id = $dfpId;

				$this->dfp->update2();
			}
			$this->dfp->db->trans_complete();
			if ($this->db->trans_status() === FALSE)
			{
				echo "fail".$this->dfp->db->_error_message() ;
				die;
			}else{
				echo "pass";
			}

		}
		redirect($this->config->item("amp_path")."c_define_SR/showDefinePeriod");
	}
	//End insert_definePeriod()
	/*
	* delete define period
	* @input
	* @output
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	public function delete_definePeriod($dfpID){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
		$this->dfp->dfp_id = $dfpID;
		$this->ag->ag_dfp_id = $dfpID;
		$this->dfp->delete();
		$this->ag->delete();
		redirect($this->config->item("amp_path")."c_define_SR/showDefinePeriod");
	}
   //delete define period
	 /*
	 * show define period
	 * @input
	 * @output
	 * @author Patipan
	 * @Create Date 2560-09-16
	 */
	public function showListDefinePeriod($dfpId=0){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfpId;
		$dfp = $this->dfp->get_by_key()->row();
		$data['dfp'] = $dfp;
		//$this->dfp->dfp_tc_id = $dfp->dfp_tc_id;
		//$this->dfp->dfp_tm_id = $dfp->dfp_tm_id;
		//echo $dfp->dfp_flag;
		// switch($dfp->dfp_flag){
		// 	case 1 :
		// echo "<pre>";
		// 	print_r($data['dfp']);
		// 	echo "</pre>";
		// 	die;
				$this->showDefinePeriodList($dfpId,$dfp->dfp_flag);//ไม่ต้องเลือกวิชาก่อน
			// break;
			// case 2 :
			// 	$this->showDefinePeriodList($dfpId,$this->dfp->dfp_flag2);//ไม่ต้องเลือกวิชาก่อน
			// break;
			// case 3 :
			// 	$this->showDefinePeriodList($dfpId,$this->dfp->dfp_flag2);//ไม่ต้องเลือกวิชาก่อน
			// break;
			// case 4 :
			// 	$this->showDefinePeriodList($dfpId,$this->dfp->dfp_flag2);//ไม่ต้องเลือกวิชาก่อน
			// break;
			// case 5 :
			// 	$this->showDefinePeriodList($dfpId,$this->dfp->dfp_flag2);//ไม่ต้องเลือกวิชาก่อน
			// break;
		// }
	}
//End v_showListDefinePeriod
/*
* show define periodlist
* @input
* @output
* @author Patipan
* @Create Date 2560-09-16
*/
	public function showDefinePeriodList($dfpId = 0 , $dfp_flag2=0){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfpId;
		$dfp = $this->dfp->get_by_key()->row();
		$data['dfp'] = $dfp;
		$data['flag2'] = $dfp->dfp_flag;
		// print_r($data['dfp']);
		//$data['co'] = $this->dfp->qryCoByAcYAndTm($dfp->dfp_id);
		$data['rco'] = $this->dfp->qryCoByGp();
		// echo "<pre>";
		// 	print_r($data['rco']->result());
		// 	echo "</pre>";
		foreach ($data['rco']->result() as $key => $value) {
			$data["ch"] = $this->dfp->qryCoByAcYAndTm($dfp->dfp_id,$value->gp_id)->result();
			// echo "<pre>";
			// print_r($data['ch']);
			// echo "</pre>";
			if($data["ch"] != NULL){
				$data['co'][$key] = $this->dfp->qryCoByAcYAndTm($dfp->dfp_id,$value->gp_id);
				// echo "if";
			}else{
				$data['co'][$key] = $this->dfp->qryCoByGp2($value->gp_id);
				// echo " else";

			}
			// echo "<pre>";
			// print_r($data['co'][$key]->result());
			// echo "</pre>";
		}
		//

				 // pre($data['co']->result());
		$this->output($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// switch($dfp->dfp_flag){
		// 	case 1 :
		// 		$data['co'] = $this->dfp->qryCoByAcYAndTm();
		// 		 // pre($data['co']);
		// 		$this->output($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// 	break;
		// 	case 2 :
		// 		$data['co'] = $this->dfp->qryCoByAcYAndTm();

		// 		$this->output_fancy($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// 	break;
		// 	case 3 :
		// 		$data['co'] = $this->dfp->qryCoByAcYAndTm();
		// 		$this->output_fancy($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// 	break;
		// 	case 4 :
		// 		$data['co'] = $this->dfp->qryCoByAcYAndTm();
		// 		$this->output_fancy($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// 	break;
		// 	case 5 :
		// 		$data['co'] = $this->dfp->qryCoByAcYAndTm();
		// 		$this->output_fancy($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);
		// 	break;

		// }
	}
	// End showDefinePeriodList
	/*
	* insert_assign
	* @input
	* @output
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	public function insert_assign(){
		// pre($this->input->post()); die;
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('dfpId',' ','trim|required');
		$this->form_validation->set_rules('data[]',' ','trim');
		if($this->form_validation->run()){


			$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
			$this->ag->db->trans_begin();
			$flag = $this->input->post('flag');
			$this->ag->ag_dfp_id = $dfpId = $this->input->post('dfpId');

			// if($flag == '2' || $flag == '3' || $flag == '6'){
				$this->ag->delete();
			// }else{
				// $this->ag->ag_cur_id = $this->input->post("curId");
				// $this->ag->ag_crs_id = $this->input->post("coId");
				// $this->ag->ag_co_id = $this->input->post("coId");

				// $this->ag->deleteByDfpAndCo();

			// }
			$data = $this->input->post('data');
			// print_r($data);
			// die;
			if(is_array($data)){
				foreach($data as $kdata=>$rdata){

							$params =  $rdata;
							$this->ag->ag_co_id = $params;
							$this->ag->ag_crs_id = $params;


					$this->ag->insert();//add/update new record
				}
			}
			if ($this->ag->db->trans_status() === FALSE){
				echo $this->ag->db->_error_message();
				$this->ag->db->trans_rollback();
				die;
			}else{
				$this->ag->db->trans_commit();
			}
		}
		redirect($this->config->item("amp_path")."c_define_SR/showListDefinePeriod/".$dfpId);
		//echo "<script>parent.window.location.reload();</script>";
	}
//End insert_assign
	public function ajax_data(){
		$flag = $this->input->post('id');
		$select_id = $this->input->post('select_id');
		if($flag == 1){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 1 and select_id = $select_id
				  </label>";
		}else if($flag==2){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 2 and select_id = $select_id
				  </label>";
		}else if($flag==3){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 3 and select_id = $select_id
				  </label>";
		}else if($flag==4){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 4 and select_id = $select_id
				  </label>";
		}


	}

	public function ajax_data2(){
		$flag = $this->input->post('id');
		$select_id = $this->input->post('select_id');
		if($flag == 1){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 1 and select_id = $select_id
				  </label>";
		}else if($flag==2){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 2 and select_id = $select_id
				  </label>";
		}else if($flag==3){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 3 and select_id = $select_id
				  </label>";
		}else if($flag==4){
			echo "<label class='checkbox icheck>
					<input type='checkbox' value=''>
					by ajax request flag = 4 and select_id = $select_id
				  </label>";
		}
	}
	/*
	* get std by ss
	* @input ssId
	* @output 
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	public function get_std_by_ss()
	{
		$this->load->model($this->config->item("amp_path")."m_assess_form","af");
		$ssId = $this->input->post('ssId');
		if($ssId){
			$sql = "SELECT ps_name FROM `tsp_samdb`.`sms_rank`
			INNER JOIN `tsp_samdb`.sms_person ON rank_ps_id = ps_id
			WHERE `rank_ss_id` = $ssId
			ORDER BY rank_seq ASC";
			$temp = $this->af->db->query($sql);
			$result = array();
			if($temp->num_rows()){
				$result = array('status'=>true,'data'=>$temp->result_array());
			}else{
				$result = array('status'=>false);
			}
			echo json_encode($result);
		}
	}

}
?>
