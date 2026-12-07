<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
		<div class="panel-heading">
			<h2>ประเมินผลการศึกษา</h2>
		</div>
						<div class ="row">
						<div class="col-md-6">
							<p>ชื่อ-นามสกุล : </p>

							</br>
							<p>ชื่อหัวข้อสัมมนา : <p>
						</div>
						<div class="col-md-6">
							<p>ชื่อเรื่องการนำเสนอ :</p>
						</div>
						</div>



		</div>
	</div> <!-- จบการแสดงข้เอมูลนิสิต  -->

	</div>
</div><!--จบประเมินผล-->



<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray" >
				<div class="panel-heading">
					<h2>ตารางคะเเนน</h2>
				</div>
				<div class="panel-body scroll-pane" style="height: 200px;">


					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">

							<tr>
								<th>ลำดับ</th>
								<th>รายการ</th>
								<th>เกณฑ์คะเเนน (%)</th>
								<th>คะเเนน</th>


							</tr>



							<tr class="odd gradeX">
								<td>1</td>
								<td>คะเเนนการนำเสนอ</td>
								<td>50%</td>
								<td><center>50</center></td>
							</tr>
					</table><br>
					<div class="row">
								 <div class="col-md-1"></div>
							  	<div class="col-md-3">
										<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."evaluation"?>">
										<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>

						   		</div>
								<div class="col-md-5"></div>
								<div class="col-md-2">
										<input type="hidden" name="st_id" id="st_id" value="<?php echo (isset($row->st_id)) ? $row->st_id : "";?>">
										<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก">
										<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."evaluation"?>">
								</div>
								<div class="col-md-1"></div>
								<div class="col-md-1"></div>
					</div>
				</div>
					<div class="panel-footer"></div>
				</div>
		</div>
	</div>
	</div>
</div>
<!--จบตารางแรก-->
