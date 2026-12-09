<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!--
	* v_info_preview
	* Search for seminar Documents
	* @Input ps_year
	* @Output Show documents by year
	* @author Chatchai,Khemjira
	* @Create Date 2560-12-19
	* @Update Date 2562-02-29
 -->

 <style type="text/css">
/*tab underline on seminar group*/
	li.active {
		text-decoration: underline;
	}
	.dataTables_info {
		float : left;
	}

</style>
<!-- start script -->
<script>
$(document).ready(function(){
   $('#example1-tab1-dt').DataTable();//tab1
   $('#example1-tab2-dt').DataTable();//tab2
   $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){//open datatable if click tab
       $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
    });
	// $("#ps_year").select2();
});
</script> <!-- end script -->
<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
					<h2>ค้นหาเอกสารสัมมนา</h2>
				</div>
				<div class="panel-editbox" data-widget-controls=""></div>
					<div class="panel-body">
						<!-- form buttom search -->
						<form action="<?php echo site_url()."/".$this->config->item("sms_folder");?>Preview/search" method="POST" class="form-horizontal row-border">
							<div class="form-group">
								<label class="col-sm-4 control-label">ปีการศึกษา </label>
									<div class="col-md-4">
										<!-- start select ps_year -->
										<select class="form-control" id="ps_year" name="ps_year">
											<?php
												if($rs_year->num_rows()>0){ //check row
												foreach ($rs_year->result() as $value) {//loop result
													$active = "";//active = blank space
													if($value->ps_year == $search_year){//ps_year = search_year
													  $active = "selected";//selected years
													}
												  ?>
													<option <?php echo $active;?> value="<?php echo $value->ps_year; ?>"><?php echo $value->ps_year+543; ?></option><!-- data year in database -->

												<?php	}

												}?>
										</select>
										<!-- end select -->
									</div>
							</div>
							<div class="col-md-6">
								<div  id="seminar_preson_not_submit_jou_pro_btn_div" style="margin-left:2%;margin-top:15px;"></div>
							</div>
							<div class="col-md-6">
								<button class="btn btn-social btn-google btn_iserl tooltips" title="คลิกปุ่มเพื่อค้นหาข้อมูล" style="margin-left: 90%;margin-top:20px;">ค้นหา</button>
							</div>
						</form>
						<!-- end form -->
			</div>
		</div>
	</div>
</div> <!-- end panel -->


		<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
					<h2>ประเภทเอกสารสัมมนา</h2>
				</div>
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								<div class="tab-container tab-default ">
										<ul class="nav nav-tabs" role="tablist">
											<li role="presentation" class="active">
											<a href="#example1-tab1"  role="tab" data-toggle="tab"><b>Journal</b></a></li>
											<li role="presentation">
											<a href="#example1-tab2"  role="tab" data-toggle="tab"><b>Proceedings</b></a></li>
										</ul>
							<div class="tab-content">
		<!-- start tab journal -->
<!-- start panel -->
								<script type="text/javascript">
									//function AUTO Datatable
									$(document).ready(function() {
										var example1-tab1-dt = $("#example1-tab1-dt").DataTable({
											"language": {
												"lengthMenu": "_MENU_",
												"zeroRecords": "<center>ไม่พบรายการ<center>",
												"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
												"infoEmpty": "ไม่พบรายการ",
												"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
												"paginate": {
													"next": "ถัดไป",
													"previous": "ย้อนกลับ"
												},
												"searchPlaceholder": "Search..."
											},
											"createdRow": function (row, data, index) {
												$.each(row,function(index) {
													$(row).addClass('tr_table');
												});
											}
										});
									});
								</script><!-- end panel -->
									<div class="tab-pane fade in active" id="example1-tab1">
											<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
												<div class="panel-heading panel_table_iserl">
													<h2>รายชื่อเอกสารสัมมนา</h2>
								    			<div class="panel-ctrls"></div>
												</div>
												<div class="panel-body">
													<table  id="example1-tab1-dt" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%" >
														<thead>
															<tr  class="info">
																<th width="5%"><center>ลำดับ</center></th>
																<th width="5"><center>index</center></th>
																<th width="50%"><center>เอกสารประกอบบทความ</center></th>
																<th width="10%"><center>ปีที่พิมพ์</center></th>
																<th width="20%"><center>ผู้เสนอบทความ</center></th>
																<th width="10%"><center>ดาวน์โหลด</center></th>
															</tr>
														</thead>
														<tbody>

														<?php
															if ($rs_jn->num_rows() > 0){
																$i = 0;

																foreach ($rs_jn->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
																$i++;
																 // $jou = $row->jdatetime;
																  // $pro = $row->ptime;
																  //var_dump($jou > $pro);
														?>
																<tr>
																		<td class="text-center"><?php echo $i; ?></td><!-- sequence number -->
																		<td><?php echo htmlspecialchars($row->jou_index);?></td><!-- show index-->
																		<td><?php echo htmlspecialchars($row->jou_title);?></td><!-- show title -->
																		<td><center>
																			<?php if($row->jou_year == 0){ // show  Year of publication
																				echo "N/A";
																					echo "N/A"; //show N/A
																				}else
																					echo $row->jou_year; ?><!-- show years -->
																			</center>
																		</td>
																		<td><?php echo $row->ps_name;?></td><!-- show name -->
																		<td>
																			<center>
																			<?php
																				if(isset($row->doc_jou_id)){//check variable is null
																				if($row->jou_id == $row->doc_jou_id){//check jou_id == doc_jou_id
																			?>
																					<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$row->ps_id."/".$row->doc_jou_id."/1"; ?>">
																						<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																					</a>
																			<?php
																				}else{
																			?>
																					<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#" disabled="">PDF</button>
																			<?php
																				}// if check paper
																			}
																			if(isset($row->ppt_ps_id)){//check variable is null
																				if($row->ps_id == $row->ppt_ps_id){//check ps_id == ppt_ps_id
																			?>
																					<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_ppt/".$row->ps_id;?>">
																						<button type="button" class="btn btn-social btn-google" data-toggle="modal" data-target="#">PPT</button>
																					</a>
																			<?php
																				}else{
																			?>
																				<button type="button" class="btn btn-social btn-google" data-toggle="modal" data-target="#" disabled="">PPT</button>
																			<?php
																				} //if check ppt
																			}
																			?>
																			</center>
																		</td>
																		</tr>
															<?php
																}
															}else{
																?>

															<?php }
															?>

														</tbody>
													</table> <!-- end table 1 -->
												</div>
											</div>
										</div> <!-- end tab 1 -->

<!-- start panel -->
											<script type="text/javascript">
												//function AUTO Datatable
												$(document).ready(function() {
													var example1-tab2-dt = $("#example1-tab2-dt").DataTable({
														"language": {
															"lengthMenu": "_MENU_",
															"zeroRecords": "<center>ไม่พบรายการ<center>",
															"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
															"infoEmpty": "ไม่พบรายการ",
															"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
															"paginate": {
																"next": "ถัดไป",
																"previous": "ย้อนกลับ"
															},
															"searchPlaceholder": "Search..."
														},
														"createdRow": function (row, data, index) {
															$.each(row,function(index) {
																$(row).addClass('tr_table');
															});
														}
													});
												});
											</script><!-- end script -->
		<!-- start tab 2 Proceedings --->
										<div class="tab-pane fade" id="example1-tab2">
											<div class="panel panel-bluegray" >
												<div class="panel-heading panel_table_iserl">
													<h2>รายชื่อเอกสารสัมมนา</h2>
													<div class="panel-ctrls"></div>
												</div>
												<div class="panel-body">
		<!-- start table 2 Proceedings --->
													<table  id="example1-tab2-dt" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%" >
														<thead>
														<!--<a href = "<?php //echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_file/"."C1_Defect.pptx"?>"> <button type="button" class="btn btn-inverse" data-toggle="modal" data-target="#">ดาวน์โหลดไฟล์</button></a>-->
															<tr  class="info">
																<th width="5%"><center>ลำดับ</center></th>
																<th width="5"><center>index</center></th>
																<th width="50%"><center>เอกสารประกอบบทความ</center></th>
																<th width="10%"><center>ปีที่พิมพ์</center></th>
																<th width="20%"><center>ผู้เสนอบทความ</center></th>
																<th width="10%"><center>ดาวน์โหลด</center></th>
															</tr>
														</thead>
														<tbody>

														<?php

															if ($rs_pc->num_rows() > 0){
																$i = 0;

																foreach ($rs_pc->result() as $rows){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
																$i++;
																  // $jour = $rows->jtime;
																  // $proc = $rows->pdatetime;
																  //var_dump($jou > $pro);
														?>

																<tr>
																		<td><center><?php echo $i;?></center></td>
																		<td><?php echo htmlspecialchars($rows->pro_index);?></td><!-- show index-->
																		<td><?php echo htmlspecialchars($rows->pro_title);?></td>
																		<td><center><?php
																			if($rows->pro_year == 0 ){
																				echo "N/A";
																				}else
																					echo $rows->pro_year;
																					//echo $rows->pdo_pro_id; ?>
																			</center>
																		</td>
																		<td><?php echo $rows->ps_name;?></td>
																		<td><!-- download-->
																			<center>
																			<?php
																			if(isset($rows->pdo_pro_id)){
																				if($rows->pro_id == $rows->pdo_pro_id){

																			?>
																					<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$rows->ps_id."/".$rows->pdo_pro_id."/2"; ?>">
																						<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																					</a>
																			<?php
																				}else{
																			?>
																					<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#" disabled="">PDF</button>
																			<?php
																				}//check pdf
																			}
																			if(isset($rows->ppt_ps_id)){
																				if($rows->ps_id == $rows->ppt_ps_id){
																			?>
																					<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_ppt/".$rows->ps_id;?>">
																						<button type="button" class="btn btn-social btn-google" data-toggle="modal" data-target="#">PPT</button>
																					</a>
																			<?php
																				}else{
																			?>
																					<button type="button" class="btn btn-social btn-google" data-toggle="modal" data-target="#" disabled="">PPT</button>
																			<?php
																				}//check ppt
																			}
																			?>
																			</center>
																		</td>
																		</tr>
															<?php
																}
															}else{
																?>
															<?php }
															?>
														</tbody>
													</table>
													<!--============================= end tab 1 =============================================-->
												</div>
											</div>
										</div>




							</div><!-- end tab cont -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


<!--======================== end panel 2 ================================-->

<script type="text/javascript">
	$(document).ready(function(){

		var tmp_isTeacher;
		$.post("<?php echo site_url()?>"+"/sam/Preview/check_teacher",{
			//no req.
		}, function(result) {
			var tmp_isTeacher = JSON.parse(result);
			if (tmp_isTeacher == 'true') {
				$('#seminar_preson_not_submit_jou_pro_btn_div').append('<a id="seminar_preson_not_submit_jou_pro_btn" class="btn btn-primary" >ดูรายชื่อนิสิตที่ยังไม่ลงบทความสัมมนาเข้าสู่ระบบ (สำหรับอาจารย์)</a>');
			}
		});


		var seminar_preson_not_submit_jou_pro_table = $("#seminar_preson_not_submit_jou_pro_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});// [END] define seminar session table
		$('#seminar_preson_not_submit_jou_pro_btn_div').on("click", function (e) {
			$.post("<?php echo site_url()?>"+"/sam/Preview/get_preson_not_submit_jou_pro_ajax",{
				ps_year : $('#ps_year').val()
			}, function(result) {
				var data = JSON.parse(result);
				// console.log(data);
				seminar_preson_not_submit_jou_pro_table.clear();
				$.each(data, function(index){
					seminar_preson_not_submit_jou_pro_table.row.add([
						'<center>'+(index+1)+'<center>',
						this.ps_code,
						this.ps_name
					]);
				});
				seminar_preson_not_submit_jou_pro_table.draw();
				$('#seminar_preson_not_submit_jou_pro_modal').modal('show');
			});// [END] show seminar session table data
		});

	});
</script>
<!-------------------------------------------------------------------- end script ----------------------------------------------------------->

<div class="modal fade" id="seminar_preson_not_submit_jou_pro_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
	<div class="modal-dialog" style="width:50%">
		<div class="modal-content">
			<div class="panel panel-default">
			<div class="panel-heading panel_modal_iserl">
				<h2>รายชื่อนิสิตที่ยังไม่ลงบทความสัมมนาเข้าสู่ระบบ</h2>
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
			</div>

			<div class="panel-body">
				<div class="col-md-12">
					<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<h2>ตารางรายชื่อนิสิตที่ยังไม่ลงบทความสัมมนาเข้าสู่ระบบ</h2>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body no-padding">
							<table id="seminar_preson_not_submit_jou_pro_table" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export clickable" cellspacing="0" style="width:100%"><!--table show person don't submit  -->
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="15%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th style='text-align:center;, width="30%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="35%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
									</tr>
								</thead>
								<tbody id="seminar_preson_not_submit_jou_pro_tbody">
								</tbody>
							</table><!-- end table -->
						</div><!-- seminar ranking list panel-body -->
					</div><!-- seminar ranking list panel -->
				</div><!-- seminar ranking list div -->
			</div>

			<div class="modal-footer">
			<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" 
				data-dismiss="modal">ปิด</button>
			</div>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
	$(document).ready(function(){
		$('.dataTable').each(function(index, el) {
			$('.dataTables_filter input').eq(index).attr('placeholder','Search...');
			$('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
			$('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
			$('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		});
	});
</script>
<!-------------------------------------------- END   -------------------------------------------->
