<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget="{draggable:false}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
				<div class="panel-heading">
	                <h2>ตารางข้อมูลนิสิต </h2> <!-- Show Head table data year tab table -->
	                <div class="panel-ctrls"></div>
	            </div>
	            <div class="panel-body no-padding">
					<table id="" class="table table-bordered" cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
						<thead>
							<tr class="info">
								<th style="width:10%"><center>ลำดับที่</center></th>
								<th style="width:20%"><center>รหัสนิสิต</center></th>
								<th style="width:30%"><center>ชื่อนิสิต</center></th>
							</tr>
						</thead>
						<tbody>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
							<?php $Prev_Title = null;?>
							<?php foreach($person->result() as $key=>$value){ ?>
								<?php if($value->thm_title != $Prev_Title){ //ตรวจ title ว่าซ้ำเปล่า ?>
									<tr class = "h_row" style = "cursor:pointer">
										<td colspan="9">
											<div class="row">
												<div class="col-md-11">
													<b>หัวข้อสัมมนา : <?php echo $value->thm_title;?></b>
												</div>
												<div class="col-md-1"></div>
											</div>
										</td>
									</tr>
								<?php $Prev_Title = $value->thm_title;//เก็บค่า title ของแถวก่อนหน้า
								} ?>
									<tr class="">
										<td><center><?php echo ++$key;?></center></td>
										<td><center><?php echo $value->ps_code;?></center></td>
										<td><?php echo $value->ps_name;?></td>
									</tr>
							<?php } ?>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
