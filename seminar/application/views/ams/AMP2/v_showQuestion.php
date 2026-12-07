<link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" /> 
<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>
<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<script type="text/javascript">
	function delete_model(qtId){
		if(confirm("ยืนยันการลบใช่หรือไม่?"))
			sendForm("<?php echo site_url()."/".$this->config->item("amp_path")."c_question/delete_question_detail";?>",{qtId:qtId},"post");
	}
</script>

<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->
	<div id="da-content-area">
		<div class="grid_2_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url().$this->config->item("icon_black"); ?>16/pencil.png" alt="" />
                        <b>กำหนดคำถาม</b>
                    </span>
                </div>
				<div class="da-panel-content">
					<?php echo form_open($this->config->item("amp_path")."c_model/insert_model", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "da-form"));?>
						<div class="da-form-row">
							<label style="width:20%;margin-left:3em;"><b>รายละเอียด<span class="required">*</span></b></label>
							<div class="da-form-col-5-8">
								<input type="text" name="qtDetail" id="qtDetail" />
							</div>
						</div>
						<div class="da-form-row">
							<label style="width:20%;margin-left:3em;"><b>เชิงลบ</b></label>
							<div class="da-form-col-5-8">
								<input type="text" name="qtNegative" id="qtNegative" />
							</div>
						</div>
						<div class="da-button-row">
							<input type="reset" value="เคลียร์" id="clear" name="clear" title="คลิกเพื่อเคลียร์ข้อมูล" class="da-button red-clean left da-tooltip-s" style="height:50px; font-size:20px"/>
                            <input type="submit" value="บันทึก" name="submit" class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก"  />
						</div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>
		

		<div class="grid_2_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
                        <b>แสดงรายการ</b>
                    </span>
                </div>
				
				<div class="da-form">
					<div class="da-panel-content">
						<table id="da-ex-datatable-numberpaging" class="da-table">
							<thead>
								<tr>
									<th style="text-align:center;width:10%;">ลำดับ</th>
									<th style="text-align:center;width:70%;">รายการ</th>
									<th style="text-align:center;width:20%;">เครื่องมือ</th>
								</tr>
							</thead>
							<tbody>
							<?php $n=0;foreach($qt->result() as $rqt){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$n;?></td>
									<td><?php echo $rqt->qt_detail;?></td>
									<td><center>
										<img class="da-tooltip-sw link" title="แก้ไข" onclick="update_model(<?php echo $rqt->qt_id;?>);" src="<?php echo base_url().$this->config->item("icon_color")."application_edit.png";?>" />
									<?php if($rqt->used){ ?>
										<img class="da-tooltip-sw link" title="ลบ" onclick="delete_model(<?php echo $rqt->qt_id;?>);" src="<?php echo base_url().$this->config->item("icon_color")."bin_closed.png";?>" />
									<?php }else {?>	
										<img class="dont" src="<?php echo base_url().$this->config->item("amp_image")."bin_dark.png";?>" />
									<?php }?>
									</center></td>
								</tr>
							<?php }?>
							</tbody>	
						</table>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>