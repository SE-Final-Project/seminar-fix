<?PHP
/*
* v_info_seminar_session
* Display input form Manage Seminars
* @input	Array of controller Seminar_session
* @output	Show Data form database Seminars System
* @author	Palapol Hinsui, Wanichaya
* @Create Date 2562-01-30
*/
?>

<!-- include swal -->
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->
<!-- end include -->
<style>
	li.active {
			text-decoration: underline;
	}
</style>
<script>
$(document).ready(function(){
	$("#save0").click(function () {
		alert("here?");
	});
});
//button edit data table seminar
//ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
$(document).ready(function(){
 	$('.edit_data').on('click', function(e) {
        var edit_btn = this;
        e.preventDefault();
        swal({
            title: "ต้องการดูข้อมูลใช่หรือไม่ ?",
            text: "คุณต้องการตรวจสอบข้อมูลอนุมัติบทความสัมมนาใช่หรือไม่ !",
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
                    window.location = edit_btn.href;

            } else {
                swal("ยกเลิกการตรวจสอบข้อมูล", "คุณได้ยกเลิกการตรวจสอบข้อมูลเรียบร้อย", "");
            }
        });
    });
 });//END button Edit table session_seminar
</script>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_table_iserl">
				<h2>รายชื่อผู้ส่งหัวข้อสัมมนา </h2>
			</div>
			<div class="panel-body">
				<div class="col-md-12">
				<!-- <?php// if(count($rs_sa3)) { ?> -->
					<div class="tab-container tab-left tab-default">
						<ul class="nav nav-tabs">
							<?php
							foreach ($topic->result() as $key => $tab_topic) {
							?> <!-- Tab year seminar -->
								<li class="<?php echo ($key==0)?'active':'';?>"><a href="#item<?php echo $key;?>" data-toggle="tab">
							<?php echo $tab_topic->thm_title;?></a></li><!-- +543 -->
							<?php
								} //end check year
							?><!-- foreach tab year --><!-- Show tab year -->
						</ul>
						<div class="tab-content">
							<?php
							// echo $person_id;
							foreach ($topic->result() as $key => $tab_topic) {
							?>
							<div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="item<?php echo $key;?>">
								<div class="row">
									<div class="col-md-12">
										<div class="panel panel-bluegray" data-widget="{draggable:false}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
											<div class="panel-body no-padding">
												<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" role="grid" aria-describedby="example_info">
													<thead>
														<tr class="info">
															<th style="width:10%"><center>ลำดับที่</center></th>
															<th style="width:10%"><center>รหัสนิสิต</center></th>
															<th style="width:30%"><center>ชื่อนิสิต</center></th>
															<th style="width:20%"><center>ดำเนินการ</center></th>
														</tr>
													</thead>
													<tbody>
														<?php foreach($topic_jou_pro[$key]->result() as $key2 => $row_jou_pro){if($row_jou_pro->pro_status!='Y'||$row_jou_pro->jou_status!='Y'){?>
														<tr>
															<td><center><?php echo $key2+1;?></center></td>
															<td><center><?php echo $row_jou_pro->ps_code;?></center></td>
															<td><center><?php echo $row_jou_pro->ps_name;?></center></td>
															<td><center>
																<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor/approve_show/".$person_id."/".$row_jou_pro->ps_id; ?>" class="edit_data">
																			<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">ตรวจสอบข้อมูล</button>
																		</a>
															</center></td>
														</tr>
																<?php }}?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php }?>
						</div>
					</div>
				<!-- <?php //} //end check num rows?> -->
				</div>
			</div>
		</div>
	</div>
</div>
