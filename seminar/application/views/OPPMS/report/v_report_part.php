<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">

<!-- chart-->
<div class="grid_4" >
	<div class="da-panel-widget ppm_shadow" >
		<div id="graph_part" ></div>
	</div>
</div>
<div class="grid_4" >
	<div class="da-panel-widget ppm_shadow" >
		<div id="graph_part_reuse" ></div>
	</div>
</div>
<!-- end chart  -->
<script>
	$(function () {
		var part_data = <?php echo json_encode($part->result()); ?>;
		var part_categories = new Array();
		var part_size_a = new Array();
		var part_size_e = new Array();
		$.each(part_data,function(){
			part_categories.push(this.pa_name);
			part_size_a.push(parseInt(this.pa_size_a));
			part_size_e.push(parseInt(this.pa_size_e));
		});
		$('#graph_part').highcharts({
			chart: {
				type: 'column'
			},
			title: {
				text: 'การประมาณการ Part additions'
			},
			xAxis: {
	        categories: part_categories,
	        title: {
	            text: null
	        }
	    },
			yAxis: {
				allowDecimals: false,
				title: {
					text: 'Line Of Code (LOC)'
				}
			},
			tooltip: {

			},
			series: [{
	        name: 'ประมาณการ',
	        data: part_size_e
	    }, {
	        name: 'ที่ทำจริง',
	        data: part_size_a
	    }]
		});

	});

	var part_reuse_data = <?php echo json_encode($part_reuse->result()); ?>;
	var part_reuse_categories = new Array();
	var part_reuse_size_a = new Array();
	var part_reuse_size_e = new Array();
	$.each(part_reuse_data,function(){
		part_reuse_categories.push(this.rp_name);
		part_reuse_size_a.push(parseInt(this.rp_size_a));
		part_reuse_size_e.push(parseInt(this.rp_size_e));
	});

	$(function () {
		$('#graph_part_reuse').highcharts({
			chart: {
				type: 'column'
			},
			title: {
				text: 'การประมาณการ Part reuse'
			},
			xAxis: {
	        categories: part_reuse_categories,
	        title: {
	            text: null
	        }
	    },
			yAxis: {
				allowDecimals: false,
				title: {
					text: 'Line Of Code (LOC)'
				}
			},
			tooltip: {

			},
			series: [{
	        name: 'ประมาณการ',
	        data: part_reuse_size_e
	    }, {
	        name: 'ที่ทำจริง',
	        data: part_reuse_size_a
	    }]
		});
	});
</script>
