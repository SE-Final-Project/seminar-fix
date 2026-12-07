<link type="text/css" href="<?php echo base_url();?>assets/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet">
<link type="text/css" href="<?php echo base_url();?>assets/plugins/datatables/dataTables.themify.css" rel="stylesheet">
<div class="col-md-12">
	<div class="tab-container tab-default"> 
		<ul class="nav nav-tabs">
			<?php
				foreach($rs_status as $index2 => $value) { ?>
					<li class="<?php echo ($index2 == 1) ? 'active' :'';?>" ><a href="#report<?php echo $index2;?>" data-toggle="tab" ><?php echo $value; ?></a></li>
				<?php } ?>
		</ul>
		<div class="tab-content">
			<?php foreach($rs_status as $index2 => $value) { ?>
			<script type="text/javascript">
				//function AUTO Datatable
				$(document).ready(function() {
					var DataTable<?php echo $index2; ?> = $("#DataTable<?php echo $index2; ?>").DataTable({
						"language": {
							"lengthMenu": "_MENU_",
							"zeroRecords": "<center>ไม่พบรายการ<center>",
							"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
							"infoEmpty": "ไม่พบรายการ",
							"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
							"paginate": {
								"next": "ถัดไป",
								"previous": "ย้อนกลับ"
							}
							,"searchPlaceholder": "ค้นหา"
						},
						"createdRow": function (row, data, index) {
							$.each(row,function(index) {
								$(row).addClass('tr_table');
							});
						}
					});
				});
			 </script>
			<div class="tab-pane <?php echo ($index2==1)?'active':'';?>" id="report<?php echo $index2;?>">
				<?php //echo $index2; ?>
				<div class="panel-body">
					<table id="DataTable<?php echo $index2; ?>" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						<thead>
							<tr> 
								<th style="text-align:center;" >#</th>
								<th style="text-align:center;">รหัสนิสิต</th>
								<th style="text-align:center;" >ชื่อ - สกุล</th>
							</tr>
						</thead>
						<tbody>
						<?php //pre($rs_person_pop); 
						$i = 1;
						foreach($rs_person_pop as $rs ){
							if($index2 == $rs->asch_as_id){
						?>
						 <tr>
							<td style="text-align:center; width = "10%""><?php echo $i++; ?></td>
							<td style="text-align:center; width = "10%""><?php echo $rs->ps_code; ?></td>
							<td><?php echo $rs->ps_name; ?></td>
						 </tr>
						<?php }
						} ?>
						</tbody>
					</table>
				</div>
			</div>
			<?php }?>
		</div>
	</div>
</div>
