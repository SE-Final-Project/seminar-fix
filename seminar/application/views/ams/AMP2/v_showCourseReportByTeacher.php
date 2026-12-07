<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<script type="text/javascript">
	function editPathFancy(coId){
		if(coId == '%'){
			$('a').each(function (){
				var href = $(this).prop('href');
				var n = href.lastIndexOf ('/');
				href = href.substring (0, (n+1));
				$(this).prop('href', href);
			});
		}else{
			$('a').each(function (){
				var href = $(this).prop('href');
				var n = href.lastIndexOf ('/');
				href = href.substring (0, (n+1));
				$(this).prop('href', href+coId);
			});
		}
	}
</script>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">

		<div class="grid_4_center">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>ผลการประเมินรายวิชาโดยอาจารย์</b>
                    </span>
                </div>
				
				<div class="da-panel-content">
						<table class="da-table da-detail-view" style="table-layout:fixed;">
							<tbody>
								<tr>
									<th style="width:15%;">ปีการศึกษา</th>
									<td style="width:85%;"> : ภาคการศึกษา <?php echo $co->coTmId;?>/<?php echo $co->coAcY;?></td>
								</tr>
								<tr>
									<th style="width:15%;">รหัสรายวิชา</th>
									<td style="width:85%;"> : <?php echo $co->crsCode;?></td>
								</tr>
								<tr>
									<th style="width:15%;">ชื่อรายวิชา</th>
									<td style="width:85%;"> : <?php echo $co->crsName;?> ( <?php echo $co->crsNameE;?> )
									</td>
								</tr>
								<tr>
									<th style="width:15%;">ชื่อหลักสูตร</th>
									<td style="width:85%;"> : <?php echo $co->curName;?>
									</td>
								</tr>
								<tr>
									<th style="width:15%;">หน่วยกิต</th>
									<td style="width:85%;"><?php echo $co->crsUnit;?></td>
								</tr>
								<tr>
									<th style="width:15%;">อาจารย์ผู้สอน</th>
									<td style="text-align:left;width:85%;">
										<?php foreach($prs as $rprs){ ?>
										
											<span><?php echo "อาจารย์".$rprs->fName."  ".$rprs->lName;?></span><br/>
										
										<?php } ?>
									</td>
								</tr>
								<tr>
									<th style="width:15%;">แบบประเมิน</th>
									<td  style="width:85%;">
									<?php foreach($afDfpAg as $rafDfpAg){ ?>
										<?php $path =  site_url().$this->config->item("amp_path")."c_result/showResultByRubricAndData/$rafDfpAg->af_id/$rafDfpAg->dfp_id/$rafDfpAg->ag_id/$rafDfpAg->ag_crs_id/0/";?>
										<a class="da-tooltip-s" title="แสดงผลประเมิน" target="_blank" href="<?php echo $path;?>">
											<label style="margin-left:3em;" class="choice">
												<i><b><?php echo $rafDfpAg->af_topic;?></b>
												<?php echo " ( ".transDate($rafDfpAg->dfp_date_start)." ถึง ".transDate($rafDfpAg->dfp_date_end)." )";?></i>
											</label>
										</a>
										<br/>
									<?php } ?>
									</td>
								</tr>
							</tbody>
						</table>
				</div>
			</div>
		</div>
	
	</div>
</div>