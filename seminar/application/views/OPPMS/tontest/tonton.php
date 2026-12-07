<div id="da-ex-tabs">
					<ul>
						<li ><a href="#tab_proj"><b>Project</b></a></li>
						<li ><a href="#tab_non"><b>Non-Project</b></a></li>
					</ul>
					
					<div id="tab_proj">
						<div>
						<button class="da-button blue create_project_button" data-project-type="1" style="float:right;">สร้างโปรเจค</button>
						</div>
						<div class="da-panel-content" style="margin-top: 40px;">
							<table id="" class="da-table ppms_table">
								<thead>
									<tr>
									<center>
										<th><b>ลำดับ</b></th>
										<th><b>ชื่อโปรเจค</b></th>
										<th><b>วันที่สร้าง</b></th>
										<th><b>ภาษา</b></th>
										<th><b>ดำเนินการ</b></th>
									</center>
									</tr>
								</thead>
								<tbody id="pro-table-pro" data-project-type="pro-">
										<?php 
										$project_count_index = 1;
										if($project==NULL){
										echo "<tr id='pro-not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
										}
										if(isset($project))
											foreach($project as $index => $row){ 
										?>
											<tr id="pro_row_<?php echo $index; ?>">				
												<td class="pro-index" >
													<center><?php echo $project_count_index; ?></center>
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
														<a href="<?php echo base_url();?>index.php/OPPMS/program/index/<?php echo $index."/".$row['program_type']; ?>"><img src="<?php echo base_url();?>images/icons/color/application_edit.png" style="cursor:pointer" class="da-tooltip-n" title="เพิ่มโปรแกรม"></a>
														<img src="<?php echo base_url();?>images/icons/color/pencil.png" style="cursor:pointer" class="da-tooltip-n" title="แก้ไข" onclick="UpdateProject(<?php echo $index; ?>)">
														<img src="<?php echo base_url();?>images/icons/color/cross.png" style="cursor:pointer" class="da-tooltip-n" title="ลบ" onclick="deleteProject(<?php echo $index; ?>)">	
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
					
					<div id="tab_non">
						<div>
						<button class="da-button blue create_project_button" data-project-type="2" style="float:right;">สร้างโปรเจค</button>
						</div>
						<div class="da-panel-content" style="margin-top: 40px;">
							<table  id="" class="da-table ppms_table" >
								<thead>
									<tr>
									<center>
										<th><b>ลำดับ</b></th>
										<th><b>ชื่อโปรเจค</b></th>
										<th><b>วันที่สร้าง</b></th>
										<th><b>ภาษา</b></th>
										<th><b>ดำเนินการ</b></th>
									</center>
									</tr>
								</thead>
								<tbody id="non-table-pro" data-project-type="non-">
										<?php 
										$non_project_count_index = 1;
										if($non_project==NULL){
										echo "<tr id='non-not_data'><td colspan='6'>ไม่มีข้อมูล</td></tr>";
										}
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
														<a href="<?php echo base_url();?>index.php/OPPMS/program/index/<?php echo $index."/".$row['program_type']; ?>"><img src="<?php echo base_url();?>images/icons/color/application_edit.png" style="cursor:pointer" class="da-tooltip-n" title="เพิ่มโปรแกรม"></a>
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
				</di