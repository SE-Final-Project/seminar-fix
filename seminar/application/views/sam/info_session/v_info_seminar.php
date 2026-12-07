<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
@Author: Orathai jantop ,Apisara noisirisuk
@Date: May 25, 2016
#Detail: Index page
-->

<!-- Calendar-year Plugin  -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url().$this->config->item("calendar")?>css/bootstrap-year-calendar.css">
<script src="<?php echo base_url().$this->config->item("calendar")?>js/bootstrap-year-calendar.js"></script>


<script type="text/javascript">

$(function() {
    var currentYear = new Date().getFullYear();

    $('#calendar').calendar({
        enableContextMenu: true,
        enableRangeSelection: true,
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
                    content += '<div class="event-tooltip-content">'
                                    + '<div class="event-name" style="color:' + e.events[i].color + '">' + e.events[i].name + '</div>';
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
            {
                id: 0,
                name: 'Google I/O',
                location: 'San Francisco, CA',
                startDate: new Date(currentYear, 4, 28),
                endDate: new Date(currentYear, 4, 29)
            },
            {
                id: 1,
                name: 'Microsoft Convergence',
                location: 'New Orleans, LA',
                startDate: new Date(currentYear, 2, 16),
                endDate: new Date(currentYear, 2, 19)
            },
            {
                id: 2,
                name: 'Microsoft Build Developer Conference',
                location: 'San Francisco, CA',
                startDate: new Date(currentYear, 3, 29),
                endDate: new Date(currentYear, 4, 1)
            },
            {
                id: 3,
                name: 'Apple Special Event',
                location: 'San Francisco, CA',
                startDate: new Date(currentYear, 8, 1),
                endDate: new Date(currentYear, 8, 1)
            },
            {
                id: 4,
                name: 'Apple Keynote',
                location: 'San Francisco, CA',
                startDate: new Date(currentYear, 8, 9),
                endDate: new Date(currentYear, 8, 9)
            },
            {
                id: 5,
                name: 'Chrome Developer Summit',
                location: 'Mountain View, CA',
                startDate: new Date(currentYear, 10, 17),
                endDate: new Date(currentYear, 10, 18)
            },
            {
                id: 6,
                name: 'F8 2015',
                location: 'San Francisco, CA',
                startDate: new Date(currentYear, 2, 25),
                endDate: new Date(currentYear, 2, 26)
            },
            {
                id: 7,
                name: 'Yahoo Mobile Developer Conference',
                location: 'New York',
                startDate: new Date(currentYear, 7, 25),
                endDate: new Date(currentYear, 7, 26)
            },
            {
                id: 8,
                name: 'Android Developer Conference',
                location: 'Santa Clara, CA',
                startDate: new Date(currentYear, 11, 1),
                endDate: new Date(currentYear, 11, 4)
            },
            {
                id: 9,
                name: 'LA Tech Summit',
                location: 'Los Angeles, CA',
                startDate: new Date(currentYear, 10, 17),
                endDate: new Date(currentYear, 10, 17)
            }
        ]
    });

    $('#save-event').click(function() {
        saveEvent();
    });
});



function editEvent(event) {
    $('#event-modal input[name="event-index"]').val(event ? event.id : '');
    $('#event-modal input[name="event-name"]').val(event ? event.name : '');
    $('#event-modal input[name="event-location"]').val(event ? event.location : '');
    $('#event-modal input[name="event-start-date"]').datepicker('update', event ? event.startDate : '');
    $('#event-modal input[name="event-end-date"]').datepicker('update', event ? event.endDate : '');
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
        startDate: $('#event-modal input[name="event-start-date"]').datepicker('getDate'),
        endDate: $('#event-modal input[name="event-end-date"]').datepicker('getDate')
    }

    var dataSource = $('#calendar').data('calendar').getDataSource();

    if(event.id) {
        for(var i in dataSource) {
            if(dataSource[i].id == event.id) {
                dataSource[i].name = event.name;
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
	<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
		<div class="panel-heading">
			<h4><strong>XXXXXX</strong></h4>
		</div>

		<div class="panel-body">
		<form action="<?php echo base_url() ?>index.php/###" method="post" id="frm_calendar" class="form-horizontal row-border">

		</form>

		<!-- Display calendar -->
		<div id="calendar" class="calendar"></div>

		<div class="form-group" id="btn_group" style="display:;">
			<div class="btn-toolbar">
				<button onclick="javascript:deleteEvent('list')" id="del_btn" style="display:none;" class="btn btn-lg btn-danger pull-left tooltips" data-trigger="hover" data-original-title="ลบวันสัมมนาที่เลือกออกจากปฏิทิน">ลบ</button>
				<button onclick="javascript:send_element()" class="btn btn-lg btn-success pull-right">บันทึก</button>
			</div>
		</div>
		<!-- หมายเหตุ -->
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
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">ปิด</span></button>
				<h4 class="modal-title">
					จัดการวันสัมมนา
				</h4>
			</div>
			<div class="modal-body">
				<input type="hidden" name="event-index" value="">
				<form class="form-horizontal">
					<div class="form-group">
						<label for="event-name" class="col-sm-4 control-label">ชื่อวันสัมมนา</label>
						<div class="col-sm-7">
							<input name="event-name" type="text" class="form-control"  placeholder="ระบุชื่อวันสัมมนา" />
						</div>
					</div>
					<div class="form-group">
						<label for="event-start-date" class="col-sm-4 control-label">วันที่</label>
						<div class="col-sm-7">
							<div class="input-group input-daterange" data-provide="datepicker">
								<input name="event-start-date" type="text" class="form-control" >
								<span class="input-group-addon">ถึง</span>
								<input name="event-end-date" type="text" class="form-control" >
							</div>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">

				<button type="button" style="float:left" class="btn btn-default tooltips" data-trigger="hover" data-original-title="ยกเลิกการทำรายการ" data-dismiss="modal">ยกเลิก</button>
				<button type="button" class="btn btn-danger tooltips" data-trigger="hover" data-original-title="ลบวันสัมมนาที่เลือกออกจากปฏิทิน" onclick="javascript:deleteEvent('day');" data-dismiss="modal">ลบ</button>
				<button type="button" class="btn btn-success" id="save-event">
					บันทึก
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Del Date on Calendar-->
<input id="del-start-date"  name="del-start-date"  type="hidden" class="form-control" />
<input id="del-end-date" name="del-end-date"  type="hidden" class="form-control" />
