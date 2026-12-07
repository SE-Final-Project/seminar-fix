<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<?php
/*
* v_insert_person
* Display Modal when you select button Add List Seminar
* @input Array of controller Group
* @output Show Data form database Seminars System
* @author Pitchsirin
* @Create Date 2560-09-05
*/
 ?>

<script type="text/javascript">

$(document).ready(function() {
	var text = "";
	text += "<div class=\"panel panel-bluegray\" data-widget=\"{&quot;draggable&quot;: &quot;false&quot;}\" data-widget-static=\"\" style=\"visibility: visible; opacity: 1; display: block; transform: translateY(0px);\">";
	text += "<div class=\"panel-heading\">";
	text += "<h2>เพิ่มรายชื่อผู้สัมมนา</h2>";
	text += "</div>";
	text += "<div class=\"panel-body\">";
	text += "<div class=\"tab-content\">";
	text += "<div class=\"tab-pane active\" id=\"domwizard\">";
	text += "<form action=\"\" class=\"form-horizontal\">";
	text += "<fieldset  id=\"basicwizard-step-0\" class=\"stepy-step\" style=\"display: block;\">";
	text += "<?php
				if($rs_dt->num_rows() > 0){
					$i = 0;
					foreach($rs_dt->result() as $row){
					$i++;
			?>";
	text += "<input name=\"gp\" id=\"gp\" type=\"hidden\" value=\"<?php echo $row->gp_id;?>\">";
	text += "<div class=\"form-group\">";
	text += "<label class=\"col-sm-4 control-label\">อาจารย์/ผู้ดูแลหัวข้อสัมมนา</label>";
	text += "<div class=\"col-md-6\">";
	text += "<label name=\"master\" id=\"master\" value=\"\"> <?php echo $row->gp_master_name;?> </label>";
	text += "<input name=\"mt\" id=\"mt\" type=\"hidden\" value=\"<?php echo $row->gp_master;?>\">";
	text += "</div>";
	text += "</div>";
	text += "<?php
					}//foreach
				}//if
			?>";
	text += "<div class=\"row\">";
	text += "<label class=\"col-sm-4 control-label\">ผู้สัมมนา </label>";
	text += "<div class=\"col-md-6\">";
	text += "<a data-toggle=\"modal\" href=\"#update\" id=\"Modal_1\">";
	text += "<button class=\"btn btn-block btn-default btn-lg\" >+ เพิ่มรายชื่อผู้สัมมนา</button>";
	text += "</a>";
	text += "</div>";
	text += "</div>";
	text += "<br>";
	text += "<div class=\"row\">";
	text += "<div class=\"col-md-1\"></div>";
	text += "<div class=\"col-md-1\"></div>";
	text += "<div class=\"col-md-1\"></div>";
	text += "</div>";
	text += "<br>";
	text += "</fieldset>";
	text += "</form>";
	text += "</div>";
	text += "<div class=\"tab-pane\" id=\"codewizard\">";
	text += "<pre class=\"prettyprint linenums\"></pre>";
	text += "</div>";
	text += "</div>";
	text += "</div>";
	text += "</div>";

	$("#show").html(text) ;
	//console.log(text);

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
});//end

/*
* get_check
* check person
* @input send_type
* @output -
* @author Pitchsirin
* @Create Date 2560-09-05
*/
/*Getting personId that checked in table.*/
/*Clicked by edit button*/
function get_check(send_type){
    var list_check = document.getElementsByName("check_ps[]");
	//console.log("HI"+list_check);
    var arr_person = [];
    var quota = $("#quota").val();
    for(var seq=0; seq < list_check.length; seq++){
        element = list_check[seq].value;
        if( list_check[seq].checked == true ){
            console.log("seq:"+seq+" , ps:"+element);
            arr_person.push(element);
        }//end loop if
    }//end loop for
    $("#ps").val(arr_person);
    $("#send_type").val(send_type);
	$("#frm_person").submit()
}//end fn get_check

/*
* reset_check
* check person
* @input send_type
* @output -
* @author Pitchsirin
* @Create Date 2560-09-05
*/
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

</script>


<!-- update info -->
<div class="col-md-12" id="show"></div>

<!-- list name -->
<div class="modal fade" id="update" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">เพิ่มรายชื่อผู้สัมมนา</h2> <!-- buutton show modal add seminar group -->
    		</div>
			<div class="modal-body " >

				<div class="alert alert-dismissable alert-danger" id="warning_danger" style="display:none;">
					<i class="ti ti-close"></i>&nbsp;<span id="txt" />
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				</div>

				<form id="frm_person"  method="post" action="<?php echo site_url()."/".$this->config->item("sms_folder");?>group/insert_later" class="form-horizontal row-border" data-parsley-validate>
					<input type="hidden" id="hiddenMasterId" name="masterId"/>
					<input type="hidden" id="hiddenMasterName" name="masterName"/>
					<input type="hidden" id="hiddenGroupId" name="groupId"/>
					<input type="hidden" name="arr_person[]" id="ps" />
					<input type="hidden" name="send_type" id="send_type" value="" />

					<div class="panel-body no-padding">
						<div data-widget-group="group1">
							<div class="row">
								<div class="col-md-12">
									<div class="panel panel-primary">
										<div class="panel-heading panel_table_iserl">
											<h2 style="height:0px;">รายชื่อผู้สัมมนา</h2>
											<div class="panel-ctrls"></div>
										</div>
										<div class="panel-body no-padding">
											<fieldset title="session" id="basicwizard-step-0" class="stepy-step" style="display: block;">
												<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
													<thead>
														<tr>
															<th style="text-align:center">
																<div class="checkbox blue icheck">
																	<label style="text-align:center">
																		<input type="checkbox" name="checkall" id="checkall" class="selector all tooltips text-center" data-trigger="hover" data-original-title="คลิกเพื่อเลือกทั้งหมด"  />
																	</label>
																</div>
															</th style="text-align:center">
															<th style="text-align:center">รหัสนิสิต</th>
															<th style="text-align:center">ชื่อ - นามสกุล</th>
														</tr>
													</thead>
													<tbody>

													<!-- loop show table data seminar -->
													<?php
														if ($rs_std->num_rows() > 0){ //loop show data and set numbering on tables
															$i = 0;
															foreach ($rs_std->result() as $roww){
																$i++;
																if($roww->ps_gp_id == 0){
													?>
														<tr>
															<td style="text-align:center">
																<div class="checkbox blue icheck">
																	<label style="text-align:center">
																		<input type="checkbox" name="check_ps[]" id="check" class="selector my-check" value="<?php echo $roww->ps_id;?>" /> <!-- checkbox -->
																	</label>
																</div>
															</td>
															<td><?php echo $roww->ps_code;?></td>
															<td><?php echo $roww->ps_name;?></td>
														</tr>
													<?php
																}else{
													?>
														<tr>
															<td style="text-align:center">
																<div class="checkbox blue icheck">
																	<label style="text-align:center">
																		<input name="check_id" id="check_id" type="checkbox" checked disabled value="<?php echo $roww->ps_id;?>" />
																	</label>
																</div>
															</td>
															<td><?php echo $roww->ps_code;?></td>
															<td><?php echo $roww->ps_name;?></td>
														</tr>
													<?php
																}
															}//foreach std
														}//if num_rows
													?>
													</tbody>
												</table>
											</fieldset>
										</div>
										<div class="panel-footer"></div>
									</div>
								</div>
							</div>
						</div>
    				</div>

				</form>
				<div class="form-group">
					<div class="col-xs-12">
						<button class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" type="reset" style="margin:5px" onclick="reset_check()"><span>เคลียร์</span></button> <!-- button clear data on checkbox OR textbox -->
						<button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" type="button" style="margin:5px" onclick="get_check('save')"> <span>บันทึก</span> </button> <!-- button save data on seminar group -->
					</div>
				</div>

			</div>

    	</div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
	$('#update').on('show.bs.modal',function(){
		var gp = $('#gp').val();
		var masterId = $('#mt').val();
		var masterName = $('#master').text();
		console.log(gp+"-"+masterId+"-"+masterName);
		$('#hiddenMasterId').attr('value',masterId);
		$('#hiddenGroupId').attr('value',gp);
		$('#hiddenMasterName').val(masterName);
    });
</script>
