<!-- include swal -->
<!-- [START] include swal -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js" integrity="sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js" integrity="sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" integrity="sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" integrity="sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js" integrity="sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=" crossorigin="anonymous"></script>
<!-- [END] include swal -->
<!-- end include -->
<!-- for amis -->
<script>
	$(document).ready(function(){
	 	document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            console.log("safdasfdsdf");
            e.preventDefault();
            swal({
                title: "บันทึกสำเร็จ !",
                text: "บันทึกข้อมูลกำหนดอาจารย์ผู้ทำประเมินสัมนาเรียบร้อย",
                type: "success",
                showCancelButton: false,
                confirmButtonText: 'ตกลง',
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm) {
                form.submit();
            });
        });

	 });//END button success
</script>
<link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" /> 
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<div id="da-content-wrap" class="clearfix">
	<!-- Content Area -->
	<div id="da-content-area" style="display: none;">
		<div class="grid_4">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/list.png" alt="" />
                        <b>แสดงรายการ</b>
                    </span>
                </div>
				
				<div class="da-panel-content">
				<?php //echo form_open($this->config->item("amp_path")."c_define_SR/insert_assign", array("method"=>"POST","name" => "myform", "id" => "myform"));?>
					<div class="da-form">
						<table id="da-ex-datatable-numberpaging" class="da-table">
							<thead>
								<tr>
									<th style="text-align:center;width:10%;"><b>ลำดับ</b></th>
									<th style="text-align:center;width:10%;"><b>เลือก</b></th>
									<th style="text-align:center;width:40%;"><b>ชื่อ-สกุล</b></th>
								</tr>
							</thead>
							<tbody>

							</tbody>	
						</table>
						<div class="da-button-row">
							<div id="da-ex-buttons-radio">
								<input type="checkbox" id="check1" name="checkall"/><label for="check1" class="da-button white da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อเลือกทั้งหมด"><br>เลือกทั้งหมด</label>
                            </div>
							<input type="hidden" id="dfpId" name="dfpId" value="<?php echo $dfp->dfp_id;?>"/>
							<input type="hidden" id="flag" name="flag" value="<?php echo $dfp->dfp_flag;?>"/>
							<input type="submit" value="บันทึก"  name="submit" class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก" />
						</div>
					</div>
				<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
</div>
<!--<div data-widget-group="group1">-->
	<div class="row">
		<div class="col-md-12">

			 <div class="panel panel-primary" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
					<?php if($flag2 == 1){?>
					<h2>เลือกอาจารย์ผู้ทำประเมินสัมนา (อาจารย์ประเมินนิสิต)</h2>
					<?php }else if($flag2 == 2){?>
					<h2>เลือกอาจารย์ผู้ทำประเมินสัมนา (อาจารย์ประเมินพิธีกร)</h2>
					<?php }else if($flag2 == 3){?>
					<h2>เลือกอาจารย์ผู้ทำประเมินสัมนา (อาจารย์ที่ปรึกษาประเมินนิสิต)</h2>
					<?php }?>
					
					<div class="panel-ctrls"></div>
				</div>


				<div class="panel-body" style=" border: 1px solid #fafafa;">
					<form action="<?php echo site_url("ams/AMP2/Evaluation_period/insert_assign");?>" id="form_swal" method="POST" accept-charset="utf-8">
					<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th style="text-align:center;width:10%;"><b>ลำดับ</b></th>
								<th style="text-align:center;width:10%;"><b>เลือก</b></th>
								<th style="text-align:center;width:40%;"><b>ชื่อ-สกุล</b></th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($co)) { ?>
							<?php
								// if($flag2 == 1){
								
								$nco=0;
								foreach ($rco->result() as $key => $gpco) {
								foreach($co[$key]->result() as $rco){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$nco;?></td>
									<td style="text-align:center;">
										<!-- value format curId-crsId-coId -->
										<?php if($rco->ag_dfp_id == $dfp->dfp_id && $rco->ag_co_id == $gpco->gp_id){$text="checked";}else{$text="";}?>
										<input type="checkbox" name="data[]" value="<?php echo $rco->gp_id;?>" <?php echo $text;?>>
									</td>
									<td style="text-align:left;">
										<?php echo $gpco->gp_master_name;?><br/>
									</td>
								</tr>
							<?php } 
								} 
							}?>
						</tbody>
					</table>
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" id="dfpId" name="dfpId" value="<?php echo $dfp->dfp_id;?>"/>
							<input type="hidden" id="flag" name="flag" value="<?php echo $dfp->dfp_flag;?>"/>

							<!-- <button type="submit" class="btn-success btn pull-right" style = "margin-right:20px;" >บันทึก</button> -->
							<button type="submit" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล">บันทึก</button>
							<a href="<?php echo base_url()."index.php/".$this->config->item('amp_path')."Evaluation_period/showDefinePeriod/"?>">
								<input class="btn btn-danger btn_iserl tooltips" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" type="submit" value="ยกเลิก">
							</a>
						</div>
					</div>
					</form>
				</div><!--panel-body-->
			</div><!--panel panel-primary-->
		</div><!--col-md-12-->
	</div><!--row-->
<!--/div>-->
<script type="text/javascript">
	$("#myform").submit(function (){
		$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
		//return false;
	});
	$("input[name=checkall]").click(function (){
		if($(this).prop("checked")){
			$("select[name=da-ex-datatable-numberpaging_length]").val(-1).change();
			$("input[name='data[]']").prop("checked",true);
		}else{
			$("#myform")[0].reset();
			$("select[name=da-ex-datatable-numberpaging_length]").val(10).change();
		}
	});
</script>