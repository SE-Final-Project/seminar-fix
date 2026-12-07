<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

﻿<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 18-10-2016
 */

 $this->load->helper("date_helper.php");

?>
<script>

/*function submit(){

	$("#save").click(function () {
		var datess = $('#date').val();
		var today = $('#today').val();
		var reason = $('#reason').val();
		alert("here!!!!");
		console.log(datess);
			$.ajax({
				type: 'POST',
				url: '<?php echo base_url() ?>/index.php/sam/Postpone/insert_reason',
				dataType: "json",
				data: {'datess' : datess,
				'reason' : reason},
				'today' : today,
				success : function(result){
					var temp = JSON.parse(result);
					alert(temp.data);
				*if(temp.status){
					alert("insert Successful.");
				}else{
					alert("insert Failed.");
				}
				window.location.href = '<?php echo base_url() ?>/index.php/sam/postpone';

				}
			});
	});
} //end submit fns

</script>*/

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
				<h2>ขอเลื่อนการขึ้นสัมมนา</h2>
			</div>
			<div class="panel-body">

			  	<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">

								<?php

								$date = "";
								$dateS = "ยังไม่กำหนดวันขึ้นสัมมนา";
								foreach($rs_ss->result() as $row){
									$part = explode('-',$row->ss_date);
									$date = "$part[0]-$part[1]-$part[2]";
									$Y = $part[0]+543;
									$month = $part[1];
									$D = $part[2];
									$M = convertMonthNumberToString($month);
									$dateS = "$D $M $Y";

								}
								$today = date("Y-m-d");
								?>

					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">วันที่ขึ้นสัมมนา :</label>
							<div class="col-xs-6">
								<input
									class='form-control'
									type="text"
									class="form-control"
									placeholder="00-00-0000"
									value="<?php echo $dateS;?>"
									disabled="disabled"
								></input><br>
								<input
									type="hidden"
									name="today"
									id="today"
									value="<?php echo $today; ?>"
								>
								<input
									type="hidden"
									name="date"
									id="date"
									value="<?php echo $date; ?>"
								>
							</div>
					</div>
					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">เหตุผลในการขอเลื่อนการขึ้นสัมมนา :</label>
							<div class="col-md-6">
								<textarea
									name="reason"
									id="reason"
									type="txtarea1"
									cols="20"
									rows="2"
									class="form-control"
									placeholder="เหตุผลในการขอเลื่อนการขึ้นสัมมนา"
								></textarea>
							</div>
					</div>

					</fieldset>
							</br>
							<div class="form-group">
								<div class="col-xs-12">
									<button style="margin:5px" type="reset" id="btnUnsave" class="btn-default btn" >เคลียร์ข้อมูล</button>
									<button id="save" style="margin:5px" type="submit"  class="btn-success btn pull-right" onclick="submit()">บันทึก</button>
								</div>
							</div>

				</div>
				</div>

			</div>
	</div>
</div>

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
				<h2>ผลการอนุมัติ</h2>
			</div>
			<div class="panel-body">

			  	<div class="tab-content">
					<div class="tab-pane active" id="domwizard">

							<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
								<?php

								if($rs_pp->num_rows() > 0){
									foreach($rs_pp->result() as $rows){
										$dbstatus = $rows->pp_status;
										$comment = $rows->pp_comment;
									}
								}
						?>
						<div class="row">
									<label class="col-sm-4 control-label" style="text-align:right" >สถานะ :</label>
									<div class="col-xs-6 ">
									<?php

									if($rs_pp->result() != NULL){
										 if($dbstatus == 'W'){
											$status = "รออนุมัติ";
											echo $status;
										}else if($dbstatus == 'Y'){
											$status = "อนุมัติ";
											echo $status;
										}else{
											$status = "ไม่อนุมัติ";
											echo $status;
										}
									}
									?>
									</div>
						</div>
						<div class="row">
									<label class="col-sm-4 control-label" style="text-align:right">ความคิดเห็นอาจารย์ :</label>
									<div class="col-xs-6">
									<label class="col-sm-2 control-label"><?php //echo comment; ?></label>
									</div>

							</fieldset>
							</br>
						</div>
					</div>
				</div>
			</div>
	</div>
</div>
