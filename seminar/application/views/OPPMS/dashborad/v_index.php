<?php
	/*
		Description for Controller/Model/View : View สำหรับแสดงเฟสทั้งหมด
		Last Update By : Padon Mungsanti
		Last Update : 09/09/2558
	*/
?>
<html>
	<head>
 <meta charset="utf-8">
  <title>jQuery UI Sortable - Default functionality</title>
  <!--Stylesheet -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
  <!-- Chosen Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
  <!-- Demo JavaScript Files -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/elastic/jquery.elastic.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/demo/demo.form.js"></script>
  <!-- jGrowl Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
   <script>
		function myFunction(link){
			window.location="<?php echo base_url();?>index.php/OPPMS/dashborad/"+link;
		}
		function teacher_click(){
			window.location="<?php echo base_url();?>index.php/OPPMS/teacher/";
		}
		function group_click(){
			window.location="<?php echo base_url();?>index.php/OPPMS/admin/ConfigGroup/";
		}
	</script>
   <style>
    table,tbody{
		 width:100%;
	}
	.td{
		width: 35%;
	}
	.center{
		text-align:center;
		letter-spacing: 5px;
		color: #1abc9c;
	}
	.center:hover{
		font-weight: bold;
	}
	.img{
		width: 150px;
		height: 150px;
		border-radius: 100%;
	}


   </style>
	</head>
	<body>
		<div id="da-content-area">
			<div class="grid_3_center">
				<div class="da-panel-widget ppm_shadow">
					<h1 class="ppms_h1">หน้าจัดการรายงาน</h1>
					<table>
						<tbody>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
										<td style="width: 10%;">&nbsp;</td>
										<td class="ppm_shadow td" style="cursor: pointer;"  onclick="myFunction('index_2')"> <!-- image -->
												<div class="center">
													<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png" />
													<br><br>
													<label>รายงานสมรรถนะการพัฒนาซอฟต์แวร์ในภาพรวม</label>
												</div>
										</td>
										<td style="width: 10%;">&nbsp;</td>
										<td class="ppm_shadow td" style="cursor: pointer;" onclick="myFunction('dash_person')"> <!-- data -->
												<div class="center">
													<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png" />
													<br><br>
													<label>รายงานสมรรถนะการพัฒนาซอฟต์แวร์ในรายบุคคล</label>
												</div>
										</td>
										<td style="width: 10%;">&nbsp;</td>
								</tr>
								<tr>
									<td style="width: 10%;">&nbsp;</td>
									<td class="ppm_shadow td" style="cursor: pointer;" onclick="teacher_click()"> <!-- data -->
											<div class="center">
												<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png" />
												<br><br>
												<label>การบ้าน</label>
											</div>
									</td>
									<td style="width: 10%;">&nbsp;</td>
									<td class="ppm_shadow td" style="cursor: pointer;" onclick="group_click()"> <!-- data -->
											<div class="center">
												<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png" />
												<br><br>
												<label>จัดการกลุ่มงาน</label>
											</div>
									</td>
								</tr>
									<tr>
									<td style="width: 10%;">&nbsp;</td>
									<td class="ppm_shadow td" style="cursor: pointer;" onclick="myFunction('rp_week')"> <!-- data -->
											<div class="center">
												<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png" />
												<br><br>
												<label>รายงานผล</label>
											</div>
									</td>
									
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</body>
</html>
