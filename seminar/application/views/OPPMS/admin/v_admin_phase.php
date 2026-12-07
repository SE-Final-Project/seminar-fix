<head>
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
</head>

<?php
	/*
		Description for Controller/Model/View : View สำหรับแสดงเฟสทั้งหมด
		Last Update By : Padon Mungsanti
		Last Update : 09/09/2558
	*/
?>

 
<script>
$( document ).ready(function() {

	$('#btn-save-create_phs').click(function() {
		//alert('save_btn');
		var count;
			$('.indexcount').each(function(index){
				count = index++;
			});
		count+= 2;
		//alert(count);
		var name_phs = $("#phs_name").val();
			alert(name_phs);
		if(name_phs==''){
			alert("No value phase name");
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertPhase",
				type: "post",
				data: {
					phase_name :name_phs,
					phase_seq : count
				},
				success: function(result){
					var data = JSON.parse(result);
					id = data.phase_id;
					$('#phs_table').append(
								"<tr id='phs_row"+id+"'>"
									+"<td class='indexcount'><center></center></td>"
									+"<td id='name"+id+"'>"+$('#phs_name').val()+"</td>"
									+"<td>"
										+"<center>"
											+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='UpdatePhase("+id+")'><i class='ti ti-pencil'></i></button>"+" "
											+"<button class='btn btn-danger tooltips'  title='คลิกเพื่อลบข้อมูล'  onclick='DeletePhase("+id+")'><i class='ti ti-close'></i></button>"
										+"</center>"
									+"</td>"
								+"</tr>"
							);
					rerow();
					$('#phs_name').val('');
					$('#insert_phase').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}

	});

	$('#btn-save-delete_phs').click(function() {
		//alert('delete_btn');
		let phs_id = $('input[name="phs_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeletePhase",
			type: "post",
			data:{
				phase_id : phs_id
			},
			success:function(result){

					$("#phs_row"+phs_id).remove();
					rerow();
					$('#delete_phase').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
		});


	});


	$('#btn-save-edit_phs').click(function() {
		//alert('delete_btn');
		let phs_id = $('input[name="phs_id_edit"][type="hidden"]').val();
    alert(phs_id);
		let phs_name = $('input[name="phs_name_edit"][type="text"]').val();
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditPhase/",
			type: 'post',
			data:{
				phs_name : phs_name,
				phs_id : phs_id
			},
			success: function(result){
				$("#name"+phs_id).html(phs_name);
				$('#edit_phase').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});





	});
});
function create_phase_button(){
	$('#insert_phase').modal();
}
function rerow(){
	$('.indexcount').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});
}
function DeletePhase(phs_id){
	$('#delete_phase').modal();
	$('input[name="phs_name_del"][type="hidden"]').val(phs_id);
}
function UpdatePhase(phs_id){
	$('#edit_phase').modal();

	$('input[name="phs_id_edit"][type="hidden"]').val(phs_id);
	$('input[name="phs_name_edit"][type="text"]').val($("#name"+phs_id).text());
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
<style>
.modal-dialog{
   position: absolute;
   left: 50%;
   /* now you must set a margin left under zero - value is a half width your window */
   margin-left: -312px;
   /* this same situation is with height - example */
   height: 500px;
   top: 50%;
   margin-top: -250px;
}
</style>
<div class="row">
		<div class="col-md-12">
			<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
				<div class="panel-heading">
					<font size = 5>เฟสทั้งหมด</font>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<button class="btn btn-lg btn-primary tooltips" style="float:left;" onclick="create_phase_button()" title = "คลิกเพื่อเพิ่มข้อมูล">
							<i class="ti ti-plus">
								เพิ่มเฟส
							</i>
						</button>
					</div>
					<br>
					<table class="table table-striped table-bordered m-n" cellspacing="0">
						<thead>
							<tr class="info">
								<th><center>ลำดับ</center></th>
								<th><center>ชื่อเฟส</center></th>
								<th><center>การจัดการ</center></th>
							</tr>
						</thead>
						<tbody id="phs_table">
							<?php
								$i = 1;
								if(isset($phase))
									foreach($phase as $index => $row){
							?>
										<tr  id="phs_row <?php echo $row['phs_id']; ?>">
											<td  class='indexcount'><center><?php echo $i; ?></center></td>
											<td id='name<?php echo $row['phs_id']; ?>'><?php echo $row['phs_name']; ?></td>
											<td>
												<center>
												<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick="UpdatePhase(<?php echo $row['phs_id']; ?>)"><i class="ti ti-pencil"></i>
												</button>
												<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล" onclick="DeletePhase(<?php echo $row['phs_id']; ?>)"><i class="ti ti-close"></i>
												</button>
												</center>
											</td>
										</tr>
							<?php
									$i++;
								} ?>

						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

<!-- Modal create phase -->
<div class="modal fade" id="insert_phase" role="dialog">
	<div class="modal-dialog">

	<!-- Modal content-->
	<div class="modal-content">
		<div class="modal-header bg-info">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h2 class="modal-title">เพิ่มเฟส</h2>
		</div>
		<div class="modal-body">
			<div class="form-group">
				<label for="inputPassword" class="col-md-3 control-label">ชื่อเฟส</label>
				<div class="col-md-8">
					<input id="phs_name" type="text" name="phs_name_create" class="form-control" required>
					<input id="phs_id" type="hidden">
				</div>
			</div>
		</div>
		<div class="modal-footer">
		<div class="col-md-2">
			<button class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
			</div>
			<div class="col-md-10">
			<button type="button" class="btn btn-success" id="btn-save-create_phs">ยืนยัน</button>
			</div>
		</div>
	</div>

	</div>
</div>
<!-- End modal create phase -->

<!-- Modal edit phase -->
<div class="modal fade" id="edit_phase" role="dialog">
	<div class="modal-dialog">

	<!-- Modal content-->
	<div class="modal-content">
		<div class="modal-header bg-info">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h2 class="modal-title">แก้ไขเฟส</h2>
		</div>
		<div class="modal-body">
			<div class="form-group">
				<label for="inputPassword" class="col-md-3 control-label">ชื่อเฟส</label>
				<div class="col-md-8">
					<input id="phs_name_edit" type="text" name="phs_name_edit" class="form-control" >
					<input id="phs_id_edit" type="hidden" name="phs_id_edit" value="">
				</div>
			</div>
		</div>
		<div class="modal-footer">
		<div class="col-md-2">
			<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
			</div>
		<div class="col-md-10">
			<button type="button" class="btn btn-success" id="btn-save-edit_phs">ยืนยัน</button>
			</div>
		</div>
	</div>

	</div>
</div>
<!-- End modal edit phase -->

<!-- Modal delete phase -->
<div class="modal fade" id="delete_phase" role="dialog">
	<div class="modal-dialog">

	<!-- Modal content-->
	<div class="modal-content">
		<div class="modal-header bg-info">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h2 class="modal-title">ลบเฟส</h2>
		</div>
		<div class="modal-body">
			<div class="form-group">
				<label for="inputPassword" class="col-md-12 control-label">คุณแน่ใจจะลบเฟส
				<input id="phs_id_del" type="hidden" name="phs_name_del" value="">
				</label>

			</div>
		</div>
		<div class="modal-footer">
		<div class="col-md-2">
			<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
			</div>
			<div class="col-md-10">
			<button type="button" class="btn btn-success" id="btn-save-delete_phs">ยืนยัน</button>
			</div>
		</div>
	</div>

	</div>
</div>
<!-- End modal delete phase -->
