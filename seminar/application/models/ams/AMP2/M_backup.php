
<!--
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/jquery-1.5.1.min.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>jui/js/jquery-ui-1.8.20.min.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/jquery.freezeheader.js"></script>

<style type="text/css">
	.data-table, .data-table td, .data-table th {
	    border-color: black;
	    border-style: solid;
	}

	.data-table {
	    border-width: 0 0 0px 0px;  
	    border-spacing: 0;
	    border-collapse: collapse; 
	    margin: 0;
	}

	.data-table td, .data-table th {
	    margin: 0px;
	    padding: 6px;
	    border-width: 1px;
	    vertical-align: top;
	}

	.data-table th {
	    background-color: gold; 
	}

	.td_check:hover{
		background-color: yellow;
	}
</style>
<script type="text/javascript">

$(document).ready(function(){
	$("table").freezeHeader({ top: true });
});

</script>
<script>
	$(document).ready(function (){
		$(".td_check").click(function(){
			//var xdocument.getElementById(this).firstChild
			$(this).find('.check_change').attr('checked', 'checked');//.first().prop('checked',true);    
		});
	});
</script>
<?php echo form_open($this->config->item("amp_path")."c_stu_list/submitAss", array("name" => "myform", "id" => "myform", "class" => "da-form"));?>

<input type="text" name="flag" 				value="<?php echo $flag; ?>" />
<input type="text" name="asr_dfp_id" 		value="<?php foreach($data->result() as $row){ echo $row->ag_dfp_id; }?>" />
<input type="text" name="asr_cur_id" 		value="<?php foreach($data->result() as $row){ echo $row->ag_cur_id; }?>" />
<input type="text" name="asr_co_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_co_id; }?>" />
<input type="text" name="asr_tt_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_tt_id; }?>" />
<input type="text" name="asr_prs_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_prs_id; }?>" />
<input type="text" name="asr_ssm_sy_id" 	value="<?php foreach($data->result() as $row){ echo $row->ag_ssm_sy_id; }?>" />
<input type="text" name="asr_mep_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_mep_id; }?>" />
<input type="text" name="asr_sep_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_sep_id; }?>" />
<br/>
<input type="text" name="asr_std_id"  		value="<?php foreach($data->result() as $row){ echo $row->stdId; }?>" />
<input type="text" name="asr_ag_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_id; }?>" />
<input type="text" name="asr_crs_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_crs_id; }?>" />


<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4_center">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b><?php foreach($secAll->result() as $row){ echo $row->af_topic; }?></b>
					</span>
				</div>				
				<div class="da-panel-content with-padding">
					<div>
						<b><?php foreach($secAll->result() as $row){ echo $row->af_detail; }?></b>
					</div>
					<br/>
					<div>
						<i><b><u>คำชี้แจง</u></b></i>&nbsp;&nbsp;&nbsp;<?php foreach($secAll->result() as $row){ echo $row->af_explains; }?>
					</div>

					<?php $sec=0; foreach($secAll->result() as $row) {?>
					<div class="da-panel collapsible">
	                    <div class="da-panel-header">
	                        <span class="da-panel-title" style="font-weight: bold;">
	                        	<?php echo $row->ts_name." ".$row->sa_no." ".$row->sa_topic; ?>
	                        </span>
	                                    
	                    </div>
									
						<div class="da-panel-content">
							<div style="height:1cm"></div>
								<?php if($row->sa_mdt_id == 1) { ?>
									<input type="hidden" name="sec_<?php echo $sec; ?>" value="<?php echo $row->sa_mdt_id; ?>"  />
									<input type="hidden" name="position_<?php echo $sec; ?>" value="<?php echo $row->sa_id; ?>"  />
									<?php $num = 1; foreach($scoring->result() as $row4){ ?>
										<?php if($row->sa_ss_id == $row4->ss_id){
											$num++;
											//echo $row4->srb_name;
										} ?>
									<?php } //echo $num; ?>
								<div class="da-form">
									<center>
									<table class="da-table" style="border:1px solid #CACACA; margin-bottom: 0.8cm;
																		width: 98%;">
										<thead>
											<tr>
												<th  rowspan="2" style="text-align:center; font-weight: bold;">คำถาม</th>

												<?php $numToCol = 0; foreach($scoring->result() as $col){?>
													<?php if($row->sa_ss_id == $col->ss_id){ ?>
														<?php  $numToCol++; ?>
													<?php } ?>
												<?php } ?>
												
												<th  colspan="<?php echo $numToCol; ?>" style="text-align:center; font-weight: bold;"><?php echo $row->md_name; ?></th>
											</tr>
											<tr>
												<?php foreach($scoring->result() as $col){?>
													<?php if($row->sa_ss_id == $col->ss_id){ ?>
														<th style="text-align:center; font-weight: bold;" width="10%"  >
															<?php echo $col->srb_name; ?>
														</th>
													<?php } ?>
												<?php } ?>	
											</tr>
											</thead>
											<tbody>
											<?php $r1 = 1; $r2 = 1; $r3 = 1; $r4 = 1; $r5 = 1;?>
											<?php $numOfqt = 0; foreach($menu1 as $main) { ?>
												<?php if($row->sa_id == $main->qt_sa_id){ ?>
													<?php if ($main->qt_level == 1 || $main->qt_parent == NULL){ ?>
														<?php if($main->qt_ss_id == NULL){ ?>
															<?php $numOfqt++; ?>
															<tr>	
																<td class="major" colspan="<?php echo $num; ?>"   style="text-align:left;"><?php echo $r1."."." ".$main->qt_detail; ?></td>
															</tr>
														<?php }else{ ?>
															<?php $numOfqt++; ?>
															<tr>
																<td class="submajor"  style="text-align:left;"><?php echo $r1."."." ".$main->qt_detail; ?></td>
																
																<?php if($main->qt_negative == 0){ ?>
																	<?php foreach ($scoring->result() as $choice) { ?>
																		<?php if($row->sa_id == $choice->sa_id) {?>
																			<?php if($main->qt_ss_id == $choice->srb_ss_id) { ?>
																				<td style="text-align:center;" class="td_check" >
																					<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																					<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $main->qt_id; ?>" />
																				</td>	
																			<?php } ?>	
																		<?php } ?>	
																	<?php } ?>
																<?php }else if($main->qt_negative == 1) { ?>
																	<?php foreach (array_reverse($scoring->result()) as $choice) { ?>
																		<?php if($row->sa_id == $choice->sa_id) {?>
																			<?php if($main->qt_ss_id == $choice->srb_ss_id) { ?>
																				<td style="text-align:center;"  class="td_check" >
																					<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score;  ?>" required />
																					<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $main->qt_id; ?>"  />
																				</td>	
																			<?php } ?>	
																		<?php } ?>	
																	<?php } ?>
																<?php } ?>
															</tr>
														<?php } ?>
														<?php $r2 = 1; ?>
														<?php foreach($menu1 as $sub){ 
															if($sub->qt_parent == $main->qt_id){
																$i = 0;
																foreach($menu1 as $sub2count){
																	if($sub2count->qt_parent == $sub->qt_id){
																		$i++;
																		foreach($menu1 as $sub3count){
																			if($sub3count->qt_parent == $sub2count->qt_id){
																				$i++;
																			}
																		}
																	}
																}
															?>
															<?php if($sub->qt_ss_id == NULL){ ?>
																<?php $numOfqt++; ?>
																<tr>
																	<td class="major"  colspan="<?php echo $num; ?>" style="text-align:left; padding-left:50px ">
																		<?php echo $r1.".".$r2." ".$sub->qt_detail; ?></td>
																	</td>
																</tr>
															<?php }else{ ?>
																<?php $numOfqt++; ?>
																<tr>
																	<td class="submajor" style="text-align:left; padding-left:50px ">
																		<?php echo $r1.".".$r2." ".$sub->qt_detail; ?></td>
																	</td>
																	<?php if($sub->qt_negative == 0){ $tdC = 0;?>
																		<?php foreach ($scoring->result() as $choice) { $tdC++; ?>
																			<?php if($row->sa_id == $choice->sa_id) {?>
																				<?php if($sub->qt_ss_id == $choice->srb_ss_id) {  ?>
																					<td style="text-align:center;"  class="td_check"  > 
																						<input type="radio"class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																						<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $sub->qt_id; ?>"  />
																					</td>	
																				<?php } ?>	
																			<?php } ?>	
																		<?php } ?>
																	<?php }else if($sub->qt_negative == 1) { ?>
																		<?php foreach (array_reverse($scoring->result()) as $choice) { ?>
																			<?php if($row->sa_id == $choice->sa_id) {?>
																				<?php if($sub->qt_ss_id == $choice->srb_ss_id) { ?>
																					<td style="text-align:center;"  class="td_check"  > 	
																						<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																						<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $sub->qt_id; ?>"  />
																					</td>	
																				<?php } ?>	
																			<?php } ?>	
																		<?php } ?>
																	<?php } ?>
																</tr>
															<?php } ?>
															<?php $r3 = 1; ?>
															<?php foreach($menu1 as $subsub){
																if($subsub->qt_parent == $sub->qt_id){
																	$j=0;
																	foreach($menu1 as $sub3count){
																		if($sub3count->qt_parent == $subsub->qt_id){
																			$j++;
																			foreach($menu1 as $sub4count){
																				if($sub4count->qt_parent == $sub3count->qt_id){
																					$j++;
																				}
																			}
																		}
																	}?>
																	<?php if($subsub->qt_ss_id == NULL){ ?>
																		<?php $numOfqt++; ?>
																		<tr>
																			<td class="major"  colspan="<?php echo $num; ?>"  style="text-align:left; padding-left:100px ">
																				<?php echo $r1.".".$r2.".".$r3." ".$subsub->qt_detail; ?></td>
																			</td>	
																		</tr>
																	<?php }else{?>
																		<?php $numOfqt++; ?>
																		<tr>
																			<td class="submajor" style="text-align:left; padding-left:100px ">
																				<?php echo $r1.".".$r2.".".$r3." ".$subsub->qt_detail; ?></td>
																			</td>	
																			<?php if($subsub->qt_negative == 0){ ?>
																				<?php foreach ($scoring->result() as $choice) { ?>
																					<?php if($row->sa_id == $choice->sa_id) {?>
																						<?php if($subsub->qt_ss_id == $choice->srb_ss_id) { ?>
																							<td style="text-align:center;"  class="td_check" >
																								<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																								<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $subsub->qt_id; ?>"  />
																							</td>	
																						<?php } ?>	
																					<?php } ?>
																				<?php } ?>
																			<?php }else if($subsub->qt_negative == 1) { ?>
																				<?php foreach (array_reverse($scoring->result()) as $choice) { ?>
																					<?php if($row->sa_id == $choice->sa_id) {?>
																						<?php if($subsub->qt_ss_id == $choice->srb_ss_id) { ?>
																							<td style="text-align:center;"  class="td_check" >
																								<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																								<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $subsub->qt_id; ?>"  />
																							</td>	
																						<?php } ?>	
																					<?php } ?>	
																				<?php } ?>
																			<?php } ?>
																		</tr>
																	<?php } ?>
																	<?php $r4=1; ?>
																	<?php foreach($menu1 as $sub3){
																		if($sub3->qt_parent == $subsub->qt_id){
																			$k=0;
																			foreach($menu1 as $sub4count){
																				if($sub4count->qt_parent == $sub3->qt_id){
																					$k++;
																				}
																			}?>
																			<?php if($sub3->qt_ss_id == NULL){ ?>
																				<?php $numOfqt++; ?>
																				<tr>
																					<td class="major"  colspan="<?php echo $num; ?>"  style="text-align:left; padding-left:150px ">
																						<?php echo $r1.".".$r2.".".$r3.".".$r4." ".$sub3->qt_detail; ?>
																					</td>
																				</tr>
																			<?php }else{ ?>
																				<?php $numOfqt++; ?>
																				<tr>
																					<td class="submajor" style="text-align:left; padding-left:150px ">
																						<?php echo $r1.".".$r2.".".$r3.".".$r4." ".$sub3->qt_detail; ?>
																					</td>
																					<?php if($sub3->qt_negative == 0){ ?>
																						<?php foreach ($scoring->result() as $choice) { ?>
																							<?php if($row->sa_id == $choice->sa_id) {?>
																								<?php if($sub3->qt_ss_id == $choice->srb_ss_id) { ?>
																									<td style="text-align:center;"  class="td_check" >
																										<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																										<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $sub3->qt_id; ?>"  />
																									</td>	
																								<?php } ?>
																							<?php } ?>		
																						<?php } ?>
																					<?php }else if($sub3->qt_negative == 1) { ?>
																						<?php foreach (array_reverse($scoring->result()) as $choice) { ?>
																							<?php if($row->sa_id == $choice->sa_id) {?>
																								<?php if($sub3->qt_ss_id == $choice->srb_ss_id) { ?>
																									<td style="text-align:center;"  class="td_check" >
																										<input type="radio" class="check_change" name="sc_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $choice->srb_score; ?>" required />
																										<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $numOfqt; ?>" value="<?php echo $sub3->qt_id; ?>"  />
																									</td>	
																								<?php } ?>	
																							<?php } ?>	
																						<?php } ?>
																					<?php } ?>
																				</tr>
																			<?php } ?>
																		<?php $r4++;}	
																	}?>
																<?php $r3++;}
															}?>

															<?php  $r2++; } 
														} ?>
													<?php $r1++;  }?>
											<?php } ?>
										<?php } ?>
									</tbody>
								</table>
								</center>
								</div>
								<input type="hidden" name="numOfQtOfSec_<?php echo $sec; ?>" value="<?php echo $numOfqt; ?>" />
							<?php }else if($row->sa_mdt_id == 2) { ?>
								<input type="hidden" name="sec_<?php echo $sec; ?>" value="<?php echo $row->sa_mdt_id; ?>" />
								<input type="hidden" name="position_<?php echo $sec; ?>" value="<?php echo $row->sa_id; ?>"   />
								<?php $index = 0; foreach($menu1 as $main) { ?>
									<?php if($row->sa_id == $main->qt_sa_id){ ?>
									<div class="da-form">
										<table class="da-table" style="border:1px solid #CACACA; margin-left: auto;
																		margin-right: auto;
																		margin-top: auto;
																		margin-bottom: 0.8cm;
																		width: 98%;">
											<thead>
												<tr>
													<th style="font-weight: bold;"><?php echo ($index+1)."."." ".$main->qt_detail; ?></th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>
														<center>
															<textarea name="qt_<?php echo $sec; ?>_<?php echo $index; ?>"  style="min-width:98%; min-height: 100px; max-width:98%; max-height:500px" ></textarea>
															<input type="hidden" name="qt_id_<?php echo $sec; ?>_<?php echo $index; ?>" value="<?php echo $main->qt_id; ?>" />
														</center>
													</td>
												</tr>
											</tbody>	
										</table>
									</div>
									<?php $index++;} ?>
								<?php  } ?>
									<input type="hidden" name="numOfQt_<?php echo $sec; ?>" value="<?php echo $index; ?>"   />
							<?php }?>
						</div></div>
					<?php $sec++;} ?>
					<input type="hidden" name="numOfSec" value="<?php echo $sec; ?>"  />
				
				</div>	
				<div class="da-panel-content" >
					<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก" onclick="return confirm('ยืนยันการบันทึก');"  />
						<input type="reset" id="clear"  class="da-button left gray" name="clear" value="เคลียร์ข้อมูล" />
					</div>
                   </div>		
			</div>
		</div>
	</div>
</div>

<?php echo form_close();?>
-->