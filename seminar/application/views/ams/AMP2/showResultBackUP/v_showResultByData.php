<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<style>
	th{
		text-align : center;
		border-top : 1px solid #CACACA;
	}
</style>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">
	<?php 
		
		//foreach($af as $raf){
	?>
		<div class="grid_4">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
						<img src="<?php echo base_url();?>images/icons/black/16/list.png" alt="" />
                        <b><?php echo $af->af_topic;?></b>
                    </span>
                </div>

				<div class="da-panel-content">
					<div style="padding:1em 0em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
					<span style="padding:2em 0em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
					<form class="da-form">
						<div class="da-form-row" style="padding:0px;margin:0px;">
						<?php 
							$nSa = 0;
							foreach($sa as $rsa){
						?>
							<div class="grid_4">
								<div class="da-panel collapsible">
									<div class="da-panel-header">
										<span class="da-panel-title">
											<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
											<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
										</span>
									</div>
									
									<?php 
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										//$smdtSeq = 0;
										foreach($smdt->result() as $rsmdt){
											$th = "";
											$td = "";
											$modelQt = "";
											$fullRubric = "";
											switch($rsmdt->smdt_mdt_id){
												case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
													$modelQt = $this->sro;
													$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th><th style='text-align:center;'>รวม<div style='font-size:20%;'>จำนวน</div></th>";
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssName);
													foreach($ss as $rss){
														$th .= "<th style='text-align:center;'>".$rss."<div style='font-size:20%;'>จำนวน</div></th>";
													}
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $dfpId;
													$modelQt->crsId = $crsId;
													$modelQt->coId = $coId;
													$qtRs = $modelQt->qryQtWithRsBySmdt();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													
													$score = explode(",", $qss->ssScore);
													foreach($qtRs as $rqtRs){
														$td .= "<tr style='background-color:white;'>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$qtSs = explode(",", $rqtRs->rsGroup);
																$cntSs = array_count_values($qtSs);
																$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSum)."<div style='font-size:20%;'>".$rqtRs->rsCount."</div></td>";
																foreach($score as $kscore=>$rscore){
																	$count = ((isset($cntSs[$rscore]))?$cntSs[$rscore]:0);
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", ($rscore*$count))."<div style='font-size:20%;'>".$count."</div></td>";
																}
															}else{
																$td .= "<td colspan='5'></td>";
															}
														$td .= "</tr>";
													}
												break;
												case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
													$th = "<tr><th style='text-align:center;width:55%;'>รายการ/คำถาม</th>";
													$th .= "<th style='text-align:center;'>รวม</th>";
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssName);
													
													foreach($ss as $rss){
														$th .= "<th style='text-align:center;'>".$rss."</th>";
													}
													$th .= "</tr>";
														
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $dfpId;
													$modelQt->crsId = $crsId;
													$modelQt->coId = $coId;
													$qtRs = $modelQt->qryQtWithRsBySmdt();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													$ssNum = $qss->ss_num_srb+1;
													
													foreach($qtRs as $rqtRs){
														$td .= "<tr style='background-color:white;'>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$qtSs = explode(",", $rqtRs->rsGroup);
																$cntSs = array_count_values($qtSs);
																$td .= "<td style='text-align:center;'>".$rqtRs->rsCount."</td>";
																foreach($ss as $rss){
																	$td .= "<td style='text-align:center;'>".((isset($cntSs[$rss]))?$cntSs[$rss]:0)."</td>";
																}
															}else{
																$td .= "<td colspan='".$ssNum."'></td>";
															}
														$td .= "</tr>";
													}
												break;
												case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
													$modelQt = $this->srn;
													$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th>";

													$this->rb->rb_id = $rsmdt->smdt_rb_id;
													$qrb = $this->rb->qryRbWithRbd()->row();
													$rb = explode(",", $qrb->rbdName);
													$min = explode(",", $qrb->rbdMin);
													$max = explode(",", $qrb->rbdMax);
													
													$th .= "<th style='text-align:center;'>รวม<div style='font-size:20%;'>จำนวน</div></th>";
													foreach($rb as $krb=>$rrb){
														$th .= "<th style='text-align:center;'>".$rrb."<div style='font-size:20%;'>".$min[$krb]." ~ ".$max[$krb]."</div></th>";
													}
													$th .= "</tr>";

													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $dfpId;
													$modelQt->crsId = $crsId;
													$modelQt->coId = $coId;
													$qtRs = $modelQt->qryQtWithRsBySmdt();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/

													foreach($qtRs as $kqtRs=>$rqtRs){
														$td .= "<tr style='background-color:white;'>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$score = explode(",", $rqtRs->rsGroup);
																$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSum)."<div style='font-size:20%;'>".$rqtRs->rsCount."</div></td>";

																foreach($min as $k=>$rmin){
																	$count = 0;$sum = 0;
																	foreach($score as $kscore=>$rscore){
																		if($rscore >= $rmin && $rscore <= $max[$k]){
																			$count++;
																			$sum += $rscore;
																			unset($score[$kscore]);
																		}
																	}
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", (($count>0)?$sum/$count:0))."<div style='font-size:20%;'>".$count."</div></td>";
																}
															}else{
																$td .= "<td colspan='4'></td>";
															}
														$td .= "</tr>";
													}
													
												break;
												case 4 : //4 คือรายการ/คำถาม ปลายเปิด-ระบุข้อความ ชนิด Text
													$modelQt = $this->stxt;
													$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th><th style='text-align:center;width:50%;'>คำตอบ</th>";
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $dfpId;
													$modelQt->crsId = $crsId;
													$modelQt->coId = $coId;
													$qtRs = $modelQt->qryQtWithRsBySmdt();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/

													foreach($qtRs as $rqtRs){
														$td .= "<tr style='background-color:white;'>";
															$td .= "<td><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														$td .= "<td style='padding:0;'><div style='height:15em;overflow-y:scroll;white-space:wrap;position:relative;padding:0.5em;'>";
														$ans = explode(",", $rqtRs->rsGroup);
														foreach($ans as $rans){
															$td .= "<div style='float:right;width:100%;border-bottom:1px dashed lightgray;'>#&nbsp;&nbsp;&nbsp;".$rans."</div>";
														}
														$td .= "</div></td></tr>";
													}
												break;
												default : //ตั้งค่าพื้นฐานไว้ที่ Radio
													//$modelQt = $this->sro;
												break;
											}
										//echo $fullRubric;
									?>
									<div class="da-panel-content">
										<br/>
										<table class="da-table" style="table-layout:fixed;">
											<thead>
											<?php echo $th;?>
											</thead>
											<tbody>
											<?php echo $td;?>
											</tbody>
										</table>
									</div>
									<?php	
										}
									?>
								</div>
							</div>
						<?php 
							}
						?>
						</div>
					</form>
				</div>
			</div>
		</div>
	<?php 
		//} 
	?>
	</div>
</div>
