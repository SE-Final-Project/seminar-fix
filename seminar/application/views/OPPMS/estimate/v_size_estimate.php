<?php
	/*
		Description for View :
		Last Update By : Krittachai Seedaeng
		Last Update : 07/11/2558
	*/
?>
<legend>การประมาณขนาดของโปรแกรม</legend>
<div class="col-md-12" >
	<div class="col-md-12">
		<div class="col-md-8">
			<div class="da-form-row">
				<div class="form-group col-md-6">
					<label>เพิ่ม</label>
					<input type="number" id="add_size" name="add_size" min="0" value="0" class="form-control">
				</div>
				<div class="form-group col-md-6">
					<label>ลบ</label>
					<input type="number" id="delete_size" name="delete_size" min="0" max="<?php if(isset($loc_before[0]->psp_loc_a)){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" value="0" class="form-control">
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="col-md-8">
			<div class="da-form-row">
				<div class="form-group col-md-6">
					<label>แก้ไข</label>
					<input type="number" id="mod_size" name="mod_size" min="0" value="0" class="form-control">
				</div>
				<div class="form-group col-md-6">
					<label>นำกลับมาใช้ใหม่</label>
					<input type="number" id="reuse_size" name="reuse_size" min="0" value="0" class="form-control">
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="col-md-8">
			<div class="da-form-row">
				<div class="form-group col-md-6">
					<label>ของเดิม</label>
					<input type="text" id="base_size" name="base_size" value="<?php if(isset($loc_before[0]->psp_loc_a)){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" class="form-control" disabled>
					<input type="hidden" id="base_size2" name="base_size2" value="<?php if(isset($loc_before[0]->psp_loc_a)){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" >
				</div>
				<div class="form-group col-md-6">
					<label>รวม</label>
					<input type="text" id="show_total" name="show_total" value="<?php if(isset($loc_before[0]->psp_loc_a)){echo $loc_before[0]->psp_loc_a;}else{echo 0;} ?>" class="form-control" disabled>
					<input type="hidden" id="total_size" name="total_size" value="0"></input>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	//////////////////ON KEY UP///////////////////////
	$(document).on("keyup",":input[name='add_size']",function( event ) {
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			$(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) - parseInt($(":input#delete_size").val()) );
		}
		if($('#add_size').val()<= 0){
			$('#add_size').val(0);
		}
	});
	$(document).on("keyup",":input[name='delete_size']",function( event ) {
		if($(this).val() > parseInt($(":input#base_size").val())){
			$(this).val('0');
			$(":input#show_total").val( parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(this).val()) );
		}else if($(this).val() == '') {
			$(this).val('0');
			$(":input#show_total").val( parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(this).val()) );
		}
		else {
			$(":input#show_total").val( parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(this).val()) );
		}
		if($('#delete_size').val()<= 0){
			$('#delete_size').val(0);
		}
	});
	$(document).on("keyup",":input[name='reuse_size']",function( event ) {
		
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			// $(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
			$(":input#show_total").val(parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
		}
		if($('#reuse_size').val()<= 0){
			$('#reuse_size').val(0);
		}
	});
	$(document).on("keyup",":input[name='mod_size']",function( event ) {
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			// $(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
			$(":input#show_total").val(parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
		}
		if($('#mod_size').val()<= 0){
			$('#mod_size').val(0);
		}
	});
	//////////////////ONCHANGE///////////////////////
	$(document).on("change",":input[name='add_size']",function( event ) {
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			$(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) - parseInt($(":input#delete_size").val()) );
		}
	});
	////////// Error ////////////////////
	$(document).on("change",":input[name='delete_size']",function( event ) {
		if($(this).val() > $(":input#base_size").val()){
			//$(this).val('0');
			$(":input#show_total").val( parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(this).val()) );
		}else if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			$(":input#show_total").val( parseInt($(":input#base_size").val()) + parseInt($(":input#reuse_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(this).val()) );
		}
	});
	/////////////////////////////////////
	$(document).on("change",":input[name='reuse_size']",function( event ) {
		
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			// $(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
			$(":input#show_total").val(parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
		}
	});
	$(document).on("change",":input[name='mod_size']",function( event ) {
		if($(this).val() == '') {
			$(":input#show_total").val('0');
		}else {
			// $(":input#show_total").val( parseInt($(this).val()) + parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
			$(":input#show_total").val(parseInt($(":input#base_size").val()) + parseInt($(":input#add_size").val()) - parseInt($(":input#delete_size").val()) );
		}
	});
</script>
