<?php
	include_once("da_stu_listassess.php");

	class M_search_report extends Da_stu_listassess {	
	
		public $year;
		public $term;
		public $courseId;
		public $group;
		public $curId;
		public $prsId;
		public $defineId;
		public $assId;
		
		function __construct() {
			parent::__construct();
		}
		
		function getBySearch() {
			$sql = "SELECT  rg_Course.crsId, rg_Course.crsCode , rg_Course.crsName
					FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
					WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ?
					GROUP BY rg_Course.crsId";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getDetailCourse() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ? AND rg_CourseOpen.coCrsId = ?";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}//ค้นหาจากปีการศึกษา เทอม และรายวิชา
		
		function getDetailCourseByGroup($year,$term,$crsId,$coCurId,$coId,$tchId) {
			$cond = '';
			$cond.= ($coId!='%')? " AND rg_CourseOpen.coId = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND Person.personId = $tchId" : '' ;

			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person ON rg_TimeTable.ttPrsId = rg_Person.prsId
					INNER JOIN ".$this->pe_db.".Person ON rg_Person.prsUsId = Person.personId					
					LEFT JOIN ".$this->eregis_db.".rg_Curriculum ON rg_CourseOpen.coCurId = rg_Curriculum.curId
					WHERE rg_CourseOpen.coAcY = $year 
					AND rg_CourseOpen.coTmId = $term 
					AND rg_CourseOpen.coCrsId = $crsId
					AND rg_CourseOpen.coCurId = $coCurId
					$cond
					GROUP BY Person.personId";	 
			$query = $this->db->query($sql);
			return $query;
		}//ค้นหาจากกลุ่มเรียน ในปีการศึกษา เทอม และรายวิชา
		
		function getAssess() {
			$sql = "SELECT  *
					FROM ".$this->amis_db.".ami2sr_assign 
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ami2sr_assign.ag_dfp_id = ami2sr_defind_period.dfp_id
					INNER JOIN ".$this->amis_db.".amis_assess_form ON ami2sr_defind_period.dfp_af_id = amis_assess_form.af_id 					
					WHERE ami2sr_defind_period.dfp_year = ? 
					AND ami2sr_defind_period.dfp_tm_id = ? 
					AND ami2sr_assign.ag_crs_id = ?
					GROUP BY ".$this->amis_db.".ami2sr_defind_period.dfp_id";	 
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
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
			FROM ".$this->eregis_db.".rg_Course INNER JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
			WHERE rg_CourseOpen.coAcY = ? AND rg_CourseOpen.coTmId = ? ";	          
			$query = $this->db->query($sql, array($this->year, $this->term));
			return $query;
		}
		
		function getCurriculum() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_Course 
					LEFT JOIN ".$this->eregis_db.".rg_CourseOpen ON rg_CourseOpen.coCrsId = rg_Course.CrsId 
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}
		
		function getSection() {
			$sql = "SELECT  rg_CourseOpen.coId,rg_CourseOpen.coSyId,rg_CourseOpen.coSection,rg_CourseOpen.coCurId
					FROM ".$this->eregis_db.".rg_CourseOpen
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					ORDER BY `rg_CourseOpen`.`coSection` ASC";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}
		
		function getTeacher() {
			$sql = "SELECT  *
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person ON rg_TimeTable.ttPrsId = rg_Person.prsId
					INNER JOIN ".$this->pe_db.".Person ON rg_Person.prsUsId = Person.personId
					WHERE rg_CourseOpen.coAcY = ? 
					AND rg_CourseOpen.coTmId = ? 
					AND rg_CourseOpen.coCrsId = ?
					GROUP BY Person.personId";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId));
			return $query;
		}

		function get_options($tchId,$optional='y') {
			$cond = '';
			$cond.= ($tchId!='%')? " AND Person.personId = $tchId" : '' ;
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
					ORDER BY `rg_CourseOpen`.`coSection` ASC
					";	          
			$query = $this->db->query($sql, array($this->year, $this->term, $this->courseId, $this->curId));
			if ($optional=='y') $opt['%'] = '- - - รวมทุกกลุ่ม - - -';
			foreach ($query->result() as $row) {
				$opt[$row->coId] = "ชั้นปี ".$row->coSyId." / ".$row->coSection;
			}
			return $opt;
		}
	}
?>