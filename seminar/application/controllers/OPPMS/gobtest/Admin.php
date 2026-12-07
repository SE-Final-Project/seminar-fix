
<?php
    include_once("Oppms_controller.php");
    class Admin extends OPPMs_Controller{
	
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_camp_user');
			$this->load->model('OPPMS/M_ppm_project');
			$this->load->model('OPPMS/M_ppm_program');
		}
		
		function index(){
			$data['umsus'] = $this->M_camp_user->Get_User_Check();
		/*foreach($data['umsus']->result() as $value){
			$this->unpass();
		}
		die;*/
			$this->output('OPPMS/gobtest/v_campuser',$data);
		}
		
		function Test_data($id_ps){
			$this->M_camp_user->UsLogin = 56160140;
			$data['umsus'] = $this->M_camp_user->Get_User_By_id()->result();
			echo json_encode($data);
			
		}
		   
		function uppass($p,$id){
			$us_newpass = md5('O]O'.$p.'O[O');
			$us_id = $id;//$this->input->post('UsID');
			//$us_newpass = $this->input->post('UsPassword');
			$this->M_camp_user->UsID = $us_id;
			$this->M_camp_user->UsPassword = $us_newpass;
			$this->M_camp_user->Update_password();
			echo $us_newpass;
		}   
		
		
		function admin_seq(){
			$data['pj'] = $this->M_ppm_project->Get_all_project()->result();
			//echo json_encode($data);
			$this->output('OPPMS/gobtest/v_add_seq',$data);
		}
		
		function up_seqprogram(){
			$pj_id = $this->input->post('pj_id');
			$this->M_ppm_program->pg_pj_id = $pj_id;
			$rs_pj = $this->M_ppm_program->Get_program_By_pj_id()->result();
			$i=1;
			foreach($rs_pj as $row){
				$this->M_ppm_program->pg_seq_id = $i;
				$this->M_ppm_program->pg_id = $row->pg_id;
				$this->M_ppm_program->update_sequene_program();
				$i++;
			}
			$rs = $this->M_ppm_program->Get_program_By_pj_id()->result();
			echo json_encode($rs);
		}
		
		function up_chw(){
			// set seq id
			$seq_id = 4;
			$rs_pj = $this->M_ppm_project->Get_all_project_seq($seq_id)->result();
			echo json_encode($rs_pj);
			// chw_id = i
			/* $i=4;
			foreach($rs_pj as $row){
				$this->M_ppm_program->pg_chw_id = $i;
				$this->M_ppm_program->pg_id = $row->pg_id;
				$this->M_ppm_program->update_chw_program();
			}    */ 
		}
		
		function gen_datadic($table='oppmsdb')
	{
		echo "<style>	table tr td {font-family: \"TH SarabunPSK\";font-size:21}
						table tr th {font-family: \"TH SarabunPSK\";font-size:21}
			</style>";
		$test = $this->db->query("	SELECT TABLE_NAME,TABLE_COMMENT
									FROM INFORMATION_SCHEMA.TABLES 
									WHERE TABLE_SCHEMA = '".$table."'
									Group by TABLE_NAME");
		
		$i=0;
		echo '<meta http-equiv=Content-Type content="text/html; charset=utf-8">';
		foreach($test->result() as $row)
		{
			echo "<table border=1 style='border-collapse:collapse' width='100%'>";
			echo "<tr>";
			echo "<td colspan='2'><b>ชื่อตารางภาษาอังกฤษ</b></td>";
			echo "<td colspan='5'>".$row->TABLE_NAME."</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td colspan='2'><b>คำอธิบาย</b></td>";
			echo "<td colspan='5'>".$row->TABLE_COMMENT."</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td colspan='2'><b>คีย์หลัก (PK)</b></td>";
			$sql_key = 'SELECT COLUMN_NAME
						FROM  INFORMATION_SCHEMA.`KEY_COLUMN_USAGE` 
						WHERE TABLE_NAME =  "'.$row->TABLE_NAME.'"
						AND TABLE_SCHEMA =  "'.$table.'"
						AND CONSTRAINT_NAME =  "PRIMARY"';
			$key_array = array();
			foreach($this->db->query($sql_key)->result() as $row_key)
			{
				array_push($key_array,$row_key->COLUMN_NAME);
			}
			echo "<td colspan='5'>".implode(",",$key_array)."</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<th>ลำดับ</th>";
			echo "<th>ชื่อคอลัมน์</th>";
			echo "<th>ประเภท</th>";
			echo "<th>ขนาด</th>";
			echo "<th>กำหนดค่า</th>";
			echo "<th>รายละเอียด</th>";
			echo "<th>ตัวอย่างข้อมูล</th>";
			echo "</tr>";
			$i = 0;
			$sql = "SELECT * FROM INFORMATION_SCHEMA.`COLUMNS` WHERE `TABLE_NAME` LIKE '".$row->TABLE_NAME."' AND TABLE_SCHEMA =  '".$table."'";
			$test2 = $this->db->query($sql);

			foreach($test2->result() as $row2 )
			{
				echo "<tr>";
				echo "<td align='center'>".++$i."</td>";
				echo "<td>".$row2->COLUMN_NAME."</td>";
				echo "<td align='center'>".strtoupper($row2->DATA_TYPE)."</td>";
				$data = explode(" ",$row2->COLUMN_TYPE);
				echo "<td align='center'>".str_replace(array($row2->DATA_TYPE,"(",")"),"",$data[0])."</td>";
				if($row2->COLUMN_DEFAULT == NULL and $row2->IS_NULLABLE =="NO" ){
					$str_df = "NONE";
				}elseif($row2->COLUMN_DEFAULT == NULL and $row2->IS_NULLABLE =="YES"){
					$str_df = "NULL";
				}else $str_df = $row2->COLUMN_DEFAULT;
				echo "<td align='center'>".$str_df."</td>";
				echo "<td>".$row2->COLUMN_COMMENT."</td>";
				$sample = '';
				/**/
				/* if($row2->DATA_TYPE=="int"){
					$max = 1;
				}else $max=1;
					$sql = "select distinct `".$row2->COLUMN_NAME."` from `".$row->TABLE_NAME."` WHERE `".$row2->COLUMN_NAME."` != '0000-00-00' and `".$row2->COLUMN_NAME."` != '' and `".$row2->COLUMN_NAME."` not like '0000%' order by `".$row2->COLUMN_NAME."`desc limit 0,".$max;
					$arr = $this->db->query($sql)->result_array();
					$arr2 = array();
				//echo $sql;
				foreach($arr as $key=>$val){
					$arr2[$key] = $val[$row2->COLUMN_NAME];
					}
				$sample = implode(", ",$arr2); */
				
				/* if(strlen($sample)>300){
					$sample = substr($sample,1,300)."...";
					} */
				//}else{
					//$sample = "";
				//}
				echo "<td>".$sample."</td>";
				echo "</tr>";
			}
			echo "</table>";
			echo "<br><br>";
		}
			
	}
		
	
	}
?>