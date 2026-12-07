<?php 
	/*
		Description for Controller/Model/View :
		Last Update By : Adisorn Ponjaroenrat
		Last Update : 15/09/2558 
	*/
?>
<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">

<script>
	$(document).ready(function(){
		$('#choose_hw').validate({ // initialize the plugin
			rules: {
				program_name: {
					required: true
				}
			}
		});
		
		
		$("#button_send_homework").click(function(){
			$("#choose_homework").dialog({
				resizable: false,
				title:'เลือกการบ้านที่ต้องการส่ง',
				height:'auto',
				modal: true,
				width: '1200',
				buttons: {
					"ยกเลิก": function() {
						$( this ).dialog( "close" );
					}
					
				}	//ปิดปุ่ม button	
			});		//Close Dialog Choose_homework
		
		});
	});

</script>



<div style="clear: both;margin-left:13%;">
	<button id="button_send_homework" class="da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" aria-disabled="false" ><span class="ui-button-text"><img src="<?php echo base_url(); ?>/images/icons/black/32/book.png" />    ส่งการบ้าน</span></button>
</div><!-- ปุ่มส่งการบ้าน -->



<div id="choose_homework" style="display:none;">
	<form class="da-form" id="choose_hw">	
    <!-- Content Area -->	
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
			<?php //(is_array($tmp)<>0) ?>
				<h1 class="ppms_h1">เลือกการบ้านที่ต้องการส่ง</h1>	
				<br>
				<div class="da-panel-content with-padding">
					<table  class="da-table ppms_table">
						<thead>
							<tr>
								<th style="display:none;">No.</th>
								<th><b>ลำดับ</b></th>
								<th><b>หัวข้อการบ้าน</b></th>
								<th><b>ชนิด PSP</b></th>
								<th><b>กำหนดส่ง</b></th>
								<th><b>สถานะส่งงาน</b></th>
								<th><b>อาจารย์ผู้สั่ง</b></th>
							</tr>
						</thead>
						<tbody>
							<?php $count_row = 1; ?>
							<tr>
								<td><center> <?php echo $count_row;?></center></td>
								<td><?php echo "Sky Train"; ?></td>
								<td><?php echo "PSP 0"; ?></td>
								<td><?php echo "19 กันยายน 2558"; ?></td>	
								<td><?php echo "SUCCESS"; ?></td>		
								<td><?php echo "อาจารย์นวลศรี เด่นวัฒนา"; ?></td>
                            </tr> 
							<?php $count_row++; 
							$count_row--;//End Loop Foreach ?>
						</tbody>
					</table>
				</div>	
			</div>	
	</form>		
</div>
 