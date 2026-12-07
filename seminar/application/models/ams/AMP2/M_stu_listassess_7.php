<?php
	include_once("da_stu_listassess_7.php");

	class M_stu_listassess_7 extends Da_stu_listassess_7 {	
		function __construct() {
			parent::__construct();
		}
		
		function getPeriod($stdCode){
			$sql = "SELECT *,
					DATE_FORMAT(ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,							   
					DATE_FORMAT(ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END 
				FROM ".$this->amis_db.".amis_assess_form
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
				INNER JOIN ".$this->amis_db.".ami2sr_assign ON ag_dfp_id = dfp_id

				INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = ag_co_id
				INNER JOIN ".$this->eregis_db.".rg_RegistDetails ON rdCoId = ag_co_id AND rdCoId = ttCoId
				INNER JOIN ".$this->eregis_db.".rg_Student ON stdId = rdStdId
				
				WHERE stdCode = ? AND dfp_flag = 7 AND ISNULL(ag_prs_id) 
					AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end OR CURDATE() IN (dfp_date_start,dfp_date_end))
				GROUP BY af_id";
				
			$query = $this->db->query($sql,array($stdCode));
			return $query;

		}
		function getCrs($stdCode="", $dfp_id=""){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_Course
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coCrsId = crsId
				INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttCoId = coId

				INNER JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = coId AND ag_co_id = ttCoId
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_id = ag_dfp_id
				INNER JOIN ".$this->amis_db.".amis_assess_form ON af_id = dfp_af_id
				
				INNER JOIN ".$this->eregis_db.".rg_RegistDetails ON rdCoId = ag_co_id AND rdCoId = ttCoId
				INNER JOIN ".$this->eregis_db.".rg_Student ON stdId = rdStdId

				WHERE stdCode = ? 
				AND dfp_id = ? 
				AND dfp_flag = 7  
					AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end OR CURDATE() IN (dfp_date_start,dfp_date_end))
				GROUP BY coId";
			echo $sql;
			$query = $this->db->query($sql,array($stdCode, $dfp_id));
			return $query;

		}
		function getAll($stdCode,$coId,$dfp_id){
			$sql = " SELECT * FROM ".$this->eregis_db.".rg_TimeTable
				INNER JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = ttCoId AND ag_tt_id = ttId
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_id = ag_dfp_id
				INNER JOIN ".$this->amis_db.".amis_assess_form ON af_id = dfp_af_id

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails ON rdCoId = ag_co_id
				INNER JOIN ".$this->eregis_db.".rg_Student ON stdId = rdStdId

				INNER JOIN ".$this->eregis_db.".rg_WeekDate ON wdAcYWeekNo = ttWdAcYWeekNo AND wdCurId = ag_cur_id AND wdTmId = dfp_tm_id AND wdAcY = dfp_year

				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ami2sr_assessor.asr_std_id = rg_Student.stdId AND ami2sr_assessor.asr_ag_id = ami2sr_assign.ag_id

				WHERE stdCode = ? AND ttCoId = ? 
				AND dfp_id = ?
				AND dfp_flag = 7 AND ISNULL(ag_prs_id)
					AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end OR CURDATE() IN (dfp_date_start,dfp_date_end))

				GROUP BY ttId ";
			
			$query = $this->db->query($sql,array($stdCode, $coId, $dfp_id));
			return $query;
		}

		function getByData($user,$ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_assign 
			    LEFT JOIN ".$this->eregis_db.".rg_CourseOpen ON ".$this->amis_db.".ami2sr_assign.ag_co_id = ".$this->eregis_db.".rg_CourseOpen.coId 
			    LEFT JOIN ".$this->eregis_db.".rg_Course ON ".$this->eregis_db.".rg_CourseOpen.coCrsId = ".$this->eregis_db.".rg_Course.crsId 
			    LEFT JOIN ".$this->eregis_db.".rg_RegistDetails ON ".$this->eregis_db.".rg_CourseOpen.coId = ".$this->eregis_db.".rg_RegistDetails.rdCoId 
			    LEFT JOIN ".$this->eregis_db.".rg_Student ON ".$this->eregis_db.".rg_RegistDetails.rdStdId = ".$this->eregis_db.".rg_Student.stdId 
			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON ".$this->amis_db.".ami2sr_assign.ag_dfp_id = ".$this->amis_db.".ami2sr_assessor.asr_dfp_id
			    AND ".$this->amis_db.".ami2sr_assign.ag_co_id = ".$this->amis_db.".ami2sr_assessor.asr_co_id
			    AND ".$this->amis_db.".ami2sr_assign.ag_id = ".$this->amis_db.".ami2sr_assessor.asr_ag_id
			    WHERE ".$this->eregis_db.".rg_Student.stdCode = '".$user."'
                AND ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'
                GROUP BY ".$this->eregis_db.".rg_Student.stdCode	
                
			";
			$query = $this->db->query($sql);
			return $query;
		}

		function getAssess($ag_id){
			//echo $dfp_id;
			$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all
				JOIN ".$this->amis_db.".amis_rubric 
				ON ".$this->amis_db.".amis_section_all.sa_rb_id = ".$this->amis_db.".amis_rubric.rb_id
				JOIN ".$this->amis_db.".amis_rubric_detail
				ON ".$this->amis_db.".amis_rubric.rb_id = ".$this->amis_db.".amis_rubric_detail.rbd_rb_id
				JOIN ".$this->amis_db.".amis_model_type
				ON ".$this->amis_db.".amis_section_all.sa_mdt_id = ".$this->amis_db.".amis_model_type.mdt_id
				JOIN ".$this->amis_db.".amis_model
				ON ".$this->amis_db.".amis_section_all.sa_md_id = ".$this->amis_db.".amis_model.md_id
				JOIN ".$this->amis_db.".amis_section_scoring
				ON ".$this->amis_db.".amis_section_all.sa_ss_id = ".$this->amis_db.".amis_section_scoring.ss_id
				JOIN ".$this->amis_db.".amis_scoring_rubric
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_scoring_rubric.srb_ss_id
				JOIN ".$this->amis_db.".amis_question
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_question.qt_ss_id
				JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				JOIN ".$this->amis_db.".amis_text_section
				ON ".$this->amis_db.".amis_assess_form.af_ts_id = ".$this->amis_db.".amis_text_section.ts_id
				JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'
				ORDER BY ".$this->amis_db.".amis_section_all.sa_seq ASC ";
			$query = $this->db->query($sql);
			return $query;
		}

		function getSecAll($ag_id){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_all
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				RIGHT JOIN ".$this->amis_db.".amis_text_section
				ON ".$this->amis_db.".amis_assess_form.af_ts_id = ".$this->amis_db.".amis_text_section.ts_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id

				LEFT JOIN ".$this->amis_db.".amis_model
				ON sa_md_id = md_id
				
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'
				ORDER BY sa_seq";
			$query = $this->db->query($sql);
			return $query;
		}
		function getSecAllbyModelType($ag_id,$mdtId){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_all
				JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				JOIN ".$this->amis_db.".amis_text_section
				ON ".$this->amis_db.".amis_assess_form.af_ts_id = ".$this->amis_db.".amis_text_section.ts_id
				JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'
				AND ".$this->amis_db.".amis_section_all.sa_mdt_id = '".$mdtId."'";
			$query = $this->db->query($sql);
			return $query;
		}
		/*function getRubric($ag_id){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_rubric
				JOIN ".$this->amis_db.".amis_rubric_detail
				ON ".$this->amis_db.".amis_rubric.rb_id = ".$this->amis_db.".amis_rubric_detail.rbd_rb_id
				JOIN ".$this->amis_db.".amis_section_all
				ON ".$this->amis_db.".amis_rubric.rb_id = ".$this->amis_db.".amis_section_all.sa_rb_id
				JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'";
			$query = $this->db->query($sql);
			return $query;
		}
		function getScor($ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_section_scoring
				RIGHT JOIN ".$this->amis_db.".amis_scoring_rubric
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_scoring_rubric.srb_ss_id
				RIGHT JOIN ".$this->amis_db.".amis_section_all
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_section_all.sa_ss_id
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'
				";
			$query = $this->db->query($sql);
			return $query;
		}*/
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
		function getMdTy($ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_model_type
				JOIN ".$this->amis_db.".amis_section_all
				ON ".$this->amis_db.".amis_model_type.mdt_id = ".$this->amis_db.".amis_section_all.sa_mdt_id
				JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'";
			$query = $this->db->query($sql);
			return $query;
		}
		function getModel($ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_model
				JOIN ".$this->amis_db.".amis_section_all
				ON ".$this->amis_db.".amis_model.md_id = ".$this->amis_db.".amis_section_all.sa_md_id
				JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				JOIN ".$this->amis_db.".ami2sr_defind_period
				ON ".$this->amis_db.".amis_assess_form.af_id = ".$this->amis_db.".ami2sr_defind_period.dfp_af_id
				JOIN ".$this->amis_db.".ami2sr_assign
				ON ".$this->amis_db.".ami2sr_defind_period.dfp_id = ".$this->amis_db.".ami2sr_assign.ag_dfp_id
				WHERE ".$this->amis_db.".ami2sr_assign.ag_id = '".$ag_id."'";
			$query = $this->db->query($sql);
			return $query;
		}
		function getQust($ag_id){

			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_question 
				RIGHT JOIN ".$this->amis_db.".amis_section_all
				ON qt_sa_id = sa_id
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON sa_af_id = af_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_defind_period
				ON af_id = dfp_af_id
				RIGHT JOIN ".$this->amis_db.".ami2sr_assign
				ON dfp_id = ag_dfp_id
				WHERE ag_id = '".$ag_id."'
				ORDER BY ".$this->amis_db.".amis_question.qt_seq ASC";
			
			$query = $this->db->query($sql);
			return $query;
		}
	}
?>