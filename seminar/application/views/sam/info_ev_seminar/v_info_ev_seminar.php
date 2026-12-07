<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!DOCTYPE html>
<head>
<style>
	tr:hover{
	//	background-color: #4cc4d3;
	}

</style>
	<title>ประเมินผลการสัมมนา</title>
</head>

<script type="text/javascript">
	function check_pass(){
		var pass = document.getElementById("pass").value;
		var unpass = document.getElementById("unpass").value;
		console.log("HI"+pass);
	}//end fn get_check
</script>

<body>
	<div class="container-fluid">

<div data-widget-group="group1">
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-bluegray">
				<div class="panel-heading">
					<h2>ประเมินผลการสัมมนา</h2>
					<div class="panel-ctrls"></div>
				</div>
				<div class="panel-body no-padding">
					<form action="" class="form-horizontal row-border">

							<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
								<thead>
									<tr class="info">
										<th style="text-align:center">ลำดับ</th>
										<th style="text-align:center">รหัสนิสิต</th>
										<th style="text-align:center">ชื่อ - สกุล</th>
										<th style="text-align:center">ผลการสัมมนา</th>
									</tr>
								</thead>
								<tbody>
								<?php
									if($rs_ev->num_rows()>0){
										$i = 0;
										foreach($rs_ev->result() as $row){
										$i++;
								?>
									<tr>
										<td style="text-align:center"><?php echo $i; ?></td>
										<td style="text-align:center"><?php echo $row->ps_code; ?></td>
										<td><?php echo $row->ps_name; ?></td>
										<td class="center" style="text-align:center">
											<?php
												if($row->ps_status == "Y"){
											?>
													ผ่าน
											<?php
												}else if($row->ps_status == "N"){
											?>
													ไม่ผ่าน
												<?php
												}else{
											?>
													<!--<button style="margin:5px" type="button" id="pass" class="btn-success btn" onclick="check_pass()">ผ่าน</button>-->
													<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."c_ev_seminar/update_status_pass/".$row->ps_id;?>" class="btn-success btn">ผ่าน</a>

													<!--<button style="margin:5px" type="reset" id="unpass" class="btn-danger btn" onclick="check_pass()">ไม่ผ่าน</button>-->
													<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."c_ev_seminar/update_status_unpass/".$row->ps_id;?>" class="btn-danger btn">ไม่ผ่าน</a>
											<?php
												}

											?>

										</td>
									</tr>

								<?php
									}
								}
								?>
								</tbody>
							</table>

					</form>
				</div>
				<div class="panel-footer"></div>
			</div>
		</div>
	</div>
</div>

		</div>

</body>
