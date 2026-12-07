<?php
/*
* M_section_checkbox
* Base Data of seminar section checkbox
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_checkbox.php");

class M_section_checkbox extends Da_section_checkbox {

	/*
	* getAll
	* Get all data
	* @input	-
	* @output	Show all data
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
				FROM ".$this->amis_db.".amis_section_checkbox 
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
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_checkbox
				INNER JOIN ".$this->amis_db.".amis_question ON qt_id = sqtmdt_qt_id 
				INNER JOIN ".$this->amis_db.".amis_section_modelType ON smdt_id = sqtmdt_smdt_id 
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryMaxSeqQt
	* Get data query of max sequence question
	* @input	-
	* @output	Show data query of max sequence question
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryMaxSeqQt(){
		$sql = "SELECT IF(ISNULL(MAX(sqtmdt_qt_seq)),0,MAX(sqtmdt_qt_seq)) AS max FROM ".$this->amis_db.".amis_section_checkbox
				WHERE sqtmdt_sa_id = ? AND sqtmdt_smdt_id = ? AND sqtmdt_level = ? AND (sqtmdt_parent = ? OR ISNULL(sqtmdt_parent)) ";
		
		$query = $this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_level, $this->sqtmdt_parent));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithQtWithSub
	* Get data query sequence with question
	* @input	-
	* @output	Show data query sequence with question
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySqtmdtWithQtWithSub(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_checkbox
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
		$sql = "SELECT qt.*, sqtmdt.*,  result.*, smdt.* 

				FROM ".$this->amis_db.".amis_section_checkbox AS sqtmdt 
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id 
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id 
				LEFT JOIN ( SELECT *, GROUP_CONCAT(rs_result) AS rsGroup,
												COUNT(rs_result) AS rsCount,
												COUNT(DISTINCT rs_asr_id) AS rsCountAns 
						   FROM ".$this->amis_db.".ami2sr_result_checkbox 
						   INNER JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id 
						   WHERE asr_dfp_id = ? AND asr_crs_id = ? $moreCon
						   GROUP BY rs_sqtmdt_id ) AS result ON result.rs_sqtmdt_id = sqtmdt_id 

				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->crsId, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithRsData
	* Get data query sequence with result data
	* @input	-
	* @output	Show data query sequence with result data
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
		$sql = "SELECT rs.result FROM ".$this->amis_db.".ami2sr_assessor AS asr
				INNER JOIN
						(SELECT *, GROUP_CONCAT(rs_result) AS result
						FROM ".$this->amis_db.".ami2sr_result_checkbox
						WHERE rs_smdt_id = ?
						GROUP BY rs_asr_id, rs_sqtmdt_id ORDER BY rs_id ASC) AS rs ON rs.rs_asr_id = asr_id
				WHERE asr_dfp_id = ? AND asr_crs_id = ? $moreCon
				ORDER BY asr_id ASC";
		
		$query = $this->db->query($sql, array($this->sqtmdt_smdt_id, $this->dfp_id, $this->crsId,));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsBySmdt10
	* Get data query question with result by section modeltype(10)
	* @input	-
	* @output	Show data query question with result by section modeltype(10)
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdt10(){
		$sql = "SELECT 	qt.*, sqtmdt.*, 
						GROUP_CONCAT(rs_result) AS rsGroup,
						COUNT(rs_result) AS rsCount,
						COUNT(DISTINCT rs_asr_id) AS rsCountAns
				
				FROM ".$this->amis_db.".amis_section_checkbox AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				
				LEFT JOIN ".$this->amis_db.".ami2sr_result_checkbox AS rs ON rs_sqtmdt_id = sqtmdt_id 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr ON asr_id = rs_asr_id 
				WHERE asr_dfp_id = ? AND sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsBySmdt2
	* Get data query with result by section modeltype(2)
	* @input	-
	* @output	Show data query with result by section modeltype(2)
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdt2(){
		$sql = "SELECT 	qt.*, sqtmdt.*, 
						GROUP_CONCAT(rs_result) AS rsGroup,
						COUNT(rs_result) AS rsCount,
						COUNT(DISTINCT rs_asr_id) AS rsCountAns
				
				FROM ".$this->amis_db.".amis_section_checkbox AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				LEFT JOIN ".$this->amis_db.".ami2sr_result_checkbox AS rs ON rs_sqtmdt_id = sqtmdt_id AND 
																		rs_dfp_id = ?
				WHERE sqtmdt_smdt_id = ? GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		echo $this->db->last_query();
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
				
		$sql = "SELECT qt.*, sqtmdt.*, rsGroup, rsCount,rsCountAns
				FROM ".$this->amis_db.".amis_section_checkbox AS sqtmdt 
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id 
				LEFT JOIN ".$this->amis_db.".amis_rubric AS rb ON rb_id = smdt_rb_id
				LEFT JOIN
				(
				select rs_sqtmdt_id, GROUP_CONCAT(rs_result) AS rsGroup, COUNT(rs_result) AS rsCount, COUNT(DISTINCT rs_asr_id) AS rsCountAns
				from ".$this->amis_db.".ami2sr_assessor 
					LEFT JOIN ".$this->amis_db.".ami2sr_result_checkbox ON asr_id = rs_asr_id 
				WHERE asr_dfp_id = ?	
				AND asr_crs_id = $crsId 
				$cond
				GROUP BY rs_sqtmdt_id 
				)rs  ON rs_sqtmdt_id = sqtmdt_id
				WHERE sqtmdt_smdt_id = ? 
				GROUP BY sqtmdt_id 
				ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id,$this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithRsBySmdtByOption_sec
	* Get data query question with result by section modeltype by option
	* @input	-
	* @output	Show data query question with result by section modeltype by option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithRsBySmdtByOption_sec($coId,$crsId,$tchId){
		$cond = '';
		$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
		$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
				
		$sql = "
				SELECT GROUP_CONCAT(rs_result) AS rsGroup, COUNT(rs_result) AS rsCount, COUNT(DISTINCT rs_asr_id) AS rsCountAns
				FROM ".$this->amis_db.".ami2sr_assessor 
				LEFT JOIN ".$this->amis_db.".ami2sr_result_checkbox ON asr_id = rs_asr_id 
				WHERE asr_dfp_id = ?
				AND rs_smdt_id = ? 
				AND asr_crs_id = $crsId 
				$cond
				GROUP BY rs_smdt_id 				
				";		
		$query = $this->db->query($sql, array($this->dfp_id,$this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qryQtWithForShowData
	* Get data query question with for show data detail
	* @input	-
	* @output	Show data query question with for show data detail
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qryQtWithForShowData(){		
		$sql = "SELECT 	*
				FROM ".$this->amis_db.".amis_section_checkbox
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
	* Get data of result
	* @input	-
	* @output	Show data of result
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getDataResult($coId,$crsId,$tchId){
			$cond = '';
			$cond.= ($coId!='%')? " AND asr_co_id = $coId" : '' ;
			$cond.= ($tchId!='%')? " AND asr_prs_id = $tchId" : '' ;
			$sql = "SELECT rs.result FROM ".$this->amis_db.".ami2sr_assessor AS asr
					INNER JOIN
						(SELECT *, GROUP_CONCAT(rs_result) AS result
						FROM ".$this->amis_db.".ami2sr_result_checkbox
						WHERE rs_smdt_id = ?
						GROUP BY rs_asr_id, rs_sqtmdt_id ORDER BY rs_id ASC) AS rs ON rs.rs_asr_id = asr_id
						WHERE asr_dfp_id = ? AND asr_crs_id = $crsId $cond
						ORDER BY rs_id, rs_asr_id ASC";
	
			$query = $this->db->query($sql, array($this->sqtmdt_smdt_id, $this->dfp_id));
			//echo $this->db->last_query();
			return $query;
	}

	/*
	* get_seleted
	* Get data of select
	* @input	-
	* @output	Show data of select
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_seleted($dfp_id,$rs_sqtmdt_id,$rs_smdt_id,$result,$asr_co_id){
			
		$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_result_checkbox 
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_id = rs_asr_id

				WHERE asr_dfp_id = ? 
				AND asr_co_id = ?
				AND rs_sqtmdt_id = ?
				AND rs_smdt_id = ?
				AND rs_result = ? 
				
				";
		
		$query = $this->db->query($sql, array($dfp_id, $asr_co_id ,$rs_sqtmdt_id, $rs_smdt_id, $result));
		//echo $this->db->last_query();
		return $query ;
	}

	/*
	* get_sum_rublic
	* Get data of summary rublic
	* @input	-
	* @output	Show data of summary rublic
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_sum_rublic($dfp_id,$rs_smdt_id,$asr_co_id,$rs_result){
			
		$sql = "SELECT rs_result,sum(rs_result) as summary 
				FROM ".$this->amis_db.".ami2sr_result_checkbox 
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
	* Get all data of summary rublic
	* @input	-
	* @output	Show all data of summary rublic
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_sum_all_rublic($dfp_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT sum(rs_result) as summary 
				FROM ".$this->amis_db.".ami2sr_result_checkbox 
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