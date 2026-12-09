<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
* v_seminar_adviser
* Display picture as button
* @input -
* @output Download pdf file
* @author Siwakorn Yomsatienkul
* @Create Date 2560-9-28
-->
<style type="text/css">
	.tab-default.tab-container.tab-left > .nav-tabs > li.active > a {
		color: -blue;
	}
</style>

<!-- Nisit data table
 *This table display data for each student in the teacher list that contain
 *Id,Name,Seminar Topic ,Topic name,Presentation Order, Presentation Date and File that use to present.
-->
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_table_iserl">
				<h2>ตารางข้อมูลนิสิต ปีการศึกษา <?php echo $data_years;?></h2>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<?php if(count($rs_sa3)) { ?>
						<!--Outer Border-->
							<!--Tab by Year-->
								<!-- Excessive bug occur, remove untill stable code is written -->
							<!--End of Tab by Year-->
							<?php 
								$i = 1;
								foreach ($rs_sa->result() as $key => $value) { ?>
								<!--Inner Table-->
								<div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="item<?php echo $key;?>">
									<table class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" role="grid" aria-describedby="example_info" style="width:100%">
										<thead>
											<tr class="border-style info">
												<th style='text-align:center;'>ลำดับ</strong></th>
												<th style='text-align:center;' width="10%">รหัสนิสิต</th>
												<th style='text-align:center;' width="15%">ชื่อ-สกุล</th>
												<th style='text-align:center;' width="10%">หัวข้อสัมมนา</th>
												<th style='text-align:center;' width="30%">ชื่อบทความ</th>
												<th style='text-align:center;' width="15%">วันที่ขึ้นสัมมนา</th>
												<th style='text-align:center;' width="10%">ลำดับการขึ้นสัมมนา</th>
												<th style='text-align:center;' width="10%">เอกสาร</th>
											</tr>
										</thead>
										<tbody>
											<?php	foreach ($rs_sa3[$value->gp_id]->result() as $key2 => $row){
												if($row->ss_date){
													$part = explode('-',$row->ss_date);
													//$date = "$part[0]-$part[1]-$part[2]";
													$Y = $part[0]+543;
													$month = $part[1];
													$D = $part[2];
													$M = getNowMonthTh($month);
													$dateS = "$D $M $Y";
												}
												else{
													$dateS = "ยังไม่กำหนดวันสัมมนา";
												}
											?>
											<tr>
												<td style="text-align:center"><?php echo $i++; ?></td>
												<td style="text-align:left"><?php echo $row->ps_code; ?></td>
												<td style="text-align:left"><?php echo $row->ps_name; ?></td>
												<td style="text-align:left"><?php if($row->thm_id == 0){echo "ยังไม่ส่งบทความ";}else{echo $row->thm_title;} ?></td>
												<td style="text-align:left">
													<?php
														if($row->pro_title == NUll && $row->jou_title == NUll){
															echo "ยังไม่ส่งบทความ";
														}
														if($row->jou_title == NUll){
															echo htmlspecialchars($row->pro_title);
														}else{
															echo htmlspecialchars($row->jou_title);
														}
													?>
												</td>
												<td style="text-align:center"><?php echo $dateS; ?></td>
												<td style="text-align:center"><?php echo $row->ps_seq;?></td>
												<td style="text-align:center">
													<center>
														<?php
															if(isset($row->doc_jou_id)){//check variable is null
																if($row->jou_id == $row->doc_jou_id  && $row->jou_active_status == 'Y'){//check jou_id == doc_jou_id ?>
																	<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$row->ps_id."/".$row->doc_jou_id."/1"; ?>">
																		<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																	</a>
														<?php }// if check paper
															}
															if(isset($row->pdo_pro_id)){
																if($row->pro_id == $row->pdo_pro_id && $row->pro_active_status == 'Y'){ ?>
																	<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$row->ps_id."/".$row->pdo_pro_id."/2"; ?>">
																		<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																	</a>
														<?php
																}//check pdf
															}
															if(isset($row->ppt_ps_id)){//check variable is null
																if($row->ps_id == $row->ppt_ps_id){//check ps_id == ppt_ps_id
														?>
																	<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_ppt/".$row->ps_id;?>">
																		<button type="button" class="btn btn-inverse" data-toggle="modal" data-target="#">PPT</button>
																	</a>
														<?php
																} //if check ppt
															}
														?>
													</center>
												</td>
											</tr>
										<?php	} //end loop ps, in tbody ?>
										</tbody>
									</table>
								</div><!--End Inner Table-->
							<?php } //end check gp num, in tab-content ?>
					<?php };
					 //end of check num rows, in col-md-12 ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- End Nisit data table -->

<script>
$(function() {
		$('.table').dataTable({
			// "bLengthChange": false,
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า (ทั้งหมด _MAX_ รายการ)",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
			},
				"searchPlaceholder": "Search..."
			}
		});
		$('.dataTables_filter').find('label>input').attr('placeholder','Search...');
	});
	
	$(document).ready(function() {
		$('.dataTable').each(function(index, el) {
			$('.dataTables_filter input').eq(index).attr('placeholder','Search...');
			$('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
			$('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
			$('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		});
	});
</script>