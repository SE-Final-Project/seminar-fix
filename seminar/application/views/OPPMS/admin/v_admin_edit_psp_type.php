<?php 
	/*
		Description for Controller/Model/View : View แก้ไข psp type
		Last Update By : Rakchon Noipathom
		Last Update : 19/09/2558 
	*/
?>
<style>
	#sortable { 
		list-style-type: none; 
		margin: 0; 
		padding: 0; 
		width: 60%; 
	}
	#sortable li { 
		margin: 0 5px 5px 5px; 
		padding: 5px; 
		font-size: 1.2em; 
		height: 1.5em;
		background-color: #CCFFFF;
		border-radius: 5%;
	}
 </style>
<script>
	
	$( document ).ready(function() {
		$('#edit_psp_type').validate({ 
		rules: {
			psp_edit_name: {
				required: true
			}
		}
		});
	});
	
	$("#sortable").sortable();
	function ChoosePhase(phase){
		var id = phase.value;
		var name = $('#phase_'+id).text();
		//alert(id);
		$('#sortable').append("<li id='phase_choose_"+id+"'>"+name
							  +"<input type='hidden' value='"+id+"' name='phase_choose' />"
							  +"<img id='phase_"+id+"' style='width: 7%; float: right; cursor: pointer;' src='<?php echo base_url();?>images/icons/color/delete.png' onclick='DeletePhase("+id+")' />"
							  +"</li>"
							 );
		$('#phase_'+id).remove();
	}
	
	function DeletePhase(id){
		var name = $("#phase_choose_"+id).text();
		$('#select_phase').append("<option id='phase_"+id+"' value='"+id+"'>"+name+"</option>");
		$('#phase_choose_'+id).remove();
	}
</script>

<html>
	<head>
		<meta charset="utf-8">
		<!--Stylesheet -->
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
		<!-- Chosen Plugin -->
		<script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
		<!-- Demo JavaScript Files -->
		<script type="text/javascript" src="<?php echo base_url(); ?>plugins/elastic/jquery.elastic.min.js"></script>
		<script type="text/javascript" src="<?php echo base_url(); ?>js/demo/demo.form.js"></script>
		<!-- jGrowl Plugin -->
		<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
	</head>
	<body>
		<div id="da-content-area">
			<div class="grid_4">
				<form id="edit_psp_type" class="da-form">
					<div class="da-form-row">
							<label>ชื่อ PSP:</label>
							<div class="da-form-item large">
								<input id="name_psp_type" type="text" name="psp_edit_name" placeholder="ชื่อ psp" value="<?php echo $namepsp->pspt_name;?>"/>
								<input id="id_psp_type" type="hidden" value="<?php echo $namepsp->pspt_id; ?>" />
							</div>
					</div>
					<div class="da-form-row">
						<label>เลือก Phase</label>
						<div class="da-form-item large">
							<select id="select_phase" onchange="ChoosePhase(this)">
								<option >กรุณาเลือก Phase</option>
								<?php
									$check = 0;
									foreach($phase as $ppm_phase){ 
										foreach($dataphase as $phs_phase){ 
											if($ppm_phase["phs_id"] == $phs_phase->pphs_phs_id){
												$check = 1;
											} 
										}
										if($check == 0){ // dont' echo 
								?>
										<option id="phase_<?php echo $ppm_phase["phs_id"];?>" value="<?php echo $ppm_phase["phs_id"];?>"><?php echo $ppm_phase["phs_name"];?></option>
								<?php 
										}
										$check = 0;
									}
								?>
							</select>
						</div>
					</div>
					<div class="da-form-row">
						<ul id="sortable">
							<?php 
								if(isset($dataphase)){
									foreach($dataphase as $dataphase){
							?>
								<li id="phase_choose_<?php echo $dataphase->pphs_phs_id; ?>" ><?php echo $dataphase->phs_name; ?>
								<input type="hidden" value="<?php echo $dataphase->pphs_phs_id; ?>" name="phase_choose" />
								<img id="phase_<?php echo $dataphase->pphs_phs_id; ?>" style="width: 7%; float: right; cursor: pointer;"
									src="<?php echo base_url();?>images/icons/color/delete.png" onclick="DeletePhase(<?php echo $dataphase->pphs_phs_id;?>)" />
								</li>
							<?php 
									}
								}
							?>
						</ul>
					</div>
				</form>
			</div>
		</div>
	</body>
</html>