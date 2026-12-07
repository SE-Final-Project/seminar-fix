<script>
	function checkedPlace(id){
		$("."+id).click();
	}
	$(document).ready(function() {
		$('#myform').submit(function (){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			return true;
		});
		/*
		$('#da-ex-datatable-numberpaging').dataTable( {
			"bDestroy": true,
			sPaginationType: "full_numbers",
			"bSortable": false,
			"aaSorting": []
		});*/
	});
</script>
<div id="da-content-wrap" class="clearfix">
    <div id="da-content-area">
	
        <div class="grid_2_center">
			<div class="da-panel">
			     <div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>กำหนดสถานฝึกงานที่ถูกประเมิน</b>
					</span>
				</div>
				<?php echo form_open($this->config->item("amp_path")."c_define_SR/assignExternalPlaceInsert", array("name" => "myform", "id" => "myform"));?>
				<div class="da-form">
					<div class="da-panel-content">
						<!--<div class="da-panel-content" style="border:1px solid #CACACA">-->
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th  style="text-align:center;display:none;width:2%;"><b>ลำดับ</b></th>
										<th  style="text-align:center;width:28%;"><b>เลือก</b></th>
										<th  style="text-align:center;width:60%;"><b>สถานฝึกงาน</b></th>
									</tr>
								</thead>
								<tbody>
							<?php $i=1;foreach($rs_place->result() as $r){ ?>
								<tr>
									<td style="text-align:center;display:none;width:2%;"><?php echo $i;?></td>
									<td><center>
									<?php if(is_null($r->ag_id)){ 
										echo '<input onclick="checkedPlace(this.id);" type="checkbox" value="'.$r->mepId.'" name="mep[]" id="m'.$r->mepId.'s'.$r->sepId.'" />';
										echo '<input type="checkbox" value="'.$r->sepId.'" name="sep[]" class="m'.$r->mepId.'s'.$r->sepId.'" style="display:none;"/>';
										echo '<input type="checkbox" value="'.$r->curId.'" name="curId[]" class="m'.$r->mepId.'s'.$r->sepId.'" style="display:none;"/>';
										echo '<input type="checkbox" value="'.$r->crsId.'" name="crsId[]" class="m'.$r->mepId.'s'.$r->sepId.'" style="display:none;"/>';
										echo '<input type="checkbox" value="'.$r->coId.'" name="coId[]" class="m'.$r->mepId.'s'.$r->sepId.'" style="display:none;"/>';
									} else { ?>
											<input type="checkbox" checked="checked" disabled="disabled" title="ข้อมูลได้ถูกกำหนดแล้ว.."  />
									<?php } ?>
									</center></td>
									<td title="สถานฝึกงานหลัก : สถานที่งานรอง (แผนก)" style="text-align:center;"><?php echo $r->mepName."&nbsp;&nbsp;<b>:</b>&nbsp;&nbsp;".$r->sepName;?></td>
								</tr>
							<?php $i++;} ?>
								</tbody>
							</table>
								
							<div class="da-button-row">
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
