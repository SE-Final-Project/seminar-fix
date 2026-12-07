<!DOCTYPE html>
<html>
<head>
	<title>จัดการตำแหน่งทีม</title>
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link type="text/css" href="http://localhost/D/template/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet">        <!-- Font Awesome -->
  <link type="text/css" href="http://localhost/D/template/fonts/themify-icons/themify-icons.css" rel="stylesheet">              <!-- Themify Icons -->
  <link type="text/css" href="http://localhost/D/template/css/styles.css" rel="stylesheet">                                     <!-- Core CSS with all styles -->
  <link type="text/css" href="http://localhost/D/template/plugins/codeprettifier/prettify.css" rel="stylesheet">
  <link type="text/css" href="http://localhost/D/template/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet">
<link type="text/css" href="http://localhost/D/template/plugins/datatables/dataTables.themify.css" rel="stylesheet">

<?php
if(!empty($memmo_id)){
	foreach ($memmo_id->result() as $mmo) {
		$mem_id = $mmo->mb_id;
		$mem_name = $mmo->mb_name;
		$mem_pt = $mmo->mb_pt_id;
		$mem_tm = $mmo->mb_tm_id;
	}
}
	
?>

</head>
<body>

<div class="ui-sortable" data-widget-group="group1">
<div class="col-sm-12">

	<div class="panel panel-default" data-widget="{"draggable": "false"}" data-widget-static style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
	  <div class="panel-heading">
	    <h1 class="panel-title"><b>เพิ่มข้อมูลทีม</b></h1>

				<div class="panel-ctrls" data-actions-container data-action-collapse ="{"target": ".panel-body, .panel-footer"}">
					<span class="button-icon has-bg">
							<i class="ti ti-angle-down"></i>
					</span>
				</div>

	  </div>
		<!-- panel-heading -->
		<form class="form-horizontal row-border" method="post" action="http://localhost/D/index.php/c_ManagePosition/set_insert">
	  <div class="panel-body">


									<div class="form-group">
									<div class ="col-sm-12">
									<label for="" class="col-sm-3 control-label">ชื่อ - นามสกุล </label>
										<div class="col-sm-6">
											<input class="form-control"  placeholder="กรอกชื่อ - นามสกุล" id="flname" type="text" name="flname" >
											<!-- ใส่ค่า ชื่อ และนนามสกุล -->
										</div>
									</div>
									<br><br>
										<div class ="col-sm-12">
												<label class="col-sm-3 control-label">ตำแหน่ง</label>
													<div class="col-sm-6">
														<select class="form-control" name="ptname" placeholder="เลือกตำแหน่ง">
															<?php foreach ($position->result() as $row_pt) { ?>

																<option value=<?php echo $row_pt->pt_id; ?> ><?php echo $row_pt->pt_name; ?></option>

															<?php }
															//foreach read pt_name in db  ?>
														</select>
														<!-- ตัวเลือกกตำแหน่ง -->
													</div>
										</div><br><br>	
										<div class ="col-sm-12">
													 <label class="col-sm-3 control-label">ทีม</label>
													 	<div class="col-sm-6">
															<select class="form-control" name="tmname" placeholder="เลือกทีม">
																	<?php foreach ($teams->result() as $row_teams) { ?>

																		<option value=<?php echo $row_teams->tm_id; ?> ><?php echo $row_teams->tm_name; ?></option>

																	<?php }
																	//foreach read tm_name in db?>
															 </select>
															 <!-- ตัวเลือก ทีม -->
														</div>
										</div>
									</div><!-- form group all -->
	  </div>
		<!-- panel-body -->
		
				<div style="padding-top:20px;" class="panel-footer">
				 <div class="form-group">
					<div style="margin-right:20px;" class=" pull-right">
						<input type="submit" value="บันทึก" class="btn btn-primary " name="submit" id="submit">
					</div>
					<div style="margin-left:20px;" class="pull-left">
						<input type="submit" value="ยกเลิก" class="btn btn-default" name="submit" id="submit">
					</div>
				 </div>
				</div>
				<!--panel footer-->
	</form>
</div>
</div>
<!-- เพิ่มข้อมูล -->
<br><br><br>
<div class="panel panel-default" >
	<div class="panel-heading">
		<h3 class="panel-title">ตารางแสดงตำแหน่งทีม</h3>
	</div>
	<div class="panel-body">
			<table id="example" class="table table-striped" cellspacing="0">
				<thead>
					<div class="panel-ctrls">
						<div id="example_filter" class="dataTables_filter pull-right">
							<label class="panel-ctrls-center">
								<input type="search" class="form-control" placeholder="Search..." aria-controls="example">
							</label>
						</div>
						<div id="example_length" class="class="dataTables_length pull-left"">
							<label class="panel-ctrls-center">
								<select id="" aria-controls="example" class="form-control">
									<option value="10">10</option>
									<option value="25">25</option>
									<option value="50">50</option>
									<option value="100">100</option>
								</select>
							</label>
						</div>
					</div>

				</thead>

				<tbody>
					<tr br>
						<th>ลำดับ</th>
						<th>ชื่อ-นามสกุล</th>
						<th>ตำแหน่ง</th>
						<th>ทีม</th>
						<th>ดำเนินการ</th>
					</tr>
					<?php if(isset($members)){
						$i=0;
									foreach ($members->result() as $row_table){ ?>
											<tr>
												<td><?php echo ++$i; ?></td>
												<td><?php echo $row_table->mb_name; ?></td>
												<td><?php echo $row_table->pt_name; ?></td>
												<td><?php echo $row_table->tm_name; ?></td>
												<td>

													<!-- <a href="#" onclick="" class="btn btn-warning"></a> -->
													<!-- <a href="<?php echo site_url('http://localhost/D/index.php/c_ManagePosition/set_delete'.$row_table->mb_id);?>" class="btn btn-danger"><i class="ti ti-close"></i></a> -->

														<!--<a href="<?php echo site_url('/v_ManagePosition/set_modal/'.$row_table->mb_id);?>" data-toggle="modal" data-target="#myModal"   class="btn btn-warning"><i></i></a>-->
														<button > </button>
														<a href="<?php echo site_url('/c_ManagePosition/set_delete/'.$row_table->mb_id);?>" class="btn btn-danger"><i class="ti ti-close"></i></a>
													<!-- <form class="form-horizontal " method="post" action="http://localhost/D/index.php/c_ManagePosition/set_delete">
														<button class="btn btn-danger" name="mb_id" value=<?php echo $row_table->mb_id; ?>></button>
													</form> -->
												</td>
											</tr>
					<?php 	}
					//foreach read table teeam in db
								}//if check null $team
					 ?>
				</tbody>
			</form>
			<!-- form to model	 -->

			</table>

	</div>
	<!-- panel body -->

	<div class="panel-footer">

	</div>
	<!-- panel footer -->


</div>
	<!-- table -->

	<div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog">

	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Modal Header</h4>
	        </div>

	        <div class="modal-body">

						<div class="panel panel-default" data-widget="{"draggable": "false"}" data-widget-static style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
							<div class="panel-heading">
								<h1 class="panel-title"><b>แก้ไขข้อมูลทีม</b></h1>

									<div class="panel-ctrls" data-actions-container data-action-collapse ="{"target": ".panel-body, .panel-footer"}">
										<span class="button-icon has-bg">
												<i class="ti ti-angle-down"></i>
										</span>
									</div>

							</div>
							<!-- panel-heading -->
							<form class="form-horizontal row-border" method="post" action="http://localhost/D/index.php/c_ManagePosition/set_insert">
							<div class="panel-body">

									<div class="form-group">
													<div class="form-group">
														<label for="" class="col-sm-1 control-label">ชื่อ - นามสกุล </label>
															<div class="col-sm-6">
																<input class="form-control"  placeholder="กรอกชื่อ - นามสกุล" id="flname" type="text" name="flname" >
																<!-- ใส่ค่า ชื่อ และนนามสกุล -->
															</div>
													</div>

															<div class="form-group">
																	<label class="col-md-3 control-label">ตำแหน่ง</label>
																		<div class="col-sm-3">

																			<select class="form-control" name="status" value="<?php echo $mem_pt; ?>" checked>

																				<?php foreach ($position->result() as $row_pt) {
										                      if ($mem_pt == $row_pt->pt_id) { ?>
										                      <option value="<?php echo $row_pt->pt_id; ?>" selected><?php echo $mem_name; ?></option>
										                    <?php } else {

										                      ?>
										                        <option value="<?php echo $row_pt->pt_id; ?>"><?php echo $row_pt->pt_name; ?></option>
										                  	<?php } } ?>

										                  </select>

																			<!-- <select class="form-control" name="ptname" placeholder="เลือกตำแหน่ง">
																				<?php foreach ($position->result() as $row_pt) { ?>

																					<option value=<?php echo $row_pt->pt_id; ?> ><?php echo $row_pt->pt_name; ?></option>

																				<?php }
																				//foreach read pt_name in db  ?>
																			</select>
																			<!-- ตัวเลือกกตำแหน่ง -->
																		</div>
															</div>

																	<div class="form-group">
																		 <label class="col-sm-2 control-label">ทีม</label>
																			<div class="col-sm-3">
																				<select class="form-control" name="tmname" placeholder="เลือกทีม">
																						<?php foreach ($teams->result() as $row_teams) { ?>

																							<option value=<?php echo $row_teams->tm_id; ?> ><?php echo $row_teams->tm_name; ?></option>

																						<?php }
																						//foreach read tm_name in db?>
																				 </select>
																				 <!-- ตัวเลือก ทีม -->
																			</div>
																	</div>
										</div>
							</div>
							<!-- panel-body -->
					</div>
					<!-- เพิ่มข้อมูล -->
	        </div>
						<!-- model body -->

					<div class="modal-footer">
						<div class="form-group">
							<div class="pull-right">

								<button class="btn-primary btn" type="submit">บันทึก</button>

							</div>

							<div class="pull-left">
								<button class="btn-default btn" >ยกเลิก</button>
							</div>

						</div>
	        </div>
					<!-- model footer -->
				</form>
	    </div>

	    </div>
	  </div>
		<!-- end model -->

</body>
</html>


<script type="text/javascript" src="http://localhost/BAM/assets/js/jquery-1.10.2.min.js"></script> 							<!-- Load jQuery -->
  <script type="text/javascript" src="http://localhost/BAM/assets/js/jqueryui-1.10.3.min.js"></script> 							<!-- Load jQueryUI -->
  <script type="text/javascript" src="http://localhost/BAM/assets/js/bootstrap.min.js"></script> 								<!-- Load Bootstrap -->
  <script type="text/javascript" src="http://localhost/BAM/assets/js/enquire.min.js"></script> 									<!-- Load Enquire -->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/velocityjs/velocity.min.js"></script>					<!-- Load Velocity for Animated Content -->
  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/velocityjs/velocity.ui.min.js"></script>

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/wijets/wijets.js"></script>     						<!-- Wijet -->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/codeprettifier/prettify.js"></script> 				<!-- Code Prettifier  -->
  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/bootstrap-switch/bootstrap-switch.js"></script> 		<!-- Swith/Toggle Button -->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/bootstrap-tabdrop/js/bootstrap-tabdrop.js"></script>  <!-- Bootstrap Tabdrop -->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/iCheck/icheck.min.js"></script>     					<!-- iCheck -->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/nanoScroller/js/jquery.nanoscroller.min.js"></script> <!-- nano scroller -->

  <script type="text/javascript" src="http://localhost/BAM/assets/js/application.js"></script>
  <script type="text/javascript" src="http://localhost/BAM/http://localhost/BAM/assets/demo/demo.js"></script>
  <script type="text/javascript" src="http://localhost/BAM/assets/demo/demo-switcher.js"></script>

  <!-- End loading site level scripts -->

      <!-- Load page level scripts-->

  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/datatables/jquery.dataTables.js"></script>
  <script type="text/javascript" src="http://localhost/BAM/assets/plugins/datatables/dataTables.bootstrap.js"></script>
  <script type="text/javascript" src="http://localhost/BAM/assets/demo/demo-datatables.js"></script>
