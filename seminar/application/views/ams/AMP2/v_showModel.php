<?PHP
include(dirname(dirname(__FILE__))."/v_ams_main.php");
?>

<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>


<script type="text/javascript">
$(document).ready(function() {

$(function() {
	$("#mdName").on('keyup', function() {
		$("#div_mdName").removeClass("has-error");
	});

	$("#mdQuestion").on('keyup', function() {
		$("#div_mdQuestion").removeClass("has-error");
	});

	$("#mdRubric").on('keyup', function() {
		$("#div_mdRubric").removeClass("has-error");
	});
	/*Reset data in form "btn_reset"*/
	// $("#btn_reset").on('click', function() {
	// 	$("#mdName").val();
	// 	$("#mdQuestion").val();
	// 	$("#mdRubric").val();
		// document.getElementById("alert-info").style.display = "none";
	// });
});

document.querySelector('#frm_save').addEventListener('submit', function(e) {
		var form = this;
        e.preventDefault();
		if(chk_validation()){	
            swal({
                title: "บันทึกสำเร็จ !",
                text: "บันทึกข้อมูลชื่อหัวข้อสัมมนาเรียบร้อย",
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

function chk_validation(){
	
	var form = document.getElementById("frm_save");
	var chk_valid =0;
	if(form.mdName.value == "" ) {
		$("#div_mdName").addClass("has-error");
		chk_valid++;
	}

	if(form.mdQuestion.value == "" ) {
		$("#div_mdQuestion").addClass("has-error");
		chk_valid++;
	}

	if(form.mdRubric.value == "" ) {
		$("#div_mdRubric").addClass("has-error");
		chk_valid++;
	}
	if(chk_valid == 0){
		return true;
	}else{
		return false;
	}
}//end chk_validation

});

	function sendForm(url,data,action){
		var input = "";
		$.each(data, function (index, value){
			input += "<input type='hidden' name='"+index+"' value='"+value+"'/>";
		});
		var form = "<form action='"+url+"' id='hideForm' method='"+action+"' style='display:none;'>"+input+"</form>";
		$("body").append(form);
		$("#hideForm").submit();
	}
	function delete_model(mdId){
			swal({
                title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                text: "คุณต้องการข้อมูลคอลัมน์ใช่หรือไม่!",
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
						sendForm("<?php echo site_url().'/'.$this->config->item("amp_path")."Define_columns/delete_model";?>",{mdId:mdId},"post");
                    });
                    
                } else {
                    swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
                }
            });
	}
 
</script>
<div class="row">

		<div class="col-md-12">
			<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
				<div class="panel-heading panel_table_iserl">
						<h2>กำหนดคอลัมน์</h2>

						<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
							data-actions-container="" 
							data-action-collapse='{"target": ".panel-body"}'>
					</div>
				</div>

			<div class="panel-body" style=" border: 1px solid #fafafa;">	<br/>
			<form class="form-horizontal row-border" id="frm_save" method="post" action="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>/Define_columns/<?php if($type == "update"){ echo "update";}else{ echo "insert_model/";} ?>" >

									<input type="hidden" name="md_id" id="md_id" value=" <?php if($type == "update") {foreach($edit_md as $row){ echo $row->md_id;} }?> ">

									<label for="mdName" class="col-sm-3 control-label"><strong > กำหนดชื่อ</strong>
									<span class='required' >*</span></label>
									<div class="form-group" id="div_mdName">
										<div class="form-group" >
											<div class="col-sm-8">
												<!--<input type="text" class="form-control" name="mdName"  id="mdName" placeholder="ใส่ชื่อคอลัมน์ เช่น แบบประเมินความพึงพอใจ">-->
												<input type="text" class="form-control" name="mdName"  id="mdName" placeholder="ใส่ชื่อคอลัมน์ เช่น แบบประเมินความพึงพอใจ" value="<?php if($type == "update") {foreach($edit_md as $row){ echo $row->md_name;} }?>">
											</div>
										</div>
									</div>
								
									<label for="mdQuestion" class="col-sm-3 control-label"><strong > รายการ/คำถาม</strong>
									<span class='required' >*</span></label>
									<div class="form-group" id="div_mdQuestion">
										<div class="col-sm-8">
										<input type="text" class="form-control" name="mdQuestion"  id="mdQuestion" placeholder="ใส่ชื่อรายการหรือคำถาม เช่น รายการประเมินความพึงพอใจ" value="<?php if($type == "update") {foreach($edit_md as $row){ echo $row->md_rubric_header;} }?>">
										</div>
									</div>
								
									<label for="mdRubric" class="col-sm-3 control-label"><strong > ตัวเลือก/คะแนน</strong>
									<span class='required'>*</span></label>
									<div class="form-group" id="div_mdRubric">
										<div class="col-sm-8">
											<input type="text" class="form-control" name="mdRubric"  id="mdRubric" placeholder="ใส่ชื่อตัวเลือกหรือคะแนน เช่น ระดับคะแนนความพึงพอใจ" value="<?php if($type == "update") {foreach($edit_md as $row){ echo $row->md_question_header;} }?>">
										</div>
									</div>

					<div class="btn-toolbar">
							<?php if($type == "update"){?>
								<a type="button" id="btn_reset" class="btn btn-danger btn_iserl tooltips" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" href="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>Define_columns/show_model">ยกเลิก</a>
								<button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล">บันทึก</button>
							<?php }else{?>
								<button type="reset" id="btn_reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
								<button class="btn btn-success btn_iserl tooltips pull-right"  title="คลิกปุ่มเพื่อบันทึกข้อมูล">บันทึก</button>
							<?php }?>
					</div>
				</form>
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="panel panel-primary" data-widget='{"draggable": "false"}'>

				<div class="panel-heading panel_table_iserl">
					<h2>รายการข้อมูลคอลัมน์</h2>
					<div class="panel-ctrls"></div>
				</div>

				<div class="panel-body" style=" border: 1px solid #fafafa;">

					<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						<thead>
								<tr class="info">
									<th style="text-align:center;width:10%;">ลำดับ</th>
									<th style="text-align:center;width:70%;">รายการ</th>
                  <th style="text-align:center;width:20%;">ตัวเลือก/คะแนน</th>
                  <th style="text-align:center;width:20%;">รายการ/คำถาม</th>
                	<th style="text-align:center;width:20%;">ดำเนินการ</th>
                </tr>
							</thead>
							<tbody>
							<?php $n=0;foreach($md->result() as $rmd){ ?>
								<tr>
									<td style="text-align:center;"><?php echo ++$n;?></td>
									<td  width="30%"><?php echo $rmd->md_name;?></td>
                  <td width="30%"><?php echo $rmd->md_question_header;?></td>
                  <td width="30%"><?php echo $rmd->md_rubric_header;?></td>
									<td width="10%" ><center>
									<?php if(is_null($rmd->smdt_id)){ ?>

									 <a href="<?php echo site_url()."/".$this->config->item('amp_path')."Define_columns/edit/".$rmd->md_id;?>" class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"></a>
											<button class="btn btn-danger btn_check_iserl tooltips ti ti-close" id="deletebt" title="ลบ" onclick="delete_model(<?php echo $rmd->md_id;?>);"  class="da-tooltip-s link" ></button>
                     
									<?php }else {?>
											<button class="btn disabled btn-danger btn_check_iserl tooltips ti ti-close" > </button>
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



<script type="text/javascript">
$(document).ready(function() {

	// document.querySelector('#edit_form').addEventListener('submit', function(e) {
	// 		var form = this;
	// 		e.preventDefault();
	// 		if(chk_validation()){	
	// 			swal({
	// 				title: "ต้องการแก้ไขข้อมูลคอลัมน์ใช่หรือไม่ ?",
 //                text: "คุณต้องการแก้ไขข้อมูลคอลัมน์ใช่หรือไม่!",
 //                type: "error",
 //                showCancelButton: true,
 //                confirmButtonColor: '#DD6B55',
 //                confirmButtonText: 'ตกลง',
 //                cancelButtonText: "ยกเลิก",
 //                closeOnConfirm: false,
 //                closeOnCancel: false
	// 			},
	// 			function(isConfirm) {
	// 				if (isConfirm) {
 //                    swal({
 //                        title: 'แก้ไขข้อมูลคอลัมน์สำเร็จ!',
 //                        text: 'เรียบร้อย',
 //                        type: 'success'
 //                    }, function() {
 //                    	form.submit();
 //                    });
                    
 //                } else {
 //                    swal("ยกเลิกกาข้อมูลคอลัมน์", "คุณได้ยกเลิกการแก้ไขข้อมูลคอลัมน์เรียบร้อย", "");
 //                }
	// 			});
	// 		}
	// 	}); 

//	$('#deletebt').click(function(e){
  //alert("5555");
   // e.preventDefault();

   // var id = $(this).attr('data-id');
    //alert(id);

     // $.ajax({
     //   type: 'GET',
     //   url: '../Site/get_row_ajax/'+id,

    //  url: '<?php //echo base_url(); ?>index.php/ams/AMP2/c_model/get_row_ajax/'+id,
    //  //url: '<?php //echo base_url() ?>index.php/<?php //echo $this->config->item("amp_path");?>/c_model/get_row_ajax'+id,


    //   //url: '../example/get_row_ajax',
    //   //data: 'ex_id='+id
    // })
    // .done(function(response){
    //   //alert(JSON.parse(response));
    //   var response = $.parseJSON(response);

    //   //alert(response);
    //   //console.log(response);
    //   $('#edit_form')
    //             .find('[name="md_id"]').val(response.md_id).end()
    //             .find('[name="mdName"]').val(response.md_name).end()
    //             .find('[name="mdQuestion"]').val(response.md_question_header).end()
    //             .find('[name="mdRubric"]').val(response.md_rubric_header).end();

    //   $('#edit_modal').modal('show');
    // })
    // .fail(function(){
    //  bootbox.alert('ไม่ผ่าน');
    // })
 // });
	
});

function chk_validation(){	
	var form = document.getElementById("edit_form");
	var chk_valid =0;
	if(form.mdName.value == "" ) {
		$("#div_mdName2").addClass("has-error");
		chk_valid++;
	}

	if(form.mdQuestion.value == "" ) {
		$("#div_mdQuestion2").addClass("has-error");
		chk_valid++;
	}

	if(form.mdRubric.value == "" ) {
		$("#div_mdRubric2").addClass("has-error");
		chk_valid++;
	}
	if(chk_valid == 0){
		return true;
	}else{
		return false;
	}
}//end chk_validation

</script>
