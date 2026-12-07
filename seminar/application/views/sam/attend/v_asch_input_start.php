<link href="<?php echo base_url();?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-select2/select2.min.js"></script> 

<script type="text/javascript">
var count = 0;
function startTime() {
    var today = new Date();
    var h = today.getHours();
    var m = today.getMinutes();
    var s = today.getSeconds();
    m = checkTime(m);
    s = checkTime(s);
    document.getElementById('txt').innerHTML =
    h + ":" + m + ":" + s;
    var t = setTimeout(startTime, 500);
	
}
function checkTime(i) {
    if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}



</script>
<head>

<style>
.but {
	font-size: 50px;
}



</style>
</head>
<!-- ......................................................................................................... -->

<body onload="startTime()">
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>เช็คชื่อนักเรียนเข้าเรียน</h2>
			</div>
			<div class="panel-body">
				<form action="<?php echo site_url('sam/attend/attend_school/asch_input_mc');?>" method="post">
				<div class="row" >
						<center>
						<h2 style="color:blue;font-weight:bold;">การลงเวลาเข้าเรียน</h2>
						<h2 style="font-weight:bold;">วันที่ <?php echo fullDateTH3(date("Y-m-d")); ?></h2>
						<h2 style="font-weight:bold;">เวลา <span id="txt"></span> น.</h2>
 
						</center>
					
					
						<br> 
						<br> 
						<input type="hidden" name="date" value="<?php echo date("Y-m-d");?>">
						<div class="row" >
							<div class="col-md-12"><center>
						<button class="but btn-lg btn btn-success btn_iserl tooltips" type="submit">เริ่มทำการลงเวลา</button>
							</center></div><!-- col-md-12 -->
						</div><!-- row -->
							
				</div><!-- row -->
				<br>
				<!-- แสดงรูป -->
				<div class="row" >
					<div class="col-md-5">	
						<div id="div_img_1"  > </div>
					</div><!-- col-md-5 -->
					<div class="col-md-7">	
						<br><br>
						<div class="row" >
							<div class="col-md-12"><center>
								<div id="div_img_2" class="col-md-6">	</div>
								<div id="div_img_3" class="col-md-6">	</div>
							</center></div><!-- col-md-12 -->
						</div><!-- row -->							
					</div><!-- col-md-7 -->					
				</div><!-- row -->	
				</form>
			</div>
			<!--<div class="panel-footer"></div>-->
		</div>
	</div>

	
</div>
</body>