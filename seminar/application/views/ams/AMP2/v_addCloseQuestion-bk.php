<!-- for amis -->
<!--script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script-->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/tipsy.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/AMP/tipsy.css" media="screen" />
<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/jquery-ui.min.css" media="screen" /> -->
<?php
	$dis = ($cnfm == 1)?"readonly='readonly'":" ";
	$path = site_url()."/".$this->config->item("amp_path");
?>
<script type="text/javascript">
	var cnfm = <?php echo $cnfm;?>;
	//var dis = <?php echo $dis;?>;

	var listQstn = new Array();
	$(function(){
		var data = <?php echo $listQuestion;?>;
		listQstn = $.map(data, function (item) { return {label:item.qt_detail,value:item.qt_detail,id:item.qt_id,neg:item.qt_negative}; });
	});

	$(document.body).on("click",".addQstn",function(){
		$("textarea").keyup(function (event, ui){
			var td = $(this).parent();
			var svalue = $(event.target).val();
			var check = false;
			$.each(listQstn, function(k, v){
				if(v.value.localeCompare(svalue) == 0){
					console.log(v.value+" "+svalue);
					if(v.neg == 1){
						td.find("input[type=checkbox]").prop("checked",true);
					}else{
						td.find("input[type=checkbox]").prop("checked",false);
					}

					td.find("input[type=checkbox]").prop("disabled",true);
					check = true;
					setData(event.target,v.id,'')
					return;
				}
			});
			if(!check){
				td.find("input[type=checkbox]").removeAttr("disabled");
				setData(event.target,0,svalue);
			}
		}).autocomplete({
			source : listQstn,
			search: function(event, ui) {
				//var sValue = $(event.target).val();
				var aSearch = new Array();
				$(listQstn).each(function(iIndex, sElement) {
					aSearch.push(sElement);
				});
				$(this).autocomplete('option', 'source', listQstn);
			},
			minLength:2,
			select: function( event, ui ){
				var td = $(this).parent();
				if(ui.item.neg == 1){
					td.find("input[type=checkbox]").prop("checked",true);
				}else{
					td.find("input[type=checkbox]").prop("checked",false);
				}
				td.find("input[type=hidden][id=neg]").val(ui.item.neg);
				td.find("input[type=checkbox]").prop("disabled",true);

				setData(event.target,ui.item.id,ui.item.value);
			},
			open: function(event, ui){
				$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
			},
			close: function(){
				$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
			}
		});
	});
	function setData(target,id,qstn){
		var td = $(target).parent();
		if(id){
			td.find("input[type=hidden][id=idqt]").val(id);
			td.find("input[type=hidden][id=qstn]").val('');
		}else{
			td.find("input[type=hidden][id=idqt]").val(0);
			td.find("input[type=hidden][id=qstn]").val(qstn);
		}
	}
	function btnsubmit(){
		$("div#dialog").dialog({resizable:false,draggable:false,open:function(){$(".ui-dialog-titlebar-close").hide()}});

	}
	function setCheckvalue(target){
		var neg = $(target).parent().find("input[type=hidden][id=neg]");
		if(neg.val() == 0)
			neg.val(1);
		else
			neg.val(0);
	}

	function add_closeQ(obj){
		var running = parseInt($("#runningId").val())+1;
		var obj = $(obj);
		var tr = obj.parentsUntil("tr").parent();

		var parent = tr.find("input[id=runId]").val();
		var lv = parseInt(tr.find("input[id=lv]").val());
		var width = 100-(lv*4);
		lv++;
if(lv < 8){
		var ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width:95%;'>";
//		ele += "<textarea style='min-width:"+width+"%;float:right;'></textarea>";
			ele += "<input type='hidden' name='runId"+lv+"[]' id='runId' value='"+running+"' />";
			ele += "<input type='hidden' name='idqt"+lv+"[]' id='idqt' value='0' />";
			ele += "<input type='hidden' name='qstn"+lv+"[]' id='qstn' value='' />";
			ele += "<input type='hidden' name='nsub"+lv+"[]' id='nsub' value='0' />";
			ele += "<input type='hidden' name='parent"+lv+"[]' id='parent' value='"+parent+"' />";
			ele += "<input type='hidden' name='lv"+lv+"[]' id='lv' value='"+lv+"' />";
			ele += "<input type='hidden' name='neg"+lv+"[]' id='neg' value='0' />";

			ele += "&nbsp;<input type='checkbox' onclick='setCheckvalue(this);' class='da-tooltip-sw' title='นิยามเชิงลบ' style='float:left;margin-top:10px;'/><div style='font-size:150%;margin-top:8px;float:left;'>&nbsp;นิยามเชิงลบ </div>";
		ele += "<div style='float:right;width:80%;'><input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' /><font style='margin-top:8px;float:right;'>น้ำหนัก </font></div>";

			ele += "<textarea style='min-width:"+width+"%;float:right;'></textarea>";
		ele += "</td><td><center>";

			ele += "<img class='link addQstn btn btn-primary' onclick='add_closeQ(this);' title='เพิ่มหัวข้อย่อย'  src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"add.png' /><br/><br/><br/>";
			ele += "<img class='link addQstn' onclick='delete_closeQ(this)' title='ลบ' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";

		ele += "</center></td></tr>";


		if(lv==1){
			$('#qstn_row').append(ele); //เพิ่มต่อท้าย
		}else{
			var i = 1;
			var obj2 = obj;
			var findSub = obj2.parentsUntil("tr").parent().attr("id");
			while($("#qstn_row").find("tr[parent="+findSub+"]").length > 0){
				findSub = $("tr[parent="+findSub+"]").last().attr("id");

				if(i==20) break;

				i++;
			}
			$("#"+findSub).after(ele);

		}
		var nsub = parseInt(obj.parentsUntil("tr").parent().find("input[id=nsub]").val());
		nsub++;
		obj.parentsUntil("tr").parent().find("input[id=nsub]").val(nsub)

		var i = $("#maxLv").val();
		while($("input[name='lv"+(++i)+"[]']").length > 0){
			$("#maxLv").val(i);
		}//find max level

		$("#runningId").val(parseInt(running));

		$(".link").tipsy({gravity:'s'});
}else{
	alert("สามารถเพิ่มคำถามได้เพียง 7 ระดับ!!");
}
	}
	function delete_closeQ(obj){
		var tr = $(obj).parentsUntil("tr").parent();
		if(tr.find("input[id=nsub]").val() == 0){
			var parentTr = tr.attr("parent");

			var nsub = parseInt($("#"+parentTr).find("input[id=nsub]").val());
			nsub--;
			$("#"+parentTr).find("input[id=nsub]").val(nsub);

			$(tr).remove();
			$(".tipsy").remove();

			for(var i=1;i<10;i++){
				if($("input[name='lv"+(i)+"[]']").length > 0){
					$("#maxLv").val(i);
				}
			}

		}else{
			alert("พบคำถามระดับต่ำกว่า!");
		}
	}
	function push_closeQ(v){
		//$.each(obj, function (k, v){
			var running = parseInt($("#runningId").val())+1;
			var parent = (k==0)?"":parseInt($("#qstn_row").children(0).find("input[id=runId]").val());
			var lv = v.sqtmdt_level;
			var width = 100-((v.sqtmdt_level-1)*4);
			var ele = "";
			// if(k==0){
				ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width:950%;'>";
					ele += "<input type='hidden' name='sqtmdtId' id='sqtmdtId' value='"+v.sqtmdt_id+"' />";
					ele += "<input type='hidden' name='editLv' id='editLv' value='"+lv+"' />";
					ele += "<input type='hidden' name='runId"+lv+"[]' id='runId' value='"+running+"' />";
					ele += "<input type='hidden' name='idqt"+lv+"[]' id='idqt' value='"+v.qt_id+"' />";
					ele += "<input type='hidden' name='qstn"+lv+"[]' id='qstn' value='' />";
					ele += "<input type='hidden' name='nsub"+lv+"[]' id='nsub' value='0' />";
					ele += "<input type='hidden' name='parent"+lv+"[]' id='parent' value='"+((v.sqtmdt_parent==null)?"":v.sqtmdt_parent)+"' />";
					ele += "<input type='hidden' name='lv"+lv+"[]' id='lv' value='"+lv+"' />";
					ele += "<input type='hidden' name='neg"+lv+"[]' id='neg' value='0' />";

					ele += "<input type='checkbox' "+((v.qt_negative==1)?" checked='checked' ":"")+" disabled='disabled' onclick='setCheckvalue(this);' class='da-tooltip-sw' title='นิยามเชิงลบ' style='float:left;margin-top:10px;'/><div style='margin-top:8px;float:left;'>นิยามเชิงลบ </div>";
				ele += "<div style='float:right;width:80%;'><input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' "+"<?php echo $dis;?>"+" /><font style='margin-top:8px;float:right;'>น้ำหนัก </font></div>";

					ele += "<textarea style='min-width:"+width+"%;float:right;'>"+v.qt_detail+"</textarea>";
				ele += "</td><td><center>";
				if(cnfm==0){
					ele += "<img class='link addQstn' onclick='add_closeQ(this);' title='เพิ่ม'  src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"add.png' /><br/><br/><br/>";
				}
					//ele += "<img class='link addQstn' onclick='delete_closeQ(this)' title='ลบ' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";

				ele += "</center></td></tr>";
				$("#maxLv").val(lv);
			// }else{
				// ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width:95%;' colspan='2'>";
					// ele += "";
					// ele += "<div style='float:right;width:"+width+"%'>"+v.qt_detail+"</div>";
				// ele += "</td></tr>";
			// }
			var nsub = $('#runId'+parent).find('input[id=nsub]');
			nsub.val(parseInt(nsub.val())+1);
			//console.log(nsub);
			$("#qstn_row").append(ele);
			$("#runningId").val(parseInt(running));
		//});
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
</style>
<div title="แจ้งเตือนการบันทึก!" id="dialog" style="display:none;padding:2em;text-align:center;"><b><i>กำลังประมวลผล..</i></b></div>
									<div class="col-md-18">
												<div class="panel panel-teal panel-collapsed" data-widget='{"draggable": "false"}'>
													<div class="panel-heading">
														<h1><b style="font-size: 80%; color: #ffffff">สร้างคำถาม "<?php echo $smdt->mdt_name;?>" ในส่วน "<?php echo $sa->sa_topic;?>"
														</b></h1>			
													</div>
												</div>

										<div class="panel-body" id="closeQform">
											<?php echo form_open($this->config->item("amp_path")."c_question/insert_closeQuestion", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal"));?>
												<div class="panel-content" style="border:1px solid #CACACA">
													<table style="" id="examCloseQ" name="examCloseQ" class="table m-n">
													<thead>
														<tr>
															<th style="font-size:150%;text-align:center;width:100%;" colspan="2" id="question_header">
															<center><b>รายการ/คำถาม</b></center>
																<?php if(!isset($sqtmdt)){ ?>
																	<img onClick='add_closeQ(this);' id='addQstn' title="เพิ่มคำถาม" class='da-tooltip-s link addQstn ' style='padding:8px 0px 8px 0px;float:right;' src='<?php echo base_url()?>images/icons/color/add.png' />
																	<input type="hidden" id='runId' value="0" />
																	<input type="hidden" id='lv' value="0" />
																	<input type="hidden" id='nsub' value="0" />
																<?php } ?>
															</th>
														</tr>
													</thead>
													<tbody id="qstn_row"></tbody>
													</table>
												</div>
													
																
										
									
											<?php if(!isset($sqtmdt)){ ?>

												<input type="hidden" id='runId' value="0" />
												<input type="hidden" id='lv' value="0" />
												<input type="hidden" id='nsub' value="0" />
											<?php } ?>

											<div class="form-group">
												<div class="col-sm-4 col-sm-offset-4">
													<button class="btn-success btn pull-right">บันทึก</button>
													<button type="reset" class="btn-default btn pull-left">ยกเลิก</button>
												</div>
											</div>
										
														<div class="panel-footer">
																<div class="row">
																	<div class="col-sm-8 col-sm-offset-2">
																		<input type="hidden" value="<?php echo $sa->sa_id;?>" name="saId" id="saId" />
																		<input type="hidden" value="<?php echo $smdt->smdt_id;?>" name="smdtId" id="smdtId" />
																		<input type="hidden" value="<?php echo $smdt->smdt_mdt_id;?>" name="mdtId" id="mdtId" />
																		<input type="hidden" value="<?php echo $smdt->smdt_ss_id;?>" name="ssId" id="ssId" />

																		<input type="hidden" value="0" id="maxLv" name="maxLv"/>
																		<input type="hidden" value="0" id="runningId" />							
																	</div>
																</div>
														

															
														</div>
													</form>
													</div>
												</div>
										
								


<script>
	var sqtmdt = <?php echo (isset($sqtmdt))?json_encode($sqtmdt):json_encode(array());?>;
	if(!$.isEmptyObject(sqtmdt)){
		//console.log(sqtmdt);
		push_closeQ(sqtmdt);

		$("textarea").keyup(function (event, ui){
			var td = $(this).parent();
			var svalue = $(event.target).val();
			$.each(listQstn, function(k, v){
				if(v.value == svalue){
					if(v.neg == 1){
						td.find("input[type=checkbox]").prop("checked",true);
					}else{
						td.find("input[type=checkbox]").prop("checked",false);
					}

					td.find("input[type=checkbox]").prop("disabled",true);

					setData(event.target,v.id,'',0)
					return false;
				}
			});
			td.find("input[type=checkbox]").removeAttr("disabled");
			setData(event.target,0,svalue);
		}).autocomplete({
			source : listQstn,
			search: function(event, ui) {
				//var sValue = $(event.target).val();
				var aSearch = new Array();
				$(listQstn).each(function(iIndex, sElement) {
					aSearch.push(sElement);
				});
				$(this).autocomplete('option', 'source', listQstn);
			},
			minLength:2,
			select: function( event, ui ){
				//console.log(ui.item+" "+ui.item.value+" "+ui.item.label);
				var td = $(this).parent();
				if(ui.item.neg == 1){
					td.find("input[type=checkbox]").prop("checked",true);
				}else{
					td.find("input[type=checkbox]").prop("checked",false);
				}
				td.find("input[type=hidden][id=neg]").val(ui.item.neg);
				td.find("input[type=checkbox]").prop("disabled",true);

				setData(event.target,ui.item.id,ui.item.value);
			},
			open: function(event, ui){
				$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
			},
			close: function(){
				$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
			}
		});
	} else {
		$( "#addQstn" ).click();
	}
	//$( "#addQstn" ).click();
</script>
