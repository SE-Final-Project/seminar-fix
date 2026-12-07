<script type="text/javascript" src="<?php echo base_url();?>js/jquery.fancybox-1.3.4/fancybox/jquery.fancybox-1.3.4.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>js/jquery.fancybox-1.3.4/fancybox/jquery.fancybox-1.3.4.css">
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
.choice:hover{
	cursor: pointer;
	border:1px; 
	border-style: solid;
	-webkit-box-shadow:0px 0px 20px #00BFFF;
	-moz-box-shadow: 0px 0px 20px #00BFFF;
	box-shadow: 0px 0px 20px #00BFFF;
}
</style>
<script>
function ClickSend(defineId,assId){
	type = document.getElementById('typeReport').value;
	var path="";
	console.log(type);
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
				assId:assId
				};
	//path="<?php echo site_url().$this->config->item("amp_path");?>c_report/showSummary";

	sendHttpPost(path,param)
	
}
function sendHttpPost(url_path,data_set){
		var input = "";
		$.each(data_set, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url_path+"' id='hideForm' method='post' style='display:none;' target='_blank'>"+input+"</form>";
		$("body").append(form);
		/*$.ajax({
					  type: "POST",
					  cache: false,
					  url: url_path,
					  data: data_set,
					  success: function(data) {
					   $.fancybox(data,{
						'width': 500,
						'height': 500,
						'autoScale': false,
						'onClosed' : function(){ 	window.location.reload();	}
					   }); // fancybox
					  } // success
					 }); // ajax */
		$("#hideForm").submit();
		$("#hideForm").remove();

		
}

function radioSelect(val){
	document.getElementById('typeReport').value=val;
	console.log(val);
}
 jQuery(document).ready(function(){
	$(".chzn-select").chosen();
}); 
</script>

<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_1">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt="">
						<b>ค้นหาแบบประเมิน</b>
					</span>
				</div>				
				<div class="da-panel-content">
					<br/>
					<?php echo form_open($this->config->item("amp_path")."c_report_courseYear/", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
						<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>การค้นหา</b></legend>
					<div class="da-form-row">
						<label  style="width:200px" > <b>ปีการศึกษา<span class="required">:</span></b> </label>
					<div class="da-form-col-2-8">
                        <?php                       	
                            $js = "id=\"tmcTmId\" class=\"required\"width=\"200px\"";
                            echo form_dropdown('rs_year', $rs_year, ((isset($year)) ? $year : 2556),"class='chzn-select';", $js);
                        ?>

						
                    </div>
					</div>
					<div class="da-form-row">
						<label  style="width:200px" > <b>ภาคการศึกษา <span class="required">:</span></b> </label>
					<div class="da-form-col-2-8">
						<?php
							$js = "id=\"tmcTmId\" class=\"required\"width=\"200px\"";
                            echo form_dropdown('rs_tm', $rs_tm, ((isset($term)) ? $term : 1),"class='chzn-select';", $js);

                        ?>
                    </div>
					</div>
					<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="ค้นหา" />
					</div>

					</fieldset>
					<?php echo form_close();?>

					</div>
				</div>			
			</div>  
		<div class="grid_3">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt="">
						<b>ผลการประเมินจากการกำหนดให้นักศึกษาทำการประเมินชั้นปี และหลักสูตร</b>
					</span>
				</div>				
				<div class="da-panel-content">
					<br/>

					
					<div class="da-form-row">
															
								<fieldset class="da-form-inline" style="border:1px solid black; margin-left:0.5cm; margin-right:0.5cm;">
								<legend><input type="button" class="da-tooltip-sw da-button orange" value="ผลการประเมินแยกตามรายการแบบประเมิน" style="font-size:20px;"/></legend>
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
								<?php if(isset($assess2)){ $i=0; foreach($assess2 as $rowAss){ $i++;
									if('2'==$rowAss['dfp_flag']){?>
									&nbsp;&nbsp;&nbsp;&nbsp;<img class="paper" src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' />
																												
																<?php echo $rowAss['af_topic']." ".$rowAss['af_name'];?>
									&nbsp;<span id="times<?php echo $i?>">
									<?php echo "(ระหว่างวันที่ ".transDate($rowAss['dfp_date_start'])." - ".transDate($rowAss['dfp_date_end']).")"; ?>
									</span>
									</a><br>&nbsp;&nbsp;&nbsp;&nbsp;<?php for($i = 1; $i <= $rowAss['ag_ssm_sy_id']; $i++)
									{?>
										<a href="#" style="color:blue" onclick="ClickSend(<?php echo $rowAss['dfp_id']; ?>,<?php echo $rowAss['ag_id']; ?>)">
										[ชั้นปี <?php echo $i;?>]</a>
									<?php }	
									?>
									<a href="#" style="color:blue" onclick="ClickSend(<?php echo $rowAss['dfp_id']; ?>,<?php echo $rowAss['ag_id']; ?>)">
										[รวมทุกชั้นปี]</a>
									<br/><br/>
								<?php }} 
									}else{ ?>
									<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา <?php if(isset($rowCrs->coTmId)){ echo $rowCrs->coAcY." ภาคการศึกษาที่ ".$rowCrs->coTmId;}?> **</b></span>
								<?php }
									if(isset($assess3)){ $i=0; foreach($assess3 as $rowAss){ $i++;
									if('3'==$rowAss['dfp_flag']){?>
									&nbsp;&nbsp;&nbsp;&nbsp;<img class="paper" src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' /><a href="#" style="color:blue" onclick="ClickSend(<?php echo $rowAss['dfp_id']; ?>,<?php echo $rowAss['ag_id']; ?>)">
																												
																<?php echo $rowAss['af_topic']." ".$rowAss['af_name'];?>
									&nbsp;<span id="times<?php echo $i?>">
									<?php echo "(ระหว่างวันที่ ".transDate($rowAss['dfp_date_start'])." - ".transDate($rowAss['dfp_date_end']).")"; ?>
									</span>
									</a><br>&nbsp;&nbsp;&nbsp;&nbsp;<?php for($i = 1; $i <= $rowAss['ag_ssm_sy_id']; $i++)
									{?>
									<?php }	
									?><br/><br/>
								<?php }} 
									}else{ ?>
									<span style="color:red">&nbsp;&nbsp;&nbsp;&nbsp;<b>** ไม่ปรากฏรายการแบบประเมินที่ใช้ประเมินในปีการศึกษา <?php if(isset($rowCrs->coTmId)){ echo $rowCrs->coAcY." ภาคการศึกษาที่ ".$rowCrs->coTmId;}?> **</b></span>
								<?php }
								?>
								</fieldset>

								
					</div>
					</div>
				</div>			
			</div>                    
		</div>                
	</div>
</div>