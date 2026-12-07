<?php
/*
		Description for choose tamplate or create tamplate  or swap template or delete template
		Last Update By : Rakchon Noiapthom
		Last Update : 22/08/2015 19:14
*/
?>
<html>
<head>
  <meta charset="utf-8">

  <style>
	.sortabledialog { 
		list-style-type: none; 
		margin: 0; 
		padding: 0; 
		width: 60%; 
	}
	.sortabledialog li { 
		margin: 0 5px 5px 5px; 
		padding: 5px; 
		font-size: 1.2em; 
		height: 1.5em;
		background-color: #CCFFFF;
		border-radius: 5%;
	}
  </style>

 <script>

$( document ).ready(function() {

		$("#sortable").sortable({
			change: function(event, ui) {
				$('.savetemplate').show();
				var count;
				$('.index').each(function(index){
				count = index++;
				});
				count+= 2;
			}
		}); //sorttable

		$('#btn-save-create').click(function() {
		//alert('save_btn');
		var count;
			$('.index').each(function(index){
				count = index++;
			});
		count+= 2;
		//alert(count);
		var name_template = $("#add_template").val();
		if(name_template ==''){ 
			alert("No value language name"); 
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertTemplate",
				type: "post",
				data: {
					name_template : name_template
				},
				success: function(result){
					name_of_template = result.substr(0,result.indexOf(","));  // nametemplate at substring form result
					id_template = result.substr(result.indexOf(",")+1,result.length); // idtemplate at substring form result
					$('#sortable').append("<tr id='sort"+id_template+"'>"
											+"<td class='index'></td>"
										 	+"<td class='shownametemplate_"+id_template+"'>"+name_of_template+"<input type='hidden' value="+id_template+" name='idtemplateall'/></td>"
											+"<td>"
											+"<center><button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล' onclick='dialogedit("+id_template+")'><i class='ti ti-pencil'></i></button>"
											+"<button class='btn btn-danger tooltips' title='คลิกเพื่อลบข้อมูล'  onclick='deletetemplate("+id_template+")'><i class='ti ti-close'></i></button>"
											+"</center> </tr>");
					rerow();
					$('#add_template').val('');
					$('#myModal_add').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}
		
	});

	$('#btn-save-delete').click(function() {
		//alert('delete_btn');
		let id = $('input[name="template_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeleteTemplate",
			type: "post",
			data:{
				id_template : id
			},
			success:function(result){					
					$("#sort"+id).remove();
					rerow();
					$('#delete_template').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
			});
		});
	});
function rerow(){
	$('.index').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});
}

function submit(){ // swap template
		var id_template=[];
			$('#sortable').find("[name='idtemplateall']").each(function(){
				id_template.push($(this).val()); // assignment id template all. It is array
			});

		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/admin/RecordTemplateSeq/",
			type: "post",
			data: {
				all_id_template : id_template
			},
			success: function(result){
				$('.savetemplate').css("display","none");
				notics_succuess_save();
				rerow();
			},
			error:function(){
				$('.savetemplate').css("display","none");
				notics_error();
			}
		});// ajax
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
function insert_template(){
	$('#myModal_add').modal();
}
function deletetemplate(id){
	$('#delete_template').modal();
	$('input[name="template_name_del"][type="hidden"]').val(id);
}
/*function Edit_template(id){
	$('#Modal_edit').modal();
	$('input[name="edit_name"][type="text"]').val($("#shownametemplate_"+id).html());
	$('input[name="template_name_ed"][type="hidden"]').val(id);
}*/
function dialogedit(id_template){ // function dialog  edit template 
	$('#Modal_edit').modal();	
	$.ajax({
					url: "<?php echo base_url();?>index.php/OPPMS/Admin/LoadTemplate/",
					type: "post",
					data: {
							tmp_id : id_template // id of template at click 
						  },
							success: function(result){

										var id_pspall=[]; // create new array 
										$('.sortabledialog').find("[name='type_psp']").each(function(){
											id_pspall.push($(this).val());
										});
											$.ajax({
													url: "<?php echo base_url();?>index.php/OPPMS/Admin/RecordTemplatePspSeq/",
													type: "post",
													data: {
															id_psp_all : id_pspall, // id of psp at choose 
															id_template : $("#idtemplate").val(), // id template 
															name_template : $("#nametemplateofedit").val()// name template 
														},
													success: function(result){
														$('.shownametemplate_'+$("#idtemplate").val()).html($("#nametemplateofedit").val()); // change old name at view show
														$('.shownametemplate_'+id_template).html($('#nametemplateofedit').val());

														$('#Modal_edit').modal('toggle'); // close dialog edit 					
													},
													error:function(){
														notics_error();
																			
													}
											});// ajax
								},
					error: function(){
								notics_error();

								}
						}); // close dialog 
	}
 function showaddpsp(){
	 $("#viewaddpsp").slideToggle("slow");
  }
  
  function addpsp(){
	var SelectBox = document.getElementById("selectBoxdialog");
	var SelectedValue = SelectBox.options[SelectBox.selectedIndex].value;
	var SelectedName = SelectBox.options[SelectBox.selectedIndex].text;
	
	$(".sortabledialog").append("<li>"+SelectedName+"<input type='hidden' value='"+SelectedValue+"' name='type_psp'>"+
						    "<img id='psp_"+count+"'style='width: 7%; float: right; cursor: pointer;' src='<?php echo base_url();?>images/icons/color/delete.png'"+
							"onclick='deletepsp()'/> </li>");		
	++count;
	}
	
  function deletepsp(id){
	$("#psp_"+id).parent().remove();
  }			
  
</script>

  </head>
<body>
	<div id="da-content-area">
		<div class="grid_4_center">
	<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
		<div class="panel-heading">
				 <b><strong>จัดการเทมเพลต</strong></b>
					</div>
						<br>
				<div class="form-group">
				<div class = "col-md-12">
						<button class="btn btn-primary tooltips" style="float:left;" onclick="insert_template()" title = "คลิกเพื่อเพิ่มข้อมูล">
							<i class="ti ti-plus">
								เพิ่มเทมเพลต
							</i> 
						</button>
						<input class="savetemplate btn btn-success" type="button" style="float: right; display: none;" onclick="submit()" value = "บันทึก"></input>
				</div>
			</div>
					<div class="panel-body" style="display: block;">
						<div class="col-md-12">
							
							<div class="col-md-12" >
								<table class = " table table-striped table-bordered clickable" cellspacing="0" width="100%">
									<thead>
									<tr class="bg-info">
										<th style="text-align:center;" >ลำดับที่</th>
										<th style="text-align:center;">ชื่อเทมเพลต</th>
										<th style="text-align:center;">ดำเนินการ</th>
									</tr>
									</thead>
								<tbody id="sortable">
									<?php
										$index=0;
										$i=1;
										foreach($Templates as $row){
									?>

										 <tr id='sort<?php echo $row->tmp_id; ?>'>
											<td class="index"><center><?php echo $i;?></center></td>
										 	<td class="shownametemplate_<?php echo $row->tmp_id; ?>"><?php echo $row->tmp_name; ?></td>
										 		<input type="hidden" value="<?php echo $row->tmp_id; ?>" name="idtemplateall"/></td>
											<td>
												<center>
													<button class="btn btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick="dialogedit(<?php echo $row->tmp_id; ?>)"><i class="ti ti-pencil"></i>
													</button>
													<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล"  onclick="deletetemplate(<?php echo $row->tmp_id; ?>)"><i class="ti ti-close"></i>
													</button>
												</center>
											</td>
										 </tr>
									<?php $i++;} ?>
								</tbody>
								</table>
							</div>

						</div>
					</div>
			</div>
		</div>
	</div>
  </div>

<!-- Modal create Template-->
<!--
		Description for Controller/Model/View : View สำหรับ Admin
		Last Update By :  Wittaya Janjitpaiboon
		Last Update : 9/11/2560 
-->
<form class="form-horizontal">
	<div class="modal fade"  id="myModal_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header bg-info">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
								<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>"> เพิ่มข้อมูล Template</strong></b>
							</div>
								<?PHP //modalplus?>
									<div class="modal-body">
										<div class="form-group">
												<label for="inputPassword" class="col-md-3 control-label">ชื่อ Template :</label>
										<div class="col-md-8">
												<input id="add_template" type="text" name="add_template" class="form-control" required placeholder="ใส่ชื่อ Template">
											</div>
										</div>
									</div>
								<div class="modal-footer">
									<div class="col-md-2">
									<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
									</div>
									<div class="col-md-10">
										<button type ="button" class="btn btn-success"  id="btn-save-create">บันทึก</button>
									</div>
								</div>
						</div><!-- /.modal-content -->
					</div><!-- /.modal-dialog -->
				</div>
	</form>
				
<!-- Modal Delete Template-->
<!--
		Description for Controller/Model/View : View สำหรับ Admin
		Last Update By :  Wittaya Janjitpaiboon
		Last Update : 9/11/2560 
--><!-- dialog delete template -->
		
	<div class="modal fade" id="delete_template" role="dialog">
		<div class="modal-dialog">
	
			<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h2 class="modal-title">ลบ Template</h2>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="inputPassword" class="col-md-12 control-label"><center>คุณแน่ใจหรือว่าจะลบ 
							<input id="template_id_del" type="hidden" name="template_name_del" value=""></center>
							</label>
							
						</div>
					</div>
					<div class="modal-footer">
						<div class="col-md-2">
					<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
						</div>
						<div class="col-md-10">
					<button type="button" class="btn btn-success" id="btn-save-delete">บันทึก</button>
						</div>
					</div>
				</div>
			</div>
			</div>

<!-- Modal Edite Template-->
<!--
		Description for Controller/Model/View : View สำหรับ Admin
		Last Update By :  Wittaya Janjitpaiboon
		Last Update : 9/11/2560 
-->
	
			<div class="modal fade" id="Modal_edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header bg-info">
									<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
									<b class="modal-title"><strong style="color:<?php echo $this->config->item('coop_font_color_th');?>"> แก้ไข Template</strong></b>
								</div>
								<div class="modal-body">
									<div class="da-form-row">
										<label>ชื่อเทมเพลต :</label>
											<div class="da-form-item">	
												<input id="nametemplateofedit" name="template_edit" type="text" placeholder="ชื่อเทมเพลต" value="<?php echo $all_in_template[0]->tmp_name; ?>" />
												<input id="idtemplate" type="hidden" value="<?php echo $all_in_template[0]->tmp_id ;?>" />
												<input class="da-button gray"  style="float: right; width: 25%;" type="button" value="เพิ่ม PSP" onclick="showaddpsp()"
											</div>
										
									</div>
									<div class="da-form-row" style="display: none;" id="viewaddpsp" >
										<label> กรุณาเลือก :</label>
											<div class="da-form-item">
												<select id="selectBoxdialog">
													
													<?php foreach($psp_type as $psp){ ?>
														<option value="<?php echo $psp->pspt_id ;?>"><?php echo $psp->pspt_name; ?></option>
													<?php } ?>
												</select>
												<img style="width: 8%; cursor:pointer;" src="<?php echo base_url()."images/icons/color/add.png";?>" onclick="addpsp()"/>
											</div>
											
									</div>
									<div class="da-form-row">
											<ul class="sortabledialog">
												<?php $i=1; 
												foreach($all_in_template as $row){ 
													if(isset($row->pspt_name)){
														?>
													<li>
														<?php echo $row->pspt_name; ?>
														<input type="hidden" value="<?php echo $row->pspt_id; ?>" name="type_psp"/>
														<img id="psp_<?php echo $i;?>" style="width: 7%; float: right; cursor: pointer;" src="<?php echo base_url()."images/icons/color/delete.png";?>" onclick="deletepsp(<?php echo $i;?>)" />
													</li>
												<?php ++$i;}
											} ?>
											</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
</body>
</html>