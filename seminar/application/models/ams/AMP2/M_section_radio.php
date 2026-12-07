<?php
/*
* M_section_radio
* Base Data of seminar section radio
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_radio.php");

class M_section_radio extends Da_section_radio {

	/*
	* getAll
	* Get all data 
	* @input	-
	* @output	Show all data
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function getAll($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY "; 
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_radio 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	* qryQtBySmdt
	* Get data query question by section modeltype
	* @input	-
	* @output	Show data query question by section modeltype
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtBySmdt(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_radio 
				INNER JOIN ".$this->amis_db.".amis_question ON qt_id = sqtmdt_qt_id 
				INNER JOIN ".$this->amis_db.".amis_section_modelType ON smdt_id = sqtmdt_smdt_id 
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryMaxSeqQt
	* Get data query max sequence question
	* @input	-
	* @output	Show data query max sequence question
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryMaxSeqQt(){
		$sql = "SELECT IF(ISNULL(MAX(sqtmdt_qt_seq)),0,MAX(sqtmdt_qt_seq)) AS max FROM ".$this->amis_db.".amis_section_radio
				WHERE sqtmdt_sa_id = ? AND sqtmdt_smdt_id = ? AND sqtmdt_level = ? AND (sqtmdt_parent = ? OR ISNULL(sqtmdt_parent)) ";
		
		$query = $this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_level, $this->sqtmdt_parent));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithQtWithSub
	* Get data query with question with substr
	* @input	-
	* @output	Show data query with question with substr
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qrySqtmdtWithQtWithSub(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_radio
				INNER JOIN ".$this->amis_db.".amis_question ON qt_id = sqtmdt_qt_id 
				WHERE sqtmdt_id = ? OR sqtmdt_parent = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_level ASC, sqtmdt_qt_seq ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_id, $this->sqtmdt_parent));
		//echo $this->db->last_query();
		return $query ;
	}
	public $dfp_id;
	public $crsId;
	
	/*
	* qryQtWithRsBySmdt
	* Get data query question with result by section modeltype
	* @input	-
	* @output	Show data query question with result by section modeltype
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdt($con=""){
		$moreCon = "";
		if(is_array($con)){
			foreach($con as $k=>$r){
				$moreCon .= " AND $k = '$r' ";
			}
		}
		$sql = "SELECT 	qt.*, sqtmdt.*, IF(ISNULL(rbd.rbd_name),'-',rbd.rbd_name) AS rbd_name,
						result.*, smdt.*, 
						((result.rsAvg/rb_max)*100) AS rsPer 
				
				FROM ".$this->amis_db.".amis_section_radio AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				LEFT JOIN ( SELECT *, AVG(rs_result)  AS rsAvg, 
								SUM(rs_result) AS rsSum, 
								COUNT(rs_result) AS rsCount, 
								STDDEV(rs_result) AS rsSd,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_result_radio 
						INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
						WHERE asr_dfp_id = ? AND asr_crs_id = ? $moreCon 
				GROUP BY rs_sqtmdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 

				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = rb_id AND 
																		result.rsAvg BETWEEN rbd_min AND rbd_max  
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsSumBySmdtAndCo
	* Get data query result summary by section modeltype and con
	* @input	-
	* @output	Show data query result summary by section modeltype and con
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryRsSumBySmdtAndCo($con=""){
		$moreCon = "";
		if(is_array($con)){
			foreach($con as $k=>$r){
				$moreCon .= " AND $k = '$r' ";
			}
		}
		$sql = "SELECT rs.*, ((rs.rsAvg/rb_max)*100) AS rsPer, IF(ISNULL(rbd_name),'-',rbd_name) AS rbd_name
				FROM  ".$this->amis_db.".amis_section_modelType AS smdt
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id 
				LEFT JOIN (
					SELECT rs_smdt_id, 
							AVG(rs_result) AS rsAvg, 
							SUM(rs_result) AS rsSum,
							STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio 
					INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? AND asr_crs_id = ? $moreCon
					GROUP BY rs_smdt_id ) AS rs ON rs.rs_smdt_id = smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbb ON rbd_rb_id = rb_id 
												AND rs.rsAvg BETWEEN rbd_min AND rbd_max
				WHERE smdt_id = ?
				GROUP BY smdt_id";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsSumBySmdt
	* Get data query result summary by section modeltype
	* @input	-
	* @output	Show data query result summary by section modeltype
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryRsSumBySmdt(){

		$sql = "SELECT rs.*, ((rs.rsAvg/rb_max)*100) AS rsPer,  IF(ISNULL(rbd_name),'-',rbd_name) AS rbd_name
				FROM  ".$this->amis_db.".amis_section_modelType AS smdt
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id 
				LEFT JOIN (
					SELECT rs_smdt_id, 
							AVG(rs_result) AS rsAvg, 
							SUM(rs_result) AS rsSum,
							STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio 
					INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? AND asr_crs_id = ? 
					GROUP BY rs_smdt_id 
					) AS rs ON rs.rs_smdt_id = smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbb ON rbd_rb_id = rb_id 
												AND rs.rsAvg BETWEEN rbd_min AND rbd_max
				WHERE smdt_id = ?
				GROUP BY smdt_id";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithRsData
	* Get data query modeltype with result data
	* @input	-
	* @output	Show data query modeltype with result data
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qrySqtmdtWithRsData($con=""){	
		$moreCon = "";
		if(is_array($con)){
			foreach($con as $k=>$r){
				$moreCon .= " AND $k = '$r' ";
			}
		}
		$sql = "SELECT rs_result
				FROM ".$this->amis_db.".ami2sr_result_radio AS rs
				INNER JOIN ".$this->amis_db.".amis_section_radio AS sqt ON sqtmdt_id = rs_sqtmdt_id
				INNER JOIN ".$this->amis_db.".ami2sr_assessor AS asr ON asr_id = rs_asr_id
				WHERE sqtmdt_smdt_id = ? AND asr_dfp_id = ? AND asr_crs_id = ? $moreCon 
				GROUP BY rs_id
				ORDER BY rs_id ASC, asr_id ASC
				";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id, $this->dfp_id, $this->crsId,));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsByDataSmdt
	* Get data query question with result by data section modeltype
	* @input	-
	* @output	Show data query question with result by data section modeltype
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsByDataSmdt($coId,$crsId,$tchId){
		$cond = '';
		$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
		$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
		
		$sql = "SELECT 	qt.*, sqtmdt.*, rbd.rbd_name,
						result.*, smdt.*
				
				FROM ".$this->amis_db.".amis_section_radio AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				LEFT JOIN ( SELECT *, AVG(rs_result)  AS rsAvg, 
								SUM(rs_result) AS rsSum, 
								COUNT(rs_result) AS rsCount, 
								STDDEV(rs_result) AS rsSd,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_result_radio 
						INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
						WHERE asr_dfp_id = ? AND asr_crs_id = $crsId $cond 
				GROUP BY rs_sqtmdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 

				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = rb_id AND 
																		result.rsAvg BETWEEN rbd_min AND rbd_max  
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithForShowData
	* Get data query question with for show data
	* @input	-
	* @output	Show data query question with for show data
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithForShowData(){		
		$sql = "SELECT 	*
				FROM ".$this->amis_db.".amis_section_radio
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				WHERE sqtmdt_smdt_id = ? 
				GROUP BY sqtmdt_id 
				ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* getDataResult
	* Get data result detail
	* @input	-
	* @output	Show data result detail
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getDataResult($coId,$crsId,$tchId){
			$cond = '';
			$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
			$sql = "SELECT rs.*
					FROM ".$this->amis_db.".ami2sr_result_radio as rs
					INNER JOIN ".$this->amis_db.".amis_section_radio as qt on sqtmdt_smdt_id = rs_smdt_id
					INNER JOIN ".$this->amis_db.".ami2sr_assessor on ami2sr_assessor.asr_id = rs_asr_id
					WHERE asr_dfp_id = ?
					AND sqtmdt_smdt_id = ?
					AND asr_crs_id = $crsId 
					$cond
					GROUP BY rs_id
					ORDER BY rs_id ASC,rs_asr_id ASC";
	
			$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
			//echo $this->db->last_query();
			return $query;
	}
	
	/*
	* qryQtWithRsBySmdtByOption
	* Get data query question with result by section modeltype by option
	* @input	-
	* @output	Show data query question with result by section modeltype by option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdtByOption($coId,$crsId,$tchId){
		$cond = '';
		$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
		$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
		
		$sql = "SELECT 	qt.*, sqtmdt.*, rbd.rbd_name,
						result.*, smdt.*, 
						CAST( (result.rsAvg/rb_max)*100 AS DECIMAL(5,2) ) AS rsPer 
				
				FROM ".$this->amis_db.".amis_section_radio AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				LEFT JOIN ( SELECT *, CAST( AVG(rs_result) AS DECIMAL(5,2) ) AS rsAvg, 
								CAST( SUM(rs_result) AS DECIMAL(5,2) ) AS rsSum, 
								CAST( COUNT(rs_result) AS DECIMAL(5,2) ) AS rsCount, 
								CAST( STDDEV(rs_result) AS DECIMAL(5,2) ) AS rsSd,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_assessor
						LEFT JOIN ".$this->amis_db.".ami2sr_result_radio ON asr_id = rs_asr_id
						WHERE asr_dfp_id = ? 
						AND asr_crs_id = $crsId
						$cond
				GROUP BY rs_sqtmdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 

				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = rb_id AND 
																		result.rsAvg BETWEEN rbd_min AND rbd_max  
				WHERE sqtmdt_smdt_id = ? 
				GROUP BY sqtmdt_id 
				ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsBySmdtByOption_sec
	* Get data query question with result by section modeltype by option section
	* @input	-
	* @output	Show data query question with result by section modeltype by option section
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdtByOption_sec($coId,$crsId,$tchId){
		$cond = '';
		$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
		$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
		
		$sql = "SELECT 	rbd.rbd_name,
						result.*,
						CAST( (result.rsAvg/rb_max)*100 AS DECIMAL(5,2) ) AS rsPer 
				
				FROM ".$this->amis_db.".amis_section_radio AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				INNER JOIN ( SELECT *, CAST( AVG(rs_result) AS DECIMAL(5,2) ) AS rsAvg, 
								CAST( SUM(rs_result) AS DECIMAL(5,2) ) AS rsSum, 
								CAST( COUNT(rs_result) AS DECIMAL(5,2) ) AS rsCount, 
								CAST( STDDEV(rs_result) AS DECIMAL(5,2) ) AS rsSd,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_assessor
						LEFT JOIN ".$this->amis_db.".ami2sr_result_radio ON asr_id = rs_asr_id
						WHERE asr_dfp_id = ? 
						AND asr_crs_id = $crsId
						$cond
				GROUP BY rs_smdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 

				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = rb_id AND 
																		result.rsAvg BETWEEN rbd_min AND rbd_max  
				WHERE sqtmdt_smdt_id = ? 
				GROUP BY rs_smdt_id";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsByTeacher
	* Get data query result by teacher
	* @input	-
	* @output	Show data query result by teacher
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryRsByTeacher($point){
		
		$sql = "SELECT  prs1.prsId,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName , 
						IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName,
						mdt.*,than.*,summary.*
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId
					INNER JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					
					INNER JOIN ".$this->amis_db.".ami2sr_defind_period as df ON coAcY=dfp_year and coTmId=dfp_tm_id
					INNER JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id
					
					LEFT JOIN(SELECT rs.*,ass.asr_prs_id,
					GROUP_CONCAT(rs_result) AS rsGroup
					FROM ".$this->amis_db.".ami2sr_result_radio as rs
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
					WHERE  asr_dfp_id = ? 
					AND asr_crs_id = ?
					AND asr_cur_id = ?
					AND rs_result > $point
					GROUP BY rs_smdt_id,asr_prs_id) as than ON smdt_id = than.rs_smdt_id AND than.asr_prs_id = prs1.prsId
					
					LEFT JOIN(SELECT rs2.*,ass2.asr_prs_id, AVG(rs_result) AS rsAvg, 
					COUNT(rs_result) AS rsCount, 
					STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio as rs2
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass2 ON ass2.asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? 
					AND asr_crs_id = ? 
					AND asr_cur_id = ?
					GROUP BY rs_smdt_id,asr_prs_id) as summary ON smdt_id = summary.rs_smdt_id AND summary.asr_prs_id = prs1.prsId
										
					WHERE coAcY = ? 
					AND coTmId = ? 
					AND coCrsId = ?
					AND coCurId = ?
					AND dfp_id = ?
					AND smdt_mdt_id = '1'
					GROUP BY smdt_id,prs1.prsId
					ORDER BY prs1.prsId ASC,smdt_seq ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId,$this->curId,$this->dfp_id, $this->crsId,$this->curId,$this->year, $this->term,$this->crsId,$this->curId,$this->dfp_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsSumGroupByTeacher
	* Get data query result summary group by teacher
	* @input	-
	* @output	Show data query result summary group by teacher
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryRsSumGroupByTeacher($point){
		
		$sql = "SELECT  prs1.prsId,IF(ISNULL(prs1.prsCode),prs1.prsfName,ps.fName) AS fName , 
						IF(ISNULL(prs1.prsCode),prs1.prslName,ps.lName) AS lName,
						mdt.*,than.*,summary.*
					FROM ".$this->eregis_db.".rg_CourseOpen
					INNER JOIN ".$this->eregis_db.".rg_TimeTable ON rg_CourseOpen.coId = rg_TimeTable.ttCoId 					
					INNER JOIN ".$this->eregis_db.".rg_Person as prs1 ON rg_TimeTable.ttPrsId = prs1.prsId
					INNER JOIN ".$this->pe_db.".Person as ps ON prs1.prsUsId = ps.personId
					
					LEFT JOIN ".$this->amis_db.".ami2sr_defind_period as df ON coAcY=dfp_year and coTmId=dfp_tm_id
					LEFT JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id
					
					LEFT JOIN(SELECT rs.*,ass.asr_prs_id,
					GROUP_CONCAT(rs_result) AS rsGroup
					FROM ".$this->amis_db.".ami2sr_result_radio as rs
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
					WHERE  asr_dfp_id = ? 
					AND asr_crs_id = ?
					AND asr_cur_id = ?
					AND rs_result > $point
					GROUP BY asr_prs_id) as than ON than.asr_prs_id = prs1.prsId
					
					LEFT JOIN(SELECT rs2.*,ass2.asr_prs_id, AVG(rs_result) AS rsAvg, 
					COUNT(rs_result) AS rsCount, 
					STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio as rs2
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass2 ON ass2.asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? 
					AND asr_crs_id = ? 
					AND asr_cur_id = ?
					GROUP BY asr_prs_id) as summary ON summary.asr_prs_id = prs1.prsId
										
					WHERE coAcY = ? 
					AND coTmId = ? 
					AND coCrsId = ?
					AND coCurId = ?
					AND dfp_id = ?
					AND smdt_mdt_id = '1'
					GROUP BY prs1.prsId
					ORDER BY smdt_seq ASC,prs1.prsId ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId,$this->curId,$this->dfp_id, $this->crsId,$this->curId,$this->year, $this->term,$this->crsId,$this->curId,$this->dfp_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsTeacherSumBySec
	* Get data query result teacher summary by section
	* @input	-
	* @output	Show data query result teacher summary by section
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryRsTeacherSumBySec($point){
		
		$sql = "SELECT GROUP_CONCAT(sumsec.rsGroup) AS rsGroup,
						AVG(sumsec.rsAvg) AS rsAvg,
						SUM(sumsec.rsCount) AS rsCount,
						STDDEV(sumsec.rsSd) AS rsSd
				FROM(SELECT  mdt.*,than.*,summary.*
					FROM ".$this->amis_db.".ami2sr_defind_period as df
					LEFT JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id
					
					LEFT JOIN(SELECT rs.rs_smdt_id as rs_smdt_id_1,
					GROUP_CONCAT(rs_result) AS rsGroup
					FROM ".$this->amis_db.".ami2sr_result_radio as rs
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
					WHERE  asr_dfp_id = ? 
					AND asr_crs_id = ?
					AND asr_cur_id = ?
					AND rs_result > $point
					GROUP BY rs_smdt_id_1) as than ON smdt_id = than.rs_smdt_id_1
					
					LEFT JOIN(SELECT rs2.rs_smdt_id, AVG(rs_result) AS rsAvg, 
					COUNT(rs_result) AS rsCount, 
					STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio as rs2
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass2 ON ass2.asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? 
					AND asr_crs_id = ? 
					AND asr_cur_id = ?
					GROUP BY rs_smdt_id) as summary ON smdt_id = summary.rs_smdt_id
										
					WHERE dfp_id = ?
					AND smdt_mdt_id = '1'
					GROUP BY smdt_id
					ORDER BY smdt_seq ASC) as sumsec
					GROUP BY sumsec.rs_smdt_id";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId,$this->curId,$this->dfp_id, $this->crsId,$this->curId,$this->dfp_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsTeacherSumByDfp
	* Get data query result teacher summary by defind period
	* @input	-
	* @output	Show data query result teacher summary by defind period
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryRsTeacherSumByDfp($point){
		
		$sql = "SELECT  mdt.*,than.*,summary.*
		
					FROM ".$this->amis_db.".ami2sr_defind_period as df
					LEFT JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id
					
					LEFT JOIN(SELECT rs.*,ass.asr_dfp_id,
					GROUP_CONCAT(rs_result) AS rsGroup
					FROM ".$this->amis_db.".ami2sr_result_radio as rs
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
					WHERE  asr_dfp_id = ? 
					AND asr_crs_id = ?
					AND asr_cur_id = ?
					AND rs_result > $point
					GROUP BY asr_dfp_id) as than ON than.asr_dfp_id = dfp_id
					
					LEFT JOIN(SELECT rs2.*,ass2.asr_dfp_id, AVG(rs_result) AS rsAvg, 
					COUNT(rs_result) AS rsCount, 
					STDDEV(rs_result) AS rsSd
					FROM ".$this->amis_db.".ami2sr_result_radio as rs2
					INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass2 ON ass2.asr_id = rs_asr_id 
					WHERE asr_dfp_id = ? 
					AND asr_crs_id = ? 
					AND asr_cur_id = ?
					GROUP BY asr_dfp_id) as summary ON summary.asr_dfp_id = dfp_id
										
					WHERE dfp_id = ?
					AND smdt_mdt_id = '1'
					GROUP BY dfp_id
					ORDER BY smdt_seq ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId,$this->curId,$this->dfp_id, $this->crsId,$this->curId,$this->dfp_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryRsByCrsGsmdt
	* Get data query result by course section modeltype
	* @input	-
	* @output	Show data query result by course section modeltype
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public $prsId;
	function qryRsByCrsGsmdt(){
		
		$sql = "SELECT summary.*,crs.*,cur.*,mdt.*,crsOp.*
				FROM ".$this->amis_db.".ami2sr_assign 
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id 
				INNER JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id	
				INNER JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id	
				INNER JOIN ".$this->eregis_db.".rg_Course as crs ON crs.crsId = ag_crs_id
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen as crsOp ON crsOp.coCrsId = crs.crsId
				INNER JOIN ".$this->eregis_db.".rg_Curriculum as cur ON cur.curId = crsOp.coCurId
				
				LEFT JOIN(SELECT rs.*,ass.asr_crs_id,ass.asr_cur_id, AVG(rs_result) AS rsAvg, 
							STDDEV(rs_result) AS rsSd
							FROM ".$this->amis_db.".ami2sr_result_radio as rs
							INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
							WHERE asr_dfp_id = ?
							GROUP BY asr_crs_id,asr_cur_id,rs_smdt_id) as summary ON smdt_id = summary.rs_smdt_id 
																	AND summary.asr_crs_id = ag_crs_id
                                                                    AND summary.asr_cur_id = ag_cur_id
				
				WHERE ag_dfp_id = ? 
				AND ag_prs_id = ?
				AND smdt_mdt_id = '1'
				GROUP BY ag_crs_id,ag_cur_id,smdt_id
				ORDER BY ag_crs_id ASC,ag_cur_id ASC,smdt_seq ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->dfp_id, $this->prsId));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมส่วน จำแนกตามรายวิชา 
	
	/*
	* qrySumRsByCrs
	* Get data query summary result by course
	* @input	-
	* @output	Show data query summary result by course
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySumRsByCrs(){
		
		$sql = "SELECT summary.*
				FROM ".$this->amis_db.".ami2sr_assign 
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id 
				INNER JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id	
				INNER JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id	
				INNER JOIN ".$this->eregis_db.".rg_Course as crs ON crs.crsId = ag_crs_id
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen as crsOp ON crsOp.coCrsId = crs.crsId
				INNER JOIN ".$this->eregis_db.".rg_Curriculum as cur ON cur.curId = crsOp.coCurId
				
				LEFT JOIN(SELECT rs.*,ass.asr_crs_id,ass.asr_cur_id, AVG(rs_result) AS rsAvg, 
							STDDEV(rs_result) AS rsSd
							FROM ".$this->amis_db.".ami2sr_result_radio as rs
							INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
							WHERE asr_dfp_id = ?
							GROUP BY asr_crs_id,asr_cur_id) as summary ON summary.asr_crs_id = ag_crs_id
                                                                    AND summary.asr_cur_id = ag_cur_id
				
				WHERE ag_dfp_id = ? 
				AND ag_prs_id = ?
				AND smdt_mdt_id = '1'
				GROUP BY ag_crs_id,ag_cur_id
				ORDER BY ag_crs_id ASC,ag_cur_id ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->dfp_id, $this->prsId));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมทุกส่วน จำแนกตามรายวิชา 
	
	/*
	* qrySumRsAllCrsByDfp
	* Get data query summary result all course by define period
	* @input	-
	* @output	Show data query summary result all course by define period
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySumRsAllCrsByDfp(){
		
		$sql = "SELECT summary.*
				FROM ".$this->amis_db.".ami2sr_assign 
				INNER JOIN ".$this->amis_db.".ami2sr_defind_period ON ag_dfp_id = dfp_id 
				INNER JOIN ".$this->amis_db.".amis_assess_form ON dfp_af_id = af_id	
				INNER JOIN ".$this->amis_db.".amis_section_modelType as mdt ON dfp_af_id = smdt_af_id	
				INNER JOIN ".$this->eregis_db.".rg_Course as crs ON crs.crsId = ag_crs_id
				INNER JOIN ".$this->eregis_db.".rg_CourseOpen as crsOp ON crsOp.coCrsId = crs.crsId
				INNER JOIN ".$this->eregis_db.".rg_Curriculum as cur ON cur.curId = crsOp.coCurId
				
				LEFT JOIN(SELECT rs.*,ass.asr_dfp_id, AVG(rs_result) AS rsAvg, 
							STDDEV(rs_result) AS rsSd
							FROM ".$this->amis_db.".ami2sr_result_radio as rs
							INNER JOIN ".$this->amis_db.".ami2sr_assessor as ass ON ass.asr_id = rs_asr_id 
							WHERE asr_dfp_id = ?
							GROUP BY asr_dfp_id) as summary ON summary.asr_dfp_id = ag_dfp_id
				
				WHERE ag_dfp_id = ? 
				AND ag_prs_id = ?
				AND smdt_mdt_id = '1'
				GROUP BY ag_dfp_id
				";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->dfp_id, $this->prsId));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมทุกส่วน ทุกวิชา

	/*
	* get_seleted
	* Get data selected
	* @input	-
	* @output	Show data selected
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_seleted($dfp_id,$rs_sqtmdt_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_result_radio 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
				
				WHERE asr_dfp_id = ?
				AND asr_co_id = ? 
				AND rs_sqtmdt_id = ?
				AND rs_smdt_id = ?
				";
		
		$query = $this->db->query($sql, array($dfp_id, $asr_co_id, $rs_sqtmdt_id, $rs_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมทุกส่วน ทุกวิชา

	/*
	* get_sum_rublic
	* Get data summary rublic
	* @input	-
	* @output	Show data summary rublic
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_sum_rublic($dfp_id,$rs_smdt_id,$asr_co_id,$rs_result){
			
		$sql = "SELECT rs_result,sum(rs_result) as summary 
				FROM ".$this->amis_db.".ami2sr_result_radio 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
				
				WHERE asr_dfp_id = ?
				AND asr_co_id = ? 
				AND rs_smdt_id = ?
				AND rs_result = ?
				";
		
		$query = $this->db->query($sql, array($dfp_id, $asr_co_id, $rs_smdt_id,$rs_result));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมทุกส่วน ทุกวิชา

	/*
	* get_sum_all_rublic
	* Get data summary all rublic
	* @input	-
	* @output	Show data summary all rublic
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_sum_all_rublic($dfp_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT sum(rs_result) as summary 
				FROM ".$this->amis_db.".ami2sr_result_radio 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
				
				WHERE asr_dfp_id = ?
				AND asr_co_id = ? 
				AND rs_smdt_id = ?
				";
		
		$query = $this->db->query($sql, array($dfp_id, $asr_co_id, $rs_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}//ผลรวมทุกส่วน ทุกวิชา


}
?>