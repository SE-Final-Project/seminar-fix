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
<style>
	{
		width: 100%;
	}
	#setfont{
			width: 25%;
            text-align: center;
    }
	.check_data{
		display: none;
    }
    .shoe_data{   
        display: block;
    }   
</style>

<!-- Main page group -->
<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
    <!-- Content Area -->
    <div id="da-content-area">
		<div class="grid_4" >
			<div class="panel-heading">
				<b><strong>จัดการกลุ่มงาน</strong></b>
			</div>
			<div class="panel-body">	
				<div class="form-group">
					<button class="btn btn-primary tooltips" style="float:left;" onclick="create_group_button()" title = "คลิกเพื่อเพิ่มข้อมูล">
						<i class="ti ti-plus">
							เพิ่มกลุ่ม
						</i> 
					</button>
				</div>
				<br>
				<div class="form-group">
					<table class="table table-striped table-bordered clickable">
						<thead>
							<tr class="bg-info">
								<th style="text-align:center;">ลำดับ</th>
								<th style="text-align:center;">ชื่อกลุ่ม</th>
								<th style="text-align:center;">
									<center>ดำเนินการ</center>
								</th>
							</tr>
						</thead>
						<tbody id="table_pro">
							<?php $i=1; ?>
							<?php foreach($Group->result() as $index => $dataLanguage){?>
							<tr id='sort<?php echo $dataLanguage->grp_id; ?>'>
								<td id='setfont' class='index'><?php echo $i++; ?></td>
								<td id='lang<?php echo $dataLanguage->grp_id; ?>'><?php echo $dataLanguage->grp_name; ?></td>
								<td>
								<center>
									<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick="UpdateGroup('<?php echo $dataLanguage->grp_id; ?>')"><i class="ti ti-pencil"></i> </button>
									<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล" onclick="DeleteGroup('<?php echo $dataLanguage->grp_id;?>')"><i class="ti ti-close"></i> </button>
								</center>
								</td>
							</tr>
							<?php }?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- End main page group -->

<!-- Modal edit group -->
<div class="modal fade" id="edit_group" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">แก้ไขกลุ่ม</h2>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="inputPassword" class="col-md-3 control-label">ชื่อกลุ่ม</label>
					<div class="col-md-8">
						<input id="grp_name_edit" type="text" name="grp_name_edit" class="form-control" >
						<input id="grp_id_edit" type="hidden" name="grp_id_edit" value="">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success pull-right" id="btn-save-edit_grp">ยืนยัน</button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn pull-left" data-dismiss="modal">ยกเลิก</button>
			</div>
		</div>
	</div>
</div>
<!-- End modal edit group -->

<!-- Modal delete group -->
<div class="modal fade" id="delete_group" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h2 class="modal-title">ลบกลุ่ม</h2>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="inputPassword" class="col-md-12 control-label"><center>คุณแน่ใจหรือว่าจะลบกลุ่ม  
					<input id="grp_id_del" type="hidden" name="grp_name_del" value=""></center>
					</label>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success pull-right" id="btn-save-delete_grp">ยืนยัน</button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn pull-left" data-dismiss="modal">ยกเลิก</button>
			</div>
		</div>
	</div>
</div>
<!-- End modal delete group -->

<!-- Modal add group -->
<div id="modal_group_add" class="modal fade" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" style="color: #dd191d;" >&times;</button>
				<h2 class="modal-title" >สร้างกลุ่มงาน</h2>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="inputPassword" class="col-md-3 control-label">ชื่อกลุ่ม</label>
					<div class="col-md-8">
						<input type="text" id="grp_id_name" name="grp_name" class="form-control" placeholder="ใส่ชื่อกลุ่มงาน">                                    
					</div>		
				</div>
			</div>	
			<div class="modal-footer">
				<button type="button" class="btn btn-success pull-right" id="btn-save_add">บันทึก</button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn pull-left" data-dismiss="modal">ยกเลิก</button>				
			</div>
		</div>
	</div>
</div>
<!-- End modal add group -->		

<script>
$( document ).ready(function() {
	// Add group
	$('#btn-save_add').click(function() {
		var count;
			$('.indexcount').each(function(index){
				count = index++;
			});
		count+= 2;
		var name_group = $("#grp_id_name").val();
		if(name_group ==''){
			notics_error();
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/AddGroup",
				type: "post",
				data: {
					d_language :name_group,
				},
				success: function(result){
					var data = JSON.parse(result); 
					lang_name = data.Namelanguage;	
					lang_id = 	data.Idlanguage;
					$('#table_pro').append("<tr id='sort"+lang_id+"'>"
												+"<td id='setfont' class='index'></td>"
												+"<td id='lang"+lang_id+"'>"+lang_name+"</td>"
												+"<td>"
												+"<center>"				
													+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='UpdateGroup("+lang_id+ ")'><i class='ti ti-pencil'></i> </button>"
													+"&nbsp;"
													+"<button class='btn btn-danger tooltips'  title='คลิกเพื่อลบข้อมูล'  onclick='DeleteGroup("+lang_id+")'><i class='ti ti-close'></i> </button>"
												+"</center>"
												+"</td>"
											+"</tr>"
										);
					rerow();
					$('#grp_id_name').val('');
					$('#modal_group_add').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}
	});
	// delete group
	$('#btn-save-delete_grp').click(function() {
		//alert('delete_btn');
		let grp_id = $('input[name="grp_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeleteGroup",
			type: "post",
			data:{
				id_language : grp_id
			},
			success:function(result){
					
					$("#sort"+grp_id).remove();
					rerow();
					$('#delete_group').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
		});
	});
	
	$('#btn-save-edit_grp').click(function(lang_id) {
		//alert('delete_btn');
		let grp_id = $('input[name="grp_id_edit"][type="hidden"]').val();
		let grp_name = $('input[name="grp_name_edit"][type="text"]').val();
		
		if(grp_name ==''){
			//alert("No value group name");
			notics_error();
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/EditGroup/",
				type: 'post',
				data:{
					e_lang : grp_name,
					grp_id : grp_id
				},
				success: function(result){
					$("#lang"+grp_id).html(grp_name);
					$('#edit_group').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				},
			});
		}
	});
});
function create_group_button(){
	$('#modal_group_add').modal();
}
function rerow(){
	$('.index').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});
}
function DeleteGroup(grp_id){
	//alert(grp_id);
	$('#delete_group').modal();
	$('input[name="grp_name_del"][type="hidden"]').val(grp_id);
}
function UpdateGroup(grp_id){
	//alert(grp_id);
	$('#edit_group').modal();
	
	$('input[name="grp_id_edit"][type="hidden"]').val(grp_id);
	$('input[name="grp_name_edit"][type="text"]').val($("#lang"+grp_id).text());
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