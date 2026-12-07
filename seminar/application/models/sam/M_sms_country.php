
<?php
/*
 * M_sms_country
 * Base data of country in seminar
 * @Author Khemjira Sirikeasaechon
 * @Create Date 2560-01-21
 * @Update Date 2562-01-22
*/
include_once("Da_sms_country.php");
class M_sms_country extends Da_sms_country {
	/*
	* get_all
	* OrderBy country
	* @input data of country
	* @output Orderby country
	* @author Khemjira Sirikeasaechon
	* @Create Date -
	* @Update Date 2562-01-22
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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."country
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_options
	* get option
	* @input optional='y'
	* @output Data of country
	* @author Khemjira Sirikeasaechon
	* @Create Date -
	* @Update Date 2562-01-22
	*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----?????-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
// add your functions here
/*
* get_country
* get data of country
* @input -
* @output Data of country
* @author Khemjira Sirikeasaechon
* @Create Date -
* @Update Date 2562-01-22
*/
	function get_country(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."country ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_by_key
	* get data of country
	* @input -
	* @output Data of country
	* @author Khemjira Sirikeasaechon
	* @Create Date -
	* @Update Date 2562-01-22
	*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."country
				WHERE country_id=?, country_name=?";
		$query = $this->db_SMS->query($sql, array($this->country_id, $this->country_name));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
} // end class M_sms_country
?>
