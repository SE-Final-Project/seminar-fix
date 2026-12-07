<?php
/*
* M_section_range
* Base Data of seminar section range
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_range.php");

class M_section_range extends Da_section_range {

	/*
	* getAll
	* Get data all
	* @input	- 
	* @output	Show data all
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAll($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY "; 
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_range 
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
	function qryQtBySmdt(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_range
				INNER JOIN ".$this->amis_db.".amis_question ON qt_id = sqtmdt_qt_id 
				INNER JOIN ".$this->amis_db.".amis_section_modelType ON smdt_id = sqtmdt_smdt_id 
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryMaxSeqQt
	* Get data query of max seqence question 
	* @input	- 
	* @output	Show data query of max seqence question 
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryMaxSeqQt(){
		$sql = "SELECT IF(ISNULL(MAX(sqtmdt_qt_seq)),0,MAX(sqtmdt_qt_seq)) AS max FROM ".$this->amis_db.".amis_section_range
				WHERE sqtmdt_sa_id = ? AND sqtmdt_smdt_id = ? AND sqtmdt_level = ? AND (sqtmdt_parent = ? OR ISNULL(sqtmdt_parent)) ";
		
		$query = $this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_level, $this->sqtmdt_parent));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithQtWithSub
	* Get data query question with substr
	* @input	- 
	* @output	Show data query question with substr
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySqtmdtWithQtWithSub(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_range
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
				
				FROM ".$this->amis_db.".amis_section_range AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				LEFT JOIN ( SELECT *, AVG(rs_result) AS rsAvg, 
								SUM(rs_result) AS rsSum, 
								COUNT(rs_result) AS rsCount, 
								STDDEV(rs_result) AS rsSd,
								MAX(rs_result) AS rsMax,
								MIN(rs_result) AS rsMin,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_result_range 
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
					FROM ".$this->amis_db.".ami2sr_result_range 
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
					FROM ".$this->amis_db.".ami2sr_result_range 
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
	* Get data query with result data
	* @input	- 
	* @output	Show data query with result data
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
		$sql = "SELECT 	rs_result
				FROM ".$this->amis_db.".ami2sr_result_range AS rs
				INNER JOIN ".$this->amis_db.".amis_section_range AS sqt ON sqtmdt_id = rs_sqtmdt_id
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
				
				FROM ".$this->amis_db.".amis_section_range AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				LEFT JOIN ( SELECT *, CAST( AVG(rs_result) AS DECIMAL(5,2) ) AS rsAvg, 
								CAST( SUM(rs_result) AS DECIMAL(5,2) ) AS rsSum, 
								CAST( COUNT(rs_result) AS DECIMAL(5,2) ) AS rsCount, 
								CAST( STDDEV(rs_result) AS DECIMAL(5,2) ) AS rsSd,
								CAST( MAX(rs_result) AS DECIMAL(5,2) ) AS rsMax,
								CAST( MIN(rs_result) AS DECIMAL(5,2) ) AS rsMin,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_assessor 
						INNER JOIN ".$this->amis_db.".ami2sr_result_range AS ass ON asr_id = rs_asr_id
						WHERE asr_dfp_id = ? 
						AND asr_crs_id = $crsId
						$cond
				GROUP BY rs_sqtmdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 
				LEFT JOIN ".$this->amis_db.".amis_rubric_detail AS rbd ON rbd_rb_id = rb_id AND 
																		result.rsAvg BETWEEN rbd_min AND rbd_max 
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsBySmdtByOption_sec
	* Get dat query question with result by section modeltype by option
	* @input	- 
	* @output	Show dat query question with result by section modeltype by option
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
				
				FROM ".$this->amis_db.".amis_section_range AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				
				INNER JOIN ( SELECT *, CAST( AVG(rs_result) AS DECIMAL(5,2) ) AS rsAvg, 
								CAST( SUM(rs_result) AS DECIMAL(5,2) ) AS rsSum, 
								CAST( COUNT(rs_result) AS DECIMAL(5,2) ) AS rsCount, 
								CAST( STDDEV(rs_result) AS DECIMAL(5,2) ) AS rsSd,
								GROUP_CONCAT(rs_result) AS rsGroup
								
						FROM  ".$this->amis_db.".ami2sr_assessor
						LEFT JOIN ".$this->amis_db.".ami2sr_result_range ON asr_id = rs_asr_id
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
	* qryQtWithForShowData
	* Get data query question with for show data
	* @input	- 
	* @output	Show data query question with for show data
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithForShowData(){		
		$sql = "SELECT 	*
				FROM ".$this->amis_db.".amis_section_range	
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
					FROM ".$this->amis_db.".ami2sr_result_range as rs
					INNER JOIN ".$this->amis_db.".amis_section_range as qt on sqtmdt_smdt_id = rs_smdt_id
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
	* get_seleted
	* Get data selected
	* @input	- 
	* @output	Show data selected
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_seleted($dfp_id,$rs_sqtmdt_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_result_range 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id
				
				WHERE asr_dfp_id = ? 
				AND asr_co_id = ?
				AND rs_sqtmdt_id = ?
				AND rs_smdt_id = ?
				";
		
		$query = $this->db->query($sql, array($dfp_id, $asr_co_id, $rs_sqtmdt_id, $rs_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}

	/*
	* get_sum_rublic
	* Get data summary rublic
	* @input	- 
	* @output	Show data summary rublic
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_sum_rublic($dfp_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT rs_result,sum(rs_result) as summary 
				FROM ".$this->amis_db.".ami2sr_result_range 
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