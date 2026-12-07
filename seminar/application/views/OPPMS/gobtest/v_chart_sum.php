<script src="<?php echo base_url(); ?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.metadata.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/core/plugins/dandelion.circularstat.min.js"></script>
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
.progress-pie-chart {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  background-color: #E5E5E5;
  position: relative;
}
.progress-pie-chart.gt-50 {
  background-color: #81CE97;
}

.ppc-progress {
  content: "";
  position: absolute;
  border-radius: 50%;
  left: calc(50% - 100px);
  top: calc(50% - 100px);
  width: 200px;
  height: 200px;
  clip: rect(0, 200px, 200px, 100px);
}
.ppc-progress .ppc-progress-fill {
  content: "";
  position: absolute;
  border-radius: 50%;
  left: calc(50% - 100px);
  top: calc(50% - 100px);
  width: 200px;
  height: 200px;
  clip: rect(0, 100px, 200px, 0);
  background: #81CE97;
  transform: rotate(60deg);
}
.gt-50 .ppc-progress {
  clip: rect(0, 100px, 200px, 0);
}
.gt-50 .ppc-progress .ppc-progress-fill {
  clip: rect(0, 200px, 200px, 100px);
  background: #E5E5E5;
}

.ppc-percents {
  content: "";
  position: absolute;
  border-radius: 50%;
  left: calc(50% - 173.91304px/2);
  top: calc(50% - 173.91304px/2);
  width: 173.91304px;
  height: 173.91304px;
  background: #fff;
  text-align: center;
  display: table;
}
.ppc-percents span {
  display: block;
  font-size: 2.6em;
  font-weight: bold;
  color: #81CE97;
}

.pcc-percents-wrapper {
  display: table-cell;
  vertical-align: middle;
}

.progress-pie-chart {
  margin: 50px auto 0;
}
</style>

	<div class="grid_3_center" >
		<div>
			<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Export PDF</span></button>
			<button  id="button_export_pdf" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/pdf_documents_1.png" />&nbsp;Back</span></button>
		</div><!-- ปุ่มส่งการบ้าน และ ปุ่ม Export PDF -->
		<div class="grid_4">
			<div class="da-panel-widget ppm_shadow" >
				<div id="ActualTime" ></div>
			</div>
		</div>
		<div class="grid_4">
			<div class="da-panel-widget ppm_shadow" >
				<div id="ActualSize" ></div>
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

<script> 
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
<script>
var seriesphase = [];
var dataActual = [];
var dataEstimate =[];

<?php 
$i = 0;
foreach($Summary_program as $row){
	echo "dataActual[".$i."] = { name : '".$row->pg_name."',y : ".$row->Time_a."};";
	echo "dataEstimate[".$i."] = { name : '".$row->pg_name."',y : ".$row->Time_e."};";
    echo "seriesphase[".$i."] = '".$row->pg_name."';";
    $i++;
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
                categories: ['คลังสินค้า-1','คลังสินค้า-2','คลังสินค้า-3','คลังสินค้า-4','คลังสินค้า-5','คลังสินค้า-6']
		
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
						data: dataEstimate
						
					},{
						name: 'เวลาที่ใช้จริง',
						data: dataActual	
					},
					]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase 
}); 



$(function () {
        $('#ActualSize').highcharts({
			chart: {
				type: 'line'
			},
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
                valueSuffix: ' LOC'
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
						name: 'ค่าเฉลี่ยเวลาที่ประมาณการในการพัฒนา',
						data: dataEstimate
						
					},{
						name: 'ค่าเฉลี่ยเวลาที่ใช้จริงในการพัฒนา',
						data: dataActual	
					}
					]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase 
});
</script>