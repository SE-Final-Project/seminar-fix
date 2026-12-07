<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/moment.min.js"></script>              			<!-- Moment.js for Date Range Picker -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/daterangepicker.js"></script>
<link href="<?php echo base_url();?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-select2/select2.min.js"></script> 
<script type="text/javascript">
$(document).ready(function () {
	$('#example').DataTable().destroy();
	$('#example').DataTable({
		"pageLength": 10,
		"paging": true,
		"lengthChange": false,
		"searching": false,
		"language": {
			"lengthMenu": "_MENU_",
			"zeroRecords": "ไม่พบรายการ",
			"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
			"infoEmpty": "ไม่พบรายการ",
			"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
			"paginate": {
			  "next": "หน้าต่อไป",
			  "previous": "ก่อนหน้า"
			}
		}
	});
	
	
	$(".pp_timepicker").timepicker({
		minuteStep: 1,
		showInputs: false,
		disableFocus: true,
		showSeconds:true,
		showMeridian: false,
		
	});
	
	$('.datepicker-range').datepicker({todayHighlight: true});
	$('#datepicker_edit').datepicker();
	
});

function insert(){
	$.ajax({
			type: "POST",
			url: "<?php echo site_url($this->config->item("sms_folder").'attend/Attend_late_time/alt_insert');?>",
			data: {
				alt_date:$('#datepicker').val(),
				alt_time:$('#alt_time').val(),
				alt_comment:$('#alt_comment').val()
			},
			dataType : "json",
			success : function(data){
				location.reload();
			}
			
	});
}

function del_time(alt_id){
	$('#myModalDel').modal('show');
	$.ajax({
			type: "POST",
			url: "<?php echo site_url($this->config->item("sms_folder").'attend/Attend_late_time/alt_del');?>",
			data: {
				alt_id:alt_id
			},
			dataType : "json",
			success : function(data){
				location.reload();
			}
			
	});
	
}

function edit_time(alt_id){
	$('#myModal_edit').modal('show');
	if(alt_id==1){
		$('#datepicker_edit').prop("disabled",true);
		$('#alt_comment_edit').prop("disabled",true);
		$('#datepicker_edit').val("");
	}else{
		$('#datepicker_edit').prop("disabled",false);
		$('#alt_comment_edit').prop("disabled",false);
	}
	$.ajax({
		type: "POST",
		url: "<?php echo site_url($this->config->item("sms_folder").'attend/Attend_late_time/get_late_by_key');?>",
		data: {
			alt_id:alt_id
		},
		dataType : "json",
		success : function(data){
			$('#alt_id_edit').val(data['alt_id'])
			$('#datepicker_edit').val(data['alt_date']);
			$('#alt_time_edit').val(data['alt_time']);
			$('#alt_comment_edit').val(data['alt_comment']);
			
		}
		
	});
	
}

function edit_submit(){
	
	
	$.ajax({
		type: "POST",
		url: "<?php echo site_url($this->config->item("sms_folder").'attend/Attend_late_time/update_late_time');?>",
		data: {
			alt_id:$('#alt_id_edit').val(),
			alt_date:$('#datepicker_edit').val(),
			alt_time:$('#alt_time_edit').val(),
			alt_comment:$('#alt_comment_edit').val()
		},
		dataType : "json",
		success : function(data){
			location.reload();
			
		}
		
	});
	$('#myModal_edit').modal('hide');
}

</script>
<head>
    <link rel="stylesheet" type="text/css" media="screen"
     href="<?php echo base_url();?>assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
<style>

.bootstrap-timepicker-widget.dropdown-menu {
    z-index: 3500 !important;
}

#datepicker_edit {
    z-index: 3600 !important;
}
</style>
</head>

<!-- ......................................................................................................... -->


<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>เพิ่มเวลา</h2>
			</div>
			<div class="panel-body">
				<form class="form-horizontal" >
				<div class="form-group">
					<label class="col-md-3 control-label">วันที่</label>
					<div class="col-md-4">
						<div class="input-group datepicker" data-date-language="th-th">
							<input type="text" class="col-md-4 form-control" id="datepicker" name="alt_date" value="<?php echo getNowDateBuddish('/'); ?>" data-date-language="th-th" data-date-format="dd/mm/yyyy" />
						</div>
					</div>
				</div>
				
				<div id="time_attend" class="form-group">
					<label class="col-md-3 control-label">เวลา</label>
					<center>
					<div class="col-md-1">
							<input type='text' name="alt_time" id="alt_time"  class="form-control pp_timepicker" />
					</div>
					</center>
				</div>
				
				<div class="form-group">
					<label class="col-md-3 control-label">รายละเอียด</label>
					
					<div class="col-md-2">
							<textarea name="alt_comment" id="alt_comment" placeholder="รายละเอียด" class="form-control" ></textarea>
					</div>
					
				</div>
				
				<div class="col-md-12" >
					<input type="reset" class="btn btn-inverse btn_iserl tooltips" id="clear_add" name="clear_add" value="เคลียร์" />
					<a style="float:right;" class="btn btn-success btn_iserl tooltips"  id="add" onclick="insert()">บันทึก</a>
				</div>
				</form>
			</div>
			
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>รายการเวลาสาย <span id="std_count"><?php echo count($rs_late); ?></span> รายการ</h2>
				<div style="float:right;">
						<div  class="panel-ctrls"></div>
				</div>
			</div>
			<div class="panel-body">
			<table id="example" class="table table-striped table-bordered no-footer table-hover" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th style="text-align:center;" width = "10%">ลำดับ</th>
						<th style="text-align:center;" width = "25%">วันที</th>
						<th style="text-align:center;" width = "25%">เวลา</th>
						<th style="text-align:center;" width = "25%">หมายเหตุ</th>
						<th style="text-align:center;" width = "15%">เครื่องมือ</th>
					</tr>
				</thead>
				<tbody id="table_body">
					<?php if(!empty($rs_late)){ 
							$i = 1;
							foreach($rs_late as $row){ ?>
								<tr>
									<td align="center"><?php echo $i;?></td>
									<td align="center"><?php echo isset($row->alt_date)?abbreDate2($row->alt_date):"-";?></td>
									<td align="center"><?php echo $row->alt_time;?></td>
									<td align="center"><?php echo $row->alt_comment;?></td>
									<td align="center">
										<a onclick="edit_time(<?php echo $row->alt_id;?>);" class="btn btn-warning btn_check_iserl tooltips ti ti-pencil" ></a>
										<a onclick="del_time(<?php echo $row->alt_id;?>);" class="btn btn_delete btn-danger btn_check_iserl tooltips ti ti-close" <?php echo ($row->alt_id==1)?"disabled":"";?>></a>
									</td>
								</tr>
					<?php 
							$i++;
							}
						}
					?>
				</tbody>
			</table>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid">
	<div class="modal fade" id="myModalDel" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<label class="modal-title" id="messenge_title">ลบ</label>
				</div>
				
			
				<div class="modal-body">
				
				<input type="hidden"  name="alt_id" id="alt_id" value="">
				<center id="messenge">ต้องการลบหรือไม่</center>
				
				
				</div>
				<div class="modal-footer">
				<button onclick="manage_attend()" class="btn btn-warning">ยืนยัน</button>
				<button type="button" class="btn btn-inverse pull-left" data-dismiss="modal" style="width: 62px;">ยกเลิก</button>
				</div>
				
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
</div>
<input type="hidden"  name="manage_type" id="manage_type" value="">
<div class="container-fluid">
	<div class="modal fade" id="myModal_edit" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<label class="modal-title" id="messenge_title">แก้ไข</label>
				</div>
				<div class="modal-body">
					<form class="form-horizontal" >
						<input type="hidden"  name="alt_id_edit" id="alt_id_edit" value="">
						<div class="form-group">
							<label class="col-md-3 control-label">วันที่</label>
							<div class="col-md-4">
								<div class="input-group datepicker" data-date-language="th-th">
									<input type="text" class="col-md-4 form-control" id="datepicker_edit" name="alt_date_edit" value="" data-date-language="th-th" data-date-format="dd/mm/yyyy" />
								</div>
							</div>
						</div>
						
						<div class="form-group">
							<label class="col-md-3 control-label">เวลา </label>
							<div class="col-md-2">
									<input type='text' name="alt_time_edit" id="alt_time_edit"  class="form-control pp_timepicker" />
							</div>
						</div>
						
						<div class="form-group">
							<label class="col-md-3 control-label">รายละเอียด</label>
							
							<div class="col-md-4">
									<textarea name="alt_comment_edit" id="alt_comment_edit" placeholder="รายละเอียด" value="" class="form-control" ></textarea>
							</div>
							
						</div>
					</form>
				</div>
				<div class="modal-footer">
				<button onclick="edit_submit()"class="btn btn-warning">ยืนยัน</button>
				<button type="button" class="btn btn-inverse pull-left" data-dismiss="modal" style="width: 62px;">ยกเลิก</button>
				</div>
				
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
</div>
