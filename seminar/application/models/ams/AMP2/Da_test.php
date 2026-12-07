<?php
include_once("amis_model.php"); // model หลัก

class Da_test extends Amis_model{
  public function __construct(){
    parent::__construct();
  }//__construct

  /*public function insert_data(){
    $sql = "INSERT INTO `test`(`id`, `name`, `gender` , `birthday`)
            VALUES (null,?,?,?)";
    $this->amp_Newdb->query($sql,array($this->name,$this->gender,$this->birthday));
  }//Add_data*/

  public function Add_data(){
    $sql = "INSERT INTO `test`(`id`, `name`, `sex`)
            VALUES (null,?,?)";
    $this->amp_Newdb->query($sql,array($this->name,$this->sex));
  }//Add_data

  public function Delete_data(){
    $sql = "DELETE FROM `test` WHERE id=?";
    $this->amp_Newdb->query($sql,array($this->id));
  }//Delete_data

  public function Update_data(){
    $sql = "UPDATE `test` SET `name`=?,`sex`=? WHERE id=?";
    $this->amp_Newdb->query($sql,array($this->name,$this->sex,$this->id));
  }//Update_data

}//class
?>
