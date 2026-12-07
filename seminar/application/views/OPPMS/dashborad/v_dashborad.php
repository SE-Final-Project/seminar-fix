<!--
	Phakphum sangsuri 
	20/9/60

-->

<script src="<?php echo base_url();?>js/tooltip.js"></script>
<script src="<?php echo base_url();?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url();?>js/highcharts/modules/exporting.js"></script>
<script src="<?php echo base_url();?>js/highcharts/highcharts-more.js"></script>

	
	<div class="row">
	<div class="col-md-12">
	<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
			<div class="panel-heading">
				<h2>รายงานสมรรถนะซอฟต์แวร์โดยรวม</h2>
			</div>
		
<!-- jGrowl Plugin -->
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">
	 <!-- Content Area -->
    <div id="da-content-area">
	
		<div class="da-panel-content">
			<form style="padding-top:23px;" class="da-form"  >
				<div class="grid_4">
					<div class="panel-body">
						<div class="form-group">
				<!--	<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
					<!-- Trigger the modal with a button -->
					<button type="button" class="btn btn-primary tooltips" data-toggle="modal" href="#myModal" >เลือกกลุ่มงาน</button>
					</div>
					<hr>
						<ul class="nav nav-tabs">
							
							<li class="active"><a data-toggle="pill" href="#menu1">  คุณภาพโดยรวมของโปรแกรมด้านเวลา </a></li>
							<li id="size" ><a data-toggle="pill" href="#menu2">คุณภาพโดยรวมของโปรแกรมด้านขนาด</a></li>
							<li id="defect" ><a data-toggle="pill" href="#menu3"> คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด</a></li>
						</ul>
					
						<div class="tab-content">
						
							<div id="menu1" class="tab-pane fade in active">
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" ><!--style="border: 1px solid #66649B;"-->
										<h4 class="panel-heading" id="time_ac">เวลาทั้งหมดที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Time_avse" ></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" >
										<h4 class="panel-heading">ความแม่นยำในการประมาณการเวลา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Time_estimate" ></div>
											</div>
										</div>
									</div>
							
								</div>
									<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h4 class="panel-heading">เวลาทั้งหมดในเฟส Compile</h1>
										<br>
											<div class="da-panel-content with-padding">
											<center>
												<div id="Time_compile"></div>
											</center>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h4 class="panel-heading">เวลาทั้งหมดในเฟส Test</h1>
										<br>
											<div class="da-panel-content with-padding">
											<center>
												<div id="Time_test" ></div>
											</center>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div id="menu2" class="tab-pane fade " >
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" >
										<h4 class="panel-heading" id="time_ac">ขนาดของโปรแกรมที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Size_avse" ></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" >
										<h4 class="panel-heading">ความแม่นยำในการประมาณการขนาด</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Size_estimate" ></div>
											</div>
										</div>
									</div>
							
								</div>
							
							</div>
							<div id="menu3" class="tab-pane fade">
								<div class="row">

									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h4 class="panel-heading">จำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="dfl" ></div>
											</div>
										</div>
									</div>
									
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h4 class="panel-heading">AppraisaltoFailureRatio</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Ratio" ></div>
											</div>
										</div>
									</div>
								</div>
								<div class="row">

									<div class="col-md-12" >
										<div class="da-panel-widget ppm_shadow">
										<h4 class="panel-heading">ตารางจำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<table  class="table table-striped table-bordered clickable" >
													<thead>
														<tr>
															<td>No. </td>
															<?php foreach($dfl_name as $row_dfl){?>
																<td><?php echo $row_dfl->dft_name;?></td>
															<?php } ?>
														</tr>
													</thead>
													<tbody id = "tbl_dfl">
														
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> <!-- da content area -->
			</form>
		</div>
		
	</div>
</div>
<!-- Modal -->

<form>
<div id="myModal" class="modal fade" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">กรุณาเลือกกลุ่มงานที่ต้องการค้นหา</h2>
					</div><br>
					<form class="form-group">
						<div class="form-group">
							<label class="col-md-3 control-label ">กลุ่มงาน</label>
								<div class="col-md-8">
									<select class=" form-control" id="opt_hw" name="opt_hw" >
										<option value = "" >--เลือกกลุ่มงาน--</option>
										<?php foreach($hw as $row_hw){ ?>
										<option value="<?php echo $row_hw->grp_id; ?>"><?php echo $row_hw->grp_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						</form><br><br>
      <div class="modal-footer">
	  <button type="button" class="btn-inverse btn" data-dismiss="modal" id="cancel" style="float:left;">ยกเลิก</button>
        <button type="button" class="btn btn-success" data-dismiss="modal" id="search">ค้นหา</button>
	  </div>
    </div>

  </div>
</div>

</form>
<script>
$(document).ready(function(){

	 
	$('#search').click(function (){
		var opt_grp = $("#opt_hw").val();
		
		if(opt_grp != ""){
		Get_time_actual(opt_grp);
		Get_time_compile(opt_grp);
		Get_time_test(opt_grp);
		Get_defect_actual(opt_grp);
		Get_AppraisaltoFailureRatio(opt_grp);
		
		$('#size').click(function (){
			Get_size_actual(opt_grp);
		});
		$('#defect').click(function (){
			
		});
		}else{
			notics_alert();
			//alert("กรุณาเลือกกลุ่มงาน");
			//$("#myModal").modal('toggle');
		}
			
	});
	/* ค้นหาหน้าแรก*/
function notics_alert(){
	new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน !!',
		text: 'กรุณาเลือกกลุ่มงาน',
		type: 'error',
		icon: 'ti ti-close',
		styling: 'fontawesome'
	
	}); 
}
function Get_AppraisaltoFailureRatio(opt_grp){
	var data_max = [];
	var data_min = [];
	var data_Actual = [];
	var phs_name = [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_AppraisaltoFailureRatio",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				console.log(result);
				//---------------------------------
				$.each(result.rs_afr,function(index){
					phs_name.push(this.pg_name);
					data_max.push(parseFloat(this.ras_max));
					data_min.push(parseFloat(this.ras_min));
					data_Actual.push(parseFloat(this.ras_avg));
				});
				
				Ratio.xAxis[0].setCategories(phs_name);
				Ratio.series[0].setData(data_max);
				Ratio.series[1].setData(data_min);
				Ratio.series[2].setData(data_Actual);
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
}
function Get_time_compile(opt_grp){
	var data_max = [];
	var data_min = [];
	var data_Actual = [];
	var phs_name = [];
	
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_compile_avg",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				console.log(result);
				//---------------------------------
				$.each(result.rs_time_compile,function(index){
					phs_name.push(this.pg_name);
					data_max.push(parseFloat(this.Time_compile_max));
					data_min.push(parseFloat(this.Time_compile_min));
					data_Actual.push(parseFloat(this.Time_compile_avg));
				});
				Time_compile.xAxis[0].setCategories(phs_name);
				Time_compile.series[0].setData(data_max);
				Time_compile.series[1].setData(data_min);
				Time_compile.series[2].setData(data_Actual);
				
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
}
function Get_time_test(opt_grp){
	var data_max = [];
	var data_min = [];
	var data_Actual = [];
	var phs_name = [];
	
	$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_test_avg",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				console.log(result);
				//---------------------------------
				$.each(result.rs_time_test,function(index){
					phs_name.push(this.pg_name);
					data_max.push(parseFloat(this.Time_test_max));
					data_min.push(parseFloat(this.Time_test_min));
					data_Actual.push(parseFloat(this.Time_test_avg));
				});
				Time_test.xAxis[0].setCategories(phs_name);
				Time_test.series[0].setData(data_max);
				Time_test.series[1].setData(data_min);
				Time_test.series[2].setData(data_Actual);
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
}
		
function Get_size_actual(opt_grp){
		var data_max = [];
		var data_min = [];
		var data_Actual = [];
		var phs_name = [];
		
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_size_summary_report",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				//console.log(result);
				//---------------------------------
				$.each(result.rs_size,function(index){
					phs_name.push(this.pg_name);
					data_max.push(parseFloat(this.loc_a_max));
					data_min.push(parseFloat(this.loc_a_min));
					data_Actual.push(parseFloat(this.loc_a_avg));
				});
				
				chart_size.xAxis[0].setCategories(phs_name);
				chart_size.series[0].setData(data_max);
				chart_size.series[1].setData(data_min);
				chart_size.series[2].setData(data_Actual);
				//---------------------------------
				//-----------chart_estime----------
				data_max = [];
				data_min = [];
				data_Actual = [];
				$.each(result.rs_size,function(index){
					//phs_name.push(this.chw_name);
					data_max.push(parseFloat(this.Percent_Estimate_Error_size_max));
					data_min.push(parseFloat(this.Percent_Estimate_Error_size_min));
					data_Actual.push(parseFloat(this.Percent_Estimate_Error_size_avg));
				});
				chart_size_estime.xAxis[0].setCategories(phs_name);
				chart_size_estime.series[0].setData(data_max);
				chart_size_estime.series[1].setData(data_min);
				chart_size_estime.series[2].setData(data_Actual);
				//---------------------------------------------------
			
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
	} 
	
function Get_time_actual(opt_grp){
		var data_max = [];
		var data_min = [];
		var data_Actual = [];
		var phs_name = [];
		
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_summary_report",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				//console.log(result);
				//---------------------------------
				$.each(result.rs_time,function(index){
					phs_name.push(this.pg_name);
					data_max.push(parseFloat(this.time_actual_max));
					data_min.push(parseFloat(this.time_actual_min));
					data_Actual.push(parseFloat(this.time_actual_avg));
				});
				
				chart.xAxis[0].setCategories(phs_name);
				chart.series[0].setData(data_max);
				chart.series[1].setData(data_min);
				chart.series[2].setData(data_Actual);
				//---------------------------------
				//-----------chart_estime----------
				data_max = [];
				data_min = [];
				data_Actual = [];
				$.each(result.rs_time,function(index){
					//phs_name.push(this.chw_name);
					data_max.push(parseFloat(this.Percent_Estimate_Error_time_max));
					data_min.push(parseFloat(this.Percent_Estimate_Error_time_min));
					data_Actual.push(parseFloat(this.Percent_Estimate_Error_time_AVG));
				});
				chart_estime.xAxis[0].setCategories(phs_name);
				chart_estime.series[0].setData(data_max);
				chart_estime.series[1].setData(data_min);
				chart_estime.series[2].setData(data_Actual);
				//---------------------------------------------------
			
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
}


var options = {
	
			 chart: {
					renderTo: 'dfl',
					polar: true,
					type: 'line'
				},
		
				title: {
					text: 'จำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค',
					x: -80
				},
		
				pane: {
					size: '80%'
				},
		
				xAxis: {
					categories:  ["Document", "Syntax", " Build, Package", "Assignment", "Interface", "Checking", "Data", "Function", "System", "Environment"],
					tickmarkPlacement: 'on',
					lineWidth: 0
				},
		
				yAxis: {
					gridLineInterpolation: 'polygon',
					lineWidth: 0,
					min: 0
				},
		
				tooltip: {
					shared: true,
					pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:,.0f} ตัว</b><br/>'
				},
		
				legend: {
					align: 'right',
					verticalAlign: 'top',
					y: 70,
					layout: 'vertical'
				},
				series: []
		 };
function Get_defect_actual(opt_grp){
		var dfl_name = [];
		var dfl_count = [];
		
		// var chart = new Highcharts.Chart(options);
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_defect_summary_report",//input controller
			type:"POST",
			dataType: "json",
			data:{
				grp_id: opt_grp
			},
			success:function(result){
				//console.log(result);

				$.each(result.dfl_name,function(index){
					dfl_name.push(this.dft_name);
				});
				
				
				var i = 0;
				console.log(i);
				$.each(result.rs_dfl,function(index){
					var newseries = [];
					var dfl_count = [];
					var newseries = {
						name: '',
						data: []
					};
					
					if(i == index){
						
						dfl_count.push(parseInt(this.d10));
						dfl_count.push(parseInt(this.d20));
						dfl_count.push(parseInt(this.d30));
						dfl_count.push(parseInt(this.d40));
						dfl_count.push(parseInt(this.d50));
						dfl_count.push(parseInt(this.d60));
						dfl_count.push(parseInt(this.d70));
						dfl_count.push(parseInt(this.d80));
						dfl_count.push(parseInt(this.d90));
						dfl_count.push(parseInt(this.d100));
						newseries.name = this.pg_name;
						newseries.data = dfl_count;
						
						options.series.push(newseries);
						i++;
					}
					
					
					
				}); 
				var chart = new Highcharts.Chart(options);
				
				$(".del_able").remove();
				$.each(result.rs_dfl,function(index){
					var table_schedule = $("#tbl_dfl");
					var row = $("<tr class='del_able'>");
					table_schedule.append(row);
					row.append($("<td>").html(this.pg_name).css("text-align","center"));
					row.append($("<td>").html(this.d10).css("text-align","center"));
					row.append($("<td>").html(this.d20).css("text-align","center"));
					row.append($("<td>").html(this.d30).css("text-align","center"));
					row.append($("<td>").html(this.d40).css("text-align","center"));
					row.append($("<td>").html(this.d50).css("text-align","center"));
					row.append($("<td>").html(this.d60).css("text-align","center"));
					row.append($("<td>").html(this.d70).css("text-align","center"));
					row.append($("<td>").html(this.d80).css("text-align","center"));
					row.append($("<td>").html(this.d90).css("text-align","center"));
					row.append($("<td>").html(this.d100).css("text-align","center"));
					//console.log(this.d80);
				}); 
				
				
			
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล");
			}
		});//ajax send
}	
	
	
});
</script>
<style>

</style>

<script type="text/javascript">
var chart;	
	$(document).ready(function() {
		chart = new Highcharts.Chart({
			 //$('#Yield').highcharts({
				chart: {
					renderTo: 'Time_avse',
					type: 'line'
				},
				title: {
					text: 'Actual Development Time',
					x: -20 //center
				},
				subtitle: {
					text: '',
					x: -20
				},
				xAxis: {
					categories:[]
				},
				yAxis: {
					title: {
						text: 'ระยะเวลา( นาที )'
					},
					plotLines: [{
						value: 0,
						width: 1,
						color: '#808080'
					}]
				},
				tooltip: {
					valueSuffix: '   นาที',
					shared: true,
					useHTML: true,
					valueDecimals: 2
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'middle',
					borderWidth: 0
				},
				series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
			
			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ 	 
			
			chart_estime = new Highcharts.Chart({
			 //$('#Yield').highcharts({
				chart: {
					renderTo: 'Time_estimate',
					type: 'line'
				},
				title: {
					text: 'Time Estimating Accuracy ',
					x: -20 //center
				},
				subtitle: {
					text: '',
					x: -20
				},
				xAxis: {
					categories:[]
				},
				yAxis: {
					title: {
						text: '% Error'
					},
					plotLines: [{
						value: 0,
						width: 1,
						color: '#808080'
					}]
				},
				tooltip: {
					valueSuffix: '   %',
					shared: true,
					useHTML: true,
					valueDecimals: 2
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'middle',
					borderWidth: 0
				},
				series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
			
			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ 	 

		
			chart_size_estime = new Highcharts.Chart({
			 //$('#Yield').highcharts({
				chart: {
					renderTo: 'Size_estimate',
					type: 'line'
				},
				title: {
					text: 'Size Estimating Accuracy ',
					x: -20 //center
				},
				subtitle: {
					text: '',
					x: -20
				},
				xAxis: {
					categories:[]
				},
				yAxis: {
					title: {
						text: '% Error'
					},
					plotLines: [{
						value: 0,
						width: 1,
						color: '#808080'
					}]
				},
				tooltip: {
					valueSuffix: '   %',
					shared: true,
					useHTML: true,
					valueDecimals: 2
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'middle',
					borderWidth: 0
				},
				series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
			
			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ 	
			
			chart_size = new Highcharts.Chart({
			 //$('#Yield').highcharts({
				chart: {
					renderTo: 'Size_avse',
					type: 'line'
				},
				title: {
					text: 'Actual Size Chart ',
					x: -20 //center
				},
				subtitle: {
					text: '',
					x: -20
				},
				xAxis: {
					categories:[]
				},
				yAxis: {
					title: {
						text: 'จำนวนบรรทัด'
					},
					plotLines: [{
						value: 0,
						width: 1,
						color: '#808080'
					}]
				},
				tooltip: {
					valueSuffix: '   LOC',
					shared: true,
					useHTML: true,
					valueDecimals: 2
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'middle',
					borderWidth: 0
				},
				series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
			
			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ 	
		 
		 Time_compile = new Highcharts.Chart({
			chart: {
				renderTo: 'Time_compile',
				type: 'line'
			},
            title: {
                text: 'Compile Time Range ',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories: []
            },
            yAxis: {
                title: {
                    text: '% of Total Time'
                },
               /*  plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }] */
            },
            tooltip: {
                valueSuffix: '  %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
			plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
			},
            series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
		});//เป็นส่วนของกราฟระยะ
		
		 Time_test = new Highcharts.Chart({
			chart: {
				renderTo: 'Time_test',
				type: 'line'
			},
            title: {
                text: 'Test Time Range ',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories: []
            },
            yAxis: {
                title: {
                    text: '% of Total Time'
                },
               /*  plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }] */
            },
            tooltip: {
                valueSuffix: '  %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
			plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
			},
           series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
		});//เป็นส่วนของกราฟระยะ
		
		Ratio = new Highcharts.Chart({
			chart: {
				renderTo: 'Ratio',
				type: 'line'
			},
            title: {
                text: 'Appraisal to Failure Cost Ratio',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories: []
            },
            yAxis: {
                title: {
                    text: 'Appraisal to Failure Cost Ratio'
                },
               /*  plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }] */
            },
            tooltip: {
                valueSuffix: '',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
			plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
			},
           series: [{
						name: 'MAX',
						data: []

					},{
						name: 'MIN',
						data: []
						
					},{
						name: 'AVG',
						data: []
					}]
		});//เป็นส่วนของกราฟระยะ
});
		
	

</script>