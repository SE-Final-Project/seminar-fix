<?php
/*
* Seminar_ranking
* Base Data of seminar person
* @author Patipan, Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_ami2sr_defind_period.php");

class M_ami2sr_defind_period extends Da_ami2sr_defind_period {

	public $stdId;
	public $stdCode;
	
	/*
	* seminar_by_year_ajax
	* Get all
	* @input	-
	* @output	Get detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT *
				FROM ami2sr_defind_period
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	//End get_all
	
	/*
	* get_allSession
	* Get all session
	* @input	-
	* @output	Show all session
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_allSession($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT *
				FROM sms_session
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	//End get_allSession
	
	/*
	* getPeriodAll
	* Get all period
	* @input	-
	* @output	Show all period
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function getPeriodAll() {
				$sql = "SELECT dfp_id,af_topic,dfp_flag,af_id,dfp_tm_id,dfp_year,DATE_FORMAT(ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,
					DATE_FORMAT(ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END,IF(ISNULL(ami2sr_assessor.asr_id),FALSE,TRUE) AS Has
					FROM  ".$this->amis_db.".amis_assess_form
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
					LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_dfp_id = dfp_id
					WHERE dfp_year = ? AND dfp_tm_id = ?
					GROUP BY dfp_id
					ORDER BY dfp_id desc";
			//echo $sql;
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
	}
	//End getPeriodAll

	/*
	* getAssessform
	* Get assess form
	* @input	-
	* @output	Show assess form
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAssessform() {
			$sql = "SELECT *, CONCAT(amis_assess_form.af_name,' ',amis_assess_form.af_topic) AS afName FROM ".$this->amis_db.".amis_assess_form
			LEFT JOIN ".$this->amis_db.".ami2sr_defind_period  ON af_id = dfp_af_id
			WHERE af_id = ? AND dfp_id = ?";
			$query = $this->db->query($sql, array($this->af_id, $this->dfpId));
			return $query;
		}

	/*
	* CheckAsssesor
	* Round of the seminar
	* @input	year
	* @output	round of year
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function CheckAsssesor() {
			$sql = "SELECT * FROM  ".$this->amis_db.".amis_assess_form
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
					WHERE dfp_id NOT IN (SELECT asr_dfp_id FROM ".$this->amis_db.".ami2sr_assessor) ";
			$query = $this->db->query($sql);
			return $query;
	}
	
	/*
	* CheckAsssesor2
	* Round of the seminar
	* @input	year
	* @output	round of year
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function checkAsssesor2() {
		$sql = "SELECT * FROM  ".$this->amis_db.".ami2sr_defind_period
			INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_dfp_id = dfp_id
			WHERE dfp_af_id = ?";
		$query = $this->db->query($sql,array($this->dfp_af_id));
		//echo $this->db->last_query();
		//die;
		return (($query->num_rows()>0)?1:0);
	}

	/*
	* get_options
	* Get option detail
	* @input	-
	* @output	Show option detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		$opt = array();
		if ($optional=='y') $opt[''] = '-----���͡-----';
		foreach ($qry->result() as $row) {
			$opt[$row->dfp_id] = $row->dfp_year."/".$row->dfp_tm_id." ".$row->dfp_date_start."-".$row->dfp_date_end;
		}
		return $opt;
	}

	/*
	* get_date
	* Get date detail
	* @input	-
	* @output	Show date detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_date($year) {
			$sql = "SELECT ss_id,ss_date,ss_year
			FROM ".$this->sam_db.".`sms_session`
			WHERE ss_year = '".$year."'
			ORDER BY ss_date DESC";
			$query = $this->db->query($sql);
			// echo "<pre>";
		 // print_r ($query->result());
		 // echo "</pre>";
			return $query;
	}

	/*
	* get_doption
	* Get date option detail
	* @input	-
	* @output	Show date option detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_doption($optional='y') {
	$sql = "SELECT ss_id,ss_date,ss_year FROM
	".$this->sam_db.".`sms_session` ";
	$query = $this->db->query($sql); $opt = array(); if ($optional=='y') $opt[''] = '';
	foreach ($query->result() as $row) { $opt[$row->ss_id] = $row->ss_date; }
	return $opt; }

	/*
	* get_year
	* Get year detail
	* @input	-
	* @output	Show year detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_year() {
		$sql = "SELECT ss_id,MAX(ss_year) as ss_year FROM ".$this->sam_db.".".$this->config->item("prefix_db")."session ";
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		 // echo "<pre>";
		 // print_r ($query->result());
		 // echo "</pre>";
		return $query;
	}

	/*
	* get_yoption
	* Get year option detail
	* @input	-
	* @output	Show year option detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_yoption($optional='y'){
		$sql = "SELECT ss_id,ss_year FROM ".$this->sam_db.".`sms_session` GROUP BY `ss_year` ";
		$query = $this->db->query($sql);

		$opt = array();
		if ($optional=='y') $opt[''] = '';
		foreach ($query->result() as $row) {
			$opt[$row->ss_year] = $row->ss_year;
		}
		return $opt;
	}

	/*
	* get_gpoption
	* Get group option detail
	* @input	-
	* @output	Show group option detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_gpoption($optional='y'){
		$sql = "SELECT ss_id,gp_id FROM ".$this->sam_db.".`sms_session`
				INNER JOIN ".$this->sam_db.".sms_group ON gp_id = gp_id
				GROUP BY `gp_id`  ";
		$query = $this->db->query($sql);

		$opt = array();
		if ($optional=='y') $opt[''] = '';
		foreach ($query->result() as $row) {
			$opt[$row->ss_id] = $row->gp_id;
		}
		return $opt;
	}

	/*
	* qryDfpWithAsr
	* Get query defind period
	* @input	-
	* @output	Show query defind period
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryDfpWithAsr() {
		$sql = "SELECT ami2sr_defind_period.*,amis_assess_form.*,ami2sr_assign.ag_id,ami2sr_assessor.asr_id FROM  ".$this->amis_db.".ami2sr_defind_period
			INNER JOIN ".$this->amis_db.".amis_assess_form ON af_id = dfp_af_id
			LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_dfp_id = dfp_id
			LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_dfp_id = dfp_id
			GROUP BY dfp_id ORDER BY dfp_id DESC ";
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		return $query;
	}

	/*
	* editqryDfpWithAsr
	* Get query defind to edit
	* @input	-
	* @output	Show query defind to edit
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function editqryDfpWithAsr($rdfpID) {
		$sql = "SELECT dfp_id,dfp_date_start,dfp_date_end,dfp_date_close,dfp_year,dfp_flag,dfp_af_id,dfp_tc_id FROM  ".$this->amis_db.".ami2sr_defind_period
			WHERE dfp_id = '".$rdfpID."'
			";
		$query = $this->db->query($sql);
		// echo "<pre>";
		//  print_r ($query->result());
		//  echo "</pre>";
		return $query;
	}

	/*
	* qryCoByGp
	* Get query group
	* @input	-
	* @output	Show query group
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryCoByGp($dfpID=0){
		$sql = "SELECT * FROM ".$this->sam_db.".sms_group
					WHERE gp_id != 0 GROUP BY gp_master_name ORDER BY gp_master ASC";
		$query = $this->db->query($sql);
			// 		echo "<pre>";
		 // print_r ($query->result());
		 // echo "</pre>";
		return $query;
	}
	
	/*
	* qryCoByGp2
	* Get query group
	* @input	-
	* @output	Show query group
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryCoByGp2($dfpID=0){
		$sql = "SELECT * FROM ".$this->sam_db.".sms_group
				LEFT JOIN  ".$this->amis_db.".ami2sr_assign ON ag_co_id = gp_id
					WHERE gp_id = '".$dfpID."' GROUP BY gp_master_name ORDER BY gp_master ASC";
		$query = $this->db->query($sql);
			// 		echo "<pre>";
		 // print_r ($query->result());
		 // echo "</pre>";
		return $query;
	}
	/*
	* qryCoByAcYAndTm
	* Get query detail
	* @input	-
	* @output	Show query detail
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryCoByAcYAndTm($dfpID,$gpID){
		$sql = "SELECT * FROM ".$this->sam_db.".sms_group
					LEFT JOIN  ".$this->amis_db.".ami2sr_assign ON ag_co_id = gp_id
					WHERE ag_co_id = '".$gpID."' AND ag_dfp_id = '".$dfpID."' GROUP BY gp_master_name ORDER BY gp_master ASC";
		// $sql = "SELECT rg_Curriculum.curName,rg_CourseOpen.*,rg_Course.*,ami2sr_assign.ag_id FROM  ".$this->eregis_db.".rg_CourseOpen
				// INNER JOIN ".$this->eregis_db.".rg_Curriculum ON curId = coCurId
				// INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId
				// INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = coId
				// LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = coId AND ag_dfp_id = ?
			// WHERE coAcY = ? AND coTmId = ? GROUP BY coId ORDER BY crsName ASC, coSection ASC";
		$query = $this->db->query($sql);
			// 		echo "<pre>";
		 // print_r ($query->result());
		 // echo "</pre>";
		return $query;
	}
	/*
	* qryOr
	* Get detail of query 
	* @input	-
	* @output	Show detail of query
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryOr() {
		$sql = "SELECT * FROM ".$this->eregis_db.".co_organization
					INNER JOIN ".$this->eregis_db.".co_matching ON mc_or_id = or_id
					LEFT JOIN ".$this->eregis_db.".co_student ON mc_stu_id = stu_affairs_id
					LEFT JOIN  ".$this->eregis_db.".co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = mc_id AND ag_dfp_id = ?
					WHERE mc_st_id = 4
					AND stu_tc_id = ?
					GROUP BY or_id
					";

		// $sql = "SELECT rg_Curriculum.curName,rg_CourseOpen.*,rg_Course.*,ami2sr_assign.ag_id FROM  ".$this->eregis_db.".rg_CourseOpen
		// INNER JOIN ".$this->eregis_db.".rg_Curriculum ON curId = coCurId
		// INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId
		// INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = coId
		// LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = coId AND ag_dfp_id = ?
		// WHERE coAcY = ? AND coTmId = ? GROUP BY coId ORDER BY crsName ASC, coSection ASC";
		$query = $this->db->query($sql,array($this->dfp_id, $this->dfp_tc_id));
		//echo $this->db->last_query();
		return $query;
	}
	//End qryOr
	
	/*
	* qryCoByAcYAndTmAndNullRm
	* Get query database
	* @input	-
	* @output	Show query database
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryCoByAcYAndTmAndNullRm() {
		$sql = "SELECT rg_Curriculum.curName,rg_CourseOpen.*,rg_Course.*,ami2sr_assign.ag_id FROM  ".$this->eregis_db.".rg_CourseOpen
				INNER JOIN ".$this->eregis_db.".rg_Curriculum ON curId = coCurId
				INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId
				INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = coId

				LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = coId AND ag_dfp_id = ?
			WHERE coAcY = ? AND coTmId = ? AND ISNULL(ttRmId) GROUP BY coId ORDER BY crsName ASC, coSection ASC";
		$query = $this->db->query($sql,array($this->dfp_id, $this->dfp_year, $this->dfp_tm_id));
		//echo $this->db->last_query();
		return $query;
	}
	//End qryCoByAcYAndTmAndNullRm
	
	/*
}	* getAllDfpByStd
	* Get all assess form
	* @input	-
	* @output	Show all assess form
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAllDfpByStd(){
		$sql = "SELECT af.*,dfp.*,ag.*,asr.asr_id

				FROM ".$this->amis_db.".amis_assess_form AS af
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period AS dfp ON dfp_af_id = af_id
					INNER JOIN ".$this->amis_db.".ami2sr_assign AS ag ON ag_dfp_id = dfp_id
					JOIN ".$this->eregis_db.".rg_Student AS std ON stdCode = ?
					LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr ON asr_dfp_id = dfp_id AND
																			asr_std_id = stdId
				WHERE
					IF(dfp_pre_assess = 1,
						CURDATE() BETWEEN dfp_date_start AND dfp_date_close,
						NOW() >
							CASE dfp_flag
								WHEN '6'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId ORDER BY ttCoId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id
											GROUP BY coId)
								WHEN '8'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId,ttPrsId ORDER BY ttCoId ASC,ttPrsId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id AND tt.ttPrsId = ag_prs_id
											GROUP BY tt.ttPrsId)
								WHEN '9'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId,CONCAT(ttEtpMepId,ttEtpSepId) ORDER BY ttCoId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id AND tt.ttEtpMepId = ag_mep_id AND tt.ttEtpSepId = ag_sep_id
											GROUP BY coId)
								ELSE FALSE
							END
						AND CURDATE() <= dfp_date_close
					) AND
				CASE dfp_flag
					WHEN '2'
						THEN
							stdSyId = ag_ssm_sy_id
					WHEN '3'
						THEN
							stdCurId = ag_cur_id AND stdSyId = ag_ssm_sy_id
					WHEN '6'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE rdstdId = stdId AND rdCoId = ag_co_id
									   GROUP BY rdStdId)),FALSE,TRUE)
					WHEN '8'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE rdstdId = stdId AND rdCoId = ag_co_id AND
															ttPrsId = ag_prs_id
									   GROUP BY rdStdId)),FALSE,TRUE)
					WHEN '9'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE ISNULL(ttRmId) AND rdstdId = stdId AND rdCoId = ag_co_id AND
															  ttEtpMepId = ag_mep_id AND ttEtpSepId = ag_sep_id
										GROUP BY rdStdId)),FALSE,TRUE)
					ELSE FALSE
				END
				GROUP BY ag_id ORDER BY dfp_flag ASC, dfp_date_end ASC";
		$query = $this->db->query($sql,array($this->stdCode));
		//echo $this->db->last_query();
		return $query;
	}
	//End getAllDfpByStd
	
	/*
}	* forceAssess
	* Get force assess 
	* @input	-
	* @output	Show force assess
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	public function forceAssess($acY="2557", $tmId='1', $stdCode=""){
		$sql = "SELECT std.stdId, GROUP_CONCAT(DISTINCT ag_id) AS allAgId, GROUP_CONCAT(DISTINCT asr_id) allAsrId

				FROM ".$this->amis_db.".amis_assess_form AS af
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period AS dfp ON dfp_af_id = af_id
					INNER JOIN ".$this->amis_db.".ami2sr_assign AS ag ON ag_dfp_id = dfp_id
					INNER JOIN ".$this->eregis_db.".rg_Student AS std ON stdCurId = ag_cur_id
					LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr ON asr_dfp_id = dfp_id AND asr_std_id = stdId
				WHERE stdCode = ? AND dfp_year = ? AND dfp_tm_id = ? AND
					IF(dfp_pre_assess = 1,
						CURDATE() BETWEEN dfp_date_start AND dfp_date_close,
						NOW() >
							CASE dfp_flag
								WHEN '6'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId ORDER BY ttCoId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id
											GROUP BY coId)
								WHEN '8'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId,ttPrsId ORDER BY ttCoId ASC,ttPrsId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id AND tt.ttPrsId = ag_prs_id
											GROUP BY tt.ttPrsId)
								WHEN '9'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable
													GROUP BY ttCoId,CONCAT(ttEtpMepId,ttEtpSepId) ORDER BY ttCoId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id AND tt.ttEtpMepId = ag_mep_id AND tt.ttEtpSepId = ag_sep_id
											GROUP BY coId)
								ELSE FALSE
							END
						AND CURDATE() <= dfp_date_close
					) AND
				CASE dfp_flag
					WHEN '2'
						THEN
							stdSyId = ag_ssm_sy_id
					WHEN '3'
						THEN
							stdCurId = ag_cur_id AND stdSyId = ag_ssm_sy_id
					WHEN '6'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE rdstdId = stdId AND rdCoId = ag_co_id
									   GROUP BY rdStdId)),FALSE,TRUE)
					WHEN '8'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE rdstdId = stdId AND rdCoId = ag_co_id AND
															ttPrsId = ag_prs_id
									   GROUP BY rdStdId)),FALSE,TRUE)
					WHEN '9'
						THEN
							IF(ISNULL((SELECT rdStdId FROM ".$this->eregis_db.".rg_RegistDetails
												INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = rdCoId
												WHERE ISNULL(ttRmId) AND rdstdId = stdId AND rdCoId = ag_co_id AND
															  ttEtpMepId = ag_mep_id AND ttEtpSepId = ag_sep_id
										GROUP BY rdStdId)),FALSE,TRUE)
					ELSE FALSE
				END
				GROUP BY stdId";
		$query = $this->db->query($sql, array($stdCode, $acY, $tmId));
		//echo $this->db->last_query();

		//return $query;
		if($query->num_rows() > 0){
			$row = $query->row();
			$numOpenAssessform = count(explode(',', $row->allAgId));//
			$numDone = count(explode(',', $row->allAsrId));//
			return (($numOpenAssessform == $numDone)?1:0);
		}else{
			return 1;
		}
	}
	/*
	* qryAllDfpForCalendar
	* Get query all define period for calender
	* @input	-
	* @output	Show query all define period for calender
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryAllDfpForCalendar() {
		$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_defind_period
						LEFT JOIN ".$this->amis_db.".amis_assess_form ON af_id = dfp_af_id
				WHERE dfp_pre_assess = '1' GROUP BY dfp_id ORDER BY dfp_date_start ASC, dfp_date_end ASC ";
		$query = $this->db->query($sql);

		$opt = array();
		foreach ($query->result() as $row) {
			$opt[$row->dfp_id] = $row;
			//$opt[$row->dfp_id] = $row->af_topic."-".$row->dfp_date_start."-".$row->dfp_date_end;
		}
		//print_r($opt);
		return $opt;
	}
	//End qryAllDfpForCalendar
	
	/*
	* selete_stu
	* Get person
	* @input	-
	* @output	Show person
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function selete_stu(){
		$sql = "SELECT ps_name FROM ".$this->amis_db.".sms_person
				WHERE ps_datetime = '2016'
				";
		$query = $this->db->query($sql);
		return $query;
	}
	//End select_stu
	
	/*
	* getassess_form
	* Get assess form
	* @input	-
	* @output	Show assess form
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function getassess_form(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form
				";
			$query = $this->db->query($sql);
		return $query;
	}
	//End getassessform

	/*
	* getround_form
	* Get round form
	* @input	-
	* @output	Show round form
	* @author	Patipan, Wanichaya
	* @Create Date 2562-02-07
	*/
	function getround_form(){
		$sql = "SELECT * FROM ".$this->amis_db.".sms_session
				";
			$query = $this->db->query($sql);
		return $query;
	}
} // end class M_ami2sr_defind_period
?>
