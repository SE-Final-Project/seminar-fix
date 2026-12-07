<?php
	include_once("amis_model.php");

	class M_search_report extends Amis_model {	
	
		public $year;
		public $term;
		public $flag;
		public $courseId;
		public $coId;
		public $curId;
		public $prsId;
		public $defineId;
		public $assId;
		public $qt_id;
		public $sa_id;
		public $tchId;
	
		function __construct() {
			parent::__construct();
		}
		
		function getBySearch() {
			$sql = "SELECT  rg_Course.crsId, rg_Course.crsCode , rg_Course.crsName
					FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ?
					GROUP BY rg_Course.crsId";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getDetailCourse() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}//ค้นหาจากปีการศึกษา เทอม และรายวิชา
		
		/*function getDetailCourseByGroup($year,$term,$crsId,$coCurId,$coId,$tchId,$flag) {
			$cond = '';
			$cond.= ($coId!='%')? " AND rg_CourseOpen.coId = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND prs1.prsId = $tchId GROUP BY prs1.prsId" : '' ;

			$sql = "SELECT  *,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_Course 
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = rg_Course.CrsId
					LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					LEFT JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
					LEFT JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					LEFT JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId					
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = $year 
					AND rg_CourseOpen.coTmId = $term 
					AND rg_CourseOpen.coCrsId = $crsId
					AND rg_CourseOpen.coCurId = $coCurId
					AND ami2sr_defind_period.dfp_flag = $flag
					$cond
					";	

			$query = $this->db->query($sql);
			echo $this->db->last_query();
			return $query;
		}//ค้นหาจากกลุ่มเรียน ในปีการศึกษา เทอม และรายวิชา*/
		
		function getDetailCourseByGroup($coId,$tchId) {
			$cond = '';
			$cond.= ($coId!='%')? " AND rg_CourseOpen.coId = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND prs1.prsId = $tchId " : '' ;

			$sql = "SELECT *,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName , IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName 
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_Course as crs ON coCrsId = CrsId 
					LEFT JOIN ".$this->eregis_db.".rg_TimeTable ON coId = ttCoId 
					LEFT JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId 
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON coCurId = rg_Curriculum.curId
					WHERE coAcY = ? 
					AND coTmId = ? 
					AND coCrsId = ? 
					AND coCurId = ? 
					$cond
					GROUP BY prsId
					";	

			$query = $this->db->query($sql, array($this->year,$this->term,$this->courseId,$this->curId));
			//echo $this->db->last_query();
			return $query;
		}//ค้นหาจากกลุ่มเรียน ในปีการศึกษา เทอม และรายวิชา
		
		function getDetailMep($year,$term,$crsId,$coCurId,$Mep,$Sep,$flag) {
			$cond = '';
			//$cond.= ($Mep!='%')? " AND rg_Person.prsId = $tchId" : '' ;
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = rg_Course.CrsId
					LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					LEFT JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
					LEFT JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					LEFT JOIN ".$this->eregis_db.".rg_MainExternalPlace ON ttEtpMepId = mepId
					LEFT JOIN ".$this->eregis_db.".rg_ExternalPlace ON etpMepId = mepId
					LEFT JOIN ".$this->eregis_db.".rg_SubExternalPlace ON etpSepId = sepId
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = $year 
					AND rg_CourseOpen.coTmId = $term 
					AND rg_CourseOpen.coCrsId = $crsId
					AND rg_CourseOpen.coCurId = $coCurId
					AND ami2sr_defind_period.dfp_flag = $flag
					$cond
					";	
			$query = $this->db->query($sql);
			return $query;
		}//ค้นหาจากกลุ่มเรียน ในปีการศึกษา เทอม และรายวิชา

		function getDetailCourseByGroupViewReport($coId,$tchId) {
			$cond = '';
			$cond.= ($coId!='%')? " AND rg_CourseOpen.coId = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND prs1.prsId = $tchId" : '' ;
			$sql = "SELECT  *,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_Course 
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = rg_Course.CrsId
					LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					LEFT JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
					LEFT JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					LEFT JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId					
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					$cond
					GROUP BY prs1.prsId";	
			
			$query = $this->db->query($sql,array($this->year,$this->term,$this->courseId,$this->curId));
			//echo $this->db->last_query();
			return $query;
		}//ค้นหาจากกลุ่มเรียน ในปีการศึกษา เทอม และรายวิชา
		
		function getDetailRsByTeacher() {
					$sql = "SELECT  *,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName
					FROM ".$this->amis_db.".ami2sr_assign
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id					
					LEFT JOIN ".$this->eregis_db.".rg_Person as prs1 ON ag_prs_id = prs1.prsId
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId					
					WHERE dfp_id = ? 
					AND ag_prs_id = ? 
					GROUP BY prs1.prsId";	
			
			$query = $this->db->query($sql,array($this->defineId,$this->prsId));
			//echo $this->db->last_query();
			return $query;
		}//ค้นหาจากแบบประเมินอาจารย์ ในปีการศึกษา เทอม และอาจารย์
		
		
		/*function getSumByQT($defineId,$full,$classId,$qt_id,$rule_id,$crsId,$tchId) {
			$cond = '';
			$cond.= ($classId!='%')? " AND ami2sr_assessor.asr_co_id = $classId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			//$cond.= ($ttid!='%')? " AND ami2sr_assign.ag_tt_id = $ttid" : '' ;

			$sql = "SELECT avg.avg,avg.sd,avg.per,rbd_name as rs 
					FROM ( SELECT  avg(rs_score) as avg , STDDEV(rs_score) as sd, (avg(rs_score) /$full)*100 as per, ami2sr_result.rs_sa_id 
					FROM ".$this->amis_db.".ami2sr_assessor
					INNER JOIN ".$this->amis_db.".ami2sr_result on ami2sr_assessor.asr_id = ami2sr_result.rs_asr_id 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id
					WHERE ".$this->amis_db.".ami2sr_result.rs_qt_id  = $qt_id
					AND ami2sr_assessor.asr_dfp_id = $defineId
					AND ami2sr_assessor.asr_crs_id = $crsId
					$cond) AS avg, ".$this->amis_db.".amis_section_all			
					INNER JOIN ".$this->amis_db.".amis_rubric_detail ON amis_rubric_detail.rbd_rb_id = ".$this->amis_db.".amis_section_all.sa_rb_id										
					WHERE avg.rs_sa_id = ".$this->amis_db.".amis_section_all.sa_id AND avg.avg BETWEEN rbd_min AND rbd_max OR avg.avg IN (rbd_min,rbd_max)
					AND amis_rubric_detail.rbd_rb_id= $rule_id
					";
			$query = $this->db->query($sql);
			return $query;
		}*/

		/*function getAvgSdByTeacher($defineId,$classId,$sa_id,$crsId,$tchId) {
			$cond = '';
			$cond.= ($classId!='%')? " AND ami2sr_assessor.asr_co_id = $classId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			$cond.= ($sa_id!='%')? " AND ami2sr_result.rs_sa_id = $sa_id" : '' ;

			$sql = "SELECT  avg(rs_score) as avg , STDDEV(rs_score) as sd
					FROM ".$this->amis_db.".ami2sr_assessor
					INNER JOIN ".$this->amis_db.".ami2sr_result on ami2sr_assessor.asr_id = ami2sr_result.rs_asr_id 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id
					WHERE  ami2sr_assessor.asr_dfp_id = $defineId
					AND ami2sr_assessor.asr_crs_id = $crsId
					$cond
					GROUP BY ami2sr_assessor.asr_prs_id";
			$query = $this->db->query($sql);
			return $query;
		}*/
		
		/*function getSumDataBySec($defineId,$classId,$score,$crsId,$tchId,$sa_id) {
			$cond = '';
			$cond.= ($classId!='%')? " AND ami2sr_assessor.asr_co_id = $classId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			$cond.= ($sa_id!='%')? " AND ami2sr_result.rs_sa_id = $sa_id" : '' ;
			$Gcond = '';
			$Gcond.= ($sa_id!='%')? " GROUP BY ami2sr_result.rs_sa_id" : '' ;
			$Gcond.= ($tchId!='%')? " GROUP BY ami2sr_assessor.asr_prs_id" : '' ;

			$sql = "SELECT count(tt.rs_id) as total
					FROM
					(SELECT  ".$this->amis_db.".ami2sr_result.rs_id, ami2sr_result.rs_score 
					FROM ".$this->amis_db.".amis_rubric
					INNER JOIN ".$this->amis_db.".amis_scoring_rubric on amis_rubric.rb_id= amis_scoring_rubric.srb_ss_id
					INNER JOIN ".$this->amis_db.".ami2sr_result on ami2sr_result.rs_score = amis_scoring_rubric.srb_score
					INNER JOIN ".$this->amis_db.".ami2sr_assessor on ami2sr_assessor.asr_id = ami2sr_result.rs_asr_id 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id
					WHERE ami2sr_result.rs_score > $score
					AND ami2sr_assessor.asr_dfp_id = $defineId
					AND ami2sr_assessor.asr_crs_id = $crsId
					$cond
					$Gcond) as tt";
			$query = $this->db->query($sql);
			return $query;
		}*/
		

		function getRubric($rb_id){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_rubric_detail
				WHERE amis_rubric_detail.rbd_rb_id = '".$rb_id."'";
			$query = $this->db->query($sql);
			return $query;
		}
		
		function getScoring($rb_id){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_scoring_rubric
				WHERE amis_scoring_rubric.srb_ss_id = '".$rb_id."'
				ORDER BY amis_scoring_rubric.srb_score DESC";
			$query = $this->db->query($sql);
			return $query;
		}
		
		/*function getDataResult($defineId,$coId,$crsId,$tchId){
			$cond = '';
			$cond.= ($coId!='%')? " AND ami2sr_assessor.asr_co_id = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			$sql = "SELECT ami2sr_result.rs_id,
					ami2sr_result.rs_qt_id,
					ami2sr_result.rs_sa_id,
					ami2sr_result.rs_asr_id,
					ami2sr_result.rs_score
					FROM ".$this->amis_db.".ami2sr_result 
					INNER JOIN ".$this->amis_db.".amis_question on amis_question.qt_id = ami2sr_result.rs_qt_id
					INNER JOIN ".$this->amis_db.".ami2sr_assessor on ami2sr_assessor.asr_id = ami2sr_result.rs_asr_id
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id 
					WHERE ami2sr_assessor.asr_dfp_id = $defineId 
					AND ami2sr_assessor.asr_crs_id = $crsId 
					$cond
					GROUP BY ami2sr_result.rs_id
					ORDER BY amis_question.qt_seq";
	
			$query = $this->db->query($sql);
			return $query;
		}*/
		
		function getAssessor($defineId,$coId,$crsId,$year,$term,$tchId){
			$cond = '';
			$cond.= ($coId!='%')? " AND ami2sr_assessor.asr_co_id = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			$sql = "SELECT asr_id 
					FROM ".$this->amis_db.".ami2sr_assessor 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id 
					WHERE ami2sr_assessor.asr_dfp_id = $defineId 
					AND ami2sr_assessor.asr_crs_id = $crsId 
					AND ami2sr_defind_period.dfp_year = $year
					AND ami2sr_defind_period.dfp_tm_id = $term
					$cond
					GROUP BY ami2sr_assessor.asr_id";
		
			$query = $this->db->query($sql);
			return $query;
		}
		
		function getSumAssessor($coId,$tchId){
			$cond = '';
			$cond.= ($coId!='%')? " AND ami2sr_assessor.asr_co_id = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND ami2sr_assessor.asr_prs_id = $tchId" : '' ;
			$sql = "SELECT count(sum.asr_id) as sum
					FROM (SELECT asr_id 
					FROM ".$this->amis_db.".ami2sr_assessor 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id 
					WHERE ami2sr_assessor.asr_dfp_id = ?
					AND ami2sr_assessor.asr_crs_id = ?				
					$cond
					GROUP BY ami2sr_assessor.asr_id) as sum";
			$query = $this->db->query($sql, array($this->defineId, $this->courseId));
			return $query;
		}
		
		
		function getSumStudent($coId){
			$cond = '';
			$cond.= ($coId!='%' )? " AND rg_CourseOpen.coId = $coId" : '' ;
			//$cond.= ($coId!='all' )? " AND rg_CourseOpen.coId = $coId" : '' ;
			$sql = "SELECT 
					SUM(CASE WHEN rg_CourseOpen.coAcY = ?
					AND rg_CourseOpen.coTmId = ?
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					$cond THEN 1 ELSE 0 END) as sum
					FROM ".$this->eregis_db.".rg_RegistDetails
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coId = rg_RegistDetails.rdCoId
					";

			$query = $this->db->query($sql,array($this->year,$this->term,$this->courseId,$this->curId));
			return $query;
		}
		
		function getAllStudentNotAss(){
			$cond = '';
			$cond.= ($this->coId!='all')? " AND rg_CourseOpen.coId = ".$this->coId : '' ;
			$cond2 = '';
			$cond2.= ($this->coId!='all')? " AND rg_CourseOpen.coId = ".$this->coId : '' ;
			$cond2.= ($this->tchId!='all')? " AND ami2sr_assessor.asr_prs_id = ".$this->tchId : '' ;
			$sql = "SELECT stdId,stdCode,prefixNameFull,stdName,stdSurname,sstName 
					FROM ".$this->eregis_db.".rg_RegistDetails 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coId = rg_RegistDetails.rdCoId 
					INNER JOIN ".$this->eregis_db.".rg_Student ON rg_Student.stdId = rg_RegistDetails.rdStdId
					INNER JOIN ".$this->eregis_db.".rg_StudentStatus ON rg_StudentStatus.sstId = rg_Student.stdSstId
					INNER JOIN ".$this->pe_db.".Prefix ON Prefix.prefixId = rg_Student.stdPfId 
					WHERE rg_CourseOpen.coAcY = ?
					AND rg_CourseOpen.coTmId = ?
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					$cond
					AND stdId NOT IN(SELECT distinct(stdId)
					FROM ".$this->amis_db.".ami2sr_assessor 
					INNER JOIN ".$this->amis_db.".ami2sr_assign ON ami2sr_assign.ag_crs_id = ami2sr_assessor.asr_crs_id 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->eregis_db.".rg_Student ON rg_Student.stdId = ami2sr_assessor.asr_std_id
					INNER JOIN ".$this->eregis_db.".rg_StudentStatus ON rg_StudentStatus.sstId = rg_Student.stdSstId
					INNER JOIN ".$this->pe_db.".Prefix ON Prefix.prefixId = rg_Student.stdPfId
					WHERE ami2sr_assessor.asr_dfp_id = ?
					AND ami2sr_assessor.asr_crs_id = ?				
					$cond2
					GROUP BY ami2sr_assessor.asr_id
					ORDER BY `rg_Student`.`stdCode` ASC)
					ORDER BY `rg_Student`.`stdCode` ASC
					";
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->curId, $this->defineId, $this->courseId));
			//echo $this->db->last_query();
			return $query;
		}

		
		function getAssess() {
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_assign.ag_crs_id = ?
					AND ami2sr_defind_period.dfp_flag = ?
					GROUP BY dfp_id";	 
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->flag));
			//echo $this->db->last_query();
			return $query;
		}
		
		function getAssessByTeacher() {
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_assign.ag_prs_id = ?
					AND ami2sr_defind_period.dfp_flag = ?
					GROUP BY dfp_id";	 
			$query = $this->db->query($sql, array($this->year, $this->term, $this->prsId, $this->flag));
			//echo $this->db->last_query();
			return $query;
		}
		
		function getAssessCourseYear2() {
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_defind_period.dfp_flag = '2'
					ORDER BY `ami2sr_assign`.`ag_ssm_sy_id` DESC LIMIT 0,1";	
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getMainExternalPlace() {
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_CourseOpen INNER JOIN ".$this->eregis_db.".rg_TimeTable ON coId = ttCoId 
					INNER JOIN ".$this->eregis_db.".rg_RegistDetails ON rdCoId = ttCoId
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace ON mepId = ttEtpMepId 
					WHERE rg_RegistDetails.rdAcY = ? AND rg_RegistDetails.rdTmId = ?  
					AND rg_CourseOpen.coCrsId = ?
					GROUP BY mepId";		
			$query = $this->db->query($sql, array($this->year, $this->term,$this->courseId));
			return $query;
		}
		
		function getSubExternalPlace() {
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_CourseOpen INNER JOIN ".$this->eregis_db.".rg_TimeTable ON coId = ttCoId 
					INNER JOIN ".$this->eregis_db.".rg_RegistDetails ON rdCoId = ttCoId
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace ON mepId = ttEtpMepId 
					WHERE rg_RegistDetails.rdAcY = ? AND rg_RegistDetails.rdTmId = ?  
					AND rg_CourseOpen.coCrsId = ?
					GROUP BY mepId";		
			$query = $this->db->query($sql, array($this->year, $this->term,$this->courseId));
			return $query;
		}
		function getAssessCourseYear3() {
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_defind_period.dfp_flag = '3'
					GROUP BY ".$this->amis_db.".ami2sr_defind_period.dfp_id";	
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getAssessFlag6() {

			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_assign.ag_crs_id = ?
					AND ami2sr_assign.ag_prs_id = ?
					GROUP BY ".$this->amis_db.".ami2sr_defind_period.dfp_id";	 
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->flag, $this->tchId));
			return $query;
		}
		
		
	function getWeekByCouse(){
		$sql = "SELECT *
				FROM ".$this->eregis_db.".rg_Course 
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coCrsId = crsId 
				INNER JOIN ".$this->eregis_db.".rg_TimeTable ON coId = ttCoId 
				INNER JOIN ".$this->eregis_db.".rg_WeekDate ON ttWdAcYWeekNo = wdAcYWeekNo 
				WHERE ttCoId = ? AND wdAcY = ? AND wdTmId = ? 
				GROUP BY ttId";	          
			$query = $this->db->query($sql, array($this->course,$this->year, $this->term  ));
			return $query;
	}
	
		function getAssessByDefine(){
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_assign.ag_crs_id = ?
					AND ami2sr_defind_period.dfp_id = ?
					GROUP BY ".$this->amis_db.".ami2sr_defind_period.dfp_id";	 
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->defineId));
			return $query;
		}
		
		function getCurByCourse() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_CourseOpen 
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ? AND rg_CourseOpen.coCrsId = ?
					GROUP BY rg_Curriculum.curId
					ORDER BY `rg_CourseOpen`.`coId` ASC";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}
		
		function getByCourse() {
			$sql = "SELECT  rg_CourseOpen.coId,rg_Course.crsCode ,rg_Course.crsId, rg_Course.crsName , rg_CourseOpen.coSection , rg_CourseOpen.coSyId ,rg_CourseOpen.coCurId
			FROM ".$this->eregis_db.".rg_Course 
			INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
			LEFT JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId
			WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ? 
			GROUP BY coId";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getByTeacher() {
			$sql = "SELECT rg_Course.*,rg_CourseOpen.*,IF(ISNULL(ami2sr_assign.ag_id),FALSE,TRUE) AS Has FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coCrsId = crsId 
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = coId AND NOT ISNULL(ag_prs_id) 
					WHERE coAcY = ? AND coTmId = ? 
					GROUP BY coId";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getConfirmByTeacher() {
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign 
			INNER JOIN ".$this->amis_db.".ami2sr_defind_period  ON ag_dfp_id = dfp_id 
			WHERE dfp_year = ? AND dfp_tm_id = ? AND dfp_flag = 8 GROUP BY ag_prs_id";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getTeacherByCourse() {
			$sql =  "SELECT * FROM ".$this->pe_db.".Prefix 
					INNER JOIN  ".$this->pe_db.".Person ON  ".$this->pe_db.".Prefix.prefixId = ".$this->pe_db.".Person.prefixId
					INNER JOIN ".$this->eregis_db.".rg_Person ON ".$this->eregis_db.".rg_Person.prsUsId = ".$this->pe_db.".Person.personId	
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON ttPrsId = prsId INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON ttCoId = coId 
					INNER JOIN ".$this->eregis_db.".rg_Course ON coCrsId = crsId 
					WHERE rg_CourseOpen.coAcY = 2557 AND rg_CourseOpen.coTmId = 1  
					GROUP BY rg_Person.prsUsId"	;			
			$query = $this->db->query($sql, array($this->year, $this->term ,$this->course));
			return $query;
		}
		
		function getCurriculum() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					LEFT JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
					WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ? AND rg_CourseOpen.coCrsId = ?";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}
		function getCurriculum2() {
			$sql = " SELECT rg_Curriculum.curId, rg_Curriculum.curName FROM ".$this->eregis_db.".rg_Curriculum
					INNER JOIN ".$this->eregis_db.".rg_Regist ON rgCurId = curId
					WHERE rgAcY = ? AND rgTmId = ? GROUP BY rgCurId ORDER BY rgCurId ASC";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}

		function getSyInCurriculum() {
			$sql = " SELECT rgCurId AS curId,GROUP_CONCAT(DISTINCT rgSyId) AS syId FROM ".$this->eregis_db.".rg_Regist
					WHERE rgAcY = ? AND rgTmId = ? GROUP BY rgCurId ORDER BY rgCurId ASC ";
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		function makeCurOption($query="",$optional='y'){
			$opt = array();
			if($optional=='y') $opt[''] = '';
			foreach($query->result() as $row) {
				$opt[$row->curId] = $row->curName;
			}
			return $opt;
		}
		
		function getSection() { 
			$sql = "SELECT  rg_CourseOpen.coId,rg_CourseOpen.coSyId,rg_CourseOpen.coSection,rg_CourseOpen.coCurId
					FROM ".$this->eregis_db.".rg_CourseOpen
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					ORDER BY `rg_CourseOpen`.`coSection` ASC";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId,$this->curId));
			return $query;
		}
		
		function checkCourse() { 
			$sql = "SELECT ag_co_id FROM ".$this->amis_db.".ami2sr_assign WHERE ag_dfp_id = ?";	          
			$query = $this->db->query($sql, array($this->dfp));
			return $query;
		}
		
		function checkTeacher() { 
			$sql = "SELECT ag_co_id,ag_prs_id FROM ".$this->amis_db.".ami2sr_assign WHERE ag_dfp_id = ?";	          
			$query = $this->db->query($sql, array($this->dfp));
			return $query;
		}
		
		function getTeacher() {
			$sql = "SELECT  *,
							IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId
					INNER JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					GROUP BY prs1.prsId";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->curId));
			return $query;
		}
		
		function getTeacherAll() {
			$sql = "SELECT  prsCode,prsId,
							IF(ISNULL(ps.fName),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(ps.lName),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_Person as prs1
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					GROUP BY prs1.prsId";	          
			$query = $this->db->query($sql);
			//echo $this->db->last_query();
			return $query;
		}
		
		function getTeacherById() {
			$sql = "SELECT  prsCode,prsId,
							IF(ISNULL(ps.fName),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(ps.lName),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_Person as prs1
					LEFT JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					WHERE prs1.prsId = ?
					GROUP BY prs1.prsId";	          
			$query = $this->db->query($sql,array($this->prsId));
			//echo $this->db->last_query();
			return $query;
		}
		
		
		function getStudyYear(){
			$sql = " SELECT rg_StudyYear.*,ag.ag_id FROM ".$this->eregis_db.".rg_StudyYear 
				INNER JOIN ".$this->eregis_db.".rg_StudentSummary ON ssmSyId = syId

				LEFT  JOIN  
					(SELECT * FROM ".$this->amis_db.".ami2sr_assign
						INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id 
						WHERE dfp_year = '$this->year' AND dfp_tm_id = $this->term AND ISNULL(ag_cur_id) AND dfp_flag = 2
					) AS ag ON ag.ag_ssm_sy_id = ssmSyId
				WHERE ssmAcY = '$this->year' AND ssmTmId = $this->term
				GROUP BY syId ";
			$query = $this->db->query($sql);		
			
			return $query;
		}
		function getPlace(){
			$sql = "SELECT co.coId,crs.crsId,cur.curId,mep.*,sep.*,ag.ag_id FROM ".$this->eregis_db.".rg_CourseOpen AS co
					INNER JOIN ".$this->eregis_db.".rg_Curriculum AS cur ON cur.curId = co.coCurId
					INNER JOIN ".$this->eregis_db.".rg_Course AS crs ON crs.crsId = co.coCrsId
					INNER JOIN ".$this->eregis_db.".rg_TimeTable AS tt ON tt.ttCoId = co.coId 
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace AS mep ON mep.mepId = ttEtpMepId
					INNER JOIN ".$this->eregis_db.".rg_SubExternalPlace AS sep ON sep.sepId = ttEtpSepId

					LEFT  JOIN  
						(SELECT * FROM ".$this->amis_db.".ami2sr_assign
								INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id 
								WHERE dfp_flag = 9
						) AS ag ON ag.ag_mep_id = mep.mepId AND 
									ag.ag_sep_id = sep.sepId AND 
									ag.dfp_year = co.coAcY AND ag.ag_co_id = co.coId AND 
									ag.dfp_tm_id = co.coTmId AND 
									ag.ag_crs_id = crs.crsId
					WHERE co.coAcY = ? AND co.coTmId = ? 
					AND ISNULL(tt.ttRmId) AND co.coId = ?
					GROUP BY mep.mepId,sep.sepId ";
    
			$query = $this->db->query($sql, array($this->year, $this->term, $this->course));		
			//echo $this->db->last_query();
			return $query;
		}
		
		function getPlace2($MepId,$SepId){
			$cond = '';
			$cond.= ($MepId != '%') ? "AND ".$this->eregis_db.".rg_MainExternalPlace.mepId = $MepId" : '';
			$cond2 = '';
			$cond2.= ($SepId != '%') ? "AND ".$this->eregis_db.".rg_SubExternalPlace.sepId = $SepId" : '';
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_TimeTable 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coId = ttCoId
					INNER JOIN ".$this->eregis_db.".rg_Course ON coCrsId = crsId
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace ON mepId = ttEtpMepId
					INNER JOIN ".$this->eregis_db.".rg_SubExternalPlace ON sepId = ttEtpSepId 
					
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = ttCoId AND 
													ag_mep_id = ttEtpMepId AND 
													ag_sep_id = ttEtpSepId 
					WHERE ISNULL(ttRmId) AND crsId = ?
					$cond
					$cond2
				GROUP BY ttEtpMepId,ttEtpSepId ORDER BY ttId ASC, mepId ASC, sepId ASC";
			$query = $this->db->query($sql, array($this->courseId));		
			//echo $this->db->last_query();
			return $query;
		}
		
		function get_options($tchId,$optional='y') {
			$cond = '';
			$cond.= ($tchId!='%')? " AND rg_Person.prsId = $tchId" : '' ;
			$sql = "SELECT  rg_CourseOpen.coId,rg_CourseOpen.coSyId,rg_CourseOpen.coSection
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person ON rg_TimeTable.ttPrsId = rg_Person.prsId
					INNER JOIN ".$this->pe_db.".Person ON rg_Person.prsUsId = Person.personId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					AND rg_CourseOpen.coCurId = ?
					$cond
					GROUP BY rg_CourseOpen.coId
					ORDER BY rg_CourseOpen.coSection ASC
					";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->curId));
			if ($optional=='y') $opt['%'] = '- - - รวมทุกกลุ่ม - - -';
			foreach ($query->result() as $row) {
				$opt[$row->coId] = "ชั้นปี ".$row->coSyId." / ".$row->coSection;
			}
			return $opt;
		}
		
		function get_optionsMep($MepId,$optional='y') {
			$cond = '';
			$cond.= ($MepId != '%') ? "AND ".$this->eregis_db.".rg_MainExternalPlace.mepId = $MepId" : '';
			$sql = "SELECT sepId,sepName FROM ".$this->eregis_db.".rg_TimeTable 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON coId = ttCoId
					INNER JOIN ".$this->eregis_db.".rg_Course ON coCrsId = crsId
					INNER JOIN ".$this->eregis_db.".rg_MainExternalPlace ON mepId = ttEtpMepId
					INNER JOIN ".$this->eregis_db.".rg_SubExternalPlace ON sepId = ttEtpSepId 
					
					LEFT JOIN ".$this->amis_db.".ami2sr_assign ON ag_co_id = ttCoId AND 
													ag_mep_id = ttEtpMepId AND 
													ag_sep_id = ttEtpSepId 
					WHERE ISNULL(ttRmId) AND crsId = ?
					$cond
					GROUP BY ttEtpMepId,ttEtpSepId ORDER BY ttId ASC, mepId ASC, sepId ASC";
			
			$query = $this->db->query($sql,array($this->courseId));
			//echo $this->db->last_query();
			if ($optional=='y') $opt['%'] = '- - - ทุกแหล่งฝึกย่อย - - -';
			foreach ($query->result() as $row) {
				$opt[$row->sepId] = $row->sepName ;
			}
			return $opt;
		}
		public function qryTeacherTask(){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_TimeTable
					LEFT JOIN ".$this->eregis_db.".rg_Person ON prsId = ttPrsId
					LEFT JOIN ".$this->eregis_db.".rg_CourseOpen ON coId = ttCoId
					INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId

					WHERE prsUsId = ?
					GROUP BY coCrsId, coAcY, coTmId, coCurId 
					ORDER BY coAcY DESC,coTmId ASC,crsCode ASC";
					
			$query = $this->db->query($sql, array($this->prsId));
			return $query;
		}
		public function qryTeacherCourseResponsibility(){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_Course ON crsId = coCrsId
					INNER JOIN ".$this->eregis_db.".rg_Curriculum ON curId = coCurId
					
					INNER JOIN ".$this->eregis_db.".rg_Person ON prsId = coPrsId

					WHERE prsUsId = ?
					GROUP BY coCrsId, coAcY, coTmId, coCurId 
					ORDER BY coAcY DESC,coTmId ASC,crsCode ASC";
					
			$query = $this->db->query($sql, array($this->prsId));
			//echo $this->db->last_query();
			return $query;
		}
		public function qryTeacherPersonResponsibility(){
			$sql = "SELECT 	prs1.prsId,
							IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
							IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName,
							co.*,crs.*,cur.*,
							GROUP_CONCAT(DISTINCT crsId) AS coIdgroup,
							GROUP_CONCAT(DISTINCT CONCAT(crsName,' - ',curName)) AS crsCurGroup
							
					FROM ".$this->eregis_db.".rg_CourseOpen AS co
					INNER JOIN ".$this->eregis_db.".rg_Course AS crs ON crsId = coCrsId 
					INNER JOIN ".$this->eregis_db.".rg_Curriculum AS cur ON curId = coCurId 
					INNER JOIN ".$this->eregis_db.".rg_Person AS prs ON prs.prsId = coPrsId 
					INNER JOIN ".$this->eregis_db.".rg_TimeTable AS tt ON ttCoId = coId 

					LEFT JOIN ".$this->eregis_db.".rg_Person AS prs1 ON prs1.prsId = ttPrsId 
					LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs1.prsCode

					WHERE prs.prsUsId = ? OR crsId = ? 
					GROUP BY prs1.prsId 

					ORDER BY ttPrsId ASC";
			$query = $this->db->query($sql, array($this->prsId, $this->courseId));
			//echo $this->db->last_query();
			return $query;
		}
		//public $coId;
		public function qryPerson(){
			$sql = "SELECT prs1.prsId,
						IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName ,
						IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName
					FROM ".$this->eregis_db.".rg_Person AS prs1
					LEFT JOIN ".$this->people_db.".Person AS ps ON personCode = prs1.prsCode

					WHERE prsId = ? ";
			$query = $this->db->query($sql, array($this->prsId));
			//echo $this->db->last_query();
			return $query;
		}
	}
?>