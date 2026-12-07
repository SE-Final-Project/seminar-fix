 <?php

include_once("amis_model.php");

class Da_program extends Amis_model {		
	
	// PK is curId
	
	public $curId;
	public $curImproveY;
	public $curName;
	public $curNameE;
	public $curAbbr;
	public $curAbbrE;
	public $curDescription;
	public $curDescriptionE;
	public $curMinCredit;
	public $curMinGPAX;
	public $curNumStudyY;
	public $curMaxStudyY;
	public $curNumTmPerY;
	public $curStatus;
	public $curCcId;
	public $curEdgId;
	public $curElvId;
	public $curGtpId;
	public $curClgCode; //add 29/05/57
	public $curDept_id; //add 29/05/57
	public $curDis_id;  //add 29/05/57
	public $curCreateDate;
	public $curCreateUserId;
	public $curUpdateDate;
	public $curUpdateUsLogin;

	public $last_insert_id;

	function Da_program() {
		parent::__construct();
//		$this->load->database('amp', TRUE);
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO $this->eregis_db.rg_Curriculum (curId, curImproveY, curName, curNameE, curAbbr, curAbbrE, curDescription, curDescriptionE, curMinCredit, curMinGPAX, curNumStudyY, curMaxStudyY, curNumTmPerY, curStatus, curCcId, curEdgId, curElvId, curGtpId, curClgCode, curDept_id, curDis_id, curCreateDate, curCreateUserId, curUpdateDate, curUpdateUsLogin)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->curId, $this->curImproveY, $this->curName, $this->curNameE, $this->curAbbr, $this->curAbbrE, $this->curDescription, $this->curDescriptionE, $this->curMinCredit, $this->curMinGPAX, $this->curNumStudyY, $this->curMaxStudyY, $this->curNumTmPerY, $this->curStatus, $this->curCcId, $this->curEdgId, $this->curElvId, $this->curGtpId, $this->curClgCode, $this->curDept_id , $this->curDis_id ,$this->curCreateDate, $this->curCreateUserId, $this->curUpdateDate, $this->curUpdateUsLogin));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE $this->eregis_db.rg_Curriculum 
				SET	curImproveY=?, curName=?, curNameE=?, curAbbr=?, curAbbrE=?, curDescription=?, curDescriptionE=?, curMinCredit=?, curMinGPAX=?, curNumStudyY=?, curMaxStudyY=?, curNumTmPerY=?, curStatus=?, curCcId=?, curEdgId=?, curElvId=?, curGtpId=?, curClgCode=?, curDept_id=?, curDis_id=?, curCreateDate=?, curCreateUserId=?, curUpdateDate=?, curUpdateUsLogin=? 
				WHERE curId=?";	
		$this->db->query($sql, array($this->curImproveY, $this->curName, $this->curNameE, $this->curAbbr, $this->curAbbrE, $this->curDescription, $this->curDescriptionE, $this->curMinCredit, $this->curMinGPAX, $this->curNumStudyY, $this->curMaxStudyY, $this->curNumTmPerY, $this->curStatus, $this->curCcId, $this->curEdgId, $this->curElvId, $this->curGtpId, $this->curClgCode, $this->curDept_id , $this->curDis_id, $this->curCreateDate, $this->curCreateUserId, $this->curUpdateDate, $this->curUpdateUsLogin, $this->curId));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM $this->eregis_db.rg_Curriculum
				WHERE curId=?";
		$this->db->query($sql, array($this->curId));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM $this->eregis_db.rg_Curriculum 
				WHERE curId=?";
		$query = $this->db->query($sql, array($this->curId));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_rg_curriculum
?>