<!--  Start Search Condition  -->
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker-thai.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('/js/bootstrap-datepicker.th.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/moment.min.js"></script>              			<!-- Moment.js for Date Range Picker -->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript">
$(document).ready(function () {
	$('.datepicker-range').datepicker({todayHighlight: true});
	var std_acyear = "<?php echo isset($sg_ac_year)?$sg_ac_year:""; ?>";
	
	if(std_acyear!=""){
		var std_year = "<?php echo isset($sg_sy_id)?$sg_sy_id:""; ?>";
		get_std_year(std_year);
		if(std_year!=""){
			var std_group = "<?php echo isset($sg_name)?$sg_name:""; ?>";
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
<!--  End Search Condition  -->
				<div class="row" >
					<ul class="demo-btns">
						<li id="datepicker">
						<div class="input-group">
							<div class="input-daterange input-group datepicker-range" data-date-language="th-th">
								<span class="input-group-addon">วันที่</span>
								<input type="text" class="input-small form-control" value="<?php echo isset($start_date)? $start_date :getNowDateBuddish('/'); ?>" id="start_date" name="start_date"  />
								<span class="input-group-addon">ถึง</span>
								<input type="text" class="input-small form-control" value="<?php echo isset($end_date)? $end_date :getNowDateBuddish('/'); ?>" id="end_date" name="end_date"  />
							</div>		
						</div>
						</li> <!-- datepicker-->
						<li id="ac_year">
						<div class="input-group">
						<?php
							echo form_dropdown("sg_ac_year",$rs_acyear,$sg_ac_year ,' id="std_acyear" class="form-control " onchange="get_std_year();" ');
						?>
						</div>	
						</li> <!-- ac_year-->
						
						<li id="studyyear">
							<div class="input-group">
							<select id="std_year" name="sg_sy_id" class="form-control" onchange="get_std_group();">
								<option value="" selected>ชั้น</option>
							</select>	
							</div>	
						</li> <!-- SyId-->						
						<li>
							<div class="input-group">
							<select id="std_group" name="sg_name" class="form-control">
								<option value="" selected>ห้อง</option>
								</select>
							</div>	
						</li>
						<li>
							<div class="input-group">
								<input type="submit" style="float:left;" class="btn btn-primary btn_iserl tooltips" name="add" id="add" value="ค้นหา" />
							</div>	
						</li>
					</ul>				
				</div>