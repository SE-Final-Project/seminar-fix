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

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">
	 <!-- Content Area -->
    <div id="da-content-area">
	
		<div class="da-panel-content">
			<form style="padding-top:23px;" class="da-form"  >
				<div class="grid_4">
					<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
					<!-- Trigger the modal with a button -->
					<center><button type="button" class="btn btn-warning btn-lg" data-toggle="modal" data-target="#myModal" >ค้นหานิสิต</button></center><br>
						<ul class="nav nav-tabs">
							<li  class="active"><a data-toggle="pill" href="#home">ข้อมูลพื้นฐาน</a></li>
							<li id = "time_menu"><a data-toggle="pill" href="#menu1">  คุณภาพโดยรวมของโปรแกรมด้านเวลา (Quality Time Report)</a></li>
							<!--<li><a data-toggle="pill" href="#menu2">คุณภาพโดยรวมของโปรแกรมด้านขนาด (Quality Size Report)</a></li>-->
							<!--<li><a data-toggle="pill" href="#menu3"> คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด(Quality Defect Report)</a></li>-->
						</ul>
					
						<div class="tab-content">
							<div id="home" class="tab-pane fade in active">
								
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">ข้อมูลพื้นฐาน</h1>
										<br>
											<div class="da-panel-content with-padding">
												<table>
													<tbody>
													<tr>
														<td>
															<span class="info_h">รหัสนิสิต :  </span></td><td id="us_id"></td>
														
													</tr>
													<tr>
														<td>
															<span class="info_h">ชื่อ-นามสกุล :  </span></td><td id="us_name"></td>
														
													</tr>
													<tr>
														<td>
															<span class="info_h">ชื่อโปรเจค:   </span></td><td id="us_pj"></td>
													</tr>
													<tr>
														<td>
															<span class="info_h">วันที่สร้าง:   </span></td><td id="us_date"></td>
													</tr>
													
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<div class = "col-md-6">
									<div class="row">
										<div class = "col-md-6">
											<div class="da-panel-widget ppm_shadow">
												<b id = 'time_e'>เวลาประมาณการทั้งหมด:  นาที</b>
											</div>
										</div>
										<div class = "col-md-6">
											<div class="da-panel-widget ppm_shadow">
												<b id = 'time_a'>เวลาที่ใช้จริงทั้งหมด :  นาที</b>
											</div>
										</div>
									</div>
									<div class="row">
										<div class = "col-md-6">
											<div class="da-panel-widget ppm_shadow">
												<b id = "size_e_loc">ขนาดที่ประมาณการ :  LOC</b>
											</div>
										</div>
										<div class = "col-md-6">
											<div class="da-panel-widget ppm_shadow">
												<b id = "size_a_loc" > ขนาดที่ทำจริง : LOC</b>
											</div>
										</div>
									</div>
									<div class="row">
										<div class = "col-md-6">
											<div class="da-panel-widget ppm_shadow">
												<b id= 'loc_hour'>LOC/HOUR :</b>
											</div>
										</div>
										
									</div>
									</div>
									
							
								</div>
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">เวลาที่ใช้จริงทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="Yield" ></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">จำนวนข้อผิดพลาดทั้งหมดในแต่ละส่วนของโปรเจค</h1>
										<br>
											<div class="da-panel-content with-padding">
												<div id="dfl" ></div>
											</div>
										</div>
									</div>
								</div>
								
										
							
							</div>
							<div id="menu1" class="tab-pane fade">
							<h3> คุณภาพโดยรวมของโปรแกรมด้านเวลา (Quality Time Report)</h3>
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">เวลาทั้งหมดที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Time_avse"></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการเวลา</h1>
										
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Percent_time" ></div>
												
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">เวลาทั้งหมดในเฟส Compile</h1>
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
										<h1 class="ppms_h1">เวลาทั้งหมดในเฟส Test</h1>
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
							
							
							<div id="menu2" class="tab-pane fade" >
							<h3>คุณภาพโดยรวมของโปรแกรมด้านขนาด (Quality Size Report)</h3>
								<div class="row">
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">ขนาดของโปรแกรมที่ใช้ในการพัฒนา</h1>
										<br>
											<div class="da-panel-content with-padding">
												<center>
												<div id="Size_avse"></div>
											</div>
										</div>
									</div>
									<div class="col-md-6" >
										<div class="da-panel-widget ppm_shadow">
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการขนาด</h1>
										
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
							<h3>Menu 3</h3>
							<p>Eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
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
				<label>รหัสนิสิต</label>
				<div class="da-form-item large">
					<input type="text" name = "std_id" id="std_id" maxlength="8">
				</div>
			</div>
			<div class="da-form-row">
				<label>โปรเจค</label>
				<div class="da-form-item large">
					<select name = "opt_pj" id="opt_pj">
						<option value = "0" >--- SELECT PROJECT NAME ---</option>
					</select>
				</div>
			</div>
			<div class="da-form-row">
				
				<div class="da-form-item large" id = "grp">
					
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
	$('#myModal').modal('show');
		
	
	 $('.modal').on('hidden.bs.modal', function(){
        $(this).find('form')[0].reset();
		$('#opt_pj').empty();
		
     });
	
	$("[name=std_id]").focusout(function (){
		var opt = $('#opt_pj');
		var grp = $('#grp');
		alert($("[name=std_id]").val());
		 if($("[name=std_id]").val() != "" && $("[name=std_id]").val().length == 8){
			 
			var std_id = $("[name=std_id]").val();
			//console.log(std_id);
				$.ajax({
						url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/get_opt_project",//input controller
						type:"POST",
						dataType: "json",
						data:{
							std_id: std_id
						},
						success:function(result){
							//console.log(result);
							if(result.length<=0){
								alert("ไม่พบข้อมูล");
							}else{
								opt.empty();
								$.each(result,function(index){
									var op = $("<option>").val(this.pj_id).text(this.pj_name);
									opt.append(op);
									var input = $('<input>').attr('type','hidden').val(this.pj_grp_id).attr('name','grp_id').attr('id',this.pj_id);
									grp.append(input);
								});
							}
							
						},// check send data success
						error:function(err){
							alert("ไม่พบข้อมูล");
						}
					});//ajax send
		 }else{
			 console.log("NO DATA");
			 
		 }
			
	 });
	 /* ค้นหาหน้าแรก*/
	$('#search').click(function (){
		var std_id = $("[name=std_id]").val();
		var opt_pj = $("#opt_pj").val();
		
		Get_info(std_id,opt_pj);
		Get_LOC_per_HOUR(std_id,opt_pj);
		Get_time_actual(std_id,opt_pj);
		Get_Defect(std_id,opt_pj);
		
		
		$('#time_menu').click(function(){
			console.log('time');
			Get_time_summary(std_id,opt_pj);
			Get_time_Compile(std_id,opt_pj);
			Get_time_Test(std_id,opt_pj);
			
		}); 
		
		
		
		//$('#loc_hour').append('700');
	
	});

	function Get_LOC_per_HOUR(std_id,pj_id){
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_LOC_per_HOUR",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: std_id,
				pj_id: pj_id
			},
			success:function(result){
			//	console.log(result);
				$.each(result.rs_locperhr,function(index){
					$('#loc_hour').text('ความเร็ว: '+this.result+'  LOC/HOUR');
					$('#time_a').text('เวลาที่ใช้จริงทั้งหมด :  '+this.Time_minute+'  นาที');
					$('#time_e').text('เวลาประมาณการทั้งหมด :  '+this.Time_minute_e+'  นาที');
					$('#size_a_loc').text('ขนาดที่ทำจริง :  '+this.LOC_A+'  LOC');
					$('#size_e_loc').text('ขนาดที่ประมาณการ :  '+this.LOC_E+'  LOC');
					
				});
				
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_LOC_per_HOUR");
			}
		});//ajax send
	}
	
	function Get_time_Test(std_id,pj_id){
		var pg_name = [];
		var data_rs = [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_test",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: std_id,
				pj_id: pj_id
			},
			success:function(result){
				//console.log(result);
				$.each(result.Time_test,function(index){
					
					pg_name.push(this.pg_name);
					data_rs.push(parseFloat(this.result));
				});
				Time_test.xAxis[0].setCategories(pg_name);
				Time_test.series[0].setData(data_rs);
				$(Time_test.legend.allItems[0].legendItem.element.childNodes).text('Test Time');
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_time_Test");
			}
		});//ajax send
	}
	function Get_time_Compile(std_id,pj_id){
		var pg_name = [];
		var data_rs = [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_compile",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: std_id,
				pj_id: pj_id
			},
			success:function(result){
				//console.log(result);
				$.each(result.Time_compile,function(index){
					
					pg_name.push(this.pg_name);
					data_rs.push(parseFloat(this.result));
				});
				Time_compile.xAxis[0].setCategories(pg_name);
				Time_compile.series[0].setData(data_rs);
				$(Time_compile.legend.allItems[0].legendItem.element.childNodes).text('Compile Time');
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_time_Compile");
			}
		});//ajax send
	}
	function Get_time_summary(std_id,pj_id,grp_id){
		var pg_name = [];
		var dateEstimate = [];
		var dateActual = [];
		var Percent_time = [];
		var Percent_time_avg= [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_summary",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: std_id,
				pj_id: pj_id
			},
			success:function(result){
				//console.log(result);
				$.each(result.Summary_program,function(index){
					
					pg_name.push(this.pg_name);
					dateEstimate.push(parseFloat(this.time_estimate));
					dateActual.push(parseFloat(this.time_actual));
					Percent_time.push(parseFloat(this.Percent_Estimate_Error_time));
					
				});
				
				
				
				chart_Time.xAxis[0].setCategories(pg_name);
				chart_Time.series[0].setData(dateEstimate);
				chart_Time.series[1].setData(dateActual);
				
				
				chart_Time_percent.xAxis[0].setCategories(pg_name);
				chart_Time_percent.series[0].setData(Percent_time);
			
				$(chart_Time_percent.legend.allItems[0].legendItem.element.childNodes).text('Time Estimating Accuracy');
				
				
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_time_summary");
			}
		});//ajax send
	}
	
	
	function Get_info(id,pid){
		//console.log(id);
		//console.log(pid);
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/get_data_info",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: id,
				pj_id: pid
			},
			success:function(result){
				$.each(result,function(index){
					$('#us_id').text(this.pj_std_id);
					$('#us_name').text(this.UsName);
					$('#us_pj').text(this.pj_name);
					$('#us_date').text(this.date);
				});
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_info");
			}
		});//ajax send
	}
	
	function Get_time_actual(id,pid){
			var test = [];
			var time = [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_time_actual",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: id,
				pj_id: pid
			},
			success:function(result){
				//console.log(result);
				$.each(result.phs_name,function(index){
					//console.log(this.phs_name);
					test.push(this.phs_name);
				});
				$.each(result.time,function(index){
					//console.log(this.phs_name);
					time.push(parseInt(this.time));
				});
				chart.series[0].setData(time);
				chart.xAxis[0].setCategories(test);
				
				
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_time_actual");
			}
		});//ajax send
	}
	
	
	function Get_Defect(id,pid){
		var dfl_name = [];
		var dfl_count = [];
		$.ajax({
			url:"<?php echo base_url();?>" + "index.php/OPPMS/dashborad/Get_defect_actual",//input controller
			type:"POST",
			dataType: "json",
			data:{
				std_id: id,
				pj_id: pid
			},
			success:function(result){
				$.each(result.dfl_name,function(index){
					
					dfl_name.push(this.dft_name);
				});
				$.each(result.dfl,function(index){
					//console.log(this.phs_name);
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
				});
				chart_dfl.series[0].setData(dfl_count);
				chart_dfl.xAxis[0].setCategories(dfl_name);
				
				
			},// check send data success
			error:function(err){
				alert("ไม่พบข้อมูล Get_Defect" );
			}
		});//ajax send
	}
});
</script>


<script type="text/javascript">
var chart;	
		 $(document).ready(function() {
			 chart = new Highcharts.Chart({
				chart: {
					renderTo: 'Yield',
					polar: true,
					type: 'line'
				},
		
				title: {
					text: 'เวลาที่ใช้จริงทั้งหมดในแต่ละส่วนของโปรเจค',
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
					pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:,.0f} วินาที</b><br/>'
				},
		
				legend: {
					align: 'right',
					verticalAlign: 'top',
					y: 70,
					layout: 'vertical'
				},
		
				series: [{
					name: 'เวลาที่ใช้จริง',
					data: [],
					pointPlacement: 'on'
				}]

			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ Yield
			 
			 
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
					color: '#FF00FF',
					data: [],
					pointPlacement: 'on'
				}]

			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ dfl 
			
			
			chart_Time = new Highcharts.Chart({
			chart: {
				renderTo: 'Time_avse',
				type: 'column'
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
                categories: []
            },
            yAxis: {
                title: {
                    text: 'ระยะเวลา( นาที )'
                },
               /*  plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }] */
            },
            tooltip: {
                valueSuffix: '  นาที',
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
						name: 'เวลาที่ประมาณการ',
						data: []

					},{
						name: 'เวลาที่ใช้จริง',
						data: []
					}]
			});//เป็นส่วนของกราฟระยะ

		chart_Time_percent = new Highcharts.Chart({
			chart: {
				renderTo: 'Percent_time',
				type: 'line'
			},
            title: {
                text: 'Time Estimating Accuracy',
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
                    text: '% Error'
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
						name: '',
						data: []

					}/* ,{
						name: 'AVG',
						color: '#1aff1a',
						data: []
						
					} */]
		});//เป็นส่วนของกราฟระยะ
		
		
		/*---------------------------------------------------------------------------------------------*/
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
						name: '',
						color: '#FF0000',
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
						name: '',
						color: '#FF00FF',
						data: []

					}]
		});//เป็นส่วนของกราฟระยะ
 });
		
	

</script>