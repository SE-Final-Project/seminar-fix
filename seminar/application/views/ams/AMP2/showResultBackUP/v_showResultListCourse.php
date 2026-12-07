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
                        <b>ผลการประเมินรายวิชา</b>
                    </span>
                </div>
				
				<div class="da-form">
					<div class="da-panel-content">
						<!--<div class="da-panel-content" style="border:1px solid #CACACA">-->
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
										<th style="text-align:center;width:15%;"><b>ปีการศึกษา/ภาค</b></th>
										<th style="text-align:center;width:65%;"><b>รายวิชาที่เปิดสอน</b></th>
										<th style="text-align:center;width:15%;"><b>เครื่องมือ</b></th>
									</tr>
								</thead>
								<tbody>
								<?php $nco=0;
									foreach($co as $rco){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$nco;?></td>
										<td style="text-align:center;"><?php echo $rco->coAcY."/".$rco->coTmId;?></td>
										<td style="text-align:left;">
											<a class="da-tooltip-s" title="แสดงผลการประเมิน" href="<?php echo base_url().$this->config->item("amp_path");?>">
												<?php echo "[".$rco->crsCode."] ".$rco->crsName;?><br/>
												<?php echo "<i><font style='font-size:80%;'>( ".$rco->curName." )</font></i>";?>
											</a>
										</td>
										<td style="text-align:center;">
											<a class="fancy" href="<?php echo base_url().$this->config->item("amp_path");?>">
												<img style="margin:0px 8px 0px 0px;height:20px;width:20px" title="รายวิชา" class="da-tooltip-s" src="<?php echo base_url().$this->config->item('icon_color')."book_open.png";?>"/>
											</a>
											<a class="fancy" href="<?php echo base_url().$this->config->item("amp_path");?>">
												<img style="margin:0px 8px 0px 8px;height:20px;width:20px" title="อาจารย์ผู้สอน" class="da-tooltip-s" src="<?php echo base_url().$this->config->item('icon_color')."user_black_female.png";?>"/>
											</a>
											<a class="fancy" href="<?php echo base_url().$this->config->item("amp_path");?>">
												<img style="margin:0px 0px 0px 8px;height:20px;width:20px" title="แหล่งฝึก" class="da-tooltip-s" src="<?php echo base_url().$this->config->item('icon_color')."house.png";?>"/>
											</a>
										</center></td>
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
