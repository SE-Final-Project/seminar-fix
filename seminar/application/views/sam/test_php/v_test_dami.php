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
								<th style="width:30%"><center>ฝ่าย</center></th>
								<th style="width:10%"><center>ลำดับที่</center></th>
								<th style="width:20%"><center>รหัสนิสิต</center></th>
								<th style="width:30%"><center>ชื่อนิสิต</center></th>
						
							</tr>
						</thead>
						<tbody>
							<!-- สามารถแก้ไขได0้แค่ส่วนนี้เท่านั้น -->
							<?php
								$Arr = array();
								$Iup = 0;
								foreach($person->result() as $key => $val0){ // foreach1
									$Arr[$Iup] = $val0->thm_title;
									// echo $Arr[$Iup]; การแสดงข้อมูลที่ถูกจัดกลุ่ม
									$Iup++;
								} //close foreach1
								$result = array_unique($Arr);//การรวมกลุ่ม=Grup by
		
								print_r ($result); //การแสดงข้อมูลทีและตำแหน่ง่ที่อยู่ใน Array		
							?><!--ปิดส่วนการจัดกลุ่ม-->
							

							<?php
								foreach($result as $key=>$ShowGroupTitle){ //foreach2
							?>
								<tr></tr>
								<tr>
									<td><font color="red"><?php echo $ShowGroupTitle; ?></td>
															
								</tr>
								<tr></tr>
						
							<?php
								 $index = 0;
								 foreach($person->result() as $value){ //foreach3
									 if($ShowGroupTitle==$value->thm_title){
							 ?>

								 <tr>
									<td></td>
								 	<td style="background-color:#F00;"><?php echo ++$index; ?></td>
									<td><?php echo $value->ps_name;?></td>
									<td><?php echo $value->thm_title;?></td>	
								 </tr>

								
								     	
								<?php } // close if	
							 } //close foreach3
							  ?> 

							 <?php
								}//foreach2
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
