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
											<th>Name</th>

											<th>password</th>
											<th>Tool</th>
										</tr>
						</thead>
						<tbody class="table_dft">
							<?php
								$i =1;
								foreach($umsus->result() as $row){?>
								<tr id="rm<?php echo $row->UsID;?>">
									<td><?php echo $i; ?></td>
									<td id ="std_id"><?php echo $row->UsLogin;?></td>
									<td><?php echo $row->UsName;?></td>

									<td><?php echo $row->UsPassword;?></td>
									<td><button onclick="uppass(<?php echo $row->UsID;?>,<?php echo $row->UsLogin;?>)">up</button></td>
							</tr>
								<?php $i++; } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<script>
		function uppass(id,pass){
				$.ajax({
					url: "<?php echo base_url(); ?>index.php/OPPMS/gobtest/admin/uppass/"+pass+"/"+id,
					type: "post",
					data: {
						UsID : id,
						UsPassword : pass
					},
					success: function(result){
						alert("success");
						console.log(result);
					//	$("#rm"+id).remove();
					}
				});
		}


	</script>
</div>
