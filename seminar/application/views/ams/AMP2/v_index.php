<style>
#table {
	border:1px solid #E0E0E0 ;
}
div.panel-widget {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	border: 1px solid #62cccc;
	margin-bottom: 20px;
	margin-top: 20px;
	position: relative;
	border-radius: 3px;
	transition: all 100ms ease-out 0s;
	box-shadow: #C8C8C8  0.1em 0.1em 0.1em 0.1em;
}
.md-3{
	border: 1px solid #62cccc;
}





</style>
	<div class="row"> 
		<div class="col-xs-12" >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading ">
						<img src="<?php echo base_url();?>images/icons/black/32/cog_5.png" alt="Panel" />
						<strong  style="font-size: 130%;">รายละเอียดข้อมูลจัดการแบบประเมิน<br/></strong></span>   	
				</div>
				<div class="panel-body" >
				
				   <a href="<?php echo base_url()?>index.php/<?php echo $this->config->item('coop_path')?>AMP2/c_textSection/showTextSection">				
					<div class="col-md-4">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
					<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>คำขึ้นต้นส่วน</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">เพิ่มคำขึ้นต้นส่วน <i class="fa fa-level-up"></i></span></div>
						</div>
					</div>
				</a>	  
				 <a href="<?php echo base_url()?>index.php/<?php echo $this->config->item('coop_path')?>AMP2/c_model/showModel">	
					<div class="col-md-4">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>คอลัมน์</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">เพิ่มคอลัมน์แบบประเมิน <i class="fa fa-level-up"></i></span></div>
						</div>
					</div>
				</a> 
				  <a href="<?php echo base_url()?>index.php/<?php echo  $this->config->item('coop_path')?>AMP2/c_rubric/showRubric">	
					<div class="col-md-4">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>รายการเกณฑ์ประเมิน</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">เพิ่มรายการเกณฑ์ประเมิน <i class="fa fa-level-up"></i></span></div>
						</div>
					</div>
				</a> 
					<div class="col-md-4">
				   <a href="<?php echo base_url()?>index.php/<?php echo  $this->config->item('coop_path')?>AMP2/c_sectionScoring/showSectionScoring">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>คะแนนส่วนการประเมิน</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">เพิ่มคะแนนส่วนการประเมิน <i class="fa fa-level-up"></i></span></div>
						</div>
					</div>
				</a>
		</div>
		</div>
		</div>
			
			<div class="col-xs-12 " >
			<div class="panel panel-default panel-widget " data-widget='{"draggable": "false"}'>
				<div class="panel-heading ">
						<img src="<?php echo base_url();?>images/icons/black/32/cog_5.png" alt="Panel" />
						<strong  style="font-size: 130%;"> จัดการสร้างแบบประเมิน<br/></strong></span>   	
				</div>
				<div class="panel-body">	
				   <a href="<?php echo base_url()?>index.php/<?php echo $this->config->item('coop_path')?>AMP2/c_formAssess/showFormAssess">		
					<div class="col-md-4">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
							<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>สร้างแบบประเมิน</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">เพิ่มแบบประเมิน <i class="fa fa-level-up"></i></span></div>
						</div>
					</div>
				</a>	  
				   <a href="<?php echo base_url()?>index.php/<?php echo $this->config->item('coop_path')?>AMP2/c_define_SR/showDefinePeriod">
					<!--div class="col-md-4">
						<div class="info-tile tile-info md-3" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
							<div class="tile-icon"><i class="ti ti-settings"></i></div>
							<div class="tile-body"><strong>กำหนดช่วงเวลา</strong></div>
							<div class="tile-footer"><span class="text-success" style="font-size: 180%;">ตั้งค่าช่วงเวลา <i class="fa fa-level-up"></i></span></div>
						</div>
					</div-->
				</a> 
				 
		</div>
		</div>
		</div> 
</div>



				
				
