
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
            <form class="da-form">
                <div class="da-panel ">                            
                    <table id="da-numberpaging" class="da-table">
                        <thead>
                            <tr style="background:<?php echo $this->config->item('amp_table_color_tr');?>;color:<?php echo $this->config->item('amp_table_color');?>;">
                                <th width="5%" style='text-align:center;'>ลำดับ</th>
                                <th style='text-align:center;'>ชื่ออาจารย์ผู้สอน</th>
                                <th width="15%" style='text-align:center;'>วันที่สร้าง</th>
                            </tr>
                        </thead>
                        <?php
                            foreach ($prs_data as $key => $value) { ?>    
                            
                                <tr class="content-table" onclick="">
                                    <td style='text-align:center;'><?php echo ($key)+1;?></td>
                                    <td><?php echo $value[0]->fname."&nbsp;&nbsp;".$value[0]->lname; ?></td>
                                    <td>
                                    </td>
                                </tr>
                        <?php 
                            }
                        ?>
                        <tbody>    	 
                        </tbody>
                    </table>
                    <div class="da-button-row">
                        <input type="hidden" value="<?php echo $crsId;?>" name="crsId" />
                        <input type="reset" value="Reset" class="da-button gray left" />
                        <input type="submit" value="Submit" class="da-button green" />
                    </div>
                    <div class="da-form-row">
                        <label>Color Sliders</label>
                        <div class="da-form-item">
                            <div class="da-color-slider green" id="color-g" code="45"></div>
                            <div class="da-color-slider red" id="color-r" code="45"></div>
                            <div class="da-color-slider blue" id="color-b" code="45"></div>
                            <div style="width:50px; height:50px;border: 1px solid black" id="ex-color"></div>
                        </div>
                    </div>
                    <span id="val">#B7B4B4</span>
                </div>
                </form>
            </div>
        </div>
    </div>
<script type="text/javascript">
    $(document).ready(function() {
        $(".da-color-slider").slider({
            range: "min",
            value: 45,
            min: 1,
            max: 255, 
            change: function(event, ui) {
                
                $(this).attr('code', ui.value);
                
            },
            slide: function (event, ui) {
                $(this).attr('code', ui.value);
                var r = $("#color-r").attr('code');
                var g = $("#color-g").attr('code');
                var b = $("#color-b").attr('code');
                $("#ex-color").css('background-color', "rgb("+r+","+g+","+b+")");
                $("#val").html("("+r+","+g+","+b+")");
            }
        });
        $(".content-table").hover(function() {
            var r = $("#color-r").attr('code');
            var g = $("#color-g").attr('code');
            var b = $("#color-b").attr('code');
            $(this).css('background-color', "rgb("+r+","+g+","+b+")");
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