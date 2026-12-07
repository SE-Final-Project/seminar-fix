<?php
	include_once("Da_stu_listassess_6.php");

	class M_stu_listassess_6 extends Da_stu_listassess_6 {	
		function __construct() {
			parent::__construct();
		}
		
		/*function getPeriod($stdCode) {
			
			$sql = "SELECT *,
					DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_start,'%d/%m/%Y') AS START,							   
				    DATE_FORMAT(".$this->amis_db.".ami2sr_defind_period.dfp_date_end,'%d/%m/%Y')AS END
				FROM
					".$this->amis_db.".amis_assess_form

				INNER JOIN ".$this->amis_db.".ami2sr_defind_period 
				ON af_id = dfp_af_id

				INNER JOIN ".$this->amis_db.".ami2sr_assign
				ON dfp_id = ag_dfp_id

				INNER JOIN ".$this->eregis_db.".rg_CourseOpen 
				ON ag_co_id = coId 
				
				INNER JOIN ".$this->eregis_db.".rg_TimeTable 
				ON ttCoId = coId
				
				INNER JOIN ".$this->eregis_db.".rg_Course 
				ON coCrsId = crsId 
				
				INNER JOIN ".$this->eregis_db.".rg_RegistDetails 
				ON coId = rdCoId 
				AND ttCoId = rdCoId
				
				INNER JOIN ".$this->eregis_db.".rg_Student 
				ON rdStdId = stdId 
				
				WHERE dfp_flag = '6' 
				AND stdCode = '".$stdCode."'

				AND (CURDATE() BETWEEN dfp_date_start AND dfp_date_end )
				
				GROUP BY af_id
			";			          
			$query = $this->db->query($sql);
			
			return $query;
		}*/
		function getPeriod($manager_id) {
			
			$sql = "SELECT *,
					DATE_FORMAT(".$this->amis_db.".dfp.dfp_date_start,'%d/%m/%Y') AS START,							   
				    DATE_FORMAT(".$this->amis_db.".dfp.dfp_date_end,'%d/%m/%Y')AS END

				FROM ".$this->amis_db.".amis_assess_form AS af 
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period AS dfp 
				ON dfp_af_id = af_id 
				INNER JOIN ".$this->amis_db.".ami2sr_assign AS ag 
				ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr 
				ON asr_dfp_id = dfp_id 
				AND asr_std_id = ag_co_id


				WHERE CURDATE() BETWEEN dfp_date_start AND dfp_date_close
				AND dfp_flag = '1' AND ag_co_id = '$manager_id'
				GROUP BY dfp_id ORDER BY dfp_flag ASC, dfp_date_end ASC";	
			// echo $sql;
			$query = $this->db->query($sql);
			// print_r($query->result());
			return $query;
		}

		function getPeriod_org($std_id) {

			$sql = "SELECT *,
					DATE_FORMAT(".$this->amis_db.".dfp.dfp_date_start,'%d/%m/%Y') AS START,
				    DATE_FORMAT(".$this->amis_db.".dfp.dfp_date_end,'%d/%m/%Y')AS END

				FROM ".$this->amis_db.".amis_assess_form AS af
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period AS dfp
				ON dfp_af_id = af_id
				INNER JOIN ".$this->amis_db.".ami2sr_assign AS ag
				ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".co_matching AS co_m ON  mc_or_id = ag_co_id
				LEFT JOIN ".$this->amis_db.".co_student AS std ON stu_affairs_id = mc_stu_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr
				ON asr_dfp_id = dfp_id
				AND asr_std_id = stu_id


				WHERE CURDATE() BETWEEN dfp_date_start AND dfp_date_close
				AND dfp_flag = '6' AND dfp_flag2 = '5' AND stu_id = '$std_id'
				GROUP BY dfp_id ORDER BY dfp_flag ASC, dfp_date_end ASC";
			//echo $sql;
			$query = $this->db->query($sql);

			return $query;
		}

		function getAll($user,$dfp_id,$flag2){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    INNER JOIN ".$this->amis_db.".co_matching
			    ON ag_co_id = mc_id
			    INNER JOIN co_student ON mc_stu_id = stu_affairs_id
			    INNER JOIN co_organization ON mc_or_id = or_id
				INNER JOIN co_manager ON mc_ma_id = ma_id
				INNER JOIN ami2sr_defind_period ON ag_dfp_id = dfp_id
			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id
			    AND asr_std_id = ma_id

			    WHERE ma_id = '".$user."'
			    AND ag_dfp_id = '".$dfp_id."'
				AND dfp_flag2 = '".$flag2."'

			    ";
			//echo $sql;
			$query = $this->db->query($sql);
			return $query;
		}

/////////////////////////// START c_assessment_work ///////////////////////////////////	

		function getAll_by_admin_work(){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 1
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}
		function getAll_by_select_tc($select_org){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 1
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}	
		function getAll_by_select_time($tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 1
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}		
		function getAll_by_select_work($select_org,$tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 1
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}		
/////////////////////////// END	c_assessment_work ///////////////////////////////////		
		
/////////////////////////// START c_assessment_supervisor /////////////////////////////
		function getAll_by_admin_supervisor(){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 2
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll_by_select_supervisor($select_org,$tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 2
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}	
		
		function getAll_by_select_supervisor_tc($select_org){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 2
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}
		function getAll_by_select_supervisor_time($tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 2
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}	

///////////////////////////////// END c_assessment_supervisor //////////////////////////////

///////////////////////////////// START c_assessment_teacher //////////////////////////////
		
		function get_all_by_admin_teacher(){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 3
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}		
		function get_all_by_select_teacher($select_org,$tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 3
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll_by_select_teacher_tc($select_org){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 3
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}
		function getAll_by_select_teacher_time($tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 3
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}	
		
///////////////////////////////// END c_assessment_teacher //////////////////////////////
///////////////////////////////// START c_assessment_supervisor_work //////////////////////////////
		
		function get_all_by_select_supervisor_work($select_org,$tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 4
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}

		
		function getAll_by_admin_supervisor_work(){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 4
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll_by_select_supervisor_work_tc($select_org){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 4
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}
		function getAll_by_select_supervisor_work_time($tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 4
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}		
		
		
///////////////////////////////// END c_assessment_supervisor_work //////////////////////////////

///////////////////////////////// START c_assessment_other //////////////////////////////
		
		function getAll_by_select_other($select_org,$tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 5
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}

		
		function getAll_by_admin_other(){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 5
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll_by_select_other_tc($select_org){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 5
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_organization.or_id = '".$select_org."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}
		function getAll_by_select_other_time($tc_name){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    LEFT JOIN co_matching ON ag_co_id = mc_id
			    LEFT JOIN co_student ON mc_stu_id = stu_affairs_id
			    LEFT JOIN co_organization ON mc_or_id = or_id
				LEFT JOIN co_manager ON mc_ma_id = ma_id
				LEFT JOIN co_time_config ON co_student.stu_tc_id = co_time_config.tc_id
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON ag_id = asr_ag_id
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id
			    WHERE dfp_flag2 = 5
				AND co_matching.mc_st_id = 4 
				AND co_time_config.tc_status = 'Y' 
				AND co_time_config.tc_id = '".$tc_name."'
				ORDER BY co_matching.mc_stu_id ASC";	
			$query = $this->db->query($sql);
			return $query;
		}	

////////////////////////////////// END c_assessment_other //////////////////////////////////////
		
		function getAll_org($user,$dfp_id,$flag2 ,$year){
			$sql = "SELECT * FROM ".$this->amis_db.".ami2sr_assign
			    INNER JOIN ".$this->amis_db.".co_matching
			    ON ag_co_id = mc_or_id
			    INNER JOIN ".$this->amis_db.".co_student ON mc_stu_id = stu_affairs_id
			    INNER JOIN ".$this->amis_db.".co_organization ON mc_or_id = or_id
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id
			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id
			    AND asr_std_id = stu_id

			    WHERE stu_id = ".$user."
			    AND ag_dfp_id = ".$dfp_id."
				AND dfp_flag2 = ".$flag2."
				AND stu_year_coop = ".$year."

			    ";
			// echo $sql;
			$query = $this->db->query($sql);
			return $query;
		}


		function getAllEnd1($user,$dfp_id){
			$sql = "SELECT *,concat(ps_code,' ',ps_name) as std_name 
					FROM ".$this->amis_db.".ami2sr_assign 
					LEFT JOIN ".$this->amis_db.".ami2sr_defind_period
					ON ag_dfp_id = dfp_id
					LEFT JOIN ".$this->sam_db.".sms_group
					ON ag_co_id = gp_master
					LEFT JOIN ".$this->sam_db.".sms_session
					ON ss_id = dfp_tc_id
					LEFT JOIN ".$this->sam_db.".sms_rank
					ON ss_id = rank_ss_id
					LEFT JOIN ".$this->sam_db.".sms_person
					ON rank_ps_id = ps_id
					LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
					ON ag_dfp_id = asr_dfp_id 
					AND ag_id = asr_ag_id 
					AND asr_std_id = ps_id
					WHERE ag_co_id = '".$user."' AND ps_gp_id != gp_id
					AND ag_dfp_id = '".$dfp_id."'";
			$query = $this->db->query($sql);
			return $query;
		}

		function getByCrsId($user,$dfp_id,$crsId){
			$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_assign 

			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id

			    WHERE ag_co_id = '".$user."'
			    AND ag_dfp_id = '".$dfp_id."'

			    ";
			$query = $this->db->query($sql);
			return $query;
		}
		
		function getByCrsId2($user,$dfp_id,$crsId){
			$sql = "SELECT *, 16 as ma_id
				FROM ".$this->amis_db.".ami2sr_assign 
				INNER JOIN ".$this->amis_db.".co_matching
			    ON ag_co_id = mc_id
			    INNER JOIN co_student ON mc_stu_id = stu_affairs_id
			    INNER JOIN co_organization ON mc_or_id = or_id

			    LEFT JOIN ".$this->amis_db.".ami2sr_assessor 
			    ON  ag_dfp_id = asr_dfp_id
			    AND ag_co_id = asr_co_id
			    AND ag_id = asr_ag_id

			    WHERE ag_crs_id = '".$crsId."'
			    AND ag_dfp_id = '".$dfp_id."'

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

		function getScorForReport($ag_co_id,$dfp_id,$ag_id,$af_id){
			$sql="SELECT * FROM 
				".$this->amis_db.".amis_assess_form
				LEFT JOIN ".$this->amis_db.".ami2sr_defind_period
				ON dfp_af_id = af_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor
				ON asr_dfp_id = dfp_id
				LEFT JOIN ".$this->amis_db.".amis_section_all
				ON af_id = sa_af_id
				LEFT JOIN ".$this->amis_db.".amis_section_modelType
				ON sa_id = smdt_sa_id
				LEFT JOIN ".$this->amis_db.".amis_section_scoring
				ON smdt_ss_id = ss_id
				LEFT JOIN ".$this->amis_db.".amis_scoring_rubric
				ON ss_id = srb_ss_id
				LEFT JOIN ".$this->amis_db.".ami2sr_assign 
				ON ag_id = asr_ag_id
				WHERE ag_co_id = ? AND dfp_id = ? AND ag_id = ? AND af_id = ?
			";
			$query = $this->db->query($sql, array($ag_co_id,$dfp_id,$ag_id,$af_id));
			//echo $this->db->last_query();
			return $query ;
		}

		/*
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

		function getMainAf($af_id){
			
			$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form  
				INNER JOIN ".$this->amis_db.".amis_text_section ON ts_id = af_ts_id
				WHERE af_id= ?";	
			$query = $this->db->query($sql, array($af_id));
			return $query;	
		}


		function getSecAll($af_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all WHERE sa_af_id=? ORDER BY sa_seq ASC";

			$query = $this->db->query($sql, array($af_id));
			return $query ;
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