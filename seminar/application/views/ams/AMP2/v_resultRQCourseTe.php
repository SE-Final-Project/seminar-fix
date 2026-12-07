<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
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
<style>
.section{
	width: 600px;
	height: auto;	
	margin-left: auto;
	margin-right: auto;
	margin-bottom: auto;
}
</style>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<center><b style="font-size:20px">รายงานทั่วไปของการประเมิน โดยจำแนกตามลักษณะคำถาม/ส่วน/หัวข้อการประเมิน </b>
						</center>
					</span>
				</div>
				<div id="da-ex-tabs">
                    <ul>
						<li><a href="#tabs-1" id="select">คำถามปลายปิด</a></li>
						<li><a href="#tabs-2">คำถามปลายเปิด</a></li>
                    </ul>
					<div id="tabs-1">				
						<div class="da-panel-header">
							<span class="da-panel-title">
								<b style="color:blue">ส่วนของคำถามปลายปิด : ชนิดให้เลือกตอบอย่างใดอย่างหนึ่ง</b>
							</span>
						</div>				
						<div class="da-panel-content with-padding ">
							<input type="hidden" id="defineId" name="defineId" value="<?php echo $defineId;?>"  />
							<input type="hidden" id="teacherId" name="teacherId" value="<?php echo $tchId;?>"  />
							<input type="hidden" id="flag" name="flag" value="<?php echo $flag;?>"  />
							<input type="hidden" id="acd" name="acd" value="<?php echo $year;?>"  />
							<input type="hidden" id="sem" name="sem" value="<?php echo $term;?>"  />
							<input type="hidden" id="courseId" name="courseId" value="<?php echo $courseId;?>"  />
							<table class="da-table da-detail-view" style="border:1px solid #CACACA">
								<tbody>
									<input type="hidden" id="classId" value="<?php if(isset($group)){ echo $group; }?>" />
									<tr>
										<th><b>ชื่อแบบประเมิน</b></th>
										<td colspan="3">:&nbsp;<?php if(isset($rowCrs->af_topic)){ echo $rowCrs->af_topic." ".$rowCrs->af_name; }?></td>
									</tr>
									<tr>
										<th><b>ปีการศึกษา</b></th>
										<td colspan="3">:&nbsp;<?php if(isset($rowCrs->coTmId)){ echo "ภาคการศึกษาที่ ".$rowCrs->coTmId."/".$rowCrs->coAcY; }?></td>
									</tr>
									<tr>
										<th><b>หลักสูตร</b></th>
										<td colspan="3">:&nbsp;<?php if(isset($rowCrs->curName)){ echo $rowCrs->curName; }?></td>
									</tr>
									<tr>
										<th><b>รหัสรายวิชา</b></th>
										<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsCode)){ echo $rowCrs->crsCode." (".$rowCrs->crsCodeE.")"; }?></td>
									</tr>
									<tr>
										<th><b>ชื่อรายวิชา</b></th>
										<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsName)){ echo $rowCrs->crsName." (".$rowCrs->crsNameE.")"; }?></td>
									</tr>
									<tr>
										<th><b>ช่วงเวลาประเมิน</b></th>
										<td colspan="3" id="times1">:&nbsp;
											<?php if(isset($rowCrs->dfp_date_start)){ 
												echo transDate($rowCrs->dfp_date_start)." - ".transDate($rowCrs->dfp_date_end); 
											} ?>
										</td>
									</tr>
									<tr>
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
									<tr>
										<th><b>นักศึกษาที่ลงทะเบียน</b></th>
										<td colspan="3">:&nbsp;<?php echo $sum1;?>&nbsp;<b>คน</b></td>
									</tr>
									<tr>
										<th><b>นักศึกษาที่เข้าประเมิน</b></th>
										<td width="10%">:&nbsp;<?php echo $sum2;?>&nbsp;<b>คน</b>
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
									<tr>
										<th><b>ร้อยละเฉลี่ยการเข้ามาประเมิน</b></th>
										<td colspan="3">:&nbsp;<b><?php if($sum1==0){
											echo number_format(0, 2, '.', '');
										}else{
											echo number_format(($sum2*100)/$sum1, 2, '.', '');
										}?></b>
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
									$smdtSeq = 0;
									foreach($smdt->result() as $rsmdt){
										if($rsmdt->smdt_mdt_id!=4){
										$modelQt = "";
										$th = $td = "";
										$ssTh = $ssTd = "";
										$rbTd = "";
										switch($rsmdt->smdt_mdt_id){
											case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
												$modelQt = $this->sro;
												$th = "<tr><th style='text-align:center;width:61%;'>คำถาม</th>";
												$th .= "<th style='text-align:center;width:5%;'>%</th><th style='text-align:center;width:7%;'>ค่าเฉลี่ย</th>
														<th style='text-align:center;width:7%;'>ค่า S.D.</th><th style='text-align:center;width:8%;'>แปลผล</th></tr>";
															
												$this->rb->rb_id = $rsmdt->smdt_rb_id;
												$qrb = $this->rb->qryRbWithRbd()->row();
												//print_r($qrb);
												$rb = explode(",", $qrb->rbdName);
												$rbmin = explode(",", $qrb->rbdMin);
												$rbmax = explode(",", $qrb->rbdMax);
												
												foreach($rb as $krb=>$rrb){
													$rbTd .= "<tr style='background-color:white;'><td style='text-align:center;'>".$rrb."</td>";
													$rbTd .= "<td style='text-align:center;'>".$rbmin[$krb]." ~ ".$rbmax[$krb]."</td></tr>";
												}
												
												$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
												//$qt = $modelQt->qryQtBySmdt();
												$modelQt->dfp_id = $defineId;
												$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);
												$qtRs = sortQuestion($qtRs->result());//เรียงคำถามใหม่
												$qtRsSec = $modelQt->qryQtWithRsBySmdtByOption_sec($group,$courseId,$tchId);  //ภาพรวมส่วน
												$qtRsSec = $qtRsSec->row();
												$qtRsAll = $modelQt->qryQtWithRsBySmdtByOption_sec('%',$courseId,$tchId);     //ภาพรวมส่วนทุกกลุ่ม
												$qtRsAll = $qtRsAll->row();
												
												foreach($qtRs as $rqtRs){
													$td .= "<tr style=' '>";
														$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsPer))?$rqtRs->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsAvg))?$rqtRs->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsSd))?$rqtRs->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center;'><i><b>".((isset($rqtRs->rbd_name))?"<u>".$rqtRs->rbd_name."</u>":"-")."</b></i></td>";
														}else{
															$td .= "<td colspan='4'></td>";
														}
													$td .= "</tr>";
												}
													//ภาพรวม *รวมทุกข้อในส่วน
														$td .= "<tr style=' '>";
														$td .= "<td style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
														
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:5%; font-weight: bold;'>".((isset($qtRsSec->rsPer))?$qtRsSec->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsAvg))?$qtRsSec->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsSd))?$qtRsSec->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:8%; font-weight: bold;'><i><b>".((isset($qtRsSec->rbd_name))?"<u>".$qtRsSec->rbd_name."</u>":"-")."</b></i></td>";
								
														$td .= "</tr>";
													//end ภาพรวม
														$td .= "<tr style=' '>";
															$td .= "<td style='background-color: white;' colspan='5'></td>";
														$td .= "</tr>";
													//ภาพรวมทั้งหมด *รวมทุกข้อในส่วน ของทุกกลุ่ม
														$td .= "<tr style=' '>";
														$td .= "<th style='font-weight: bold; background-color: #B3E3FD; text-align:right; width:60%;'>รวมทั้งหมด</th>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:5%; font-weight: bold;'>".((isset($qtRsAll->rsPer))?$qtRsAll->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsAvg))?$qtRsAll->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsSd))?$qtRsAll->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:8%; font-weight: bold;'><i><b>".((isset($qtRsAll->rbd_name))?"<u>".$qtRsAll->rbd_name."</u>":"-")."</b></i></td>";
								
														$td .= "</tr>";
													//end ภาพรวมทั้งหมด
											break;
											case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
													$countQT=0;
													$th = "<tr><th style='text-align:center;width:60%;'>คำถาม</th>";
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssName);
													
													/*$this->rb->rb_id = $rsmdt->smdt_rb_id;
													$qrb = $this->rb->qryRbWithRbd()->row();

													
													foreach($rb as $krb=>$rrb){
														$rbTd .= "<tr style='background-color:white;'><td style='text-align:center;'>".$rrb."</td>";
														$rbTd .= "<td style='text-align:center;'>".$rbmin[$krb]." ~ ".$rbmax[$krb]."</td></tr>";
													}*/ //เกณฑ์สำหรับcheckbox
												
													foreach($ss as $rss){
														$th .= "<th style='text-align:center;'>".$rss."</th>";
													}
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);													
													$qtRs = sortQuestion($qtRs->result());//เรียงคำถามใหม่*/
													$qtRsSec = $modelQt->qryQtWithRsBySmdtByOption_sec($group,$courseId,$tchId);  //ภาพรวมส่วน
													$qtRsSec = $qtRsSec->row();
													
													foreach($qtRs as $rqtRs){
														$td .= "<tr style=' '>";
															$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$countQT++; //นับข้อที่มีคำตอบ
																$qtSs = explode(",", $rqtRs->rsGroup);
																$cntSs = array_count_values ($qtSs);
																foreach($ss as $rss){
																	if(isset($cntSs[$rss])){
																		$per=0;
																		$per=($cntSs[$rss]/$sum2)*100;
																		if($per!=100){
																			$per=sprintf("%.2f", ($cntSs[$rss]/$sum2)*100);
																		}
																		
																		
																		$td .= "<td style='text-align:center;'>".$per." %</td>";
																	}else{
																		$td .= "<td style='text-align:center;'>0 %</td>";
																		
																	}
																}
															}else{
																$td .= "<td colspan='".$qss->ss_num_srb."'></td>";
																
															}
														$td .= "</tr>";
													}
													
													//ภาพรวม *รวมทุกข้อในส่วน
														$td .= "<tr style=' '>";
														$td .= "<td style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
															if(isset($qtRsSec->rsGroup)){
																$qtSs = explode(",", $qtRsSec->rsGroup);
															}
															$cntSs = array_count_values ($qtSs);
															foreach($ss as $rss){
																	if(isset($cntSs[$rss])){
																		$per=0;
																		$per=(($cntSs[$rss]/$sum2)*100)/$countQT;
																		if($per!=100){
																			$per=sprintf("%.2f", (($cntSs[$rss]/$sum2)*100)/$countQT);
																		}
																		$td .= "<td style='text-align:center; background-color: #B3E3FD; font-weight: bold;'>".$per." %</td>";
																	}else{
																		$td .= "<td style='text-align:center; background-color: #B3E3FD; font-weight: bold;'>0 %</td>";
																	}
																}
								
														$td .= "</tr>";
													//end ภาพรวม
													
											break;
											case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
												$modelQt = $this->srn;
												$th = "<tr><th style='text-align:center;width:60%;'>คำถาม</th>";
												$th .= "<th style='text-align:center;width:5%;'>%</th><th style='text-align:center;width:7%;'>ค่าเฉลี่ย</th>
														<th style='text-align:center;width:7%;'>ค่า S.D.</th><th style='text-align:center;width:8%;'>แปลผล</th></tr>";
												
												$this->rb->rb_id = $rsmdt->smdt_rb_id;
												$qrb = $this->rb->qryRbWithRbd()->row();
												//print_r($qrb);
												$rb = explode(",", $qrb->rbdName);
												$rbmin = explode(",", $qrb->rbdMin);
												$rbmax = explode(",", $qrb->rbdMax);
												
												foreach($rb as $krb=>$rrb){
													$rbTd .= "<tr style='background-color:white;'><td style='text-align:center;'>".$rrb."</td>";
													$rbTd .= "<td style='text-align:center;'>".$rbmin[$krb]." ~ ".$rbmax[$krb]."</td></tr>";
												}
												
												$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
												$modelQt->dfp_id = $defineId;
												$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);
												$qtRs = sortQuestion($qtRs->result());//เรียงคำถามใหม่*/
												$qtRsSec = $modelQt->qryQtWithRsBySmdtByOption_sec($group,$courseId,$tchId);  //ภาพรวมส่วน
												$qtRsSec = $qtRsSec->row();
												$qtRsAll = $modelQt->qryQtWithRsBySmdtByOption_sec('%',$courseId,$tchId);     //ภาพรวมส่วนทุกกลุ่ม
												$qtRsAll = $qtRsAll->row();
												foreach($qtRs as $rqtRs){
													$td .= "<tr style=' '>";
														$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsPer))?$rqtRs->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsAvg))?$rqtRs->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center;'>".((isset($rqtRs->rsSd))?$rqtRs->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center;'><i><b>".((isset($rqtRs->rbd_name))?"<u>".$rqtRs->rbd_name."</u>":"-")."</b></i></td>";
														}else{
															$td .= "<td colspan='4'></td>";
														}
													$td .= "</tr>";
												}
												//ภาพรวม *รวมทุกข้อในส่วน
														$td .= "<tr style=' '>";
														$td .= "<td style='font-weight: bold; background-color: #B3E3FD; text-align:right;'>ภาพรวม</td>";
														
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:5%; font-weight: bold;'>".((isset($qtRsSec->rsPer))?$qtRsSec->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsAvg))?$qtRsSec->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsSec->rsSd))?$qtRsSec->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:8%; font-weight: bold;'><i><b>".((isset($qtRsSec->rbd_name))?"<u>".$qtRsSec->rbd_name."</u>":"-")."</b></i></td>";
								
														$td .= "</tr>";
													//end ภาพรวม
														$td .= "<tr style=' '>";
															$td .= "<td style='background-color: white;' colspan='5'></td>";
														$td .= "</tr>";
													//ภาพรวมทั้งหมด *รวมทุกข้อในส่วน ของทุกกลุ่ม
														$td .= "<tr style=' '>";
														$td .= "<th style='font-weight: bold; background-color: #B3E3FD; text-align:right; width:60%;'>รวมทั้งหมด</th>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:5%; font-weight: bold;'>".((isset($qtRsAll->rsPer))?$qtRsAll->rsPer:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsAvg))?$qtRsAll->rsAvg:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:7%; font-weight: bold;'>".((isset($qtRsAll->rsSd))?$qtRsAll->rsSd:"-")."</td>";
															$td .= "<td style='text-align:center; background-color: #B3E3FD; width:8%; font-weight: bold;'><i><b>".((isset($qtRsAll->rbd_name))?"<u>".$qtRsAll->rbd_name."</u>":"-")."</b></i></td>";
								
														$td .= "</tr>";
													//end ภาพรวมทั้งหมด
											break;
											default : //ตั้งค่าพื้นฐานไว้ที่ Radio
												$modelQt = $this->sro;
											break;
										}
									?>
									
									<?php 	if(!is_null($rsmdt->smdt_rb_id)){ ?>
									
										
										<form class="da-form">
										
											<fieldset class="da-form-inline" style="border-color:#3399cc; margin-top: 0.5cm;">
												<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b><i>เกณฑ์ประเมิน</i></b></legend>
												<br/>
												<div class="section">
												<table class="da-table" width="100px" style="border:1px solid #CACACA;">
													<thead>
														<tr>
															<th bgcolor="#B3E3FD" style="text-align:center; font-weight: bold;">ระดับความคิดเห็น</th>
															<th bgcolor="#B3E3FD" style="text-align:center; font-weight: bold;">ช่วงคะแนน</th>
														</tr>
													</thead>
													<tbody>
													<?php echo $rbTd;?>
													</tbody>
												</table>
												</div>
												
											</fieldset>
										
										</form>
										
									<?php 	} ?>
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
										} 
									}
									?>
									</div>
									</div>
							<?php	
								}
							?>
							
							
							</div>
						</div>
					</div>
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					<div id="tabs-2">
                       <div class="da-panel-header">
							<span class="da-panel-title">
								<b style="color:blue">ส่วนของคำถามปลายเปิด : ชนิดให้เลือกตอบได้อย่างอิสระ</b>
							</span>
						</div>	


						
				<div class="da-panel-content with-padding">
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
								<td colspan="3">:&nbsp;<b><?php if($sum1==0){
									echo number_format(0, 2, '.', '');
								}else{
									echo number_format(($sum2*100)/$sum1, 2, '.', '');
								}?></b></td>
							</tr>
						</tbody>
					</table>
					<div class="grid_4">
						<div class="clear"></div>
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
										
									<?php 
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										$th = $td = ""; $checkTypeOpen = 0;
										foreach($smdt->result() as $rsmdt){
											if($rsmdt->smdt_mdt_id==4){
												$checkTypeOpen = 1;
												$modelQt = $this->stxt;
												
												$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
												$qt = $modelQt->qryQtBySmdt();
												$qt = sortQuestion($qt->result());//เรียงคำถามใหม่
												
													$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th><th style='text-align:center;width:50%;'>คำตอบ</th>";
													
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$modelQt->crsId = $courseId;
													$modelQt->coId = $group;
													$qtRs = $modelQt->qryQtWithRsBySmdtByOption($group,$courseId,$tchId);
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
													$td="";
													foreach($qtRs as $rqtRs){
														$td .= "<tr style=' '>";
														$td .= "<td style='width:5%'>ตอบ</td>";
														$td .= "<td style='padding:0;'><div style='height:15em;overflow-y:scroll;white-space:wrap;position:relative;padding:0.5em;'>";
														$ans = explode(",", $rqtRs->rsGroup);
														foreach($ans as $rans){
															$result = wordwrap($rans, 120, "\n&nbsp;",true);
															$td .= "<div style='float:right;width:100%;border-bottom:1px dashed lightgray;'>&nbsp;•&nbsp;".$result."</div>";
														}
														$td .= "</div></td></tr>";
													}
						
									?>
									<div class="da-panel-content">
										<table class="da-table" style="border-top:1px solid #CACACA; ">
											<thead>
				
												<?php foreach($qt as $rqt){ ?>
												<tr style=" ">
												<?php if(!is_null($rqt->sqtmdt_ss_id)){ ?>
													<td colspan="2" style="text-align:left; font-weight: bold;">
													
														<?php echo $rqt->seq." ".$rqt->qt_detail;?>
													</td>
													
												<?php }else{?>
													<td colspan="2" style="text-align:left; font-weight: bold;">
														
														<?php echo $rqt->seq." ".$rqt->qt_detail;?>
													</td>
												<?php } ?> 
												<?php 
												?>
												</tr>
											<?php } ?>
											</thead>
											<tbody>
												<?php echo $td;?>
											</tbody>
											
										</table>
										
									</div>
									<?php	
										   }
										}
										if($checkTypeOpen == 0){
										echo "<span style='color:red'>&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฎคำถาม! ประเภทคำถามปลายเปิด  **</b></span>";
									}
									?>
								</div>
							
							
							<?php	
										}
									?>
									</div>
									</div>
							</div>
						</div>
					
					
					
				</div>
			</div>
		</div>
	</div>               
</div>
