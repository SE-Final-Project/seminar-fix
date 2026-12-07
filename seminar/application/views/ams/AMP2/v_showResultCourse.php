<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />

<style>
	td{
		font-style	:	italic;
		text-align	:	center;
		background-color	:	white;
	}
</style>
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

		<div class="grid_4">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>ผลการประเมินรายวิชาตามภาระงานสอน</b>
                    </span>
                </div>
				
				<div class="da-panel-content">
					<table class="da-table da-detail-view" style="table-layout:fixed;">
						<tbody>
							<tr>
								<th style="width:15%;">ปีการศึกษา</th>
								<td style="width:35%;"><?php echo $co->coAcY;?></td>
								<th style="width:15%;">ภาคการศึกษา</th>
								<td style="width:35%;"><?php echo $co->coTmId;?></td>
							</tr>
							<tr>
								<th>วิชา/หลักสูตร</th>
								<td colspan="3">
									<?php echo $co->crsName;?> ( <?php echo $co->crsNameE;?> )
								</td>
							</tr>
							<tr>
								<th>รหัสวิชา</th>
								<td><?php echo $co->crsCode;?></td>
								<th>หน่วยกิต</th>
								<td><?php echo $co->crsUnit;?></td>
							</tr>
							<tr>
								<th>อาจารย์ผู้สอน</th>
								<td style="text-align:left;">
									<?php foreach($prs as $rprs){ ?>
										<span><?php echo "อาจารย์".$rprs->fName."  ".$rprs->lName;?></span><br/>
									<?php } ?>
								</td>
								<th>กลุ่ม</th>
								<td>
									<select style="width:100%;" name="cosection" class="chzn-select" onchange="editPathFancy(this.value);">
										<option value="%">รวมทุกกลุ่ม</option>
								<?php foreach($cosection as $rcosec){ ?>
										<option value="<?php echo $rcosec->coId;?>" >
											<?php echo "ชั้นปี ".$rcosec->coSyId." กลุ่ม ".$rcosec->coSection;?>
										</option>
								<?php } ?>
									</select>
								</td>
							</tr>
				<?php	$ncur = 0;
						foreach($cur as $rcur){ ?>
							<tr>
								<th>หลักสูตรที่ <?php echo ++$ncur;?></th>
								<td colspan="3">
									<b><?php echo $rcur->curName;?></b>
								
								
								</td>
							</tr>
				<?php 	} ?>
							<!--<tr>
								<th>แบบประเมิน</th>
								<td colspan="3">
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
							</tr>-->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	
	</div>
</div>