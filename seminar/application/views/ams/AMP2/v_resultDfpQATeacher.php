<?php $rowAf = $detail->row(); ?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4_center">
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
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table class="da-table" id="da-ex-datatable-numberpaging">
								<thead>
									<tr>
										<th width="3%" style="text-align:center;"><b>ลำดับ</b></th>
										<th width="30%" style="text-align:center;"><b>อาจารย์ผู้สอน</b></th>
										<th style="text-align:center;width:15%;"><b><font style="font-size:80%;">รวม(ค่าเฉลี่ย, S.D.)</font></b></th>
										<th style="text-align:center;"><b>วิชา(ค่าเฉลี่ย, S.D.)</b></th>
									</tr>
								</thead>
								<tbody>
						<?php 	
								foreach($smdt as $rsmdt){
									$avgSD = $this->m_rclg->qryTTAvgTTSdBySmdt($rsmdt->smdtGroup)->result();
									break;
								}
								$nprs=0;
								foreach($prs as $kprs=>$rprs){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$nprs;?></td>
										<td><?php echo "อาจารย์".$rprs->fName." ".$rprs->lName;?></td>
										<td style="text-align:center;"><?php echo "(".sprintf("%.2f", $avgSD[$kprs]->avgTT).", ".sprintf("%.2f", $avgSD[$kprs]->sdTT).")";?></td>
										<td><?php echo (!is_null($avgSD[$kprs]->crsAvgSDgroup))?$avgSD[$kprs]->crsAvgSDgroup:"-";?></td>
									</tr>
						<?php 	} ?>
								</tbody>
							</table>
						</div>
					</div>
					<br>
				</div>
			</div>	
		</div>
	</div>
</div>

                  
