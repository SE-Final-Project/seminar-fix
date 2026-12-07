<!-- 
	* v_info_seminar_session_rank
	* Display input for set rank
	* @input Array of controller Seminar_session_book
	* @output Show Data form database Seminars System
	* @author Chanyapat Arponhirun
	* @Create Date 2566-06-14
-->

<!-- include swal -->
<?PHP
include(dirname(dirname(__FILE__)) . "/v_sam_main.php");
?>
<!-- end include -->

<script type="text/javascript">
	$(document).ready(function() {
		$('body').tooltip({
			selector: '.tooltips'
		});
	});
</script>

<?php
$this->load->helper('date_helper.php'); //helper for format date
$num1 = 1;
$num2 = 1;
$num3 = 1;
$row = (isset($bk_ss)) ? $bk_ss->row() : null; //data row 
?>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading panel_table_iserl">
				<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
				</div>
				<h2>ตารางแสดงข้อมูลผู้สัมมนาที่ยังไม่จองวันสัมมนา มี <?php echo $seminar_not_in[0]->num_rows(); ?> คน
				</h2>

			</div>
			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<div class="row">
							<label class="col-sm-3 control-label" style="text-align:right">ปีการศึกษา : </label>
							<div class="col-md-7">
								<?php foreach ($date_year->result() as $row_year) { ?>
									<input type="text" class="form-control" name="ssr_year" value="<?php echo $row_year->year + 543; ?>" disabled>
									<input type="hidden" id="ssr_year" name="ssr_year" value="<?php echo $row_year->year; ?>">
								<?php } ?>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
								<?php if ($ss_year_return->result() == NULL) {
									echo "<center>ไม่มีรายการวันสัมมนา</center>";
								} else { ?> <!-- if check non data confirm-->
									<?php foreach ($ss_year_return->result() as $key => $row_year) {
										foreach ($date_year->result() as $check_year) {
									?> <!-- Loop year data -->
											<?php if ($check_year->year + 543 == $row_year->ss_year + 543) { ?>
												<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
													<thead>
														<tr class="info" role="row">
															<th style="width:10%">
																<center>ลำดับ</center>
															</th>
															<th style="width:25%">
																<center>รหัสนิสิต</center>
															</th>
															<th style="width:40%">
																<center>ชื่อ</center>
															</th>
															<th style="width:25%">
																<center>หัวข้อสัมมนา</center>
															</th>
														</tr>
													</thead>
													<tbody>
														<?php
														foreach ($seminar_not_in[$key]->result() as $row_seminar) {
														?> <!-- Show date in table seminar -->
															<tr>
																<td>
																	<center><?php echo $num3; ?></center>
																</td>
																<td>
																	<center><?php echo $row_seminar->ps_code; ?></center>
																</td>
																<td>
																	<?php echo $row_seminar->ps_name; ?>
																</td>
																<td>
																	<center>
																		<?php
																		$theme_title = "";
																		foreach ($thm->result() as $theme) {
																			if ($row_seminar->ps_thm_id == $theme->thm_id) {
																				$theme_title = $theme->thm_title;
																				break;
																			}
																		}
																		echo  $theme_title;
																		?>
																	</center>
																</td>
															</tr>
															<?php $num3++; ?>
														<?php } ?>
													</tbody>
												</table>
											<?php } ?>
										<?php } ?>
									<?php } ?>
								<?php } ?>
							</div>
						</div>

					</div>

					<div class="tab-pane" id="codewizard">
						<pre class="prettyprint linenums"></pre>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
<br>

<?php
$attributes = array('class' => 'form-horizontal tabular-form', 'role' => 'form', 'id' => 'form_swal'); //Store data to save. 
echo form_open($this->config->item("sms_folder") . 'Seminar_ranking_new/update', $attributes); //open tag form
?>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading panel_table_iserl">
				<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
				</div>
				<h2>ประมวลผลลำดับการสัมมนา</h2>

			</div>
			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<div class="row">
							<label class="col-sm-3 control-label" style="text-align:right">ปีการศึกษา : </label>
							<div class="col-md-7">
								<?php foreach ($date_year->result() as $row_year) { ?>
									<input type="text" class="form-control" name="ssr_year" value="<?php echo $row_year->year + 543; ?>" disabled>
									<input type="hidden" id="ssr_year" name="ssr_year" value="<?php echo $row_year->year; ?>">
								<?php } ?>
							</div>
						</div>

						<br>
						<div class="row">
							<div class="col-md-12">
								<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
									<div class="panel-heading panel_table_iserl">
										<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
										</div>
										<h2>ตารางแสดงข้อมูลลำดับของผู้สัมมนา</h2>
									</div>
									<div class="panel-body">
										<div class="tab-content">
											<div class="tab-pane active" id="domwizard">
												<?php if ($ss_year_return->result() == NULL) {
													echo "<center>ไม่มีรายการวันสัมมนา</center>";
												} else { ?> <!-- if check non data confirm-->
													<?php foreach ($ss_year_return->result() as $key => $row_year) {
														foreach ($date_year->result() as $check_year) {
													?> <!-- Loop year data -->
															<?php if ($check_year->year + 543 == $row_year->ss_year + 543) { ?>
																<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
																	<thead>
																		<tr class="info" role="row">
																			<th style="width:10%">
																				<center>ลำดับ</center>
																			</th>
																			<th style="width:25%">
																				<center>วันที่สัมมนา</center>
																			</th>
																			<th style="width:25%">
																				<center>ชื่อ</center>
																			</th>
																			<th style="width:15%">
																				<center>สถานะ</center>
																			</th>
																			<th style="width:25%">
																				<center>หัวข้อสัมมนา</center>
																			</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		foreach ($seminar[$key]->result() as $row_seminar) {
																		?> <!-- Show date in table seminar -->
																			<tr>
																				<td>
																					<center><?php echo $num1; ?></center>
																				</td>
																				<td>
																					<center><?php echo fullDateTH3($row_seminar->ss_date); ?> <!-- Show date seminar --></center>
																				</td>
																				<td>
																					<?php echo $row_seminar->ps_name; ?>
																				</td>
																				<td>
																					<center> ผู้สัมมนา </center>
																				</td>
																				<td>
																					<center>
																						<?php
																						$theme_title = "";
																						foreach ($thm->result() as $theme) {
																							if ($row_seminar->ps_thm_id == $theme->thm_id) {
																								$theme_title = $theme->thm_title;
																								break;
																							}
																						}
																						echo  $theme_title;
																						?>
																					</center>
																				</td>
																				<input type="hidden" id="" name="ss_id[]" value="<?php echo $row_seminar->ss_id; ?>">
																				<input type="hidden" id="" name="ss_ps_id[]" value="<?php echo $row_seminar->ps_id; ?>">
																				<!-- <input type="hidden" id="" name="seq[]" value="> -->
																			</tr>
																			<?php $num1++; ?>
																		<?php } ?>
																	</tbody>
																</table>
															<?php } ?>
														<?php } ?>
													<?php } ?>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
								<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
									<div class="panel-heading panel_table_iserl">
										<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
										</div>
										<h2>ตารางแสดงข้อมูลลำดับของพิธีกร</h2>
									</div>
									<div class="panel-body">
										<div class="tab-content">
											<?php if ($ss_year_return->result() == NULL) {
												echo "<center>ไม่มีรายการวันสัมมนา</center>";
											} else { ?> <!-- if check non data confirm-->
												<?php foreach ($ss_year_return->result() as $key => $row_year) {
													foreach ($date_year->result() as $check_year) {
												?> <!-- Loop year data -->
														<?php if ($check_year->year + 543 == $row_year->ss_year + 543) { ?>
															<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
																<thead>
																	<tr class="info" role="row">
																		<th style="width:10%">
																			<center>ลำดับ</center>
																		</th>
																		<th style="width:25%">
																			<center>วันที่สัมมนา</center>
																		</th>
																		<th style="width:25%">
																			<center>ชื่อ</center>
																		</th>
																		<th style="width:15%">
																			<center>สถานะ</center>
																		</th>
																		<th style="width:25%">
																			<center>หัวข้อสัมมนา</center>
																		</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	foreach ($mc[$key]->result() as $row_mc) {
																	?> <!-- Show date in table seminar -->
																		<tr>
																			<td>
																				<center><?php echo $num2; ?></center>
																			</td>
																			<td>
																				<center><?php echo fullDateTH3($row_mc->ss_date); ?> <!-- Show date seminar --></center>
																			</td>
																			<td>
																				<center> <?php echo $row_mc->ps_name; ?> </center>
																			</td>
																			<td>
																				<?php if ($row_mc->sst_mc_duration != 0) {
																					$mc_status = "";
																					if ($row_mc->sst_mc_duration == 1) {
																						$mc_status = "ช่วงครึ่งแรก";
																					}
																					if ($row_mc->sst_mc_duration == 2) {
																						$mc_status = "ช่วงครึ่งหลัง";
																					}
																				} ?>
																				<center> พิธีกร / <?php echo $mc_status; ?> </center>
																			</td>
																			<td>
																				<center>
																					<?php
																					echo  "-";
																					?>
																				</center>
																			</td>
																			<input type="hidden" id="" name="mc_ss_id[]" value="<?php echo $row_mc->ss_id; ?>">
																			<input type="hidden" id="" name="mc_ss_ps_id[]" value="<?php echo $row_mc->ps_id; ?>">
																			<input type="hidden" id="" name="mc_duration[]" value="<?php echo $row_mc->sst_mc_duration; ?>">
																		</tr>
																		<?php $num2++; ?>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>
													<?php } ?>
												<?php } ?>
											<?php } ?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
								<input class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" type="submit" id="chenge_saminar_rank_btn" value="บันทึก">
							</div>
						</div>

						<?php
						echo form_close(); //tax form close
						?>
						<div class="tab-pane" id="codewizard">
							<pre class="prettyprint linenums"></pre>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>