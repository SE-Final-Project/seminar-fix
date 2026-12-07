<!--
	นายธงชัย วัฒนชาติวงศ์
	แก้ไขล่าสุด วันที่ 9/11/2560
-->
<script src="<?php echo base_url(); ?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/exporting.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/data.js"></script>
<script src="<?php echo base_url();?>js/tooltip.js"></script>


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

<style>
	{
		width: 100%;
	}
	#setfont{
		width:25%;
			text-align: center;
       }
       .check_data{
			display:none;
       }
       .shoe_data{
			display:block;
       }
</style>
	<div class="col-md-12"><!-- ตรงนี้นะ -->
		<div>
			<!--<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Export PDF</span></button>
			<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Back</span></button>-->
		</div><!-- ปุ่มส่งการบ้าน และ ปุ่ม Export PDF -->
	
		<div class="col-md-12">
			<div class="panel panel-blue">
				<div class="panel-heading" id="">
					<span class="panel-title">
						<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
							คุณภาพโดยรวมของโปรแกรมด้านเวลา (Quality Time Report)
						</span>
				</div>
				<div class="panel-content">
					<form style="padding-top:23px;" class="form">
						<div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
									<div class="panel-heading">
										<h2>เวลาทั้งหมดที่ใช้ในการพัฒนา</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="ActualTime"></div>
									</div>
								</div>	
							</div>				
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>ความแม่นยำในการประมาณการเวลา</h2>
									</div>
									<div id="Percent_time"></div>
										<div class="panel-content with-padding"></div>
								</div>	
							</div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>เวลาทั้งหมดในเฟส Compile</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="Time_compile"></div>
									</div>
								</div>	
							</div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>เวลาทั้งหมดในเฟส Test</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="Time_test"></div>
									</div>
								</div>	
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-md-12">
			<div class="panel panel-blue">
				<div class="panel-heading" id="">
					<span class="panel-title">
						<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
							คุณภาพโดยรวมของโปรแกรมด้านขนาด (Quality Size Report)
					</span>
				</div>		
				<div class="panel-content">
					<form style="padding-top:23px;" class="form">
						<div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>ขนาดของโปรแกรมที่ใช้ในการพัฒนา</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="ActualSize"></div>
									</div>
								</div>	
							</div>				
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>ความแม่นยำในการประมาณการขนาด</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="Percent_size"></div>
									</div>	
								</div>	
							</div>					
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-md-12">
			<div class="panel panel-blue">
				<div class="panel-heading">
					<span class="panel-title">
						<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
							คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด (Quality Defect Report)
					</span>
				</div>		
				<div class="panel-content">
					<form style="padding-top:23px;" class="form">
						<div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>DCKL</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="DCKL"></div>
									</div>
								</div>	
							</div>				
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>DTKL</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="DTKL"></div>
									</div>
								</div>	
							</div>					
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-md-12">
			<div class="panel panel-blue">
				<div class="panel-heading" id="">
					<span class="panel-title">
						<img alt="" src="<?php echo base_url();?>images/icons/color/layout.png">
							คุณภาพโดยรวมของโปรแกรมด้านข้อผิดพลาด (Quality Defect Report)
					</span>
				</div>
				<div class="panel-content">
					<form style="padding-top:23px;" class="form">
						<div>
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>Yield</h2>
											<!--ปุ่มคำนวณ Yield-->
											<button type="button" class="btn btn-primary tooltips" style="float:right;" title = "คลิกเพื่อคำนวณค่า Yiled" align="right" id="yield-button">
												<i>คำนวณค่า Yield</i> 
											</button>
									</div>
									
									<div class="panel-content with-padding">
										<div id="Yield"></div>
									</div>
								</div>	
							</div>				
							<div class="col-md-6">
								<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);" style="color:white">
									<div class="panel-heading">
										<h2>Ratio</h2>
									</div>
									<div class="panel-content with-padding">
										<div id="Ratio"></div>
									</div>
								</div>	
							</div>					
						</div>
					</form>
				</div>
			</div>
		</div>

<div id="dialog_choose_pdf" style="display:none;">
	<table id="ex-datatable-numberpaging" class="table t_homework">
        <thead>
            <tr>
                <th style="display:none;">No.</th>
				<th>ลำดับ</th>
                <th>หัวข้อ PDF</th>
            </tr>
        </thead>
        <tbody>
			<tr style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                <td style="display:none;"></td>
                <td>1</td>
                <td>รายงาน Actual Development Time</td>
            </tr>
			<tr style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                <td style="display:none;"></td>
                <td>2</td>
				<td>รายงาน Actual Size Range</td>
            </tr>
		</tbody>
    </table>
</div>

<div id="modal_choose_Yield" style="display:none;" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<!--modal header-->
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">เลือก Phase การดูข้อมูล Yield</h2>
			</div>
			
			<!--modal body-->
			<form class="form-group">	
				<div class="modal-body form-horizontal row-border">
					<div class="form-group">
						<label for="inputPassword" class="col-md-3 control-label">Phase เริ่มต้น</label>
						<div class="col-md-8">
							<select name="phase_start" class="form-control phase_start">
								<?php foreach ($phase as $row){?>
									<option value = <?php echo $row->phs_id;?> > <?php echo $row->phs_name;?></option>
								<?php }?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-3 control-label ">Phase สิ้นสุด</label>
						<div class="col-md-8">
							<select name="phase_end" class=" form-control phase_end">
								<?php foreach ($phase as $row){?>
									<option value = <?php echo $row->phs_id; if($row->phs_id==3){ print ' selected'; } ?>> <?php echo $row->phs_name;?></option>
								<?php }?>
							</select>
						</div>
					</div>
				</div>
					
				<div class="modal-footer">
					<button type="button" class="btn btn-success btn-save" id="save-yield">บันทึก</button>
					<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;">ยกเลิก</button>
				</div>
			</form>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!--modal -->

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
					text: 'Yield',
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
		
	<!--มอดอล-->	
	$("#yield-button").click(function(){
	$("#modal_choose_Yield").modal();
		
	});
		$("#save-yield").click(function(){
					start_phase = $('[name=phase_start]').val();
					stop_phase = $('[name=phase_end]').val();
					id = $('[name=program_id').val();
					$.ajax({
						url:"<?php echo base_url();?>" + "index.php/OPPMS/Summary/service_yield",//input controller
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
						//$.jGrowl("อัพเดทข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
						},// check send data success
						error:function(err){
						$.jGrowl("แก้ไขข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
						}
						
					});
				
		})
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
	
		
	
});
</script>