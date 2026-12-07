<script src="<?php echo base_url(); ?>js/highcharts/highcharts.js"></script>
<script src="<?php echo base_url(); ?>js/highcharts/modules/exporting.js"></script>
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
<!-- รายงานเวลาทั้งหมด -->
<div class="col-md-6" >
    <div class="panel panel-primary"  data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
      style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
        <div class="panel-heading" >
          <i class="fa fa-users" style="font-size:20px">&nbsp;&nbsp;
            <b>รายงานเวลาทั้งหมดในเเต่ละส่วนของ PSP</b></i>
			
			
            <div class="panel-ctrls button-icon" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"></div>
        </div><br>
          <div class="panel-body" >
            <div class="form-group">
              <div class="col-md-12">
                <div class="col-md-6">
                    <span class="info_h">ชื่อ-นามสกุล : </span><?php echo $this->session->userdata('UsName'); ?>
                </div>
                <div class="col-md-6">
                  <span class="info_h">วันที่สร้าง : </span><?php echo abbreDate($detail->date_start); ?>
                </div>
              </div>
            </div><br> 
            <div class="form-group">
              <div class="col-md-12">
                <div class="col-md-6">
                  <span class="info_h">ชื่อโปรเจค :  </span><?php echo $detail->pj_name; ?>
                </div>
                <div class="col-md-6">
                  <span class="info_h">ชื่อโปรแกรม : </span><?php echo $detail->pg_name; ?>
                </div>
              </div>  
            </div><br>
            <div class="form-group">
              <div class="col-md-12">
                <div class="col-md-6">
                    <span class="info_h">อาจารย์ผู้สอน : </span>
                </div>
                <div class = "col-md-6">
                  <span class="info_h">ภาษา : </span><?php foreach($language as $row){ echo $row->lang_name."  ";}?>
                </div>
              </div>
            </div><br>
            <div class="form-group">
              <div class="col-md-12">
                <div class="col-md-6">
                  <span class="info_h">ชนิดของโปรแกรม :  </span><td><?php echo $detail->pspt_name; ?></td>
                </div>
              </div>
            </div>
          </div>
          <div class="panel-footer" >
            <div class="form-group">
              <div class="col-md-12">
                   <button id="button_export_pdf" class="btn btn-lg btn-default tooltips" style="float:right;">
                   <i class="fa fa-download">
                      Export
                  </i> 
                </button><br>
            </div>
          </div>
       </div>
      </div>
    </div>
<!-- End -->
<div class="col-md-6">
  <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
        style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);">
      <div class="panel-heading">
          <i class="fa fa-database" style="font-size:20px">&nbsp;&nbsp;
            <b>ความแม่นยำในการประมาณการเวลา</b>
          </i>
      </div><br>
          <div class="col-md-12">
              <div class="progress-pie-chart" data-percent="<?php echo $timepersent; ?>" style="margin-top: 5%;">
                <div class="ppc-progress">
                  <div class="ppc-progress-fill"></div>
                </div>
                <div class="ppc-percents">
                  <div class="pcc-percents-wrapper">
                  <span>%</span>
                  </div>
                </div>
              </div><br><br>
          </div>
              <div class="col-md-6" >
			  <div class = "panel-body">
                <center>
                  <div class="da-panel-widget ppm_shadow">
                    <b>เวลาประมาณการ : <?php echo $total_estimate_time->total_time; ?></b>
                  </div>
                </center>
              </div>
			 </div>
              <div class="col-md-6" >
			   <div class = "panel-body">
                <center>
                  <div class="da-panel-widget ppm_shadow">
                    <b>เวลาที่ใช้จริง : <?php echo $total_actual_time->total_time; ?></b>
                  </div>
                </center>
              </div>
			 </div>
          </div><!-- end กราฟ % ของความแม่นยำ -->
            </div>
          <div class = "col-md-6">
            <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
                style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);">
                <div class="panel-heading">
                    <i class="fa fa-pie-chart" style="font-size:20px">&nbsp;&nbsp;
                      <b>อัตราเวลาที่ใช้พัฒนาในแต่ละเฟส</b>
                    </i>
                </div>
                  <div id="pie_chart"></div>
              </div>
            </div><!-- end กราฟ % ของความแม่นยำ -->

          <div class="col-md-6"><!-- chart line time of phase -->
            <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
                style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);">
                  <div class="panel-heading">
                    <i class="fa fa-bar-chart" style="font-size:20px">&nbsp;&nbsp;
                      <b>กราฟแสดงเวลาทั้งหมดในแต่ละส่วนของ PSP</b>
                    </i>
                  </div>
                    <div id="graph_time_phase" ></div>
            </div>
          </div>  <!-- end chart line time of phase -->

<div class="modal fade" id="dialog_choose_pdf" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-info">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h2 class="modal-title">เลือก PDF ที่ต้องการ Export</h2>
        </div>
        <div class="modal-body">
          <table class="table table-striped" id="tblGrid">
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
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportTimeLog/' . $pg_id);?>">รายงานตารางเวลา</a></td>
                            </tr>

               <tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>2</td>
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportDefectLog/'. $pg_id);?>">รายงานข้อผิดพลาด</a></td>
                            </tr>

               <tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>3</td>
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportPdfPlanSum/'. $pg_id);?>">รายงานการวางแผนทั้งหมด</a></td>
                            </tr>
              </div>
                        </tbody>
          </table>
    </div>
        <div class="modal-footer">
          <button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
        </div>
        
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
  </div><!-- /.modal -->




<div class="modal fade" id="dialog_choose_pdf" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <table id="da-ex-datatable-numberpaging" class="da-table">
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
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportTimeLog/' . $pg_id);?>">รายงานตารางเวลา</a></td>
                            </tr>

               <tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>2</td>
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportDefectLog/'. $pg_id);?>">รายงานข้อผิดพลาด</a></td>
                            </tr>

               <tr  style="cursor:pointer" class="eop-tooltip" data="คลิกเพื่อ Export PDF">
                                <td style="display:none;"></td>
                                <td>3</td>
                                <td><a href="<?php echo base_url('index.php/OPPMS/report/ExportPdfPlanSum/'. $pg_id);?>">รายงานการวางแผนทั้งหมด</a></td>
                            </tr>
              </div>
                        </tbody>
                    </table>
        <div class="modal-footer">
          <button class="<?php echo $this->config->item('cls_cancel');?>   btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
        </div>
    </div> --><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div>
<!-- Dialog ให้น้องเลิอกใน PDF -->
<?php
  if(isset($v_size)){
    echo $v_size;
  }
  if(isset($v_part)){
    echo $v_part;
  }
  if(isset($v_sche)){
    echo $v_sche;
  }
  if(isset($v_task)){
    echo $v_task;
  }
 ?>

<script>
// $(".da-circular-stat").daCircularStat();
var dataphase = [];
var seriesphase = [];
<?php
$i = 0;
foreach($timesec as $row){
    echo "dataphase[".$i."] = { name : '".$row->phs_name."',y : ".$row->timesec."};";
    echo "seriesphase[".$i."] = '".$row->phs_name."';";
    $i++;
}
?>
console.log(dataphase);
console.log(seriesphase);

// กราฟอธิบายส่วนกราฟเส้น แสดงเวลาทำงานในแต่ละเฟส
$(function () {
        $('#graph_time_phase').highcharts({
            title: {
                text: '',
                x: -20 //center
            },
            subtitle: {
                text: 'แบ่งตามระยะของ Phase',
                x: -20
            },
            xAxis: {
                categories: seriesphase
            },
            yAxis: {
                title: {
                    text: 'ระยะเวลา( วินาที )'
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: {
                valueSuffix: ' วินาที'
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle',
                borderWidth: 0
            },
            series: [{
                name: 'เวลาที่ทำได้',
                data: dataphase
            }]
        });//เป็นส่วนของกราฟระยะเวลาในแต่ละ Phase
});
//end highcharts กราฟเส้น

//pie highcharts กราฟวงกลม
$(function () {
    $('#pie_chart').highcharts({
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
       /*  title: {
            text: 'อัตราเวลาที่ใช้พัฒนาในแต่ละเฟส'
        }, */
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                    style: {
                        color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                    }
                }
            }
        },
        series: [{
            name: "Percent",
            colorByPoint: true,
            data: dataphase
        }]
    });
});
//end pie highcharts กราฟวงกลม
</script>
<script>
  $(function(){
    var $ppc = $('.progress-pie-chart'),
    percent = parseInt($ppc.data('percent')),
    deg = 360*percent/100;
    if (percent > 50) {
    $ppc.addClass('gt-50');
    }
    $('.ppc-progress-fill').css('transform','rotate('+ deg +'deg)');
    $('.ppc-percents span').html(percent+'%');
  });
</script>

<script>
  $(document).ready(function(){

  $(".grid_3").css({
    "float":"left",
    "margin-left":"13%",
  });


  $("#button_export_pdf").click(function(){
    $( "#dialog_choose_pdf" ).modal({
                resizable: false,
                height:'auto',
                modal: true,
                width: 800,
                buttons: {
                  "ยกเลิก": function() {
                    $( this ).modal( "close" );
                  }

                }//ปิดปุ่ม button

              });//Comment Dialog
  });
  });

</script>