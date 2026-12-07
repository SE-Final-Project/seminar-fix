<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />

<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<?php
	$dis = ($cnfm == 1)?'disabled="disabled"':' ';
	$path = site_url().'/'.$this->config->item("amp_path");
?>
<script type="text/javascript">
	function operator(button,data){
		switch(button){
			case "deletesmdt" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."c_sectionModelType/delete_sectionModelType";?>";
					sendHttpPost(url,{smdtId:data.smdtId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deletesa" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."c_sectionAll/delete_sectionAll";?>";
					sendHttpPost(url,{saId:data.saId}).success(function (data){
						data = $.parseJSON(data);
						data = $.parseJSON(data);
						data = $.parseJSON(data);
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deleteqt" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."c_question/delete_question";?>";
					sendHttpPost(url,{sqtmdtId:data.sqtmdtId,mdtId:data.mdtId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			default : break;
		}
	}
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
.panel .panel-body  {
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

h1{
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
a, a[class*=fancy]{
	color : #000000;
}

</style>

	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
						<h1><b  style="font-size: 80%; color: #ffffff"><?php echo $af->af_topic;?></b></h1>



				</div>
				<div class="panel-body" style=" border: 1px solid #fafafa;">
					<a title="ตัวอย่าง" class="da-tooltip-s link" href="<?php echo site_url().'/'.$this->config->item("amp_path");?>c_formAssess/showExAss/<?php echo $af->af_id;?>" style="float:right;" target="_blank">
							<img src='<?php echo base_url().$this->config->item('icon_color');?>magnifier.png' />
							แสดงตัวอย่าง
						</a>
					<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
					<div style="padding:0em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?></div>
					<form class="da-form">
						<div class="da-form-row" style="padding:0;">
							<input type="hidden" name="afId" id="afId" value="<?php echo $af->af_id;?>" cnfm="<?php echo $cnfm;?>" />
						<?php
							$nSa=0;
							$saSeq = 0;
							foreach($sa as $rsa){
							$saSeq = $rsa->sa_seq;
						?>
							<div class="row">
		<div class="col-xs-12" >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading" style="background-color:#ffc107;">
											
											<strong  style="font-size: 130%;color: black; "><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></strong>

										</span>
									</div>

									<div class="panel-body" >
										<div style="padding:1em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำอธิบาย</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($rsa->sa_explains);?></div>

										<table class='table table-striped table-bordered'>
									<?php
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										foreach($smdt->result() as $rsmdt){
											$smdtSeq = $rsmdt->smdt_seq;
											echo "<tr style='background-color:#E1F5FE;'><th style='text-align:center;width:85%;'>".$rsmdt->md_question_header." ( ".$rsmdt->mdt_name." )".(($rsmdt->smdt_formation==1)?"( ตาราง )":"( แนวนอน )")."</th>";
											echo "<th style='text-align:center;width:15%;'>เครื่องมือ</th></tr>";

											$modelQt = "";
											switch($rsmdt->smdt_mdt_id){
												case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
													$modelQt = $this->sro;
												break;
												case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
													$modelQt = $this->scb;
												break;
												case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
													$modelQt = $this->srn;
												break;
												case 4 : //4 คือคำถาม ปลายเปิด-ระบุข้อความ ชนิด Text

													$modelQt = $this->stxt;
												break;
												default : //ตั้งค่าพื้นฐานไว้ที่ Radio
													$modelQt = $this->sro;
												break;
											}
											$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;

											$qt = $modelQt->qryQtBySmdt();
											$qt = sortQuestion($qt->result());//เรียงคำถามใหม่

											//แสดงรายการคำถาม
											foreach($qt as $kqt=>$rqt){
												echo "<tr style='background-color:white;'><td>";
												echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
												echo "</td><td><center>";


													echo "<a class='fancy' href='".$path."c_question/".(($rsmdt->smdt_mdt_id == 4)?"addOpenQuestion":"addCloseQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id/$rqt->sqtmdt_id' style='margin-right:7%;'>";

												//	echo "<img onclick='operator(\"edit\",{sqtmdtId:$rqt->sqtmdt_id,mdtId:$rsmdt->smdt_mdt_id});' title='แก้ไข' class='da-tooltip-sw link' src='".base_url().$this->config->item("icon_color")."application_edit.png'  /></a>";

												//	echo '<button onclick = class="btn  btn-warning  btn-xs" > <i class="fa '.$this->config->item('ams_bt_edit').' link" "title="แก้ไข"  ></i></button>';


												if($cnfm == 0){
													echo "<a title='ลบ' class='btn btn-danger btn-xs' onclick='operator(\"deleteqt\",{sqtmdtId:$rqt->sqtmdt_id,mdtId:$rsmdt->smdt_mdt_id});'><i class='ti ti-close'></i></a>";

												}else{

													echo "<a title='ลบไม่ได้'class='btn disabled btn-danger'><i class='ti ti-close'></a>";
												}

												echo "</center></td></tr>";
											}
											//แสดงรายการคำถาม
											echo "แสดงรายการคำถาม";
											echo "<tr style='background-color:#FAFAFA;'><td colspan='2'>";

											echo "	<button class='btn-danger btn ' onclick='operator(\"deletesmdt\",{smdtId:$rsmdt->smdt_id});' style='float:left;' >ลบส่วนย่อย</button>";
											echo "&emsp;&emsp;&emsp;";

											echo "<a class='btn-warning btn fancy' style='float:left;margin-left:2%;'     color: #000000;>แก้ไขส่วนย่อย</a>";

											echo "<a class='btn-primary btn fancy' href='".$path."c_question/".(($rsmdt->smdt_mdt_id < 4)?"addCloseQuestion":"addOpenQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id'  style='float:right;' >เพิ่มคำถาม</a>";


											echo "</td></tr>";
										}
									?>
										</table>
										<div class="da-button-row">
											<button class='btn-danger btn ' onclick="operator('deletesa',{saId:<?php echo $rsa->sa_id;?>});" style='float:left; font-size:20px;"' <?php echo $dis;?> >ลบส่วน</button>
										 &emsp;&emsp;
										 	<a class='btn-warning btn fancy' href="<?php echo site_url().'/'.$this->config->item('amp_path')."c_sectionAll/showSectionAll/$af->af_id/$cnfm/$saSeq/$rsa->sa_id";?>" style='float:left;margin-left:2%;font-size:20px; color: #000000;'>แก้ไขส่วน</a>

											<a class='btn-primary btn fancy' href='<?php echo $path."c_sectionModelType/showSectionModelType/$rsa->sa_id/$cnfm/$smdtSeq";?>'   id="creSmdt<?php echo $rsa->sa_id;?>" style='font-size:20px; float:right;' >เพิ่มส่วนย่อย</a>
										</div>
										</div>
									</div>
								</div>
							</div>
						<?php
							}
						?>
						</div>
						<div class="da-button-row">
							<a href="<?php echo $path."c_formAssess/showFormAssess";?>" class="btn btn-inverse left tooltips" data-trigger="hover" data-original-title="คลิกเพื่อย้อนกลับ" style="font-size:20px" />ย้อนกลับ</a>

							<a class='btn-primary btn fancy tooltips' href="<?php echo site_url().'/'.$this->config->item('amp_path')."c_sectionAll/showSectionAll/".$af->af_id."/".$cnfm."/".$saSeq;?>" style='font-size:20px; float:right;' data-trigger="hover" data-original-title="คลิกเพื่อเพิ่มส่วน" >เพิ่มส่วน</a>
						</div>
				</form>
			</div>
		</div>
	<?php
		//}
	?>
	<input type="hidden" name="runId" id="runId" value="0" />
	</div>
</div>

<script type="text/javascript">

	/*$(".fancy").fancybox({
		height 				: '100%',
		width				: '100%',
		padding				: '0',
		transitionIn		: 'none',
		transitionOut		: 'none',
		type				: 'iframe',
		topRatio    		: '0',
		afterShow: function(){
			//$(".fancybox-wrap").css({"top":0, "margin":"0 0 0 0"});
		},
		onClosed			:  function(){
			//window.location.reload();
		}
	});*/
	var find = "<?php echo $find;?>";
	$("#"+find).addClass("find");
</script>
