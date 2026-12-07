<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/tinybox.js"></script>
<!-- Add fancyBox main JS and CSS files -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/style.css" />   
<script type="text/javascript">
  /*$( document ).ready(function() {
    $( "#da-icon-tab" ).tabs();
  });*/
  
	$(document).ready(function() {
		$(".fancy").fancybox({
			'height' 			: '40%',
			'width' 			: '80%',
			'transitionIn'		: 'none',
			'transitionOut'		: 'none',
			'type'				: 'iframe',
			'onClosed'			: function() {document.getElementById("da-form").submit();}
		});
	});		
	
	$( document ).ready(function() {
		$(".edt").click(function (){
			if(confirm("คุณต้องการแก้ไขใช่หรือไม่?")){
				var mdt_name = $(this).parent().parent().prev().html();
				var inp = "<input type='hidden' name='oldname' value='"+mdt_name+"' />";
				$("#myform").append(inp);
				$("#mdt_name").val(mdt_name);
			}
		});
		$(".del").click(function (){
			if(confirm("ยืนยันการลบใช่หรือไม่?")){
				var tsId = $(this).attr('tsid');
				var url = "<?php echo site_url().$this->config->item("amp_path_regist")."c_textSection/ts_delet";?>";
				sendFormPost(url,{ts_Id:tsId});
			}
		});
	});
	
</script>

<div id="da-content-wrap" class="clearfix">
   <!-- Content Area -->
	<div id="da-content-area" style="width:95%; float:right;">

		<div class="grid_2">			
			<div class="da-panel">
	            <div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>กำหนดประเภทแบบประเมิน</b>
					</span>
				</div>	
				
			<?php echo form_open($this->config->item("amp_path_regist")."c_typeModel/addModelType", array("name" => "myform", "id" => "myform", "class" => "da-form"));?>
				<div class="da-panel-content">
					<span id="ok" onclick="clearVal()" ></span>
					<div  id="valdeg-error" class="da-message error" style="display:none;"></div>
					<div class="da-form-inline">
						<div  class="da-form-row">
                            <label style="width:200px"><b>ชื่อประเภทแบบประเมิน (ไทย)<span class="required">:</span></b></label> <span style="color:red;font-weight:bold;"> *</span>
                            <div class="da-form-col-5-8">
								<input type="text" name="mdt_name" required placeholder="กรอกชื่อประเภทแบบทดสอบ (ไทย)" />
							</div>
						</div>
						<div  class="da-form-row">
                            <label style="width:200px"><b>ชื่อประเภทแบบประเมิน (Eng)<span class="required">:</span></b></label> <span style="color:red;font-weight:bold;"> *</span>
                            <div class="da-form-col-5-8">
								<input type="text" name="mdt_name_eng" required placeholder="กรอกชื่อประเภทแบบทดสอบ (Eng)"  required />
							</div>
						</div>
						
					</div>
					
					<div class="da-form-inline">
						<div class="da-button-row">
							<input type="submit" class="da-button green right" name="add" id="add" value="บันทึก" title="คลิกเพื่อบันทึก"/>
							<input type="reset" class="da-button gray left" name="clear" value="เคลียร์ข้อมูล" />
						</div>
					</div>
			<?php echo form_close();?>
		
				</div>
			</div>
		</div>
		
		<div class="grid_2">
			<div class="da-panel">
	            <div class="da-panel-header">
					<span class="da-panel-title">
					   	<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>รายการประเภทแบบประเมิน
					</span>
				</div>	
				<div class="da-form">
					<div class="da-panel-content with-padding ">
						<div class="da-panel-content" style="border:1px solid #CACACA">					
							<table id="da-ex-datatable-numberpaging" class="da-table">
								<thead>
									<tr style="background:<?php echo $this->config->item('rg_table_color_tr');?>;color:<?php echo $this->config->item('rg_font_color_tr');?>;">
										<th style="width:10%"><center><font size="2" color=""><b>ลำดับ</b></font><center></th>
										<th><center><font size="2" color=""><b>ชื่อ</b></font><center></th>
										<th style="width:10%" class="editCol"><center><font size="2" color=""><b>แก้ไข</b></font></center></th>
										<th style="width:10%" class="deleteCol"><center><font size="2" color=""><b>ลบ</b></font></center></th>
								
									</tr>
								</thead>
								<tbody>
								<?php
									$i = 1;
									foreach ($modelType->result() as $row) {
								?>
									<tr>
										<td><font size="2"><center><?php echo $i++;?></center></td>
										<td><font size="2"><?php echo $row->mdt_name; ?></td>
										<td><font size="2"><center>
									<img class="edt" src='<?php echo base_url()?>images/icons/color/application_edit.png' />
											</center>
										</td>
										<td><font size="2"><center>
										<img class="del" src='<?php echo base_url()?>images/icons/color/cross.png' tsid="<?php echo $row->mdt_id;?>" />
											</center>
										</td>
									</tr>
								<?php } ?>
								</tbody>	
							</table>
						</div>
						<br>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">

$(".chzn-select").chosen({
	placeholder_text_single: "กรุณาเลือกข้อมูล",

});

</script>
<script type="text/javascript">
	(function($) {
		$(document).ready(function() {
			$('#da-ex-datatable-numberpaging').dataTable( {
				"bDestroy": true,
				"sPaginationType" : "full_numbers",
				"bSortable": false,
				"aaSorting": []
			});
		});
	}) (jQuery);
</script>