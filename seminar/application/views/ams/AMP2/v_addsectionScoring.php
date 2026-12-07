<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery-1.7.2.min.js"></script>
<script type="text/javascript">
    var intTextBox=0;
    //FUNCTION TO ADD TEXT BOX ELEMENT
    function addElement()
    {
        intTextBox = intTextBox + 1;
        var contentID = document.getElementById('content');
		var newTBDiv = document.createElement('div');
        newTBDiv.setAttribute('id','Hosp'+intTextBox);
        newTBDiv.innerHTML = 
		"<center>ชื่อคะแนนที่ "+intTextBox+"<span style='color:red'>*</span>  <input type='text' class='da-tooltip-s required' style='width: 25%' id='name_sc_" + intTextBox + "' name='name_sc_" + intTextBox + "'/>&nbsp;&nbsp;&nbsp;คะแนน<span style='color:red'>*</span>  <input type='text' class='da-tooltip-s required' style='width: 10%' id='score_" + intTextBox + "' name='score_" + intTextBox + "'/><a href='javascript:removeElement(\"" + intTextBox + "\")'>&nbsp;&nbsp;&nbsp;<img src='<?php echo base_url();?>images/icons/color/cross.png'/></a></br></br></td></center>";
        contentID.appendChild(newTBDiv);
		
		document.getElementById("intTextBox").value = intTextBox;
    }
	
    //FUNCTION TO REMOVE TEXT BOX ELEMENT
    function removeElement(id)
    {
		if(intTextBox != 0)
        { 
            var contentID = document.getElementById('content');
            //alert(contentID);
            contentID.removeChild(document.getElementById('Hosp'+id));
			
            intTextBox = intTextBox-1;
        }
    }
</script>



<body>
	<div class="grid_4">
		<div class="da-panel">
		<div class="da-panel-header"></div>
     
		<div class="da-panel-content">
			<?php echo form_open($this->config->item("amp_path_regist")."c_sectionScoring/insert_sectionScoring", array("name" => "myform", "id" => "myform","class" => "da-form"));?><div class="da-form-inline">
			<div class="da-form-row">
				</br><p style="text-align:center;font-size:20px;font-weight: bold;">สร้างคะแนนประเมิน </p>
			</div>
			<input type="text" value="1" name="typeModel" style="display:none" />
            <div class="da-form-row">
				<label style="width:200px">ชื่อคะแนนประเมิน<span class="required">*</span></label>
                <div class="da-form-item default">
					<input id="name_section" name="name_section" type="text" class="da-tooltip-s required" placeholder="กรุณากรอกชื่อชุดเกณฑ์คะแนน">
                </div>
            </div>
			
			 <div class="da-form-row">
				<table class="da-table">
					<tbody>
						<tr>
							<td style="background:#fcfcfc;border-color:#fcfcfc;text-align:center">
								<input type="button" value="เพิ่มคะแนน" onclick="javascript:addElement();">
							</td>
						</tr>
						
						<tr>
							<td style="background:#fcfcfc;border-color:#fcfcfc">
								<div id="content"></div>
							</td>		
						</tr>
								
					</tbody>
				</table>
			</div>
				
				
            </div>
			
		<div class="da-panel-content">
			<div class="da-button-row">
				<input type="hidden" name="intTextBox" id="intTextBox" value="">
					<input type="reset" class="da-button gray left" value="ล้างข้อมูล">
					<input type="submit" class="da-button green" value="บันทึก">
			</div>
        </div>
		</div>
	</div>
	</div>
		<?php echo form_close();?>
</body>
</html>
<script >
   var update_button = function () {
    if ($("#yes").is(":checked")) {
        $('#Button').prop('disabled', false);
    }
    else if ($("#no").is(":checked")){
        $('#Button').prop('disabled', 'disabled');
    }else{
		$('#Button').prop('disabled', 'disabled');
	}
  };
  $(update_button);
  $("#yes").change(update_button);
  $("#no").change(update_button);
	
</script>
