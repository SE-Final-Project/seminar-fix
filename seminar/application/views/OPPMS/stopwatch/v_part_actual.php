<div id="da-content-area">
	<div class="grid_4_center">
	<div class="panel panel-blue" data-widget='{"draggable": "false"}'>
		<div class="panel-heading"><b>กรอกข้อมูล Actual Parts</b></div>
		<div class="panel-body" style="display: block;">
			<div class="tab-pane active" id="domwizard">
				<?php
					$attributes = array('class' => 'da-form','id' => 'estimate_time');
					echo form_open("OPPMS/estimate/InsertActualPartEstimate/".$pg_id."/".$pg_pspt); 
				?>
				<legend>Actual parts addition</legend>
<div class="col-md-12" >
	<div class="da-form-row">
		<div class="form-group col-md-12">
		<button type="button" class="btn btn-lg btn-primary tooltips" id="add_addition" value="เพิ่ม " style="float:left;">เพิ่ม</button>
		</div>
	</div>
	<div class="da-form-row" id="local_addition">
		<div class="col-md-3">
			<label> ชื่อ  </label>
			<input type="text" name="name_est_add[]" class="form-control">
		</div>
		<div class="col-md-2">
			<label> ภาษา  </label>
			<select name="lang_est_add[]" class="form-control">
				<?php  foreach($pg_language as $row){ ?>
				<option value="<?php echo $row->lang_id; ?>"><?php echo $row->lang_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> ประเภท  </label>
			<select name="type_est_add[]" class="form-control">
				<?php  foreach($name_type as $row){ ?>
				<option value="<?php echo $row->ptt_id; ?>"><?php echo $row->ptt_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> จำนวน  </label>
			<input type="text" name="item_est_add[]" value="0" class="form-control">
		</div>
		<div class="col-md-2">
			<label> น้ำหนักขนาด </label>
			<select name="rel_est_add[]" class="form-control">
				<?php  foreach($rel_size as $row){ ?>
				<option value="<?php echo $row->rs_id; ?>"><?php echo $row->rs_name; ?></option>
				<?php } ?>
			<select>
		</div>
		<div class="col-md-1">
			<label> ขนาด </label>
			<input type='text' name='size_est_add[]' value='0' class="form-control">
		</div>
		<div class="col-md-2">
			<label> นำกลับมาใช้ </label>
			<select name="NR_est_add[]" class="form-control">
				<option value='N'>No</option>
				<option value='Y'>Yes</option>
			<select><br><br>
		</div>
	</div>
	<div class="clear"></div>
</div>
<!-- Reused Parts -->
<legend>Actual parts reused</legend>
<div class="col-md-12" >
	<div class="da-form-row">
		<div class="form-group col-md-12">
		<button type="button" class="btn btn-lg btn-primary tooltips" id="add_reused" value="เพิ่ม " style="float:left;">เพิ่ม</button>
		<div class="pull-right">
								<button type="submit" class="btn-success btn pull-right">บันทึก</button>
							</div>
		</div>
	</div>
	<div class="col-md-12" id="local_reused">
		<div id ="not_data">
			
		</div>
		<div class="clear"></div>
	</div>
</div>
		
				<div id="hide_button_3" >
							
				</div>
			
				<?php echo form_close(); ?>
		
			</div>
		</div>
	</div>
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
								+"<div class='form-group col-md-3'><input type='text' name='size_est_rs[]' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br><br></div>");
			}else{
				if(part_reuse_num ==2){
			$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='form-group col-md-3'><input type='text' name='name_est_rs[]' class='form-control'></div>"
									+"<div class='form-group col-md-3'><input type='text' name='size_est_rs[]' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br></div>");
				}else{
					$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><br><div class='form-group col-md-3'><input type='text' name='name_est_rs[]' class='form-control'></div>"
									+"<div class='form-group col-md-3'><input type='text' name='size_est_rs[]' value='0' class='form-control'></div><a class='btn btn-danger' onclick='DeletePartReuse("+part_reuse_num+")'><i class='ti ti-close'></i></a><br></div>");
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
								+"<div class=' col-md-1'><input class='part_item form-control' type='text' name='item_est_add[]' value='0'></div>"
								+"<div class='col-md-2'><select class='part_rel form-control' name='rel_est_add[]'>"
								<?php  foreach($rel_size as $row){ ?>
								+"<option value='<?php echo $row->rs_id; ?>'><?php echo $row->rs_name; ?></option>"
								<?php } ?>
								+"</select ></div>"
								+"<div class='col-md-1'>"
								+"<input class='part_size_real form-control' type='text' name='size_est_add[]' value='0'></div>"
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