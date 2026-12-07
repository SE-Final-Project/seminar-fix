<script>
	/*$(document).ready(function() {
		$('#da-ex-datatable-numberpaging').dataTable( {
			"bDestroy": true,
			sPaginationType: "full_numbers",
			"bSortable": false,
			"aaSorting": []
		});
	});*/
	function checkedCur(id){
		$("."+id).click();
	}
	$(document).ready(function() {
		$('#myform').submit(function (){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			return true;
		});
	});
</script>
<div id="da-content-wrap" class="clearfix">
    <div id="da-content-area">
        <div class="grid_4_center">
			<div class="da-panel">
			     <div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>กำหนดผู้ถูกประเมิน</b>
					</span>
				</div>
			<?php echo form_open($this->config->item("amp_path")."c_define_SR/assignCurriculumInsert", array("name" => "myform", "id" => "myform"));?>
				<div class="da-form">
					<div class="da-panel-content">

							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>	
									<tr>
										<td style="text-align:center;font-weight:bold;width:8%;">ลำดับ</td>
										<td style="text-align:center;font-weight:bold;width:55%;">ชื่อหลักสูตร</td>
										<td style="text-align:center;font-weight:bold;width:37%;">เลือกชั้นปี</td>
									</tr>
								</thead>
								<?php $i=1;foreach($cur as $kcur=>$rcur){ ?>
									<tr>
										<td style="text-align:center;"><?php echo $i;?></td>
										<td><?php echo $rcur;?></td>
										<td>
										<?php $j=1;foreach($sy as $ksy=>$rsy){
											if($kcur == $rsy->curId){
												$s = explode ( ',', $rsy->syId );
												sort($s);
												foreach($s as $rs){
													$attr = " id='chck_".$kcur."_".$j."' onClick='checkedCur(this.id);' ";
													echo form_checkbox('sy[]',$rs,'',$attr);
													$attr = " class='chck_".$kcur."_".$j."' style='display:none;' ";
													echo form_checkbox('cur[]',$kcur,'',$attr);
													echo "ชั้นปี ".$rs;
													
													$j++;
												}
												
												break;
											}
										} ?>
										</td>
									</tr>
								<?php $i++;} ?>

								<tbody>   
								</tbody>
							</table>
							<div class="da-button-row">
								<input type="hidden" id="dpfId" name="dpfId" value="<?php echo $lastId;?>" />
								<input type='submit' id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก">
							</div>
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>
	</div>
</div>