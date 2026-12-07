<!-- for amis -->
<link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" />
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/tipsy.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/jquery-ui.min.css" media="screen" />

<?php
$dis = ($cnfm == 1)?'disabled="disabled"':'';
$path = site_url().'/'.$this->config->item("amp_path");

$id = $saId = $mdtId = $seq = $mdId = $ssId = $rbId = null;
$formation = 1;
$data = (isset($data))?$data->row():"";
if(is_object($data)){
	$id = $data->smdt_id;
	$saId = $data->smdt_sa_id;
	$mdtId = $data->smdt_mdt_id;
	$seq = $data->smdt_seq;
	$formation = $data->smdt_formation;
	$mdId = $data->smdt_md_id;
	$ssId = $data->smdt_ss_id;
	$rbId = $data->smdt_rb_id;
}
?>

<script type="text/javascript">
function getSectionSsWithRb(){
	//console.log($("#rbId").val()+"  "+$("#ssId").val());
	var http = sendHttpPost("<?php echo $path;?>c_sectionModelType/getSectionSsWithRb",{ssId:$("#ss").val(),rbId:$("#rb").val(),cnfm:<?php echo $cnfm;?>});
	http.success(function (data){
		data = JSON.parse(data);
		if(data.status){
			$("#ss").html(data.ss);
			$("#rb").html(data.rb);
			//$(".chzn-select").chosen();
		}
	});
}
</script>

<!-- Main Content Wrapper -->

<div id="da-content-wrap" class="clearfix"  >

	<!-- Content Area -->
	<div id="da-content-area">
		<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
			<div class="panel-heading">

				<h1><font color="#FFFFFF">กำหนดส่วนย่อย</font></h1>
			</div>
			<div class="da-panel-content">
				<div class="col-md-7">
					<?php echo form_open($path."c_sectionModelType/insert_sectionModelType", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "da-form"));?>
					<div class="panel-body">
						<div class="col-lg-11-offset-1">
							<div class="col-md-3">
								<label for="focusedinput" class=" control-label">ชื่อส่วนหลัก<span style="color: #dd191d;">*</span></label>
							</div>

							<div class="col-md-6">
								<h3><input type="text" class="form-control" value="<?php echo $sa->sa_topic;?>" disabled="disabled"/></h3>
								<input type="hidden" class="form-control" name="saId" id="saId" value="<?php echo $sa->sa_id;?>" />
								<input type="hidden" class="form-control" name="afId" id="afId" value="<?php echo $sa->sa_af_id;?>" />
							</div>
						</div>
					</div>
					<div class="panel-body">

						<div class="col-md-3">
							<label for="focusedinput" class=" control-label"> ประเภท<span style="color: #dd191d;">*</span></label>
						</div>
						<div class="col-md-9">
							<h3><?php
							if(!is_object($data)){
								foreach($mdt as $rmdt){
									echo "<input type='radio' name='mdtId' value='".$rmdt->mdt_id."'>
									<label onclick='$(this).prev().click();'><i>".$rmdt->mdt_name."</label></input><br>
									";
								}
							}else{
								echo "<b>*** <u>".$data->mdt_name."</u> ***</b>";
								echo "<input type='hidden' name='mdtId' value='".$data->smdt_mdt_id."' />";
							}
							?></h3>
						</div>
					</div>
					<div class="panel-body">
						<div class="col-md-3">
							<label for="focusedinput" class=" control-label">คะแนน<span style="color: #dd191d;">*</span></label>
						</div>
						<div class="col-sm-6"><select name="ssId" id="ss" class="form-control" onchange="getSectionSsWithRb()"></select>
							<?php
							if(is_object($data))
							echo "<input type='hidden' name='ssId' id='ssId' value='$ssId' />";
							?>
						</div>



					</div>
					<div class="panel-body">
						<div class="col-md-3">
							<label for="focusedinput" class=" control-label">เกณฑ์วัดผล<span style="color: #dd191d;">*</span></label>
						</div>
						<div class="col-sm-6"><select name="rbId" id="rb" class="form-control"></select>
							<?php
							if(is_object($data))
							echo "<input type='hidden' name='rbId' id='rbId' value='$rbId' />";
							?>
						</div>
					</div>

					<div class="panel-body">
						<div class="col-md-3">
							<label for="focusedinput" class=" control-label">หมายเหตุ</label>
						</div>
					</center>
					<div class="col-md-9">
						<div style="font-weight:bold;color:red;font-size:24px">
							&nbsp&nbsp1. กรุณาเลือกเกณฑ์วัดผล และคะแนนที่มีจำนวนเท่ากัน<br>
							&nbsp&nbsp2. หากเลือก ประเภท* "<i>ปลายเปิด-ระบุข้อความ</i>" การเลือก แสดงผล เกณฑ์วัดผล* และคะแนน* จะไม่มีผลใดๆ<br>
							&nbsp&nbsp3. หากเลือก ประเภท* "<i>ปลายปิด-ระบุค่า</i>" การเลือก แสดงผล เกณฑ์วัดผล* จะไม่มีผลใดๆ<br><br>
						</div>
					</div>
				</div>

			</div>
			<div class="col-md-5">


				<?php echo form_open($path."c_sectionModelType/insert_sectionModelType", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "da-form"));?>
				<div class="panel-body">
					<div class="col-md-8">

					</div>
					<div class="col-md-8">
						<label style="margin-left;font-size:26px">แสดงผล</label>
						<div style="width:100%;float:left;height:140px;">

							<div class="col-md-6" align='left' style = "font-size:26px">
								<input type="radio" name="formation" id="formation1" value="1" <?php echo ($formation == 1)? 'checked="checked"':'';?>/><label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbspตาราง </label></input> <br>
								<input type="radio" name="formation" id="formation2" value="2" <?php echo ($formation == 2)? 'checked="checked"':'';?>/><label>&nbsp&nbsp&nbsp&nbspแนวนอน </label></input>
							</div>

						</div>
					</div>
				</div>
				<div class="panel-body">
					<div class="col-md-4">
						<label for="focusedinput" class=" control-label">คอลัมน์ <span class="required" style="color: red;">*</span></b></label>
					</div>
					<div class="col-md-8" class="col-sm-3 control-label"  >

						<?php echo form_dropdown("mdId",$md,$mdId,'class="form-control"');?>
					</select>
				</div>





			</div>

		</div>
	</div>




	<div class="panel-footer" style="background-color:#fff;">
		<div class="row">
			<div class="col-sm-12">
				<?php if(is_object($data)){
					echo '<input type="hidden" value="'.$id.'" id="smdtId" name="smdtId" >';
				} ?>
				<input type= "hidden" value="<?php  echo (is_object($data))?$seq:($smdtSeq);?>" name="smdtSeq" id="smdtSeq" />

				<a href="#" class="btn btn-default" style="height:50px; font-size:20px"> ยกเลิก </a>

				<input type="submit" value="บันทึก" name="submit" class="btn-success btn pull-right" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก" btn="hide" />
			</div>
		</div>
	</div>
</div>


</div>
</div>


<?php echo form_close();?>




<script type="text/javascript" >
getSectionSsWithRb();
$("input[type=radio][name=mdtId]").first().click();
</script>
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
h2{
	font-family: "TH SarabunPSK";
}
h1{
	font-family: "TH SarabunPSK";
}
h3{
	font-family: "TH SarabunPSK";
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
