<!--
	* File Name : v_show_assess_all  //ชื่อไฟล์หน้าวิว
	* display data name text section And input from of name text section for add //ระบุการทำงานของวิว
	* input 			:     // ระบุข้อมูลเข้า (Input)
	* output			:  show_assess_all //ระบุข้อมูลส่งกลับคืน (Output)
	* @author			: Thanucthai //ระบุชื่อผู้สร้างไฟล์คลาส
	* @Create Date		: 2560-06-26    //ระบุวันที่สร้างฟังก์ชัน ในรูปแบบ YYYY-MM-DD (ปี พ.ศ.)
*/-->

<!-- for amis -->
<link type="text/css" href="<?php echo base_url(); ?>assets/plugins/form-xeditable/bootstrap3-editable/css/bootstrap-editable.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo base_url(); ?>js/amis/amis_js.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/amis/tinybox.js"></script>
<!-- Add fancyBox main JS and CSS files -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amis/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>js/AMP/source/jquery.fancybox.css" media="screen" />


<style type="text/css">
	tbody>tr.qt_data :hover{
		background-color: #daf3ff  !important;
	}
	.editable-input{
		width: 50%;
	}
</style>
<?php
	$dis = ($cnfm == 1)?'disabled="disabled"':' ';
	$path = site_url()."/".$this->config->item("amis_path");
?>
<script type="text/javascript">

	function operator(button,data){
		switch(button){
			case "deletesmdt" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."/C_sectionModelType/delete_sectionModelType";?>";
					sendHttpPost(url,{smdtId:data.smdtId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deletesa" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."/C_sectionAll/delete_sectionAll";?>";
					sendHttpPost(url,{saId:data.saId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deleteqt" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var url = "<?php echo $path."/C_question/delete_question";?>";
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

<!-- โบว์แก้หน้าวิวนะ -->

<div class="col-md-12">
		<div class="panel" data-widget='{"draggable": "false"}'>
		<div class="panel-heading">
			<img src="<?php echo base_url();?>images/icons/black/16/list.png" alt="" />&nbsp; <?php echo $af->af_topic;?>
			<!-- <a title="ตัวอย่าง" class="da-tooltip-s link" href="<?php echo site_url()."/".$this->config->item("amis_path");?>Form_assess/showExAss/<?php echo $af->af_id;?>" style="float:right;" target="_blank">
				<img src='<?php echo base_url().$this->config->item('icon_color');?>magnifier.png' />
				<font class ="btn-font-Maitree">แสดงตัวอย่าง</font>
			</a> -->
			<a class="btn btn-lg btn-warning btn-label pull-right" href="<?php echo site_url()."/".$this->config->item("amis_path");?>/c_formAssess/showExAss/<?php echo $af->af_id;?>" target="_blank"><i class="fa fa-eye" aria-hidden="true"></i> แสดงตัวอย่าง</a>
		</div>
		<div class="panel-body">
			<!--<h4><?php echo trim($af->af_detail);?></h4>-->
			<div class="col-md-12">
				<h4><b><u style="color:red;"><i>คำชี้แจง</i></u></b><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?></h4>
			</div>
			<input type="hidden" name="afId" id="afId" value="<?php echo $af->af_id;?>" cnfm="<?php echo $cnfm;?>" />
			<?php
				$npanel=0;
				$nSa=0;
				$saSeq = 0;
				foreach($sa as $index => $rsa){
				$saSeq = $rsa->sa_seq;
			?>
				<div class="col-md-12">
					<div class="panel-default">
						<div class="panel">
							<a data-toggle="collapse" href="#collapse<?php echo $npanel;?>">
								<div class="panel-heading">
									<b><img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />&nbsp;<font class ="btn-font-Maitree"><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></font></b> <span class="pull-right" style="color: white;font-style: italic;text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;">น้ำหนัก: <?php echo ($rsa->sa_weight == null)?'ไม่ระบุ':$rsa->sa_weight.'%'?></span>
                  <input type="hidden" id="section_<?php echo $index;?>" value="<?php echo ($rsa->sa_weight == null)?'ไม่ระบุ':$rsa->sa_weight;?>">
								</div>
							</a>
							<div id="collapse<?php echo $npanel;?>" <?php echo ($index!=0)?'class="collapse"':'class="collapse in"';?>>
								<div class="panel-body">
                <h4><b><u style="color:red;"><i>คำอธิบาย</i></u>&emsp;<a href="javascript:void(0);" class="btn btn-info-alt btn-sm" style="margin-top: -5px;" data-toggle="collapse" data-target="#sc_<?php echo $index;?>">แสดง/ซ่อน</a></b></h4>
                <div id="sc_<?php echo $index;?>" class="collapse">
                  <div style="border:1px solid red;padding: 5px 5px 5px 5px;">
                    <?php echo str_repeat('&emsp;',2).$rsa->sa_explains;?>
                  </div>
                </div>
                <br>
									<table class="table table-bordered">
									<?php
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										foreach($smdt->result() as $rsmdt){
											$smdtSeq = $rsmdt->smdt_seq;
											echo "<thead >";
											echo "<tr><th style='text-align:center;width:80%;'>".$rsmdt->md_question_header." ( ".$rsmdt->mdt_name." )".(($rsmdt->smdt_formation==1)?"( ตาราง )":"( แนวนอน )")."</th>";
											echo "<th style='text-align:center;width:10%;'>น้ำหนัก</th>";
											echo "<th style='text-align:center;width:10%;'>ดำเนินการ</th></tr>";
											echo "</thead>";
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

											//print_r($modelQt);
											$qt = $modelQt->qryQtBySmdt();
												//echo $modelQt->db->last_query();
											$qt = sortQuestion($qt->result());//เรียงคำถามใหม่


											//แสดงรายการคำถาม
												if(count($qt)){
													foreach($qt as $kqt=>$rqt){
														echo "<tr class='qt_data' style='background-color:white;'><td>";
														echo " <div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail;
														// if($rqt->sqtmdt_expain != NULL){
														// 	echo " <i class='fa fa-check text-info tooltips' data-trigger='hover' data-original-title='เพิ่มรายละเอียดคำถามแล้ว'></i>";
														// }
														echo "</div>";
														echo "</td>";
														echo "<td class='text-center'><a href='#' data-section='".$index."' data-level='".$rqt->sqtmdt_level."' data-parent='".$rqt->sqtmdt_parent."' class='inline-username' data-type='text' data-name='".$rsmdt->smdt_mdt_id."' data-pk='".$rqt->sqtmdt_id."' data-title='กรุณาใส่น้ำหนัก'>".$rqt->sqtmdt_weight."</a>%</td>";
														echo "<td><center><a class='fancy' href='".$path."/C_question/".(($rsmdt->smdt_mdt_id == 4)?"addOpenQuestion":"addCloseQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id/$rqt->sqtmdt_id' style='margin-right:7%;'>";
															//echo "<img class='da-tooltip-sw' title='แก้ไข' src='".base_url().$this->config->item("icon_color")."application_edit.png' /></a>";
															echo "<button title='แก้ไข' class='btn btn-orange ti ti-pencil'></button></a>";
														if($cnfm == 0){
															//echo "<img onclick='operator(\"deleteqt\",{sqtmdtId:$rqt->sqtmdt_id,mdtId:$rsmdt->smdt_mdt_id});' title='ลบ' class='da-tooltip-sw link' src='".base_url().$this->config->item("icon_color")."bin_closed.png'  />";
															echo "<button onclick='operator(\"deleteqt\",{sqtmdtId:$rqt->sqtmdt_id,mdtId:$rsmdt->smdt_mdt_id});' title='ลบ' class='btn btn-danger ti ti-close'></button>";
														}else{
															//echo "<img class='da-tooltip-sw dont' src='".base_url().$this->config->item("amis_image")."bin_dark.png' />";
															echo "<button class='btn btn-danger ti ti-close' title='ลบ' disabled style='cursor: not-allowed;'></button>";
														}

														echo "</center></td></tr>";
													}
												}else{
													echo "<tr style='background-color:white;'><td colspan='3' class='text-right'>กรุณาเพิ่มคำถาม <i class='fa fa-hand-o-down'></i>&emsp;</td></tr>";
												}

											//แสดงรายการคำถาม

											echo "<tr ><td colspan='3'>";
											echo "<input type='button' onclick='operator(\"deletesmdt\",{smdtId:$rsmdt->smdt_id});' style='float:left;' title='ลบ' class='btn btn-danger' value='ลบส่วนย่อย'  $dis />";

											echo "<a class='fancy' href='".$path."/C_question/".(($rsmdt->smdt_mdt_id < 4)?"addCloseQuestion":"addOpenQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id'>";
												echo "<input type='button' style='float:right;' title='เพิ่ม'  class='btn btn-primary' id='creQt".$rsmdt->smdt_id."' value='เพิ่มคำถาม'  $dis/></a>";
											echo "<a class='fancy' href='".$path."/c_sectionModelType/showSectionModelType/$rsmdt->smdt_sa_id/$cnfm/$smdtSeq/$rsmdt->smdt_id'>";
												echo "<input type='button' style='float:right;margin-right:1%;' title='แก้ไข' class='btn btn-warning' value='แก้ไขส่วนย่อย' $dis /></a>";
											echo "</td></tr>";
										}
									?>
									</table>

								<div class="panel-footer">
									<div class="row">
										<div class="col-sm-12">
											<input type="button" onclick="operator('deletesa',{saId:<?php echo $rsa->sa_id;?>});" title="ลบ" class="btn btn-danger" value="ลบส่วน" <?php echo $dis;?> />

											<a class="fancy" href="<?php echo $path."/c_sectionModelType/showSectionModelType/$rsa->sa_id/$cnfm/$smdtSeq";?>">
											<input type="button" title="เพิ่ม" class="btn btn-primary" id="creSmdt<?php echo $rsa->sa_id;?>"value="เพิ่มส่วนย่อย" <?php echo $dis;?> style="float: right;"/></a>

											<a class="fancy" href="<?php echo site_url()."/".$this->config->item('amis_path')."/C_sectionAll/showSectionAll/$af->af_id/$cnfm/$saSeq/$rsa->sa_id";?>">
											<input type="button" title="แก้ไข" class="btn btn-warning" value="แก้ไขส่วน" style="margin-right:1%;float: right;" /></a>
										</div>
									</div>
								</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php $npanel++;
				}
			?>

			<div class="panel-footer">
				<div class="row">
					<div class="col-sm-12">
						<a href="<?php echo $path."/C_formAssess/showFormAssess";?>"><input type="button" class="btn btn-inverse" value="ย้อนกลับ"/></a>

						<a class="fancy" href="<?php echo site_url()."/".$this->config->item('amis_path')."/C_sectionAll/showSectionAll/".$af->af_id."/".$cnfm."/".$saSeq;?>">
							<input type="button" class="btn btn-primary" id="creSa" title="เพิ่ม" value="เพิ่มส่วน" <?php echo $dis;?> style="float: right;"/></a>
					</div>
				</div>
			</div>
		</div>
		<input type="hidden" name="runId" id="runId" value="0" />
	</div>
</div>



<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area
	<div id="da-content-area">
	<?php
		//foreach($af as $raf){
	?>
		<div class="col-sm-12">
            <div class="panel panel-default" data-widget='{"draggable": "false"}'>
               <div class="panel-heading">
                    <span class="da-panel-title">
						<img src="<?php echo base_url();?>images/icons/black/16/list.png" alt="" />
                        <b><?php echo $af->af_topic;?></b>
						<a title="ตัวอย่าง" class="da-tooltip-s link" href="<?php echo site_url()."/".$this->config->item("amis_path");?>Form_assess/showExAss/<?php echo $af->af_id;?>" style="float:right;" target="_blank">
							<img src='<?php echo base_url().$this->config->item('icon_color');?>magnifier.png' />
							แสดงตัวอย่าง
						</a>
                    </span>
                </div>

				<div class="panel-body">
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
							<div class="col-sm-12">
								<div class="da-panel collapsible">
									<div class="panel-heading">
										<span class="da-panel-title">
											<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
											<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
										</span>
									</div>

									<div class="panel-body">
										<div style="padding:1em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำอธิบาย</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($rsa->sa_explains);?></div>
										<table class="table table-bordered">
									<?php
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										foreach($smdt->result() as $rsmdt){
											$smdtSeq = $rsmdt->smdt_seq;
											echo "<tr><th style='text-align:center;width:85%;'>".$rsmdt->md_question_header." ( ".$rsmdt->mdt_name." )".(($rsmdt->smdt_formation==1)?"( ตาราง )":"( แนวนอน )")."</th>";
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

												echo "<a class='fancy' href='".$path."/C_question/".(($rsmdt->smdt_mdt_id == 4)?"addOpenQuestion":"addCloseQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id/$rqt->sqtmdt_id' style='margin-right:7%;'>";
													echo "<img class='da-tooltip-sw' title='แก้ไข' src='".base_url().$this->config->item("icon_color")."application_edit.png' /></a>";
												if($cnfm == 0){
													echo "<img onclick='operator(\"deleteqt\",{sqtmdtId:$rqt->sqtmdt_id,mdtId:$rsmdt->smdt_mdt_id});' title='ลบ' class='da-tooltip-sw link' src='".base_url().$this->config->item("icon_color")."bin_closed.png'  />";
												}else{
													echo "<img class='da-tooltip-sw dont' src='".base_url().$this->config->item("amp_image")."bin_dark.png' />";
												}

												echo "</center></td></tr>";
											}
											//แสดงรายการคำถาม

											echo "<tr ><td colspan='3'>";
											echo "<input type='button' onclick='operator(\"deletesmdt\",{smdtId:$rsmdt->smdt_id});' style='float:left;' title='ลบ' class='btn btn-danger' value='ลบส่วนย่อย'  $dis />";
											echo "<a class='fancy' href='".$path."/c_sectionModelType/showSectionModelType/$rsmdt->smdt_sa_id/$cnfm/$smdtSeq/$rsmdt->smdt_id'>";
												echo "<input type='button' style='float:left;margin-left:2%;' title='แก้ไข' class='btn btn-warning' value='แก้ไขส่วนย่อย' $dis /></a>";

											echo "<a class='fancy' href='".$path."/C_question/".(($rsmdt->smdt_mdt_id < 4)?"addCloseQuestion":"addOpenQuestion")."/$cnfm/$rsmdt->smdt_sa_id/$rsmdt->smdt_id'>";
												echo "<input type='button' style='float:right;' title='เพิ่ม'  class='btn btn-primary' id='creQt".$rsmdt->smdt_id."' value='เพิ่มคำถาม'  $dis/></a>";
											echo "</td></tr>";
										}
									?>
										</table>
									</div>
									<div class="panel-footer">
										<div class="row">
											<div class="col-sm-12">
												<input type="button" onclick="operator('deletesa',{saId:<?php echo $rsa->sa_id;?>});" title="ลบ" class="btn btn-danger" value="ลบส่วน" <?php echo $dis;?> />

												<a class="fancy" href="<?php echo site_url()."/".$this->config->item('amis_path')."Section_all/showSectionAll/$af->af_id/$cnfm/$saSeq/$rsa->sa_id";?>">
												<input type="button" title="แก้ไข" class="btn btn-warning" value="แก้ไขส่วน" style="margin-left:2%;" /></a>

												<a class="fancy" href="<?php echo $path."/c_sectionModelType/showSectionModelType/$rsa->sa_id/$cnfm/$smdtSeq";?>">
												<input type="button" title="เพิ่ม" class="btn btn-primary" id="creSmdt<?php echo $rsa->sa_id;?>"value="เพิ่มส่วนย่อย" <?php echo $dis;?> /></a>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php
							}
						?>
						</div>
					</form>
				</div>
				<div class="panel-footer">
					<div class="row">
						<div class="col-sm-12">
							<a href="<?php echo $path."Form_assess/showFormAssess";?>"><input type="button" class="btn btn-inverse" value="ย้อนกลับ"/></a>

							<a class="fancy" href="<?php echo site_url()."/".$this->config->item('amis_path')."/Section_all/showSectionAll/".$af->af_id."/".$cnfm."/".$saSeq;?>">
								<input type="button" class="btn btn-primary" id="creSa" title="เพิ่ม" value="เพิ่มส่วน" <?php echo $dis;?> /></a>
						</div>
					</div>
				</div>

			</div>
		</div>
	<?php
		//}
	?>
	<input type="hidden" name="runId" id="runId" value="0" />
	</div>
</div>-->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/form-xeditable/bootstrap3-editable/js/bootstrap-editable.js"></script>

<script type="text/javascript">
	$(".fancy").fancybox({
	height 				: "90%",
	width				: '100%',
	padding				: '0',
	autoSize			: false,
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
});
	var find = "<?php echo $find;?>";
	$("#"+find).addClass("find");
	$(function() {
		$('tbody>tr').hover(function() {
			$(this).find('.child').css('text-decoration','underline');
		}, function() {
			$(this).find('.child').css('text-decoration','');
		});

		$.fn.editableform.buttons =
    	'<button type="submit" class="btn btn-primary editable-submit btn-sm"><i class="ti ti-check"></i></button>' +
    	'<button type="button" class="btn editable-cancel btn-sm"><i class="ti ti-close"></i></button>';
    $('.inline-username').editable({
    	url: '<?php echo base_url();?>index.php/ams/AMP2/C_formAssess/editWeight',
	    type: 'number',
      step: 'any',
	    pk: $(this).data('pk'),
      name: $(this).data('mdtype'),
	    mode: 'inline',
	    success: function(response, newValue) {
        if(response.status == 'error'){
        	return response.msg; //msg will be shown in editable form
        }
        var res = JSON.parse(response);
        console.log(res);
        if(res.status_send){
        	new PNotify({
						title: 'สำเร็จ',
						text: 'บันทึกสำเร็จ',
						type: 'success',
						icon: 'ti ti-check',
						styling: 'fontawesome'
					});
        }else{
        	new PNotify({
						title: 'พบข้อผิดพลาด',
						text: 'บันทึกไม่สำเร็จ',
						type: 'error',
						icon: 'ti ti-close',
						styling: 'fontawesome'
					});
        }

    	},
      validate: function(value) {
      var self = $(this);
      var level = $(this).data('level');
      var section = $(this).data('section');
      var parent = $(this).data('parent');
      var max = (level<=1) ? $('#section_'+section).val(): parseFloat($('*[data-pk="'+parent+'"]').html());
      if($.trim(value) == '') return 'This field is required';
      var temp  = parseFloat(value);
      console.log(temp);
      if(temp <= 0.00 && temp >= 100.00) {
      	new PNotify({
					title: 'พบข้อผิดพลาด',
					text: 'กรุณาใส่ตัวเลข',
					type: 'error',
					icon: 'ti ti-close',
					styling: 'fontawesome'
				});
      	return ' ';
      }
      var counter = 0;
      $('*[data-section="'+section+'"]').each(function(index, el) {
      	if(!$(el).is(self)){
      		if($(el).data('level')==level){
	          counter += parseFloat($(el).html());
	        }
      	}
      });
      console.log('Counter:'+(counter+temp)+'-MAX:'+max);
      if(counter+temp > max){
      	new PNotify({
					title: 'พบข้อผิดพลาด',
					text: 'ไม่สามารถใส่น้ำหนักเกิน '+(max-counter).toFixed(2),
					type: 'error',
					icon: 'ti ti-close',
					styling: 'fontawesome'
				});
      	return ' ';
      }
     }
   	});
	});
</script>
