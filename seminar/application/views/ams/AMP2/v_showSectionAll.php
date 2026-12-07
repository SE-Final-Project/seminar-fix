<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" />
<?php
	$dis = ($cnfm == 1)?'readonly="readonly"':'';
	$id = $seq = $topic = $explains = null;
	$weight = 0.00;
	if(isset($data) && $data->num_rows() == 1){
		$data = $data->row();

		$id = $data->sa_id;
		$seq = $data->sa_seq;
		$topic = $data->sa_topic;
		$explains = $data->sa_explains;
		$weight = $data->sa_weight;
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

th,b {
  font-size: 30px;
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
<div class="row">
<div class="col-md-12">
		<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
						<h1><i class="fa fa-pencil-square-o" style="color: #FFFFFF"><b> &nbsp&nbsp สร้างส่วนการประเมิน </b></i></h1>
				</div>

			<div class="panel-body" style=" border: 1px solid #fafafa;">
					<br/>

					<?php echo form_open($this->config->item("amp_path")."c_sectionAll/insert_sectionAll", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal"));?>

						<div class="form-group">
							<label for="rbName" class="col-sm-2 control-label"><strong > ชื่อแบบประเมิน</strong>
							<span style="color: #dd191d;" >*</span></label>
							<div class="col-sm-8">
								<input type="text" class="form-control" value="<?php echo $af->af_name." - ".$af->af_topic;?>" disabled="disabled" style="width:90%;"/>
								<input type="hidden" value="<?php echo $af->af_id;?>" name="afId" id="afId" />
								<input type="hidden" value="<?php echo $cnfm;?>" name="afCnfm" id="afCnfm" />

							</div>
						</div>

						<div class="form-group">
							<label for="rbName" class="col-sm-2 control-label"><strong > หัวข้อส่วน</strong>
							<span style="color: #dd191d;" >*</span></label>
							<div class="col-sm-8">
								<input type="text" class="form-control"name="saTopic" value="<?php echo $topic;?>" style='width:90%;' id="saTopic" required placeholder="กรุณาระบุชื่อส่วนประเมิน.."/>

							</div>
						</div>

						<div class="form-group">
							<label for="rbName" class="col-sm-2 control-label"><strong > คำอธิบาย</strong>
							<span style="color: #dd191d;" ></span></label>
							<div class="col-sm-8">
								<textarea name="saExplains" style="min-width:60%;height:100px; resize: none;"  id="saExplains"><?php echo $explains;?></textarea>

							</div>
						</div>

						<!-- <div class="col-sm-1"></div> -->

						<div class="form-group">
							<label for="rbName" class="col-sm-2 control-label"><strong > ค่าน้ำหนัก</strong>
							<span style="color: #dd191d;" ></span></label>
							<div class="col-sm-8">
								<input type="number" step ="any" class="form-control"name="saWeight" value="<?php echo $topic;?>" style='width:90%;' id="saWeight" placeholder="กรุณาระบุน้ำหนัก.." <?php echo $dis;?> />

							</div>
						</div>



					<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
						<?php if(!is_null($id)){
								echo '<input type="hidden" value="'.$id.'" id="saId" name="saId" />';
							}?>
							<input type="hidden" value="<?php echo (empty($id))?($saSeq+1):$seq;?>" name="saSeq" id="saSeq" />
							<button type="reset" class="btn-inverse btn pull-left">เคลียร์ข้อมูล</button>
							<button class="btn-success btn pull-right">บันทึก</button>
					</div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>

	</div>
</div>
<script>
	$(function(){
		$("#saWeight").keyup(function (e){

			//Ensure that it is a number ana stop the keypress
			if(((e.shiftKey||(e.keyCode < 48 ||e.keyCode > 57))&&(e.keyCode < 96 ||e.keyCode > 105))){
					if(!($.inArray(e.keyCode,[46,8,9,27,13,110,190])!=-1)){
						alert("ให้กรอกเฉพาะตัวเลขเท่านั้น");
					}
			}
		});
	});
</script>
