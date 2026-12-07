<script type="text/javascript">
function sendM(frmId, value, url, opt) {
    /**************************/
//      test function with : IE6,IE7,IE8,FF 3.6,FF 4.0,Chrome 11.0.696.77,Opera11.11 
    /*************************/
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

</script>

<!-- fancy -->
<link href="<?php echo base_url(); ?>css/fancybox/fancybox.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>js/fancybox/fancybox.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/fancybox/jquery.fcbkcomplete.js" charset="utf-8"></script>
<script type="text/javascript">
$(document).ready(function() {
	$(".fancy").fancybox({
		'height' 			: '100%',
		'width' 			: '90%',
		'transitionIn'		: 'none',
		'transitionOut'		: 'none',
		'type'				: 'iframe',
		onClosed: function(){
			tab6();
		}
	});
});
</script>
<div id="da-content-wrap" class="clearfix">
    <div id="da-content-area">
        <div class="grid_4">
			<div class="da-panel">
			     <div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>กำหนดผู้ถูกประเมิน</b>
					</span>
				</div>
			<?php echo form_open($this->config->item("amp_path")."c_define_SR/showPeriod", array("name" => "myform", "id" => "myform", "class" => "da-form"));?>
				<div class="da-form">
					<div class="da-panel-content with-padding ">
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table id="da-ex-datatable-numberpaging" class="da-table" >
								<thead>
									<tr>
										
										<th  style="text-align:center; width:1%;"><b>ลำดับ</b></th>
										<th  style="text-align:center; width:15%;"><b>เครื่องมือ</b></th>
										<th  style="text-align:center; width:20%;"><b>รหัสรายวิชา</b></th>
										<th  style="text-align:center; width:25%;"><b>ชื่อวิชา</b></th>
										<th  style="text-align:center; width:15%;"><b>ชั้นปี</b></th>
										<th  style="text-align:center; width:15%;"><b>กลุ่ม</b></th>
									</tr>
								</thead>
								<tbody>
										
			<?php
							$i = 1;
							$num_rows = count($rs_ta);
							if ($num_rows) {
								foreach ($rs_ta as $key => $val) {
									
									$row_ta = isset($rs_ta[$key]['qu_Sy']) ? $rs_ta[$key]['qu_Sy'] : NULL; 
									//print_r($row_course);
			?>		
									<tr>
										<td align="center" style="text-align:center;"><?php echo $i;?></td>
										<td align="center"><center>
											<!--<span onClick="sendM('myform',{'rs_year':<?php echo getval('coAcY', $row_ta);?>,'rs_tm':<?php echo getval('coTmId', $row_ta);?>,'rs_co':'<?php echo getval('coId', $row_ta);?>'},'<?php echo site_url($this->config->item('amp_path').'c_define_SR/chooseWeekdate');?>')"><img src="<?php echo base_url().$this->config->item("rg_flag8");?>" align="absmiddle" border="0" width="18" height="16"/></span>-->
										<a class="fancy" href="<?php echo site_url().$this->config->item("amp_path");?>c_define_SR/chooseWeekdate/<?php echo getval('coAcY', $row_ta);?>/<?php echo getval('coTmId', $row_ta);?>/<?php echo getval('coId', $row_ta);?>/<?php echo $lastId;?>">
										<img src="<?php echo base_url().$this->config->item("rg_flag7");?>" width="18" height="16"/>
										</a>
										</td>			  							 
										
										<td align="center"><center><font size="2"><?php echo getval('crsCode', $row_ta);?></font></td>
										<input type="hidden" id="crsId" name="crsId" value="<?php echo getval('crsId', $row_ta);?>" />
										<td >
										<a class="fancy" href="<?php echo site_url().$this->config->item("amp_path");?>c_define_SR/chooseWeekdate/<?php echo getval('coAcY', $row_ta);?>/<?php echo getval('coTmId', $row_ta);?>/<?php echo getval('coId', $row_ta);?>/<?php echo $lastId;?>">
										<?php echo getval('crsName', $row_ta);?></font>
										</a>
										</td>
										<td align="center"><center><font size="2"><?php echo getval('coSyId', $row_ta);?></font></td>
										<td align="center"><center><font size="2"><?php echo getval('coSection', $row_ta);?></font></td>
										<input type="hidden" name="CurId" value="<?php echo getval('coCurId', $row_ta);?>"></input>

									</tr>
			<?php
									$i++;
								}
							} 
			?>
								   
								</tbody>
							</table>
								<div class="da-panel-content" >
									<div class="da-button-row">
									
										<input type="hidden" id="dpfId" name="dpfId" value="<?php echo $lastId;?>" />
										<input type="hidden" id="cnt" name="cnt" value="<?php echo $num_rows;?>" />
										<input type='submit' id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก">
									</div>
								</div>
						</div>
						<br>
					</div>
				</div>
				<?php echo form_close();?>
    </div>
</div>
</div>
</div>



<script type="text/javascript">
        (function($) {
                $(document).ready(function() {
                        $('#da-ex-datatable-numberpaging').dataTable( {
                            "bDestroy": true,
                            sPaginationType: "full_numbers",
                            "bSortable": false,
                            "aaSorting": []
                        });
                    });
        }) (jQuery);
</script>
</script>
</script>
</script>