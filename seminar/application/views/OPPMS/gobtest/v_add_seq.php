<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area" >
		<div class="grid_4_center">
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
				<h1 class="ppm_h1"> this is my site</h1>
				<br>

				<div class="da-panael-content">

					<table id="da-ex-datatable-numberpaging" class="da-table dataTable">
					
						<thead>
										<tr>
											<th>No.</th>
											<th>login</th>
											<th>id</th>

											<th>name</th>
											<th>Tool</th>
										</tr>
						</thead>
						<tbody class="table_dft">
							<?php
								$i =1;
								foreach($pj as $row){?>
							<tr id="rm<?php echo $row->pj_id;?>">
									<td><?php echo $i; ?></td>
									<td><?php echo $row->pj_std_id;?></td>
									<td><?php echo $row->pj_id;?></td>
									<td><?php echo $row->pj_name;?></td>

									
									<td><button onclick="uppass(<?php echo $row->pj_id;?>)">up</button></td>
							</tr>
								<?php $i++; } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<script>
		function uppass(pjid){
				$.ajax({
					url: "<?php echo base_url(); ?>index.php/OPPMS/gobtest/admin/up_seqprogram/",
					type: "post",
					dataType: 'json',
					data: {
						pj_id : pjid
					},
					success: function(result){
						//alert("success");
						console.log(result);
						$("#rm"+pjid).remove();
					}
				}); 
		}


	</script>
</div>
