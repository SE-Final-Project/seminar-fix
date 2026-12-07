<?php
/*
* v_insert_group
* Display Modal when you select button Add List Seminar
* @input Array of controller Group
* @output Show Data form database Seminars System
* @author Pitchsirin
* @Create Date 2560-09-05
*/
?>

<!-- include swal -->
<?PHP
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- end include -->

<style type="text/css">
	/*tab underline on seminar group*/
	li.active {
		text-decoration: underline;
		background: #D0E7F7;
	}
</style>


<script type="text/javascript">

	//button checkbox or uncheck in table ADD seminar group
	$(document).ready(function() {
		$('#master').select2();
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

	/*Getting personId that checked in table.*/
	/*Clicked by edit button*/
	function get_check(send_type){
		var list_check = document.getElementsByName("check_ps[]");
		//console.log("HI"+list_check);
		var arr_person = [];
		var check_input = 0;
   		// var quota = document.getElementById('hiddenQuotaNum').value;
   		for(var seq=0; seq < list_check.length; seq++){
   			element = list_check[seq].value;
   			if( list_check[seq].checked == true ){
   				check_input = 1;
   				console.log("seq:"+seq+" , ps:"+element);
   				arr_person.push(element);
   			}
    	}//end loop for
    	$("#ps").val(arr_person);
    	$("#send_type").val(send_type);
    	var arr_person = document.getElementsByName("arr_person[]");
    	console.log(arr_person.length );

    	//alert(check_input);

    	//Swall save
    	if( check_input == 1 ){
    		swal({
    			title: "บันทึกสำเร็จ !",
    			text: "บันทึกข้อมูลกลุ่มสัมมนาเรียบร้อย",
    			type: "success",
    			showCancelButton: false,
    			confirmButtonText: 'ตกลง',
    			closeOnConfirm: false,
    			closeOnCancel: false
    		},function(isConfirm) {
    			$("#frm_person").submit();
    		});
    	}
    	else{ //save fail
    		swal({
    			title: "บันทึกไม่สำเร็จ !",
    			text: "กรุณากรอกข้อมูลกลุ่มสัมมนาเรียบร้อย",
    			type: "error",});
    		return;
    	}
	  }//end fn get_check

	//button reset checkbox or uncheck in table ADD seminar group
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

  	// check validation
  	function chk_validation() {
  		var chk_valid = 0;
  		if($('#frm_person').val() == '') {
  			$("#frm_person").addClass("has-error");
  			chk_valid++;
  		}
  		if($('#pp_ss_id_change').val() == '0') {
  			$("#pp_ss_id_change").addClass("has-error");
  			chk_valid++;
  		}
  		if(chk_valid == 0) {
  			return true;
  		}else{
  			return false;
  		}
		}// END chk_validation
		$('#frm_person').on('keyup', function(){
			$("#frm_person").removeClass("has-error");
		});
		$('#pp_ss_id_change').on('change', function(){
			$("#pp_ss_id_change").removeClass("has-error");
		});

	  //button SWAL delete seminar group
	  function delete_user(g_id,p_id) {
	  	swal({
	  		title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
	  		text: "คุณต้องการลบข้อมูลกลุ่มสัมมนาใช่หรือไม่ !",
	  		type: "error",
	  		showCancelButton: true,
	  		confirmButtonColor: '#DD6B55',
	  		confirmButtonText: 'ตกลง',
	  		cancelButtonText: "ยกเลิก",
	  		closeOnConfirm: false,
	  		closeOnCancel: false
	  	},
	  	function(isConfirm) {
	  		if (isConfirm) {
	  			swal({
	  				title: 'ลบข้อมูลสำเร็จ!',
	  				text: 'ลบข้อมูลกลุ่มสัมมนาเรียบร้อย',
	  				type: 'success'
	  			}, function() {
                    	// alert (delete_btn.href);
                    	window.location = "<?php echo site_url()?>"+"/sam/group/delete_person/"+p_id+"/"+g_id;
                    });

	  		} else {
	  			swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
	  		}
	  	});
	  }
        /*
		function delete_user(g_id,p_id)
		{

			swal({
				  title: "คุณต้องการลบข้อมูลใช่หรือไม่ ?",
				  text: "หากลบแล้วจะไม่สามารถกู้คืนข้อมูลได้อีก !",
				  type: "warning",
				  showCancelButton: true,
				  confirmButtonClass: "btn-danger",
				  confirmButtonText: "ยืนยัน",
				  cancelButtonText: "ยกเลิก",
				  closeOnConfirm: false
				},

				function(){
				  window.location = "https://10.51.4.17/TSP58/se/index.php/sam/group/delete_ps/"+p_id+"/"+g_id;
				});
			}*/

		</script> <!-- END Scrip -->


		<style>
			.modal-xl {
				width: 85%;
			}
		</style>
		<!-- input info -->
		<div class="col-md-12">
			<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
				<div class="panel-heading panel_table_iserl"> <!-- Heading 1 on page seminar group -->
					<h2>จัดกลุ่มสัมมนา</h2>
					<!--  ปุ่มเปิด/ปิด panel -->
					<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
					data-actions-container=""
					data-action-collapse='{"target": ".panel-body"}'>
				</div>
				<!-- -->
			</div>
			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<form action="" class="form-horizontal">
							<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block; position: sticky;">
								<div class="form-group">
									<label class="col-sm-4 control-label">อาจารย์/ผู้ดูแลหัวข้อสัมมนา</label>
									<div class="col-md-6">
										<select name="master" id="master" style="width:80%">
											<?php
											foreach($rs_master->result() as  $row){
												?>
												<option value="<?php echo $row->gp_master ?>" ><?php echo $row->gp_master_name?> </option>
												<?php
											}//foreach
											?>
										</select>
									</div>
								</div>
								<div class="row">
									<label class="col-sm-4 control-label">ผู้สัมมนา</label>
									<div class="col-md-6">
										<a data-toggle="modal" href="#myModal" id="Modal_1">
											<button class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="คลิกปุ่มเพื่อเพิ่มข้อมูล">เพิ่มรายชื่อผู้สัมมนา</button>
										</a>
									</div>
								</div>

								<br>

								<div class="row">
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
								</div>

								<br>

							</fieldset>
						</form>
					</div>
					<div class="tab-pane" id="codewizard">
						<pre class="prettyprint linenums"></pre>
					</div>
				</div>
			</div>
		</div> <!-- end heading 1 -->
	</div>

	<br>

	<!--Info group -->
	<div class="col-md-12">
		<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="panel-heading panel_table_iserl">
				<h2>ข้อมูลกลุ่มสัมมนา</h2>  <!-- start heading2 detail seminar -->
			</div>

			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<?php
					if(count($rs_student)) { //
						?>
						<div class="tab-container tab-left tab-default">
							<ul class="nav nav-tabs">
								<?php
								foreach ($rs_group->result() as $key => $value) { //output table rs_group show on seminar group
									?>
									<li class="<?php echo ($key==0)?'active':'';?>"><a href="#item<?php echo $key;?>" style="background-color: white; color: black;"  data-toggle="tab"><?php echo $value->gp_master_name;?></a></li>
									<?php
								} //end check gp num
								?>
							</ul>
							<!--<?php // echo site_url()."/".$this->config->item('sms_folder')."group/delete_ps/";?>-->
							<div class="tab-content">
								<?php
								foreach($rs_group->result() as $key => $row_gp){
									?>
									<script type="text/javascript">
              	//function AUTO Datatable
              	$(document).ready(function() {
              		var DataTable<?php echo $key; ?> = $("#DataTable<?php echo $key; ?>").DataTable({
              			"language": {
              				"lengthMenu": "_MENU_",
              				"zeroRecords": "<center>ไม่พบรายการ<center>",
              				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
              				"infoEmpty": "ไม่พบรายการ",
              				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
              				"paginate": {
              					"next": "ถัดไป",
              					"previous": "ย้อนกลับ"
              				},
              				"searchPlaceholder": "Search..."
              			},
              			"createdRow": function (row, data, index) {
              				$.each(row,function(index) {
              					$(row).addClass('tr_table');
              				});
              			}
              		});
              	});
              </script>
              <div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="item<?php echo $key;?>">
              	<div class="panel panel-primary">
              		<div class="panel-heading panel_table_iserl" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
              			<h2>รายชื่อผู้สัมมนา</h2>
              			<div class="panel-ctrls"></div> <!-- heading2.1 name seminar -->
              		</div>
              		<div class="panel-body">
              			<table id="DataTable<?php echo $key; ?>" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%">
              				<thead>
              					<tr class="info">
              						<th style="text-align:center">ลำดับ</th>
              						<th style="text-align:center">รหัสนิสิต</th>
              						<th style="text-align:center">ชื่อ - นามสกุล</th>
              						<th style="text-align:center">ดำเนินการ</th>
              					</tr>
              				</thead>
              				<tbody>
              					<?php $i = 1;
              					foreach ($rs_student[$row_gp->gp_master]->result() as $keys=> $row_std) {
              						?>
              						<tr>
              							<td style="text-align:center"> <?php echo $i++;?> </td>
              							<td style="text-align:center"> <?php echo $row_std->ps_code;?> </td>
              							<td> <?php echo $row_std->ps_name;?> </td>
              							<td style="text-align:center">
              								<?php
              								if($row_std->ps_seq == 0 && $row_std->ps_gp_id != 0){ ?>
              									<button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" onclick="delete_user(<?php echo $row_std->gp_id;?>,<?php echo $row_std->ps_id;?>);"></button>
              								<?php } else { ?>
              									<button class="btn btn-danger disabled btn_check_iserl ti ti-close" ></button>
              								<?php }//if else ?>
              							</td>
              						</tr>
              						<?php
              					}
              					?>
              				</tbody>
              			</table>
              		</div>
              	</div>
              </div>
              <?php
							}//foreach gp
							?>
						</div>
					</div>
					<?php
					}//if count std
					?>
				</div>
			</div>
		</div>
	</div>
</div>

<!--modal student list-->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog ">
		<div class="panel panel-default">
			<div class="panel-heading panel_modal_iserl">
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" 
				data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				<h2 class="modal-title">เพิ่มรายชื่อผู้สัมมนา</h2>
			</div>
			<div class="modal-body " >
				<div class="alert alert-dismissable alert-danger" id="warning_danger" style="display:none;">
					<i class="ti ti-close"></i>&nbsp;<span id="txt" />
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				</div>

				<form id="frm_person"  method="post" action="<?php echo site_url()."/".$this->config->item("sms_folder");?>group/insert_info" class="form-horizontal row-border" data-parsley-validate>

					<input type="hidden" id="hiddenMasterId" name="masterId"/>
					<input type="hidden" id="hiddenMasterName" name="masterName"/>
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
												<script type="text/javascript">
													$(document).ready(function() {
														var add_seminar_list_table = $("#add_seminar_list_table").DataTable({
															"language": {
																"lengthMenu": "_MENU_",
																"zeroRecords": "<center>ไม่พบรายการ<center>",
																"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
																"infoEmpty": "ไม่พบรายการ",
																"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
																"paginate": {
																	"next": "ถัดไป",
																	"previous": "ย้อนกลับ"
																},
																"searchPlaceholder": "Search..."
															},
															"createdRow": function (row, data, index) {
																$.each(row,function(index) {
																	$(row).addClass('tr_table');
																});
															}
														});
													});
												</script>

												<div class="panel-body">
													<table id="add_seminar_list_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
														<thead>
															<tr class="info">
																<th style="text-align:center">
																	<div class="checkbox blue icheck">
																		<label style="text-align:center">
																			<input  type="checkbox" name="checkall" id="checkall" class="selector all tooltips text-center" data-trigger="hover" data-original-title="คลิกเพื่อเลือกทั้งหมด "  />
																		</label>
																	</div>
																</th style="text-align:center">
																<th style="text-align:center">รหัสนิสิต</th>
																<th style="text-align:center">ชื่อ - นามสกุล</th>
															</tr>
														</thead>
														<tbody>
															<?php
															if ($rs_stu->num_rows() > 0){
																$i = 0;
																foreach ($rs_stu->result() as $roww){
																	$i++;
																	?>
																	<tr>
																		<td style="text-align:center">
																			<div class="checkbox blue icheck">
																				<label style="text-align:center">
																					<input type="checkbox" name="check_ps[]" id="check" class="selector my-check" value="<?php echo $roww->ps_id;?>" />
																				</label>
																			</div>
																		</td>
																		<td style="text-align:center"><?php echo $roww->ps_code;?></td>
																		<td><?php echo $roww->ps_name;?></td>
																	</tr>
																	<?php
															}//foreach std
														}//if num_rows
														?>
													</tbody>
												</table>
											</div>

										</fieldset>
									</div>
									<!-- <div class="panel-footer"></div> -->
								</div>
							</div>
						</div>
					</div>
				</div>

			</form>
			<div class="form-group">
				<div class="col-xs-12">
					<button  class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" type="reset" style="margin:5px" onclick="reset_check()"> <span>เคลียร์</span> </button>
					<button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" style="margin:5px" type="button" onclick="get_check('save')"> <span>บันทึก</span> </button>
				</div>
			</div>
		</div>
	</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<script>

	$(function() {
		$('.table').dataTable();
		$('.dataTables_filter').find('label>input').attr('placeholder','Search...');
	});
	$('#myModal').on('show.bs.modal',function(){
		var masterId = $('#master').find(':selected').val();
		var masterName = $('#master').find(':selected').text();
		$('#hiddenMasterId').attr('value',masterId);
		$('#hiddenMasterName').val(masterName);
	});

	$(document).ready(function() {
		$('.dataTable').each(function(index, el) {
			$('.dataTables_filter input').eq(index).attr('placeholder','Search...');
			$('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
			$('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
			$('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		});
	});
</script>
