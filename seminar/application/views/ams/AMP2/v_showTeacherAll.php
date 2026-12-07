<script type="text/javascript">
 jQuery(document).ready(function(){
	$(".chzn-select").chosen();
}); 
function ClickSend(defineId,afId){

	var path="<?php echo site_url().$this->config->item("amp_path");?>c_report_TchCourse/showResult";
	var param = {
				year:$("#year").val(),
				term:$("#term").val(),
				tchId:$("#prsId").val(),
				defineId:defineId,
				afId:afId
				};
	sendHttpPost(path,param)
	console.log(param);
	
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
function getAssess(){
	var val="";
	var year=$("#year").val();
	var term=$("#term").val();
	var param = {year:year,
				term:term,
				prsId:$("#prsId").val()
				};
	
	$.post("<?php echo site_url().$this->config->item("amp_path");?>c_report_TchCourse/getAssess",param).success(function (data){
		data = JSON.parse(data);
		
		if(data.length!=0){
			$.each(data, function(key, value){
				val+="&nbsp;&nbsp;&nbsp;&nbsp;<img class='paper' src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' />";
				val+="<a class='assess' href='#' style='color:blue' onclick='ClickSend("+value.dfp_id+","+value.af_id+")'>&nbsp;";
				val+=value.af_topic+"  "+value.af_name+"&nbsp;";
				val+="<span> (ระหว่างวันที่ "+tranDate(value.dfp_date_start,value.dfp_date_end)+")</span></a><br><br>";
			});
		}else{
			val="<span style='color:red'>&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา  "+year+" ภาคการศึกษาที่ "+term+" **</b></span><br><br>";

		}

		$("#assess").html(val);
	});
}
function tranDate($dateS, $dateE){
		var month = ["", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];
		
		var startD = $dateS.split("-");
		var endD = $dateE.split("-");

		var mS = month[parseInt(startD[1])];
		var mE = month[parseInt(endD[1])];

		startD[0] = parseInt(startD[0]) + 543;
		endD[0] = parseInt(endD[0]) + 543;

		var showS = startD[2] + " " + mS + " " + startD[0];
		var showE = endD[2] + " " + mE + " " + endD[0];

		var finish = showS + " - " + showE;
		
		return finish;
	}
</script>
<style>
.paper{
	-webkit-box-shadow:0px 0px 20px #00BFFF;
	-moz-box-shadow: 0px 0px 20px #00BFFF;
	box-shadow: 0px 0px 20px #00BFFF;
}
</style>
<?php 
	if(isset($tchSearch)){
		$tchSearch = $tchSearch->row();
	}
?>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
	
		
		<input type="hidden" id="prsId" name="prsId" value="<?php echo (isset($prsId))?$prsId:"";?>"  />
		
		<div class="<?php echo $grid; ?>">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>ค้นหารายชื่ออาจารย์ผู้สอน</b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<div class="da-panel-content" style="border:1px solid #CACACA" >
					<table id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
							<tr>
								<th style="text-align:center; width:20%; font-weight: bold;">รหัสอาจารย์</th>
								<th style="text-align:center; width:80%; font-weight: bold;">ชื่อ - นามสกุล</th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($teacher)){foreach($teacher as $row){ ?>
							<tr>
							<td style="text-align:center"><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_TchCourse/showAssessByDfp/".$row['prsId']."/".(date('Y')+543)."/1";?>"><?php echo $row['prsCode']; ?></a></td>
								<td><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_TchCourse/showAssessByDfp/".$row['prsId']."/".(date('Y')+543)."/1";?>"><?php echo $row['fName']." ".$row['lName']; ?></a></td>
							</tr>
							<?php } } ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>                    
		</div>  
		
		<?php if(isset($tchSearch)){ ?>
		<div class="grid_2">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/color/user_business.png" alt=""> <b>อาจารย์<?php echo ((isset($tchSearch->fName))?$tchSearch->fName." ".$tchSearch->lName :"-")?></b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<div class="da-panel-content" style="border:1px solid #CACACA" >
						<br/>
					<?php echo form_open("", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
						<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>การค้นหา</b></legend>
						<div class="da-form-row">
							<label  style="width:110px" > <b>ปีการศึกษา<span class="required">:</span></b> </label>
						<div class="da-form-col-1-8">
							<?php
								
								$js = "id='year' class='chzn-select required' width='200px' onchange='getAssess()'";
								echo form_dropdown('rs_year', $rs_year, ((isset($year)) ? $year : 2556),$js);
							?>
	
							
						</div>
							<label  style="width:30px" ></label>
							<label  style="width:110px" > <b>ภาคการศึกษา <span class="required">:</span></b> </label>
						<div class="da-form-col-1-8">
							<?php
								$js = "id='term' class='chzn-select required' width='200px' onchange='getAssess()'";
								echo form_dropdown('rs_tm', $rs_tm, ((isset($term)) ? $term : 1),$js);
	
							?>
						</div>
					</div>
					

					</fieldset>
					<?php echo form_close();?>
				    
					<fieldset class="da-form-inline" style="border:1px solid black">
						<legend><input type="button" class="da-tooltip-sw da-button orange" value="ผลการประเมินภาพรวมรายวิชา (จำแนกตามรายอาจารย์ผู้สอน)" style="font-size:20px; cursor:auto"/></legend>
						<br>
						<div class="assess" id="assess">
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
							<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา <?php echo (($year!='') ? $year." ภาคการศึกษาที่ ".$term : "2556 ภาคการศึกษาที่ 1")?> **</b></span><br><br>
						<?php } ?>
					</fieldset>
						</div>
					</div>
				</div>
				</div>
			</div>                    
		</div> 
		<?php } ?>
	</div>
</div>