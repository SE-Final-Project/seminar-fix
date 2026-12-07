<!--
 * v_info_doc_post_document
 * Upload file document paper
 * @input document paper
 * @output submit file
 * @author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2562-01-16
-->
<?PHP
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/dropzone/dropzone.min.js"></script><!-- Dropzone Plugin -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/countdown/countdown.js"></script>
﻿<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->

<style>
  #col1{
    color: #e6e6e6;
  }
  #col2{

  }
  #col3{
	color: #e6e6e6;
  }
	.text-overflow-ellipsis{
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
</style>

<script type="text/javascript">
	$(document).ready(function(){
		$.post("<?php echo site_url()?>"+"/sam/Student_topic/get_current_pptx_name_ajax",{
			//no req.
		}, function(result) {
			var data = JSON.parse(result); //เก็บค่า result
			console.log(data);
			if (data.length != 0) {
				data = data[0];
				$('#current_pptx_name').append(data.ppt_name+'.'+data.ppt_type);
				$('#current_pptx_name').attr('title',data.ppt_name+'.'+data.ppt_type)
				$('#current_pptx_div').show();
				$('#current_pptx_sign_span').show();
			}
		});
	});
/*
  * Upload_paper
	* upload presentation
	* @input File ppt
	* @output submit file presentation
	* @author Khemjira
	* @Create Date 2560-10-18
	* @Update Date 2562-01-16
*/
	function Upload_paper(){
	    var x = document.getElementById("pos_presentation"); // get id of pos_presentation
	    var txt = ""; //กำหนดค่าเริ่มต้นตัวแปร txt
	    if ('files' in x) {
	      if (x.files.length == 0) {
	        txt = "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
	      } else {
	        for (var i = 0; i < x.files.length; i++) {
	          var file = x.files[i];  // เก็บขนาด file
	          if ('size' in file) {
							var mb = file.size/1024/1024; //size file upload
							var mb1 = mb.toFixed(2);
							if(mb1 > <?php echo $this->config->item('max_file_size_pptx_mb'); ?>){
								var str = "ไฟล์มีขนาดใหญ่เกินไป";
								var result = str.fontcolor("red");
								txt += result;
							}else{
								var str = "สามารถอัพโหลดได้";
								var result = str.fontcolor("green");
								txt += result;
							}
							txt += "  ขนาด : " + mb1 + " MB <br>";
	          }
	        }
	      }
	    }
	    else {
	        if (x.value == "") {
	            txt += "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
	        } else {
	            txt += "The files property is not supported by your browser!";
	            txt  += "<br>The path of the selected file: " + x.value; // If the browser does not support the files property, it will return the path of the selected file instead.
	        }
	    }
	    document.getElementById("demo").innerHTML = txt;
	}

	$( document ).ready(function() {
	    txt = "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
		document.getElementById("demo").innerHTML = txt;
	});

</script>

<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
			<center>
                <div class="panel-body">
					<div class="row">
					  <label class="col-sm-4 control-label" id="col1">
						<b>ขั้นตอนที่ 1</b><br>
						เสนอเรื่องสัมมนา
					  </label>
					  <label class="col-sm-4 control-label" id="col2">
						<b>ขั้นตอนที่ 2</b><br>
						ส่งเอกสารก่อนการสัมมนา
					  </label>
					  <label class="col-sm-4 control-label" id="col3">
						<b>ขั้นตอนที่ 3</b><br>
						ดูผลการสัมมนา
					  </label>
					</div>
				</div> <!--End Body-->
			</center>
            </div> <!--End panel-default-->
        </div> <!--End Col-->
    </div> <!--End Row-->
</div> <!--End Widget-->

<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
					<h2>ส่งเอกสารก่อนขึ้นสัมมนา</h2>
				</div>
				<div class="panel-body">
					<div class="row">
						<form action="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."doc_post_document/upload_save"?>" class="form-horizontal" method="POST" enctype="multipart/form-data">
							<div class="form-group">
								<div class="row" id="current_pptx_div" style="display:none;">
									<div class="col-md-12">
										<label class="col-md-4 control-label">เอกสารประกอบบทความล่าสุด</label>
										<label class="col-md-8 pull-left" id="current_pptx_name"></label>
									</div>
								</div>
								<br>
								<label class="col-md-4 control-label">เอกสารประกอบบทความ<br>PowerPoint</label>
								<div class="col-md-8">
									
									<input type="file" id="pos_presentation" name="pos_presentation" onchange="">
									<p class="help-block">ขนาดไม่เกิน <?php echo $this->config->item('max_file_size_pptx_mb'); ?> MB</p>
									<span id="current_pptx_sign_span" style="color:red; display:none">*หมายเหตุ* หากบันทึกเอกสารประกอบบทความซ้ำอีกครั้ง จะเป็นการแทนที่ไฟล์เดิม</span>
									
									<!--
									<div class="fileinput fileinput-new" data-provides="fileinput">
										<div class="input-group">
											<div class="form-control uneditable-input" data-trigger="fileinput">
												<i class="fa fa-file fileinput-exists"></i>&nbsp;<span class="fileinput-filename"></span>
											</div>
											<span class="input-group-btn">
												<a href="#" class="btn btn-default fileinput-exists" data-dismiss="fileinput">ลบ</a>
												<span class="btn btn-default btn-file">
													<span class="fileinput-new">เลือก</span>
													<span class="fileinput-exists">เปลี่ยน</span>
												</span>
											</span>
											<div class="col-md-12">
												<p class="help-block">ขนาดไม่เกิน <?php echo $this->config->item('max_file_size_pptx_mb'); ?> MB</p>
											</div>
										</div>
										<span id="demo"></span>
										<br>
										<span id="current_pptx_sign_span" style="color:red; display:none">*หมายเหตุ* หากบันทึกเอกสารประกอบบทความซ้ำอีกครั้ง จะเป็นการแทนที่ไฟล์เดิม</span>
									</div>
									-->
								</div>
							</div> <!--End presentation-->
							<div class="col-md-12">
								<input type="hidden" name="st_id" id="st_id" value="<?php echo (isset($row->st_id)) ? $row->st_id : "";?>">
								<input type="submit" class="btn btn-success btn_iserl tooltips pull-right" value="บันทึก">
							</div>
						</form>
					</div> <!--End Row-->
				</div> <!--End Body-->
			</div> <!--End panel-default-->
		</div> <!--End Col-->
	</div> <!--End Row-->
</div> <!--End Widget-->
