<?php
/*
 * M_import_student
 * Base data of student in seminar
 * @author Kamonchanok ,Wachiraporn
 * @Create Date 2559-09-27
 * @Update Date 2562-02-15
 */
include_once("Da_import_student.php");
class M_import_student extends Da_import_student{

  /*
  * __construct
  * Can use various methods of the parent class
  * @input -
  * @output -
  * @author Wachiraporn
  * @Update Date 2562-02-15
  */
  public function __construct(){
    parent::__construct();
  }//End construct

  /*
  * get_student
  * Select person
  * @Input -
  * @Output  ps_person_id
  * @Author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function get_student(){
    /*$sql = "SELECT * FROM ".$this->db_ums.".umuser
            LEFT JOIN ".$this->db_sms.".sms_person
            ON UsID = ps_person_id
            WHERE UsWgID = 6";*/
    $sql = "SELECT * FROM $this->db_ums.umuser
      			LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person ON UsID = ps_person_id
      			WHERE UsWgID = 15
            AND UsID NOT IN (SELECT ps_person_id FROM $this->db_sms.sms_person) ORDER BY UsPsCode ASC";
    $query = $this->db_SMS->query($sql);
    return $query;
  }// end get_student

  /*
  * get_std_system
  * Select person  where year
  * @input -
  * @output  student  in year
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function get_std_system($ps_year){
    $sql = "SELECT *
            FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
            WHERE ps_year = ?";
    $query = $this->db_SMS->query($sql, array($ps_year));
    return $query;
  }// end get_std_system

  /*
  * get_student_by_uisd
  * Select person
  * @input -
  * @output student
  * @author Tiptara Akaboon ,Wachiraporn
  * @Update Date 2562-02-15
  */
  public function get_student_by_usid($UsID){
    $sql = "SELECT *
            FROM ".$this->db_ums.".umuser
            WHERE UsID = ?";
    $query = $this->db_UMS->query($sql, array($UsID));
    return $query;
  }// end get_student_by_usid


}// end class

?>
