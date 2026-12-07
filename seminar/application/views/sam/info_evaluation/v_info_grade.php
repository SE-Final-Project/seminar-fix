<!--
* v_info_grade
* show status seminar
* @input -
* @output Status seminar
* @author Siwakorn Yomsatienkul,Khemjira Sirikeasaechon
* @Create Date 2561-02-06
* @Update Date 2562-02-17
-->
<?PHPinclude(dirname(dirname(__FILE__))."/v_sam_main.php");?>
<style>
  #col1{
    color: #e6e6e6;}
  #col2{
    color: #e6e6e6;}
  #col3{
		color: #e6e6e6;}
  #col5{
    color: red;}
</style>

<!--Step Tap-->
<div class="panel panel-bluegray">
	<div class="panel-body">
		<center>
	    <div class="row">
				<label class="col-sm-4 control-label" id="col1">
		        <b>ขั้นตอนที่ 1</b><br>
						เสนอเรื่องสัมมนา
				</label>
				<label class="col-md-4 control-label" id="col2">
					<b>ขั้นตอนที่ 2</b><br>
					ส่งเอกสารหลังการสัมมนา
				</label>
				<label class="col-md-4 control-label" id="col4">
		      <b>ขั้นตอนที่ 3</b><br>
					ดูผลการสัมมนา
				</label>
			</div> <!--End Row-->
		</center>
	</div> <!--End body-->
</div>

<div class="panel" >
	<div class="panel-heading panel_table_iserl">
		<h2>ดูผลการสัมมนา</h2>
		<div class="panel-ctrls" data-actions-container="" <!--data-action-collapse='{"target"; ".panel-body"}'-->
		</div>
	</div><!--End heading-->
		<div class="panel-body">

				<table class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" width="100%" border="1">
          <thead>
  					<tr class="info">
  						<th style="text-align:center">รหัสวิชา</th>
  						<th style="text-align:center">ชื่อวิชา</th>
  						<th style="text-align:center">หน่วยกิต</th>
  						<th style="text-align:center">ผลการสัมมนา</th>
  					</tr>
          </thead>
					<tbody>
						<tr>
							<td style="text-align:center">888417</td>
							<td> สัมมนาวิศวกรรมซอฟต์แวร์ (Software Engineering Seminar) </td>
							<td style="text-align:center">1</td>
							<td style="text-align:center">
							<?php
								if($qu_ps_detail->is_evaluated == '1'){
									echo "ผ่านการสัมมนา";
								}else{
									echo "ไม่ผ่านการสัมมนา";
								}
							?>
							</td>
						</tr>
					</tbody>
				</table>

		</div> <!--End body-->
	</div> <!--End class panel-->
<!--End Seminar Result Table-->
