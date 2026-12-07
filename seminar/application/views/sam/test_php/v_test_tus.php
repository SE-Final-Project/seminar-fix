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
							<?php
							$Arr = array();
							$Iup = 0;
							foreach($person->result() as $key => $val0){

								$Arr[$Iup] = $val0->thm_title;
								//echo $Arr[$Iup]; การแสดงข้อมูลที่ถูกจัดกลุ่ม
								$Iup++;
							}
							$result = array_unique($Arr);//การรวมกลุ่ม=Grup by
							print_r ($result); //การแสดงข้อมูลทีและตำแหน่ง่ที่อยู่ใน Array
							?><!--ปิดส่วนการจัดกลุ่ม-->

							<?php
								foreach($result as $key=>$ShowTitle){ ?>
									<tr>
										<td colspan="2" ><?php echo $ShowTitle; ?></td>
									</tr>


							<?php
								$sum =0;
								$number=0;
								$average=0;

								foreach($person->result() as $key=>$value){
									if($ShowTitle==$value->thm_title){//เป็นการเทียบข้อมูล ของตารางและของข้อมูลที่ grup by มา
									?>
									<tr>
										<td><?php echo ++$number;?></td>
										<td><?php echo $value->ps_code;?></td>
										<td><?php echo $value->ps_name;?></td>
										<td><?php echo $value->thm_title;?></td>
										<?php $sum+=$number;?>
										
									</tr>
									
							<?php
									}
								}//foreach ที่2
								?> 
								<tr>
									<td><?php  echo 'amount='.$number." ".'Total= '.($sum)." ".'average= '.($sum/$number); ?></td>

									
								</tr>  <?php
							}//foreach ที่1
							?>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
