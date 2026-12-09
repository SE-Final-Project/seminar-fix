<?php
/*
* M_sms_professor
* Base Data of professor
* @author	Palapol Hinsui, Wanichaya
* @Create Date 2562-01-18
*/
include_once("Da_sms_professor.php");

class M_sms_professor extends Da_sms_professor {

public $ps_person_id;

  /*
  * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
  */
	public $ps_id;
	function __construct(){
        parent::__construct();

    }
    /* 
	* get_person
	* Show All data person confirm
	* @input	-
	* @output	Show data person confirm
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_person($UsID){
		$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.*,gp_quota,gp_master_name,fw_title,st_title,thm_title,pre_title,pre_status,pre_comment,gp_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				ON fw_id = ps_fw_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON pre_ps_id = pre_id

				WHERE gp_master = '".$UsID."' ORDER BY ps_seq ASC"  ;
		$query = $this->db_SMS->query($sql);
		return $query;
	}//mc date
	/* 
	* get_detail
	* Show All data detail confirm
	* @input	-
	* @output	Show data detail confirm
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_detail($UsID,$GpID){

		$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.*,gp_quota,gp_master_name,fw_title,st_title,thm_title,pre_id,pre_title,pre_status
		,pre_comment,pre_vol,pre_source,pre_index,pre_month,pre_year,pre_author,pre_intro
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON ps_id = pre_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				ON fw_id = ps_fw_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id


				WHERE gp_master = '".$UsID."' AND gp_id = '".$GpID."' AND ps_id IS NOT NULL AND pre_id IS NOT NULL ORDER BY ps_seq ASC"  ;
		 $query = $this->db_SMS->query($sql);

		return $query;
	}
	/* 
	* get_by_id
	* Get all data id
	* @input	-
	* @output	Show data id
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_by_id($UsID,$GpID){

		$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.*,gp_quota,gp_master_name,fw_title,st_title,thm_title,pre_id,pre_title,pre_status
		,pre_comment,pre_vol,pre_source,pre_index,pre_month,pre_year,pre_author,pre_intro
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON ps_id = pre_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				ON fw_id = ps_fw_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id


				WHERE gp_master = '".$UsID."' AND gp_id = '".$GpID."' AND ps_id IS NOT NULL AND pre_id IS NOT NULL GROUP BY ps_id"  ;
		 $query = $this->db_SMS->query($sql);
		return $query;
	}
	/* 
	* get_details
	* Get all data detail
	* @input	-
	* @output	Show data detail
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_details($UsID,$GpID,$ps_id,$pre_id){

		$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id,ps_code,ps_name,gp_quota,gp_master_name,fw_title,st_title,thm_title,pre_id,pre_title,pre_status
		,pre_comment,pre_vol,pre_source,pre_index,pre_month,pre_year,pre_author,pre_intro,doc_name,doc_type
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON pre_ps_id = ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				ON ps_fw_id = fw_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON _thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc
				ON doc_pre_id = pre_id

				WHERE gp_master = '".$UsID."' AND gp_id = '".$GpID."' AND ps_id = '".$ps_id."' AND pre_id = '".$pre_id."' ORDER BY ps_seq ASC"  ;

		 $query = $this->db_SMS->query($sql);

		return $query;
	}
	/* 
	* get_by_key
	* Get by data detail
	* @input	-
	* @output	Show data detail
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_person_id=?";
		$query = $this->db_SMS->query($sql, array($this->ps_person_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	/* 
	* get_name
	* Get all data name person
	* @input	-
	* @output	Show data name person
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_name(){
		 $sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON pre_ps_id = ps_id
				WHERE 	pre_status = 'Y'
				group by ps_id";
		$query = $this->db_SMS->query($sql);

		return $query;
	}
	/* 
	* get_numpaper
	* Get data num person
	* @input	-
	* @output	Show data num person
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_numpaper(){
		 $sql = "SELECT ps_id,pre_ps_id,ps_name,pre_title,count(pre_id) as num_paper
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_id = pre_ps_id
				group by ps_id";
		$query = $this->db_SMS->query($sql);

		return $query;
	}
	/* 
	* get_tap_them
	* Get data tap them
	* @input	-
	* @output	Show data tap them
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_tap_them($UsID){
		$sql = "SELECT thm_id,thm_title,ps_code,ps_name,gp_id,gp_master_name,ps_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."postpone
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_id = pp_ps_id
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				WHERE gp_master = '".$UsID."' AND pp_status = 'W'
				GROUP BY thm_title";
        $query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_gp_person
	* Get all data person
	* @input	-
	* @output	Show data person
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_gp_person($GpID,$Thm){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				ON ps_id = pro_ps_id
				WHERE '".$GpID."' = ps_gp_id && '".$Thm."' = ps_thm_id ";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_ps
	* Get all data person
	* @input	-
	* @output	Show data person
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_ps($PsID){
		$sql = "SELECT ps_id,ps_code,ps_name,ps_year,gp_master_name,gp_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				WHERE '".$PsID."' = ps_id";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_ch_pro
	* Get all data proceeding
	* @input	-
	* @output	Show data proceeding
	* @author	alapol Hinsui, Wanichaya
	* @Create Date 12562-01-18
	*/
	function get_ch_pro($PsID){
		$sql = "SELECT pro_id,pro_index,pro_title,pro_source,pro_name,pro_month,pro_year,pro_intro,pro_fw_id,pro_ps_id,thm_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person ON ps_id = pro_ps_id
				JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
				WHERE '".$PsID."' = pro_ps_id";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_ch_jou
	* Get all data jounal
	* @input	-
	* @output	Show data jounal
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_ch_jou($PsID){
		$sql = "SELECT jou_id,jou_index,jou_title,jou_source,jou_intro,jou_month,jou_year,jou_intro,jou_fw_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				WHERE '".$PsID."' = jou_ps_id";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_ch_pro_author
	* Get all data proceeding and author
	* @input	-
	* @output	Show data proceeding and author
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_ch_pro_author($ProId){
		$sql = "SELECT pau_id,pau_fname,pau_mname,pau_lname
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_author
				WHERE '".$ProId."' = pau_pro_id";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
	/* 
	* get_ch_pro_key
	* Get all data key proceeding
	* @input	-
	* @output	Show data key proceeding
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_ch_pro_key($ProId){
		$sql = "SELECT pk_id,pk_name
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_key
				WHERE '".$ProId."' = pk_pro_id";
		$query = $this->db_SMS->query($sql);
		// echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}

	/* 
	* get_topic
	* Get all data topic
	* @input	-
	* @output	Show data topic
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_topic($Id){
    $sql = "SELECT ps_id,ps_code,ps_name,ps_thm_id,gp_id,thm_id,thm_title,jou_id,jou_index,pro_id,pro_index,pro_active_status,jou_active_status,jou_status,pro_status FROM `sms_person`
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal ON ps_id = jou_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding ON ps_id = pro_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON gp_id = ps_gp_id
            WHERE gp_master = ".$Id." AND ((jou_status = 'W' AND jou_active_status = 'Y') OR (pro_active_status = 'Y' AND pro_status = 'W'))
            GROUP BY thm_id";
    return $this->db_SMS->query($sql);
	}

	/* 
	* get_topic_jou
	* Get all data topic journal
	* @input	-
	* @output	Show data topic journal
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_topic_jou($Id){
    $sql = "SELECT gp_master,ps_id,ps_code,ps_name,gp_id,thm_title,jou_id,jou_index,jou_title,jou_active_status FROM `sms_person`
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal ON ps_id = jou_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON gp_id = ps_gp_id
            WHERE gp_master = ".$Id;
    return $this->db_SMS->query($sql);
    // echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
	}

	/* 
	* get_topic_pro
	* Get all data topic proceeding
	* @input	-
	* @output	Show data topic proceeding
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_topic_pro($Id){
    $sql = "SELECT ps_id,ps_code,ps_name,gp_id,thm_title,pro_id,pro_index,pro_title,pro_active_status FROM `sms_person`
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding ON ps_id = pro_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON gp_id = ps_gp_id
            WHERE gp_master = ".$Id;
    return $this->db_SMS->query($sql);
    // echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
	}
	
	/* 
	* get_topic_jou_pro
	* Get all data topic journal and proceeding
	* @input	-
	* @output	Show data topic journal and proceeding
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-18
	*/
	function get_topic_jou_pro($Id,$thm){
    $sql = "SELECT gp_master,ps_id,ps_code,ps_name,gp_id,thm_id,thm_title,jou_id,jou_index,jou_title,jou_active_status,pro_id,pro_index,pro_title,pro_active_status,pro_status,jou_status FROM `sms_person`
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal ON ps_id = jou_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding ON ps_id = pro_ps_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON gp_id = ps_gp_id
            WHERE gp_master = '".$Id."'AND ps_thm_id = '".$thm."' AND ((jou_status = 'W' AND jou_active_status = 'Y') OR (pro_active_status = 'Y' AND pro_status = 'W'))  ";
    return $this->db_SMS->query($sql);
    // echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
	}

} // end class M_sms_professor
