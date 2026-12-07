<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">

		<div class="grid_4_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>ผลการประเมินอาจารย์</b>
                    </span>
                </div>
				
				<div class="da-form">
					<div class="da-panel-content">
						<!--<div class="da-panel-content" style="border:1px solid #CACACA">-->
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;width:7%;"><b>ลำดับ</b></th>
										<th style="text-align:center;width:18%;"><b>ปีการศึกษา/ภาค</b></th>
										<th style="text-align:center;width:75%;"><b>รายวิชาตามภาระรับผิดชอบ</b></th>
									</tr>
								</thead>
								<tbody>
								<?php $nps=0;
									foreach($ps as $rps){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$nps;?></td>
										<td style="text-align:center;"><?php echo $rps->coAcY."/".$rps->coTmId;?></td>
										<td style="text-align:left;">
											<a class="da-tooltip-s" title="แสดงผลการประเมิน" href="<?php echo base_url().$this->config->item("amp_path");?>">
												<?php echo $rps->prefixName.$rps->fName." ".$rps->lName;?><br/>
												<?php echo "<i><font style='font-size:80%;'>( ".$rps->crsName." - ".$rps->curName." )</font></i>";?>
											</a>
										</td>
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						<!--</div>-->
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
