<?PHP
/*
* v_approve_base_professor
* Display from detail of seminar list
* @input	Array of controller Seminar_session
* @output	Show Data form database Seminars System
* @author	Wanichaya
* @Create Date 2562-01-30
*/
?>
<!-- include swal -->
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<script>
	function confirm_return(){
		var input = '<textarea name="txtarea1" id="txtarea1" cols="50" rows="4" class="form-control" placeholder="กรุณากรอกสาเหตุ..."></textarea>';
		bootbox.confirm({
        title: "สาเหตุที่ไม่ต้องการอนุมัติ",
        message: input,
        buttons: {
            confirm: {
                label: 'ไม่อนุมัติ',
                className: '<?php echo $this->config->item('cls_confirm');?> btn'
            },
            cancel: {
                label: 'ย้อนกลับ',
                className: '<?php echo $this->config->item('cls_cancel');?> btn'
            }
        },
        callback: function (result) {

        }
    });
    $(document).ready(function(){
      $('#hr_return').select2();
    });
	}

//button edit data table seminar
//ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
$(document).ready(function(){
 	$('.return_data').on('click', function(e) {
        var return_btn = this;
        e.preventDefault();
        swal({
            title: "ต้องการย้อนกลับใช่หรือไม่ ?",
            text: "คุณต้องการย้อนกลับใช่หรือไม่ !",
            type: "info",
            showCancelButton: true,

            confirmButtonText: 'ตกลง',
            cancelButtonText: "ยกเลิก",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function(isConfirm) {
            if (isConfirm) {
            		// alert (edit_btn.href);
                    window.location = return_btn.href;

            } else {
                swal("ยกเลิกการย้อนกลับ", "คุณได้ยกเลิกการย้อนกลับเรียบร้อย", "");
            }
        });
    });
 });//END button Edit table session_seminar

//ปุ่มไม่อนุมัติ
$(document).ready(function(){
	$('#deact').on('click',function()	{
		var person = $('#person').val();
		var topic = $('#topic').val();
		var type = $('#type').val();
		var site = $('#sitedeact').val();
		swal({
				title: "ต้องการไม่อนุมัติใช่หรือไม่ ?",
				text: "คุณต้องการไม่อนุมัติบทความสัมมนาใช่หรือไม่ !",
				type: "error",
				showCancelButton: true,
				confirmButtonColor: '#e51c23',
				confirmButtonText: 'ไม่อนุมัติ',
				cancelButtonText: "ยกเลิก",
				closeOnConfirm: false,
				closeOnCancel: false
		},
		function(isConfirm) {
				if (isConfirm) {
			//alert (edit_btn.href);

			//<?php //$site = base_url()."index.php/".$this->config->item('sms_folder')."student_topic"; ?>

								window.location = site+"/"+person+"/"+topic+"/"+type+"/"+<?php echo $gp_master_id; ?>; //to do อนุมัติ

				} else {
						swal("ยกเลิกการอนุมัติ", "คุณได้ยกเลิกการอนุมัติบทความสัมมนาเรียบร้อย", "");
				}
		});
	});
});
//button edit data table seminar
//ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
$(document).ready(function(){
 	$('.sus_data').on('click', function(e) {
        var sus_btn = this;
				var person = $('#person').val();
				var topic = $('#topic').val();
				var type = $('#type').val();
				var site = $('#site').val();

        e.preventDefault();
        swal({
            title: "ต้องการอนุมัติใช่หรือไม่ ?",
            text: "คุณต้องการอนุมัติบทความสัมมนาใช่หรือไม่ !",
            type: "info",
            showCancelButton: true,
            confirmButtonColor: '#98D041',
            confirmButtonText: 'อนุมัติ',
            cancelButtonText: "ยกเลิก",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function(isConfirm) {
            if (isConfirm) {
          //alert (edit_btn.href);

					//<?php //$site = base_url()."index.php/".$this->config->item('sms_folder')."student_topic"; ?>

                    window.location = site+"/"+person+"/"+topic+"/"+type+"/"+<?php echo $gp_master_id; ?>; //to do อนุมัติ

            } else {
                swal("ยกเลิกการอนุมัติ", "คุณได้ยกเลิกการอนุมัติบทความสัมมนาเรียบร้อย", "");
            }
        });
    });
 });//END button Edit table session_seminar

//button edit data table seminar
//ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
$(document).ready(function(){
 	$('.not_app').on('click', function(e) {
        var not_btn = this;
				var textcomment;
        e.preventDefault();
        swal({
            title: "ต้องการไม่อนุมัติใช่หรือไม่ ?",
            text: "คุณต้องการไม่อนุมัติบทความสัมมนาใช่หรือไม่ !",
            type: "error",
            showCancelButton: true,
           	confirmButtonColor: '#DC0000',
            confirmButtonText: 'ไม่อนุมัติ',
            cancelButtonText: "ยกเลิก",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function(isConfirm){
            if (isConfirm) {
            		// alert (edit_btn.href);

                  window.location = not_btn.href;


            } else {
                swal("ยกเลิกการไม่อนุมัติ", "คุณได้ยกเลิกการไม่อนุมัติบทความสัมมนาเรียบร้อย", "");
            }
        });
    });
 });//END button Edit table session_seminar

</script>
<?php
$ch_journal = NULL;
$ch_proceed = NULL;
foreach($ch_pro -> result() as $key=>$pr){
	$ch_proceed = $pr -> pro_id;
}
foreach($ch_jou -> result() as $key=>$jo){
	$ch_journal = $jo -> jou_id;
}
?>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_table_iserl">
				<h2>ข้อมูลผู้ส่งหัวข้อสัมมนา </h2>
			</div>
			<div class="panel-body">
				<table class="table table-striped table-bordered table_iserl no-footer table-hover">
				<?php foreach($ps->result() as $key=>$ps_row){?>
					<thead>
						<tr>
							<td>
								<div class="col-md-12">
									<h4><b>ข้อมูลนิสิต</b></h4><br>
									<div class="from-group" align="center">
										<label class="col-sm-2 control-label" style="text-align:right">รหัสนิสิต : </label>
											<div class="col-sm-3">
											 	<input type="text" class="form-control" name="year" value="<?php echo $ps_row->ps_code;?>" disabled>
											</div>
										<label class="col-sm-2 control-label" style="text-align:right">ชื่อนิสิต : </label>
											<div class="col-sm-3">
												<input type="text" class="form-control" name="year" value="<?php echo $ps_row->ps_name;?>" disabled>
											</div>
									</div><br><br>
									<div class="from-group">
										<label class="col-sm-2 control-label" style="text-align:right">อาจารย์ที่ปรึกษา : </label>
											<div class="col-sm-3">
											 	<input type="text" class="form-control" name="year" value="<?php echo $ps_row->gp_master_name;?>" disabled>
											</div>
										<!--<label class="col-sm-2 control-label" style="text-align:right">ดาวโหลดเอกสาร : </label>
											<div class="col-sm-3">
											 	<a href = "">
													<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
												</a>
											</div>-->
									</div>
								</div>

							</td>
						</tr>
						<?php $check_ps_row = 0;
									$ps_id = 0;

									foreach ($topic_jou->result() as $key => $value) {
										if ($value->ps_id == $ps_row->ps_id) {
											$check_ps_row = 1;
											$ps_id = $value->ps_id;
										}
									}
									foreach ($topic_pro->result() as $key => $value) {
										if ($value->ps_id == $ps_row->ps_id) {
											$check_ps_row = 1;
											$ps_id = $value->ps_id;
										}
									}
									?>
						<tr><!--start topic-->
							<td>
								<div class="from-group">
									<table class="table table-striped table-bordered table_iserl no-footer table-hover">
										<h4><b>เอกสารสำหรับพิจารณาอนุมัติ</b></h4><br>
										<thead >
											<tr >
												<th style="text-align:center;width:15%"><center>ประเภท</center></th>
												<th style="text-align:center;width:70%"><center>ชื่อเรื่อง</center></th>
												<th style="text-align:center;width:15%"><center>โหลดเอกสาร</center></th>
											</tr>
										</thead>
										<tbody>
											<?php $person_id = 0;
											 			$topic_id = 0;
														$topic_type = "";
											?>
											<?php foreach ($topic_jou->result() as $key => $value) {
															if ($value->jou_active_status=='Y' && $value->ps_id == $ps_row->ps_id) {?>
																<?php $person_id = $value->ps_id;
																 			$topic_id = $value->jou_id;
																			$topic_type = "J";
																			 ?>
																<td class="col-md-2"><center>jounal</center></td>
																<td><center><?php echo htmlspecialchars($value->jou_title); ?></center></td>
																<td class="col-md-2"><center>
																	<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$value->ps_id."/".$value->jou_id."/1"; ?>">
																		<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																	</a>
																</center></td>
															<?php }#end if
														}#end foreach
														?>
											<?php foreach ($topic_pro->result() as $key => $value) {
															if ($value->pro_active_status=='Y' && $value->ps_id == $ps_row->ps_id) {?>
																<?php $person_id = $value->ps_id;
																			$topic_id = $value->pro_id;
																			$topic_type = "P";
																			 ?>
																<td class="col-md-2"><center>proceeding</center></td>
																<td><center><?php echo htmlspecialchars($value->pro_title); ?></center></td>
																<td class="col-md-2">
																	<center><a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$value->ps_id."/".$value->pro_id."/2"; ?>">
																		<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
																	</a></center>
																</td>
													<?php		}#
												}#
											  ?>
													<input type="hidden" id="person" value="<?php echo $person_id; ?>">
													<input type="hidden" id="topic" value="<?php echo $topic_id; ?>">
													<input type="hidden" id="type" value="<?php echo $topic_type;?>">
										</tbody>
									</table>
								</div>
								</tr>





							</td>
						</tr><!--end topic-->
							
						<tr>
							<td>
								<div class="col-md-12">
											<a href="" class="sus_data"><!--main-->
												<button type="button" class="btn btn-success pull-right" style="padding: 5.5px 24px" data-toggle="modal" data-target="#">อนุมัติ</button>
											</a>

											<input type="hidden" id="site" name="" value="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor/approvetopic_show"; ?>">
											<input type="hidden" id="sitedeact" name="" value="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor/deactive_show"; ?>">

											<a href="<?php echo site_url('sam/Base_professor/deactive_show/'); ?>"></a>
											 <button type="button" class="btn btn-danger " id="deact" style="padding: 5.5px 14px; margin-left: 80%;" >ไม่อนุมัติ</button>
											 <!--<button type="button" class="btn btn-danger " id="deact" style="padding: 5.5px 14px; margin-left: 80%;" data-toggle="modal" data-target="#myModal">ไม่อนุมัติ</button>-->

											<!-- <button type="button" class="btn btn-danger " style="padding: 5.5px 14px; margin-left: 80%;" data-toggle="modal" data-target="#" onclick = "confirm_return('<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$ps_row->ps_name; ?>');">ไม่อนุมัติ</button> -->
											<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor/"; ?>" class="return_data">
												<button type="button" class="btn btn-inverse pull-left" style="padding: 5.5px 14px;" data-toggle="modal" data-target="#" >ย้อนกลับ</button>
											</a>

								</div>
							</td>
						</tr>
					</thead>
				<?php } ?>
				</table>

			</div>
		</div>

		</div>
	</div>

<?php
			$check_active = 0;
			// echo $ps_id ;
			foreach ($topic_jou->result() as $key => $value) {
				if ($value->jou_active_status == 'N' && $value->ps_id == $ps_id) {
					$check_active = 1;
					// echo "j";
					// echo $check_active;
				}
			}
			foreach ($topic_pro->result() as $key => $value) {
				if ($value->pro_active_status == 'N'  && $value->ps_id == $ps_id) {
					$check_active = 1;
					// echo "p";
					// echo $check_active;
				}
			}
?>
<?php if($check_active == 1){ ?>
<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
	<div class="panel-heading">
		<h2>เอกสารอื่นๆ </h2>
	</div>
	<div class="panel-body">
		<table class="table table-striped table-bordered">
			<div class="from-group">
			<tr>
				<table class="table table-striped table-bordered">
					<h4><b>เอกสารอื่น ๆ ของผู้สัมมนา</b></h4><br>
					<thead>
						<tr class="info">
							<td style="text-align:center;width:15%"><center>ประเภท</center></td>
							<td style="text-align:center;width:70%"><center>ชื่อเรื่อง</center></td>
							<td style="text-align:center;width:15%"><center>โหลดเอกสาร</center></td>
						</tr>
					</thead>
					<tbody>
						<?php foreach($topic_jou->result() as $key => $value){if ($value->jou_id!=null && $value->ps_id == $ps_row->ps_id && $value->jou_active_status != 'Y') {?>
						<tr>
							<td class="col-md-2"><center>journal</center></td>


									<td ><center> <?php echo htmlspecialchars($value->jou_title); ?> </center></td>
									<td class="col-md-2">
										<center><a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$value->ps_id."/".$value->jou_id."/1"; ?>">
											<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
										</a></center>
									</td>
									</tr>
						<?php
					}#end if
				}#end foreach
					 ?>

					 <?php foreach($topic_pro->result() as $key => $value){if ($value->pro_id!=null && $value->ps_id == $ps_row->ps_id && $value->pro_active_status != 'Y') {?>
						<tr>
							<td class="col-md-2"><center>proceeding</center></td>


									<td > <center><?php echo htmlspecialchars($value->pro_title); ?> </center> </td>
									<td class="col-md-2">
									<center><a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/".$value->ps_id."/".$value->pro_id."/2"; ?>">
											<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#">PDF</button>
										</a></center>
									</td>

						</tr>
						<?php
					}#end if
				}#end foreach
					 ?>
					</tbody>
				</table>


			</div>
		</table>
	</div>

</div>
<?php } ?>






<!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">สาเหตุที่ไม่ต้องการอนุมัติ</h4>
        </div>
        <div class="modal-body">
          <textarea cols="82" rows="4" style="resize: none;"  id="textar" placeholder="กรุณากรอกสาเหตุ..."></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-inverse" style="padding: 5.5px 25px; margin-left: 50%;" data-toggle="modal" data-target="#" >ยกเลิก</button>
          <a href="" class="not_app">
          	<button type="button" class="btn btn-danger pull-right" style="padding: 5.5px 18px;">ไม่อนุมัติ</button>
          </a>
        </div>
      </div>

    </div>
  </div>
