<!--
@auther : Onpreeya Yaha,Worrapol Pragobkit
-->
<?php
	$this->load->helper("date_helper.php");
?>
<script>
$(document).ready(function() {
	//Checkbox
	$("input").iCheck({
	  checkboxClass: "icheckbox_minimal-blue"
	});

	/*check by checkall*/
	  $("input.all").on("ifToggled", function (event) {
		  var chkToggle;
		  $(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
		  $("input.selector:not(.all)").iCheck(chkToggle);
	  });

	// $(document).on('click', '.checkSt' , function() {

	// 		alert($(this).data('ps-id'))
 //    });

});//end 

function change_date(){
	var date = document.getElementById("date").value;
	console.log(date);
  $.ajax({
    type: 'POST',
    url: '<?php echo base_url();?>index.php/sam/seminar_ranking/check',
	dataType: 'json',
    data: {date : date},
    success : function(data){
      $("#group").html(data.data1);
      $("#quota").html(data.data2);
    }
  });

}

function reset_check(){
      /*check by checkall*/
      if($("#checkall").is(":checked")){
        $("#checkall").iCheck("uncheck");
      }
      var chkToggle;
      $(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
      $("input.selector:not(.all)").iCheck(chkToggle);

      $("#ps").val();
}//end fn reset_check
function call_modal(){
	var date = document.getElementById("date").value;
	console.log(date);
		//alert(date);

		$.ajax({

			type: 'POST',
			url: '<?php echo base_url() ?>index.php/sam/seminar_ranking/check_person',
			dataType: "json",
			data: {date : date},
			success : function(data){
				$("#tallModal").modal({
				  "backdrop"  : "static",
				  "keyboard"  : true,
				  "show"      : true				  // ensure the modal is shown immediately


				});


				$("#tableg").html("") ;

				$.each(data,function(){
					var cent = $("<center>");
					var td1 = $("<td>");
					var input1 = $("<input>").attr({
					 "type" : "checkbox" ,
					 "class" : "checkbox icheck checkSt" ,
					 "name" : "ps_name" ,

					 "data-ps-id" : this.ps_id,
					 "data-st-id" : this.st_id,
					 "data-ss-id" : this.ss_id



					})

					td1.append(cent).append(input1);

					var td2 = $("<td>").append(cent).text(this.ps_name);
					var td3 = $("<td>").append(cent).text(this.ps_code);
					var tr1 = $("<tr>").append(td1).append(td3).append(td2);
					$("#tableg").append(tr1) ;
					console.log(td2);
				});

			}
		});//end ajax


}//call_modal

$(document).ready(function(){
	$("#btnSave").click(function(){

		var person = new Array();
		var date = $('#date').val();
		$(".checkSt:checked").each(function(){
			//console.log($(this));
			person.push($(this).data("ps-id"));

		});
		console.log("date-> "+date);
		$.ajax({
			type: 'POST',
			url: '<?php echo base_url() ?>index.php/sam/seminar_ranking/insert_person',

			data: {'person' : person,
					'date' : date},
			success : function(result){
				//var temp = JSON.parse(result);
				/*if(temp.status){
					alert("insert Successful.");
				}else{
					alert("insert Failed.");
				}*/
				window.location.href = '<?php echo base_url() ?>index.php/sam/seminar_ranking/check_data';
			}

		});

	});


});
/*
function get_check(send_type){
		  var list_check = document.getElementsByName("check_ps[]");
		  var arr_person = [];
		  for(var seq=0; seq<list_check.length; seq++){
			element = list_check[seq].value;
			if( list_check[seq].checked == true ){
			  console.log("seq:"+seq+" , ps:"+element);
			  arr_person.push(element);
			}
		  }//end loop for
		  $("#ps").val(arr_person);
		  $("#send_type").val(send_type);
}//end fn get_check

function reset_check(){
		/*check by checkall/
		if($("#checkall").is(":checked")){
		  $("#checkall").iCheck("uncheck");
		}
		var chkToggle;
		$(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
		$("input.selector:not(.all)").iCheck(chkToggle);
}//end fn reset_check*/

</script>

<?php
	$row = (isset($qu_st)) ? $qu_st->row() : null;
	$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form', 'id'=>'validate-form');
	echo form_open($this->config->item("sms_folder").'seminar_ranking/check_data', $attributes);
?>

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>จัดลำดับการสัมมนา</h2>
		</div>
		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<fieldset title="session" id="basicwizard-step-0" class="stepy-step" style="display: block;">
					<div class="row">
						<div class="col-sm-1"></div>
							<div class="form-group">
								<label for="event-name" class="col-sm-4 control-label">วันที่สัมมนา</label>
									<div class="col-md-6">
										<select id="date" name="date" class="form-control" onchange="change_date()" required>
											<option value="" disabled="" selected="">โปรดเลือกวันที่</option>
													<?php
													foreach($rs_ss->result() as $row){
														$part = explode('-',$row->ss_date);
														$date = "$part[0]-$part[1]-$part[2]";
														$Y = $part[0]+543;
														$month = $part[1];
														$D = $part[2];
														$M = convertMonthNumberToString($month);
														$dateS = "$D $M $Y";
													?>
													<option value="<?php echo $date;?>"><?php echo $dateS;?></option>

													<?php
														}
													?>
										</select>
											<?php //echo $datet; echo '<br>';
						//echo $date;
					//}
											?>
                  <!--input name="event-name" type="text" class="form-control"  placeholder="ระบุชื่อวันสัมมนา" /-->
									</div>
							</div>
						</div>

						<br>
            <div class="row">
				<div class="col-sm-1"></div>
					<div class="form-group">
						<label for="event-name" class="col-sm-4 control-label">อาจารย์ผู้ดูแลกลุ่มสัมมนา</label>
							<div class="col-md-6">
								<label id="group" name="group" class="form-control" ></label>
							</div>
					</div>
				</div>
				<br>
				<div class="row">
				<div class="col-sm-1"></div>
					<div class="form-group">
						<label for="event-name" class="col-sm-4 control-label">จำนวนผู้สัมมนา</label>
							<div class="col-md-5">
								<label id="quota" name="quota" class="form-control" ></label>
							</div>
						<label>คน</label>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-sm-1"></div>
					<div class="form-group">
								<label class="col-sm-4 control-label">ผู้สัมมนา</label>
								<div class="col-md-6">
									<a data-toggle="modal" href="#myModal" id="Modal_1">
										<button class="btn btn-block btn-default btn-lg" onclick="call_modal()">+ เพิ่มรายชื่อผู้สัมมนา</button>
									</a>
								</div>
					</div>
				</div>

				<br>
            <div class="row">
				<div class="col-md-1"></div>
					<div class="col-md-2">
							<!--<button type="reset" class="btn-inverse btn">เคลียร์ข้อมูล</button>-->
					</div>
				<div class="col-md-6"></div>
				<div class="col-md-2">
					<input type="hidden" name="" id="" value="<?php echo (isset($row->sg_id)) ? $row->sg_id : "";?>">
					<input type="submit" class="btn btn-block btn-social btn-facebook btn btn-lg pull-left" title="ต่อไป" value="ต่อไป">
				</div>
				<div class="col-md-1"></div>
				<div class="col-md-1"></div>
			</div>
            <br>
						</fieldset>
					</div>
				</div>
			</div>
		</div>
	</div>

<div class="modal fade" id="tallModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
								<h2 class="modal-title">เพิ่มรายชื่อพิธีกร</h2>
							</div>

							<div class="modal-body" id="data_list">
							<table id="hide_tb"class="table table-striped table-bordered" cellspacing="0" width="100%">
								<thead>
								<tr >
									<th style="text-align:center">เลือก</th>
									<th style="text-align:center">รหัสนิสิต</th>
									<th style="text-align:center">รายชื่อ</th>
								</tr>
								</thead>
								<tbody id="tableg">
									<div>

									</div>
								</tbody>
							</table>
							<h2 align="center" id="demo"></h2>
							</div>
							<span id="demo"></span>
							<div class="modal-footer">
								<span id="demo"></span>
								<button id="btnSave" type="submit" class="btn btn-success" >ยืนยัน</button>
							</div>
						</div><!-- /.modal-content -->

					</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
<?php
		echo form_close();
?>
