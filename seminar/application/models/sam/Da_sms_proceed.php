<?php
/*
* Da_sms_proceed
* Insert proceeding topic
* @input	type doc and data doc
* @output	-
* @author	Thud, Wanichaya
* @Create Date 2562-01-21
*/
?>
<?php
include_once("Sms_model.php");

class Da_sms_proceed extends Sms_model {

	// PK is prep_id, prep_index, prep_ps_id, prep_fw_id
	public $pro_id;
	public $pro_index;
	public $pro_title;
	public $pro_intro;
	public $pro_name;
	public $pro_vol;
	public $pro_fre;
	public $pro_datetime;
	public $pro_status;
	public $pro_month;
	public $pro_year;
	public $pro_ps_id;
	public $pro_fw_id;
	public $pro_start;
	public $pro_end;
	public $pro_pag1;
	public $pro_pag2;
	public $pro_source;
	public $last_insert_id;
	public $pro_active_status;

	function __construct() {
		parent::__construct();
	}

	/*
	* insert
	* Insert data
	* @input	Form proceeding topic
	* @output	-
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding (pro_active_status,pro_id, pro_month, pro_year, pro_index, pro_title, pro_source, pro_name, pro_vol, pro_fre, pro_start, pro_end, pro_pag1, pro_pag2, pro_intro, pro_datetime, pro_ps_id, pro_fw_id, pro_status)
				VALUES(?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->pro_active_status,$this->pro_id, $this->pro_month, $this->pro_year, $this->pro_index, $this->pro_title, $this->pro_source, $this->pro_name, $this->pro_vol, $this->pro_fre, $this->pro_start, $this->pro_end, $this->pro_pag1, $this->pro_pag2, $this->pro_intro, $this->pro_datetime, $this->pro_ps_id, $this->pro_fw_id, $this->pro_status));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}

	/*
	* insert_active
	* Insert status
	* @input	-
	* @output	Add status
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/
	 function insert_active($active){

		 $sql = "UPDATE ".$this->config->item("prefix_db")."proceeding
						 SET pro_active_status = 'Y' WHERE pro_index =\"".$active."\" ";
 		$this->db_SMS->query($sql);
 	}
	/*
	* insert_old_active
	* Update status
	* @input	-
	* @output	Change status
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/
 	function insert_old_active($old_active){
		$sql = "UPDATE ".$this->config->item("prefix_db")."proceeding
						SET pro_active_status = 'N' WHERE pro_index = \"".$old_active."\" ";
		$this->db_SMS->query($sql);
 	}

	/*
	* delete_proceedings_topic
	* Get data delete
	* @input	-
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-01-21
	*/
	function delete_proceedings_topic($id_topic)
	{

		$sql = "DELETE  FROM ".$this->config->item("prefix_db")."proceeding WHERE pro_id = ".$id_topic;
		$sql_key = "DELETE  FROM ".$this->config->item("prefix_db")."proceed_key WHERE pk_pro_id = ".$id_topic;
		$this->db_SMS->query($sql);
		$this->db_SMS->query($sql_key);
	}

}	 //=== end class Da_sms_pre_paper
?>
