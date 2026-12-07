<style>
.section{
	display:inline-block;
	width: 200px;
	height: 30px;	
	margin-left: 0.25cm;
	margin-right: auto;
	margin-bottom: 0cm;
}
.paper{
	-webkit-box-shadow:0px 0px 20px #00BFFF;
	-moz-box-shadow: 0px 0px 20px #00BFFF;
	box-shadow: 0px 0px 20px #00BFFF;
}
</style>
<script>
function ClickSend(defineId,afId){

	var path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummaryFlag8";
	var param = {courseId:$("#courseId").val(),
				acd:$("#acd").val(),
				sem:$("#sem").val(),
				CurId:$("#CurId").val(),
				flag:$("#flag").val(),
				groupSearch:$("#groupSearch").val(),
				teacherSearch:$("#teacherSearch").val(),
				assfromId:afId,
				defineId:defineId
				};
	sendHttpPost(path,param)
	//console.log(param);
	
}
function sendHttpPost(url,data){
	var input = "";
	$.each(data, function (index, value){
		input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
	});
	var form = "<form action='"+url+"' id='hideForm' method='post' style='display:none;' target='_blank'>"+input+"</form>";
	$("body").append(form);
	$("#hideForm").submit();
	$("#hideForm").remove();
		
}
function radioSelect(val){
	document.getElementById('typeReport').value=val;
	console.log(val);
}
</script>

<?php
// ดึงข้อมูลจาก query ให้กับตัวแปร $row
$rowCrs = $detail->row();
?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_3_center">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt="">
						<b><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report/"?>">ค้นหารายวิชาที่เปิดสอน</a>
						&nbsp;/&nbsp;<a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report/showDetailTeachCourse/".$courseId."/".$year."/".$term?>">รายวิชาแยกตามหลักสูตร/ผู้สอน/ชั้นปี/กลุ่ม</a>
						&nbsp;/&nbsp;แยกตามรายการแบบประเมิน</b>
					</span>
				</div>				
				<div class="da-panel-content">
				
					<input type="hidden" id="CurId" name="CurId" value="<?php echo $cur;?>"/>
					<input type="hidden" id="acd" name="acd" value="<?php echo $year;?>"  />
					<input type="hidden" id="sem" name="sem" value="<?php echo $term;?>"  />
					<input type="hidden" id="flag" name="flag" value="<?php echo $flag;?>"  />
					<input type="hidden" id="courseId" name="courseId" value="<?php echo $courseId;?>"  />
					<input type="hidden" id="groupSearch" name="groupSearch" value="<?php echo $group;?>"  />
					<input type="hidden" id="teacherSearch" name="teacherSearch" value="<?php echo $tchId;?>"  />
					<table class="da-table da-detail-view">
						<tbody>
							<tr class="odd">
								<th><b>ปีการศึกษา</b></th>
								<td colspan="9">:&nbsp;<?php if(isset($rowCrs->coTmId)){ echo "ภาคการศึกษาที่ ".$rowCrs->coTmId."/".$rowCrs->coAcY;}?></td>
							</tr>
							<tr class="even">
								<th ><b>หลักสูตร</b></th>
								<td  colspan="9">:&nbsp;<?php if(isset($rowCrs->curName)){ echo $rowCrs->curName;}?></td>
								
							</tr>
							<tr class="odd">
								<th><b>รหัสรายวิชา</b></th>
								<td colspan="9">:&nbsp;<?php if(isset($rowCrs->crsCode)){ echo $rowCrs->crsCode." (".$rowCrs->crsCodeE.")";}?></td>
							</tr>
							<tr class="even">
								<th><b>ชื่อรายวิชา</b></th>
								<td colspan="9">:&nbsp;<?php if(isset($rowCrs->crsName)){ echo $rowCrs->crsName." (".$rowCrs->crsNameE.")";}?></td>
							</tr>
									
							<tr class="">
								<th><b>หน่วยกิจ</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsUnit)){ echo $rowCrs->crsUnit; }?></td>
					
							</tr>
							<tr class="odd">
								<th><b>อาจารย์ผู้สอน</b></th>
								<td colspan="9">
								<?php foreach($detail ->result() as $row){ foreach($teacher as $rowTeach){ 
									if($row->personId==$rowTeach['personId']){
									echo ":&nbsp;อ.".$rowTeach['fName']."  ".$rowTeach['lName']."<br>";
									}
								} }if($teacher==NULL){?>
										<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏอาจารย์ผู้สอน **</b></span>
										<?php }?>
								
								</td>
								
							</tr>
							<tr class="even">
								<td colspan="10">
								
								
								<fieldset class="da-form-inline" style="border:1px solid black">
								<legend><input type="button" class="da-tooltip-sw da-button orange" value="ผลการประเมินภาพรวมรายวิชา (จำแนกตามรายอาจารย์ผู้สอน)" style="font-size:20px; cursor:auto"/></legend>
								<br>
								
								<?php if(isset($assess)){ $i=0; foreach($assess as $rowAss){ $i++; ?>
									&nbsp;&nbsp;&nbsp;&nbsp;<img class="paper" src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' />
									<a class="assess" href="#" style="color:blue" onclick="ClickSend(<?php echo $rowAss['dfp_id']; ?>,
																												<?php echo $rowAss['af_id']; ?>
																												)">
												
													<?php echo $rowAss['af_topic']." ".$rowAss['af_name'];?>
									&nbsp;<span id="times<?php echo $i?>">
									<?php echo "(ระหว่างวันที่ ".transDate($rowAss['dfp_date_start'])." - ".transDate($rowAss['dfp_date_end']).")"; ?>
									</span>
									</a><br><br>
								<?php  } }
									if($assess==NULL){ ?>
									<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา <?php if(isset($rowCrs->coTmId)){ echo $rowCrs->coAcY." ภาคการศึกษาที่ ".$rowCrs->coTmId;}?> **</b></span><br><br>
								<?php } ?>
								</fieldset>

								
								</td>
								
							</tr>
						
						</tbody>
					</table>
	
						
							
					
					</div>
				</div>			
			</div>                    
		</div>                
	</div>
</div>