<?php
/*
* M_section_modeltype
* Base Data of section modeltype
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_section_modeltype.php");

class M_Section_modeltype extends Da_Section_modeltype {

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
				FROM ".$this->amis_db.".amis_section_modelType 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	* qrySmdtBySa
	* Get data query section modeltype by Sa
	* @input	-
	* @output	Show data query section modeltype by Sa
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySmdtBySa(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_modelType 
			LEFT JOIN ".$this->amis_db.".amis_model ON md_id = smdt_md_id
			INNER JOIN ".$this->amis_db.".amis_model_type ON mdt_id = smdt_mdt_id 
			WHERE smdt_sa_id = ? GROUP BY smdt_id ORDER BY smdt_seq ASC";
		$query = $this->db->query($sql,array($this->smdt_sa_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	/*
	* qrySmdtRadioByAf
	* Get data query section modeltype by Af
	* @input	-
	* @output	Show data query section modeltype by Af
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySmdtRadioByAf(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_modelType 
				WHERE smdt_af_id = ? AND smdt_mdt_id = '1'
				ORDER BY smdt_seq ASC";
		$query = $this->db->query($sql,array($this->smdt_af_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	/*
	* qrySmdtBySaAndMdt
	* Get data query section modeltype and modeltype by sa
	* @input	-
	* @output	Show data query section modeltype and modeltype by sa
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qrySmdtBySaAndMdt(){
		$sql = "SELECT amis_section_modelType.*,amis_model.* FROM ".$this->amis_db.".amis_section_modelType 
			LEFT JOIN ".$this->amis_db.".amis_model ON md_id = smdt_md_id
			WHERE smdt_sa_id = ? AND smdt_mdt_id = ? GROUP BY smdt_id ORDER BY smdt_seq ASC";
		$query = $this->db->query($sql,array($this->smdt_sa_id,$this->smdt_mdt_id));
		return $query;
	}
} // end class M_amis_section_modeltype
?>