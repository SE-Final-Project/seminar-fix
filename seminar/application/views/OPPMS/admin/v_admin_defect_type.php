<?php
	/*
		Description for Controller/Model/View : View สำหรับแสดง Defect Type
		Last Update By : Manatsawin Sangon
		Last Update : 01/10/2560
	*/
?>
<script type="text/javascript">
</script>
<script>
$( document ).ready(function() {
	$('#btn-save-create-defect').click(function() {
		//alert('save_btn');
			var count;
				$('.indexcount').each(function(index){
					count = index++;
	});
		count+= 2;
		//alert(count);
		var number_df = $("#df_num").val();
		var name_df = $("#df_name").val();
		var name_des = $("#df_des").val();
			if(number_df ==''){ 
				notics_alert();
			}
			else if(name_df == ''){
				alert("No value in input type!!")
			}
			else if(name_des == ''){
				alert("No value in inputarea")
			}else{
					$.ajax({
						url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertDefectType",
						type: "post",
						data: {
								dft_number : number_df,
								dft_name : name_df,
								dft_desc : name_des,
								dft_seq : count
							},
								success: function(result){
									var data = JSON.parse(result);
									id = data.Defectid;
										$('#table_dft').append(
											"<tr id='dft_row"+id+"'>"
											+"<td class='indexcount'><center></center></td>"
											+"<td id ='number"+id+"'>"+$('#df_num').val()+"</td>"
											+"<td id ='name"+id+"'>"+$('#df_name').val()+"</td>"
											+"<td id ='desc"+id+"'>"+$('#df_des').val()+"</td>"
											+"<td>"
											+"<center>"
												+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='Updatedefect("+id+")'><i class='ti ti-pencil'></i></button>"
												+" "
												+"<button class='btn btn-danger tooltips'  title='คลิกเพื่อลบข้อมูล'  onclick='Deletedefect("+id+")'><i class='ti ti-close'></i></button>"
												+"</center>"
											+"</td>"
										+"</tr>"
									);
							rerow();
							$('#df_num').val('');
							$('#df_name').val('');
							$('#df_des').val('');
							//$('#insert_df').modal('toggle');
							notics_succuess_save();
						},
						error: function(){
							notics_error();
						}
					});
				}
				
			});
	
	$('#btn-save-delete_defect').click(function() {
		//alert('delete_btn');
		let dft_id_send = $('input[name="dft_name_delete"][type="hidden"]').val();
		//alert(dft_id_send);
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeleteDefectType",
			type: "post",
			data:{
				dft_id : dft_id_send
			},
			success:function(result){
				$("#dft_row"+ dft_id_send).remove();
			rerow();
				$('#delete_defect').modal('toggle');
				notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
		});
	});
	$('#btn-save-edit_defect').click(function() {
		let dft_id = $('input[name="dft_edit_id"][type="hidden"]').val();
		//alert(dft_id);
		let dft_number = $("#df_num_edit").val();
		let dft_name = $("#df_name_edit").val();
		let dft_des = $("#df_des_edit").val();
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditDefectType/",
			type: 'post',
			data:{
				dft_name : dft_name,
				dft_number : dft_number,
				dft_desc : dft_des,
				dft_id : dft_id
			},
			success: function(result){

				$("#name"+dft_id).html(dft_name);
				$("#number"+dft_id).html(dft_number);
				$("#desc"+dft_id).html(dft_des);
				$('#edit_defect').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});	
	});
});
function create_defect_button(){
	$('#insert_df').modal();
}
function rerow(){
	$('.indexcount').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});	
}
function Deletedefect(dft_id){
	//alert(dft_id);
	$('#delete_defect').modal();
	$("#dft_delete").val(dft_id);
}
function Updatedefect(dft_id){	
	$('#edit_defect').modal();
	$('input[name="dft_edit_id"][type="hidden"]').val(dft_id);
	$("#df_num_edit").val($("#number"+dft_id).html());
	$("#df_name_edit").val($("#name"+dft_id).html());
	$("#df_des_edit").val($("#desc"+dft_id).html());
	$('input[name="dft_id_edit"][type="hidden"]').val(dft_id);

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
function notics_alert(){
new PNotify({title: 'New Thing',
		title: 'ALERT',
		text: 'No value in input type!!',
		type: 'error',
		icon: 'ti ti-close',
		styling: 'fontawesome'
	}); 
}

</script>
<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
      style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" id = "panel1">
		<div class="panel-heading" >
			
			<b style="font-size: 18px"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;เพิ่มประเภทของข้อผิดพลาด</b>
			
			<div class="panel-ctrls button-icon" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}" ></div>	
		</div><br>
		<form>
		<div class="panel-body">
		
			<div class = "form-horizontal">
				<div class="form-group">
					<label class="col-sm-1 control-label">รหัสข้อผิดพลาด</label>
						<div class="col-sm-5">
							<input class="form-control" id = "df_num" type="number" name="name_disease_th" step = "10" min = "0" placeholder="ใส่รหัส Defect type">
						</div>
							<label class="col-sm-1 control-label">ชื่อข้อผิดพลาด</label>
						<div class="col-sm-5">
								<input class="form-control" id = "df_name" type="text" name="name_disease_eng" placeholder="ใส่ชื่อชนิดของ Defect">
						</div>
						</div>
							<div class="form-group">
								<label for="inputPassword" class="col-md-1 control-label">รายละเอียด</label>
									<div class="col-md-5">
										<textarea style='font-weight:normal;' required  id = "df_des" class="form-control"  name="name_disease_th" placeholder="ใส่รายละเอียดเกี่ยวกับ Defect ที่เกิดขึ้น"></textarea>
									</div>
							</div>
			</div>
		</div>
		<div class="panel-footer">
			<div class="col-sm-12 col-sm-offset-0">
				<div class="btn-toolbar">
					<button class="<?php echo $this->config->item('cls_cancel');?> btn" type="clear">เคลียข้อมูล</button>
						<button type="button" class="btn btn-success btn pull-right" id="btn-save-create-defect">ยืนยัน</button>
				</div>
			</div>
		</div>
</form></div>
<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static=""
      style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading" >
			<i class="fa fa-database">
				&nbsp;&nbsp;<b style="font-size: 18px">ข้อมูลประเภทข้อผิดพลาด</b>
			</i>
			
		</div>
			<table class="table table-striped table-bordered clickable">
				<thead>
					<tr>
						<th style="text-align:center;"><b>ลำดับ</b></th>
						<th style="text-align:center;"><b>ชนิด</b></th>
						<th style="text-align:center;"><b>ชื่อ</b></th>
						<th style="text-align:center;"><b>คำอธิบาย</b></th>
						<th style="text-align:center;"><b>ดำเนินการ</b></th>
					</tr>
				</thead>
						<tbody id="table_dft">
							<?php
								$i = 1;
									if(isset($obj))
										foreach($obj as $index => $row){ ?>
											<tr id="dft_row<?php echo $row['dft_id']; ?>">
												<td class='indexcount'><center><?php echo $i; ?></center></td>
												<td id = 'number<?php echo $row['dft_id'];?>'><?php echo $row['dft_number']; ?></td>
												<td id = 'name<?php echo $row['dft_id'];?>'><?php echo $row['dft_name']; ?></td>
												<td id = 'desc<?php echo $row['dft_id'];?>'><?php echo $row['dft_desc']; ?></td>
												<td>											
													<center>
														<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick="Updatedefect(<?php echo $row['dft_id']; ?>)">
														<i class="ti ti-pencil"></i>
														</button>
														<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล"  onclick="Deletedefect(<?php echo $row['dft_id']; ?>)">
														<i class="ti ti-close"></i>
														</button>
													</center>
												</td>
											</tr>
										<?php
											$i++; }
											--$i;
									?>
						</tbody>	
					</table><br>
					<div class="panel-footer" >
			</div>	
		</div>
		
<!-- ======= Start modal create defect type ======= -->
<div class="modal fade" id="insert_df" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">สร้างประเภทของข้อผิดพลาด</h2>
			</div>
	<!-- modal body-->
				<div class="modal-body">
					<div class = "form-horizontal">
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">รหัสข้อผิดพลาด</label>
							<div class="col-md-8">
								<input class="form-control" id = "df_num" type="number" name="name_disease_th" step = "10" min = "0" placeholder="ใส่รหัส Defect type">
							</div>
						</div><br>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชื่อข้อผิดพลาด</label>
							<div class="col-md-8">
								<input class="form-control" id = "df_name" type="text" name="name_disease_eng" placeholder="ใส่ชื่อชนิดของ Defect">
							</div>
						</div><br>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">รายละเอียด</label>
							<div class="col-md-8">
								<textarea style='font-weight:normal;' required  id = "df_des" class="form-control"  name="name_disease_th" placeholder="ใส่รายละเอียดเกี่ยวกับ Defect ที่เกิดขึ้น"></textarea>
							</div>
						</div>
					</div>
				</div><!-- end modal body-->
				<div class="modal-footer">
					<div class="col-md-2">
						<button class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
					</div>
					<div class="col-md-10">
						<button type="button" class="btn btn-success" id="btn-save-create-defect">ยืนยัน</button>
					</div>
				</div>
		</div><!-- end modal content-->
	</div>
</div><!-- ======= End modal create defect type ======= -->
<!-- ======= Start modal delete defect type ======= -->
<div class="modal fade" id="delete_defect" role="dialog">
	<div class="modal-dialog">
	<!-- modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">ลบประเภทของข้อผิดพลาด</h2>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="inputPassword" class="col-md-12 control-label"><center>คุณแน่ใจหรือว่าจะลบ</center>
					<input id="dft_delete" type="hidden" name="dft_name_delete" value=""></label>
				</div>
			</div>
			<div class="modal-footer">
				<div class="col-md-2">
					<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
				</div>
				<div class="col-md-10">	
					<button type="button" class="btn btn-success" id="btn-save-delete_defect">ยืนยัน</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ======= End modal delete defect type ======= -->
<!-- ======= Start modal edit defect type ======= -->
<div class="modal fade" id="edit_defect" role="dialog">
	<div class="modal-dialog">
	<!-- modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info"><!-- modal header-->
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">สร้างประเภทของข้อผิดพลาด(แก้ไข)</h2>
			</div><!-- end modal header-->
				<div class="modal-body"><!-- modal body-->
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">ประเภทของข้อผิดพลาด</label>
						<div class="col-md-8">
							<input class="form-control" id = "df_num_edit" type="number" name="dft_number_edit" step = "10" min = "0" placeholder="ใส่รหัส Defect type">
							<input type="hidden" id = "dft_edit_id" name="dft_edit_id" >
						</div>
					</div><br>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">ชื่อข้อผิดพลาด</label>
						<div class="col-md-8">
							<input class="form-control" id = "df_name_edit" type="text" name="dft_name_edit" placeholder="ใส่ชื่อชนิดของ Defect">
						</div>
					</div><br>
					<div class="form-group">
						<label for="inputPassword" class="col-md-4 control-label">รายละเอียด</label>
						<div class="col-md-8">
							<textarea style='font-weight:normal;' required  id = "df_des_edit" class="form-control"  name="dft_des_edit" placeholder="ใส่รายละเอียดเกี่ยวกับ Defect ที่เกิดขึ้น"></textarea>
						</div>
					</div><br>
				</div><!-- end modal body-->
				<div class="modal-footer"><!-- modal footer-->
					<div class="col-md-2">
						<button class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
					</div>
					<div class="col-md-10">
						<button type="button" class="btn btn-success" id="btn-save-edit_defect">ยืนยัน</button>
					</div>
				</div><!-- end modal footer-->
			</div><!-- end modal content-->
		</div>
	</div><!-- End modal edit defect type -->
