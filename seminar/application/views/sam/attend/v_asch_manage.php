<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/form-daterangepicker/moment.min.js"></script> <!-- Moment.js for Date Range Picker -->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/form-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<link href="<?php echo base_url(); ?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/form-select2/select2.min.js"></script>
<script type="text/javascript">
	var chk_time_fin = 0;
	var chk_time_att = 0;
	var old_att_time = "";
	var old_fin_time = "";
	$(document).ready(function() {
		get_date();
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

		$("#std_code").select2();
		//$('#asch_datetime').datetimepicker();

		$(".pp_timepicker").timepicker({
			minuteStep: 1,
			showInputs: false,
			disableFocus: true,
			showSeconds: true,
			showMeridian: false,

		});

		// $("#attend_time").val(get_time());

		$('.datepicker-range').datepicker({
			todayHighlight: true
		});



		var std_acyear = "<?php echo isset($std_acyear) ? $std_acyear : ""; ?>";


		if (std_acyear != "") {
			var std_year = "<?php echo isset($std_year) ? $std_year : ""; ?>";
			get_std_year(std_year);
			if (std_year != "") {
				var std_group = "<?php echo isset($std_group) ? $std_group : ""; ?>";
				//console.log(std_group);
				get_std_group(std_year, std_group);
			}

		}

		$("#clear_add").click(function() {
			//$('#std_code').val("");
			$("#std_code").select2("val", "");
		});

	});

	function get_date(selected = '') {
		var url = "<?php echo site_url( 'sam/attend/Attend_manage/get_date_latest_year') ?>";
		$.post(url, {
			selected: selected
		}, function(data, status, xhr) {

			datajson = JSON.parse(data);
			// console.log(datajson)
			$('#year').html(datajson.dropdown_coAcY);

		});
	}
	

	function get_attend_detail_by_date() {
		console.log($("#ss_date").val());
		var url = "<?php echo site_url( 'sam/attend/Attend_manage/get_attend_detail_by_date') ?>";
		$.post(url, {
			asch_datetime: $("#ss_date").val()
		}, function(data) {
			var tb_data = ''
			datajson = JSON.parse(data);
			// console.log(datajson)
			$.each(datajson, function(index, value) {
				tb_data += '<tr>'
				tb_data += '<td style="text-align:center;">' + (index + 1) + '</td>'
				tb_data += '<td style="text-align:center;">' + value.ps_code + '</td>'
				tb_data += '<td>' + value.ps_name + '</td>'
				tb_data += '<td style="text-align:center;">' + fullDateTH3(value.DATE_ash)+ '</td>'
				tb_data += '<td style="text-align:center;"><center><select id="' + value.asch_id + '">'
				tb_data += value.asch_as_id == 1 ? '<option selected value="1">มาเรียน</option>' : '<option value="1">มาเรียน</option>'
				tb_data += value.asch_as_id == 2 ? '<option selected value="2">มาสาย</option>' : '<option  value="2">มาสาย</option>'
				tb_data += value.asch_as_id == 3 ? '<option selected value="3">ลาป่วย</option>' : '<option value="3">ลาป่วย</option>'
				tb_data += value.asch_as_id == 4 ? '<option selected value="4">ลากิจ</option>' : '<option value="4">ลากิจ</option>'
				tb_data += value.asch_as_id == 5 ? '<option selected value="5">ขาด</option>' : '<option value="5">ขาด</option>'
				tb_data += '</select></center>  <span  id="'+value.ps_code+'"></span> </td>'
				tb_data += '<td style="text-align:center;" ><center><button class="btn btn-success btn_iserl tooltips" onclick="update_status(' + value.asch_id + ','+value.ps_code+')" title="คลิกปุ่มเพื่อบันทึกข้อมูล" >'
				tb_data += '<span>บันทึก</span></button> </center> </td>'
				tb_data += '</tr>'
			})
			$("#table_body").html(tb_data)

		});
	}

	function update_status(asch_id,ps_code) {
		var url = "<?php echo site_url( 'sam/attend/Attend_manage/update_status') ?>";
		// var xmlhttp = newXmlHttp();
		$.post(url, {
			asch_id:asch_id,
			asch_as_id: $("#"+asch_id).val()
		}, function(data) {
			
			// xmlhttp.open("POST", url, false);
			// xmlhttp.send(null);
			// xmlhttp.responseText;
			// new PNotify({
				// title: 'บันทึกสำเร็จ',
				// text: 'การบันทึกสำเร็จ ข้อมูลถูกบันทึกลงฐานข้อมูล',
				// type: 'success',
				// icon: 'ti ti-check',
				// styling: 'fontawesome'
			// });
			document.getElementById(ps_code).innerHTML = "<font color='blue'>&nbsp;บันทึกสำเร็จ</font>";
			
		
		});
	}


	function get_std_year(std_year = "") {
		if ($("#std_acyear").val() != "") {
			$.ajax({
				type: "POST",
				url: "<?php echo site_url( "sam/attend/Attend_report/get_std_year_by_std_acyear"); ?>",
				data: {
					ac_year: $("#std_acyear").val()
				},
				dataType: "json",
				success: function(data) {
					$("#std_year option").remove();
					$("#std_year").append('<option value="" selected>ชั้น</option>');
					for (var val in data) {
						var select = "";
						if (std_year == data[val]['sy_id']) {
							select = "selected";
						}
						$("#std_year").append('<option value="' + data[val]['sy_id'] + '" ' + select + '>' + data[val]['sy_th_abbr'] + '</option>');
					}
				}
			});
		} else {
			$("#std_year option").remove();
			$("#std_year").append('<option value="" selected>ชั้น</option>');
			$("#std_group option").remove();
			$("#std_group").append('<option value="" selected>ห้อง</option>');
		}
	}
	
	function fullDateTH3(asch_date) {
		var date = new Date(asch_date);
		var dd=date.getDay()+1;
		var mm=date.getMonth()+1;
		var yy=date.getFullYear();

		if (dd == '01') {
			dd = '1';
		} else if (dd == '02') {
			dd = '2';
		} else if (dd == '03') {
			dd = '3';
		} else if (dd == '04') {
			dd = '4';
		} else if (dd == '05') {
			dd = '5';
		} else if (dd == '06') {
			dd = '6';
		} else if (dd == '07') {
			dd = '7';
		} else if (dd == '08') {
			dd = '8';
		} else if (dd == '09') {
			dd = '9';
		}

		if (mm == '01') {
			mm = 'มกราคม';
		} else if (mm == '02') {
			mm = 'กุมภาพันธ์';
		} else if (mm == '03') {
			mm = 'มีนาคม';
		} else if (mm == '04') {
			mm = 'เมษายน';
		} else if (mm == '05') {
			mm = 'พฤษภาคม';
		} else if (mm == '06') {
			mm = 'มิถุนายน';
		} else if (mm == '07') {
			mm = 'กรกฎาคม';
		} else if (mm == '08') {
			mm = 'สิงหาคม';
		} else if (mm == '09') {
			mm = 'กันยายน';
		} else if (mm == '10') {
			mm = 'ตุลาคม';
		} else if (mm == '11') {
			mm = 'พฤศจิกายน';
		} else if (mm == '12') {
			mm = 'ธันวาคม';
		}
		yy += 543;
		return dd+' '+mm+' พ.ศ. '+yy;
	}

	function submit() {
		var att_type = "";
		var as_id = $("#as_id").val();
		//alert($("#type_attend").prop("disabled"));
		if ($("#type_attend").prop("disabled") == true) {
			att_type = 1;
		} else {
			$("input[name=att_type]:checked").each(function() {
				att_type = $(this).val();
				//alert(att_type);
			});
		}

		$.ajax({
			type: "POST",
			url: "<?php echo site_url($this->config->item("seps_folder") . 'attend/attend_manage/asch_manage'); ?>",
			data: {
				std_code: $("#std_code").val(),
				att_type: att_type,
				asch_datetime: $("#datepicker").val(),
				attend_time: $("#attend_time").val(),
				as_id: $("#as_id").val(),
				asch_tran: $("#asch_tran").val()
			},
			dataType: "json",
			success: function(data) {
				$("#start_date").val($("#datepicker").val());
				$("#end_date").val($("#datepicker").val());
				$("#form_search").submit();
			}

		});
	}


	

	

	
</script>

<head>
	<link rel="stylesheet" type="text/css" media="screen" href="<?php echo base_url(); ?>assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
	<style>
		.bootstrap-timepicker-widget.dropdown-menu {
			z-index: 3500 !important;
		}

		#std_code_edit {
			text-align: left;
		}

		#date_edit {
			text-align: left;
		}
	</style>
</head>

<!-- ......................................................................................................... -->




<div class="col-md-12">
	<div class="panel panel-default" data-widget='{"draggable": "false"}'>
		<div class="panel-heading panel_heading_iserl">
			<h2>ค้นหาสถานะนิสิต</h2>
		</div>
		<div class="panel-body">
			<form class="form-horizontal">
				<div class="form-group">
					<label class="col-md-3 control-label">วันที่</label>
					<div class="col-md-4" id="year">
						<select class="col-md-4 form-control" name="asch_datetime" id="asch_datetime">
						</select>
					</div>
				</div>

				<div class="col-md-12">
					<a style="float:right;" class="btn btn-social btn-google btn_iserl tooltips " id="add" onclick="get_attend_detail_by_date()">ค้นหา</a>
				</div>
			</form>
		</div>

	</div>
</div>
</div>

<div class="container-fluid">
	<div class="col-md-12	">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>รายชื่อนิสิต</h2>
				<div style="float:right;">
					<div class="panel-ctrls"></div>
				</div>
			</div>
			<div class="panel-body">
				<table id="" class="table table-striped table-bordered no-footer table-hover" cellspacing="0" width="100%">
					<thead>
						<tr>
							<th style="text-align:center;" width="5%">ลำดับ</th>
							<th style="text-align:center;" width="8%">รหัสประจำตัว</th>
							<th style="text-align:center;" width="20%">ชื่อ-สกุล</th>
							<th style="text-align:center;" width="10%">วันที่</th>
							<th style="text-align:center;" width="8%">สถานะ</th>
							<th style="text-align:center;" width="10%">ดำเนินการ</th>
						</tr>
					</thead>
					<tbody id="table_body">
						
					</tbody>
				</table>
			</div>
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

					<input type="hidden" name="asch_id" id="asch_id" value="">
					<input type="hidden" name="fsch_id" id="fsch_id" value="">
					<input type="hidden" name="asch_date" id="asch_date" value="">
					<input type="hidden" name="fsch_date" id="fsch_date" value="">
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
<input type="hidden" name="manage_type" id="manage_type" value="">
<div class="container-fluid">
	<div class="modal fade" id="myModal_edit" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<label class="modal-title" id="messenge_title">แก้ไข</label>
				</div>


				<div class="modal-body">
					<form class="form-horizontal">
						<input type="hidden" name="asch_id" id="asch_id" value="">
						<input type="hidden" name="fsch_id" id="fsch_id" value="">
						<input type="hidden" name="asch_date" id="asch_date" value="">
						<input type="hidden" name="fsch_date" id="fsch_date" value="">

						<div class="form-group">
							<label class="col-md-3 control-label">เลขประจำตัว/ชื่อนักเรียน</label>
							<div class="pull-left col-md-9" id="div_ac_name_edit">

								<label id="std_code_edit" class="pull-left control-label"></label>
							</div>

						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">วันที่</label>
							<div class="col-md-8">
								<label id="date_edit" class="col-md-8 control-label"></label>
							</div>
						</div>

						<div class="form-group">
							<label class="col-md-3 control-label">เวลา เข้า</label>
							<div class="col-md-2">
								<input type='text' name="attend_time_edit" id="attend_time_edit" class="form-control pp_timepicker" />
							</div>
							<label class="col-md-1 control-label">ออก</label>
							<div class="col-md-2">
								<input type='text' name="finish_time_edit" id="finish_time_edit" class="form-control pp_timepicker" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">สถานะ</label>
							<center>
								<div class="col-md-2" id="div_ac_name">
									<select id="as_id_edit" name="as_id_edit" onchange="chk_select_status_edit()" class="form-control col-md-12">
										<option value="">-----เลือก-----</option>
										<?php foreach ($rs_sta as $val) {
											?>
											<option id="sta_edit_<?php echo $val->as_id; ?>" value="<?php echo $val->as_id; ?>"><?php echo $val->as_th; ?></option>
										<?php } ?>
									</select>
								</div>
							</center>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">การเดินทาง มา </label>
							<center>
								<div class="col-md-2" id="div_atrans">
									<select id="asch_tran_edit" name="asch_tran_edit" class="form-control col-md-12">
										<option id="atran0" value="">-----เลือก-----</option>
										<option id="atran1" value="1">รถโรงเรียน</option>
										<option id="atran2" value="2">รถส่วนตัว</option>
									</select>
								</div>
							</center>
							<label class="col-md-1 control-label"> กลับ </label>
							<center>
								<div class="col-md-2" id="div_ftrans">
									<select id="fsch_tran_edit" name="fsch_tran_edit" class="form-control col-md-12">
										<option id="ftran0" value="">-----เลือก-----</option>
										<option id="ftran1" value="1">รถโรงเรียน</option>
										<option id="ftran2" value="2">รถส่วนตัว</option>
									</select>
								</div>
							</center>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button onclick="manage_attend()" class="btn btn-warning">ยืนยัน</button>
					<button type="button" class="btn btn-inverse pull-left" data-dismiss="modal" style="width: 62px;">ยกเลิก</button>
				</div>

			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
</div>