<?php 
	/*
		Description for Controller/Model/View : View จัดการ config ค่าต่างๆ ใน PartSize
		Last Update By : Rakchon Noipathom
		Last Update : 08/11/2558 
	*/
?>
<html>
	<script>
	function Submit(loop_real_size){
		var check = 0;
		var data = new Array();
		
		$('.PartsType').each(function(index){
				for(i=0;i<loop_real_size;i++){
					if($('#ValuePartsSize_'+index+'_'+i).val()>999){
						$('#dialogalert').dialog({
							resizable: false,
							title:'แจ้งเตือน',
							width: 550,
							height: "auto",
							buttons:{
								"บันทึก":function(){
									$('#dialogalert').dialog('close');
								},
							}
							}); // close dialog
						check = 1; 
					} // End if
				}
		}); // END each of check 
		
		if(check == 0 ){
			$('.PartsType').each(function(index){
					for(i=0;i<loop_real_size;i++){
						data.push({
							ptt_id : $("#PartsType_"+index).val(),
							rs_id : $('#IdRealSize_'+index+'_'+i).val(),
							pts_size : $('#ValuePartsSize_'+index+'_'+i).val()
						});
					}
			}); // END each
			
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/admin/UpdatePartSize",
				type: "post",
				data: {
					lang_id : "<?php echo $language->lang_id;?>",
					obj_data : data
				},
				success:function(result){
					window.location.href = "<?php echo base_url();?>index.php/OPPMS/admin/IndexPartSize";
					//$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
				},
				error:function(){
					$.jGrowl("บันทึกข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
				}
			}); // ajax
		}
	}
	</script>
	<body>
		<div id="da-content-area">
			<div class="grid_4_center">
				<div class="da-panel-widget ppm_shadow">
					<h1 class="ppms_h1" id="lang">หน้าตั้งค่าประเภทภาษา <?php echo $language->lang_name;?></h1>
					<?php if($PartsType != NULL){ ?>
						<form id="checkvalue" class="da-form" style="padding-top:23px;">
							<?php $Num_PT = 0; foreach($PartsType as $PT){ ?>
								<fieldset class="PartsType"class="da-form-inline">
									<legend><strong><?php echo $PT->ptt_name;?></strong></legend>
									<input id="PartsType_<?php echo $Num_PT;?>" type="hidden" value="<?php echo $PT->ptt_id;?>">
									<div class="da-form-row">
										<?php $Num_RS = 0; foreach($RealSize as $RS){ ?>
											<label style="width: 200px;"><?php echo $RS->rs_name;?> : <span class="required"> *</span></label>
											<div class="da-form-item" >
												<input id="ValuePartsSize_<?php echo $Num_PT.'_'.$Num_RS;?>" style="border: 1px solid #d1d1d1; padding: 6px; width: 30%;" type="number" value="<?php 	$st = 0;
																																																		foreach($PartsSize as $PS){
																																																		if($PT->ptt_id == $PS->pts_ptt_id && $RS->rs_id == $PS->pts_rs_id && $PS->pts_size != NULL){
																																																				echo $PS->pts_size;
																																																				$st = 1;
																																																				break;
																																																		} // END IF
																																																		
																																																	}if($st == 0){echo 0;}?>" />
												<input id="IdRealSize_<?php echo $Num_PT.'_'.$Num_RS;?>" type="hidden" value="<?php echo $RS->rs_id;?>"/>
											</div><br>
										<?php $Num_RS++; }?> <!-- END LOOP RealSize --> 
									</div>
								</fieldset>
							<?php $Num_PT++;}?> <!-- END LOOP PartsType -->
							<div class="modal-footer">
								<button type="button" class="btn btn-success" value="บันทึก" onclick="Submit(<?php echo $Num_RS;?>)"  > บันทึก</button>
							</div>
						</form>
					<?php } ?>
				</div>
			</div>
		</div>
		
<!-- dialog alert partsize -->
		<div id="dialogalert" style="display: none;">
			<p> กรุณาป้อนข้อมูลไม่เกิน 999 </p>
		</div>
<!-- End dialog  -->
	</body>
</html>