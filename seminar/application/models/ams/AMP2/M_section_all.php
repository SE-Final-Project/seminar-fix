<?php
/*
* M_section_all
* Base Data of seminar section all
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_all.php");

class M_section_all extends Da_section_all {		
	
	/*
	* getAll
	* Get data all
	* @input	-
	* @output	Show data all
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAll() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all";
		$query = $this->db->query($sql);
		return $query;
	}

	/*
	* get_by_key
	* Get data by key
	* @input	-
	* @output	Show data by key
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_by_key() {	
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all WHERE sa_id=?";
		$query = $this->db->query($sql, array($this->sa_id));
		return $query ;
	}

	/*
	* get_by_key_by_af_id
	* Get data by af_id
	* @input	-
	* @output	Show data by af_id
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_by_key_by_af_id() {	
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all left join 
				".$this->amis_db.".amis_model on sa_md_id = md_id left join 
				".$this->amis_db.".amis_rubric on sa_rb_id = rb_id left join 
				".$this->amis_db.".amis_model_type on sa_mdt_id = mdt_id WHERE sa_af_id=? order by sa_seq ASC";
		$query = $this->db->query($sql, array($this->sa_af_id));
		return $query ;
	}
	
	/*
	* get_by_key_by_af_id2
	* Get data by af_id
	* @input	-
	* @output	Show data by af_id
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_by_key_by_af_id2() {	
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all WHERE sa_af_id=? ORDER BY sa_seq ASC";

		$query = $this->db->query($sql, array($this->sa_af_id));
		return $query ;
	}
	
	/*
	* qrySaByAf
	* Get query by af_id
	* @input	-
	* @output	Show query by af_id
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySaByAf() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all WHERE sa_af_id=? ORDER BY sa_seq ASC";

		$query = $this->db->query($sql, array($this->sa_af_id));
		return $query ;
	}
	
	/*
	* qrySectionAllWithModelType
	* Get query section all of modelType
	* @input	-
	* @output	Show query section all of modelType
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySectionAllWithModelType(){
		$sql = " SELECT * FROM ".$this->amis_db.".amis_section_all 
				INNER JOIN ".$this->amis_db.".amis_model_type ON mdt_id = sa_mdt_id 
				INNER JOIN ".$this->amis_db.".amis_assess_form ON af_id = sa_af_id
				WHERE sa_af_id = ? ORDER BY sa_id DESC";

		$query = $this->db->query($sql, array($this->sa_af_id));
		return $query ;
	}
	
	/*
	* qrySectionAllByAttr
	* Get query section all by attribute
	* @input	-
	* @output	Show query section all by attribute
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySectionAllByAttr($condition=""){
		$con = "";
		if(is_array($condition)){
			end($condition);
			$lastk = key($condition);
			foreach($condition as $k=>$r){
				$con .= "$k = '$r'";
				if($k!=$lastk)
					$con .= " AND ";
			}
		}
		
		$sql = " SELECT * FROM ".$this->amis_db.".amis_section_all WHERE ".$con." ORDER BY sa_id ASC ";
		$query = $this->db->query($sql);
		
		return $query;
	}
	
	/*
	* makeOption
	* Get data to make option
	* @input	-
	* @output	Show data to make option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function makeOption($query="",$optional='y'){
		$opt = array();
		if($optional=='y') $opt[''] = '';
		foreach($query->result() as $row) {
			$opt[$row->sa_id] = $row->sa_topic;
		}
		return $opt;
	}

	/*
	* getMaxSeqInSectionAll
	* Get data of max sequence in section all
	* @input	-
	* @output	Show data of max sequence in section all
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getMaxSeqInSectionAll(){
		$sql = " SELECT MAX(sa_seq) AS maxSeq FROM ".$this->amis_db.".amis_section_all WHERE sa_af_id = ? ";
		$query = $this->db->query($sql, array($this->sa_af_id));

		return ($query->result()[0]->maxSeq) ? $query->result()[0]->maxSeq : 0;
	}
	
	/*
	* get_options
	* Get data option
	* @input	-
	* @output	Show data option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_options($optional='y') {
		$query = $this->getAll();
		$opt = array();
		if($optional=='y') $opt[''] = '';
		foreach($query->result() as $row) {
			$opt[$row->sa_id] = $row->sa_topic;
		}
		return $opt;
	}
	
}	 //=== end class M_sequen_weight
?>