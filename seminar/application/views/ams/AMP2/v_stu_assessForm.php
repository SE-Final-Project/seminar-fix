<?php 
	//$dis = ($cnfm == 1)?'disabled="disabled"':' ';
	$path = site_url().$this->config->item("amp_path");
?>
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<script type="text/javascript">
	function sendForm(url,data,action){
		var input = "";
		$.each(data, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url+"' id='hideForm' method='"+action+"' style='display:none;'>"+input+"</form>";
		$("body").append(form);
		$("#hideForm").submit();
	}
	function sendPost(url,data){
		return $.post(url, data);
	}
	function operator(button,data){
		switch(button){
			case "deletesmdt" : 
				if(confirm("ยืนยันการลบใช่หรือไม่?")){	
				var url = "<?php echo $path."c_sectionModelType/delete_sectionModelType";?>";
					sendPost(url,{smdtId:data.smdtId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deletesa" : 
				if(confirm("ยืนยันการลบใช่หรือไม่?")){	
				var url = "<?php echo $path."c_sectionAll/delete_sectionAll";?>";
					sendPost(url,{saId:data.saId}).success(function (data){
						data = $.parseJSON(data);
						if(data.status)
							window.location.reload();
					});
				}
			break;
			case "deleteqt" : 
				if(confirm("ยืนยันการลบใช่หรือไม่?")){	
				var url = "<?php echo $path."c_question/delete_question";?>";
					sendPost(url,{saId:data.saId}).success(function (data){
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
<script type="text/javascript">
	$(document).ready(function() {
		$('td.radio').click(
		    function() {
		        $('input[type=radio]',this).attr('checked','checked');
		        //alert("a");
		    }
		);
	});

	$(document).ready(function() {
		
		$('td.checkbox').click(
		    function(e) {
		        //$('input[type=Checkbox]',this).attr('checked','checked');
		        console.log(e);
		        if( e.target != this ) 
       			return;
		        //console.log($(this).find(".checks:first").attr('checked'));
		        if($('input[type=Checkbox]',this).attr('checked') == 'checked'){
		        	//alert("aa");
		        	$('input[type=Checkbox]',this).attr('checked',false);
		        }else{
		        	$('input[type=Checkbox]',this).attr('checked',true);
		        }
		    
		    }
		);
	});

	$(document).ready(function() {
		
		$('span.checkboxS2').click(
		    function(e) {
		        //$('input[type=Checkbox]',this).attr('checked','checked');
		        console.log(e);
		        if( e.target != this ) 
       			return;
		        //console.log($(this).find(".checks:first").attr('checked'));
		        if($('input[type=Checkbox]',this).attr('checked') == 'checked'){
		        	//alert("aa");
		        	$('input[type=Checkbox]',this).attr('checked',false);
		        }else{
		        	$('input[type=Checkbox]',this).attr('checked',true);
		        }
		    
		    }
		);
	});
</script>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">
	<?php 
		
		//foreach($af as $raf){
	?>
		<div class="grid_4">
            <div class="da-panel">

            	<?php echo form_open($this->config->item("amp_path")."c_stu_list/submitAssess", array("name" => "myform", "id" => "myform", "class" => "da-form"));?>
            		<?php if($flag == 5){ ?>
            					<input type="hidden" name="flag" 				value="<?php echo $flag; ?>" />
            					<input type="hidden" name="asr_dfp_id" 			value="<?php echo $dfp_id; ?>" />
								<input type="hidden" name="asr_cur_id" 			value="<?php echo $curId; ?>" />
								<input type="hidden" name="asr_co_id"  			value="<?php echo $coId; ?>" />
								<input type="hidden" name="asr_crs_id"  		value="<?php echo $crsId; ?>" />
								<input type="hidden" name="asr_std_id"  		value="<?php echo $stdId; ?>" />

								<input type="hidden" name="asr_tt_id"  			value="" />
								<input type="hidden" name="asr_prs_id"  		value="" />
								<input type="hidden" name="asr_ssm_sy_id" 		value="" />
								<input type="hidden" name="asr_mep_id"  		value="" />
								<input type="hidden" name="asr_sep_id"  		value="" />
								<input type="hidden" name="asr_ag_id"  			value="" />
								
            		<?php }else if($flag == 0){?>
            					<input type="hidden" name="flag" 				value="<?php echo $flag; ?>" />
            					<input type="hidden" name="asr_dfp_id" 			value="<?php echo $dfp_id; ?>" />
								<input type="hidden" name="asr_cur_id" 			value="<?php echo $curId; ?>" />
								<input type="hidden" name="asr_co_id"  			value="<?php echo $coId; ?>" />
								<input type="hidden" name="asr_crs_id"  		value="<?php echo $crsId; ?>" />
								<input type="hidden" name="asr_std_id"  		value="<?php echo $stdId; ?>" />

								<input type="hidden" name="asr_tt_id"  			value="" />
								<input type="hidden" name="asr_prs_id"  		value="<?php echo $prsId; ?>" />
								<input type="hidden" name="asr_ssm_sy_id" 		value="" />
								<input type="hidden" name="asr_mep_id"  		value="" />
								<input type="hidden" name="asr_sep_id"  		value="" />
								<input type="hidden" name="asr_ag_id"  			value="" />
            		<?php }else{
						
						?>
					
            					<input type="hidden" name="flag" 				value="<?php echo $flag; ?>" />
				         		<input type="hidden" name="asr_dfp_id" 			value="<?php foreach($data->result() as $row){ echo $row->ag_dfp_id; }?>" />
								<input type="hidden" name="asr_cur_id" 			value="<?php foreach($data->result() as $row){ echo $row->ag_cur_id; }?>" />
								<input type="hidden" name="asr_co_id"  			value="<?php foreach($data->result() as $row){ echo $row->ag_co_id; }?>" />
								<input type="hidden" name="asr_tt_id"  			value="<?php foreach($data->result() as $row){ echo $row->ag_tt_id; }?>" />
								<input type="hidden" name="asr_prs_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_prs_id; }?>" />
								<input type="hidden" name="asr_ssm_sy_id" 		value="<?php foreach($data->result() as $row){ echo $row->ag_ssm_sy_id; }?>" />
								<input type="hidden" name="asr_mep_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_mep_id; }?>" />
								<input type="hidden" name="asr_sep_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_sep_id; }?>" />
								<br/>
								<input type="hidden" name="asr_std_id"  		value="<?php foreach($data->result() as $row){ echo $row->ma_id; }?>" />
								<input type="hidden" name="asr_ag_id"  			value="<?php foreach($data->result() as $row){ echo $row->ag_id; }?>" />
								<input type="hidden" name="asr_crs_id"  		value="<?php foreach($data->result() as $row){ echo $row->ag_crs_id; }?>" />
					<?php 
					
					} ?>
            	

                <div class="da-panel-header">
                    <span class="da-panel-title">
						<img src="<?php echo base_url();?>images/icons/black/16/pencil.png" alt="" />
                        <b><?php echo $af->af_topic;?></b>
                    </span>
                </div>
				
				<div class="da-panel-content">
					<div style="padding:1em 0em 0em 2em;"><b><?php echo trim($af->af_detail);?></b></div><br/>
					<span style="padding:2em 0em 0em 2em;color:red;"><b><u><i>คำชี้แจง</i></u></b></span><?php echo str_repeat("&nbsp;",3).trim($af->af_explains);?>
						<div class="da-form-row">
						<?php 
							$numOfSec = 0;
							$nSa=0;
							$saSeq = 0;
							foreach($sa as $rsa){
							$saSeq = $rsa->sa_seq;
						?>
							<div class="grid_4">
								<div class="da-panel collapsible">
									<div class="da-panel-header">
										<span class="da-panel-title">
											<img src="<?php echo base_url(); ?>images/icons/color/application_view_list.png" alt="" />
											<b><?php echo $af->ts_name." ".++$nSa." ".$rsa->sa_topic;?></b>
										</span>
									</div>
									
									<div class="da-panel-content">
										<br/>
											<?php 
												$this->smdt->smdt_sa_id = $rsa->sa_id;
												$smdt = $this->smdt->qrySmdtBySa();
												//ค้นหาส่วนย่อยแต่ทั้งหมด
												$smdtSeq = 0;

												$numSubOfSec = 0;

												
												foreach($smdt->result() as $rsmdt){
													if($rsmdt->smdt_formation == 1){
														//echo "แนวตั้ง";
														$modelQt = "";
														switch($rsmdt->smdt_mdt_id){
															case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
																$numSrb = 0;
																$srbTh =  "";
																foreach($scoring->result() as $row){
																	if($rsmdt->smdt_ss_id == $row->ss_id){
																		if($rsmdt->smdt_id == $row->smdt_id){
																			$numSrb++;
																			$srbTh .= "<th style='text-align:center;width:10%;text-overflow:ellipsis;'>".$row->srb_name."</th>";
																		}
																	}
																}	

																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";
																
																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																echo "<tr style='background-color:#CACACA;' ><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header.""."</th>";
																
																/*foreach($scoring->result() as $row){
																	if($rsmdt->smdt_ss_id == $row->ss_id){
																		if($rsmdt->smdt_id == $row->smdt_id){
																			echo "<th style='text-align:center;' width='10%'>".$row->srb_name."</th>";
																		}
																	}
																}	
																echo "</tr>";*/
																echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
																echo $srbTh."</thead>";
																$modelQt = $this->sro;
															break;
															case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
																//echo "<input type='text' value='".$rsmdt->mdt_id."typeSub_".$numSubOfSec."' name='"."typeSub_".$numSubOfSec."'/>";
																$numSrb = 0;
																$srbTh =  "";
																foreach($scoring->result() as $row){
																	if($rsmdt->smdt_ss_id == $row->ss_id){
																		if($rsmdt->smdt_id == $row->smdt_id){
																			$numSrb++;
																			$srbTh .= "<th style='text-align:center;width:10%;text-overflow:ellipsis;'>".$row->srb_name."</th>";
																		}
																	}
																}
																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";

																echo "<tr style='background-color:#CACACA;'><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header.""."</th>";
																echo "<th style='text-align:center;' colspan='".$numSrb."'>".$rsmdt->md_rubric_header."</th></tr>";
																echo $srbTh."</thead>";
																/*foreach($scoring->result() as $row){
																	if($rsmdt->smdt_ss_id == $row->ss_id){
																		if($rsmdt->smdt_id == $row->smdt_id){
																			echo "<th style='text-align:center;' width='10%'>".$row->srb_name."</th>";
																		}
																	}
																}	
																echo "</tr>";*/
																$modelQt = $this->scb;
															break;
															case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
																//echo "<input type='text' value='".$rsmdt->mdt_id."typeSub_".$numSubOfSec."' name='"."typeSub_".$numSubOfSec."'/>";
																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																echo "<tr style='background-color:#CACACA;'><th style='text-align:center;' rowspan='2'>".$rsmdt->md_question_header.""."</th>";
																echo "<th style='text-align:center;'>".$rsmdt->md_rubric_header.""."</th>";
																echo "</tr>";
																echo "<th style='text-align:center' width='10%' id='rangeH' ></th>";
																
																$modelQt = $this->srn;
															break;
															/*default : //ตั้งค่าพื้นฐานไว้ที่ Radio
																echo "<input type='text' value='".$rsmdt->mdt_id."' name='"."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																echo "<tr style='background-color:#CACACA;'><th style='text-align:center;'>".$rsmdt->md_question_header.$rsmdt->mdt_id.""."</th></tr>";
																$modelQt = $this->sro;
															break;*/
														}
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$qt = $modelQt->qryQtBySmdt();
														$qt = sortQuestion($qt->result());//เรียงคำถามใหม่
														
														
														//แสดงรายการคำถาม
														$numQtOfSub = 0; 
														foreach($qt as $kqt=>$rqt){
															if($rsmdt->mdt_id == 1){

																$colspan = 0;
																foreach($scoring->result() as $row){
																		if($rsmdt->smdt_ss_id == $row->ss_id){
																			if($rsmdt->smdt_id == $row->smdt_id){
																				$colspan++;
																			}
																		}
																		
																}
																echo "<tr style='background-color:white;'>";
																if($rqt->sqtmdt_ss_id == null){
																	
																	echo "<td style='border-right-color:white' > ";
																	//echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	//echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>"."sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub." ".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";

																	echo "<td colspan='".$colspan."' ></td>";

																	echo "</tr>";
																	$numQtOfSub++;

																}else{ // ข้อที่สามารถเลือกคะแนนได้ คือ ข้อที่ไม่มีลูกต่อๆ
																	
																	echo "<td>";
																	//echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>"."sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub." ".$rqt->sqtmdt_id." ".$rqt->smdt_id." ".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";
																	
																	foreach($scoring->result() as $row){
																		if($rsmdt->smdt_ss_id == $row->ss_id){
																			if($rsmdt->smdt_id == $row->smdt_id){
																				echo "<td style='text-align:center;' class='radio' >";

																				echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																				echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																				echo "<input type='radio' value='".$row->srb_score."' 	name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' required />";

																				echo "</td>";
																			}
																		}
																		
																	}
																	//echo $a;
																	echo "</tr>";
																	$numQtOfSub++;
																}
																
															}else if($rsmdt->mdt_id == 2){
																$colspan = 0;
																foreach($scoring->result() as $row){
																		if($rsmdt->smdt_ss_id == $row->ss_id){
																			if($rsmdt->smdt_id == $row->smdt_id){
																				$colspan++;
																			}
																		}
																		
																}

																echo "<tr style='background-color:white;'>";
																if($rqt->sqtmdt_ss_id == null){
																	
																	echo "<td style='border-right-color:white' > ";
																	//echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>"."sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub." ".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";

																	echo "<td colspan='".$colspan."' ></td>";

																	echo "</tr>";
																	$numQtOfSub++;
																}else{
																	echo "<td>";
																	//echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>"."sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub." ".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";
																	foreach($scoring->result() as $row){
																		if($rsmdt->smdt_ss_id == $row->ss_id){
																			if($rsmdt->smdt_id == $row->smdt_id){
																				echo "<td style='text-align:center;' class='checkbox'  >";

																				echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																				echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																				echo "<input type='Checkbox' class='checks' value='".$row->srb_score."' 	name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."[]'  />";

																				//echo "<input type='Checkbox' />";
																				echo "</td>";
																				//$a++;
																			}
																		}
																		
																	}
																	echo "</tr>";
																	$numQtOfSub++;
																}
																
															}else if($rsmdt->mdt_id == 3){
																echo "<tr style='background-color:white;'>";
																if($rqt->sqtmdt_ss_id == null){
																	
																	echo "<td style='border-right-color:white' > ";	
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";
																	echo "<td></td>";
																	echo "</tr>";
																	$numQtOfSub++;
																}else{
																	echo "<tr style='background-color:white;'><td>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";

																	$max = 0;
																	$min = 0;
																	foreach($rubric->result() as $row){
																		if($rsmdt->smdt_rb_id == $row->rb_id){
																			if($rsmdt->smdt_id == $row->smdt_id){
																				$max = $row->rb_max;
																				$min = $row->rb_min;
																				break;
																			}
																		}
																	}	

																	echo "<td >";

																	echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																	echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																	echo "<input type='number' class='rangeQ' name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' style='width:90%; height:120%' max='".$max."' min='".$min."' step='0.01' required />";

																	//echo "<input type='number' class='rangeQ' style='width:90%; height:120%' max='".$max."' min='".$min."' />";
																	
																	echo "</td>";
																	echo "</tr>";
																	$numQtOfSub++;

																}
															}
														}
														//echo "</tr>";
														echo "</table>";
														echo "</center>";

														echo "<br/>";echo "<br/>";echo "<br/>";
														echo "<input type='hidden' value='ส่วนหลักที่ ".$numOfSec." ส่วนย่อยที่ ".$numSubOfSec." จำนวนข้อ ".$numQtOfSub."' />";
														echo "<input type='hidden' value='".$numQtOfSub."' name='sec_".$numOfSec."sub_".$numSubOfSec."' />";

														//แสดงรายการคำถาม
													}else if($rsmdt->smdt_formation == 2){
														//echo "แนวนอน";
														$modelQt = "";
														switch($rsmdt->smdt_mdt_id){
															case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
																//echo "<input type='text' value='".$rsmdt->mdt_id." typeSub_".$numSubOfSec."' name='"."typeSub_".$numSubOfSec."'/>";
																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																
																echo "<tr style='background-color:#CACACA;'><th style='text-align:center;'>".$rsmdt->md_question_header.""."</th>";
																
																echo "</tr>";
																$modelQt = $this->sro;
															break;
															case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
																//echo "<input type='text' value='".$rsmdt->mdt_id."typeSub_".$numSubOfSec."' name='"."typeSub_".$numSubOfSec."'/>";
																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																echo "<tr style='background-color:#CACACA;'><th >".$rsmdt->md_question_header.""."</th>";

																echo "</tr>";
																$modelQt = $this->scb;
															break;
															case 4 : //4 คือคำถาม ปลายเปิด-ระบุข้อความ ชนิด Text
																//echo "<input type='text' value='".$rsmdt->mdt_id."typeSub_".$numSubOfSec."' name='"."typeSub_".$numSubOfSec."'/>";
																echo "<input type='hidden' value='".$rsmdt->mdt_id."' name='sec_".$numOfSec."sub_".$numSubOfSec."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																$modelQt = $this->stxt;
															break;
															/*default : //ตั้งค่าพื้นฐานไว้ที่ Radio
																echo "<input type='text' value='".$rsmdt->mdt_id."' name='"."typeSub_".$numSubOfSec."'/>";

																echo "<center>";
																echo "<table class='da-table' style='border-top:1px solid #cacaca; width:95%'";
																echo "<tr style='background-color:#CACACA;'><th style='text-align:center;'>".$rsmdt->md_question_header.$rsmdt->mdt_id.""."</th></tr>";
																$modelQt = $this->sro;
															break;*/
														}	
														$modelQt->sqtmdt_smdt_id = $rsmdt->smdt_id;
														$qt = $modelQt->qryQtBySmdt();
														$qt = sortQuestion($qt->result());//เรียงคำถามใหม่

														$numQtOfSub = 0; 
														//แสดงรายการคำถาม
														foreach($qt as $kqt=>$rqt){
															if($rsmdt->mdt_id == 1){
																
																echo "<tr style='background-color:white;' style='border:1px solid white'>";
																if($rqt->sqtmdt_ss_id == null){
																	
																	echo "<td style='border:1px solid white'>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";
																	echo "</tr>";
																	$numQtOfSub++;
																}else{
																	echo "<td style='border:1px solid white'>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																	echo "</td>";
																	echo "</tr>";
																	echo "<tr style='background-color:white; '>";
																	echo "<td >";
																	echo "<div style='width:90%; margin-left:5em;'>";
																		foreach($scoring->result() as $row){
																			if($rsmdt->smdt_ss_id == $row->ss_id){
																				if($rsmdt->smdt_id == $row->smdt_id){
																					//echo "<input type='radio' style='padding-left:15em; margin-left:5em;' name='' />";
																					echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																					echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																					echo "<input type='radio' value='".$row->srb_score."' 	name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' required />";

																					echo $row->srb_name." ".$row->srb_score;

																				}
																			}
																		}
																	echo "</div>";
																	echo "</td>";
																	echo "</tr>";
																	$numQtOfSub++;
																}
															}else if($rsmdt->mdt_id == 2){
																echo "<tr style='background-color:white;' style='border:1px solid white'>";
																if($rqt->sqtmdt_ss_id == null){
																
																	echo "<td style='border:1px solid white'>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";	
																	echo "</td>";
																	echo "</tr>";
																	$numQtOfSub++;
																}else{
																	echo "<td style='border:1px solid white'>";
																	echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";	
																	echo "</td>";
																	echo "</tr>";

																	echo "<tr style='background-color:white; '>";
																	echo "<td >";
												
																	echo "<div style='width:90%; margin-left:5em;'>";
																		foreach($scoring->result() as $row){
																			if($rsmdt->smdt_ss_id == $row->ss_id){
																				if($rsmdt->smdt_id == $row->smdt_id){
																					echo "<span class='checkboxS2' >";
																					echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																					echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																					echo "<input type='Checkbox' value='".$row->srb_name."' 	name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."[]'  />";

																					//echo "<input type='Checkbox' style='padding-left:15em; margin-left:5em;' />";
																					echo $row->srb_name;
																					echo "</span>";

																				}
																			}
																		}	
																	echo "</div>";
																	echo "</td>";
																	echo "</tr>";
																	$numQtOfSub++;

																}
																//echo "<input type='text' value='Checkbox ".$numQtOfSub."' />";

															}else if($rsmdt->mdt_id == 4){
																echo "<tr style='background-color:white;'><td>";
																echo "<div style='float:right;width:".(98-($rqt->sqtmdt_level*2))."%;'>".$rqt->seq." ".$rqt->qt_detail."</div>";
																echo "</td></tr>";
																echo "<tr><td><center>";

																echo "<input type='hidden' value='".$rqt->sqtmdt_id."' name='sqtmdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																echo "<input type='hidden' value='".$rqt->smdt_id."' 	name='smdt_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";
																//echo "<input type='radio' value='".$row->srb_score."' 	name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' />";

																echo "<textarea name='score_".$numOfSec."_".$numSubOfSec."_".$numQtOfSub."' style='min-width:95%; min-height: 100px; max-width:95%; max-height:500px'  ></textarea>";
																

																echo "</center></td></tr>";
																$numQtOfSub++;
															}
														}
														echo "</table>";
														echo "</center>";
														echo "<br/>";echo "<br/>";echo "<br/>";
														echo "<input type='hidden' value='ส่วนหลักที่ ".$numOfSec." ส่วนย่อยที่ ".$numSubOfSec." จำนวนข้อ ".$numQtOfSub."' />";
														echo "<input type='hidden' value='".$numQtOfSub."' name='sec_".$numOfSec."sub_".$numSubOfSec."' />";

													}

													

												$numSubOfSec++;	
												}



											?>
											<input type="hidden" value="จำนวนส่วนย่อย = <?php echo $numSubOfSec;?>" />
											<input type="hidden" value="<?php echo $numSubOfSec;?>" name="numSubOfSec_<?php echo $numOfSec;?>"/>
									
									<!--	</table>-->
											<script>
												function tdHeadRange(max, min){
													document.getElementById('rangeH').innerHTML = min+" - "+max;
												}
												tdHeadRange(<?php echo $max; ?>,<?php echo $min; ?>);
											</script>
											<!--
											<script>
												$(document).ready(function(){
												    $(".rangeQ").keydown(function(){
												    });
												    $(".rangeQ").keyup(function(){
												        var rangeQ = $(".rangeQ").val();
												        var min = <?php echo $min; ?>;
												        var max = <?php echo $max; ?>;
												        if(rangeQ > max){
												          alert(rangeQ+"ค่าสูงเกินช่วงที่กำหนดไว้ โปรดใส่ค่าใหม่อีกครั้ง");
												          $(".rangeQ").val('');
												        }else if(rangeQ < min){
												          alert(rangeQ+"ค่าต่ำเกินช่วงที่กำหนดไว้ โปรดใส่ค่าใหม่อีกครั้ง");
												          $(".rangeQ").val('');
												        }
												    });
												});
											</script>-->
									</div>
								</div>
							</div>
						<?php 
							$numOfSec++;
							}
						?>
						<input type="hidden" value="จำนวนส่วน = <?php echo $numOfSec;?>"  />
						<input type="hidden" value="<?php echo $numOfSec;?>" name="numOfSec" />
						</div>
						<div class="da-panel-content" >
							<div class="da-button-row">
								<input type="submit" id="btnSubmit" name="btnSubmit" value="บันทึก" onclick="return confirm('ยืนยันการบันทึก');"  class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก" />
							</div>
	                   	</div>		
					<!--</form>	-->
					<?php echo form_close();?>
				</div>
				
			</div>
		</div>
	<?php 
		//} 
	?>
	<input type="hidden" name="runId" id="runId" value="0" />
	</div>
</div>

<script type="text/javascript">
	$(".fancy").fancybox({
		height 				: '100%',
		width				: '90%',
		transitionIn		: 'none',
		transitionOut		: 'none',
		type				: 'iframe',
		onClosed			:  function(){
			//window.location.reload();
		}
	});
</script>

