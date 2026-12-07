<?php
	include_once("da_stu_listassess_8.php");

	class M_stu_listassess_8 extends Da_stu_listassess_8 {	
		function __construct() {
			parent::__construct();
		}
/*
		function getPeriod($stdCode=""){
			$sql = "SELECT *,
					DATE_FORMAT(ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,							   
					DATE_FORMAT(ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END 
				FROM ".$this->amis_db.".amis_assess_form

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON dfp_af_id = af_id

				INNER JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_dfp_id = dfp_id
				
				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = ag_co_id

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON rdCoId = ag_co_id 
				AND rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rdStdId
				
				WHERE stdCode = ? AND dfp_flag = 8 
					AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end )
				GROUP BY af_id ";
			//echo $sql;	
			$query = $this->db->query($sql,array($stdCode));

			return $query;
		}
		*/
		function getPeriod($stdCode=""){
			$sql = "SELECT *,
					DATE_FORMAT(ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,							   
					DATE_FORMAT(ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END 
				FROM ".$this->amis_db.".amis_assess_form

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON dfp_af_id = af_id

				INNER JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_dfp_id = dfp_id
				
				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = ag_co_id

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON rdCoId = ag_co_id 
				AND rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rdStdId
				
				WHERE 
					IF(dfp_pre_assess = 1,
						CURDATE() BETWEEN dfp_date_start AND dfp_date_close, 
						NOW() > 
							CASE dfp_flag 
								WHEN '8'
									THEN (SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
											INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
											JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable 
													GROUP BY ttCoId,ttPrsId ORDER BY ttCoId ASC,ttPrsId ASC) AS tt ON tt.ttCoId = coId
											INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
											WHERE coId = ag_co_id AND tt.ttPrsId = ag_prs_id
											GROUP BY tt.ttPrsId)
								ELSE FALSE
							END
						AND CURDATE() <= dfp_date_close
					) 
				AND stdCode = ? AND dfp_flag = 8 
				AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end )
				GROUP BY dfp_id ORDER BY dfp_flag ASC, dfp_date_end ASC ";
			//echo $sql;	
			$query = $this->db->query($sql,array($stdCode));

			return $query;
		}
		
		function getCrs($stdCode="", $dfp_id=""){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_Course
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen 
				ON coCrsId = crsId

				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = coId

				INNER JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_co_id = coId AND ag_co_id = ttCoId

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON dfp_id = ag_dfp_id

				INNER JOIN ".$this->amis_db.".amis_assess_form 
				ON af_id = dfp_af_id
				
				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON rdCoId = ag_co_id 
				AND rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rdStdId

				WHERE stdCode = ? 
				AND dfp_id = ?
				AND dfp_flag = 8 
					AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end )
				GROUP BY coId";
			$query = $this->db->query($sql,array($stdCode, $dfp_id));
			return $query;
		}

		function getCrsEnd($stdCode="", $dfp_id=""){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_Course
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen 
				ON coCrsId = crsId

				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = coId

				INNER JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_co_id = coId AND ag_co_id = ttCoId

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON dfp_id = ag_dfp_id

				INNER JOIN ".$this->amis_db.".amis_assess_form 
				ON af_id = dfp_af_id
				
				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON rdCoId = ag_co_id 
				AND rdCoId = ttCoId

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rdStdId

				WHERE stdCode = ? 
				AND dfp_id = ?
				AND dfp_flag = 8 
				AND NOW() > 
					(SELECT CONCAT(DATE_ADD(wd.wdFrDate,INTERVAL (tt.day-1) DAY),' ', prdToTime) FROM ".$this->eregis_db.".rg_WeekDate AS wd
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen AS co ON coAcY = wdAcY AND coCurId = wdCurId AND coSyId = wdSyId
					JOIN (SELECT *, MAX(ttWdAcYWeekNo) AS week, MAX(ttDyId) AS day FROM ".$this->eregis_db.".rg_TimeTable 
							GROUP BY ttCoId,ttPrsId ORDER BY ttCoId ASC,ttPrsId ASC) AS tt ON tt.ttCoId = coId
					INNER JOIN ".$this->eregis_db.".rg_Period ON prdId = ttPrdToTime
					WHERE coId = ag_co_id AND tt.ttPrsId = ag_prs_id
					GROUP BY tt.ttPrsId) 
				GROUP BY coId";
			$query = $this->db->query($sql,array($stdCode, $dfp_id));
			return $query;
		}

		function getAll($stdCode,$coId,$dfp_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_assign
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON dfp_id = ag_dfp_id
				AND dfp_flag = 8

				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = ag_co_id 
				AND ttPrsId = ag_prs_id

				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON rdCoId = ttCoId 
				AND rdCoId = ag_co_id

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rdStdId
				
				INNER JOIN ".$this->eregis_db.".rg_Person 
				ON  ag_prs_id = prsId 
				AND ttPrsId = prsId

				LEFT  JOIN ".$this->pe_db.".Person 
				ON prsUsId = personId

				LEFT JOIN ".$this->pe_db.".Prefix 
				ON Person.prefixId = Prefix.prefixId

				LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
				ON  asr_std_id = stdId 
				AND asr_ag_id = ag_id

				WHERE stdCode = ? AND ttCoId = ? 
				AND dfp_id = ?
				AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end )
				GROUP BY ag_prs_id
			";
			$query = $this->db->query($sql,array($stdCode, $coId, $dfp_id));
			return $query;
		}

		function getByData($user,$ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_assign 
			    INNER JOIN ".$this->eregis_db.".rg_CourseOpen 
			    ON ag_co_id = coId 

			    INNER JOIN ".$this->eregis_db.".rg_Course 
			    ON coCrsId = crsId 

			    INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
			    ON coId = rdCoId 

			    INNER JOIN ".$this->eregis_db.".rg_Student 
			    ON rdStdId = stdId 

			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id

			    WHERE stdCode = '".$user."'
                AND ag_id = '".$ag_id."'
                GROUP BY stdCode	
            ";
			$query = $this->db->query($sql);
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

		/*
		function getAssess($ag_id){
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
		}*/
	}
?>