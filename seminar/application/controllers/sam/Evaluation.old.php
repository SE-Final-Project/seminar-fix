<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Evaluation extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		$this->showEv();
	}
	
	public function showEv($at=1){
		$data['at'] = $at;
		$this->load->model($this->config->item("sms_folder")."m_sms_mc","mc");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","ev");
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		//print_r($this->session->all_userdata()); 
		$this->load->model("sam/M_sms_group","group");
		$session_group = $this->session->userdata("GpID");
		//echo $this->session->userdata("GpID")."///////".$this->config->item("act_advisor");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		if($session_group == $this->config->item("act_advisor")){
			$session_usId = $this->session->userdata("UsID");
			$data['session_usId'] = $session_usId;
			$qu_master = $this->group->search_master($session_usId)->row_array();
			// print_r($qu_master);
			
			/*if(!empty($qu_master["gp_master"])){
			echo $qu_master["gp_master"];
			echo $qu_master["gp_master_name"];
		}*/
		//print_r($qu_master);
		
		
		#----- 19 / 3 / 2560 -----
		#Edit By Nattachai nuplak
		
		#About --Date--
		# -5 days for show people samminar on Tuseday
			$dd = date('d');
			$yy = date('Y');
			$mm = date('m');
			//$today = date("Y-m-d"); 
			$today = $yy."-".$mm."-".$dd;
			//echo $today;die;
			
		#End about date
		#-------------------------
		
			if ($session_usId == $qu_master["gp_master"]){
				$data["rs_mc"] = $this->mc->get_table($today);
				$da_mc = $this->mc->get_table($today);			
				$dmc = array();
				// echo date("Y-m-d");
				foreach($da_mc->result() as $row){
					$psId= $row->ps_id;
					$this->sm->mc_t = $session_usId;
					$this->sm->col_ps_id = $psId;
					$mc = $this->sm->get_student_mc();
					foreach($mc->result() as $rows){
				
					}
					//$col_status = $this->sm->get_student_mc()->row()->col_status;
					#20/3/2560
					#เกี่ยวกับ เช็ค คะแนนของ พิธีกรว่า มีช่องไหนว่างหรือปล่าวเพราะ ถ้าว่างแสดงว่าอาจารย์ยังไม่ประเมิณ หรือประเมินยังไม่เสร็จ
					if($mc->num_rows() != 0){				#เช็คว่าอาจารย์ประเมิณหรือยัง ถ้ามี  num_rows() ไม่เท่ากับ 0 แสดงว่าประเมิณแล้ว
						$check_null = 0;
							for($j = 0; $j < 5; $j++){		#วนข้อคะแนน ในส่วน MC มี 5 ข้อ
								$j = $j+1;
								$adp = "mc1_".$j;
								//echo $rows->$adp; 								
								if($rows->$adp == 0 ){				#เช็คว่าในแต่ละขอมีว่างไว้หรือป่าวถ้าว่างแสงว่าอาจารย์ไม่ได้ประเมิณบางข้อ
									$check_null = 1;
								}
								$j = $j-1;
							}
							//echo "   ".$check_null;
							//echo '<br>';
						
						if($check_null == 0){
							array_push($dmc, $check_null);	#กรณีอาจารย์ประเมิณไปแล้ว ส่งค่า 1 กลับ
						}else{
							array_push($dmc, $check_null);	#กรณีอาจารย์ประเมิณไปแล้วบางส่วน ส่งค่า 0 กลับ
						}
					}else{									#กรณีอาจารย์ยังไม่ประเมิณ ส่งค่า 0 กลับ
						$check_null = 1;
						//echo "   ".$check_null;
						//echo '<br>';
						//echo $mc->num_rows();
						array_push($dmc, $check_null);
					}
					#-------------จบ เกี่ยวกับเช็ค คะแนนของพิธีกร  --------------------------
				}
				$data['dmc'] = $dmc;
				
				
				//echo $this->mc->db_SMS->last_query();die;
				$this->load->model("sam/M_sms_adviser","adviser");
				$this->adviser->get_all($session_usId);
				$this->load->model($this->config->item("sms_folder")."M_sms_adviser", "sa");
				$data["rs_sa"] = $this->group->search_master($session_usId);
				
				foreach ($data["rs_sa"]->result() as $key => $value) {
					$data["rs_sa3"][$value->gp_id] = $this->sa->get_all_by_gpId($session_usId,$value->gp_id);
					

					
					$data['rs_ev'] = $this->ev->show_studentts($value->gp_id,$today);//get_all();
					$data['rs_ev2'] = $this->ev->show_studentts2($value->gp_id,$today);	
					$da_adv = $this->ev->show_studentts($value->gp_id,$today);			
					$dadv = array();
					foreach($da_adv->result() as $row){
					$psId= $row->ps_id;
					$this->sm->col_ps_id = $psId;
					$ad = $this->sm->get_student_ad();
					foreach($ad->result() as $rows){
						
					}
					//echo $rows->col_status;
					
					//die;
					#20/3/2560
					#เกี่ยวกับ เช็ค คะแนนของ พิธีกรว่า มีช่องไหนว่างหรือปล่าวเพราะ ถ้าว่างแสดงว่าอาจารย์ยังไม่ประเมิณ หรือประเมินยังไม่เสร็จ
					//echo $ad->num_rows();
					if($ad->num_rows() != 0){				#เช็คว่าอาจารย์ประเมิณหรือยัง ถ้ามี  num_rows() ไม่เท่ากับ 0 แสดงว่าประเมิณแล้ว
						
						$check_null = 0;
							for($i = 1 ; $i <= 2 ; $i++){
								for($j = 0; $j < 5*$i; $j++){
									$j = $j+1;
									$adp = "adp".$i."_".$j;
									//echo $rows->$adp;
									//echo $rows->col_status;
									if($rows->$adp == 0){				#เช็คว่าในแต่ละขอมีว่างไว้หรือป่าวถ้าว่างแสงว่าอาจารย์ไม่ได้ประเมิณบางข้อ
									$check_null = 1;
									}
									$j = $j - 1;
									
								}
							}
							//echo "   ".$check_null;
							//echo '<br>';
						
						if($check_null == 0 && $rows->col_status == 'N'){
							
							$check_null = 1;
							array_push($dadv, $check_null);	#กรณีอาจารย์ประเมิณไปแล้ว ส่งค่า 1 กลับ
						}else{
							
							array_push($dadv, $check_null);	#กรณีอาจารย์ประเมิณไปแล้วบางส่วน ส่งค่า 0 กลับ
						}
					}else{									#กรณีอาจารย์ยังไม่ประเมิณ ส่งค่า 0 กลับ
						$check_null = 1;
						//echo "   ".$check_null;
						//echo '<br>';
						//echo $mc->num_rows();
						array_push($dadv, $check_null);
					}
					#-------------จบ เกี่ยวกับเช็ค คะแนนของพิธีกร  --------------------------
					}	
					$data['dadv'] = $dadv;
	
					//echo $session_usId;die;
					
						$data['rs_iv'] = $this->ev->show_studenttss($value->gp_id,$today);
						$da_pre = $this->ev->show_studenttss($value->gp_id,$today);	
												
						$dpre = array();
						foreach($da_pre->result() as $row){
							$psId= $row->ps_id;
							$this->sm->pres_t = $session_usId;
							$this->sm->col_ps_id = $psId;
							$pre = $this->sm->get_student_pre();
							
							
							#20/3/2560
							#เกี่ยวกับ เช็ค คะแนนของ คะแนนของนิสิตที่ขึ้นสัมมนาว่า มีช่องไหนว่างหรือปล่าวเพราะ ถ้าว่างแสดงว่าอาจารย์ยังไม่ประเมิณ หรือประเมินยังไม่เสร็จ
							if($pre->num_rows() != 0 ){
								$dt_adp = array();
									foreach($pre->result() as $rows){
										$dt_adp[0] 	=   $rows->pre1_1;
										$dt_adp[1] 	=   $rows->pre1_2;
										$dt_adp[2] 	=   $rows->pre2_1;
										$dt_adp[3] 	=   $rows->pre2_2;
										$dt_adp[4] 	=   $rows->pre2_3;
										$dt_adp[5] 	=   $rows->pre2_4;
										$dt_adp[6] 	=   $rows->pre3_1;
										$dt_adp[7] 	=   $rows->pre3_2;
										$dt_adp[8] 	=   $rows->pre3_3;
										$dt_adp[9] 	=   $rows->pre3_4;
										$dt_adp[10] =  	$rows->pre3_5;
										$dt_adp[11] =   $rows->pre4_1;
									}
								$check_null = 0;
								for($j = 0; $j < 12; $j++){
									//echo $dt_adp[$j];
									if($dt_adp[$j] == 0){				#เช็คว่าในแต่ละขอมีว่างไว้หรือป่าวถ้าว่างแสงว่าอาจารย์ไม่ได้ประเมิณบางข้อ
										$check_null = 1;
									}
								}
								//echo "   ".$check_null;
								//echo '<br>';
								
								
								if($check_null == 0 && $rows->col_status == 'N'){
									$check_null = 1;
									
									array_push($dpre, $check_null);	#กรณีอาจารย์ประเมิณไปแล้ว ส่งค่า 1 กลับ
								}else{
									array_push($dpre, $check_null);	#กรณีอาจารย์ประเมิณไปแล้วบางส่วน ส่งค่า 0 กลับ
								}
							}else{
								$check_null = 1;
								//echo "   ".$check_null;
								//echo '<br>';
								array_push($dpre, $check_null);
							}
							#-------------จบ เกี่ยวกับเช็ค คะแนนของนิสิตที่ขึ้นสัมมนา  --------------------------
						}
						$data['dpre'] = $dpre;
					//echo $this->ev->db_SMS->last_query();die;
				}
				//$data["rs_sa2"] = $this->sa->join_psfw();
				//$data["rs_sa3"] = $this->sa->get_all($session_usId);
				
				$this->output($this->config->item("sms_folder")."info_evaluation/v_info_evaluation",$data);
			} else {
				echo "ไม่มีผู้สัมมนาที่ขึ้นสัมมนาในวันนี้";
				//redirect($this->config->item("sms_folder").'Session_index/index','refresh');
			}

		}else {
		//redirect($this->config->item("sms_folder").'Session_index/index','refresh');
			echo "You Not Teacher";
		}
		
	}

}//end class Ses_controllerv

?>
