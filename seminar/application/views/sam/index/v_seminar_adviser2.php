<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

﻿<div class="row">
<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
	<div class="panel-heading">
		<h2>รายละเอียดสัมมนา</h2>
		<!-- <div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body, .panel-footer"}'></div> -->
	</div>
	<div class="panel-body">
		<div class="tab-content">
			<div class="tab-pane active" id="horizontal-form">
				<form class="form-horizontal" action="c_seminar_adviser/insertData/insertData" method="POST">
					<div class="form-group">
					<?php
						foreach ($rs_sa -> result() as $row) {

					?>

					<div class="row">
						<label class="col-sm-2 control-label"><b>ผู้ดูแลกลุ่มสัมมนา:</b></label>
							<div class="col-sm-8">
								<p style="margin-top: 6px;"><?php echo $row->gp_master;?></p>
							</div>
					</div>
						<br>

<?php
if($rs_sa2->num_rows() > 0){
	$i = 0;
	foreach($rs_sa2->result() as $row2){
		$i++;
	 }}
?>

					<div class="row">
						<label class="col-sm-2 control-label"><b>Quota:</b></label>
						<div class="col-sm-8">
							<p style="margin-top: 6px;"><?php echo $i,"/",$row->gp_quota;?></p>
						</div>
						</div>

					</div>


							<?php
								}
							?>
				</form>
			</div>
		</div>
	</div>
</div>
</div>

<!-- ตารางข้อมูลนิสิต -->


<div class="row">
<div class="panel panel-midnightblue" data-widget='{"draggable": "false"}'>
	<div class="panel-heading">
		<h2>ตารางข้อมูลนิสิต</h2>

	</div>
	<div class="panel panel-default" data-widget='{"draggable": "false"}'>

				<div class="panel-body">

					<table class="table m-n">
						<thead>
							<tr>
								<th style="text-align:center">ลำดับ</th>
								<th style="text-align:center">รหัสนิสิต</th>
								<th style="text-align:center">ชื่อ-สกุล</th>
								<th style="text-align:center">ครั้งที่</th>
								<th style="text-align:center">ขั้นตอน</th>
								<th style="text-align:center">ลำดับการขึ้น</th>
								<th style="text-align:center">สถานะ</th>


							</tr>
						</thead>
						<tbody>
							<?php
								if($rs_sa2->num_rows() > 0){
									$i = 0;
									foreach($rs_sa2->result() as $row){
										$i++;

							?>

								<tr>
									<td style="text-align:center"><?php echo $i; ?></td>
									<td style="text-align:center"><?php echo $row->ps_code; ?></td>
									<td style="text-align:center"><?php echo $row->ps_name; ?></td>
									<td style="text-align:center"><?php echo $row->ps_time; ?></td>
									<td style="text-align:center"><?php echo $row->fw_title;?>
									</td>


									<td style="text-align:center"><?php echo $row->ps_seq; ?></td>

									<td style="text-align:center"><?php if($row->ps_st_id == 1){
															echo "ส่งหัวข้อสัมมนา";
														}
														if($row->ps_fw_id == 2){
															echo "รอสัมมนา";
														}
									?>
									</td>




								</tr>
						</tbody>
					<?php
									}
								}
					?>


					</table>
				</div>
			</div>
</div>
</div>
