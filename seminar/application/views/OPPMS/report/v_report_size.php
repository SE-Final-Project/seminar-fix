<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<style>
.progress-pie-chart_reuse {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  background-color: #E5E5E5;
  position: relative;
}
.progress-pie-chart_reuse.gt-50_reuse {
  background-color: #81CE97;
}

.ppc-progress_reuse {
  content: "";
  position: absolute;
  border-radius: 50%;
  left: calc(50% - 100px);
  top: calc(50% - 100px);
  width: 200px;
  height: 200px;
  clip: rect(0, 200px, 200px, 100px);
}
.ppc-progress_reuse .ppc-progress-fill_reuse {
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
.gt-50_reuse .ppc-progress_reuse {
  clip: rect(0, 100px, 200px, 0);
}
.gt-50_reuse .ppc-progress_reuse .ppc-progress-fill_reuse {
  clip: rect(0, 200px, 200px, 100px);
  background: #E5E5E5;
}

.ppc-percents_reuse {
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
.ppc-percents_reuse span {
  display: block;
  font-size: 2.6em;
  font-weight: bold;
  color: #81CE97;
}

.pcc-percents-wrapper_reuse {
  display: table-cell;
  vertical-align: middle;
}

.progress-pie-chart_reuse {
  margin: 50px auto 0;
}
</style>
<div class="col-md-6" >
	<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
                style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);">
    <div class="panel-heading">
      <div id="graph_loc"></div>
    </div> <!-- End da panel content -->
	</div>
</div>
<div class="col-md-6">
  <div class="da-panel-widget  ppm_shadow" >
    <?php if ($detail->pspt_id != 1){ ?>
      <h1 class="ppms_h1">ความแม่นยำในการประมาณการขนาด</h1>
  		<div class="progress-pie-chart_reuse" data-percentreuse="<?php echo $sizepersent; ?>" style="margin-top: 5%;">
  		  <div class="ppc-progress_reuse">
  			<div class="ppc-progress-fill_reuse"></div>
  		  </div>
  		  <div class="ppc-percents_reuse">
  			<div class="pcc-percents-wrapper_reuse">
  			  <span>%</span>
  			</div>
  		  </div>
  		</div>
    <?php }else{ ?>
      <center>ยังไม่พร้อมใช้งาน</center>
    <?php } ?>

  </div>
	<div class="col-md-6">
		<div class="da-panel-widget ppm_shadow">
      <b>ความเร็ว : <?php echo number_format($avg->avg_loc_per_hr,0); ?> LOC/HOUR</b>
		</div>
	</div>

  <div class="col-md-6">
		<div class="da-panel-widget ppm_shadow">
			<b>ขนาดของโปรแกรมเดิม : <?php echo $Estimate->row()->psp_loc_base; ?> LOC</b>
		</div>
	</div>

	<div class="col-md-6">
		<div class="da-panel-widget ppm_shadow">
			<b>ขนาดที่ประมาณการ : <?php echo $Estimate->row()->psp_loc_e; ?> LOC</b>
		</div>
	</div>

	<div class="col-md-6">
		<div class="da-panel-widget ppm_shadow">
			<b>ขนาดที่ทำจริง : <?php echo $Estimate->row()->psp_loc_a; ?> LOC</b>
		</div>
	</div>
</div>
<?php if ($detail->pg_pg_id != 0): ?>
  <div class="col-md-12" >
    <div class="da-panel-widget ppm_shadow" >
      <div class="da-panel-content">
        <div id="graph_loc_diff">

        </div>
      </div> <!-- End da panel content -->
    </div>
  </div>
<?php endif; ?>


<script>
	$(function(){
	  var $ppc_reuse = $('.progress-pie-chart_reuse'),
		percent_reuse = parseInt($ppc_reuse.data('percentreuse')),
		deg_reuse = 360*percent_reuse/100;
	  if (percent_reuse > 50) {
		$ppc_reuse.addClass('gt-50_reuse');
	  }
	  $('.ppc-progress-fill_reuse').css('transform','rotate('+ deg_reuse +'deg)');
	  $('.ppc-percents_reuse span').html(percent_reuse+'%');
	});

    var data_loc = <?php echo json_encode($Loc->result()); ?>;
    var arr_lan = Array();
    var arr_blank = Array();
    var arr_code = Array();
    var arr_comment = Array();
    $.each(data_loc,function(){
      arr_blank.push(parseInt(this.loc_blank));
      arr_code.push(parseInt(this.loc_code));
      arr_comment.push(parseInt(this.loc_comment));
      arr_lan.push(this.loc_language);
    });
    $("#graph_loc").highcharts({
        title: {
          text: "ขนาดของโปรแกรม"
        },
        chart: {
            type: 'column'
        },
        xAxis: {
            categories: arr_lan,
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'จำนวนบรรทัดของโค้ด (LOC)'
            }
        },
        plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
        },
        series: [{
            name: 'จำนวนบรรทัดของโค้ด (LOC)',
            data: arr_code

        }, {
            name: 'จำนวนบรรทัดว่างเปล่า (Blank)',
            data: arr_blank

        }, {
            name: 'จำนวนบรรทัดหมายเหตุ (Comment)',
            data: arr_comment
        }]
    });

    var data_loc_diff = <?php echo json_encode($data_diff_lan); ?>;
    console.log(data_loc_diff);
    var arr_lan_diff = Array();
    var arr_add = Array();
    var arr_same = Array();
    var arr_modified = Array();
    var arr_removed = Array();
    $.each(data_loc_diff,function(index){
      $.each(this,function(){
        switch (this.loct_name) {
          case "added":
            arr_add.push(parseInt(this.loc));
            break;
          case "same":
            arr_same.push(parseInt(this.loc));
            break;
          case "modified":
            arr_modified.push(parseInt(this.loc));
            break;
          case "removed":
            arr_removed.push(parseInt(this.loc));
            break;
          default:
            break
        }
      });
      arr_lan_diff.push(index);
    });

    $("#graph_loc_diff").highcharts({
        title: {
          text: "เปรียบเทียบขนาดโปรแกรม"
        },
        chart: {
            type: 'column'
        },
        xAxis: {
            categories: arr_lan_diff,
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'จำนวนบรรทัดของโค้ด (LOC)'
            }
        },
        plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
        },
        series: [{
            name: 'เพิ่มเติม',
            data: arr_add

        }, {
            name: 'ปรับปรุงแก้ไข้',
            data: arr_modified

        }, {
            name: 'นำกลับมาใช้ใหม่',
            data: arr_same
        }, {
            name: 'ลบ',
            data: arr_removed
        }]
    });

</script>