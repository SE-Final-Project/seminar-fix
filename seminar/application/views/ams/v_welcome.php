<div class="panel-body">
					<div class="tab-content">
						<div class="tab-pane active" id="horizontal-form">
							<form class="form-horizontal" action="<?php echo site_url('ams/c_base_data/insert');?>" method="POST">
								<div class="form-group">
									<label for="focusedinput" class="col-sm-2 control-label">เพิ่มข้อมูล</label>
									<div class="col-sm-8">
										<input type="text" class="form-control" id="focusedinput" placeholder="กรอกข้อมูล" name="ts_name">
										<input type="text" class="form-control" id="focusedinput" placeholder="กรอกข้อมูล" name="ts_name2">
										<input type="text" class="form-control" id="focusedinput" placeholder="กรอกข้อมูล" name="ts_name3">
										<input type="text" class="form-control" id="focusedinput" placeholder="กรอกข้อมูล" name="ts_name4">
									</div>
									<div class="col-sm-2">
										 <input type="submit" value="บันทึก"/> 
									</div>
								</div>
							</form>
						</div>
					
						
						
					</div>
				</div>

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
								<th>จัดการข้อม</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($test->result() as $index => $val){ ?>
							<tr>
								<td><?php echo ($index)+1; ?></td>
								<td><?php echo $val->ts_name; ?></td>
								<td>
									<a href ="<?php echo site_url('ams/c_base_data/update_view').'/'.$val->ts_id;?>" class="btn btn-warning">
											<i class ="ti ti-pencil"></i></a>					


									
									<a href ="<?php echo site_url('ams/c_base_data/delete_ts').'/'.$val->ts_id;?>" class="btn btn-danger">
											<i class ="ti ti-close"></i>
										</a>
								</td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>