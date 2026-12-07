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
		function myFunction(id_lang){
			window.location="<?php echo base_url();?>index.php/OPPMS/admin/ConfigPartSize/"+id_lang;
		}
	</script>
	<style>
    table,tbody{
		 width:100%;
	}
	.td{
		width: 10%;
	}
	.center{
		text-align:center;
	}
	.center:hover{
		padding-top: 15px;
		padding-bottom: 15px;
		border: 0;
		border-radius: 0;
		margin-bottom: 0;
		font-size: 12px;
		letter-spacing: 5px;
		background-color:#F0F0F0;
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
				<b>หน้าเมนูเลือกภาษาการจัดการประเภท</b>
			</div>
			<div class="panel-body" style=" border: 1px solid #fafafa;">
						<table>
						<tbody>
							<?php foreach($language as $index){ ?>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
										<td style="width: 5%;">&nbsp;</td>
										<td style="cursor: pointer;" onclick="myFunction(<?php echo $index->lang_id;?>)"> <!-- data -->
												<div class="center">
													<label><?php echo $index->lang_name;?></label>
												</div>
										</td>
										<td style="width: 5%;">&nbsp;</td>
								</tr>
							<?php } ?>
							</tbody>
							</table>
				</div>
			</div>
	</body>
	</html>