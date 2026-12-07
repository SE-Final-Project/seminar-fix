
<?PHP
include(dirname(dirname(__FILE__))."/v_ams_main.php");
?>
<!-- <link href="<?php echo base_url();?>css/coop_css/css/core/button.css" rel="stylesheet" type="text/css" media="screen" /> -->
<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>

<?php
$row = (isset($ts)) ? $ts->row() : null;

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
	// function delete_textSection(tsId){
	// 	if(confirm("ยืนยันการลบใช่หรือไม่?"))
	// 		sendForm("<?php echo site_url().'/'.$this->config->item("amp_path")."Text_section/delete_textSection";?>",{tsId:tsId},"post");
	// }

	$(document).ready(function(){
		$('.edit1').on('click',function(){
			$('#tsName').val($(this).data("name"));
			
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
	function delete_text_section(tsId){
		swal({
            title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
            text: "คุณต้องการลบข้อมูลอาจารย์ดูแลวันสัมมนาใช่หรือไม่ !",
            type: "error",
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            confirmButtonText: 'ตกลง',
            cancelButtonText: "ยกเลิก",
            closeOnConfirm: false,
            closeOnCancel: false
        },
        function(isConfirm) {
            if (isConfirm) {
                swal({
                    title: 'ลบข้อมูลสำเร็จ!',
                    text: 'ลบข้อมูลวันสัมมนาเรียบร้อย',
                    type: 'success'
                }, function() {
                	sendForm("<?php echo site_url().'/'.$this->config->item("amp_path")."Text_section/delete_text_section";?>",{tsId:tsId},"post");
                });
                
            } else {
                swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
            }
        });
	}
	
$(function() {
	$("#tsName").on('keyup', function() {
		$("#div_tsName").removeClass("has-error");
	});
	/*Reset data in form "btn_reset"*/
		$("#btn_reset").on('click', function() {
		$("#tsName").val();
		document.getElementById("alert-info").style.display = "none";
	});
});

function chk_validation(){
	var form = document.getElementById("form_swal");
	var chk_valid =0;
	if(form.tsName.value == "" ) {
		$("#div_tsName").addClass("has-error");
		chk_valid++;
	}

	if(chk_valid == 0){
		return true;
	}else{
		return false;
	}
}//end chk_validation


$(document).ready(function(){
	 	document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            if (chk_validation()) {
            	swal({
	                title: "บันทึกสำเร็จ !",
	                text: "บันทึกข้อมูลวันสัมมนาเรียบร้อย",
	                type: "success",
	                showCancelButton: false,
	                confirmButtonText: 'ตกลง',
	                closeOnConfirm: false,
	                closeOnCancel: false
	            },
	            function(isConfirm) {
	                form.submit();
	            });
            }
        });

	 });//END button success
$(document).ready(function(){
	 	$('.delete_data').on('click', function(e) {
            var delete_btn = this;
            e.preventDefault();
            swal({
                title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                text: "คุณต้องการลบข้อมูลอาจารย์ดูแลวันสัมมนาใช่หรือไม่ !",
                type: "error",
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'ตกลง',
                cancelButtonText: "ยกเลิก",
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm) {
                if (isConfirm) {
                    swal({
                        title: 'ลบข้อมูลสำเร็จ!',
                        text: 'ลบข้อมูลวันสัมมนาเรียบร้อย',
                        type: 'success'
                    }, function() {
                    	// alert (delete_btn.href);
                        window.location = delete_btn.href;
                    });
                    
                } else {
                    swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
                }
            });
        });
	 });//END button Delete table session_seminar


</script>
<?php


		
$row = (isset($ts)) ? $ts->row() : null;

?>
<div class="row">
<div class="col-md-12">
		<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_table_iserl">
			
			
			<?php if(isset($is_show_insert)){?><!-- Check edit data ? -->
				<h2>เพิ่มคำขึ้นต้นองค์ประกอบ</h2>
				
			<?php }else{?>
				<h2>แก้ไขข้อมูลคำขึ้นต้นองค์ประกอบ</h2>
				
			<?php }?><!-- Check edit data ? -->
			<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
							data-actions-container="" 
							data-action-collapse='{"target": ".panel-body"}'>
			</div>
			</div>

	<!--<div class="row">
		<div class="col-md-12">-->
		<!--	<div class="panel panel-primary" data-widget='{"draggable": "false"}'>-->
				<div class="panel-body" style=" border: 1px solid #fafafa;">	<br/>
					<form id="form_swal" class="form-horizontal row-border" id="frm_save" method="post"  action="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>/Text_section/<?php if($type == "update"){ echo "update_textSection";}else{ echo "insert_text_section/";} ?>">										

							<div class="form-group">
							<label for="tsName" class="col-sm-2 control-label"><strong > กำหนดชื่อ</strong>	
								<span class='required'>*</span>
							</label>

									<div id="div_tsName" >
										<div class="col-sm-8">

								<input type="text" class="form-control" name="tsName"  id="tsName" placeholder="ใส่รายละเอียดของการกำหนดชื่อ เช่น ส่วนที่ ด้านที่" value="<?php if($type == "update") {foreach($qu_ts->result() as $row){ echo $row->ts_name;} }?>">
								<input type="hidden" name="tsId" id="tsId" value=" <?php if($type == "update") {foreach($qu_ts->result() as $row){ echo $row->ts_id;} }?> ">
							</div>
						</div>
					</div>
					
				<div class="btn-toolbar" style=" padding: 10px; border-radius: 0 0 2px 2px;">
					<?php if($type == "update"){ ?>
					<!-- <button class="btn btn-danger btn_iserl tooltips" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" ><span>ยกเลิก</span></button> -->
					 <a href="<?php echo site_url()."/".$this->config->item("amp_path")."Text_section/show_text_section";  ?>" class="btn btn-danger btn_iserl tooltips" title="คลิกปุ่มเพื่อยกเลิกข้อมูล"><span>ยกเลิก</span></a> 
					<button type="submit" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" style = "margin-right:20px;" >บันทึก</button>
				<?php }else{ ?>
					<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" style = "margin-left:20px;">เคลียร์</button>
					<button type="submit" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล"style = "margin-right:20px;" >บันทึก</button>
				<?php }?>
				</div>
			
					</form>
				</div>
			</div>
		</div>

	<!-- 	</div>
	</div>-->

		<div class="col-md-12">
			<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
			<!-- <?php 	echo $msgSystem;?> -->

				<div class="panel-heading panel_table_iserl">

						<h2>รายการข้อมูลคำขึ้นต้นองค์ประกอบ</h2>
						<div class="panel-ctrls"></div>
						
				</div>
				<div class="panel-body" style=" border: 1px solid #fafafa;">
				
					<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						<thead>
								<tr class="info">
									<th style="text-align:center;width:15%;">ลำดับ</th>
									<th style="text-align:center;width:65%;">รายการ</th>
									<th style="text-align:center;width:20%;">ดำเนินการ</th>
								</tr>
							</thead>
							<tbody>
							<?php $n=0;foreach($ts->result() as $rts){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$n;?></td>
									<td><?php echo $rts->ts_name;?></td>
									<td><center>
														
																	
									<?php if(is_null($rts->af_id)){ ?>
										
										<a href="<?php echo site_url()."/".$this->config->item('amp_path')."Text_section/update/".$rts->ts_id;?>">
										<button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"> <i  data-trigger="hover" ></i></button></a>
										<button id="delete_data" class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="ลบ" onclick="delete_text_section(<?php echo $rts->ts_id;?>);"/> </button>
									
									<?php }else {?>
										<button class="btn disabled btn-orange btn_iserl ti ti-pencil" title="ไม่สามารถแก้ไขได้ " /> </button>
										<button class="btn disabled btn-danger btn_check_iserl ti ti-close" title="ไม่สามารถลบได้"  /> </button>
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
