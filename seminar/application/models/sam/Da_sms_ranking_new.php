<?php

include_once("Sms_model.php");

/*
* Da_sms_ranking_new
* Base Data of Seminar_session_book_temp
* @author Chanyapat Arponhirun
* @Create Date 2566-06-14
*/

class Da_sms_ranking_new extends Sms_model
{
    public $ssr_id;
    public $ssr_year;
    public $ssr_date_start;
    public $ssr_date_end;
    public $ssr_created_at;
    public $ssr_updated_at;
    public $last_insert_id;
    function __construct()
    {
        parent::__construct();
    }

    /*
	* insert
	* insert    data to database 
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-14
	*/
    public function insert($ps_id, $rank, $ss_id)
    {
        $sql = "INSERT INTO $this->db_sms.sms_rank(rank_ps_id, rank_seq, rank_status, rank_ss_id)
						VALUES(?,?,'W',?)";
        $query = $this->db_SMS->query($sql, array($ps_id, $rank, $ss_id));
    } // END insert()

    /*
	* update
	* update    data to database 
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-14
	*/
    public function update($rank, $ps_id)
    {
        $sql = "UPDATE $this->db_sms.sms_rank
						SET rank_seq = ?
						WHERE rank_ps_id = ?";
        $query = $this->db_SMS->query($sql, array($rank, $ps_id));
    } // END update()

    /*
	* get_by_key
	* get_by_key    
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-14
	*/
    public function get_by_key($ps_id)
    {
        $sql = "SELECT *
						FROM $this->db_sms.sms_rank
						WHERE rank_status = 'W' AND rank_ps_id = ?";
        $query = $this->db_SMS->query($sql, array($ps_id));
        return $query;
    } // END get_by_key()

}	 //=== end class Da_sms_ranking_new
