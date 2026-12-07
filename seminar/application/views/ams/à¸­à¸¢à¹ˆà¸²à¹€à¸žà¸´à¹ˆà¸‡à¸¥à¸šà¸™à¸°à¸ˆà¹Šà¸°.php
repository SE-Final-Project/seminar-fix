<div data-widget-group="group1">
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-default" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
					<h2>ตารางแสดงตัวอย่าง</h2>
					<div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
					<div class="options">

					</div>
				</div>
				<div class="panel-body">
					<p>สำหรับแสดงตัวอย่างในการเชื่อมต่อฐานข้อมูลตาราง <code>amis_text_section</code> ในฐานข้อมูล  <code>se_ams</code></p>
					<table class="table m-n">
						<thead>
							<tr>
								<th>#</th>
								<th>ข้อความส่วน</th>
								
								

							</tr>
							</tr>
								
						</thead>
							
						<tbody>
						<?php foreach($test->result() as $index => $val){ ?>
							<tr>
								<td><?php echo ($index)+1; ?></td>
								<td><?php echo $val->ts_name; ?></td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
					<th>เพิ่มข้อมูล</th>
					<input type="text" name="ts_name" value=""><input type="submit" value="บันทึก">
				</div>
			</div>
		</div>
	</div>
</div>