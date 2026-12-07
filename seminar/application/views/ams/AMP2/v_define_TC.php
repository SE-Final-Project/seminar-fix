

<script type="text/javascript">
function sendM(frmId, value, url, opt) {
    /**************************/
//      test function with : IE6,IE7,IE8,FF 3.6,FF 4.0,Chrome 11.0.696.77,Opera11.11 
    /*************************/
    alert("eiei");
    var html = "";
    if(url != "")
    {
        if (jQuery("#"+frmId).length > 0) {
            jQuery("#"+frmId).attr("action",url);
        }
        else {
            jQuery("body").append("<form action=\""+url+"\" id=\""+frmId+"\" method=\"post\" ></form>")
        }
    }
    if (value != "") {
        jQuery.each(value,function(index,value){
            if(jQuery("#"+frmId).find("input:hidden[name='"+index+"']").length == 0)
            {
                html += "<input type='hidden' name='"+index+"' value='"+value+"' id='"+index+"' />";
            }else{
                jQuery("input:hidden[name='"+index+"']").val(value);
            }
            temp = index;
        });
    }
    if (typeof(opt) == "object") {
        var def_attrs = {'width':800,'height':400,'resizeable':1,'scrollbars':1};
        var attrs = "";
        jQuery.each(def_attrs,function(key,val){
            var tmp_val = (opt[key])?opt[key]:val;
            attrs += key+"="+tmp_val+",";
            delete opt[key];
        });
        jQuery.each(opt,function(key,val){
            attrs +=  key+"="+val+",";
        });
        attrs = attrs.substring(0,(attrs.length -1));
        jQuery("#"+frmId).bind('submit',function(){
            window.open('', frmId+"_popup", attrs);
            this.target = frmId+"_popup";
        });
    }
    else
    {
        jQuery("#"+frmId).unbind('submit');
    }
    jQuery("#"+frmId).append(html).trigger("submit");
}
    
$(document).ready(function(){
	$(".rs_sel").on('change', function() {
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_define_Teacher/getCrs";?>",
		  type: "POST",
		  data: { year: $("#rs_year").val() , term : $("#rs_tm").val() },
		  dataType: "html",
		  beforeSend: function(){
		  	$('#crsList').html("<option>Loading...</option>");
		  }
		});
		request.done(function( msg ) {
		var obj = jQuery.parseJSON( msg );
		var optionAll;
		$('#crsList').html("<option value='-2'>กรุณาเลือก</option>");
			$.each(obj, function( index, value ) {
				var option = '<option ';
				option +='value='+value.coCrsId+'>'+value.crsCode+" "+value.crsName;
	  			option += '</option>';
	  			//optionAll += option;
	  			$('#crsList').append(option);
	  			//alert( index + ": " + value.crsName );
	  		});


	  			//$('#crsList').html(optionAll);

		});
		request.fail(function( jqXHR, textStatus ) {
	  		alert( "Request failed: " + textStatus );	
		});
	});



});
	
</script>

<!--<script type="text/javascript" src="https://10.16.64.86/cgisite/mystyle/TQF/js/jquery-ui-1.8.10.offset.datepicker.min.js"></script>
<script language="JavaScript1.2">-->
<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery-ui-1.8.10.offset.datepicker.min.js"></script>
<script language="JavaScript1.2">

function confirmDel2(value,frm,action,msg){
    if(msg != "" && msg != undefined){
        if(confirm(msg) == true)
        sendM(frm,value,action);
    }else{
        if(confirm("คุณต้องการลบใช่หรือไม่") == true)
        sendM(frm,value,action);
    }
}

function day(){     
    var d = new Date();
     var toDay = d.getDate() + '/' + (d.getMonth() + 1) + '/' + (d.getFullYear()+543);
         $(".datepicker").datepicker({changeMonth: true,changeYear: true,dateFormat: 'dd/mm/yy', isBuddhist: true, defaultDate: toDay, dayNames: ['อาทิตย์', 'จันทร์', 'อังคาร', 'พุธ', 'พฤหัสบดี', 'ศุกร์', 'เสาร์'],
              dayNamesMin: ['อา.','จ.','อ.','พ.','พฤ.','ศ.','ส.'],
              monthNames: ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'],
              monthNamesShort: ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.']});
}

function enableIsPreAssess(v){
	var p0=document.getElementById('p0');
	var p1=document.getElementById('p1');
	
	if(v==6 || v==8 || v==7|| v==9|| v==2 || v==3){	
		p0.disabled=true;
		p1.checked=true;
	}else{
		p1.disabled=false;
	}
}
</script>
<?php
$row_ass = isset($qu_ass) ? $qu_ass->row() : NULL;
//$row_tmc = isset($qu_tmc) ? $qu_tmc->row() : NULL;
?>

<div id="da-content-wrap" class="clearfix">
    <div id="da-content-area">
        <div class="grid_4_center">
            <div class="da-panel">
                <div class="da-panel-header">
					<span class="da-panel-title">
					   <img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""><b>ข้อมูลปี/ภาคการศึกษา </b>
					</span>
				</div>
                <?php echo form_open($this->config->item("amp_path")."c_define_SR/saveDefine", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
                 
				<div class="da-panel-content with-padding" style="border:1px solid #CACACA">
				    
                <section id="sec1">
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
					<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>กำหนดช่วงเวลาการประเมิน</b></legend>
                    <div class="da-form-row">
                            <label style="width:200px" ><b>แบบประเมินที่สร้าง <span class="required">:</span></b></label><span style="color:red;font-weight:bold;">*</span>
                                <div class="da-form-col-4-8" >
								<?php
			if (isset($qu_ass)) {
							echo setValue('afName',$row_ass);
?>
                                <input type="hidden" name="af_name" id="af_name" value="<?php echo setValue('afName',$row_ass);?>" />
								<input type="hidden" name="dfpId" id="dfpId" value="<?php echo setValue('dfp_id',$row_ass);?>" />
								<input type="hidden" name="afId" id="afId" value="<?php echo setValue('af_id',$row_ass);?>" />
								<input type="hidden" name="edit" id="edit" value="<?php echo "edit";?>" />
<?php
			}else{				
                                  $js3 = "class=\"chzn-select\" id=\"rs_ass\" ";
                                  //echo form_dropdown('af_name', $rs_ass, set_value('af_name',$rs_ass), $js3); 
								  echo form_dropdown('af_name', $rs_ass, setValue('af_name',$rs_ass), $js3);
			}
?>
								</div>
                    </div>

                         <div class="da-form-row">
                                <label style="width:200px" > <b>ลักษณะการประเมิน</b><span class="required"> :</span> </label>
                                    <div class="da-form-col-6-8">
										<input type="radio" name="selectFlag" value="10"  onclick="" checked>
										&nbsp;ประเมินวิชา โดยอาจารย์ผู้สอน
                                        </div>
                        </div>      

					<div class="da-form-row">
						<label  style="width:200px" > <b>รูปแบบการประเมิน <span class="required">:</span></b> </label>
							<div class="da-form-col-2-4">
							<input type="radio"  id="p0" name="isPreAssess" value="0"  <?php if(isset($qu_ass)) {foreach ($qu_ass->result() as $row) {if($row->dfp_pre_assess == 0) echo "checked";  echo "disabled";}} ?>>
							&nbsp;ประเมินหลังเรียน  &nbsp;&nbsp;
							<input type="radio" id="p1" name="isPreAssess" value="1"  <?php  if(isset($qu_ass)) {foreach ($qu_ass->result() as $row) {if($row->dfp_pre_assess == 1) echo "checked ";}} ?>>
							&nbsp;&nbsp;&nbsp;ประเมินตามช่วงเวลาที่กำหนด

							</div>
                    </div>
					<div class="da-form-row">
						<label  style="width:200px" > <b>ปีการศึกษา/ภาคการศึกษา <span class="required">:</span></b> </label>
						<div class="da-form-col-1-8">
													
									<?php
						if (isset($qu_ass)) {
							 echo setValue('dfp_year',$row_ass);	
						?>
						
						<input type="hidden" name="rs_year" id="rs_year" value="<?php echo setValue('dfp_year',$row_ass);?>" />
						<?php
						}else{
							$js = "id=\"rs_year\" class=\"required\" style=\"width:200px\"";
							echo form_dropdown('rs_year', $rs_year, setValue('rs_year',$rs_year),"class='chzn-select rs_sel' id='rs_year' ", $js); 
						
							
						}?> 
						</div>
						<label style="margin-left:0%; margin-right:0%;width:3px"> <b>/</b> </label>
						<div class="da-form-col-1-8">
<?php
						if (isset($qu_ass)) {
							 echo setValue('dfp_tm_id',$row_ass);	
?>
						<input type="hidden" name="rs_tm" id="rs_tm" value="<?php echo setValue('dfp_tm_id',$row_ass);?>" />
						
<?php
						}else{
								$js1 = "id=\"rs_tm\" class=\"required\" ";
								echo form_dropdown('rs_tm', $rs_tm, setValue('rs_tm',$rs_tm),"class='chzn-select rs_sel' id='rs_tm'", $js1);
						}		
	?>
							
							</div>
					</div>
					<div class="da-form-row">
						<label  style="width:200px" > <b>รายวิชา <span class="required">:</span></b> </label>
						<div class="da-form-item small">
							<select id="crsList" class="chzn-select" name="crsId" onchange="getPrs(this.value)"></select>
						</div>
					</div>
					<div class="da-form-row">
						<label  style="width:300px;border: 2px solid green"> <b>รายชื่ออาจารย์ผู้สอน <span class="required">:</span></b> </label>
						<!--div class="da-form-item small" style="border: 2px solid black"-->
							<div class="da-panel-widget	">
		                        <ol id="prsList">
		                        	
		                        </ol>
							</div>						
                        <!--/div-->
					</div>
					<div class="da-form-row">
						<label  style="width:200px" > <b>วันที่เริ่มต้น <span class="required">:</span></b> </label>
						<div class="da-form-item small">
							<input readonly onmouseover="JavaScript:day();" onchange= 'JavaScript:date(this.id);' value="<?php echo (setValue('dfp_date_start',$row_ass)=="") ? getNowDateBuddish() : setValue('dfp_date_start',$row_ass);?>" type="text" style='width:200px;height:40px;' class='datepicker'  id="tmcFrDate" name='tmcFrDate' size='30'/>
							<span class="error"><?php echo form_error("dfp_date_start");?></span>
						</div>
					</div>
					<div class="da-form-row">
						<label style="width:200px" > <b>วันที่สิ้นสุด <span class="required">:</span></b> </label>
							<div class="da-form-item small">
								<input readonly onmouseover="JavaScript:day();" onchange= 'JavaScript:date(this.id);' type="text" value="<?php echo (setValue('dfp_date_end',$row_ass)=="") ? getNowDateBuddish() : setValue("dfp_date_end",$row_ass);?>"  class='datepicker'  id='tmcToDate' name="tmcToDate" style='width:200px;height:40px;' />
								<span class="error"><?php echo form_error("tmcToDate");?></span>
							</div>
					</div>
					<div class="da-form-row">
						<label style="width:200px" > <b>วันที่ยกเลิกการเลือกเมนู<span class="required">:</span></b> </label>
							<div class="da-form-item small">
								<input readonly onmouseover="JavaScript:day();" onchange='JavaScript:date(this.id);' type="text" value="<?php echo (setValue('dfp_date_close',$row_ass)=="") ? getNowDateBuddish() : setValue("dfp_date_close",$row_ass);?>"  class='datepicker'  id='tmccloseDate' name="tmccloseDate" style='width:200px;height:40px;' />
								<span class="error"><?php echo form_error("dfp_date_close");?></span>
							</div>
					</div>
                </div>
                    <div class="da-panel-content" >
						<div class="da-button-row">
							<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก" />
							<input type="reset" id="clear"  class="da-button left gray" name="clear" value="เคลียร์ข้อมูล" />
						</div>
                    </div>
                </section >
                <?php echo form_close();?>
		    </div>
		</div>
    </div>
</div>
<script language="JavaScript1.2">
function getPrs(crsId) {
	if(crsId != '-2'){
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_define_Teacher/getPrs";?>",
		  type: "POST",
		  data: { year: $("#rs_year").val() , term : $("#rs_tm").val() , crsId : crsId },
		  dataType: "html",
		  beforeSend: function(){
		  	$('#prsList').html("<li>Loading...</li>");
		  }
		});
		request.done(function( msg ) {
		var obj = jQuery.parseJSON( msg );
		var counter=0;
		$('#prsList').html("");
			$.each(obj, function( index, value ) {
				if(value[0]){
					var option = $('<li/>');
					option.text(value[0].prefixName+" "+value[0].fname+"	"+value[0].lname);
		  			$('#prsList').append(option);
		  			counter++;
		  		}else{
		  			
		  		}
			  	if(!counter){
			  		var option = $('<li/>');
					option.text("Sensai not found!!! ");
		  			$('#prsList').append(option);
			  	}
	  		});
		});
		request.fail(function( jqXHR, textStatus ) {
	  		alert( "Request failed: " + textStatus );	
		});

	}
}

function date(id){     
	var frDate = $("#tmcFrDate").val();
	var toDate = $("#tmcToDate").val();
	var closeDate = $("#tmccloseDate").val();
	
	if(id == "tmcFrDate"){
		if(frDate > toDate && closeDate > toDate )
			$("#tmcToDate").val(frDate);
	} else {
		if(toDate < frDate ){
			
			$("#tmcFrDate").val(toDate);
		}if(closeDate < frDate){
			$("#tmcFrDate").val(closeDate);
		}	
	}
}

</script>
