
<style>

.section{
	width: 600px;
	height: auto;	
	margin-left: auto;
	margin-right: auto;
	margin-bottom: auto;
}

</style>

<?php
// ดึงข้อมูลจาก query ให้กับตัวแปร $row
$rowCrs = $detail->row();

?>
<div id='da-content-wrap' class='clearfix'>
	<div id='da-content-area'>
		<div class='grid_4'>
			<div class='da-panel'>
				<div class='da-panel-header'>
					<span class='da-panel-title'>
						<center><b style='font-size:18px'>ผลการประเมินประสิทธิภาพการสอนของอาจารย์ภาพรวมในรายวิชาจำแนกตามอาจารย์ผู้สอน</b>
						
						</center>
					</span>
				</div>
					<div class='da-panel-content with-padding'>
					
					<input type='hidden' id='defineId' name='defineId' value='<?php echo $defineId;?>'  />
					<input type='hidden' id='acd' name='acd' value='<?php echo $year;?>'  />
					<input type='hidden' id='sem' name='sem' value='<?php echo $term;?>'  />
					<input type='hidden' id='courseId' name='courseId' value='<?php echo $courseId;?>'  />
					<table class='da-table da-detail-view' style='border:1px solid #CACACA'>
						<tbody>
							<input type='hidden' id='classId' value='<?php if(isset($group)){ echo $group; }?>' />
							<tr class=''>
								<th><b>ชื่อแบบประเมิน</b></th>
								<td>:&nbsp;<?php if(isset($rowCrs->af_topic)){ echo $rowCrs->af_topic.' '.$rowCrs->af_name; }?></td>
							</tr>
							<tr class=''>
								<th><b>ปีการศึกษา</b></th>
								<td>:&nbsp;<?php if(isset($rowCrs->coTmId)){ echo 'ภาคการศึกษาที่ '.$rowCrs->coTmId.'/'.$rowCrs->coAcY; }?></td>
							</tr>
							<tr class=''>
								<th><b>หลักสูตร</b></th>
								<td>:&nbsp;<?php if(isset($rowCrs->curName)){ echo $rowCrs->curName; }?></td>
							</tr>
							<tr class=''>
								<th><b>รหัสรายวิชา</b></th>
								<td>:&nbsp;<?php if(isset($rowCrs->crsCode)){ echo $rowCrs->crsCode.' ('.$rowCrs->crsCodeE.')'; }?></td>
							</tr>
							<tr class=''>
								<th><b>ชื่อรายวิชา</b></th>
								<td>:&nbsp;<?php if(isset($rowCrs->crsName)){ echo $rowCrs->crsName.' ('.$rowCrs->crsNameE.')'; }?></td>
							</tr>
							<tr class=''>
								<th><b>ช่วงเวลาประเมิน</b></th>
								<td id='times1'>:&nbsp;
									<?php if(isset($rowCrs->dfp_date_start)){ 
										echo transDate($rowCrs->dfp_date_start).' - '.transDate($rowCrs->dfp_date_end); 
									} ?>
								</td>
							</tr>		
						</tbody>
					</table>
					<?php
								$this->smdt->smdt_af_id = $afId;
								$smdt = $this->smdt->qrySmdtRadioByAf();
								
								//ค้นหาส่วนย่อยแต่ทั้งหมด
								$th = ''; //หัวตารางบรรทัดที่ 1
								$th2 = ''; //หัวตารางบรรทัดที่ 2
								$th3 = ''; //หัวตารางบรรทัดที่ 3
								$td = '';
								$smdtSeq = 0;
								$th .= "<tr>
											<th rowspan='3' width='15%' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												อาจารย์ผู้สอน
											</th>";
								$th2 = '<tr>';
								$th3 = '<tr>';
								
								foreach($smdt->result() as $rsmdt){
									
									$modelQt = $this->sro;
								
									$ssTh = $ssTd = '';
									$pointTd = '';
									
									$th .= "<th colspan='5' style='padding:5px px; text-align:center; font-weight: bold;'>
												ส่วนที่ ".++$smdtSeq."
											</th>
											";
									$th2 .= "<th bgcolor='' width='' colspan='2' style='padding:8px 0px; text-align:center; font-weight: bold;'>
												ระดับดีขึ้นไป
											</th>
											<th bgcolor='' colspan='2' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												ค่าสถิติ
											</th>
											<th rowspan='3' width='5%' style='text-align:center; font-weight: bold;'>
												แปลผล
											</th>
											";
									$th3 .= "<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												จำนวน
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												%
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												ค่าเฉลี่ย
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												S.D.
											</th>";
														
									}
								if($smdtSeq>1){
									$th .= "<th colspan='5' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												รวม
											</th>
											";
									$th2 .= "<th bgcolor='' width='' colspan='2' style='padding:8px 0px; text-align:center; font-weight: bold;'>
												ระดับดีขึ้นไป
											</th>
											<th bgcolor='' colspan='2' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												ค่าสถิติ
											</th>
											<th rowspan='3' width='5%' style='text-align:center; font-weight: bold;'>
												แปลผล
											</th>
											";
									$th3 .= "<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												จำนวน
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												%
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												ค่าเฉลี่ย
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												S.D.
											</th>";
								}
								$th .="</tr>";
								$th2 .="</tr>";
								$th3 .="</tr>";
								$th = $th . $th2 .$th3; //ประกอบหัวตาราง
						
								$td = "<tr>";
								$row = $sec->row();
								$rowTch = $sumTch->row();
								for ($i = 1; $i <= $sec->num_rows(); $i++) { //วนซ้ำจนกว่าจะครบทุก record 
									if($row->rsGroup!=NULL){
										$rs = explode(",", $row->rsGroup);
										$cntRs = count($rs);
										$count = ((isset($cntRs))?$cntRs:0);
									}
									else{
										$count = 0;
									}
									if($i==1){
										$td .= "<td style='padding:4px 10px; text-align:left;'> อ.".$row->fName." ".$row->lName."</td>";
									}//ถ้ารอบแรกแสดงชื่ออาจารย์ก่อน คอลัมน์แรก
									$td .= "<td style='padding:4px 0px; text-align:center;'>".$count."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center;'>".(($row->rsCount>0)?sprintf("%.2f", ($count/$row->rsCount)*100):sprintf("%.2f",0))."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$row->rsAvg)."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$row->rsSd)."</td>";
									$td .= "<td style='text-align:center;'>".(($row->rsAvg>$point)? "<img src='".base_url()."images/icons/color/accept.png' alt=''/>":"<img src='".base_url()."images/icons/color/cross.png' alt='' />")."</td>";
									$row = $sec->next_row(); // แสดงrecord ต่อไป
									if($i%$smdtSeq==0){
										if($smdtSeq>1){
											//ผลรวมอาจารย์
											if($rowTch->rsGroup!=NULL){
											$rs = explode(",", $rowTch->rsGroup);
											$cntRsTch = count($rs);
											$countTch = ((isset($cntRsTch))?$cntRsTch:0);
											}
											else{
												$countTch = 0;
											}
											$td .= "<td style='padding:4px 0px; text-align:center;'>".$countTch."</td>";
											$td .= "<td style='padding:4px 0px; text-align:center;'>".(($rowTch->rsCount>0)?sprintf("%.2f", ($countTch/$rowTch->rsCount)*100):sprintf("%.2f",0))."</td>";
											$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rowTch->rsAvg)."</td>";
											$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rowTch->rsSd)."</td>";
											$td .= "<td style='text-align:center;'>".(($rowTch->rsAvg>$point)? "<img src='".base_url()."images/icons/color/accept.png' alt=''/>":"<img src='".base_url()."images/icons/color/cross.png' alt='' />")."</td>";
											$rowTch = $sumTch->next_row(); // แสดงrecord ต่อไป
											$td .= "</tr>";
										}
										// end ผลรวมอาจารย์
										if($i!=$sec->num_rows()){
										$td .= "<tr><td style='padding:4px 10px; text-align:left;'> อ.".$row->fName." ".$row->lName."</td>";
										}//ถ้าไม่ใช่รอบสุดท้ายให้แสดงชื่ออาจารย์ด้วย
									}//ถ้าวนส่วน เท่ากับหัวตาราง ให้ขึ้นบรรทัดใหม่
									
								}
								$td .="<tr>";
								$rowSumSec = $sumSec->row();
								//$rowTch = $sumTch->row();
								for ($i = 1; $i <= $sumSec->num_rows(); $i++) { //วนซ้ำจนกว่าจะครบทุก record 
									if($rowSumSec->rsGroup!=NULL){
										$rs = explode(",", $rowSumSec->rsGroup);
										$cntRs = count($rs);
										$count = ((isset($cntRs))?$cntRs:0);
									}
									else{
										$count = 0;
									}
									if($i==1){
										$td .= "<td style='padding:4px 0px; text-align:center;  font-weight: bold; background-color: #B3E3FD;'>รวม</td>";
									}//ถ้ารอบแรกแสดงชื่ออาจารย์ก่อน คอลัมน์แรก
									$td .= "<td style='padding:4px 0px; text-align:center; font-weight: bold; background-color: #B3E3FD;'>".$count."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center; font-weight: bold; background-color: #B3E3FD;'>".(($rowSumSec->rsCount>0)?sprintf("%.2f", ($count/$rowSumSec->rsCount)*100):sprintf("%.2f",0))."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center; font-weight: bold; background-color: #B3E3FD; '>".sprintf("%.2f",$rowSumSec->rsAvg)."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center; font-weight: bold; background-color: #B3E3FD;'>".sprintf("%.2f",$rowSumSec->rsSd)."</td>";
									$td .= "<td style='text-align:center; background-color: #B3E3FD;'>".(($rowSumSec->rsAvg>$point)? "<img src='".base_url()."images/icons/color/accept.png' alt=''/>":"<img src='".base_url()."images/icons/color/cross.png' alt='' />")."</td>";
									$rowSumSec = $sumSec->next_row(); // แสดงrecord ต่อไป
								}	
								if($smdtSeq>1){
								$rowSumAll = $sumAll->row();
									if($rowSumAll->rsGroup!=NULL){
										$rs = explode(",", $rowSumAll->rsGroup);
										$cntRs = count($rs);
										$count = ((isset($cntRs))?$cntRs:0);
									}
									else{
										$count = 0;
									}
									
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".$count."</td>";
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".(($rowSumAll->rsCount>0)?sprintf("%.2f", ($count/$rowSumAll->rsCount)*100):sprintf("%.2f",0))."</td>";
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".sprintf("%.2f",$rowSumAll->rsAvg)."</td>";
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".sprintf("%.2f",$rowSumAll->rsSd)."</td>";
									$td .= "<td style='text-align:center; background-color: #B3E3FD;'>".(($rowSumAll->rsAvg>$point)? "<img src='".base_url()."images/icons/color/accept.png' alt=''/>":"<img src='".base_url()."images/icons/color/cross.png' alt='' />")."</td>";
								}
								$td .= "</tr>";
					?>
					<br>
					<div class='da-form'>
					<table class='da-table' style='border:1px solid #CACACA;'>
						<thead>
						<?php echo $th;?>
						</thead>
						<tbody>
						<?php echo $td;?>
						</tbody>
					</table>
					</div>
					
					<br>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style='color:grey'><b style='color:black'>หมายเหตุ</b> :   * การแปลผล (ผ่าน = <img src='<?php echo base_url()?>images/icons/color/accept.png' alt='' />  ,
					ไม่ผ่าน = <img src='<?php echo base_url()?>images/icons/color/cross.png' alt='' /> ) คิดจากค่าเฉลี่ยตั้งแต่ <?php echo $point; ?> ขึ้นไป ถือว่าผ่าน (ค่าเฉลี่ย >= <?php echo $point; ?>) และถ้าค่าเฉลี่ย   
					<?php echo $point-0.25; ?> น้อยกว่า <?php echo $point; ?> ถือว่าไม่ผ่าน (ค่าเฉลี่ย < <?php echo $point; ?> )</span>
				</div>
			</div>	
		</div>
	</div>
</div>

                  
