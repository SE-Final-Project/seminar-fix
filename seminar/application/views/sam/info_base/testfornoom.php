<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
﻿<body class="animated-content">

        <header id="topnav" class="navbar navbar-default" role="banner" style="background:#02968d;">

			<div class="logo-area">
				<span id="trigger-sidebar" class="toolbar-trigger toolbar-icon-bg">
					<a data-toggle="tooltips" data-placement="right" title="Toggle Sidebar">
						<span class="icon-bg">
							<i class="ti ti-menu"></i>
						</span>
					</a>
				</span>
								<!--<a class="navbar-brand" >Avenxo</a>-->
				<img style="height:58px;" src="https://10.51.4.15/segroup//index.php/UMS/getIcon?type=header&amp;image=UMSBUU-10.png">

				<!--<div class="toolbar-icon-bg hidden-xs" id="toolbar-search">
					<div class="input-group">
						<span class="input-group-btn"><button class="btn" type="button"><i class="ti ti-search"></i></button></span>
						<input type="text" class="form-control" placeholder="Search...">
						<span class="input-group-btn"><button class="btn" type="button"><i class="ti ti-close"></i></button></span>
					</div>
				</div>-->

			</div><!-- logo-area -->
			<!--<div style="margin-top:10px;color:white">
				<span align="" style="margin-left:900px;color:white">
									</span>
				<br>
				<span style="margin-left:850px;color:white">
									</span>
			</div>-->
			<ul class="nav navbar-nav toolbar pull-right">
				<!--<li class="toolbar-icon-bg visible-xs-block" id="trigger-toolbar-search">
					<a href="#"><span class="icon-bg"><i class="ti ti-search"></i></span></a>
				</li>

				<li class="toolbar-icon-bg hidden-xs">
					<a href="#"><span class="icon-bg"><i class="ti ti-world"></i></span></i></a>
				</li>

				<li class="toolbar-icon-bg hidden-xs">
					<a href="#"><span class="icon-bg"><i class="ti ti-view-grid"></i></span></i></a>
				</li>

				<li class="toolbar-icon-bg hidden-xs" id="trigger-fullscreen">
					<a href="#" class="toggle-fullscreen"><span class="icon-bg"><i class="ti ti-fullscreen"></i></span></i></a>
				</li>

				<li class="dropdown toolbar-icon-bg hidden-xs">
					<a href="#" class="hasnotifications dropdown-toggle" data-toggle='dropdown'><span class="icon-bg"><i class="ti ti-email"></i></span><span
					class="badge badge-deeporange">2</span></a>
					<div class="dropdown-menu notifications arrow">
						<div class="topnav-dropdown-header">
							<span>Messages</span>
						</div>
						<div class="scroll-pane">
							<ul class="media-list scroll-content">
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Vincent Keller</strong> <span class="text-gray">? Design should be ...</span></h4>
											<span class="notification-time">2 mins ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Frend Pratt</strong> <span class="text-gray">? I will start with the ...</span></h4>
											<span class="notification-time">40 mins ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Cynthia Hines</strong> <span class="text-gray">? Interior bits are ...</span></h4>
											<span class="notification-time">6 hours ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Robin Horton</strong> <span class="text-gray">? Are you even ...</span></h4>
											<span class="notification-time">8 days ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Amanda Torrez</strong> <span class="text-gray">? The message is ...</span></h4>
											<span class="notification-time">16 hours ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Khan Farhan</strong> <span class="text-gray">? Expected the stuff ...</span></h4>
											<span class="notification-time">2 days ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-message">
									<a href="#">
										<div class="media-left">
											<img class="img-circle avatar" src="http://placehold.it/300&text=Placeholder" alt="" />
										</div>
										<div class="media-body">
											<h4 class="notification-heading"><strong>Will Whedon</strong> <span class="text-gray">? The movie of this ...</span></h4>
											<span class="notification-time">4 days ago</span>
										</div>
									</a>
								</li>
							</ul>
						</div>
						<div class="topnav-dropdown-footer">
							<a href="#">See all messages</a>
						</div>
					</div>
				</li>

				<li class="dropdown toolbar-icon-bg">
					<a href="#" class="hasnotifications dropdown-toggle" data-toggle='dropdown'><span class="icon-bg"><i class="ti ti-bell"></i></span><span class="badge badge-deeporange">2</span></a>
					<div class="dropdown-menu notifications arrow">
						<div class="topnav-dropdown-header">
							<span>Notifications</span>
						</div>
						<div class="scroll-pane">
							<ul class="media-list scroll-content">
								<li class="media notification-success">
									<a href="#">
										<div class="media-left">
											<span class="notification-icon"><i class="ti ti-check"></i></span>
										</div>
										<div class="media-body">
											<h4 class="notification-heading">Update 1.0.4 successfully pushed</h4>
											<span class="notification-time">8 mins ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-info">
									<a href="#">
										<div class="media-left">
											<span class="notification-icon"><i class="ti ti-check"></i></span>
										</div>
										<div class="media-body">
											<h4 class="notification-heading">Update 1.0.3 successfully pushed</h4>
											<span class="notification-time">24 mins ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-teal">
									<a href="#">
										<div class="media-left">
											<span class="notification-icon"><i class="ti ti-check"></i></span>
										</div>
										<div class="media-body">
											<h4 class="notification-heading">Update 1.0.2 successfully pushed</h4>
											<span class="notification-time">16 hours ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-indigo">
									<a href="#">
										<div class="media-left">
											<span class="notification-icon"><i class="ti ti-check"></i></span>
										</div>
										<div class="media-body">
											<h4 class="notification-heading">Update 1.0.1 successfully pushed</h4>
											<span class="notification-time">2 days ago</span>
										</div>
									</a>
								</li>
								<li class="media notification-danger">
									<a href="#">
										<div class="media-left">
											<span class="notification-icon"><i class="ti ti-arrow-up"></i></span>
										</div>
										<div class="media-body">
											<h4 class="notification-heading">Initial Release 1.0</h4>
											<span class="notification-time">4 days ago</span>
										</div>
									</a>
								</li>
							</ul>
						</div>
						<div class="topnav-dropdown-footer">
							<a href="#">See all notifications</a>
						</div>
					</div>
				</li>-->
				<span>
				<li class="dropdown toolbar-icon-bg">
					<a href="#" class="dropdown-toggle username" data-toggle="dropdown">
						<span style="margin-top:8px" class="icon-bg"><i class="ti ti-user"></i></span>
					</a>
					<ul class="dropdown-menu userinfo arrow">
						<li><a href="#/"><i class="ti ti-user"></i><span>Profile</span><!--<span class="badge badge-info pull-right">80%</span>--></a></li>
						<li><a href="https://10.51.4.15/segroup/index.php/user/ChangePassword"><i class="fa fa-key"></i><span>Change Password</span></a></li>
						<!--<li class="divider"></li>
						<li><a href="#/"><i class="ti ti-stats-up"></i><span>Earnings</span></a></li>
						<li><a href="#/"><i class="ti ti-view-list-alt"></i><span>Statement</span></a></li>
						<li><a href="#/"><i class="ti ti-money"></i><span>Withdrawals</span></a></li>-->
						<li class="divider"></li>
						<li><a href="https://10.51.4.15/segroup/index.php/gear/logout"><i class="fa fa-sign-out"></i><span>Sign Out</span></a></li>
					</ul>
				</li>
				</span>
			</ul>

		</header>


   <!-- /Switcher -->
    <!-- Load site level scripts -->

<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.9.2/jquery-ui.min.js"></script> -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/js/jquery-1.10.2.min.js"></script> 							<!-- Load jQuery -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/js/jqueryui-1.10.3.min.js"></script> 							<!-- Load jQueryUI -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/js/bootstrap.min.js"></script> 								<!-- Load Bootstrap -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/js/enquire.min.js"></script> 									<!-- Load Enquire -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/velocityjs/velocity.min.js"></script>					<!-- Load Velocity for Animated Content -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/velocityjs/velocity.ui.min.js"></script>

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/wijets/wijets.js"></script>     						<!-- Wijet -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/codeprettifier/prettify.js"></script> 				<!-- Code Prettifier  -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootstrap-switch/bootstrap-switch.js"></script> 		<!-- Swith/Toggle Button -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootstrap-tabdrop/js/bootstrap-tabdrop.js"></script>  <!-- Bootstrap Tabdrop -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/iCheck/icheck.min.js"></script>     					<!-- iCheck -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/nanoScroller/js/jquery.nanoscroller.min.js"></script> <!-- nano scroller -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/js/application.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-switcher.js"></script>

<!-- End loading site level scripts -->

    <!-- Load page level scripts-->
<!--<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-index.js"></script>--> 									<!-- Initialize scripts for this page-->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/datatables/jquery.dataTables.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/datatables/dataTables.bootstrap.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-datatables.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/quicksearch/jquery.quicksearch.min.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-select2/select2.min.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-autosize/jquery.autosize-min.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-multiselect/js/jquery.multi-select.min.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-jasnyupload/fileinput.min.js"></script>               			<!-- File Input -->
<!-- Charts -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.min.js"></script>             	<!-- Flot Main File -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.pie.min.js"></script>             <!-- Flot Pie Chart Plugin -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.stack.min.js"></script>       	<!-- Flot Stacked Charts Plugin -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.orderBars.min.js"></script>   	<!-- Flot Ordered Bars Plugin-->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.resize.min.js"></script>          <!-- Flot Responsive -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.tooltip.min.js"></script> 		<!-- Flot Tooltips -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/charts-flot/jquery.flot.spline.js"></script> 				<!-- Flot Curved Lines -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/sparklines/jquery.sparklines.min.js"></script> 			 <!-- Sparkline -->

<!--<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>-->       <!-- jVectorMap -->
<!--<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>-->   <!-- jVectorMap -->

<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/switchery/switchery.js"></script>     					<!-- Switchery -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/easypiechart/jquery.easypiechart.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/fullcalendar/moment.min.js"></script> 		 			<!-- Moment.js Dependency -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/fullcalendar/fullcalendar.min.js"></script>   			<!-- Calendar Plugin -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootbox/bootbox.js"></script> 	<!-- Bootbox -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-modals.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/pines-notify/pnotify.min.js"></script> 		<!-- PNotify -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-jasnyupload/fileinput.min.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-daterangepicker/daterangepicker.js"></script>     				<!-- Date Range Picker -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.js"></script>      			<!-- Datepicker -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootstrap-timepicker/bootstrap-timepicker.js"></script>      			<!-- Timepicker -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script> <!-- DateTime Picker -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/form-colorpicker/js/bootstrap-colorpicker.min.js"></script> 			<!-- Color Picker -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/plugins/clockface/js/clockface.js"></script>     								<!-- Clockface -->
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-pickers.js"></script>
   <!-- End loading page level scripts--><div id="wrapper">
    <div id="layout-static">
		<div class="static-sidebar-wrapper sidebar-default">
            <div class="static-sidebar" style="top: 0px;">
                <div class="sidebar">
					<div class="widget">
						<div class="widget-body">
							<div class="userinfo">
								<div class="avatar">
																			<img src="https://10.51.4.15/segroup/images/OPEN_SAMs/img/person.png" class="img-responsive img-circle">
																	</div>
								<div class="info">
									<span class="username">ผู้พัฒนาระบบจัดการรายวิชาสัมมนา</span><br>
									<span class="useremail">ผู้จัดการรายวิชาสัมนา สาขาวิชาวิศวกรรมซอฟต์แวร์</span>
								</div>
							</div>
						</div>
					</div>
					<div class="widget stay-on-collapse" id="widget-sidebar">
						<nav role="navigation" class="widget-body">
							<ul class="acc-menu" style="width:500px">
								<li class="nav-separator"><span style="fonts-size:25px">Menu</span></li>
								<li style="width:500px"><a href="https://10.51.4.15/segroup/index.php/gear"><i class="ti ti-home"></i><span>Home</span></a></li>
							    							</ul>
						</nav>
					</div>
				</div>
            </div>
        </div>
		<div class="static-content-wrapper">
			<div class="static-content">
				<div class="page-content"><style>
.btn-breadcrumb .btn:not(:last-child):after
{
  content: " ";
  display: block;
  width: 0;
  height: 0;
  border-top: 17px solid transparent;
  border-bottom: 17px solid transparent;
  border-left: 10px solid white;
  position: absolute;
  top: 50%;
  margin-top: -17px;
  left: 100%;
  z-index: 3;
}

.btn-breadcrumb .btn:not(:last-child):before
{
  content: " ";
  display: block;
  width: 0;
  height: 0;
  border-top: 17px solid transparent;
  border-bottom: 17px solid transparent;
  border-left: 10px solid rgb(173, 173, 173);
  position: absolute;
  top: 50%;
  margin-top: -17px;
  margin-left: 1px;
  left: 100%;
  z-index: 3;
}

/** The Spacing **/
.btn-breadcrumb .btn
{
padding:6px 12px 6px 24px;
}
.btn-breadcrumb .btn:first-child
{
padding:6px 6px 6px 10px;
}
.btn-breadcrumb .btn:last-child
{
padding:6px 18px 6px 24px;
}

/** Default button **/
.btn-breadcrumb .btn.btn-default:not(:last-child):after
{
border-left: 10px solid #fff;
}
.btn-breadcrumb .btn.btn-default:not(:last-child):before
{
border-left: 10px solid #ccc;
}
.btn-breadcrumb .btn.btn-default:hover:not(:last-child):after
{
border-left: 10px solid #ebebeb;
}
.btn-breadcrumb .btn.btn-default:hover:not(:last-child):before
{
border-left: 10px solid #adadad;
}
</style>
<div class="btn-group btn-breadcrumb">
	<a href="https://10.51.4.15/segroup/index.php/gear" class="btn btn-default"><i style="font-size:16px" class="ti ti-home"></i></a>
		<a href="https://10.51.4.15/segroup/index.php/sms/sms_controller" class="btn btn-default">SMS</a>

</div>
			<!--<ol class="breadcrumb">
				<li><a href="index.php/gear">Home</a></li>
								<li><a href="">SMS</a></li>
																	<li><a href="UMS_Controller/setMenu/">
					</a>
				</li>
								</ol>-->
		<div class="container-fluid"><br><!-- Call JS Main -->
<script type="text/javascript" src="https://10.51.4.15/segroup/js/sms/seminar_js.js"></script>
<!-- ใช้เรียกไฟล์ js กรณีไม่มีในเทมเพลต  -->
<!-- Validate Plugin / Parsley -->
<script type="text/javascript" src="https://10.51.4.15/segroup/js/sms/validate_parsley.js"></script>
<script type="text/javascript" src="https://10.51.4.15/segroup/assets/demo/demo-formvalidation.js"></script>


<div data-widget-group="group1" class="ui-sortable">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-gray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
                <div class="panel-heading">
                	<h2>Seminar</h2>
	                <div class="panel-ctrls button-icon-bg" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}" data-action-colorpicker="" data-action-refresh-demo="{&quot;type&quot;: &quot;circular&quot;}">
					<span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span><div class="dropdown"><span class="button-icon has-bg dropdown-toggle" data-toggle="dropdown"><i class="ti ti-palette"></i></span><ul class="panel-color-list dropdown-menu arrow" role="menu"><li><span data-style="panel-info"></span></li><li><span data-style="panel-primary"></span></li><li><span data-style="panel-blue"></span></li><li><span data-style="panel-indigo"></span></li><li><span data-style="panel-deeppurple"></span></li><li><span data-style="panel-purple"></span></li><li><span data-style="panel-pink"></span></li><li><span data-style="panel-danger"></span></li><li><span data-style="panel-teal"></span></li><li><span data-style="panel-green"></span></li><li><span data-style="panel-success"></span></li><li><span data-style="panel-lime"></span></li><li><span data-style="panel-yellow"></span></li><li><span data-style="panel-warning"></span></li><li><span data-style="panel-orange"></span></li><li><span data-style="panel-deeporange"></span></li><li><span data-style="panel-midnightblue"></span></li><li><span data-style="panel-bluegray"></span></li><li><span data-style="panel-bluegraylight"></span></li><li><span data-style="panel-black"></span></li><li><span data-style="panel-gray"></span></li><li><span data-style="panel-default"></span></li><li><span data-style="panel-white"></span></li><li><span data-style="panel-brown"></span></li></ul></div><span class="button-icon"><i class="ti ti-reload"></i></span><i class="separator"></i></div>
				</div>


				<script type="text/javascript">
$( document ).ready(function() {
/*$('#frm_save').parsley({
    successClass: "has-success",
    errorClass: "has-error",
    classHandler: function (el) {
      return el.$element.parents(".form-control");
    },
    errorsWrapper: "<span class='help-block'></span>",
    errorTemplate: "<td></td>"
  });*/

	// datapicker
	$('.datepicker').datepicker({
		isBuddhist: true,  // แสดงภาษาไทย
		format: "dd/mm/yyyy",
		inline:true
	});
	var lid = 1;
	var row ="<tr id=\"tr"+lid+"\">";
       	row +="<td width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";
		//คำนำหน้าชื่อ
       	row +="<td><select id=\"pre_name"+ (lid) +"\" name=\"pre_name[]\" required class=\"form-control\"  >";
		row += "<option  value=\"\" ></option>";
		row+="</select></td>";
		//ชื่อพนักงาน
       	row +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"ระบุชื่อพนักงาน\"  required class=\"form-control\"  value=\"\" ></td>";

		//วันที่เริ่มทำงาน
       	row +="<td><input type=\"text\" name=\"date_in[]\" id=\"date_in"+ (lid) +"\" required class=\"form-control datepicker\" placeholder=\"ระบุวันที่เข้าทำงาน\" value=\"\"></td>";

		//ค่าตอบแทน
       	row +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"salary[]\" placeholder=\"ระบุค่าตอบแทน\" class=\"form-control\" onKeyPress=\"return Numbers(event)\" value=\"\"></td>";
		row +="<td style=\"text-align:center;\">";
		row +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><img src=\"https://10.51.4.15/segroup/images/icons/color/cross.png\" width=\"16\" height=\"16\" alt=\"\"/></a>";
		row +="</td>";
   		row +="</tr>";

   		$("#tb_person tbody:first").append(row);
		 $(".datepicker").datepicker('refresh');
   		lid +=1;

});

function addsub(){
	var lid = document.getElementsByName("pre_name[]").length+1;
	//console.log("add lid: "+lid);
	var sub ="<tr id=\"tr"+lid+"\">";
	sub += "<td width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";
	//คำนำหน้าชื่อ
   	sub +="<td><select id=\"pre_name"+ (lid) +"\" name=\"pre_name[]\" required class=\"form-control\"  >";
	sub += "<option  value=\"\" ></option>";

	sub+="</select></td>";
	//ชื่อพนักงาน
   	sub +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"ระบุชื่อพนักงาน\"  required class=\"form-control\"  value=\"\"></td>";

	//วันที่เริ่มทำงาน
   	sub +="<td><input type=\"text\" name=\"date_in[]\" id=\"date_in"+ (lid) +"\" required class=\"form-control datepicker\" placeholder=\"ระบุวันที่เข้าทำงาน\" value=\"\"></td>";

	//ค่าตอบแทน
   	sub +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"salary[]\" placeholder=\"ระบุค่าตอบแทน\" class=\"form-control\" onKeyPress=\"return Numbers(event)\" value=\"\"></td>";
	sub +="<td style=\"text-align:center;\">";
	sub +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><img src=\"https://10.51.4.15/segroup/images/icons/color/cross.png\" width=\"16\" height=\"16\" alt=\"\"/></a>";
	sub +="</td>";
	sub +="</tr>";
		$("#tb_person tbody:first").append(sub);
	  lid +=1;
	  $(".datepicker").datepicker('refresh');
}



function delsub(lid){
	//console.log("del lid: "+lid);
	if(!confirm("คุณต้องการลบใช่หรือไม่")){
		return false;
	}

	$("#tr"+ lid).remove();
	$("span.chk_list").each(function (num){
  		$(this).html(""+(num+1)+"");
	});
	lid -=1;
}

</script>


<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
				<h2>Example Form Dynamic</h2>
				<code>ตัวอย่างที่ :: sms/example/frm_dynamic</code>
				<div class="panel-ctrls"><i class="separator"></i></div>
			</div>
			<div class="panel-body">

				<form name="frm_save" id="validate-form" method="post" action="#" class="form-horizontal row-border" data-parsley-validate="" novalidate="">
					<div class="panel-body no-padding">
						<table id="tb_person" class="table table-striped table-bordered" cellspacing="0" width="100%">
							<thead>
								<tr class="info">
								<th style="width:3%"><center>ลำดับ</center></th>
								<th><center>คำนำหน้า</center></th>
								<th><center>ชื่อ - นามสกุล</center></th>
								<th><center>วันที่</center></th>
								<th><center>ค่าตอบแทน</center></th>
								<th style="width:5%;text-align:center;cursor:pointer;"><img src="https://10.51.4.15/segroup/images/icons/color/add.png" class="tooltips" data-trigger="hover" title="" onclick="addsub()" data-original-title="เพิ่ม"></th>
								</tr>
							</thead>
							<tbody>
							<tr id="tr1"><td width="3%"><span class="chk_list">1</span></td><td><select id="pre_name1" name="pre_name[]" required="" class="form-control"><option value=""></option></select></td><td><input type="text" name="first_name[]" placeholder="ระบุชื่อพนักงาน" required="" class="form-control" value=""></td><td><input type="text" name="date_in[]" id="date_in1" required="" class="form-control datepicker" placeholder="ระบุวันที่เข้าทำงาน" value=""></td><td><input style="text-align:right;" type="text" required="" name="salary[]" placeholder="ระบุค่าตอบแทน" class="form-control" onkeypress="return Numbers(event)" value=""></td><td style="text-align:center;"><a href="javascript:void(0);" onclick="delsub(1)"><img src="https://10.51.4.15/segroup/images/icons/color/cross.png" width="16" height="16" alt=""></a></td></tr></tbody>
						</table>
					</div>
					<div class="form-group">
						<div class="col-xs-12">
							<button style="margin:5px" type="reset" class="btn-default btn">เคลียร์</button>
							<button style="margin:5px" type="submit" class="btn-success btn pull-right">บันทึก</button>
							<button style="margin:5px" class="btn-danger btn pull-right">ยกเลิก</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
				<h2>Example Form validate</h2>
				<code>ตัวอย่างที่ :: sms/example/frm_validate</code>
				<div class="panel-ctrls"><i class="separator"></i></div>
			</div>
			<div class="panel-body">

				<form action="#" method="" class="form-horizontal row-border" id="validate-form" data-parsley-validate="" novalidate="">
					<div class="form-group">
						<label class="col-sm-2 control-label">Simplest Input</label>
						<div class="col-sm-8">
							<input type="text" name="sample_input" id="sample_input" class="form-control" required="" data-parsley-id="2882"><span class="help-block" id="parsley-id-2882"></span>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label">Select Box</label>
						<div class="col-sm-8">
							<select name="sample_select" id="sample_select" class="form-control" required="" data-parsley-id="5656">
								<option value="">--- กรุณาระบุ ---</option>
								<option value="1">option 1</option>
								<option value="2">option 2</option>
								<option value="3">option 3</option>
							</select><span class="help-block" id="parsley-id-5656"></span>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-2 control-label">Inline Checkbox</label>
						<div class="col-sm-8">
							<label class="checkbox-inline icheck">
								<div class="icheckbox_minimal-blue checked" style="position: relative;"><input type="checkbox" name="sample_checkbox" id="inlinecheckbox1" value="option1" style="position: absolute; opacity: 0;" data-parsley-multiple="sample_checkbox" data-parsley-id="7318"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; border: 0px; opacity: 0; background: rgb(255, 255, 255);"></ins></div><span class="help-block" id="parsley-id-multiple-sample_checkbox"></span> Option 1
							</label>
							<label class="checkbox-inline icheck">
								<div class="icheckbox_minimal-blue checked" style="position: relative;"><input type="checkbox" name="sample_checkbox" id="inlinecheckbox2" value="option2" data-parsley-multiple="sample_checkbox" style="position: absolute; opacity: 0;" data-parsley-id="7318"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; border: 0px; opacity: 0; background: rgb(255, 255, 255);"></ins></div> Option 2
							</label>
							<label class="checkbox-inline icheck">
								<div class="icheckbox_minimal-blue" style="position: relative;"><input type="checkbox" name="sample_checkbox" id="inlinecheckbox3" value="option3" data-parsley-multiple="sample_checkbox" style="position: absolute; opacity: 0;" data-parsley-id="7318"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; border: 0px; opacity: 0; background: rgb(255, 255, 255);"></ins></div> Option 3
							</label>
						</div>
					</div>

					<div class="panel-footer">
						<div class="form-group">
							<button style="margin:5px" type="reset" id="btn_reset" class="btn-default btn">เคลียร์</button>
							<button style="margin:5px" type="submit" id="btn_submit" class="btn-success btn pull-right">บันทึก</button> <!-- onclick="frm_validate(this.form.id)" -->
							<button style="margin:5px" id="btn_cancle" class="btn-danger btn pull-right">ยกเลิก</button>
						</div>
					</div>

				</form>

			</div>

		</div>
	</div>
</div>
			</div>
		</div>
	</div>
</div>
					</div> <!-- .container-fluid -->
				</div> <!-- #page-content -->
            </div>
			<footer role="contentinfo">
				<div class="clearfix">
					<ul class="list-unstyled list-inline pull-left">
						<li><h6 style="margin: 0;"></h6></li>
					</ul>
					<button class="pull-right btn btn-link btn-xs hidden-print" id="back-to-top"><i style="font-size:25px" class="fa fa-arrow-circle-up"></i></button>
				</div>
			</footer>
        </div>
    </div>
</div>

    <!-- Switcher -->
    <!--<div class="demo-options">
        <div class="demo-options-icon"><i class="ti ti-paint-bucket"></i></div>
        <div class="demo-heading">Demo Settings</div>
        <div class="demo-body">
            <div class="tabular">
                <div class="tabular-row">
                    <div class="tabular-cell">Fixed Header</div>
                    <div class="tabular-cell demo-switches"><input class="bootstrap-switch" type="checkbox" checked data-size="mini" data-on-color="success" data-off-color="default" name="demo-fixedheader" data-on-text="&nbsp;" data-off-text="&nbsp;"></div>
                </div>
                <div class="tabular-row">
                    <div class="tabular-cell">Boxed Layout</div>
                    <div class="tabular-cell demo-switches"><input class="bootstrap-switch" type="checkbox" data-size="mini" data-on-color="success" data-off-color="default" name="demo-boxedlayout" data-on-text="&nbsp;" data-off-text="&nbsp;"></div>
                </div>
                <div class="tabular-row">
                    <div class="tabular-cell">Collapse Leftbar</div>
                    <div class="tabular-cell demo-switches"><input class="bootstrap-switch" type="checkbox" data-size="mini" data-on-color="success" data-off-color="default" name="demo-collapseleftbar" data-on-text="&nbsp;" data-off-text="&nbsp;"></div>
                </div>
            </div>
        </div>

        <div class="demo-body">
            <div class="option-title">Topnav</div>
            <ul id="demo-header-color" class="demo-color-list">
                <li><span class="demo-cyan"></span></li>
                <li><span class="demo-light-blue"></span></li>
                <li><span class="demo-blue"></span></li>
                <li><span class="demo-indigo"></span></li>
                <li><span class="demo-deep-purple"></span></li>
                <li><span class="demo-purple"></span></li>
                <li><span class="demo-pink"></span></li>
                <li><span class="demo-red"></span></li>
                <li><span class="demo-teal"></span></li>
                <li><span class="demo-green"></span></li>
                <li><span class="demo-light-green"></span></li>
                <li><span class="demo-lime"></span></li>
                <li><span class="demo-yellow"></span></li>
                <li><span class="demo-amber"></span></li>
                <li><span class="demo-orange"></span></li>
                <li><span class="demo-deep-orange"></span></li>
                <li><span class="demo-midnightblue"></span></li>
                <li><span class="demo-bluegray"></span></li>
                <li><span class="demo-bluegraylight"></span></li>
                <li><span class="demo-black"></span></li>
                <li><span class="demo-gray"></span></li>
                <li><span class="demo-graylight"></span></li>
                <li><span class="demo-default"></span></li>
                <li><span class="demo-brown"></span></li>
            </ul>
        </div>

        <div class="demo-body">
            <div class="option-title">Sidebar</div>
            <ul id="demo-sidebar-color" class="demo-color-list">
                <li><span class="demo-cyan"></span></li>
                <li><span class="demo-light-blue"></span></li>
                <li><span class="demo-blue"></span></li>
                <li><span class="demo-indigo"></span></li>
                <li><span class="demo-deep-purple"></span></li>
                <li><span class="demo-purple"></span></li>
                <li><span class="demo-pink"></span></li>
                <li><span class="demo-red"></span></li>
                <li><span class="demo-teal"></span></li>
                <li><span class="demo-green"></span></li>
                <li><span class="demo-light-green"></span></li>
                <li><span class="demo-lime"></span></li>
                <li><span class="demo-yellow"></span></li>
                <li><span class="demo-amber"></span></li>
                <li><span class="demo-orange"></span></li>
                <li><span class="demo-deep-orange"></span></li>
                <li><span class="demo-midnightblue"></span></li>
                <li><span class="demo-bluegray"></span></li>
                <li><span class="demo-bluegraylight"></span></li>
                <li><span class="demo-black"></span></li>
                <li><span class="demo-gray"></span></li>
                <li><span class="demo-graylight"></span></li>
                <li><span class="demo-default"></span></li>
                <li><span class="demo-brown"></span></li>
            </ul>
        </div>
    </div>-->

	</body>
