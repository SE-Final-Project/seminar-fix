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
							<?php $row = 0;
								  $ch_thm = NULL;
								foreach($person -> result() as $key=>$value){
								if($ch_thm != $value->thm_title){?>
								<tr>
									<td colspan="9">
					                    <div class="row">
					                      <div class="col-md-11">
					                      	<b>หัวข้อสัมมนา :  </b> <?php echo $value->thm_title; ?> <!-- Show date seminar -->
					                      </div>
					                      <div class="col-md-1">

					                      </div>
					                    </div>
					                </td>
								</tr>
								<?php $ch_thm = $value->thm_title; 
								?>
								<?php $row = 0;
									foreach($person -> result() as $key=>$value1){
										if($value1->ps_thm_id == $value->thm_id){?>
									<tr class="">
										<td><center><?php echo ++$row; ?></center></td>
										<td><center><?php echo $value1->ps_code;?><center></td>
										<td><?php echo $value1->ps_name;?></td>
									</tr>
								<?php } 
									}
								}?> 
							<?php }?>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>