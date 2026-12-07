<?php 
	/*
		Description for Controller/Model/View : View สำหรับแสดงเฟสทั้งหมด
		Last Update By : manatsawin Sangon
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
			window.location="<?php echo base_url();?>index.php/OPPMS/admin/"+link;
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
		width: 100px;
		height: 100px;
		border-radius: 100%;
	}
	
	
   </style>
	</head>
	<body>
	<div class = "col-md-12">
		<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
			<div class="panel-heading">
				<i class = "fa fa-desktop">
					&nbsp;&nbsp;<strong  style="font-size: 18px;">หน้าจัดการผู้ดูแลระบบ</strong>
				</i>
				<div class="panel-ctrls button-icon" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}" data-action-colorpicker=""></div>	
			</div>
			<div class="panel-body" style=" border: 1px solid #fafafa;"><br>
				<div class="form-group">
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigPspType')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/psp_admin.jpg">
							</div><br>
								<b style="float:right;">จัดการ PSP Type</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigTemplate')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/template_admin.png">
							</div><br>
								<b style="float:right;">จัดการเทมเพลต</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigLanguage')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/language_admin2.jpg">
							</div><br>
								<b style="float:right;">จัดการภาษา</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigDefectType')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/bug_admin.jpg">
							</div><br>
								<b style="float:right;">จัดการ Defect</b>
						</div>
					</div>
				</div>
				<hr style="background-color: green">
				<div class="form-group">
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigPhase')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/setting_admin.jpg">
							</div><br>
								<b style="float:right;">จัดการ Phase</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigAdminFeedback')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/feedback_admin.jpg">
							</div><br>
								<b style="float:right;">จัดการ Feedback</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('IndexPartSize')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/partsize.png">
							</div><br>
								<b style="float:right;">จัดการ Part Size</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigGroup')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/feedback_admin.jpg">
							</div><br>
								<b style="float:right;">จัดการ Group</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigPartType')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/parttype.png">
							</div><br>
								<b style="float:right;">จัดการ Part Type</b>
						</div>
					</div>
					<div class="col-md-3">
						<div class="info-tile tile-warning" style="cursor: pointer;" onclick="myFunction('ConfigRealSize')" ><!-- image -->
							<div class = "col-md-6">
								<img class="img" src="<?php echo base_url();?>/css/OPPMS_CSS/realsize.png">
							</div><br>
								<b style="float:right;">จัดการ Real Size</b>
						</div>
					</div>							
				</div>
			</div>
		</div>
	</div>
	</body>
</html>

