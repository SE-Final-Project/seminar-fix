<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->

<script type="text/javascript">
$(document).ready(function(){
	$("#save0").click(function () {
		alert("here?");
	});
	$('.example').dataTable({
    	"language": {
    		"lengthMenu": "_MENU_"
    	}
    });
	
});
</script>


		<div class="row">
			<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
				<div class="panel-heading ">
					<h2>รายชื่อผู้ส่งหัวข้อสัมมนา</h2>
				

				</div>
				<div class="panel panel-teal" data-widget='{"draggable": "false"}'>

					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
							<?php if(count($rs_sa3)) { ?>
								<div class="tab-container tab-left tab-default">
									<ul class="nav nav-tabs">
									<?php foreach ($rs_sa->result() as $key => $value) { ?>
										<li class="<?php echo ($key==0)?'active':'';?>"><a href="#item<?php echo $key;?>" data-toggle="tab"><?php echo $value->thm_title;?></a></li>
									<?php } //end check gp num?>
									</ul>
									<div class="tab-content">
									<?php foreach ($rs_sa->result() as $key => $value) { ?>
										<div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="item<?php echo $key;?>">
											<table class="table table-striped table-bordered table_iserl no-footer table-hover">
												<thead>
													<tr>
														<th style="text-align:center">รหัสนิสิต</th>
														<th style="text-align:center">ชื่อ-สกุล</th>
														<th style="text-align:center">ชื่อเรื่อง</th>
														<th style="text-align:center">สถานะ</th>
														<th style="text-align:center">ความคิดเห็น</th>
														<th style="text-align:center">รายละเอียด</th>
													</tr>
												</thead>
												<tbody>
												<?php if($rs_sa3[$value->gp_id]->result() == NULL){ ?>
														<tr>
															<td colspan="6" style="text-align:center"> ไม่มีข้อมูล</td>
														</tr>
												<?php } ?>
												<?php	foreach ($rs_sa3[$value->gp_id]->result() as $key2 => $row) { ?>
													<tr class="display">
														
														<td style="text-align:center"><?php echo $row->ps_code; ?></td>
														<td style="text-align:center"><?php echo $row->ps_name; ?></td>
														<td style="text-align:center"><?php echo $row->pre_title; ?></td>
														<td style="text-align:center"><?php if($row->pre_status == 'W'){echo "รอการ";}elseif($row->pre_status == 'N'){echo "ไม่";}echo "อนุมัติ"; ?></td>
														<td style="text-align:center"><?php echo $row->pre_comment; ?></td>
														<td style="text-align:center">
														<input type="hidden" name="ps_id" value="<?php echo $row->ps_id; ?>">
														<input type="hidden" name="gp_id" value="<?php echo $value->gp_id;?>">
														<input type="hidden" name="pre_id" value="<?php echo $row->pre_id?>">
															<a class="btn btn-primary"  href="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."base_professor2/detail/".$row->ps_id."/".$value->gp_id."/".$row->pre_id;?>" >ข้อมูลเพิ่มเติม</a>
															
														</td>
														
													</tr>
												<?php	} //end loop ps	?>
												</tbody>
											</table>
										</div>
									<?php } //end check gp num?>
									</div>
								</div>
							<?php } //end check num rows?>
							</div>
						</div>
					</div>
				</div>
			</div>
			</div>
		</div>
		
		
		
