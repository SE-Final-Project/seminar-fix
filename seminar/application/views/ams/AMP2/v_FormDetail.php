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
  
<script type="text/javascript">
	function FullAndSpit() {
		var check = document.getElementById("okkk");
		if(check.style.display == "none"){
			$("#okkk2").removeClass("grid_4")
			document.getElementById("okkk").style.display = "";
		
		}else{
			document.getElementById("okkk").style.display = "none";
			$("#okkk2").toggleClass( "grid_4" );
		}
	}
</script> 


<div class="grid_1" id="okkk" >
        <div class="da-panel-widget" style="border-top-left-radius:40px; border-bottom-left-radius:40px;" id="demos">
            <h2 style="margin-bottom: 0px;"> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;"> เพิ่มองค์ประกอบ</b></h2>
            <div style="text-align:left;border-bottom: solid 2px;"></div>
            <div style="text-align:left;border-bottom: solid 2px;"></div>   
            
            </br>
            <?php
                	foreach ($model->result() as $rows) { 
             ?>
            <ul class="da-summary-stat">
                <li>
                    <a class="fancy" href="<?php echo base_url();?>index.php/AMP/regist/c_Section/sec_select_model_fancy/<?php echo $rows->mdt_config;?>/<?php echo $rows->mdt_id;?>">
                        <span class="da-summary-icon" style="background-color:#00CC00;">
                            <img src="<?php echo base_url();?>images/icons/white/32/plus.png" />
                        </span>
                        <span class="da-summary-text" >
                            <span class="value"><?php echo $rows->mdt_name;?></span>
                        </span>
                            &nbsp;&nbsp;<label style="color:black"><?php echo $rows->mdt_name_eng;?></label>
                        </br>
                    </a>
                </li>
            </ul>
            
                <?php }   
            ?>
        </br>
        </div>
    </div>

        <!-- DETAIL -->
        <div class="grid_3" id="okkk2">
            <div class="da-panel-widget" style="border-top-right-radius:40px; border-bottom-right-radius:40px">
            <h1 style="margin-bottom: 0px;"> <img onclick="FullAndSpit();" src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;"> แบบฟอร์มประเมิน</b></h1>
            <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
             <div class="da-panel ">    
                <?php
                	foreach ($data->result() as $row) { ?>
                    <div style="  vertical-align:middle; height:12vh; background:<?php echo $this->config->item('amp_table_color_tr');?>;color:<?php echo $this->config->item('amp_table_color');?>; ">
                    <b><center><br/><span style=" vertical-align:middle;font-size: 22px;"><?php echo $row->af_topic." ( ".$row->af_name." ) ";?></span></b>
                    </div>
                
                  
                 <div style="text-align:left;border-bottom: solid 4px;  padding-top: 2px;"></div>
                 <div style=" background:<?php echo $this->config->item('amp_form_body_color');?>;color:<?php echo $this->config->item('amp_form_body_Font_color');?>; ">
                 	<br>
                    	<b><u>คำชี้แจง</u>  </b> 
                    <br>
                    	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row->af_explains;?>
                    <br>
                    <br>

                        <?php
                            foreach($arr as $key => $val) {
                                if($arr[$key]['sa_rb_id']->mdt_config==0){
                        ?>
                                    <?php echo $row->ts_name;?>
                                    <?php echo $arr[$key]['sa_rb_id']->sa_seq;?>
                                    <?php echo $arr[$key]['sa_rb_id']->sa_topic;?>

                                    <table class="da-table" style="border:1px solid #CACACA">
                                        <tbody>
                                            <tr>
                                                   <td style="text-align:center;" rowspan="2"> <?php echo $arr[$key]['sa_rb_id']->md_question_header;?></td>
                                                <td style="text-align:center;" colspan="<?php echo $arr[$key]['sa_rb_id']->rb_num; ?>"><?php echo $arr[$key]['sa_rb_id']->md_rubric_header;?></td>
                                            </tr>
                                            <tr style="background-color:#F5F5F5;">
                                                <?php 
                                                 foreach($rubric_detail->result() as $rows){ 
                                                    if($rows->rbd_rb_id == $arr[$key]['sa_rb_id']->sa_rb_id){
                                                 ?>
                                                    <td style="text-align:center;" width="1%"><?php echo $rows->rbd_name; ?></td>
                                                 <?php }} ?>
                                            </tr>
                                        </tbody>
                                    </table>
                                        
                                    <br>
                         <?php
                                }else if($arr[$key]['sa_rb_id']->mdt_config==1){ ?>
                                    <?php echo $row->ts_name;?>
                                    <?php echo $arr[$key]['sa_rb_id']->sa_seq;?>
                                    <?php echo $arr[$key]['sa_rb_id']->sa_topic;?>
                                    <div class="da-form-row">
                                   <textarea name="addrleave" id="addrleave" cols="100"></textarea>
                                    </div>
                                        <br>
                               <?php }


                            }
                        ?>

                    <br>
                    	 <b><center><br/><span style=" vertical-align:middle;font-size: 22px;color:#0000FF"><======= กรุณาเลือกองค์ประกอบ  </span></b>
                 </div>

                 <?php }   ?>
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