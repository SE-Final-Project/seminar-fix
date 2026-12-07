<!--
* v_info_evaluation
* Display input form Evaluation controller by ajax
* @input  ajax bases
* @output ajax bases
* @author Poobes
* @Create Date 2561-02-09
-->

<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!-- Start include summernote css/js -->
<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.css" media="screen">
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.min.js"></script>
<!-- End include summernote css/js -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />

<style media="screen">
	.red_star{
		color: #dd191d;
	}
	.fixed {
	  position: fixed;
	  top:0;
	  width: 100%;
		z-index: 10;
	}
	.li-text.active{
		text-decoration:underline;
	}
	
	.topic{
		font-size: 22px; 
		font-family: 'Maitree', sans-serif;"
	}
	
	.rotate {
  /* FF3.5+ */
  -moz-transform: rotate(-90.0deg);
  /* Opera 10.5 */
  -o-transform: rotate(-90.0deg);
  /* Saf3.1+, Chrome */
  -webkit-transform: rotate(-90.0deg);
  /* IE6,IE7 */
  filter: progid: DXImageTransform.Microsoft.BasicImage(rotation=0.083);
  /* IE8 */
  -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
  /* Standard */
  transform: rotate(-90.0deg);
}
</style>

<script type="text/javascript">
	$(document).ready(function() {
		
		var tmp_fm_id_pre_in_group = <?php echo $this->config->item('evaluate_pre_in_group_fm_id');?>;
		var tmp_fm_id_pre = <?php echo $this->config->item('evaluate_pre_fm_id');?>;
		var tmp_fm_id_mc = <?php echo $this->config->item('evaluate_mc_fm_id');?>;
		var tmp_current_ps_id;
		var tmp_is_admin = false;
		var tmp_current_date;
		var tmp_current_action; // new evaluate = 1 , edit evaluate = 2

		function controll_article(fm_id_input){
			if (fm_id_input.toString() == tmp_fm_id_mc.toString()) {
				$('#evaluate_from_article_header').hide();
			} else {
				$('#evaluate_from_article_header').show();
			}
		}

		$.post("<?php echo site_url()?>"+"/sam/Evaluation/check_admin_ajax",{
			//no req.
		}, function(result) {
			if(JSON.parse(result)) {
				$('#create_form_btn').fadeIn();
				$('#form_table_div').fadeIn();
				tmp_is_admin = JSON.parse(result);
			}
		});

		$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_current_thai_date_ajax",{
			//no req.
		}, function(result) {
			if(JSON.parse(result)) {
				tmp_current_thai_date = JSON.parse(result);
				$('#evaluate_list_header').text('ประเมินผลสัมมนา วันที่ '+tmp_current_thai_date);
			}
		});

		$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_current_date_ajax",{
			//no req.
		}, function(result) {
			if(JSON.parse(result)) {
				tmp_current_date = JSON.parse(result);
			}
		});

		$('#create_form_btn').on('click', function() {
			$('#create_form_btn').fadeOut(function() {
				$('#create_form_div').fadeIn();
			});
		});

		$(document).ready(function() {
			$('#fm_detail').summernote();
		});

		var tmp_fqp_numbering = 0;
		var tmp_fqs_div_numbering = 0;
		$('#create_fqp_btn').on('click', function() {
			$('#question_div').append(''+
				'<div class="form-group fqp_description_div" at_fqp="'+tmp_fqp_numbering+'">'+

					'<div class="col-md-12">'+
						'<label for="fqp_description" class="col-md-2 control-label">คำถามหลัก'+
						'<span class="red_star">*</span></label>'+
						'<div class="col-md-6">'+
							'<input type="text" class="form-control" name="fqp_description['+tmp_fqp_numbering+']" value="">'+
						'</div>'+
						'<div class="col-md-2">'+
							'<select class="form-control" name="fqp_val_type['+tmp_fqp_numbering+']">'+
								'<option value="radio" selected>radio</option>'+
								'<option value="text">text</option>'+
							'</select>'+
						'</div>'+
						'<div class="col-md-2">'+
							'<a class="btn btn-danger disabled" name="del_fqp_description_btn" at_fqp="'+tmp_fqp_numbering+'"><i class="ti ti-close"></i></a>' +
						'</div>'+
					'</div>'+

					'<div class="fqs_description_div" at_fqs="'+tmp_fqs_div_numbering+'">'+
						'<div class="col-md-12">'+
							'<label for="fqs_description" class="col-md-3 control-label">คำถามย่อย'+
							'<span class="red_star">*</span></label>'+
							'<div class="col-md-7">'+
								'<input type="text" class="form-control" name="fqs_description['+tmp_fqp_numbering+'][]" value="">'+
							'</div>'+
							'<div class="col-md-2">'+
								'<a class="btn btn-danger" name="del_fqs_description_btn" at_fqs="'+tmp_fqs_div_numbering+'"><i class="ti ti-close"></i></a> '+
								'<a class="btn btn-primary" name="create_fqs_btn" at_fqs="'+tmp_fqp_numbering+'" at_fqs_div="'+tmp_fqs_div_numbering+'"><i class="fa fa-plus-circle"></a>'+
							'</div>'+
						'</div>'+
					'</div>'+

				'</div>'
			);
			tmp_fqp_numbering++;
			tmp_fqs_div_numbering++;
		});
		$(document).on("click","a[name='create_fqs_btn']", function (e) {
			$('div[at_fqs='+$(this).attr('at_fqs_div')+']').append(''+
				'<div class="fqs_description_div" at_fqs="'+tmp_fqs_div_numbering+'">'+
					'<div class="col-md-12">'+
						'<label for="fqs_description" class="col-md-3 control-label">คำถามย่อย'+
						'<span class="red_star">*</span></label>'+
						'<div class="col-md-7">'+
							'<input type="text" class="form-control" name="fqs_description['+$(this).attr('at_fqs')+'][]" value="">'+
						'</div>'+
						'<div class="col-md-2">'+
							'<a class="btn btn-danger" name="del_fqs_description_btn" at_fqs="'+tmp_fqs_div_numbering+'"><i class="ti ti-close"></i></a> '+
						'</div>'+
					'</div>'+
				'</div>'
			);
			tmp_fqs_div_numbering++;
		});
		$(document).on("click","a[name='del_fqp_description_btn']", function (e) {
			$('div[at_fqp='+$(this).attr('at_fqp')+']').remove();
		});
		$(document).on("click","a[name='del_fqs_description_btn']", function (e) {
			$('div[at_fqs='+$(this).attr('at_fqs')+']').remove();
		});

		$('#create_form_cancel_btn').on('click', function() {
			tmp_fqp_numbering = 0;
			tmp_fqs_div_numbering = 0;
			$('#create_form_div').fadeOut(function() {
				$('#create_form_btn').fadeIn();
				$('#question_div').empty();
				$('#fm_description').val('');
				$("#fm_detail").code('');
			});
		});

		$('#create_form_save_btn').on('click', function() {
			fm_obj = [];
			var fm = {};
			fm ["fm_description"] = $('#fm_description').val();
			fm ["fm_detail"] = $('#fm_detail').code();
			fm ["fm_type"] = $('#fm_type').val();
			fqp_obj  = [];
			$('input[name^="fqp_description"]').each(function(index) {
				fqs_obj = [];
				var fqp = {};
				fqp ["fqp_description"] = $(this).val();
				fqp ["fqp_val_type"] = $('select[name^="fqp_val_type['+index+']"]').val();
				$('input[name^="fqs_description['+index+']"]').each(function() {
					var fqs = {};
					fqs ["fqs_description"] = $(this).val();
					fqs_obj.push(fqs);
				});
				fqp ["fqs"] = fqs_obj;
				fqp_obj.push(fqp);
			});
			fm ["fqp"] = fqp_obj;
			fm_obj.push(fm);

			$.post("<?php echo site_url()?>"+"/sam/Evaluation/save_form_ajax",{
				post_fm_obj : fm_obj
			}, function(result) {
				tmp_fqp_numbering = 0;
				tmp_fqs_div_numbering = 0;
				update_form_table();
				$('#create_form_div').fadeOut(function() {
					$('#create_form_btn').fadeIn();
					$('#question_div').empty();
					$('#fm_description').val('');
					$("#fm_detail").code('');
				});
			});
		});

		var form_table = $("#form_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"autoWidth": false,
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});

		update_form_table();

		function update_form_table() {
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/update_form_table_ajax",{
				// no req.
			}, function(result) {
				var data = JSON.parse(result);
				form_table.clear();
				$.each(data, function(index) {
					form_table.row.add([
						'<center>'+(index+1)+'<center>',
						'<center>'+this.fm_id+'<center>',
						this.fm_description,
						'<center><a at_fm_id="'+this.fm_id+'" class="btn btn-warning disabled" title="แก้ไขแบบประเมิน"><i class="ti ti-pencil"></i></a> '+
						'<a at_fm_id="'+this.fm_id+'" class="tooltips btn btn-danger" name="del_from_btn" title="ลบแบบประเมิน"><i class="ti ti-close"></i></a></center>'
					]);
				});
				form_table.draw();
			});
		}

		$(document).on("click","a[name='del_from_btn']", function (e) {
			var post_at_fm_id = $(this).attr('at_fm_id');
			swal({   title: "คุณต้องการลบใช่หรือไม่?",
			text: "หากลบแล้วจะไม่สามารถกู้คืนได้อีก!",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "ใช่ !! ฉันต้องการลบข้อมูลนี้",
			closeOnConfirm: false ,
			cancelButtonText: 'ยกเลิก'},
			function(){
				$.post("<?php echo site_url()?>"+"/sam/Evaluation/delete_selected_form_main_ajax",{
					post_fm_id : post_at_fm_id
				}, function() {
					update_form_table();
					swal("ลบรายการสำเร็จ!", "ข้อมูลที่คุณเลือกได้ลบออกจากระบบแล้ว", "success");
				});
			});
		});

		var evaluate_pre_in_guoup_table = $("#evaluate_pre_in_guoup_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"autoWidth": false,
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});

		var evaluate_pre_table = $("#evaluate_pre_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"autoWidth": false,
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});

		var evaluate_mc_table = $("#evaluate_mc_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"autoWidth": false,
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});

		get_evaluate_list_table();

		function get_evaluate_list_table(){
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_pre_in_group_ajax",{
				// no req.
			}, function(result) {
				var data = JSON.parse(result);
				evaluate_pre_in_guoup_table.clear();
				$.each(data, function(index) {
					if (this.is_evaluated == "1") {
						evaluate_pre_in_guoup_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre_in_group+'">แก้ไขการประเมิน</a></center>'
						]);
					} else {
						evaluate_pre_in_guoup_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" style="display:none" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre_in_group+'">แก้ไขการประเมิน</a></center>'+
							'<center><a class="btn btn-inverse" name="start_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre_in_group+'">ประเมิน</a></center>'
						]);
					}
				});
				evaluate_pre_in_guoup_table.draw();
			});
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_pre_ajax",{
				// no req.
			}, function(result) {
				var data = JSON.parse(result);
				evaluate_pre_table.clear();
				$.each(data, function(index) {
					if (this.is_evaluated == "1") {
						evaluate_pre_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre+'">แก้ไขการประเมิน</a></center>'
						]);
					} else {
						evaluate_pre_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" style="display:none" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre+'">แก้ไขการประเมิน</a></center>'+
							'<center><a class="btn btn-inverse" name="start_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_pre+'">ประเมิน</a></center>'
						]);
					}
				});
				evaluate_pre_table.draw();
			});
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_mc_ajax",{
				// no req.
			}, function(result) {
				var data = JSON.parse(result);
				evaluate_mc_table.clear();
				$.each(data, function(index) {
					if (this.is_evaluated == "1") {
						evaluate_mc_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_mc+'">แก้ไขการประเมิน</a></center>'
						]);
					} else {
						evaluate_mc_table.row.add([
							'<center>'+(index+1)+'<center>',
							this.ps_name,
							'<center><a class="btn btn-warning" style="display:none" name="edit_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_mc+'">แก้ไขการประเมิน</a></center>'+
							'<center><a class="btn btn-inverse" name="start_evaluate_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+tmp_fm_id_mc+'">ประเมิน</a></center>'
						]);
					}
				});
				evaluate_mc_table.draw();
			});
		}


		$(document).on("click","a[name='start_evaluate_btn']", function (e) {
			ps_id = $(this).attr('at_ps_id');
			fm_id = $(this).attr('at_fm_id');
			tmp_current_ps_id = ps_id;
			tmp_current_fm_id = fm_id;
			tmp_current_action = 1;
			controll_article(tmp_current_fm_id);
			
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_data_ppt_ajax",{
				post_current_ps_id : tmp_current_ps_id
			}, function(result) {
				data_ppt = JSON.parse(result);
				// data_ppt = data_ppt[0];
				if (data_ppt.ppt_id != null) {
					// $("#current_ppt").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_ppt/"?>"+tmp_current_ps_details.ps_id);
				}else{
					$("#current_ppt").hide();
				}
			});
			
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_ps_details_ajax",{
				post_current_ps_id : tmp_current_ps_id
			}, function(result) {
				tmp_current_ps_details = JSON.parse(result);
				tmp_current_ps_details = tmp_current_ps_details[0];
				if (tmp_current_ps_details.jou_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.jou_title);
					$('#current_index').text(tmp_current_ps_details.jou_index);
					$("#current_pdf").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/"?>"+tmp_current_ps_details.ps_id+"/"+tmp_current_ps_details.doc_jou_id+"/1");
					
					
				} else if (tmp_current_ps_details.pro_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.pro_title);
					$('#current_index').text(tmp_current_ps_details.pro_index);
					$("#current_pdf").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/"?>"+tmp_current_ps_details.ps_id+"/"+tmp_current_ps_details.pdo_pro_id+"/2");
					
				} else {
					$("#current_pdf").hide();
					
					$('#current_ps_article').text('ยังไม่ส่งบทความสัมมนา');
					$('#current_index').text('ยังไม่ส่งบทความสัมมนา');
				}
				$('#current_gp_master_name').text(tmp_current_ps_details.gp_master_name);
				$('#current_ps_code').text(tmp_current_ps_details.ps_code);
				$('#current_ps_name').text(tmp_current_ps_details.ps_name);
			});
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_current_form_ajax",{
				post_ps_id : ps_id,
				post_fm_id : fm_id
			}, function(result) {
				var data = JSON.parse(result);
				$('#fm_description_ans_div').text(data.fm_description);
				$('#fm_detail_ans_div').empty();
				$('#fm_ans_element_controller').empty();
				$('#fm_detail_ans_div').append(data.fm_detail);
				$.each(data.fqp, function(index){
					var fqp_index = index;
					var fqp_val_type = this.fqp_val_type;
					if (this.fqp_val_type == "radio") {
						$('#fm_ans_element_controller').append(
							'<input type="hidden" name="fqp_ans_hidden[]" at_val_type="'+this.fqp_val_type+'">'+
							'<div class="panel panel-bluegray" style="position: static; margin-top: 0px; visibility: visible; opacity: 1; display: block; transform: translateY(0px);">'+
								'<div class="panel-heading panel_table_iserl">'+
									'<h2>'+this.fqp_description+'</h2>'+
								'</div>'+
								'<div class="panel-body">'+
									'<table class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">'+
										'<thead width="100%">'+
											'<tr class="info" role="row" width="100%">'+
												'<th width="50%" style="text-align:center;">รายการที่ต้องประเมิน</th>'+
												'<th width="10%" style="text-align:center;">ดีมาก</th>'+
												'<th width="10%" style="text-align:center;">ดี</th>'+
												'<th width="10%" style="text-align:center;">พอใช้</th>'+
												'<th width="10%" style="text-align:center;">ปรับปรุง</th>'+
												'<th width="10%" style="text-align:center;">ไม่เป็นที่พึงพอใจ</th>'+
											'</tr>'+
										'</thead>'+
										'<tbody at_sqp_index="'+fqp_index+'">'
						);
						$.each(this.fqs, function(index){
							$('tbody[at_sqp_index='+fqp_index+']').append(
											'<tr>'+
												'<td >'+this.fqs_description+'<input type="hidden" name="fqs_ans_hidden['+fqp_index+'][]"></td>'+
												'<td class = "clickchang"><center><input class="" type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]" value="5"></center></td>'+
												'<td class = "clickchang"><center><input class="" type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]" value="4"></center></td>'+
												'<td class = "clickchang"><center><input class="" type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]" value="3"></center></td>'+
												'<td class = "clickchang"><center><input class="" type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]" value="2"></center></td>'+
												'<td class = "clickchang"><center><input class="" type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]" value="1"></center></td>'+
											'</tr>'
							);
						});
						$('#fm_ans_element_controller').append(
										'</tbody>'+
									'</table>'+
								'</div>'+
							'</div>'
						);
					} else if (this.fqp_val_type == "text") {
						$('#fm_ans_element_controller').append(
							'<div class="panel panel-bluegray" style="position: static; margin-top: 0px; visibility: visible; opacity: 1; display: block; transform: translateY(0px);">'+
								'<input type="hidden" name="fqp_ans_hidden[]" at_val_type="'+this.fqp_val_type+'">'+
								'<div class="panel-heading panel_table_iserl">'+
									'<h2>'+this.fqp_description+'</h2>'+
								'</div>'+
								'<div class="panel-body" at_sqp_index="'+fqp_index+'">'
						);
						$.each(this.fqs, function(index){
							$('div[at_sqp_index='+fqp_index+']').append(
								'<input type="hidden" name="fqs_ans_hidden['+fqp_index+'][]">'+
								'<div class="form-group fqs_ans_text_div">'+
									'<label for="fm_detail" class="col-md-2 control-label pull-rigth">'+this.fqs_description+' : </label>'+
									'<div class="col-md-10">'+
										 '<textarea class="form-control" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]"></textarea>'+
									'</div>'+
								'</div>'
							);
						});
						$('#fm_ans_element_controller').append(
								'</div>'+
							'</div>'
						);
					}
				});
				$('.iCheck').iCheck({
					checkboxClass: 'icheckbox_square-blue',
					radioClass: 'iradio_square-blue',
					increaseArea: '20%' // optional
				});
				//$(function() {
					$(".clickchang").click(function () {
						$(this).find('input:radio').attr('checked', true);
						// console.log('test');
					});
				//});
				$('#evaluate_btn_div').fadeOut();
				$('#evaluate_list_div').fadeOut(function(){
						$('#evaluate_from_ans_div').fadeIn();
				});
			});
			return true;
		});



		$(document).on("click","a[name='edit_evaluate_btn']", function (e) {
			ps_id = $(this).attr('at_ps_id');
			fm_id = $(this).attr('at_fm_id');
			tmp_current_ps_id = ps_id;
			tmp_current_fm_id = fm_id;
			tmp_current_action = 2;
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_data_ppt_ajax",{
				post_current_ps_id : tmp_current_ps_id
			}, function(result) {
				data_ppt = JSON.parse(result);
				data_ppt = data_ppt[0];
				if (data_ppt.ppt_id != null) {
					// $("#current_ppt").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download_ppt/"?>"+tmp_current_ps_details.ps_id);
				}else{
					$("#current_ppt").hide();
				}
			});
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_ps_details_ajax",{
				post_current_ps_id : tmp_current_ps_id
			}, function(result) {
				tmp_current_ps_details = JSON.parse(result);
				tmp_current_ps_details = tmp_current_ps_details[0];
				if (tmp_current_ps_details.jou_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.jou_title);
					$('#current_index').text(tmp_current_ps_details.jou_index);
					$("#current_pdf").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/"?>"+tmp_current_ps_details.ps_id+"/"+tmp_current_ps_details.doc_jou_id+"/1");
					
				} else if (tmp_current_ps_details.pro_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.pro_title);
					$('#current_index').text(tmp_current_ps_details.pro_index);
					$("#current_pdf").attr("href", "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."preview/download/"?>"+tmp_current_ps_details.ps_id+"/"+tmp_current_ps_details.pdo_pro_id+"/2");
					
				} else {
					$('#current_ps_article').text('ยังไม่ส่งบทความสัมมนา');
					$("#current_pdf").hide();
					
					$('#current_index').text('ยังไม่ส่งบทความสัมมนา');
				}
				$('#current_gp_master_name').text(tmp_current_ps_details.gp_master_name);
				$('#current_ps_code').text(tmp_current_ps_details.ps_code);
				$('#current_ps_name').text(tmp_current_ps_details.ps_name);
			});
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_current_form_with_ans_ajax",{
				post_ps_id : ps_id,
				post_fm_id : fm_id
			}, function(result) {
				var data = JSON.parse(result);
				$('#fm_description_ans_div').text(data.fm_description);
				$('#fm_detail_ans_div').empty();
				$('#fm_ans_element_controller').empty();
				$('#fm_detail_ans_div').append(data.fm_detail);
				$.each(data.fqp, function(index){
					var fqp_index = index;
					var fqp_val_type = this.fqp_val_type;
					if (this.fqp_val_type == "radio") {
						$('#fm_ans_element_controller').append(
							'<div class="panel panel-bluegray" style="position: static; margin-top: 0px; visibility: visible; opacity: 1; display: block; transform: translateY(0px);">'+
								'<input type="hidden" name="fqp_ans_hidden[]" at_val_type="'+this.fqp_val_type+'">'+
								'<div class="panel-heading panel_table_iserl">'+
									'<h2>'+this.fqp_description+'</h2>'+
								'</div>'+
								'<div class="panel-body">'+
									'<table class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">'+
										'<thead width="100%">'+
											'<tr class="info" role="row" width="100%">'+
												'<th width="50%" style="text-align:center;">รายการที่ต้องประเมิน</th>'+
												'<th width="10%" style="text-align:center;">ดีมาก</th>'+
												'<th width="10%" style="text-align:center;">ดี</th>'+
												'<th width="10%" style="text-align:center;">พอใช้</th>'+
												'<th width="10%" style="text-align:center;">ปรับปรุง</th>'+
												'<th width="10%" style="text-align:center;">ไม่เป็นที่พึงพอใจ</th>'+
											'</tr>'+
										'</thead>'+
										'<tbody at_sqp_index="'+fqp_index+'">'
						);
						$.each(this.fqs, function(index){
							var fqs_index = index;
							var sfa_val_int = this.sfa_val_int
							var is_checked = ["", "", "", "", ""];
							$.each(is_checked, function(index) {
								if ((index+1).toString() == sfa_val_int) {
									is_checked[index] = "checked";
								}
							});
							$('tbody[at_sqp_index='+fqp_index+']').append(
											'<tr>'+
												'<td>'+this.fqs_description+'<input type="hidden" name="fqs_ans_hidden['+fqp_index+'][]"></td>'+
												'<td class = "clickchang"><center><input class="" '+is_checked[4]+' type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+fqs_index+'][]" value="5"></center></td>'+
												'<td class = "clickchang"><center><input class="" '+is_checked[3]+' type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+fqs_index+'][]" value="4"></center></td>'+
												'<td class = "clickchang"><center><input class="" '+is_checked[2]+' type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+fqs_index+'][]" value="3"></center></td>'+
												'<td class = "clickchang"><center><input class="" '+is_checked[1]+' type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+fqs_index+'][]" value="2"></center></td>'+
												'<td class = "clickchang"><center><input class="" '+is_checked[0]+' type="radio" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+fqs_index+'][]" value="1"></center></td>'+
											'</tr>'
							);
						});
						$('#fm_ans_element_controller').append(
										'</tbody>'+
									'</table>'+
								'</div>'+
							'</div>'
						);
					} else if (this.fqp_val_type == "text") {
						$('#fm_ans_element_controller').append(
							'<div class="panel panel-bluegray" style="position: static; margin-top: 0px; visibility: visible; opacity: 1; display: block; transform: translateY(0px);">'+
								'<input type="hidden" name="fqp_ans_hidden[]" at_val_type="'+this.fqp_val_type+'">'+
								'<div class="panel-heading panel_table_iserl">'+
									'<h2>'+this.fqp_description+'</h2>'+
								'</div>'+
								'<div class="panel-body" at_sqp_index="'+fqp_index+'">'
						);
						$.each(this.fqs, function(index){
							$('div[at_sqp_index='+fqp_index+']').append(
								'<input type="hidden" name="fqs_ans_hidden['+fqp_index+'][]">'+
								'<div class="form-group fqs_ans_text_div">'+
									'<label for="fm_detail" class="col-md-2 control-label pull-rigth">'+this.fqs_description+' : </label>'+
									'<div class="col-md-10">'+
										 '<textarea class="form-control" at_fqp_val_type="'+fqp_val_type+'" at_fqs_id="'+this.fqs_id+'" name="fqs_ans['+fqp_index+']['+index+'][]">'+this.sfa_val_text+'</textarea>'+
									'</div>'+
								'</div>'
							);
						});
						$('#fm_ans_element_controller').append(
								'</div>'+
							'</div>'
						);
					}
				});
				$('.iCheck').iCheck({
					checkboxClass: 'icheckbox_square-blue',
					radioClass: 'iradio_square-blue',
					increaseArea: '20%' // optional
				});
				//$(function() {
					$(".clickchang").click(function () {
						$(this).find('input:radio').attr('checked', true);
						// console.log('test');
					});
				//});
				$('#evaluate_btn_div').fadeOut();
				$('#evaluate_list_div').fadeOut(function(){
					$('#evaluate_from_ans_div').fadeIn();
				});
				
				
			});
			return true;
		});



		$('#save_ans_btn').on('click', function() {
			sfe_obj = [];
			var sfe = {};
			sfe ["sfe_ps_id"] = tmp_current_ps_id;
			sfe ["sfe_fm_id"] = tmp_current_fm_id;
			sfe ["sfe_gp_master"] = 'need to eidt gp_master on controller';
			sfa_obj  = [];
			$('input[name^="fqp_ans_hidden[]"]').each(function(index) {
				var fqp_ans_hidden_index = index;
				var tmp_at_val_type = $(this).attr('at_val_type');
				if (tmp_at_val_type == 'radio') {
					$('input[name^="fqs_ans_hidden['+fqp_ans_hidden_index+']"]').each(function(index) {
						var fqs_ans_hidden_index = index;
						$('input[name^="fqs_ans['+fqp_ans_hidden_index+']['+fqs_ans_hidden_index+'][]"]').each(function(index) {
								$(this).filter(':checked').map(function(){
									var sfa = {};
									sfa ["sfa_val_int"] = $(this).val();
									sfa ["sfa_val_text"] = '';
									sfa ["sfa_sfe_id"] = 'need to eidt sfe_id on controller';
									sfa ["sfa_fqs_id"] = $(this).attr('at_fqs_id');
									sfa_obj.push(sfa);
								});
						});
					});
				} else if (tmp_at_val_type == 'text') {
					$('input[name^="fqs_ans_hidden['+fqp_ans_hidden_index+']"]').each(function(index) {
						var fqs_ans_hidden_index = index;
						$('textarea[name^="fqs_ans['+fqp_ans_hidden_index+']['+fqs_ans_hidden_index+'][]"]').each(function(index) {
							var sfa = {};
							sfa ["sfa_val_int"] = '';
							sfa ["sfa_val_text"] = $(this).val();
							sfa ["sfa_sfe_id"] = 'need to eidt sfe_id on controller';
							sfa ["sfa_fqs_id"] = $(this).attr('at_fqs_id');
							sfa_obj.push(sfa);
						});
					});
				}
			});
			sfe ["sfa"] = sfa_obj;
			sfe_obj.push(sfe);

			if (tmp_current_action == 1) {
				$.post("<?php echo site_url()?>"+"/sam/Evaluation/save_ans_ajax",{
					post_sfe_obj : sfe_obj
				}, function(result) {
					$('#evaluate_from_ans_div').fadeOut(function(){
						$('a[name=start_evaluate_btn][at_ps_id='+tmp_current_ps_id+']').hide();
						$('a[name=edit_evaluate_btn][at_ps_id='+tmp_current_ps_id+']').show();
						$('#evaluate_list_div').fadeIn();
						$('#evaluate_btn_div').fadeIn();
						$('html, body').animate({
							scrollTop: $("#evaluate_list_div").offset().top
						}, 1000);
					});
				});
			}

			if (tmp_current_action == 2) {
				$.post("<?php echo site_url()?>"+"/sam/Evaluation/edit_ans_ajax",{
					post_sfe_obj : sfe_obj
				}, function(result) {
					$('#evaluate_from_ans_div').fadeOut(function(){
						$('a[name=start_evaluate_btn][at_ps_id='+tmp_current_ps_id+']').hide();
						$('a[name=edit_evaluate_btn][at_ps_id='+tmp_current_ps_id+']').show();
						$('#evaluate_list_div').fadeIn();
						$('#evaluate_btn_div').fadeIn();
						$('html, body').animate({
							scrollTop: $("#evaluate_list_tab_content").offset().top
						}, 1000);
					});
				});
			}

		});

		$('#back_to_select_ps_btn').on('click', function(){
			$('#evaluate_from_ans_div').fadeOut(function(){
				$('#evaluate_list_div').fadeIn();
				$('#evaluate_btn_div').fadeIn();
				$('html, body').animate({
					scrollTop: $("#evaluate_list_tab_content").offset().top
				}, 1000);
			});
		});

	});
</script>

<div class="row">
	<div class="col-md-12">
		<a id="create_form_btn" class="btn btn-primary" style="display:none;">สร้างแบบประเมิน</a>
		<div id="create_form_div" style="display:none;">
			<div class="panel panel-bluegray">
				<div class="panel-heading panel_table_iserl">
					<h2>สร้างแบบประเมิน</h2>
				</div>
				<div class="panel-body">
					<form id="create_form" class="form-horizontal row-border">
						<div class="form-group" id="fm_description_div">
							<label for="fm_description" class="col-md-2 control-label">หัวข้อแบบประเมิน
							<span class="red_star">*</span></label>
							<div class="col-md-10">
								<input type="text" class="form-control" name="fm_description" id="fm_description" placeholder="ชื่อแบบประเมิน" value="">
							</div>
						</div>

						<div class="form-group" id="fm_detail_div">
							<label for="fm_detail" class="col-md-2 control-label">คำชี้แจง
							<span class="red_star">*</span></label>
							<div class="col-md-10">
								<textarea class="form-control autosize" name="fm_detail" id="fm_detail"></textarea>
							</div>
						</div>
						<div class="form-group" id="fm_type_div">
							<label for="fm_type" class="col-md-2 control-label">ประเภทแบบฟอร์ม
							<span class="red_star">*</span></label>
							<div class="col-md-10">
								<select class="form-control" name="fm_type" id="fm_type">
									<option value="evaluate_pre_in_guoup">ประเมินนิสิตในที่ปรึกษา</option>
									<option value="evaluate_pre">ประเมินนิสิตที่บรรยาย</option>
									<option value="evaluate_mc">ประเมินพิธีกร</option>
								</select>
							</div>
						</div>

						<div class="form-group" id="fm_description_div">
							<label for="create_fqp_btn" class="col-md-2 control-label">คำถาม
							<span class="red_star">*</span></label>
							<div class="col-md-10">
								<div class="row">
									<div class="col-md-12">
										<a id="create_fqp_btn" class="btn btn-primary">เพิ่มคำถามหลัก</a>
									</div>
								</div>
								<div class="col-md-12">
									<div id="question_div">
										<!-- controlled by script -->
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12">
							<a id="create_form_cancel_btn" class="btn btn-danger btn_iserl tooltips pull-left">ยกเลิก</a>
							<a id="create_form_save_btn" class="btn btn-success btn_iserl tooltipspull-right">บันทึก</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<br>
<div id="form_table_div" class="row" style="display:none">
	<div class="col-md-12">
		<div class="panel panel-bluegray">
			<div class="panel-heading panel_table_iserl">
				<h2>แบบประเมิน</h2>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body">
				<div class="panel-body no-padding" style=" border: 1px solid #fafafa;">
					<table id="form_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						<thead>
							<tr class="info" role="row">
								<th>ลำดับ</th>
								<th>fm_id</th>
								<th>ชื่อแบบฟอร์ม</th>
								<th>ดำเนินการ</th>
							</tr>
						</thead>
						<tbody>

						</tbody>
					</table>
					<div class="panel-footer">
				  </div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="evaluate_list_div" class="row" style="display:block;">
	<div class="col-md-12">
		<div class="panel panel-bluegray">
			<div class="panel-heading panel_table_iserl">
				<h2 id="evaluate_list_header"></h2>
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<div class="tab-container tab-default">
							<ul class="nav nav-tabs" role="tablist">
								<li role="presentation" class="li-text active">
								<a href="#evaluate_pre_in_guoup_tap" role="tab" data-toggle="tab"><b style="color:black;">รายชื่อนิสิตในที่ปรึกษา</b></a></li>
								<li role="presentation" class="li-text ">
								<a href="#evaluate_pre_tap" role="tab" data-toggle="tab"><b style="color:black;">รายชื่อนิสิตที่บรรยาย</b></a></li>
								<li role="presentation" class="li-text ">
								<a href="#evaluate_mc_tap" role="tab" data-toggle="tab"><b style="color:black;">รายชื่อพิธีกร</b></a></li>
							</ul>
							<div class="tab-content" id="evaluate_list_tab_content">
								<div role="tabpanel" class="tab-pane fade in active" id="evaluate_pre_in_guoup_tap">
									<div class="panel panel-bluegray">
										<div class="panel-heading panel_table_iserl">
											<h2>รายชื่อนิสิตในที่ปรึกษา</h2>
											<div class="panel-ctrls"></div>
										</div>
										<div class="panel-body">
											<table id="evaluate_pre_in_guoup_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
												<thead>
													<tr class="info" role="row">
														<th>ลำดับ</th>
														<th>ชื่อผู้สัมมนา</th>
														<th>ดำเนินการ</th>
													</tr>
												</thead>
												<tbody>

												</tbody>
											</table>
										</div>
									</div>
								</div>

								<div role="tabpanel" class="tab-pane fade" id="evaluate_pre_tap">
									<div class="panel panel-bluegray">
										<div class="panel-heading panel_table_iserl">
											<h2>รายชื่อนิสิตที่บรรยาย</h2>
											<div class="panel-ctrls"></div>
										</div>
										<div class="panel-body">
											<table id="evaluate_pre_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
												<thead>
													<tr class="info" role="row">
														<th>ลำดับ</th>
														<th>ชื่อผู้สัมมนา</th>
														<th>ดำเนินการ</th>
													</tr>
												</thead>
												<tbody>

												</tbody>
											</table>
										</div>
									</div>
								</div>

								<div role="tabpanel" class="tab-pane fade" id="evaluate_mc_tap">
									<div class="panel panel-bluegray">
										<div class="panel-heading panel_table_iserl">
											<h2>รายชื่อพิธีกร</h2>
											<div class="panel-ctrls"></div>
										</div>
										<div class="panel-body">
											<table id="evaluate_mc_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
												<thead>
													<tr class="info" role="row">
														<th>ลำดับ</th>
														<th>ชื่อพิธีกร</th>
														<th>ดำเนินการ</th>
													</tr>
												</thead>
												<tbody>

												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="evaluate_from_ans_div" class="row" style="display:none;">
	<div class="col-md-12">
		<div id="evaluate_from_header" class="panel fixed_position" style="color: #ffffff; background-color: rgb(27, 118, 159) !important; border-color: #607d8b; padding-left: 20px;padding-top: 10px;padding-bottom: 10px;" data-widget='{"draggable": "false"}' >

			<span class="topic"><b>รหัสนิสิต : </b></span><span class="topic" id="current_ps_code"></span>&nbsp;&nbsp;
			<span class="topic"><b>ชื่อ : </b></span><span class="topic" id="current_ps_name"></span>
			
			<br>
			<span class="topic"><b>อาจารย์ที่ปรึกษา : </b></span><span class="topic" id="current_gp_master_name"></span>
			<br>
			<div id="evaluate_from_article_header">
				<span class="topic"><b>Index : </b></span><span class="topic" id="current_index"></span> 
				<a id="current_pdf" href="#">
					<button type="button" class="btn btn-danger tooltips" data-toggle="modal" data-target="#"><i class="ti ti-download"></i> ดาวน์โหลด PDF</button>
				</a>
				<!-- <a id="current_ppt" href = "#">
					<button type="button" class="btn btn-social btn-google tooltips" data-toggle="modal" data-target="#"><i class="ti ti-download"></i> ดาวน์โหลด PPT</button>
				</a> -->
				<br>
				<span class="topic"><b>ชื่อบทความ : </b></span><span class="topic" id="current_ps_article"></span>
			</div>

		</div>
		
		<div id="evaluate_from_panel" class="panel panel-bluegray" style="position: static;">
			<div class="panel-heading panel_table_iserl">
				<h2 id="fm_description_ans_div"></h2>
			</div>
			<div class="panel-body">
				<div class="panel-body no-padding" style=" border: 1px solid #fafafa;">
					<div class="col-md-12" id="fm_detail_ans_div">

					</div>
					<div class="col-md-12" id="fm_ans_element_controller">

					</div>
					
					<div class="col-md-12">
						<a class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" id="back_to_select_ps_btn">ยกเลิก</a>
						<a class="btn btn-success btn_iserl tooltips pull-right " title="คลิกปุ่มเพื่อบันทึกข้อมูล" id="save_ans_btn">บันทึก</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(document).ready(function() {

		$(window).scroll(function(){
		  var fixed_position = $('.fixed_position')
		  var scroll = $(window).scrollTop();
		  if (scroll >= 120) {
				fixed_position.addClass('fixed');
				$('#evaluate_from_panel').css({
					'margin-top' : $('#evaluate_from_header').outerHeight(true) + 'px'
				});
			} else {
			 fixed_position.removeClass('fixed');
			 $('#evaluate_from_panel').css({
				 'margin-top' : '0px'
			 });
			}
		});

		$('.dataTable').each(function(index, el) {
		  $('.dataTables_filter input').eq(index).attr('placeholder','Search...');
		  $('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
		  $('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
		  $('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		  
		 
		});
		
	});

</script>
