<?php
	/*
		Description for Controller/Model/View : View สำหรับโมดูลการจัดการโปรเจค
		Last Update By : 
		Last Update : 25/8/2560
	*/
?>
<script>

var program_pspt_name = [];

	$(document).ready(function(){

		/* $('#create_pg').validate({ // initialize the plugin
			rules: {
				program_name: {
					required: true
				}
			}
		});
		$('#update_pg').validate({ // initialize the plugin
			rules: {
				program_name_update: {
					required: true
				}
			}
		}); */
		$("#btn-save-create").click(function(){
			if($('#program_name').val() != '' && $('#program_psp_type').val() != ''){
							program_name = $('#program_name').val(),
							program_psp_type = $('#program_psp_type').val(),
							last_count_row++;
							$.ajax({
								type:"POST",
								url:"<?php echo base_url(); ?>"+"index.php/OPPMS/Program/InsertProgram",
								data: {
									program_type: $('#program_type').val(),
									program_name: $('#program_name').val(),
									program_psp_type: $('#program_psp_type').val(),
									program_continue: $("#program_continue").val(),
									id_project: <?php echo $id_project ?>,
									id_type_program: <?php echo $id_type_program; ?>,
								},
								success:function(result){

									var obj = JSON.parse(result);
									//console.log(obj);
									if($('#program_psp_type option:selected').index() != 0){
										$('#program_psp_type').children().each(function(index){
												if($('#program_psp_type option:selected').index() > $(this).index()){
													$(this).remove();
												}
										});
									}
									<?php if($id_type_program==1){ ?>
										date_pg_json = obj.date;
										id_pg_json = obj.pg_id;
										//pspt_id_json = obj.pspt_id;
										$('#not_data').html("");
										$("#table_program").append(	"<tr>"
																	+"<td><center>"+last_count_row+"</center></td>"
																	+"<td id='idpg"+id_pg_json+"'>"+program_name+"</td>"
																	+"<td>"+date_pg_json+"</td>"
																	+"<td><center>"+program_pspt_name[program_psp_type]+"</center></td>"
																	+"<td style='color: red'><center>"
																	+"ยังไม่ได้ดำเนินการ</center></td>"
																	+"<td width='120'><center>"
																	+"<a href='<?php echo base_url();?>index.php/OPPMS/estimate/index/"+id_pg_json+"/"+program_psp_type+"' class='btn btn-danger' title='ประมาณการ'><i class='ti ti-control-play'></i></a> "
																	+"<button style='cursor: pointer;' class='btn btn-warning' title='แก้ไข' onclick='UpdateProgram("+id_pg_json+")'><i class='ti ti-pencil'></i></button>"
																    /* +"<img src='<?php echo base_url();?>images/icons/color/bookmark_folder.png' style='cursor:pointer' class='da-tooltip-n' title='ส่งการบ้าน' OnClick='Send_Program_To_Process("+id_pg_json+",1)'> &nbsp;" */
																	+"</center></td>"
																	+"</tr>");
									<?php }else{ ?>
									index =0;
									date_pg_json = obj.date;
									for(var keyed in obj.name_pg){
										id_pg_json = obj.pg_id[index];
										name_pg_json = obj.name_pg[index];
										name_psp_json = obj.name_psp[index];
										pspt_id_json = obj.pspt_id[index];
									$('#not_data').html("");
									$("#table_program").append(


																	 "<tr>"
																	+"<td><center>"+last_count_row+"</center></td>"
																	+"<td id='idpg"+id_pg_json+"'>"+name_pg_json+"</td>"
																	+"<td>"+date_pg_json+"</td>"
																	+"<td><center>"+name_psp_json+"</center></td>"
																	+"<td style='color: red'><center>"
																	+"ยังไม่ได้ดำเนินการ</center></td>"
																	+"<td width='120'><center>"
																	+"<a href='<?php echo base_url();?>index.php/OPPMS/estimate/index/"+id_pg_json+"/"+pspt_id_json+"' class='btn btn-primary' title='ประมาณการ'><i class='ti ti-control-play'></i></a> "
																	+"<button style='cursor: pointer;' class='btn btn-warning' title='แก้ไข' onclick='UpdateProgram("+id_pg_json+")'><i class='ti ti-pencil'></i></button>"
																	/* +"<img src='<?php echo base_url();?>images/icons/color/bookmark_folder.png' style='cursor:pointer' class='da-tooltip-n' title='ส่งการบ้าน' OnClick='Send_Program_To_Process("+id_pg_json+",1)'> &nbsp;" */
																	+"</center></td>"
																	+"</tr>"

																);
																last_count_row++;
																index++;
																	}
											
									<?php } ?>
									$('#program_name').val('');
									$("#myModal_program").modal('toggle');
									notics_succuess_save();
								},// check send data success
								error:function(){
									notics_error();
								}
							});
			}
			else{
				alert("In put atleast program name and choose psp.");
			}
		});

		$("#da-ex-probe").click(function(){
			$("#insert_probe").dialog({
				resizable: false,
				title:'โปรแกรมที่ต้องการคำนวณ',
				height:'auto',
				width: 'auto',
				buttons: {
					"ยืนยัน" : function(){
						if($('.cbox').valid()){
							$("#cal_probe").submit();

						}else{
							$.jGrowl("กรุณากรอกข้อมูลให้ครบ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
						}
					},
					"ยกเลิก" : function(){
						$( this ).dialog( "close" );
						$(".da-form").reset();
					}
				}
			});
		});
		$("#da-ex-summary").click(function(){
			location.href = "<?php echo site_url("OPPMS/summary/index/".$id_project."");?>";
		});
		/*$("#da-ex-probe").click(function(){
			location.href = "<?php echo site_url("OPPMS/probe/index/".$id_project."");?>";
		});
*/

		$('#btn-save-edit_pro').click(function() {
		let program_id = $("#pg_id_update").val();
		let program_name = $('input[name="name_update"][type="text"]').val();
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/OPPMS/Program/EditProgram/",
			type: 'post',
			data:{
				pg_name : program_name,
				pg_id : program_id
			},
			success: function(result){
				$("#idpg"+program_id).html(program_name);
				$('#myModal_edit').modal('toggle');
				notics_succuess_save();
			},
			error: function(){
				notics_error();
			},
		});
	});
});
function UpdateProgram(program_id,proram_status){
		$('#myModal_edit').modal();
		$('input[name="name_update"][type="text"]').val($("#idpg"+program_id).html());
		$('#pg_id_update').val(program_id);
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

<script>
	/* function updateProgram(program_id){
		$("#program_name_input").val($("#idpg"+program_id).html())
		$("#edit_program" ).dialog({
			resizable: false,
			title:'แก้ไขโปรแกรม',
			height:'auto',
			modal: true,
			width: 400,
			buttons: {
				"บันทึก": function() {
					if($('#update_pg').valid()){
						$.ajax({
							url:"<?php echo base_url();?>" + "index.php/OPPMS/program/EditProgram",//input controller
							type:"POST",
							data:	"program_id=" + program_id
									+"&program_name=" + $("#program_name_input").val(),
							success:function(result){
								$("#idpg"+program_id).html($("#program_name_input").val());
								$.jGrowl("แก้ไขข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
							},// check send data success
							error:function(err){
								$.jGrowl("แก้ไขข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
							}
							});//ajax send
						$(this).dialog("close");
					}else{
						$.jGrowl("กรุณากรอกข้อมูลให้ครบ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
					}
				},//ฟั่งชั่นการทำงานของการบันทึกข้อมูล
				"ยกเลิก": function() {
					$( this ).dialog( "close" );
				}
			}//ปิดปุ่ม button
		});//Comment Dialog
	} */

	function Send_Program_To_Process(program_id,pgs_id,chw_id){
		var hw = <?php echo json_encode($hw);?>;
		var pg = <?php echo json_encode($Prog);?>;

		if(pgs_id!=3){
			$.jGrowl("โปรแกรมยังดำเนินการยังไม่เสร็จสิ้น", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
		}else{

			 $.each(pg,function(index){

				$("#opt_pj option[value="+this.pg_chw_id+"]").remove();
			});

			/*
			$.each(hw,function(index){
				if(this.chw_id == chw_id){
					$('#chw_type').text(this.chw_name);
					$('#chw_type').attr('class','text_green');
				}else{

				}

			});
		 */

			$("#send_program" ).dialog({
				resizable: false,
				title:'ส่งการบ้าน',
				height:'auto',
				modal: true,
				width: 400,
				buttons: {
					"บันทึก": function() {
						console.log($('[name=opt_chw_id]').val());
						console.log(program_id);
							$.ajax({
							url:"<?php echo base_url();?>" + "index.php/OPPMS/program/Set_Homework_id",//input controller
							type:"POST",
							dataType: "json",
							data:{
								program_id: program_id,
								chw_id: $('[name=opt_chw_id]').val()
							},
							success:function(result){


								$.jGrowl("อัพเดทข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
							},// check send data success
							error:function(err){
								$.jGrowl("แก้ไขข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
							}
						});//ajax send

						$("#btn_send"+program_id).hide()
						$(".da-form").reset();
						$( this ).dialog( "close" );
					},//ฟั่งชั่นการทำงานของการบันทึกข้อมูล
					"ยกเลิก": function() {

						$( this ).dialog( "close" );
						$(".da-form").reset();
					}
				}//ปิดปุ่ม button
			});//Comment Dialog

		}

	}
</script>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading">
			<i class = "fa fa-folder-open-o">
				&nbsp;&nbsp;<strong style="font-size: 20px;">โปรแกรมของโปรเจค <?php //echo $Prog[0]->pj_name;?>
				</strong>
			</i>
			</div>
			<div class="panel-body">
				<div class="col-md-12">
					<div class="col-md-12" >
			<?php  if (empty($Prog)||$id_type_program==1){ ?>
					<button data-toggle="modal" href="#myModal_program" class="btn btn-lg btn-primary tooltips" data-project-type="1" style="float:lift;" title = "คลิกเพื่อเพิ่มข้อมูล"> <i class="ti ti-plus">&nbsp;เพิ่มโปรแกรม</i></button>
					<button id="da-ex-summary" class="btn btn-lg btn-success" style="float:right;" title = "คลิกเพื่อดูภาพรวม"><i class="fa fa-bar-chart">&nbsp;ภาพรวมของโปรเจ็ค</i></button>
					<!--button id="da-ex-probe" class="btn btn-lg btn-warning" style="float:right;" title = "คลิกเพื่อคำนวณ "><i class="fa fa-line-chart">&nbsp;คำนวณ PROBE</i></button-->
				<?php }?>
					</div>
				</div>
			</div>
			<div class="panel-body" style="display: block;">
				<div class="col-md-12">
					<div class="col-md-12" >
				<table  class="table table-bordered m-n table-hover" cellspacing="0">
					<thead>
						<tr class="info">
							<th><center><b>ลำดับ</b></center></th>
							<th><b>ชื่อโปรแกรม</b></th>
							<th><b>วันที่สร้างโปรแกรม</b></th>
							<th><center><b>รูปแบบโปรแกรม</b></center></th>
							<th><center><b>สถานะโปรแกรม</b></center></th>
							<th><center><b>ดำเนินการ</b></center></th>
						</tr>
					</thead>
										
					<tbody id = "table_program" >
						<?php $count_row = 1;
							if(empty($Prog)){
								echo "<tr id='not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
								$count_row = 0;
							}else{
								foreach($Prog as $pg){ ?>
									<tr>
									<td><center><?php echo $count_row;?></center></td>
									<td id="<?php echo "idpg".$pg->pg_id; ?>" ><?php echo $pg->pg_name;//$pg['name']; ?></td>
									<td><?php echo fullDateP(substr($pg->pg_date,0,-9));?></td>
									<td><center><?php echo $pg->pspt_name;?></center></td>
									<td>
										<center>
										<?php
										if($pg->pgs_id == 1){?>
											<div style="color: red">
												<?php echo $pg->pgs_th;?>
											</div>
										<?php
										}else if($pg->pgs_id == 2){?>
											<div style="color: orange">
												<?php echo $pg->pgs_th;?>
											</div>
										<?php
										}else if($pg->pgs_id == 3){?>
											<div style="color: green">
												<?php echo $pg->pgs_th;?>
											</div>
										<?php
										}
										?>
										</center>
									</td>
									<td width="120">
										<center>
											<?php
												if($pg->pgs_id == 1){
													echo "<a href='".base_url()."index.php/OPPMS/estimate/index/".$pg->pg_id."/".$pg->pg_pspt_id."' class='btn btn-danger' title='ประมาณการ'><i class='ti ti-control-play'></i></a>";
												}else if($pg->pgs_id == 2){
													echo "<a href='".base_url()."index.php/OPPMS/stopwatch/tools/".$pg->pg_id."/".$pg->pg_pspt_id."' class='btn btn-orange' title='ดำเนินการต่อ'><i class='ti ti-time'></i></a>";
												}else if($pg->pgs_id == 3){
													echo "<a href='".base_url()."index.php/OPPMS/report/myreport/".$pg->pg_id."' class='btn btn-success' title='สรุปโปรแกรม'><i class='fa fa-pie-chart'></i></a>";
												}
											?>
											<button class="btn btn-warning" title="แก้ไข" onclick="UpdateProgram(<?php echo $pg->pg_id;?>,<?php echo $pg->pgs_id;?>)">
												<i class="ti ti-pencil"></i>
											</button>
										</center>
									</td>
                            		</tr>
										<?php $count_row++;
									}
								$count_row--; } //End Loop Foreach?>
							
					</tbody>
				</table><br>
					</div>
				</div>
			</div>				
			</div><br>	
	</div> <!-- da content wape -->
</div>

<script>
	last_count_row = <?php echo $count_row; ?>;
</script>
<?php echo $lpg_cp_id;?>

<!--Dialog probe-->
<div style="display:none;" id="insert_probe" title="โปรแกรมที่ต้องการคำนวณ" >
	<form id ="cal_probe" name="cal_probe" class="da-form" method="post" 
	action = "<?php echo site_url();?>OPPMS/probe/index/<?php echo $id_project;?>/<?php echo $lpg_cp_id;?>" >
		<table  class="da-table ppms_table">
			<thead>
				<tr>
					<th><b>เลือก</b></th>
					<th style="display:none;">No.</th>
					<th><b>ลำดับ</b></th>
					<th><b>ชื่อโปรแกรม</b></th>
					<th><b>รูปแบบโปรแกรม</b></th>
				</tr>
			</thead>
			<tbody id = "table_probe" >
				<?php $count_row = 1;
					if($Prog==NULL){
						echo "<tr id='not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
						$count_row = 0;
					}else{
						foreach($Prog as $pg){ ?>
						<tr  style="<?php if($pg->pgs_id==3){
								echo "background-color:#66B966;color: aliceblue;";
							}?>">
							<td><center> <input class="cbox" type="checkbox" name="check_pg[]" value="<?php echo $pg->pg_id; ?>"> </center></td>
							<td><center> <?php echo $count_row;?></center></td>
							<td><?php echo $pg->pg_name;//$pg['name']; ?></td>
							<td><?php echo $pg->pspt_name;?></td>
						</tr>
						<?php $count_row++;
						}
						$count_row--; } //End Loop Foreach?>

			</tbody>
		</table>
	</form>
</div>
<!--modal -->	
	<div class="modal fade" id="myModal_program" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
		<div class="modal-dialog">
		<form>
			<div class="modal-content">
				<div class="modal-header bg-info">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<h2 class="modal-title">เพิ่มโปรแกรม</h2>
				</div>
				<div class="modal-body form-horizontal row-border">
					<div class="form-group">
							<label for="inputPassword" class="col-md-3 control-label">ชื่อโปรแกรม</label>
							<div class="col-md-8">
								<input id="program_name" name="program_name" type="text" placeholder="ชื่อโปรแกรม" class="form-control">
								<input type="hidden" id="id_type_program" name="id_type_program" value="1">
								<input type="hidden" name="id_project" value="<?php echo $id_project ;?>">
							</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-3 control-label">ชนิดของโปรเจค</label>
						<div class="col-md-8">
							<?php
								if($id_type_program==1){
							?>
							<div id="toprogram" class="btn btn-default" >
								<img src="<?php echo base_url('images/icons/color/page_2.png'); ?>" />Program
							</div>
							<?php
								}else{
							?>
							<div id="totemplate" class="btn btn-default">
								<img src="<?php echo base_url('images/icons/color/page_2_copy.png'); ?>"/>Template
							</div>
							<?php
								}
							?>
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-3 control-label ">รูปแบบของโปรแกรม</label>
						<div class="col-md-8">
							<select dataplaceholder="เลือกชนิดกลุ่มงาน" class="form-control" id="program_psp_type" name="program_psp_type"style="width:100% " >
							<?php
								foreach($Psp as $pg){
							?>
									<script>program_pspt_name[<?php echo $pg->pspt_id; ?>] = "<?php echo $pg->pspt_name; ?>";</script>
									<!--?php if($pg->pspt_seq >= $max_psp->max_seq){ ?-->
									<option value= "<?php echo $pg->pspt_id; ?>" > <?php echo $pg->pspt_name;?> </option>
									<!--?php } ?-->
							<?php
									//$count_row++;
								}//End Loop Foreach
								?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="col-md-3 control-label ">โปรแกรมต่อ</label>
						<div class="col-md-8">
							<select dataplaceholder="เลือกโปรแกรม" class="form-control" id="program_continue" name="program_continue"style="width:100% " >
							<option value = "0" >--เลือกโปรแกรม--</option>
								<?php foreach ($Prog as $program) { ?>
									<option value="<?php echo $program->pg_id; ?>"><?php echo $program->pg_name; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button"  class="btn btn-success"  id="btn-save-create">บันทึก</button>
					<button type="button" class="btn btn-default"  data-dismiss="modal" style="float:left;">ยกเลิก</button>
				</div>
			</div><!-- /.modal-content -->
		</form>	
		</div><!-- /.modal-dialog -->
	</div><!--modal -->
	

	<!-- Modal Update -->
<div class="modal fade" id="myModal_edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">แก้ไขชื่อโปรแกรม</h2>
			</div>
			<div class="modal-body">
				<div class= "form-group">
					<label class="col-md-3 control-label">ชื่อโปรแกรม</label>
					<div class="col-md-6">
						<input id="name_update" type="text" name="name_update" class="form-control">
						<input id="pg_id_update" type="hidden" name="pg_name_update" value="">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btn-save-edit_pro" >บันทึก</button>
				<button type="button" class="btn btn-default" data-dismiss="modal" style="float:left;">ยกเลิก</button>
			</div> <!-- panel-footer -->
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!--dialog Send_Program_To_Process-->
<!--div style="display:none;" id="send_program">
	<form class="da-form" id="send_pg">
		<div class="da-form-row">
			<label>ชื่อการบ้าน</label>
			<div class="da-form-item large">
				<select name = "opt_chw_id" id="opt_pj">
					<?php foreach($hw as $row){?>
						<option value = "<?php echo $row->chw_id;?>"><?php echo $row->chw_name;?></option>
					<?php } ?>
				</select>

			</div>
		</div>

	</form>
</div--><!-- End Dialog update-->