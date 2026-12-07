
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/style.css" />   
<script type="text/javascript">  
$(document).ready(function() {

});     
</script>
  
  
         <!-- สร้าง Input เอาเองนะ -->
        
		
		
		
		<!-- DETAIL -->
        <div style="width:100%; height:100%; display:flex;">
        <div class="grid_3" style="width:50%; margin:auto auto;">
            <div class="da-panel-widget" style="border-radius: 40px;">
            <h1 style="margin-bottom: 0px;"> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;">รายวิชา</b></h1>
            <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
                <div class="da-panel ">                            
                    <table id="da-numberpaging" class="da-table">
                        <thead>
                            <tr style="background:<?php echo $this->config->item('amp_table_color_tr');?>;color:<?php echo $this->config->item('amp_table_color');?>;">
                                <th width="5%" style='text-align:center;'>ลำดับ</th>
                                <th style='text-align:center;'>รายการ</th>
                                <th width="15%" style='text-align:center;'>วันที่สร้าง</th>
                            </tr>
                        </thead>
                        <?php
                            foreach ($crsId->result() as $key => $value) { ?>    
                            
                                <tr class="content-table" onclick="myFunction('<?php echo $value->coCrsId;?>', '<?php echo $value->crsCode."&nbsp;&nbsp;".$value->crsName; ?>')">
                                    <td style='text-align:center;'><?php echo ($key)+1;?></td>
                                    <td><?php echo $value->crsCode."&nbsp;&nbsp;".$value->crsName; ?></td>
                                    <td>
                                    <?php 
                                        foreach ($prsId[$value->coCrsId] as $key2 => $value2) { 
                                            if($value2->coPrsId != NULL){
                                                echo $value2->coPrsId." ";
                                            }
                                        } 
                                    ?>
                                    </td>
                                </tr>
                        <?php 
                            }
                        ?>
                        <tbody>    	 
                        </tbody>
                    </table>
                    <input type="color" id="color-pick" value="#B7B4B4">
                </div>
            </div>
        </div>
    </div>
<script type="text/javascript">
    $(document).ready(function() {
        $(".content-table").hover(function() {
            $(this).css('background-color', $("#color-pick").val());
            $(this).css('cursor', 'pointer');

        }, function(){
            $(this).css("background-color", "");
        });
        $('#da-numberpaging').dataTable( {
            "bDestroy": true,
            sPaginationType: "full_numbers",
            "bSortable": false,
            "aaSorting": []
        });

    });

    function myFunction(crsId,crsName) {
        var txt;
        var r = confirm("ต้องการกำหนดประเมินรายวิชา "+crsName+"\nใช่หรือไม่ ?");
        console.log(r);
        if (r == true) {
            window.location = "<?php echo site_url("AMP/c_define_Teacher/define_crs/"); ?>/"+crsId;
        } else {
            //txt = "You pressed Cancel!";
        }
    }

</script>