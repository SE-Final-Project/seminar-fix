<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>css/amis_css/panel_amis.css">
<script type="text/javascript">
	(function($) {
	$(document).ready(function(e) {
		$( ".da-panel-content" ).sortable({
			connectWith: ".da-panel-content",placeholder: "ui-state-highlight2"
			});
		$( ".System" ).addClass( "ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" )
		.find( ".System-header" )
		.addClass( "ui-widget-header ui-corner-all" )
		.end()
		.find( ".System-content" );
		$( ".System-header .ui-icon" ).click(function() {
		$( this ).parents( ".System:first" ).find( ".System-content" ).toggle();
		});
		$( ".UMS-da-panel-content" ).disableSelection();
		
		$( ".Menu-content" ).sortable({
			connectWith: ".SubMenu",placeholder: "ui-state-highlight3"
			});
		
		$( ".Sub-content" ).sortable({
			connectWith: ".SubSubMenu",placeholder: "ui-state-highlight3"
			});
  
		$( ".SubSub-content" ).sortable({
			connectWith: ".Sub3Menu",placeholder: "ui-state-highlight3"
			});
  
		$( ".Sub3-content" ).sortable({
			connectWith: ".Sub4Menu",placeholder: "ui-state-highlight3"
			});
  
		
		
	});
}) (jQuery);
</script>
<style>
.weight-input{
	width:150px; 
	background:#AAAAAA; 
	float:right;
}
</style>
<style>
.info-tile .tile-heading  {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	margin-bottom: 20px;
	margin-top: 10px;
	position: relative;
}
.panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}
.btn {
  font-size: 20px;
font-family: "TH SarabunPSK";
}
.panel-heading{
	color: #000000;
}
.form-control {
	 width: 100%;
    height: 36px;
	font-family: "TH SarabunPSK";
  font-size: 24px;
    padding: 12px;
}
.control-label {
	font-family: "TH SarabunPSK";
    font-size: 28px;
    padding: 10px;
}

.info-tile{
	border: 1px solid #62cccc;
    margin-bottom: 20px;
    margin-top: 20px;
    position: relative;
    border-radius: 3px;
    transition: all 100ms ease-out 0s;
    box-shadow: #C8C8C8 0.1em 0.1em 0.1em 0.1em;
}
</style>
<div class="row"> 
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
			        
						<i class="fa fa-pencil-square-o" style="color: #FFFFFF"><strong  style="font-size: 130%;"><?php if(isset($title)) { echo "ลำดับส่วนย่อยหรือประเภทคำถามของแบบประเมิน (".$title.")"; }else{ echo "<font style='color:black'>กรุณาสร้างส่วนย่อยหรือประเภทของคำถามของแบบประเมินก่อน!</font>"; $check=1;}?><br/></strong> </b></i>
						
					
				</div>
				
			   <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
				<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>
				
								<form class="da-form" method="post" action="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_sequen_weight/saveSeqSubSA"?>">
                                <div class="da-panel-content with-padding">
									<?php if(isset($check)){ ?>
										&nbsp;&nbsp;&nbsp;<img src="<?php echo base_url()?>images/icons/color/arrow_right.png" alt="">
										&nbsp;<a href="<?php echo site_url().$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $af_id;?>/<?php echo "creSmdt".$sa_id;?>">สร้างส่วนย่อย</a>
										&nbsp;<img src="<?php echo base_url()?>images/icons/color/arrow_left.png" alt="">
									<?php } ?>
									<!--<?php //else{ ?>
										&nbsp;<a href="<?php echo site_url().$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $af_id;?>/<?php echo "creSmdt".$sa_id;?>">เพิ่มส่วนย่อย</a>
									<?php //} ?>-->
									<?php  	$I= 1;
									if(isset($SubAll)){
									foreach( $SubAll as $main ) { ?>
									<div class="Menu">
										<div class="Menu-header" style="background-color: #D3D3D3; border-color: black;">
											<div class="Desc">
												<a style="color:blue" title="คลิกเพื่อลำดับข้อคำถาม" href="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_sequen_weight/showSequenQT/".$main['smdt_id']."/".$main['smdt_sa_id']."/".$main['smdt_mdt_id']."/".$af_id;?>">
												<?php echo $I."."." ".$main['mdt_name']." (".$main['mdt_name_eng'].")";?>
												</a> 
												<input type="hidden" name="af_id" value="<?php echo $main['sa_af_id']?>"/>
												<input type="hidden" name="Seq[]" value="<?php echo $main['smdt_id']?>"/>
												<input type="hidden" name="sa_id" value="<?php echo $main['sa_id']?>"/>
											</div>

										</div>
										
													
												
									</div>
									<?php $I++ ;} }?>
									
								</div>
								<?php if(isset($title)) { ?>
								<div class="da-panel-content">
									<div class="da-button-row">
										<div class="Add">
											<div class="Menu-header">
												<div class="Desc">
												<!--	<input id="submit" type="submit" value="บันทึก" name="submit" class="da-button green-clean da-tooltip-s right" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก"></input>-->
														<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
															<button class="btn-success btn pull-right">บันทึก</button>		
														</div>
												</div>
								</form>
											</div>
										</div>
									</div>
								</div>
								<?php } ?>
                                
								
								
							</div>
                    
						</div>
                
					</div>
            
				</div>