<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
@auther : Onpreeya Yaha,Worrapol Pragobkit
-->
<style>
td {
    text-align: center;
}
</style>

<?php
	$this->load->helper("date_helper.php");
  include("application/views/".$this->config->item("sms_folder")."/center_js_seminar.php");
	$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form', 'id'=>'validate-form');
	echo form_open($this->config->item("sms_folder").'seminar_ranking/update_data', $attributes);
?>

<div class="col-md-12">
  <div class="panel panel-bluegray">
    <div class="panel-heading" >
      <h2><font color="white"><strong>จัดลำดับการขึ้นสัมมนา</strong></font></h2>
    </div>
    <div class="panel-body">
      <form id="frm_gragdrop" class="form-horizontal">
      <div class="col-md-4 drag_drop_scope">

        <?php

        foreach($rs_cd->result() as $row){
        ?>

        <div class="panel-heading " style="background:<?php echo $this->config->item("background")?>;border: 2px solid <?php echo $this->config->item("border")?>;">
            <div class="portlet-header ">
              <i class="ti ti-user "></i>&nbsp;
              <font color="white"><strong><?php echo $row->ps_code."    ".$row->ps_name;?> | ลำดับ <?php echo $row->ps_seq;?></strong></font>
              <input type="hidden" name="list[]" value="<?php echo $row->ps_id;?>">
            </div>
              </div>
        <?php } ?>
      </div>
		<div class="col-md-2 pull-right">
          <input type="submit" class=" btn-block btn-success btn btn-lg " title="บันทึก" value="บันทึก">
        </div>
      </form>
      <br>

    </div>
  </div>
</div>
      <?php
      		echo form_close();
      ?>

<br>
<div class="col-md-12">
<div data-widget-group="group1">
<div class="row">
<div class="col-md-12">
<div class="panel panel-bluegray">
<div class="panel-heading">
  <h2><font color="white"><strong>รายชื่อผู้สัมมนา</strong></font></h2>
  <div class="panel-ctrls"></div>
</div>
<div class="panel-body no-padding">
  <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
    <thead>
      <tr class="info">
		<th><center>ลำดับ</center></th>
        <th><center>รหัสนิสิต</center></th>
        <th><center>ชื่อ-นามสกุล</center></th>
        <th><center>วันขึ้นสัมมนา</center></th>
        <th><center>อาจารย์ที่ปรึกษา</center></th>
		<th><center>จัดการสถานะ</center></th>
	  </tr>
    </thead>
    <tbody>
      <?php
	  $i = 0;
        if($rs_cd->num_rows() > 0){
          foreach($rs_cd->result() as $row){
			  $part = explode('-',$row->ss_date);
												$Y = $part[0]+543;
												$month = $part[1];
												$M = getNowMonthTh($month);
												$D = $part[2];
												$date = "$D $M $Y";
												++$i;
      ?>
      <tr>
	  <?php //echo $row->ps_seq;?>
		<td><center><?php echo $i; ?></center></td>
        <td><?php echo $row->ps_code; ?></td>
        <td><?php echo $row->ps_name; ?></td>
        <td><?php echo $date; ?></td>
        <td><?php echo $row->gp_master_name; ?></td>
		<td style="text-align:center">
			<a href="<?php echo site_url()."/".$this->config->item('sms_folder')."seminar_ranking/postpone/".$row->ps_id;?>" onclick="return confirm('คุณต้องการเลื่อนผู้สัมมนาคนนี้ใช่หรือไม่?')" >
				<button type="button" class="btn btn-inverse btn-ml" title="เลื่อน" >เลื่อน</button>
			</a>
			<a href="<?php echo site_url()."/".$this->config->item('sms_folder')."seminar_ranking/delete_ps/".$row->ps_id;?>" onclick="return confirm('คุณต้องการยกเลิกผู้สัมมนาคนนี้ใช่หรือไม่?')">
				<button class="btn btn-danger btn-ml" title="ยกเลิก" class="da-tooltip-s link" >ยกเลิก</button>
			</a>
		</td>
	  </tr>
      <?php
          }
        }
      ?>
    </tbody>
  </table>
</div>
<div class="panel-footer"></div>
</div>
</div>
</div>
</div>
</div>

<!--modal student list-->
<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">เลื่อนวันสัมมนา</h2>
    		</div>
			<div class="modal-body " >

				<div class="alert alert-dismissable alert-danger" id="warning_danger" style="display:none;">
					<i class="ti ti-close"></i>&nbsp;<span id="txt" />
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				</div>
				<div class="form-group">
								<label for="event-name" class="col-sm-4 control-label">วันที่สัมมนา</label>
									<div class="col-md-6">
										<select id="date" name="date" class="form-control" onchange="change_date()" required>
											<option value="" disabled="" selected="">โปรดเลือกวันที่</option>
													<?php
													foreach($rs_ss->result() as $row){
														if ($row->ss_date > $a){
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
														}//foreach
															}//if
													?>
										</select>
											<?php //echo $datet; echo '<br>';
						//echo $date;
					//}
											?>
                  <!--input name="event-name" type="text" class="form-control"  placeholder="ระบุชื่อวันสัมมนา" /-->
									</div>
									<br>
					<div class="col-xs-12">
						<button style="margin:5px" type="reset" class="btn-default btn" onclick="reset_check()">เคลียร์ข้อมูล</button>
						<button style="margin:5px" type="button"  class="btn-success btn pull-right" onclick="get_check('save')">บันทึก</button>
					</div>
				</div>
			</div>

    	</div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
