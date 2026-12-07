<?php
	include_once("da_stu_listassess_3.php");

	class M_stu_listassess_3 extends Da_stu_listassess_3 {	
		function __construct() {
			parent::__construct();
		}

		function getPeriod($stdCode) {

			$sql = "SELECT *,
					DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,
					DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END 
			FROM ".$this->amis_db.".ami2sr_defind_period 

				INNER JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_dfp_id = dfp_id 

				INNER JOIN ".$this->amis_db.".amis_assess_form 
				ON af_id = dfp_af_id 

				INNER JOIN ".$this->eregis_db.".rg_Regist 
				ON rgCurId = ag_cur_id 
				AND rgSyId = ag_ssm_sy_id

				INNER JOIN ".$this->eregis_db.".rg_StudyYear 
				ON syId = ag_ssm_sy_id

				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON stdId = rgStdId

				LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
				ON  asr_std_id = stdId 
				AND asr_cur_id = ag_cur_id 
				AND asr_ssm_sy_id = ag_ssm_sy_id 
				AND asr_ag_id = ag_id
				AND ag_dfp_id = asr_dfp_id

				WHERE dfp_flag = 3 AND 
				
				( CURDATE() BETWEEN dfp_date_start AND dfp_date_end ) AND stdCode = ?

				GROUP BY ag_id ORDER BY dfp_year ASC,dfp_date_start ASC ";
				
				$query = $this->db->query($sql,array($stdCode));
			return $query;
		}
		function getCurName($stdCode) {

			$sql = "SELECT * FROM ".$this->eregis_db.".rg_Student 
				INNER JOIN ".$this->eregis_db.".rg_Curriculum 
				ON curId = stdCurId
				WHERE stdCode = ? GROUP BY curId";
					
				$query = $this->db->query($sql,array($stdCode));
			return $query;
		}

		function getByData($user,$ag_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_assign 

                INNER JOIN ".$this->eregis_db.".rg_Curriculum
                ON ag_cur_id = curId

                INNER JOIN ".$this->eregis_db.".rg_Student 
                ON curId = stdCurId

			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id

			    WHERE stdCode = '".$user."'
                AND ag_id = '".$ag_id."'

                GROUP BY stdCode";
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

		function getAll($user,$cur_id){
			$sql ="SELECT *
				FROM ".$this->amis_db.".ami2sr_assign 
                LEFT JOIN ".$this->eregis_db.".rg_Curriculum
                ON ".$this->amis_db.".ami2sr_assign.ag_cur_id = ".$this->eregis_db.".rg_Curriculum.curId
                LEFT JOIN ".$this->eregis_db.".rg_Student 
                ON ".$this->eregis_db.".rg_Curriculum.curId = ".$this->eregis_db.".rg_Student.stdCurId
                AND ".$this->amis_db.".ami2sr_assign.ag_ssm_sy_id = ".$this->eregis_db.".rg_Student.stdSyId
                LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON ".$this->amis_db.".ami2sr_assign.ag_dfp_id = ".$this->amis_db.".ami2sr_assessor.asr_dfp_id
			    AND ".$this->amis_db.".ami2sr_assign.ag_co_id = ".$this->amis_db.".ami2sr_assessor.asr_co_id
			    AND ".$this->amis_db.".ami2sr_assign.ag_id = ".$this->amis_db.".ami2sr_assessor.asr_ag_id
			    AND ".$this->amis_db.".ami2sr_assessor.asr_std_id = ".$this->eregis_db.".rg_Student.stdId
			    WHERE ".$this->eregis_db.".rg_Student.stdCode = '".$user."'
				AND ".$this->amis_db.".ami2sr_assign.ag_cur_id = '".$cur_id."'
				";    

			$query = $this->db->query($sql);
			return $query;
		}

		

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
				AND ".$this->amis_db.".amis_section_all.sa_mdt_id = '".$mdtId."'
				ORDER BY amis_section_all.sa_seq ASC";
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