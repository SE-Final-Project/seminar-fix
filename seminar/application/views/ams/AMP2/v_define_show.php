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

function confirmDel2(value,frm,action,msg){
	if(msg != "" && msg != undefined){
		if(confirm(msg) == true)
		sendM(frm,value,action);
	}else{
		if(confirm("คุณต้องการลบใช่หรือไม่") == true)
		sendM(frm,value,action);
	}
}
 jQuery(document).ready(function(){
	$(".chzn-select").chosen();
});  
	</script>

<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();   
});
</script>
<script>
	function tranDate($dateS, $dateE ,$index){
		var month = ["", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];
		var startD = $dateS.split("/");
		var endD = $dateE.split("/");
		var mS = month[parseInt(startD[1])];
		var mE = month[parseInt(endD[1])];

		startD[2] = parseInt(startD[2]) + 543;
		endD[2] = parseInt(endD[2]) + 543;

		var showS = startD[0] + " " + mS + " " + startD[2];
		var showE = endD[0] + " " + mE + " " + endD[2];

		var finish = showS + " - " + showE;
		
		document.getElementById("times"+$index).innerHTML = finish;
	}
</script>

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">

		<div class="grid_4_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
                        <b>ค้นหาแบบประเมิน</b>
                    </span>
                </div>
				<div class="da-panel-content">
				<?php echo form_open($this->config->item("amp_path")."c_define_SR/", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "da-form"));?>
						<div class="da-form-row">
							<label style="width:20%;margin-left:3em;"><b>ปีการศึกษา</b></label>
							<div class="da-form-item">
<?php
			$js = "class=\"required\"";
			echo form_dropdown('rs_year', $rs_year, ((isset($year)) ? $year : 2559),"id='rs_year' style='width:20%' class='chzn-select';", $js); 
?> 
							</div>
						</div>
						<div class="da-form-row">
							<label style="width:20%;margin-left:3em;"><b>ภาคการศึกษา</b></label>
							<div class="da-form-item">
<?php
		$js1 = " class=\"required\" ";
		echo form_dropdown('rs_tm', $rs_tm, ((isset($term)) ? $term : 1),"id='rs_tm'  style='width:20%' class='chzn-select';", $js1);	
?>
							</div>
						</div>
						<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button blue" style="float:right;" name="btnSubmit" value="ค้นหา" />
                        </div>
					<?php echo form_close();?>
				</div>
		
				</div>
			</div>
		</div>
		
		
		<div class="grid_4_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
                        <b>รายการแบบประเมินที่กำหนด</b>
                    </span>
                </div>
				
				<div class="da-form">
					<div class="da-panel-content">
					<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr>
										<th style="text-align:center;" >อันดับ</th>
										<th style="text-align:center; width:40%;">ชื่อแบบประเมิน</th>
										<th style="text-align:center; width:35%;">ช่วงเวลา</th>
										<th style="text-align:center; width:10%;">ลักษณะการประเมิน</th>
										<th style="text-align:center; width:15%;">ดำเนินการ</th>
									</tr>
								</thead>
								<tbody>
					<?php if($period->num_rows() > 0){ ?>
	                <?php $i=0 ?>
                	<?php foreach ($period->result() as $row) { $i++; ?>
						<input type="text" value="<?php echo $row->dfp_id; ?>" style="display:none" />
							
	                		<tr>
	                			<td style="text-align:center"><?php echo $i; ?></td>
                    			<td>
										<?php echo $row->af_topic; ?>		
                    			</td>
                    			<td style="text-align:center" id="times<?php echo $i?>">
								<script>tranDate("<?php echo $row->START; ?>","<?php echo $row->END; ?>","<?php echo $i;?>");</script>
								</td>
								<td style="text-align:center" >
									<?php 
										if($row->dfp_flag == 6){
											$lnk = "<img  title=\"ภาพรวมรายวิชา\" style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag6")."\"  /></span>";
											echo $lnk;
										}else if($row->dfp_flag == 8){
											$lnk = "<img  title=\"รายอาจารย์ผู้สอน\"  style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag8_online")."\"  /></span>";
											echo $lnk;
										}else if($row->dfp_flag == 7){
											$lnk = "<img  title=\"รายสัปดาห์\"  style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag7")."\"  /></span>";
											echo $lnk;
										}else if($row->dfp_flag == 9){
											$lnk = "<img  title=\"รายแหล่งฝึก\"  style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag9")."\"  /></span>";
											echo $lnk;
										}else if($row->dfp_flag == 2){
											$lnk = "<img  title=\"รายชั้นปี\"  style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag2")."\"  /></span>";
											echo $lnk;
										}else if($row->dfp_flag == 3){
											$lnk = "<img  title=\"รายหลักสูตร/ชั้นปี \"  style=\"width:25px\"src=\"".base_url().$this->config->item("rg_flag3")."\"  /></span>";
											echo $lnk;
										}
											
									?>	 
								</td>
								<td style="text-align:center" >
<?php
									$lnk = "<span > <img style='\cursor:pointer\' src=\"".base_url().$this->config->item("rg_edit_yet")."\"   title=\"แก้ไชส่วนของผู้ประเมิน\"  align=\"absmiddle\" border=\"0\" /></span>";
									//echo $lnk;
?>
								
								<?php
								if($row->Has == 1 ){
									
									?>
									<span ><img src="<?php echo base_url().$this->config->item("rg_edit");?>" align="absmiddle" border="0" width="18" height="16"/></span>
									<span> <?php echo $lnk; ?></span>
									<img src=<?php echo base_url().$this->config->item("rg_deletedis") ?> />
								
								<?php	
								}else{
								?>
									<span title="แก้ไชช่วงเวลาในการประเมิน" style='cursor:pointer' onClick="sendM('myform',{'af_name':<?php echo $row->af_id;?>,'dfpid':<?php echo $row->dfp_id;?>,'edit':'<?php echo "edit";?>'},'<?php echo site_url($this->config->item('amp_path').'c_define_SR/addDefine');?>')"><img src="<?php echo base_url().$this->config->item("rg_edit");?>" align="absmiddle" border="0" width="18" height="16"/></span>
									<span style='cursor:pointer' onClick="sendM('myform',{'selectFlag':<?php echo $row->dfp_flag;?>,'rs_year':<?php echo $row->dfp_year;?>,'rs_tm':<?php echo $row->dfp_tm_id;?>,'dfp_id':<?php echo $row->dfp_id;?>},'<?php echo site_url($this->config->item('amp_path').'c_define_SR/set_ag');?>')"> <?php echo $lnk; ?></span>
									<img style='cursor:pointer' onClick = 'confirmDel2({"dfpId":<?php echo $row->dfp_id?>},"m_form1", "c_define_SR/dfp_delete")' src=<?php echo base_url().$this->config->item("rg_delete") ?> />
						<?php
								}
						?>
								</td>
                    		</tr>
                    <?php } ?>
					<?php }?>
								</tbody>	
							</table>
					<?php echo form_open($this->config->item("amp_path")."c_define_SR/addDefine", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
						<div class="da-button-row">
							<input type="submit" id="btnSubmit" class="da-button green" style="float:right;" name="btnSubmit" value="กำหนดช่วงเวลา" />
                        </div>
							
					</div>
					<?php echo form_close();?>	
				</div>
			</div>
		</div>
</div>
</div>