<title>Estimate</title>	
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/css/OPPMS_CSS/OPPMs_style_temp.css"/>
<!-- Chosen Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" />	

<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />


<script>

jQuery.extend(jQuery.validator.messages, {
    required: "กรุณากรอกข้อมูล",
    max: "ใส่ข้อมูลให้ถูกต้อง",
    min: "ใส่ข้อมูลให้ถูกต้อง"
});

$( document ).ready(function() {
	$('#estimate_time').validate({
		rules:{
			time_hr: {
				required: true,
				number: true,
				min:0
			},
			time_min: {
				required: true,
				number: true,
				min: 0,
				max: 59
			},
			delete_size: {
				required: true,
				number: true,
				min: 0
			},
			add_size: {
				required: true,
				number: true,
				min: 0
			},
			mod_size: {
				required: true,
				number: true,
				min: 0
			},
			reuse_size: {
				required: true,
				number: true,
				min: 0
			}
		}
	});	

	$('#estimate_time').submit(function(){
			if($('#hour').val() == 0 && $('#minute').val() == 0){  
				$.jGrowl("กรุณาประมาณการเวลา", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
				return false;
			}
		});

});

</script>

<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4">
			<div class="da-panel-widget ppm_shadow">
			<h1 class="ppms_h1">การประมาณการเวลา</h1>
				<?php 
				$attributes = array('class' => 'da-form','id' => 'estimate_time');
				echo form_open("OPPMS/estimate/InsertEstimate/".$id_program."/".$id_pspt,$attributes); ?>
				<div class="da-panel-content" >
					<fieldset class="da-form-inline">
						<legend>เวลา</legend>
							<div class="da-form-row">
								<label><span style="float:right;">ชั่วโมง</span></label>
								<div class="da-form-col-2-8">
									<input type="number" name="time_hr" id="hour"   value="0"></input>
								</div>
								<label><span style="float:right;">นาที</span></label>
								<div class="da-form-col-2-8">
									<input type="number" name="time_min" id="minute"  value="0"></input>
								</div>
					</fieldset>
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
					

					<h1 class="ppms_h1">Parts</h1>			
					<fieldset class="da-form-inline">
						<legend>Part Addition</legend>
						<div class="da-panel-content" >
							<div class="da-form-row" style="border-bottom:solid 0px;">
								<input type="button" class="da-button blue" id="add_addition" value="เพิ่ม " >
							</div>
							<div class="da-form-row" style="padding-top: 0px;" id="local_addition">
								<div class="row_part_0">
									<div class="da-form-col-2-8">
										<label> ชื่อ (Name) </label>
										<input type="text" name="name_est_add[]" >
									</div>
									<div class="da-form-col-1-8">
										<label> ภาษา (Language) </label>
										<select class="part_lang" name="lang_est_add[]" onchange="CalSizePart(0)">
											<?php  foreach($pg_language as $row){ ?>
											<option value="<?php echo $row->lang_id; ?>"><?php echo $row->lang_name; ?></option>
											<?php } ?>
											<select>
												</div>                                          
											<div class="da-form-col-1-8">
												<label> ประเภท (Type) </label>
												<select class="part_type" name="type_est_add[]" onchange="CalSizePart(0)">
													<?php  foreach($name_type as $row){ ?>
													<option value="<?php echo $row->ptt_id; ?>"><?php echo $row->ptt_name; ?></option>
													<?php } ?>
													<select>
														</div>                                          
													<div class="da-form-col-1-8">                   
														<label> จำนวน (Item) </label>                 
														<input class="part_item" type="text" name="item_est_add[]" value="0" onchange="CalSizePart(0)" >
													</div>                                          
													<div class="da-form-col-1-8">                   
														<label style="width:200px;"> น้ำหนักขนาด (Rel.Size) </label>         
														<select class="part_rel" name="rel_est_add[]" onchange="CalSizePart(0)">
															<?php  foreach($rel_size as $row){ ?>
															<option value="<?php echo $row->rs_id; ?>"><?php echo $row->rs_name; ?></option>
															<?php } ?>
															<select>
																</div>                                          
															
															<div  class="da-form-col-1-8 ">                   
																<label> ขนาด (Size) </label>                 
																<input class="part_size" type="text" value="0" disabled>
																<input type='hidden' name='size_est_add[]' value='0'>
															</div>				
															<div class="da-form-col-1-8">
																<label style="padding-right:10px;"> นำกลับมาใช้ (NR)</label>
																<select name="NR_est_add[]">
																	<option value='N'>No</option>
																	<option value='Y'>Yes</option>
																	<select>
																		</div>
																	</div>
																<div class="clear"></div>				
															</div>
															</div>                   
														</fieldset>
													
													<!-- Reused Parts -->
													<fieldset class="da-form-inline">
														<legend>Part Reused</legend>		
														<div class="da-panel-content">
															<div class="da-form-row">
																<input type="button" class="da-button blue" id="add_reused" value="เพิ่ม " >
															</div>
															<div class="da-form-row" style="padding-top: 0px;" id="local_reused">
																<div id ="not_data">
																	<br><center><span>ไม่มีข้อมูล</span></center>
																</div>
																<div class="clear"></div>				
															</div>
														</div>
													</fieldset>		
					<?php 
						/*if ($id_pspt == 2){
							echo $v_size;
						}
						if ($id_pspt == 3){
							echo $v_size;
							echo $v_part;
						}*/
					?>
							<button type="submit" class="da-button blue large">ยืนยัน</button>
						</div>
				</div>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
	
</div>

<script>
	
	
var part_num = 1;
var part_reuse_num = 1;
var table_part_size = <?php echo json_encode($part_size); ?>;
console.log(table_part_size);
	$(document).ready(function(){	
		$("#add_reused").click(function(){
			$('#not_data').html("");
			if(part_reuse_num ==1){
			$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='da-form-col-1-8'><label> ชื่อ (Name) </label><input type='text' name='name_est_rs[]'></div>"
								+"<div class='da-form-col-2-8'><label style='width:230px;'> ประมาณขนาด (Estimate Size) </label><input type='text' name='size_est_rs[]' value='0'></div><br><br><img src='<?php echo base_url();?>images/icons/color/cross.png' onclick='DeletePartReuse("+part_reuse_num+")' /><br></div>");
			}else{
				$("#local_reused").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='da-form-col-1-8'><input type='text' name='name_est_rs[]'></div>"
									+"<div class='da-form-col-2-8'><input type='text' name='size_est_rs[]' value='0'></div><img src='<?php echo base_url();?>images/icons/color/cross.png' onclick='DeletePartReuse("+part_reuse_num+")' /><br></div>");
			}				
				
				part_reuse_num++;
			
		});
		$("#add_addition").click(function(){
			$("#local_addition").append("<div class='row_part_"+part_num+"'><br><div class='da-form-col-2-8'><input  type='text' name='name_est_add[]'></div>"
								+"<div class='da-form-col-1-8'><select class='part_lang' name='lang_est_add[]' onchange='CalSizePart("+part_num+")' >"
								<?php  foreach($pg_language as $row){ ?>
								+"<option value='<?php echo $row->lang_id; ?>'><?php echo $row->lang_name; ?></option>"
								<?php } ?>
								+"<select></div>"
								+"<div class='da-form-col-1-8'><select class='part_type' name='type_est_add[]' onchange='CalSizePart("+part_num+")'>"
								<?php  foreach($name_type as $row){ ?>
								+"<option value='<?php echo $row->ptt_id; ?>'><?php echo $row->ptt_name; ?></option>"
								<?php } ?>
								+"<select></div>"
								+"<div class='da-form-col-1-8'><input class='part_item' type='text' name='item_est_add[]' value='0' onchange='CalSizePart("+part_num+")' ></div>"
								+"<div class='da-form-col-1-8'><select class='part_rel' name='rel_est_add[]' onchange='CalSizePart("+part_num+")' >"
								<?php  foreach($rel_size as $row){ ?>
								+"<option value='<?php echo $row->rs_id; ?>'><?php echo $row->rs_name; ?></option>"
								<?php } ?>
								+"</select ></div>"
								+"<div class='da-form-col-1-8'><input class='part_size' type='text' value='0' disabled>"
								+"<input  type='hidden' name='size_est_add[]' value='0'></div>"
								+"<div class='da-form-col-1-8'><select name='NR_est_add[]' style='width:70%'><option value='N'>No</option><option value='Y'>Yes</option><select>"
								+"<img src='<?php echo base_url();?>images/icons/color/cross.png' style='float: right;' onclick='DeletePart("+part_num+")' /></div><br></div>");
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
				console.log(this);
			});
	}
	function DeletePart(index){
		$(".row_part_"+index).remove();
		part_num--;
	}
	function DeletePartReuse(index){
		$(".row_part_reuse_"+index).remove();
		if($("#local_reused").children().length == 2){
			$('#not_data').html("<br><center><span>ไม่มีข้อมูล</span></center>");
		}
		part_num--;
	}
</script>