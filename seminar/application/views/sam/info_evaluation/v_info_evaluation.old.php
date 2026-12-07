<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<style>
	li.active {
		text-decoration: underline;
	}
</style>


<?php
	$test = 'close';
	//$today = date("Y-m-d");
?>
<div data-widget-group="group1">
<div class="row">
	<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable":"false"}' data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">

			<div class="panel-heading">
				<h2>ประเมินผลการศึกษา</h2>
			</div>

			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane active" id="domtabs">
						<div class="row">
							<div class="col-md-12">
								<div class="tab-container tab-default">
									<ul class="nav nav-tabs">
										<li <?php if(isset($at) != 0){ if($at == 1){ ?>  class="active"  <?php }} ?> ><a href="#home1" data-toggle="tab">รายชื่อนิสิตในที่ปรึกษา</a></li>
										<li <?php if(isset($at) != 0){ if($at == 2){ ?>  class="active"  <?php }} ?> ><a href="#profile1" data-toggle="tab">รายชื่อนิสิตที่บรรยาย</a></li>
										<li <?php if(isset($at) != 0){ if($at == 3){ ?>  class="active"  <?php }} ?> ><a href="#profile2" data-toggle="tab">รายชื่อพิธีกร</a></li>
									</ul>
									<div class="tab-content">
										<div class="tab-pane <?php if(isset($at) != 0){ if($at == 1){ echo "active"; } }?>" id="home1">

												<div class="panel-body" style=" border: 1px solid #fafafa;">
													<table  id="example1-tab1-dt" class="example table table-striped table-bordered" cellspacing="0" width="100%">
														<thead>
															<tr class="border-style info">
																<th style="text-align:center">ลำดับ</th>
																<th style="text-align:center">รหัสนิสิต</th>
																<th style="text-align:center">ชื่อ - นามสกุล</th>
																<th style="text-align:center">ประเมิน</th>

															</tr>
														</thead>
														<tbody>
															<?php
														//print_r($rs_tf); die;
																if($rs_ev->result() == NULL){
															?>
																<tr class="odd gradeX">
																<td colspan="4" style="text-align:center" ><?php echo "ไม่มีข้อมูล";?></td>
																</tr>
															<?php

																}
															?>

															<?php

																$i=0;
																$j=0;
																foreach($rs_ev->result() as $row){
																	$i++;
															?>
															<tr class="odd gradeX">
																<td style="text-align:center"><?php echo $i; ?></td>
																<td><?php echo $row->ps_code; ?></td>
																<td><?php echo $row->ps_name;?></td>


																<td><center><a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>Pramern/showExAss/<?php echo 126;?>/<?php echo $row->ps_id;?>" class="btn btn-inverse" <?php if($dadv[$j] == 0){?>  disabled <?php } else{}?>  >ประเมิน</a></center></td>

															</tr>
															<?php
																$j++;
																}

															?>
														</tbody>
													</table>
												</div>


										</div>
              							<div class="tab-pane <?php if(isset($at) != 0){ if($at == 2){ echo "active"; } }?>" id="profile1">


												<div class="panel-body" style=" border: 1px solid #fafafa;">
													<table id="example1-tab2-dt" class="example table table-striped table-bordered" cellspacing="0" width="100%">
														<thead>
															<tr class="border-style info">
																<th style="text-align:center">ลำดับ</th>
																<th style="text-align:center">รหัสนิสิต</th>
																<th style="text-align:center">ชื่อ - นามสกุล</th>
																<th style="text-align:center">ประเมิน</th>

															</tr>
														</thead>
														<tbody>
															<?php
														//print_r($rs_tf); die;
																if($rs_ev2->result() == NULL){
															?>
																<tr class="odd gradeX">
																<td colspan="4" style="text-align:center" ><?php echo "ไม่มีข้อมูล";?></td>
																</tr>
															<?php

																}
															?>

															<?php

																$i=0;
																$j=0;
																foreach($rs_ev2->result() as $row){
																	$i++;
															?>
															<tr class="odd gradeX">
																<td style="text-align:center"><?php echo $i; ?></td>
																<td><?php echo $row->ps_code; ?></td>
																<td><?php echo $row->ps_name;?></td>


																<td><center><a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>Pramern/showExAss/<?php echo 125;?>/<?php echo $row->ps_id;?>" class="btn btn-inverse"  >ประเมิน</a></center></td>
																														<!-- ^ -->
																							<!-- <?php if($dadv[$j] == 0){?>  disabled <?php } else{}?> -->
															</tr>
															<?php
																$j++;
																}

															?>
														</tbody>
													</table>
												</div>
										</div>
										<div class="tab-pane <?php if(isset($at) != 0){ if($at == 3){ echo "active"; } }?>" id="profile2">


												<div class="panel-body ">
													<table id="example1-tab3-dt" class=" example table table-striped table-bordered" cellspacing="0" width="100%">
														<thead>
															<tr class="border-style info">
																<th style="text-align:center">ลำดับ</th>
																<th style="text-align:center">รหัสนิสิต</th>
																<th style="text-align:center">ชื่อ - นามสกุล</th>
																<th style="text-align:center">ประเมิน</th>

															</tr>
														</thead>
														<tbody>
															<?php
															//print_r($rs_tf); die;
															//if(isset($rs_mc)){
																if($rs_mc->result() == NULL){
															?>
																	<tr class="odd gradeX">
																		<td colspan="4" style="text-align:center" ><?php echo "ไม่มีข้อมูล";?></td>
																	</tr>
															<?php	}
															?>
															<?php
																$i=0;
																$j=0;
																foreach($rs_mc->result() as $row){
																	$i++;
															?>
															<tr class="odd gradeX">
																<td style="text-align:center"><?php echo $i; ?></td>
																<td><?php echo $row->ps_code; ?></td>
																<td><?php echo $row->ps_name; ?></td>

																<td><center><a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>Pramern/showExAss/<?php echo 127;?>/<?php echo $row->ps_id;?>" class="btn btn-inverse" <?php if($dmc[$j] == 0){?> disabled <?php  } else{}?> >ประเมิน</a></center></td>

															</tr>
															<?php $j++;}
															?>


														</tbody>
													</table>

												</div>

										</div>
				  					</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
