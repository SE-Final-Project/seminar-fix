<?php 
	/*
		Description for Controller/Model/View : View สำหรับแสดงรายงานของข้อผิดพลาด
		Last Update By : Ruksina Prommee
		Last Update : 10/11/2560 
	*/
?>


<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<style>
	.timelog table{
		border-collapse: collapse;
	}
	.timelog table tr {
		
	}
	.timelog table th {
		border: 1px solid black;
	}
	.timelog table td {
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

<div align="center"><img src="<?php echo base_url(); ?>application/views/OPPMS/test/Logo_OPPMs2.jpg" width="330" height="150"></div>
	<!-- detail User-->
	<h1 class="ppms_h1" align="center">TIME LOG</h1>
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
	<p class="ppms_h1"></p>
				<div class="timelog" >					
					<table class="da-table ppms_table" style="border: none;" >
						<?php
						
						$i=1;
                            
							foreach($TL->result() as $row){
						?>	
						<tr style="background-color:gray;">
							<td align = "center" color = "white">ID        </td>
							<td align = "center" color = "white">Phase     </td>
							<td align = "center" color = "white">Program   </td>
							<td align = "center" color = "white">Start Time</td>
							<td align = "center" color = "white">Stop Time </td>
							<td align = "center" color = "white">Int. Time </td>
							<td align = "center" color = "white">Del. Time </td>
						</tr>
                        <tr >
							<td align ="center"><?php echo $i++; ?></td>
							<td align ="center"><?php echo $row->phs_name; ?></td>
							<td align ="center"><?php echo $row->pg_name; ?></td>
							<td align ="center"><?php echo substr($row->timl_start,11); ?></td>
							<td align ="center"><?php echo substr($row->timl_stop,11); ?></td>
							<td align ="center"><?php echo $row->timl_interp; ?></td>
							<td align ="center"><?php echo $row->timl_delta; ?></td>
						</tr>
						<tr>
							<td colspan="1">Description</td>
							<td colspan="6" style="padding-left: 5px;" ><?php echo $row->timl_desc; ?></td>
						</tr>
						<tr style="border: none;" class="noBorder">
							<td colspan="5" style="color:white;" height = "20" ></td>
						</tr>
						<?php } ?> 
					</table>
                 </div>    
	</div>
<script>
	$(document).ready(function(){
		window.print();
	});
</script>	     

<!-- end detail User-->											
