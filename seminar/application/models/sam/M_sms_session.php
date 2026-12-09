<?php

include_once("Da_sms_session.php");

/*
* M_sms_session
* Base Data of Seminar_session
* @author Palapol Hinsui
* @Create Date 2560-09-12
*/
class M_sms_session extends Da_sms_session
{

	public  $ss_theme;

	/* 
	* get_all_theme
	* Show All data Theme
	* @input 	-
	* @output 	Show data theme
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all_theme()
	{
		$sql = "SELECT gp_id,gp_master,gp_master_name 
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				WHERE gp_active = 'Y'";
		$query = $this->db_SMS->query($sql);
		return $query;
	} //new getgroup version

	/* 
	* search_date
	* Show data date
	* @input 	id
	* @output 	Show data date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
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
	* get_session
	* Search data session
	* @input 	-
	* @output 	Show data session
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_session()
	{
		$sql = "SELECT * FROM " . $this->db_sms . ".sms_session
				";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* search_string
	* Search data Teacher
	* @input 	-
	* @output 	Show data Teacher
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function search_string()
	{
		$sql = "SELECT gp_id, gp_master FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				WHERE gp_master_name = ?";
		$query = $this->db_SMS->query($sql, array($this->gp_master_name));
		return $query;
	}

	/* 
	* count_session
	* Count data session
	* @input 	sg_id
	* @output 	Show data count session group
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function count_session($sg_id)
	{
		$sql = "SELECT COUNT(sg_ss_id) AS session FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				WHERE sg_ss_id = '" . $sg_id . "' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_all_s
	* Show All data session
	* @input 	-
	* @output 	Show data session
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all_s()
	{

		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				ON sms_session.ss_id = sms_session_group.sg_ss_id
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				ON sms_group.gp_id = sms_session_group.sg_gp_id
				LEFT JOIN " . $this->db_sms . ".sms_person
				ON sms_person.ps_gp_id =  sms_group.gp_id
				LEFT JOIN " . $this->db_sms . ".sms_theme
				ON sms_person.ps_thm_id = sms_theme.thm_id
				GROUP BY ss_date,gp_master_name ORDER BY sms_session.ss_date ASC
				";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* get_all
	* Show All data session
	* @input 	aOrderBy
	* @output 	Show data session
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all($aOrderBy = "", $year)
	{
		$orderBy = "";
		if (is_array($aOrderBy)) {
			$orderBy .= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy .= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy) - 2);
		}

		$sql = "SELECT *FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
			LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
			ON sg_ss_id = ss_id
			WHERE ss_year = '$year'
			GROUP BY ss_date ORDER BY ss_date , ss_id ASC";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* get_group
	* Show data session group
	* @input 	-
	* @output 	Show data session
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_group()
	{
		$sql = "SELECT * FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				ON sg_gp_id = gp_id
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				ON sg_ss_id = ss_id
				WHERE ss_date = ? ";
		$query = $this->db_SMS->query($sql, array($this->ss_date));

		return $query;
	}


	/* 
	* get_person
	* Show data student
	* @input 	gp
	* @output 	Show data student
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_person($gp)
	{
		$temp = explode(",", $gp);

		$sql = "SELECT * FROM " . $this->db_sms . ".sms_person
				LEFT JOIN " . $this->db_sms . ".sms_group
				ON ps_gp_id = gp_id";
		foreach ($temp as $key => $value) {
			$this->gp_master_name = $value;
			$gp_master = $this->search_string()->row()->gp_id;
			if ($key == 0) {
				$sql .= " WHERE (ps_gp_id = '" . $gp_master . "' ";
			} else {

				$sql .= "OR ps_gp_id = '" . $gp_master . "' ";
			}
		}
		$sql .= ")AND ps_ss_id = 0";

		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* get_all_session
	* Show data session
	* @input 	date, group
	* @output 	Show data session
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all_session($date, $group)
	{
		$sql = "SELECT *
 				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group ON sg_ss_id = ss_id ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "group ON sg_gp_id = gp_id ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_gp_id = gp_id ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "theme ON ps_thm_id = thm_id
 		WHERE ss_date = '" . $date . "' AND sg_gp_id = '" . $group . "' AND ps_seq != 0 ORDER BY ps_seq, ss_date, gp_id ASC";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* get_all_person
	* Show data student
	* @input 	group
	* @output 	Show data student
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all_person($group)
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
				WHERE sg_gp_id = '" . $group . "' ORDER BY ps_id ASC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_all_mc
	* Show data teacher ,theam
	* @input 	date
	* @output 	Show data teacher and theam
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_all_mc($date)
	{
		$sql = "SELECT *
		FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "mc ON mc_ss_id = ss_id ";
		$sql .= "LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "theme ON gp_thm_id = thm_id
		WHERE ss_date = '" . $date . "' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}


	/* 
	* get_options
	* Show data teacher to select teacher
	* @input 	optional
	* @output 	Show data teacher
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_options($optional = 'y')
	{
		$qry = $this->get_all();
		if ($optional == 'y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	/* 
	* get_person_group
	* Show data student to view
	* @input 	-
	* @output 	Show data person
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_person_group()
	{
		$sql = "SELECT * FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
				LEFT JOIN " . $this->db_sms . ".sms_group
				ON sms_person.ps_gp_id = sms_group.gp_id
				WHERE sms_person.ps_seq = 0 AND sms_person.ps_gp_id = sms_group.gp_id";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* 
	* get_new_date
	* Show data new date
	* @input 	date
	* @output 	Show date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_new_date($date)
	{
		$sql = "SELECT * FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
			LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
			ON sg_ss_id = ss_id
            LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
			ON sg_gp_id = gp_id
            LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
			ON ss_id = ps_ss_id
            WHERE ss_date = '" . $date . "'
            GROUP BY ps_id
			ORDER BY ps_seq ASC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}


	/* 
	* get_by_year
	* Show data year to Seminar table
	* @input 	-
	* @output 	Show year
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-12
	* @Update 	2562-01-16
	*/
	function get_by_year()
	{
		$sql = "SELECT ss_year,ss_id
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				GROUP BY ss_year
				ORDER BY ss_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_by_date
	* SHow data date to Seminar table
	* @input 	ss_id_year
	* @output 	Show date to Seminar table
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_by_date($ss_id_year)
	{
		$sql = "SELECT ss_date,ss_year,ss_id,sg_gp_id,sg_id,ss_id,sg_ss_id,ss_pre_num,ss_mc_num_fh,ss_mc_num_sh
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group ON sg_ss_id = ss_id
				WHERE '" . $ss_id_year . "' = ss_year
				GROUP BY ss_date
				ORDER BY ss_date DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_by_group
	* Show data group teacher to Seminar table
	* @input 	ss_id_date
	* @output 	Show name Teacher to Seminar table
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_by_group($ss_id_date)
	{
		$sql = "SELECT gp_id,gp_master_name,ss_date,sg_id,ss_pre_num,ss_mc_num_fh,ss_mc_num_sh
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group ON sg_gp_id = gp_id
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session ON sg_ss_id = ss_id
				WHERE '" . $ss_id_date . "' = ss_date
				GROUP BY gp_master_name";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_by_theme
	* Show data theme to Seminar table
	* @input 	ss_id_gp
	* @output 	Show theme to Seminar table
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_by_theme($ss_id_gp)
	{
		$sql = "SELECT ps_gp_id,thm_title,ps_thm_id
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "theme ON ps_thm_id = thm_id
				WHERE '" . $ss_id_gp . "' = ps_gp_id
				GROUP BY thm_title";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_check_date
	* Select data date to Check date to data base
	* @input 	ss_ch_date
	* @output 	Id date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_check_date($ss_ch_date)
	{
		$sql = "SELECT ss_id,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				WHERE '" . $ss_ch_date . "' = ss_date";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* get_check_group
	* Select data group to Check group and date to data base
	* @input 	ss_ch_gp_id, ss_ch_date_id
	* @output 	ID group and date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_check_group($ss_ch_gp_id, $ss_ch_date_id)
	{
		$sql = "SELECT sg_ss_id,sg_gp_id
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				WHERE sg_ss_id = " . $ss_ch_date_id . " AND sg_gp_id = " . $ss_ch_gp_id;
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_check_delgroup
	* Select data group to Check group and date to data base
	* @input 	ss_ch_date
	* @output 	ID group and date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_check_delgroup($ss_ch_date)
	{
		$sql = "SELECT sg_ss_id,sg_gp_id
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				WHERE '" . $ss_ch_date . "' = sg_ss_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_check_year
	* Select data group to Check group and date to data base
	* @input 	-
	* @output 	ID group and date
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	function get_check_year()
	{
		$sql = "SELECT MAX(ps_year) as year
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "person";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year()
	{
		$sql = "SELECT ps_id,ps_name as name1,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 1";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_2
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_2()
	{
		$sql = "SELECT ps_id,ps_name as name2,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 2";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_3
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_3()
	{
		$sql = "SELECT ps_id,ps_name as name3,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 3";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_4
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_4()
	{
		$sql = "SELECT ps_id,ps_name as name4,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 4";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_5
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_5()
	{
		$sql = "SELECT ps_id,ps_name as name5,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 5";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_6
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_6()
	{
		$sql = "SELECT ps_id,ps_name as name6,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 6";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_7
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_7()
	{
		$sql = "SELECT ps_id,ps_name as name7,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 7";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_8
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_8()
	{
		$sql = "SELECT ps_id,ps_name as name8,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 8";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_9
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_9()
	{
		$sql = "SELECT ps_id,ps_name as name9,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 9";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_10
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_10()
	{
		$sql = "SELECT ps_id,ps_name as name10,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 10";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_date_year_11
	* Select data group to Check group, date and year to data base
	* @input 	-
	* @output 	Show name and date
	* @author 	Kanthamanee Waenvised
	* @Update 	2562-01-17
	*/
	function get_date_year_11()
	{
		$sql = "SELECT ps_id,ps_name as name11,ss_date
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "person ON ps_ss_id = ss_id
				WHERE ps_ss_id = 11";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* update_group
	* update data to database sesion_group only group
	* @input 	data id sg_gp_id,sg_id from database session_group
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function update_group()
	{
		$sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				SET	sg_gp_id=?
				WHERE sg_id=?";
		$this->db_SMS->query($sql, array($this->sg_gp_id, $this->sg_id));
	}

	/*
	* update_session
	* update data to database sesion_group only date
	* @input 	data id sg_ss_id,sg_id from database session_group
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function update_session()
	{
		$sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				SET	sg_ss_id=?
				WHERE sg_id=?";
		$this->db_SMS->query($sql, array($this->sg_ss_id, $this->sg_id));
	}

	/*
	* insert_person
	* insert data person seminar 
	* @input 	data seminar person
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function insert_person($val, $value)
	{
		$sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
				SET	ps_ss_id = '" . $val . "'
				WHERE ps_id = '" . $value . "' ";
		$this->db_SMS->query($sql, array($this->ps_gp_id));
	}

	/*
	* insert_session
	* insert data to database sesion_group 
	* @input 	data id database session group
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function insert_session()
	{
		$sql = "INSERT INTO " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group (sg_gp_id, sg_ss_id)
				VALUES(?, ?)";
		$this->db_SMS->query($sql, array($this->sg_gp_id, $this->sg_ss_id));
	}

	/*
	* delete_person
	* delete data to database sesion_group 
	* @input 	data id person from database session
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	// C3 fix: release the students of the group being removed (was: every student of the session, even groups
	// still booked on that day). $all = true when no group is left on the day: then release everyone on it, because
	// seminar days are booked with one placeholder group, not with the students' own groups.
	// ps_seq is reset together with ps_ss_id like Seminar_ranking does.
	function delete_person($all = false)
	{
		$sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "person
				SET	ps_ss_id = 0, ps_seq = 0
				WHERE ps_ss_id = ?";
		$bind = array($this->ps_ss_id);
		if (!$all) {
			$sql .= " AND ps_gp_id = ?";
			$bind[] = $this->ps_gp_id;
		}
		$this->db_SMS->query($sql, $bind);
	}

	function get_session_group_by_id($sg_id)
	{
		$sql = "SELECT sg_id, sg_ss_id, sg_gp_id FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				WHERE sg_id = ?";
		return $this->db_SMS->query($sql, array($sg_id));
	}

	/*
	* delete_session
	* delete data to database sesion_group 
	* @input 	data id sg_id from database session group
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function delete_session()
	{
		$sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				WHERE sg_id=? ";
		$this->db_SMS->query($sql, array($this->sg_id));
	}

	/*
	* delete_postpone
	* delete data to database sms_mc
	* @input 	data id ss_id from database session
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function delete_postpone($ch_ss)
	{
		$sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "postpone
				WHERE pp_ss_id = '" . $ch_ss . "'";
		$this->db_SMS->query($sql);
	}

	/*
	* delete_mc
	* delete data to database sms_mc
	* @input 	data id ss_id from database session
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function delete_mc($ch_ss)
	{
		$sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "mc
				WHERE mc_ss_id = '" . $ch_ss . "'";
		$this->db_SMS->query($sql);
	}

	function get_date_latest_year()
	{
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now, 3, $start_date_edu, $end_date_edu);
		list($year_edu, $month_edu, $day_edu) = explode('-', $start_date_edu);

		$sql = "SELECT * 
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				 WHERE ss_year= '$year_edu'
				 order by ss_date DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
} // end class M_sms_session
