
<!--Stylesheet -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet 
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
-->
<style>
div#da-ex-datatable-numberpaging_wrapper.dataTables_wrapper
{
	border:1px solid #CACACA;
	
}
.ppm_shadow
{
	box-shadow: 2px 3px 9px -1px rgba(0,0,0,0.20);
}

.ppm_table
{
	width:100%;
	border: 1px solid #CACACA;
}

.ppm_table th,td 
{
	text-align: center; 
}

.ppm_h1
{
	font-weight:bold; 
	font-size:26px; 
	border-bottom:5px solid #0D7CD9;
}

.text_red 
{
	color: #FF3300;
}

.text_yellow 
{
	color: #FFFF66;
}
.text_green 
{
	color: #00FF00;
}
.text_complete{
	color: aliceblue;
}

.text_orange 
{
	color: #FBA300;
}


.ppm_table tbody tr:hover
{
	background-color: #A1D3FD;
}
</style>

<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area" >
		<div class="grid_4_center">	
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
				<h1 class="ppm_h1"> this is my site</h1>
				<br>
				<div>
				<div class="da-panael-content"> 
					<table  class="da-table ppm_table">
						<thead>
										<tr>
											<th>	ลำดับ</th>
											<th>ชนิด </th>
											<th>ชื่อ</th>
											<th>คำอธิบาย</th>
											<th> การจัดการ </th>
										</tr>
						</thead>
						<tbody class="table_dft">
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
												<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" title="แก้ไข" >
												
												<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ" >	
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
					<button class="da-button red create_defect_type_button" style="width:100%; height: 50 px;">+ เพิ่มข้อผิดพลาด</button>
					<?php echo $i+1;?>
				</div>
				</div>
		</div>
	</div>
</div>


<!-- dialog -->
<div style="display:none;" id="insert_defect" title="เพิ่มข้อผิดพลาด" onload="setStyle();">
		<form id="create_dft" class="da-form">
		
				<div class="da-form-row">
					<label>Defect Type : <span class="required"> *</span></label>
					<div class="da-form-item large">
						<input id="dft_number" type="text" name="dft_number_create" required>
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

<script>
	last_index = <?php echo $i+1;?>;

$( document ).ready(function() {
	$('#create_dft').validate({
		rules:{	
		dft_number_create: {
					required: true,
					number: true,
					min:0,
					digits: true
				},
				dft_name_create: {
					required: true
				},
				dft_desc: {
					required: true
				}
		}
	});
	
	$(".create_defect_type_button").click(function (){
		$("#insert_defect").dialog({
				resizable: false,
				modal: true,
				title:'mydialog',
				width: 550,
				height: 550,
				buttons: {
						'submit':function(){
							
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
								$('da-form').reset();
							}else{
								$.jGrowl("กรอกข้อมูลไม่ครบ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
							}
						},
						'cancel':function(){
								$(this).dialog("close");
								$('da-form').reset();
							}
							
					
				}
		});
	});
});

	function ReCount(){
		$('.indexcount').each(function(index){
			index++;
			$(this).html("<center>"+index+"</center>");
		});
}
	
</script>
