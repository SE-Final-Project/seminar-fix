<?php
/*
* Base_criteria
* Base Data of criteria managaement
* @Author Wachiraporn
* @Update Date 2562-02-15
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); //  เรียกหน้าจอหลัก

  class Base_criteria extends Sms_controller{

  	/*
	* __construct
	* Can use various methods of the parent class
	* @input -
	* @output Show data to view
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
    public function __construct(){
      parent::__construct();
	  $this->load->model($this->config->item("sms_folder")."m_sms_measurement","msm");//msm คือตัวย่อ ของ part ทั้งหมด
    }// end __construct

    /* 
	* index
	* Load data to view
	* @input -
	* @output show data of criteria to view 
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
    public function index(){
		//$this->load->model($this->config->item("sms_folder")."m_sms_measurement","msm");  
		$data["rs_msm"] = $this->msm->get_m_all();
		$data["rs_msm2"] = $this->msm->get_m_all2();
		// echo "<pre>";	
		// print_r($this->msm->get_m_all2()->result_array());
		// echo "</pre>";

		$this->output($this->config->item("sms_folder")."info_base/v_info_base_criteria",$data); // เรียกหน้าจอ // ส่ง data มาแสดงที่หน้าจอ
    }// end index
 
 	/* 
	* insert
	* Insert data criteria to criteria table
	* @input mea_id ,mea_title ,mea_maxpoint, mea_percent, mea_year
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
	public function insert(){
		$c = $this->input->post('mea_title');
		$count = count($c);
	  $msm_id = $this->input->post('mea_id');
      $msm_title = $this->input->post('mea_title');
      $msm_maxpoint = $this->input->post('mea_maxpoint');
	  $msm_percent = $this->input->post('mea_percent');
	  $msm_year = $this->input->post('mea_year');
	  //ส่งค่า name มาจาก view
	  $msm_year == 0;
	  //var_dump($msm_maxpoint);
	  //$msm_dateti = $this->input->post('mea_datetime');
	
		if($mea_id!=NULL)
		{
			echo "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX";
		}
			
		else{
			for($i=0;$i<$count;$i++){
					
					$this->msm->mea_title = $msm_title[$i];
					$this->msm->mea_maxpoint = $msm_maxpoint[$i];
					$this->msm->mea_percent = $msm_percent[$i];	
					$this->msm->mea_year = $msm_year;
					//$this->msm->mea_datetime = date().''.time();
					$this->msm->insert();		
			}
		}
      redirect($this->config->item("sms_folder").'base_criteria');
    }// end insert
	
	/*public function update($mea_id,$mea_title,$mea_maxpoint,$mea_percent,$mea_year){
		$this->load->model($this->config->item('sms_folder').'m_sms_measurement', 'msm');
		$data['rs_msm'] = $this->msm->get_m_all();

			$this->msm->mea_id = $mea_id;
			$this->msm->mea_title = $mea_title;
			$this->msm->mea_maxpoint = $mea_maxpoint;
			$this->msm->mea_percent = $mea_percent;
			$this->msm->mea_year = $mea_year;
			$data['qu_msm'] = $this->msm->get_by_key();

		$this->output($this->config->item("sms_folder")."info_base/v_info_base_criteria",$data);
	}*/ //old update
	
	/* 
	* update
	* update data criteria to criteria table
	* @input title
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/	
	public function update($mea_id){
		$this->load->model($this->config->item('sms_folder').'m_sms_measurement', 'msm');
		$data["rs_msm"] = $this->msm->get_m_all();
		
		if ($mea_id) {
			$this->msm->mea_id = $mea_id;
			$data['rs_msm'] = $this->msm->get_by_key();
		}
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_criteria",$data);
	}// end update
	
	/* 
	* delete
	* delete data criteria to criteria table
	* @input -
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
	public function delete(){
      $this->load->model($this->config->item('sms_folder').'m_sms_measurement', 'msm');
	  $year = $this->input->post('year2');
	  //echo $year;
      $this->msm->mea_year = $year;
      $this->msm->delete_data();
      redirect($this->config->item("sms_folder").'base_criteria');
    }// end delete

	/*
	public function delete($mea_id){
		$this->load->model($this->config->item('sms_folder').'m_sms_measurement', 'mm');
		$this->mm->mea_id = $mea_id;
		$this->mm->delete();
		redirect($this->config->item("sms_folder").'base_criteria'); //ชื่อ controller/ชื่อ fn ที่ต้องการเรียก
	}*/ //delete 1 list <new>
	
	/* 
	* get_year
	* get year from database
	* @input -
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
	function get_year(){
		$all = $this->msm->get_msm();
		$m_year = $this->msm->get_y_msm();
		$c_year =0;
		$arr_year[$c_year] =0;
		echo '<option value = "">-------</option>';
		foreach($m_year->result() as $row){
			$arr_year[$c_year] = $row->mea_year;
			$c_year++;
			//echo '<option>'.$row->ss_year.'</option>';
		}
		
		foreach($all->result() as $row){
			$year = $row->ss_year ;
			$year2 = $year ;
			$j=0;
			for($i=0;$i<$c_year;$i++){
				if($year==$arr_year[$i]){
					$j++;
				}
			}// end for loop
			if($j==0){
				
				echo '<option>'.$year2.'</option>';
			}// end if
		}// end foreach
	}// end get)year
  }
?>