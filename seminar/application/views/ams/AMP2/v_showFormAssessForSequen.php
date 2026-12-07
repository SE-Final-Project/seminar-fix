<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/tinybox.js"></script>

<script type="text/javascript">
	
</script>
<style>
	label {
		margin-left : 2em;
	}
	img:hover {
		cursor : pointer;
	}
</style>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">

		<div class="grid_3_center">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
                        <b>แสดงแบบประเมิน</b>
                    </span>
                </div>
				
				<div class="da-form">
					<div class="da-panel-content with-padding ">
						<div class="da-panel-content" style="border:1px solid #CACACA">					
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;display:none;">ลำดับ</th>
										<th style="text-align:center;width:64%;"><b>แบบประเมิน</b></th>
										<th style="text-align:center;width:18%;"><b>วันที่ปรับปรุง</b></th>
										
									</tr>
								</thead>
								<tbody>
								<?php $i=0;foreach($af->result() as $row){ ?>
									<tr>
										<td style="text-align:center;display:none;"><?php echo ++$i;?></td>
										<td>
											<a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_sequen_weight/showSequenSA/".$row->af_id?>">
											<?php echo $row->af_name." - ".$row->af_topic;?>
											</a>
											<input type="hidden" name="af_id" value="<?php echo $row->af_id;?>"/>
											<input type="hidden" name="af_name" value="<?php echo trim($row->af_name);?>"/>
											<input type="hidden" name="af_topic" value="<?php echo trim($row->af_topic);?>"/>
											<input type="hidden" name="af_detail" value="<?php echo trim($row->af_detail);?>"/>
											<input type="hidden" name="af_explains" value="<?php echo trim($row->af_explains);?>"/>
											<input type="hidden" name="af_ts_id" value="<?php echo trim($row->af_ts_id);?>"/>
										</td>
										<td style="text-align:center;"><?php echo transDate($row->af_date);?></td>
										
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						</div>
						<br>
					</div>
				</div>
			</div>
		</div>
	
	</div>
</div>
