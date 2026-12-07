<?php
	/*
		Description for Controller/Model/View : Model สำหรับตาราง Da_ppm_project
		Last Update By : Anupun Suwankornkij
		Last Update : 29/10/2558
	*/
?>
<?php
	include_once("Da_ppm_group.php");
	class M_ppm_group extends Da_ppm_group {
		//########################################################
	
	
	
	public function Get_all() {
		$sql = "SELECT * FROM ".$this->oppms->database.".ppm_group ORDER BY grp_id";
		return $this->oppms->query($sql);
	}
	
	   //###################################################################
        /*
        Function Name : GetGroupByOrderName
		Creator : Unknown
		Last Edit By :  Unknown
		Last Update : 10/11/2558
		Role : Get name sort by name 
		References : - 1.Project
					 - 2.Admin 
		Variable : $sql = sql use query data name
        */
        public function GetGroupByOrderName(){
            $sql = "SELECT * FROM ".$this->oppms->database.".ppm_group 
					ORDER BY grp_id ASC";
            return $this->oppms->query($sql,array());
        }
	//###################################################################
	
    //###################################################################
        /*
        Function Name : GetGroupByLastUpdate
		Creator : Unknown
		Last Edit By :  Unknown
		Last Update : Unknown
		Role : Unknown
		References : 1.Admin
		Variable : Unknown
        */
        public function GetGroupByLastUpdate(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_group 
					WHERE grp_id = (SELECT max(grp_id) FROM ".$this->oppms->database.".ppm_group)";
			return $this->oppms->query($sql,array());
		}
			
	//###################################################################
        /*
        Function Name : GetGroupById
		Creator : Unknown
		Last Edit By :  Unknown
		Last Update : 10/11/2558
		Role : get data by grp_id 
		References : 1.Admin
		Variable : 
        */
		public function GetGroupById(){
			$sql = "SELECT * FROM ".$this->oppms->db.".ppm_group 
					WHERE grp_id = ?";
			return $this->oppms->query($sql,array($this->grp_id));
		}
	//###################################################################
	

	}
?>