<!-- for amis -->
<!--script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script-->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/tipsy.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/AMP/tipsy.css" media="screen" />
<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/jquery-ui.min.css" media="screen" /> -->
<?php
	$dis = ($cnfm == 1)?"readonly='readonly'":"";
	$path = site_url()."/".$this->config->item("amp_path");
?>
<script type="text/javascript">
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

	});
	function setData(target,id,qstn){
		var td = $(target).parent();
		console.log(target);
		if(id){
			td.find("input[type=hidden][id=idqt]").val(id);
			td.find("input[type=hidden][id=qstn]").val('');
		}else{
			td.find("input[type=hidden][id=idqt]").val(0);
			td.find("input[type=hidden][id=qstn]").val(qstn);
		}
	}
	function setCheckvalue(target){
		var neg = $(target).parent().find("input[type=hidden][id=neg]");
		if(neg.val() == 0)
			neg.val(1);
		else
			neg.val(0);
	}
</script>
<script type="text/javascript">
	/*function add_openQ(){
		var nQstn = parseInt($("#addQstn").attr("nqstn"));
		nQstn++;
		var ele = "<tr id='row_"+nQstn+"' style='background-color:white;'><td style='width:95%;'>";
		//ele += "<textarea style='min-width:100%;float:right;' id='qt_"+nQstn+"' class='qstn'></textarea>";
			ele += "<input type='hidden' name='idqt[]' id='idqt' value='0' />";
			ele += "<input type='hidden' name='qstn[]' id='qstn' value='' />";
			ele += "<input type='hidden' name='neg[]' id='neg' value='0' />";
		ele += "<input type='checkbox' onclick='setCheckvalue(this);' class='da-tooltip-sw' title='นิยามเชิงลบ' style='float:left;margin-top:10px;'/><div style='margin-top:8px;float:left;'>นิยามเชิงลบ </div>";
		ele += "<div style='float:right;width:80%;'><input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight[]' value='0.00' /><font style='margin-top:8px;float:right;'>น้ำหนัก </font></div>";
		ele += "<textarea style='min-width:100%;float:right;' id='qt_"+nQstn+"' class='qstn'></textarea>";

		ele += "</td><td style='width:5%;'><center>";
			ele += "<img class='link' title='ลบ' onclick='delete_openQ(this);' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";
		ele += "</center></td></tr>";
		$('#qstn_row').append(ele);
		$("#addQstn").attr("nqstn",nQstn);

		$(".link").tipsy({gravity:'s'});
	}*/
		function add_openQ(obj){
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

			ele += "&nbsp;<input type='checkbox' onclick='setCheckvalue(this);' class='da-tooltip-sw' title='นิยามเชิงลบ' style='float:left;margin-top:10px;'/><div style='margin-top:8px;float:left;'>&nbsp;นิยามเชิงลบ </div>";
		ele += "<div style='float:right;width:80%;'><input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' /><font style='margin-top:8px;float:right;'>น้ำหนัก </font></div>";

			ele += "<textarea style='min-width:"+width+"%;float:right;'></textarea>";
		ele += "</td><td><center>";

			ele += "<img class='link addQstn' onclick='add_openQ(this);' title='เพิ่ม'  src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"add.png' /><br/><br/><br/>";
			ele += "<img class='link addQstn' onclick='delete_openQ(this)' title='ลบ' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";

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
	function delete_openQ(obj){
		var tr = $(obj).parentsUntil("tr").parent();
		$(tr).remove();
		$(".tipsy").remove();

		var nQstn = parseInt($("#addQstn").attr("nqstn"));
		$("#addQstn").attr("nqstn",(--nQstn));
	}
	// function push_openQ(data){
		//console.log(data);
		// var dis = "<?php echo $dis;?>";
		// var ele = "<tr id='row_1' style='background-color:white;'><td>";
		// ele += "<textarea style='min-width:100%;float:right;' id='qt_1' class='qstn'>"+data.qt_detail+"</textarea>";
			// ele += "<input type='hidden' name='sqtmdtId' id='sqtmdtId' value='"+data.sqtmdt_id+"' />";
			// ele += "<input type='hidden' name='sqtmdtSeq' id='sqtmdtSeq' value='"+data.sqtmdt_qt_seq+"' />";

			// ele += "<input type='hidden' name='idqt[]' id='idqt' value='"+data.qt_id+"' />";
			// ele += "<input type='hidden' name='qstn[]' id='qstn' value='' />";
			// ele += "<input type='hidden' id='neg' name='neg[]' value='"+data.qt_negative+"' />";
		// ele += "<input type='checkbox' onclick='setCheckvalue(this);' class='da-tooltip-sw' title='นิยามเชิงลบ' style='float:left;margin-top:10px;' "+((data.qt_negative==0)?"disabled='disabled'":"checked='checked' disabled='disabled'")+"/><div style='margin-top:8px;float:left;'>นิยามเชิงลบ </div>";
		// ele += "<div style='float:right;width:80%;'><input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight[]' value='"+data.sqtmdt_weight+"' "+dis+"/><font style='margin-top:8px;margin-right:2%;float:right;'>น้ำหนัก : </font></div>";
		// ele += "</td></tr>";
		// $('#qstn_row').append(ele);
		
	// } 
	function push_openQ(obj){
		$.each(obj, function (k, v){
			var running = parseInt($("#runningId").val())+1;
			var parent = (k==0)?"":parseInt($("#qstn_row").children(0).find("input[id=runId]").val());
			var lv = v.sqtmdt_level;
			var width = 100-((v.sqtmdt_level-1)*4);
			var ele = "";
			if(k==0){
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
					ele += "<img class='addQstn' onclick='add_closeQ(this);' title='เพิ่ม'  src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"add.png' /><br/><br/><br/>";
				}
					//ele += "<img class='link addQstn' onclick='delete_closeQ(this)' title='ลบ' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";

				ele += "</center></td></tr>";
				$("#maxLv").val(lv);
			}else{
				ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width:95%;' colspan='2'>";
					ele += "";
					ele += "<div style='float:right;width:"+width+"%'>"+v.qt_detail+"</div>";
				ele += "</td></tr>";
			}
			var nsub = $('#runId'+parent).find('input[id=nsub]');
			nsub.val(parseInt(nsub.val())+1);
			//console.log(nsub);
			$("#qstn_row").append(ele);
			$("#runningId").val(parseInt(running));
		});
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
  font-size: 25px;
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

<!-- Main Content Wrapper -->


	<!-- Content Area -->
	
		<div class="col-md-18">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
                    <h1><b style="font-size: 80%; color: #ffffff">สร้างคำถาม "<?php echo $smdt->mdt_name;?>" ในส่วน "<?php echo $sa->sa_topic;?>"</b></h1>
                  
                </div>			
				<div  class="panel-body" id="openQform">
					<?php echo form_open($this->config->item("amp_path")."c_question/insert_openQuestion", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal"));?>

						<!--<div class="da-form-row">-->
						
							<div class="da-panel-content" style="border:1px solid #CACACA">
								<table style="" id="examCloseQ" name="examCloseQ" class="table m-n">
								<thead>
									<tr>
										<th style="text-align:center;width:100%;" colspan="2" id="question_header">
											<b class="btn">รายการ/คำถาม</b>
										<?php if(!isset($sqtmdt)){ ?>
											<!-- div onclick="add_openQ(this);" id="addQstn" class="addQstn" title="เพิ่มคะแนน" style="font-size: 70%;">+ เพิ่มคะแนน</div -->
											<a href='javascript:void(0);' nqstn="0" onClick="add_openQ(this);" id="addQstn" class='addQstn'  style='padding:8px 0px 8px 0px;float:right;'><img class="da-tooltip-sw" title="เพิ่มคำถาม" src='<?php echo base_url()?>images/icons/color/add.png' /></a>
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
							
							<br>
							<?php if(!isset($sqtmdt)){ ?>

								<input type="hidden" id='runId' value="0" />
								<input type="hidden" id='lv' value="0" />
								<input type="hidden" id='nsub' value="0" />
							<?php } ?>

								<div class="form-group">
									<div class="col-sm-4 col-sm-offset-4">
									<input type="hidden" value="<?php echo $saId;?>" name="saId" id="saId" />
									<input type="hidden" value="<?php echo $smdt->smdt_id;?>" name="smdtId" id="mdtId" />
									<input type="hidden" value="0" id="maxLv" name="maxLv"/>
									<input type="hidden" value="0" id="runningId" />	
										<button class="btn-success btn pull-right">บันทึก</button>
										<button type="reset" class="btn-default btn pull-left">ยกเลิก</button>
									</div>
								</div>
						<!--</div>-->

						
					<?php echo form_close();?>
				</div>
			</div>
		</div>

<script>
	var sqtmdt = <?php echo (isset($sqtmdt))?json_encode($sqtmdt):json_encode(array());?>;
	if(!$.isEmptyObject(sqtmdt)){
		console.log(sqtmdt);
		push_openQ(sqtmdt);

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
				console.log(event.target);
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
