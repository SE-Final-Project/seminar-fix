<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<style>
	th{
		text-align : center;
		border-top : 1px solid #CACACA;
	}
</style>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">
	<?php 
		
		//foreach($af as $raf){
	?>
		<div class="grid_4">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
						<img src="<?php echo base_url();?>images/icons/black/16/list.png" alt="" />
                        <b><?php echo $af->af_topic;?></b>
                    </span>
                </div>
				
				<div id="da-ex-tabs">
					<ul>
                        <li><a href="#tabs-1"><img src="<?php echo base_url();?>images/icons/color/book_open.png" alt="" /> ผลการประเมินตามเกณฑ์</a></li>
						<li><a href="#tabs-2"><img src="<?php echo base_url();?>images/icons/color/sitemap.png" alt="" /> ผลการประเมินจำแนกตามข้อ</a></li>
						<li><a href="#tabs-3"><img src="<?php echo base_url();?>images/icons/color/sitemap.png" alt="" /> ผลการประเมินตามข้อมูลดิบ</a></li>
						<li><a href="#tabs-4"><img src="<?php echo base_url();?>images/icons/color/sitemap.png" alt="" /> ผลการประเมินตามข้อมูลดิบ (ปลายเปิด)</a></li>
                    </ul>
                    <div id="tabs-1">
						<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
						<span style="padding:2em 2em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
						<form class="da-form">
							<div class="da-form-row" style="padding:0px;margin:0px;">
							<?php 
								$nSa = 0;
								foreach($sa as $rsa){
							?>
								<div class="grid_4">
									<div class="da-panel collapsible">
										<div class="da-panel-header">
											<span class="da-panel-title">
												<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
												<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
											</span>
										</div>
										
										<?php 
											$this->smdt->smdt_sa_id = $rsa->sa_id;
											$smdt = $this->smdt->qrySmdtBySa();
											//ค้นหาส่วนย่อยแต่ทั้งหมด
											//$smdtSeq = 0;
											foreach($smdt->result() as $rsmdt){
												$th = "";
												$td = "";
												$modelQt = "";
												$fullRubric = "";
												switch($rsmdt->smdt_mdt_id){
													case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
														$modelQt = $this->sro;
														$th = "<tr><th style='text-align:center;width:60%;'>รายการ/คำถาม</th>";
														$th .= "<th style='text-align:center;'>เฉลี่ย</th>
																<th style='text-align:center;'>%</th>
																<th style='text-align:center;'>เบี่ยงเบน</th><th style='text-align:center;'>แปลผล</th></tr>";

														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														if(isset($prs)){
															$con = array_merge($con, array("asr_prs_id"=>$prsId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														$qryRsSum = $modelQt->qryRsSumBySmdtAndCo($con)->row();
														$qryRsSumAll = $modelQt->qryRsSumBySmdt()->row();

														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsAvg)."</td>";
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsPer)."%</td>";
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSd)."</td>";
																	$td .= "<td style='text-align:center;'>".$rqtRs->rbd_name."</td>";
																}else{
																	$td .= "<td colspan='4'></td>";
																}
															$td .= "</tr>";
														}
														$td .= "<tr style='background-color:lightblue;'>
																	<td style='text-align:right;'><b><u>ภาพรวม</u></b></td>
																	<td style='text-align:center;'>".sprintf("%.2f", $qryRsSum->rsAvg)."</td>
																	<td style='text-align:center;'>".sprintf("%.2f", $qryRsSum->rsPer)."%</td>
																	<td style='text-align:center;'>".sprintf("%.2f", $qryRsSum->rsSd)."</td>
																	<td style='text-align:center;'>".$qryRsSum->rbd_name."</td>
																</tr>";
															$td .= "<tr style='background-color:#CACACA;font-style:italic;'>
																	<td style='text-align:right;'><b><u>ผลรวมทั้งหมด</u>*</b></td>
																	<td style='text-align:center;'><b><u>".sprintf("%.2f", $qryRsSumAll->rsAvg)."</u></b></td>
																	<td style='text-align:center;'>".sprintf("%.2f", $qryRsSumAll->rsPer)."%</td>
																	<td style='text-align:center;'><b><u>".sprintf("%.2f", $qryRsSumAll->rsSd)."</u></b></td>
																	<td style='text-align:center;'><b><u>".$qryRsSumAll->rbd_name."</u></b></td>
																</tr>";
														$this->rb->rb_id = $rsmdt->smdt_rb_id;
														$qrb = $this->rb->qryRbWithRbd()->row();
														$rb = explode(",", $qrb->rbdName);
														$min = explode(",", $qrb->rbdMin);
														$max = explode(",", $qrb->rbdMax);
														
														$fullRubric = "<div class='grid_2_center'>
																		<br/>
																		<div class='da-panel-content'>
																			<table class='da-table'>
																				<thead>
																					<tr>
																						<th style='text-align:center;width:50%;'>ระดับเกณฑ์</th>
																						<th style='text-align:center;width:50%;'>ช่วงการแปลผล</th>
																					</tr>
																				</thead>
																				<tbody>";
																					
																					foreach($rb as $krb=>$rrb){
																						$fullRubric .= "<tr style='background-color:white;'>";
																						$fullRubric .= "<td style='text-align:center;'>".$rrb."</td>";
																						$fullRubric .= "<td style='text-align:center;'>".$min[$krb]." ~ ".$max[$krb]."</td></tr>";
																					}
														$fullRubric .=			"</tbody>
																			</table>
																		</div>
																		<br/>
																	</div>";
														echo $fullRubric;
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
														$modelQt = $this->scb;
														$th = "<tr><th style='text-align:center;width:55%;'>รายการ/คำถาม</th>";
														$th .= "<th style='text-align:center;'>รวม</th>";
														$this->ss->ss_id = $rsmdt->smdt_ss_id;
														$qss = $this->ss->qrySsWithSrb()->row();
														$ss = explode(",", $qss->ssName);
														foreach($ss as $rss){
															$th .= "<th class='da-tooltip-s' title='".$rss."' style='text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;'>".$rss."</th>";
														}

														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														if(isset($prs)){
															$con = array_merge($con, array("asr_prs_id"=>$prsId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/

														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$qtSs = explode(",", $rqtRs->rsGroup);
																	$cntSs = array_count_values($qtSs);
																	
																	$td .= "<td style='text-align:center;'>".$rqtRs->rsCount."</td>";
																	foreach($ss as $rss){
																		$td .= "<td style='text-align:center;'>".(isset($cntSs[$rss])?$cntSs[$rss]:0)."</td>";
																	}
																}else{
																	$td .= "<td colspan='".($qss->ss_num_srb+1)."'></td>";
																}
															$td .= "</tr>";
														}
														echo $fullRubric;
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
														$modelQt = $this->srn;
														$th = "<tr><th style='text-align:center;width:60%;'>รายการ/คำถาม</th>";
														$th .= "<th style='text-align:center;'>รวม<div style='font-size:20%;'>สูงสุด ~ ต่ำสุด</div></th><th style='text-align:center;'>เฉลี่ย<div style='font-size:20%;'>%</div></th>
																<th style='text-align:center;'>เบี่ยงเบน</th><th style='text-align:center;'>แปลผล</th></tr>";

														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														if(!empty($prsId)){
															$con = array_merge($con, array("asr_prs_id"=>$prsId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														$qryRsSum = $modelQt->qryRsSumBySmdt($con)->row();

														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSum)."<div style='font-size:20%;'>".sprintf("%.2f", $rqtRs->rsMax)." ~ ".sprintf("%.2f", $rqtRs->rsMin)."</div></td>";
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsAvg)."<div style='font-size:20%;'>".sprintf("%.2f", $rqtRs->rsPer)."%</div></td>";
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSd)."</td>";
																	$td .= "<td style='text-align:center;'><i><u><b>".$rqtRs->rbd_name."</b></u></i></td>";
																}else{
																	$td .= "<td colspan='3'></td>";
																}
															$td .= "</tr>";
														}
														
														$td .= "<tr style='background-color:#CACACA;font-style:italic;'>
																	<td style='text-align:right;'><b><u>ผลรวม</u>*</b></td>
																	<td style='text-align:center;'><b><u>".sprintf("%.2f", $qryRsSum->rsAvg)."</u></b><div style='font-size:20%;'>".sprintf("%.2f", $qryRsSum->rsPer)."%</div></td>
																	<td style='text-align:center;'><b><u>".sprintf("%.2f", $qryRsSum->rsSd)."</u></b></td>
																	<td style='text-align:center;'><b><u>".$qryRsSum->rbd_name."</u></b></td>
																</tr>";
														
														$this->rb->rb_id = $rsmdt->smdt_rb_id;
														$qrb = $this->rb->qryRbWithRbd()->row();
														$rb = explode(",", $qrb->rbdName);
														$min = explode(",", $qrb->rbdMin);
														$max = explode(",", $qrb->rbdMax);
														
														$fullRubric = "<div class='grid_2_center'>
																		<br/>
																		<div class='da-panel-content'>
																			<table class='da-table'>
																				<thead>
																					<tr>
																						<th style='text-align:center;width:50%;'>ระดับเกณฑ์</th>
																						<th style='text-align:center;width:50%;'>ช่วงการแปลผล</th>
																					</tr>
																				</thead>
																				<tbody>";
																					
																					foreach($rb as $krb=>$rrb){
																						$fullRubric .= "<tr style='background-color:white;'>";
																						$fullRubric .= "<td style='text-align:center;'>".$rrb."</td>";
																						$fullRubric .= "<td style='text-align:center;'>".$min[$krb]." ~ ".$max[$krb]."</td></tr>";
																					}
														$fullRubric .=			"</tbody>
																			</table>
																		</div>
																		<br/>
																	</div>";
														echo $fullRubric;
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
												}
										?>
										<!--<div class="da-panel-content">
											<br/>
											<table class="da-table" style="table-layout:fixed;">
												<thead>
												<?php //echo $th;?>
												</thead>
												<tbody>
												<?php //echo $td;?>
												</tbody>
											</table>
										</div>-->
										<?php	
											}
										?>
									</div>
								</div>
							<?php 
								}
							?>
							</div>
						</form>
				
					</div>
					<div id="tabs-2">
						<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
						<span style="padding:2em 2em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
						<form class="da-form">
							<div class="da-form-row" style="padding:0px;margin:0px;">
							<?php 
								$nSa = 0;
								foreach($sa as $rsa){
							?>
								<div class="grid_4">
									<div class="da-panel collapsible">
										<div class="da-panel-header">
											<span class="da-panel-title">
												<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
												<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
											</span>
										</div>
										
										<?php 
											$this->smdt->smdt_sa_id = $rsa->sa_id;
											$smdt = $this->smdt->qrySmdtBySa();
											//ค้นหาส่วนย่อยแต่ทั้งหมด
											//$smdtSeq = 0;
											foreach($smdt->result() as $rsmdt){
												$th = "";
												$td = "";
												$modelQt = "";
												$fullRubric = "";
												switch($rsmdt->smdt_mdt_id){
													case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
														$modelQt = $this->sro;
														$th = "<tr><th style='text-align:center;width:55%;'>รายการ/คำถาม</th><th style='text-align:center;'>รวม<div style='font-size:20%;'>จำนวน</div></th>";
														$this->ss->ss_id = $rsmdt->smdt_ss_id;
														$qss = $this->ss->qrySsWithSrb()->row();
														$ss = explode(",", $qss->ssName);
														$ssNum = $qss->ss_num_srb+1;
														foreach($ss as $rss){
															$th .= "<th class='da-tooltip-s' title='".$rss."' style='text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;'>".$rss."</th>";
														}
														
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														
														$score = explode(",", $qss->ssScore);
														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$qtSs = explode(",", $rqtRs->rsGroup);
																	$cntSs = array_count_values($qtSs);
																	$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rqtRs->rsSum)."<div style='font-size:20%;'>".$rqtRs->rsCount."</div></td>";
																	foreach($score as $kscore=>$rscore){
																		$count = ((isset($cntSs[$rscore]))?$cntSs[$rscore]:0);
																		$td .= "<td style='text-align:center;'>".sprintf("%.2f", ($rscore*$count))."<div style='font-size:20%;'>".$count."</div></td>";
																	}
																}else{
																	$td .= "<td colspan='".$ssNum."'></td>";
																}
															$td .= "</tr>";
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
														$modelQt = $this->scb;
														$th = "<tr><th style='text-align:center;width:55%;'>รายการ/คำถาม</th>";
														$th .= "<th style='text-align:center;'>รวม</th>";
														$this->ss->ss_id = $rsmdt->smdt_ss_id;
														$qss = $this->ss->qrySsWithSrb()->row();
														$ss = explode(",", $qss->ssName);
														$ssNum = $qss->ss_num_srb+1;
														
														foreach($ss as $rss){
															$th .= "<th class='da-tooltip-s' title='".$rss."' style='text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;'>".$rss."</th>";
														}
														$th .= "</tr>";
															
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														
														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$qtSs = explode(",", $rqtRs->rsGroup);
																	$cntSs = array_count_values($qtSs);
																	$td .= "<td style='text-align:center;'>".$rqtRs->rsCount."</td>";
																	foreach($ss as $rss){
																		$td .= "<td style='text-align:center;'>".((isset($cntSs[$rss]))?$cntSs[$rss]:0)."</td>";
																	}
																}else{
																	$td .= "<td colspan='".$ssNum."'></td>";
																}
															$td .= "</tr>";
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
														$modelQt = $this->srn;
														$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th>";

														$this->rb->rb_id = $rsmdt->smdt_rb_id;
														$qrb = $this->rb->qryRbWithRbd()->row();
														$rb = explode(",", $qrb->rbdName);
														$min = explode(",", $qrb->rbdMin);
														$max = explode(",", $qrb->rbdMax);
														
														$th .= "<th style='text-align:center;'>รวม</th>";
														foreach($rb as $krb=>$rrb){
															$th .= "<th style='text-align:center;'>".$rrb."<div style='font-size:20%;'>".$max[$krb]." ~ ".$min[$krb]."</div></th>";
														}
														$th .= "</tr>";

														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/

														foreach($qtRs as $kqtRs=>$rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td style='".((is_null($rqtRs->sqtmdt_ss_id))?"border-right:none;":"")."'><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
																if(!is_null($rqtRs->sqtmdt_ss_id)){
																	$score = explode(",", $rqtRs->rsGroup);
																	$td .= "<td style='text-align:center;'>".$rqtRs->rsCount."</td>";
																	foreach($min as $k=>$rmin){
																		$count = 0;$sum = 0;
																		foreach($score as $kscore=>$rscore){
																			if($rscore >= $rmin && $rscore <= $max[$k]){
																				$count++;
																				$sum += $rscore;
																				unset($score[$kscore]);
																			}
																		}
																		$td .= "<td style='text-align:center;'>".$count."</td>";
																	}
																}else{
																	$td .= "<td colspan='4'></td>";
																}
															$td .= "</tr>";
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
												}
											}
										?>
									</div>
								</div>
							<?php 
								}
							?>
							</div>
						</form>
					</div>
					<div id="tabs-3">
						<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
						<span style="padding:2em 2em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
						<form class="da-form">
							<div class="da-form-row" style="padding:0px;margin:0px;">
							<?php 
								$nSa = 0;
								foreach($sa as $rsa){
							?>
								<div class="grid_4">
									<div class="da-panel collapsible">
										<div class="da-panel-header">
											<span class="da-panel-title">
												<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
												<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
											</span>
										</div>
										
										<?php 
											$this->smdt->smdt_sa_id = $rsa->sa_id;
											$smdt = $this->smdt->qrySmdtBySa();
											//ค้นหาส่วนย่อยแต่ทั้งหมด
											//$smdtSeq = 0;
											foreach($smdt->result() as $rsmdt){
												$th = "";
												$td = "";
												//$modelQt = "";
												switch($rsmdt->smdt_mdt_id){
													case 1 : //1 คือรายการ/คำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
														$modelQt = $this->sro;
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$qtRs = $modelQt->qryQtBySmdt();
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$rsData = $modelQt->qrySqtmdtWithRsData($con)->result();

														$nQt = 0;
														$th .= "<tr><th style='text-align:center;width:8%;'>ลำดับประเมิน</th>";
														foreach($qtRs as $rqtRs){
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$th .= "<th style='text-align:center;font-weight:normal;'>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
																$nQt++;
															}
														}
														$th .= "</tr>";
														$nrow = 0;
														$nasr = 0;
														foreach($rsData as $rrsData){
															if($nrow == 0){
																$td .= "<tr style='background-color:white;'><td style='text-align:center;'>".++$nasr."</td>";
															}
															$td .= "<td style='text-align:center;'>".$rrsData->rs_result."</td>";
															$nrow++;
															if($nrow == $nQt){
																$td .= "</tr>";
																$nrow = 0;
															}
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 2 : //2 คือรายการ/คำถาม ปลายปิด-หลายค่า ชนิด Checkbox
														$modelQt = $this->scb;
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$qtRs = $modelQt->qryQtBySmdt();
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$rsData = $modelQt->qrySqtmdtWithRsData($con)->result();
														$this->ss->ss_id = $rsmdt->smdt_ss_id;
														$qss = $this->ss->qrySsWithSrb()->row();
														$ss = explode(",", $qss->ssName);

														$nQt = 0;
														$th .= "<tr><th style='text-align:center;width:8%;'>ลำดับประเมิน</th>";
														foreach($qtRs as $rqtRs){
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$th .= "<th style='text-align:center;font-weight:normal;'>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
																$nQt++;
															}
														}
														$th .= "</tr>";
														$nrow = 0;
														$nasr = 0;
														foreach($rsData as $rrsData){
															if($nrow == 0){
																$td .= "<tr style='background-color:white;'><td style='text-align:center;'>".++$nasr."</td>";
															}
															$result = explode(",", $rrsData->result);
															$result = array_intersect ($ss, $result);
															$result = implode(" ", $result);
															//$posit = strripos ($result, " ");
															//$result = $result[$posit];
															$td .= "<td style='text-align:center;'>".$result."</td>";
															$nrow++;
															if($nrow == $nQt){
																$td .= "</tr>";
																$nrow = 0;
															}
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
													case 3 : //3 คือรายการ/คำถาม ปลายปิด-ระบุค่า ชนิด Range
														$modelQt = $this->srn;
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$qtRs = $modelQt->qryQtBySmdt();
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่*/
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$rsData = $modelQt->qrySqtmdtWithRsData($con)->result();
														
														$nQt = 0;
														$th .= "<tr><th style='text-align:center;width:8%;'>ลำดับประเมิน</th>";
														foreach($qtRs as $rqtRs){
															if(!is_null($rqtRs->sqtmdt_ss_id)){
																$th .= "<th style='text-align:center;font-weight:normal;'>".substr($rqtRs->seq,0,strlen($rqtRs->seq)-1)."</th>";
																$nQt++;
															}
														}
														$th .= "</tr>";
														$nrow = 0;
														$nasr = 0;
														foreach($rsData as $rrsData){
															if($nrow == 0){
																$td .= "<tr style='background-color:white;'><td style='text-align:center;'>".++$nasr."</td>";
															}
															$td .= "<td style='text-align:center;'>".sprintf("%.2f", $rrsData->rs_result)."</td>";
															$nrow++;
															if($nrow == $nQt){
																$td .= "</tr>";
																$nrow = 0;
															}
														}
														echo '<div class="da-panel-content">
																<br/>
																<table class="da-table" style="table-layout:fixed;">
																	<thead>'
																	.$th.
																	'</thead>
																	<tbody>'
																	.$td.
																	'</tbody>
																</table>
															</div>';
													break;
												}
											}
										?>
									</div>
								</div>
							<?php 
								}
							?>
							</div>
						</form>
					</div>
					<div id="tabs-4">
						<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
						<span style="padding:2em 2em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
						<form class="da-form">
							<div class="da-form-row" style="padding:0px;margin:0px;">
							<?php 
								$nSa = 0;
								foreach($sa as $rsa){
							?>
								<div class="grid_4">
									<div class="da-panel collapsible">
										<div class="da-panel-header">
											<span class="da-panel-title">
												<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
												<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
											</span>
										</div>
										
										<?php 
											$this->smdt->smdt_sa_id = $rsa->sa_id;
											$smdt = $this->smdt->qrySmdtBySa();
											//ค้นหาส่วนย่อยแต่ทั้งหมด
											foreach($smdt->result() as $rsmdt){
												$th = "";
												$td = "";
												$modelQt = "";
												$fullRubric = "";
												if($rsmdt->smdt_mdt_id == 4){
														$modelQt = $this->stxt;
														$th = "<tr><th style='text-align:center;width:50%;'>รายการ/คำถาม</th><th style='text-align:center;width:50%;'>คำตอบ</th>";
														
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$modelQt->dfp_id = $dfpId;
														$modelQt->crsId = $crsId;
														$con = array();
														if(!empty($coId)){
															$con = array_merge($con, array("asr_co_id"=>$coId));
														}
														$qtRs = $modelQt->qryQtWithRsBySmdt($con);
														$qtRs = sortQuestion($qtRs->result());//เรียงรายการ/คำถามใหม่

														foreach($qtRs as $rqtRs){
															$td .= "<tr style='background-color:white;'>";
																$td .= "<td><div style='float:right;width:".(98-($rqtRs->sqtmdt_level*2))."%'>".$rqtRs->seq." ".$rqtRs->qt_detail."</div></td>";
															$td .= "<td style='padding:0;'><div style='height:15em;overflow-y:scroll;white-space:wrap;position:relative;padding:0.5em;'>";
															$ans = explode(",", $rqtRs->rsGroup);
															foreach($ans as $rans){
																$td .= "<div style='float:right;width:100%;border-bottom:1px dashed lightgray;'>#&nbsp;&nbsp;&nbsp;".$rans."</div>";
															}
															$td .= "</div></td></tr>";
														}
										?>
												<div class="da-panel-content">
													<br/>
													<table class="da-table" style="table-layout:fixed;">
														<thead>
														<?php echo $th;?>
														</thead>
														<tbody>
														<?php echo $td;?>
														</tbody>
													</table>
												</div>
										<?php
												}
											}
										?>
									</div>
								</div>
							<?php 
								}
							?>
							</div>
						</form>
					</div>
					

				</div>
			</div>
		</div>
	<?php 
		//} 
	?>
	</div>
</div>