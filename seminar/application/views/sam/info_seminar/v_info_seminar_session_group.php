<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
@auther : orathai jantop
date :  22 Nov 16
-->

<script type="text/javascript">
$(document).ready(function() {
	var clicked= 0;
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

	  $(".my-check").on("ifToggled", function (event) {
		  var chkToggle;
		  $(this).is(":checked") ? clicked++ : clicked--;
		  <?php	if($ss->num_rows() > 0){
					foreach($ss->result() as $row){?>
		  var qut = "<?php echo $row->ss_quota_seminar; ?>";
		  <?php		}//foreach
				}//if
		  ?>
		  //alert(qut);
		  if(qut < clicked){
			var my_check = $(this);
			alert("เกินจำนวนที่ระบุไว้");
			setTimeout(function() {
				$(my_check).iCheck('uncheck');
			}, 50);
		  }
		  //$("input.selector:not(.all)").iCheck(chkToggle);
	  });
});


</script>

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget-group="group1" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>ตารางผู้สัมมนา</h2>
			<div class="panel-ctrls"></div>
		</div>

		<div class="panel-body">
		<form id="frm_person"  method="post" action="<?php echo site_url()."/".$this->config->item("sms_folder");?>Seminar_session/insert_person" class="form-horizontal row-border" data-parsley-validate>
		<?php	if($ss->num_rows() > 0){
					foreach($ss->result() as $row){?>

					<input type="hidden" id="hiddenSessionId" name="sessionId" value="<?php echo $row->ss_id; ?>"/>
					<?php		}//foreach
				}//if
		  ?>
					<input type="hidden" name="arr_person[]" id="ps" />
					<input type="hidden" name="send_type" id="send_type" value="" />
			<div class="row">
				<div class="col-md-12">
				<?php
					//if(count($rs_stu)) {
					//		foreach($rs_group->result() as $key => $row_gp){
					//			foreach ($rs_thm[$row_gp->gp_thm_id]->result() as $keys=> $rows) {
					//if($rs_stu->num_rows() > 0){


							?>
								<table class="table table-striped table-bordered" cellspacing="0" width="100%">

									<thead>
										<tr>
											<th colspan="3">กลุ่ม</th>
										</tr>
									</thead>
									<tbody>
										<?php
										if ($rs_stu->num_rows() > 0){
										$i = 1;
										echo $rs_stu->num_rows();
											foreach ($rs_stu->result() as $key => $row) {

										?>
										<tr>
											<td style="text-align:center">
												<div class="checkbox blue icheck">
													<label style="text-align:center">
														<input type="checkbox" name="check_ps[]" id="check" class="selector my-check" value="<?php echo $row->ps_id;?>" />
													</label>
												</div>
											</td>
											<td style="text-align:center"><?php echo $row->ps_code; ?></td>
											<td><?php echo $row->ps_name;?></td>

										</tr>
										<?php }
										} ?>
									</tbody>

								</table>
							<?php
						//}
					//			}//foreach thm
					//		}//foreach gp
					//}//if count std
				?>
				</div>
			</div>


				<div class="form-group">
					<div class="col-xs-12">
						<button style="margin:5px" type="reset" class="btn-default btn" onclick="reset_check()">เคลียร์ข้อมูล</button>
						<button style="margin:5px" type="button"  class="btn-success btn pull-right" onclick="get_check('save')">บันทึก</button>
					</div>
				</div>
		</form>
		</div>


	</div>
</div>


<script>

function get_check(send_type){
        //$("#frm_person").submit();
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

	alert(send_type);
	console.log(send_type);
	$("#frm_person").submit();
}//end fn get_check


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
