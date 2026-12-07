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
								<!-- <th style="width:30%"><center>หัวข้อสัมมนา</center></th> -->
							</tr>
						</thead>
						<tbody>

							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						<?php 	$per = array();  $p=0; ?>
						<?php foreach ($person->result() as $row_person) {
							$per[$p] = $row_person->thm_title; $p++;
						}

						$peraray = array_unique($per);
						?>
							<?php foreach ($peraray as $row_title) {?>
								<td colspan ="7" style="background-color: #ADD8E6;"><?php echo $row_title; ?></td>

							<?php $i=0; foreach ($person->result() as $row_type){ ++$i;?>
								<?php
								if($row_title==$row_type->thm_title){
									?>
									 <tr>
		                 <td><?php echo $i; ?></td>
		                 <td><?php echo strrev($row_type->ps_code); ?></td>
										 <td><?php echo $row_type->ps_name; ?></td>

										 </tr>
								 <?php  } ?>
							 <?php	} }?>

								<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</body>
	</html>
