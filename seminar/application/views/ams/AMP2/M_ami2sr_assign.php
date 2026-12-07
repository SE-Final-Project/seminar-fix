<?php

include_once("Da_ami2sr_assign.php");

class M_ami2sr_assign extends Da_ami2sr_assign {

	public $year;
	public $term;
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
				FROM ami2sr_assign 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;	
	}
	

	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	function qryPsByCo(){
		$sql = "SELECT prsId,
					IF(ISNULL(pf.prefixName),'อาจารย์',pf.prefixName) AS prefixName, 
					IF(ISNULL(prs.prsfName),ps.fName,prs.prsfName) AS fName, 
					IF(ISNULL(prs.prslName),ps.lName,prs.prslName) AS lName,
					co.*,ag.ag_id

				FROM ".$this->eregis_db.".rg_CourseOpen AS co 
				INNER JOIN ".$this->eregis_db.".rg_TimeTable AS tt ON ttCoId = coId 
				LEFT JOIN ".$this->eregis_db.".rg_Person AS prs ON prs.prsId = ttPrsId 
				LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs.prsCode 
				LEFT JOIN ".$this->people_db.".Prefix AS pf ON pf.prefixId = ps.prefixId 
				LEFT JOIN ".$this->amis_db.".ami2sr_assign as ag ON ag.ag_prs_id = prsId
																	AND ag_dfp_id = ?
				WHERE ttCoId = ? 
			GROUP BY prs.prsId ORDER BY ttPrsId ASC";
		
		$query = $this->db->query($sql, array($this->ag_dfp_id, $this->ag_co_id));
		//echo $this->db->last_query();
		return $query;
    }
	function qrySy() {
		$sql = " SELECT rg_StudyYear.*,ami2sr_assign.ag_id FROM ".$this->eregis_db.".rg_StudentSummary
				INNER JOIN ".$this->eregis_db.".rg_StudyYear ON syId = ssmSyId
				LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_ssm_sy_id = syId AND ag_dfp_id = ?
				WHERE ssmAcY = ? AND ssmTmId = ? 
				GROUP BY syId ORDER BY syCode ";
		$query = $this->db->query($sql,array($this->ag_dfp_id, $this->year, $this->term));
		//echo $this->db->last_query();
		return $query;
	}
	function qryEtpByCo() {
		$sql = "  SELECT * FROM ".$this->eregis_db.".rg_TimeTable 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coId = ttCoId 
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace ON mepId = ttEtpMepId
					INNER JOIN ".$this->eregis_db.".rg_SubExternalPlace ON sepId = ttEtpSepId 
					
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = ttCoId AND 
													ag_mep_id = ttEtpMepId AND 
													ag_sep_id = ttEtpSepId AND 
													ag_dfp_id = ? 
					WHERE ISNULL(ttRmId) AND ttCoId = ? 
				GROUP BY ttEtpMepId,ttEtpSepId ORDER BY ttId ASC, mepId ASC, sepId ASC ";
				
		$query = $this->db->query($sql,array($this->ag_dfp_id, $this->ag_co_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	function qryWdByCo() {
		$sql = "SELECT * FROM ".$this->eregis_db.".rg_TimeTable
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coId = ttCoId
				INNER JOIN ".$this->eregis_db.".rg_WeekDate ON wdAcYWeekNo = ttWdAcYWeekNo AND 
															coAcY = wdAcY AND 
															wdTmId = coTmId AND
															wdCurId = coCurId AND 
															wdSyId = coSyId
				INNER JOIN ".$this->eregis_db.".rg_Day ON dyId = ttDyId
				LEFT JOIN ".$this->amis_db.".ami2sr_assign ON  ag_tt_id = ttId AND ag_dfp_id = ?

				WHERE coId = ?
				GROUP BY ttId ORDER BY ttCoId ASC, ttWdAcYWeekNo ASC, ttDyId ASC ";
				
		$query = $this->db->query($sql,array($this->ag_dfp_id, $this->ag_co_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	function qryCurByAcYAndTm() {
		$sql = "SELECT rg_Curriculum.*,
					GROUP_CONCAT(DISTINCT rgSyId) AS groupSyId,
					GROUP_CONCAT(DISTINCT ag_ssm_sy_id) AS selectSyId 
				FROM ".$this->eregis_db.".rg_Curriculum 
				INNER JOIN ".$this->eregis_db.".rg_Regist ON rgCurId = curId
				LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_cur_id = curId AND ag_ssm_sy_id = rgSyId AND ag_dfp_id = ?

				WHERE rgAcY = ? AND rgTmId = ?

				GROUP BY curId ORDER BY curId ASC ";
				
		$query = $this->db->query($sql,array($this->ag_dfp_id, $this->year, $this->term));
		//echo $this->db->last_query();
		return $query;
	}
	function qryCrsCurInAg(){
		$sql = "SELECT curId, curName
				FROM ".$this->amis_db.".ami2sr_assign
				INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = ag_crs_id
				INNER JOIN ".$this->eregis_db.".rg_Curriculum ON curId = ag_cur_id
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coCrsId = crsId AND coCurId = curId
				WHERE coAcY = ? AND coTmId = ? AND crsId = ?
				GROUP BY curId ORDER BY curId DESC";
		$query = $this->db->query($sql,array($this->year, $this->term, $this->ag_crs_id));
		//echo $this->db->last_query();
		return $query;
	}
	function qryAfByCrs($flag=""){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
				INNER JOIN ".$this->amis_db.".ami2sr_assign ON ag_dfp_id = dfp_id
				WHERE dfp_flag = ? AND dfp_year = ? AND dfp_tm_id = ? AND ag_crs_id = ? 

				GROUP BY dfp_id ORDER BY dfp_date_start DESC, dfp_date_end DESC, dfp_date_close DESC ";
		$query = $this->db->query($sql,array($flag, $this->year, $this->term, $this->ag_crs_id));
		//echo $this->db->last_query();
		return $query;
	}
	
} // end class M_ami2sr_assign
?>