<!--
/*
* v_admin_real_size
* Select RealSize
* @Input RealSize
* @Output Name RealSize in Table
* @author Jaruwan Boonsri
* @Create Date 2560-11-16
*/
-->	
  
 <script type="text/javascript">

$( document ).ready(function() {
	$('#btn-save-create__real').click(function() {
		// alert('save_btn');
		var count;
			$('.indexcount').each(function(index){
				count = index++;
			});
		count+= 2;
		//alert(count);
		var name_rs = $("#rs_name").val();
		if(name_rs==''){ 
			//alert("No value realsize name");
			notics_error();
		}else{
			$.ajax({
					url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertRealSize",
					type: "post",
					data: {
						rs_name : $('#rs_name').val()
					},
					success: function(result){
						
						var data = JSON.parse(result);
						id = data.real_size_id;
						name = data.rs_name;
						$('#rs_table').append(
									"<tr id='rs_row"+id+"'>"
										+"<td class='indexcount'><center></center></td>"
										+"<td id='name"+id+"'>"+name+"</td>"
										+"<td>"
											+"<center>"
												+"<button class='btn btn-warning' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='UpdateRealSize("+id+")'><i class='ti ti-pencil'></i></button> "
												+"<button class='btn btn-danger' title='คลิกเพื่อลบข้อมูล'  onclick='DeleteRealSize("+id+")'><i class='ti ti-close'></i></button> "
											+"</center>"
										+"</td>"
									+"</tr>"
							);
						rerow();
						$('#rs_name').val('');
						$('#myModol_real_size').modal('toggle');
						notics_succuess_save();
					},
					error: function(){
						notics_error();
					}
				});
		}
		
	});
	$('#btn-save-edit_real').click(function() {
		//alert('delete_btn');
		let rs_id = $("#rs_id_update").val();
		let rs_name = $('input[name="name_update"][type="text"]').val();
		//alert(id+""+pg_name);
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditRealSize/",
			type: 'post',
			data:{
				real_name : rs_name,
				real_size_id : rs_id
			},
			success: function(result){
				$("#name"+rs_id).html(rs_name);
				$('#myModal_edit').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});
	});
	$('#btn-save-delete_pro').click(function() {
		//alert('delete_btn');
		let rs_id = $('input[name="rs_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeleteRealSize",
			type: "post",
			data:{
				real_size_id : rs_id
			},
			success:function(result){
					
					$("#rs_row"+rs_id).remove();
					rerow();
					$('#myModal_delete').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
		});
	});
});
	
function rerow(){
	$('.indexcount').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});
}
function create_real_button(){
	$('#myModol_real_size').modal();
}
function DeleteRealSize(rs_id){
	$('#myModal_delete').modal();
	$('input[name="rs_name_del"][type="hidden"]').val(rs_id);
}	
function UpdateRealSize(rs_id){
	$('#myModal_edit').modal();
	$('input[name="name_update"][type="text"]').val($("#name"+rs_id).html());
	$("#rs_id_update").val(rs_id);
	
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
function insert_realSize(){
		if(validate_form('frm_add')){
			create_real_button();
		}
		else{
			document.getElementById("rs_name").focus();
			swal({
					title: "กรุณากรอกใหม่",
					text: "",
					type: "warning",
					showCancelButton: false,
					confirmButtonClass: "btn-primary",
					confirmButtonText: "ตกลง",
					closeOnConfirm: true
		});
		}
	}
</script>
  
<div class="panel panel-blue" data-widget='{"draggable": "false"}'>
	<div class="panel-heading">
		<b>ขนาดทั้งหมด</b>
	</div>
	
			<div class="panel-body" style=" border: 1px solid #fafafa;">
				<button data-toggle="modal" onclick="create_real_button()" class="btn btn-lg btn-primary tooltips" data-project-type="1" style="float:lift;" title = "คลิกเพื่อเพิ่มข้อมูล"> 
					<i class="ti ti-plus">เพิ่มขนาด</i>
				</button><br><br>
						
					<!-- table -->
					<table  class="table table-striped table-bordered clickable">
						<!-- thead -->
						<thead>
							<tr>
								<th><center><b>ลำดับ</b></center></th>
								<th><center><b>ชื่อขนาด</b></center></th>
								<th><center><b>การจัดการ</b></center></th>
							</tr>
						</thead> <!-- End thead -->
						<!-- tbody -->
						<tbody id="rs_table">
							<?php
								//ตั้งค่าเริ่มต้นของ i
								$i = 1;
								if(isset($obj))
									foreach($obj as $index => $row){
							?>
										<tr id="rs_row<?php echo $row['rs_id']; ?>">
											<td class='indexcount'><center><?php echo $i; ?></center></td>
											<td id='name<?php echo $row['rs_id']; ?>'><?php echo $row['rs_name']; ?></td>
											<td>
												<center>
													<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล"  onclick="UpdateRealSize(<?php echo $row['rs_id']; ?>)">
														<i class="ti ti-pencil"></i>
													</button>
													<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล" onclick="DeleteRealSize(<?php echo $row['rs_id']; ?>)">
														<i class="ti ti-close"></i>
													</button>
												</center>
											</td>
										</tr>
							<?php 
									$i++;
								} ?>
						</tbody> <!-- End tbody -->
					</table> <!-- End table -->
			</div> 
</div> 

<!-- Modal create real size -->	
	<form>
		<div class="modal fade" id="myModol_real_size"  role="dialog" aria-labelledby="myModalLabel"  style="display: none;">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">สร้างขนาด</h2>
					</div>
					<div class="modal-body form-horizontal row-border">
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชื่อขนาด</label>
							<div class="col-md-8" >
								<input id="rs_name" name="rs_name_create" type="text" placeholder="ชื่อขนาด" class="form-control">
								<input type="hidden" id="rs_id" name="rs_id" value="1">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-success" id="btn-save-create__real" > <?php echo $this->config->item('txt_save');?></button>
				
						<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;"> <?php echo $this->config->item('txt_cancel');?></button>
					</div>	
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!--modal -->	
	</form>
	

<!-- Modal Update real size -->
<div class="modal fade" id="myModal_edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">แก้ไขขนาด</h2>
			</div>
			<div class="modal-body">
				<div class= "form-group">
					<label class="col-md-3 control-label">ชื่อขนาด</label>
					<div class="col-md-6">
						<input id="name_update" type="text" name="name_update" class="form-control">
						<input id="rs_id_update" type="hidden" name="rs_name_update" value="">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btn-save-edit_real" > <?php echo $this->config->item('txt_save');?></button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;"> <?php echo $this->config->item('txt_cancel');?></button>
			</div> <!-- panel-footer -->
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Modal Delete real size -->
<div class="modal fade" id="myModal_delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true " style="display: none;">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">ลบขนาด</h2>
			</div>
			<div class="modal-body" align="center">
				<label><center>คุณแน่ใจที่จะลบขนาดนี้?</center>
					<input id="rs_id_del" type="hidden" name="rs_name_del" value="">
				</label>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btn-save-delete_pro"> <?php echo $this->config->item('txt_save');?></button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;"> <?php echo $this->config->item('txt_cancel');?></button>
			</div> <!-- panel-footer -->
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->