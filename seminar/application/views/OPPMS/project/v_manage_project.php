<?php
	/*
		Description for Controller/Model/View : View สำหรับโมดูลการจัดการโปรเจค
		Last Update By : 
		Last Update : 
	*/
	// foreach($project as $index => $row){
		// echo $row['pj_id'].'<br>';
	// }
	// die;
?>
<script type="text/javascript">
$(document).ready(function() {
    $("#pro_pj_grp_id,#non_pj_grp_id").select2({width:'100%'});
	//$("#pj_pg_type").select2();
});
</script>

<script>
var glo_type ='';

$( document ).ready(function() {
	$('.btn-save').click(function() {
		//alert('save_btn');
		//alert();
		var count;
			$(".pro-index").each(function(index){
			index++;
			$(this).html("<center>"+ index +"</center>");
		});
		$(".non-index").each(function(index){
			index++;
			$(this).html("<center>"+ index +"</center>");
		});
		//count+= 2;
		//alert(count);
		var pj_name = $("#"+glo_type+"pj_name").val();
		var pj_pjt_id = $("#"+glo_type+"pj_pjt_id").val();
		var pj_pgt_id = $("#"+glo_type+"pj_pg_type option:selected").val();
		var grp_id = $("#"+glo_type+"pj_grp_id option:selected").val();
		//alert(pj_name+""+pj_pjt_id+""+pj_pgt_id+""+grp_id); 
		if(pj_name ==''){ 
			//alert("No value phase name");
			notics_error();
		}else{
			//alert(pj_pgt_id);
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Project/InsertProject",
				type: "post",
				data: {
					pj_name 	: pj_name,
					pj_pjt_id 	: pj_pjt_id,
					pj_pgt_id 	: pj_pgt_id,
					pj_grp_id   : grp_id
				},
				success: function(result){
					var data = JSON.parse(result);
					var id = data.pj_id;
					var indate = data.date;
					$('#'+glo_type+'table-pro').append(
								"<tr id='pro_row_"+id+"'>"
									+"<td class='pro-index'><center></center></td>"
									+"<td id='name"+id+"'>"+$('#'+glo_type+'pj_name').val()+"</td>"
									+"<td>"+"<center>"+indate+"</center>"+"</td>"
									+"<td>"+" "+"</td>"
									+"<td>"
										+"<center>"  
											+"<a href='<?php echo base_url();?>index.php/OPPMS/program/index/"+id+"/"+pj_pgt_id+"/' style='cursor:pointer' class='btn btn-info' title='คลิกเพื่อเพิ่มโปรแกรม '("+id+")'><i class='ti ti-plus'></i></a> "
											+"<button class='btn btn-warning' title='คลิกเพื่อแก้ไขข้อมูล'  onclick='UpdateProject("+id+")'><i class='ti ti-pencil'></i></button> "
											+"<button class='btn btn-danger' title='คลิกเพื่อลบข้อมูล'  onclick='deleteProject("+id+")'><i class='ti ti-close'></i></button> "
										+"</center>"
									+"</td>"
								+"</tr>"
							);
					ReIndex();
					$('#'+glo_type+'pj_name').val('');
					$('#'+glo_type+'pj_pjt_id').val('');
					$('#myModal_'+glo_type+'project').modal('toggle');		
					//$('#myModal_project').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}
		
	});
	
	$('#btn-save-delete_pro').click(function() {
		//alert('delete_btn');
		let id = $('input[name="pj_name_del"][type="hidden"]').val();
		$.ajax({
			url: "<?php echo base_url();?>index.php/OPPMS/Project/deleteProject",
			type: "post",
			data:{
				pj_id : id
			},
			success:function(result){
					
					$("#pro_row_"+id).remove();
					ReIndex();
					$('#myModal_delete').modal('toggle');
					notics_succuess_save();
			},
			error:function(result){
					notics_error();
			}
		});
	});
	
	
	$('#btn-save-edit_pro').click(function() {
		//alert('delete_btn');
		let id = $("#pj_id_update").val();
		let pj_name = $('input[name="name_update"][type="text"]').val();
		//alert(id+""+pj_name);
		if(pj_name ==''){ 
			//alert("No value phase name");
			notics_error();
		}else{
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Project/EditProject/",
			type: 'post',
			data:{
				pj_name : pj_name,
				pj_id : id
			},
			success: function(result){
				$("#pro_name_"+id).html(pj_name);
				$('#myModal_edit').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});	
		}
	});
});
function create_project(type){
	$('#myModal_'+type+'project').modal();
	glo_type = type;
}
function ReIndex(){
		$(".pro-index").each(function(index){
			index++;
			$(this).html("<center>"+ index +"</center>");
		});
		$(".non-index").each(function(index){
			index++;
			$(this).html("<center>"+ index +"</center>");
		});
	}
function deleteProject(id){
	$('#myModal_delete').modal();
	$('input[name="pj_name_del"][type="hidden"]').val(id);
}
function UpdateProject(id){
	$('#myModal_edit').modal();
	$('input[name="name_update"][type="text"]').val($("#pro_name_"+id).html());
	$("#pj_id_update").val(id);
	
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

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
			
			&nbsp;&nbsp;<b style="font-size: 20px;"><i class = "fa fa-book"></i>&nbsp;&nbsp;โปรเจกต์ของฉัน</b>
		
				<!--<h2>โปรเจคของฉัน</h2> -->
				<!-- <div class="options">
					<ul class="nav nav-tabs">
		              <li class="active"><a href="#domtabs" data-toggle="tab"><i class="fa fa-desktop"></i></a></li>
		              <li><a href="#codetabs" data-toggle="tab"><i class="fa fa-code"></i></a></li>
		            </ul>
				</div> -->
				<div class="panel-ctrls button-icon" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}" ></div>	
			</div>
			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane active" id="domtabs">
						<div class="row">
							<div class="col-md-12">
								<div class="tab-container tab-default">
									<ul class="nav nav-tabs"><li class="dropdown pull-right tabdrop hide"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-angle-down"></i> </a><ul class="dropdown-menu"></ul></li>
										<li class="active"><a href="#tab_proj" data-toggle="tab" aria-expanded="true">Project</a></li>
										<li class=""><a href="#tab_non" data-toggle="tab" aria-expanded="false">Non-Project</a></li>
									</ul>
									<div class="tab-content">
										<div class="tab-pane active" id="tab_proj">		
											<button class="btn btn-lg btn-primary tooltips" style="float:left;" onclick="create_project('pro_')" title = "คลิกเพื่อเพิ่มข้อมูล">
												<i class="ti ti-plus">
													สร้างโปรเจกต์
												</i>
											</button><br><br>
											
											<div class="row">
												<div class="col-md-12">
													<div class="panel panel" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">														
														<div class="panel-body no-padding">
															<table class="table table-striped table-bordered clickable table table-bordered m-n table-hover" cellspacing="0">
																<thead>
																	<tr  class = "info">
																		<th><center><b>ลำดับ</b></center></th>
																		<th><center><b>ชื่อโปรเจกต์</b></center></th>
																		<th><center><b>วันที่สร้าง</b></center></th>
																		<th><center><b>ภาษา</b></center></th>
																		<th><center><b>ดำเนินการ</b></center></th>
																	</tr>
																</thead>
																<tbody id="pro_table-pro" data-project-type="pro-">
																	<?php
																		$project_count_index = 1;
																		if(empty($project)){
																		echo "<tr id='pro-not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
																		}
																		if(isset($project))
																			foreach($project as $index => $row){
																		?>
																			<tr id="pro_row_<?php echo $index; ?>">
																				<td class="pro-index" >
																					<center><?php echo $project_count_index; ?>.</center>
																				</td>
																				<td id="pro_name_<?php echo $index; ?>" ><?php echo $row['name']; ?></td>
																				<td><center><?php echo $row['date']; ?></center></td>
																				<td>
																					<?php foreach($row['language'] as $rowl){ ?>
																						<?php echo $rowl->ploc_language." "; ?>
																					<?php } ?>
																				</td>
																				<td>
																					<center>
																						<a href="<?php echo base_url();?>index.php/OPPMS/program/index/<?php echo $index."/".$row['program_type'];?>" class="btn btn-info" title="คลิกเพื่อเพิ่มโปรแกรม">
																							<i class="ti ti-plus"></i>
																						</a>
																						<button class="btn btn-warning" title="คลิกเพื่อแก้ไขข้อมูล" onclick="UpdateProject(<?php echo $index; ?>)">
																							<i class="ti ti-pencil"></i>
																						</button>
																						<button class ="btn btn-danger" title="คลิกเพื่อลบข้อมูล" onclick="deleteProject(<?php echo $index; ?>)">
																							<i class="ti ti-close"></i>
																						</button>
																					</center>
																				</td>
																			</tr>
																		<?php
																			$project_count_index++;
																			}
																		?>
																</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
										
										
              							<div class="tab-pane" id="tab_non">
              								<div>
											<button class="btn btn-lg btn-primary tooltips" style="float:left;" onclick="create_project('non_')" title = "คลิกเพื่อเพิ่มข้อมูล">
												<i class="ti ti-plus">
													สร้างโปรเจกต์
												</i>
											</button><br><br>
											</div>
											<div class="row">
												<div class="col-md-12">
													<div class="panel panel-primary" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">														
														<div class="panel-body no-padding">
															<table class="table table-bordered m-n table-hover" cellspacing="0">
																<thead>
																	<tr class="info">
																		<th><center><b>ลำดับ</b></center></th>
																		<th><center><b>ชื่อโปรเจกต์</b></center></th>
																		<th><center><b>วันที่สร้าง</b></center></th>
																		<th><center><b>ภาษา</b></center></th>
																		<th><center><b>ดำเนินการ</b></center></th>
																	</tr>
																</thead>
																<tbody id="non_table-pro" data-project-type="non-">
																	<?php
																	$non_project_count_index = 1;
																	if(empty($non_project)){
																	echo "<tr id='non-not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
																	}
																	if(isset($non_project))
																		foreach($non_project as $index => $row){
																	?>
																		<tr id="pro_row_<?php echo $index; ?>">
																			<td class="non-index">
																				<center><?php echo $non_project_count_index; ?>.</center>
																			</td>
																			<td id="pro_name_<?php echo $index; ?>" ><?php echo $row['name']; ?></td>
																			<td><center><?php echo $row['date']; ?></center></td>
																			<td>
																				<?php foreach($row['language'] as $rowl){ ?>
																					<?php echo $rowl->ploc_language." "; ?>
																				<?php } ?>
																			</td>
																			<td>
																				<center>
																					<a href="<?php echo base_url();?>index.php/OPPMS/program/index/<?php echo $index."/".$row['program_type']; ?>" class="btn btn-info" title="คลิกเพื่อเพิ่มโปรแกรม">
																							<i class="ti ti-plus"></i>
																						</a>
																					<button class="btn btn-warning" title="คลิกเพื่อแก้ไขข้อมูล" onclick="UpdateProject(<?php echo $index; ?>)">
																							<i class="ti ti-pencil"></i>
																						</button>
																					<button class ="btn btn-danger" title="คลิกเพื่อลบข้อมูล" onclick="deleteProject(<?php echo $index; ?>)">
																							<i class="ti ti-close"></i>
																						</button>
																				</center>
																			</td>
																		</tr>
																	<?php
																		$non_project_count_index++;
																		}
																	?>
															</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
				  					</div>
								</div>
							</div>
						
						</div>
				
					</div>
		
				</div>
			</div>
		</div>
	</div>
</div>

<!--modal Project -->	
	<form>
		<div class="modal fade" id="myModal_pro_project"  role="dialog" aria-labelledby="myModalLabel"  style="display: none;">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">สร้างโปรเจกต์</h2>
					</div>
				
		<form id = "create_pj" class="form-group">	
					<div class="modal-body form-horizontal row-border" id = "create_pj">
						<div class="form-group">
							<label for ="inputPassword" class="col-md-3 control-label">ชื่อโปรเจกต์</label>
							<div class="col-md-8">
								<input id="pro_pj_name" name="pj_name" type="text" placeholder="ชื่อโปรเจกต์" class="form-control pj_name">
								<input type="hidden" id="pro_pj_pjt_id" name="pj_pjt_id" value="1">
							</div>
						</div>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชนิดโปรแกรม</label>
							<div class="col-md-8">
								<select id="pro_pj_pg_type" name="pj_pgt_id" class="form-control pj_pgt_id">
								<?php foreach($project_program_type as $row){ ?>
									<option value="<?php echo $row->pgt_id; ?>"><?php echo $row->pgt_name; ?></option>
								<?php } ?>
							</select>
							</div>
						</div>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label ">ชนิดกลุ่มงาน</label>
							<div class="col-md-8">
								<select class=" form-control pj_grp_id" id="pro_pj_grp_id" name="pj_grp_name" >
								<option value = "" >--เลือกกลุ่มงาน--</option>
									<?php foreach($rs_grp as $row){ ?>
										<option value="<?php echo $row->grp_id; ?>"><?php echo $row->grp_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
					
					<div class="modal-footer">
						<button type="button" class="btn btn-success btn-save" >บันทึก</button>
						<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;">ยกเลิก</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!--modal -->
		</form>
		
	</form>
	
	
	
<!--modal Non-Project -->	
	<form>
		<div class="modal fade" id="myModal_non_project"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">สร้างโปรเจกต์</h2>
					</div>
				
		<form id = "create_pj" class="form-group">
					<div class="modal-body form-horizontal row-border" id = "create_pj">
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชื่อโปรเจกต์</label>
							<div class="col-md-8">
								<input id="non_pj_name" name="pj_name" type="text" placeholder="ชื่อโปรเจกต์" class="form-control pj_name">
								<input type="hidden" id="non_pj_pjt_id" name="pj_pjt_id" value="2">
							</div>
						</div>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชนิดโปรแกรม</label>
							<div class="col-md-8">
								<select id="non_pj_pg_type" name="pj_pgt_id" class="form-control pj_pg_type">
								<?php foreach($project_program_type as $row){ ?>
									<option value="<?php echo $row->pgt_id; ?>"><?php echo $row->pgt_name; ?></option>
								<?php } ?>
							</select>
							</div>
						</div>
						<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label ">ชนิดกลุ่มงาน</label>
							<div class="col-md-8">
								<select class=" form-control pj_grp_id" id="non_pj_grp_id" name="pj_grp_name" >
								<option value = "" >--เลือกกลุ่มงาน--</option>
									<?php foreach($rs_grp as $row){ ?>
										<option value="<?php echo $row->grp_id; ?>"><?php echo $row->grp_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-success btn-save" >บันทึก</button>
						<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;">ยกเลิก</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!--modal -->
		</form>
		
	</form>
	
	<!-- Modal Update -->
<div class="modal fade" id="myModal_edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">แก้ไขชื่อโปรเจกต์</h2>
			</div>
			<div class="modal-body">
				<div class= "form-group">
					<label class="col-md-3 control-label">ชื่อโปรเจกต์</label>
					<div class="col-md-6">
						<input id="name_update" type="text" name="name_update" class="form-control">
						<input id="pj_id_update" type="hidden" name="pj_name_update" value="">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btn-save-edit_pro" >บันทึก</button>
				<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;">ยกเลิก</button>
			</div> <!-- panel-footer -->
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
	
	
		<!-- Modal Delete -->
	 
		<div class="modal fade" id="myModal_delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true " style="display: none;">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h2 class="modal-title">ลบโปรเจกต์</h2>
					</div>
						<div class="modal-body" align="center">
							<label><center>คุณแน่ใจที่จะลบโปรเจกต์นี้?</center>
							<input id="pj_id_del" type="hidden" name="pj_name_del" value="">
							</label>
						</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-success" id="btn-save-delete_pro">บันทึก</button>
						<button type="button" class="<?php echo $this->config->item('cls_cancel');?> btn" data-dismiss="modal" style="float:left;">ยกเลิก</button>
					</div> <!-- panel-footer -->
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
	
	
	
	