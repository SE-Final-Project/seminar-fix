<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!--
* v_seminar_postpone
* Display input form Seminar_ranking
* @input  ajax bases
* @output ajax bases
* @author Patipan
* @Create Date 2560-09-26
-->
<?php
	$this->load->helper("date_helper.php");
	$date = date("d/m/Y");
    $date_str_replace = str_replace('/', '-', $date);
    $today = date("d/m/Y", strtotime($date_str_replace . "+543 years"));
    $today_str_replace = str_replace('/', '-', $today);
    $yesterday = date('d/m/Y',strtotime($today_str_replace . "-1 days"));
    $tomorrow = date('d/m/Y',strtotime($today_str_replace . "+1 days"));
?>
<?php  // การทำงานในส่วนที่เกี่ยวกับการกรอกเหตุผลของอาจารย์
$dbstatus = 0;
if($rs_pp->num_rows() > 0){
	foreach($rs_pp->result() as $rows){
		$dbstatus = $rows->pp_status;
		$comment = $rows->pp_comment;
		$commentteacher = $rows->pp_comment_teacher;
	}
}
?>
<script type="text/javascript"> // การทำงานในส่วนของการเลือกวันที่ที่จะเลื่อนสัมมนา
  $(document).ready(function() {
  $(".select_dropdown").select2({width: '100%'});
		 $('.ss_date').hide();
		 $("#all_in").click(function(){
			$('.app_l').prop('checked', true);
			$('.select_in').show();
			$('.select_out').hide();
			});
  });
</script>
<?php
	$get_update = (isset($qu_st)) ? $qu_st->row() : null;
	$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form', 'id'=>'validate-form','method'=>'post');
	echo form_open($this->config->item("sms_folder").'postpone/insert_reason', $attributes);
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/locales/bootstrap-datepicker.th.min.js"></script>
<div style="display:<?php if($dbstatus==''){echo "block";}else{echo "none";} ?>;">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
				<h2>ขอเลื่อนการขึ้นสัมมนา</h2>
			</div>
			<div class="panel-body">
				<form name="" method="post" action="base_criteria/add" class="form-horizontal row-border" id="validate-form" data-parsley-validate >
					<div class="tab-content">
						<div class="tab-pane active" id="domwizard">
							<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
								<?php
								$date = "";
								$dateS = "ยังไม่กำหนดวันขึ้นสัมมนา";
								if(isset($rs_ss)){
									foreach($rs_ss->result() as $row){
										if($row->ss_date == "0000-00-00" || $row->ss_date == ""){
											break;
										}else{
										$dateS = fullDateTH3($row->ss_date);
										$dateY = $row->ss_date;
										}
									}
								}
										$today = date("Y-m-d");
								?>
<!-- เริ่มต้นในส่วนของการทำงานของวันที่ขึ้นสัมมนา -->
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
<!-- การทำงานในส่วนของวันที่ที่ต้องการเลื่อนสัมมนา -->
					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">วันที่ต้องการเลื่ือน</label>
							<div class="col-xs-6">
								<select class="form-control" id="year" name="group">
									<?php foreach($date_ss->result() as $index=>$row){ // การทำงานในส่วนของการเลือกวันที่ต้องการเลื่อนการสัมมนา
										if($row->ss_date!=$dateY){?>
											<option value="<?php echo $row->ss_id; ?>"><?php echo fullDateTH3($row->ss_date); ?></option>
												<?php }
												}?>
								</select>
							</div>
					</div>
<!-- จบการทำงานในส่วนของการเลือกวันที่ -->
						<div>
						</div>
							<br>
<!-- เริ่มต้นในส่วนของการใส่เหตุผลว่าเหตุใดจึงขอเลื่อนวันสัมมนา -->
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
<!-- จบในส่วนของการใส่เหตุผล -->
					</div>
							</fieldset>
							</br>
<!-- ปุ่มบันทึกและเคีลยร์ข้อมูล -->
							<div class="row">
								<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
									<button type="reset" class="btn-default btn btn-lg pull-left">เคลียร์</button>
									<button type="submit" class="btn-success btn pull-right">บันทึก</button>
								</div>
							</div>

					</div>
				</form>
			</div>
	</div>
</div>
<!-- เริ่มต้นการทำงานในส่วนของสถานะการอนุมัติการสัมมนาหรือไม่ -->
<div class="col-md-12" <?php if($dbstatus != ''){ echo "style='display: block;'";}else{echo "style='display: none;'";} ?>>
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>ผลการอนุมัติ</h2>
		</div>
			<div class="panel-body">
			  	<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
							<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
								<div class="row">
									<label class="col-sm-4 control-label" style="text-align:right" >สถานะ :</label>
									<div class="col-xs-6 ">
										<?php // การทำงานในส่วนของการบอกผลการอนุมัติหรือไม่อนุมัติของออาจารย์
											if($rs_pp->result() != NULL){
												if($dbstatus == 'W'){
													$status = "รออนุมัติ";
												echo $status;
											}else if($dbstatus == 'Y'){
													$status = "อนุมัติ";
												echo $status;
												}else if($dbstatus == 'N'){
													$status = "ไม่อนุมัติ";
												echo $status;
											}
										}
										?>
									</div>
								</div>
						<div class="row">
									<label class="col-sm-4 control-label" style="text-align:right">ความคิดเห็นอาจารย์ :</label>
									<label class="col-sm-2 control-label"><?php echo $commentteacher; ?></label>
							</fieldset>
						</div>
					</div>
							</br>
				</div>
			</div>
	</div>
</div>
