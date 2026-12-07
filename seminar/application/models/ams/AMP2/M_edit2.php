<?php

class M_Question extends Amis_model {	

	public qt_id;
	public qt_detail;
	public qt_negative;

		public function __construct(){
		parent::__construct();
		}
			
		function update() {
			// if there is no primary key, please remove WHERE clause.
			$sql = "UPDATE ".$this->amis_db.".amis_assess_form  
					SET	qt_id=?,qt_detail=?,qt_negative=?  WHERE qt_id=?";	
			$this->db->query($sql, array($this->qt_id, $this->qt_detail, $this->qt_negative $this->qt_id));	
		}
?>

