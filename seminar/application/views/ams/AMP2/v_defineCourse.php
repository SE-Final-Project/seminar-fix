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

			<div class="da-panel-content" style="border:1px solid #CACACA">
					<?php echo form_open($this->config->item("amp_path")."c_define_SR/assignInsert", array("name" => "myform", "id" => "myform"));?>		
						<table id="da-ex-datatable-numberpaging" class="da-table" >
								<thead>
									<tr >
										<th  style="text-align:center; width:2%;"><input type="checkbox" id="selecctall"/> เลือกทั้งหมด<b></b></th>
										<th  style="text-align:center; width:2%;"><b>ลำดับ</b></th>
										<th  style="text-align:center; width:2%;"><b>รหัสรายวิชา</b></th>
										<th  style="text-align:center; width:5%;"><b>ชื่อวิชา</b></th>
										<th  style="text-align:center; width:2%;"><b>ชั้นปี</b></th>
										<th  style="text-align:center; width:2%;"><b>กลุ่ม</b></th>
									</tr>
								</thead>
								<tbody>
										
			<?php
							$i = 1;
							$num_rows = count($rs_course);
							if ($num_rows) {
								foreach ($rs_course as $key => $val) {
									$row_course = isset($rs_course[$key]['qu_Sy']) ? $rs_course[$key]['qu_Sy'] : NULL; 
									//print_r($row_course);
			?>
									<tr >
										
										 
										<td align="center"><center><font size="2"><input type="hidden" id="coId<?php echo $key;?>" name="coId<?php echo $key;?>" value="<?php echo getval('coId', $row_course);?>" />
										<input type='checkbox' class="checkbox1"   <?php if(isset($rs_check)){foreach ($rs_check->result() as $row) {if($row->ag_co_id  == getval('coId', $row_course)) echo "checked disabled"; }} ?> class="i-button" name='order<?php echo $key;?>' id='order<?php echo $key;?>' value="Y" <?php echo $rs_course[$key]['chk'];?>>
										<td align="center"><center><font size="2"><?php echo $i;?></font></td>
										<td align="center"><center><font size="2"><?php echo getval('crsCode', $row_course);?></font></td>
										<input type="hidden" id="crsId<?php echo $key;?>" name="crsId<?php echo $key;?>" value="<?php echo getval('crsId', $row_course);?>" />
										<td align="center"><center><font size="2"><?php echo getval('crsName', $row_course);?></font></td>
										<td align="center"><center><font size="2"><?php echo getval('coSyId', $row_course);?></font></td>
										<td align="center"><center><font size="2"><?php echo getval('coSection', $row_course);?></font></td>
										<input type="hidden" name="CurId<?php echo $key;?>" value="<?php echo getval('coCurId', $row_course);?>"></input>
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