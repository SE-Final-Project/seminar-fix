<!-- <script type="text/javascript" src="<?php echo base_url(); ?>js/amp/tipsy.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/tipsy.css" media="screen" />
<link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" /> -->
<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>

<script type="text/javascript">
	$(document).ready(function(){
		$('.edit1').on('click',function(){
			
		})
	})
	function sendForm(url,data,action){
		var input = "";
		$.each(data, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url+"' id='hideForm' method='"+action+"' style='display:none;'>"+input+"</form>";
		$("body").append(form);
		$("#hideForm").submit();
	}
	function add_rubric(){
		var row = "";
		row += "<div class=\"form-group\"><div>รายการที่ <span class='rbSeq'></span> <input type='text' id='inp1' name='rbdName[]' style='width:30%;'  placeholder='ใส่รายการที่ เช่น ระดับความคิดเห็น' /> "+
				"ขั้นต่ำ <input type='text' id='inp2' name='rbMin[]' style='width:15%;'  placeholder='Ex. 1' /> "+
			    "ขั้นสูง <input type='text' id='inp3' name='rbMax[]' style='width:15%;'  placeholder='Ex. 5'/>"+
			   " <a href='#' onclick='delete_rubric_view(this);'><button class='btn btn-danger btn-ml' title='ลบ' class='da-tooltip-s link' ><i class='ti ti-close'></i></button></a> </div></div>";
		$('#rubricRow').append(row);
		var nRb = 0;
		$('.rbSeq').each(function (){
			$(this).html(++nRb);
		});
		//$('.link').tipsy({gravity: 'sw'});
	}
	function delete_rubric_view(ele){
		$(ele).parent().parent().remove();
		$('.tipsy').remove();
		var nRb = 0;
		$('.rbSeq').each(function (){
			$(this).html(++nRb);
		});
	}
	function delete_rubric(rbId){
		if(confirm("ยืนยันการลบใช่หรือไม่?"))
			sendForm("<?php echo site_url().'/'.$this->config->item("amp_path")."Evaluation_criteria/delete_rubric";?>",{rbId:rbId},"post");
	}

</script>
<script type="text/javascript">
$(function() {
	$("#rbName").on('keyup', function() {
		$("#div_rbName").removeClass("has-error");
	});

	/*Reset data in form "btn_reset"*/
	$("#btn_reset").on('click', function() {
		$("#rbName").val();
		//$("#mdQuestion").val();
		//$("#mdRubric").val();
		document.getElementById("alert-info").style.display = "none";
	});
	
});

function chk_validation(){
	var form = document.getElementById("frm_save");
	var chk_valid =0;
	if(form.rbName.value == "" ) {
		$("#div_rbName").addClass("has-error");
		chk_valid++;
	}

	if(chk_valid == 0){
		return true;
	}else{
		return false;
	}
}//end chk_validation

</script>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary" data-widget='{"draggable": "false"}'>

				<div class="panel-heading panel_table_iserl">
						<b> &nbsp&nbsp กำหนดเกณฑ์วัดผล </b>

						<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
							data-actions-container="" 
							data-action-collapse='{"target": ".panel-body"}'>
					</div>
				</div>

			<div class="panel-body" style=" border: 1px solid #fafafa;">
					<br/>
				<form class="form-horizontal row-border" id="frm_save"  method="post" onsubmit="return chk_validation(this)"  action="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>/Evaluation_criteria/insert_rubric" >
				<div class="form-group" >
					<div class="form-group" id="div_rbName">
						<label for="rbName" class="col-sm-2 control-label"><strong > กำหนดชื่อ</strong>
							<span class='required' >*</span></label>
							<div class="col-sm-8">
							<input type="hidden" name="rbId" id="rbId" value="<?php if(isset($num_id)){ echo $num_id;}else{ echo '0';}?>">
							<input type="text" class="form-control" name="rbName"  id="rbName" value='<?php if(isset($rb_name)){ $rb_row = $rb_name->row();echo $rb_row->rb_name;}?>'placeholder="ใส่ชื่อเกณฑ์วัดผล เช่น ระดับความคิดเห็น">

						</div>
					</div>

						<div class="form-group"><div class="col-sm-1"></div>
						<div class="col-sm-8" id="rubricRow">
						<?php 
							if(isset($rbd)){
								$i=1;
								foreach($rbd->result() as $index=>$row){
						?>			
								<div class="form-group">
								<div>รายการที่ <span class='rbSeq'><?php echo $index+1;?></span> 
									
									<input type="hidden" name="rbdId[]" id="rbdId" value='<?php echo $row->rbd_id;?>'>
									
									<input type='text'  id='inp1' name='rbdName[]' style='width:30%;'  value='<?php echo $row->rbd_name;?>' placeholder='ใส่รายการที่ เช่น ระดับความคิดเห็น ' /> ขั้นต่ำ
				 					
				 					<input type='text'  id='inp2' name='rbMin[]' style='width:15%;'  value='<?php echo $row->rbd_min;?>' placeholder='Ex. 1'  />ขั้นสูง 
			   						
			   						<input type='text'  id='inp3' name='rbMax[]' style='width:15%;'  value='<?php echo $row->rbd_max;?>' placeholder='Ex. 5'/>
			   						
			   						<a href='#' onclick='delete_rubric_view(this);'><button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" ></button></a> 
			   					</div>
			   				</div>
						<?php
							}	
								}else{
						?>

						<div class="form-group">
						<div>รายการที่ <span class='rbSeq'>1</span>
						
							<input type='text' id='inp1' name='rbdName[]' style='width:30%;'  placeholder='ใส่รายการที่ เช่น ระดับความคิดเห็น' /> 						
				
							ขั้นต่ำ <input type='text' id='inp2' name='rbMin[]' style='width:15%;'  placeholder='Ex. 1' />
			   
			   				 ขั้นสูง <input type='text' id='inp3' name='rbMax[]' style='width:15%;'  placeholder='Ex. 5'/>
			  
			  			</div>
			  		</div>

						<?php 
							}
						?>
						</div>
						
						<div onclick="add_rubric();" class="btn btn-social btn-google btn_check_iserl tooltips fa fa-plus" title="คลิกปุ่มเพื่อเพิ่มข้อมูล" ></div>
						

					</div>
					<?php if($type == "edit"){?>
						<div class="btn-toolbar" style=" padding: 10px; border-radius: 0 0 2px 2px;">
						<!-- <button class="btn btn-danger btn_iserl tooltips" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" ><span>ยกเลิก</span></button> -->
						<a href="<?php echo site_url()."/".$this->config->item("amp_path")."Evaluation_criteria/show_Rubric";?>" class="btn btn-danger btn_iserl tooltips"><span>ยกเลิก</span></a>
						<button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล">บันทึก</button>
					</div>
				<?php }else{ ?>
						<div class="btn-toolbar" style=" padding: 10px; border-radius: 0 0 2px 2px;">
						<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
						<button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล">บันทึก</button>
					</div>

				<?php }?>
				</div>
				</form>
			</div>
		</div>
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
				<?php 	//echo $msgSystem;?>
				<div class="panel-heading panel_table_iserl">
					<h2>รายการข้อมูลเกณฑ์วัดผล</h2>
					<div class="panel-ctrls">
					</div>
			  </div>

				<div class="panel-body" style=" border: 1px solid #fafafa;">
					<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
							<thead>
								<tr class="info">
									<th style="text-align:center;width:10%;">ลำดับ</th>
									<th style="text-align:center;width:70%;">รายการ</th>
									<th style="text-align:center;width:20%;">ดำเนินการ</th>
								</tr>
							</thead>
							<tbody>
							<?php $n=0;foreach($rb->result() as $rrb){ ?>
							<!-- <?php echo $rrb->rb_name; ?> -->

								<tr>
									<td style="text-align:center;"><?php echo ++$n;?></td>
									<td><?php echo $rrb->rb_name." : ( ".$rrb->rb_max." ~ ".$rrb->rb_min." ) ";?></td>
									<td><center>

									<!--<button class="btn  btn-warning  btn-ml edit1" data-id="<?php echo $rrb->rb_id;?>" data-name="<?php echo $rrb->rb_name;?> " data-list="<?php echo $rrb->rbd_name; ?>" data-score1="<?php echo $rrb->rb_min ;?>" data-score2="<?php echo $rrb->rb_max ;?>" onclick="update_rubric(<?php echo $rrb->rb_id;?>);"> <i class="fa <?php echo $this->config->item('ams_bt_edit');?> link" data-trigger="hover" title="แก้ไขรายการ" ></i></button>-->

									<a href = "<?php echo base_url()."index.php/".$this->config->item('amp_path')."Evaluation_criteria/edit/".$rrb->rb_id?>"> 

										<button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" data-id="<?php echo $rrb->rb_id;?>" data-name="<?php echo $rrb->rb_name;?> " data-list="<?php echo $rrb->rbd_name; ?>" data-score1="<?php echo $rrb->rb_min ;?>" data-score2="<?php echo $rrb->rb_max ;?>"> </button>
									<!--<input type="hidden" name = "ss_id" id = "ss_id" value="<?php //echo $rss->ss_id; ?>">-->
									</a>
									
									<?php if(is_null($rrb->smdt_id)){ ?>
									<button  class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="ลบ" onclick="delete_rubric(<?php echo $rrb->rb_id;?>);"  class="da-tooltip-s link" ></button>

										<?php }else {?>
									<button class="btn disabled btn-danger btn_check_iserl tooltips ti ti-close" ></button>

									<?php }?>  
									</center></td>
								</tr>
							<?php }?>
							</tbody>
					</table>
				</div>
			  </div>
			</div>
		</div>
	</div>
</div>
