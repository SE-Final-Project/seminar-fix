<?PHP
/*
* v_seminar_student_status
* Show all information about student
* @input
* @output Details of student
* @author Khemjira Sirikeasaechon
* @Create Date 2561-01-20
* @update Date 2562-01-07
*/
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<script src="<?php echo base_url();?>assets/js/JsBarcode.all.min.js"></script>
<style>
.size{
  font-size : 25px;
}
hr{
  margin-top: 5px;
  margin-bottom: 10px;
}
/* .row{
  margin-bottom: 0px;
} */
</style>

<script>
$( document ).ready(function() {
	
	$("#barcode").JsBarcode("<?php echo $student_code; ?>");
  //[START] defined tmp variable
  // tmp_ps_details เก็บค่า Result
  var tmp_ps_details;
  $.post("<?php echo site_url()?>"+"/sam/Student_status/get_person_details_for_ajax",{'student_id': <?php echo $session_usId; ?>}, function(result) {
    tmp_ps_details = JSON.parse(result);
    tmp_ps_details = tmp_ps_details[0];
    // console.log(tmp_ps_details);
    // Show name of seminar
    if (tmp_ps_details.ps_name != null && tmp_ps_details.ps_code != null) {
      $('#name_serminar').text(tmp_ps_details.ps_code+" "+tmp_ps_details.ps_name);
      $('#name_serminar').append('<input type="hidden" id="tmp_ps_code" name="ps_id" value="'+tmp_ps_details.ps_id+'">');
			$('#jell_eiei').val(tmp_ps_details.ps_id);
    }

    // Show Card Article
    if (tmp_ps_details.jou_id != null) {
      $('#article').text(tmp_ps_details.jou_title);
    }
    else if (tmp_ps_details.pro_id != null) {
      $('#article').text(tmp_ps_details.pro_title);
    }
    else {
      $('#article').text('ยังไม่ส่งบทความสัมมนา');
    }
    // Show Card Theme
    if (tmp_ps_details.thm_id != null) {
      $('#theme').text(tmp_ps_details.thm_title);
      $('#theme').append('<input type="hidden" id="tmp_theme_id" name="" value="'+tmp_ps_details.thm_id+'">');
	  $('#btn_edit_theme').show();
    }
    else {
      $('#theme').text('ยังไม่ส่งบทความสัมมนา');
	  $('#btn_edit_theme').hide();
    }

    // $( "#btn_edit_theme" ).click(function() {
      // var tmp_theme_id = $('#tmp_theme_id').val();
      // var ps_id = $('#tmp_ps_code').val();
      // console.log(ps_id);
      // // $('#select_theme').val(tmp_theme_id);
      // $("#edit_theme").select2({ width: "100%",
      // data:[
      //   <?php foreach( $rs_thm->result() as $row){ ?>
      //     { id:<?php echo $row->thm_id; ?>, text:'<?php echo $row->thm_title; ?>' },
      //     <?php } ?>
      //   ],
      //   multiple: true
      // });
      // $("#edit_theme").val(tmp_theme_id).trigger('change');
      // $("#ps_id").val(ps_id);
    // });

    // Show Card Date Seminar
    if (tmp_ps_details.ss_id != null) {
      $('#ss_date').text(tmp_ps_details.ss_date);
    }
    else {
      $('#ss_date').text('ยังไม่ถูกจัดวันที่ขึ้นสัมมนา');
    }
    // Show Card Status Seminar
    if (tmp_ps_details.is_evaluated == '1') {
      $('#is_evaluated_span').text(' ');
      $('#is_evaluated_span').css('color', 'green');
    }
    else {
      $('#is_evaluated_span').text('รอการสัมมนา');
      $('#is_evaluated_span').css('color', 'blue');
    }
    // Show Card Order Seminar
    if (tmp_ps_details.rank_id != null) {
      $('#rank').text(tmp_ps_details.rank_seq);
      $('#seminar_ranking_list_modal_header').text('วันที่ขึ้นสัมมนาประจำวันที่ '+tmp_ps_details.ss_date);
    }
    else {
      $('#rank').text('ยังไม่ถูกจัดลำดับการขึ้นสัมมนา');
    }
    // Show Details Mic Controller
    if (tmp_ps_details.mc_date != null) {
      $('#mc_date').text(tmp_ps_details.mc_date);
      if (tmp_ps_details.mc_duration == '1') {
        $('#mc_duration').text('ช่วงต้น');
      }
      else if (tmp_ps_details.mc_duration == '2') {
        $('#mc_duration').text('ช่วงปลาย');
      }
      $('#mc_div').show();
    }
    else {
      $('#mc_div').hide();
    }
    $('#group').text(tmp_ps_details.gp_master_name);
    // $('#ss_date').append(' <a name="session_table_detail_btn" class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" data-toggle="tooltip" title="ดูรายละเอียด"></a>');
  });
  //[END] defined tmp variable

  // [START] define seminar session tablez
    // session_table เก็บค่า session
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
/*
* get_all_session_by_year()
* Show Data Session By Years
* @input year
* @output Data of Session By Years (std,mc)
* @author Khemjira Sirikeasaechon
* @Create Date 2561-01-20
* @update Date 2562-01-07
*/
  function get_all_session_by_year() {
    // show seminar session table data
    // var year เก็บค่าปีการศึกษา
    var year = parseInt(tmp_ps_details.ps_year) + 543;
    $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_all_session_by_year_ajax",{
      post_year : year},
        function(result) {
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
// var seminar_ranking_table ลำดับการสัมมนา
  var seminar_ranking_table = $("#seminar_ranking_table").DataTable({
    "language": {
      "lengthMenu": "_MENU_",
      "zeroRecords": "<center>ไม่พบรายการ<center>",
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
  //[START] Show Modal Ranking
  $(document).on("click","a[name='seminar_ranking_table_detail_btn']", function (e) {
    get_seminar_rank_ajax();
    $('#change_seminar_preson_session_modal').modal('show');
  });//[END] change seminar preson session modal
/*
* get_seminar_rank_ajax()
* Show Data Seminar Ranking
* @input tmp_ps_details.ss_id
* @output Data of Person (ps_code,ps_name)
* @Author
* @Create Date 2561-01-20
* @update Date 2562-01-07
*/
// [START] run when seminar_list_btn has been clicked
  function get_seminar_rank_ajax(){
    $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_seminar_rank_ajax",{
      post_ss_id : parseInt(tmp_ps_details.ss_id)
    },
// [START] Show Details Table
// var data เก็บค่าตัวแปร result สถานะการสัมมนา
  function(result) {
    var data = JSON.parse(result);
        seminar_ranking_table.clear();
        $.each(data, function(index){
          if (this.is_evaluated == '0') {
              seminar_ranking_table.row.add([
              '<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
              this.ps_code,
              this.ps_name,
              //'<center><a class="btn disabled btn-info  btn-ml")>รอการสัมมนา</a></center>'
                ]);
              }
          else if (this.is_evaluated == '1') {
                seminar_ranking_table.row.add([
                  '<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
                  this.ps_code,
                  this.ps_name,
                  //'<center><a class="btn disabled btn-success")>เสร็จสิ้นการสัมมนา</a></center>'
                ]);
              }
        });
        seminar_ranking_table.draw();
    }); // [END] Function Result Ajax
  }// [END] get_seminar_rank_ajax()

//[START Data Table]
  $('.dataTable').each(function(index, elllip) {
    $('.dataTables_filter input').eq(index).attr('placeholder','Search...');
    $('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
    $('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
    $('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
  });//[End Data Table]

  $('.new_tap_btn').on('click', function(e){
    e.preventDefault();
    var url = $(this).attr('href');
    window.open(url, '_blank');
  });
  $('#article #theme').ellipsis();
}); //End document

(function($) {
  $.fn.ellipsis = function()
  {
      return this.each(function()
      {
          var ellip = $(this);

          if(ellip.css("overflow") == "hidden")
          {
              var text = ellip.html(); // var text = ไว้แสดงค่า ellipsis
              var multiline = ellip.hasClass('multiline');  //var multiline เก็บค่าเช็ค class element
              var text_2 = $(this.cloneNode(true))
                  .hide()
                  .css('position', 'absolute')
                  .css('overflow', 'visible')
                  .width(multiline ? ellip.width() : 'auto')
                  .height(multiline ? 'auto' : ellip.height())
                  ;

              elllip.after(text_2);
              function height() { return text_2.height() > ellip.height(); };
              function width() { return text_2.width() > ellip.width(); };

              var func = multiline ? height : width;

              while (text.length > 0 && func())
              {
                  text = text.substr(0, text.length - 1);
                text_2.html(text + "...");
              }

              elllip.html(t.html());
              text_2.remove();
          }
      });
  };
})(jQuery);

	function student_topic(student_id){
		//10006
		post('<?php echo site_url()."/sam/Student_topic/index"; ?>',{"student_id" : student_id});
	}
</script>
<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
	<div class="panel-heading panel_table_iserl">
		<h2>ข้อมูลผู้สัมมนา</h2>
		<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
	</div>
	<div class="panel-body">
		<div class="form-group row">
			<div class="col-md-12" align="center">
				<svg id="barcode"></svg>
			</div>
		</div>
		<div class="form-group row">
			<label class="control-label col-md-2" align="left">
				<i class="ti ti-user size"></i>
				<b>ผู้สัมมนา</b>
			</label>
			<label class="control-label col-md-4" id="name_serminar" style="margin-top:10px;"></label>
			<label class="control-label col-md-2">
				<i class="ti ti-menu-alt size"></i>
				<b>วันที่ขึ้นสัมมนา</b>
			</label>
			<label class="col-md-3">
				<label id="ss_date" class="control-label" style="margin-top:10px;"></label>
				<a name="session_table_detail_btn" class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" data-toggle="tooltip" title="ดูรายละเอียด"></a>
			</label>
		</div>
		<hr>
		<div class="form-group row">
			<label class="control-label col-md-2" align="left">
				<i class="ti ti-user size"></i>
				<b>อาจารย์ที่ปรึกษา</b>
			</label>
			<label class="control-label col-md-4" id="group" style="margin-top:10px;"></label>
			<label class="control-label col-md-2">
				<i class="ti ti-menu-alt size"></i>
				<b>ลำดับการขึ้นนำเสนอ</b>
			</label>
			<label class="col-md-2">
				<label class="control-label" id="rank" style="margin-top:10px;"></label>
				<a name="seminar_ranking_table_detail_btn" class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" data-toggle="tooltip" title="ดูรายละเอียด"></a>
			</label>
		</div>
		<hr>
		<div class="form-group row">
			<label class="control-label col-md-2" align="left">
				<i class="ti ti-comments size"></i>
				<b>หัวข้อสัมมนา</b>
			</label>
			<label class="col-md-4">
				<label class="control-label" id="theme" style="margin-top:10px;"></label>
				<a id="btn_edit_theme" data-toggle="modal" data-target="#modal_edit" class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" ></a>
			</label>
			<label class="control-label col-md-2">
				<i class="ti ti-check-box size"></i>
				<b>ผลการสัมมนา</b>
			</label>
			<label id="is_evaluated_span" class="control-label col-md-2" style="margin-top:10px;"></label>
		</div>
		<hr>
		<div class="form-group row">
			<label class="control-label col-md-2" align="left">
				<i class="ti ti-comments size"></i>
				<b>ชื่อบทความ</b>
			</label>
			<label class="control-label col-md-10" id="article" style="margin-top:10px;"></label>
		</div>
		<hr>
		<div class="form-group row" id ="mc_div">
			<label class="control-label col-md-2" align="left">
				<i class="ti ti-menu-alt size"></i>
				<b>วันที่ได้รับมอบหมายให้เป็นพิธีกร</b>
			</label>
			<label class="control-label col-md-4" id="mc_date" style="margin-top:10px;"></label>
			<label class="control-label col-md-2">
				<i class="ti ti-menu-alt size"></i>
				<b>ช่วงเวลาการเป็นพิธีกร</b>
			</label>
			<label class="col-md-2">
				<label class="control-label" id="mc_duration" style="margin-top:10px;"></label>
			</label>
		</div>
		<div class="form-group row" align="right" style="margin-right:10px; margin-top:20px;">
			<a onclick="student_topic(<?php echo $session_usId; ?>);" class="btn btn-inverse btn_iserl tooltips" style="margin-right:20px;">ส่งเอกสารสัมมนา</a>
			<a href="<?php echo site_url()?>/sam/preview" class="btn btn-social btn-google btn_iserl tooltips">ค้นหาเอกสารสัมมนา</a>
		</div>
	</div>
</div>

<div class="modal fade" id="session_table_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:70%;">
		<div class="panel panel-default">
			<div class="panel-heading panel_modal_iserl">
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง" style="margin-top: 5px;"><span>ปิด</span></button>
				<h2>วันสัมมนา</h2>
			</div>
			<div class="panel-body">
				<div class="panel panel-default"> 
					<div class="panel-heading panel_table_iserl">
						<h2>ตารางการสัมมนา</h2>
						<div class="panel-ctrls"></div>
					</div>
					<div class="panel-body" >
						<table id="session_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
							<thead>
								<tr class="info" role="row">
									<th width="10%" style='text-align:center;'>ลำดับ</th>
									<th width="25%" style='text-align:center;'>วันที่สัมมนา</th>
									<th width="15%" style='text-align:center;'>จำนวนผู้สัมมนา</th>
									<th width="15%" style='text-align:center;'>จำนวนพิธีกร</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="change_seminar_preson_session_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:50%;">
		<div class="panel panel-default">
			<div class="panel-heading panel_modal_iserl">
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง" style="margin-top: 5px;"><span>ปิด</span></button>
				<!-- <h2 id="seminar_ranking_list_modal_header"></h2> -->
				<h2>ลำดับการขึ้นสัมมนา</h2>
			</div>
			<div class="panel-body">
				<div class="panel panel-default"> 
					<div class="panel-heading panel_table_iserl">
						<h2>ลำดับการขึ้นสัมมนา</h2>
						<div class="panel-ctrls"></div>
					</div>
					<div class="panel-body">
					  <table id="seminar_ranking_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
						<thead>
						  <tr class="info" role="row">
							<th style='text-align:center;, width="15%";'>ลำดับ</th>
							<th style='text-align:center;, width="30%";'>รหัสนิสิต</th>
							<th style='text-align:center;, width="35%";'>ชื่อ-นามสกุล</th>
							<!--<th style='text-align:center;, width="20%";'>สถานะ</th> -->
						  </tr>
						</thead>
						<tbody id="seminar_ranking_tbody">
						</tbody>
					  </table>
					</div><!-- seminar ranking list panel-body -->
				</div><!-- seminar ranking list panel -->
			</div><!-- seminar ranking list div -->
		</div>
	</div><!-- /.modal-dialog -->
</div><!-- /.modal-dialog -->


<!-- Modal -->
<div class="modal fade" id="modal_edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<form action="<?php echo site_url()?>/sam/Student_status/edit_theme" method="post">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading panel_modal_iserl">
						<h2>แก้ไขหัวข้อสัมมนา</h2>
						<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal"  style="margin-top: 5px;" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
					</div>
					<div class="panel-body">
						<div class="form-group col-md-12">
							<label class="col-md-3 control-label" align="right">หัวข้อสัมมนา</label>
							<div class="col-md-9">
							<!-- เลือกอันเดียว -->
								<select class="form-control" id="select_theme" name="select_theme">
								<?php foreach( $rs_thm->result() as $row){	?>
									<option value="<?php echo $row->thm_id; ?>"><?php echo $row->thm_title;?></option>
								<?php } ?>
								</select>
								<input type="hidden" name="ps_id" id="jell_eiei" value="">
							<!-- เลือกหลายอัน -->
							<!-- <input type="hidden" id="edit_theme" name= "select_theme" style="width:100% !important">
							<input type="hidden" id="ps_id" name="ps_id" value=""> -->
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
						<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit"><span>ยืนยัน</span></button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
