 <!--
	* v_info_previous_topic
	* topic after seminar
	* @input Detail of paper
	* @output -
	* @author Tiptara,Khemjira
	* @Create Date 2560-10-18
	* @Update Date 2562-01-09
-->

	<!--sam -->
<?PHP
include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<!--
	script image Add icon
-->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-typeahead/typeahead.bundle.min.js"> </script>
<html>

	<?php
	/* icons */
	$imgAdd = array(
	   "src" => base_url().$this->config->item("img_add"),
	    "width" => "16",
	    "height" => "16"
	);
	?> <!-- End php -->
<script>
//variable
	var count_sub = 1; //tmp number for row of author
	var count_sub1 = 1;
	var count_key = 1;
	var count_key1 = 1;
/*
* check_form
* check input and submit form
* @input -
* @output  submit
* @author Khemjira
* @Create Date -
* @Update Date 2562-01-09
*/
		function check_form(form_id){
			var check_frm = validate_form_pbms(form_id);
		  var ij = document.getElementById('jou_index').value; //index
		  var ip = document.getElementById('pro_index').value;

		  swal({
		  title: "Are you sure?",
		  text: "Your will not be able to recover this imaginary file!",
		  type: "warning",
		  showCancelButton: true,
		  confirmButtonClass: "btn-danger",
		  confirmButtonText: "บันทึก",
		  cancelButtonText: "ยกเลิก",
		  closeOnConfirm: false
			},
			function(){
			  if(check_frm == true){
		    setTimeout(function(){$("#"+form_id).submit();},200);
		  }
		  else {
		    {
		  swal("cuation!", "Your input still empty.", "error");
		    }
		  }
			}); //console.log(ele_name);
		} //end fn check_form



	/*
	* addsub
	* Align the button to remove the barely input for jou
	* @input -
	* @output  tap and button
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function addsub(){
		var sub = "<div id=\"tr"+count_sub+"\" class=\"form-group\">";
			sub +="<label class=\"col-sm-3 control-label\" \"><label style=\"color:red\"></label></label>";
			sub +="<a href =\"javascript:void(0);\" onclick=\"show_modal_del_sub("+count_sub+")\" ><button type='button' class='btn btn-danger btn-ml' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltips link' ><i class='ti ti-close'></i></button></a>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"jou_fauthor[]\" placeholder=\"ชื่อ\">";
			sub +="</div>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"jou_mauthor[]\" placeholder=\"ชื่อกลาง\" >";
			sub +="</div>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"jou_lauthor[]\" placeholder=\"นามสกุล\" >";
			sub +="</div>";
			sub +="</div>";
			$("#add_sub").append(sub);
			count_sub += 1;
	}// End addsub

	/*
	* addub1
	* Align the button to remove the barely input for pro
	* @input -
	* @output  tap and button
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function addsub1(){
		var sub = "<div id=\"tr"+count_sub1+"\" class=\"form-group\">";
			sub +="<label class=\"col-sm-3 control-label\" \"><label style=\"color:red\"></label></label>";
			sub +="<a href =\"javascript:void(0);\" onclick=\"show_modal_del_sub1("+count_sub1+")\"><button type='button' class='btn btn-danger btn-ml' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltips link' ><i class='ti ti-close'></i></button></a>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"pro_fauthor[]\" placeholder=\"ชื่อ\" >";
			sub +="</div>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"pro_mauthor[]\" placeholder=\"ชื่อกลาง\" >";
			sub +="</div>";
			sub +="<div class=\"col-md-2\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"pro_lauthor[]\" placeholder=\"นามสกุล\" >";
			sub +="</div>";
			sub +="</div>";
			$("#add_sub1").append(sub);
			count_sub1 += 1;
	}// END addsub1

	/*
	* addkey
	* Align the button to remove the barely input for jou
	* @input -
	* @output  tap and button
	* @author Tiptara
	* @Create Date 2560-10-18
	*/
	function addkey(){
		var sub = "<div id=\"td"+count_key+"\" class=\"form-group\">";
			sub +="<label class=\"col-sm-3 control-label\"><label style=\"color:red\"></label></label>";
			sub +="<a href =\"javascript:void(0);\" onclick=\"show_modal_del_key("+count_key+")\"><button type='button' class='btn btn-danger btn-ml' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltips link' ><i class='ti ti-close'></i></button></a>";
			sub +="<div class=\"col-md-6\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"jou_key[]\" placeholder=\"คำสำคัญ\" >";
			sub +="</div>";
			sub +="</div>";
			$("#add_key").append(sub);
			count_key += 1;
	}//END addkey

	/*
	* addkey1
	* Align the button to remove the barely input for pro
	* @input -
	* @output  tap and button
	* @author Tiptara
	* @Create Date 2560-10-18
	*/
	function addkey1(){
		var sub = "<div id=\"td"+count_key1+"\" class=\"form-group\">";
			sub +="<label class=\"col-sm-3 control-label\"></label>";
			sub +="<a href =\"javascript:void(0);\" onclick=\" show_modal_del_key1("+count_key1+")\"><button type='button' class='btn btn-danger btn-ml' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltips link' ><i class='ti ti-close'></i></button></a>";
			sub +="<div class=\"col-md-6\">";
			sub +="<input type=\"text\" id=\"\" class=\"form-control\" name=\"pro_key[]\" placeholder=\"คำสำคัญ\" >";
			sub +="</div>";
			sub +="</div>";
			$("#add_key1").append(sub);
			count_key1 += 1;
	}//End addkey1

	/*
	* show_modal_del_sub
	* show modal for delete Author
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function show_modal_del_sub(count) {
		$("#tmp_count").val(count);
		$("#modal_del_a_j").modal('show');
	}

	/*
	* delsub
	* check if  for jou
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function delsub(){
		var count = $('#tmp_count').val();
		$("#tr"+ count).remove();
		$("span.chk_list").each(function (num){
			$(this).html(""+(num+1)+"");
		});
		// count_sub -=1;
		// var delete_btn = this;
    //         swal({
    //             title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
    //             text: "คุณต้องการลบชื่อผู้แต่งใช่หรือไม่ !",
    //             type: "error",
    //             showCancelButton: true,
    //             confirmButtonColor: '#DD6B55',
    //             confirmButtonText: 'ตกลง',
    //             cancelButtonText: "ยกเลิก",
    //             closeOnConfirm: false,
    //             closeOnCancel: false
    //         },
    //         function(isConfirm) {
    //             if (isConfirm) {
    //                 swal({
    //                     title: 'ลบข้อมูลสำเร็จ!',
    //                     text: 'ลบชื่อผู้แต่งเรียบร้อย',
    //                     type: 'success'
    //                 }, function() {
    //                 	// alert (delete_btn.href);
    //                     $("#tr"+ count).remove();
		// 				$("span.chk_list").each(function (num){
		// 			  		$(this).html(""+(num+1)+"");
		// 				});
		// 				count -=1;
    //                 });
		//
    //             } else {
    //                 swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
    //             }
    //     });
	}//end swal delete ผูแต่ง

	/*
	* show_modal_del_sub1
	* show modal for delete Author
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function show_modal_del_sub1(count) {
		$("#tmp_count1").val(count);
		$("#modal_del_a_p").modal('show');
	}

	/*
	* delsub1
	* check if for pro
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function delsub1(){
		var count = $('#tmp_count1').val();
		$("#tr"+ count).remove();
		$("span.chk_list").each(function (num){
			$(this).html(""+(num+1)+"");
		});
		// var delete_btn = this;
    //         swal({
    //             title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
    //             text: "คุณต้องการลบชื่อผู้จัดใช่หรือไม่ !",
    //             type: "error",
    //             showCancelButton: true,
    //             confirmButtonColor: '#DD6B55',
    //             confirmButtonText: 'ตกลง',
    //             cancelButtonText: "ยกเลิก",
    //             closeOnConfirm: false,
    //             closeOnCancel: false
    //         },
    //         function(isConfirm) {
    //             if (isConfirm) {
    //                 swal({
    //                     title: 'ลบข้อมูลสำเร็จ!',
    //                     text: 'ลบข้อมูลผู้จัดเรียบร้อย',
    //                     type: 'success'
    //                 }, function() {
    //                 	// alert (delete_btn.href);
    //                     $("#tr"+ count).remove();
		// 				$("span.chk_list").each(function (num){
		// 			  		$(this).html(""+(num+1)+"");
		// 				});
		// 				count -=1;
    //                 });
		//
    //             } else {
    //                 swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
    //             }
    //      });
	}	//end swal delete ผู้จัด

	/*
	* show_modal_del_key
	* show modal for delete Author
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function show_modal_del_key(count) {
		$("#tmp_count_k").val(count);
		$("#modal_del_k_p").modal('show');
	}

	/*
	* delkey
	* check if  for jou
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function delkey(){
		var count = $('#tmp_count_k').val();
		$("#td"+ count).remove();
		$("span.chk_list").each(function (num){
			$(this).html(""+(num+1)+"");
		});
		// var delete_btn = this;
    //         swal({
    //             title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
    //             text: "คุณต้องการลบข้อมูลคำสำคัญใช่หรือไม่ !",
    //             type: "error",
    //             showCancelButton: true,
    //             confirmButtonColor: '#DD6B55',
    //             confirmButtonText: 'ตกลง',
    //             cancelButtonText: "ยกเลิก",
    //             closeOnConfirm: false,
    //             closeOnCancel: false
    //         },
    //         function(isConfirm) {
    //             if (isConfirm) {
    //                 swal({
    //                     title: 'ลบข้อมูลสำเร็จ!',
    //                     text: 'ลบข้อมูลคำสำคัญเรียบร้อย',
    //                     type: 'success'
    //                 }, function() {
    //                 	// alert (delete_btn.href);
    //                    $("#td"+ count).remove();
		// 				$("span.chk_list").each(function (num){
		// 			  		$(this).html(""+(num+1)+"");
		// 				});
		// 				count -=1;
    //                 });
		//
    //             } else {
    //                 swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
    //             }
    //      });
	}//end swal delete คำสำคัญ

	/*
	* show_modal_del_key1
	* show modal for delete Author
	* @input -
	* @output -
	* @author Khemjira Sirikeasaechon
	* @Create Date 2562-04-02
	*/
	function show_modal_del_key1(count) {
		$("#tmp_count_k1").val(count);
		$("#modal_del_k_j").modal('show');
	}

	/*
	* delkey1
	* check if  for pro
	* @input -
	* @output -
	* @author Tiptara
	* @Create Date 2560-10-18
	*/
	function delkey1(){
		var count = $('#tmp_count_k1').val();
		$("#td"+ count).remove();
		$("span.chk_list").each(function (num){
			$(this).html(""+(num+1)+"");
		});
		// var delete_btn = this;
    //         swal({
    //             title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
    //             text: "คุณต้องการลบข้อมูลคำสำคัญใช่หรือไม่ !",
    //             type: "error",
    //             showCancelButton: true,
    //             confirmButtonColor: '#DD6B55',
    //             confirmButtonText: 'ตกลง',
    //             cancelButtonText: "ยกเลิก",
    //             closeOnConfirm: false,
    //             closeOnCancel: false
    //         },
    //         function(isConfirm) {
    //             if (isConfirm) {
    //                 swal({
    //                     title: 'ลบข้อมูลสำเร็จ!',
    //                     text: 'ลบข้อมูลคำสำคัญเรียบร้อย',
    //                     type: 'success'
    //                 }, function() {
    //                 	// alert (delete_btn.href);
    //                    $("#td"+ count).remove();
		// 				$("span.chk_list").each(function (num){
		// 			  		$(this).html(""+(num+1)+"");
		// 				});
		// 				count -=1;
    //                 });
		//
    //             } else {
    //                 swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
    //             }
    //     });
	}//end swal delete คำสำคัญ

	$(document).ready(function(){
		$('textarea.autosize').autosize({append: "\n"});
		$("#e1, #e2").select2({width: '100%'}); // select name
			$("#e1").on('change',function(){
				$("#id_year").val($("option:selected",this).data("year"));
					var txt = $(this).val();
					$('#hide_id_txt').val(txt);
						var request = $.ajax({
			  			url: "<?php echo base_url();?>index.php/sam/journal_prev/insert",
			  			method: "POST",
			  			data: { txt : txt }
					});
				}); // Show years
				$("#e2").on('change',function(){
					var txt = $(this).val();
					$('#hide_id_txt2').val(txt);
							var request = $.ajax({
			  				url: "<?php echo base_url();?>index.php/sam/proceeding_prev/insert",
			  				method: "POST",
			  				data: { txt : txt }
							});
					}); // Show years
	}) // end

	function chk_validation(){
		var form = document.getElementByName("form_swal");
		var chk_valid = 0;
		if(form.per_id.value == "" ) {
			$("#div_tsName").addClass("has-error");
			chk_valid++;
		}

		if(chk_valid == 0){
			return true;
		}else{
			return false;
		}
	}//end chk_validation

	function submit(type) {
		if (type == 'J') {
			$("#form_submit_J").submit();
		}else {
			$("#form_submit_P").submit();
		}
	}

</script>

<!--
	color table and textare
-->
<style>
	  #col1{

	  }
	  #col2{
	    color: #e6e6e6;
	  }
	  #col3{
		color: #e6e6e6;
	      }
	  #col4{
	    color: #e6e6e6;
	  }
	  #col5{
	    color: #e6e6e6;
	  }
	  textarea {
	    resize: none;
	}
	li.active {
		text-decoration: underline;
	}
</style>

<!-- Modal delete author ๋J -->
<div class="modal fade" id="modal_del_a_j" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบชื่อผู้แต่งใช่หรือไม่ ?
					<input type="hidden" id="tmp_count" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delsub()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete author P -->
<div class="modal fade" id="modal_del_a_p" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบชื่อผู้จัดใช่หรือไม่ ?
					<input type="hidden" id="tmp_count1" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delsub1()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete key work P -->
<div class="modal fade" id="modal_del_k_p" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบข้อมูลคำสำคัญใช่หรือไม่ ?
					<input type="hidden" id="tmp_count_k" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delkey()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete key work J -->
<div class="modal fade" id="modal_del_k_j" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบข้อมูลคำสำคัญใช่หรือไม่ ?
					<input type="hidden" id="tmp_count_k1" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delkey1()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal submit form Journal-->
<div class="modal fade" id="modal_journal" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการบันทึกข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการบันทึกข้อมูลใช่หรือไม่ ?
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="submit('J')" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal submit form Proceeding-->
<div class="modal fade" id="modal_proceeding" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการบันทึกข้อมูล</h2>
					<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการบันทึกข้อมูลใช่หรือไม่ ?
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="submit('P')" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- content -->
<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
   <div class="panel-heading panel_heading_iserl">
        <h2> เพิ่มบทความย้อนหลัง </h2>
    <div class="panel-ctrls" data-actions-container="" ></div>
    </div>
    <div class="panel-editbox" data-widget-controls=""></div>
    <div class="panel-body">

      			<!--<div class="form-group">
   			  <div class="col-xs-3">
   			  <label class="col-sm-6 control-label">ชื่อผู้ใช้</label>
						<select name="jou_month" class="form-control" id="" >
								<option disabled selected value="">เลือกชนิดบทความ</option>
								<option value="#home2">Journal</option>
								<option value="#profile2">Proceeding</option>
						</select>
					</div>
					</div>-->

		<div class="tab-container tab-default">
				<ul class="nav nav-tabs">
					<li class="active"><a href="#home2" data-toggle="tab">Journal</a></li>
					<li><a href="#profile2" data-toggle="tab">Proceedings</a></li>
				</ul>

		<div class="tab-content">
			<div class="tab-pane active" id="home2">
			<form id="form_submit_J"  action="<?php echo site_url('sam/journal_prev/insert'); ?>" method="post" class="form-horizontal row-border" enctype="multipart/form-data">
				<!-- Choose person -->
				<input type='hidden' id='hide_id_txt' name='id_txt' value=''/>

				<div class="form-group">
					<label class="col-sm-3 control-label">ชื่อผู้ใช้</label>
					<div class="col-sm-6">
						<select id="e1" style="width:100% !important" class="populate" name="per_id"  >
							<option disabled selected="" value="">เลือก</option>
								<?php foreach($rs_pres as $name)//{if($name['ps_year']<date('Y'))
								{ ?>
							<option value="<?php echo $name['ps_id']; ?>" data-year="<?php echo $name['ps_year']; ?>" > <?php echo $name['ps_name']; ?> </option>
								<?php // }
								} ?>
						</select>
					</div>
				</div> <!-- END from grop -->

				<!-- End Choose person -->
				<div class="form-group">
					<label for="txtarea1" class="col-sm-3 control-label">Index<span class='required'>*</span> <br></label>
							<div class="col-sm-6">
								<input type="text" cols="20" rows="2" class="form-control" name="jou_index" value="" id="" placeholder="Index"  >
							</div>
				</div><!-- END from grop -->


				<div class="form-group">
					<label for="selector1" class="col-sm-3 control-label">หัวข้อสัมมนา<span class='required'>*</span> <br>Theme</label>
						<div class="col-sm-6">
							<input type="hidden" id="test" name= "jou_theme" style="width:100% !important">
							<script>
								$(function() {
									$("#test").select2({width: "100%", tags:[<?php foreach( $rs_thm->result() as $row){
										echo '"'.$row->thm_title.'",';
									}?>]});
								});
							</script>
						</div>
				</div><!-- END from grop -->

				<div class="form-group"><!--เรื่อง-->
					<label for="txtarea1" class="col-sm-3 control-label">ชื่อบทความ<span class='required'>*</span><br>Article</label>
						<div class="col-sm-6">
							<textarea input type="txtarea1" cols="20" rows="2" class="form-control" name="jou_title" id="" placeholder="ชื่อบทความ"  ></textarea>
						</div><!--เรื่อง-->
				</div><!-- END from grop -->

					<div class="form-group"><!--ทีมา-->
						<label for="txtarea1" class="col-sm-3 control-label ">ที่มา<span class='required'>*</span><br>Reference</label>
							<div class="col-sm-6">
								<textarea  input type="txtarea1" cols="20" rows="2" class="form-control" name="jou_source" id="" placeholder="ที่มา" ></textarea>
							</div>
					</div><!--ที่มา--><!-- END from grop -->

					<div class="form-group" ><!--ผู้แต่ง-->
						<label class="col-sm-3 control-label" >ผู้แต่ง<span class='required'>*</span><br>Author</label><a class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="เพิ่มผู้แต่ง"
 						onclick="addsub()">เพิ่มผู้เเต่ง</a>
							<div class="col-md-2">
								<input type="text" id="" class="form-control" name="jou_fauthor[]" placeholder="ชื่อ" >
							</div><!--ชื่อ-->
							<div class="col-md-2">
								<input type="text" id="" class="form-control" name="jou_mauthor[]" placeholder="ชื่อกลาง" >
							</div><!--กลาง-->
							<div class="col-md-2">
								<input type="text" id="" class="form-control" name="jou_lauthor[]" placeholder="นามสกุล" >
							</div><!--นามสกุล-->
					</div><!-- END from grop -->

					<div class="form-group" ><!--ผู้แต่ง-->
						<div id="add_sub"></div>
					</div><!-- END from grop -->

					<div class="form-group"><!--ปีที่แต่ง-->
						<label class="col-sm-3 control-label">เดือนที่พิมพ<span class='required'>*</span><br>Publication date</label>
							<!--<div class="col-md-6">
								<input type="text" class="form-control" name="pre_year">
							</div><br>-->
								<div class="col-xs-3">
									<select name="jou_month" class="form-control" id="">
											<option disabled selected value="">เดือน (Month)</option>
											<option value="1">มกราคม (January)</option>
											<option value="2">กุมภาพันธ์ (February)</option>
											<option value="3">มีนาคม (March)</option>
											<option value="4">เมษายน (April)</option>
											<option value="5">พฤษภาคม (May)</option>
											<option value="6">มิถุนายน (June)</option>
											<option value="7">กรกฎาคม (July)</option>
											<option value="8">สิงหาคม (August)</option>
											<option value="9">กันยายน (September)</option>
											<option value="10">ตุลาคม (October)</option>
											<option value="11">พฤศจิกายน (November)</option>
											<option value="12">ธันวาคม (December)</option>
									</select>
								</div>
							<label class="col-sm-1 control-label">คริสต์ศักราช<br>A.D.</label>
						<div class="col-xs-2">
							<input type="number" class="form-control" name="jou_year"  id="" placeholder="ค.ศ." min="1900" max="2100"  >
						</div>
					</div><!--ปีที่แต่ง--><!-- END from grop -->

					<div class="form-group"><!--ปีที่แต่ง-->
						<label class="col-sm-3 control-label">ฉบับที<span class='required'>*</span><br>Volume</label>
							<div class="col-md-6">
								<input type="number" class="form-control" name="jou_vol" id="" placeholder="ฉบับที่" min="1" max="100" >
							</div>
					</div><!--ปีที่แต่ง--><!-- END from grop -->

					<div class="form-group"><!--บทคัดย่อ-->
						<label for="txtarea1" class="col-sm-3 control-label">บทคัดย่อ<span class='required'>*</span><br>Abstract</label>
							<div class="col-md-6">
								<textarea  type="txtarea1" cols="20" rows="2" class="form-control" name="jou_intro" id="" placeholder="บทคัดย่อ" ></textarea>
							</div>
					</div><!--บทคัดย่อ--><!-- END from grop -->

					<div class="form-group"><!--key-->
						<label class="col-sm-3 control-label">คำสำคัญ<span class='required'>*</span><br>Key Words</label><a class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="เพิ่มคำสำคัญ" onclick="addkey()">เพิ่มคำสำคัญ</i></a>
							<div class="col-md-6">
								<input type="text" class="form-control" name="jou_key[]" id="" placeholder="คำสำคัญ" >
							</div>
					</div><!--key--><!-- END from grop -->

					<div class="form-group" ><!--ผู้แต่ง-->
						<div id="add_key"></div>
					</div><!-- END from grop -->

						<div class="row"><!--ปุ่ม-->
							<div class="col-md-12">

								<div class="col-md-1">
									<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" >เคลียร์</button>
									<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic"?>"></a>
								</div>
								<div class="col-md-10"></div>
								<div class="col-md-1">
										<input type="hidden" name="st_id" id="st_id" value="">
										<button type="button" data-toggle="modal" data-target="#modal_journal" class="btn btn-success btn_iserl tooltips  pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" ><span>บันทึก</span></button>
										<!-- <input class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" value="บันทึก" > -->
										<!--<a  style="margin-left:49%;" class="btn <?php  //echo $this->config->item("cls_save")?> pull-left col-md-1" onclick="check_form('insert_project1')" ><?php// echo $this->config->item("txt_save")?></a> -->
								</div>
							</div>
						</div><!-- END from grop -->

				</form>
				</div>

				<!--/////////////////////////////////////////////-->

			<div class="tab-pane" id="profile2">
				<form id="form_submit_P" action="<?php echo site_url('sam/proceeding_prev/insert'); ?>" method="post" class="form-horizontal row-border" enctype="multipart/form-data">
					<input type='hidden' id='hide_id_txt2' name='id_txt2' value=''/>
					<div class="form-group">
							<label class="col-sm-3 control-label">ชื่อผู้ใช้</label>
								<div class="col-sm-6">
									<select id="e2" style="width:100% !important" class="populate" name="per_id"  >
										<option disabled selected="" value="">เลือก</option>
										<?php foreach($rs_pres as $name)//{if($name['ps_year']<date('Y'))
										{ ?>
										<option value="<?php echo $name['ps_id']; ?>" data-year="<?php echo $name['ps_year']; ?>" > <?php echo $name['ps_name']; ?> </option>
										<?php  //}
										} ?>
									</select>
								</div>
					</div> <!-- END from grop -->

						<div class="form-group">
							<label for="txtarea1" class="col-sm-3 control-label">Index<label style="color:red" >*</label><br></label>
							<div class="col-sm-6">
								<input type="text" cols="20" rows="2" class="form-control" name="pro_index" id="" placeholder="Index"  >
							</div>
						</div><!-- END from grop -->

						<div class="form-group">
							<label for="selector1" class="col-sm-3 control-label">หัวข้อสัมมนา<span class='required'>*</span> <br>Theme</label>
							<div class="col-sm-6">
								<div>
									<input type="hidden" id="test2" name= "pro_theme" style="width:100% !important">
								</div>
								<script>
									$(function() {
										$("#test2").select2({width: "100%", tags:[<?php foreach( $rs_thm->result() as $row){
											echo '"'.$row->thm_title.'",';
										}?>]});
									});
								</script>
							</div>
						</div><!-- END from grop -->

						<div class="form-group"><!--เรื่อง-->
							<label for="txtarea1" class="col-sm-3 control-label">ชื่อบทความ<span class='required'>*</span><br>Article</label>
							<div class="col-sm-6">
								<textarea input type="txtarea1" cols="20" rows="2" class="form-control" name="pro_title" id="" placeholder="ชื่อบทความ"  ></textarea>
							</div><!--เรื่อง-->
						</div><!-- END from grop -->

						<div class="form-group"><!--ทีมา-->
							<label for="txtarea1" class="col-sm-3 control-label "><span class='required'>*</span> <br>Reference</label>
							<div class="col-sm-6">
								<textarea  input type="txtarea1" cols="20" rows="2" class="form-control" name="pro_source" id="" placeholder="ที่มา" ></textarea>
							</div>
						</div><!--ที่มา--><!-- END from grop -->

						<div class="form-group">
							<label for="txtarea1" class="col-sm-3 control-label ">ชื่อการประชุม<span class='required'>*</span><br>Conference</label>
							<div class="col-sm-6">
								<textarea  input type="txtarea1" cols="20" rows="2" class="form-control" name="pro_name" id="" placeholder="ชื่อการประชุม" ></textarea>
							</div>
						</div><!--ที่มา--><!-- END from grop -->

						<div class="form-group"><!--ทีมา-->
							<label class="col-sm-3 control-label ">ครั้งที่<br>Volume</label>
								<div class="col-md-2">
									<input type="number" class="form-control" name="pro_vol" id="" placeholder="ครั้งที่" min="1" max="100" >
								</div>
							<label class="col-sm-1 control-label ">มีการประชุม<span class='required'>*</span><br>Frequency</label>
								<div div class="input-group col-md-3" >
									<input type="number" class="form-control" name="pro_fre" id="" placeholder="จำนวนการประชุม" min="1" max="999" >
									<span class="input-group-addon">ครั้ง/ปี</span>
								</div>
						</div><!--ที่มา--><!-- END from grop -->

						<div class="form-group" ><!--ผู้แต่ง-->
							<label class="col-sm-3 control-label" >ผู้จัด<span class='required'>*</span><br>Author</label><a class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="เพิ่มผู้จัด" onclick="addsub1()">เพิ่มผู้จัด</a>
								<div class="col-md-2">
									<input type="text" id="" class="form-control" name="pro_fauthor[]" placeholder="ชื่อ" >
								</div><!--ชื่อ-->
								<div class="col-md-2">
									<input type="text" id="" class="form-control" name="pro_mauthor[]" placeholder="ชื่อกลาง" >
								</div><!--กลาง-->
								<div class="col-md-2">
									<input type="text" id="" class="form-control" name="pro_lauthor[]" placeholder="นามสกุล" >
								</div><!--นามสกุล-->
						</div><!-- END from grop -->

						<div class="form-group" ><!--ผู้แต่ง-->
							<div id="add_sub1"></div>
						</div><!-- END from grop -->

						<div class="form-group"><!--ปีที่แต่ง-->
								<label class="col-sm-3 control-label">วันที่จัด<span class='required'>*</span><br>Publication date</label>
							<div class="input-daterange" id="datepicker-range">
								<div class="col-xs-2">
									<input type="text" class="form-control" name="pro_start" />
								</div>
								<div class="col-md-2" style="text-align:center;">
									<span  class="control">ถึงวันที่</span>
								</div>
								<div class="col-xs-2">
									<input type="text" class="form-control" name="pro_end" />
								</div>
							</div>

						</div><!--ปีที่แต่ง--><!-- END from grop -->

						<div class="form-group"><!--ปีที่แต่ง-->
							<label class="col-sm-3 control-label">หมายเลขหน้า<br>Page</label>
								<div class="col-md-2" >
									<input type="number" class="form-control" name="pro_pag1" id="" placeholder="หน้าที่" min="1" max="9999" >
								</div>
								<div class="col-md-2" style="text-align:center;">
									<span class="control">ถึงหมายเลขหน้า</span>
								</div>
								<div class="col-md-2">
									<input type="number" class="form-control" name="pro_pag2" id="" placeholder="หน้าที่" min="2" max="9999" >
								</div>
						</div><!--ปีที่แต่ง--><!-- END from grop -->

						<div class="form-group"><!--บทคัดย่อ-->
							<label for="txtarea1" class="col-sm-3 control-label">บทคัดย่อ<span class='required'>*</span><br>Abstract</label>
								<div class="col-md-6">
									<textarea  type="txtarea1" cols="20" rows="2" class="form-control" name="pro_intro" id="" placeholder="บทคัดย่อ" ></textarea>
								</div>
						</div><!--บทคัดย่อ--><!-- END from grop -->

						<div class="form-group"><!--key-->
							<label class="col-sm-3 control-label">คำสำคัญ<span class='required'>*</span><br>Key Words</label><a class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="เพิ่มคำสำคัญ" onclick="addkey1()">เพิ่มคำสำคัญ</a>
								<div class="col-md-6">
									<input type="text" class="form-control" name="pro_key[]" id="" placeholder="คำสำคัญ" >
								</div>
						</div><!--key--><!-- END from grop -->

						<div class="form-group" ><!--ผู้แต่ง-->
							<div id="add_key1"></div>
						</div><!-- END from grop -->

							<div class="row"><!--ปุ่ม-->

								<div class="col-md-1">
										<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
										<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic"?>"></a>
									</div>
								<div class="col-md-10"></div>
									<div class="col-md-1">
											<input type="hidden" name="st_id" id="st_id" value="">
											<button type="button" data-toggle="modal" data-target="#modal_proceeding" class="btn btn-success btn_iserl tooltips  pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" ><span>บันทึก</span></button>
											<!-- <input type="submit" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" value="บันทึก" > -->
									</div>
							</div><!-- END from grop -->
				</form>
				</div>
			</div>
		</div>
		<!--</select>-->
	</div> <!-- หัวตาราง -->
	<br>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		txt = "<h5 style=\"color:red\">กรุณากดเลือกเพื่ออัพโหลดไฟล์</h5>";
		document.getElementById("demo").innerHTML = txt;
		document.getElementById("demo1").innerHTML = txt;
	});

	var substringMatcher = function(strs) {
	  return function findMatches(q, cb) {
		var matches, substrRegex;

		// an array that will be populated with substring matches
		matches = [];

		// regex used to determine if a string contains the substring `q`
		substrRegex = new RegExp(q, 'i');

		// iterate through the pool of strings and for any string that
		// contains the substring `q`, add it to the `matches` array
		$.each(strs, function(i, str) {
		  if (substrRegex.test(str)) {
			// the typeahead jQuery plugin expects suggestions to a
			// JavaScript object, refer to typeahead docs for more info
			matches.push({ value: str });
		  }
		});

		cb(matches);
	  };
	};

</script>
