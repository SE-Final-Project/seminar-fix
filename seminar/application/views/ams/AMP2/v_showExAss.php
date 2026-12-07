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
</style>

<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.css" media="screen" />
<div class="row">
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
						<h2><?php echo $af->af_topic;?></h2>
						
				</div>
				<div class="panel-body" style=" border: 1px solid #fafafa;">

					<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
					<div style="padding:0em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?></div>
					<form class="da-form">
						<div class="da-form-row" style="padding:0px;margin:0px;">
							<input type="hidden" name="afId" id="afId" value="<?php echo $af->af_id;?>" cnfm="<?php echo $cnfm;?>" />
						<?php
							$nSa = 0;
							foreach($sa as $rsa){
						?>
						<div class="row">
						<br>
		<div class="col-xs-12" >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_heading_sub_iserl">
						<h2><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></h2>
						<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
						data-actions-container=""
						data-action-collapse='{"target": ".panel-body"}'>
						</div>
				</div>
				<div class="panel-body" >
										<!-- <div style="padding:1em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำอธิบาย</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($rsa->sa_explains);?></div> -->
									<?php
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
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
															foreach($ss as $kss=>$rss){
																if($rss->smdt_id == $rsmdt->smdt_id){
																	++$numSrb;
																	$srbTh .= "<th style='text-align:center;width:10%;text-overflow:ellipsis;'>".$rss->srb_name."</th>";
																}
															}
														$srbTh .= "</tr>";

														echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
														echo $srbTh."</thead>";

														foreach($ss as $kss=>$rss){
															if($rss->smdt_id == $rsmdt->smdt_id){
																$srbTd .= "<td style='text-align:center;'>";
																$srbTd .= "<input type='radio' disabled='disabled'/>";
																$srbTd .= "</td>";
																unset($ss[$kss]);
															}
														}
													break;
													case 2 :
														echo "<thead><tr><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header."</th>";
														$srbTh = "<tr>";
															foreach($ss as $kss=>$rss){
																if($rss->smdt_id == $rsmdt->smdt_id){
																	++$numSrb;
																	$srbTh .= "<th style='text-align:center;width:10%;text-overflow:ellipsis;'>".$rss->srb_name."</th>";
																}
															}
														$srbTh .= "</tr>";

														echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
														echo $srbTh."</thead>";

														foreach($ss as $kss=>$rss){
															if($rss->smdt_id == $rsmdt->smdt_id){
																$srbTd .= "<td style='text-align:center;'>";
																$srbTd .= "<input type='checkbox' disabled='disabled'/>";
																$srbTd .= "</td>";
																unset($ss[$kss]);
															}
														}
													break;
													case 3 :
														echo "<thead><tr><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header."</th>";
														$max = $min = 0;
														foreach($rb as $krrb=>$rrb){
															if($rrb->smdt_id == $rsmdt->smdt_id){
																//$srbTh .= $rrb->rb_max." ~ ".$rrb->rb_min;
																$max = $rrb->rb_max;
																$min = $rrb->rb_min;
																unset($rb[$krrb]);
																break;
															}
														}
														$srbTh = "<tr><th style='text-align:center;width:30%;text-overflow:ellipsis;'>".$max." ~ ".$min."</th></tr>";

														echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
														echo $srbTh."</thead>";

														$srbTd = "<td><center><input type='number' step='0.01' min='".$min."' max='".$max."' disabled='disabled' /></center></td>";
													break;
													default : break;
												}
												echo "<tbody>";
												//แสดงรายการคำถาม
												foreach($qt as $kqt=>$rqt){
													echo "<tr style='background-color:white;'>";
													if(!is_null($rqt->sqtmdt_ss_id)){
														echo "<td><div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
														echo "</td>";

														echo $srbTd;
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
		/********* ถ้าแสดงผลรูปแบบแนวนอน**********/			}else{
												$numSrb = 0;
												$srbTh = $srbTd = "";
												echo "<thead><tr>";
												echo "<th style='text-align:center;' colspan='2'>".$rsmdt->md_question_header."</th>";
												echo "</tr></thead>";

												switch($rsmdt->smdt_mdt_id){
													case 1 :
														foreach($ss as $kss=>$rss){
															if($rss->smdt_id == $rsmdt->smdt_id){
																++$numSrb;
																$srbTd .= "<label style='width:20%;float:left;'>";
																$srbTd .= "<input type='radio' disabled='disabled'/>";
																$srbTd .= $rss->srb_name."</label>";
																unset($ss[$kss]);
															}
														}
														echo "<tbody>";
														//แสดงรายการคำถาม
														foreach($qt as $kqt=>$rqt){
															echo "<tr style='background-color:white;'><td style='border-right:none;border-bottom:none;'><br/>";
															echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
															if(!is_null($rqt->sqtmdt_ss_id)){
																echo "</td><td style='width:30%;border-bottom:none;'></td></tr>";
																echo "<tr style='background-color:white;'><td colspan='2'>";
																echo "<div style='width:90%;float:right;'>".$srbTd."</div>";
																echo "</td></tr>";
															}else{
																echo "</td>";
																echo "<td colspan='$numSrb' style='border-left:0px;'></td>";
															}
														}
														//แสดงรายการคำถาม
														echo "</tbody>";
													break;
													case 2 :
														foreach($ss as $kss=>$rss){
															if($rss->smdt_id == $rsmdt->smdt_id){
																++$numSrb;
																$srbTd .= "<label style='width:20%;float:left;'>";
																$srbTd .= "<input type='checkbox' disabled='disabled'/>";
																$srbTd .= $rss->srb_name."</label>";
																unset($ss[$kss]);
															}
														}
														echo "<tbody>";
														//แสดงรายการคำถาม
														foreach($qt as $kqt=>$rqt){
															echo "<tr style='background-color:white;'><td style='border-right:none;border-bottom:none;'><br/>";
															echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
															if(!is_null($rqt->sqtmdt_ss_id)){
																echo "</td><td style='width:30%;border-bottom:none;'></td></tr>";
																echo "<tr style='background-color:white;'><td colspan='2'>";
																echo "<div style='width:90%;float:right;'>".$srbTd."</div>";
																echo "</td></tr>";
															}else{
																echo "</td>";
																echo "<td colspan='$numSrb' style='border-left:0px;'></td>";
															}
														}
														//แสดงรายการคำถาม
														echo "</tbody>";
													break;
													case 4 :
														echo "<tbody>";
														//แสดงรายการคำถาม
														foreach($qt as $kqt=>$rqt){
															echo "<tr style='background-color:white;'><td><br/>";
															echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div><br/>";

															echo "<center><textarea class='form-control ' style='min-width:85%; float:right;'></textarea></center>";

															echo "</td></tr>";
														}
														//แสดงรายการคำถาม
														echo "</tbody>";
													break;
													default : break;
												}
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
						<!--<div class="da-button-row">
							<a href="<?php echo site_url().$this->config->item("amp_path")."c_formAssess/showFormAssess";?>">
							<input type="button" class="da-button left gray" value="ย้อนกลับ" class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อย้อนกลับ"/></a>
						</div>-->
					</form>
				</div>
			</div>
		</div>
	<?php
		//}
	?>
	</div>
</div>
