<?php
/*
 @Author :
 @Date :
 @Detail:
 @parameter:
*/

include_once("Sms_model.php");

class Da_doc_post extends Sms_model
{
  public $ppt_id;
  public $ppt_ps_id;
  public $ppt_name;
  public $ppt_type;
  public $ppt_date;

  public $last_insert_id;

  function __construct()
  {
    parent::__construct();
  }

  function Insert()
  {
    $this->last_insert_id = $this->db_SMS->insert_id();
    $sql = "INSERT INTO " . $this->db_sms . "." . $this->config->item("prefix_db") . "powerpoint(ppt_ps_id,ppt_name,ppt_type,ppt_date,ppt_active_status)
			VALUES(?,?,?,NOW(),'Y')";
    $this->db_SMS->query($sql, array($this->ppt_ps_id, $this->ppt_name, $this->ppt_type));
  }

  function Delete()
  {
    $sql = "DELETE FROM `ses_doc_post` ";
    $sql .= "WHERE post_id=?";
    $this->db_SMS->query($sql, array($this->post_id));
  }
} // end class Da_doc_post
