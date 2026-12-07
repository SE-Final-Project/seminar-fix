<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bluegray">
                <div class="panel-heading">
                    <h2>ประวัติเอกสาร</h2>
                </div>
                <div class="panel-body">
					<form action="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."preview/load_file"?>" class="form-horizontal" method="POST">
					<div class="row">
						<div class="form-group">
							<label class="col-sm-2 control-label">ประเภทเอกสาร :	</label>
							<div class="col-sm-4">
								<select class="form-control" id="source">
										<option value="powerpoint">เอกสารประกอบบทความ</option>
										<option value="summary">เอกสารสรุป</option>
										<option value="paper">เอกสารต้นฉบับ</option>
								</select>
							</div>
							<label class="col-sm-2 control-label">ปีการศึกษา :	</label>
							<div class="col-sm-3">
								<select class="form-control" id="year">
								<?php
									if ($rs_pv->num_rows > 0){
										$i = 0;
										foreach ($rs_pv->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
								?>
										<option value="<?php echo $row->ps_year;?>"><?php echo $row->ps_year;?></option>

										<?php
										$i++;
										}
									} ?>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group">
							<label class="col-sm-2 control-label">ชื่อเอกสาร :	</label>
						<div class="col-md-6">
							<input type="text" class="form-control">
						</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group">
							<label class="col-sm-2 control-label">ผู้จัดทำ :	</label>
						<div class="col-md-6">
							<input type="text" class="form-control">
						</div>
						</div>
					</div>
					<div class="row">
								  <div class="col-md-1"></div>
							  	<div class="col-md-3">
										<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
						   		</div>
									<div class="col-md-5"></div>
									<div class="col-md-2">
										<input type="hidden" name="st_id" id="st_id" value="<?php echo (isset($row->st_id)) ? $row->st_id : "";?>">
										<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก">
									</div>
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
						</div>
					</form> <!--End Form-->

				</div> <!--End Body-->
            </div> <!--End panel-default-->
        </div> <!--End Col-->
    </div> <!--End Row-->
</div> <!--End Widget-->

<div data-widget-group="group2">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray">
				<div class="panel-heading">
					<h2>ผลการค้นหา</h2>
					<div class="panel-ctrls"></div>
				</div>
				<div class="panel-body no-padding">
					<table  id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th><center>ลำดับ</center></th>
								<th><center>เอกสารประกอบบทความ</center></th>
								<th><center>ปีการศึกษา</center></th>
								<th><center>ผู้จัดทำ</center></th>
								<th><center>ดาวน์โหลดเอกสาร</center></th>
							</tr>
						</thead>
						<tbody>
						<?php
							if ($rs_pa->num_rows > 0){
								$i = 0;
								foreach ($rs_pa->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
								  $i++;
						?>
							<tr>
								<td><center><?php echo $i;?></center></td>
								<td><center><?php echo $row->pos_presentation.".".$row->pos_type_presentation;; ?></center></td>
								<td><center><?php echo $row->ps_year; ?></center></td>
								<td><center><?php echo $row->ps_name;?></center></td>
								<td>
									<center>
									<a href="<?php echo site_url('sms/preview/load_file/'.$row->pos_id); ?>" id="preview" name="preview">
									<img src="<?php echo base_url().$this->config->item('img_preview');?>">
									</a>
									</center>
								</td>
							</tr>
							<?php
								}
							} ?>
						</tbody>
					</table>
				</div> <!--End Body-->
				<div class="panel-footer"></div>
			</div> <!--End panel-default-->
        </div> <!--End Col-->
    </div> <!--End Row-->
</div> <!--End Widget-->


<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/datatables/dataTables.bootstrap.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/demo/demo-datatables.js"></script>
