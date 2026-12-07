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
								<!--<th style="width:30%"><center>หัวข้อสัมมนา</center></th>-->
							</tr>
						</thead>
						<tbody>
							

							<?php $i = 1;
								$temp = "";
								foreach ($person -> result() as $keys=> $value) {
					
									if ($value->thm_title != $temp) {  
										$i=1;
									?>

									<tr>
										<td colspan="3" style="background-color: #adff2f "> <b>หัวข้อสัมมนา :</b> <?php echo $value->thm_title;?>  </td>
									</tr>
									<tr>
										<td><center><?php echo $i++; ?></center></td>
										<td><center><?php echo $value->ps_code;?><center></td>
										<td><?php echo $value->ps_name;?></td>
									</tr>


									<?php 
									}



									else if ($value->thm_title == $temp) {  

									?>

									<tr <?php echo 'bgcolor="#73ecfb"' ?>
>
										<td><center><?php echo $i++; ?></center></td>
										<td><center><?php echo $value->ps_code;?><center></td>
										<td><?php echo $value->ps_name;?></td>
									</tr>

										
							<?php	
									}
								$temp = $value->thm_title;
						} ?>


							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>