<html>
    <head>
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
    </head>
    <body>
        <div class="grid_3" style="margin-left:23.5%">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                                	<span class="da-panel-title" >
                                        <img src="<?php echo base_url(); ?>/images/icons/black/16/list.png" alt="">
                                        <p id='setfont'>Input Language Program</p>
                                    </span>
                                    
                                <span class="da-panel-toggler" id='add'></span>
                </div>
                <div class="da-panel-content" style="display: block;">
                    
                    <form class="da-form"  action="<?php echo base_url()?>/index.php/OPPMS/admin/AddLanguage" method="post"  accept-charset="utf-8">                    
                        <div class="da-form-row">
                            <label>Language Program : </label>
                            <div class="da-form-item large">
                                <input type="text" placeholder="Language Program" id="language" name="language" onkeyup="validatefrom()">
                            </div>
                        </div>
                        
                        <div class="da-button-row" id='vali' style="display:none;">
                            <input type="reset" value="Cancel" class="da-button gray ">
                            <input type="submit" value="Save" class="da-button green" onclick="validatefrom()">
                        </div>
                     </form>      
                   
                </div>
                
            </div>
        </div>
        <div class="grid_3" style="margin-left:12.5%;">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>/images/icons/black/16/globe.png" alt="">
                        Language Program
                    </span>
                    <span class="da-panel-toggler"></span>
                </div>
                <div class="da-panel-content">
                    <table class="da-table">
                        <thead>
                            <tr>
                                <th><center>ลำดับที่</center></th>
                                <th>ชื่อภาษา</th>
                                <th><center>Edit</center></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?>
                            <?php foreach($language->result() as $dataLanguage){?>
                            <tr>
                                <td id='setfont'><?php echo $i++; ?></td>
                                <td id='lang'><?php echo $dataLanguage->lang_name; ?></td>
                                <td class="da-icon-column">
                                    <a style="margin-right:5px;" onclick="Edit_click('<?php echo $dataLanguage->lang_name; ?>','<?php echo $dataLanguage->lang_id; ?>')" href="#" class="#">
                                    <img src="<?php echo base_url();  ?>/images/icons/color/pencil.png"></a>
                                    <a  href="<?php echo base_url();?>index.php/OPPMS/admin/DeleteLanguage/<?php echo $dataLanguage->lang_id; ?>"><img src="<?php echo base_url();  ?>/images/icons/color/cross.png" alt=""></a>
                          
                                </td>
                            </tr>
                            <?php }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
     <div class="da-panel collapsible"  id='edite' style="
                                                        
                                                          display:none;
                                                          margin-left:23.5%;
                                                          
                                                        ">
        <dialog class="da-panel-content" id='edite'>
            <form  id='edite_lang'  action="<?php echo base_url(); ?>index.php/OPPMS/admin/EditeLanguage/" class="da-form" method="post" id='edite_lang' accept-charset="utf-8">                                                   
                <div class="da-form-row">
                    <label>Language Program : </label>
                            <div class="da-form-item large">
                                <input type="text" placeholder="Language Program" id="e_lang"  value="" name="e_lang">
                          
                            </div>
                        </div>
                        
                        <div class="da-button-row">
                            <input type="reset" value="Cancel" class="da-button gray " id='close' onclick="Close()">
                            <input type="submit" value="Save" class="da-button green">
                        </div>
                 </form>
        </dialog>
    </div>
    
    </body>
   
	
	

    <script>
        function validatefrom(){
            var x = document.getElementById('language').value;
            if(x.length>0){
                 document.getElementById('vali').style.display="block";
                
            }
            else{
                 document.getElementById('vali').style.display="none";
            }
        } 
        function Edit_click(data,id){
            
           var box = document.getElementById('edite').style.display;
            if(box == 'none'){
                document.getElementById('edite').style.display='block';
                document.getElementById('e_lang').value = data;
                document.getElementById('edite_lang').action = '<?php echo base_url(); ?>index.php/OPPMS/admin/EditeLanguage/'+id;
            }
            

            
        }
        function Close(){
                 document.getElementById('edite').style.display='none';
                 document.getElementById('edite').close();
        } 
            
        
    </script>
    <style>
        #setfont{
             text-align: center;
        }
        .check_data{
            display:none;
        }
        .shoe_data{
            
            display:block;
            
        }
        
        
    </style>
</html>