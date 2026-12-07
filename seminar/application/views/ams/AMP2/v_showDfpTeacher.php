<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_1">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>ค้นหาแบบประเมินที่กำหนด</b>
					</span>
				</div>				

				<div class="da-panel-content">
					<br/>
					<?php echo form_open($this->config->item("amp_path")."c_report_clg/showDfpTeacher", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
						<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>การค้นหา</b></legend>
					<div class="da-form-row">
						<label  style="width:120px" ><b>ปีการศึกษา <span class="required">:</span></b> </label>
						<div class="da-form-col-4-8">
							<?php
								
								$attr = "id='tmcTmId' class='chzn-select'";
								echo form_dropdown('rs_year', $rs_year, ((isset($year))?$year:date("Y")+543), $attr);
							?>
						
						</div>
					</div>
					<div class="da-form-row">
						<label  style="width:120px" ><b>ภาคการศึกษา <span class="required">:</span></b> </label>
						<div class="da-form-col-4-8">
						<?php
							$attr = "id='tmcTmId' class='chzn-select'";
							echo form_dropdown('rs_tm', $rs_tm, ((isset($term))?$term:1), $attr);
						?>
						</div>
					</div>
					<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="ค้นหา" />
					</div>

					</fieldset>
					<?php echo form_close();?>
				</div>			
			</div>                    
		</div>     
		
		
		<div class="grid_3">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>แบบประเมินที่กำหนด :<?php echo (isset($term))?" ภาคการศึกษาที่ ".$term."/".$year:" ภาคการศึกษาที่ ".(date('Y')+543)."/1";?></b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<b>คลิ้กที่รูป เพื่อเลือกดูรายงาน<BR>
					<img style="width:20px" src="<?php echo base_url('images/icons/color/user.png');?>"> &nbsp;<b>รายงานภาพรวมของแบบประเมิน <BR>
					<img style="width:20px" src="<?php echo base_url('images/icons/color/book.png');?>"> &nbsp;รายงานภาพรวมคุณภาพการสอน จำแนกรายวิชาที่สอน <BR> 
					<div class="da-panel-content" style="border:1px solid #CACACA" >
					<table id="da-table" class="da-table">
						<tbody>
							<?php if(isset($result)){
								$af_id = 0;
								$i = 1;
								foreach($result->result() as $row){
									$i++;
									if($af_id != $row->af_id){
										$af_id = $row->af_id;
										$i = 1;
							?>
									<tr>
										<td style="text-align:left">
											<img class="paper" src='<?php echo base_url()?>images/icons/color/doc_text_image.png' alt='' />
											<?php echo "<b>".$row->af_name."</b>"; ?>
											<a target="_blank" href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_clg/getRsDfpTeacher/".$year."/".$term."/".$af_id;?>"> 
											&nbsp;<img style="width:20px" title="รายงานภาพรวมของแบบประเมิน" src="<?php echo base_url('images/icons/color/user.png');?>"> </a>
											&nbsp;<a target="_blank" href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_clg/getRsDfpQualityTeacher/".$year."/".$term."/".$af_id;?>">
											<img style="width:20px" title="รายงานภาพรวมคุณภาพการสอน จำแนกรายวิชาที่สอน" src="<?php echo base_url('images/icons/color/book.png');?>"></a>
										</td>
									</tr>
							<?php } ?>
									<tr>
										<td style="text-align:left"> &nbsp; &nbsp; &nbsp;<?php echo $i.'. '.transDate($row->dfp_date_start).' - '.transDate($row->dfp_date_end); ?>
											<a target="_blank" href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_clg/getRsDfpTeacher/".$year."/".$term."/".$af_id.'/'.$row->dfp_id;?>">
											&nbsp;<img style="width:20px" title="รายงานภาพรวมของแบบประเมิน" src="<?php echo base_url('images/icons/color/user.png');?>"> </a>
											&nbsp;<a target="_blank" href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_clg/getRsDfpQualityTeacher/".$year."/".$term."/".$af_id.'/'.$row->dfp_id;?>">
											<img style="width:20px" title="รายงานภาพรวมคุณภาพการสอน จำแนกรายวิชาที่สอน" src="<?php echo base_url('images/icons/color/book.png');?>"></a>
										</td>
									</tr>
							<?php } } ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>                    
		</div>  

	</div>
</div>