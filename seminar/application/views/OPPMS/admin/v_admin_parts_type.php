<?php
	/*
		Description for Controller/Model/View : View สำหรับแสดง Part Type 
		Last Update By : Manatsawin Sangon
		Last Update : 01/11/2560
	*/
?>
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
	<?php include(dirname(__FILE__)."/v_kpims_main.php") ?>
</head>
	
		<style type="text/css">
		 	#partbg:hover{
		  		background:  #00FFFF;
		  	}
		  	/*.modal-dialog{
			   position: absolute;
			   left: 50%;
			   /* now you must set a margin left under zero - value is a half width your window */
			  /* margin-left: -312px;
			   /* this same situation is with height - example */
			   /* height: 500px;
			   /* top: 50%;
			   margin-top: -250px;
			}
		 </style>
			<script>
				$( document ).ready(function(){
					$('#btn-save-create_part_type').click(function() {
						var count;
							$('.indexcount').each(function(index){
								count = index++;
							});
								count+= 2;
									//alert(count);
										var name_parttype = $('#parttype_name').val()
										if(name_parttype == ''){
										notics_alert();
										}else{
											$.ajax({
												url: "<?php echo base_url();?>index.php/OPPMS/Admin/InsertPartType",
													type: "post",
													data: {
														name_parttype :name_parttype,
													},
													success: function(result){
														var data = JSON.parse(result);
														id = data.id_partstype;
														alert(id)
														//id = data.id_parttype;
															$('#tableparts').append(
																"<tr id='rowpart_"+id+"'>"
																	+"<td class='indexcount'><center></center></td>"
																	+"<td id='namepart_"+id+"'>"+$('#parttype_name').val()+"</td>"
																	+"<td>"
																		+"<center>"
																		+"<button class='btn btn-warning tooltips' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='Update_part("+id+")'><i class='ti ti-pencil'></i></button>"+" "
																		+"<button class='btn btn-danger tooltips'  title='คลิกเพื่อลบข้อมูล'  onclick='DeletePart("+id+")'><i class='ti ti-close'></i></button>"
																	+"</center>"
																	+"</td>"
																	+"</tr>"
															);
														rerow();
															$('#parttype_name').val('');
															$('#insertpartt').modal('toggle');
															notics_succuess_save();
														},
														error: function(){
															notics_error();
														}
												});
											}
				});
					$('#btn-save-delete_part').click(function() {
						let ptt_id = $('input[name ="part_name_del"][type="hidden"]').val();
						alert(ptt_id);
						$.ajax({
							url: "<?php echo base_url();?>index.php/OPPMS/Admin/DeletePartType",
							type: "post",
							data:{
				  				id_part : ptt_id
							},
							success:function(result){
								$("#rowpart_"+ptt_id).remove();
								rerow();
								$('#delete_part').modal('toggle');
								notics_succuess_save();
							},
							error:function(result){
									notics_error();
							}
						});
					});
					$('#btn-save-edit_phs').click(function() {
						//alert('delete_btn');
						let ptt_id = $('input[name="part_id_edit"][type="hidden"]').val();
			    		alert(ptt_id);
						let name_parttype = $('input[name="part_name_edit"][type="text"]').val();
			   			//alert(name_parttype);
							$.ajax({
								url: "<?php echo base_url(); ?>index.php/OPPMS/Admin/UpdatePartType/",
								type: 'post',
								data:{
									name_parttype : name_parttype,
									id_parttype : ptt_id
								},
								success: function(result){
									$("#namepart_"+ptt_id).html(name_parttype);
									$('#edit_part_type').modal('toggle');
									notics_succuess_save();
								},
								error: function(){
									notics_error();
								},
							});
						});
					});
						function create_part_type_button(){
							$('#insertpartt').modal();
						}
						function rerow(){
							$('.indexcount').each(function(index){
								index++;
								$(this).html("<center>"+index+"</center>")
							});
						}
						function DeletePart(id_part){
							$('#delete_part').modal();
							$('input[name="part_name_del"][type="hidden"]').val(id_part);
						}
						function Update_part(id_part){
							alert(id_part);
							$('#edit_part_type').modal();
							$('input[name="part_id_edit"][type="hidden"]').val(id_part);
							$('input[name="part_name_edit"][type="text"]').val($("#namepart_"+id_part).html());
						}
						function notics_succuess_save(){
							////console.log("success");
							 new PNotify({title: 'New Thing',
								title: 'Well Done!! ',
								text: 'บันทึกข้อมูลเสร็จสมบูรณ์Success is Real',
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
								title: 'แจ้งเตือน',
								text: 'กรุณากรอกข้อมูลให้ครบ',
								type: 'notice',
								icon: 'ti ti-info',
								styling: 'fontawesome'
							});
						}
						
			</script>
		</head>
			<body>
				<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
					<div class="panel-heading">
							<b>ประเภทการประมาณการขนาดของภาษา C++ </b>
					</div>
						<div class="panel-body" style=" border: 1px solid #fafafa;">
							<button class="btn btn-lg btn-primary tooltips" style="float:left;" onclick="create_part_type_button()" title = "คลิกเพื่อเพิ่มข้อมูล">
								<i class="ti ti-plus">
									เพิ่มการประมาณการขนาด
								</i>
							</button>
								<br>
								<br>
										<table  class = "table table-striped table-bordered clickable" >
											<thead>
												<tr class = "bg-info">
													<th><center><b>ลำดับ</b></center></th>
													<th><center><b>ชื่อประเภท</b></center></th>
													<th><center><b>ดำเนินการ</b></center></th>
												</tr>
											</thead>
												<tbody id="tableparts">
													<?php
													$i = 1;
													foreach($type as $index){ ?>
															<tr id="rowpart_<?php echo $index->ptt_id;?>">
															<td class="indexcount"><center><?php echo $i;?></center></td>
															<td id="namepart_<?php echo $index->ptt_id; ?>"><?php echo $index->ptt_name; ?></td>
															<td>
																<center>
																	<button class="btn 	btn-warning tooltips" title="คลิกเพื่อแก้ไขข้อมูล" onclick ="Update_part(<?php echo $index->ptt_id;?>)"><i class="ti ti-pencil"></i>
																	</button>
																	<button class="btn btn-danger tooltips" title="คลิกเพื่อลบข้อมูล" onclick ="DeletePart(<?php echo $index->ptt_id;?>)"><i class="ti ti-close"></i></button>
																</center>
															</td>
														</tr>
												<?php
														$i++;
													} ?>
											</tbody>
										</table>
<br>
					 <!--+++++++++++++++++ create_part_type +++++++++++++++++++++++++-->
		<div class="modal fade" id="insertpartt" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h2 class="modal-title">สร้างประเภทการประมาณการขนาดของภาษา</h2>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชื่อประเภทขนาด</label>
							<div class="col-md-9">
								<input class="form-control" id = "parttype_name" type="text" name="edit_part_type_name" placeholder ="ชื่อประเภทขนาด">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<div class="col-md-2">
							<button class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
						</div>
						<div class="col-md-10">
							<button type="button" class="btn btn-success" id="btn-save-create_part_type">ยืนยัน</button>
						</div>
					</div>
				</div>
			</div>
		</div><!-- End_edit_part_type -->
		<!--+++++++++++++++++ create_part_type +++++++++++++++++++++++++-->
		<div class="modal fade" id ="edit_part_type" role="dialog">
		  	<div class="modal-dialog">
		    	<div class="modal-content">
		    		<div class="modal-header bg-info">
		    			<button type="button" class="close" data-dismiss="modal">&times;</button>
		    		 	<h2 class="modal-title">สร้างประเภทการประมาณการขนาดของภาษา</h2>
		    		</div>
		    		<div class="modal-body">
			    		<div class="form-group">
			      				<label for="inputPassword" class="col-md-3 control-label">ชื่อประเภทขนาด</label>
				      		<div class="col-md-8">
				      			<input id="part_name_edit" type="text" name="part_name_edit" class="form-control" >
				      			<input id="part_id_edit" type="hidden" name="part_id_edit" value="">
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
		</div><!-- End_create_part_type -->
		<!--+++++++++++++++++ Delete_part_type +++++++++++++++++++++++++ -->
		<div class="modal fade" id="delete_part" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h2 class="modal-title">ลบประเภทการประมาณการขนาดของภาษา C++</h2>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="inputPassword" class="col-md-12 control-label"><center>คุณแน่ใจจะลบประเภทการประมาณการขนาดของภาษา C++</center>
							<input id="part_id_del" type="hidden" name="part_name_del" value="">
							</label>
						</div>
					</div>
					<div class="modal-footer">
						<div class="col-md-2">
							<button class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" type="button"><?php echo $this->config->item('txt_cancel');?></button>
						</div>
						<div class="col-md-10">
							<button type="button" class="btn btn-success" id="btn-save-delete_part">ยืนยัน</button>
						</div>
					</div>
				</div>
			</div>
		</div><!-- End_delete_part_type -->
	</body>
</html>
