<style>
table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
}
tr:nth-child(even) {
    background-color: #dddddd;
}
</style>
<html>
<h1>รายการข้อผิดพลาด<h1>
<table>
<tr>
	<th>ลำดับ</th>
	<th>ชื่อ</th>
	<th>ข้อผิดพลาดที่พบ</th>
	<th>ระดับความสำคัญ</th>
	<th>ระดับความเสี่ยง</th>
	<th>วันที่แจ้ง</th>
	<th>สถานนะ</th>
</tr>
<tr>
	<td>1</td>
	<td>Error 404</td>
	<td></td>
	<td></td>
	<td></td>
	<td>2/24/2017</td>
	<td><button>แก้ไข</button></td>
</tr>
<tr>
	<td>2</td>
	<td>Error 404</td>
	<td></td>
	<td></td>
	<td></td>
	<td>2/24/2017</td>
	<td><button>แก้ไข</button></td>
</tr>
<tr>
	<td>3</td>
	<td>SQL Error</td>
	<td></td>
	<td></td>
	<td></td>
	<td>2/24/2017</td>
	<td><a data-toggle="modal" href="#myModal" id="Modal_1"><button>แก้ไข</button></a></td>
</tr>
</table>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">รายระเอียด</h2>
    		</div>
			<div class="modal-body " >

				<div class="alert alert-dismissable alert-danger" id="warning_danger" style="display:none;">
					<i class="ti ti-close"></i>&nbsp;<span id="txt" />
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				</div>

				<form id="frm_person"  method="post" action="<?php echo site_url()."/".$this->config->item("sms_folder");?>secure_admin/mosnaja" class="form-horizontal row-border" data-parsley-validate>

					<div class="panel-body no-padding">
						<div data-widget-group="group1">
							<div class="row">
								<div class="col-md-12">
									ข้อผิดพลาดที่พบ : XXX<br>
									ระดับความสำคัญ : XXX<br>
									ระดับความเสี่ยง : XXX<br>
									ข้อเสนอแนะ : ---<br>
									ได้รับการแก้ไข : <select>
												  <option value="volvo">Volvo</option>
												  <option value="saab">Saab</option>
												  <option value="mercedes">Mercedes</option>
												  <option value="audi">Audi</option>
												</select>
								</div>
							</div>
						</div>
    				</div>


				<div class="form-group">
					<div class="col-xs-12">
						<button style="margin:5px" type="reset" class="btn-default btn" >เคลียร์ข้อมูล</button>
						<button style="margin:5px" type="submit"  class="btn-success btn pull-right">บันทึก</button>
					</div>
				</div>
			</form>
			</div>

    	</div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</html>
