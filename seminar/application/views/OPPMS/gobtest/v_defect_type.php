
<!--Stylesheet -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">

<script>

$( document ).ready(function() {
		$('#create_dft').validate({ // initialize the plugin
			rules: {
				dft_number_create: {
					required: true
				},
				dft_name_create: {
					required: true
				},
				dft_desc: {
					required: true
				}
			}
		});
		$('#update_dft').validate({ // initialize the plugin
			rules: {
				dft_number_edit:{
					required: true
				},
				dft_name_edit: {
					required: true
				},
				dft_desc: {
					required: true
				}
			}
		});
		$(".create_defect_type_button").click(function (){
			$("#insert_defect_type").dialog({
				resizable: false,
				modal: true,
				title:'สร้างประเภทของข้อผิดพลาด',
				width: 550,
				height: 550,
				buttons: {
						"บันทึก" : function(){		
								number_dft = $("dft_number").val();
								name_dft = $("#dft_name").val();
								desc_dft = $("#dft_desc").val();
								last_index++;
								if($('#create_dft').valid()){
									$.ajax({
										url: "<?php echo base_url();?>index.php/OPPMS/admin/InsertDefectType",
										type: "post",
										data: {
											dft_number : $('#dft_number').val(),
											dft_name : $('#dft_name').val(),
											dft_desc : $('#dft_desc').val(),
											dft_seq : last_index
										},	
										success: function(result){
											console.log(result); 
											var data = JSON.parse(result); 
												dft_id = data.Defectid;
												dft_name = data.Defectname;	
												dft_number = data.Defectnumber;
												dft_desc = data.Defectdesc;
												$("#table_dft").append("<tr id='dft_row"+dft_id+"'>"
																		+"<td class='indexcount'><center></center></td>"
																		+"<td id='number"+dft_id+"'>"+dft_number+"</td>"
																		+"<td id='name"+dft_id+"'>"+dft_name+"</td>"
																		+"<td id='desc"+dft_id+"'>"+dft_desc+"</td>"
																		+"<td class='da-icon-column'>"
																		+"<a style='margin-right:5px; cursor:pointer;'"
																			+"class='da-tooltip-n' title='แก้ไข'>"
																			+"<img src='<?php echo base_url(); ?>/images/icons/color/pencil.png'  onclick='UpdateDefectType("+dft_id+")'>"
																		+"</a>"
																		+"<a style='margin-right:5px; cursor:pointer;'"
																			+"class='da-tooltip-n' title='ลบ'>"
																			+"<img src='<?php echo base_url(); ?>/images/icons/color/cross.png'  onclick='DeleteDefectType("+dft_id+")'>"
																		+"</a>"
																		+"</td>"
																	+"</tr>");
											ReCount();
											$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
										},
										error:function(err){
											console.log(err.abort());
											$.jGrowl("บันทึกข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
										}
									});
									$(this).dialog("close");
									$(".da-form").reset();
								}else{
									$.jGrowl("กรอกข้อมูลไม่ครบ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
								}
						},
						"ยกเลิก" : function(){
								$(this).dialog("close");
								$(".da-form").reset();
								
						}
				}
			});
		});
});

function UpdateDefectType(dft_id){
	
	$(function() {
		$("#dft_number2").val($("#number"+dft_id).text());
		$("#dft_name2").val($("#name"+dft_id).text());
		$("#dft_desc2").val($("#desc"+dft_id).text());
		$("#dft_id2").val(dft_id);
				$("#edit_defect_type").dialog({
						resizable: false,
						modal: true,
						height: 'auto',
						title: 'แก้ไขภาษา',
						width: 700,
						buttons:{
							'บันทึก':function(){
								if($('#update_dft').valid()){
										$.ajax({
												url:"<?php echo base_url(); ?>index.php/OPPMS/admin/EditDefectType/"+dft_id,
												type:'post',
												data:{
														dft_number : $('#dft_number2').val(),
														dft_name : $('#dft_name2').val(),
														dft_desc : $('#dft_desc2').val(),
														dft_id   : $('#dft_id2').val()
													},
												success: function(result){
																$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
															},
												error:function(){
																$.jGrowl("บันทึกข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
															}
												});
										$("#number"+dft_id).html($("#dft_number2").val());
										$("#name"+dft_id).html($("#dft_name2").val());
										$("#desc"+dft_id).html($("#dft_desc2").val());
										$(this).dialog("close");
										$('da-form').reset();
								}			
							},
							'ยกเลิก':function(){
								$(this).dialog("close");
								$('da-form').reset();
							}
							
						}
				});
				
			});
}

function DeleteDefectType(id){
	$("#drt_delete").dialog({
		resizable: false,
		modal: true,
		title: "ลบข้อผิดพลาด",
		width: 400,
		height: 200,
		buttons:{
			"ยืนยัน" : function(){
				$.ajax({
					url: "<?php echo base_url(); ?>index.php/OPPMS/admin/DeleteDefectType",
					type: "post",
					data: {
						dft_id : id
					},
					success: function(result){
						$("#dft_row"+id).remove();
						$.jGrowl("ลบข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
					},
					error:function(){
						$.jGrowl("ลบข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
					}
				});
				$("#dft_row"+id).remove();
				$(this).dialog("close");
				ReCount();
			},
			"ยกเลิก" : function(){
				$(this).dialog("close");
			}
		}
	});
	
	
	
}

function ReCount(){
		$('.indexcount').each(function(index){
			index++;
			$(this).html("<center>"+index+"</center>");
		});
}
</script>



<div id="da-content-wrap" class="clearfix">
    <!-- Content Area -->
    <div id="da-content-area">
		<div class="grid_4_center">						
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
				<h1 class="ppms_h1">ประเภทของข้อผิดพลาด <button class="da-button green create_defect_type_button" style="float:right;">+ เพิ่มข้อผิดพลาด</button></h1>
				<br>
				<div id="tab_proj">
					<div class="da-panel-content">
						<table  id="" class="da-table ppms_table">
						<thead>
							<tr>
								<th><b>ลำดับ</b></th>
								<th><b>ชนิด</b></th>
								<th><b>ชื่อ</b></th>
								<th><b>คำอธิบาย</b></th>
								<th><b>การจัดการ</b></th>
							</tr>
						</thead>
						<tbody id="table_dft">
								<?php 
								$i = 1;
								if(isset($obj))
									foreach($obj as $index => $row){ 
								?>
									<tr id="dft_row<?php echo $row['dft_id']; ?>">				
										<td class='indexcount'><center><?php echo $i; ?></center></td>
										<td id = 'number<?php echo $row['dft_id']; ?>'><?php echo $row['dft_number']; ?></td>
										<td id = 'name<?php echo $row['dft_id']; ?>'><?php echo $row['dft_name']; ?></td>
										<td id = 'desc<?php echo $row['dft_id']; ?>'><?php echo $row['dft_desc']; ?></td>
										<td>
											<center>
												<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" title="แก้ไข" onclick="UpdateDefectType(<?php echo $row['dft_id']; ?>)">
												
												<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ" onclick="DeleteDefectType(<?php echo $row['dft_id']; ?>)">	
											</center>
										</td>
									</tr>
								<?php 
										$i++;
									} 
									--$i;
								?>
								
						</tbody>
						</table>
					</div>
				</div>  
			</div>
		</div> <!-- da content area -->
	</div> <!-- da content wape -->
</div>
<!--dialog create project-->	
<div style="display:none;" id="insert_defect_type" title="เพิ่มข้อผิดพลาด" onload="setStyle();">
	<form id="create_dft" class="da-form">
		<div class="da-form-row">
			<label>Defect Type : <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input id="dft_number" type="number" name="dft_number_create" required>
			</div>
		</div>
		<div class="da-form-row">
			<label>Defect Name : <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input id="dft_name" type = "text" name = "dft_name_create" required>
			</div>
		</div>
		<div class="da-form-row">
			<label>Description : <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input id="dft_desc" type = "textarea" name = "dft_desc" required>
				<input id="dft_id" type="hidden">
			</div>
		</div>
	</form>
</div>

<!--dialog edit project-->	
<div style="display:none;" id="edit_defect_type" title="แก้ไขข้อผิดพลาด" onload="setStyle();">
	<form id="update_dft" class="da-form">
			<div class="da-form-row">
				<label>Defect Type : <span class="required"> *</span></label>
				<div class="da-form-item large">
					<input type="number" id="dft_number2" name="dft_number_edit" required>
				</div>
			</div>
			<div class="da-form-row">
				<label>Defect Name : <span class="required"> *</span></label>
				<div class="da-form-item large">
					<input id="dft_name2" type = "text" name = "dft_name_edit" required>
				</div>
			</div>
			<div class="da-form-row">
				<label>Description : <span class="required"> *</span></label>
				<div class="da-form-item large">
					<input id="dft_desc2" type = "textarea" name = "dft_desc" required>
					<input id="dft_id2" type="hidden">
				</div>
			</div>
	</form>		
	
</div>

<!--dialog Delete defect type-->	
<div style="display:none;" id="drt_delete" onload="setStyle();">
		<form class="da-form">
				<label><center>คุณแน่ใจที่จะลบข้อผิดพลาด?</center></label>
		</form>
</div>


<script>
	last_index = <?php echo $i;?>;
</script>