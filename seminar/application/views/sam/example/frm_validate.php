
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default">
			<div class="panel-heading" >
				<h2>Example Form validate</h2>
				<code>ตัวอย่างที่ :: <?php echo $this->config->item("sms_folder")."example/frm_validate";?></code>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body">
				
				<form action="#" method="" class="form-horizontal row-border"  id="validate-form" data-parsley-validate >
					<div class="form-group">
						<label class="col-sm-2 control-label">Simplest Input</label>
						<div class="col-sm-8" >
							<input type="text" name="sample_input" id="sample_input" class="form-control" required />
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label">Select Box</label>
						<div class="col-sm-8" >
							<select name="sample_select" id="sample_select" class="form-control" required >
								<option value="">--- กรุณาระบุ ---</option>
								<option value="1">option 1</option>
								<option value="2">option 2</option>
								<option value="3">option 3</option>
							</select>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-2 control-label">Inline Checkbox</label>
						<div class="col-sm-8"  >
							<label class="checkbox-inline icheck">
								<input type="checkbox" name="sample_checkbox" id="inlinecheckbox1" value="option1"> Option 1
							</label>
							<label class="checkbox-inline icheck">
								<input type="checkbox" name="sample_checkbox" id="inlinecheckbox2" value="option2"> Option 2
							</label>
							<label class="checkbox-inline icheck">
								<input type="checkbox" name="sample_checkbox" id="inlinecheckbox3" value="option3"> Option 3
							</label>
						</div>
					</div>
				
					<div class="panel-footer">
						<div class="form-group">
							<button style="margin:5px" type="reset" id="btn_reset" class="btn-default btn">เคลียร์</button>
							<button style="margin:5px" id="btn_cancle" class="btn-danger btn pull-right">ยกเลิก</button>
							<button style="margin:5px" type="submit" id="btn_submit" class="btn-success btn pull-right" >บันทึก</button> <!-- onclick="frm_validate(this.form.id)" -->
						</div>
					</div>
			
				</form>
				
			</div>
			
		</div>
	</div>
</div>