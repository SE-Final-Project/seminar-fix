<!--
  * v_info_confirm_sub
  * Display information for posters.
  * @input -
  * @output Display information for posters.
  * @author Palapol Hinsui
  * @Create Date 2560-11-11
 -->
 <!-- include swal -->
<?PHP
  include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- end include -->
<script type="text/javascript">
  //button return edit data table confirm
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
	            if (isConfirm) {//if click confirm
	                    window.location = return_btn.href;

	            } else {//non click confirm
	                swal("ยกเลิกการย้อนกลับ", "คุณได้ยกเลิกการย้อนกลับเรียบร้อย", "");
	            }
	        });
	    });
	 });//END button return edit table confirm
	//button success data table non confirm
	$(document).ready(function(){
	 	document.querySelector('#non_sus_btn').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            swal({
                title: "ไม่อนุมัติสำเร็จ !",
                text: "ไม่อนุมัติขอเลื่อนวันสัมมนาเรียบร้อย",
                type: "error",
                showCancelButton: false,
                confirmButtonText: 'ตกลง',
                closeOnConfirm: false,
                closeOnCancel: false
            },
            /* function
          		check on click confirm
          		input : -
          		output : -
          		author : Palapol Hinsui
          		date : 10/12/2560
          	*/
            function(isConfirm) {
                form.submit();
            });
        });

	 });//button success data table non confirm
  //button success data table confirm
	$(document).ready(function(){
	 	document.querySelector('#sus_btn').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            swal({
                title: "อนุมัติสำเร็จ !",
                text: "อนุมัติขอเลื่อนวันสัมมนาเรียบร้อย",
                type: "success",
                showCancelButton: false,
                confirmButtonText: 'ตกลง',
                closeOnConfirm: false,
                closeOnCancel: false
            },
            /* function
          		check on click confirm
          		input : -
          		output : -
          		author : Palapol Hinsui
          		date : 10/12/2560
          	*/
            function(isConfirm) {
                form.submit();
            });
        });

	 });//button success data table confirm
</script>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
      <div class="panel-heading">
        <?php foreach ($code->result() as $row): ?> <!-- Loop echo date information -->
        <h2>ข้อมูลขอเลื่อนสัมนา</h2><!-- Show Head table data information for posters -->
        <?php endforeach; ?> <!-- End Loop echo date information -->
      </div>
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12">
            <!-- Convert date information -->
            <?php
              $date_Current = fullDateTH3($row->result_current_date);
              $date_Next = fullDateTH3($row->result_next_date);
              $date_next_con = $row->pp_ss_id_change;
              $pp_id = $row->pp_id;
            ?><!-- End convert date information -->
            <div class="panel-body">
            <dl class="dl-horizontal">
              <?php foreach ($code->result() as $row): ?><!-- Loop echo date information -->
                <div class="from-group" align="center">
                  <!-- <div class="col-md-2"></div> -->
                    <label class="col-md-3 control-label" style="text-align:right">รหัสนิสิต : </label>
                      <div class="col-md-2">
                        <input type="text" class="form-control" name="year" value="<?php echo $row->ps_code;?>" disabled>
                      </div>
                    <label class="col-md-1 control-label" style="text-align:right">ชื่อนิสิต : </label>
                      <div class="col-md-3">
                        <input type="text" class="form-control" name="year" value="<?php echo $row->ps_name;?>" disabled>
                      </div>
                  </div><br><br>
                  <div class="from-group">
                    <label for="txtarea1" class="col-md-3 control-label" style="text-align:right">วันขึ้นสัมมนา : </label>
                    <div class="col-md-6">
                      <input type="text" cols="20" rows="2" class="form-control popovers" name="pro_index" id="pro_index" placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $date_Current;?>" disabled >
                    </div>
                  </div><br><br>
                  <div class="from-group">
                    <label for="txtarea1" class="col-md-3 control-label" style="text-align:right">วันขอเลื่อนสัมมนา : </label>
                    <div class="col-md-6">
                      <input type="text" cols="20" rows="2" class="form-control popovers" name="pro_index" id="pro_index" placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $date_Next;?>" disabled >
                    </div>
                  </div><br><br>
                  <div class="form-group">
                  <label for="txtarea1" class="col-md-3 control-label" style="text-align:right">สาเหตุ : </label>
                    <div class="col-md-6">
                      <textarea  type="txtarea1" style="resize:none" cols="20" rows="2" class="form-control" name="pro_abstract" id="pro_abstract" placeholder="ไม่มีข้อมูล" disabled><?php echo $row->pp_comment;?></textarea>
                    </div>
                  </div><br><br>
              <?php endforeach; ?><!-- End Loop echo date information -->
                <div class="col-md-6 pull-right" >
                        <button type="button" class="btn btn-success pull-right" style="padding: 5.5px 24px" data-toggle="modal" data-target="#myModal_sub">อนุมัติ</button>
                       <button type="button" class="btn btn-danger " style="padding: 5.5px 14px; margin-left: 65%;" data-toggle="modal" data-target="#myModal_not">ไม่อนุมัติ</button>
                </div>
                <div class="col-md-6">
                      <a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."confirm/"; ?>" class="return_data">
                        <button type="button" class="btn btn-inverse pull-left" style="padding: 5.5px 14px;" data-toggle="modal" data-target="#" >ย้อนกลับ</button>
                      </a>
                </div>

            </dl>
          </div><!--end panel-body -->
        </div>
        </div>
      </div>
    </div>
  </div>
</div> <!-- end v_info_confirm_sub -->

<!-- Modal Not allowed to postpone the seminar -->
  <div class="modal fade" id="myModal_not" role="dialog">
    <div class="modal-dialog">
    <form class="form-horizontal tabular-form" id="non_sus_btn" method="post" action="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."confirm/update_submit_confirm/"; ?>">
      <input type="hidden" name="ss_id_date_ch" id="ss_id_date_ch" value="<?php echo $date_next_con; ?>">
      <input type="hidden" name="pp_id" id="pp_id" value="<?php echo $pp_id; ?>">
      <input type="hidden" name="ps_id_sus" id="ps_id_sus" value="<?php echo $id_ps; ?>">
      <input type="hidden" name="status" id="status" value="N">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">สาเหตุที่ไม่ต้องการอนุมัติเลือนวันสัมมนา</h4>
        </div>
        <div class="modal-body">
          <textarea name="Tcomment" id="Tcomment" cols="82%" rows="4%" style="resize: none;" placeholder="กรุณากรอกสาเหตุ..."></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-inverse" style="padding: 5.5px 25px; margin-left: 50%;" data-toggle="modal" data-target="#myModal_not" >ยกเลิก</button>
          <input  type="submit" class="btn btn-danger" style="padding: 5.5px 18px;" id="chenge_saminar_rank_btn" value="ไม่อนุมัติ">
        </div>
      </div>
      </form>
    </div>
  </div>
<!-- End Modal Not allowed to postpone the seminar -->

<!-- Modal Approved postponement of the seminar -->
  <div class="modal fade" id="myModal_sub" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <form class="form-horizontal tabular-form" id="sus_btn" method="post" action="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."confirm/update_submit_confirm/"; ?>">
    		<input type="hidden" name="ss_id_date_ch" id="ss_id_date_ch" value="<?php echo $date_next_con; ?>">
    		<input type="hidden" name="pp_id" id="pp_id" value="<?php echo $pp_id; ?>">
        <input type="hidden" name="ps_id_sus" id="ps_id_sus" value="<?php echo $id_ps; ?>">
        <input type="hidden" name="status" id="status" value="Y">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">สาเหตุที่ต้องการอนุมัติเลือนวันสัมมนา</h4>
	        </div>
	        <div class="modal-body">
	          <textarea name="Tcomment" id="Tcomment" cols="82%" rows="4%" style="resize: none;" placeholder="กรุณากรอกสาเหตุ..."></textarea>
	        </div>
	        <div class="modal-footer">
		        <button type="button" class="btn btn-inverse" style="padding: 5.5px 25px; margin-left: 50%;" data-toggle="modal" data-target="#myModal_sub" >ยกเลิก</button>
					   <input  type="submit" class="btn btn-success" style="padding: 5.5px 18px;" id="chenge_saminar_rank_btn" value="อนุมัติ">
	        </div>
        </form>
      </div>
    </div>
  </div>
<!-- End Modal Not allowed to postpone the seminar -->
