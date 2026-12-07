<!--
	* v_info_base_ststus
	* Display all ststus in seminar process
	* @Input -
	* @Output All ststus in seminar process in system
	* @Author Poobes
	* @Create Date 2560-11-09
 -->
<!-- [START] include -->
<?PHP
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- [END] include -->

<style>
.help-block{
	color: red;
}
</style>

<!-- Call JS Main -->
<script type="text/javascript" src="<?php echo base_url()."js/".$this->config->item("sms_folder")."seminar_js.js"; ?>">
$('#myForm').validator()
</script>
<?php include ("application/views/".$this->config->item("sms_folder")."/center_js_seminar.php"); ?>
<?php
	$get_update = (isset($qu_st)) ? $qu_st->row() : null;
	$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form', 'id'=>'validate-form');
	echo form_open($this->config->item("sms_folder").'base_status/insert_status', $attributes);
?>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-bluegray">
			<div class="panel-heading">
				<h2>สถานะทั้งหมดของผู้สัมมนา</h2>
				<div class="panel-ctrls">
				</div>
			</div>
			<div class="panel-body no-padding">
				<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
					<thead>
					<!-- แยก Field ของ Module เหอะ เป็น ภาษาไทย- อังกฤษดีกว่า-->
						<tr class="info">
							<th width="15%" style="text-align:center" >ลำดับ</th>
							<th width="42.5%" style="text-align:center">ขั้นตอน</th>
							<th width="42.5%" style="text-align:center">ชื่อของสถานะ</th>
						</tr>
					</thead>


					<tbody>
					<?php
						if($rs_st->num_rows() > 0){
							$i = 0;
							foreach($rs_st->result() as $row){
								$i++;
					?>
						<tr>
							<td style="text-align:center"><?php echo $i;?></td>
							<td><?php if($row->st_fw_id == 1){
													echo "เสนอหัวเรื่องสัมมนา (Propose Paper)";
												}
												if($row->st_fw_id == 2){
													echo "จัดลำดับนำเสนอสัมมนา (Sequence Management)";
												}
												if($row->st_fw_id == 3){
													echo "เอกสารสัมมนา (Seminar Paper)";
												}
												if($row->st_fw_id == 4){
													echo "นำเข้าข้อมูลนิสิต/อาจารย์ (Insert Teacher/Seminar 's Information)";
												}
												if($row->st_fw_id == 5)
													echo "การนำเสนอสัมมนาเสร็จสิ้น (Present Seminar Finish)";


									?>
							</td>
							<td style="text-align:left;"><?php echo $row->st_title;?></td>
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



<br>
