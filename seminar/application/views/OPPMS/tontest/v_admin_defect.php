<html>	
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

<script>	
	$(document).ready(function(){
		$('#create_dft').validate({
			rules: {
				dft_number_create:{
					required: true
				},
				dft_name_create:{
					required: true
				},
				dft_desc:{
					required: true
				}
			}
		});
		
		$('#update_button').validate({
			rules: {
				dft_number_update:{
					required: true
				},
				dft_name_update: {
					required: true
				},
				dft_desc: {
					required: true
				}
			}
		});
	});
	/*
		$(".create_defect_type_button").click(function (){
			$("#dialoginsert").dialog({
				resizable: false,
				modal: true,
				title: "สร้างประเภทของข้อผิดพลาด",
				width: 550,
				height: 550,
				buttons: {
					"บันทึก" : function(){
						$("dft_number").val();
						$("dft_name").val();
						$("dft_desc").val();
						last_index++;
						if($('#create_dft').valid()){
							$.ajax({
								url: "<?php echo base_url();?>index.php/OPPMS/tontest/Admindefecttype/InsertDefectType",
							})
						}
					},
					"ยกเลิก" : function(){
						$(this).dialog("close");
						$(".da-form").reset();
					}
				}
			});
		});
		*/
		
		function UpdateDefectType(dft_id){
			$(function(){
				$("#dft_number2").val($("#number"+dft_id).text());
				$("#dft_name2").val($("#name"+dft_id).text());
				$("#dft_desc2").val($("#desc"+dft_id).text());
				$("#dft_id2").val(dft_id);
					$("#dialogupdate").dialog({
						resizable: false,
						modal: true,
						title: "แก้ไขภาษา",
						width: 700,
						height: 'auto',
						buttons: {
							"บันทึก": function(){
								 if($("#update_button").valid()){
									$.ajax({
										url: "<?php echo base_url(); ?>index.php/OPPMS/tontest/Admindefecttype/EditDefectType/"+dft_id,
										type: "post",
										data: {
											dft_number: $("#dft_number2").val(),
											dft_name: $("#dft_name2").val(),
											dft_desc: $("#dft_desc2").val(),
											dft_id: $("#dft_id2").val()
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
								"ยกเลิก":function(){
									$(this).dialog("close");
									$('da-form').reset();
								}
								
							}
						
					});
			});
		}
		
		function DeleteDefectType(id){
			$("#dialogdelect").dialog({
				resizable: false,
				modal: true,
				title: "ลบข้อผิดพลาด",
				width: 400,
				height: 200,
				buttons: {
					"ยืนยัน": function(){
						$.ajax({
							url: "<?php echo base_url(); ?>index.php/OPPMS/tontest/Admindefecttype/DeleteDefectType",
							type: "post",
							data: {
								dft_id: id
							},
							success: function(result){
								$("#data"+id).remove();
								$.jGrowl("ลบข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
							},
							error: function(){
								$.jGrowl("ลบข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
							}
						});
						$("#data"+id).remove();
						$(this).dialog("close");
					},
					"ยกเลิก":function(){
						$(this).dialog("close");
					}
					
				}
			});
		}
		
	</script>

	
</head>
<div id="da-content-wrap" class="clearfix">
	 <!-- Content Area -->
	<div id="da-content-area">
		<div class="grid_4_center">	
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
				<h1 class="ppms_h1">ประเภทของข้อผิดพลาด <button class="da-button green create_defect_type_button" style="float:right;">+ เพิ่มข้อผิดพลาด</button></h1>
				<br>
				
				<table id="" class="da-table ppms_table">
					<thead>
						<tr>
							<th><b>ลำดับ</b></th>
							<th><b>ชนิด</b></th>
							<th><b>ชื่อ</b></th>
							<th><b>คำอธิบาย</b></th>
							<th><b>การจัดการ</b></th>
						</tr>
					</thead>
					<tbody >
						<?php $i=1;
							foreach($defect as $index => $row){
							?>
							<tr id="data<?php echo $row['dft_id'];?>" > 				
								<td class="indexcount"><center><?php echo $i ?></center></td>
								<td id="number<?php echo $row['dft_id']; ?>"><?php echo $row['dft_number']; ?></td>
								<td id="name<?php echo $row['dft_id']; ?>"><?php echo $row['dft_name']; ?></td>
								<td id="desc<?php echo $row['dft_id']; ?>"><?php echo $row['dft_desc']; ?></td>
								<td>
									<center>
										<!--<a href="https://localhost/KPI/index.php/OPPMS/program/index/285/2"><img src="https://localhost/KPI/images/icons/color/add.png" style="cursor:pointer" class="da-tooltip-n" title="เพิ่มโปรแกรม"></a>-->
										<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" onclick="UpdateDefectType(<?php echo $row['dft_id']; ?>)" title="แก้ไข">
										<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" onclick="DeleteDefectType(<?php echo $row['dft_id']; ?>)" title="ลบ">	
									</center>
								</td>
							</tr>
							<?php	$i++; } ?>
					</tbody>
				</table>
			</div>
		</div> <!-- da content area -->
	</div>	 <!-- da content wape -->
</div>

	<!-- dialog Create -->
<div style="display:none;" id="dialoginsert" title="เพิ่มข้อผิดพลาด" onload="setStyle();">
	<form id="create_dft" class="da-form">
		<div class="da-form-row">
			<label>Defect Type: <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input type="number" id="dft_number" name="dft_number_create" required>
			</div>	
		</div>
		<div class="da-form-row">
			<label>Defect Name: <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input type="text" id="dft_name" name="dft_name_create" required>
			</div>	
		</div>
		<div class="da-form-row">
			<label>Defect Description: <span class="required"> *</span></label>
			<div class="da-form-item large">
				<input type="textarea" id="dft_desc" name="dft_desc" required>
				<input id="dft_id" type="hidden">
			</div>	
		</div>
	</form>
</div>
	
	<!--dialog Update Defect  -->
<div style="display:none" id="dialogupdate" title="แก้ไขข้อผิดพลาด" onload="setStyle();">
	<form id="update_button" class="da-form">
		<div class="da-form-row">
			<label>Defect Type: <span class="required"> *</span></label>
			<div class="da-form-item large"> 
				<input type="number" id="dft_number2" name="dft_number_update" required>
			</div>
		</div>
		<div class="da-form-row">
			<label>Defect Name: <span class="required"> *</span></label>
			<div class="da-form-item large"> 
				<input type="text" id="dft_name2" name="dft_name_update" required>
			</div>
		</div>
		<div class="da-form-row">
			<label>Description: <span class="required"> *</span></label>
			<div class="da-form-item large"> 
				<input type="textarea" id="dft_desc2" name="dft_desc" required>
				<input id="dft_id2" type="hidden">
			</div>
		</div>
	</form>
</div>	

	<!--dialog Delete Defect Type-->
<div style="display:none;" id="dialogdelect" onload="setStyle();">
	<form class="da-form">
		<label><center>คุณต้องการที่จะทบชนิดข้อผิดพลาดนี้หรือไม่</center></label>
	</form>
</div>
</html>

<script>
	last_index = <?php echo $i;?>;
</script>
