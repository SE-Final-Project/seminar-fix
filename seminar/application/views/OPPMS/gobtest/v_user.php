<!--Stylesheet -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<script>
function DeleteUser(id){
	
	$("#drt_delete").dialog({
		resizable: false,
		modal: true,
		title: "ลบข้อผิดพลาด",
		width: 400,
		height: 200,
		buttons:{
			"ยืนยัน" : function(){
				$.ajax({
					url: "<?php echo base_url(); ?>index.php/OPPMS/gobtest/camp/DeleteUser",
					type: "post",
					data: {
						us_id : id
					},
					success: function(result){
						$("#us_id"+id).remove();
					
					}
				});

				$(this).dialog("close");
			},
			"ยกเลิก" : function(){
				$(this).dialog("close");
			}
		}
	});
	
	
}


</script>
<!--dialog Delete defect type-->	
<div style="display:none;" id="drt_delete" onload="setStyle();">
		<form class="da-form">
				<label><center>คุณแน่ใจที่จะลบข้อผิดพลาด?</center></label>
		</form>
</div>

 <div id="da-content-area">
		<div class="grid_4_center">	
			<div class="da-panel-content">
				
				<form action="<?php echo base_url();?>index.php/OPPMS/gobtest/camp/Adduser" method ='POST'>
				
						First name: <input type="text" name="FirstName" >
						Last name: <input type="text" name="LastName" >
						Email: <input type="text" name="Email" >
						Tel: <input type="text" name="Tel" ><br>
						<input type="submit" value="Submit">
						<button type="reset" value="Reset">Reset</button>
				</form>
			</div>
		</div>
</div>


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
								<th>Firstname</th>
								<th>Lastname</th>  
								<th>Email</th>
								<th>Tel</th>
								<th>Tools</th>
							</tr>
						</thead>
						<tbody id="table_dft">
							 <?php 
								foreach($us->result() as $row){
							?>
						<tr id= "us_id<?php echo $row->us_id;?>">
							<td><?php echo $row->us_fname;?></td>
							<td><?php echo $row->us_lname;?></td>  
							<td><?php echo $row->us_email;?></td>
								<td><?php echo $row->us_tel;?></td>
								<td>
									<center>
										<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" title="แก้ไข" onclick="UpdateUser(<?php echo $row->us_id;?>)">
												
										<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ" onclick="DeleteUser(<?php echo $row->us_id; ?>)">	
									</center>
								</td>
						</tr>
							<?php } ?>
								
						</tbody>
						</table>
					</div>
				</div>  
			</div>
		</div> <!-- da content area -->
	</div> <!-- da content wape -->
</div>

