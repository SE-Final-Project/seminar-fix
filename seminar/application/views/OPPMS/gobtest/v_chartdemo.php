<script src="<?php echo base_url(); ?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/exporting.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/data.js"></script>
<script src="<?php echo base_url();?>js/tooltip.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.metadata.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/core/plugins/dandelion.circularstat.min.js"></script>
<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>css/core/statistic.css"></link>

<style>
table{
    width: 1030px;
}
table tr{
    width: 600px;
}
table tr td{
    width: 200px;
}
</style>
<style>
#intro:hover,#a1:hover,#a2:hover,#a3:hover {
	
    -webkit-animation-name: spin;
    -webkit-animation-duration: 500ms;
    -webkit-animation-iteration-count: 1;
    -webkit-animation-timing-function: linear;
    -moz-animation-name: spin;
    -moz-animation-duration: 500ms;
    -moz-animation-iteration-count: 1;
    -moz-animation-timing-function: linear;
    -ms-animation-name: spin;
    -ms-animation-duration: 500ms;
    -ms-animation-iteration-count: 1;
    -ms-animation-timing-function: linear;
    
    animation-name: spin;
    animation-duration: 500ms;
    animation-iteration-count: 1;
    animation-timing-function: linear;
}
@-ms-keyframes spin {
    from { -ms-transform: rotate(0deg); }
    to { -ms-transform: rotate(360deg); }
}
@-moz-keyframes spin {
    from { -moz-transform: rotate(0deg); }
    to { -moz-transform: rotate(360deg); }
}
@-webkit-keyframes spin {
    from { -webkit-transform: rotate(0deg); }
    to { -webkit-transform: rotate(360deg); }
}
@keyframes spin {
    from {
        transform:rotate(0deg);
    }
    to {
        transform:rotate(360deg);
    }
}
</style>
	<div class="grid_4"><!-- ตรงนี้นะ -->
		<div>
			<!--<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Export PDF</span></button>
			<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Back</span></button>-->
		</div><!-- ปุ่มส่งการบ้าน และ ปุ่ม Export PDF -->
		<div id="dotFixed" style="margin-top:-15px;margin-right:-15px;text-align:center;transition-duration:0.5s;position: fixed;z-index:9998;top: 200px;right: 0;width: 100px;height: 380px;border:0px solid lightblue;background-color:transparent;border-radius:14xpx;opacity:0.2;">
			<br>
			<a id="intro" style="cursor:pointer;" class="eop-tooltip" data="(Quality Time Report)"><img src="<?php echo base_url();?>images/EOP/icon/personality.png"></a><br><br>
			<a id="a1" style="cursor:pointer;" class="eop-tooltip" data="(Quality Size Report)"><img src="<?php echo base_url();?>images/EOP/icon/data.png"></a><br><br>
			<a id="a2" style="cursor:pointer;" class="eop-tooltip" data="(Quality Defect Report)"><img src="<?php echo base_url();?>images/EOP/icon/successfully.png"></a><br><br>
			<a id="a3" style="cursor:pointer;" class="eop-tooltip" data="กราฟ"><img src="<?php echo base_url();?>images/EOP/icon/meter.png"></a><br><br>
			<br>
		</div>
		<div class="grid_4" >
			<div class="da-panel collapsible">
				<div class="da-panel-header" id="intro_form">
					<span class="da-panel-title">
					<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
						คุณภาพโดยรวมของโปรแกรมด้านเวลา (Quality Time Report)
					</span>
				</div>
				<div class="da-panel-content">
					<form style="padding-top:23px;" class="da-form"  >
							<div >
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">เวลาทั้งหมดที่ใช้ในการพัฒนา</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="ActualTime" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการเวลา</h1>
										<br>
											<div id="Percent_time" ></div>
										<div class="da-panel-content with-padding">
										</div>
									</div>
								</div> <!-- da content area -->
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">เวลาทั้งหมดในเฟส Compile</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="Time_compile" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">เวลาทั้งหมดในเฟส Test</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="Time_test" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
							</div>
					</form>
				</div>
			</div>
		</div>
		
		<div class="grid_4" >
			<div class="da-panel collapsible">
				<div class="da-panel-header" id="t1">
					<span class="da-panel-title">
					<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
						คุณภาพโดยรวมของโปรแกรมด้านขนาด (Quality Size Report)
					</span>
				</div>
				<div class="da-panel-content">
					<form style="padding-top:23px;" class="da-form"  >
							<div >
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">ขนาดของโปรแกรมที่ใช้ในการพัฒนา</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="ActualSize" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">ความแม่นยำในการประมาณการขนาด</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="Percent_size" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
							</div>
					</form>
				</div>
			</div>
		</div>
		
		
		<div class="grid_4" >
			<div class="da-panel collapsible">
				<div class="da-panel-header" id="t2">
					<span class="da-panel-title">
					<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
						คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด(Quality Defect Report)
					</span>
				</div>
				<div class="da-panel-content">
					<form style="padding-top:23px;" class="da-form"  >
							<div >
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">DCKL</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="DCKL" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
								<div class="grid_2" >
									<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
										<h1 class="ppms_h1">DTKL</h1>
										<br>
										<div class="da-panel-content with-padding">
											<div id="DTKL" ></div>
										</div>
									</div>
								</div> <!-- da content area -->
							</div>
					</form>
				</div>
			</div>
		</div>
		
		
		<div class="grid_4" >
			<div class="da-panel collapsible">
				<div class="da-panel-header" id="t3">
					<span class="da-panel-title">
					<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
						คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด(Quality Defect Report)
					</span>
				</div>
				<div class="da-panel-content">
					
						<div >
							<div class="grid_2" >
								<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
									<h1 class="ppms_h1">Yield
									<button id="da-ex-summary" class="da-button blue large" style="float:right;">ประมวลผล</button>
									</h1>
									<br>
									<div class="da-panel-content with-padding">
									
										<div id="Yield" ></div>
									</div>
								</div>
							</div> <!-- da content area -->
							<div class="grid_2" >
								<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
									<h1 class="ppms_h1">Ratio</h1>
									<br>
									<div class="da-panel-content with-padding">
										<div id="Ratio" ></div>
									</div>
								</div>
							</div> <!-- da content area -->
						</div>
					
				</div>
			</div>
		</div>
		
	</div>




	<!-- Dialog ให้น้องเลิอกใน PDF -->
<div id="dialog_choose_pdf" style="display:none;">
<table id="da-ex-datatable-numberpaging" class="da-table t_homework">
                        <thead>
                             <tr>
                                <th style="display:none;">No.</th>
								<th>ลำดับ</th>
                                <th>หัวข้อ PDF</th>
                            </tr>
                        </thead>
                        <tbody>
							 <tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>1</td>
                                <td>รายงาน Actual Development Time</td>
                            </tr>
							<tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>2</td>
                               <td>รายงาน Actual Size Range </td>
                            </tr>
						</tbody>
                    </table>

</div>
<!-- Dialog ให้น้องเลิอกใน PDF -->
<!-- Dialog Yield -->
<div id="dialog_choose_Yield" style="display:none;">
	<div class="da-form-inline">
		<form id = "create_pg" class="da-form">			
		<input type="hidden" id ="program_id" value='<?php echo $id;?>' name = "program_id"> </input>
			<div class="da-form-row">
				<label>Phase เริ่มต้น </label>
				<div class="da-form-item large">
					<select name="phase_start" class="valid">
						
						<?php foreach ($phase as $row){?>
							<option value = <?php echo $row->phs_id;?> > <?php echo $row->phs_name;?></option>
						<?php }?>
					</select>
				</div>
			</div>
			<div class="da-form-row">
				<label>Phase สิ้นสุด </label>
				<div class="da-form-item large">
					<select name="phase_end" class="valid">
						
						<?php foreach ($phase as $row){?>
							<option value = <?php echo $row->phs_id; if($row->phs_id==3){ print ' selected'; } ?>> <?php echo $row->phs_name;?></option>
						<?php }?>
					</select>
				</div>
			</div>
		</form>
	</div>

</div>
<!-- Dialog ให้น้องเลิอกใน PDF -->
<script>
var seriesphase = [];
var dataphase = [];
var dateEstimate =[];
var dataLOCEstimate =[];
var dataLOCActual =[];
var dataLOCAfter =[];
var Percent_Estimate_Error_time = [];
var Percent_Estimate_Error_size = [];
var Time_compile = [];
var Time_test = [];
var Yields = [];
var DefectCompileKL = [];
var DefectTestKL = [];
var Ratio = [];
var chart_yield;
<?php
$i = 0;
foreach($Summary_program as $row){
	echo "dataphase[".$i."] = { name : '".$row->pg_name."',y : ".$row->time_actual."};";
	echo "dateEstimate[".$i."] = { name : '".$row->pg_name."',y : ".$row->time_estimate."};";
	echo "dataLOCEstimate[".$i."] = { name : '".$row->pg_name."',y : ".$row->psp_loc_e."};";
	echo "dataLOCActual[".$i."] = { name : '".$row->pg_name."',y : ".$row->psp_loc_a."};";
	echo "dataLOCAfter[".$i."] = { name : '".$row->pg_name."',y : ".$row->psp_loc_base."};";
	echo "Percent_Estimate_Error_time[".$i."] = { name : '".$row->pg_name."',y : ".$row->Percent_Estimate_Error_time."};";
	echo "Percent_Estimate_Error_size[".$i."] = { name : '".$row->pg_name."',y : ".$row->Percent_Estimate_Error_size."};";
    echo "seriesphase[".$i."] = '".$row->pg_name."';";
    $i++;
}
$j = 0;
foreach($Time_compile as $row){
	echo "Time_compile[".$j."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $j++;
}
$k=0;
foreach($Time_test as $row){
	echo "Time_test[".$k."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $k++;
}
$a=0;
foreach($Yiled as $row){
	echo "Yields[".$a."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $a++;
}
$b=0;
foreach($DCKL as $row){
	echo "DefectCompileKL[".$b."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $b++;
}
$c=0;
foreach($DTKL as $row){
	echo "DefectTestKL[".$c."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $c++;
}
$d=0;
foreach($Ratio as $row){
	echo "Ratio[".$d."] = { name : '".$row->pg_name."',y : ".$row->result."};";
    $d++;
}
?>


$(function () {
        $('#ActualTime').highcharts({
			chart: {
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
                categories: seriesphase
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
						data: dateEstimate

					},{
						name: 'เวลาที่ใช้จริง',
						data: dataphase
					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});



$(function () {
        $('#ActualSize').highcharts({
			chart: {
				type: 'line'
			},
			colors: ['#562F1E', '#AF7F24', '#263249', '#5F7F90', '#D9CDB6'],
            title: {
                text: 'Actual Size Chart',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories:seriesphase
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
                valueSuffix: ' LOC',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'จำนวนบรรทัดที่ประมาณการ',
						data: dataLOCEstimate

					},{
						name: 'จำนวนบรรทัดที่ใช้จริง',
						data: dataLOCActual
					},{
						name: 'จำนวนบรรทัดจากโปรแกรมเก่า',
						data: dataLOCAfter
					}
					]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});
$(function () {
        $('#Percent_time').highcharts({
			chart: {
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
                categories:seriesphase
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
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Time Estimating Accuracy',
						data: Percent_Estimate_Error_time

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});

$(function () {
        $('#Percent_size').highcharts({
			chart: {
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
                categories:seriesphase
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
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Size Estimating Accuracy',
						color: '#562F1E',
						data: Percent_Estimate_Error_size

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});

$(function () {
        $('#Time_compile').highcharts({
			chart: {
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
                categories:seriesphase
            },
            yAxis: {
                title: {
                    text: '% of Total Time'
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Compile Time',
						color: '#FF0000',
						data: Time_compile

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});


        $('#Time_test').highcharts({
			chart: {
				type: 'line'
			},
            title: {
                text: 'Unit-Test Time Range',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories:seriesphase
            },
            yAxis: {
                title: {
                    text: '% of Total Time'
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Unit-Test Time',
						color: '#FF00FF',
						data: Time_test

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase


		$('#DCKL').highcharts({
			chart: {
				type: 'line'
			},
            title: {
                text: 'Defect Found in Compile-Range',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories:seriesphase
            },
            yAxis: {
                title: {
                    text: 'Compile Defect Density '
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Compile Defect Density ',
						data: DefectCompileKL

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Yield
		
		
		
		$('#DTKL').highcharts({
			chart: {
				type: 'line'
			},
            title: {
                text: 'Defect Found in Test-Range',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories:seriesphase
            },
            yAxis: {
                title: {
                    text: 'Test Defect Density '
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Test Defect Density ',
						data: DefectTestKL

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Yield
		
		$('#Ratio').highcharts({
			chart: {
				type: 'line'
			},
            title: {
                text: 'Appraisal to Failure Ratio (A/FR)',
                x: -20 //center
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {
                categories:seriesphase
            },
            yAxis: {
                title: {
                    text: 'Appraisal to Failure Cost Ratio '
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' %',
				shared: true,
				useHTML: true
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'Test Defect Density ',
						data: Ratio

					}]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Yield
		
$(function () {
		var chart;	
		 $(document).ready(function() {
			 chart = new Highcharts.Chart({
			 //$('#Yield').highcharts({
				chart: {
					renderTo: 'Yield',
					type: 'line'
				},
				title: {
					text: 'Yiled',
					x: -20 //center
				},
				subtitle: {
					text: '',
					x: -20
				},
				xAxis: {
					categories:seriesphase
				},
				yAxis: {
					title: {
						text: 'Yield'
					},
					plotLines: [{
						value: 0,
						width: 1,
						color: '#808080'
					}]
				},
				tooltip: {
					valueSuffix: ' %',
					shared: true,
					useHTML: true
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'middle',
					borderWidth: 0
				},
				series: [{
							name: 'Yield',
							data: Yields
	
						}]
			});//เป็นส่วนของกราฟระยะเวลาในแต่ละ Yield
			 
		 });
		
		
	$("#da-ex-summary").click(function(){
		$( "#dialog_choose_Yield" ).dialog({
			resizable: false,
			title:'เลือก Phase การดูข้อมูล Yield',
			height:'auto',
			modal: true,
			width: 800,
			buttons: {
				"บันทึก" : function(){
					start_phase = $('[name=phase_start]').val();
					stop_phase = $('[name=phase_end]').val();
					id = $('[name=program_id').val();
					$.ajax({
						url:"<?php echo base_url();?>" + "index.php/OPPMS/summary/service_yeild",//input controller
						type:"POST",
						dataType: "json",
						data:{
							program_id: $('[name=program_id]').val(),
							start_phase: $('[name=phase_start]').val(),
							stop_phase:$('[name=phase_end]').val()
						},
						success:function(result){
							console.log(result);
							
							
							chart.series[0].setData(result);
							$.jGrowl("อัพเดทข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
						},// check send data success
						error:function(err){
							$.jGrowl("แก้ไขข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
						}
					});//ajax send
					
					
					$( this ).dialog( "close" );
				},
				"ยกเลิก": function() {
					$( this ).dialog( "close" );
				}

			}//ปิดปุ่ม button

		});//Comment Dialog
	});
});
		

$(document).ready(function(){

	$(".grid_3").css({
		"float":"left",
		"margin-left":"13%",
	});

	$("#button_export_pdf").click(function(){
		$( "#dialog_choose_pdf" ).dialog({
								resizable: false,
								title:'เลือก PDF ที่ต้องการ Export',
								height:'auto',
								modal: true,
								width: 800,
								buttons: {
									
									"ยกเลิก": function() {
										$( this ).dialog( "close" );
									}

								}//ปิดปุ่ม button

							});//Comment Dialog
	});
	
	
	
	/*############################################################################################*/
		$("#dotFixed").hover( function( ) {
			//$("#after-S").show();
			$("#after-S").css('opacity',1.0);
			$("#after-S").css('width','170px');
			$(this).css('width','150px');
			$(this).css('opacity',1.0);
			$(this).css('background-color','white');
			$(this).css('border','1px solid white');
			$(this).css('border-radius','14px');
			},function( ) {
				$(this).css('background-color','transparent');
				$(this).css('border','0px solid lightblue');
				$(this).css('width','100px');
				$(this).css('opacity',0.2);
				$("#after-S").css('opacity',0);
				$("#after-S").css('width','100px');
				//$("#after-S").hide();
			});
			
		$(document).on("click","#intro",function( ) {
			//$("#intro_form").focus();
			$(".eop-tooltip").hide();
			$('html, body').animate({ scrollTop: $("#intro_form").offset().top }, 800 ,function(){ $(".eop-tooltip").fadeIn();});
		});
		$(document).on("click","#a1",function( ) {
			//$("#t1").focus();
			$(".eop-tooltip").hide();
			$('html, body').animate({ scrollTop: $("#t1").offset().top }, 800 ,function(){ $(".eop-tooltip").fadeIn();});
		});
		$(document).on("click","#a2",function( ) {
			$(".eop-tooltip").hide();
			$('html, body').animate({ scrollTop: $("#t2").offset().top }, 800 ,function(){ $(".eop-tooltip").fadeIn();});
			//$("#t2").focus();
		});
		$(document).on("click","#a3",function( ) {
			$(".eop-tooltip").hide();
			$('html, body').animate({ scrollTop: $("#t3").offset().top }, 1000 ,function(){ $(".eop-tooltip").fadeIn();});
			//$("#t3").focus();
		});
		
	
});
</script>
