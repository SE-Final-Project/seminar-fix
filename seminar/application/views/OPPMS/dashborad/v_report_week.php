<div id="da-content-area">
	<div class="grid_2_center">
		<div class="da-panel">  
			<div class="da-panel-header">
				<span class="da-panel-title">
					<img src="images/icons/black/16/pencil.png" alt="">
					เลือกกลุ่มงาน
				</span>
				
			</div>
			<div class="da-panel-content">
				<form class="da-form">
					<div class="da-form-inline">
						<div class="da-form-row">
							<label>ชนิดของ PSP</label>
							<div class="da-form-item large">
								<select name = "opt_pspt" id="opt_pspt">
									<option value = "0" >--เลือก PSP--</option>
										<?php foreach($opt_pspt as $row_pspt){?>
											<option value = "<?php echo $row_pspt->pspt_id;?>" ><?php echo $row_pspt->pspt_name;?></option>
										<?php } ?>
								</select>
							</div>
						</div>
					</div>
					<div class="da-form-inline">
						<div class="da-form-row">
							<label>กลุ่มงาน</label>
							<div class="da-form-item large">
								<select name = "opt_hw" id="opt_hw">
									<option value = "0" >--เลือกการกลุ่มงาน--</option>
										<?php foreach($hw as $row_hw){?>
											<option value = "<?php echo $row_hw->grp_id;?>" ><?php echo $row_hw->grp_name;?></option>
										<?php } ?>
								</select>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	
	<div id='showCrs'></div>
</div> 
<script>
$(document).ready(function(){
	$( "#opt_hw" ).change(function() {	
		search_grp_report();
	});
});
	
	function search_grp_report(){
		var grp_id = $('#opt_hw').val();
		var opt_pspt = $('#opt_pspt').val();
		var url = "<?php echo base_url();?>" + "index.php/OPPMS/dashborad/rp_show_week";//input controller
		$.post(url, { grp_id:grp_id,opt_pspt:opt_pspt }, function( data,status,xhr ) {
			// datajson = JSON.parse(data);
			//console.log(data);
			$('#showCrs').html(data);
			
		});
	}
</script>