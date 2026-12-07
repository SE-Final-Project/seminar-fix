<?php $rowAf = $detail->row(); ?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<center><b style="font-size:18px">รายงานค่าเฉลี่ย ส่วนเบี่ยงเบนมาตรฐาน ความพึงพอใจของนักศึกษาต่อคุณภาพการสอนของอาจารย์ในภาพรวมของวิทยาลัย</b>
						
						</center>
					</span>
				</div>
					<div class="da-panel-content with-padding">
					<table class="da-table da-detail-view" style="border:1px solid #CACACA">
						<tbody>
							<tr>
								<th><b>แบบประเมิน</b></th>
								<td colspan="3"><i>&nbsp;<?php if(isset($rowAf->af_topic)){ echo $rowAf->af_topic." ".$rowAf->af_name; }?></i></td>
							</tr>
							<tr>
								<th style="width:15%;"><b>ปีการศึกษา</b></th>
								<td style="width:35%;"><i>&nbsp;<?php if(isset($rowAf->dfp_year)){ echo $rowAf->dfp_year; }?></i></td>
								<th style="width:15%;"><b>ภาคการศึกษา</b></th>
								<td style="width:35%;"><i>&nbsp;<?php if(isset($rowAf->dfp_tm_id)){ echo $rowAf->dfp_tm_id; }?></i></td>
							</tr>							
							<tr class="">
								<th><b>ช่วงเวลาประเมิน</b></th>
								<td colspan="3"><i>&nbsp;
									<?php if(isset($all)){
										echo $all;
									}else{
										if(isset($rowAf->dfp_date_start)){ 
											echo transDate($rowAf->dfp_date_start)." - ".transDate($rowAf->dfp_date_end); 
										} 
									}?>
								</i></td>
							</tr>

						</tbody>
					</table>
					<br>
					
					<div class="da-form">
			<?php 	foreach($cur as $rcur){ ?>
						<fieldset class="da-form-inline" style="border-color:#3399cc;">
							<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>หลักสูตร<?php echo $rcur->curName;?></b></legend>
							<br/>
							<div class="da-panel-content" style="border:1px solid #CACACA">
								<table class="da-table" id="da-ex-datatable-numberpaging">
									<thead>
										<tr>
											<th rowspan="2" width="3%" style="text-align:center;font-weight:bold;">
												ลำดับ
											</th>
											<th rowspan="2" width="9%" style="text-align:center;font-weight:bold;">
												รหัส
											</th>
											<th rowspan="2" width="25%" style="text-align:center;font-weight:bold;">
												รายวิชาที่เปิดสอน
											</th>
							<?php 	$nsmdt = 0;$rbId = "";
									$th = "";
									$avgSD = array();
									$sumAvgSD = array();
									$smdtGroup = array();
									foreach($smdt as $rsmdt){
										$th .= "<th style='text-align:center;font-weight:bold;'>เฉลี่ย</th><th style='text-align:center;font-weight:bold;'>S.D.</th>";
										$avgSD[] = $this->m_rclg->qryCrsAvgSdBySmdt($year, $dfpId, $rsmdt->smdt_id, $rsmdt->smdt_rb_id, $rcur->curId)->result();
										$sumAvgSD[] = $this->m_rclg->qrySumAvgSumSdBySmdt($year, $dfpId, '6', $rsmdt->smdt_id, $rsmdt->smdt_rb_id, $rcur->curId)->row();//ค้นหาแถวภาพรวม
										$smdtGroup[] = $rsmdt->smdtGroup;
										$rbId = $rsmdt->smdt_rb_id;
							?>
										<th colspan="2" style="text-align:center;font-weight:bold;">ส่วนที่ <?php echo ++$nsmdt;?></th>
							<?php	} ?>
										<th colspan="2" style="text-align:center;font-weight:bold;">ภาพรวม</th>
										<th rowspan="2" style="text-align:center;font-weight:bold;">แปลผล</th>
								<?php 	
										$smdtGroup = implode(",", $smdtGroup);
										$avgSD[] = $this->m_rclg->qryCrsAvgSdBySmdt($year, $dfpId, $smdtGroup, $rbId, $rcur->curId)->result();//ค้นหาคอลัมน์ประเมินภาพรวม
										$sumAvgSD[] = $this->m_rclg->qrySumAvgSumSdBySmdt($year, $dfpId, '6', $smdtGroup, $rbId, $rcur->curId)->row();//ค้นหาแถวภาพรวม
								?>
										</tr>
										<tr>
											<?php echo $th;?>
											<th style="text-align:center;font-weight:bold;">เฉลี่ย</th><th style="text-align:center;font-weight:bold;">S.D.</th>
										</tr>
									</thead>
									<tbody>
							<?php 	$ncrs = 0;
									foreach($crs as $kcrs=>$rcrs){ 
										$subkcrs = $ncrs;
							?>
										<tr>
											<td style="text-align:center;"><?php echo ++$ncrs;?></td>
											<td style="text-align:center;"><?php echo $rcrs->crsCode;?></td>
											<td style="text-align:left;"><?php echo $rcrs->crsName;?></td>
								<?php 	foreach($avgSD as $ravgSD){ ?>
											<td style="text-align:center;"><?php echo sprintf("%.2f", $ravgSD[$subkcrs]->avg);?></td>
											<td style="text-align:center;"><?php echo sprintf("%.2f", $ravgSD[$subkcrs]->sd);?></td>
								<?php	} ?>
											<td style="text-align:center;"><?php echo $ravgSD[$subkcrs]->rbd_name;?></td>
										</tr>
							<?php 		
										unset($crs[$kcrs]);
										if($ncrs == $rcur->nCo){
											break;
										}
									}
							?>
									<tr>
										<td style="text-align:center;"><?php echo ++$ncrs;?></td>
										<td style="text-align:center;"><i><b>*</b></i></td>
										<td style="text-align:center;"><i><b><u>ภาพรวมรายวิชาทั้งวิทยาลัย</u></b></i></td>
						<?php	for($csmdt=0; $csmdt<=$nsmdt; $csmdt++){ ?>
										<td style="text-align:center;"><i><b><u><?php echo sprintf("%.2f", ((isset($sumAvgSD[$csmdt]->avg))?$sumAvgSD[$csmdt]->avg:0));?></u></b></i></td>
										<td style="text-align:center;"><i><b><u><?php echo sprintf("%.2f", ((isset($sumAvgSD[$csmdt]->sd))?$sumAvgSD[$csmdt]->sd:0));?></u></b></i></td>
						<?php 	} ?>
										<td style="text-align:center;"><i><b><u><?php echo ((isset($sumAvgSD[$nsmdt]->rbd_name))?$sumAvgSD[$nsmdt]->rbd_name:"-");?></u></b></i></td>
									</tr>
									</tbody>
								</table>
							</div>
						</fieldset>
						<br>
			<?php 	} ?>
					</div>
				</div>
			</div>	
		</div>
	</div>
</div>

                  
