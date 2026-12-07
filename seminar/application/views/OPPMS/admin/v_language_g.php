<!--
		Description for Controller/Model/View : View สำหรับ Admin
		Last Update By :  Wittaya Janjitpaiboon
		Last Update : 16/09/2560 
-->
<meta charset="utf-8">
<style>

	#setfont{
		width:25%;
            text-align: center;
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
		var name_language = $("#d_language").val();
		if(name_language==''){ 
			alert("No value language name"); 
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/AddLanguage",
				type: "post",
				data: {
					d_language : name_language
				},
				success: function(result){
					var data_language = JSON.parse(result);
					lang_name = data_language.Namelanguage;	
					lang_id = data_language.Idlanguage;
					$('#table_pro').append(
											"<tr id='sort"+lang_id+"'>"
															+"<td id='setfont' class='index'></td>"
															+"<td id='lang"+lang_id+"'><span id='send_edit"+lang_id+"' value='"+lang_name+"'>"+lang_name+"</span></td>"
															+"<td class='da-icon-column'>"
															+"<center>"+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล ' onclick='Edit_click("+lang_id+")'><i class='ti ti-pencil'></i></button>"+" "
															+"<button class='btn btn-danger tooltips' title='คลิกเพื่อลบข้อมูล'  onclick='Delete_language("+lang_id+")'><i class='ti ti-close'></i></button>"
															+"</center>"
															+"</td>"
																+"</tr>");
					rerow();
					$('#d_language').val('');
					$('#myModal_add').modal('toggle');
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
		let id = $('input[name="language_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeleteLanguage",
			type: "post",
			data:{
				id_language : id
			},
			success:function(result){					
					$("#sort"+id).remove();
					rerow();
					$('#delete_language').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}

		});
		
		
	});
	$('#btn-save_edit').click(function() {
		//alert('delete_btn');
		let  e_language = $('input[name="e_language"][type="text"]').val();
		let id = $('input[name="language_name_ed"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/EditeLanguage",
			type: 'post',
			data:{
				e_language : e_language,
				id_language : id
			},
			success: function(result){
				$("#send_edit"+id).html(e_language);
				$('#edit_language').modal('toggle');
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

function create_Language_button(){
	$('#myModal_add').modal();
}
function Delete_language(id){
	$('#delete_language').modal();
	$('input[name="language_name_del"][type="hidden"]').val(id);
}

function Edit_click(id){
	$('#edit_language').modal();
	$('input[name="e_language"][type="text"]').val($("#send_edit"+id).html());
	$('input[name="language_name_ed"][type="hidden"]').val(id);
}
</script>
<div class="row">
	<div class="col-md-12">
	<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
			<div class="panel-heading">
				<font size = "5">จัดการภาษาโปรแกรม</font>
			</div>
			<div class="panel-body">
			<div class="form-group">
				<div class = "col-md-12">
						<button class="btn btn-primary tooltips" style="float:left;" onclick="create_Language_button()" title = "คลิกเพื่อเพิ่มข้อมูล">
							<i class="ti ti-plus">
								เพิ่มภาษา
							</i> 
						</button>
				</div>

				</div>
				<br>
				<div class = "col-md-12">
					<table class = " table table-striped table-bordered clickable" cellspacing="0" width="100%">
						<thead>
							<tr class="bg-info">
								<th style="text-align:center;">ลำดับที่</th>
                                <th style="text-align:center;">ชื่อภาษา</th>
                                <th style="text-align:center;">จัดการข้อมูล</th>
							</tr>
						</thead>
						<tbody id='table_pro'>
                            <?php $i=1; ?>
                            <?php foreach($language->result() as $index => $dataLanguage ){?>
                            <tr id ='sort<?php echo $dataLanguage->lang_id; ?>'>
                                <td id ='setfont' class='index'><?php echo $i; ?></td>
                                <td id ='lang<?php echo $dataLanguage->lang_id; ?>'><span id="send_edit<?php echo $dataLanguage->lang_id;?>" value="<?php echo $dataLanguage->lang_name; ?>"><?php echo $dataLanguage->lang_name; ?></span></td>
                                <td class="da-icon-column">
									<center>
										<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick="Edit_click(<?php echo $dataLanguage->lang_id;?>)"><i class="ti ti-pencil"></i>
										</button>
										<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล"  onclick="Delete_language(<?php echo $dataLanguage->lang_id;?>)"><i class="ti ti-close"></i>
										</button>
									</center>
                                </td>
                            </tr>
                            <?php
                            		$i++;
                             }?>
                        </tbody>
					</table>
					</div>
				</div>
		</div>
	</div>
<!-- Modal Edit language-->
<form  class="form-horizontal" >
				<div class="modal fade" id="edit_language" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header bg-info">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
								<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>"> แก้ไขภาษา</strong></b>
							</div>
									<div class="modal-body">
										<div class="form-group">
											<label for="inputPassword" class="col-md-5 control-label">Language Program :</label>
											<div class="col-md-6">
													<input type="text" style='font-weight:normal;' required  class="form-control" id="e_language" name="e_language">
													<input id="language_id_ed" type="hidden" name="language_name_ed" value="">
											</div>
										</div>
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
<!-- Modal create language-->
<form class="form-horizontal">
	<div class="modal fade"  id="myModal_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header bg-info">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
								<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>"> เพิ่มข้อมูลภาษา</strong></b>
							</div>
								<?PHP //modalplus?>
									<div class="modal-body">
										<div class="form-group">
												<label for="inputPassword" class="col-md-3 control-label">ชื่อภาษาโปรแกรม :</label>
										<div class="col-md-8">
												<input id="d_language" type="text" name="dd_language" class="form-control" required placeholder="ใส่ชื่อภาษาโปรแกรม">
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

	<div class="modal fade" id="delete_language" role="dialog">
	<div class="modal-dialog">
	
	<!-- Modal content-->
	<div class="modal-content">
		<div class="modal-header bg-info">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h2 class="modal-title">ลบภาษาโปรแกรม</h2>
		</div>
		<div class="modal-body">
			<div class="form-group">
				<label for="inputPassword" class="col-md-12 control-label"><center>คุณแน่ใจหรือว่าจะลบ 
				<input id="language_id_del" type="hidden" name="language_name_del" value=""></center>
				</label>
				
			</div>
		</div>
		<div class="modal-footer">
			<div class="col-md-2">
		<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
			</div>
			<div class="col-md-10">
		<button type="button" class="btn btn-success" id="btn-save-delete_language">บันทึก</button>
			</div>
		</div>
	</div>
	
	</div>
</div>
