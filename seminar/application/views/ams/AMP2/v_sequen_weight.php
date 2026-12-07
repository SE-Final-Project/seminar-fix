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
			<div class="info-tile tile-info md-3" >
				<div class="tile-heading">
			        <span class="da-panel-title" >
						<img src="<?php echo base_url();?>images/icons/black/32/cog_5.png" alt="Panel" />
						<strong  style="font-size: 130%;"><?php if(isset($title)) { echo "ลำดับคำถาม (".$title.")"; }else{ echo "<font style='color:red'>กรุณาสร้างคำถามก่อน!</font>"; $check=1;}?><br/></strong>
					</span> 
				</div>
				
			   <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
				<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>    	
		<form class="da-form" method="post" action="<?php echo base_url()."index.php/".$this->config->item("amp_path")."c_sequen_weight/saveSeqQT"?>">
        <div class="da-panel-content with-padding">
			<?php if(isset($check)){ ?>
				&nbsp;&nbsp;&nbsp;<img src="<?php echo base_url()?>images/icons/color/arrow_right.png" alt="">
				&nbsp;<a href="<?php echo site_url().$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $af_id;?>/<?php echo "creQt".$smdt_id;?>">สร้างคำถาม</a>
				&nbsp;<img src="<?php echo base_url()?>images/icons/color/arrow_left.png" alt="">
			<?php } ?>
			<!--<?php //else{ ?>
				&nbsp;<a href="<?php echo site_url().$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $af_id;?>/<?php echo "creQt".$smdt_id;?>">เพิ่มคำถาม</a>
			<?php //} ?>-->
		<input type="hidden" name="type" value="<?php echo $type?>"/>
			<?php  	$I= 1;
					$J= 1;
					$K= 1;
					$L= 1;
					$M= 1;
				foreach( $question as $main ) { ?>
					<input type="hidden" name="af_id" value="<?php echo $main['sa_af_id']?>"/>
					<input type="hidden" name="sa_id" value="<?php echo $main['sa_id']?>"/>
					<input type="hidden" name="smdt_id" value="<?php echo $main['smdt_id']?>"/>
				<?php if ($main['sqtmdt_level']==0||$main['sqtmdt_parent']==NULL){?>
			<div class="Menu">
				<div class="Menu-header" style="background-color: #D3D3D3; border-color: black;">
					<div class="Desc" style="color:blue">
						<?php echo $I."."." ".$main['qt_detail'];?> 
						
						<input type="hidden" name="Seq[]" value="<?php echo $main['sqtmdt_id']?>"/>
					</div>
				</div>
				<div class="Menu-content">
				<?php $J = 1;?>
				<?php 	foreach ($question as $sub) {
					
					
					if($sub['sqtmdt_parent']==$main['sqtmdt_id']) {  
						$i=0;
						foreach($question as $sub2count) {
						if($sub2count['sqtmdt_parent']==$sub['sqtmdt_id']) {
							$i++;
							foreach($question as $sub3count) {
							if($sub3count['sqtmdt_parent']==$sub2count['sqtmdt_id']) {
							$i++;
								foreach($question as $sub4count) {
								if($sub4count['sqtmdt_parent']==$sub3count['sqtmdt_id']) {
								$i++;
								}}
							}}
						}}
						
					?>
					
					<div class="SubMenu" style="margin-bottom:<?php echo $i*39.2?>px">
						<div class="Sub-header">
							<div class="Desc" style="color:blue">
								<?php echo $I.".".$J." ".$sub['qt_detail']; ?>
								
								<input type="hidden" name="Seq[]"  value="<?php echo $sub['sqtmdt_id']?>"/>
							</div>
						
						</div>
							
						<div class="Sub-content">
							<?php $K = 1;?>
							<?php 	foreach ($question as $subsub) {
								
								
								if($subsub['sqtmdt_parent']==$sub['sqtmdt_id']) { 
							
								$j=0;
								foreach($question as $sub3count) {
								if($sub3count['sqtmdt_parent']==$subsub['sqtmdt_id']) {
								$j++;
									foreach($question as $sub4count) {
									if($sub4count['sqtmdt_parent']==$sub3count['sqtmdt_id']) {
									$j++;
									}}
								}}
							
							?>
							<div class="SubSubMenu" style="margin-bottom:<?php echo $j*29.5?>px">
								<div class="SubSub-header">
									<div class="SSDesc" style="color:blue">
										<?php  echo $I.".".$J.".".$K." ".$subsub['qt_detail']; ?>
										
										<input type="hidden" name="Seq[]" value="<?php echo $subsub['sqtmdt_id']?>" />
									</div>
								
								</div>
								<div class="SubSub-content">
								<?php $L = 1;?>
								<?php 	foreach ($question as $sub3) {
									
									if($sub3['sqtmdt_parent']==$subsub['sqtmdt_id']) { 
									
									$k=0;
									foreach($question as $sub4count) {
									if($sub4count['sqtmdt_parent']==$sub3['sqtmdt_id']) {
									$k++;
									}}
									?>
									<div class="Sub3Menu" style="margin-bottom:<?php echo $k*29.9?>px">
										<div class="Sub3-header">
											<div class="S3Desc" style="color:blue">
												<?php  echo $I.".".$J.".".$K.".".$L." ".$sub3['qt_detail']; ?>
												
												<input type="hidden" name="Seq[]"  value="<?php echo $sub3['sqtmdt_id']?>"/>
											</div>
											<div class="S3Opt">
												
												
												<?php  $count=0;
												foreach($question as $countsub4){
												if($countsub4['sqtmdt_parent']==$sub3['sqtmdt_id']){
												$count++;}}
												?>
												
											</div>
										</div>
										<div class="Sub3-content">
										<?php $M = 1;?>
										<?php 	foreach ($question as $sub4) {
											
											if($sub4['sqtmdt_parent']==$sub3['sqtmdt_id']) { 
											?>
											<div class="Sub4Menu">
												<div class="Sub4-header">
													<div class="S4Desc" style="color:blue">
														<?php  echo $I.".".$J.".".$K.".".$L.".".$M." ".$sub4['qt_detail']; ?>
														
														<input type="hidden" name="Seq[]"  value="<?php echo $sub4['sqtmdt_id']?>"/>
													</div>
													
												</div>
											</div>
											<?php  $M++;}
											} ?>
										</div>
									</div>
									<?php  $L++;}
									} ?>
								</div>
							</div>
							<?php  $K++;}
							} ?>
						</div>
					</div>
					<?php $J++; } }?>
				</div>
			</div>
			<?php $I++ ;}}?>
			
		</div>
		<?php if(isset($title)) { ?>
		<div class="da-panel-content">
			<div class="da-button-row">
				<div class="Add">
					<div class="Menu-header">
						<div class="Desc">
							<!--<input id="submit"type="submit" value="บันทึก" name="submit" class="da-button green-clean da-tooltip-s right" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก"></input>-->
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