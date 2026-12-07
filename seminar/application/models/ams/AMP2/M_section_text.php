<?php
/*
* M_section_text
* Base Data of seminar section text
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_text.php");

class M_section_text  extends Da_section_text  {

	/*
	* getAll
	* Get data all
	* @input	-
	* @output	Show data all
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
				FROM ".$this->amis_db.".amis_section_text 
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
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_text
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
	public function qryMaxSeqQt(){
		$sql = "SELECT IF(ISNULL(MAX(sqtmdt_qt_seq)),0,MAX(sqtmdt_qt_seq)) AS max FROM ".$this->amis_db.".amis_section_text 
				WHERE sqtmdt_sa_id = ? AND sqtmdt_smdt_id = ? AND sqtmdt_level = ? ";
		
		$query = $this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_level));
		//echo $this->db->last_query();
		return $query ;
	}
	
	/*
	* qrySqtmdtWithQt
	* Get data query of section text with question
	* @input	-
	* @output	Show data query of section text with question
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	public function qrySqtmdtWithQt(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_text
				INNER JOIN ".$this->amis_db.".amis_question ON qt_id = sqtmdt_qt_id 
				WHERE sqtmdt_id = ? GROUP BY sqtmdt_id";
		
		$query = $this->db->query($sql, array($this->sqtmdt_id));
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
		$sql = "SELECT 	qt.*, sqtmdt.*, 
						GROUP_CONCAT(rs_result) AS rsGroup, smdt.*
				
				FROM ".$this->amis_db.".amis_section_text AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".ami2sr_result_text AS rs ON rs_sqtmdt_id = sqtmdt_id  AND rs_result != ''
				LEFT JOIN ".$this->amis_db.".ami2sr_assessor AS asr ON asr_id = rs_asr_id 
				WHERE asr_dfp_id = ? AND rs_smdt_id = ? AND asr_crs_id = ? $moreCon GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id, $this->crsId));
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
		
		$sql = "SELECT 	qt.*, sqtmdt.*, 
						GROUP_CONCAT(rs_result) AS rsGroup, smdt.*
				
				FROM ".$this->amis_db.".amis_section_text AS sqtmdt
				INNER JOIN ".$this->amis_db.".amis_question AS qt ON qt_id = sqtmdt_qt_id
				INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt_id = sqtmdt_smdt_id
				LEFT JOIN ".$this->amis_db.".ami2sr_result_text AS rs ON rs_sqtmdt_id = sqtmdt_id  AND 
																		rs_result != ''
				INNER JOIN ".$this->amis_db.".ami2sr_assessor AS ass ON asr_id = rs_asr_id														
 
				WHERE asr_dfp_id = ? 
						AND sqtmdt_smdt_id = ? 
						AND asr_crs_id = $crsId
						$cond
				GROUP BY sqtmdt_id ORDER BY sqtmdt_qt_seq ASC, sqtmdt_level ASC";
		
		$query = $this->db->query($sql, array($this->dfp_id, $this->sqtmdt_smdt_id));
		//echo $this->db->last_query();
		return $query ;
	}

	/*
	* get_seleted
	* Get data from select
	* @input	-
	* @output	Show data from select
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_seleted($dfp_id,$rs_sqtmdt_id,$rs_smdt_id,$asr_co_id){
			
		$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_result_text 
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
}
?>