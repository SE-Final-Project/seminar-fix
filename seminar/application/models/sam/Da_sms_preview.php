<?php
/*
* Da_sms_preview
* Insert preview
* @input	type doc and data doc
* @output	-
* @author	Wanichaya
* @Create Date 2562-01-21
*/
?>
<?php
include_once("Sms_model.php");

class Da_sms_preview extends Sms_model {

	// PK is pop_id, pop_prep_id

	public $pos_id;
	public $pos_paper;
	public $pos_summary;
	public $pos_presentation;
	public $pos_type_presentation;
	public $pos_type_summary;
	public $pos_type_paper;
	public $pos_status;
	public $pos_date_upload;
	//public $pos_date_end;
	public $pos_ps_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	/* 
	* insert
	* Insert data
	* @input	-
	* @output	Show data paper
	* @author	Chatchai nak-orn, Wanichaya
	* @Create date 2562-01-21
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper (pos_id, pos_paper, pos_summary, pos_presentation, pos_type_presentation, pos_type_summary, pos_type_paper, pos_status, pos_date_upload, pos_ps_id)
		VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

		// ดึงข้อมูลเอกสารและผู้อัปโหลดมาจากฐานข้อมูล
		$this->db_SMS->query($sql, array(
		$this->pos_id,
		$this->pos_paper,
		$this->pos_summary,
		$this->pos_presentation,
		$this->pos_type_presentation,
		$this->pos_type_summary,
		$this->pos_type_paper,
		$this->pos_status,
		$this->pos_date_upload,
		$this->pos_ps_id,
		)
		);

		// เรียกฟังก์ชันเพื่อ insert ข้อมูลเอกสาร
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
	/* 
	* update
	* Update data
	* @input	-
	* @output	Data preview
	* @author	Chatchai nak-orn, Wanichaya
	* @Create date 2562-01-21
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper
				SET	pos_paper=?, pos_summary=?, pos_presentation=?, pos_status=?, pos_date_upload=?, pos_date_end=?, pos_ps_id=?
				WHERE pos_id=?";
		$this->db_SMS->query($sql, array($this->pos_paper, $this->pos_summary, $this->pos_presentation, $this->pos_status, $this->pos_date_upload, $this->pos_date_end, $this->pos_ps_id, $this->pos_id));
	}
	/* 
	* delete
	* Delete data
	* @input	-
	* @output	-
	* @author	Chatchai nak-orn, Wanichaya
	* @Create date : 2562-01-21
	*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper
				WHERE pos_id=?, pos_prep_id=?";
		$this->db_SMS->query($sql, array($this->pos_id, $this->pos_prep_id));
	}

	/*
	 * You have to assign primary key value before call this function.
	 */
	/* 
	* get_by_key
	* Show all data
	* @input	-
	* @output	Show data paper
	* @author	chatchai nak-orn, Wanichaya
	* @Create date 2560-12-19
	*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper
				WHERE pos_id=?, pos_prep_id=?";
		$query = $this->db_SMS->query($sql, array($this->pos_id, $this->pos_prep_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}	 //=== end class Da_sms_post_paper
?>
