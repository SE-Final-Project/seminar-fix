<style>
	table.da-table {
		border-collapse: collapse;
	}
</style>
<div class="grid_35">
	<div class="da-panel">
		<div class="da-panel-header">
			<span class="da-panel-title">
				<img src="https://10.51.4.22/sestandard/images/icons/black/16/computer_imac.png" alt="">
					รายงานสรุปการจำหน่ายโทรศัทพ์มือถือ
				<input id="close" type="image" src="https://10.51.4.22/sestandard//images/icons/color/cancel.png" align="right" style="display: none;">
				<input id="sorting" type="image" src="https://10.51.4.22/sestandard//images/icons/color/zones.png" align="right">
			</span>
		</div>
		<div class="da-panel-content with-padding ui-sortable ui-sortable-disabled" id="access">
		<form class="da-form" action="#" method="POST" id="myForm" name="myForm">
			<div class="da-form-inline">
				<div class="da-form-row">
					<label>แสดงผล</label>
					<div class="da-form-item">
						
					</div>
				</div>
				<div class="da-form-row">
					<label>จำนวน</label>
					<div class="da-form-item small">
					
					</div>
				</div>
				<div class="da-form-row">
					<label>ยอดขาย</label>
					<div class="da-form-item small">
					
					</div>
				</div>
				<div class="da-form-row">
					<label>เลือกพนักงาน</label>
					<div class="da-form-item">
						
					</div>
				</div>
				<div class="da-form-row">
					<label>วันที่ขาย</label>
					<div class="da-form-item">
					
					</div>
				</div>
				<div class="da-button-row">
					<input type="reset" value="Reset" class="da-button gray left" />
					
					<input type="hidden" value="ค้นหา" name="submit_form"/>
					<a href="#" class="da-button blue right" style="">
						ส่งออก excel
						<img src="https://10.51.4.22/sestandard/images/icons/color/doc_excel_csv.png" alt="">
                    </a>
					<a href="#"  onclick="sub_form()" class="da-button green right" style="">
						ค้นหา
                    </a>
				</div>
			</div>
		</form>     
		<table id="da-ex-datatable" class="da-table">
			<thead>
				<tr>
					<th>ลำดับ</th>
					<th>ชื่อ</th>
					<th>จำนวน</th>
					<th>ยอดขาย</th>
					<th>พนักงานขาย</th>
					<th>ดำเนินการ</th>
				</tr>
			</thead>
			<tbody  id = "borad" >
					
				<?php $i=1;
					  $x=0;
					  $z=0;
					   foreach ($m as $row){
						   
					   }
					  $arrlength = count($row);
					  
					  for($x = 0; $x < 3; $x++){
						
					?>
				<tr>
					<td><?php echo $i; ?></td>
					<td><?php echo $m->br_name[$x]; ?></td>
					<td><?php echo $m->item[$x]; ?></td>
					<td><?php echo $m->price[$x]; ?></td>
					<td><?php do{
								$z++;
									echo $m->seller[$z];
							}while($m->br_name[$x]==$m->selltype[$z]);
							?>
					</td>
					<td id ="tool" onclick="show(<?php echo $m->br_id[$x];?>)">Show</td>
				</tr>
				<?php  $i++; }  ?>
				
			
			</tbody>
			
		</table>								
				
											
		</div>
	</div>
</div>
<script>
$(document).ready(function (){
	$('#tool').click(function(){
		$(this).html("hide");
	});

});
</script>