<script type="text/javascript">
	/*$(document).ready(function() {
		$('#da-ex-datatable-numberpaging').dataTable( {
			"bDestroy": true,
			sPaginationType: "full_numbers",
			"bSortable": false,
			"aaSorting": []
		});
	});*/
</script>
<div id="da-content-wrap" class="clearfix">
    <div id="da-content-area">
	
        <div class="grid_2_center">
			<div class="da-panel">
			     <div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>กำหนดผู้ถูกประเมิน</b>
					</span>
				</div>
				<?php echo form_open($this->config->item("amp_path")."c_define_SR/assignInsert2", array("name" => "myform", "id" => "myform"));?>
				<div class="da-form">
					<div class="da-panel-content">
						<!--<div class="da-panel-content" style="border:1px solid #CACACA">-->
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th  style="text-align:center;width:2%;display:none;"><b>ลำดับ</b></th>
										<th  style="text-align:center;width:38%;"><b>เลือก</b></th>
										<th  style="text-align:center;width:60%;"><b>ชั้นปีการศึกษา</b></th>
									</tr>
								</thead>
								<tbody>
							<?php $i=1;foreach($rs_studyyear->result() as $r){ ?>
								<tr>
									<td style="display:none;width:2%;"><?php echo $i;?></td>
									<td style="width:38%;"><center>
									<?php if(is_null($r->ag_id)){ ?>
										<input type="checkbox" name="sy[]" class="sy" value="<?php echo $r->syCode;?>"/>
									<?php } else { ?>
										<input type="checkbox" checked="checked"  disabled="disabled" title="ข้อมูลได้ถูกกำหนดแล้ว.." />
									<?php } ?>
									</center></td>
									<td style="width:60%;"><center><?php echo $r->syName;?></center></td>
								</tr>
							<?php $i++;} ?>
								</tbody>
							</table>
								
							<div class="da-button-row">
								<input type="hidden" name="flag" value="2" />
								<input type="hidden" name="dfpId" value="<?php echo $dfpId;?>" />
								<input type='submit' id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก">
							</div>
							
						<!--</div>-->
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>
	</div>
</div>