<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>css/amis_css/panel_amis.css">
<script type="text/javascript">
	(function($) {
	$(document).ready(function(e) {
		$( ".da-panel-content" ).sortable({
			connectWith: ".da-panel-content",placeholder: "ui-state-highlight2"
			});
		$( ".System" ).addClass( "ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" )
		.find( ".System-header" )
		.addClass( "ui-widget-header ui-corner-all" )
		.end()
		.find( ".System-content" );
		$( ".System-header .ui-icon" ).click(function() {
		$( this ).parents( ".System:first" ).find( ".System-content" ).toggle();
		});
		$( ".UMS-da-panel-content" ).disableSelection();
		
		$( ".Menu-content" ).sortable({
			connectWith: ".SubMenu",placeholder: "ui-state-highlight3"
			});
		
		$( ".Sub-content" ).sortable({
			connectWith: ".SubSubMenu",placeholder: "ui-state-highlight3"
			});
  
		$( ".SubSub-content" ).sortable({
			connectWith: ".Sub3Menu",placeholder: "ui-state-highlight3"
			});
  
		$( ".Sub3-content" ).sortable({
			connectWith: ".Sub4Menu",placeholder: "ui-state-highlight3"
			});
  
		
		
	});
}) (jQuery);
</script>
<style>
.weight-input{
	width:150px; 
	background:#AAAAAA; 
	float:right;
}
</style>
<style>
.info-tile .tile-heading  {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	margin-bottom: 20px;
	margin-top: 10px;
	position: relative;
}
.panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}

b {
  font-size: 40px;
  font-family: "TH SarabunPSK";
}

td {
  font-size: 25px;
  font-family: "TH SarabunPSK";
}

th {
  font-size: 30px;
  font-family: "TH SarabunPSK";
}
.form-group {
  font-size: 20px;
  font-family: "TH SarabunPSK";
}

.btn {
  font-size: 20px;
  font-family: "TH SarabunPSK";
}

.panel-heading{
	color: #000000;
}

.form-control {
	 width: 100%;
    height: 36px;
	font-family: "TH SarabunPSK";
  font-size: 24px;
    padding: 12px;
}

.control-label {
	font-family: "TH SarabunPSK";
    font-size: 28px;
    padding: 10px;
}

h1{
	font-family: "TH SarabunPSK";
}

.info-tile{
	border: 1px solid #62cccc;
    margin-bottom: 20px;
    margin-top: 20px;
    position: relative;
    border-radius: 3px;
    transition: all 100ms ease-out 0s;
    box-shadow: #C8C8C8 0.1em 0.1em 0.1em 0.1em;
}


</style>
	<div class="row"> 
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}' >
				<div class="panel-heading">
					<h1>
					<i class="fa fa-pencil-square-o" style="color: #FFFFFF"><b> &nbsp&nbsp จัดลำดับ  </b></i>
					</h1>
				</div>
				<div class="alert alert-dismissable alert-success">
				  <br><center>  <strong><?php if(isset($title)) { echo "ลำดับส่วนย่อยหรือประเภทคำถามของแบบประเมิน (".$title.")"; }else{ echo "<font >กรุณาสร้างส่วนย่อยหรือประเภทของคำถามของแบบประเมินก่อน!</font>"; $check=1;}?><br/></strong> </b>	</center>
				</div>
			<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>

								<ul id="sortable">
									<?php for($i=0;$i < count($layer1);$i+=1){ 
										$j = 0;
									
										if(isset($layer1[$i])){
									
										foreach($layer1[$i]->result() as $row1){//forlayer1 
									?>
										
										
											<li class="main1" at-id="<?php echo $row1->sa_id ?>" af-id="<?php echo $row1->af_id ?>"><span class="index1"></span><?php echo " ".$row1->sa_topic ?>
												<ul class="sortable2">
											<?php 	if($layer2[$i][$j] != null){
													foreach($layer2[$i][$j]->result() as $row2){//forlayer2
														$k = 0; 
														
														?>
													
														<li class="main2" smdt-id="<?php echo $row2->smdt_id ?>" af-id="<?php echo $row1->af_id ?>"><span class="index2"></span><?php echo " ".$row2->mdt_name ?>
															<ul class="sortable3">
																<?php if(isset($layer3[$i][$j][$k])){
																foreach($layer3[$i][$j][$k]->result() as $row3){//forlayer3 
																//echo "I :" . $i . " J: " . $j . " K: " . $k;
																?>
																<li class="main3" sqtmdt-id="<?php echo $row3->sqtmdt_id ?>" sqtmdt-type="<?php echo $row2->smdt_mdt_id ?>" af-id="<?php echo $row1->af_id ?>"><span class="index3"></span><?php echo " ".$row3->qt_detail ?>
																
																</li>
																<?php 
																	}
																	$k+=1;
																}
																?> 
															</ul>
														</li>
													
													<hr>
											<?php	}
													}
													$j+=1; ?>
												</ul>
											</li>
										
											
										<?php }
										}
									}	?>
										
								</ul>
								

                              
								
							</div><!-- Div drakdrop -->
                    
						</div>
                
					</div>
            
				</div>
<style>
    ul,
    li {
        list-style-type: none;
		}
	.main3:hover {
		background-color : #EEEEEE ;
		}
	.main1 {
		 font-size: 30px;
		 font-family: "TH SarabunPSK";
		}
	.main2 {
		 font-size: 26px;
		 font-family: "TH SarabunPSK";
		}
	.main3 {
		 font-size: 22px;
		 font-family: "TH SarabunPSK";
		}
	

</style>

<script>
    $(function()
    {
        $("#sortable,.sortable2,.sortable3").sortable(
        {
            cancel: "",
            stop: function()
            {
                sort();
            }
        });

        $("#sortable").disableSelection();
        sort();


        function sort()
        {
            console.clear();
            var run_number_main1 = 1;
            $('.main1').each(function()
            {
                var run_number_main2 = 1;
                $(this).find(".index1").text(run_number_main1++);
				//console.log ("<?php echo site_url()."/".$this->config->item('amp_path');?>c_sequen_weight/saveSeqSA");
                // update
				$.post("<?php echo site_url().'/'.$this->config->item('amp_path');?>/c_sequen_weight/saveSeqSA",{af_id: $(this).attr('af-id'),sa_id: $(this).attr('at-id'), sa_seq: $(this).find(".index1").text()})
				 .done(function ( data ){
					//alert( "Data loading : " + data);
				});
				
                console.log('update layer1 id:' + $(this).attr('at-id') + ' seq: ' + $(this).find(".index1").text()+ $(this).find(".af_id").text());
                $(this).find(".main2").each(function()
                {
                    var run_number_main3 = 1;
                    $(this).find(".index2").text(run_number_main2++);
                    console.log('update layer2 id:' + $(this).attr('at-id') + ' seq: ' + $(this).find(".index2").text());
					$.post("<?php echo site_url().'/'.$this->config->item('amp_path');?>/c_sequen_weight/saveSeqSubSA",{smdt_id: $(this).attr('smdt-id'),af_id: $(this).attr('af-id'), smdt_seq: $(this).find(".index2").text()})
					 .done(function ( data ){
						//alert( "Data loading : " + data);
					});
					
                    $(this).find(".main3").each(function()
                    {

                        $(this).find(".index3").text(run_number_main3++);
                        console.log('update layer3 id:' + $(this).attr('sqtmdt-id') + ' seq: ' + $(this).find(".index3").text()+'type :'+$(this).attr('sqtmdt-type'));
						$.post("<?php echo site_url().'/'.$this->config->item('amp_path');?>/c_sequen_weight/saveSeqQT",{sqtmdt_id: $(this).attr('sqtmdt-id'),af_id: $(this).attr('af-id'),sqtmdt_type: $(this).attr('sqtmdt-type'), sqtmdt_seq: $(this).find(".index3").text()})
						 .done(function ( data ){
						//alert( "Data loading : " + data);
						});
					
                    });


                });
            });
        }



    });

</script>