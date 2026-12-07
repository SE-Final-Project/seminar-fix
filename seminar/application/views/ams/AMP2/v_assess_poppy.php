<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.css" media="screen" />
<script type="text/javascript">

<?php
	$id = $topic = $name = $explains = $detail = $tsId = $cf = $show = null;
	if(isset($data) && $data->num_rows() == 1){
		$data = $data->row();

		$id = $data->af_id;
		$topic = $data->af_topic;
		$name = $data->af_name;
		$cf = $data->af_confirm;
		$show = $data->af_show;
		$explains = $data->af_explains;
		$detail = $data->af_detail;
		$tsId = $data->af_ts_id;
	}
?>
<style>
.info-tile .tile-heading  {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	margin-bottom: 20px;
	margin-top: 10px;
	position: relative;
}
.panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}
.btn {
  font-size: 20px;
font-family: "TH SarabunPSK";
}
.panel-heading{
	color: #000000;
}
.form-control { 
	 width: 100%;
    height: 36px;
	font-family: "TH SarabunPSK";
  font-size: 24px;
    padding: 12px;
}
.control-label {
	font-family: "TH SarabunPSK";
    font-size: 28px;
    padding: 10px;
}

.info-tile{
	border: 1px solid #62cccc;
    margin-bottom: 20px;
    margin-top: 20px;
    position: relative;
    border-radius: 3px;
    transition: all 100ms ease-out 0s;
    box-shadow: #C8C8C8 0.1em 0.1em 0.1em 0.1em;
}
</style>

	<div class="row">
		<div class="col-md-12">
			<div class="info-tile tile-info md-3" >
				<div class="tile-heading">
			        <span class="da-panel-title" >
						<img src="<?php echo base_url();?>images/icons/black/32/cog_5.png" alt="Panel" />
						<strong  style="font-size: 130%;">สร้างแบบประเมิน<br/></strong>
					</span>
				</div>

			   <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
				<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>
							<?php echo form_open($this->config->item("amp_path")."c_formAssess/insert_formAssess", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal"));?>
								<div class="form-group">
									<label for="afTopic" class="col-sm-2 control-label"><strong > ชื่อที่ใช้แสดง</strong>
									<span class="required link" onclick='openExample();' style="color: #dd191d;" >*</span></label>
									<div class="col-sm-8">
										<input type="text" class="form-control" name="afTopic"  id="afTopic" placeholder="ชื่อแบบประเมินที่ใช้แสดงบนหัวกระดาษประเมิน.." value="<?php echo $topic;?>">
										<?php if(isset($data)){ ?>
									<input type="hidden" name="cf" value="<?php echo $cf;?>" />
									<input type="hidden" name="show" value="<?php echo $show;?>" />
								<?php } ?>
									</div>
									</div>
									<div class="form-group">
									<label for="afName" class="col-sm-2 control-label"><strong > ชื่อตามรายงาน</strong>
									<span style="color: #dd191d;" >*</span></label>
									<div class="col-sm-8">
										<input type="text" class="form-control" name="afName"  id="afName" placeholder="ชื่อแบบประเมินตามเอกสารรายงาน.." value="<?php echo $name;?>">
									</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label"><strong> รายละเอียด</strong><span style="color: #dd191d;" >*</span></label>
										<div class="col-sm-8">
											<textarea name="afDetail" class="form-control autosize" placeholder="รายละเอียดของแบบประเมิน.." id="afDetail"><?php echo $detail;?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label"><strong> คำชี้แจง</strong><span style="color: #dd191d;" >*</span></label>
										<div class="col-sm-8">
											<textarea name="afExplains" class="form-control autosize" placeholder="รายละเอียดของประเมิน.." id="summernote"><?php echo $explains;?>
											</textarea>
										</div>
									</div>


				<div class="form-group">
					<label class="col-sm-2 control-label">คำขึ้นต้นส่วน <span style="color: #dd191d;" >*</span></label>
					<div class="col-sm-8">
						<?php
									echo form_dropdown('tsId',$ts,$tsId," id='el' class='populate'");
						?>
					</div>
				</div>


					<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
							<button type="reset" class="btn-inverse btn pull-left">เคลียร์ข้อมูล</button>	<?php if(isset($data)){ ?>
								<input type="hidden" name="afId" value="<?php echo $id;?>" />
								&emsp;&emsp;&emsp;<a href="<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/showFormAssess"><button class="btn btn-danger btn pull-right">ยกเลิก</button>

							<?php } ?>

							<button class="btn-success btn pull-right">บันทึก</button>


					</div>
					<?php echo form_close();?>
			</div>
		</div>
		</div>
