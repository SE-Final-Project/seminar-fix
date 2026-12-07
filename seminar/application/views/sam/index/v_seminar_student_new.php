<?PHP
/*
* v_seminar_student_new
* Show all information about student
* @input
* @output Input form of position
* @author
* @Create Date 2561-01-20
*/
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<script type="text/javascript">
  $(document).ready(function(){

    //[START] defined tmp variable
    var tmp_ps_details;
    $.post("<?php echo site_url()?>"+"/sam/Student_index3/get_ps_details_ajax",{}, function(result) {
      tmp_ps_details = JSON.parse(result);
			tmp_ps_details = tmp_ps_details[0];

      if (tmp_ps_details.jou_id != null) {
        $('#article').text(tmp_ps_details.jou_title);
				$('#article').attr('title',tmp_ps_details.jou_title);
      } else if (tmp_ps_details.pro_id != null) {
        $('#article').text(tmp_ps_details.pro_title);
				$('#article').attr('title',tmp_ps_details.pro_title);
      } else {
        $('#article').text('ยังไม่ส่งบทความสัมมนา');
      }

      if (tmp_ps_details.thm_id != null) {
        $('#theme').text(tmp_ps_details.thm_title);
				$('#theme').attr('title',tmp_ps_details.thm_title);
      } else {
        $('#theme').text('ยังไม่ส่งบทความสัมมนา');
      }

      if (tmp_ps_details.ss_id != null) {
        $('#ss_date').text(tmp_ps_details.ss_date);
      } else {
        $('#ss_date').text('ยังไม่ถูกจัดวันที่ขึ้นสัมมนา');
      }

			if (tmp_ps_details.is_evaluated == '1') {
        $('#is_evaluated_span').text('ผ่านการสัมมนา');
				$('#is_evaluated_span').css('color', 'green');
      } else {
        $('#is_evaluated_span').text('รอการสัมมนา');
				$('#is_evaluated_span').css('color', 'blue');
      }

      if (tmp_ps_details.rank_id != null) {
        $('#rank').text(tmp_ps_details.rank_seq);
				$('#rank').append(' <a name="seminar_ranking_table_detail_btn" class="btn btn-info" data-toggle="tooltip" title="ดูรายละเอียด"><i class="ti ti-info"></i></a>');
				$('#seminar_ranking_list_modal_header').text('วันที่ขึ้นสัมมนาประจำวันที่ '+tmp_ps_details.ss_date);
			} else {
        $('#rank').text('ยังไม่ถูกจัดลำดับการขึ้นสัมมนา');
      }

			if (tmp_ps_details.mc_date != null) {
        $('#mc_date').text(tmp_ps_details.mc_date);
				if (tmp_ps_details.mc_duration == '1') {
					$('#mc_duration').text('ช่วงต้น');
				} else if (tmp_ps_details.mc_duration == '2') {
					$('#mc_duration').text('ช่วงปลาย');
				}
				$('#mc_div').show();
      } else {
        $('#mc_div').hide();
      }

      $('#group').text(tmp_ps_details.gp_master_name);
			$('#ss_date').append(' <a name="session_table_detail_btn" class="btn btn-info" data-toggle="tooltip" title="ดูรายละเอียด"><i class="ti ti-info"></i></a>');
    });
    //[END] defined tmp variable

		// [START] define seminar session table
		var session_table = $("#session_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
        "searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
	  });// [END] define seminar session table
		$(document).on("click","a[name='session_table_detail_btn']", function (e) {
			get_all_session_by_year();
			$('#session_table_modal').modal('show');
		});
    function get_all_session_by_year() {
      // show seminar session table data
			var year = parseInt(tmp_ps_details.ps_year) + 543;
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_all_session_by_year_ajax",{
        post_year : year
      }, function(result) {
        var data = JSON.parse(result);
        session_table.clear();
        $.each(data, function(index){
          session_table.row.add([
            '<center>'+(index+1)+'<center>',
            this.ss_date,
            '<center>'+this.std_in_session+'<center>',
						'<center>'+this.mc_in_session+'<center>',
          ]);
        });
        session_table.draw();
      });// [END] show seminar session table data
    }// [END] get_all_session_by_year()

		var seminar_ranking_table = $("#seminar_ranking_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				//"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			},
			"paging": false,
			"info": false
		});
		$(document).on("click","a[name='seminar_ranking_table_detail_btn']", function (e) {
			get_seminar_rank_ajax();
			$('#change_seminar_preson_session_modal').modal('show');
		});
		// run when seminar_list_btn has been clicked
		function get_seminar_rank_ajax(){
			$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_seminar_rank_ajax",{
				post_ss_id : parseInt(tmp_ps_details.ss_id)
			}, function(result) {
				var data = JSON.parse(result);
				seminar_ranking_table.clear();
				$.each(data, function(index){
					if (this.is_evaluated == '0') {
						seminar_ranking_table.row.add([
							'<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
							'<center>'+this.ps_code+'</center>',
							this.ps_name,
							'<center><a class="btn disabled btn-info  btn-ml")>รอการสัมมนา</a></center>'
						]);
					} else if (this.is_evaluated == '1') {
						seminar_ranking_table.row.add([
							'<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
							'<center>'+this.ps_code+'</center>',
							this.ps_name,
							'<center><a class="btn disabled btn-success")>เสร็จสิ้นการสัมมนา</a></center>'
						]);
					}
				});
				seminar_ranking_table.draw();
			});
		}// [END] get_seminar_rank_ajax()

		$('.dataTable').each(function(index, el) {
			$('.dataTables_filter input').eq(index).attr('placeholder','Search...');
			$('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
			$('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
			$('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		});

		$('.new_tap_btn').on('click', function(e){
	    e.preventDefault();
	    var url = $(this).attr('href');
	    window.open(url, '_blank');
		});

		$('#show_evaluate_score_btn').on('click', function(){
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_evaluate_score_by_ps_id_ajax",{
				// no req.
			}, function(result) {

			});
		});

		$('#article #theme').ellipsis();

  });
</script>

<style media="screen">
	.tile-heading-span{
		opacity: 1;
		color: #616161;
	}
	.ellipsis {
		white-space: nowrap;
    overflow: hidden;
		text-overflow: ellipsis;
	}
</style>

<div id="div_top" class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
	<div class="panel-heading">
    <b>ข้อมูลสถานะ</b><br>
	</div>
	<div class="panel-body">

		<div class="row">
			<div class="col-md-6">
			  <div class="info-tile tile-info" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			  	<div class="tile-icon"><i class="ti ti-user"></i></div>
			  	<div class="tile-heading"><span class="tile-heading-span">อาจารย์ที่ปรึกษา</span></div>
			  	<div class="tile-body"><span id="group"></span></div>
			  </div>
			</div>
			<div class="col-md-6">
				<div class="info-tile tile-danger" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-check-box"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">ผลการสัมมนา</span></div>
					<div class="tile-body"><span id="is_evaluated_span"></span></div>
				</div>
		</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="info-tile tile-purple" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-comments"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">ชื่อบทความที่จะนำเสนอ</span></div>
					<div class="tile-body"><div class="ellipsis " id="article"></div></div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="info-tile tile-blue" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-comments"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">หัวข้อสัมมนา</span></div>
					<div class="tile-body"><div class="ellipsis " id="theme"></div></div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="info-tile tile-indigo" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-menu-alt"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">วันที่ขึ้นสัมมนา</span></div>
					<div class="tile-body"><span id="ss_date"></span></div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="info-tile tile-primary" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-download"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">ลำดับการขึ้นนำเสนอ</span></div>
					<div class="tile-body"><span id="rank"></span></div>
				</div>
			</div>
		</div>

		<div class="row" id="mc_div">
			<div class="col-md-6">
				<div class="info-tile tile-green" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-video-camera"></i></div>
					<div class="tile-heading"><span>วันที่ได้รับมอบหมายให้เป็นพิธีกร</span></div>
					<div class="tile-body"><span id="mc_date"></span></div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="info-tile tile-primary" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-download"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">ช่วงเวลาการเป็นพิธีกร</span></div>
					<div class="tile-body"><span id="mc_duration"></span></div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<div class="info-tile tile-warning" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-eye"></i></div>
					<div class="tile-heading"><span class="tile-heading-span">ทางลัด</span></div>
					<div class="tile-body">
						<a href="<?php echo site_url()?>/sam/student_topic" class="btn btn-primary new_tap_btn">ขั้นตอนการสัมมนา</a>
						<a href="<?php echo site_url()?>/sam/preview" class="btn btn-primary new_tap_btn">ค้นหาเอกสารสัมมนา</a>
						<!-- <a href="<?php echo site_url()?>/sam/postpone" class="btn btn-warning new_tap_btn">ขอเลื่อนการขึ้นสัมมนา</a> -->
						<br>
						<!-- <a class="btn btn-success disabled" id="show_evaluate_score_btn">รายละเอียดผลการสัมมนา [On development]</a> -->
					</div>
				</div>
			</div>
			<div class="col-md-3"></div>
		</div>

	</div>
</div>

<div class="modal fade" id="session_table_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:70%;">
		<div class="modal-content">

			<div class="modal-header" style="text-align:center;">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<div class="panel-heading even_show2t" style="text-align:left;">
					<b style="font-size:20px;">วันที่ขึ้นสัมมนา</b>
				</div>
			</div>

			<div class="modal-body">
				<div class="col-md-12">
					<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
						<div class="panel-heading">
							<b>ตารางการสัมมนา</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body no-padding" style=" border: 1px solid #fafafa;">
							<table id="session_table" class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
								<thead>
									<tr class="info" role="row">
										<th width="10%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th width="25%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>วันที่สัมมนา</strong></th>
										<th width="15%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>จำนวนผู้สัมมนา</strong></th>
										<th width="15%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>จำนวนพิธีกร</strong></th>
									</tr>
								</thead>
							</table>
						</div>
						<div class="panel-footer">
						</div>
					</div>
				</div>
			</div>

			<div class="modal-footer">

			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="change_seminar_preson_session_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:50%;">
		<div class="modal-content">

			<div class="modal-header" style="text-align:center;">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<div class="panel-heading even_show2t" style="text-align:left;">
					<b id="seminar_ranking_list_modal_header" style="font-size:20px;"></b>
				</div>
			</div>

			<div class="modal-body">
				<div class="col-md-12" id="seminar_ranking_list_div">
					<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
						<div class="panel-heading">
							<b id="seminar_ranking_list_header">ลำดับการขึ้นสัมมนา</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body no-padding">
							<table id="seminar_ranking_table" class="table table-striped table-bordered clickable" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="15%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th style='text-align:center;, width="30%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="35%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
										<th style='text-align:center;, width="20%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>สถานะ</strong></th>
									</tr>
								</thead>
								<tbody id="seminar_ranking_tbody">
								</tbody>
							</table>
						</div><!-- seminar ranking list panel-body -->
					</div><!-- seminar ranking list panel -->
				</div><!-- seminar ranking list div -->
			</div>

			<div class="modal-footer">

			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End -->



<script type="text/javascript">
	(function($) {
		$.fn.ellipsis = function()
		{
				return this.each(function()
				{
						var el = $(this);

						if(el.css("overflow") == "hidden")
						{
								var text = el.html();
								var multiline = el.hasClass('multiline');
								var t = $(this.cloneNode(true))
										.hide()
										.css('position', 'absolute')
										.css('overflow', 'visible')
										.width(multiline ? el.width() : 'auto')
										.height(multiline ? 'auto' : el.height())
										;

								el.after(t);

								function height() { return t.height() > el.height(); };
								function width() { return t.width() > el.width(); };

								var func = multiline ? height : width;

								while (text.length > 0 && func())
								{
										text = text.substr(0, text.length - 1);
										t.html(text + "...");
								}

								el.html(t.html());
								t.remove();
						}
				});
		};
	})(jQuery);
</script>
