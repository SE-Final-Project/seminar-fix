<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">

<div class="grid_4">
		<div class="da-panel-widget ppm_shadow">
			<h1 class="ppms_h1">ตารางแผนกำหนดการ</h1>					
			<br>
			<div class="da-panel-content">				
				<!-- table -->
				<table class="da-table ppms_table" id="datatable_size">
					<!-- thead -->
					<thead>
						<tr>
							<th><center>วันที่เริ่ม</center></th>
							<th><center>วันที่หยุด</center></th>
							<th><center>สัปดาห์ </center></th>
							<th><center>PH</center></th>
							<th><center>Cum. PH</center></th>
							<th><center>AH</center></th>
							<th><center>Cum. AH</center></th>
							<th><center>PV</center></th>
							<th><center>Cum. PV</center></th>
							<th><center>EV</center></th>
							<th><center>Cum. EV</center></th>
						</tr>
					</thead> <!-- End thead -->
					<?php						
						$i=1; 
					?>	
						
					<!-- tbody -->
					<tbody id="phs_table">
					<?php						
						foreach($Schedule->result() as $row){
					?>	
						<tr>
							<td><?php echo fullDateP($row->sch_date_start); ?></td>
							<td><?php echo fullDateP($row->sch_date_stop); ?></td>
							<td><center><?php echo $row->sch_week; ?></center></td>
							<td><center><?php echo $row->sch_ph; ?></center></td>
							<td><center><?php echo $row->sch_cph; ?></center></td>
							<td><center><?php echo $row->sch_ah_decimal; ?></center></td>
							<td><center><?php echo $row->sch_cah; ?></center></td>
							<td><center><?php echo $row->sch_pv; ?></center></td>
							<td><center><?php echo $row->sch_cpv; ?></center></td>
							<td><center><?php echo $row->sch_ev; ?></center></td>
							<td><center><?php echo $row->sch_cev; ?></center></td>
						</tr>
							<?php } ?> 
					</tbody> <!-- End tbody -->
				
				</table> <!-- End table -->
			</div> <!-- End da panel content -->
		</div> <!-- End da panel widget -->
	</div>
