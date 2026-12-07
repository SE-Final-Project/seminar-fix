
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
						<center><b style="font-size:20px">รายงานผลการประเมินข้อมูลดิบ</b><br><br>
						<p style="color:blue">ส่วนของคำถามปลายปิด : ชนิดให้เลือกตอบอย่างใดอย่างหนึ่ง</p>
						</center>
					</span>
				</div>
				
					<div class="da-panel-content with-padding">
					<input type="hidden" id="teacherId" name="teacherId" value="<?php echo $tchId;?>"  />
					<input type="hidden" id="acd" name="acd" value="<?php echo $year;?>"  />
					<input type="hidden" id="sem" name="sem" value="<?php echo $term;?>"  />
					<input type="hidden" id="courseId" name="courseId" value="<?php echo $courseId;?>"  />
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
									<?php 
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$nSSa = 0;
										$d = 0; 
										foreach($smdt->result() as $rsmdt){
											if($rsmdt->smdt_mdt_id!=4){
											$th = "";
											$td = "";
											$modelQt = "";
											$fullRubric = "";
											$thQt="";
											$tdQt="";
											switch($rsmdt->smdt_mdt_id){
												case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
													$modelQt = $this->sro;
													$c=0;			
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$qtRs = $modelQt->qryQtWithForShowData();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่
													$Rs = $modelQt->getDataResult($group,$courseId,$tchId);
													$Rs = $Rs->result();
													
													$thQt.="<tr><th width='8%' text-align:right;><b>หมายเหตุ :</b></th><th><u>ข้อคำถาม</u></th></tr>";
													
													foreach($qtRs as $rqtRs){
														$tdQt .= "<tr style=''>";
														$tdQt .= "<td></td>";
														$tdQt .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(100-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$c++;	
														}
														$tdQt .="</tr>";
													}
													$th = "<tr>
																<th style='text-align:center; width:5%; font-weight: bold;' rowspan='2'>ลำดับที่ประเมิน</th>
																
																<th style='text-align:center; font-weight: bold;'  width='' colspan='".$c."'>คะแนนรายข้อคำถาม ส่วนที่ ".$nSa.".".++$nSSa."</th>
																
															</tr>";
													
													$th .= "<tr>";
													foreach($qtRs as $rqtRs){
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$th .= "<th style='text-align:center; '>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
														}
													}
													$th .= "</tr>";
													$td .= "<tr style=''>";
													$i=1; $no=0;
													foreach($Rs as $qtRs){
														if($i==1){
															$td .= "<td style=' text-align:center;'>".++$no."</td>";
														}
														$td .= "<td style='text-align:center;'>".$qtRs->rs_result."</td>";
														if($i==$c){
															$i=0;
															$td .= "</tr><tr>";
														}
														$i++;
													}
													$td .= "</tr>";
												break;
												case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
													$c=0;			
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$qtRs = $modelQt->qryQtWithForShowData();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่
													$Rs = $modelQt->getDataResult($group,$courseId,$tchId);
													$Rs = $Rs->result();
				
													$this->ss->ss_id = $rsmdt->smdt_ss_id;
													$qss = $this->ss->qrySsWithSrb()->row();
													$ss = explode(",", $qss->ssName);
													
													$thQt.="<tr><th width='8%' text-align:right;><b>หมายเหตุ :</b></th><th><u>ข้อคำถาม</u></th></tr>";
													
													foreach($qtRs as $rqtRs){
														$tdQt .= "<tr style=''>";
														$tdQt .= "<td></td>";
														$tdQt .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(100-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$c++;	
														}
														$tdQt .="</tr>";
													}
													$th = "<tr>
																<th style='text-align:center; width:5%; font-weight: bold;' rowspan='2'>ลำดับที่ประเมิน</th>
																
																<th style='text-align:center; font-weight: bold;'  width='' colspan='".$c."'>คะแนนรายข้อคำถาม ส่วนที่ ".$nSa.".".++$nSSa."</th>
																
															</tr>";
													
													$th .= "<tr>";
													foreach($qtRs as $rqtRs){
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$th .= "<th style='text-align:center; '>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
														}
													}
													$th .= "</tr>";
													
													$th .= "</tr>";
														$nrow = 0;
														$nasr = 0;
														foreach($Rs as $rrsData){
															if($nrow == 0){
																$td .= "<tr style=''><td style='text-align:center;'>".++$nasr."</td>";
															}
															$result = explode(",", $rrsData->result);
															$result = array_intersect ($ss, $result);
															$result = implode(" ", $result);
															
															$td .= "<td style='text-align:center;'>".$result."</td>";
															$nrow++;
															if($nrow == $c){
																$td .= "</tr>";
																$nrow = 0;
															}
														}
													
												break;
												case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
													$modelQt = $this->srn;
													$c=0;			
													$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
													$modelQt->dfp_id = $defineId;
													$qtRs = $modelQt->qryQtWithForShowData();
													$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่
													$Rs = $modelQt->getDataResult($group,$courseId,$tchId);
													$Rs = $Rs->result();
													
													$thQt.="<tr><th width='8%' text-align:right;><b>หมายเหตุ :</b></th><th><u>ข้อคำถาม</u></th></tr>";
													
													foreach($qtRs as $rqtRs){
														$tdQt .= "<tr style=''>";
														$tdQt .= "<td></td>";
														$tdQt .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(100-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$c++;	
														}
														$tdQt .="</tr>";
													}
													$th = "<tr>
																<th style='text-align:center; width:5%; font-weight: bold;' rowspan='2'>ลำดับที่ประเมิน</th>
																
																<th style='text-align:center; font-weight: bold;'  width='' colspan='".$c."'>คะแนนรายข้อคำถาม ส่วนที่ ".$nSa.".".++$nSSa."</th>
																
															</tr>";
													
													$th .= "<tr>";
													foreach($qtRs as $rqtRs){
														if(!is_null($rqtRs->sqtmdt_ss_id)){
															$th .= "<th style='text-align:center; '>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
														}
													}
													$th .= "</tr>";
													$td .= "<tr style=''>";
													$i=1; $no=0;
													foreach($Rs as $qtRs){
														if($i==1){
															$td .= "<td style=' text-align:center;'>".++$no."</td>";
														}
														$td .= "<td style='text-align:center;'>".$qtRs->rs_result."</td>";
														if($i==$c){
															$i=0;
															$td .= "</tr><tr>";
														}
														$i++;
													}
													$td .= "</tr>";
												break;
												
												default : //ตั้งค่าพื้นฐานไว้ที่ Radio
													//$modelQt = $this->sro;
												break;
											}
										//echo $fullRubric;
									?>
									</br>
									<div class="da-form">
										<table class="da-table" style="border:1px solid #CACACA">
											<thead>
												<?php echo $th; ?>
											</thead>
											<tbody>
												<?php echo $td; ?>
											</tbody>
										</table>
										</br>
										<table width='100%'>
											<thead>
												<?php echo $thQt; ?>
											</thead>
											<tbody>
												<?php echo $tdQt; ?>
											</tbody>
										</table>
										
									<?php	
										} }
									?>
									</div>
									</div>
								<?php  }?>
														
							</div>
							
					
				</div>
			</div>	
		</div>
	</div>
</div>
</div>