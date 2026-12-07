<?php 
	/*
		Description for View :
		Last Update By : Krittachai Seedaeng
		Last Update : 06/11/2558 
	*/
?>

<script>
	function total_cal(){
		var base;
		var sum;
		base = 200;
		base = sum;
		
		document.getElementById("total_size").innerHTML = sum;
	}
</script>

			<h1 class="ppms_h1">การประมาณขนาดของโปรแกรม</h1>
				
					<fieldset class="da-form-inline">
					<legend>Base</legend>
						<div class="da-form-row">
							<label><span style="float:right;">จำนวนบรรทัด</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="base_size" value="200" disabled></input>
							</div>
						</div>
					</fieldset>
					<fieldset class="da-form-inline">
					<legend>Add</legend>
						<div class="da-form-row">
							<label><span style="float:right;">จำนวนบรรทัด</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="add_size" value="0" onkeyup="total_cal()"></input>
							</div>
						</div>
					</fieldset>
					<fieldset class="da-form-inline">
					<legend>Modify</legend>
						<div class="da-form-row">
							<label><span style="float:right;">จำนวนบรรทัด</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="mod_size" value="0" onkeyup="total_cal()"></input>
							</div>
						</div>
					</fieldset>
					<fieldset class="da-form-inline">
					<legend>Total Size</legend>
						<div class="da-form-row">
							<label><span style="float:right;">จำนวนบรรทัด</span></label>
							<div class="da-form-col-2-8">
								<input type="text" id="total_size" value="" disabled></input>
							</div>
						</div>
					</fieldset>