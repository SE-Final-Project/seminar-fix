
<style>
.section{
	width: 600px;
	height: auto;	
	margin-left: auto;
	margin-right: auto;
	margin-bottom: auto;
}

</style>
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<!-- fancy -->
<script type="text/javascript">
$(document).ready(function() {
	$(".fancy").fancybox({
		'height' 			: '80%',
		'width' 			: '50%',
		'transitionIn'		: 'none',
		'transitionOut'		: 'none',
		'type'				: 'iframe',
		onClosed: function(){
		}
	});
});
</script>
<?php
// ดึงข้อมูลจาก query ให้กับตัวแปร $row
$rowCrs = $detail->row();
$sum1 = $sum1->row(); //ผลรวมนักศึกษาลงทะเบียน
$sum1 = $sum1->sum;
$sum2 = $sum2->row(); //ผลรวมนักศึกษาที่เข้ามาประเมิน
$sum2 = $sum2->sum;
?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<center><b style="font-size:20px">รายงานผลการประเมินจำแนกตามหัวข้อการประเมิน</b><br><br>
						<p style="color:blue">ส่วนของคำถามปลายปิด : ชนิดให้เลือกตอบอย่างใดอย่างหนึ่ง</p>
						</center>
					</span>
				</div>
					<div class="da-panel-content with-padding">
					<input type="hidden" id="defineId" name="defineId" value="<?php echo $defineId;?>"  />
					<input type="hidden" id="teacherId" name="teacherId" value="<?php echo $tchId;?>"  />
					<input type="hidden" id="acd" name="acd" value="<?php echo $year;?>"  />
					<input type="hidden" id="sem" name="sem" value="<?php echo $term;?>"  />
					<input type="hidden" id="flag" name="flag" value="<?php echo $flag;?>"  />
					<input type="hidden" id="courseId" name="courseId" value="<?php echo $courseId;?>"  />
					<input type="hidden" id="groupSearch" name="groupSearch" value="<?php echo $group;?>"  />
					<table class="da-table da-detail-view" style="border:1px solid #CACACA">
						<tbody>
							<input type="hidden" id="classId" value="<?php if(isset($group)){ echo $group; }?>" />
							<tr class="">
								<th><b>ชื่อแบบประเมิน</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->af_topic)){ echo $rowCrs->af_topic." ".$rowCrs->af_name; }?></td>
							</tr>
							<tr class="">
								<th><b>ปีการศึกษา</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->coTmId)){ echo "ภาคการศึกษาที่ ".$rowCrs->coTmId."/".$rowCrs->coAcY; }?></td>
							</tr>
							<tr class="">
								<th><b>หลักสูตร</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->curName)){ echo $rowCrs->curName; }?></td>
							</tr>
							<tr class="">
								<th><b>รหัสรายวิชา</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsCode)){ echo $rowCrs->crsCode." (".$rowCrs->crsCodeE.")"; }?></td>
							</tr>
							<tr class="">
								<th><b>ชื่อรายวิชา</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsName)){ echo $rowCrs->crsName." (".$rowCrs->crsNameE.")"; }?></td>
							</tr>
							<tr class="">
								<th><b>ช่วงเวลาประเมิน</b></th>
								<td colspan="3" id="times1">:&nbsp;
									<?php if(isset($rowCrs->dfp_date_start)){ 
										echo transDate($rowCrs->dfp_date_start)." - ".transDate($rowCrs->dfp_date_end); 
									} ?>
								</td>
							</tr>
							<tr class="">
								<th><b>ประเมินอาจารย์</b></th>
								<td colspan="3">
									<ul class="da-form-list">
									<?php foreach($detail ->result() as $row){ foreach($teacher as $rowTeach){ 
									if($row->personId==$rowTeach['personId']){
										echo "<li><label><img src='".base_url()."images/icons/color/user_black_female.png' alt=''>";
										echo "&nbsp;อ.".$rowTeach['fName']."  ".$rowTeach['lName']."</label></li>";
									}
									} }?>
									</ul>
								</td>
							</tr>
							<tr class="">
								<th><b>นักศึกษาที่ลงทะเบียน</b></th>
								<td colspan="3">:&nbsp;<?php echo $sum1;?>&nbsp;<b>คน</b></td>
							</tr>
							<tr class="">
								<th><b>นักศึกษาที่เข้าประเมิน</b></th>
								<td width="10%">:&nbsp;<?php echo $sum2;?>&nbsp;<b>คน</b>
								<input type="hidden" id="tAll" value="<?php echo $sum2;?>" />
								</td>
								<th><b>นักศึกษาที่ยังไม่เข้าประเมิน</b></th> 
								<td>:&nbsp;<?php if($sum1>$sum2){ echo $sum1-$sum2." <b>คน</b>";?>
								&nbsp;&nbsp;<a class="fancy" href="<?php echo site_url().$this->config->item("amp_path");?>c_report/showStdNotAss/<?php echo $year;?>/
									<?php echo $term; ?>/
									<?php echo $cur;?>/
									<?php echo $courseId;?>/
									<?php if($group=="%"){ echo "all"; }else{ echo $group; }?>/
									<?php echo $defineId;?>/
									<?php if($tchId=="%"){ echo "all"; }else{ echo $tchId; }?>">
									<img style="width:20px; height:20px;" src="<?php echo base_url()?>images/icons/color/find.png" title="นักศึกษาที่ยังไม่ได้ประเมิน"></a>
								
								<?php }else{ echo "<b style='color:#00CC33'>ประเมินครบแล้ว</b>";?>
									<img style="width:60px; height:60px;" src="<?php echo base_url()?>images/icons/color/true.png" title="ประเมินครบ">
								<?php } ?>
									</td>
							</tr>
							<tr class="">
								<th><b>ร้อยละเฉลี่ยการเข้ามาประเมิน</b></th>
								<td colspan="1">:&nbsp;<b><?php if($sum1==0){
									echo number_format(0, 2, '.', '');
								}else{
									echo number_format(($sum2*100)/$sum1, 2, '.', '');
								}?></b>
								</td>
								<th><b>ส่งออกรายงาน</b></th>
								<td colspan="1">
								<a href="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummaryByQTReport/<?php echo $year;?>/
									<?php echo $term; ?>/
									<?php echo $cur;?>/
									<?php echo $courseId;?>/
									<?php echo $sum1; ?>/
									<?php echo $defineId;?>/
									<?php echo $sum2;?>/
									<?php echo $flag; ?>/<?php echo $afId; ?>/
									<?php if($group=="%"){ echo "all"; }else{ echo $group; }?>/
									<?php if($tchId=="%"){ echo "all"; }else{ echo $tchId; }?>">
								<img style="width:20px; height:20px;" src="<?php echo base_url().$this->config->item('icon_color')?>book_open.png" title="ส่งออก excel"></a>
								</a>
								</td>
							</tr>
						</tbody>
					</table>
					
					<div class="grid_4">
							<?php 
								$nSa = 0;
								foreach($sa as $rsa){
							?>
								<div class="da-panel collapsible">
									<div class="da-panel-header">
										<span class="da-panel-title">
											<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
											<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
										</span>
									</div>
									<div class="da-panel-content with-padding">
									<span style="color:red; font-weight: bold;">
											<u><i>คำชี้แจง</i></u>
										</span>
											&nbsp;&nbsp;<?php echo $rsa->sa_explains;?>
										
									<?php 
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										//$smdtSeq = 0;
										foreach($smdt->result() as $rsmdt){
											if($rsmdt->smdt_mdt_id!=4){
											$th = "";
											$td = "";
											$modelQt = "";
											$fullRubric = "";
											switch($rsmdt->smdt_mdt_id){
												case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
													$modelQt = $this->sro;
													$c=0;
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssScore);
													foreach($ss as $rss){
														$c++;
													}
													$th = "<tr>
																<th style='padding:4px 0px; text-align:center; width:50%; font-weight: bold;' rowspan='3'>คำถาม</th>
																
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'  width='' colspan='".($c*2)."'>คะแนนการประเมิน</th>
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'  width='' rowspan='3'>ค่าเฉลี่ย</th>
																<th style='padding:4px 0px; text-align:center; font-weight: bold;' width='' rowspan='3'>S.D.</th>
															</tr>";
													
													$th .= "<tr>";
													foreach($ss as $rss){
														$th .= "<th style='padding:4px 0px; text-align:center;' colspan='2'>".$rss."</th>";
													}
													$th .= "</tr>";
													$th .= "<tr>";
													foreach($ss as $rss){
														$th .= "<th style='padding:4px 2px; text-align:center;'>จำนวน</th>";
														$th .= "<th style='padding:4px 4px; text-align:center;'>%</th>";
													}
													$th .= "</tr>";
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													
													$qtRs = $modelQt->qryQtWithRsByDataSmdt($group,$courseId,$tchId);
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													$qtRsSec = $modelQt->qryQtWithRsBySmdtByOption_sec($group,$courseId,$tchId);  //ภาพรวมส่วน
													$qtRsSec = $qtRsSec->row();
													$qtRsAll = $modelQt->qryQtWithRsBySmdtByOption_sec('%',$courseId,$tchId);     //ภาพรวมส่วนทุกกลุ่ม
													$qtRsAll = $qtRsAll->row();
													$score = explode(",", $qss->ssScore);
													foreach($qtRs as $rqtRs){
														$td .= "<tr style=' '>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$qtSs = explode(",", $rqtRs->rsGroup);
																$cntSs = array_count_values($qtSs);
																
																foreach($score as $kscore=>$rscore){
																	$count = ((isset($cntSs[$rscore]))?$cntSs[$rscore]:0);
																	$td .= "<td style='padding:4px 0px; text-align:center;'>".$count."</td>";
																	$td .= "<td style='padding:4px 2px; text-align:center;'>".(($rqtRs->rsCount>0)?sprintf("%.2f", ($count/$rqtRs->rsCount)*100):0)."</td>";
																}
																$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rqtRs->rsAvg)."</td>";
																$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rqtRs->rsSd)."</td>";
															}else{
																$td .= "<td colspan='".(($c*2)+2)."'></td>";
															}
														$td .= "</tr>";
													}
													//********* รวม *********// หมายเหตุ บางกรณี
														/*$td .= "<tr style=' '>";
														$td .= "<td colspan='".(($c*2)+2)."' style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsAvg))?$qtRsSec->rsAvg:0.00)."</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsSd))?$qtRsSec->rsSd:0.00)."</td>";															
														$td .= "</tr>";*/
													
													//ภาพรวม *รวมทุกข้อในส่วน
														$td .= "<tr style=' '>";
														$td .= "<td colspan='".(($c*2)+1)."' style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsAvg))?$qtRsSec->rsAvg:"-")."</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsSd))?$qtRsSec->rsSd:"-")."</td>";															
														$td .= "</tr>";
													//end ภาพรวม
														$td .= "<tr style=' '>";
															$td .= "<td style='background-color: white;' colspan='".(($c*2)+3)."'></td>";
														$td .= "</tr>";
													//ภาพรวมทั้งหมด *รวมทุกข้อในส่วน ของทุกกลุ่ม
														$td .= "<tr style=' '>";
														$td .= "<th colspan='".(($c*2)+1)."' style='font-weight: bold; background-color: #B3E3FD; text-align:right; width:60%;'>รวมทั้งหมด</th>";
														$td .= "<th style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsAvg))?$qtRsAll->rsAvg:"-")."</th>";
														$td .= "<th style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsSd))?$qtRsAll->rsSd:"-")."</th>";
														$td .= "</tr>";
													//end ภาพรวมทั้งหมด
												break;
												case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssName);
													$c=0;
													foreach($ss as $rss){
														$c++;
													}
													$th = "<tr>
																<th style='padding:4px 0px; text-align:center;width:50%; font-weight: bold;' rowspan='3'>คำถาม</th>
																
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'   width='50%' colspan='".($c*2)."'>คะแนนการประเมิน</th>
															
															</tr>";
													
													$th .= "<tr>";
													foreach($ss as $rss){
														$th .= "<th style='padding:4px 0px; text-align:center;' colspan='2'>".$rss."</th>";
													}
													$th .= "</tr>";
													$th .= "<tr>";
													foreach($ss as $rss){
														$th .= "<th style='padding:2px 0px; text-align:center;'>จำนวน</th>";
														$th .= "<th style='padding:4px 0px; text-align:center;'>%</th>";
													}
													$th .= "</tr>";
													
													
													$this->rb->rb_id = $rsmdt->smdt_rb_id;
													$qrb = $this->rb->qryRbWithRbd()->row();
													
													
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
												
													$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													$ssNum = $qss->ss_num_srb+1;
													
													foreach($qtRs as $rqtRs){
														$td .= "<tr style=' '>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$qtSs = explode(",", $rqtRs->rsGroup);
																$cntSs = array_count_values($qtSs);
																
																foreach($ss as $rss){
																	$td .= "<td style='padding:4px 0px; text-align:center;'>".$count = ((isset($cntSs[$rss]))?$cntSs[$rss]:0)."</td>";
						
																	$td .= "<td style='padding:4px 2px; text-align:center;'>".$avg = (($sum2>0)?sprintf("%.2f", ($count/$sum2)*100):0)."</td>";
																}
																//$td .= "<td style='text-align:center;'>".sprintf("%.2f", ($rqtRs->rsCount/$c))."</td>";
																//$td .= "<td style='text-align:center;'>".sprintf("%.2f",0)."</td>";
															}else{
																$td .= "<td colspan='".(($c*2))."'></td>";
															}
														$td .= "</tr>";
													}
												break;
												case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
													$modelQt = $this->srn;
								
													$this->rb->rb_id = $rsmdt->smdt_rb_id;
													$qrb = $this->rb->qryRbWithRbd()->row();
													$rb = explode(",", $qrb->rbdName);
													$min = explode(",", $qrb->rbdMin);
													$max = explode(",", $qrb->rbdMax);
													$c=0;
													foreach($rb as $krb=>$rrb){
														$c++;
													}
													$th = "<tr>
																<th style='padding:4px 0px; text-align:center; width:50%; font-weight: bold;' rowspan='3'>คำถาม</th>
																
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'  width='' colspan='".($c*2)."'>คะแนนการประเมิน</th>
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'   width='7%' rowspan='3'>ค่าเฉลี่ย</th>
																<th style='padding:4px 0px; text-align:center; font-weight: bold;'  width='7%' rowspan='3'>S.D.</th>
															</tr>";
													
													$th .= "<tr>";
													foreach($rb as $krb=>$rrb){
														$th .= "<th style='padding:4px 0px; text-align:center;' colspan='2'>".$min[$krb]." ~ ".$max[$krb]."</th>";
													}
													$th .= "</tr>";
													$th .= "<tr>";
													foreach($rb as $krb=>$rrb){
														$th .= "<th style='padding:4px 2px; text-align:center;'>จำนวน</th>";
														$th .= "<th style='padding:4px 0px; text-align:center;'>%</th>";
													}
													$th .= "</tr>";
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													$qtRsSec = $modelQt->qryQtWithRsBySmdtByOption_sec($group,$courseId,$tchId);  //ภาพรวมส่วน
													$qtRsSec = $qtRsSec->row();
													$qtRsAll = $modelQt->qryQtWithRsBySmdtByOption_sec('%',$courseId,$tchId);     //ภาพรวมส่วนทุกกลุ่ม
													$qtRsAll = $qtRsAll->row();
													foreach($qtRs as $kqtRs=>$rqtRs){
														$td .= "<tr style=' '>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$score = explode(",", $rqtRs->rsGroup);
															

																foreach($min as $k=>$rmin){
																	$count = 0;$sum = 0;
																	foreach($score as $kscore=>$rscore){
																		if($rscore >= $rmin && $rscore <= $max[$k]){
																			$count++;
																			$sum += $rscore;
																			unset($score[$kscore]);
																		}
																	}
																	$td .= "<td style='padding:4px 0px; text-align:center;'>".$count."</td>";
																	$td .= "<td style='padding:4px 2px; text-align:center;'>".sprintf("%.2f", (($count>0)?($count/$rqtRs->rsCount)*100:0))."</td>";											
																}
																$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rqtRs->rsAvg)."</td>";
																$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rqtRs->rsSd)."</td>";
															}else{
																$td .= "<td colspan='".(($c*2)+2)."'></td>";
															}
														$td .= "</tr>";
													}
													//ภาพรวม *รวมทุกข้อในส่วน
														$td .= "<tr style=' '>";
														$td .= "<td colspan='".(($c*2)+1)."' style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsAvg))?$qtRsSec->rsAvg:"-")."</td>";
														$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsSd))?$qtRsSec->rsSd:"-")."</td>";															
														$td .= "</tr>";
													//end ภาพรวม
														$td .= "<tr style=' '>";
															$td .= "<td style='background-color: white;' colspan='".(($c*2)+3)."'></td>";
														$td .= "</tr>";
													//ภาพรวมทั้งหมด *รวมทุกข้อในส่วน ของทุกกลุ่ม
														$td .= "<tr style=' '>";
														$td .= "<th colspan='".(($c*2)+1)."' style='font-weight: bold; background-color: #B3E3FD; text-align:right; width:60%;'>รวมทั้งหมด</th>";
														$td .= "<th style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsAvg))?$qtRsAll->rsAvg:"-")."</th>";
														$td .= "<th style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsSd))?$qtRsAll->rsSd:"-")."</th>";
														$td .= "</tr>";
													//end ภาพรวมทั้งหมด
												break;
												
												default : //ตั้งค่าพื้นฐานไว้ที่ Radio
													//$modelQt = $this->sro;
												break;
											}
										//echo $fullRubric;
									?>
									
										<br/>
										<table class="da-table" style="border:1px solid #CACACA;">
											<thead>
											<?php echo $th;?>
											</thead>
											<tbody>
											<?php echo $td;?>
											</tbody>
										</table>
									<?php	
										} }
									
									?>
									</div>
									</div>
							<?php } ?>
														
							</div>
							
					
				</div>
			</div>	
		</div>
	</div>
</div>

                  
