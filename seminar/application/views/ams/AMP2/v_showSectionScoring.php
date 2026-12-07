<!-- script type="text/javascript" src="<?php //echo base_url(); ?>js/amp/tipsy.js"></script>
<link rel="stylesheet" href="<?php //echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php //echo base_url(); ?>js/amp/tipsy.css" media="screen" />
<link href="<?php //echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" /-->

<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>
<style>

</style>
<?php
  $row = (isset($qu_ss)) ? $qu_ss->row() : null;
?>
<script type="text/javascript">
	
	
	function sendForm(url,data,action){
		var input = "";
		$.each(data, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url+"' id='hideForm' method='"+action+"' style='display:none;'>"+input+"</form>";
		$("body").append(form);
		$("#hideForm").submit();
	}
	function add_sectionScoring(){
		var row = "";
		row += "<div>รายการที่ <span class='ssSeq '></span> <input type='text' id='inp1' name='srbName[]' style='width:40%;' class='srbName' placeholder='ใส่ระดับคะแนน เช่น ดีมาก ดี น้อย'/> "+
			   "คะแนน <input type='text' id='inp2' name='ssScore[]' style='width:20%;' class='ssScore' placeholder='ใส่คะแนน Ex. 1 ,2 ,3 '/>"+
			   "  <a href='#' onclick='delete_sectionScoring_view(this);'><button class='btn btn-danger btn-ml' title='ลบ' class='da-tooltip-s link' ><i class='ti ti-close'></i></button></a> </div><br>";
		$('#sectionScoringRow').append(row);
		
		var nSs = 0;
		$('.ssSeq').each(function (){
			$(this).html(++nSs);
		});
		//$('.link').tipsy({gravity: 'sw'});
	}
	function delete_sectionScoring_view(ele){
		$(ele).parent().remove();
		//$('.tipsy').remove();
		var nSs = 0;
		$('.ssSeq').each(function (){
			$(this).html(++nSs);
		});
	}
	function delete_sectionScoring(ssId){
		if(confirm("ยืนยันการลบใช่หรือไม่?"))
			sendForm("<?php echo site_url().'/'.$this->config->item("amp_path")."c_sectionScoring/delete_sectionScoring";?>",{ssId:ssId},"post");
	}
	function update_rubric(a){
			var sb = $('#sbId').val(a);
			alert("sbId::"+sb);
			$.post( "<?php echo base_url()."index.php/".$this->config->item("amp_path")."C_sectionScoring/insert_sectionScoring";?>", { sbId: a} );	
	} 
</script>
<script type="text/javascript">
$(function() {	
	$("#ssName").on('keyup', function() {
		$("#div_ssName").removeClass("has-error");
	});
	/*Reset data in form "btn_reset"*/
		$("#btn_reset").on('click', function() {
		$("#ssName").val();
		document.getElementById("alert-info").style.display = "none";
	});
});

function chk_validation(){
	var form = document.getElementById("frm_save");
	var chk_valid =0;
	if(form.ssName.value == "" ) {	
		$("#div_ssName").addClass("has-error");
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
			<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			  <div class="panel-heading">
					<h2>กำหนดคะแนน</h2>
			  </div>
				<div class="panel-body test" style=" border: 1px solid #fafafa;">
				<br/>
				 <form class="form-horizontal row-border" id="frm_save" method="post" onsubmit="return chk_validation(this)"  action="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>c_sectionScoring/insert_sectionScoring">
						<?php 
						$iii=1;
						
						if($rb->result() == NULL){
							?>
							
								<div class="form-group">
								<div class="form-group" id="div_ssName">
									<label for="ssName" class="col-sm-2 control-label"><strong > กำหนดชื่อ </strong>
									<span style="color: #dd191d;" >*</span></label>
									<div class="col-sm-8">
									<input type="hidden" name="srbId" id="srbId" value="<?php echo $srbId; ?>"/>
									
										<input type="text" class="form-control" name="ssName"  id="ssName" placeholder="ใส่ชื่อกำหนดคะแนน เช่น ระดับคะแนน" value="<?php echo " ";?>">
									</div>
								</div>
								
								<div class="form-group">
								<div class="col-sm-2"></div>
							
									<div class="col-sm-6" id="sectionScoringRow"></div>
									
									<div onclick="add_sectionScoring();" title="เพิ่มคะแนน" class="btn btn-primary "style="font-size: 70%;"><i class="fa fa-plus-circle fa-2x"></i></div>
								</div>
							<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
								<button type="reset" class="btn-default btn btn-lg pull-left">เคลียร์ข้อมูล</button>
			
								<button  type="submit" class="btn-success btn btn-lg pull-right">  บันทึก</button>
							</div>
							</div>
							<script>
							 add_sectionScoring();
							</script>
								
						<?php
							}else{
								$ch = NULL;
								foreach($rb->result() as $row){
									if($row->ss_name !== NULL && $ch == NULL){
						?>			
										<div class="form-group" id="div_ssName">
										<label for="ssName" class="col-sm-2 control-label"><strong > กำหนดชื่อ </strong>
										<span style="color: #dd191d;" >*</span></label>
										<div class="col-sm-8">
										<input type="hidden" name="srbId" id="srbId" value="<?php echo $srbId; ?>">
										<input type="text" class="form-control" name="ssName"  id="ssName" placeholder="ใส่ชื่อกำหนดคะแนน เช่น ระดับคะแนน" value="<?php echo $row->ss_name;?>">
										</div>
										</div>
						<?php			 
										$ch = $row->ss_name;
										
									}
									
						?>			
									<div class="form-group">
									<div class="col-sm-2"></div>
									<div class="col-sm-6">รายการ<span class='ssSeq'></span> <input type='text' id='inp1' name='srbName[]' value="<?php echo $row->srb_name;?>" style='width:40%;' class='srbName'   placeholder='ใส่ระดับคะแนน เช่น ดีมาก ดี น้อย'/> 
									คะแนน <input type='text' id='inp2' name='ssScore[]' value="<?php echo $row->srb_score;?>" style='width:20%;' class='ssScore' placeholder='ใส่คะแนน Ex. 1 ,2 ,3 '/>
									<a href='#' onclick='delete_sectionScoring_view(this);'><button class='btn btn-danger btn-ml' title='ลบ' class='da-tooltip-s link' ><i class='ti ti-close'></i></button></a> </div>
									<?php 
									
									if($iii == 1){
									?>
									<div class="form-group">
									<div onclick="add_sectionScoring();" title="เพิ่มคะแนน" class="btn btn-primary "style="font-size: 70%;"><i class="fa fa-plus-circle fa-2x"></i></div>
									</div>

									<?php } $iii=2;?>

									
									</div>

						<?php
									
								}
						?>		
						
								<div class="form-group">
								<div class="col-sm-2"></div>
									<div class="col-sm-6" id="sectionScoringRow"></div>								
								</div>
								<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">

								<button type="reset" class="btn-default btn btn-lg pull-left">เคลียร์ข้อมูล</button>
			
								<button class="btn-success btn btn-lg pull-right" >  บันทึก</button>
							</div>
						<?php	
							}
						
						?>
						
						
						
						
					</form>
				
			</div>
		</div>
		<div class="col-md-12">
			
			<?php 	echo $msgSystem;?>	
				<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			  <div class="panel-heading">
					<h2>รายการข้อมูลคะแนน</h2>
					<div class="panel-ctrls">
					</div>
			  </div>
				<div class="panel-body" style=" border: 1px solid #fafafa;">
					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
							<thead>
								<tr class="info">
									<th style="text-align:center;width:10%;">ลำดับ</th>
									<th style="text-align:center;width:70%;">รายการ</th>
									<th style="text-align:center;width:20%;">ดำเนินการ</th>
								</tr>
							</thead>
							<tbody>
							<?php $n=0;foreach($ss->result() as $rss){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$n;?></td>
									<td><?php echo $rss->ss_name;?></td>
									<td><center>
									<a href = "<?php echo base_url()."index.php/".$this->config->item('amp_path')."C_sectionScoring/aa/".$rss->ss_id ?>"> <button class="btn  btn-warning  btn-ml edit1"> <i class="fa <?php echo $this->config->item('ams_bt_edit');?> link" data-trigger="hover" title="แก้ไขรายการ"></i></button>
									<!--<input type="hidden" name = "ss_id" id = "ss_id" value="<?php //echo $rss->ss_id; ?>">-->
									</a>
									<?php if(is_null($rss->smdt_id)){ ?>
										<button class="btn btn-danger btn-ml" title="ลบ" onclick="delete_sectionScoring(<?php echo $rss->ss_id;?>);"  class="da-tooltip-s link" ><i class="ti ti-close"></i></button>
										<?php }else {?>
										<button class="btn disabled btn-danger btn-ml" > <i class="ti ti-close"></i></button>

									<?php }?>
									</center></td>
								</tr>
							<?php }?>
							</tbody>
					</table>
				</div>
			</div>
</div>

