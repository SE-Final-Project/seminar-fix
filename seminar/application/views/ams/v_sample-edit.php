
<div class="panel-body">
					<div class="tab-content">
						<div class="tab-pane active" id="horizontal-form">
							<form class="form-horizontal" action="<?php echo site_url('ams/c_sample/update');?>" method="POST">
								<div class="form-group">
									<label for="focusedinput" class="col-sm-2 control-label">ข้อความส่วน</label>
									<div class="col-sm-8">
										<input type="text" class="form-control" id="focusedinput" placeholder="Default Input" name="ts_name" value="<?php echo $test[0]->ts_name;?>"/>
										<input type="hidden" name="ts_id" value="<?php echo $test[0]->ts_id;?>"/>
									</div>
									<div class="col-sm-2">
										<input type="submit" value="บันทึก"/>
									</div>
								</div>
							</form>
						</div>
					
						
						
					</div>
				</div>

<script>
function edit(id){
	
}
</script>