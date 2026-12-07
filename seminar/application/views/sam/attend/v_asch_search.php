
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

	
    function open_modal_n1() {
		var date_report = $("#date_popup").val();
		$.ajax({
			type: "POST",
			url: "<?php echo site_url("sam/attend/Attend_report/get_popup");?>",
			data: {ach_date:date_report},
			dataType : "json",
			success : function(data){
				// $("#getCode").html(data);
				set_modal_value();
			}
			});
		
    }

	function set_modal_value(date_pop){
			
			console.log(date_pop);
			var date_report = $("#date_popup").val();
			href = date_report+"/"+date_pop;
			console.log(href);
			var height_s = $(window).height() * 0.77;
			$('#modalFrame_n1').attr({
				'src': href,
				'width': '100%',
				'height': height_s
			});
			// $('.myModal_n1').modal('show');
			$('#myModal_n1').modal({
				backdrop: 'static',
				keyboard: true,
				show: true
			});
		// post("<?php echo site_url($this->config->item('sms_folder')."/attend/Attend_report/asch_report"); ?>",{"ach_date" : date_report});
	}
</script>
<head>
<style>
	.modal{
		width: 100%; 
		height: 100%;
		padding-right: 15px;
		padding-left: 15px;
		padding-top: 15px;
	}

</style>
</head>
<!-- ......................................................................................................... -->

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>รายงานรายชื่อนิสิตเช็คชื่อเข้าเรียน</h2>
			</div>
			<div class="panel-body" >
<!-- ################################################################################################################## -->
				<div class="row" >
					<div class="col-md-6 col-md-offset-3" > 
						<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" width="100%" style="font-size: 16px;">
						<thead>
							<tr>
								<th style="text-align:center;" rowspan="2" >วันที่</th>
								<th style="text-align:center;" colspan="6">จำนวนนิสิต</th>
							</tr>
							<tr> 
								<th style="text-align:center;" >ทั้งหมด</th>
								<th style="text-align:center;" >มาเรียน</th>
								<th style="text-align:center;" >ขาด</th>
								<th style="text-align:center;" >ลาป่วย</th>
								<th style="text-align:center;" >ลากิจ</th>
								<th style="text-align:center;" >สาย</th> 						
							</tr>
						</thead>
						<tbody id="table_body">
						<?php if(!empty($rs_sum)){
								//pre($rs_sum);
								$i = 1;
								$sum_student = 0; 
								$sum_present = 0; 
								$sum_absent = 0; 
								$sum_sick_leave = 0; 
								$sum_personal_leave = 0; 
								$sum_late = 0; 
								foreach($rs_sum as $row){
									$sum_student += $row->num_student; 
									$sum_present += $row->num_present; 
									$sum_absent += $row->num_absent; 
									$sum_sick_leave += $row->num_sick_leave;  
									$sum_personal_leave += $row->num_personal_leave; 
									$sum_late += $row->num_late; 							
							?>
									<tr> 
									<!--<td style="text-align:center;" ><?php //echo abbreDate2($row->asch_date); //$row->ps_year.'/'.?></td>-->
									<td style="text-align:center;"><a data-toggle="modal"  onclick="set_modal_value('<?php echo $row->asch_date; ?>');" ><?php echo ($row->asch_date) ? abbreDate2($row->asch_date) : "N/A" ; //$row->ps_year.'/'.?></a>
									<input type="hidden" id="date_popup" name="date_popup" value="<?php echo site_url("sam/attend/Attend_report/get_popup/"); ?>">
									</td>
									<!-- href="#Modalshow" -->
									<td style="text-align:center;" ><?php echo $row->num_student;?></td>
									<td style="text-align:center;" ><?php echo $row->num_present;?></td>
									<td style="text-align:center;" ><?php echo $row->num_absent;?></td>
									<td style="text-align:center;" ><?php echo $row->num_sick_leave;?></td>
									<td style="text-align:center;" ><?php echo $row->num_personal_leave;?></td>
									<td style="text-align:center;" ><?php echo $row->num_late;?></td>
									</tr>
						<?php 		$i++;
							  }  ?>
								<tr>
									<th style="text-align:right;" colspan="2" >รวม</th>
									<!-- <th style="text-align:center;" ><?php //echo $sum_student;?></th> -->
									<th style="text-align:center;" ><?php //echo $sum_present;?></th>
									<th style="text-align:center;" ><?php echo $sum_absent;?></th>
									<th style="text-align:center;" ><?php echo $sum_sick_leave;?></th>
									<th style="text-align:center;" ><?php echo $sum_personal_leave;?></th>
									<th style="text-align:center;" ><?php echo $sum_late;?></th>						
								</tr>
								<!-- ร้อยละ -->
								<tr>
									<th style="text-align:right;"  colspan="2" >ร้อยละ </th> 
									<th style="text-align:center;" ><?php echo number_format( ($sum_present/$sum_student) * 100, 2 )  ;?></th>
									<th style="text-align:center;" ><?php echo number_format( ($sum_absent/$sum_student) * 100, 2 ) ;?></th>
									<th style="text-align:center;" ><?php echo number_format( ($sum_sick_leave/$sum_student) * 100, 2 ) ;?></th>
									<th style="text-align:center;" ><?php echo number_format( ($sum_personal_leave/$sum_student) * 100, 2 ) ;?></th>
									<th style="text-align:center;" ><?php echo number_format( ($sum_late/$sum_student) * 100, 2 )  ;?></th>						
								</tr>								
						<?php
							} 
						?>		
						</tbody>
						</table> 
					</div>
				</div><!--  class="row"  -->
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>ตารางรายละเอียดเช็คชื่อเข้าเรียน</h2>
				<div style="float:right;">
					<a class="btn btn-default btn_iserl tooltips ti ti-printer" title="คลิกปุ่มเพื่อดาวน์โหลดข้อมูล" style="margin-right: 20px;" href="<?php echo site_url($this->config->item('sms_folder')."/attend/Attend_report/get_atten_report_excel"); ?>"><span> ดาวน์โหลด</span></a>
					<div  class="panel-ctrls"></div>
				</div>
			</div>
			<div class="panel-body ">
			<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th style="text-align:center;" width = "5%">ลำดับ</th>
						<th style="text-align:center;" width = "5%">รหัสนิสิต</th>
						<th style="text-align:center;" width = "15%">ชื่อ - นามสกุล</th>
						<?php foreach ($rs_status as $index2 => $value) { ?>
							<th style="width: 5%;">
								<center><?php echo $value." (ครั้ง)"; ?></center>
							</th>
						<?php } ?>
					</tr>
				</thead>
				<tbody id="table_body">
				<?php if(!empty($rs_report_data)){ 
						$i = 1;
						$sum_date = 0;
						foreach($rs_report_data as $index => $key){?>
							<tr>
								<td align="center"><?php echo $i;?></td>
								<td><?php echo $key['ps_code'];?></td>
								<td><?php echo $key['ps_name'];?></td>
								<?php foreach ($rs_status as $index2 => $value) { ?>
									<td align="center">
										<?php if (isset($key['status'][$index2])) {
											echo $key['status'][$index2];
											$sum_date += $key['status'][$index2];
										} else {
											echo "-";
										}
										?>
									</td>
								<?php } ?>
							</tr>
				<?php 		$i++;
						} 
					} 
				?>
				</tbody>
			</table>
			</div>
			<div class="panel-footer">
			</div>
		</div>
	</div>
</div>

<div class="modal fade bs-example-modal-lg myModal_n1 " id="myModal_n1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" style="width:96%; margin-top:10px;">
        <div class="panel panel-default">
            <div class="panel-heading panel_modal_iserl">
                <h2>รายละเอียดเช็คชื่อเข้าเรียน</h2>
                <button type="button" style='float:right;margin-top: 5px;' class="btn btn-inverse btn_iserl tooltips"
                        data-dismiss="modal"><span>ปิด</span></button>
            </div>
            <div class="modal-body" style='border:0px;'>
                <iframe frameBorder="0" style="width:100%;" id='modalFrame_n1'></iframe>
            </div>
        </div>
    </div>
</div>


