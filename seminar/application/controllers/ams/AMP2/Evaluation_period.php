<?php
/*
* Seminar_ranking
* Base Data of samninar person
* @author Patipan
* @Create Date 2561-02-01
*/
?>
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); require_once(dirname(__FILE__)."/Amis_con.php");
class Evaluation_period extends Amis_con {

	function __construct(){
		parent::__construct();
		$this->db2 = $this->load->database('ams' , TRUE);
	}

	/*
	* show_define_period
	* @input -
	* @output data
	* @author Atcharaya
	* @Create Date 2562-03-8
	*/
	public function show_define_period(){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");

		$data['dfp'] = $this->dfp->qryDfpWithAsr();

		$data['dfpp'] = $this->dfp->getassess_form();
		$this->load->model($this->config->item("amp_path")."m_assess_form","af");

		$data['af'] = $this->af->get_option('N');


		//// ปีการศึกษา

		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssY");
		$data['ssY'] = $this->ssY->get_yoption();
		$data['ss_y'] = $this->ssY->get_year();

		//รอบที่
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssD");
		$data['ssD'] = $this->ssD->get_doption();
		foreach ($data['ss_y']->result() as $key => $year) {
			$data['ss_d'] = $this->ssD->get_date($year->ss_year);
		}

		//กลุ่ม
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","ssGp");
		$data['ssGp'] = $this->ssGp->get_gpoption();



		$dfpId = $this->input->post("dfpId");
		if(!empty($dfpId)){
			$this->dfp->dfp_id = $dfpId;
			$data['data'] = $this->dfp->get_by_key()->row();
		}

		$this->output($this->config->item('amp_path').'v_showDefinePeriod',$data);
	}


	/*
	* edit_define_preiod
	* edit data
	* @input -
	* @output -
	* @author Atcharaya
	* @Create Date 2562-03-8
	*/
	public function edit_define_preiod($rdfpID){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$data["edt_dfp"] = $this->dfp->editqryDfpWithAsr($rdfpID);
		die;
	}

	/*
	* show_define_periodd
	* show data
	* @input -
	* @output -
	* @author Atcharaya
	* @Create Date 2562-03-8
	*/
	public function show_define_periodd(){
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


		$dfpId = $this->input->post("dfpId");
		if(!empty($dfpId)){
			$this->dfp->dfp_id = $dfpId;
			$data['data'] = $this->dfp->get_by_key()->row();
		}

		$this->output($this->config->item('amp_path').'v_showDefinePeriod2',$data);
	}

	/*
	* round_session
	* Round of the seminar
	* @input year
	* @output round of year
	* @author Patipan, Atcharay
	* @Create Date 2560-09-16
	* @update Date 2562-03-8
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
  * get_student
  * get data
  * @input -
  * @output -
  * @author Atcharaya
  * @Create Date 2562-03-8
  */
	public function get_student(){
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
	public function insert_define_period(){


		$dfpId = $this->input->post("dfpId");

		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		if(empty($dfpId)){

			if($this->input->post("preAss") == 1){
				
			}
		}else{
			
		}

		
		if(true){

			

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
		redirect($this->config->item("amp_path")."Evaluation_period/show_define_period");
	}
	//End insert_definePeriod()
	/*
	* delete_define_period
	* delete define period
	* @input
	* @output
	* @author Patipan
	* @Create Date 2560-09-16
	*/
	public function delete_define_period($dfpID){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
		$this->dfp->dfp_id = $dfpID;
		$this->ag->ag_dfp_id = $dfpID;
		$this->dfp->delete();
		$this->ag->delete();
		redirect($this->config->item("amp_path")."Evaluation_period/show_define_period");
	}
   //delete define period
	 /*
	 * show_list_define_period
	 * show define period
	 * @input -
	 * @output -
	 * @author Patipan
	 * @Create Date 2560-09-16
	 */
	public function show_list_define_period($dfpId=0){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfpId;
		$dfp = $this->dfp->get_by_key()->row();
		$data['dfp'] = $dfp;

				$this->show_define_period_list($dfpId,$dfp->dfp_flag);//ไม่ต้องเลือกวิชาก่อน

	}
//End v_showListDefinePeriod
/*
* show_define_period_list
* show define periodlist
* @input -
* @output -
* @author Patipan
* @Create Date 2560-09-16
*/
	public function show_define_period_list($dfpId = 0 , $dfp_flag2=0){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfpId;
		$dfp = $this->dfp->get_by_key()->row();
		$data['dfp'] = $dfp;
		$data['flag2'] = $dfp->dfp_flag;

		$data['rco'] = $this->dfp->qryCoByGp();

		foreach ($data['rco']->result() as $key => $value) {
			$data["ch"] = $this->dfp->qryCoByAcYAndTm($dfp->dfp_id,$value->gp_id)->result();
	
			if($data["ch"] != NULL){
				$data['co'][$key] = $this->dfp->qryCoByAcYAndTm($dfp->dfp_id,$value->gp_id);
	
			}else{
				$data['co'][$key] = $this->dfp->qryCoByGp2($value->gp_id);
			
			}

		}
	
		$this->output($this->config->item('amp_path').'v_showDefinePeriodCourse',$data);

	}
	// End showDefinePeriodList
	/*
	* insert_assign
	* insert data
	* @input -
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

			
				$this->ag->delete();

			$data = $this->input->post('data');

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
		redirect($this->config->item("amp_path")."Evaluation_period/show_list_define_period/".$dfpId);
		//echo "<script>parent.window.location.reload();</script>";
	}
//End insert_assign

	/*
	* ajax_data
	* ajax data
	* @input -
	* @output
	* @author Atcharaya
	* @Create Date 2562-03-8
	*/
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

	/*
	* ajax_data2
	* ajax data
	* @input -
	* @output
	* @author Atcharaya
	* @Create Date 2562-03-8
	*/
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
