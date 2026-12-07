<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->

<style>
  #col1{
    color: #e6e6e6;
  }
  #col2{

  }
  #col3{
	color: #e6e6e6;
  }


</style>

<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
                <div class="panel-body">
					<div class="row">
					  <label class="col-sm-3 control-label" id="col1">
						<b>ขั้นตอนที่ 1</b><br>
						เสนอเรื่องสัมมนา
					  </label>
					  <label class="col-sm-3 control-label" id="col2">
						<b>ขั้นตอนที่ 2</b><br>
						ส่งเอกสารหลังการสัมมนา
					  </label>
					  <label class="col-sm-3 control-label" id="col3">
						<b>ขั้นตอนที่ 3</b><br>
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
            <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
                <div class="panel-heading">
                    <h2>ส่งเอกสารหลังขึ้นสัมมนา</h2>
                    <div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
                </div>
                <div class="panel-body">
					<div class="row">
					<!--Start form send paper-->

					<form action="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."c_test_upload2/upload_save"?>" class="form-horizontal" method="POST" enctype="multipart/form-data">
							<div class="form-group">
							<label class="col-sm-4 control-label">เอกสารประกอบการสัมมนา</label>
							<div class="col-md-6">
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
												<input type="file" id="pos_presentation" name="pos_presentation" value="">
											</span>
										</span>
									</div>
								</div>
							</div>
							</div>

						<!--End presentation-->

						<!--Standard Button SMS-->
						<div class="row">
								  <div class="col-md-1"></div>
							  	<div class="col-md-3">
										<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
						   		</div>
									<div class="col-md-5"></div>
									<div class="col-md-2">
										<input type="hidden" name="st_id" id="st_id" value="<?php echo (isset($row->st_id)) ? $row->st_id : "";?>">
										<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก">
									</div>
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
						</div>
						<!--End Button SMS-->
					</form>
					<!--End form paper-->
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
			<div class="panel panel-bluegray">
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


<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/dropzone/dropzone.min.js"></script><!-- Dropzone Plugin -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/countdown/countdown.js"></script>
