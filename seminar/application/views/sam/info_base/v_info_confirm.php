<!--
	* v_info_confirm
	* Display List of students to postpone the seminar.
	* @input -
	* @output Show Data List of students to postpone the seminar.
	* @author Palapol Hinsui
	* @Create Date 2560-11-10
 -->
<!-- include swal -->
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- end include -->
<style>
	li.active {   
			text-decoration: underline;
}
</style>
<script>
//Information Check Button
$(document).ready(function(){
 	$('.edit_data').on('click', function(e) {
        var edit_btn = this;
        e.preventDefault();
        swal({
            title: "ต้องการดูข้อมูลใช่หรือไม่ ?",
            text: "คุณต้องการตรวจสอบข้อมูลอนุมัติขอเลื่อนสัมมนาใช่หรือไม่ !",
            type: "info",
            showCancelButton: true,

            confirmButtonText: 'ตกลง',
            cancelButtonText: "ยกเลิก",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function(isConfirm) {
            if (isConfirm) { //if click confirm
                    window.location = edit_btn.href;

            } else { //else non click confirm
                swal("ยกเลิกการตรวจสอบข้อมูล", "คุณได้ยกเลิกการตรวจสอบข้อมูลเรียบร้อย", "");
            }
        });
    });
 });
</script>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
		    <div class="panel-heading panel_table_iserl">
                <h2>รายชื่อผู้ขอเลื่อนสัมมนา</h2><!-- Show Head table data Postponement of seminar -->
		    </div>
				<div class="panel-body">
					<?php if($rs_sa->result() == NULL){ echo "<center>ไม่มีรายการขอเลื่อนวันสัมมนา</center>";}else{?> <!-- if check non data confirm-->
					<div class="row">
						<div class="col-md-12">
							<?php if($rs_sa->result() == NULL){ echo "<center>ไม่มีรายการขอเลื่อนวันสัมมนา</center>";}else{?> <!-- if check non data confirm-->
							<div class="tab-container tab-left tab-default">
								<ul class="nav nav-tabs">
								<?php foreach ($rs_sa->result() as $key => $value) { ?><!-- Loop Show Topics -->
									<li class="<?php echo ($key==0)?'active':'';?>"><a href="#item<?php echo $key;?>" data-toggle="tab"><?php echo $value->thm_title;?></a></li>
								<?php } //end check gp num?>
								</ul>

								<div class="tab-content">
								<?php foreach ($rs_sa->result() as $key => $value) { ?><!-- Loop Show Topics -->
									<div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="item<?php echo $key;?>">

										<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" role="grid" aria-describedby="example_info"><!-- Show table data Postponement of seminar -->
											<thead>
												<tr class="info">
													<th style="text-align:center;width:5%">ลำดับ</th>
													<th style="text-align:center;width:10%">รหัสนิสิต</th>
													<th style="text-align:center;width:25%">ชื่อ-สกุล</th>
													<th style="text-align:center;width:20%">วันทีขึ้นสัมมนา</th>
													<th style="text-align:center;width:20%">วันที่ต้องการเลื่อน</th>
													<th style="text-align:center;width:10%">สถานะ</th>
													<th style="text-align:center;width:10%">ดำเนินการ</th>
												</tr>
											</thead>
											<tbody>
												<?php
					                            foreach ($rs_sa2[$key]->result() as $key2 => $row) {?> <!-- Loop Show List of postponers -->
												<tr>
						                             <?php
						                             	$num1 = $key2+1;

						                             	$date_Current = fullDateTH3($row->result_current_date);//Convert Date Values
													    $date_Next = fullDateTH3($row->result_next_date); // Convert Date Values
													    echo "<td style=\"text-align:center\">".$num1."</td>";
						                                echo "<td style=\"text-align:center\">".$row->ps_code."</td>";
						                                echo "<td style=\"text-align:center\">". $row->ps_name."</td>";
						                                echo "<td style=\"text-align:center\">".$date_Current."</td>";
						                                echo "<td style=\"text-align:center\">".$date_Next."</td>";
						                                echo "<td style=\"text-align:center\">";
						                                if($row->pp_status == 'W'){echo "รอ";}else if($row->pp_status == 'N'){echo "ไม่";}echo "อนุมัติ"; //check data status
						                                echo "</td>";
						                                echo "<td style=\"text-align:center\"><a href=";
						                                echo base_url()."index.php/".$this->config->item('sms_folder')."confirm/submit_confirm/".$row->ps_code." class=\"edit_data\">";
						                                echo  "<button type=\"button\" class=\"btn btn-default\" name=\"button\" >ตรวจสอบข้อมูล<i title=\"แก้ไข\"></i> </button></a></td>";

						                              ?>
												</tr>
											<?php   }//end Loop Show List of postponers ?>
											</tbody>
										</table>
									</div>
								<?php } //end  Loop Show Topics ?>
								</div>
							</div><?php }?>
						</div>
					</div>
					<?php }?>
				</div>
		</div>
	</div>
</div>
<!-- end v_info_confirm -->
