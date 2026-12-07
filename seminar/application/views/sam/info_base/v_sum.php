<?PHP
/*
* v_sum
* Display input from list of passed seminar
* @input	Array of controller Seminar_session
* @output	Show Data form database Seminars System
* @author	Wanichaya
* @Create Date 2562-01-30
*/
?>
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->




		<div class="row">
			<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
					<h2>รายชื่อผู้ผ่านสัมมนา</h2>
				</div>
				<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								<div class="tab-content">
										<table  class="table table-striped table-bordered" cellspacing="0" width="100%">
											<thead>
												<tr class="info">
													<th style="text-align:center">ลำดับ</th>
													<th style="text-align:center">ชื่อ-สกุล</th>
													<th style="text-align:center">สถานะ</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$i=0;
												foreach ($rs_name->result() as $key2 => $row) { ?>
												<tr>
													<td style="text-align:center"><?php echo $key2+1; ?></td>
													<td><?php echo $row->ps_name; ?></td>
													<td style="text-align:center"><?php echo ($row->pre_status == 'Y') ? "อนุมัติ" : "ไม่อนุมัติ"; ?></td>

												</tr>
											<?php	} ?>
											</tbody>
										</table>
								</div>
							</div>
						</div>
					</div>
					</div>
				</div>
			</div>
			</div>


<div class="row">
			<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
					<h2>จำนวนครั้งที่ส่งเอกสารสัมมนา</h2>
				</div>
				<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								<div class="tab-content">
										<table class="table table-striped table-bordered" cellspacing="0" width="100%">
											<thead>
												<tr class="info">
													<th style="text-align:center">ลำดับ</th>
													<th style="text-align:center">ชื่อ-สกุล</th>
													<th style="text-align:center">จำนวนครั้งที่ส่ง</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$i=0;
												foreach ($rs_npaper->result() as $key2 => $row) { ?>
												<tr>
													<td style="text-align:center"><?php echo $key2+1; ?></td>
													<td><?php echo $row->ps_name; ?></td>
													<td style="text-align:center"><?php echo $row->num_paper; ?></td>

												</tr>
											<?php	} ?>
											</tbody>
										</table>
								</div>
							</div>
						</div>
					</div>
					</div>
				</div>
			</div>
			</div>
