<link href="<?php echo base_url();?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-select2/select2.min.js"></script> 
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script type="text/javascript">
var count = 0;
$( document ).ready(function(){
	
	call_chart(<?php echo json_encode($arr_cat); ?>,<?php echo json_encode($arr_data); ?>);

	$(document).on('change', ".select_opt", function() {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url($this->config->item("seps_folder")."attend/Attend_graph/get_summary");?>",
			data: {month:$("#opt_month").val(),year:$("#opt_year").val()},
			dataType : "json",
			success : function(data){
					call_chart(data['arr_cat'],data['arr_data']);
				}
		});
		call_chart();
	});
	
});

function call_chart(arr_cat,arr_data){
	
	Highcharts.chart('container', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'สถิติการมาเรียน'
    },
    subtitle: {
        text: 'test'
    },
    xAxis: {
        categories: arr_cat,
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'จำนวน (คน)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:.f} คน</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: arr_data
});
	
}
</script>
<head>

<style>

</style>
</head>
<!-- ......................................................................................................... -->

<body>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>test graph</h2>
				<div class="col-sm-2 pull-right" style="margin:10px;">			
					<select class="form-control select_opt" name="opt_month" id="opt_month">
						<?php foreach($th_month as $index=>$val){ 
								if($index != "0"){ ?>
							<option value="<?php echo $index; ?>" <?php echo (date("m")==$index)?"selected":""; ?>><?php echo $val; ?></option>
						<?php   }
							} 
						?>
					</select>
					<button type="button" class="btn btn-midnightblue btn-sm expand-button-new wrap" data-toggle="modal" data-target="#myModalDel"><i class="fa fa-search"></i></button>
					
				</div>
				<div class="col-sm-2 pull-right" style="margin:10px;">	
					<select class="form-control select_opt" name="opt_year" id="opt_year">
						<option value="<?php echo date("Y"); ?>"><?php echo date("Y")+543; ?></option>
						<option value="<?php echo date("Y")-1; ?>"><?php echo (date("Y")-1)+543; ?></option>
						<option value="<?php echo date("Y")-2; ?>"><?php echo (date("Y")-2)+543; ?></option>
					</select>
				</div>
			</div>
			<div class="panel-body">
					<div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>		
			</div>
			<!--<div class="panel-footer"></div>-->
		</div>
	</div>
</div>
</body>

<div class="container-fluid">
	<div class="modal fade" id="myModalDel" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<label class="modal-title" id="messenge_title">สถิติ</label>
				</div>
				
			
				<div class="modal-body">
				
				<div class="col-md-12">
	<div class="tab-container tab-default" width="90%">
	<h4>นักศึกษาใหม่ปีการศึกษา <?php //echo $input_year;?></h4>
		<ul class="nav nav-tabs">
	    <?php foreach ($arr_cat as $key => $value) { ?>
	    	<li class="<?php echo ($key==0)?'active':'';?>"><a href="#tab<?php echo $key;?>" data-toggle="tab"><?php echo $value; ?></a></li>
		<?php } ?>
	    </ul>
		<div class="tab-content">
			 <?php foreach ($arr_cat as $key => $value) { ?>
		    <div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="tab<?php echo $key;?>">
			    	<div class="table-responsive">
						<table class="table dataTable no-footer table-bordered tb1" style="width: 100%">
						   
						</table>
					</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
				
				
				</div>
				<div class="modal-footer">
				<button onclick="manage_attend()" class="btn btn-warning">ยืนยัน</button>
				<button type="button" class="btn btn-inverse pull-left" data-dismiss="modal" style="width: 62px;">ยกเลิก</button>
				</div>
				
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
</div>