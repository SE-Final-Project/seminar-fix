<?php 
	/*
		Description for Controller/Model/View : View แสดงหน้าเลือกการใช้งานในส่วน part โดยมี PartType RealSize และ  PartSize
		Last Update By : Rakchon Noipathom
		Last Update : 08/11/2558 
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
			window.location="<?php echo base_url();?>index.php/OPPMS/admin/"+link;
		}
	</script>
	<style>
    table,tbody{
		 width:100%;
	}
	.td{
		width: 20%;
	}
	.center{
		text-align:center;
	}
	.img{
		width: 150px;
		height: 150px;
		border-radius: 100%;
	}
   </style>
	
	</head>
	
	
	<body>
	<div class="panel panel-blue" data-widget='{"draggable": "false"}'>
		<div class="panel-heading">
				<b>หน้าเมนูเลือกการจัดการประเภท</b>
			</div>
			<div class="panel-body" style=" border: 1px solid #fafafa;">

						<table>
						<tbody>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
										<td style="width: 5%;">&nbsp;</td>
										<td class="ppm_shadow td" style="cursor: pointer;" onclick="myFunction('IndexPartSize')" > <!-- data -->
												<div class="center">
													<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/partsize.png" />
													<label>PartSize</label>
												</div>
										</td>
								</tr>
								<tr>
										<td style="width: 5%;">&nbsp;</td>
										<td class="ppm_shadow td" style="cursor: pointer;" onclick="myFunction('ConfigPartType')" > <!-- data -->
												<div class="center">
													<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/parttype.png" />
													<label>PartType</label>
												</div>
										</td>
								</tr>
								<tr>
										<td style="width: 5%;">&nbsp;</td>
										<td class="ppm_shadow td" style="cursor: pointer;" onclick="myFunction('ConfigRealSize')" > <!-- data -->
												<div class="center">
													<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/realsize.png" />
													<label>RealSize</label>
												</div>
										</td>
										<td style="width: 5%;">&nbsp;</td>
								</tr>
							</tbody>
							</table>
			</div>
		</div>
	</body>
	</html>