<?php
/*
* M_Assess_form
* Base Data of seminar assess form
* @author	Patipan, Wanichaya
* @Create Date 2562-02-07
*/
?>
<?php

include_once("Da_assess_form.php");

class M_Assess_form extends Da_assess_form {		
	
	public $last_insert_sa_id; //ส่วนที่พึ่งcopyขึ้นใหม่
	public $last_insert_mdt_id; //ส่วนย่อยที่พึ่งcopyขึ้นใหม่
	public $New_parent_id; //ข้อหลักที่ copy ขึ้นใหม่
	public $Old_parent_id; //ข้อหลักต้นฉบับเดิม
	public $New_sa_id;  //ส่วนที่copyขึ้นใหม่
	public $New_mdt_id; //ส่วนย่อยที่copyขึ้นใหม่
	public $Old_sa_id;	//ส่วนต้นฉบับเดิม
	public $Old_mdt_id; //ส่วนย่อยต้นฉบับเดิม
	//ประกาศตัวแปรสำหรับเมนู คัดลอกแบบประเมิน
	
	/*
	* round_session_person
	* Show session detail from person of seminar 
	* @input	-
	* @output	Show session person of seminar
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function round_session_person($round) {
		$sql = "SELECT * 
		FROM ".$this->sam_db.".sms_person 	
		WHERE ps_time =".$round."
		ORDER BY ps_seq DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	* round_session_group
	* Show session detail from group of seminar 
	* @input	- 
	* @output	Show session group of seminar
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function round_session_group($round) {
		$sql = "SELECT * 
		FROM ".$this->sam_db.".sms_group 
		";
		$query = $this->db->query($sql);
		return $query;
	}		
	
	/*
	* getAll
	* Get all data
	* @input	- 
	* @output	Show data detail
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAll() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form ORDER BY af_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	* get_option
	* Get all data option
	* @input	- 
	* @output	Show detail option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_option($optional='y'){
		$sql = "SELECT af_id,af_name,af_topic FROM ".$this->amis_db.".amis_assess_form WHERE af_confirm = 1 ORDER BY af_id DESC ";
		$query = $this->db->query($sql);
		
		$opt = array();
		if ($optional=='y') $opt[''] = '';
		foreach ($query->result() as $row) {
			$opt[$row->af_id] = $row->af_name." ".$row->af_topic;
		}
		return $opt;
	}
	
	/*
	* getAFWithDFPWithASR
	* Get all database
	* @input	- 
	* @output	Show all database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAFWithDFPWithASR(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form
			LEFT JOIN ".$this->amis_db.".ami2sr_defind_period ON dfp_af_id = af_id
			LEFT JOIN ".$this->amis_db.".ami2sr_assessor ON asr_dfp_id = dfp_id
			GROUP BY af_id ORDER BY af_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}

	/*
	* get_by_key_Join_ts
	* Get by data detail
	* @input	- 
	* @output	Show data detail
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_by_key_Join_ts() {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_assess_form INNER JOIN ".$this->amis_db.".amis_text_section ON af_ts_id = ts_id WHERE af_id=?";
		$query = $this->db->query($sql, array($this->af_id));
		return $query ;
	}
	
	/*
	* confirmAssessForm
	* Get assess form for confirm
	* @input	- 
	* @output	Show assess form for confirm
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function confirmAssessForm(){
		$sql = "UPDATE ".$this->amis_db.".amis_assess_form  
				SET	af_confirm=?,af_show=?  WHERE af_id=?";	
		$this->db->query($sql, array($this->af_confirm,$this->af_show, $this->af_id));	
	}
	
	/*
	* qryAFWithTS
	* Get detail from datatbase
	* @input	- 
	* @output	Show detail from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function qryAFWithTS(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form  
				INNER JOIN ".$this->amis_db.".amis_text_section ON ts_id = af_ts_id
				WHERE af_id=?";	
		$query = $this->db->query($sql, array($this->af_id));
		return $query;		
	}

	/*
	* get_option_withNotConfirm
	* Get detail option for not confirm
	* @input	- 
	* @output	Show detail option for not confirm
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_option_withNotConfirm($optional='y'){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_assess_form WHERE af_confirm = 0 ";
		$query = $this->db->query($sql);

		$opt = array();
		
		if ($optional=='y') $opt[''] = '';
		foreach ($query->result() as $row) {
			$opt[$row->af_id] = $row->af_name." ".$row->af_topic;
		}
		return $opt;
	}
	
	/*
	* get_option_withConfirm
	* Get detail option for confirm
	* @input	- 
	* @output	Show detail option for confirm
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_option_withConfirm($optional='y'){
		$sql = "SELECT af_id,af_name,af_topic FROM ".$this->amis_db.".amis_assess_form WHERE af_confirm = 1 ";
 
		$query = $this->db->query($sql);
		
		$opt = array();
		
		if ($optional=='y') $opt[''] = '';
		foreach ($query->result() as $row) {
			$opt[$row->af_id] = $row->af_name." ".$row->af_topic;
		}
		return $opt;
	}
	
	/*
	* getAssessform
	* Get detail assess form
	* @input	- 
	* @output	Show detail assess form
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getAssessform($condition="",$condition2="",$condition3=""){
		$con = "";
		if(is_array($condition) || is_array($condition2)){
			$con .= " WHERE ";
		}
		if(is_array($condition)){
			end($condition);
			$lastk = key($condition);
			
			foreach($condition as $k=>$r){
				$con .= "$k = '$r'";
				if($k!=$lastk)
					$con .= " AND ";
			}
		}
		if(is_array($condition2)){
			$con .= " AND ";
			$lastk = end($condition2);
			foreach($condition2 as $r){
				$con .= " $r ";
				if($r!=$lastk)
					$con .= " AND ";
			}
		}
		$sql = "SELECT";
		if(is_array($condition3)){
			$lastk = end($condition3);
			foreach($condition3 as $r){
				$sql .= " $r";
				if($r!=$lastk)
					$sql .= " ,";
			}
		} else {
			$sql .= " * ";
		}
		$sql .= " FROM ".$this->amis_db.".amis_assess_form ".$con." ";
		
		$query = $this->db->query($sql);
		
		return $query;
	}

	/*
	* getSecAll
	* Get section from database
	* @input	- 
	* @output	Show section from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getSecAll($af_id){
			$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_all
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				RIGHT JOIN ".$this->amis_db.".amis_text_section
				ON ".$this->amis_db.".amis_assess_form.af_ts_id = ".$this->amis_db.".amis_text_section.ts_id

				
				LEFT JOIN ".$this->amis_db.".amis_model
				ON sa_md_id = md_id 

				WHERE ".$this->amis_db.".amis_assess_form.af_id = '".$af_id."' ORDER BY sa_seq ASC ";
			$query = $this->db->query($sql);
			return $query;
	}
	
	/*
	* getQust
	* Get question from database
	* @input	- 
	* @output	Show question from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getQust($af_id){

			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_question 
				RIGHT JOIN ".$this->amis_db.".amis_section_all
				ON qt_sa_id = sa_id
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON sa_af_id = af_id
				WHERE af_id = ?
				ORDER BY sa_seq ASC, qt_level ASC, qt_seq ASC";
			
			$query = $this->db->query($sql,array($af_id));
			return $query;
	}
	
	/*
	* getScor
	* Get scoring from database
	* @input	- 
	* @output	Show scoring from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getScor($af_id){
			$sql = "SELECT *
				FROM ".$this->amis_db.".amis_section_scoring
				RIGHT JOIN ".$this->amis_db.".amis_scoring_rubric
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_scoring_rubric.srb_ss_id
				RIGHT JOIN ".$this->amis_db.".amis_section_all
				ON ".$this->amis_db.".amis_section_scoring.ss_id = ".$this->amis_db.".amis_section_all.sa_ss_id
				RIGHT JOIN ".$this->amis_db.".amis_assess_form
				ON ".$this->amis_db.".amis_section_all.sa_af_id = ".$this->amis_db.".amis_assess_form.af_id
				WHERE ".$this->amis_db.".amis_assess_form.af_id = '".$af_id."'
				";
			$query = $this->db->query($sql);
			return $query;
	}
	
	/*
	* get_options
	* Get detail of option
	* @input	- 
	* @output	Show detail of option
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function get_options($optional='y') {
		$query = $this->getAll();
		$opt = array();
		if($optional=='y') $opt[''] = '';
		foreach($query->result() as $row) {
			$opt[$row->af_id] = $row->af_topic;
		}
		return $opt;
	}
	
	/*
	* getSsByAf
	* Get ss_id assess form from database
	* @input	- 
	* @output	Show ss_id assess form from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getSsByAf(){
		$sql = "SELECT smdt.*,srb.* FROM ".$this->amis_db.".amis_assess_form AS af
			INNER JOIN ".$this->amis_db.".amis_section_all AS sa ON sa.sa_af_id = af.af_id
			INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt.smdt_sa_id = sa.sa_id
			INNER JOIN ".$this->amis_db.".amis_scoring_rubric AS srb ON srb.srb_ss_id = smdt.smdt_ss_id

			WHERE af.af_id = ? ORDER BY sa.sa_seq ASC ,smdt.smdt_seq ASC,srb.srb_seq ASC";
		$query = $this->db->query($sql,array($this->af_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	/*
	* getRbByAf
	* Get rb_id assess form from database
	* @input	- 
	* @output	Show rb_id assess form from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getRbByAf(){
		$sql = "SELECT smdt.*,rb.* FROM ".$this->amis_db.".amis_assess_form AS af
			INNER JOIN ".$this->amis_db.".amis_section_all AS sa ON sa.sa_af_id = af.af_id
			INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt.smdt_sa_id = sa.sa_id
			INNER JOIN ".$this->amis_db.".amis_rubric AS rb ON rb.rb_id = smdt.smdt_rb_id			
			WHERE af.af_id = ? ORDER BY sa.sa_seq ASC ,smdt.smdt_seq ASC";
		$query = $this->db->query($sql,array($this->af_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	/*
	* getRbDetailByAf
	* Get rb_id detail from database
	* @input	- 
	* @output	Show rb_id detail from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getRbDetailByAf(){
		$sql = "SELECT smdt.*,rb.rb_id,rbdt.* FROM ".$this->amis_db.".amis_assess_form AS af
			INNER JOIN ".$this->amis_db.".amis_section_all AS sa ON sa.sa_af_id = af.af_id
			INNER JOIN ".$this->amis_db.".amis_section_modelType AS smdt ON smdt.smdt_sa_id = sa.sa_id
			INNER JOIN ".$this->amis_db.".amis_rubric AS rb ON rb.rb_id = smdt.smdt_rb_id
			INNER JOIN ".$this->amis_db.".amis_rubric_detail AS rbdt ON rb.rb_id = rbdt.rbd_rb_id
			WHERE af.af_id = ? 
			ORDER BY sa.sa_seq ASC ,smdt.smdt_seq ,rbdt.rbd_seq ASC";
		$query = $this->db->query($sql,array($this->af_id));
		return $query;
	}
	
	/*
	* doCopyAssessForm
	* Get copy assess form from database
	* @input	- 
	* @output	Show copy assess form from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function doCopyAssessForm(){
		$sql =	"INSERT INTO ".$this->amis_db.".amis_assess_form (`af_name`, `af_topic`,`af_detail`,`af_explains`,`af_date`,`af_confirm`,`af_show`,`af_ts_id`)
				SELECT  `af_name`, concat(`af_topic`,' (คัดลอก เวลา',CURTIME(),')'),`af_detail`,`af_explains`,CURDATE(),0,0,`af_ts_id` 
				FROM ".$this->amis_db.".amis_assess_form 
				WHERE af_id=?";
		$query = $this->db->query($sql,array($this->af_id));
		$this->last_insert_id = $this->db->insert_id();
		return $query;
	}
	
	/*
	* doCopySectionAll
	* Get copy all section from database
	* @input	- 
	* @output	Show copy all section from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function doCopySectionAll(){
		$sql =	"INSERT INTO ".$this->amis_db.".amis_section_all (`sa_seq`,`sa_topic`,`sa_weight`,`sa_af_id`)
				SELECT `sa_seq`,`sa_topic`, `sa_weight`,? 
				FROM ".$this->amis_db.".amis_section_all
				WHERE `sa_af_id`=? 
				AND `sa_id`=? ";
		$query = $this->db->query($sql,array($this->last_insert_id,$this->af_id,$this->Old_sa_id));
		$this->last_insert_sa_id = $this->db->insert_id();
		return $query;
	}
	
	/*
	* doCopyModelType
	* Get copy modaltype from database
	* @input	- 
	* @output	Show copy modaltype from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function doCopyModelType(){
		$sql =	"INSERT INTO ".$this->amis_db.".amis_section_modelType (`smdt_sa_id`,`smdt_mdt_id`,`smdt_seq`,`smdt_formation`,`smdt_md_id`,`smdt_rb_id`,`smdt_ss_id`,`smdt_af_id`)
				SELECT ?,`smdt_mdt_id`,`smdt_seq`,`smdt_formation`,`smdt_md_id`,`smdt_rb_id`,`smdt_ss_id` ,?
				FROM ".$this->amis_db.".amis_section_modelType
				WHERE `smdt_sa_id`=?";
		$query = $this->db->query($sql,array($this->last_insert_sa_id,$this->last_insert_id,$this->Old_sa_id));
		$this->last_insert_mdt_id = $this->db->insert_id();
		return $query;
	}
	
	/*
	* doCopyQt
	* Get copy question from database
	* @input	- 
	* @output	Show copy question from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function doCopyQt($type){
		$cond = '';
		$cond.= ($type=='1')? " amis_section_radio" : '' ;
		$cond.= ($type=='2')? " amis_section_checkbox" : '' ;
		$cond.= ($type=='3')? " amis_section_range" : '' ;
		$cond.= ($type=='4')? " amis_section_text" : '' ;
		$sql =	"INSERT INTO ".$this->amis_db.".$cond (`sqtmdt_sa_id`,`sqtmdt_smdt_id`,`sqtmdt_qt_id`,`sqtmdt_qt_seq`,`sqtmdt_weight`,`sqtmdt_parent`,`sqtmdt_level`,`sqtmdt_ss_id`)
				SELECT ?,?,`sqtmdt_qt_id`,`sqtmdt_qt_seq`,`sqtmdt_weight`,`sqtmdt_parent`,`sqtmdt_level`,`sqtmdt_ss_id` 
				FROM ".$this->amis_db.".$cond
				WHERE `sqtmdt_sa_id`=? 
				AND sqtmdt_smdt_id = ?
				ORDER BY sqtmdt_id ASC;";		
		$query = $this->db->query($sql,array($this->New_sa_id,$this->New_mdt_id,$this->Old_sa_id,$this->Old_mdt_id));
		return $query;
	}

	/*
	* BeforeUpdateParentQT
	* Get detail before update from database
	* @input	- 
	* @output	Show detail before update from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function BeforeUpdateParentQT($type){
		$cond = '';
		$cond.= ($type=='1')? " amis_section_radio" : '' ;
		$cond.= ($type=='2')? " amis_section_checkbox" : '' ;
		$cond.= ($type=='3')? " amis_section_range" : '' ;
		$cond.= ($type=='4')? " amis_section_text" : '' ;
		$sql = "SELECT old.sqtmdt_id AS oldId,old.sqtmdt_parent AS oldParent,new.`sqtmdt_id`as new_id,new.`sqtmdt_sa_id` as new_sa,new.`sqtmdt_smdt_id`as new_mdt,new.sqtmdt_parent AS newParent 
				FROM ".$this->amis_db.".$cond as new 
				LEFT JOIN (SELECT * FROM ".$this->amis_db.".$cond 
				WHERE `sqtmdt_sa_id`= ? order by `sqtmdt_id` asc ) as old ON new.sqtmdt_qt_id = old.sqtmdt_qt_id 
				WHERE new.`sqtmdt_sa_id`= ? 
				ORDER BY new.`sqtmdt_id` asc;";
		$query = $this->db->query($sql,array($this->Old_sa_id,$this->New_sa_id));
		//echo $this->db->last_query(); die;
		return $query;
	}
	
	/*
	* updateParentQT
	* Get detail update from database
	* @input	- 
	* @output	Show detail update from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function updateParentQT($type){
		$cond = '';
		$cond.= ($type=='1')? " amis_section_radio" : '' ;
		$cond.= ($type=='2')? " amis_section_checkbox" : '' ;
		$cond.= ($type=='3')? " amis_section_range" : '' ;
		$cond.= ($type=='4')? " amis_section_text" : '' ;
		$sql = "UPDATE ".$this->amis_db.".$cond  
				SET	sqtmdt_parent=?
				WHERE sqtmdt_sa_id=?
				AND sqtmdt_smdt_id=?
				AND sqtmdt_parent=?";	
		$this->db->query($sql, array($this->New_parent_id,$this->New_sa_id, $this->New_mdt_id, $this->Old_parent_id));	
	}
	
	/*
	* getSecForCopyModelType
	* Get section for copy of modaltype from database
	* @input	- 
	* @output	Show section for copy of modaltype from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getSecForCopyModelType(){
		$sql = "SELECT sa_id ,smdt_id
				FROM ".$this->amis_db.".amis_section_all
				INNER JOIN ".$this->amis_db.".amis_section_modelType ON amis_section_all.sa_id = amis_section_modelType.smdt_sa_id
				WHERE `sa_af_id`=?
				GROUP BY sa_id";
		$query = $this->db->query($sql,array($this->af_id));
		return $query;
	}
	
	/*
	* getModelTypeForCopyQT
	* Get modaltype for copy from database
	* @input	- 
	* @output	Show modaltype for copy from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getModelTypeForCopyQT(){
		$sql = "SELECT old.smdt_id as old_smdt_id,old.smdt_sa_id as old_sa_id,new.smdt_id as new_smdt_id,new.smdt_sa_id as new_sa_id ,new.smdt_mdt_id as type
				FROM 
					(SELECT * FROM ".$this->amis_db.".amis_section_modelType WHERE smdt_af_id = ? order by smdt_id asc) AS old, 
					(SELECT * FROM ".$this->amis_db.".amis_section_modelType WHERE smdt_af_id = ? order by smdt_id asc) AS new 
				WHERE 
					old.smdt_seq = new.smdt_seq AND
					old.smdt_formation = new.smdt_formation AND
					old.smdt_md_id = new.smdt_md_id";
		$query = $this->db->query($sql,array($this->af_id,$this->last_insert_id));
		echo $this->db->last_query();
		return $query;
	}
	
	/*
	* getRowName
	* Get rowname from database
	* @input	- 
	* @output	Show rowname from database
	* @author	Wanichaya
	* @Create Date 2562-02-07
	*/
	function getRowName(){
		
		$sql = "SELECT * FROM `amis_assess_form` 
				WHERE `af_name` LIKE '%".$this->af_name."%'  ";
		$query = $this->db->query($sql);
		return $query;
	}
}	 //
?>