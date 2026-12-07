<?php
	/*
		Description for View : View สำหรับ Admin
		Last Update By :  
		Last Update : 14/9/60
		
		
		
	*/
?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url("js/OPPMS_JS/boorstrap/css/bootstrap.min.css");?>">
<script src="<?php echo base_url("js/jquery-3.2.0.min.js");?>"></script>
<script src="<?php echo base_url("js/OPPMS_JS/boorstrap/js/bootstrap.min.js");?>"></script>
<script src="<?php echo base_url();?>js/tooltip.js"></script>
<script src="<?php echo base_url();?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url();?>js/highcharts/modules/exporting.js"></script>
<script src="<?php echo base_url();?>js/highcharts/highcharts-more.js"></script>



<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url("plugins/jgrowl/jquery.jgrowl.min.js"); ?>"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<style>

</style>



<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">
	 <!-- Content Area -->
    <div id="da-content-area">
	
		<div class="da-panel-content">
			<form style="padding-top:23px;" class="da-form"  >
				<div class="grid_4">
					<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
					<!-- Trigger the modal with a button -->
					<!--<center><button type="button" class="btn btn-warning btn-lg" data-toggle="modal" data-target="#myModal" >เลือกการบ้าน</button></center>-->
					<hr>
						<ul class="nav nav-tabs">
							
							<li class="active"><a data-toggle="pill" href="#menu1">  คุณภาพโดยรวมของโปรแกรมด้านเวลา (Quality Time Report) </a></li>
							<li><a data-toggle="pill" href="#menu2">คุณภาพโดยรวมของโปรแกรมด้านขนาด (Quality Size Report) </a></li>
							<li><a data-toggle="pill" href="#menu3"> คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด(Quality Defect Report)</a></li>
						</ul>
					
						<div class="tab-content">
						
							<div id="menu1" class="tab-pane fade in active">
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1" id="time_ac">เวลาทั้งหมดที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="Time_avse" ></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการเวลา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="Time_estimate" ></div>
											</div>
										</div>
									</div>
							
								</div>
							
							</div>
							<div id="menu2" class="tab-pane fade " >
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" >
										<h1 class="ppms_h1" id="time_ac">ขนาดของโปรแกรมที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="Size_avse" ></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" >
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการขนาด</h1>
										<br>
											<div class="da-panel-content with-padding">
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
										<h1 class="ppms_h1">จำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="dfl" ></div>
											</div>
										</div>
									</div>
								</div>
								<div class="row">

									<div class="col-md-12" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">ตารางจำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<table  class="da-table ppms_table" >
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
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">กรุณากรอกรหัสนิสิตที่ต้องการดูข้อมูล</h4>
      </div>
      <div class="modal-body">
		<form class="da-form" id="test">
			<div class="da-form-row">
				<label>การบ้าน</label>
				<div class="da-form-item large">
					<select name = "opt_hw" id="opt_hw">
							<option value = "0" >--เลือกการบ้าน--</option>
						<?php foreach($hw as $row_hw){?>
							<option value = "<?php echo $row_hw->chw_id;?>" ><?php echo $row_hw->chw_name;?></option>
						<?php } ?>
					
						
					</select>
				</div>
			</div>
		</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal" id="search">ค้นหา</button>
	  </div>
    </div>

  </div>
</div>
<script>
$(document).ready(function(){
	//$('#myModal').modal('show');

	
	 $('.modal').on('hidden.bs.modal', function(){
        $(this).find('form')[0].reset();
		$('#opt_pj').empty();
		
     });
	 
	 
	 
	 
	Get_time_actual();
	Get_size_actual();
	Get_defect_actual();
	

	 /* ค้นหาหน้าแรก*/
	$('#menu2').click(function (){

	});
	
	
function Get_size_actual(){
		var data_max = [];
		var data_min = [];
		var data_Actual = [];
		var phs_name = [];
		
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/teacher/Get_size_summary_report",//input controller
			type:"POST",
			dataType: "json",
			success:function(result){
				console.log(result);
				//---------------------------------
				$.each(result.rs_size,function(index){
					phs_name.push(this.chw_name);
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
	
function Get_time_actual(){
		var data_max = [];
		var data_min = [];
		var data_Actual = [];
		var phs_name = [];
		
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/teacher/Get_time_summary_report",//input controller
			type:"POST",
			dataType: "json",
			success:function(result){
				console.log(result);
				//---------------------------------
				$.each(result.rs_time,function(index){
					phs_name.push(this.chw_name);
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

function Get_defect_actual(){
		var dfl_name = [];
		var dfl_count = [];
		
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/teacher/Get_defect_summary_report",//input controller
			type:"POST",
			dataType: "json",
			success:function(result){
				console.log(result);
				$.each(result.dfl_name,function(index){
					
					dfl_name.push(this.dft_name);
				});
				var i = 0;
				console.log(i);
				$.each(result.rs_dfl,function(index){
					dfl_count = [];
					console.log(index);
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
						chart_dfl.series[index].setData(dfl_count);
						$(chart_dfl.legend.allItems[index].legendItem.element.childNodes).text(this.chw_name);
						i++;
					}
					chart_dfl.xAxis[0].setCategories(dfl_name);
					
				});
				
				$.each(result.rs_dfl,function(index){
					var table_schedule = $("#tbl_dfl");
					var row = $("<tr>");
					table_schedule.append(row);
					row.append($("<td>").html(this.chw_name).css("text-align","center"));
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
			
			chart_dfl = new Highcharts.Chart({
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
					categories: [],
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
		
				series: [{
					name: 'ข้อผิดพลาด',
					data: [],
					pointPlacement: 'on'
				},{
					name: 'ข้อผิดพลาด',
					data: [],
					pointPlacement: 'on'
				},{
					name: 'ข้อผิดพลาด',
					data: [],
					pointPlacement: 'on'
				},{
					name: 'ข้อผิดพลาด',
					data: [],
					pointPlacement: 'on'
				}]

			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ dfl 
});
		
	

</script>