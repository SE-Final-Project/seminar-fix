<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/tinybox.js"></script>
<!-- Add fancyBox main JS and CSS files -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/style.css" />   
<script type="text/javascript">
  
  
    $(document).ready(function() {
    $(".fancy").fancybox({
        'height'            : '70%',
        'width'             : '80%',
        'transitionIn'      : 'none',
        'transitionOut'     : 'none',
        'type'              : 'iframe',
        'onClosed'          : 
            function() {document.getElementById("da-form").submit();}
    });
    });     
</script>
  
  
         <!-- สร้าง Input เอาเองนะ -->
        
		
		
		
		<!-- DETAIL -->
        <div class="grid_3">
            <div class="da-panel-widget" style="border-top-right-radius:40px; border-bottom-right-radius:40px">
            <h1 style="margin-bottom: 0px;"> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;"> ประเทศ</b></h1>
            <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
             <div class="da-panel ">                            
                               <table id="da-ex-datatable-numberpaging" class="da-table">
                                <thead>
                                    <tr style="background:<?php echo $this->config->item('amp_table_color_tr');?>;color:<?php echo $this->config->item('amp_table_color');?>;">
                                        <th width="5%" style='text-align:center;'>ลำดับ</th>
                                        <th style='text-align:center;'>รายการ</th>
                                        <th width="15%" style='text-align:center;'>วันที่สร้าง</th>
                                        <th width="20%" style='text-align:center;'>ดำเนินการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                
                                     <tr onmouseover="this.style.background='<?php echo $this->config->item('amp_table_color2');?>'" onmouseout="this.style.background=''">
                               <?php 
							   foreach($county->result() as $row) {//วนเอาค่าออกมาแสดงผล
							   ?>
										<td><font size="2"><?php echo $i ?><center></td>
                                        <td><font size="2"><?php echo $row->name ?><center></td>
                                        <td><font size="2"><?php echo $row->number ?><center></td>
                                        <td><font size="2"><center>
                                        
										
										<a href="<?php echo base_url();?>index.php/AMP/regist/c_Section/sec_form/">
                                            <img src="<?php echo base_url(); ?>/images/icons/color/cog.png" /></a> |
                                        <img src="<?php echo base_url(); ?>/images/icons/color/application_edit.png"/> |
                                        <img src="<?php echo base_url(); ?>/images/icons/color/cross.png"/> |
                                        
										</td>
                                     </tr>
							   <?php } ?>	 
                                </tbody>
                            </table>
                               
                
            </div>
        </div>

         <script type="text/javascript">
        (function($) {
                $(document).ready(function() {
                       // $('#da-ex-datatable-default').fnDestroy();
                        $('#da-ex-datatable-numberpaging').dataTable( {
                            "bDestroy": true,
                            sPaginationType: "full_numbers",
                            "bSortable": false,
                            "aaSorting": []
                        });
                    });
        }) (jQuery);
            </script>