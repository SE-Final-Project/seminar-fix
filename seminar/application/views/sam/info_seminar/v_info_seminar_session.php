<!-- 
	* v_info_seminar_session
	* Display input form Manage Seminars
	* @input Array of controller Seminar_session
	* @output Show Data form database Seminars System
	* @author Palapol Hinsui, Chanyapat Arponhirun
	* @Create Date 2560-10-17
	* @Update  Date 2566-05-24
-->

<!-- include swal -->
<?PHP
include(dirname(dirname(__FILE__)) . "/v_sam_main.php");
?>
<!-- end include -->

<style>
	/*tab color on data seminar*/
	.h_row {}

	/*tab color on data seminar*/
	.h_row:hover {
		background-color: rgb(232, 232, 232);
		border-style: solid;
	}

	/*tab undetline on tab year data seminar*/
	li.active {
		text-decoration: underline;
	}
</style>

<script>
	//button success data table seminar
	//ปุ่มบันทึกข้อมูลวันสัมมนา
	$(document).ready(function() {
		document.querySelector('#form_swal').addEventListener('submit', function(e) {
			var form = this;
			e.preventDefault();
			swal({
					title: "บันทึกสำเร็จ !",
					text: "บันทึกข้อมูลวันสัมมนาเรียบร้อย",
					type: "success",
					showCancelButton: false,
					confirmButtonText: 'ตกลง',
					closeOnConfirm: false,
					closeOnCancel: false
				},
				function(isConfirm) {
					form.submit();
				});
		});

	}); //END button success

	//button delete data table seminar
	//ปุ่มลบข้อมูลในตารางจัดการวันสัมมนา
	$(document).ready(function() {
		$('.delete_data').on('click', function(e) {
			var delete_btn = this;
			e.preventDefault();
			swal({
					title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
					text: "คุณต้องการลบข้อมูลวันสัมมนาใช่หรือไม่ !",
					type: "error",
					showCancelButton: true,
					confirmButtonColor: '#DD6B55',
					confirmButtonText: 'ตกลง',
					cancelButtonText: "ยกเลิก",
					closeOnConfirm: false,
					closeOnCancel: false
				},
				function(isConfirm) {
					if (isConfirm) {
						swal({
							title: 'ลบข้อมูลสำเร็จ!',
							text: 'ลบข้อมูลวันสัมมนาเรียบร้อย',
							type: 'success'
						}, function() {
							// alert (delete_btn.href);
							window.location = delete_btn.href;
						});

					} else {
						swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
					}
				});
		});
	}); //END button Delete table session_seminar

	//button edit data table seminar
	//ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
	$(document).ready(function() {
		$('.edit_data').on('click', function(e) {
			var edit_btn = this;
			e.preventDefault();
			swal({
					title: "ต้องการแก้ไขข้อมูลใช่หรือไม่ ?",
					text: "คุณต้องการแก้ไขข้อมูลวันสัมมนาใช่หรือไม่ !",
					type: "warning",
					showCancelButton: true,
					confirmButtonColor: '#FFD000',
					confirmButtonText: 'แก้ไข',
					cancelButtonText: "ยกเลิก",
					closeOnConfirm: false,
					closeOnCancel: false
				},
				function(isConfirm) {
					if (isConfirm) {
						// alert (edit_btn.href);
						window.location = edit_btn.href;

					} else {
						swal("ยกเลิกการแก้ไขข้อมูล", "คุณได้ยกเลิกการแก้ไขข้อมูลเรียบร้อย", "");
					}
				});
		});
	}); //END button Edit table session_seminar

	//button return edit data table seminar
	//ปุ่มย้อนกลับหน้าแก้ไขข้อมูล
	$(document).ready(function() {
		$('#return_edit').on('click', function(e) {
			var return_btn = this;
			e.preventDefault();
			swal({
					title: "ต้องการย้อนกลับใช่หรือไม่ ?",
					text: "คุณต้องการยกเลิกการแก้ไขข้อมูลวันสัมมนาใช่หรือไม่ !",
					type: "warning",
					showCancelButton: true,
					confirmButtonColor: '#98D041',
					confirmButtonText: 'ตกลง',
					cancelButtonText: "ยกเลิก",
					closeOnConfirm: false,
					closeOnCancel: false
				},
				function(isConfirm) {
					if (isConfirm) {
						window.location = return_btn.href;

					} else {
						swal("ยกเลิกการย้อนกลับข้อมูล", "คุณได้ยกเลิกย้อนกลับเรียบร้อย", "");
					}
				});
		});
	}); //END button return edit table session_seminar
</script>
<?php
$this->load->helper('date_helper.php'); //helper for format date
$row = (isset($qu_ss)) ? $qu_ss->row() : null; //data row 
$attributes = array('class' => 'form-horizontal tabular-form', 'role' => 'form', 'id' => 'form_swal'); //Store data to save. 
echo form_open($this->config->item("sms_folder") . 'seminar_session/insert', $attributes); //open tag form
$id_ss = 0; //Check if you want to fix it.
?>
<div class="col-md-12">
	<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading panel_table_iserl">
			<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
			</div>
			<?php if ($sg_ss == NULL) { ?><!-- Check edit data ? -->
				<h2>จัดการตารางสัมมนา</h2>
			<?php } else { ?>
				<h2>แก้ไขข้อมูล จัดการตารางสัมมนา</h2>
			<?php } ?><!-- Check edit data ? -->
		</div>
		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<div class="row">
						<label class="col-sm-3 control-label" style="text-align:right">ปีการศึกษา : </label>
						<div class="col-md-7">
							<?php foreach ($date_year->result() as $row_year) { ?>
								<input type="text" class="form-control" name="year" value="<?php echo $row_year->year + 543; ?>" disabled>
								<input type="hidden" id="ss_year" name="ss_year" value="<?php echo $row_year->year; ?>">
							<?php } ?>
						</div>
					</div>
					<br>
					<div class="row">
						<label class="col-sm-3 control-label" style="text-align:right">วันที่สัมมนา<label style="color:red"><span class='required'>*</span></label> : </label>
						<div class="col-md-7">

							<div class="input-group date" id="datepicker">
								<span class="input-group-addon">
									<i class="ti ti-calendar"></i></span>

								<?php
								if ((isset($row->ss_date))) {
									$parts = explode('-', $row->ss_date); //เก็บค่า date ที่ถูกโหลดจาก data base ส่วนการแก้ไข //Stores the date that was loaded from the data base
									$date = "$parts[1]/$parts[2]/$parts[0]"; //นำค่า date มาตัด string //Bring the date value to the string break.

								}
								?><!-- Select Date  -->
								<input type="text" class="form-control" name="date" value="<?php echo (isset($date)) ? $date : ""; ?>" required>
							</div>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="form-group">
							<label class="col-sm-3 control-label" style="text-align:right">จำนวนผู้สัมมนา<label style="color:red"><span class='required'>*</span></label> : </label>
							<div class="col-md-7">
								<input type="number" class="form-control" name="ss_pre_num" id="ss_pre_num" min="0" max="99" placeholder="จำนวนผู้สัมมนา" value="<?php echo $sg_ss == NULL ? 0 : $qu_ss->row()->ss_pre_num ?>" required>
								<!-- <input type="hidden" id="ss_pre_num" name="ss_pre_num"> -->
							</div>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="form-group">
							<label class="col-sm-3 control-label" style="text-align:right">จำนวนพิธีกรครึ่งแรก<label style="color:red"><span class='required'>*</span></label> : </label>
							<div class="col-md-7">
								<input type="number" class="form-control" name="ss_mc_num_fh" id="ss_mc_num_fh" min="0" max="99" placeholder="จำนวนพิธีกรครึ่งแรก" value="<?php echo $sg_ss == NULL ? 0 : $qu_ss->row()->ss_mc_num_fh ?>" required>
								<!-- <input type="hidden" id="ss_mc_num_fh" name="ss_mc_num_fh"> -->
							</div>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="form-group">
							<label class="col-sm-3 control-label" style="text-align:right">จำนวนพิธีกรครึ่งหลัง<label style="color:red"><span class='required'>*</span></label> : </label>
							<div class="col-md-7">
								<input type="number" class="form-control" name="ss_mc_num_sh" id="ss_mc_num_sh" min="0" max="99" placeholder="จำนวนพิธีกรครึ่งหลัง" value="<?php echo $sg_ss == NULL ? 0 : $qu_ss->row()->ss_mc_num_sh ?>" required>
								<!-- <input type="hidden" id="ss_mc_num_sh" name="ss_mc_num_sh"> -->
							</div>
						</div>
					</div>
					<?php if ($qu_ss->num_rows() > 0) { //check qu_ss > 0
						foreach ($qu_ss->result() as $row) { ?>
							<input type="hidden" name="ss_id" id="ss_id" value="<?php echo $row->ss_id; ?>">
					<?php }
					} ?>

					<div class="row">
						<?php if ($sg_ss == NULL) { ?>
							<div class="col-md-3">
								<button class="btn btn-inverse btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" type="reset"><span>เคลียร์</span></button>
							</div>
						<?php } else { ?>
							<div class="col-md-3">
								<a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session/"; ?> " id="return_edit">
									<input type="submit" class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" value="ยกเลิก">
								</a>
							</div>
						<?php } ?><!-- Check edit data ? -->
						<div class="col-md-7"></div>
						<div class="col-md-2">
							<input class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" type="submit" id="chenge_saminar_rank_btn" value="บันทึก">
						</div>
						<div class="col-md-1"></div>
						<div class="col-md-1"></div>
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
<br>
<div class="col-md-12">
	<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading panel_table_iserl">
			<h2>รายการวันสัมมนา</h2>
		</div>
		<div class="panel-body">
			<div class="row">
				<div class="col-md-12">
					<?php if ($ss_year_return->result() == NULL) {
						echo "<center>ไม่มีรายการวันสัมมนา</center>";
					} else { ?> <!-- if check non data confirm-->
						<div class="tab-container tab-default">
							<ul class="nav nav-tabs">
								<?php
								foreach ($ss_year_return->result() as $key => $tab_year) {
								?> <!-- Tab year seminar -->
									<li class="<?php echo ($key == 0) ? 'active' : ''; ?>"><a href="#year<?php echo $key; ?>" data-toggle="tab">
											<?php echo $tab_year->ss_year + 543; ?></a></li><!-- +543 -->
								<?php
								} //end check year
								?><!-- foreach tab year --><!-- Show tab year -->

							</ul>
							<div class="tab-content">
								<?php
								foreach ($ss_year_return->result() as $key => $row_year) {
								?> <!-- Loop year data -->
									<div class="tab-pane <?php echo ($key == 0) ? 'active' : ''; ?>" id="year<?php echo $key; ?>">
										<p>
										<div class="row">
											<div class="col-md-12">
												<div class="panel panel-primary" data-widget="{draggable:false}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
													<div class="panel-heading panel_table_iserl">
														<h2>ตารางการสัมมนา (ปีการศึกษา <?php echo $row_year->ss_year + 543; ?>)</h2> <!-- Show Head table data year tab table -->
														<div class="panel-ctrls"></div>
													</div>
													<div class="panel-body no-padding">
														<div class="panel-body">
															<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
																<thead>
																	<tr class="info">
																		<th style="width:10%">
																			<center>ลำดับที่</center>
																		</th>
																		<!-- <th style="width:40%">
																			<center>อาจารย์ดูแลกลุ่มสัมมนา</center>
																		</th> -->
																		<th style="width:15%">
																			<center>จำนวนผู้สัมมนา</center>
																		</th>
																		<th style="width:15%">
																			<center>จำนวนพิธีกรครึ่งแรก</center>
																		</th>
																		<th style="width:15%">
																			<center>จำนวนพิธีกรครึ่งหลัง</center>
																		</th>
																		<th style="width:30%">
																			<center>หัวข้อสัมมนา</center>
																		</th>
																		<th style="width:10%">
																			<center>ดำเนินการ</center>
																		</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	foreach ($ss_date_return[$key]->result() as $key2 => $date) {
																	?> <!-- Show date in table seminar -->
																		<tr class="h_row" onclick="$('.<?php echo $date->ss_id; ?>').toggle(250);" style="cursor:pointer">
																			<td colspan="9">
																				<div class="row">
																					<div class="col-md-11">
																						<b>วันที่ดูแลสัมมนา : </b> <?php echo fullDateTH3($date->ss_date); ?> <!-- Show date seminar -->
																					</div>
																					<div class="col-md-1">

																					</div>
																				</div>
																			</td>
																		</tr>
																		<?php $row = 1; //Stored data in the table
																		foreach ($ss_group_return[$key][$key2]->result() as $key3 => $group) { ?>
																			<tr class="<?php echo $date->ss_id; ?>" style="display: none;">
																				<td>
																					<center><?php echo $row++; ?></center>
																				</td><!-- ลำดับที่ --> <!-- Number -->
																				<td>
																					<center><?php echo $group->ss_pre_num; ?></center>
																				</td><!-- จำนวนผู้สัมมนา -->
																				<td>
																					<center><?php echo $group->ss_mc_num_fh; ?></center>
																				</td><!-- จำนวนพิธีกรครึ่งแรก -->
																				<td>
																					<center><?php echo $group->ss_mc_num_sh; ?></center>
																				</td><!-- จำนวนพิธีกรครึ่งหลัง -->
																				<td>
																					<?php foreach ($ss_them_return[$key][$key2][$key3]->result() as $key4 => $thm) { ?> <!-- Loop data table Daily Data -->
																						<?php echo ++$key4 . ". "; ?>
																						<?php echo $thm->thm_title; ?>
																						<br>
																					<?php } ?><!-- foreach them --><!-- Foreach Show data Theme -->
																				</td><!-- หัวข้อสัมมนา --> <!-- Topics -->
																				<td class="center" align="center">
																					<a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session/update/" . $date->sg_ss_id . "/" . $group->gp_id . "/" . $group->sg_id; ?>" class="edit_data btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"">
											            							<!-- Edit data to row -->
											            						</a>
											            						<a href=" <?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session/delete/" . $group->sg_id . "/" . $date->ss_id; ?>" class="delete_data btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" ">
											            							<!-- Delete data to row -->
											            						</a>
											            					</td>
											            				</tr>
											            				<?php } ?><!-- foreach group return --><!-- Foreach Show data Teacher  -->
											            			<?php } ?><!-- foreach date --><!-- Foreach data date -->
											            			</tbody>
											            		</table>
											            	</div>
											            </div>
											        </div>
											    </div>
											</div>
										</p>
									</div>
									<?php } ?><!-- foreach year --><!-- Foreach data Year -->
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>