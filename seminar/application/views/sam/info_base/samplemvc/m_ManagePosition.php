<?php

class M_ManagePosition extends CI_Model {


	function __construct(){
		parent::__construct();
	}

	function get_option_team(){

		$sql = " SELECT *
		 				 FROM team
					 ";
		$query = $this->db->query($sql);
		return $query;
	}


	function get_option_position(){

		$sql = " SELECT *
		 				 FROM position ";
		$query = $this->db->query($sql);
		return $query;

	}

	function insert(){

		$sql = " INSERT INTO teamone.members(mb_name,mb_pt_id,mb_tm_id)
						 VALUES (?,?,?) ";

		$this->db->query($sql,array($this->mb_name,$this->mb_pt_id,$this->mb_tm_id));
		$this->last_insert_id = $this->db->insert_id();
	}

	function show_table(){

		$sql = "SELECT members.mb_id,members.mb_name,position.pt_name,team.tm_name
						FROM members
						INNER JOIN position
						ON members.mb_pt_id=position.pt_id
						INNER JOIN team
						ON members.mb_tm_id=team.tm_id
						WHERE members.mb_active= 'Y'
						";
		$query = $this->db->query($sql);
		return $query;

	}

	function delete($id){

		$sql = "UPDATE members
				SET	mb_active = 'N'
				WHERE mb_id = '$id'
				";
		$this->db->query($sql, array($this->mb_id));

	}

	function show_edit($id){

		$sql = "SELECT *
						FROM members
						WHERE members.mb_id= '$id'
					 ";
		$query = $this->db->query($sql);
		return $query;

	}

	function edit(){

		$sql = "UPDATE members
				SET	mb_name=?,mb_pt_id=?,mb_tm_id=?
				WHERE mb_id = ?
				";
		$this->db->query($sql, array($this->mb_pt_id,$this->mb_tm_id,$this->mb_id));
	}


}//end class M_ManagePosition
?>
