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
	.defectlog table{
		border-collapse: collapse;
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

<div align="center"><img src="<?php echo base_url(); ?>application/views/OPPMS/test/Logo_OPPMs2.jpg" width="330" height="150"></div>
	<!-- detail User-->
	<h1 class="ppms_h1" align="center">DEFECT LOG</h1>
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
			<table class="da-table ppms_table" style="border: none;">
				<tbody>
				<?php
	
				$i=1;
  
					foreach($defect->result() as $row1){
				?>	
				<tr style="background-color:gray;">
						<th	align ="center" color="white">ID</th>
						<th	align ="center" color="white">Defect Type</th>
						<th	align ="center" color="white">Inject</th>
						<th	align ="center" color="white">Remove</th>
						<th	align ="center" color="white">Fix Time</th>
				</tr>
				<tr>
					<td align ="center"><?php echo $i++; ?></td>
					<?php if($row1->dfl_desc ==NULL){ ?>
					<td align ="center"><?php echo "-" ?></td>
					<td align ="center"><?php echo "-" ?></td>
					<td align ="center"><?php echo "-" ?></td>
					<td align ="center"><?php echo "-" ?></td>
					<?php }else{ ?>
					<td align ="center"><?php echo $row1->dft_name; ?></td>
					<td align ="center"><?php echo $row1->inject; ?></td>
					<td align ="center"><?php echo $row1->remove; ?></td>
					<td align ="center"><?php echo $row1->dfh_time; ?></td>
					<?php } ?>
				</tr>
				<tr>
					<td colspan="1"><center>Description</center></td>
					<?php if($row1->dfl_desc ==NULL){ ?>
					<td colspan="4" style="padding-left: 5px;" ><?php echo "-" ?></td>
					<?php }else{ ?>
					<td colspan="4" style="padding-left: 5px;" ><?php echo $row1->dfl_desc; ?></td>
					<?php } ?>
					
				</tr>
				<tr style="border: none;" class="noBorder">
					<td colspan="5" style="color:white;" height = "20" ></td>
				</tr>
				<?php }?> 
				
				</tbody>
			</table>
		 </div>    
</div>
<script>
	$(document).ready(function(){
		window.print();
	});
</script>	

