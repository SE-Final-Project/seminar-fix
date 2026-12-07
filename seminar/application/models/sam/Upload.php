<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->
<style>
  #col1{
    color: #e6e6e6;
  }
  #col2{
    color: #e6e6e6;
  }
  #col3{
	color: #e6e6e6;
      }
  #col4{
	  
  }
  #col5{
    color: #e6e6e6;
  }
</style>

<?php

	if(move_uploaded_file($_FILES["filUpload"]["tmp_name"],"myfile/".$_FILES["filUpload"]["name"]))
	{

?>
	<div class="alert alert-dismissable alert-success">
	<i class="ti ti-check"></i>&nbsp; อัปโหลดไฟล์เสร็จสิ้น
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
	</div>

	 
<?php
	//*** Insert Record ***//

	$this->db_SMS = $this->load->database("sms",TRUE);
	$this->db_sms = $this->config->item('sms_dbname');

	$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper (pos_id, pos_paper, pos_post_paper, pos_presentation, pos_date_upload, pos_status, pos_time_end, pos_ps_id, pos_prep_id)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
	$this->db_SMS->query($sql, array($this->pos_id, $this->pos_paper, $this->pos_post_paper, $this->pos_presentation, $this->pos_date_upload, $this->pos_status, $this->pos_time_end, $this->pos_ps_id, $this->pos_prep_id));
	$this->last_insert_id = $this->db_SMS->insert_id();     

	}
?>




<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" data-widget='{"draggable": "false"}'>
                <div class="panel-body">
					<div class="row">
					  <label class="col-sm-3 control-label" id="col1">
						<b>ขั้นตอนที่ 1</b><br>
						เสนอเรื่องสัมมนา
					  </label>
					  <label class="col-sm-3 control-label" id="col3">
						<b>ขั้นตอนที่ 2</b><br>
						ส่งคำขอขึ้นสัมมนา
					  </label>
					  <label class="col-sm-3 control-label" id="col4">
						<b>ขั้นตอนที่ 3</b><br>
						ส่งเอกสารหลังการสัมมนา
					  </label>
					  <label class="col-sm-3 control-label" id="col5">
						<b>ขั้นตอนที่ 4</b><br>
						ดูผลการศึกษา
					  </label>
					</div>
				</div> <!--End Body-->
            </div> <!--End panel-default-->
        </div> <!--End Col-->
    </div> <!--End Row-->
</div> <!--End Widget-->

<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" data-widget='{"draggable": "false"}'>
                <div class="panel-heading">
                    <h2>ส่งเอกสารหลังขึ้นสัมมนา</h2>
                    <div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
                </div>
                <div class="panel-body">
					<div class="row">
					
					<form action="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."nisit_evaluation"?>" class="form-horizontal"> 
						<div class="form-group">
							<label class="col-sm-3 control-label">เอกสารประกอบการสัมมนา</label>
							<div class="col-sm-8">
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
												<input type="file" id="pos_presentation" name="...">
											</span>
											
										</span>
									</div>
								</div>
							</div>
						</div> <!--End presentation-->
						<div class="form-group">
							<label class="col-sm-3 control-label">เอกสารสรุปการสัมมนา</label>
							<div class="col-sm-8">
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
												<input type="file" id="pos_post_paper" name="...">
											</span>
											
										</span>
									</div>
								</div>
							</div>
						</div> <!--End post_paper-->
						<div class="form-group">
							<label class="col-sm-3 control-label">เอกสารต้นฉบับ</label>
							<div class="col-sm-8">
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
												<input type="file" id="pos_paper" name="...">
											</span>
											
										</span>
									</div>
								</div>
							</div>
						</div> <!--End paper-->
						
						<div class="row">
								  <div class="col-md-1"></div>
							  	<div class="col-md-3">
										<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
						   		</div>
									<div class="col-md-5"></div>
									<div class="col-md-2">
										<input type="hidden" name="st_id" id="st_id" value="<?php echo (isset($row->st_id)) ? $row->st_id : "";?>">
										<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก"> 

										
										
										<div class="alert alert-dismissable alert-success">
										<i class="ti ti-check"></i>&nbsp; <strong>Well done!</strong> You successfully read this important alert message.
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
										</div>
										
									</div>
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
						</div>
					</form>
					
					</div> <!--End Row-->
				</div> <!--End Body-->
            </div> <!--End panel-default-->
        </div> <!--End Col-->
    </div> <!--End Row-->
</div> <!--End Widget-->
<br>

<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h2>ประวัติการอัปโหลด</h2>
					<div class="panel-ctrls"></div>
				</div>
				<div class="panel-body no-padding">
					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">

						<tr>
								<th><center>ลำดับ</center></th>
								<th><center>ชื่อไฟล์</center></th>
								<th><center>วันที่</center></th>
								<th><center>แก้ไข</center></th>
								<th><center>ลบ</center></th>
								<th><center>ดาวน์โหลด</center></th>
						</tr>

						<tr>
								<td><center></center></td>
								<td><center></center></td>
								<td><center></center></td>
								<td>
									<center>
									<a href="" id="edits" name="edits">
									<img src="<?php echo base_url().$this->config->item('img_edit');?>">
									</a>
									</center>
								</td>
								<td>
									<center>
									<a href="" id="deletes" name="deletes">
									<img src="<?php echo base_url().$this->config->item('img_delete');?>">
									</a>
									</center>
								</td>
								<td>
									<center>
									<a class="btn btn-lg btn-primary-alt btn-label" href="#"><i class="ti ti-download"></i> Download</a>
									</center>
								</td>
							</tr>

					</table>
				</div>
			</div>
		</div>
	</div>
</div>
			<!-- Modal -->
				<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
								<h2 class="modal-title">กรุณาเลือกเอกสาร</h2>
							</div>
							<div class="panel-body">
								<form action="upload.php" class="dropzone"></form>
							</div><!-- Reupload -->
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
								<button type="button" class="btn btn-primary">บันทึก</button>
							</div>
						</div><!-- /.modal-content -->
					</div><!-- /.modal-dialog -->
				</div><!-- /.modal -->

<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/dropzone/dropzone.min.js"></script><!-- Dropzone Plugin -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/countdown/countdown.js"></script>