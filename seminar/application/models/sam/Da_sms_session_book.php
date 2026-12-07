<?php

include_once("Sms_model.php");

/*
* Da_sms_session_book
* Base Data of Seminar_session_book_temp
* @author Chanyapat Arponhirun
* @Create Date 2566-06-1
*/

class Da_sms_session_book extends Sms_model
{
    public $sst_id;
    public $sst_ps_id;
    public $sst_ss_id;
    public $sst_ss_seq;
    public $sst_mc_ss_id;
    public $sst_mc_duration;
    public $sst_created_at;
    public $sst_updated_at;
    public $date;
    public $last_insert_id;
    function __construct()
    {
        parent::__construct();
    }

    /*
	* insert
	* insert    data to database sesion_book_temp
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
    function insert()
    {
        $sql = "INSERT INTO " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp (sst_id, sst_ps_id, sst_ss_id, sst_ss_seq, sst_mc_ss_id, sst_mc_duration, sst_created_at, sst_updated_at)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db_SMS->query($sql, array($this->sst_id, $this->sst_ps_id, $this->sst_ss_id, $this->sst_ss_seq, $this->sst_mc_ss_id, $this->sst_mc_duration, $this->sst_created_at, $this->sst_updated_at));
        $this->last_insert_id = $this->db_SMS->insert_id();
    }

    /*
	* update_seminar
	* update    data to database sesion_book_temp
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
    function update_seminar()
    {
        $sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp
        SET	sst_ss_id=?, sst_updated_at=?
        WHERE sst_id=?";
        $this->db_SMS->query($sql, array($this->sst_ss_id, $this->sst_updated_at, $this->sst_id));
    }

    /*
	* update_mc
	* update    data to database sesion_book_temp
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
    function update_mc()
    {
        $sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp
        SET	sst_mc_ss_id=?, sst_mc_duration=?, sst_updated_at=?
        WHERE sst_id=?";
        $this->db_SMS->query($sql, array($this->sst_mc_ss_id, $this->sst_mc_duration, $this->sst_updated_at, $this->sst_id));
    }


    /*
	* delete
	* delete    data to database sesion_book_temp
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
    function delete()
    {
        $sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp
				WHERE sst_id=?";
        $this->db_SMS->query($sql, array($this->sst_id));
    }
}	 //=== end class Da_sms_session_book
