<?php
	include_once("da_stu_listassess_0.php");

	class M_stu_listassess_0 extends Da_stu_listassess_0 {	
		function __construct() {
			parent::__construct();
		}

		function getPeriod($stdCode) {
			$sql = "SELECT *,
					DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,
					DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END 
					
					FROM ".$this->amis_db.".amis_assess_form

					INNER JOIN ".$this->amis_db.".ami2sr_defind_period
					ON af_id = dfp_af_id

					INNER JOIN ".$this->eregis_db.".rg_RegistDetails
					ON dfp_year = rdAcY
					AND dfp_tm_id = rdTmId
					
					INNER JOIN ".$this->eregis_db.".rg_Student
					ON rdStdId = stdId

					
					WHERE dfp_flag = 0 AND stdCode = ? AND
					( CURDATE() BETWEEN dfp_date_start AND dfp_date_end ) 
					GROUP BY af_id
					ORDER BY dfp_year ASC,dfp_date_start ASC 
					
			";
			$query = $this->db->query($sql,array($stdCode));
			return $query;
		}

		function getCrs($user,$dfp_id, $dfp_year, $dfp_tm){
			$sql = "SELECT * 
				FROM ".$this->eregis_db.".rg_Course

				INNER JOIN ".$this->eregis_db.".rg_CourseOpen
				ON crsId = coCrsId

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails
				ON coId = rdCoId

				INNER JOIN ".$this->eregis_db.".rg_TimeTable
				ON rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student
				ON rdStdId = stdId

				WHERE stdCode = '".$user."'
				AND rdAcY = '".$dfp_year."'
				AND rdTmId = '".$dfp_tm."'
				GROUP BY crsId";
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll($stdCode, $coId, $dfp_id){
			$sql ="SELECT * 
				FROM ".$this->eregis_db.".rg_Course

				INNER JOIN ".$this->eregis_db.".rg_CourseOpen
				ON crsId = coCrsId

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails
				ON coId = rdCoId

				INNER JOIN ".$this->eregis_db.".rg_TimeTable
				ON rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student
				ON rdStdId = stdId

				INNER JOIN ".$this->eregis_db.".rg_Person 
				ON  ttPrsId = prsId

				LEFT  JOIN ".$this->pe_db.".Person 
				ON prsUsId = personId

				LEFT JOIN ".$this->pe_db.".Prefix 
				ON Person.prefixId = Prefix.prefixId

				LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
				ON  asr_dfp_id = '".$dfp_id."'
				AND coId = asr_co_id
				AND asr_std_id = stdId
				AND asr_prs_id = ttPrsId	

				WHERE stdCode = ? AND ttCoId = ? 
				GROUP BY ttPrsId";
			//echo $sql;die;
			$query = $this->db->query($sql,array($stdCode, $coId));
			return $query;
		}


		function getByData($user,$ag_id){

			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign 
			
				INNER JOIN ".$this->eregis_db.".rg_Regist 
				ON rgSyId = ag_ssm_sy_id

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rgStdId

				LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
				ON asr_ag_id = ag_id 
				AND asr_dfp_id = ag_dfp_id

				WHERE ISNULL(ag_cur_id) AND ag_id = ? AND stdCode = ? 

				GROUP BY ag_id";
				
			$query = $this->db->query($sql,array($ag_id, $user));
			return $query;
		}

		function getRubric($af_id){
			$sql = "SELECT * FROM 
				".$this->amis_db.".amis_assess_form
				LEFT JOIN ".$this->amis_db.".amis_section_all
				ON af_id = sa_af_id
				LEFT JOIN ".$this->amis_db.".amis_section_modelType
				ON sa_id = smdt_sa_id
				LEFT JOIN ".$this->amis_db.".amis_rubric
				ON smdt_rb_id = rb_id
				LEFT JOIN ".$this->amis_db.".amis_rubric_detail
				ON rb_id = rbd_rb_id
				WHERE af_id = ?
			";
			$query = $this->db->query($sql, array($af_id));
			return $query ;
		
		}
		function getScor($af_id){
			$sql="SELECT * FROM 
				".$this->amis_db.".amis_assess_form
				LEFT JOIN ".$this->amis_db.".amis_section_all
				ON af_id = sa_af_id
				LEFT JOIN ".$this->amis_db.".amis_section_modelType
				ON sa_id = smdt_sa_id
				LEFT JOIN ".$this->amis_db.".amis_section_scoring
				ON smdt_ss_id = ss_id
				LEFT JOIN ".$this->amis_db.".amis_scoring_rubric
				ON ss_id = srb_ss_id
				WHERE af_id = ?
			";
			$query = $this->db->query($sql, array($af_id));
			return $query ;
			
		}

	}
?>