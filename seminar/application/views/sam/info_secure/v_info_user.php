<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray">
			<div class="panel-heading" >
				<h2>รายงานข้อผิดพลาด</h2>
			</div>
			<div class="panel-body">
				<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block ;">
					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">ข้อผิดพลาดที่พบ</label>
						<div class="col-md-6">
							<textarea class="form-control" placeholder="รายละเอียดข้อผิดพลาดที่พบ"></textarea>	
						</div>
					</div>
						<br>

					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">ระดับความสำคัญ</label>
						<div class="col-md-6">
							<select id='part' name='part' class='form-control'>
									<option value="H" >มาก</option>
									<option value="M" >ปานกลาง</option>
									<option value="L" >น้อย</option>
							</select>
						</div>
					</div>
						<br>

					<div class="row">
						<label class="col-sm-4 control-label" style="text-align:right">ระดับความเสี่ยง</label>
							<div class="col-md-6">
								<select id='part' name='part' class='form-control' >
									<option value="High" >สูง</option>
									<option value="Medium" >ปานกลาง</option>
									<option value="Low" >ต่ำ</option>
								</select>
							</div>
					</div>
						<br>

					<div class="row">
						<label class='col-sm-4 control-label' style='text-align:right'>ช้อเสนอแนะ</label>
							<div class='col-md-6'>
								<textarea class="form-control" placeholder="ข้อเสนอแนะ"></textarea>
							</div>
					</div>
						<br>

						<br>

						<br>

					<div class="form-group">
					<div class="col-xs-12">
						<button style="margin:5px" type="reset" class="btn-default btn" >เคลียร์ข้อมูล</button>
						<button style="margin:5px" type="button"  class="btn-success btn pull-right" >บันทึก</button>
					</div>
				</div>

					</fieldset>
				</div>
		<div class="tab-pane" id="codewizard">
		<pre class="prettyprint linenums"></pre>
		</div>
				</div>
			</div>
		</div>
	</div>
</div>
	
<div class="panel panel-bluegray">
    <div class="panel-heading">
      	<h2>รายละเอียดข้อผิดพลาด</h2>
    <div class="panel-ctrls"></div>
    </div>
    <div class="panel-body no-padding">
      	<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
      		<thead>
      			<tr class="info">
                    <th style="text-align:center">ลำดับ</th>
                    <th style="text-align:center">ข้อผิดพลาดที่พบ</th>
					<th style="text-align:center">ระดับความสำคัญ</th>
					<th style="text-align:center">ระดับความเสี่ยง</th>
					<th style="text-align:center">วันที่บันทึก</th>
					<th style="text-align:center">สถานะ</th>
      			</tr>
      		</thead>
      		<tbody>
      			<tr>
      				<td style="text-align:center">1</td>
      				<td>กดบันทึกไม่ได้</td>
      				<td>มาก</td>
      				<td>ปานกลาง</td>
      				<td style="text-align:center">22 กุมภาพันธ์ 2560</td>
      				<td>รอดำเนินการ</td>
      			</tr>
            </tbody>
      	</table>
    </div>
    <div class="panel-footer"></div>
</div>
