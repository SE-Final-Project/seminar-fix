<?php

include_once("Da_sms_preview.php");
/*
* M_sms_preview
* Base Data of preview journal and proceeding
* @author	Chatchai, Wanichaya
* @Create Date 2562-01-17
*/

class M_sms_preview extends Da_sms_preview {


	/* 
	* getPaper
	* Show all data paper
	* @input	-
	* @output	Show data paper
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getPaper($year1,$year2,$fname,$name_doc){
		$case1 = " AND ";
		if($year1 != NULL && $year2 == NULL && $fname == NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".	$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year = '$year1'
				ORDER BY pre_year
				" ;
		}
		if($year1 != NULL && $year2 != NULL && $fname == NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year = '$year1'
				ORDER BY pre_year
				" ;
		}
		else if($year1 == NULL && $year2 != NULL && $fname == NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year = '$year2'
				ORDER BY pre_year
				" ;
		}
		else if($year1 != NULL && $year2 != NULL && $fname != NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year LIKE'%$fname%
				ORDER BY pre_year
				" ;
		}
		else if($year1 != NULL && $fname != NULL && $year2 == NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name LIKE'%$fname%'
				ORDER BY pre_year
				" ;
		}
		else if($year1 != NULL && $fname != NULL && $year2 != NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name LIKE'%$fname%'
				ORDER BY pre_year
				" ;
		}
		else if($year1 == NULL && $fname != NULL && $year2 != NULL){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
					ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name LIKE'%$fname%' AND ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year = '$year2'
				ORDER BY pre_year
				" ;
		}
		else if($name_doc != NULL ){
			$sql = "SELECT ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_year, ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year, ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				INNER JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title LIKE'%$name_doc%'
				ORDER BY pre_year
				" ;
		}
		/* $sql = "SELECT sms_person.ps_name, sms_pre_paper.pre_year, sms_person.ps_year
				FROM sms_person
				INNER JOIN sms_pre_paper
				ON sms_person.ps_id = sms_pre_paper.pre_ps_id
				WHERE sms_person.ps_year = '$year1' OR sms_pre_paper.pre_year = '$year2'
				ORDER BY pre_year
				" ;
				 */


		$query = $this->db_SMS->query($sql);
		return $query;
	}//end fns

	/* 
	* get_paper
	* Show all data paper
	* @input	year
	* @output	Show data paper
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_paper($fname,$typ_pap,$name_doc,$year)
	{
		if(($fname && $name_doc)!= NULL){

		$sql = "SELECT
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_id,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_status,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_upload,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_end,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year,
					".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title

				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_prep_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_index

				WHERE  (ps_name = '$fname' AND pos_presentation = '$name_doc' AND ps_year = '$year')
				"
				;
		}else if($fname == NULL && $name_doc == NULL){
			$sql = "SELECT
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_id,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_status,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_upload,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_end,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year,
					".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title

				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_prep_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_index

				WHERE  (ps_name = '$fname' OR pos_presentation = '$name_doc' OR ps_year = '$year')
				";
		}else if($fname == NULL){
			$sql = "SELECT
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_id,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_status,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_upload,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_end,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year,
					".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title

				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_prep_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_index

				WHERE  pos_presentation = '$name_doc' AND ps_year = '$year'
				";
		}else if($name_doc == NULL){
				$sql = "SELECT
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_id,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_presentation,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_summary,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_type_paper,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_status,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_upload,
					".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_date_end,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_name,
					".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year,
					".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_title

				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				on ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper.pos_prep_id = ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper.pre_index

				WHERE  ps_name = '$fname' AND ps_year = '$year'
				";
		}
		$query = $this->db_SMS->query($sql);
		return $query;

	}//end fns

	/* 
	* get_paper_year
	* Show year paper
	* @input	-
	* @output	Show year
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_paper_year(){
		$sql = "SELECT DISTINCT pre_year
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				";

		$query = $this->db_SMS->query($sql);
		return $query;
	}//end fns

	/* 
	* get_year
	* Show all year person
	* @input	-
	* @output	Show data year person
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_year(){
		$sql = "SELECT DISTINCT ps_year
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_year" ;

		$query = $this->db_SMS->query($sql);
		return $query;
	}//end fns



	/* 
	* getJournal
	* Show all data journal
	* @input	-
	* @output	Show data journal
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getJournal($year){
		if($year == 'all'){
			$sql = "SELECT *
					FROM  ".$this->db_sms.".".$this->config->item("prefix_db")."journal as tb
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person as tb1
					ON tb.jou_ps_id = tb1.ps_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc ON doc_jou_id = jou_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint ON tb.jou_ps_id = ppt_ps_id
					WHERE tb.jou_id is not NULL AND tb1.ps_grade != 'T' AND jou_active_status = 'Y' 
					GROUP BY jou_id
					ORDER BY tb1.ps_year DESC, tb.jou_id ASC
					";
			$query = $this->db_SMS->query($sql);
			return $query;
		}
		$sql = "SELECT *
				FROM  ".$this->db_sms.".".$this->config->item("prefix_db")."journal as tb
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person as tb1
				ON tb.jou_ps_id = tb1.ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc ON doc_jou_id = jou_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint ON tb.jou_ps_id = ppt_ps_id
				WHERE tb.jou_id is not NULL AND tb1.ps_grade != 'T' AND ps_year = ? AND jou_active_status = 'Y' 
				GROUP BY jou_id
				";

		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}//end fns

	/* 
	* getProceeding
	* Show all data Proceeding
	* @input	-
	* @output	Show data Proceeding
	* @author	Chatchai nak-orn, Wanichaya
	* @Creat Date 2562-01-17
	*/
	function getProceeding($year){
		if($year == 'all'){
			$sql = "SELECT *
					FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding as tb
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person as tb1
					ON tb.pro_ps_id = tb1.ps_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc
					ON pdo_pro_id = pro_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint  
					ON tb.pro_ps_id = ppt_ps_id
					WHERE tb.pro_id is not NULL AND tb1.ps_grade != 'T' AND pro_active_status = 'Y'
					GROUP BY pro_id
					ORDER BY tb1.ps_year DESC, tb.pro_id ASC
					";
			$query = $this->db_SMS->query($sql);
			return $query;
		}
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding as tb
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person as tb1
				ON tb.pro_ps_id = tb1.ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc
				ON pdo_pro_id = pro_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint  
				ON tb.pro_ps_id = ppt_ps_id
				WHERE tb.pro_id is not NULL AND tb1.ps_grade != 'T' AND ps_year = ? AND pro_active_status = 'Y'
				GROUP BY pro_id
				";

		$query = $this->db_SMS->query($sql, array($year));
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";
		return $query;
	}//end fns

	/* 
	* getDownloadDoc
	* Download document pdf
	* @input	-
	* @output	doccument
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getDownloadDoc($id,$doc_id,$type){
		$cond = '';
		if($type==1){
			$cond .= ' AND doc_jou_id = '.$doc_id;
		}else if($type == 2){
			$cond .= ' AND pdo_pro_id = '.$doc_id;
		}
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person AS ps
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal AS jn
				ON ps.ps_id = jn.jou_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc AS jdoc
				ON jn.jou_id = jdoc.doc_jou_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding AS pc
				ON ps.ps_id = pc.pro_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc AS pdoc
				ON pc.pro_id = pdoc.pdo_pro_id
				WHERE ps.ps_id = '".$id."' $cond
				ORDER BY jn.jou_datetime DESC, pc.pro_datetime DESC LIMIT 1
				";
				//echo $sql;
		$query = $this->db_SMS->query($sql);
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";
		//exit();
		return $query;
	}//end fns

	/* 
	* getDownloadPPT
	* Download document ppt
	* @input	-
	* @output	doccument
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getDownloadPPT($id){
		$sql = "SELECT * 
					FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person AS ps
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint AS ppt
						ON ps.ps_id = ppt.ppt_ps_id
				WHERE ps.ps_id = ? AND ppt_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($id));

		return $query;
	}//end fns

	/* 
	* getYearPerson
	* Show year person
	* @input	-
	* @output	doccument
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getYearPerson(){
		$sql = "SELECT ps_year FROM `sms_person`
				GROUP by ps_year
				ORDER BY ps_year DESC";
		$query =$this->db_SMS->query($sql);
		return $query;
	}//end fns

	/* 
	* getDocNewMethod
	* Get document journal,proceeding
	* @input	-
	* @output	doccument
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	function getDocNewMethod($ps_id){
		$sql = "SELECT * FROM (
					SELECT ps_id,1 as doc_type,jou_title as title,doc_jou_id as doc_id,jou_active_status as doc_status FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
					left join `sms_journal` on jou_ps_id = ps_id
					left join ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc on jou_id = doc_jou_id
					where ps_id = ? AND doc_jou_id IS NOT null
					UNION
					SELECT ps_id,2 as doc_type,pro_title as title,pdo_pro_id as doc_id,pro_active_status as doc_status FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
					left join `sms_proceeding` on pro_ps_id = ps_id
					left join ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc on pro_id = pdo_pro_id
					where ps_id = ? AND pdo_id IS NOT null ) as a
					ORDER BY doc_type,doc_id";
		$query =$this->db_SMS->query($sql,array($ps_id,$ps_id));
		return $query;
	}//end fns

	/* 
	* get_preson_not_submit_jou_pro
	* Get person isn't submit journal & proceeding
	* @input	-
	* @output	doccument
	* @author	Chatchai nak-orn, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_preson_not_submit_jou_pro($year){
		$sql = "SELECT ps_code, ps_name
						FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
						WHERE ps_id NOT IN (SELECT jou_ps_id FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal WHERE jou_ps_id = ps_id AND jou_active_status = 'Y')
						AND ps_id NOT IN (SELECT pro_ps_id FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding WHERE pro_ps_id = ps_id AND pro_active_status = 'Y')
						AND ps_year = ?";
		$query =$this->db_SMS->query($sql, array($year));
		return $query;
	}
} // end class M_sms_post_paper
?>
