<style>

</style>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4_center">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>รายชื่อนักศึกษาที่ยังไม่เข้าทำแบบประเมิน</b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<div class="da-panel-content" style="border:1px solid #CACACA" >
					<table id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
							<tr>
								<th style="text-align:center; width:15%; font-weight: bold;">ลำดับ</th>
								<th style="text-align:center; width:20%; font-weight: bold;">รหัส</th>
								<th style="text-align:center; width:40%; font-weight: bold;">ชื่อ - นามสกุล</th>
								<th style="text-align:center; width:25%; font-weight: bold;">สถานะการศึกษา</th>
							</tr>
						</thead>
						<tbody>
							<?php $no=1; if(isset($result)){ foreach($result as $row){ 
								?>
							<tr>
							<td style="text-align:center"><?php echo $no; $no++; ?></td>
							<td style="text-align:center"><?php echo $row['stdCode']; ?></td>
							<td style="text-align:center"><?php echo $row['prefixNameFull'].$row['stdName']."  ".$row['stdSurname']; ?></td>
							<td style="text-align:center"><?php echo $row['sstName']; ?></td>
							</tr>
							<?php } } ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>                    
		</div>  

	</div>
</div>