<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">

		<div class="grid_4">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>ผลการประเมินจำแนกตามภาระหน้าที่</b>
                    </span>
                </div>
				
				<div id="da-ex-tabs">
					<ul>
                        <li><a href="#tabs-1"><img src="<?php echo base_url();?>images/icons/color/book_open.png" alt="" /> ผลการประเมินรายวิชาตามภาระงานสอน</a></li>
						<li><a href="#tabs-2"><img src="<?php echo base_url();?>images/icons/color/sitemap.png" alt="" /> ผลการประเมินรายวิชาตามภาระรับผิดชอบ</a></li>
						<li><a href="#tabs-3"><img src="<?php echo base_url();?>images/icons/color/databases.png" alt="" /> ผลการประเมินอาจารย์ตามภาระรับผิดชอบ</a></li>
                    </ul>
                    <div id="tabs-1">
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;width:7%;"><b>ลำดับ</b></th>
										<th style="text-align:center;width:18%;"><b>ปีการศึกษา/ภาค</b></th>
										<th style="text-align:center;width:75%;"><b>รายวิชาตามภาระงานสอน</b></th>
									</tr>
								</thead>
								<tbody>
								<?php $ncoTask=0;
									foreach($coTask as $rcoTask){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$ncoTask;?></td>
										<td style="text-align:center;"><?php echo $rcoTask->coAcY."/".$rcoTask->coTmId;?></td>
										<td style="text-align:left;">
											<a class="fancy da-tooltip-s" title="แสดงผลการประเมิน" href="<?php echo site_url().$this->config->item("amp_path");?>c_result/showResultCourse/<?php echo $rcoTask->coAcY."/".$rcoTask->coTmId."/".$rcoTask->coCrsId;?>">
												<?php echo "[".$rcoTask->crsCode."] ".$rcoTask->crsName;?>
											</a>
										</td>
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						</div>
					</div>
					
					<div id="tabs-2">
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;width:7%;"><b>ลำดับ</b></th>
										<th style="text-align:center;width:18%;"><b>ปีการศึกษา/ภาค</b></th>
										<th style="text-align:center;width:75%;"><b>รายวิชาตามภาระงานสอน</b></th>
									</tr>
								</thead>
								<tbody>
								<?php $ncoRes=0;
									foreach($coRes as $rcoRes){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$ncoRes;?></td>
										<td style="text-align:center;"><?php echo $rcoRes->coAcY."/".$rcoRes->coTmId;?></td>
										<td style="text-align:left;">
											<a class="fancy da-tooltip-s" title="แสดงผลการประเมิน" href="<?php echo site_url().$this->config->item("amp_path");?>c_result/showResultCourse/<?php echo $rcoRes->coAcY."/".$rcoRes->coTmId."/".$rcoRes->coCrsId;?>">
												<?php echo "[".$rcoRes->crsCode."] ".$rcoRes->crsName;?>
											</a>
										</td>
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						</div>
                    </div>
					
					<div id="tabs-3">
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
										<th style="text-align:center;width:15%;"><b>ปีการศึกษา/ภาค</b></th>
										<th style="text-align:center;width:20%;"><b>อาจารย์ผู้สอน</b></th>
										<th style="text-align:center;width:60%;"><b>รายวิชาตามภาระรับผิดชอบ</b></th>
									</tr>
								</thead>
								<tbody>
								<?php $nps=0;
									foreach($ps as $rps){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$nps;?></td>
										<td style="text-align:center;"><?php echo $rps->coAcY."/".$rps->coTmId;?></td>
										<td style="text-align:left;"><?php echo "อาจารย์".$rps->fName." ".$rps->lName;?></td>
										<td style="text-align:left;">
												<?php 
													$crsIdall = explode(",", $rps->coIdgroup);
													$crsall = explode(",", $rps->crsCurGroup);
													foreach($crsIdall as $kcrsIdall=>$rcrsIdall){
												?>
												<a class="fancy da-tooltip-s" title="แสดงผลการประเมิน" href="<?php echo site_url().$this->config->item("amp_path");?>c_result/showResultPerson/<?php echo $rps->coAcY."/".$rps->coTmId."/".$rcrsIdall."/".$rps->prsId;?>">
													<?php echo "<i><font style='font-size:80%;'>".$crsall[$kcrsIdall]."</font></i>";?>
												</a>
												<?php } ?>
										</td>
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						</div>
                    </div>
					
				</div>
			</div>
		</div>
	
	</div>
</div>

<script type="text/javascript">
	$(".fancy").fancybox({
		height 				: '100%',
		width				: '100%',
		padding				: '0',
		transitionIn		: 'none',
		transitionOut		: 'none',
		type				: 'iframe',
		topRatio    		: '0',
		afterShow: function(){
			//$(".fancybox-wrap").css({"top":0, "margin":"0 0 0 0"});			
		},
		onClosed			:  function(){
			//window.location.reload();
		}
	});
</script>