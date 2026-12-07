<?php
/*
 * M_sms_measurement
 * Base data of criteria in seminar
 * @author Siwakorn ,Wachiraporn
 * @Create Date 2560-09-05
 * @Update Date 2562-02-15
 */
include_once("Da_sms_measurement.php");

class M_sms_measurement extends Da_sms_measurement {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */

	/* 
	* get_all
	* show all data criteria
	* @input -
	* @output Show data criteria
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_all

	/* 
	* get_option
	* show option
	* @input -
	* @output option
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}// end get_option

	/* 
	* get_m_all
	* show measurement
	* @input -
	* @output Show measurement
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function get_m_all(){
		$sql = "SELECT mea_id,mea_title,mea_maxpoint,mea_percent,mea_year,mea_datetime,count(mea_year) as aa FROM 
				".$this->db_sms.".".$this->config->item("prefix_db")."measurement group by mea_id ORDER By mea_year desc  ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_m_all

	/* 
	* get_m_all2
	* show measurement
	* @input -
	* @output Show measurement
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function get_m_all2(){
		$sql = "SELECT mea_year,count(mea_year) as c_mea_year FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				 group by mea_year ORDER By mea_year desc  ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_m_all2

	/* 
	* get_msm
	* show data
	* @input -
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	public function get_msm(){
    $sql = "SELECT ss_year FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session Group by ss_year"; // กำหนด sql ว่าจะดึงจากตารางไหน
    $query = $this->db_SMS->query($sql,array()); // load database  ,db_sms คือ database ถูกตั้งค่าอยู่ในไฟล์ Sms_model.php
    return $query;
	}// end get_msm

	/* 
	* get_y_msm
	* get year from sms_measurement
	* @input -
	* @output Show year
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	public function get_y_msm(){
    $sql = "SELECT mea_year FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement "; // กำหนด sql ว่าจะดึงจากตารางไหน
    $query = $this->db_SMS->query($sql,array()); // load database  ,db_sms คือ database ถูกตั้งค่าอยู่ในไฟล์ Sms_model.php
    return $query;
	}// end get_y_msm

	/* 
	* delete_data
	* delete data
	* @input mea_year
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	public function delete_data(){
    $sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
			WHERE mea_year=?";
    $this->db_SMS->query($sql,array($this->mea_year));
  }// end delete_data

} // end class M_sms_measurement
?>
