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
.textarea{
	form-control fullscreen;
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
.fixed {
  position: fixed;
  top:0; left:0;
  width: 100%; 
  }
.fixed {
  z-index: 10;
}
</style>
<script>

  
$(function() {
	var myArr=["minimal","flat","square"];
	var aCol=['red','green']

	for (var i = 0; i < myArr.length; ++i) {
		for (var j = 0; j < aCol.length; ++j) {
			// $('.icheck-minimal .blue.icheck input').iCheck({checkboxClass: 'icheckbox_minimal-blue',radioClass: 'iradio_minimal-blue'});
			$('.icheck-' + myArr[i] + ' .' + aCol[j] + '.icheck input').iCheck({checkboxClass: 'icheckbox_' + myArr[i] + '-' + aCol[j],radioClass: 'iradio_' + myArr[i] + '-' + aCol[j]});
		}
	}
	
});
$(document).ready(function() {
$(window).scroll(function(){
  var sticky = $('.sticky'),
      scroll = $(window).scrollTop();

  if (scroll >= 100) sticky.addClass('fixed');
  else sticky.removeClass('fixed');
});
}); 
 $(window).on("beforeunload", function() {
 	alert("b4");
            return "Are you sure? You didn't finish the form!";
        });
        
        $(document).ready(function() {
            $("#myForm").on("submit", function(e) {
            	alert("asdasd");
                //check form to make sure it is kosher
                //remove the ev
                $(window).off("beforeunload");
                return true;
           });
        });

</script>
<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
	<section>
			<div class="panel panel-teal sticky" data-widget='{"draggable": "false"}'>
					<div class="panel-heading ">	
					<h3><b  style="font-size: 130%; color: #ffffff;"><?php echo $idname." ".$name;?>&nbsp &nbsp &nbsp &nbsp<?php if($afId == 127){}else{if($index==NULL){}else{echo " INDEX :"." ".$index;}}?> </b></h3>	
					</div>
					<div class="panel-heading ">
					<?php if($afId == 127){} else{ if($title == NULL || $title > 0){ ?>
					
					<?php } else{ ?>
					<h4><b  style="font-size: 130%; color: #ffffff;"><?php echo "ชื่อบทความ : "." ".$title;?></b></h4>
					<?php }  }?>
					</div>
			</div>
	</section>	
<div class="row"> 


		<div class="panel panel-teal>
	
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
						<h4><b  style="font-size: 130%; color: #ffffff;"><?php echo $af->af_topic;?></b></h4>
				</div>
				
				<div class="panel-body" style=" border: 1px solid #fafafa;">
			<form class="da-form" id = "myForm" action = "<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path")."Pramern/save_score";?>" method="POST">
			
					<div style="padding:1em 2em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
					<!--<div style="padding:0em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?></div>-->
					
						<div class="da-form-row" style="padding:0px;margin:0px;">
							<input type="hidden" name="afId" id="afId" value="<?php echo $af->af_id;?>" cnfm="<?php echo $cnfm;?>" />
						<?php 
							$j = 0;
							$nSa = 0;
							$num = 0;
							$score = array();
							$sa_tp_id = array();
							
							foreach($sa as $rsa){
							array_push($sa_tp_id, $rsa->sa_id);
						?>
						<div class="row"> 
		<div class="col-xs-12" >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading" style="background-color:#ffc107;">
						<input type="hidden" name="sa_tp_id<?php echo $num;?>" value="<?php echo $rsa->sa_id; ?>">
						<?php $num++;?>
						<strong  style="font-size: 130%;color: black; "><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;//." ".$rsa->sa_id;?><br/></strong></span>   	
				</div>
				<div class="panel-body" >
										<?php if($rsa->sa_explains !=NULL){ ?>
										
										<div style="padding:1em 2em 0em 2em;"><span style="color:red;"><b><u><i>คำอธิบาย</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($rsa->sa_explains);?></div>
										<?php } else {} ?>
									<?php 
										
										
										$this->smdt->smdt_sa_id = $rsa->sa_id;
										$smdt = $this->smdt->qrySmdtBySa();
										//ค้นหาส่วนย่อยแต่ทั้งหมด
										$smdtSeq = 0;
										$up = 0;
										foreach($smdt->result() as $rsmdt){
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
											
											echo "<table class='table table-striped table-bordered'>";
		/********* ถ้าแสดงผลรูปแบบแนวตาราง**********/			if($rsmdt->smdt_formation == 1){
												$numSrb = 0;
												$srbTh = $srbTd = "";
												
												switch($rsmdt->smdt_mdt_id){
													case 1 : 
														echo "<thead><tr class='info'><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header."</th>";
														$srbTh = "<tr class='info'>";
															foreach($ss as $kss=>$rss){
																if($rss->smdt_id == $rsmdt->smdt_id){
																	++$numSrb;
																	$srbTh .= "<th style='text-align:center;width:10%;text-overflow:ellipsis;'>".$rss->srb_name."</th>";
																}
															}
														$srbTh .= "</tr>";
														
														echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
														echo $srbTh."</thead>";
														$num_row = 0;
														foreach($ss as $kss=>$rss){
															// if($rss->smdt_id == $rsmdt->smdt_id){
																// $srbTd .= "<td style='text-align:center;'>";
																// $srbTd .= "<input type='radio' name='radio". $num_row ."' />";
																// $srbTd .= "</td>";
																// unset($ss[$kss]);
															// } 
															if($rss->smdt_id == $rsmdt->smdt_id){
																array_push($score, $rss->srb_score);
																$num_row++;
																unset($ss[$kss]);
															}
														}
														
													break;
													default : break;
													
												}
												echo "<tbody>";
												//แสดงรายการคำถาม
												switch($rsmdt->smdt_mdt_id){
													case 1:
												foreach($qt as $kqt=>$rqt){
													echo "<tr style='background-color:white;'>";
													if(!is_null($rqt->sqtmdt_ss_id)){
														
														echo "<td><div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
														echo "</td>";
														$k = 5;
														for($i=0;$i<$num_row;$i++)
														{ 
															if(!is_null($adp[$j])){
																
																if($k == $adp[$j]){
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]' checked /></td>";
																}else{
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]'  /></td>";	
																}
															
															}else if(!is_null($pre[$j])){
																if($k == $pre[$j]){
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]' checked /></td>";
																}else{
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]'  /></td>";	
																}			
															}else if(!is_null($mc[$j])){
																if($k == $mc[$j]){
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]' checked /></td>";
																}else{
																	echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]'  /></td>";	
																}	
															}else{
																echo "<td class = 'clickchang' style='text-align:center;'><input type='radio' name='radio". $j ."' value='$score[$i]'  /></td>";
															}
															$k--;
														}
														$j++;
													}else{
														echo "<td style='border-right:none;'>";
														echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
														echo "</td>";
														echo "<td colspan='$numSrb' style='border-left:0px;'></td>";
													}
													echo "</tr>";
												}
												
												
												//แสดงรายการคำถาม
												echo "</tbody>";
												}
		/********* ถ้าแสดงผลรูปแบบแนวนอน**********/			}	
											if($rsa->sa_topic == "ข้อเสนอแนะ"){
												echo "<textarea name = 'comment' rows='4' cols='75' >";
												echo $comment_p;
												echo "</textarea>";
												
		
											}
											echo "</table>";
										}
									?>
									</div>
							</div>
								</div>
							</div>
						<?php 
							}
						?>
						</div>
						<!--<div class="da-button-row">
							<a href="<?php echo site_url().$this->config->item("amp_path")."c_formAssess/showFormAssess";?>">
							<input type="button" class="da-button left gray" value="ย้อนกลับ" class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อย้อนกลับ"/></a>
						</div>-->
						<div class="row">
						  <div class="col-md-1"></div>
							<div class="col-md-3">

								<button class="btn btn-block btn-default btn-lg" onclick="reset()">เคลียร์ข้อมูล</button>
								
							</div>
							<div class="col-md-4"></div>
							<div class="col-md-3">
								<input type="hidden" name="psId" value="<?php echo $psId; ?>">
								<input type="hidden" name="afId" value="<?php echo $afId; ?>">
								<input type="hidden" name="count" value="<?php echo $j; ?>">
								<input type="hidden" name="num" value="<?php echo $num; ?>">
								<button class="btn btn-block btn-success btn-lg" type="submit" value="บันทึก">บันทึก</button>
							  
							</div>
							<div class="col-md-1"></div>

						</div><br>
						
					</form>
				</div>
			</div>
		</div>
	<?php 
		//} 
	?>
	</div>

<script>



$( document ).ready(function() {
    $(".clickchang").click(function () {
   $(this).find('input:radio').attr('checked', true);
});
});
</script>
