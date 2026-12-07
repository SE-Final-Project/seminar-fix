<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->
<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
                <div class="panel-heading">
					<div class="col-sm-8">
					<h2>หัวข้อสัมมนา</h2><br>
						<input type="text" class="form-control" id="focusedinput" placeholder="Default Input" style="width:500px;" >
					</div>
					<div class="col-sm-8">
					<h2>เกริ่นนำ</h2><br>
						<textarea name="message" rows="3" cols="50" style="width:500px;" placeholder = "เกริ่นนำก่อนขึ้นสัมมนา"></textarea>
					</div>
					<div class="col-sm-8">
					<h2>ส่งเอกสารสำหรับขึ้นสัมมนา</h2>
						<div class="options">
						</div>
					</div>
                </div>
                <div class="panel-body">
                    <form action="upload.php" class="dropzone"></form>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/dropzone/dropzone.min.js"></script>   	<!-- Dropzone Plugin -->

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
								<th>ลำดับ</th>
								<th><center>ชื่อไฟล์</center></th>
								<th><center>วันที่</center></th>
								<th><center>แก้ไข</center></th>
								<th><center>ลบ</center></th>
								<th><center>ดาวน์โหลด</center></th>
						</tr>
						<tr>
								<td>1</td>
								<td>Kitty.pdf</td>
								<td>2016-05-01</td>
								<td><center><a href=""><img src="<?php echo base_url().$this->config->item('img_edit');?>"></a></center></td>
								<td><center><a href=""><img src="<?php echo base_url().$this->config->item('img_delete');?>"></a></center></td>
								<td><center>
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
