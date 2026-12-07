<?php
	include_once("da_program.php");

	class M_program extends Da_program {	
		function __construct() {
			parent::__construct();
		}
		
		function getProgram($CurId){
			$sql = "SELECT * FROM ".$this->eregis_db.".rg_Curriculum INNER JOIN ".$this->eregis_db.".rg_CurriculumConfig ON curCcId = ccId
                        order by ".$CurId;
			$query = $this->db->query($sql);
			return $query;
		}
	}

?>