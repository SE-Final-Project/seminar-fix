<?php
// include_once("CI_Model.php");
class Attend_model extends CI_Model {
	protected $dbname; 
	function __construct() {
		parent::__construct();
		$this->dbname = $this->config->item('sms_dbname');
	}
	
/*
* search_sg_ac_year
* 	ค้นหาปีการศึกษาที่มีในประวัติการจัดห้อง
* @input -
* @output sg_ac_year เรียงจากมากไปน้อย  
* @author Sompun Sitthichai
* @Create Date Date 2561-12-03
*/
	function search_sg_ac_year ($arr_opt=false) 
	{
		$sql = "SELECT sg_id,sg_ac_year 
				FROM {$this->dbname}.study_group 
				GROUP BY sg_ac_year 
				ORDER BY sg_ac_year DESC";
		$query = $this->db->query($sql);
		
		if( $arr_opt ) // ทำเป็น option
		{
			$opt = array();
			$opt[''] = 'ปีการศึกษา';
			foreach($query->result() as $row) {
				$opt[$row->sg_ac_year] = $row->sg_ac_year;
			}
			return $opt;			
		}else{
			return $query;
		}
	} // search_coAcY
}
?>
