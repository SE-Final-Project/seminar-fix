<script>
   function myFunction(){

	if($("#myselect1").val() && $("#myselect2").val())
		$("#btnSubmit").show();
	else
		$("#btnSubmit").hide();
	
}
</script>
<?php
$row_ass = isset($qu_ass) ? $qu_ass->row() : NULL;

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
                <?php echo form_open($this->config->item("amp_path_regist")."c_define_SR/saveDefine", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
                 
				<div class="da-panel-content with-padding" style="border:1px solid #CACACA">
                <section id="sec1">
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
                    <div class="da-form-row">
                            <label style="width:200px" ><b>ยี่ห้อ/รุ่น/ราคา <span class="required">:</span></b></label><span style="color:red;font-weight:bold;">*</span>
                                <div class="da-form-col-4-8" >				
								
								 <select id="myselect1" onchange="myFunction()">
								  <option value=""> --
								  <option value="Audi">Audi
								  <option value="BMW">BMW
								  <option value="Mercedes">Mercedes
								  <option value="Volvo">Volvo
								</select>

								</div>
                    </div>
					<div class="da-form-row">
                            <label style="width:200px" ><b>ชื่อพนักงาน <span class="required">:</span></b></label><span style="color:red;font-weight:bold;">*</span>
                                <div class="da-form-col-4-8" >
							 
								<select id="myselect2" onchange="myFunction()">
								  <option value=""> --
								  <option value="Audi">Audi
								  <option value="BMW">BMW
								  <option value="Mercedes">Mercedes
								  <option value="Volvo">Volvo
								</select>
								</div>
                    </div>

                        
                    <div class="da-panel-content" >
						<div class="da-button-row">
							<input type="submit" style="display:none;" id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก" />
						</div>
                    </div>
                </section >
                <?php echo form_close();?>
		    </div>
		</div>
    </div>
</div>