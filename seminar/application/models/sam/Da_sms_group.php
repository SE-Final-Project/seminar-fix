<?php
include_once("Sms_model.php");

/*
* Da_sms_group
* Base Data of Da_sms_group to Manage Group Management 
* @author	Pitchsirin, Wanichaya
* @Create Date 2562-01-21
*/
class Da_sms_group extends Sms_model {

	public $gp_id;
	public $gp_master_name;
	public $gp_master;
	public $gp_quota;
	public $gp_thm_id;
	public $gp_datetime;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

	/*
	* get_by_key
	* You have to assign primary key value before call this function.
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN sms_theme
				ON sms_theme.thm_id = sms_group.ps_thm_id
				WHERE gp_id=? AND gp_thm_id=?";
		$query = $this->db_SMS->query($sql, array($this->gp_id, $this->gp_thm_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}	 //=== end class Da_sms_group
?>
