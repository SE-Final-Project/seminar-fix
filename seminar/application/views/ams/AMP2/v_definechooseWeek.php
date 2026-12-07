<script>
	$(document).ready(function() {
		$('#myform').submit(function (){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			return true;
		});
	});
	
	
	
		$(document).ready(function() {
    $('#selecctall').click(function(event) {  //on click 
        if(this.checked) { // check select status
            $('#myform').ready(function (){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			return true;
			});
			
			$('.checkbox1').each(function() { //loop through each checkbox
                this.checked = true;  //select all checkboxes with class "checkbox1"               
            });

        }else{
			$('#myform').ready(function (){
			$("select[name=da-ex-datatable-numberpaging_length]").val(10).change();
			return true;
			});
            $('.checkbox1').each(function() { //loop through each checkbox
                this.checked = false; //deselect all checkboxes with class "checkbox1"                       
            });         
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
			<?php echo form_open($this->config->item("amp_path")."c_define_SR/assignWeekInsert", array("name" => "myform", "id" => "myform"));?>
				<div class="da-form">
					<div class="da-panel-content with-padding ">
						<div class="da-panel-content" style="border:1px solid #CACACA">
							<table id="da-ex-datatable-numberpaging" class="da-table" >
								<thead>
									<tr>
										<th  style="text-align:center;"><b>ลำดับ</b></th>
										<th  style="text-align:center;"><b><input type="checkbox" id="selecctall"/> เลือกทั้งหมด</b></th>
										<th  style="text-align:center;"><b>วันเริ่ม</b></th>
										<th  style="text-align:center;"><b>วันสิ้นสุด</b></th>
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
										<td align="center"><center><font size="2"><input type="hidden" id="ttId<?php echo $key;?>" name="ttId<?php echo $key;?>" value="<?php echo getval('ttId', $row_ta);?>" />
										<input type='checkbox'class="checkbox1" name='order<?php echo $key;?>' id='order<?php echo $key;?>' value="Y" <?php echo $rs_ta[$key]['chk'];?>>
										<td align="center"><center><font size="2"><?php echo transDate(getval('wdFrDate', $row_ta));?></font></td>
										<td align="center"><center><font size="2"><?php echo transDate(getval('wdToDate', $row_ta));?></font></td>
										<input type="hidden" id="ttId<?php echo $key;?>" name="ttId<?php echo $key;?>" value="<?php echo getval('ttId', $row_ta);?>" />
										<input type="hidden" name="CurId<?php echo $key;?>" value="<?php echo getval('coCurId', $row_ta);?>"></input>
										<input type="hidden" name="coId" value="<?php echo getval('coId', $row_ta);?>"></input>
										<input type="hidden" name="coAcY" value="<?php echo getval('coAcY', $row_ta);?>"></input>
										<input type="hidden" name="coTmId" value="<?php echo getval('coTmId', $row_ta);?>"></input>
									</tr>
			<?php
									$i++;
								}
							} 
			?>
								   
								</tbody>
							</table>
							<div class="da-form">
								<div class="da-panel-content" >
									<div class="da-button-row">
									
										<input type="hidden" id="dpfId" name="dpfId" value="<?php echo $lastId;?>" />
										<input type="hidden" id="cnt" name="cnt" value="<?php echo $num_rows;?>" />
										<input type='submit' id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก">
									</div>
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