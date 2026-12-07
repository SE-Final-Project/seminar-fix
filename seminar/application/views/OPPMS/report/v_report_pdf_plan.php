<?php 
	/*
		Description for Controller/Model/View : 
		Last Update By : Ruksina Prommee
		Last Update : 10/11/2560 
	*/
?>

<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<style>
	.defectlog table {
		border-collapse: collapse;
		width: 620px;
		
		
	}
	.defectlog table tr {
	}
	.defectlog table th {
		border: 1px solid black;
	}
	.defectlog table td {
		border: 1px solid black;
	}
	tr.noBorder td {border: 0; }
	


</style>
<style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
      
    }
</style>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<div align="center">
		<img src="<?php echo base_url(); ?>application/views/OPPMS/test/Logo_OPPMs2.jpg" width="330" height="150">
	</div>
                  
    <!-- detail User-->
   	<h1 class="ppms_h1" align="center">PROJECT PLAN SUMMARY</h1>
		<table width="600" align="center">
			
				<tr>
					<td><b>Student : </b><span style="font-style: normal;"><?php echo $this->session->userdata('UsName'); ?></span></td>					
					<td><b>Date : </b><span style="font-style: normal;"><?php echo $detail->date_start; ?></span></td>
				</tr>
				<tr>
					<td><b>Project : </b><span style="font-style: normal;" ><?php echo $detail->pj_name; ?></span></td>
					<td><b>Program : </b><span style="font-style: normal;" ><?php echo $detail->pg_name; ?></span></td>
				</tr>
				<tr>
					<td><b>Instructor : </b>- </td>
					<td><b>Language : </b><span style="font-style: normal;"><?php foreach($language as $row)echo $row->lang_name." "; ?></span></td>
				</tr>
				
					</h3></td>
		</table>
	<!-- end detail User-->	
	<p class="ppms_h1"></p>
		<div class="defectlog" id="">		
		<center>
			<table class="da-table ppms_table" style="border: none;">
				<tbody>
				
				<tr style="background-color:gray;">
						<th	align ="center" color="white">Time In Phase</th>
						<th	align ="center" color="white">Plan</th>
						<th	align ="center" color="white">Actual</th>
						<th	align ="center" color="white">To Date</th>
						<th	align ="center" color="white">To Date %</th>
				</tr>
				<?php
					$pertodate = 0;
					$percenttodate = 0;
					foreach($time_log as $row){
				?>	
				<tr>
					<td align ="center"><?php echo $row->phs_name; ?></td>
					<td align ="center"><?php ?></td>
					<td align ="center"><?php 
											if( $row->sum_time== NULL) 
												echo "00:00:00";
											else 
												echo $row->sum_time;	?>
					</td>
				
					<td align ="center"><?php if($row->sum_time_todate == NULL) 
											echo "00:00:00"; 
										  else 
											echo $row->sum_time_todate; ?>
					</td>
					<td align ="center"><?php 
											$pertodate = ($row->time_todate/$total->time_todate)*100;
											$percenttodate += number_format($pertodate,2);
											echo number_format($pertodate,2); ?> %
					</td>
				</tr>
				
				<?php }?> 
				<tr>
					<td style="padding-left: 8px;" ><p>Total</p></td>
					<td style="padding-left: 8px;" ><p><?php echo $timeplan->psp_time_e;?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $timeplan->psp_time_a; ?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $total->text_time_todate; ?></p></td>
					<td style="padding-left: 8px;" ><?php 
												if($percenttodate == NULL) 
													echo 0.00;
												else echo $percenttodate;
												?>%
					</td>
				</tr>
				<tr style="border: none;" class="noBorder">
					<td colspan="5" style="color:white;" height = "20" ></td>
				</tr>
				</tbody>
			</table>  
		</center>
		</div>
		
		

		<div class="defectlog" id="">		
		<center>
			<table class="da-table ppms_table" style="border: none;">
				<tbody>
				
				<tr style="background-color:gray;">
						<th	align ="center" color="white">Defects Injected</th>
						<th	align ="center" color="white">Plan</th>
						<th	align ="center" color="white">Actual</th>
						<th	align ="center" color="white">To Date</th>
						<th	align ="center" color="white">To Date %</th>
				</tr>
				<?php
					$pertodate = 0;
					$percenttodate = 0;
					$percenttodate1 =0;
					foreach($time_log as $row){
				?>	
				<tr>
					<td align ="center"><?php echo $row->phs_name; ?></td>
					<td align ="center"><?php ?></td>
					<td align ="center"><?php echo $row->sum_inject;	?></td>
					<td align ="center"><?php echo $row->sum_inject_todate; ?></td>
					<td align ="center"><?php 
											if($total->total_inject != 0){
												$pertodate1 = ($row->sum_inject_todate/$total->total_inject)*100;
												$percenttodate1 += number_format($pertodate1,2);
												echo number_format($pertodate1,2); 
											}else{
												echo 0;
											}
										?> %
					</td>
				</tr>
				
				<?php }?> 
				<tr>
					<td style="padding-left: 8px;" ><p>Total</p></td>
					<td style="padding-left: 8px;" ><p><?php echo "0";?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $total->inject; ?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $total->total_inject; ?></p></td>
					<td style="padding-left: 8px;" ><?php  if($percenttodate1 == NULL) echo "0.00";
											else{ echo $percenttodate1;}
															   ?>%</td>
				</tr>
				<tr style="border: none;" class="noBorder">
					<td colspan="5" style="color:white;" height = "20" ></td>
				</tr>
				</tbody>
			</table>  
		</center>
		</div>
		
		
		<div class="defectlog" id="">		
		<center>
			<table class="da-table ppms_table" style="border: none;">
				<tbody>
				
				<tr style="background-color:gray;">
						<th	align ="center" color="white">Defects Remove</th>
						<th	align ="center" color="white">Plan</th>
						<th	align ="center" color="white">Actual</th>
						<th	align ="center" color="white">To Date</th>
						<th	align ="center" color="white">To Date %</th>
				</tr>
				<?php
					$pertodate = 0;
					$percenttodate = 0;
					$percenttodate2 =0;
					foreach($time_log as $row){
				?>	
				<tr>
					<td align ="center"><?php echo $row->phs_name; ?></td>
					<td align ="center"><?php ?></td>
					<td align ="center"><?php echo $row->sum_remove;	?></td>
					<td align ="center"><?php echo $row->sum_remove_todate; ?></td>
					<td align ="center"><?php 
											if($total->total_remove != 0){
												$pertodate2 = ($row->sum_remove_todate/$total->total_remove)*100;
												$percenttodate2 += number_format($pertodate2,2);
												echo number_format($pertodate2 ,2);					
											}else{
												echo 0;
											}
										?> %
					</td>
				</tr>
				
				<?php }?> 
				<tr>
					<td style="padding-left: 8px;" ><p>Total</p></td>
					<td style="padding-left: 8px;" ><p><?php echo "0";?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $total->remove; ?></p></td>
					<td style="padding-left: 8px;" ><p><?php echo $total->remove; ?></p></td>
					<td style="padding-left: 8px;" ><?php  if($percenttodate2 == NULL){
												echo "0.00";
												}else{ 
												echo $percenttodate2; }?> %
												
					</td>
				</tr>
				<tr style="border: none;" class="noBorder">
					<td colspan="5" style="color:white;" height = "20" ></td>
				</tr>
				</tbody>
			</table>  
		</center>
		</div>
	</div>
	
<script>
	$(document).ready(function(){
		// window.print();
	});
</script>

			