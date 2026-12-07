<?PHP
include(dirname(dirname(__FILE__)) . "/v_sam_main.php");
?>

<!--
@auther : orathai jantop,Apisara noisirisuk

-->

<?php

$this->load->helper('date_helper.php'); //helper for format date

$row = (isset($qu_ss)) ? $qu_ss->row() : null;
$attributes = array('class' => 'form-horizontal tabular-form', 'role' => 'form');
echo form_open($this->config->item("sms_folder") . 'seminar_session/insert_ss', $attributes);
?>

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>จัดการตารางสัมมนา</h2>
		</div>
		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<fieldset title="session" id="basicwizard-step-0" class="stepy-step" style="display: block;">
						<div class="row">
							<label class="col-sm-4 control-label" style="text-align:right">ปีการศึกษา</label>
							<div class="col-md-6">
								<input type="text" class="form-control" name="year" value="<?php echo date("Y") + 542; ?>" disabled>
							</div>
						</div>
						<br>
						<div class="row">
							<label class="col-sm-4 control-label" style="text-align:right">วันที่สัมมนา</label>
							<div class="col-md-6">

								<div class="input-group date" id="datepicker">
									<span class="input-group-addon"><i class="ti ti-calendar"></i></span>
									<?php
									if ((isset($row->ss_date))) {
										$parts = explode('-', $row->ss_date);
										$date = "$parts[1]/$parts[2]/$parts[0]";
									}
									?>
									<input type="text" class="form-control" name="date" value="<?php echo (isset($date)) ? $date : ""; ?>" required>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<!--<label class="col-sm-4 control-label" style="text-align:right">กลุ่มการสัมมนา</label>-->
							<?php
							/*$gp = array();
										$ch = array();
										$i = 0;
										foreach($rs_thm->result() as $row){
										array_push($gp,$row->thm_title);

										if(ch==""){
											$ch[0] = $gp[0];
										}else if($ch[i]==$gq)i++;
									}echo $gp[3]*/ ?>

							<div class="form-group">
								<label class="col-sm-4 control-label">อาจารย์ที่ปรึกษา</label>
								<div class="col-md-6">
									<!--<select name="mea_year" id="mea_year" class="form-control" required ></select>-->
									<select class="form-control" id="year" name="mea_year">
										<option value="2556" <?php echo (isset($row->mea_year) == "2556") ? 'checked' : ''; ?>>2556</option>
										<option value="2557" <?php echo (isset($row->mea_year) == "2557") ? 'checked' : ''; ?>>2557</option>
										<option value="2558" <?php echo (isset($row->mea_year) == "2558") ? 'checked' : ''; ?>>2558</option>
										<option value="2559" selected <?php echo (isset($row->mea_year) == "2559") ? 'checked' : ''; ?>>2559</option>
										<option value="2560" <?php echo (isset($row->mea_year) == "2560") ? 'checked' : ''; ?>>2560</option>
										<option value="2561" <?php echo (isset($row->mea_year) == "2561") ? 'checked' : ''; ?>>2561</option>
										<option value="2562" <?php echo (isset($row->mea_year) == "2562") ? 'checked' : ''; ?>>2562</option>
									</select>
								</div>
							</div>

							<!--ก่อนแก้ ->
									<!--------------------------------//select group ------------------------>
							<!-- <div class="form-group">
										<label for="selector1" class="col-sm-4 control-label"> กลุ่มการสัมมนา</label>
									<div class="col-md-6">

										<div>
											<input type="hidden" id="test" name= "gp_master_name" value = "<?php if ($qu_ss->num_rows() > 0) {
																												foreach ($qu_ss->result() as $row) {
																													echo $row->gp_master_name;
																												}
																											} else {
																											} ?>" style="width:100% !important" />
										</div>

										<script>
											$(function() {
											$("#test").select2({width: "100%", tags:[<?php foreach ($rs_thm->result() as $row) {
																							echo '"' . $row->gp_master_name . '",';
																						} ?>]});
											});
										$("#test").change(function () {
											alert($(this).closest("div").siblings("#test").value;);
										});

										</script>

									</div>
									</div><!-- เลือกกลุ่มสัมมนา -->
							<!----------------------------//end select group---------------------------------------->


						</div>
						<?php if ($qu_ss->num_rows() > 0) {
							foreach ($qu_ss->result() as $row) {

						?>
								<input type="hidden" name="ss_id" id="ss_id" value="<?php echo $row->ss_id; ?>">
						<?php }
						} else {
						} ?>




						<br>
						<div class="row">
							<div class="col-md-1"></div>
							<div class="col-md-2">
								<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
							</div>
							<div class="col-md-6"></div>
							<div class="col-md-2">
								<a href="">
									<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก">
								</a>
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-1"></div>
						</div>
						<br>
					</fieldset>
				</div>

				<?php
				echo form_close();
				?>

				<div class="tab-pane" id="codewizard">
					<pre class="prettyprint linenums"></pre>
				</div>
			</div>

		</div>
	</div>

</div>
<br>

<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray">
				<div class="panel-heading">
					<h2>ตารางการสัมมนา</h2>
					<div class="panel-ctrls">
					</div>
				</div>
				<div class="panel-body no-padding">
					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr class="info">
								<th style="text-align:center"></th>
								<th style="text-align:center">ปีการศึกษา</th>
								<th style="text-align:center">วัน</th>
								<th style="text-align:center">อาจารย์ผู้ดูแลกลุ่มสัมมนา</th>
								<th style="text-align:center">ดำเนินการ</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$ckD = 0;
							$i = 0;
							if ($rs_ss->num_rows() > 0) {

								foreach ($rs_ss->result() as $row) {
									$i++;
									$ckND = 0;
									$part = explode('-', $row->ss_date);
									$Y = $part[0] + 543;
									$month = $part[1];
									$M = getNowMonthTh($month);
									$D = $part[2];
									$date = "$D $M $Y";

									//print_r(explode('-',$row->ss_date));
									//echo $row->ss_date;
									foreach ($rs_ss->result() as $mos) {

										$part = explode('-', $mos->ss_date);
										$Y = $part[0] + 543;
										$Y1 = $part[0] + 542;
										$month = $part[1];
										$M = getNowMonthTh($month);
										$D = $part[2];
										$dates = "$D $M $Y";

										if ($date == $dates) {
											++$ckND;
										}
									} ?>
									<tr>
										<td style="text-align:center"> <?php echo $i; ?></td>
										<?php if ($ckD != $date) { ?>
											<td style="text-align:center" rowspan='<?php echo $ckND ?>'><?php if ($ckD != $date) {
																											echo $Y1;
																										} else {
																											echo "";
																										}; ?></td>
											<td style="text-align:center" rowspan='<?php echo $ckND ?>'><?php if ($ckD != $date) {
																											echo $date;
																											$ckD = $date;
																										} else {
																											echo "";
																										}; ?></td>
										<?php } else { ?>

										<?php } ?>


										<td style="text-align:center"><?php echo $row->gp_master_name; ?></td>
										<td class="center" align="center">
											<a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session/update/" . $row->ss_id . "/" . $row->sg_gp_id; ?>">
												<button class="btn  btn-warning  btn-ml" title="แก้ไขข้อมูล"> <i class="fa <?php echo $this->config->item('ams_bt_edit'); ?> link" data-trigger="hover" title="แก้ไขสถานะ"></i></button>
											</a>
											<a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session/delete/" . $row->sg_id . "/" . $row->ss_id; ?>">
												<button class="btn btn-danger btn-ml" title="ลบข้อมูล" class="da-tooltip-s link"><i class="ti ti-close"></i></button>
											</a>
										</td>

									</tr>
							<?php
								} //end if foreach
							} //end if numrow
							?>
						</tbody>
					</table>
				</div>
				<div class="panel-footer"></div>
			</div>
		</div>
	</div>
</div>