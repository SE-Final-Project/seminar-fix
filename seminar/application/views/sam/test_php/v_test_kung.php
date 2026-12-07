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

						<?php
						$array_n = array();
						$m = 0;
						foreach($person->result() as $index=>$value_n){
							$array_n[$m] = $value_n->thm_title;
							$m++;
						}
						$arr = array_unique($array_n)

						?>

						<tbody>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
							<?php foreach($arr as $index=>$value2){ ?>
							<td><center><?php echo " หัวข้อสัมมนา:" .$value2;?> </center></td>
							<?php foreach($person->result() as $index=>$value) {?>

							<tr class="">
								<?php if($value2 == $value->thm_title) { ?>
								<td><center><?php echo $index+1; ?></center></td>
								<td><center><?php echo $value->ps_code;?><center></td>
								<td><center><?php echo $value->ps_name;?></td>
								<?php }else{ ?>

								<?php } ?>
							</tr>
						<?php } } ?>
							<!-- สามารถแก้ไขได้แค่ส่วนนี้เท่านั้น -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>

<div class="panel">
    <table class="table-bordered" width="100%">
        <thead>
            <tr class="text-info">
                <th class="text-center">#</th>
                <th class="text-center">First Name</th>
                <th class="text-center">Last Name</th>
                <th class="text-center">Username</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center" >1</td>
                <td class="bg-danger">Mark</td>
                <td>Otto</td>
                <td>@mdo</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>Jacob</td>
                <td>Thornton</td>
                <td class="text-danger">@fat</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td>Larry</td>
                <td class="bg-success">the Bird</td>
                <td>@twitter</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">
                    <button class="pull-right btn-success" >Submit</button>
                </td>
            </tr>
        </tfoot>
    </table>
</div>
