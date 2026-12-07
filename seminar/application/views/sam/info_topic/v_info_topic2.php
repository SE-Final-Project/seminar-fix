<!--
 * v_info_topic2
 * check status paper submit or no
 * @input -
 * @output status submit paper
 * @author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2562-01-18
-->
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<html>
<?php //var_dump($this->session->userdata('UsID')); ?>
<?php $row = (isset($rs_bp2)) ? $rs_bp2->row() : null;
$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form');
echo form_open($this->config->item("sms_folder").'student_topic/check_pre_status', $attributes);
	?>
<style>
  #col1{

  }
  #col2{
    color: #e6e6e6;
  }
  #col3{
	color: #e6e6e6;
      }
  #col4{
    color: #e6e6e6;
  }
  #col5{
    color: #e6e6e6;
  }
  #col6{
	color: red;
  }
	</style>


	<div class="panel panel-bluegray">
	<center>
		<div class="panel-editbox" ></div>
		<div class="panel-body">
			<div class="row">
				<label class="col-sm-4 control-label" id="col1">
					<b>ขั้นตอนที่ 1</b><br>
				เสนอบทความ
				</label>
				<label class="col-sm-4 control-label" id="col4">
					<b>ขั้นตอนที่ 2</b><br>
				ส่งเอกสารหลังการสัมมนา
				</label>
				<label class="col-sm-4 control-label" id="col5">
					<b>ขั้นตอนที่ 3</b><br>
				ดูผลการศึกษา
				</label>
			</div> <!--div class row-->
		</div><!--div panel body-->
	</div><!--div panel-->
</center>

	<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
		<div class="panel-heading">
			<h2>เสนอบทความ</h2>
		</div>
			<div class="panel-body">
				<div class="panel-body">
					<h3><center>หมายเหตุ: ถ้าบทความผ่าน จะไม่สามารถกลับไปเสนอเรื่องสัมมนาใหม่ได้ </center></h3>
				</div>
				<?php foreach($rs_bp2->result() as $row){
					?>
				<div class="panel-body"><!--แสดงสถานะ-->
					<h1 id="col6"><center><?php echo ($row->pre_status=="N") ? "ไม่ผ่าน" : "ผ่าน"; ?></center></h1>
				</div>    <!--แสดงสถานะ-->

				<div class="form-group"> <!--แสดงความคิดเห็นจากอาจารย์-->
				<label for="txtarea1" class="col-sm-4 control-label">ความคิดเห็นอาจารย์</label>
				<div class="col-sm-6">
					<textarea input type="txtarea1" id="txtarea1" cols="20" rows="1" class="form-control" name="title" disabled > <?php echo $row->pre_comment; ?></textarea>
				</div><?php }?>
				</div><br>  <!--แสดงความคิดเห็นจากอาจารย์-->

				<div class="row">
					<div class="col-md-2"></div>
					<div class="col-md-3">
						<a data-toggle="modal" href="#myModal" id="Modal_1">
							<button class="btn btn-block btn-default btn-lg" >ส่งคำขอเสนอบทความใหม่</button>
						</a>
					</div>
					<div class="col-md-4"></div>
					<div class="col-md-2">

						<input type="submit" class="btn btn-block btn-success btn-lg" value="ต่อไป">
						<input type="hidden" name="pre_status" id="pre_status" value="<?php echo (isset($row->pre_status)) ? $row->pre_status : "";?>">
					</div>
					<div class="col-md-2"></div>
				</div> <!--button-->
				<!--/form-->
			</div>
	</div>
	<?php echo form_close(); ?>

	<!--modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h2 class="modal-title">ส่งคำขอเสนอบทความ</h2>
			</div>
			<div class="modal-body">
				<form name="frm_save" id="validate-form"  method="post" action="<?php echo site_url()?>/sms/student_topic/delete_paper" class="form-horizontal row-border" data-parsley-validate>
					<div class="panel-body no-padding">

						<div class="panel-body">
							<h3><center>นิสิตต้องการเสนอบทความใหม่ใช่หรือไม่</center></h3>
						</div>
						<input type="hidden" name="pre_paper_id" value="<?php echo $pre_paper_id;?>" />
					</div>
				<div class="form-group">
					<div class="col-xs-12">
						<button style="margin:5px" type="cancel" class="btn btn-danger">ยกเลิก</button>
						<button style="margin:5px" type="submit" class="btn-success btn pull-right" >ตกลง</button>
						<input type="hidden" name="pre_status" id="pre_status" value="<?php echo (isset($row->pre_status)) ? $row->pre_status : "";?>">
						<input type="hidden" name="pre_paper_id" value="<?php echo $pre_paper_id;?>" />
						<input type="hidden" name="pre_status2" value="1" />
					</div><!--button-->
				</div>
				</form>
			</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->

</html>
