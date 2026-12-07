<?php
	/*
		Description for Controller : Controller for PROBE Estimate program
		Last Update By : Piyabut Normphachit
		Last Update : 07/11/2558
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class Probe extends OPPMs_Controller {

		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 31/03/2017
			Role : It is contruct for Probe
			References : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_summary');
			$this->load->model('OPPMS/M_ppm_task');
			$this->load->model('OPPMS/M_ppm_schedule');
			$this->load->model('OPPMS/M_ppm_loc');
			$this->load->model('OPPMS/M_ppm_loc_diff');
			$this->load->model('OPPMS/M_ppm_probe');
			$this->load->model('OPPMS/M_ppm_create_homework');

			$this->load->model('OPPMS/M_ppm_estimate');
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_parts_type');
			$this->load->model('OPPMS/M_ppm_parts_size');
			$this->load->model('OPPMS/M_ppm_real_size');
			$this->load->model('OPPMS/M_ppm_reused_parts');
			$this->load->model('OPPMS/M_ppm_parts_additions');
			$this->load->model('OPPMS/M_ppm_project_language');
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : index
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 31/03/2017
			Role :
			References : -
			Variable : -
		---------------------------------------*/
		function index($id_project,$lpg_id){
			if ($id_project==NULL){
			  redirect("OPPMS/project");
			}else {
				$data['check_pg'] = $this->input->post('check_pg');
				$this->M_ppm_probe->pg_id = $lpg_id;
				$BA = $this->M_ppm_probe->GetBaseLocByPgID()->row()->psp_loc_a;
				$M = $this->M_ppm_probe->GetBaseLocByPgID()->row()->psp_modify_e;
				$data['BA'] = $BA;
				$data['M'] = $M;


				$this->M_ppm_program->pg_id = $lpg_id;
				$status = $this->M_ppm_program->CheckStatusProgram()->result();

					$data['name_type'] = $this->M_ppm_parts_type->GetAllPartType()->result(); // parttype
					$data['rel_size'] = $this->M_ppm_real_size->GetAllRealSize()->result(); // realsize
					$data['part_size'] = $this->M_ppm_parts_size->GetAllPartsSize()->result(); // partsize
					//echo json_encode($part['part_size']);
					//This is Source LOC Before for Program
					$this->M_ppm_program->pg_id = $id_program;
					$id_project = $this->M_ppm_program->GetProjectByProgramId()->result();
					$this->M_ppm_program->pg_pj_id = $id_project[0]->pg_pj_id;
					$this->M_ppm_project_language->pl_pj_id = $id_project[0]->pg_pj_id;

					/*
					$jsondata = array(
						"Namelanguage"  => $name,
						"Idlanguage" => $id
					);
					*/



					$data['pg_language'] = $this->M_ppm_project_language->GetAllLanguage()->result(); // language
					//echo json_encode($part['pg_language']);
					$data['before_pg'] = $this->M_ppm_program->GetBeforeProgramByProgramId()->result();
					$this->M_ppm_program->pg_id = $part['before_pg'][0]->pg_id;
					$data['detail_before'] = $this->M_ppm_program->GetDetailProgramByProgramId()->result();
					$this->M_ppm_estimate->psp_pg_id =  $part['before_pg'][0]->pg_id;
					$data['before_pg'] = $this->M_ppm_estimate->GetEstimateByProgram()->result();
					$data['loc_before'] = $part['before_pg'];
					//End This is Source LOC Before for Program
					$data['id_program'] = $id_program;
					$data['id_pspt'] = 6;
					//$data['v_size'] = $this->load->view("OPPMS/estimate/v_size_estimate",$size,true);
					//$data['v_part'] = $this->load->view("OPPMS/estimate/v_part_addition",$part,true);
					$this->output("OPPMS/probe/v_estimate_probe",$data);


			}
		}
		//########################################################
		//########################################################
		/*--------------------------------------
			Function Name : CalProbe
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 27/04/2017
			Role : CalProbe
			References : -
			Variable : -
		---------------------------------------*/
		function CalProbe(){

			        //calculate probe

							$reuse_part = $this->input->post('NR_est_add');
							$B = $this->input->post('base_sizee');
							$M = $this->input->post('mod_size');
							$D = $this->input->post('delete_size');
							$R = $this->input->post('reuse_size');
							$modify = $this->input->post('modify');
							$BA = $B;
							$size_all = $this->input->post('size_est_add');
							$PA = 0;
							$sum_of_item = 0;
							foreach ($size_all as $key => $value) {
								$PA += $value;
								if($reuse_part[$key] == 'Y'){
									$sum_of_item += $value;
								}
							}
							$A = $BA + $PA;
							$E = $BA + $PA + $modify;
							$data['reusable'] = $sum_of_item;

							/*
							echo "B".$B." M".$M." D".$D." R".$R." BA".$BA;
							echo "<br>";
							echo "<pre>";
							print_r($size_all);
							echo "</pre>";
							echo "A".$A;
							*/
							$this->M_ppm_probe->pg_id = $this->input->post('check_pg');

							$probe =  $this->M_ppm_probe->GetAllProbe();

							$eps = array(); // Estimated proxy size
							$pams = array(); // Plan added and modified size
							$aams = array(); // Actual added and modified size
							$ah = array(); // Actual hour
							// หา E = BA + PA + M;

			//
							foreach ($probe->result() as $key => $value) {
								array_push($eps,$value->PA+$value->BA+$value->M);
								array_push($pams,$value->pams);
								array_push($aams,$value->aams);
								array_push($ah,$value->t_hour);
							}
							// actual program size
							// actual program Time

							$n = count($this->input->post('check_pg')); // Quantity of program

							$x_size = $eps;  // probe A size
							$y_size = $aams; // probe A size
							$Xavg_size = array_sum($x_size)/$n;
							$Yavg_size = array_sum($y_size)/$n;

							$xx_size = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
							$xy_size = array_map(function($x, $y) { return $x * $y; },$pams, $aams);
							$yy_size = array_map(function($x, $y) { return $x * $y; },$aams, $aams);

							$x_time = $eps; // probe A time
							$y_time = $ah; // probe A time
							$Xavg_time = array_sum($x_time)/$n;
							$Yavg_time = array_sum($y_time)/$n;
							$xx_time = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
							$xy_time = array_map(function($x, $y) { return $x * $y; },$pams, $ah);
							$yy_time = array_map(function($x, $y) { return $x * $y; },$ah, $ah);



							$r_size = @(($n*array_sum($xy_size)-array_sum($x_size)*array_sum($y_size))/sqrt(($n*array_sum($xx_size)-array_sum($x_size)*array_sum($x_size))*($n*array_sum($yy_size)-array_sum($y_size)*array_sum($y_size))));
							$r_time = @(($n*array_sum($xy_time)-array_sum($x_time)*array_sum($y_time))/sqrt(($n*array_sum($xx_time)-array_sum($x_time)*array_sum($x_time))*($n*array_sum($yy_time)-array_sum($y_time)*array_sum($y_time))));
							if(false === $r_size) {
							  $r_size = null;
								$data['r_size'] = "N/A";
							}else{
								$data['r_size'] = number_format($r_size, 4);
							}
							if(false === $r_time) {
							  $r_time = null;
								$data['$r_time'] = "N/A";
							}else{
								$data['r_time'] = number_format($r_time, 4);
							}

							if($r_size >=0.7){ 	// probe A size
								$probe_size = "A";
							}else{ 	// probe B size
								$x_size = $pams;
								$y_size = $aams;
								$Xavg_size = array_sum($x_size)/$n;
								$Yavg_size = array_sum($y_size)/$n;

								$xx_size = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
								$xy_size = array_map(function($x, $y) { return $x * $y; },$pams, $aams);
								$yy_size = array_map(function($x, $y) { return $x * $y; },$aams, $aams);

								$r_size = @(($n*array_sum($xy_size)-array_sum($x_size)*array_sum($y_size))/sqrt(($n*array_sum($xx_size)-array_sum($x_size)*array_sum($x_size))*($n*array_sum($yy_size)-array_sum($y_size)*array_sum($y_size))));
								if(false === $r_size) {
									$r_size = null;
									$data['r_size'] = "N/A";
								}else{
									$data['r_size'] = number_format($r_size, 4);
								}
								if($r_size >=0.7){ // probe B size
									$probe_size = "B";
								}else{ 	// probe C size
									$probe_size = "C";
									$x_size = $pams;
									$y_size = $aams;
									$Xavg_size = array_sum($x_size)/$n;
									$Yavg_size = array_sum($y_size)/$n;

									$xx_size = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
									$xy_size = array_map(function($x, $y) { return $x * $y; },$pams, $aams);
									$yy_size = array_map(function($x, $y) { return $x * $y; },$aams, $aams);


									$r_size = @(($n*array_sum($xy_size)-array_sum($x_size)*array_sum($y_size))/sqrt(($n*array_sum($xx_size)-array_sum($x_size)*array_sum($x_size))*($n*array_sum($yy_size)-array_sum($y_size)*array_sum($y_size))));
									if(false === $r_size) {
									  $r_size = null;
										$data['r_size'] = "N/A";
									}else{
										$data['r_size'] = number_format($r_size, 4);
									}
								}

							}

							if($r_time >= 0.7){
								$probe_time = "A";
							}else{
								$x_time = $pams;
								$y_time = $ah;
								$Xavg_time = array_sum($x_time)/$n;
								$Yavg_time = array_sum($y_time)/$n;
								$xx_time = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
								$xy_time = array_map(function($x, $y) { return $x * $y; },$pams, $ah);
								$yy_time = array_map(function($x, $y) { return $x * $y; },$ah, $ah);

								$r_time = @(($n*array_sum($xy_time)-array_sum($x_time)*array_sum($y_time))/sqrt(($n*array_sum($xx_time)-array_sum($x_time)*array_sum($x_time))*($n*array_sum($yy_time)-array_sum($y_time)*array_sum($y_time))));
								if(false === $r_time) {
								  $r_time = null;
									$data['$r_time'] = "N/A";
								}else{
									$data['r_time'] = number_format($r_time, 4);
								}
								if($r_time >= 0.7){
									$probe_time = "B";
								}else{
									$probe_time = "C";
									$x_time = $pams;
									$y_time = $ah;
									$Xavg_time = array_sum($x_time)/$n;
									$Yavg_time = array_sum($y_time)/$n;
									$xx_time = array_map(function($x, $y) { return $x * $y; },$pams, $pams);
									$xy_time = array_map(function($x, $y) { return $x * $y; },$pams, $ah);
									$yy_time = array_map(function($x, $y) { return $x * $y; },$ah, $ah);

									$r_time = @(($n*array_sum($xy_time)-array_sum($x_time)*array_sum($y_time))/sqrt(($n*array_sum($xx_time)-array_sum($x_time)*array_sum($x_time))*($n*array_sum($yy_time)-array_sum($y_time)*array_sum($y_time))));
									if(false === $r_time) {
									  $r_time = null;
										$data['$r_time'] = "N/A";
									}else{
										$data['r_time'] = number_format($r_time, 4);
									}
								}
							}
			/*
							echo "<br>";
							print_r($r_size);
							echo "<br>";
							print_r($r_time);
			*/
			        $b1_size = @((array_sum($xy_size)-$n*$Xavg_size*$Yavg_size)/(array_sum($xx_size)-$n*($Xavg_size)*($Xavg_size)));
							if($probe_size == "C"){
								$b1_size = @(1);
							}
							$b1_time = @((array_sum($xy_time)-$n*$Xavg_time*$Yavg_time)/(array_sum($xx_time)-$n*($Xavg_time)*($Xavg_time)));
							if($probe_time == "C"){
								$b1_time = @(1);
							}
							if(false === $b1_size) {
							  $b1_size = null;
								$data['b1_size'] = "N/A";
							}else{
								$data['b1_size'] = number_format($b1_size, 4);
							}
							if(false === $b1_time) {
							  $b1_time = null;
								$data['b1_time'] = "N/A";
							}else{
								$data['b1_time'] = number_format($b1_time, 4);
							}
			/*
							echo "<br>";
							print_r($b1_size);
							echo "<br>";
							print_r($b1_time);
			*/
							$b0_size = @($Yavg_size - ($b1_size*$Xavg_size));
							if($probe_size == "C"){
								$b0_size = @(0);
							}
							$b0_time = @($Yavg_time - $b1_time*$Xavg_time);
							if($probe_time == "C"){
								$b0_time = @(0);
							}
							if(false === $b0_size) {
							  $b0_size = null;
								$data['b0_size'] = "N/A";
							}else{
								$data['b0_size'] = number_format($b0_size, 4);
							}
							if(false === $b0_time) {
							  $b0_time = null;
								$data['b0_time'] = "N/A";
							}else{
								$data['b0_time'] = number_format($b0_time, 4);
							}
							/*
							echo "<br>";
							print_r($b0_size);
							echo "<br>";
							print_r($b0_time);
							*/
							/*
							echo "<br>";
							print_r($y_size);
							echo "<br>";
							print_r($b0_size);
							echo "<br>";
							print_r($b1_size);
							echo "<br>";
							print_r($x_size);
							echo "<br>";
							echo "<br>";
							print_r(array_map(function($a ,$b) use ($b0_size) { return ($a - $b0_size); },$y_size, $x_size));
							echo "<br>";
							print_r(array_map(function($a ,$b) use ($b1_size) { return ($b1_size * $b); },$y_size, $x_size));
							echo "<br>";
							echo "<br>";
							print_r(array_map(function($a ,$b) use ($b0_size,$b1_size) { return ($a - $b0_size) - ($b1_size * $b); },$y_size, $x_size));
			*/
							$var_size = @((1/($n-2))*array_sum(array_map(function($a ,$b) use ($b0_size,$b1_size) { return pow($a - $b0_size - ($b1_size * $b),2); },$y_size, $x_size)));
			        $var_time = @((1/($n-2))*array_sum(array_map(function($a ,$b) use ($b0_time,$b1_time) { return pow($a - $b0_time - ($b1_time * $b),2); },$y_time, $x_time)));
							if(false === $var_size) {
							  $var_size = null;
								$data['var_size'] = "N/A";
							}else{
								$data['var_size'] = number_format($var_size, 4);
							}
							if(false === $var_time) {
							  $var_time = null;
								$data['var_time'] = "N/A";
							}else{
								$data['var_time'] = number_format($var_time, 4);
							}
			/*
							echo "<br>";
							print_r($var_size);
							echo "<br>";
							print_r($var_time);
			*/


							$t_table = array(0,6.314,2.920,2.353,2.132,2.015,1.943,1.895,1.860,1.833,1.812,1.753,1.725,1.697,1.645);
							/*
							echo "<pre>";
							print_r($t_table);
							echo "</pre>";
							*/
							if($n>2){
								$t = $t_table[$n-2];
							}
							// $t=stats_rand_gen_noncenral_chisquare($n-2,90); // function หา T
							/*
							print_r($t);
							echo "<br>";
							print_r($var_size);
							echo "<br>";
							print_r($n);
							echo "<br>";
							print_r($Xavg_size);
							echo "<br>";
							print_r($x_size);
							echo "<br>";
							print_r($E);
							echo "<br>";
							echo "<br>";
							print_r(sqrt(1+(1/$n)+(pow(($E-$Xavg_size),2)/array_sum(array_map(function($a) use ($Xavg_size) { return pow($a - $Xavg_size,2); },$x_size)))));

			*/

							$rang_size = @($t*sqrt($var_size)*sqrt(1+(1/$n)+(pow(($E-$Xavg_size),2)/array_sum(array_map(function($a) use ($Xavg_size) { return pow($a - $Xavg_size,2); },$x_size)))));
							$rang_time = @($t*sqrt($var_time)*sqrt(1+(1/$n)+(pow(($E-$Xavg_time),2)/array_sum(array_map(function($a) use ($Xavg_time) { return pow($a - $Xavg_time,2); },$x_time)))));
							if(false === $rang_size) {
							  $rang_size = NULL;
								$data['rang_size'] = "N/A";
							}else{
								$data['rang_size'] = number_format($rang_size, 4);
							}
							if(false === $rang_time) {
							  $rang_time = null;
								$data['rang_time'] = "N/A";
							}else{
								$data['rang_time'] = number_format($rang_time, 4);
							}
							/*
							echo "<br>";
							print_r($rang_size);
							echo "<br>";
							print_r($rang_time);
							*/
							if($b1_size !== NULL && $b0_size !== NULL &&  $E !== NULL ){
								$P = $b0_size + $b1_size * $E;
								$data['P'] = number_format($P, 4);
							}else{
								$P = NULL;
								$data['P'] = "N/A";
							}

							if($P!==NULL && $B!==NULL && $D!==NULL && $M!==NULL && $R!==NULL ){
								$T = $P + $B - $D - $M + $R;
								$data['T'] = number_format($T, 4);
							}else{
								$T = NULL;
								$data['T'] = "N/A";
							}

							if($P!==NULL && $rang_size!==NULL){
								$upi_size = $P + $rang_size;
								$data['upi_size'] = number_format($upi_size, 4);
							}else{
								$upi_size = NULL;
								$data['upi_size'] = "N/A";
							}

							if($P!==NULL && $rang_time!==NULL){
								$upi_time = $P + $rang_time;
								$data['upi_time'] = number_format($upi_time, 4);
							}else{
								$upi_time = NULL;
								$data['upi_time'] = "N/A";
							}

							if($P!==NULL && $rang_size!==NULL){
								$lpi_size = $P - $rang_size;
								$data['lpi_size'] = number_format($lpi_size, 4);
							}else{
								$lpi_size = NULL;
								$data['lpi_size'] = "N/A";
							}

							if($P!==NULL && $rang_time!==NULL){
								$lpi_time = $P - $rang_time;
								$data['lpi_time'] = number_format($lpi_time, 4);
							}else{
								$lpi_size = NULL;
								$data['lpi_time'] = "N/A";
							}

							if($b0_time!==NULL && $b1_time!==NULL && $E!==NULL){
								$Time = $b0_time + $b1_time * $E;
								$data['Time'] = number_format($Time, 4);
							}else{
								$Time = NULL;
								$data['Time'] = "N/A";
							}

							$data['A'] = number_format($A, 4);
							$data['E'] = number_format($E, 4);
							$data['PROBE_size'] = $probe_size;
							$data['PROBE_time'] = $probe_time;
							$data['pip'] = 90;
							$this->output("OPPMS/probe/v_probe",$data);
		}
		//########################################################

	}
?>
