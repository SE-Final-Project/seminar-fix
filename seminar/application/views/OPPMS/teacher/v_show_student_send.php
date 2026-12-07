  <!--Stylesheet -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
  <!-- Chosen Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
  <!-- Demo JavaScript Files -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/elastic/jquery.elastic.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/demo/demo.form.js"></script>
  <!-- jGrowl Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<style>
	
	{
		width: 100%;
	}
	#setfont{
		width:25%;
            text-align: center;
       }
       .check_data{
           display:none;
       }
       .shoe_data{
           
           display:block;
           
       }
       
			
	
        

</style>
<div id="da-content-wrap" class="clearfix">
    <!-- Content Area -->
    <div id="da-content-area">

			<div class="grid_4" >
										
				<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
					<h1 class="ppms_h1">รายงานส่งการบ้าน</h1>
	
					<br>
					<div class="da-panel-content">
						
					<table  id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
                            <tr>
                                <th>ลำดับที่</th>
                                <th>รหัสนิสิต</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>โปรแกรม</th>
                                <th>ชนิด psp</th>
                              
                                
                            </tr>
                        </thead>
                        <tbody >
                          <?php 
						  $i=1;
							foreach($rs_chw as $row){?>
                            <tr >
                                <td ><?php echo $i++;?></td>
                                <td ><?php echo $row->pj_std_id;?></td>
								<td><?php echo $row->UsName;?></td>
								<td><?php echo $row->pg_name;?></td>
								<td><?php echo $row->pspt_name;?></td>
                              
                            </tr>
							<?php }?>
                        </tbody>
				
					</table>
				
					</div>
				</div>
			</div>
	</div> <!-- da content area -->
																	
</div> <!-- da content wape -->


	
	
<script>
		
</script>