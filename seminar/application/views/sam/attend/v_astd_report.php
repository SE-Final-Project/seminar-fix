<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/moment.min.js"></script>              			<!-- Moment.js for Date Range Picker -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
$(document).ready(function () {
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
</script>
<!-- ......................................................................................................... -->


<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>ค้นหารายชื่อนักเรียนเช็คชื่อเข้าโรงเรียน</h2>
			</div>
			<div class="panel-body">
				<form class="form-horizontal" method="POST" action="<?php echo site_url($this->config->item("seps_folder").'attend/attend_student/astd_report');?>" name="myform" id="myform">
				<div class="row" >
					<br>

						<div class="col-md-2">
						</div>
						<div class="col-md-4">
							
							<div class="input-daterange input-group datepicker-range" data-date-language="th-th">
								<span class="input-group-addon">วันที่</span>
								<input type="text" class="input-small form-control" value="<?php echo isset($start_date)?splitDateDb3($start_date,"/"):getNowDateBuddish('/'); ?>" id="start_date" name="start_date"  />
								<span class="input-group-addon">ถึง</span>
								<input type="text" class="input-small form-control" value="<?php echo isset($end_date)?splitDateDb3($end_date,"/"):getNowDateBuddish('/'); ?>" id="end_date" name="end_date"  />
							</div>
						</div>
						<!--<div class="col-md-5">
							<div class="col-md-3">
								<select id="std_acyear" name="std_acyear" class="form-control" onchange="get_std_year();">
									<option value="" selected>ปีการศึกษา</option>
								<?php foreach($rs_acyear as $val){ 
										$select = "";
										if(!empty($std_acyear)){
											if($val->sg_ac_year == $std_acyear){
												$select = "selected";
											}
										}
								?>
									<option value="<?php echo $val->sg_ac_year; ?>" <?php echo $select; ?>><?php echo $val->sg_ac_year; ?></option>
								<?php } ?>
								</select>
							</div>
							<div class="col-md-2">
								<select id="std_year" name="std_year" class="form-control" onchange="get_std_group();">
									<option value="" selected>ชั้น</option>
								
								</select>
							</div>
							<div class="col-md-2">
								<select id="std_group" name="std_group" class="form-control">
								<option value="" selected>ห้อง</option>
								</select>
							</div>
						</div>-->
						
				</div>
				<br>
				<div class="col-md-12" >
					<input type="reset" class="btn btn-inverse btn_iserl tooltips" id="clear" name="clear" value="เคลียร์" />
					<input type="submit" style="float:right;" class="btn btn-primary btn_iserl tooltips" name="add" id="add" value="ค้นหา" />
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
				<h2>ตารางรายชื่อนักเรียนเช็คชื่อเข้าโรงเรียน</h2>
				<div style="float:right;">
						<div  class="panel-ctrls"></div>
					</div>
			</div>
			<div class="panel-body table-responsive">
			<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th style="text-align:center;" width = "5%">ลำดับ</th>
						
					<!--
						<th style="text-align:center;" width = "8%">รหัสประจำตัว</th>
						<th style="text-align:center;" width = "20%">ชื่อ-สกุล</th>
						<th style="text-align:center;" width = "10%">ชื่อเล่น</th>
						<th style="text-align:center;" width = "7%">ชั้น</th>-->
							
						<th style="text-align:center;" width = "10%">วันที่</th>
						<th style="text-align:center;" width = "8%">เวลาเข้า</th>
						<th style="text-align:center;" width = "8%">เวลาออก</th>
						<th style="text-align:center;" width = "8%">สถานะ</th>
						<th style="text-align:center;" width = "8%">การเดินทาง</th> 
					
					</tr>
				</thead>
				<tbody id="table_body">
					<?php if(!empty($rs_astd)){ 
						$i = 1;
						foreach($rs_astd as $row){?>
							<tr id="btn_del_<?php echo $row->asch_id;?>">
							<td align="center"><?php echo $i;?></td>
							<!--<td><?php echo $row->std_code;?></td>
							<td id="std_name_<?php echo $row->asch_id;?>"><?php echo $row->std_name_th;?></td>
							<td><?php echo $row->std_nname_th;?></td>
							<td><?php echo $row->sy_th_abbr."/".$row->std_sg_name;?></td>-->
				    <!--วันที่-->	<td id="asch_date_<?php echo $row->asch_id;?>"><?php echo abbreDate2($row->asch_date);?></td>
								<?php if($row->as_id <= 2){
										if(!empty($row->asch_time)){
											$asch_time = $row->asch_time;
										}else{
											$asch_time = "--:--:--"; 
										}
									}else{
										$asch_time = "--:--:--";
									}
								?>
				   <!--เวลาเข้า-->	<td id="asch_time_<?php echo $row->asch_id;?>"><?php echo $asch_time;?></td>
								<?php if($row->as_id <= 2){
										if(!empty($row->fsch_time)){
											$fsch_time = $row->fsch_time;
										}else{
											$fsch_time = "--:--:--"; 
										}
									}else{
										$fsch_time = "--:--:--"; 
									}
								?>
				   <!--เวลาออก-->	<td id="fsch_time_<?php echo $row->fsch_id;?>"><?php echo $fsch_time; ?></td>
				   <!--สถานะ-->	<td><?php echo $row->as_th;?></td>
				 <!--การเดินทาง-->	<td><?php 
									if($row->asch_tran==1){
										$asch_tran = "รถโรงเรียน";
									}else if($row->asch_tran==2){
										$asch_tran = "รถส่วนตัว";
									}else{
										$asch_tran = "-";
									}
									
									if($row->fsch_tran==1){
										$fsch_tran = "รถโรงเรียน";
									}else if($row->fsch_tran==2){
										$fsch_tran = "รถส่วนตัว";
									}else{
										$fsch_tran = "-";
									}
									echo $asch_tran." / ".$fsch_tran;
								?>
							</td>
							</tr>
					<?php 		$i++;
							}
						} 
					?>
				</tbody>
			</table>
			</div>
			<div class="panel-footer"></div>
		</div>
	</div>
</div>
