 <?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_define_teacher extends Amis_con {
	
	function __construct(){
		parent::__construct();
		$this->config->set_item('amp_path_regist', 'AMP/');
	   $this->load->model($this->config->item("amp_path_regist")."m_gen_model","test");
	}
	public function index(){

		//pre($this->session->all_userdata()); die;
		$sql = "SELECT coCrsId,crsName, crsCode
				 FROM `regist_28`.`rg_CourseOpen` 
				 LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
				 LEFT JOIN `regist_28`.`rg_Course` ON coCrsId = crsId 
				 WHERE `coAcY` = 2556 
				 GROUP BY coCrsId
				 ORDER BY crsCode";
		$data['crsId'] = $this->test->db->query($sql);

		foreach ($data['crsId']->result() as $key => $value) {
			$sql = "SELECT coPrsId  FROM `regist_28`.`rg_CourseOpen`
					LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
					WHERE  `coAcY` = 2556 AND `coCrsId` = '".$value->coCrsId."'
					GROUP BY coPrsId";
			$data['prsId'][$value->coCrsId] = $this->test->db->query($sql)->result();
		}
		//print_r($data['prsId']);
		
		$this->output($this->config->item('amp_path_regist').'v_define_Teacher',$data);
	}

	public function addDefine(){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path")."m_assess_form","ass");
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		
		$data['rs_ass'] = $this->ass->get_option_withConfirm('','','');
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		
		$af_id = $this->input->post('af_name');
		$edit = $this->input->post('edit');
		
		if($edit!=''){
			$dfpId = $this->input->post('dfpid');
			$this->dfp->af_id = $af_id;
			$this->dfp->dfpId = $dfpId;
		$qu_ass = $this->dfp->getAssessform();
		foreach($qu_ass->result() as $row){

				list($Y,$m,$d) = explode('-',$row->dfp_date_start);
				$Y = $Y + 543; 
				$row->dfp_date_start = $d."/".$m."/".$Y;
				
				list($a,$b,$c) = explode('-',$row->dfp_date_end);
				$a = $a + 543; 
				$row->dfp_date_end = $c."/".$b."/".$a;
				
				list($a,$b,$c) = explode('-',$row->dfp_date_close);
				$a = $a + 543; 
				$row->dfp_date_close = $c."/".$b."/".$a;					
			}
			$data['qu_ass'] = $qu_ass ;
		}	
		$this->output($this->config->item('amp_path').'v_define_TC',$data);
	}

	public function getCrs(){
		$year = $this->input->post("year");
		$tm = $this->input->post("term");
		$sql = "SELECT coCrsId,crsName, crsCode
				 FROM `regist_28`.`rg_CourseOpen` 
				 LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
				 LEFT JOIN `regist_28`.`rg_Course` ON coCrsId = crsId 
				 WHERE `coAcY` = '$year' 
				 AND `coTmId` = '$tm'
				 GROUP BY coCrsId
				 ORDER BY crsCode";
		$data['crsId'] = $this->test->db->query($sql);
		echo json_encode($data['crsId']->result());
	}

	public function getPrs(){
		$year = $this->input->post("year");
		$tm = $this->input->post("term");
		$crsId = $this->input->post("crsId");
		$sql = "SELECT ttPrsId,prsCode,prsItId  FROM `regist_28`.`rg_CourseOpen` 
				LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
				LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
				WHERE `coCrsId` = '".$crsId."' AND `coAcY` = '$year' AND `coTmId` = '$tm'
				GROUP BY ttPrsId";

		$data['prsId'] = $this->test->db->query($sql);
		
		foreach ($data['prsId']->result() as $key => $value) {
			if($value->prsCode != NULL){
				$data['prs_data'][] = $this->test->db->query("SELECT ttPrsId,personId,fname,lname,prefixName  FROM `regist_28`.`rg_CourseOpen` 
																			LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
																			LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
																			LEFT JOIN `pi_hrdb`.Person as a ON prsUsid = personId
																			LEFT JOIN `pi_hrdb`.Prefix as b ON a.prefixId = b.prefixId
																			WHERE `coCrsId` = '".$crsId."' AND `coAcY` = '$year' AND `coTmId` = '$tm' AND ttPrsId = '".$value->ttPrsId."'
																			GROUP BY ttPrsId")->result();
			}else{
				if($value->prsItId == 1){
				$data['prs_data'][] = $this->test->db->query("SELECT ttPrsId,personId,fname,lname,prefixName  FROM `regist_28`.`rg_CourseOpen` 
																			LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
																			LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
																			LEFT JOIN `peoplecenter_28`.Person as a ON prsUsid = personId
																			LEFT JOIN `peoplecenter_28`.Prefix as b ON a.prefixId = b.prefixId
																			WHERE `coCrsId` = '".$crsId."' AND `coAcY` = '$year' AND `coTmId` = '$tm' AND ttPrsId = '".$value->ttPrsId."' 
																			GROUP BY ttPrsId")->result();
			}else{
				$data['prs_data'][] = $this->test->db->query("SELECT ttPrsId,psoutId as personId ,fname,lname,prefixName  FROM `regist_28`.`rg_CourseOpen` 
																			LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
																			LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
																			LEFT JOIN `peoplecenter_28`.Personout as a ON prsUsid = psoutId
																			LEFT JOIN `peoplecenter_28`.Prefix as b ON a.prefixId = b.prefixId
																			WHERE `coCrsId` = '".$crsId."' AND `coAcY` = '$year' AND `coTmId` = '$tm' AND ttPrsId = '".$value->ttPrsId."' 
																			GROUP BY ttPrsId")->result();
			}
			}
			//echo $this->test->db->last_query(); die;
		}
		echo json_encode($data['prs_data']);
	}
	
	public function define_crs($crsId){
		$sql = "SELECT ttPrsId,prsCode  FROM `regist_28`.`rg_CourseOpen` 
				LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
				LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
				WHERE `coCrsId` = '".$crsId."' AND `coAcY` = 2556
				GROUP BY ttPrsId";

		$data['prsId'] = $this->test->db->query($sql);
		foreach ($data['prsId']->result() as $key => $value) {
			if($value->prsCode != NULL){
				$data['prs_data'][] = $this->test->db->query("SELECT ttPrsId,personId,fname,lname  FROM `regist_28`.`rg_CourseOpen` 
																			LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
																			LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
																			LEFT JOIN `pi_hrdb`.Person ON prsUsid = personId
																			WHERE `coCrsId` = '".$crsId."' AND `coAcY` = 2556 AND ttPrsId = '".$value->ttPrsId."'
																			GROUP BY ttPrsId")->result();
			}else{
				$data['prs_data'][] = $this->test->db->query("SELECT ttPrsId,personId,fname,lname  FROM `regist_28`.`rg_CourseOpen` 
																			LEFT JOIN `regist_28`.`rg_TimeTable` ON coId = ttCoId
																			LEFT JOIN `regist_28`.`rg_Person` ON ttPrsId = prsId
																			LEFT JOIN `peoplecenter_28`.Person ON prsUsid = personId
																			WHERE `coCrsId` = '".$crsId."' AND `coAcY` = 2556 AND ttPrsId = '".$value->ttPrsId."' 
																			GROUP BY ttPrsId")->result();
			}
		}
//pre($data['prs_data']);
		$data['crsId'] = $crsId;
		$this->output($this->config->item('amp_path_regist').'v_define_list_teacher',$data);

		
	}
	
	
}
?>