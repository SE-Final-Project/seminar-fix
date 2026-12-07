<?php
	/*
		Description for Controller/Model/View : View temp                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                late and design
		Last Update By : manatsawin sangon and pitcha kamlangdee
		Last Update : 9/11/2560
	*/
?>

<html>
<head>
	<link type="text/css" href="<?php echo base_url();?>application/views/sas/sas_css.css" rel="stylesheet">
	<script src="<?php echo base_url();?>application/views/sas/sweetalert.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>application/views/sas/sweetalert.css">
	<div class="panel" data-widget='{"draggable": "false"}'>
</head>
<style>
	h4{
		color: black;

	}
	.ta{

	color: black;
	}
</style>
<script>
$( document ).ready(function() {

	$('#btn-save-create-add').click(function() {
		//alert('save_btn');
		var count;
			$('.index').each(function(index){
				count = index++;
			});
		count+= 2;
		//alert(count);
		var name_psp = $("#psp_type").val();
		if(name_psp ==''){
			alert("No value PSP name");

		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertPspType",
				type: "post",
				data: {
					psp_name : name_psp,
					count : count
				},
				success: function(result){
					var data_psp = JSON.parse(result);
					psp_type_name = data_psp.psp_names;
					psp_type_id = data_psp.psp_id;
					$('#table_pro').append(
											"<tr id='sort"+psp_type_id+"'>"
														+"<td id='setfont' class='index'></td>"
														+"<td id='psp"+psp_type_id+"'>"+"<center>"+"<span id='send_edit"+psp_type_id+"' value='"+psp_type_name+"'>"+psp_type_name+"</span>"+"<center>"+"</td>"
														+"<td class='da-icon-column'>"
														+"<center>"+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล ' onclick='EditPsp("+psp_type_id+")'><i class='ti ti-pencil'></i></button>"
														+" "
														+"<button class='btn btn-danger tooltips' title='คลิกเพื่อลบข้อมูล'  onclick='DeletePsp("+psp_type_id+")'><i class='ti ti-close'></i></button>"
														+"</center>"
														+"</td>"
															+"</tr>");
					rerow();
					$('#psp_type').val('');
					$('#psp_add').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}

	});

	$('#btn-save-delete_language').click(function() {
		//alert('delete_btn');
		let id = $('input[name="psp_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeletePspType",
			type: "post",
			data:{
				idpsp : id
			},
			success:function(result){
					$("#sort"+id).remove();
					rerow();
					$('#delete_psp').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}

		});


	});
	$('#btn-save_edit').click(function() {
		//alert('delete_btn');
		let  e_psp = $('input[name="e_psp"][type="text"]').val();
		let id = $('input[name="psp_name_ed"][type="hidden"]').val();
		 //var id_phase = $("id_phase_all option:selected").val();

		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditPspType",
			type: 'post',
			data:{
				e_psp : e_psp,
				idpsp : id,
				//id_phase_all : id_phase


			},
			success: function(result){
				$("#send_edit"+id).html(e_psp);
				$('#edit_PspType').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},

	});

});
	});
	function rerow(){
	$('.index').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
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

function create_psp_button(){
	$('#psp_add').modal();
}
function DeletePsp(id){
	$('#delete_psp').modal();
	$('input[name="psp_name_del"][type="hidden"]').val(id);
}

function EditPsp(id){
	$('#edit_PspType').modal();
	$('input[name="e_psp"][type="text"]').val($("#send_edit"+id).html());
	$('input[name="psp_name_ed"][type="hidden"]').val(id);
}
</script>
<body>
		<div class="panel panel-info" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading" >
				<h2>การจัดการ PSP</h2>
			</div><br>
				<div class="form-group">
					<div class = "col-md-12">
						<button type = "button" class="btn btn-info tooltips" style="float:left;" onclick="create_psp_button()" title = "คลิกเพื่อเพิ่มข้อมูล">
							<i class="ti ti-plus"> เพิ่ม PSP</i>
						</button>
					</div>
				</div><br>
					<div class="form-group">
						<div class="col-md-12">
							<center>
								<thead>
									<table class="table table-striped table-bordered clickable" cellspacing="0" width="100%" >
										<tr>
											<th style="text-align:center;  " class = "ta";>ลำดับ</th>
											<th style="text-align:center;  " class = "ta"; >ชื่อ PSP</th>
											<th style="text-align:center;  " class = "ta"; >จัดการ PSP</th>
										</tr>
								</thead>
								<tbody id="table_pro">
											<?php
												$i = 1;
													foreach($psp as $index => $row){
											?>
												<tr id="sort<?php echo $row->pspt_id;?>">
													<td class='index'><center><?php echo $i;?></center></td>
													<td id="psp<?php echo $row->pspt_id;?>"><center>
														<span id ="send_edit<?php echo $row->pspt_id;?>"
														value ="<?php echo $row->pspt_name;?>"><?php echo $row->pspt_name;?></center></td>
													<td>
														<center>
															<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล"
																onclick="EditPsp(<?php echo $row->pspt_id;?>)"><i class="ti ti-pencil"></i></button>
															<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล"
																onclick="DeletePsp(<?php echo $row->pspt_id; ?>)"><i class="ti ti-close"></i></button>
														</center>
													</td>
												</tr>
													<?php
														$i++;
															}
													?>
										</tbody>

									</table>
							</center>
						</div>

							</div>
					</div>
				<?php
		/*
			Last version : Manatsawin Sangon
			Last Update : 13/09/2560
		*/
	?>
	<!-- Modal create Psp-->
	<form class="form-horizontal">
		<div class="modal fade"  id="psp_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
							<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>">เพิ่ม PSP</strong></b>
					</div>

						<div class="modal-body">
							<div class="form-group">
								<label for="inputPassword" class="col-md-3 control-label">ชื่อ PSP:</label>
									<div class="col-md-8">
										<input id="psp_type" type="text" name="psp_name" class="form-control" required placeholder="ใส่ชื่อภาษาโปรแกรม">
									</div>
							</div>
						</div>
					<div class="modal-footer">
						<div class="col-md-2">
							<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
						</div>
							<div class="col-md-10">
								<button type ="button" class="btn btn-success"  id="btn-save-create-add">บันทึก</button>
							</div>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>
		</form>
	<?php
		/*
			Last version : pitcha kamlangdee
			Last Update : 9/11/2560
		*/
	?>
	<!--    modal delete_Psp   -->
		<div class="modal fade" id="delete_psp" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h2 class="modal-title">Delect Psp</h2>
					</div>
						<div class="modal-body">
							<div class="form-group">
								<label for="inputPassword" class="col-md-12 control-label">คุณแน่ใจจะลบข้อมูล
									<input id="language_id_del" type="hidden" name="psp_name_del" value="">
								</label>
							</div>
						</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-success" id="btn-save-delete_language">บันทึก</button>
								<button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
							</div>
				</div>
			</div>
		</div>
		<!-- modal edit_Psp -->
		<form  class="form-horizontal" >
				<div class="modal fade" id="edit_PspType" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header bg-info">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
								<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>"> แก้ไขข้อมูล</strong></b>
							</div>
									<div class="modal-body">
										<div class="form-group">
											<label for="inputPassword" class="col-md-6 control-label">ชื่อ PSP :</label>
											<div class="col-md-6">
													<input type="text" style='font-weight:normal;' required  class="form-control" id="e_psp" name="e_psp">
													<input id="psp_name_ed" type="hidden" name="psp_name_ed" value="">

											</div>
										</div>
										<!--<div class="col-md-8">
											<label for="inputPassword" class="col-md-6 control-label">เลือก Phase :</label>

											<select  >
											<option value = "" >กรุณาเลือก Phase</option>
												<?php foreach($phase as $dd){ ?>
													<option value="<?php echo $dd->pphs_phs_id ; ?>"><?php echo $dd->pphs_seq; ?></option>
												<?php } ?>
											</select>
										</div> -->


									</div>
								<div class="modal-footer">
									<div class="col-md-2">
									<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
									</div>
									<div class="col-md-10">
										<button type="button" class="btn btn-success" id="btn-save_edit">บันทึก</button>
									</div>
								</div>
						</div><!-- /.modal-content -->
					</div><!-- /.modal-dialog -->
				</div>
	</form>
</body>
</html>
