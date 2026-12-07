<style>
.section{
	display:inline-block;
	width: 280px;
	height: 30px;	
	margin-left: 0.25cm;
	margin-right: auto;
	margin-bottom: 0cm;
}
.sectionTch{
	display:inline-block;
	width: 200px;
	height: 30px;	
	margin-left: 0.25cm;
	margin-right: auto;
	margin-bottom: 0cm;
}
</style>
<script>
jQuery(document).ready(function(){
	var count=$("#chkCur").val();
	for(var i=1;i<=count;i++){
		jQuery("#bt"+i).hide();
	}
	$(".chzn-select").chosen();
});

function getSection(pst){
	var position=$("#position"+pst).val();
	var param = {courseId:$("#courseId").val(),
				year:$("#acd").val(),
				term:$("#sem").val(),
				cur:$("#CurId"+position).val(),
				personId:$("#teacherSearch"+position).val(),
				position:position
				};
	
	$.post("<?php echo site_url().$this->config->item("amp_path");?>c_report/showSection",param).success(function (data){
		data = JSON.parse(data);
		console.log(param);
		$("#sec"+position).html(data);
		$(".chzn-select").chosen();
	});
	jQuery("#bt"+position).show();
}
function ClickSend(pst,flag){
	var param = {courseId:$("#courseId").val(),
				acd:$("#acd").val(),
				sem:$("#sem").val(),
				CurId:$("#CurId"+pst).val(),
				flag:flag,
				groupSearch:$("#groupSearch"+pst).val(),
				teacherSearch:$("#teacherSearch"+pst).val()
				};
	var path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showDetailFormCourse";

	sendHttpPost(path,param)
	console.log(param);
}
function ClickSendFromCur(pst,flag){
	var param = {courseId:$("#courseId").val(),
				acd:$("#acd").val(),
				sem:$("#sem").val(),
				CurId:$("#CurId"+pst).val(),
				flag:flag,
				groupSearch:"%",
				teacherSearch:"%"
				};
	var path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showDetailFormCourseFlag8";

	sendHttpPost(path,param)
	console.log(param);
}
function sendHttpPost(url,data){
		var input = "";
		$.each(data, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url+"' id='hideForm' method='post' style='display:none;'>"+input+"</form>";
		$("body").append(form);
		$("#hideForm").submit();
}
</script>
<?php
// ดึงข้อมูลจาก query ให้กับตัวแปร $row
$rowCrs = $detail->row();
?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4_center">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""><b><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report/"?>">ค้นหารายวิชาที่เปิดสอน</a>&nbsp;/&nbsp;รายวิชาแยกตามหลักสูตร/ผู้สอน/ชั้นปี/กลุ่ม</b>
					</span>
				</div>				
				<div class="da-panel-content">
				
					<table class="da-table da-detail-view">
						<tbody>
							<tr class="odd">
								<th ><b>ปีการศึกษา</b></th>
								<td  colspan="5">:&nbsp;<?php if(isset($rowCrs->coTmId)){ echo "ภาคการศึกษาที่ ".$rowCrs->coTmId."/".$rowCrs->coAcY; }?></td>
								
							</tr>
							<tr class="even">
								<th><b>รหัสรายวิชา</b></th>
								<td colspan="4">:&nbsp;<?php if(isset($rowCrs->crsCode)){ echo $rowCrs->crsCode." (".$rowCrs->crsCodeE.")"; }?></td>
							</tr>
							<tr class="odd">
								<th><b>ชื่อรายวิชา</b></th>
								<td colspan="4">:&nbsp;<?php if(isset($rowCrs->crsName)){ echo $rowCrs->crsName." (".$rowCrs->crsNameE.")"; }?></td>
							</tr>
							<tr class="even">
								<th><b>หน่วยกิต</b></th>
								<td colspan="4">:&nbsp;<?php if(isset($rowCrs->crsUnit)){ echo $rowCrs->crsUnit; }?></td>
							</tr>
							
							<?php if(isset($cur)){ $i=1;foreach($cur as $rowCur){
								echo form_open($this->config->item("amp_path")."c_report/showDetailFormCourse", array("name" => "myform", "id" => "myform","class" => "da-form"));
							?>
							<tr class="">
								<th rowspan="4"><b>หลักสูตร(<?php echo $i;?>)</b></th>
								<td colspan="5" bgcolor="#F4A460"><b>:&nbsp;<?php echo $rowCur['curName'];?></b></td>
					
							</tr>
							<tr class="even">
								
								<td bgcolor=""><b>ผลการประเมินภาพรวมรายวิชา</b></td><td colspan="3" width="65%">
									<div class="section">
									<input type="hidden" name="CurId" value="<?php echo $rowCur['coCurId'];?>"/>
									<input type="hidden" name="acd" value="<?php echo $year;?>"  />
									<input type="hidden" name="sem" value="<?php echo $term;?>"  />
									<input type="hidden" name="courseId" value="<?php echo $courseId;?>"  />
									<input type="hidden" name="flag" value="6"  />
							
									<select class="chzn-select"  style="width: 280px" name="groupSearch">
										<option value="%" selected> - - - รวมทุกกลุ่ม - - - </option>
										<?php $curId = $rowCur['coCurId'];
											$this->m_src->curId = $curId;
											$sec = $this->m_src->getSection();
											$sec = $sec->result();
										if(isset($sec)){ foreach($sec as $rowSec){ ?>
										
										<option value="<?php echo $rowSec->coId;?>" >ชั้นปี <?php echo $rowSec->coSyId." / ".$rowSec->coSection;?></option>
										<?php  } }?>
									</select>
									</div>&nbsp;&nbsp;
									<input type="submit" name="Submit" value="ตกลง"  class="da-button green" />	
								</td>
							</tr>
							<?php 
								echo form_close();
							?>
							<tr class="even">
								<td colspan=""><b>ผลการประเมินภาพรวมรายวิชา <br/>(จำแนกตามรายอาจารย์ผู้สอน)</b></td>	
								<td colspan="2">
									<?php 
										$teacher = $this->m_src->getTeacher();
										$teacher = $teacher->result();
										if(isset($teacher)){
											foreach($teacher as $rowTeach){ 
										?>								
										 &nbsp;<img src="<?php echo base_url()?>images/icons/color/user_business.png" alt="">
										 &nbsp;อ.<?php echo $rowTeach->fName."  ".$rowTeach->lName."<br>";?>
										<?php  } 
										}
										if($teacher==NULL){?>
										<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฎอาจารย์ผู้สอน **</b></span>
										<?php }?>
								</td>
								<td colspan="" width="30%">								
									<a href="#" onclick="ClickSendFromCur('<?php echo $i;?>','8')" ><img src="<?php echo base_url()?>images/icons/color/bookmark_book.png" alt="">&nbsp;<b><?php echo $rowCur['curName'];?></b></a>
								</td>
								
							</tr>
							<?php 
								echo form_open($this->config->item("amp_path")."c_report/showDetailFormCourse", array("name" => "pc", "id" => "pc","class" => "da-form"));
							?>
							<tr class="even">
								
								<td colspan=""><b>ผลการประเมินรายวิชาแยกตามอาจารย์ผู้สอน</b></td>	
								<td colspan="4">
									<div class="section">
									<input type="hidden" id="CurId<?php echo $i;?>" name="CurId" value="<?php echo $rowCur['coCurId'];?>"/>
									<input type="hidden" id="acd" name="acd" value="<?php echo $year;?>"  />
									<input type="hidden" id="sem" name="sem" value="<?php echo $term;?>"  />
									<input type="hidden" id="courseId" name="courseId" value="<?php echo $courseId;?>"  />
									<select class="chzn-select" style="width: 280px" onChange="getSection(<?php echo $i;?>)" name="teacherSearch<?php echo $i;?>" id="teacherSearch<?php echo $i;?>">
										<option value=""  selected> - - - เลือกอาจารย์ - - - </option>
										<option value="%"> - - - รวมอาจารย์ทุกท่าน - - - </option>
										<?php if(isset($teacher)){ foreach($teacher as $rowTeach){ 
										?>
										<option value="<?php echo $rowTeach->prsId;?>" >อ.<?php echo $rowTeach->fName."  ".$rowTeach->lName;?></option>
										<?php } }?>
									</select>
									</div>
									<div class="section" id="sec<?php echo $i;?>">
									
									</div>&nbsp;&nbsp;
									<div class="section" id="bt<?php echo $i;?>">
										<input type="button" name="Submit" value="ตกลง"  onclick="ClickSend('<?php echo $i;?>','8')" class="da-button green" />	
									</div>
									<input type="hidden" id="position<?php echo $i;?>" value="<?php echo $i;?>" />
								</td>								
							</tr>
							
							
							<?php 
								echo form_close();
							$i++; } } ?>
							<input type="hidden" id="chkCur" value="<?php echo $i;?>" />
						</tbody>
					</table>	
					</div>
				</div>			
			</div>                    
		</div>                
	</div>
