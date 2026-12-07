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
 jQuery(document).ready(function(){
	$(".chzn-select").chosen();
});   
	
	
</script>
<style>

</style>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_1">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>ค้นหารายวิชาที่เปิดสอน</b>
					</span>
				</div>				

				<div class="da-panel-content">
					<br/>
					<?php echo form_open($this->config->item("amp_path")."c_report_CourseEp/", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
						<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>การค้นหา</b></legend>
					<div class="da-form-row">
						<label  style="width:200px" > <b>ปีการศึกษา<span class="required">:</span></b> </label>
					<div class="da-form-col-2-8">
                        <?php
                        	
                            $js = "id=\"tmcTmId\" class=\"required\"width=\"200px\"";
                            echo form_dropdown('rs_year', $rs_year, ((isset($year)) ? $year : 2556),"class='chzn-select';", $js);
                        ?>

						
                    </div>
					</div>
					<div class="da-form-row">
						<label  style="width:200px" > <b>ภาคการศึกษา <span class="required">:</span></b> </label>
					<div class="da-form-col-2-8">
						<?php
							$js = "id=\"tmcTmId\" class=\"required\"width=\"200px\"";
                            echo form_dropdown('rs_tm', $rs_tm, ((isset($term)) ? $term : 1),"class='chzn-select';", $js);

                        ?>
                    </div>
					</div>
					<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="ค้นหา" />
					</div>

					</fieldset>
					<?php echo form_close();?>
				</div>			
			</div>                    
		</div>     
		
		
		<div class="grid_3">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>รายวิชาที่เปิดสอน :<?php if(isset($term)){ echo " ภาคการศึกษาที่ ".$term."/".$year; }?></b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<div class="da-panel-content" style="border:1px solid #CACACA" >
					<table id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
							<tr>
								<th style="text-align:center; width:20%; font-weight: bold;">รหัสรายวิชา</th>
								<th style="text-align:center; width:80%; font-weight: bold;">ชื่อรายวิชา</th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($result)){foreach($result as $row){ ?>
							<tr>
							<td style="text-align:center"><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_CourseEp/showDetailCourseEp/".$row['crsId']."/".$year."/".$term;?>"><?php echo $row['crsCode']; ?></a></td>
								<td><a href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_report_CourseEp/showDetailCourseEp/".$row['crsId']."/".$year."/".$term;?>"><?php echo $row['crsName']; ?></a></td>
							</tr>
							<?php } } ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>                    
		</div>  

	</div>
</div>