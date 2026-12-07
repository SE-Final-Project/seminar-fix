 <?php
 /*
 * M_sms_theme
 * Base data of theme in seminar
 * @author Chatchai Nak-orn , Wachiraporn
 * @Create Date 2560-10-18
 * @Update Date 2562-01-16
 */
 ?>
<?php

include_once("Da_sms_theme.php");

class M_sms_theme extends Da_sms_theme {

	/* public $last_insert_id; */
	public $thm_id;
	public $thm_active;
	public $thm_title;
	public $thm_year;

	/* 
	* get_theme
	* Show all data theme
	* @input -
	* @output Show data theme
	* @author chatchai nak-orn , Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/
	 function get_theme(){
		$sql = "SELECT thm_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme";
		$query = $this->db_SMS->query($sql);
		return $query;
	}//end get_theme

	/* 
	* get_year
	* Show all data year
	* @input -
	* @output Show data year
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function get_year(){
		$sql = "SELECT thm_year
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				GROUP BY thm_year
				ORDER BY thm_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_year

	/* 
	* get_thm_year
	* Show all data theme year
	* @input -
	* @output Show data theme year
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function get_thm_year($year){
		$sql = "SELECT thm_id,thm_title,thm_active
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				WHERE thm_year = $year";
		$query = $this->db_SMS->query($sql);
		return $query;
	}//end get_thm_year

	/* 
	* get_all
	* show all data theme
	* @input -
	* @output Show data theme
	* @author chatchai nak-orn , Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}//end get_all

	/* 
	* str_search
	* search data title
	* @input -
	* @output Show data title
	* @author chatchai nak-orn , Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/
 	function str_search()
	{
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				WHERE thm_title = ?";
		$query = $this->db_SMS->query($sql,array($this->thm_title));
		return $query;
	}//end str_search

	/* update_del
	*  update and delete data to data theme
	*  @input thm_title
	*  @output -
	*  @author chatchai nak-orn ,Wachiraporn
	*  @Create Date 2560-09-18
	*  @Update Date 2562-01-16
	*/
	function update_del() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				SET	thm_active='N'
				WHERE thm_id=?";
		$this->db_SMS->query($sql, array($this->thm_id));
	}//end update_del

	/* get_by_title
	*  select data to data theme
	*  @input -
	*  @output data thm_title from database
	*  @author chatchai nak-orn ,Wachiraporn
	*  @Create Date 2560-09-18
	*  @Update Date 2562-01-16
	*/
		function get_by_title($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				WHERE thm_title=?";
		$query = $this->db_SMS->query($sql, array($this->thm_title));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}//end get_by_title
	
	/* get_by_name
	*  select data to data theme
	*  @input -
	*  @output data thm_title from database
	*  @author chatchai nak-orn ,Wachiraporn
	*  @Create Date 2560-09-18
	*  @Update Date 2562-01-16
	*/	
		function get_by_name(){
			$sql ="SELECT * FROM
					".$this->db_sms.".".$this->config->item("prefix_db")."theme
					WHERE thm_title = ? ";
		$this->db_SMS->query($sql, array($this->data));
		}//end get_by_name


} // end class M_sms_theme
?>
