<?php
	/*
		Description for Controller/Model/View : View สำหรับ
		Last Update By : Padon Mungsanti
		Last Update : 09/09/2558
	*/
?>

 <meta charset="utf-8">
  <!--<title>jQuery UI Sortable - Default functionality</title>-->
<script>
$( document ).ready(function() {
	$('#btn-save-edit_feedback').click(function() {
		//alert('delete_btn');
		let feed_send_id = $("#fb_feed_id_edit").val();
		let feed_send_solution = $('textarea#fb_solution_edit').val();
		let feed_send_desc = $('#desc'+feed_send_id).val();
		if(feed_send_solution == ""){
			alert("Insert solution first."); 
		}
		else{
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditAdminFeedback/",
			type: 'post',
			data:{
				id_feedback : feed_send_id,
				solution : feed_send_solution
			},
			success: function(result){
				$("#status"+feed_send_id).html('');
				$("#status"+feed_send_id).append(
												"<center style='color:green; font-weight: bold;'>"
												+"<?php $check = 2; echo 'เสร็จสิ้น';?></center>"
												+"<input id='desc"+feed_send_id+"' type='hidden' value='"+feed_send_desc+"'>"
												+"<input id='solution"+feed_send_id+"' type='hidden' value='"+feed_send_solution+"'>")
				$("#send_to_relocate"+feed_send_id).html('');
				$("#send_to_relocate"+feed_send_id).append(
												"<center><a class='btn btn-info tooltips' onclick='watch_feedback("+feed_send_id+")' title data-original-title='ดูปัญหา'><i class='ti ti-info'></i></a>"
												+"<a class='btn btn-warning tooltips' onclick='edited()' title data-original-title='แก้ไขปัญหา'><i class='ti ti-pencil'></i></a>" 
												+"</center>")
				$('#edit_feedback').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});
	}
	});
});

function watch_feedback(feed_id){
	$('#watch_feedback').modal();
	$("#fb_feed_id").val(feed_id);
	$('input[name="fb_name_watch"][type="text"]').val($("#name"+feed_id).html());
	$("#fb_date_watch").val($("#date"+feed_id).text());
	$("#fb_desc_watch").html($("#desc"+feed_id).val());
	$("#fb_solution_watch").html($("#solution"+feed_id).val());
}

function edit_feedback(feed_id){
	$('#edit_feedback').modal();
	$("#fb_feed_id_edit").val(feed_id);
	$('input[name="fb_name_edit"][type="text"]').val($("#name"+feed_id).html());
	$("#fb_date_edit").val($("#date"+feed_id).text());
	$("#fb_desc_edit").html($("#desc"+feed_id).val());
	$("#fb_solution_edit").html($("#solution"+feed_id).val());
}

function edited(){
	alert("This feedback is already done."); 
}

function notics_succuess_save(){
	////console.log("success");
	 new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลเสร็จสมบูรณ์',
		type: 'success',
		icon: 'ti ti-check',
		styling: 'fontawesome'
	}); 
}
function notics_error(){
new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลผิดพลาด',
		type: 'error',
		icon: 'ti ti-close',
		styling: 'fontawesome'
	}); 
}
</script>

<!-- da content wrap -->
			<!-- da panel widget -->
		<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
				<div class="panel-heading">
				 <b><strong>ปัญหาที่ถูกแจ้งเข้ามาทั้งหมด</strong></b>
					</div>
				<div class="panel-body">
					<!-- table -->
					<div class="form-group">
					<div class="col-md-12">
					<table  id = "datatable" class="table table-striped table-bordered clickable">
						<!-- thead -->
						<thead>
							<tr class="bg-info">
								<th><center><b>ลำดับ</b></center></th>
								<th><center><b>ชื่อปัญหา</b></center></th>
								<th><center><b>วันที่แจ้ง</b></center></th>
								<th><center><b>สถานะ</b></center></th>
								<th><center><b>ดำเนินการ</b></center></th>
							</tr>
						</thead> <!-- End thead -->
						<!-- tbody -->
						<tbody>
							<?php
								$i = 1;
								if(isset($feedback))
									foreach($feedback as $row){
							?>
										<tr>
											<td class='indexcount'><center><?php echo $i; ?></center></td>
											<td id='name<?php echo $row['fb_id']?>'><?php echo $row['fb_name']; ?></td>
											<td id='date<?php echo $row['fb_id']?>'><center><?php echo $row['fb_date']; ?></center></td>
											<td id='status<?php echo $row['fb_id']?>'>
													<?php
														if($row['fb_fbs_id'] == 1){
													?>
														<center style="color:red; font-weight: bold;">
													<?php
															echo $row['fbs_th'];
														}
													?>
														</center>
													<?php
														if($row['fb_fbs_id'] == 2){
													?>
														<center style="color:green; font-weight: bold;">
													<?php
															echo $row['fbs_th'];
														}
													?>
														</center>
												<input id='desc<?php echo $row['fb_id']; ?>' type='hidden' value="<?php echo $row['fb_desc']; ?>">
												<input id='solution<?php echo $row['fb_id']; ?>' type='hidden' value='<?php echo $row['fb_solution']; ?>'>

											</td>
											<td id ='send_to_relocate<?php echo $row['fb_id'] ?>'>
												<center>
												
												<a class="btn btn-info tooltips" onclick="watch_feedback(<?php echo $row['fb_id']; ?>)" title data-original-title="ดูปัญหา"><i class="ti ti-info"></i></a>
												<?php
														if($row['fb_fbs_id'] == 2){
													?>
													<a class="btn btn-warning tooltips" onclick="edited()" title data-original-title="แก้ไขปัญหา"><i class="ti ti-pencil"></i></a>
												<?php
														}else{
													?>
													<a class="btn btn-warning tooltips" onclick="edit_feedback(<?php echo $row['fb_id']; ?>)" title data-original-title="แก้ไขปัญหา"><i class="ti ti-pencil"></i></a>
												
												<?php
														}
													?>
												</center>
											</td>
										</tr>
							<?php
									$i++;
								} ?>
						</tbody> <!-- End tbody -->
					</table> <!-- End table -->
				</div> <!-- End da panel content -->
			</div> <!-- End da panel widget -->
		</div> <!-- End grid 3 center -->
	</div> <!-- End da content area -->

<form >
<div class="modal fade" id="watch_feedback" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<h2 class="modal-title">ดูปัญหา</h2>
			</div>
		
			<div class="modal-body form-horizontal row-border">
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">ชื่อปัญหา  :</label>
						<div class="col-md-7">
						<input id="fb_name_watch" disabled type="text" class="form-control" name="fb_name_watch" >
						<input id="fb_feed_id" type = "hidden" value="">
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">วันที่แจ้งปัญหา  :</label>
						<div class="col-md-7">
							<input id="fb_date_watch" disabled type="date" class="form-control" name="fb_date_watch" >
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">รายละเอียดของปัญหา  :</label>
						<div class="col-md-7">
							<textarea id="fb_desc_watch" rows="auto" col="auto" disabled type="text" class="form-control" name="desc" ></textarea>
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">การแก้ปัญหา  :</label>
						<div class="col-md-7">
							<textarea id="fb_solution_watch" rows="auto" col="auto" disabled type="text" class="form-control" name="solution"></textarea>
						</div>
					</div>
				</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">ปิด</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!--modal -->
</form>
	
<form >
<div class="modal fade" id="edit_feedback" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<h2 class="modal-title">แก้ไขปัญหา</h2>
			</div>
		
			<div class="modal-body form-horizontal row-border">
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">ชื่อปัญหา  :</label>
						<div class="col-md-7">
						<input id="fb_name_edit" disabled type="text" class="form-control" name="fb_name_edit" >
						<input id="fb_feed_id_edit" type = "hidden" value="">
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">วันที่แจ้งปัญหา  :</label>
						<div class="col-md-7">
							<input id="fb_date_edit" disabled type="date" class="form-control" name="fb_date_edit" >
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">รายละเอียดของปัญหา  :</label>
						<div class="col-md-7">
							<textarea id="fb_desc_edit" rows="auto" col="auto"  disabled type="text" class="form-control" name="desc" ></textarea>
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">การแก้ปัญหา  :</label>
						<div class="col-md-7">
							<textarea id="fb_solution_edit" rows="auto" col="auto" class="form-control" name="solution"></textarea>
						</div>
					</div>
				</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btn-save-edit_feedback">ยืนยัน</button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn pull-left" data-dismiss="modal">ยกเลิก</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!--modal -->
</form>

