<!-- include swal -->
<?PHP
/*
* v_info_base_theme
* Display input form Manage Theme
* @Input Array of controller Base_theme
* @Output Show data form database Seminars System
* @Author Chatchai Nak-orn , Wachiraporn
* @Create Date 2560-10-18
* @Update Date 2562-01-16
 */
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!-- end include -->

<style type="text/css">
/*tab underline on seminar group*/
	li.active {
		text-decoration: underline;
	}
</style>

<script>// start script
$(document).ready(function() {
  	$('#reset_button').on('click', function(){ 		//button reset textbox */
	 $('#title').val('');
    });//end button reset textbox

document.querySelector('#form_swal').addEventListener('submit', function(e) {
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
			$('#year').val($('#year_select option:selected').val());
		}
	});


			 	//$('.delete_data').on('click', function(e) {
			$(document).on("click","a[name='delete_data']", function (e) {
            var delete_btn = this;
            e.preventDefault();
            swal({
                title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                text: "คุณต้องการลบข้อมูลชื่อหัวข้อสัมมนาใช่หรือไม่ !",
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
                        text: 'ลบข้อมูลวชื่อหัวข้อสัมมนาเรียบร้อย',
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

	 	$(document).on("click","a[name='edit_data']", function (e) {
		//$('.edit_data').on('click', function(e) {
            var edit_btn = this;
            e.preventDefault();
            swal({
                title: "ต้องการแก้ไขข้อมูลใช่หรือไม่ ?",
                text: "คุณต้องการแก้ไขข้อมูลชื่อหัวข้อสัมมนาใช่หรือไม่ !",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: '#FFD000',
                confirmButtonText: 'แก้ไข',
                cancelButtonText: "ยกเลิก",
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm) {
                if (isConfirm) {
                		// alert (edit_btn.href);
                        window.location = edit_btn.href;

                } else {
                    swal("ยกเลิกการแก้ไขข้อมูล", "คุณได้ยกเลิกการแก้ไขข้อมูลเรียบร้อย", "");
                }
            });
        });

		function chk_validation() {
			var chk_valid = 0;
			if($('#title').val() == '') {
				$("#title").addClass("has-error");
				chk_valid++;
			}
			if(chk_valid == 0) {
				return true;
			}else{
				return false;
			}
		}
		$('#title').on('keyup', function(){
			$("#title").removeClass("has-error");
		});
});
</script><!-- End script -->

<!-- style validate
	check valid: border-color change red
-->
<style>
	.has-error{
	  background-color: #fde0dc;
	  border-color: #f69988 !important;
	}
</style><!-- End Style -->

<?php
	$row = (isset($qu_thm)) ? $qu_thm->row() : null; //data row
	$attributes = array('class' => 'form-horizontal tabular-form' , 'role' => 'form', 'id' => 'form_swal'); //creat attributes for store data to save
	echo form_open($this->config->item("sms_folder").'base_theme/insert_thm', $attributes); //open tag form
?>


<!-- Form panel 1 Manage the list of seminar topic  -->
	<div class="row">
	<div class="col-md-12">
	<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading panel_heading_iserl">
			<h2>จัดการรายชื่อหัวข้อสัมมนา</h2>
			<!--  ปุ่มเปิด/ปิด panel -->
				<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
					data-actions-container=""
					data-action-collapse='{"target": ".panel-body"}'>
				</div>
			<!-- -->
		</div>
			<div class="panel-body">
			  	<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<div class="form-group">
							<label class="col-sm-4 control-label">ปีการศึกษา</label>
								<div class="col-md-6">
									<select class="form-control" id="year_select" name="year_select" <?php if(isset($qu_thm)){echo 'disabled="disabled"';} ?>><!-- select years and check select year -->
										<?php
										// for($i = 2556; $i <=2562 ;$i++) { //Loop year
										for($i= 0;$i<4;$i++){
											$start_year
										?>
										<option value="<?php echo $i; ?>" <?php if(isset($qu_thm)&&$start_year==$row->thm_year){echo "selected";} ?>> <?php echo $start_year-- ; ?></option><!-- value years -->
										<?php } ?>
									</select><!-- End select -->
									<input type="hidden" id="year" name="year"><!-- create input type=hidden for check value to disable select -->
								</div><br><br>
							<label class="col-sm-4 control-label">ชื่อหัวข้อสัมมนา</label>
								<div class="col-md-6">
									<input type="text"  class="form-control" id="title" name="title"  placeholder="ชื่อหัวข้อสัมมนา" value="<?php echo (isset($row->thm_title)) ? $row->thm_title : "";?>"><!-- tag input type=text -->
									<span id="error" style="color:red;display:none;">กรุณากรอกรายชื่อหัวข้อสัมมนา</span><!-- text at check it you can't put text -->
								</div>
									<div class="col-xs-12">
										<input type="button" id="reset_button" style="margin:5px" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" value="เคลียร์" onClick="this.form.reset()" ></input> <!-- create button clear -->
										<input type="hidden" name="thm_id" id="thm_id" value="<?php echo (isset($row->thm_id)) ? $row->thm_id : "";?>"> <!-- thm_id : is a theme id -->
										<input type="hidden" name="thm_status" id="thm_status" value="<?php echo (isset($row->thm_active)) ? $row->thm_active : "";?>"> <!-- name=thm_status: theme status ,$thm_active: status is Y or N -->
										<input type="submit" style="margin:5px" class="btn-success btn_iserl btn pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" value="<?php echo $this->config->item('tt_save');?>"><!-- create button submit  -->
									</div>
						</div>
					</div>
				</div>
			</div>
	</div>
	</div>
	</div>
	<?php
		echo form_close(); //tag form close
	?>
<!-- End Form panel 1 Manage the list of seminar topic  -->

<!-- Form panel 2 Academic year list  -->
<div class="row">
<div class="col-md-12">
	<div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">					
		<div class="panel-heading panel_heading_iserl">
			<h2>รายการปีการศึกษา</h2>
		</div>		
			<br>
			<div class="col-md-12">
				<div class="tab-container tab-default">
						<ul class="nav nav-tabs">
							<?php
								foreach ($rs_year->result() as $key => $tab_year) {
							?> <!-- Tab year seminar -->
							<li class="<?php echo ($key==0)?'active':'';?>"><a href="#year<?php echo $key;?>" data-toggle="tab">
							<?php echo $tab_year->thm_year;?></a></li>
							<?php
								} //end check year
							?><!-- foreach tab year --><!-- Show tab year -->
						</ul>
						<div class="tab-content">
							<?php
								foreach($rs_year->result() as $key => $row_year){
							?> <!-- Loop year data -->
							<div class="tab-pane <?php echo ($key==0)?'active':'';?>" id="year<?php echo $key;?>">
								
									<div class="row">
										<div class="col-md-12">
											<div class="panel panel-primary" data-widget="{draggable:false}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
										<div class="panel-heading panel_heading_iserl">
											<h2>รายชื่อหัวข้อสัมมนา</h2> <!-- Show Head table data year tab table -->
											<div class="panel-ctrls"></div>
										</div>
										<div class="panel-body">
											<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%" name="sms_theme"> <!-- Show Seminar table -->
												<thead>
													<tr class="info">
														<th><center>ลำดับ</center></th>			<!-- column name "ลำดับ" -->
														<th><center>ชื่อหัวข้อสัมมนา</center></th>	<!-- column name "ชื่อหัวข้อสัมมนา" -->
														<th><center>สถานะ</center></th>			<!-- column name "สถานะ" -->
														<th><center>ดำเนินการ</th></center>		<!-- column name "ดำเนินการ" -->
													</tr>
												</thead>
												<tbody>
													<?php $i=1;
														foreach($rs_thm_year[$key]->result() as $row){
														//if($row->thm_active == "Y"){
													?>
													<tr class="odd gradeX">
														<td align="center"><?php echo $i++;?></td>
														<td name="checkname" id="checkname" ><?php echo $row->thm_title;?></td>
														<td style="text-align: center;">
															<?php if($row->thm_active == "Y"){
																echo "ใช้งาน";
															}if($row->thm_active == "N"){
																echo "ไม่ใช้งาน";
															} ?>
														</td>
														<td><center>
															<a href="<?php echo site_url()."/".$this->config->item('sms_folder')."base_theme/update/".$row->thm_id;?>" name="edit_data">
															<!--<img src="<?php echo base_url().$this->config->item('img_edit');?>" class="tooltips" data-trigger="hover" title="แก้ไขหัวข้อสัมนา"/>-->
															<button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"> <!-- <i class="fa <?php echo $this->config->item('ams_bt_edit');?>" data-trigger="hover" title="แก้ไขหัวข้อสัมนา"/> --></i></button></a>

																<a href="<?php echo site_url()."/".$this->config->item('sms_folder')."base_theme/delete/".$row->thm_id;?>" name="delete_data" >
															<button class="btn btn-danger btn_check_iserl tooltips ti ti-close title="คลิกปุ่มเพื่อลบข้อมูล"  class="da-tooltip-s link">
															</button>
															<!--<img src="<?php //echo base_url().$this->config->item('img_delete');?>" class="tooltips" name="del" id="del" data-trigger="hover"  title="ลบหัวข้อสัมมนา"  /> --></center>
															</a>
														</td>
													</tr>
													<?php  }  ?>
												</tbody>
											</table>
								            </div>
										</div>
									</div>
								</div>
						</div>
						<?php }?><!-- foreach year --><!-- Foreach data Year -->
					</div>
				</div>
			</div>
		
	</div>
</div>		
</div><!-- End Form panel 2 Academic year list  -->