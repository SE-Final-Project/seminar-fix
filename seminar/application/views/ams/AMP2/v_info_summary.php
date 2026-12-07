<?php
/* SE seminar and assess management system
 * Create by: 
 * Date: 
 */
?>
<style>
.info-tile .tile-heading  {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	margin-bottom: 20px;
	margin-top: 10px;
	position: relative;
}
.panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}
.panel .panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}
.btn {
  font-size: 20px;
font-family: "TH SarabunPSK";
}
.panel-heading{
	color: #000000;
}
.textarea{
	form-control fullscreen;
}
.form-control {
	 width: 100%;
    height: 36px;
	font-family: "TH SarabunPSK";
  font-size: 24px;
    padding: 12px;
}
.control-label {
	font-family: "TH SarabunPSK";
    font-size: 28px;
    padding: 10px;
}

h1{
	font-family: "TH SarabunPSK";
}
.info-tile{
	border: 1px solid #62cccc;
    margin-bottom: 20px;
    margin-top: 20px;
    position: relative;
    border-radius: 3px;
    transition: all 100ms ease-out 0s;
    box-shadow: #C8C8C8 0.1em 0.1em 0.1em 0.1em;
}
.fixed {
  position: fixed;
  top:0; left:0;
  width: 100%; 
  }
.fixed {
  z-index: 10;
}
</style>

<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<div class="row"> 

		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
						<h1><b  style="font-size: 130%; color: #ffffff;"><?php echo $af->af_topic;?></b></h1>
				</div>
				
				<div class="panel-body" style=" border: 1px solid #fafafa;">
			<form class="da-form" action = "<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path")."Pramern/save_score";?>" method="POST">
			
					
					
					
						<div class="da-form-row" style="padding:0px;margin:0px;">
							
						<?php 
							$j = 0;
							$nSa = 0;
							$num = 0;
							$score = array();
							$sa_tp_id = array();
							
							foreach($sa as $rsa){
							array_push($sa_tp_id, $rsa->sa_id);
						?>
						<div class="row"> 
		<div class="col-xs-12" >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading" style="background-color:#ffc107;">
						<input type="hidden" name="sa_tp_id<?php echo $num;?>" value="<?php echo $rsa->sa_id; ?>">
						<?php $num++;?>
						<strong  style="font-size: 130%;color: black; "><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;//." ".$rsa->sa_id;?><br/></strong></span>   	
				</div>
				<div class="panel-body" >
										<?php if($rsa->sa_explains !=NULL){ ?>
										<div style="padding:1em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำอธิบาย</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($rsa->sa_explains);?></div>
										<?php } else {} ?>
									<?php 
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										$up = 0;
										foreach($smdt->result() as $rsmdt){
											$modelQt = "";
											switch($rsmdt->smdt_mdt_id){
												case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
													$modelQt = $this->sro;
												break;
												case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
												break;
												case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
													$modelQt = $this->srn;
												break;
												case 4 : //4 คือคำถาม ปลายเปิด-ระบุข้อความ ชนิด Text
													$modelQt = $this->stxt;
												break;
												default : //ตั้งค่าพื้นฐานไว้ที่ Radio
													$modelQt = $this->sro;
												break;
											}
											$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
											$qt = $modelQt->qryQtBySmdt();
											$qt = sortQuestion($qt->result());//เรียงคำถามใหม่
											
											echo "<table class='table table-striped table-bordered'>";
		/********* ถ้าแสดงผลรูปแบบแนวตาราง**********/			if($rsmdt->smdt_formation == 1){
												$numSrb = 0;
												$srbTh = $srbTd = "";
												
												switch($rsmdt->smdt_mdt_id){
													case 1 : 
														echo "<thead><tr class='info'><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header."</th>";
														$srbTh = "<tr class='info'>";
															
														$srbTh .= "</tr>";
														
														echo "<th style='text-align:center;' colspan='".$numSrb."'>"."คะแนนประเมิน"."</th></tr>";
														echo $srbTh."</thead>";
														$num_row = 0;
														foreach($ss as $kss=>$rss){
															// if($rss->smdt_id == $rsmdt->smdt_id){
																// $srbTd .= "<td style='text-align:center;'>";
																// $srbTd .= "<input type='radio' name='radio". $num_row ."' />";
																// $srbTd .= "</td>";
																// unset($ss[$kss]);
															// } 
															if($rss->smdt_id == $rsmdt->smdt_id){
																array_push($score, $rss->srb_score);
																$num_row++;
																unset($ss[$kss]);
															}
														}
														
													break;
													default : break;
													
												}
												echo "<tbody>";
												//แสดงรายการคำถาม
												switch($rsmdt->smdt_mdt_id){
													case 1:
													
												foreach($qt as $kqt=>$rqt){
													echo "<tr style='background-color:white;'>";
													if(!is_null($rqt->sqtmdt_ss_id)){
														
														echo "<td><div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
														echo "</td>";
														//ตรงนี้ที่รอคอย
														echo "<td>mos</td>";
														$j++;
													}else{
														echo "<td style='border-right:none;'>";
														echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
														echo "</td>";
														echo "<td colspan='$numSrb' style='border-left:0px;'></td>";
													}
													echo "</tr>";
												}
												
												
												//แสดงรายการคำถาม
												echo "</tbody>";
												}
		/********* ถ้าแสดงผลรูปแบบแนวนอน**********/			}	
											if($rsa->sa_topic == "ข้อเสนอแนะ"){
												echo "<textarea name = 'comment' rows='4' cols='75'>";

												echo "</textarea>";
												
		
											}
											echo "</table>";
										}
									?>
									</div>
							</div>
								</div>
							</div>
						<?php 
							}
						?>
						</div>
						
						<br>
						
					</form>
				</div>
			</div>
		</div>
	<?php 
		//} 
	?>
	</div>






