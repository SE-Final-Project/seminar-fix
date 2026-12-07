<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<div id="da-content-wrap" class="clearfix">
	<!-- Content Area -->
	<div id="da-content-area">
		<div class="grid_4">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>แสดงรายการ</b>
                    </span>
                </div>
				
				<div class="da-panel-content">
				<?php echo form_open($this->config->item("amp_path")."c_define_SR/insert_assign", array("method"=>"POST","name" => "myform", "id" => "myform"));?>
					<div class="da-form">
						<table id="da-ex-datatable-numberpaging" class="da-table">
							<thead>
								<tr>
									<th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
									<th style="text-align:center;width:13%;"><b>รหัสวิชา</b></th>
									<th style="text-align:center;width:60%;"><b>รายวิชาที่เปิดสอน<?php echo " ( ปีการศึกษา ".$dfp->dfp_year." / ภาคการศึกษาที่ ".$dfp->dfp_tm_id." )";?></b></th>
									<th style="text-align:center;width:12%;"><b>กลุ่มผู้เรียน</b></th>
								</tr>
							</thead>
							<tbody>
							<?php $nco=0;foreach($co as $rco){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$nco;?></td>
									<td style="text-align:center;"><?php echo $rco->crsCode;?></td>
									<td style="text-align:left;">
										<a class="fancy" href="<?php echo site_url().$this->config->item("amp_path")."c_define_SR/showDefinePeriodList/".$dfp->dfp_id."/".$rco->coId;?>">
											<?php echo $rco->crsName;?><br/>
											<?php echo "<i><font style='font-size:80%;'>( ".$rco->curName." )</font></i>";?>
									</td>
										</a>
									</td>
									<td style="text-align:center;"><?php echo $rco->coSection;?></td>
								</tr>
							<?php } ?>
							</tbody>	
						</table>
					</div>
				<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$("#myform").submit(function (){
		$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
		//return false;
	});
	$("#checkall").click(function (){
		if($(this).prop("checked")){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			$("input[name='data[]']").prop("checked",true);
		}else{
			$("#myform")[0].reset();
			$("select[name=da-ex-datatable-numberpaging_length]").val(10).change();
		}
	});
</script>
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
			
		},
		onClosed			:  function(){
		}
	});
</script>