<!--
* V_seminar_postpone
* @input  ajax bases
* @output ajax bases
* @author Patipan
* @Create Date 2560-09-26
-->
<!-- include swal -->
<?PHP
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- end include -->

<script type="text/javascript">
  $(document).ready(function() {

		get_postpone_result();

    // get session of student who logged in SESMS system
    // and set ss_date, pp_ps_id, pp_ss_id by result from get_std_session()
		$.post("<?php echo site_url()?>"+"/sam/Postpone/get_std_session",{
			//No data req.
		},
		function(result) {
			var data = JSON.parse(result);
			console.log(data);
			$('#ss_date').val(data[0]['ss_date']);
			$('#pp_ps_id').val(data[0]['ps_id']);
			$('#pp_ss_id').val(data[0]['ss_id']);
		});// END post get_std_session()

    // get all session by year of student who logged in SESMS system
    // and append option to <select id="pp_ss_id_change">
		$.post("<?php echo site_url()?>"+"/sam/Postpone/get_all_session_by_ps_year",{
			//No data req.
		}, function(result) {
			var data = JSON.parse(result);
			$('#pp_ss_id_change').append('<option value="0">กรุณาเลือกวันสัมมนาที่ต้องการเลื่อน</option>');
			$.each(data, function(index){
				$('#pp_ss_id_change').append('<option value="'+this.ss_id+'">วันที่ '+this.ss_date+' (มีผู้สัมมนา '+this.std_in_session+' คน)</option>');
			});
		});

    // when click submit btn
    // insert postpone request data to database and control UI by get_postpone_result()
		document.querySelector('#validate_form').addEventListener('submit', function(e) {
			e.preventDefault();
			if(chk_validation()){
				$.post("<?php echo site_url()?>"+"/sam/Postpone/insert_postpone",{
					pp_ps_id : $('#pp_ps_id').val(),
					pp_ss_id : $('#pp_ss_id').val(),
					pp_ss_id_change : $('#pp_ss_id_change').val(),
					pp_comment : $('#pp_comment').val()
				}, function(result) {
					swal("บันทึกสำเร็จ!", "คำร้องขอเลื่อนสัมมนาถูกบันทึกแล้ว", "success");
					$('#pp_ss_id_change').val(0);
					$('#pp_comment').val('');
					get_postpone_result();
				});
			}
		});// END document.querySelector('#validate_form')

    // get postpone result of student who logged in SESMS system
    // control <div id="postpone_request"> and <div id="postpone_result"> to show or hide
		function get_postpone_result() {
			$.post("<?php echo site_url()?>"+"/sam/Postpone/get_postpone_result",{
				//No data req.
			}, function(result) {
				var data = JSON.parse(result);
				if (data == '') {
					$('#postpone_request').show();
					$('#postpone_result').hide();
				} else {
					$('#result_pp_ss_date').text(data[0]['result_pp_ss_date']);
					$('#result_pp_ss_change_date').text(data[0]['result_pp_ss_change_date']);
					$('#result_pp_status').text(data[0]['result_pp_status']);
					$('#result_pp_comment_teacher').text(data[0]['result_pp_comment_teacher']);
					if (data[0]['result_pp_status'] == "รออนุมัติ") {
						$('#div_result_pp_status').hide();
						$('#postpone_request').hide();
						$('#postpone_result').show();
					} else {
						$('#div_result_pp_comment_teacher').show();
						$('#postpone_request').show();
						$('#postpone_result').show();
					}
				}
			});
		}// END get_postpone_result()
		// function about check data at no complete
		function chk_validation() {
			var chk_valid = 0;
			if($('#pp_comment').val() == '') {
				$("#pp_comment").addClass("has-error");
				chk_valid++;
			}
			if($('#pp_ss_id_change').val() == '0') {
				$("#pp_ss_id_change").addClass("has-error");
				chk_valid++;
			}
			if(chk_valid == 0) {
				return true;
			}else{
				return false;
			}
		}// END chk_validation
		$('#pp_comment').on('keyup', function(){
			$("#pp_comment").removeClass("has-error");
		});
		$('#pp_ss_id_change').on('change', function(){
			$("#pp_ss_id_change").removeClass("has-error");
		});

});// END $(document).ready(function()
</script>

<style>
	.has-error{
	  background-color: #fde0dc;
	  border-color: #f69988 !important;
	}
</style>

<!-- เริ่มต้นการทำงานในส่วนของสถานะการอนุมัติการสัมมนาหรือไม่ -->
<div id="postpone_result">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>ผลการอนุมัติ </h2>
		</div>
		<div class="panel-body">
		  	<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
						<div class="row">
							<label class="col-sm-4 control-label" style="text-align:right">วันที่ขึ้นสัมมนาปัจจุบัน :</label>
							<div class="col-xs-6">
								<label id="result_pp_ss_date" class="control-label" style="text-align:left"></label>
							</div>
						</div>
						<div class="row">
							<label class="col-sm-4 control-label" style="text-align:right">วันสัมมนาที่ต้องการเลื่อน :</label>
							<div class="col-xs-6">
								<label id="result_pp_ss_change_date" class="control-label" style="text-align:left"></label>
							</div>
						</div>
						<br>
						<div class="row">
							<label class="col-sm-4 control-label" style="text-align:right" >สถานะ :</label>
							<div class="col-xs-6 ">
								<label id="result_pp_status" class="control-label" style="text-align:left"></label>
							</div>
						</div>
						<div class="row" id="div_result_pp_comment_teacher">
							<label class="col-sm-4 control-label" style="text-align:right">ความคิดเห็นอาจารย์ :</label>
							<div class="col-xs-6 ">
								<label id="result_pp_comment_teacher" class="control-label" style="text-align:left"></label>
							</div>
						</div>
					</fieldset>
				</div>
				</br>
			</div>
		</div>
	</div>
</div>

<div id="postpone_request">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>ขอเลื่อนการขึ้นสัมมนา</h2>
		</div>
		<div class="panel-body">
			<form class="form-horizontal row-border" id="validate_form" name ="frm" action ="" data-parsley-validate >
				<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
						<!-- เริ่มต้นในส่วนของการทำงานของวันที่ขึ้นสัมมนา -->
							<div class="row">
								<label class="col-sm-4 control-label" style="text-align:right">วันที่ขึ้นสัมมนาปัจจุบัน :</label>
								<div class="col-xs-6">
									<input disabled value="ยังไม่กำหนดวันขึ้นสัมมนา" id="ss_date" class="form-control" style="text-align:left">
								</div>
							</div>
							<br>
							<!-- การทำงานในส่วนของวันที่ที่ต้องการเลื่อนสัมมนา -->
							<div class="row">
								<label class="col-sm-4 control-label" style="text-align:right">วันสัมมนาที่ต้องการเลื่อน :</label>
								<div class="col-xs-6">
									<select class="form-control" id="pp_ss_id_change" name="group">
									</select>
								</div>
							</div>
							<!-- จบการทำงานในส่วนของการเลือกวันที่ -->
							<br>
							<!-- เริ่มต้นในส่วนของการใส่เหตุผลว่าเหตุใดจึงขอเลื่อนวันสัมมนา -->
							<div class="row">
								<label class="col-sm-4 control-label" style="text-align:right">เหตุผลในการขอเลื่อนการขึ้นสัมมนา :</label>
								<div class="col-md-6">
									<textarea name="pp_comment" id="pp_comment" type="txtarea1" cols="20" rows="2" class="form-control" placeholder="เหตุผลในการขอเลื่อนการขึ้นสัมมนา"></textarea>
								</div>
							</div>
							<input id="pp_ps_id" type="hidden" name="pp_ps_id" value="">
							<input id="pp_ss_id" type="hidden" name="pp_ss_id" value="">
							<!-- จบในส่วนของการใส่เหตุผล -->
						</fieldset>
						</br>
						<!-- ปุ่มบันทึกและเคีลยร์ข้อมูล -->
						<div>
								<button type="reset" class="btn-default btn pull-left">เคลียร์</button>
								<button type="submit" class="btn-success btn pull-right">บันทึก</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
