<?php 
// pre($rs_stu_date);
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=เช็คชื่อนิสิตวิชาสัมมนา.xls");
?>
<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%" border='1'>
	<thead>
		<tr>
			<th style="text-align:center;" width = "2%">ลำดับ</th>
			<th style="text-align:center;" width = "3%">รหัสนิสิต</th>
			<th style="text-align:center;" width = "6%">ชื่อ - นามสกุล</th>
			<?php foreach ($rs_date as $index2 => $value) { ?>
				<th style="width: 3%;">
					<center><?php echo abbreDate2($value->stu_date_head); ?></center>
				</th>
			<?php } ?>
		</tr>
	</thead>
	<tbody id="table_body">
	<?php if(!empty($rs_stu_date)){ 
			$i = 1;
			$sum_date = 0;
			foreach($rs_stu_date as $index => $key){?>
				<tr>
					<td align="center"><?php echo $i;?></td>
					<td align="center"><?php echo $key['code'];?></td>
					<td><?php echo $key['name'];?></td>
					<?php foreach ($rs_date as $index2 => $value) { ?>
						<td align="center">
							<?php 
								echo $key[$value->stu_date_head]['date'];
							?>
						</td>
					<?php } ?>
				</tr>
	<?php 		$i++;
			}
		} 
	?>
	</tbody>
</table>