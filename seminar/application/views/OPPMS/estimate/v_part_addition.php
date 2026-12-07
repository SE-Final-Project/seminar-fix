<?php
	/*
		Description for View :
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558
	*/
?>
<script>
$(document).ready(function(){
	$('#num_addition').keyup(function(){
		if($('#num_addition').val()<= 0){
			$('#num_addition').val(0);
		}
	});
	$('#size_addition').keyup(function(){
		if($('#size_addition').val()<= 0){
			$('#size_addition').val(0);
		}
	});
});
</script>
<!-- Part Addition -->
<legend>การประมาณ Parts</legend>
<div class="col-md-12">
	<div class="da-form-row">
		<div class="form-group col-md-12">
		<button type="button" class="btn btn-lg btn-primary tooltips" id="add_addition" value="เพิ่ม " style="float:left;">เพิ่ม</button>
		</div>
	</div>
	<div class="da-form-row" id="local_addition">
		<div class="col-md-3">
			<label> ชื่อ  </label><br><br><br>
			<input type="text" name="name_est_add[]" class="form-control">
		</div>
		<div class="col-md-2">
			<label> ภาษา  </label><br><br><br>
			<select name="lang_est_add[]" class="form-control">
				<?php  foreach($pg_language as $row){ ?>
				<option value="<?php echo $row->lang_id; ?>"><?php echo $row->lang_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> ประเภท  </label><br><br><br>
			<select name="type_est_add[]" class="form-control">
				<?php  foreach($name_type as $row){ ?>
				<option value="<?php echo $row->ptt_id; ?>"><?php echo $row->ptt_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> จำนวน  </label><br><br><br>
			<input type="number" id="num_addition" name="item_est_add[]" min="0" value="0" class="form-control">
		</div>
		<div class="col-md-2">
			<label> น้ำหนักขนาด </label><br><br><br>
			<select name="rel_est_add[]" class="form-control">
				<?php  foreach($rel_size as $row){ ?>
				<option value="<?php echo $row->rs_id; ?>"><?php echo $row->rs_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> ขนาด </label><br><br><br>
			<input type='number' id="size_addition" name='size_est_add[]' min="0" value='0' class="form-control">
		</div>
		<div class="col-md-2">
			<label> นำกลับมาใช้ </label><br><br><br>
			<select name="NR_est_add[]" class="form-control">
				<option value='N'>No</option>
				<option value='Y'>Yes</option>
			<select><br><br>
		</div>
	</div>
	<div class="clear"></div>
</div>
<!-- Reused Parts -->
<legend>Part Reused</legend>
<div class="col-md-12" >
	<div class="da-form-row">
		<div class="form-group col-md-12">
		<button type="button" class="btn btn-lg btn-primary tooltips" id="add_reused" value="เพิ่ม " style="float:left;">เพิ่ม</button>
		</div>
	</div>
	<div class="col-md-12" id="local_reused">
		<div id ="not_data">
			
		</div>
		<div class="clear"></div>
	</div>
</div>
<script>
var part_num = 0;
var part_reuse_num = 0;
var table_part_size = <?php echo json_encode($part_size); ?>;
	$(document).ready(function(){
		$("#add_reused").click(function(){
			part_reuse_num++;
			if(part_reuse_num ==1){
			$('#not_data').html("<div id='name_reuse'><div class='form-group col-md-3'><label>ชื่อ</label></div><div class='form-group col-md-3'><label>การประมาณการ</label></div><br><br></div>");
			$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='form-group col-md-3'><input type='text' name='name_est_rs[]' class='form-control'></div>"
								+"<div class='form-group col-md-3'><input type='number' name='size_est_rs[]' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br><br></div>");
			}else{
				if(part_reuse_num ==2){
			$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='form-group col-md-3'><input type='text' name='name_est_rs[]' class='form-control'></div>"
									+"<div class='form-group col-md-3'><input type='number' name='size_est_rs[]' min='0' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br></div>");
				}else{
					$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><br><div class='form-group col-md-3'><input type='text' name='name_est_rs[]' class='form-control'></div>"
									+"<div class='form-group col-md-3'><input type='number' name='size_est_rs[]' min='0' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br></div>");
				}
			}
		});
		$("#add_addition").click(function(){
			$("#local_addition").append("<div class='row_part_"+part_num+"'><div class='form-group col-md-3'><input  type='text' name='name_est_add[]' class='form-control'></div>"
								+"<div class=' col-md-2'><select class='part_lang form-control' name='lang_est_add[]'>"
								<?php  foreach($pg_language as $row){ ?>
								+"<option value='<?php echo $row->lang_id; ?>'><?php echo $row->lang_name; ?></option>"
								<?php } ?>
								+"</select></div>"
								+"<div class=' col-md-1'><select class='part_type form-control' name='type_est_add[]'>"
								<?php  foreach($name_type as $row){ ?>
								+"<option value='<?php echo $row->ptt_id; ?>'><?php echo $row->ptt_name; ?></option>"
								<?php } ?>
								+"</select></div>"
								+"<div class=' col-md-1'><input class='part_item form-control' id='num_addition' type='number' name='item_est_add[]' min='0' value='0'></div>"
								+"<div class='col-md-2'><select class='part_rel form-control' name='rel_est_add[]'>"
								<?php  foreach($rel_size as $row){ ?>
								+"<option value='<?php echo $row->rs_id; ?>'><?php echo $row->rs_name; ?></option>"
								<?php } ?>
								+"</select ></div>"
								+"<div class='col-md-1'>"
								+"<input class='part_size_real form-control' id='size_addition' type='number' name='size_est_add[]' min='0' value='0'></div>"
								+"<div class='col-md-2'><div class='input-group'><select name='NR_est_add[]' class='form-control'><option value='N'>No</option><option value='Y'>Yes</option></select><span class='input-group-btn'>"
								+"<a class='btn btn-danger' onclick='DeletePart("+part_num+")'><i class='ti ti-close'></i></a></span></div>"
								+"<br><br></div>");
			part_num++;
		});
	});

	function CalSizePart(index){
		var size;
			$.each(table_part_size,function(){
				if(this.pts_ptt_id == $(".part_type").eq(index).val()){
					if(this.pts_rs_id == $(".part_rel").eq(index).val()){
						if(this.pts_lang_id == $(".part_lang").eq(index).val()){
							size = this.pts_size;
						}
					}
				}
				$(".part_size").eq(index).val($(".part_item").eq(index).val()*size);
				$(".part_size_real").eq(index).val($(".part_item").eq(index).val()*size);
			});
	}
	function DeletePart(index){
		$(".row_part_"+index).remove();
		part_num--;
	}
	function DeletePartReuse(index){
		$(".row_part_reuse_"+index).remove();
		part_reuse_num--;
		if(part_reuse_num ==0){
			$('#name_reuse').remove();
		}
	}
</script>
