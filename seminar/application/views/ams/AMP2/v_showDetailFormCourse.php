<script type="text/javascript" src="<?php echo base_url();?>js/jquery.fancybox-1.3.4/fancybox/jquery.fancybox-1.3.4.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>js/jquery.fancybox-1.3.4/fancybox/jquery.fancybox-1.3.4.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />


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
#area{
	position:relative;
}
#setting{

	position:absolute;
	top:20px;
	right:10px;
}
#settingText{
	position:absolute;
	top:30px;
	right:105px;
}
.onoffswitch {
    position: relative; width: 88px;
    -webkit-user-select:none; -moz-user-select:none; -ms-user-select: none;
}
.onoffswitch-checkbox {
    display: none;
}
.onoffswitch-label {
    display: block; overflow: hidden; cursor: pointer;
    border: 2px solid #9C9B99; border-radius: 50px;
}
.onoffswitch-inner {
    display: block; width: 200%; margin-left: -100%;
    transition: margin 0.3s ease-in 0s;
}
.onoffswitch-inner:before, .onoffswitch-inner:after {
    display: block; float: left; width: 50%; height: 37px; padding: 0; line-height: 37px;
    font-size: 19px; color: white; font-family: Trebuchet, Arial, sans-serif; font-weight: bold;
    box-sizing: border-box;
}
.onoffswitch-inner:before {
    content: "ON";
    padding-left: 10px;
    background-color: #006400; color: #FFFFFF;
}
.onoffswitch-inner:after {
    content: "OFF";
    padding-right: 10px;
    background-color: #EE0000; color: #5E5D5A;
    text-align: right;
}
.onoffswitch-switch {
    display: block; width: 19px; margin: 9px;
    background: #FFFFFF;
    position: absolute; top: 0; bottom: 0;
    right: 47px;
    border: 2px solid #9C9B99; border-radius: 50px;
    transition: all 0.3s ease-in 0s; 
}
.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-inner {
    margin-left: 0;
}
.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-switch {
    right: 0px; 
}
</style>
<script>
function setting(){
	var state = $("#state").val();
	if(state=="ON"){
		$("#state").val("OFF");
		alert("ปิดใช้งานเปอร์เซ็น (%) !! \n ผลรายงานการประเมินจะไม่ปรากฎคอลัมน์เปอร์เซ็น");
	}else{
		$("#state").val("ON");
		alert("เปิดใช้งานเปอร์เซ็น (%) !! \n ผลรายงานการประเมินจะปรากฎคอลัมน์เปอร์เซ็น");
	}
	return;
}
function ClickSend(defineId,afId){
	type = document.getElementById('typeReport').value;
	var path="";

	if(type == 1){
	 	path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummary";
	}else if(type == 2){
		path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummaryByQT";
	}else if(type == 3){
		path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummaryData";
	}
	var param = {courseId:$("#courseId").val(),
				acd:$("#acd").val(),
				sem:$("#sem").val(),
				CurId:$("#CurId").val(),
				flag:$("#flag").val(),
				groupSearch:$("#groupSearch").val(),
				teacherSearch:$("#teacherSearch").val(),
				defineId:defineId,
				afId:afId,
				Percent:$("#state").val(),
				};
	//path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummary";
	console.log(param);
	sendHttpPost(path,param)
	
}
function sendHttpPost(url_path,data_set){
		var input = "";
		$.each(data_set, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url_path+"' id='hideForm' method='post' style='display:none;' target='_blank'>"+input+"</form>";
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
							<tr class="odd">
								<th><b>หน่วยกิต</b></th>
								<td colspan="3">:&nbsp;<?php if(isset($rowCrs->crsUnit)){ echo $rowCrs->crsUnit; }?></td>
								<?php if(isset($check)){?>
								<td width="5%"><b>กลุ่ม</b></td>
								<td width="65%" colspan="6">:&nbsp;<?php if(isset($check)){ echo $check;}?></td>
								<?php }else{?>
								<td width="7%"><b>ชั้นปี</b></td>
								<td width="5%" colspan="3">:&nbsp;<?php if(isset($rowCrs->coSyId)){ echo $rowCrs->coSyId; }?></td>
								<td width="5%"><b>กลุ่ม</b></td>
								<td width="55%" colspan="3">:&nbsp;<?php if(isset($rowCrs->coSection)){ echo $rowCrs->coSection; }?></td>
								<?php } ?>
							</tr>
							
							<tr class="even">
								<th><b>อาจารย์ผู้สอน</b></th>
								<td colspan="9">
								
								<?php foreach($detail ->result() as $row){ foreach($teacher as $rowTeach){ 
									if($row->prsId==$rowTeach['prsId']){
									echo ":&nbsp;อ.".$rowTeach['fName']."  ".$rowTeach['lName']."<br>";
									}
								} }if($teacher==NULL){?>
										<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฎอาจารย์ผู้สอน **</b></span>
										<?php }?>
								
								</td>
								
							</tr>
							
							<tr class="even">
								<td colspan="10">
								
								
								<fieldset id="area" class="da-form-inline" style="border:1px solid black">
								<div id="settingText">
									<b>เปอร์เซ็น</b>
									<input type="hidden" id="state" value="ON" />
								</div>
								<div id="setting">
									<div class="onoffswitch">
										<input type="checkbox" name="Percent[]" class="onoffswitch-checkbox" id="Percent" value="ON" checked onclick="setting()">
										<label class="onoffswitch-label" for="Percent">
											<span class="onoffswitch-inner"></span>
											<span class="onoffswitch-switch"></span>
										</label>
									</div>										
								</div>
								
								
								<legend><input type="button" class="da-tooltip-sw da-button orange" value="ผลการประเมินภาพรวมรายวิชา (รวมอาจารย์ผู้สอนทุกคน)" style="font-size:20px; cursor:auto"/></legend>
								<br><b>&nbsp;&nbsp;เลือกประเภทรายงาน :</b>
								<br><br>&nbsp;&nbsp;
								<label class="choice">
									<input type="radio" name="typeReport"  id="typeReport" value="1" checked onClick="radioSelect(1)">
									<i>รายงานทั่วไปของการประเมิน โดยจำแนกตามลักษณะคำถาม/ส่วน/หัวข้อการประเมิน</i>
								</label>
								<br><br> &nbsp;&nbsp; 
								<label class="choice">
									<input type="radio" name="typeReport"  id="typeReport" value="2" onClick="radioSelect(2)"> 
									<i>รายงานผลประเมินจำแนกตามหัวข้อการประเมิน (เฉพาะคำถามปลายปิด)</i>
								</label>
								<br> <br>
								&nbsp;&nbsp;
								<label class="choice">
									<input type="radio" name="typeReport"  id="typeReport" value="3" onClick="radioSelect(3)"> 
									<i>รายงานผลประเมินข้อมูลดิบ (เฉพาะคำถามปลายปิด) </i>
								</label>
								<br><br>
								<?php 
									if(isset($assess)){ $i=0; foreach($assess as $rowAss){ $i++;
									?>
									&nbsp;&nbsp;&nbsp;&nbsp;<img class="paper" src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' />
									<a href="#" style="color:blue" onclick="ClickSend(<?php echo $rowAss['dfp_id']; ?>,
																												<?php echo $rowAss['af_id']; ?>
																												)">
																												
																<?php echo $rowAss['af_topic']." ".$rowAss['af_name'];?>
									&nbsp;<span id="times<?php echo $i?>">
									<?php echo "(ระหว่างวันที่ ".transDate($rowAss['dfp_date_start'])." - ".transDate($rowAss['dfp_date_end']).")"; ?>
									</span>
									</a><br><br>
								<?php  } }
									if($assess==NULL){ ?>
									<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฎรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา <?php if(isset($rowCrs->coTmId)){ echo $rowCrs->coAcY." ภาคการศึกษาที่ ".$rowCrs->coTmId;}?> **</b></span>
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