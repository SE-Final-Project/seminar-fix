<html>
<head>

<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css"/>
<!-- Chosen Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
</head>
<body>
	<div class="grid_4_center">
		<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
			<h1 class="ppms_h1">ขนาดของโปรแกรม</h1>					
			<br>
			<div class="da-panel-content">				
				<!-- table -->
				<table class="da-table ppms_table">
					<!-- thead -->
					<thead>
						<tr>
							<th><center><b>ชื่อส่วน</b></center></th>
							<th><center><b>Planning</b></center></th>
							<th><center><b>Actual</b></center></th>
							<th><center><b>Percent</b></center></th>
						</tr>
					</thead> <!-- End thead -->
					<!-- tbody -->
					<tbody id="phs_table">
						<tr>
							<td>ข้อมูลที่เพิ่มขึ้น (Add)</td>
							<td>2</td>
							<td>3</td>
							<td>50%</td>
						</tr>
						<tr>
							<td>ข้อมูลที่ถูกลบ (Delete)</td>
							<td>2</td>
							<td>3</td>
							<td>50%</td>
						</tr>
						
						<tr>
							<td>ข้อมูลที่ถูกแก้ไข (Modify)</td>
							<td>2</td>
							<td>3</td>
							<td>50%</td>
						</tr>
						<tr>
							<td>ข้อมูลที่นำกลับมาใช้ใหม่ (Reuse)</td>
							<td>2</td>
							<td>3</td>
							<td>50%</td>
						</tr>
						<tr>
							<td>Total</td>
							<td>2</td>
							<td>3</td>
							<td>100%</td>
						</tr>
					</tbody> <!-- End tbody -->
				</table> <!-- End table -->
			</div> <!-- End da panel content -->
		</div> <!-- End da panel widget -->
	</div>
</body>