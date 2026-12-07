<?php 
	/*
		Description for View :
		Last Update By : Krittachai Seedaeng
		Last Update : 07/11/2558 
	*/
?>
			<h1 class="ppms_h1">การประมาณขนาดของโปรแกรม</h1>
					<fieldset class="da-form-inline">
					<legend>ขนาด</legend>
						<div class="da-form-row">
							<label><span style="float:right;">Add</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="add_size" name="add_size" value="0"></input>
							</div>
							<label><span style="float:right;">Delete</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="delete_size" name="delete_size" value="0"></input>
							</div>
						</div>
						<div class="da-form-row">
							<label><span style="float:right;">Modify</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="mod_size" name="mod_size" value="0"></input>
							</div>
							<label><span style="float:right;">Reused</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="reuse_size" name="reuse_size" value="0"></input>
							</div>
						</div>
						<div class="da-form-row">
							<label><span style="float:right;">ฺBase size</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="base_size" name="base_size" value="<?php if($loc_before[0]->psp_loc_a != NULL){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" disabled></input>
							</div>
							<label><span style="float:right;">Total</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="show_total" name="show_total" value="<?php if($loc_before[0]->psp_loc_a != NULL){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" disabled></input>
								<input type="hidden" id="total_size" name="total_size" value="0"></input>
							</div>
						</div>
					</fieldset>
						
<script>
	$(document).on("blur",":input[name='add_size']",function( event ) {
		$(":input#total_size").val(parseInt($(this).val()) + parseInt($(":input#base_size").val()) - parseInt($(":input#delete_size").val()));
		$(":input#show_total").val(parseInt($(this).val()) + parseInt($(":input#base_size").val()) - parseInt($(":input#delete_size").val()));
	});
	
	$(document).on("blur",":input[name='delete_size']",function( event ) {
		$(":input#total_size").val(parseInt($(":input#base_size").val()) - parseInt($(this).val()) + parseInt($(":input#add_size").val()));
		$(":input#show_total").val(parseInt($(":input#base_size").val()) - parseInt($(this).val()) + parseInt($(":input#add_size").val()));
	});
</script>