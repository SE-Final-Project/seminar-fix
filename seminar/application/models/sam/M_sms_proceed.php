<?php
/*
* M_sms_proceed
* Select jounal matching with user
* @input	type doc and data doc
* @output	-
* @author	Thud, Wanichaya
* @Create Date 2562-01-17
*/
?>
<?php
include_once("Da_sms_proceed.php");

class M_sms_proceed extends Da_sms_proceed {
	/*
	* get_all
	* Show data all
	* @input	-
	* @output	Get all source from proceedtopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}#check value
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_check
	* Show data from check
	* @input	-
	* @output	Get check proceeding matching with student
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_check(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding.pro_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* approve_pro
	* Show data not approve proceeding
	* @input	-
	* @output	Not approve proceeding
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function approve_pro($pro_ps,$pro_id){
		$sql = "UPDATE ".$this->config->item("prefix_db")."proceeding
						SET pro_status = 'Y' WHERE pro_id = \"".$pro_id."\" ";
		$this->db_SMS->query($sql);
	}
	
	/*
	* not_approve_jou
	* Show data not approve proceeding
	* @input	-
	* @output	Not approve proceeding
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function not_approve_pro($pro_ps,$pro_id){
		$sql = "UPDATE ".$this->config->item("prefix_db")."proceeding
						SET pro_status = 'N' , pro_active_status = 'N'  WHERE pro_id = \"".$pro_id."\" ";
						$this->db_SMS->query($sql);
	}

} // end class M_sms_journal
?>
