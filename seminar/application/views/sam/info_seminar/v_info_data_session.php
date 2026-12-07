<!--
* v_info_data_session
* Display input form Seminar_ranking
* @input  ajax bases
* @output ajax bases
* @author Poobes
* @Create Date 2560-09-16
-->

<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<style media="screen">
  #seminar_ranking_table tbody tr {
    cursor: pointer;
  }
  .seminar_add_icheck {
    cursor: pointer;
  }
	.sortable-ghost{
		opacity: .5;
  	background: #C8EBFB;
	}
</style>

<script type="text/javascript">
	// $(document).ready(function() {
		// $('#ss_years').select2();
	// });
  $(document).ready(function() {
		$('body').tooltip({
	    selector: '.tooltips'
		});
	

    // [START] tmp valiable <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    var tmp_ss_id;
    var tmp_ps_id;
    var tmp_ps_add_check_amount;
    // [END] tmp valiable >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>



    // [START] seminar session table <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    // define seminar session table
		var session_table = $("#session_table").DataTable({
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
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
	  });// [END] define seminar session table
    function get_all_session_by_year() {
      // show seminar session table data
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_all_session_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
        session_table.clear();
        $.each(data, function(index){
          session_table.row.add([
            '<center>'+(index+1)+'<center>',
            this.ss_date,
            // this.master_name_in_session,
            '<center>'+this.std_in_session+'<center>',
						'<center>'+this.mc_in_session+'<center>',
            '<center><a at="'+this.ss_id+'" name="seminar_list_btn" at_ss_date="'+this.ss_date+' (ลำดับที่ '+(index+1)+' จากตารางการสัมมนา)" class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" data-toggle="tooltip" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"></a> <center>'
          ]);
        });
        session_table.draw();
      });// [END] show seminar session table data
      // show amount of person who doesn't in seminar session
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_student_amount_not_in_seminar_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
        $.each(data, function(){
          $('#std_not_in_seminar').text(this.std_amount_not_in_seminar);
        });
      });// [END] show amount of person who doesn't in seminar session
			// show all of person in seminar by year
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_all_student_in_seminar_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
        $.each(data, function(){
          $('#all_std').text(this.all_std);
        });
      });// [END] show all of person in seminar by year
    }// [END] get_all_session_by_year()

    // seminar session detail btn
    $(document).on("click","a[name='seminar_list_btn']", function (e) {
      tmp_ss_id =  $(this).attr('at');
			$('#seminar_list_header').text('ตารางรายชื่อผู้สัมมนาวันที่ '+$(this).attr('at_ss_date'));
      $('#mc_list_header').text('ตารางรายชื่อพิธีกรวันที่ '+$(this).attr('at_ss_date'));
			$('#seminar_list_div').fadeIn(1000);
      $('#mc_list_div').fadeIn(1000);
      update_all_datatable();
      $('html, body').animate({
          scrollTop: $("#seminar_list_div").offset().top
      }, 1000);
    });// [END] seminar_list_btn
    // [END] seminar session table >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>



    // [START] seminar add list table <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    // define seminar add list table
		var seminar_add_list_table = $("#seminar_add_list_table").DataTable({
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
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});
		// define mc add list table
		var mc_add_list_table = $("#mc_add_list_table").DataTable({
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
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			}
		});

    // run when seminar_list_btn has been clicked
    function get_std_and_mc_not_in_seminar_by_year() {
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_student_not_in_seminar_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
				seminar_add_list_table.clear();
        $.each(data, function(index){
          seminar_add_list_table.row.add([
            '<center><input type="checkbox" class="seminar_add_icheck" value="'+this.ps_id+'">'+'</center><input type="hidden" name="seminar_unrank_ps_id" value="'+this.ps_id+'">',
            '<center>'+this.ps_code+'</center>',
            this.ps_name
          ]);
        });
				seminar_add_list_table.draw();
			});
			$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_mc_not_in_seminar_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
        mc_add_list_table.clear();
        $.each(data, function(index){
					mc_add_list_table.row.add([
            '<center><input type="checkbox" class="mc_add_icheck" value="'+this.ps_id+'">'+'</center><input type="hidden" name="mc_unrank_ps_id" value="'+this.ps_id+'">',
            '<center>'+this.ps_code+'</center>',
            this.ps_name
          ]);
        });
				mc_add_list_table.draw();
      });
    }// [END] get_std_and_mc_not_in_seminar_by_year()

    $('#chenge_seminar_list_status').text('บันทึก');
    // [START] add_seminar_list_btn
    $('#add_seminar_list_btn').on('click', function(){
      if ($(".seminar_add_icheck:checked").map(function(){return $(this).val();}).toArray() == '') {
        swal({   title: "ไม่สามารถเพิ่มข้อมูลได้",
        text: "คุณยังไมได้่ทำการเลือกรายชื่อผู้สัมมนาที่จะเพิ่มลงในวันสัมมนา",
        type: "warning",
        showCancelButton: false,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "ฉันเข้าใจแล้ว",
        closeOnConfirm: false ,
        cancelButtonText: 'ยกเลิก'});
      } else {
        $('#chenge_seminar_list_status').text('กำลังบันทึก');
        $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/add_seminar_list_ajax",{
          post_ps_id_add : $(".seminar_add_icheck:checked").map(function(){return $(this).val();}).toArray(),
          post_ss_id : tmp_ss_id
        }, function(result) {
          update_all_datatable();
          swal("บันทึกสำเร็จ!", "ลำดับการสัมมนาถูกเปลี่ยนแล้ว", "success");
          setTimeout(function(){
            $('#chenge_seminar_list_status').text('บันทึกสำเร็จ');
            $('#chenge_seminar_list_status').fadeOut(1000, function(){
              $('#chenge_seminar_list_status').text('บันทึก');
              $('#chenge_seminar_list_status').fadeIn(100);
            });
          }, 1000);
        });
      }
    });// [END] add_seminar_list_btn

		$('#chenge_mc_list_status').text('บันทึก');
		// [START] add_mc_list_btn
		$('#add_mc_list_btn').on('click', function(){
			if ($(".mc_add_icheck:checked").map(function(){return $(this).val();}).toArray() == '') {
				swal({   title: "ไม่สามารถเพิ่มข้อมูลได้",
				text: "คุณยังไมได้่ทำการเลือกรายชื่อผู้สัมมนาที่จะเพิ่มลงในวันสัมมนา",
				type: "warning",
				showCancelButton: false,
				confirmButtonColor: "#DD6B55",
				confirmButtonText: "ฉันเข้าใจแล้ว",
				closeOnConfirm: false ,
				cancelButtonText: 'ยกเลิก'});
			} else {
				$('#chenge_mc_list_status').text('กำลังบันทึก');
				$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/add_mc_list_ajax",{
					post_ps_id_add : $(".mc_add_icheck:checked").map(function(){return $(this).val();}).toArray(),
					post_ss_id : tmp_ss_id,
					post_mc_duration : $('#mc_duration').val()
				}, function(result) {
					update_all_datatable();
					swal("บันทึกสำเร็จ!", "ลำดับการสัมมนาถูกเปลี่ยนแล้ว", "success");
					setTimeout(function(){
						$('#chenge_mc_list_status').text('บันทึกสำเร็จ');
						$('#chenge_mc_list_status').fadeOut(1000, function(){
							$('#chenge_mc_list_status').text('บันทึก');
							$('#chenge_mc_list_status').fadeIn(100);
						});
					}, 1000);
				});
			}
		});// [END] add_mc_list_btn
    // [END] seminar add list table >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>



    // [START] seminar ranking table <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    // define seminar ranking table
    var seminar_ranking_tbody = $('#seminar_ranking_tbody').sortable({
      group: 'seminar_ranking_tbody',
      pullPlaceholder: false,
			ghostClass: 'sortable-ghost'
    });
		var seminar_ranking_table = $("#seminar_ranking_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				//"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
        "searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			},
			"paging": false,
			"info": false
		});

    // run when seminar_list_btn has been clicked
    function get_seminar_rank_ajax(){
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_seminar_rank_ajax",{
        post_ss_id : tmp_ss_id
      }, function(result) {
        var data = JSON.parse(result);
        seminar_ranking_table.clear();
        $.each(data, function(index){
					if (this.is_evaluated == '1') {
						seminar_ranking_table.row.add([
	            '<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
	            '<center>'+this.ps_code+'</center>',
	            this.ps_name,
	            '<center>'+
								'<a at="'+this.ps_id+'" name="reject_pre_btn" title="ไม่ผ่านการสัมมนา" class="tooltips btn btn-warning"><i class="ti ti-alert"></i></a> '+
								'<a class="btn disabled btn-success")>เสร็จสิ้นการสัมมนา</a>'+
							'</center>'
	          ]);
					} else {
						seminar_ranking_table.row.add([
	            '<center>'+(index+1)+'</center><input type="hidden" name="seminar_ranking_ps_id" value="'+this.ps_id+'">',
	            '<center>'+this.ps_code+'</center>',
	            this.ps_name,
	            '<center>'+
								'<a at="'+this.ps_id+'" at_ps="เลื่อนวันสัมมนาของ '+this.ps_name+' '+this.ps_code+'" name="seminar_change_date_btn" class="btn btn-primary tooltips")>เลื่อนวันสัมมนา</a> '+
		            '<a at="'+this.ps_id+'" name="seminar_delete_list_btn" class="tooltips btn btn-danger del_data" title="ลบรายชื่อผู้สัมมนา" )><i class="ti ti-close"></i></a>'+
							'</center>'
	          ]);
					}
        });
        seminar_ranking_table.draw();
      });
    }// [END] get_seminar_rank_ajax()


		// [START] mc list table <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
		// define mc list table
		var mc_list_morning_table = $("#mc_list_morning_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				//"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			},
			"paging": false,
			"info": false
		});
		var mc_list_afternoon_table = $("#mc_list_afternoon_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				//"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"createdRow": function (row, data, index) {
				$.each(row,function(index) {
					$(row).addClass('tr_table');
				});
			},
			"paging": false,
			"info": false
		});

		// run when mc_list_btn has been clicked
		function get_mc_list_ajax(){
			$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_mc_list_ajax",{
				post_ss_id : tmp_ss_id
			}, function(result) {
				var data = JSON.parse(result);
				mc_list_morning_table.clear();
				mc_list_afternoon_table.clear();
				var index1 = 1;
				var index2 = 1;
				$.each(data, function(){
					if (this.mc_duration == '1') {
						mc_list_morning_table.row.add([
							'<center>'+(index1++)+'</center><input type="hidden" name="mc_list_ps_id" value="'+this.ps_id+'">',
							'<center>'+this.ps_code+'</center>',
							this.ps_name,
							'<center><a at="'+this.ps_id+'" name="mc_delete_list_btn" class="tooltips btn btn-danger del_data" title="ลบรายชื่อพิธีกร"><i class="ti ti-close"></i></a><center>'
						]);
					} else if (this.mc_duration == '2') {
						mc_list_afternoon_table.row.add([
							'<center>'+(index2++)+'</center><input type="hidden" name="mc_list_ps_id" value="'+this.ps_id+'">',
							'<center>'+this.ps_code+'</center>',
							this.ps_name,
							'<center><a at="'+this.ps_id+'" name="mc_delete_list_btn" class="tooltips btn btn-danger del_data" title="ลบรายชื่อพิธีกร"><i class="ti ti-close"></i></a><center>'
						]);
					}
				});
				mc_list_morning_table.draw();
				mc_list_afternoon_table.draw();
			});
		}// [END] get_mc_list_ajax()

		// [START] delete person in session btn
		$(document).on("click","a[name='mc_delete_list_btn']", function (e) {
			var post_mc_delete_ps_id = $(this).attr('at');
			swal({   title: "คุณต้องการลบใช่หรือไม่?",
			text: "หากลบแล้วจะไม่สามารถกู้คืนได้อีก!",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "ใช่ !! ฉันต้องการลบข้อมูลนี้",
			closeOnConfirm: false ,
			cancelButtonText: 'ยกเลิก'},
			function(){
				$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/delete_mc_list_ajax",{
					post_mc_delete_ps_id : post_mc_delete_ps_id
				}, function() {
					update_all_datatable();
					swal("ลบรายการสำเร็จ!", "ข้อมูลที่คุณเลือกได้ลบออกจากระบบแล้ว", "success");
				});
			});
		});// [END] delete person in session btn

    // [START] change session btn
    $(document).on("click","a[name='seminar_change_date_btn']", function (e) {
      $('#seminar_session_select').empty();
      tmp_ps_id = $(this).attr('at');
      $('#change_seminar_preson_session_heading').text($(this).attr('at_ps'));
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_all_session_by_year_ajax",{
        post_year : $('#ss_years').val()
      }, function(result) {
        var data = JSON.parse(result);
        $('#seminar_session_select').append('<option value="0">กรุณาเลือกวันสัมมนาที่ต้องการเลื่อน</option>');
        $.each(data, function(index){
          $('#seminar_session_select').append('<option value="'+this.ss_id+'">วันที่ '+this.ss_date+' (มีผู้สัมมนา '+this.std_in_session+')</option>');
        });
        $('#change_seminar_preson_session_modal').modal('show');
      });
    });// [END] change session btn

    // [START] change session submit btn
    $('#change_seminar_preson_session_btn').on('click', function(){
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/change_seminar_preson_session_ajax",{
        post_ss_id : $('#seminar_session_select').val(),
        post_ps_id : tmp_ps_id
      }, function() {
        $('#change_seminar_preson_session_modal').modal('hide');
        if ($('#seminar_session_select').val() == 0) {
          swal("กรุณาเลือกวันสัมมนา");
        } else {
          swal("บันทึกสำเร็จ!", "ลำดับการสัมมนาถูกเปลี่ยนแล้ว", "success");
          update_all_datatable();
        }
      });
    });// [END] change session submit btn

    // [START] delete person in session btn
    $(document).on("click","a[name='seminar_delete_list_btn']", function (e) {
      var post_seminar_delete_ps_id = $(this).attr('at');
      swal({   title: "คุณต้องการลบใช่หรือไม่?",
      text: "หากลบแล้วจะไม่สามารถกู้คืนได้อีก!",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: "ใช่ !! ฉันต้องการลบข้อมูลนี้",
      closeOnConfirm: false ,
      cancelButtonText: 'ยกเลิก'},
      function(){
        $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/delete_seminar_rank_ajax",{
          post_seminar_delete_ps_id : post_seminar_delete_ps_id
        }, function() {
          get_seminar_rank_ajax();
          $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/change_seminar_rank_ajax",{
            post_seminar_ranking_ps_id : $("input[name=seminar_ranking_ps_id]").serializeArray()
          }, function() {
            update_all_datatable();
            swal("ลบรายการสำเร็จ!", "ข้อมูลที่คุณเลือกได้ลบออกจากระบบแล้ว", "success");
          });
        });
      });
    });// [END] delete person in session btn

		// [START] reject presentation btn
		$(document).on("click","a[name='reject_pre_btn']", function (e) {
			var reject_pre_ps_id_tmp = $(this).attr('at');
			swal({   title: "ยืนยันการเปลี่ยนสถานะ",
			text: "การกระทำนี้จะเปลี่ยนสถานะของผู้สัมมนาเป็น ไม่ผ่านการสัมมนา",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "ยันยืน",
			closeOnConfirm: false ,
			cancelButtonText: 'ยกเลิก'},
			function(){
				$.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/reject_pre_ajax",{
					post_reject_pre_ps_id : reject_pre_ps_id_tmp
				}, function() {
					update_all_datatable();
					swal("ลบรายการสำเร็จ!", "ข้อมูลที่คุณเลือกได้ลบออกจากระบบแล้ว", "success");
				});
			});
		});// [END] reject presentation btn

    // [START] change ranking in session btn
    $('#chenge_seminar_rank_status').text('บันทึก');
    $('#chenge_seminar_rank_btn').on('click', function(){
      $('#chenge_seminar_rank_status').text('กำลังบันทึก');
	  console.log({
        post_seminar_ranking_ps_id : $("input[name=seminar_ranking_ps_id]").serializeArray()
      });
	  
      $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/change_seminar_rank_ajax",{
        post_seminar_ranking_ps_id : $("input[name=seminar_ranking_ps_id]").serializeArray()
      }, function() {
        update_all_datatable();
        swal("บันทึกสำเร็จ!", "ลำดับการสัมมนาถูกเปลี่ยนแล้ว", "success");
        setTimeout(function(){
          $('#chenge_seminar_rank_status').text('บันทึกสำเร็จ');
          $('#chenge_seminar_rank_status').fadeOut(1000, function(){
            $('#chenge_seminar_rank_status').text('บันทึก');
            $('#chenge_seminar_rank_status').fadeIn(100);
          });
        }, 1000);
      });
    });// [END] change ranking in session btn
    //[END seminar ranking table] >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>



    // [START] ETC. <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    // get year data to <select id="ss_years">
    $.post("<?php echo site_url()?>"+"/sam/Seminar_ranking/get_session_years_ajax",{
			//NO DATA REQ
		}, function(result) {
			var data = JSON.parse(result);
			$.each(data, function(){
				$('#ss_years').append('<option value = "'+this.ss_year+'">'+this.ss_year+'</option>');
			});
      get_all_session_by_year();
		});
    // run when <select id="ss_years"> has been selected
    $('#ss_years').on('change', function(){
      get_all_session_by_year();
			$('#seminar_list_div').fadeOut(1000);
      $('#mc_list_div').fadeOut(1000);
    });

    // update all datatable
    function update_all_datatable() {
      get_seminar_rank_ajax();
			get_mc_list_ajax();
      get_std_and_mc_not_in_seminar_by_year();
      get_all_session_by_year();
    }

    // define ickeck
    $('input').iCheck({
      checkboxClass: 'icheckbox_minimal',
      radioClass: 'iradio_minimal',
      increaseArea: '20%' // optional
    });
    // [END] ETC. >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

		$('.dataTable').each(function(index, el) {
      $('.dataTables_filter input').eq(index).attr('placeholder','Search...');
      $('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
      $('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
      $('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
    });

  });// [END] ready fn

</script>

<div id="ttt"></div>

<div id="div_top" class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
	<div class="panel-heading panel_table_iserl">
    <h2>จัดลำดับการสัมมนา</h2>
	</div>
	<div class="panel-body">
		<div class="row ">
			<div class="form-group">
				<div class="col-md-12">
					<label class="col-md-1">ปีการศึกษา</label>
					<div class="col-md-2">
					  <select id="ss_years" data-placeholder=' กรุณาเลือก ' style='text-align: left;' name='semester'  class="form-control select2"></select>
					</div>
				   <div class="col-md-9">
					  ผู้สัมมนาที่ยังไม่ถูกจัดลำดับการสัมมนามีจำนวน <b id="std_not_in_seminar"></b> คน จากทั้งหมด <b id="all_std"></b> คน
					</div>

				</div>
			</div>
		</div>
		<br>
			<!-- ตารางแสดงวันที่สัมมนาทั้งหมดตามปีการศึกษาที่เลือก -->
			<div class="col-md-12">
        <div class="panel panel-primary" data-widget='{"draggable": "false"}'>
          <div class="panel-heading panel_table_iserl">
            <h2>ตารางการสัมมนา</h2>
						<div class="panel-ctrls"></div>
          </div>
          <div class="panel-body" style=" border: 1px solid #fafafa;">
            <table id="session_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
              <thead>
               <!-- <tr class="info" role="row">
                  <th width="10%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
                  <th width="25%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>วันที่สัมมนา</strong></th>
                  <th width="25%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>อาจารย์ที่ปรึกษา</strong></th>
									<th width="15%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>จำนวนผู้สัมมนา</strong></th>
                  <th width="15%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>จำนวนพิธีกร</strong></th>
                  <th width="10%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ดำเนินการ</strong></th>
                </tr> !-->
                <tr class="info">
					<th style="text-align:center">ลำดับ</th>
					<th style="text-align:center">วันที่สัมมนา</th>
					<!-- <th style="text-align:center">อาจารย์ที่ปรึกษา</th> -->
					<th style="text-align:center">จำนวนผู้สัมมนา</th>
					<th style="text-align:center">จำนวนพิธีกร</th>
					<th style="text-align:center">ดำเนินการ</th>
				</tr>
              </thead>
            </table>
          </div>
          <div class="panel-footer">
          </div>
        </div>
			</div>

		</div>
	</div>
</div>


<div class="row" id="seminar_list_div" style="display: none">
  <div class="col-md-12">
    <div class="panel panel-primary" data-widget='{"draggable": "false"}'>

      <div class="panel-heading panel_table_iserl">
					<b id="seminar_list_header"></b>
				<div class="pull-right">
					<div data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body, .panel-footer&quot;}"></div>
				</div>
      </div>

      <div class="panel-body" style=" border: 1px solid #fafafa;">

				<!-- ตารางแสดงรายชื่อผู้สัมมนาที่สามารถเพิ่มเข้าสู่วันที่สัมมนาได้ -->
				<div class="col-md-5" id="seminar_add_list_div">
					<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<b id="seminar_add_list_header">เพิ่มรายชื่อผู้สัมนา</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body" style=" border: 1px solid #fafafa;">
							<table id="seminar_add_list_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="20%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>เลือก</strong></th>
										<th style='text-align:center;, width="40%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="40%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
									</tr>
								</thead>
							</table>
							<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px; margin: 0px -10px -10px -10px;">
								<button class="btn btn-success pull-right" id="add_seminar_list_btn"><span id="chenge_seminar_list_status" style="display: block"></span></button>
							</div>
						</div>
					</div>
				</div><!-- seminar_add_list_div -->

				<!-- ตารางแสดงรายชื่อผู้สัมมนาทีอยู่ในวันสัมมนาทั้งหมดตามวันสัมมนาที่เลือก -->
				<div class="col-md-7" id="seminar_ranking_list_div">
					<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<b id="seminar_ranking_list_header">ลำดับการขึ้นสัมมนา</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body">
							<table id="seminar_ranking_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="15%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th style='text-align:center;, width="25%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="25%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
										<th style='text-align:center;, width="35%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ดำเนินการ</strong></th>
									</tr>
								</thead>
								<tbody id="seminar_ranking_tbody">
								</tbody>
							</table>
							<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px; margin: 0px -10px -10px -10px;">
								<button class="btn btn-success pull-right" id="chenge_seminar_rank_btn"><span id="chenge_seminar_rank_status" style="display: block"></span></button>
							</div>
						</div><!-- seminar ranking list panel-body -->
					</div><!-- seminar ranking list panel -->
				</div><!-- seminar ranking list div -->

      </div><!-- seminar list panel-body -->
    </div><!-- seminar list panel -->
  </div><!-- seminar list div_col-md-12 -->
</div><!-- seminar list div -->

<div class="row" id="mc_list_div" style="display: none">
  <div class="col-md-12">
    <div class="panel panel-primary" data-widget='{"draggable": "false"}'>

      <div class="panel-heading panel_table_iserl">
					<b id="mc_list_header"></b>
				<div class="pull-right">
					<div data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body, .panel-footer&quot;}"></div>
				</div>
      </div>

      <div class="panel-body" style=" border: 1px solid #fafafa;">

				<!-- ตารางแสดงรายชื่อพิธีกรที่สามารถเพิ่มเข้าสู่วันที่สัมมนาได้ -->
				<div class="col-md-6" id="mc_add_list_div">
					<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<b id="mc_add_list_header">เพิ่มรายชื่อพิธีกร</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body" style=" border: 1px solid #fafafa;">
							<br>
							<div class="col-md-3">
								<span>ช่วงเวลา : </span>
							</div>
							<div class="col-md-9">
								<select class="form-control" name="" id="mc_duration">
									<option value="1">ช่วงต้น</option>
									<option value="2">ช่วงปลาย</option>
								</select>
							</div>
							<br><br>
							<table id="mc_add_list_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="20%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>เลือก</strong></th>
										<th style='text-align:center;, width="40%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="40%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
									</tr>
								</thead>
							</table>
							<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px; margin: 0px -10px -10px -10px;">
								<button class="btn btn-success pull-right" id="add_mc_list_btn"><span id="chenge_mc_list_status" style="display: block"></span></button>
							</div>
						</div>
					</div>
				</div>

				<div class="col-md-6" id="mc_list_div">

					<!-- ตารางแสดงรายชื่อพิธีกรช่วงต้นทีอยู่ในวันสัมมนาทั้งหมดตามวันสัมมนาที่เลือก -->
					<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<b id="mc_list_morning_header">รายชื่อพิธีกรช่วงต้น</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body">
							<table id="mc_list_morning_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="15%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th style='text-align:center;, width="30%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="35%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
										<th style='text-align:center;, width="20%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ดำเนินการ</strong></th>
									</tr>
								</thead>
							</table>
						</div><!-- mx list morning panel-body -->
					</div><!-- mx list morning panel -->

					<!-- ตารางแสดงรายชื่อพิธีกรช่วงปลายทีอยู่ในวันสัมมนาทั้งหมดตามวันสัมมนาที่เลือก -->
					<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
						<div class="panel-heading panel_table_iserl">
							<b id="mc_list_afternoon_header">รายชื่อพิธีกรช่วงปลาย</b>
							<div class="panel-ctrls"></div>
						</div>
						<div class="panel-body">
							<table id="mc_list_afternoon_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" style="width:100%">
								<thead>
									<tr class="info" role="row">
										<th style='text-align:center;, width="15%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
										<th style='text-align:center;, width="30%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
										<th style='text-align:center;, width="35%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อ-นามสกุล</strong></th>
										<th style='text-align:center;, width="20%";'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ดำเนินการ</strong></th>
									</tr>
								</thead>
							</table>
						</div><!-- mx list afternoon panel-body -->
					</div><!-- mx list afternoon panel -->

				</div><!-- mx list div -->

			</div><!-- mc list panel-body -->
    </div><!-- mc list panel -->
  </div><!-- mc list div_col-md-12 -->
</div><!-- mc list div -->


<div class="modal fade" id="change_seminar_preson_session_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:40%;">
		<div class="modal-content">

			<div class="modal-header" style="text-align:center;">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<div class="panel-heading even_show2" >
					<b id="change_seminar_preson_session_heading"></b>
				</div>
			</div>

			<div class="modal-body">
        <div class="col-md-12">
          <select id="seminar_session_select" font-weight: bold data-placeholder=' กรุณาเลือกวันสัมมนาที่ต้องการเลือน ' style='text-align: left;' name='semester'  class="form-control"></select>
        </div>
			</div>

			<div class="modal-footer">
        <div class="col-md-12">
          <button class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" id="change_seminar_preson_session_btn">บันทึก</button>
        </div>
			</div>

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- [END] view -->
