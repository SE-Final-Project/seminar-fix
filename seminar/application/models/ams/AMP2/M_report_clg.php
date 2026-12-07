<?php
include_once("amis_model.php");

class M_report_clg extends Amis_model {	

	public $year;
	public $term;
	public $flag;
	public $af_id;
	public $dfp_id;
	/*public $curId;
	public $prsId;
	public $defineId;
	public $assId;
	public $qt_id;
	public $sa_id;
	public $tchId;*/
	
	function __construct() {
		parent::__construct();
	}
	public function getAfDfpFlag(){
		$sql = 
			"SELECT *
			FROM ".$this->amis_db.".amis_assess_form  
			INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
			WHERE dfp_flag = ? AND dfp_year = ? AND dfp_tm_id = ? 
			ORDER BY af_id,dfp_id";
		$query = $this->db->query($sql, array($this->flag,$this->year, $this->term));
		//echo $this->db->last_query();
		return $query;
	}
	public function getDetailAfDfpFlag($dfp_id) {
		$cond = '';
		$cond.= ($dfp_id!='%')? " AND dfp_id = $dfp_id" : '' ;
		$sql = 
			"SELECT *
			FROM ".$this->amis_db.".amis_assess_form  
			INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
			WHERE dfp_flag = ? AND dfp_year = ? AND dfp_tm_id = ? AND af_id = ? $cond
			ORDER BY af_id,dfp_id";
		$query = $this->db->query($sql, array($this->flag,$this->year, $this->term, $this->af_id));
		//echo $this->db->last_query();
		return $query;
	}
	public function qrySmdtRadio() {
		$sql = "SELECT *,GROUP_CONCAT(smdt_id) AS smdtGroup FROM ".$this->amis_db.".amis_section_modelType 
				INNER JOIN ".$this->amis_db.".amis_section_all ON sa_id = smdt_sa_id
				WHERE smdt_mdt_id = '1' AND smdt_af_id = ? 
				GROUP BY smdt_id ORDER BY sa_seq ASC, smdt_seq ASC";
				
		$query = $this->db->query($sql, array($this->af_id));
		//echo $this->db->last_query();
		return $query;
	}
	public function qryTTAvgTTSdBySmdt($con){
		$sql = "SELECT prs.prsId, AVG(rs.avg) AS avgTT, STDDEV(rs.sd) AS sdTT ,
					GROUP_CONCAT(CONCAT(crsCode,
									'(',CAST(rs.avg AS DECIMAL(5, 2)),',',
										CAST(rs.sd AS DECIMAL(5, 2)),')'
					)) AS crsAvgSDgroup
				FROM ".$this->eregis_db.".rg_Person AS prs 
				LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs.prsCode 
				LEFT JOIN ( SELECT *, AVG(rs_result) AS avg, STDDEV(rs_result) AS sd FROM amis_28.ami2sr_result_radio 
								INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
						   WHERE NOT ISNULL(asr_prs_id) AND rs_smdt_id IN ($con) 
						   GROUP BY asr_prs_id ) AS rs ON rs.asr_prs_id = prsId 
				LEFT JOIN ".$this->eregis_db.".rg_Course AS crs ON crsId = rs.asr_crs_id
				GROUP BY prs.prsId";
				
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		return $query;
	}
	//การแปลผลค่าเฉลี่ยภาพรวมทั้งหมด
	public function qrySumAvgSumSdBySmdt($year, $dfpId="%", $flag="", $con, $rbId, $curId=""){
		$sql = "SELECT rs.*, rbd_name, rs.avg
				FROM ".$this->amis_db.".amis_section_modelType AS smdt
				INNER JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = smdt_rb_id
				INNER JOIN (SELECT AVG(rs_result) AS avg, STDDEV(rs_result) AS sd
							  FROM ".$this->amis_db.".ami2sr_result_radio 
								INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
								INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_id = asr_dfp_id							
								WHERE dfp_year = ? ".(($dfpId=="%")?"":"AND dfp_id = '$dfpId' ")."
														AND dfp_flag = ? 
														AND rs_smdt_id IN ($con)
														AND asr_cur_id = ?
							) AS rs ON rs.avg BETWEEN rbd_min AND rbd_max
				WHERE smdt_rb_id = ?
				GROUP BY smdt_rb_id";
		$query = $this->db->query($sql,array($year, $flag, $curId, $rbId));
		//echo $this->db->last_query()."<br><br>";
		return $query;
	}
	//การแปลผลค่าเฉลี่ยภาพรวมทั้งหมด
	
	//ผลประเมินภาพรวมอาจารย์ทั้งวิทยาลัย
	public function qryTeacherPersonOverall(){
		$sql = "SELECT prs.prsId,
						IF(ISNULL(prs.prsCode),prs.prsfName,ps.fName) AS fName, 
						IF(ISNULL(prs.prsCode),prs.prslName,ps.lName) AS lName
			FROM ".$this->eregis_db.".rg_Person AS prs
			LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs.prsCode
			GROUP BY prs.prsId";
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		return $query;
	}
	public function qryPrsAvgSdBySmdt($year, $dfpId="%", $con, $rbId){
		$sql = "SELECT prs.prsId, rs.avg, rs.sd, 
						IF(ISNULL(rbd_name), '-', rbd_name) AS rbd_name
			FROM ".$this->eregis_db.".rg_Person AS prs 
			LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs.prsCode 
			LEFT JOIN ( SELECT *, AVG(rs_result) AS avg, STDDEV(rs_result) AS sd 
						FROM ".$this->amis_db.".ami2sr_result_radio
							INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
							INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_id = asr_dfp_id
						WHERE dfp_year = ? ".(($dfpId=="%")?"":"AND dfp_id = '$dfpId' ")."AND dfp_flag = '8' AND rs_smdt_id IN ($con)
						GROUP BY asr_prs_id ) AS rs ON rs.asr_prs_id = prsId
			LEFT JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = rs.rs_smdt_id
			LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = smdt_rb_id AND rbd_rb_id = ?
																	AND rs.avg BETWEEN rbd_min AND rbd_max
			GROUP BY prs.prsId";
		$query = $this->db->query($sql,array($year, $rbId));
		//echo $this->db->last_query()."<br><br>";
		return $query;
	}
	//ผลประเมินภาพรวมอาจารย์ทั้งวิทยาลัย
	
	//ผลประเมินภาพรวมรายวิชาทั้งวิทยาลัย
	public function qryCurriculumWithNumCourse(){
		$sql = "SELECT cur.*, COUNT(DISTINCT coCrsId) AS nCo FROM ".$this->eregis_db.".rg_Curriculum AS cur
				LEFT JOIN ".$this->eregis_db.".rg_CourseOpen ON coCurId = curId
				GROUP BY curId 
				HAVING COUNT(DISTINCT coCrsId) > 0
				ORDER BY curId DESC";
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		return $query;
	}
	public function qryCourseOverall(){
		$sql = "SELECT * FROM ".$this->eregis_db.".rg_CourseOpen 
				INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId
				GROUP BY crsId,coCurId ORDER BY coCurId DESC, crsName ASC";
		$query = $this->db->query($sql);
		//echo $this->db->last_query();
		return $query;
	}
	public function qryCrsAvgSdBySmdt($year, $dfpId, $con, $rbId, $curId){
		$sql = "SELECT crs.crsId, rs.avg, rs.sd, 
						IF(ISNULL(rbd_name), '-', rbd_name) AS rbd_name
			FROM ".$this->eregis_db.".rg_CourseOpen AS co 
			INNER JOIN ".$this->eregis_db.".rg_Course AS crs ON crsId = coCrsId
			
			LEFT JOIN ( SELECT *, AVG(rs_result) AS avg, STDDEV(rs_result) AS sd 
						FROM ".$this->amis_db.".ami2sr_result_radio
							INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
							INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_id = asr_dfp_id
						WHERE dfp_year = ? ".(($dfpId=="%")?"":"AND dfp_id = '$dfpId' ")."AND dfp_flag = '6' AND rs_smdt_id IN ($con)
						GROUP BY asr_crs_id ) AS rs ON rs.asr_crs_id = crsId
			LEFT JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = rs.rs_smdt_id
			LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = smdt_rb_id AND rbd_rb_id = ?
																	AND rs.avg BETWEEN rbd_min AND rbd_max
			WHERE coCurId = ?
			GROUP BY crsId,coCurId ORDER BY coCurId DESC, crsName ASC";
		$query = $this->db->query($sql,array($year, $rbId, $curId));
		//echo $this->db->last_query()."<br><br>";
		return $query;
	}
	//ผลประเมินภาพรวมรายวิชาทั้งวิทยาลัย
}
?>