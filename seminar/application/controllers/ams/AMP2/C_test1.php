<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('amis_con.php'); // เรียกหน้าจอหลัก

  class C_test1 extends Amis_con {
    public function __construct(){
      parent::__construct();
    }//__construct

    public function index(){
      //$this->load->model($this->config->item("amp_path")."m_test","t"); // ประมวลผลให้แสดงตาราง ก่อนเรียกหน้า // t คือกำหนดตัวย่อ
      //$data["rs_t"] = $this->t->get_all(); // ไปเรียกฟังก์ชันใน model
      //print_r($data["rs_t"]);
      $this->output($this->config->item("amp_path")."test/v_test"); // เรียกหน้าจอ // ส่ง data มาแสดงที่หน้าจอ
    }//index

    public function add(){
      $t_name = $this->input->post('name');
      $t_sex = $this->input->post('sex');

      $this->load->model($this->config->item("amp_path")."m_test","t");

      $this->t->name = $t_name;
      $this->t->sex = $t_sex;
      $this->t->Add_data();

      redirect($this->config->item("amp_path").'c_test');
    }//add

    public function delete($id){
      $this->load->model($this->config->item('amp_path').'m_test', 't');

      $this->t->id = $id;
      $this->t->Delete_data();
      redirect($this->config->item("amp_path").'c_test');
    }//delete

    public function get_update($id){
      $this->load->model("ams/AMP2/m_test","t");
      $this->t->id = $id;
      $data['rs_t'] = $this->t->get();
      $this->Output("ams/AMP2/info_test/v_test_update",$data);
    }//update

    public function update(){
      $this->load->model("ams/AMP2/m_test","t");
      $this->t->id = $_POST['id'];
      $this->t->name = $_POST['name'];
      $this->t->sex = $_POST['sex'];
      $this->t->Update_data();
      redirect('ams/AMP2/c_test');
    }//update
  }
?>
