<?php
/*
* Seminar_ranking
* Base Data of samninar person
* @author Poobes
* @Create Date 2560-09-16
*/
?>
<?php

include_once("Sms_model.php");

class Da_sms_ranking extends Sms_model {

	function __construct() {
		parent::__construct();
	}



	/*
	* insert
	* insert person to sms_ranking
	* @input 	ps_id, ss_id, last_rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-01
	*/
	public function insert($ps_id, $rank, $ss_id){
		$sql = "INSERT INTO $this->db_sms.sms_rank(rank_ps_id, rank_seq, rank_status, rank_ss_id)
						VALUES(?,?,'W',?)";
		$query = $this->db_SMS->query($sql, array($ps_id, $rank, $ss_id));
	}// END insert()



	/*
	* sms_rank_update
	* update seminar ranking for person in sms_ranking
	* @input 	ps_id, rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-01
	*/
	public function update($rank, $ps_id){
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_seq = ?
						WHERE rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($rank, $ps_id));
	}// END update()



	/*
	* get_by_key
	* get data in sms_rank by ps_id
	* @input 	ps_id
	* @output 	data in sms_rank
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-01
	*/
	public function get_by_key($ps_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_rank
						WHERE rank_status = 'W' AND rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		return $query;
	}// END get_by_key()

}	 //=== end class Da_sms_session
?>
