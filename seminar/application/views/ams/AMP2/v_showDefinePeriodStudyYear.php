<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<div id="da-Syntent-wrap" class="clearfix">
	<!-- Syntent Area -->
	<div id="da-Syntent-area">
		<div class="grid_4">
            <div class="da-panel Syllapsible">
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
									<th style="text-align:center;width:10%;"><b>เลือก</b></th>
									<th style="text-align:center;width:60%;"><b>ชั้นปี<?php echo " ( ปีการศึกษา ".$dfp->dfp_year." / ภาคการศึกษาที่ ".$dfp->dfp_tm_id." )";?></b></th>
								</tr>
							</thead>
							<tbody>
							<?php $nsy=0;foreach($sy as $rsy){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$nsy;?></td>
									<td style="text-align:center;">
										<!-- value format curId-crsId-SyId -->
										<input type="checkbox" name="data[]" value="<?php echo $rsy->syId;?>" <?php echo ((is_null($rsy->ag_id))?"":"checked='checked'");?>/>
									</td>
									<td style="text-align:center;"><?php echo $rsy->syName;?></td>
								</tr>
							<?php } ?>
							</tbody>	
						</table>
						<div class="da-button-row">
							<div id="da-ex-buttons-radio">
								<input type="checkbox" id="check1" name="checkall" /><label for="check1">เลือกทั้งหมด</label>
                            </div>
							<input type="hidden" id="dfpId" name="dfpId" value="<?php echo $dfp->dfp_id;?>"/>
							<input type="hidden" id="flag" name="flag" value="<?php echo $dfp->dfp_flag;?>"/>
							<input type="submit" value="ตกลง"  name="submit" title="ตกลง" class="da-tooltip-sw da-button right green" />
						</div>
					</div>
				<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	/*$("#myform").submit(function (){
		$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
		//return false;
	});*/
	$("input[name=checkall]").click(function (){
		if($(this).prop("checked")){
			//$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			$("input[name='data[]']").prop("checked",true);
		}else{
			$("#myform")[0].reset();
			//$("select[name=da-ex-datatable-numberpaging_length]").val(10).change();
		}
	});
</script>