<?php

include_once("Da_sms_session_book.php");

/*
* M_sms_session_book
* Base Data of Seminar_session_book_temp
* @author Chanyapat Arponhirun
* @Create Date 2566-05-26
*/
class M_sms_session_book extends Da_sms_session_book
{

	/* 
	* get_all_session_book_temp
	* Show All data session_book_temp
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function get_all_session_book_temp()
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_data_session_list
	* Show All data booking
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function get_data_session_list_seminar_all($ss_year)
	{
		$sql = "SELECT *
				FROM sms_session
				LEFT JOIN sms_person 
				ON sms_session.ss_id = sms_person.ps_ss_id
				WHERE sms_person.ps_year = " . $ss_year . "
				ORDER BY ss_date, ps_thm_id, ps_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_data_session_list
	* Show All data booking
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function get_data_session_list_seminar($ss_year)
	{
		$sql = "SELECT *
				FROM sms_session
				INNER JOIN sms_session_book_temp 
				ON sms_session.ss_id = sms_session_book_temp.sst_ss_id
				LEFT JOIN sms_person 
				ON sms_person.ps_id = sms_session_book_temp.sst_ps_id
				WHERE sms_person.ps_year = " . $ss_year . "
				ORDER BY ss_date, ps_seq, sst_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_data_session_list
	* Show All data booking
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function get_data_session_list_mc($ss_year)
	{
		$sql = "SELECT *
				FROM sms_session
				INNER JOIN sms_session_book_temp 
				ON sms_session.ss_id = sms_session_book_temp.sst_mc_ss_id
				LEFT JOIN sms_person 
				ON sms_person.ps_id = sms_session_book_temp.sst_ps_id
				WHERE sms_person.ps_year = " . $ss_year . "
				ORDER BY sst_ss_id, sst_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_data_session_list
	* Show All data booking
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function get_data_session_list_not_book_seminar($ss_year)
	{
		$sql = "SELECT *
				FROM sms_person
				WHERE sms_person.ps_id NOT IN
					(SELECT sms_session_book_temp.sst_ps_id
		  			FROM sms_session
		   			INNER JOIN sms_session_book_temp 
					ON sms_session.ss_id = sms_session_book_temp.sst_ss_id 
					WHERE sms_session.ss_year = " . $ss_year . ")
		  			AND sms_person.ps_year = " . $ss_year . "";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_data_session_list
	* Show All data booking
	* @input 	-
	* @output 	Show data session_book_temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	function check_list_seminar($ss_year)
	{
		$sql = "SELECT *
				FROM sms_session
				INNER JOIN sms_session_book_temp 
				ON sms_session.ss_id = sms_session_book_temp.sst_ss_id
				LEFT JOIN sms_person 
				ON sms_person.ps_id = sms_session_book_temp.sst_ps_id
				WHERE sms_person.ps_year = " . $ss_year . "
				ORDER BY ss_date, ps_seq, sst_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_check_date
	* Select data date to Check date to data base
	* @input 	ss_ch_date
	* @output 	Id date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2566-06-1
	*/
	function get_check_date($ss_ch_date)
	{
		$sql = "SELECT ss_id,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_temp
				WHERE '" . $ss_ch_date . "' = ss_date";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* getUser
	* Show All data user from person
	* @input 	-
	* @output 	Show data user from person
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-05
	*/
	function getUser()
	{
		$a = $this->session->userdata('UsID');
		$cmd = "SELECT * FROM sms_person WHERE ps_person_id = $a";
		$query = $this->db_SMS->query($cmd);
		return $query;
	}


	/* 
	* search_date
	* Show data date
	* @input 	id
	* @output 	Show data date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2566-06-1
	*/
	function search_date($id)
	{
		$sql = "SELECT * FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				WHERE ss_date = '" . $id . "'
				";
		$query = $this->db_SMS->query($sql, array($this->ss_date));

		return $query;
	}

	/* 
	* count_all_session
	* Count data session 
	* @input 	ss_year
	* @output 	Show data count session and session book
	* @author 	chanyapat
	* @Create Date 	2566-07-12
	*/
	function count_all_session($ss_year)
	{
		$sql = "SELECT sms_session.*, temp_mc.count_mc_1, temp_mc.count_mc_2, temp_normal.count_normal
				FROM sms_session
				LEFT JOIN (SELECT *, sum(if(sst_mc_duration = 1,1,0)) as count_mc_1, sum(if(sst_mc_duration = 2,1,0)) as count_mc_2
					FROM  sms_session_book_temp
					WHERE sst_mc_ss_id != 0 AND sst_mc_ss_id is not NULL
					GROUP BY sst_mc_ss_id) 
				temp_mc ON ss_id = temp_mc.sst_mc_ss_id
					LEFT JOIN (SELECT *, count(sst_ss_id) as count_normal
						FROM  sms_session_book_temp
						-- WHERE sst_mc_ss_id = 0 
						GROUP BY sst_ss_id) 
				temp_normal ON ss_id = temp_normal.sst_ss_id
		
				WHERE ss_year = " . $ss_year . "
				ORDER BY ss_date";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* count_all_session_by_date
	* Count data session 
	* @input 	ss_year
	* @output 	Show data count session and session book
	* @author 	chanyapat
	* @Create Date 	2566-07-12
	*/
	function count_session_by_id($ss_id)
	{
		$sql = "SELECT sms_session.*, temp_mc.count_mc_1, temp_mc.count_mc_2, temp_normal.count_normal
				FROM sms_session
				LEFT JOIN (SELECT *, sum(if(sst_mc_duration = 1,1,0)) as count_mc_1, sum(if(sst_mc_duration = 2,1,0)) as count_mc_2
					FROM  sms_session_book_temp
					WHERE sst_mc_ss_id != 0 AND sst_mc_ss_id is not NULL
					GROUP BY sst_mc_ss_id) 
				temp_mc ON ss_id = temp_mc.sst_mc_ss_id
					LEFT JOIN (SELECT *, count(sst_ss_id) as count_normal
						FROM  sms_session_book_temp
						GROUP BY sst_ss_id) 
				temp_normal ON ss_id = temp_normal.sst_ss_id
		
				WHERE ss_id = " . $ss_id . "
				ORDER BY ss_date";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_session_years
	* get all year in sms_session
	* @input 	-
	* @output 	all year in sms_session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_session_years()
	{
		$sql = "SELECT ss_year FROM $this->db_sms.sms_session ORDER BY ss_id DESC LIMIT 1";
		$query = $this->db_SMS->query($sql);
		return $query;
	} // END get_session_years()

	/*
	* get_last_session_years
	* get all year in sms_session
	* @input 	-
	* @output 	all year in sms_session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_last_session_years()
	{
		$sql = "SELECT DISTINCT(ss_year)
						FROM $this->db_sms.sms_session
						GROUP BY ss_year
						ORDER BY ss_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	} // END get_last_session_years()

	/*
	* get_student_amount_not_in_seminar_temp_by_year
	* get preson amount that is not in semainar session by post_year form controller
	* @input 	year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_student_amount_not_in_seminar_temp_by_year($year)
	{
		$sql = "SELECT COUNT(*) AS std_amount_not_in_seminar
						FROM $this->db_sms.sms_person
						WHERE ps_year = ? AND ps_seq = '0' AND ps_gp_id != '0'";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	} // END get_student_amount_not_in_seminar_temp_by_year()

	/*
	* get_all_booking_in_seminar_temp_by_year
	* get preson amount that is not in semainar session by post_year form controller
	* @input 	year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_all_booking_in_seminar_temp_by_id($sst_ss_id, $ps_id)
	{
		$sql = "SELECT COUNT(*) AS all_book
						FROM $this->db_sms.sms_session_book_temp
						WHERE sst_ss_id = '" . $sst_ss_id . "' AND sst_ps_id != '" . $ps_id . "'";
		$query = $this->db_SMS->query($sql);
		return $query;
	} // END get_all_booking_in_seminar_temp_by_year

	/*
	* check_mc_in_seminar_temp_by_year
	* ckeck mc list that is in semainar temp of selected session by ss_year form controller
	* @input 	year, ss_date
	* @output 	mc list that is in semainar session temp
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-03
	*/
	public function check_mc_in_seminar_temp_by_year($year, $ss_date)
	{
		$sql = "SELECT *
						FROM $this->db_sms.sms_session_book_temp
						WHERE sst_ps_id = ? AND sst_mc_ss_id NOT IN
							(SELECT ss_id
								FROM $this->db_sms.sms_session
								WHERE ss_year = ? AND ss_date = '" . $ss_date . "')";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	} // END check_mc_not_in_seminar_temp_by_year()

	/*
	* get_last_seminar_rank_by_session_id
	* get last seminar rank in selected session
	* @input 	ss_id
	* @output 	last seminar rank in selected session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_last_seminar_rank_by_session_id($ss_id)
	{
		$sql = "SELECT MAX(rank_seq) AS last_rank
						FROM $this->db_sms.sms_rank
						LEFT JOIN $this->db_sms.sms_person ON ps_id = rank_ps_id
						WHERE rank_status != 'C' AND rank_ss_id = ?";
		$query = $this->db_SMS->query($sql, array($ss_id));
		return $query;
	} // END get_last_seminar_rank_by_session_id()

	/*
	* add_seminar_list
	* add selected preson to sms_ranking
	* @input 	ps_id, ss_id, last_rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function add_seminar_list($ps_id, $last_rank, $ss_id)
	{
		$this->insert($ps_id, $last_rank, $ss_id);
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = ?, ps_ss_id = ?
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($last_rank, $ss_id, $ps_id));
	} // END add_seminar_list()

	/*
	* add_mc_list
	* add selected mc to sms_mc
	* @input 	ps_id, ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function add_mc_list($ps_id, $ss_id, $mc_duration)
	{
		$sql = "INSERT INTO $this->db_sms.sms_mc(mc_ps_id , mc_duration , mc_status , mc_ss_id )
						VALUES(?,?,'Y',?)";
		$query = $this->db_SMS->query($sql, array($ps_id, $mc_duration, $ss_id));
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_mc_id = (SELECT MAX(mc_id) FROM $this->db_sms.sms_mc WHERE mc_ps_id = ?)
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id, $ps_id));
	} // END add_mc_list()

	/*
	* update_seminar_rank
	* update preson ranking in seminar ranking
	* @input 	ps_id, rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function update_seminar_rank($ps_id, $rank)
	{
		$sql = "UPDATE $this->db_sms.sms_person, $this->db_sms.sms_rank
						SET ps_seq = ?
						WHERE rank_ps_id = ps_id AND rank_status != 'C' AND ps_id = ?";
		$query = $this->db_SMS->query($sql, array($rank, $ps_id));
		// $this->sms_rank_update($rank, $ps_id);
	} // END update_seminar_rank()

	/*
	* delete_seminar_rank
	* delete preson list in seminar ranking
	* @input 	post_seminar_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function delete_seminar_rank($ps_id)
	{
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = '0', ps_ss_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_status = 'C'
						WHERE rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
	} // END delete_seminar_rank()


	/*
	* delete_mc_list
	* delete preson list in seminar ranking
	* @input 	post_seminar_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function delete_mc_list($ps_id)
	{
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_mc_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_mc
						SET mc_status = 'C'
						WHERE mc_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
	} // END delete_mc_list()

	/*
	* update_seminar_session
	* update preson to another session
	* @input 	ps_id, ss_id, last_rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function update_seminar_session($ps_id, $ss_id, $last_rank)
	{
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = '0', ps_ss_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_status = 'C'
						WHERE rank_status = 'W' AND rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$this->add_seminar_list($ps_id, $last_rank, $ss_id);
	} // END update_seminar_session()

	/*
	* get_seminar_mc
	* get mc in selected session
	* @input 	ss_id
	* @output 	mc list in selected session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_seminar_mc($session_id)
	{
		$sql = "SELECT *
						FROM $this->db_sms.sms_mc
						LEFT JOIN $this->db_sms.sms_person ON ps_id = mc_ps_id
						WHERE mc_status = 'Y' AND mc_ss_id = ?
						ORDER BY mc_duration ASC";
		$query = $this->db_SMS->query($sql, array($session_id));
		return $query;
	} // END get_seminar_mc()

	/*
	* get_session_id_by_date
	* get session id by date
	* @input 	ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_session_id_by_date($date)
	{
		$sql = "SELECT ss_id
						FROM $this->db_sms.sms_session
						WHERE ss_date = ?
						LIMIT 1";
		$query = $this->db_SMS->query($sql, array($date));
		return $query;
	} // END get_session_id_by_date()

	/*
	* reject_pre
	* change status presentation of preson to rejected (Evaluate status)
	* @input 	ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2561-02-20
	* @Update 	2562-02-31
	*/
	public function reject_pre($ps_id)
	{
		$sql = "SELECT sfe_id
						FROM $this->db_sms.sms_form_evaluate
						WHERE sfe_ps_id = ? AND sfe_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$qu_tmp_sfe_id = $query->result();
		$sql = "UPDATE $this->db_sms.sms_form_evaluate
						SET sfe_active_status = 'N'
						WHERE sfe_ps_id = ?";
		$this->db_SMS->query($sql, array($ps_id));
		pre($qu_tmp_sfe_id);
		foreach ($qu_tmp_sfe_id as $key => $value) {
			pre($value->sfe_id);
			$sql = "UPDATE $this->db_sms.sms_form_ans
							SET sfa_active_status = 'N'
							WHERE sfa_sfe_id = ?";
			$this->db_SMS->query($sql, array($value->sfe_id));
		}
		$this->delete_seminar_rank($ps_id);
	} // END reject_pre()
} // end class M_sms_session_book
