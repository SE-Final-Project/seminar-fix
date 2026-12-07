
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
$rowDt = $detail->row();

?>
<div id='da-content-wrap' class='clearfix'>
	<div id='da-content-area'>
		<div class='grid_4'>
			<div class='da-panel'>
				<div class='da-panel-header'>
					<span class='da-panel-title'>
						<center><b style='font-size:18px'>รายงานค่าเฉลี่ยและส่วนเบี่ยงเบนมาตรฐาน ระดับความพึงพอใจต่อคุณภาพการสอนของวิชาจำแนกตามรายวิชา</b>
						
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
								<th style='width: 12%;'><b>ชื่อทางการแบบประเมิน</b></th>
								<td>:&nbsp;<?php if(isset($rowDt->af_topic)){ echo $rowDt->af_topic; }?></td>
							</tr>
							<tr class=''>
								<th ><b>ชื่อทั่วไปแบบประเมิน</b></th>
								<td>:&nbsp;<?php if(isset($rowDt->af_name)){ echo $rowDt->af_name; }?></td>
							</tr>
							<tr class=''>
								<th  ><b>ปีการศึกษา</b></th>
								<td>:&nbsp;<?php if(isset($rowDt->dfp_year)){ echo 'ภาคการศึกษาที่ '.$rowDt->dfp_year.'/'.$rowDt->dfp_tm_id; }?></td>
							</tr>
							<tr class=''>
								<th ><b>วิชาผู้สอน</b></th>
								<td>:&nbsp;<?php if(isset($rowDt->fName)){ echo $rowDt->fName.' '.$rowDt->lName; }?></td>
							</tr>
							<tr class=''>
								<th ><b>ช่วงเวลาประเมิน</b></th>
								<td id='times1'>:&nbsp;
									<?php if(isset($rowDt->dfp_date_start)){ 
										echo transDate($rowDt->dfp_date_start).' - '.transDate($rowDt->dfp_date_end); 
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
								$td = '';
								$smdtSeq = 0;
								$th .= "<tr>
											<th rowspan='2' width='7%' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												รหัสวิชา
											</th>
											<th rowspan='2' width='15%' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												รายวิชา
											</th>
											<th rowspan='2' width='20%' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												หลักสูตร
											</th>
											";
								
								$th2 = '<tr>';
								
								foreach($smdt->result() as $rsmdt){
									
									$modelQt = $this->sro;
								
									$ssTh = $ssTd = '';
									$pointTd = '';
									
									$th .= "<th colspan='2' style='padding:5px 3px; text-align:center; font-weight: bold;'>
												ส่วนที่ ".++$smdtSeq."
											</th>
											";
									
									$th2 .= "<th bgcolor='' width='4%' style='padding:5px 3px; text-align:center; font-weight: bold;'>
												ค่าเฉลี่ย
											</th>
											<th bgcolor='' width='4%' style='padding:5px 3px; text-align:center; font-weight: bold;'>
												S.D.
											</th>";
														
									}
								if($smdtSeq>1){
									$th .= "<th colspan='2' style='padding:0px 0px; text-align:center; font-weight: bold;'>
												ภาพรวม
											</th>
											";
									
									$th2 .= "<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												ค่าเฉลี่ย
											</th>
											<th bgcolor='' width='4%' style='padding:5px 0px; text-align:center; font-weight: bold;'>
												S.D.
											</th>";
								}
								$th .="</tr>";
								
								$th2 .="</tr>";
								$th = $th.$th2; //ประกอบหัวตาราง
						
								$td = "<tr>";
								$row = $sec->row();
								$rowCrs = $sumCrs->row();
								for ($i = 1; $i <= $sec->num_rows(); $i++) { //วนซ้ำจนกว่าจะครบทุก record 

									if($i==1){
										$td .= "<td style='padding:4px 10px; text-align:center;'>".$row->crsCode."</td>";
										$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->crsName."</td>";
										$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->curName."</td>";
										//$td .= "<td style='padding:4px 10px; text-align:center;'>".$row->coSyId."</td>"; //ชั้นปี
										//$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->crsCode."</td>";  //รุ่น
										
									}//ถ้ารอบแรกแสดงชื่อวิชาก่อน คอลัมน์แรก
									$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$row->rsAvg)."</td>";
									$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$row->rsSd)."</td>";
									$row = $sec->next_row(); // แสดงrecord ต่อไป
									if($i%$smdtSeq==0){
										if($smdtSeq>1){
											//ผลรวมทุกส่วน ของรายวิชา
											$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rowCrs->rsAvg)."</td>";
											$td .= "<td style='padding:4px 0px; text-align:center;'>".sprintf("%.2f",$rowCrs->rsSd)."</td>";
											$rowCrs = $sumCrs->next_row(); // แสดงrecord ต่อไป
											$td .= "</tr>";
										}
										// end ผลรวมวิชา
										if($i!=$sec->num_rows()){
											$td .= "<td style='padding:4px 10px; text-align:center;'>".$row->crsCode."</td>";
											$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->crsName."</td>";
											$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->curName."</td>";
											//$td .= "<td style='padding:4px 10px; text-align:center;'>".$row->coSyId."</td>";  //ชั้นปี
											//$td .= "<td style='padding:4px 10px; text-align:left;'>".$row->crsCode."</td>";  //รุ่น
										}//ถ้าไม่ใช่รอบสุดท้ายให้แสดงชื่อวิชาด้วย
									}//ถ้าวนส่วน เท่ากับหัวตาราง ให้ขึ้นบรรทัดใหม่
									
								}
								$td .="<tr>";								
								$rowSumAll = $sumAll->row();
									$td .= "<td style='font-weight: bold; text-align:center; background-color: #B3E3FD;' colspan='".($smdtSeq*2+3)."'>ค่าเเฉลี่ยความพึงพอใจของนักศึกษาต่อคุณภาพการสอนของอาจารย์เป็นรายบุคคล</td>";
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".sprintf("%.2f",$rowSumAll->rsAvg)."</td>";
									$td .= "<td style='padding:4px 0px; font-weight: bold; text-align:center; background-color: #B3E3FD;'>".sprintf("%.2f",$rowSumAll->rsSd)."</td>";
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
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<span style='color:grey'>
						<b style='color:black'>หมายเหตุ</b> :   
						ค่าเฉลี่ยความพึงพอใจของนักศึกษาต่อคุณภาพการสอนของวิชาเป็นรายบุคคล
						= ผลรวมของค่าเฉลี่ยความพึงพอใจของนักศึกษาต่อคุณภาพการสอนของวิชาเป็นรายบุคคลในทุกรายวิชา / จำนวนรายวิชา
						</br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						(เป็นรายงานเฉพาะคำถามปลายปิด : ส่วนของคำถามชนิดให้เลือกตอบอย่างใดอย่างหนึ่ง)
					</span>
				</div>
			</div>	
		</div>
	</div>
</div>

                  
