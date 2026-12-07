<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/moment.min.js"></script>              			<!-- Moment.js for Date Range Picker -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<link href="<?php echo base_url();?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-select2/select2.min.js"></script> 
<script type="text/javascript">
var chk_time_fin = 0;
var chk_time_att = 0;
var old_att_time = "";
var old_fin_time = "";
$(document).ready(function () {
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
		showSeconds:true,
		showMeridian: false,
		
	});
	
	$("#attend_time").val(get_time());
	
	$('.datepicker-range').datepicker({todayHighlight: true});
	


	var std_acyear = "<?php echo isset($std_acyear)?$std_acyear:""; ?>";
	
	
	if(std_acyear!=""){
		var std_year = "<?php echo isset($std_year)?$std_year:""; ?>";
		get_std_year(std_year);
		if(std_year!=""){
			var std_group = "<?php echo isset($std_group)?$std_group:""; ?>";
			//console.log(std_group);
			get_std_group(std_year,std_group);
		}
		
	}
	
	$("#clear_add").click(function(){
		//$('#std_code').val("");
		$("#std_code").select2("val", "");
	});
});

function get_std_year(std_year=""){
	if($("#std_acyear").val()!=""){
			$.ajax({
				type: "POST",
				url: "<?php echo site_url($this->config->item("seps_folder")."attend/Attend_report/get_std_year_by_std_acyear");?>",
				data: {ac_year:$("#std_acyear").val()},
				dataType : "json",
				success : function(data){
					$("#std_year option").remove();
					$("#std_year").append('<option value="" selected>ชั้น</option>');
					for(var val in data){
						var select = "";
						if(std_year == data[val]['sy_id']){
							select = "selected";
						}
						$("#std_year").append('<option value="'+data[val]['sy_id']+'" '+select+'>'+data[val]['sy_th_abbr']+'</option>');
					}
				}
			});
		}else{
			$("#std_year option").remove();
			$("#std_year").append('<option value="" selected>ชั้น</option>');
			$("#std_group option").remove();
			$("#std_group").append('<option value="" selected>ห้อง</option>');
		}
}

function get_std_group(std_year="",std_group=""){
	if($("#std_year").val()!=""){
		std_year = $("#std_year").val();
	}
	if($("#std_year").val()!="" || std_year!=""){
			$.ajax({
				type: "POST",
				url: "<?php echo site_url($this->config->item("seps_folder")."attend/Attend_report/get_std_group_by_std_year");?>",
				data: {syId:std_year},
				dataType : "json",
				success : function(data){
					$("#std_group option").remove();
					$("#std_group").append('<option value="" selected>ห้อง</option>');
					for(var val in data){
						var select = "";
						//console.log(data[val]['sg_name']);
						if(std_group == data[val]['sg_name']){
							select = "selected";
							
						}
						$("#std_group").append('<option value="'+data[val]['sg_name']+'" '+select+'>'+data[val]['sg_name']+'</option>');
					}
				}
			});
		}else{
			$("#std_group option").remove();
			$("#std_group").append('<option value="" selected>ห้อง</option>');
		}
}




function chk_confirm(asch_id="",fsch_id=""){
	$('#myModalDel').modal('show');
	$("#messenge_title").html("ลบ");
	$("#messenge").html("ต้องการลบหรือไม่");
	$("#manage_type").val("del");
	$("#asch_id").val(asch_id);
	$("#fsch_id").val(fsch_id);
}

function chk_confirm_edit(as_id="",asch_date="",asch_id="",fsch_id=""){
	$('#myModal_edit').modal('show');
	$("#manage_type").val("edit");
	$("#asch_date").val(asch_date);
	$("#date_edit").html($("#asch_date_"+asch_id).html());
	$("#attend_time_edit").val($("#asch_time_"+asch_id).html());
	$("#finish_time_edit").val($("#fsch_time_"+fsch_id).html());
	$("#std_code_edit").html($("#std_code_"+asch_id).val()+" "+$("#std_name_"+asch_id).html());
	$("#asch_id").val(asch_id);
	$("#fsch_id").val(fsch_id);
	old_att_time = $("#attend_time_edit").val();
	old_fin_time = $("#finish_time_edit").val();
	if(asch_id != ""){
		var atran = $("#asch_tran_"+asch_id).val();
	}else{
		var atran = "";
	}
	if(fsch_id != ""){
		var ftran = $("#fsch_tran_"+fsch_id).val();
	}else{
		var ftran = "";
	}
	if(as_id > 2){
		$('#attend_time_edit').prop('disabled', true);
		$('#finish_time_edit').prop('disabled', true);
		//$('#as_id_edit').prop('disabled', true);
		$('#asch_tran_edit').prop('disabled', true);
		$('#fsch_tran_edit').prop('disabled', true);
		$('#sta_edit_'+as_id).prop('selected', true);
		$('#ftran'+ftran).prop('selected', true);
		$('#atran'+atran).prop('selected', true);
		chk_time_att = 0;
		chk_time_fin = 0;
	}else{
		$('#attend_time_edit').prop('disabled', false);
		chk_time_att = 1;
		if(fsch_id == ""){
			$('#finish_time_edit').prop('disabled', true);
			$('#fsch_tran_edit').prop('disabled', true);
			chk_time_fin = 0;
		}else{
			$('#finish_time_edit').prop('disabled', false);
			$('#fsch_tran_edit').prop('disabled', false);
			$('#ftran'+ftran).prop('selected', true);
			chk_time_fin = 1;
		}
		$('#atran'+atran).prop('selected', true);
		$('#sta_edit_'+as_id).prop('selected', true);
		//$('#as_id_edit').prop('disabled', false);
		$('#asch_tran_edit').prop('disabled', false);
		
	}
}
function manage_attend(){
	$('#myModalDel').modal('hide');
	$('#myModal_edit').modal('hide');
	var ajax_url = "";
	var asch_time = "";
	var fsch_time = "";
	asch_id = $("#asch_id").val();
	fsch_id = $("#fsch_id").val();
	asch_date = $("#asch_date").val();
	asch_tran = $("#asch_tran_edit").val();
	fsch_tran = $("#fsch_tran_edit").val();
	as_id = $("#as_id_edit").val();
	if($("#manage_type").val()=="del"){
		ajax_url = "<?php echo site_url($this->config->item("seps_folder")."attend/Attend_manage/delete_attend");?>";
	}else{
		ajax_url = "<?php echo site_url($this->config->item("seps_folder")."attend/Attend_manage/update_time_attend");?>";
		
		if(chk_time_att==1){
			asch_time = $("#attend_time_edit").val();
		}else{
			asch_time = "";
		}
		if(chk_time_fin==1){
			fsch_time = $("#finish_time_edit").val();
		}else{
			fsch_time = "";
		}
	}
	//alert($("#attend_time_edit").val());
	//alert($("#finish_time_edit").val());
	$.ajax({
		type: "POST",
		url: ajax_url,
		data: {asch_date:asch_date,
				asch_id:asch_id,
				fsch_id:fsch_id,
				asch_time:asch_time,
				asch_datetime:$("#attend_time_edit").val(),
				fsch_time:fsch_time,
				fsch_datetime:$("#finish_time_edit").val(),
				as_id:as_id,
				asch_tran:asch_tran,
				fsch_tran:fsch_tran
		},
		dataType : "json",
		success : function(data){
			
			console.log(data);
			// if(data == "delete"){
				// $("#btn_del_"+$("#asch_id").val()).remove();
			// }
			if(data == "delete"){
				$('#example').DataTable().destroy();
					var mytable = $('#example').DataTable({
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
					if(data == "delete"){
						mytable.rows("#btn_del_"+$("#asch_id").val()).remove(); 
						mytable.draw();
					}
					$("td:nth-child(1)").attr("width","5%");
					$("td:nth-child(2)").attr("width","10%");
					$("td:nth-child(3)").attr("width","20%");
					$("td:nth-child(4)").attr("width","10%");
					$("td:nth-child(5)").attr("width","7%");
					$("td:nth-child(6)").attr("width","15%");
					$("td:nth-child(7)").attr("width","10%");
					$("td:nth-child(8)").attr("width","10%"); 
					$("td:nth-child(9)").attr("width","10%"); 
			}
			
			$("#form_search").submit();
		}
	});
	
}

function submit(){
		var att_type = "";
		var ss_date = $("#ss_date").val();
		
		alert(ss_date);
		//alert($("#type_attend").prop("disabled"));
		// if ($("#type_attend").prop("disabled") == true) {
			// att_type = 1;
		// } else {
			// $("input[name='asch_datetime']:selected").click(function() {
				// att_type = $(this).val();
				// alert(att_type);
			// });
		// }
		post("<?php echo site_url('sam/attend/attend_manage/asch_manage'); ?>",{"ss_date" : ss_date});
}

function checkTime(i) {
    if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}

function get_time(){
    var time = new Date();
	var i = checkTime(time.getMinutes());
	var s = checkTime(time.getSeconds());
	var fullTime = time.getHours()+":"+i+":"+s;
    return fullTime;
}



function chk_select_status(){
	//alert($('#as_id').val());
	var as_id = $('#as_id').val()
	if(as_id <= 2){
		$("input[name=att_type]").attr('disabled', false);
		$("#attend_time").attr('disabled', false);
		$("#attend_time").val(get_time());
		$("#asch_tran").attr('disabled', false);
		$("#tran_default").val('');
		$("#tran_default").attr('selected', false);
		
	}else{
		$("input[name=att_type]").attr('disabled', true);
		$("input[name=att_type]").attr('checked', false);
		$("#attend_time").attr('disabled', true);
		$("#attend_time").val('00:00:00');
		$("#asch_tran").attr('disabled', true);
		$("#tran_default").val(0);
		$("#tran_default").attr('selected', true);
	}
}

function chk_att_type(){
	if($("input[name=att_type]:checked").val()=='finish'){
		$("#as_id").attr('disabled', true);
		$("#as_default").val(0);
		$("#as_default").attr('selected', true);
		
	}else{
		$("#as_id").attr('disabled', false);
		$("#as_default").val('');
		$("#as_default").attr('selected', false);
		
	}
}
function chk_select_status_edit(){
	//alert($('#as_id').val());
	var as_id = $('#as_id_edit').val()
	
	if(as_id <= 2){
		$("#attend_time_edit").attr('disabled', false);
		$("#finish_time_edit").attr('disabled', false);
		$("#attend_time_edit").val(old_att_time);
		$("#finish_time_edit").val(old_fin_time);
		$("#asch_tran_edit").attr('disabled', false);
		$("#fsch_tran_edit").attr('disabled', false);
		$("#tran_default_edit").val('');
		$("#tran_default_edit").attr('selected', false);
		
	}else{
		$("#attend_time_edit").attr('disabled', true);
		$("#finish_time_edit").attr('disabled', true);
		$("#attend_time_edit").val('00:00:00');
		$("#finish_time_edit").val('00:00:00');
		$("#asch_tran_edit").attr('disabled', true);
		$("#fsch_tran_edit").attr('disabled', true);
		$("#tran_default_edit").val(0);
		$("#tran_default_edit").attr('selected', true);
	}
}

function chk_att_type_edit(){
	if($("input[name=att_type_edit]:checked").val()=='finish'){
		$("#as_id_edit").attr('disabled', true);
		$("#as_default_edit").val(0);
		$("#as_default_edit").attr('selected', true);
		
	}else{
		$("#as_id_edit").attr('disabled', false);
		$("#as_default_edit").val('');
		$("#as_default_edit").attr('selected', false);
		
	}
}

	function get_date(selected=''){
		var url = "<?php echo site_url('sam/attend/Attend_manage/get_date_latest_year1')?>";
		$.post(url, {selected:selected }, function( data,status,xhr ) {
			// console.log(data)
			datajson = JSON.parse(data);
			$('#year').html(datajson.dropdown_coAcY);		
		});
		// console.log('sfdsdf');
	}



</script>
<head>
    <link rel="stylesheet" type="text/css" media="screen"
     href="<?php echo base_url();?>assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
<style>

.bootstrap-timepicker-widget.dropdown-menu {
    z-index: 3500 !important;
}

#std_code_edit {
	text-align:left;
}
#date_edit {
	text-align:left;
}

</style>
</head>

<!-- ......................................................................................................... -->

<div class="container-fluid">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>ค้นหาวันที่สัมมนา</h2>
			</div>
			<div class="panel-body">
				<form class="form-horizontal">
					<div class="form-group">
						<label class="col-md-3 control-label">วันที่สัมมนา</label>
						<div class="col-md-4" id="year">
							<select class="col-md-4 form-control" name="asch_datetime" id="asch_datetime">
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<a style="float:right;" class="btn btn-social btn-google btn_iserl tooltips" id="add" onclick="submit()">ค้นหา</a>
					</div>
				</form>
			</div>

		</div>
	</div>
</div>
<div class="container-fluid">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>รายชื่อนิสิต</h2>
				<div style="float:right;">
						<div  class="panel-ctrls"></div>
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
							<th style="text-align:center;" width="10%">เวลา</th>
							<th style="text-align:center;" width="8%">สถานะ</th>
							<th style="text-align:center;" width="10%">ดำเนินการ</th>
						</tr>
					</thead>
				<tbody id="table_body">
					<?php //pre($rs_attend);
					
					if(!empty($rs_attend)){ 
					
						$i = 1;
						foreach($rs_attend as $row){?>
							<tr id="btn_del_<?php echo $row->asch_id;?>">
							<input type="hidden" id="std_code_<?php echo $row->asch_id;?>" value="<?php echo $row->ps_code;?>">
							<td align="center"><?php echo $i;?></td>
							<td><?php echo $row->ps_code;?></td>
							<td id="std_name_<?php echo $row->asch_id;?>"><?php echo $row->ps_name;?></td>
				    <!--วันที่-->	<td id="asch_date_<?php echo $row->asch_id;?>"><?php echo abbreDate2($row->asch_date);?></td>
								<?php if($row->as_id <= 2){
										if(!empty($row->asch_time)){
											$asch_time = $row->asch_time;
										}else{
											$asch_time = "-"; 
										}
									}else{
										$asch_time = "-";
									}
								?>
				   <!--เวลาเข้า-->	<td id="asch_time_<?php echo $row->asch_id;?>"><?php echo $asch_time;?></td>
								<?php 
								// if($row->as_id <= 2){
										// if(!empty($row->fsch_time)){
											// $fsch_time = $row->fsch_time;
										// }else{
											// $fsch_time = "--:--:--"; 
										// }
									// }else{
										// $fsch_time = "--:--:--"; 
									// }
								?>
				   <!--สถานะ-->	<td><?php echo $row->as_th;?></td>
							<td align="center">
								<a onclick="chk_confirm(<?php //echo $row->asch_id; ?>,<?php//echo $row->fsch_id; ?>)" class="btn btn-success btn_iserl tooltips" title="คลิกปุ่มเพื่อบันทึกข้อมูล"><span>บันทึก</span></a>
							</td>
							</tr>
					<?php 		$i++;
							}
						} 
					?>
				</tbody>
			</table>
			</div>
		</div>
	</div>
</div>

