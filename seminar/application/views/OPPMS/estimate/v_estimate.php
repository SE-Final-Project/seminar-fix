<title>Estimate</title>
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/css/OPPMS_CSS/OPPMs_style_temp.css"/>
<script> 
$( document ).ready(function() {
	
	$('#minute').keyup(function(){
		if($('#minute').val() >= 59){
			$('#minute').val(59);
		}
		if($('#minute').val()<= 0){
			$('#minute').val(0);
		}
	});
	$('#hour').keyup(function(){
		if($('#hour').val()<= 0){
			$('#hour').val(0);
		}
	});
	/* $('#estimate_time').validate({
		rules:{

			'item_est_add[]':{
				required: true,
				number: true,
				min:0,
				digits: true
			},
			'size_est_rs[]': {
				required: true,
				number: true,
				min:0,
				digits: true
			},
			time_hr: {
				required: true,
				number: true,
				min:0,
				digits: true
			},
			time_min: {
				required: true,
				number: true,
				min: 0,
				max: 59,
				digits: true
			},
			delete_size: {
				required: true,
				number: true,
				min: 0,
				digits: true
			},
			add_size: {
				required: true,
				number: true,
				min: 0,
				digits: true
			},
			mod_size: {
				required: true,
				number: true,
				min: 0,
				digits: true
			},
			reuse_size: {
				required: true,
				number: true,
				min: 0,
				digits: true
			}
		}
	}); */
	$("#submit0").click(function(){
		if(parseInt($('#hour').val())==0 && parseInt($('#minute').val()) == 0){
				notics_error();
		}else{
			 $("#submit00").click();
		}
	});
	$("#submit1").click(function(){
		if(parseInt($('#hour').val())==0 && parseInt($('#minute').val()) == 0){
				notics_error();
		}else{
			 $("#submit11").click();
		}
	});
	$("#submit2").click(function(){
		if(parseInt($('#hour').val())==0 && parseInt($('#minute').val()) == 0){
				notics_error();
		}else{
			 $("#submit22").click();
		}
	});
	
});
function notics_error(){
new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลผิดพลาด',
		type: 'error',
		icon: 'ti ti-close',
		styling: 'fontawesome'
	});
}
</script>
<script>
	$(document).ready(function(){
				$('#submit00').hide();
				$('#submit11').hide();
				$('#submit22').hide();
				$("#head-0").show();
				$("#head-1").hide();
				$("#head-2").hide();
				$("#hide_button_2").hide();
				$("#hide_button_3").hide();
				
			$("#next1").click(function(){
			$("#step-0").removeClass("stepy-active");
			$("#step-1").addClass("stepy-active");
				$("#head-1").show();
				$("#head-0").hide();
				$("#head-2").hide();
				$("#hide_button_1").hide();
				$("#hide_button_2").show();
				$("#hide_button_3").hide();
			});
			
			$("#next2").click(function(){
			$("#step-1").removeClass("stepy-active");
			$("#step-2").addClass("stepy-active");
				$("#head-2").show();
				$("#head-1").hide();
				$("#head-0").hide();
				$("#hide_button_1").hide();
				$("#hide_button_2").hide();
				$("#hide_button_3").show();
			});
			
			$("#back1").click(function(){
			$("#step-1").removeClass("stepy-active");
			$("#step-0").addClass("stepy-active");
				$("#head-0").show();
				$("#head-1").hide();
				$("#head-2").hide();
				$("#hide_button_1").show();
				$("#hide_button_2").hide();
				$("#hide_button_3").hide();
			});
			
			$("#back2").click(function(){
			$("#step-2").removeClass("stepy-active");
			$("#step-1").addClass("stepy-active");
				$("#head-1").show();
				$("#head-0").hide();
				$("#head-2").hide();
				$("#hide_button_1").hide();
				$("#hide_button_2").show();
				$("#hide_button_3").hide();
			});
		});
</script>
<div id="da-content-area">
	<div class="grid_4_center">
	<div class="panel panel-blue" data-widget='{"draggable": "false"}'>
		<div class="panel-heading"><b>การประมาณการ</b></div>
		<div class="panel-body" style="display: block;">
			<div class="tab-pane active" id="domwizard">
			<form class="da-form" id="estimate_time" method="post" action="<?php echo site_url();?>/OPPMS/estimate/InsertEstimate/<?php echo $id_program."/".$id_pspt;?>">
			
				
				<ul id="header" class="stepy-header">
					<li id="step-0" class="stepy-active" style="cursor: default;">
						<div>Step 1</div><span>การประมาณการเวลา</span>
					</li>
					
					<?php
						if ($id_pspt == 2){?>
						<li id="step-1" style="cursor: default;">
							<div>Step 2</div><span>การประมาณขนาดของโปรแกรม</span>
						</li>
						<?php } 
						if ($id_pspt >= 3){?>
						<li id="step-1" style="cursor: default;">
							<div>Step 2</div><span>การประมาณขนาดของโปรแกรม</span>
						</li>
						<li id="step-2" style="cursor: default;">
							<div>Step 3</div><span>การประมาณ Parts</span>
						</li>
						<?php } ?>
				</ul>
					<fieldset title="Step 1" id="head-0">
						<legend>การประมาณการเวลา</legend>
						<div class="col-md-8">
								<div class="col-md-12">
									<div class="form-group col-md-6">
										<label>ชั่วโมง</label>
										<input type="number" name="time_hr" id="hour"  min="0" value="0" class="form-control"></input>
									</div>
									<div class="form-group col-md-6">
										<label>นาที</label>
										<input type="number" name="time_min" id="minute"  min="0" max="59" value="0" class="form-control"></input>
									</div>
								</div>
						</div>
					</fieldset>
					
					<?php
						if ($id_pspt == 1){?>
						<div class="stepy-navigator panel-footer">
							<div class="pull-right">
								<button type="button" class="btn-success btn pull-right" id="submit0"  >บันทึก</button>
								<button type="submit" class="btn-success btn pull-left" id="submit00"  >บันทึก</button>
							</div>
						</div>
						<?php
						}
						if ($id_pspt == 2){?>
						<div id="hide_button_1" class="stepy-navigator panel-footer">
							<div class="pull-right">
								<a id="next1" class="btn btn-primary">ถัดไป <i class="fa fa-angle-right"></i></a>
							</div>
						</div>
						<fieldset title="Step 2" id="head-1">
						<?php
							echo $v_size;
						?>
						</fieldset>
						<div id="hide_button_2" class="stepy-navigator panel-footer">
							<div class="pull-right">
								<a id="back1" class="btn btn-default"><i class="fa fa-angle-left"></i> ย้อนกลับ</a>
								<button id="submit1" type="button" class="btn-success btn pull-right">บันทึก</button>
								<button type="submit" class="btn-success btn pull-left" id="submit11"  >บันทึก</button>
							</div>
						</div>
						<?php
						}
						if ($id_pspt >= 3){?>
						<div id="hide_button_1" class="stepy-navigator panel-footer">
							<div class="pull-right">
								<a id="next1" class="btn btn-primary">ถัดไป <i class="fa fa-angle-right"></i></a>
							</div>
						</div>
						<fieldset title="Step 2" id="head-1">
						<?php
							echo $v_size;
						?>
						</fieldset>
						<div id="hide_button_2" class="stepy-navigator panel-footer">
							<div class="pull-right">
								<a id="back1" class="btn btn-default"><i class="fa fa-angle-left"></i> ย้อนกลับ</a>
								<a id="next2" class="btn btn-primary">ถัดไป <i class="fa fa-angle-right"></i></a>
							</div>
						</div>
						<fieldset title="Step 3" id="head-2">
						<?php
							echo $v_part;
						?>
						</fieldset>
						<div id="hide_button_3" class="stepy-navigator panel-footer">
							<div class="pull-right">
								<a id="back2" class="btn btn-default"><i class="fa fa-angle-left"></i> ย้อนกลับ</a>
								<button type="button" class="btn-success btn pull-right" id="submit2" >บันทึก</button>
								<button type="submit" class="btn-success btn pull-left" id="submit22"  >บันทึก</button>
							</div>
						</div>
						<?php
						}
					?>
					</form>
			</div>
		</div>
	</div>
	</div>
</div>