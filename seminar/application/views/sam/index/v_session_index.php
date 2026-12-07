<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
@Author: Jiranun
@Date: May 25, 2016
#Detail: Index page
-->

<!-- Calendar-year Plugin  -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url().$this->config->item("calendar")?>css/bootstrap-year-calendar.css">
<script src="<?php echo base_url().$this->config->item("calendar")?>js/bootstrap-year-calendar.js"></script>
<!-- Call JS Main -->
<script type="text/javascript" src="<?php echo base_url()."js/".$this->config->item("sms_folder")."seminar_js.js"; ?>"></script>
<?php include ("application/views/".$this->config->item("sms_folder")."/center_js_seminar.php"); ?>
<style type="text/css">
	.day-content:hover {
		font-size: 150%;
		color: white;
		background-color: grey !important;
	}
</style>
<script type="text/javascript">
function return_human(time){
  var timestamp= time;
  var todate=new Date(timestamp).getDate();
  var tomonth=new Date(timestamp).getMonth()+1;
  var toyear=new Date(timestamp).getFullYear();
  var original_date=tomonth+'/'+todate+'/'+toyear;
  return original_date;
}
$( document ).ready(function () {
    var currentYear = new Date().getFullYear();
    var currentMonth = new Date().getMonth();
    var currentDate = new Date().getDate();
    var redDateTime = new Date(currentYear, currentMonth, currentDate).getTime();
    var test = new Date().getTime();


    //alert(return_human(new Date()));
    //alert(return_human(new Date(currentYear, currentMonth, currentDate)));
    $('#calendar').calendar({
        enableContextMenu: true,
        enableRangeSelection: true,
        customDayRenderer: function(element, date) {

           if(date.getTime() == redDateTime) {
                console.log(return_human(redDateTime)+'::'+return_human(date.getTime())+'::'+return_human(test));
                $(element).css('font-weight', 'bold');
                //$(element).css('font-size', '30px');
                $(element).css('color', 'black');
                console.log(element.offset().top);
            }
        },
        contextMenuItems:[
            {
                text: 'Update',
                click: editEvent
            },
            {
                text: 'Delete',
                click: deleteEvent
            }
        ],
        selectRange: function(e) {
            editEvent({ startDate: e.startDate, endDate: e.endDate });
        },
        mouseOnDay: function(e) {
            if(e.events.length > 0) {
                var content = '';
                for(var i in e.events) {
                    var round = parseInt(e.events[i].id)+1;
                    content += '<div class="event-tooltip-content">'
                                    + '<div class="event-name" style="color:' + e.events[i].color + '">' + e.events[i].name
                                    + '| รอบที่ ' + round + '</div>';
                                    + '</div>';
                }

                $(e.element).popover({
                    trigger: 'manual',
                    container: 'body',
                    html:true,
                    content: content
                });

                $(e.element).popover('show');
            }
        },
        mouseOutDay: function(e) {
            if(e.events.length > 0) {
                $(e.element).popover('hide');
            }
        },
        dayContextMenu: function(e) {
            $(e.element).popover('hide');
        },
        dataSource: [
          <?php
          /*
          $UsID = $this->session->userdata("UsID");
          $qu_person = $m_person->get_student_by_id($UsID);
          if(!empty($qu_person["ps_person_id"])){


          }*/

            if($rs_ss->num_rows() > 0){
              $i=0;
              foreach($rs_ss->result() as $row){
                $parts = explode('-',$row->ss_date);
                $d = $parts[2];
                $m = $parts[1]-1;
                $y = $parts[0];
          ?>
          {
                id: '<?php echo $i?>',
                name: 'วันสัมมนา ',
                group: '<?php echo $row->sg_gp_id; ?>',
                startDate: new Date(currentYear, <?php echo $m;?>, <?php echo $d; ?>),
                endDate: new Date(currentYear, <?php echo $m;?>, <?php echo $d; ?>)
          },
            <?php
                $i++;
                }
              }
            ?>
        ]
    });

    $('#save-event').click(function() {
        saveEvent();
    });
});



function editEvent(event) {
    $('#event-modal input[name="event-index"]').val(event ? event.id : '');
    $('#event-modal input[name="event-name"]').val(event ? event.name : '');
    $('#event-modal input[name="event-group"]').val(event ? event.group : '');
    $('#event-modal input[name="event-start-date"]').datepicker('update', event ? event.startDate : '');
    //$('#event-modal input[name="event-end-date"]').datepicker('update', event ? event.endDate : '');

    var sDate = event.startDate ;
	var date = sDate.getDate();
    var month = (sDate.getMonth()+1);
	var str_dates = date + " " + get_month(month-1) + " " + parseInt(sDate.getFullYear()+543);
    if(month<10){
      month = "0"+month;
    }

    if(date<10){
      date = "0"+date;
    }
    var Dates = sDate.getFullYear() + "-" + month + "-" + date;
    //$("#event-id").text(event.id);



    var group = document.getElementById("round["+Dates+"]").value;
    console.log(Dates +  "--> " + group);
    document.getElementById("date_seminar").innerHTML = " | " + str_dates ;

    $.ajax({
      type: 'POST',
      url: '<?php echo site_url()?>/sam/session_index/check',
      data: {date : Dates, group : group},
      success : function(data){
        $("#tb_list").html(data);

      }
    });//end ajax

    $('#event-modal').modal();
}



function deleteEvent(event) {
    var dataSource = $('#calendar').data('calendar').getDataSource();

    for(var i in dataSource) {
        if(dataSource[i].id == event.id) {
            dataSource.splice(i, 1);
            break;
        }
    }

    $('#calendar').data('calendar').setDataSource(dataSource);
}

function saveEvent() {
    var event = {
        id: $('#event-modal input[name="event-index"]').val(),
        name: $('#event-modal input[name="event-name"]').val(),
        group: $('#event-modal input[name="event-group"]').val(),
        startDate: $('#event-modal input[name="event-start-date"]').datepicker('getDate'),
        endDate: $('#event-modal input[name="event-end-date"]').datepicker('getDate')
    }

    var dataSource = $('#calendar').data('calendar').getDataSource();

    if(event.id) {
        for(var i in dataSource) {
            if(dataSource[i].id == event.id) {
                dataSource[i].name = event.name;
                dataSource[i].group = event.group;
                dataSource[i].startDate = event.startDate;
                dataSource[i].endDate = event.endDate;
            }
        }
    }
    else
    {
        var newId = 0;
        for(var i in dataSource) {
            if(dataSource[i].id > newId) {
                newId = dataSource[i].id;
            }
        }

        newId++;
        event.id = newId;

        dataSource.push(event);
    }

    $('#calendar').data('calendar').setDataSource(dataSource);
    $('#event-modal').modal('hide');
}


</script>

<!-- Calendar -->
<div class="row">
	<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
		<div class="panel-heading panel_table_iserl" >
			<h2>ปฏิทินการสัมมนา</h2>
		</div>

		<div class="panel-body">
		<form action="<?php echo base_url() ?>index.php/###" method="post" id="frm_calendar" class="form-horizontal row-border">

		</form>

		<!-- Display calendar -->
		<div id="calendar" class="calendar"></div>

		<div class="form-group" id="btn_group" style="display:;">
			<div class="btn-toolbar">
				<button onclick="javascript:deleteEvent('list')" id="del_btn" style="display:none;" class="btn btn-lg btn-danger pull-left tooltips" data-trigger="hover" data-original-title="ลบวันสัมมนาที่เลือกออกจากปฏิทิน">ลบ</button>
				<!--button onclick="javascript:send_element()" class="btn btn-lg btn-success pull-right">บันทึก</button-->
			</div>
		</div>
		<!-- หมายเหตุ -->
    <!--
		<div class="alert alert-inverse">
			<font color="black">
			<span><strong>หมายเหตุ: </strong></span>
			<i class="ti ti-comment-alt" style="background:rgb(0, 200, 83);"></i>
				<label class="icon-name">  กรอบสีเขียว คือ วันที่ปัจจุบัน   |  </label>&nbsp;
			<i class="ti ti-comment-alt" style="background:<?php echo $this->config->item("mark_red");?>;"></i>
				<label class="icon-name">  กรอบสีแดง คือ การบ่งบอกถึงวันที่ต้องการบันทึก หรือ ลบ   |  </label>&nbsp;
			<i class="ti ti-comment-alt" style="background:<?php echo $this->config->item("mark_blue");?>;"></i>
				<label class="icon-name"> กรอบสีฟ้า คือ วันที่ของวันสัมมนาที่ถูกบันทึกแล้ว</label>
			</font>
		</div>
  -->

		</div> <!-- panel-body -->
	</div>
</div>


<!-- Modal -->
<div class="modal modal-wide fade" id="event-warning" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">ปิด</span></button>
				<h4 class="modal-title">
					แจ้งเตือน !!!
				</h4>
			</div>
			<div class="modal-body">

				<div id="alert_rangDate" class="alert alert-dismissable alert-danger" style="display:none" >
					<i class="ti ti-alert"></i>&nbsp; <label id="alert_text" />
				</div>
			</div>
		</div>
	</div>
</div>




<div class="modal modal-wide fade" id="event-modal" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
		<div class="panel panel-default">
			<div class="panel-heading panel_modal_iser">
				<h2>ข้อมูลการสัมมนา</h2>
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
			</div>
			<div class="panel-body">
				<div class="col-md-12">
					<div class="panel panel-default">
						<div class="panel-heading panel_table_iserl">
							<h2>ลำดับการสัมมนา </h2>
							<span id="date_seminar" style="color:white;"></span>
								<!-- [START] evaluation_btn -->
								<div class="panel-ctrls" id="evaluation_btn"> </div>
								<script type="text/javascript">
									$(document).ready(function(){
										var tmp_isTeacher;
										$.post("<?php echo site_url()?>"+"/sam/Preview/check_teacher",{
											//no req.
										}, function(result) {
											var tmp_isTeacher = JSON.parse(result);
											if (tmp_isTeacher == 'true') {
												$('#evaluation_btn').append('<a href="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."evaluation"?>" class="btn btn-inverse" >ประเมิน</a>');
											}
										});
									});
								</script>
								<!-- [END] evaluation_btn -->
						</div>
						<div class="panel-body no-padding" >
							<table id="tb_seminar" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
								<thead>
									<tr>
										<th style="text-align:center 3%">ลำดับ</th>
										<th style="text-align:center">ชื่อ-นามสกุล</th>
									</tr>
								</thead>
								<tbody id="tb_list">
								</tbody>

							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal">ปิด</button>
			</div>
		</div>
		</div>
	</div>
</div>

<!-- Del Date on Calendar-->
<input id="del-start-date"  name="del-start-date"  type="hidden" class="form-control" />
<input id="del-end-date" name="del-end-date"  type="hidden" class="form-control" />

<?php
  if($rs_ss->num_rows() > 0){
    $seq=0;
    foreach($rs_ss->result() as $row){
      $parts = explode('-',$row->ss_date);
      $d = $parts[2];
      $m = $parts[1];
      $y = $parts[0];
      $date = $y."-".$m."-".$d;
  ?>
      <input id="round[<?php echo $date;?>]" name="round[]" value="<?php echo $row->sg_gp_id;?>"  type="hidden" class="form-control" />
  <?php
    $seq++;
    }
  }
  ?>
