<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading">
				<h2>example_dynamic_view</h2>
				<div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body, .panel-footer"}'></div>
			</div>
			<div class="panel-body">
				<form role="form" class="form-horizontal">

					<div class="form-group">
						<label for="selector" class="col-sm-2 control-label">Dropdown Select</label>
						<div class="col-sm-8">asdasdasdasdasdasdad
						<i class="fa <?php echo $this->config->item('ams_bt_add_plus');?>"></i>
						<i class="fa fa-plus"></i>
							<select name="selector" class="form-control" onchange="onchange_trigger(this)">
								<option value="1">Lorem ipsum dolor sit amet.</option>
								<option value="2">Dolore, ab unde modi est!</option>
								<option value="3">Illum, fuga minus sit eaque.</option>
								<option value="4">Consequatur ducimus maiores voluptatum minima.</option>
							</select>
						</div>
					</div>
					<div class="form-group dynamic" id="dynamic_obj1" style="display:none;">
						<label for="selector1" class="col-sm-2 control-label">Mr.1</label>
						<div class="col-sm-8">
							<select name="selector1" id="selector1" class="form-control select_ajax">
								<option value="1">AAAAAAAAAAAA</option>
								<option value="2">BBBBBBBBBBBB</option>
								<option value="3">CCCCCCCCCCCC</option>
								<option value="4">DDDDDDDDDDDD</option>
							</select>
						</div>
					</div>
					<div class="form-group dynamic" id="dynamic_obj2" style="display:none;">
						<label for="selector2" class="col-sm-2 control-label">Mr.2</label>
						<div class="col-sm-8">
							<select name="selector2" id="selector2" class="form-control select_ajax">
								<option value="1">EEEEEEEEEEEEE</option>
								<option value="2">FFFFFFFFFFFFF</option>
								<option value="3">FFFFFFFFFFFFF</option>
								<option value="4">FFFFFFFFFFFFF</option>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label">Checkbox</label>
							<div class="col-sm-8" id="container_div">

									
							</div>
					</div>
				</form>
			</div>
			<div class="panel-footer">
				<div class="row">
					<div class="col-sm-8 col-sm-offset-2">
						<button class="btn-success btn">Submit</button>
						<button class="btn-default btn">Cancel</button>
						<button class="btn-inverse btn">Reset</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
function onchange_trigger(e){
	select_value = $(e).val();
	if(select_value==1){
		$(".dynamic").hide();
		$("#dynamic_obj1").show();
	}else if(select_value==2){
		$(".dynamic").hide();
		$("#dynamic_obj2").show();
	}
}

$(document).ready(function () {
	//jquery start here
	$("#selector1").on('change',function(){
		//jquery ajax request start here it call calback function
		$( "#container_div" ).html( "Loading ..." );
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/ams/c_base_data/ajax_data";?>", //path to controller that you want to get some data in this sample = 10.51.4.15/segroup/index.php/ams/c_base_data/ajax_data
		  method: "POST", 
		  //$(this).val = current select value
		  data: { id : $(this).val() , select_id : 1 }, //data and payload that you want to send to controller  { _name : _value, ... }
		  dataType: "html"
		});
		 
		request.done(function( msg ) { //if request success data will return from controller 
		  $( "#container_div" ).html( msg ); //use returned data to replace html code
		});
		 
		request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
		  alert( "Request failed: " + textStatus );
		});
	});

	$("#selector2").on('change',function(){
		//jquery ajax request start here it call calback function
		$( "#container_div" ).html( "Loading ..." );
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/ams/c_base_data/ajax_data2";?>", //path to controller that you want to get some data in this sample = 10.51.4.15/segroup/index.php/ams/c_base_data/ajax_data
		  method: "POST", 
		  //$(this).val = current select value
		  data: { id : $(this).val() , select_id : 2 }, //data and payload that you want to send to controller  { _name : _value, ... }
		  dataType: "html"
		});
		 
		request.done(function( msg ) { //if request success data will return from controller 
		  $( "#container_div" ).html( msg ); //use returned data to replace html code
		});
		 
		request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
		  alert( "Request failed: " + textStatus );
		});
	});
});
</script>