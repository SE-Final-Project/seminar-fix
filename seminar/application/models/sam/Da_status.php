<?php
/*
 @Author :
 @Date :
 @Detail:
 @parameter:
*/

  include_once("Sms_model.php");

  class Da_status extends Sms_model {
	public $st_id;
	public $st_name;
	public $st_active;
	public $st_status;
    public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
    function insert() {
      $sql = "INSERT INTO ".$this->db_sms.".ses_status (`st_id`, `st_name`, `st_active`, `st_status`) VALUES(NULL,?,?,?)";
      $this->db_SMS->query($sql , array($this->st_name, $this->st_active, $this->st_status));
	  $this->last_insert_id = $this->db_SMS->insert_id();
    }

    function update() {
  		// if there is no primary key, please remove WHERE clause.
  		$sql = "UPDATE  ".$this->db_sms.".ses_status
  				SET	st_name=?, st_active=?, st_status = ?
  				WHERE st_id=?";
  		$this->db_SMS->query($sql, array($this->st_name, $this->st_active, $this->st_status, $this->st_id));
		
  	}

    function delete() {
      $sql = "DELETE FROM  ".$this->db_sms.".ses_status
  				WHERE st_id=?";
      $this->db_SMS->query($sql , array($this->st_id));
    }


    function get_by_key($withSetAttributeValue=FALSE) {
  		$sql = "SELECT *
  				FROM  ".$this->db_sms.".ses_status
  				WHERE st_id=?";
  		$query = $this->db_SMS->query($sql, array($this->st_id));
  		if ( $withSetAttributeValue ) {
  			$this->row2attribute( $query->row() );
  		} else {
  			return $query ;
  		}
  	}

  } // end class Da_status
?>
