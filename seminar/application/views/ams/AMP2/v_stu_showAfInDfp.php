<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">
		<div class="grid_4_center">
            <div class="da-panel">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>เข้าประเมินผล</b>
                    </span>
                </div>
				
				<div class="da-panel-content">	
				
					<table id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
							<tr>
								<th style="text-align:center;display:none;"><b>ลำดับ</b></th>
								<th style="text-align:center;width:90%;"><b>แบบประเมิน ณ  <u><i>วันที่ <?php echo transDate(date("Y-m-d"));?></i></u></b></th>
								<th style="text-align:center;width:10%;"><b>สถานะ</b></th>
							</tr>
						</thead>
						<tbody>
						<?php 
							$nafInDfp=0;foreach($afInDfp as $kafInDfp=>$rafInDfp){ ?> 
							<tr>
								<td style="text-align:center;display:none;"><?php echo ++$nafInDfp;?></td>
								<td style="text-align:center;">
									<?php $image = "";
										switch($rafInDfp->dfp_flag){
											case 0 : 
											break;
											case 2 : 
												$image = "<img style='float:left;height:20px;width:20px' title='ชั้นปี' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."star_1.png"."'/>";
											break;
											case 3 : 
												$image = "<img style='float:left;height:20px;width:20px' title='หลักสูตร' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."bookmark_book.png"."'/>";
											break;
											case 5 : 
											break;
											case 6 : 
												$image = "<img style='float:left;height:20px;width:20px' title='รายวิชา' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."book_open.png"."'/>";
											break;
											case 7 : 
												$image = "<img style='float:left;height:20px;width:20px' title='รายสัปดาห์' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."weather_sun.png"."'/>";
											break;
											case 8 : 
												$image = "<img style='float:left;height:20px;width:20px' title='รายอาจารย์' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."user_black_female.png"."'/>";
											break;
											case 9 : 
												$image = "<img style='float:left;height:20px;width:20px' title='แหล่งฝึก' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."house.png"."'/>";
											break;
											case 10 : 
												$image = "<img style='float:left;height:20px;width:20px' title='รายวิชา' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."book_open.png"."'/>";
											break;
											default : break;
										} 
									?>
									<?php echo $image;?>
									<a href="<?php echo site_url().$this->config->item("amp_path");?>c_formAssess/showExAss/<?php echo $rafInDfp->dfp_af_id;?>">
										<?php echo $rafInDfp->af_topic;?></a>
									<br/><?php echo "( ประเมินเมื่อ ".transDate($rafInDfp->dfp_date_start)." ถึง ".transDate($rafInDfp->dfp_date_end)." )";?>
								</td>
								<td style="text-align:center;width:10%;">
									<?php 
										if(is_null($rafInDfp->asr_id)){
											echo "<img title='ยังไม่ได้ประเมินผล' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."arrow_right.png"."'/>";
										}else{
											echo "<img title='ประเมินผลสำเร็จ' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."accept.png"."'/>";
										}
									?>
								</td>
							</tr>

						<?php 	
							}
						?>
						</tbody>	
					</table>
					
				</div>
			</div>
		</div>

	</div>
</div>