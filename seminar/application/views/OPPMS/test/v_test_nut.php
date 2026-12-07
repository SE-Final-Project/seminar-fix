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
    $( document ).ready(function() {
        $(".create_project_button").click(function (){
            $("#insert_project").dialog({
				resizable: false,
				modal: true,
				title:'สร้างโปรเจค',
				width: 550,
				height: 550,
				hide: 'fade',
				buttons: {
						"บันทึก" : function(){
                         /* $.ajax({
							url: "<?php echo site_url()?>/OPPMS/project/EditProject",
							type: "post",
							data: {
								pj_id:id,
								pj_name:$("#pj_name_update").val()
							},
							success: function(){
								$("#pro_name_"+id).html($("#pj_name_update").val());
								$.jGrowl("แก้ไขข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
							},
							error: function(){
								$.jGrowl("แก้ไขข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
							}
						});*/
                        },
                    "ยกเลิก" : function(){
                        alert("<?php echo site_url()?>");
                        $(this).dialog("close");
                    }
                }	      
            });
        });
    });


</script>

<div id="da-content-wrap" class="clearfix">
    <!-- Content Area -->
    <div id="da-content-area">
		<div class="grid_4_center" >						
			<div class="da-panel-widget ppm_shadow">
				<h1 class="ppms_h1">โปรเจคของฉัน <button class="da-button green create_project_button" style="float:right;">สร้างโปรเจค</button></h1>
				
				<div id="da-ex-tabs">
					<ul>
						<li ><a href="#tab_proj"><b>Project</b></a></li>
						<li ><a href="#tab_non"><b>Non-Project</b></a></li>
					</ul>
					
					<div id="tab_proj">
						<div class="da-panel-content">
							<table id="" class="da-table ppms_table">
								<thead>
									<tr>
									<center>
										<th><b>ลำดับ</b></th>
										<th><b>ชื่อโปรเจค</b></th>
										<th><b>วันที่สร้าง</b></th>
										<th><b>ภาษา</b></th>
										<th><b>จัดการโปรเจค</b></th>
									</center>
									</tr>
								</thead>
								<tbody >
											<tr>				
												<td>
													<center><?php echo "1"; ?></center>
												</td>
												<td><?php echo "name"; ?></td>
												<td><?php echo "date"; ?></td>
												<td>
												    language
												</td>
												<td>
                                                    <img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ">	
                                                </td>
											</tr>		
								</tbody>
							</table>
						</div>
					</div>
					
					<div id="tab_non">
						<div class="da-panel-content">
							<table  id="" class="da-table ppms_table">
								<thead>
									<tr>
									<center>
										<th><b>ลำดับ</b></th>
										<th><b>ชื่อโปรเจค</b></th>
										<th><b>วันที่สร้าง</b></th>
										<th><b>ภาษา</b></th>
										<th><b>จัดการโปรเจค</b></th>
									</center>
									</tr>
								</thead>
								<tbody id="non-table-pro">
										<?php 
										$non_project_count_index = 1;
										if(isset($non_project))
											foreach($non_project as $index => $row){ 
										?>
											<tr id="pro_row_<?php echo $index; ?>">				
												<td class="non-index">
													<center><?php echo $non_project_count_index; ?></center>
												</td>
												<td id="pro_name_<?php echo $index; ?>" ><?php echo $row['name']; ?></td>
												<td><?php echo $row['date']; ?></td>
												<td>
													<?php foreach($row['language'] as $rowl){ ?>
														<?php echo $rowl." "; ?>
													<?php } ?>
												</td>
												<td>
													<center>
														<a href="<?php echo base_url();?>index.php/OPPMS/program/index/<?php echo $index."/".$row['program_type']; ?>"><img src="<?php echo base_url();?>images/icons/color/add.png" style="cursor:pointer" class="da-tooltip-n" title="เพิ่มโปรแกรม"></a>
														<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" title="แก้ไข" onclick="UpdateProject(<?php echo $index; ?>)">
														<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ" onclick="deleteProject(<?php echo $index; ?>)">	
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
				</div>	<!-- End Tab -->
			</div>  
		</div>		
	</div> <!-- da content area -->																
</div>


<!--dialog create project-->	
<div style="display:none;" id="insert_project" onload="setStyle();">
			<form id = "create_pj" class="da-form">
				<div class="da-form-row">
					<label>ชื่อโปรเจค</label>
					<div class="da-form-item large">
						<input id="pj_name" name="project_name" type="text" placeholder="ชื่อโปรเจค">
					</div>
				</div>
                	<div class="da-form-row">
					<label>ชื่อโปรเจค</label>
					<div class="da-form-item large">
						<input id="pj_name" name="project_name" type="text" placeholder="ชื่อโปรเจค">
					</div>
				</div>
			
			</form>
</div>