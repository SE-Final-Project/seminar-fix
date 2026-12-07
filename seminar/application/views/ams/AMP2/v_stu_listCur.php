
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/tinybox.js"></script>
<!-- Add fancyBox main JS and CSS files -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/style.css" />   
<script type="text/javascript">
  $( document ).ready(function() {
    $( "#da-icon-tab" ).tabs();
  });
  
	$(document).ready(function() {
		$(".fancy").fancybox({
			'height' 			: '70%',
			'width' 			: '80%',
			'transitionIn'		: 'none',
			'transitionOut'		: 'none',
			'type'				: 'iframe',
			'onClosed'			: 
				function() {document.getElementById("da-form").submit();}
		});
	});		
	
	function removeList(id){
		if(confirm("Are you sure?")){
			var url = "<?php echo site_url()."/AMP/regist/c_Criteria/deleteC/";?>";
			$.post(url,{rb_id : id}).success(function(data){
				window.location.reload();
			});
		}
	}
		
	function updateConf(id){
		if(confirm("Are you sure?")){
			var url = "<?php echo site_url()."/AMP/regist/c_Criteria/confirmC/";?>";
			$.post(url,{rb_id : id}).success(function (){
				window.location.reload();
			});
		}
	}
</script>
<style>
	img:hover {
		cursor : pointer;
	}
	th{
		text-align : center;
		font-weight : bold;
	}
</style>



<div class="grid_4_center">
	<div class="da-panel-widget" style="border-top-right-radius:40px;">
		<?php if($asse->num_rows() > 0){ ?>
		<h1 style="margin-bottom: 0px; "> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;">แบบประเมินหลักสูตร</b></h1>
        <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
		<div class="da-panel">
            <div class="da-panel-content" style="border-top:1px solid #cacaca;">
            	<table class="da-table" style="border-top:1px solid #cacaca;">
                	<tr>
	                	<th>อันดับ</th>
	                	<th>หลักสูตร</th>
	                	<th>ผลการดำเนินการ</th>
	                </tr>
	                <?php $i=0; ?>
	                <?php foreach ($asse->result() as $row) { $i++;?>
	                	<tr>
	                		<td style="text-align:center"><?php echo $i; ?></td>
                    		<td>
                    			<?php if($row->asr_id == NULL){?>
                   					<a href="<?php echo site_url().$this->config->item('amp_path');?>c_stu_list/assessForm_4/<?php echo $row->ag_id; ?>">
                   						<?php echo $row->ag_id; ?><?php echo $row->curName; ?>
                   					</a>	
                   				<?php }else{ ?>
                   					<?php echo $row->curName; ?>
                   				<?php } ?>	
							</td>
                   			<td style="text-align:center">
                   				<?php if($row->asr_id == NULL){?>
                   					ยังไม่ประเมิน
                   				<?php }else{ ?>
                   					ประเมินสำเร็จ	
                   				<?php } ?>
                   			</td>
                   		</tr>  
                   	<?php } ?>		
                </table>
            </div>
		</div>
		<?php } ?>
<!--
		<h1 style="margin-bottom: 0px; "> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;">แบบประเมินอาจารย์</b></h1>
        <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
		
		<div class="da-panel">
            
            <div class="da-panel-content" style="border-top:1px solid #cacaca;">
            	
                <table class="da-table" style="border-top:1px solid #cacaca;">
                	
	                	<tr>
	                		<th>อันดับ</th>
	                		<th>รายวิชา</th>
	                		<th>ผลการดำเนินการ</th>
	                	</tr>
	                	<?php $i=0; ?>
	                	<?php foreach ($asse->result() as $row) { $i++;?>
	                		<tr>
	                			<td style="text-align:center"><?php echo $i; ?></td>
                    			<td>
                    					
								</td>
                    			<td style="text-align:center">
                    				
                    			</td>
                    		</tr>
               			<?php } ?>	
                </table>
            </div>
		</div>
-->


		<br/>
		<div class="da-form">	
			<fieldset class="da-form-inline" style="border-color:#3399cc;">
			<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>หมายเหตุ</b></legend>
			<div class="da-form-row" style="color:red;font-weight:bold;"> 
					<div class="da-form-item" >
						<label style='width:550px;'>
							ใช้เมาส์คลิกที่รายวิชาเพื่อทำแบบประเมิน
							<br>
						</label>
					</div>
				</div>
						
			</fieldset>
		</div>
	</div>
</div>
