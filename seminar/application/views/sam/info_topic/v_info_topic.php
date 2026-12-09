<!--
 * v_info_topic
 * insert and delete paper
 * @input type doc and data doc
 * @output -
 * @author Thud
 * @Create Date 2560-10-18
-->
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-typeahead/typeahead.bundle.min.js"> </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js" integrity="sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js" integrity="sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" integrity="sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" integrity="sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js" integrity="sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=" crossorigin="anonymous"></script>
<html>
<?php
/* icons */
$imgAdd = array(
   "src" => base_url().$this->config->item("img_add"),
    "width" => "16",
    "height" => "16"
);
?>
<style type="text/css">
	/*tab underline on seminar group*/
	li.active {
		text-decoration: underline;
	}
</style>
<script>
	/*
	* check_form
	* check input and submit form
	* @input -
	* @output  submit
	* @author Khemjira Sirikeasaechon
	* @Create Date 2560-10-18
	*/
function check_form(form_id,type){
	// double-submit fix: ignore a second click (or a fast double-click) while the
	// first one is still being submitted - this is a plain page-navigation form
	// post, not AJAX, so nothing else was stopping two clicks from sending it twice.
	if (window.__sms_submitting) { return; }
	var check_frm = validate_form(form_id); //  check validate
	var ij = document.getElementById('jou_index').value; // ijสำหรับ get ค่า jou_index
	var ip = document.getElementById('pro_index').value; // ip สำหรับ get ค่า  pro_index
	if(type == 'J') {
		var file = $("#pos_paper").val();
		if(file == ''){
			alert("กรุณาอัพโหลดเอกสาร Journal");
			return;
		}
	}else if(type == 'P'){
		var file = $("#pos_paper1").val();
		if(file == ''){
			alert("กรุณาอัพโหลดเอกสาร Proceedings");
			return;
		}
	}
	window.__sms_submitting = true;
	$(".btn_iserl").prop("disabled", true).css("pointer-events", "none");
	$("#tmp_form").val(form_id);
	submit_form()
}//endcheck_form

function submit_form() {
	console.log("Submit Ja?");
	var form_id = $("#tmp_form").val();
	setTimeout(function(){$("#"+form_id).submit();},100);
}
/*
* dele_topic
* delete topic
* @input -
* @output  file delete
* @author Khemjira Sirikeasaechon
* @Create Date -
* @Update Date  2562-01-14
*/
function dele_topic(type_topic,id_topic){
	swal({
		title: "คุณต้องการลบใช่หรือไม่",
		text: "",
		type: "warning",
		showCancelButton: true,
		confirmButtonColor: "#d14836",
		confirmButtonText: "ยืนยัน",
		cancelButtonColor: "#ffffff",
		cancelButtonText: "ยกเลิก",
		closeOnConfirm: false
	},
	function(){
		if(type_topic == 'J'){
			setTimeout(function(){window.location = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic/delete_topic/J/"?>"+id_topic;},100);
		}else if (type_topic == 'P') {
		setTimeout(function(){window.location = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic/delete_topic/P/"?>"+id_topic;},100);
		}
	});
}//end_delete

/*
* del_topic
* delete topic
* @input -
* @output file delete
* @author Khemjira Sirikeasaechon
* @Create Date -
* @Update Date  2562-01-14
*/
function del_topic(type_topic,id_topic) {
	// alert(type_topic+"-"+id_topic
	$("input[name='type']").val(type_topic);
	$("input[name='id']").val(id_topic);
}

/*
* validate_form_pbms
* check input
* @input -
* @output change tag background color
* @author Thud
* @Create Date 2560-10-18
*/
    function validate_form_pbms(forms){
	    var elementform = document.getElementById(forms); //get id of forms
	    var chk_valid =0; //กำหนดค่าเริ่มต้น chk_valid
	     for (var i = 0; i < elementform.elements.length; i++){
		    var attr = elementform[i].hasAttribute("validate");
		      if (typeof attr !== typeof undefined && attr !== falsce){
            if(elementform[i].tagName != "BUTTON" && elementform[i].tagName != "button"){
		          var elem = elementform[i];
				      var elem_id = elementform[i].id;//get id of element
				      var prev_ele = $("#"+elem_id).parent().attr("id");//get id of previous elements
	/*
		Case : กรณีเป็น tag select
		Date : Oct 10, 2016
		Editor : Jiranun
	*/
				if(elementform[i].tagName == "select" || elementform[i].tagName == "SELECT"){
					var selector = document.getElementById(elem_id);
					var selector_value = selector[selector.selectedIndex].value;
					//เมื่อไม่มีค่า
				if(selector_value == "" || selector_value ==0 ){
					if( $(elem).hasClass("select2")){
						var searchEles = document.getElementById(prev_ele).children;
						$(searchEles).each(function( index ) {
					if( $( this ).attr("id")  == "s2id_"+elem_id ){
						var sub_ele = document.getElementById($( this ).attr("id")).children;
						$(sub_ele).each(function( sub_index ) {
					if( $(sub_ele).hasClass("select2-offscreen")){
						var sub_id = $( this ).attr("id");
						$( this ).css("background","#fbe8e5");
						$( this ).css("border-color","#f69988");
						}
					});//end sub element sub_ele
				}
			});//end element searchEles
				}else if( $(elem).hasClass("select2-offscreen")){
					var ele_node = document.getElementById(prev_ele);
				if( $("#"+prev_ele).children().length ) {
					var ele_node = document.getElementById(prev_ele).children;
					$(ele_node).each(function( index ) {
				if( $( this ).attr("id")  == "s2id_"+elem_id ){
					var sub_ele = document.getElementById($( this ).attr("id")).children;
          $(sub_ele).each(function( sub_index ) {
				if( $(sub_ele).hasClass("select2-offscreen")){
					var sub_id = $( this ).attr("id");
				  $( this ).css("background","#fbe8e5");
					$( this ).css("border-color","#f69988");
					}
				});//end sub element sub_ele
			}
		});//end element ele_node
	}
        else{
					var ele_parent = $("#"+ elem_id).prev();
          $(ele_parent).each(function( sub_index ) {
				if( $( this ).attr("id")  == "s2id_"+elem_id ){
					var sub_ele = document.getElementById($( this ).attr("id")).children;
          $(sub_ele).each(function( sub_index ) {
				if( $(sub_ele).hasClass("select2-offscreen")){
					var sub_id = $( this ).attr("id");
					$( this ).css("background","#fbe8e5");
					$( this ).css("border-color","#f69988");
						}
					});//end sub element sub_ele
				}
			});//end sub element sub_ele
    }
  }
				chk_valid++;
	}//end check null value
			  else{
//เมื่อมีค่า
				if( $(elem).hasClass("select2") ){
					var searchEles = document.getElementById(prev_ele).children;
					$(searchEles).each(function( index ) {
				if( $( this ).attr("id")  == "s2id_"+elem_id ){
					var sub_ele = document.getElementById($( this ).attr("id")).children;
					$(sub_ele).each(function( sub_index ) {
				if( $(sub_ele).hasClass("select2-offscreen")){
			   	$( this ).css("background","transparent");
					$( this ).css("border-color","#e0e0e0");
				}
			});//end sub element sub_ele
		}
	});//end element searchEles
  }
        else if( $(elem).hasClass("select2-offscreen")){
					var ele_node = document.getElementById(prev_ele); //get element id prev_ele
				if( $("#"+prev_ele).children().length ) {
					var ele_node = document.getElementById(prev_ele).children;
					$(ele_node).each(function( index ) {
				if( $( this ).attr("id")  == "s2id_"+elem_id ){
					var sub_ele = document.getElementById($( this ).attr("id")).children;
          $(sub_ele).each(function( sub_index ) {
				if( $(sub_ele).hasClass("select2-offscreen")){
					var sub_id = $( this ).attr("id");
					$( this ).css("background","transparent");
					$( this ).css("border-color","#e0e0e0");
				}
			});//end sub element sub_ele
		}
	});//end element ele_node
  }
        else{
				  var ele_parent = $("#"+ elem_id).prev();
					$(ele_parent).each(function( sub_index ) {
        if( $( this ).attr("id")  == "s2id_"+elem_id ){
					var sub_ele = document.getElementById($( this ).attr("id")).children;
					$(sub_ele).each(function( sub_index ) {
				if( $(sub_ele).hasClass("select2-offscreen")){
					var sub_id = $( this ).attr("id");
				  $( this ).css("background","transparent");
					$( this ).css("border-color","#e0e0e0");
				 }
			  });//end sub element sub_ele
			}
		 });//end sub element sub_ele
    }
    }
  }//end check has value
	}
        else if(elementform[i].type == "radio"){
	/*
		Case : กรณีเป็น radio type
		Date : Sep 9, 2016
		Editor : Jiranun
	*/
        var radio_ele = $("#"+ elem_id).parent().offsetParent().attr("id"); //get id of previous elements
        var num_true = 0; //กำหนดค่าเริ่มต้น
	      var num_false = 0; //กำหนดค่าเริ่มต้น
        var ele_radio = document.getElementsByName(elementform[i].name);
				  $.each(ele_radio,function(index,obj){

		 	  if(document.getElementById(obj.id).checked == false){
					$("#"+radio_ele).addClass("has-error");
						num_false++;
				}
        else{
						num_true++;
				}
			});

			  if(num_false == ele_radio.length){
					 chk_valid++;
				  }
        else if(num_true < ele_radio.length && num_true >0){
					 $("#"+radio_ele).removeClass("has-error");
					}
				}//end check type radio.
				else{
				if(elementform[i].value == "" ){
						$("#"+elem_id).css("background","#fbe8e5");
						$("#"+elem_id).css("border-color","#f69988");
						//$("#"+prev_ele).addClass("has-error");
						chk_valid++;
					}//check null value
				else{
						$("#"+elem_id).css("background","transparent");
						$("#"+elem_id).css("border-color","#e0e0e0");
						//$("#"+prev_ele).removeClass("has-error");
					}
				}//end check tag main
			}//end check console.log(elementform[i].tagName);
		}
	}//end for


	//console.log("chk_valid: " + chk_valid);
	      if(chk_valid > 0){
		      console.log(chk_valid);
		        return false;
	        }
        else{
		      console.log("else:" + chk_valid);
		//กรณีเอาไว้นอก form
		//$("#"+forms).submit();
		        return true;
	        }
}//end fn validate_pbms_form

/*
* form_insert
* append journal author input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function form_insert(){
	      var seq_aut = 1; //กำนหดค่าเริ่มต้นของ seq_aut จน.ผู้เเต่ง
	      var sub = "<div id=\"tr"+seq_aut+"\" class=\"form-group\">";
   //เพิ่มช่องข้อมูลผู้เเต่ง
        sub += "<a class=\"btn btn-social btn-google btn_iserl tooltips fa fa-plus\" title=\"กดเพื่อเพิ่มข้อมูล\" onclick=\"addsub()\"> เพิ่มผู้แต่ง</a>"
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_fauthor"+ (seq_aut) +"\" class=\"form-control\" name=\"jou_fauthor[]\" placeholder=\"ชื่อ\" validate>";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_mauthor"+ (seq_aut) +"\" class=\"form-control\" name=\"jou_mauthor[]\" placeholder=\"ชื่อกลาง(ถ้ามี)\" >";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_lauthor"+ (seq_aut) +"\" class=\"form-control\" name=\"jou_lauthor[]\" placeholder=\"นามสกุล\" validate>";
      	sub +="</div>";
      	sub +="</div>";
      	$("#add_sub").append(sub);
      	seq_aut += 1;
        var seq_key = 1; //กำหนดค่าเริ่มต้น seq_key
//เพิ่มช่องข้อมูลคำสำคัญ
      	var row = "<div id=\"td"+seq_key+"\" class=\"form-group\">";
      	row +="<div class=\"col-md-6 \">";
      	row +="<input type=\"text\" id=\"jou_key"+ (seq_key) +"\" class=\"form-control\" name=\"jou_key[]\" placeholder=\"คำสำคัญ\" validate>";
      	row +="</div>";
        row +="<a class=\"btn btn-social btn-google btn_iserl tooltips fa fa-plus\" title=\"กดเพื่อเพิ่มข้อมูล\" onclick=\"addkey()\"> เพิ่มคำสำคัญ</a>";
      	$("#addkey").append(row);
      	seq_key += 1;
      }

/*
* form_insert_pro
* append proceedings author input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function form_insert_pro(){
      	var seq_aut1 = 1; //กำหนดดค่าเริ่มต้น seq_aut1
        //เพิ่มช่องข้อมูลผู้เเต่ง
      	var sub = "<div id=\"trr"+seq_aut1+"\"  class=\"\">";
        sub += "<a class=\"btn btn-social btn-google btn_iserl tooltips fa fa-plus\" title=\"กดเพื่อเพิ่มข้อมูล\" onclick=\"addsub_p()\"> เพิ่มผู้เเต่ง</a>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_fauthor"+ (seq_aut1) +"\" class=\"form-control\" name=\"pro_fauthor[]\" placeholder=\"ชื่อ\" validate>";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_mauthor"+ (seq_aut1) +"\" class=\"form-control\" name=\"pro_mauthor[]\" placeholder=\"ชื่อกลาง(ถ้ามี)\" >";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_lauthor"+ (seq_aut1) +"\" class=\"form-control\" name=\"pro_lauthor[]\" placeholder=\"นามสกุล\" validate>";
      	sub +="</div>";
      	sub +="</div>";
      	$("#add_sub_p").append(sub);
      	seq_aut1 += 1;
      	var seq_key1 = 1; //กำหนดค่าเริ่มต้น
        //เพิ่มช่องข้อมูลคำสำคัญ
      	var row = "<div id=\"tdd"+seq_key1+"\" style=\"margin: 0px !important\" class=\"form-group\">";
        row +="<div class=\"col-md-6\">";
      	row +="<input type=\"text\" id=\"pro_key"+ (seq_key1) +"\" class=\"form-control\" name=\"pro_key[]\" placeholder=\"คำสำคัญ\" validate>";
      	row +="</div>";
        row +="<a class=\"btn btn-social btn-google btn_iserl tooltips fa fa-plus\" title=\"กดเพื่อเพิ่มข้อมูล\" onclick=\"addkey_p()\"> เพิ่มคำสำคัญ</a>";
      	$("#add_key_p").append(row);
      	seq_key1 += 1;
      }

/*
* addsub
* append journal author input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/
      function addsub(){
      	var seq1 = document.getElementsByName("jou_fauthor[]").length+1; // get name of jou_fauthor[]
      	var sub = "<div id=\"tr"+ seq1 +"\" class=\"form-group\">";
      	sub +="<label style=\"margin-right:10px;\" class=\"col-sm-3 control-label\" ></label>";
        sub +="<a onclick=\"show_modal_del_a_j("+ (seq1) +")\" href=\"javascript:void(0);\" class=\"btn btn-danger btn_check_iserl tooltips ti ti-close\" title=\"คลิกปุ่มเพื่อลบข้อมูล\"></a>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_fauthor"+ seq1 +"\" class=\"form-control\" name=\"jou_fauthor[]\" placeholder=\"ชื่อ\" validate>";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_mauthor"+ seq1 +"\" class=\"form-control\" name=\"jou_mauthor[]\" placeholder=\"ชื่อกลาง(ถ้ามี)\" >";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"jou_lauthor"+ seq1 +"\" class=\"form-control\" name=\"jou_lauthor[]\" placeholder=\"นามสกุล\" validate>";
      	sub +="</div>";
      	sub +="</div>";
      	$("#add_subb").append(sub);
      	seq1 += 1;
      }

      /*
      * show_modal_del_a_j
      * show modal for delete keyword
      * @input -
      * @output -
      * @author Khemjira Sirikeasaechon
      * @Create Date 2562-04-02
      */
      function show_modal_del_a_j(count) {
        $("#tmp_seq_a_j").val(count);
        $("#modal_del_a_j").modal('show');
      }

/*
* delsub
* delete journal author input
* @input -
* @output delete input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function delsub(){
      	//console.log("del lid: "+lid);
      	// if(!confirm("คุณต้องการลบใช่หรือไม่")){
      	// 	return false;
      	// }
        var lid = $("#tmp_seq_a_j").val();
      	$("#tr"+ lid).remove();
      	$("span.chk_list").each(function (num){
        		$(this).html(""+(num+1)+"");
      	});
      	lid -=1;
      }

/*
* add_key
* append journal keyword input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/

function addkey(){
  var seq_key = document.getElementsByName("jou_key[]").length+1;
  var row = "<div style=\"margin-left:1px;\"  id=\"td"+seq_key+"\" class=\"form-group\">";
  row +="<label class=\"col-sm-3 control-label\"></label>";
  row +="<a onclick=\"show_modal_del_key_j("+ (seq_key) +")\" href=\"javascript:void(0);\" class=\"btn btn-danger btn_check_iserl tooltips ti ti-close\" title=\"คลิกปุ่มเพื่อลบข้อมูล\"></a>";
  row +="<div class=\"col-md-6\">";
  row +="<input type=\"text\" id=\"jou_key"+ (seq_key) +"\" class=\"form-control\" name=\"jou_key[]\" placeholder=\"คำสำคัญ\" validate>";
  row +="</div>"            ;
  row +="</div>";
  $("#add_key").append(row);
  seq_key += 1;
}

  /*
  * show_modal_del_key_j
  * show modal for delete Author
  * @input -
  * @output -
  * @author Khemjira Sirikeasaechon
  * @Create Date 2562-04-02
  */
  function show_modal_del_key_j(count) {
    $("#tmp_seq_k_j").val(count);
    $("#modal_del_k_j").modal('show');
  }

  /*
  * delkey
  * delete journal keyword input
  * @input -
  * @output delete input tag
  * @author Thud
  * @Create Date 2560-10-18
  */

      function delkey(){
      	//console.log("del lid: "+lid);
      	// if(!confirm("คุณต้องการลบใช่หรือไม่")){
      	// 	return false;
      	// }
        var lid = $("#tmp_seq_k_j").val();
      	$("#td"+ lid).remove();
      	$("span.chk_list").each(function (num){
        		$(this).html(""+(num+1)+"");
      	});
      	lid -=1;
      }

/*
* addsub_p
* append proceedings author input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function addsub_p(){
      	var seq2 = document.getElementsByName("pro_fauthor[]").length+1;
      	var sub = "<div id=\"trr"+ seq2 +"\" class=\"form-group\">";
      	sub +="<label style=\"margin-right:12px;\" class=\"col-sm-3 control-label\" ></label>"
        sub +="<a onclick=\"show_modal_del_a_p("+ (seq2) +")\" href=\"javascript:void(0);\" class=\"btn btn-danger btn_check_iserl tooltips ti ti-close\" title=\"คลิกปุ่มเพื่อลบข้อมูล\"></a>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_fauthor"+ seq2 +"\" class=\"form-control\" name=\"pro_fauthor[]\" placeholder=\"ชื่อ\" validate>";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_mauthor"+ seq2 +"\" class=\"form-control\" name=\"pro_mauthor[]\" placeholder=\"ชื่อกลาง(ถ้ามี)\" >";
      	sub +="</div>";
      	sub +="<div class=\"col-md-2\">";
      	sub +="<input type=\"text\" id=\"pro_lauthor"+ seq2 +"\" class=\"form-control\" name=\"pro_lauthor[]\" placeholder=\"นามสกุล\" validate>";
      	sub +="</div>";
      	sub +="</div>";
      	$("#add_sub_pp").append(sub);
      	seq2 += 1;
      }

      /*
      * show_modal_del_a_p
      * show modal for delete Author
      * @input -
      * @output -
      * @author Khemjira Sirikeasaechon
      * @Create Date 2562-04-02
      */
      function show_modal_del_a_p(count) {
        $("#tmp_seq_a_p").val(count);
        $("#modal_del_a_p").modal('show');
      }

/*
* delsub_p
* delete proceedings author input
* @input -
* @output delete input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function delsub_p(){
      	//console.log("del lid: "+lid);
      	// if(!confirm("คุณต้องการลบใช่หรือไม่")){
      	// 	return false;
      	// }

        var lid = $("#tmp_seq_a_p").val();
      	$("#trr"+ lid).remove();
      	$("span.chk_list").each(function (num){
        		$(this).html(""+(num+1)+"");
      	});
      	lid -=1;
      }

/*
* addkey_p
* append proceding keyword input
* @input -
* @output add input tag
* @author Thud
* @Create Date 2560-10-18
*/

      function addkey_p(){
      	var seq_key1 = document.getElementsByName("pro_key[]").length+1;
      	var row = "</div><div style=\"margin-left:1px;\" id=\"tdd"+seq_key1+"\" class=\"form-group\">";
        row += "<label class=\"col-sm-3 control-label\"></label>";
        row +="<a onclick=\"show_modal_del_k_p("+ (seq_key1) +")\" href=\"javascript:void(0);\" class=\"btn btn-danger btn_check_iserl tooltips ti ti-close\" title=\"คลิกปุ่มเพื่อลบข้อมูล\"></a>";
      	row +="<div class=\"col-md-6\">";
      	row +="<input type=\"text\" id=\"pro_key"+ (seq_key1) +"\" class=\"form-control\" name=\"pro_key[]\" placeholder=\"คำสำคัญ\" validate>";
      	row +="</div>";
      	row +="</div>";
      	$("#add_key_pp").append(row);
      	seq_key1 += 1;
      }

      /*
      * show_modal_del_k_p
      * show modal for delete Author
      * @input -
      * @output -
      * @author Khemjira Sirikeasaechon
      * @Create Date 2562-04-02
      */
      function show_modal_del_k_p(count) {
        $("#tmp_seq_k_p").val(count);
        $("#modal_del_k_p").modal('show');
      }
/*
* delkey_p
* delete proceedings keyword input
* @input -
* @output delete input tag
* @author Thud
* @Create Date 2560-10-18
*/
      function delkey_p(){
      	//console.log("del lid: "+lid);
      	// if(!confirm("คุณต้องการลบใช่หรือไม่")){
      	// 	return false;
      	// }
        var lid = $("#tmp_seq_k_p").val();
      	$("#tdd"+ lid).remove();
      	$("span.chk_list").each(function (num){
        		$(this).html(""+(num+1)+"");
      	});
      	lid -=1;
      }
/*
  * active_butt
  * active buttom (Disable)
  * @input -
  * @output bottom Disable
  * @author Khemjira Sirikeasaechon
  * @Create Date -
  * @Update Date 2562-01-14
*/
function active_butt(){
	document.getElementById("butt_active").disabled = false;
}
</script>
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
  </style>
<div class="modal fade" id="myModal" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Modal Header</h4>
			</div>
			<div class="modal-body">
				<p>Some text in the modal.</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal submit -->
<div class="modal fade" id="modal_insert" role="dialog" aria-hidden="true">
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
					<input type="hidden" id="tmp_form">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete -->
<div class="modal fade" id="modal_del" role="dialog">
	<div class="modal-dialog">
	<!-- Modal content-->
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" style="margin-top: 5px;" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<form action="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic/del_topic";?>" method="post">
					<div class="panel-body">
						คุณต้องการลบใช่หรือไม่?
						<input type="hidden" name="type" value="">
						<input type="hidden" name="id" value="">
					</div>
					<div class="modal-footer">
						<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
						<button type="button" class="btn btn-orange btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" ><span>ยืนยัน</span></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete author J -->
<div class="modal fade" id="modal_del_a_j" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button"  style="margin-top: 5px;" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบชื่อผู้แต่งใช่หรือไม่ ?
					<input type="hidden" id="tmp_seq_a_j" name="" value="">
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
					<button type="button" style="margin-top: 5px;" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบชื่อผู้แต่งใช่หรือไม่ ?
					<input type="hidden" id="tmp_seq_a_p" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delsub_p()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete key word J -->
<div class="modal fade" id="modal_del_k_j" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading panel_modal_iserl">
					<h2>ยืนยันการลบข้อมูล</h2>
					<button type="button" style="margin-top: 5px;" class="btn btn-inverse btn_iserl tooltips pull-right"
					data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
				</div>
				<div class="panel-body">
					คุณต้องการลบคำสำคัญใช่หรือไม่ ?
					<input type="hidden" id="tmp_seq_k_j" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delkey()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal delete key word P -->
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
					คุณต้องการลบคำสำคัญใช่หรือไม่ ?
					<input type="hidden" id="tmp_seq_k_p" name="" value="">
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" data-dismiss="modal"><span>ยกเลิก</span></button>
					<button class="btn btn-orange btn_iserl tooltips" title="คลิกปุ่มเพื่อยืนยันข้อมูล" type="submit" onclick="delkey_p()" data-dismiss="modal" ><span>ยืนยัน</span></button>
				</div>
			</div>
		</div>
	</div>
</div>


<!--open status log-->
<div class="panel panel-bluegray">
	<center>
		<div class="panel-body">
			<div class="row">
				<label class="col-sm-4 control-label" id="col1">
					<b>ขั้นตอนที่ 1</b><br>
					เสนอบทความ
				</label>
				<label class="col-sm-4 control-label" id="col4">
					<b>ขั้นตอนที่ 2</b><br>
					ส่งเอกสารหลังการสัมมนา
				</label>
				<label class="col-sm-4 control-label" id="col5">
					<b>ขั้นตอนที่ 3</b><br>
					ดูผลการสัมมนา
				</label>
			</div>
		</div>
	</center>
</div>
<!--clos status log-->
<!--open panel jounal topic-->

<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
	<div class="panel-heading panel_table_iserl"><!--open head-->
		<h2>บทความที่ถูกเสนอ </h2>
		<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
	</div><!--close head-->
	<div class="panel-body"> <!--open body-->

	<h1 align="center">
	<?php
		$check_yj = 0;
		$check_yp = 0;
		$check_n = 0;
		$check_e = 0;
		$old_index = "";
		$user = "";
		$name_actived = "";
		foreach ($rs_prep2->result() as $key => $value) {
			$user = $user_cur;
			if($user == $value->pro_ps_id){ #check user = ps_id
				if ($value->pro_active_status == "Y") {
					$old_index = $value->pro_index;
					$name_actived = $value->pro_title;
					$check_yp = 1;
				}else if($value->pro_active_status == 'N'){
					$check_n = 2;
				}
			}#end if check user
		}#end foreach
		foreach ($rs_prep1->result() as $key => $value) {
			$user = $user_cur;
			if($user == $value->jou_ps_id){ #check user = ps_id
				if ($value->jou_active_status == "Y") {
					$old_index = $value->jou_index;
					$name_actived = $value->jou_title;
					$check_yj = 1;
				}else if($value->jou_active_status == 'N'){
					$check_n = 2;
				}
			}#end if check user
		}#end foreach

		if($check_yj == 1 || $check_yp == 1){
			echo "ชื่อบทความที่ถูกเลือก<br><h2>".htmlspecialchars($name_actived)."</h2><br>";
		}else if ($check_n == 2) {
			echo "ยังไม่มีบทความที่ถูกเลือก";
		}else if (empty($check_n)) {
			echo "ยังไม่เสนอบทความ";
		}#end if alert after check
	?>
	</h1>
		
<!--open form jounal topic-->
		<center>
			<form id="act" class="" action="<?php echo site_url('sam/student_topic/insert_active/'); ?>" method="post">
			<?php
			//echo $check_yj."/".$check_yp."/".$check_n;
			if ($check_yj == 1 || $check_yp == 1 || $check_n == 2) {
				echo "<select  id=\"new_active\" onchange=\"active_butt()\" style=\"margin-left:42%;\" class=\" col-md-2\" name=\"active\">";
				echo "<option disabled selected value=\" \">--เลือกบทความ--</option>";
				echo "<option disabled>---Jounal---</option>";
				foreach ($rs_prep1->result() as $key => $value) {
					if($user == $value->jou_ps_id){
						echo htmlspecialchars($value->jou_title)."<option value=\"".htmlspecialchars($value->jou_index)."\">".htmlspecialchars($value->jou_title)."</option>";
					}
				}
				echo "<option disabled>---Proceedings---</option>";
				foreach ($rs_prep2->result() as $key => $value) {
					if($user == $value->pro_ps_id){
						echo htmlspecialchars($value->pro_title)."<option value=\"".htmlspecialchars($value->pro_index)."\">".htmlspecialchars($value->pro_title)."</option>";
					}
				}
				echo "</select>";
				echo "<input  id=\"old_active\" type=\"hidden\" value=\"".htmlspecialchars($old_index)."\" name=\"V_old_active\">";
				echo "<button id=\"butt_active\" class=\"btn btn-success btn_iserl tooltips pull-right\" disabled title=\"คลิกปุ่มเพื่อบันทึกข้อมูล\">บันทึก</button>";
			} ?>
			</form>
		</center>
	</div><!--close body-->
</div>

<!--close panel jounal topic-->
<!--table todo-->
<div class="panel panel-bluegray" data-widget='{"draggable": "false"}' >
	<div class="panel-heading panel_table_iserl">
		<h2>รายการบทความ</h2>
		<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
	</div>
	<div class="panel-body" <?php echo ($rs_prep1->num_rows() > 0 || $rs_prep2->num_rows() > 0) ? '' :  'style="display: none;"'; 
	echo $rs_prep1->num_rows(); echo $rs_prep2->num_rows(); ?> >
		<table class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export ">
			<thead>
				<tr>
					<th><center>ประเภท</center></th>
					<th><center>ชื่อบทความ</center></th>
					<th><center>สถานะอนุมัติ</center></th>
					<th><center>ดำเนินการ</center></th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($rs_prep1->result() as $key => $value){
					if($user == $value->jou_ps_id){ ?>
					<tr>
						<td><center>Journal</center></td>
						<td><?php echo htmlspecialchars($value->jou_title); ?></td>
						<td><center><?php if($value->jou_status == 'N'){ echo "<font style=\"color:red;\">ไม่อนุมัติ</font>";}
									else if($value->jou_status == 'W' && $value->jou_active_status == 'Y'){ echo "<font style=\"color:#FA8006;\">รออนุมัติ</font>";}?></center></td>
						<td><center>
							<!-- <button onclick="dele_topic('J',<?php echo $value->jou_id;?>)" class="btn btn-danger">ลบ</button> -->
							<button onclick="dele_topic('J',<?php echo $value->jou_id;?>)" class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล"></button>
						</center></td>
					</tr>
			<?php 	}
				} ?>
			<?php foreach ($rs_prep2->result() as $key => $value){
					if($user == $value->pro_ps_id){?>
					<tr>
						<td><center>Proceedings</center></td>
						<td><?php echo htmlspecialchars($value->pro_title); ?></td>
						<td><center><?php  if($value->pro_status == 'N'){ echo "<font style=\"color:red;\">ไม่อนุมัติ</font>";}
									else if($value->pro_status=='W'&&$value->pro_active_status=='Y'){ echo "<font style=\"color:#FA8006;\">รออนุมัติ</font>";} ?></center></td>
						<td><center>
							<input type="hidden" id="id_topic" value="<?php echo $value->pro_id;?>">
							<button target="#myModal" onclick="dele_topic('P',<?php echo $value->pro_id;?>)" class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" ></button>
							<!-- <button onclick="dele_topic('P',<?php echo $value->pro_id;?>)"  class="btn btn-danger">ลบ</button> -->
						</center></td>
					</tr>
			<?php }
				} ?>
			</tbody>
		</table>
	</div>
</div>
   
	<!--  ส่วนเสนอบทความ สัมมนา  -->
<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
	<div class="panel-heading panel_table_iserl">
		<h2>เสนอบทความ </h2>
		<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
	</div>
	<div class="panel-body">
		<div class="tab-container  tab-default">
			<ul class="nav nav-tabs">
				<li class="active"><a href="#home2" data-toggle="tab">Journal</a></li>
				<li><a href="#profile2" data-toggle="tab">Proceedings</a></li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane active" id="home2">
					<form id="insert_project1" action="<?php echo site_url('sam/journal/insert'); ?>" method="post" class="form-horizontal row-border" enctype="multipart/form-data">
						<div class="form-group">
						<label for="txtarea1" class="col-sm-3 control-label">Index <span class='required'>*</span><br></label>
							<div class="col-sm-6">
								<input required type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index" placeholder="Index" data-trigger="hover" data-toggle="popover" data-html="true" data-content="1. ถ้าผู้แต่งมีคนเดียว  ให้ใช้นามสกุล 3 ตัวแรก ตามด้วยปีที่แต่ง 2 ตัวสุดท้าย เช่น Earth Sahadphon 2016 จะได้ index คือ Sah16 <br> 2. ถ้าผู้แต่งมี 2-3 คน ให้ใช้นามสกุลตัวแรกของแต่ละคน ตามด้วยปีที่แต่ง 2 ตัวสุดท้าย  เช่น Earth Sahadphon และ Mos Nattachai 2016 จะได้ index คือ SN16 <br> 3. ถ้าผู้แต่งมี 3 คนขึ้นไป ให้ใช้นามสกุลตัวแรกของใครก็ได้จำนวน 3 ตัว ตามด้วยเครื่องหมาย + และตามด้วยปีที่แต่ง 2 ตัวสุดท้าย เช่น Mos Nattachai, James Worrapol, Poo Tidarak และ Sun Unkrit 2016 จะได้ index คือ NTU+16" data-original-title="คำแนะนำ" validate >
							</div>
						</div>
						<div class="form-group">
						<label for="selector1" class="col-sm-3 control-label">หัวข้อสัมมนา <span class='required'>*</span><br>Theme</label>
							<div class="col-sm-6">
								<select id="jou_theme" class="form-control" name= "jou_theme" >
								<?php foreach($rs_thm->result() as $row){?>
									<option value="<?php echo $row->thm_id; ?>"><?php echo $row->thm_title; ?></option>
								<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-group"><!--เรื่อง-->
						<label for="txtarea1" class="col-sm-3 control-label">ชื่อบทความ <span class='required'>*</span><br>Article</label>
							<div class="col-sm-6">
								<textarea required input type="txtarea1" cols="20" rows="2" class="form-control" name="jou_title" id="jou_title" placeholder="ชื่อบทความ(เฉพาะภาษาอังกฤษ)" validate ></textarea>
							</div><!--เรื่อง-->
						</div>
						<div class="form-group"><!--ทีมา-->
						<label for="txtarea1" class="col-sm-3 control-label ">ที่มา <span class='required'>*</span><br>Reference</label>
							<div class="col-sm-6">
								<textarea required  input type="txtarea1" cols="20" rows="2" class="form-control popovers" name="jou_source" id="jou_source" data-trigger="hover" data-toggle="popover" data-html="true" data-content="หามาจากแหล่งไหน เช่น IEEE, Springer, etc." data-original-title="คำแนะนำ" placeholder="ที่มา" validate></textarea>
							</div>
						</div><!--ที่มา-->
						<div style="margin-bottom:10px" class="form-group" ><!--ผู้แต่ง-->
							<label class="col-sm-3 control-label">ผู้แต่ง <span class='required'>*</span><br>Author</label>
							<div id="add_sub"></div>
							<div id="add_subb"></div>
						</div>
						<div class="form-group"><!--ปีที่แต่ง-->
							<label class="col-sm-3 control-label">เดือนที่พิมพ์ <br>Publication date</label>
						<!--<div class="col-md-6">
							<input type="text" class="form-control" name="pre_year">
						</div><br>-->
							<div class="col-xs-3">
								<select name="jou_month" class="form-control" id="jou_month" >
									<option value="0" selected >กรุณาเลือกเดือน(ถ้ามี)</option>
									<option value="1" >มกราคม (January)</option>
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
							<label class="col-sm-1 control-label">ค.ศ. <span class='required'>*</span><br>A.D.</label>
							<div class="col-xs-2">
								<input required type="number" class="form-control" name="jou_year" id="jou_year" placeholder="ค.ศ." min="1900" max="2100"  validate>
							</div>
						</div><!--ปีที่แต่ง-->
						<div class="form-group"><!--ปีที่แต่ง-->
						<label class="col-sm-3 control-label">ฉบับที่ <span class='required'>*</span><br>Volume</label>
							<div class="col-md-6">
								<input required type="number" class="form-control" name="jou_vol" id="jou_vol" placeholder="ฉบับที่" min="1" max="999" validate>
							</div>
						</div><!--ปีที่แต่ง-->
						<div class="form-group"><!--บทคัดย่อ-->
						<label for="txtarea1" class="col-sm-3 control-label">บทคัดย่อ <span class='required'>*</span><br>Abstract</label>
							<div class="col-md-6">
								<textarea required  type="txtarea1" cols="20" rows="2" class="form-control" name="jou_intro" id="jou_intro" placeholder="บทคัดย่อ(เฉพาะภาษาอังกฤษ)" validate></textarea>
							</div>
						</div><!--บทคัดย่อ-->
						<div style="margin-bottom:10px" class="form-group"><!--key-->
							<label class="col-sm-3 control-label">คำสำคัญ <span class='required'>*</span><br>Key Words</label><!--addkey();-->
							<div id="addkey"></div>
							<div  id="add_key"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">เอกสารต้นฉบับ <span class='required'>*</span><br> Paper </label>
							<div class="col-md-6">
								<input type="file" id="pos_paper" name="pos_paper">
								<!--
								<div class="fileinput fileinput-new" data-provides="fileinput">
									<div class="input-group">
										<div class="form-control uneditable-input" data-trigger="fileinput">
											<i class="fa fa-file fileinput-exists"></i>&nbsp;<span class="fileinput-filename"></span>
										</div>
										<span class="input-group-btn">
											<a href="#" class="btn btn-default fileinput-exists" data-dismiss="fileinput">ลบ</a>
											<span class="btn btn-default btn-file">
												<span class="fileinput-new">เลือก</span>
												<span class="fileinput-exists">เปลี่ยน</span>
												<input type="file" id="pos_paper" name="pos_paper">
											</span>
										</span>
										<div class="col-sm-12">
											<p class="help-block">ขนาดไม่เกิน <?php echo $this->config->item('max_file_size_pdf_mb'); ?> MB</p>
										</div>
									</div>
									<span id="demo"> </span>
								</div>
								-->
							</div>
						</div> <!--End paper-->

						<div class="row"><!--ปุ่ม-->
							<div class="col-md-12">
								<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
								<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic"?>"></a>
								<input type="hidden" name="st_id" id="st_id" value="">
								<a class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" onclick="check_form('insert_project1','J')" ><?php echo $this->config->item("txt_save")?></a>
							</div>
						</div>
					</form>
				</div>

				<!--////////////////////Proceedings/////////////////////////-->
				<div class="tab-pane" id="profile2">
					<form id="insert_project" action="<?php echo site_url('sam/proceeding/insert'); ?>" method="post" class="form-horizontal" enctype="multipart/form-data">
						<div class="form-group">
							<label for="txtarea1" class="col-sm-3 control-label">Index <span class='required'>*</span><br></label>
							<div class="col-sm-6">
								<input type="text" cols="20" rows="2" class="form-control popovers" name="pro_index" id="pro_index" placeholder="Index"  data-trigger="hover" data-toggle="popover" data-html="true" data-content="1. ถ้าผู้แต่งมีคนเดียว  ให้ใช้นามสกุล 3 ตัวแรก ตามด้วยปีที่แต่ง 2 ตัวสุดท้าย เช่น Earth Sahadphon 2016 จะได้ index คือ Sah16 <br> 2. ถ้าผู้แต่งมี 2-3 คน ให้ใช้นามสกุลตัวแรกของแต่ละคน ตามด้วยปีที่แต่ง 2 ตัวสุดท้าย  เช่น Earth Sahadphon และ Mos Nattachai 2016 จะได้ index คือ SN16 <br> 3. ถ้าผู้แต่งมี 3 คนขึ้นไป ให้ใช้นามสกุลตัวแรกของใครก็ได้จำนวน 3 ตัว ตามด้วยเครื่องหมาย + และตามด้วยปีที่แต่ง 2 ตัวสุดท้าย เช่น Mos Nattachai, James Worrapol, Poo Tidarak และ Sun Unkrit 2016 จะได้ index คือ NTU+16" data-original-title="คำแนะนำ" validate/>
							</div>
						</div>
						<div class="form-group">
							<label for="selector1" class="col-sm-3 control-label">หัวข้อสัมมนา <span class='required'>*</span><br>Theme</label>
							<div class="col-sm-6">
								<select id="pro_theme" class="form-control" name= "pro_theme" >
								<?php foreach($rs_thm->result() as $row){?>
									<option value="<?php echo $row->thm_id; ?>"><?php echo $row->thm_title; ?></option>
								<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-group"><!--เรื่อง-->
							<label for="txtarea1" class="col-sm-3 control-label">ชื่อบทความ <span class='required'>*</span><br>Article</label>
							<div class="col-sm-6">
								<textarea required input type="txtarea1" cols="20" rows="2" class="form-control " name="pro_title" id="pro_title" placeholder="ชื่อบทความ(เฉพาะภาษาอังกฤษ)"   validate></textarea>
							</div><!--เรื่อง-->
						</div>
						<div class="form-group"><!--ทีมา-->
							<label for="txtarea1" class="col-sm-3 control-label ">ที่มา <span class='required'>*</span><br>Reference</label>
							<div class="col-sm-6">
								<textarea required  input type="txtarea1" cols="20" rows="2" class="form-control popovers" name="pro_source" id="pro_source" placeholder="ที่มา" data-trigger="hover" data-toggle="popover" data-html="true" data-content="หามาจากแหล่งไหน เช่น IEEE, Springer, etc." data-original-title="คำแนะนำ" validate></textarea>
							</div>
						</div><!--ที่มา-->
						<div class="form-group">
							<label for="txtarea1" class="col-sm-3 control-label ">ชื่อการประชุม <span class='required'>*</span><br>Conference</label>
							<div class="col-sm-6">
								<textarea required input type="txtarea1" cols="20" rows="2" class="form-control" name="pro_name" id="pro_name" placeholder="ที่มา" validate></textarea>
							</div>
						</div>
						<div style="margin:0px !important;" class="form-group" ><!--ผู้แต่ง-->
							<label class="col-sm-3 control-label" >ผู้แต่ง<span class='required'>*</span><br>Author</label>
							<div  id="add_sub_p"></div>

						</div>
						<div class="form-group" ><!--ผู้แต่ง-->
							<div id="add_sub_pp"></div>
						</div>
						<div class="form-group"><!--ปีที่แต่ง-->
							<label class="col-sm-3 control-label">เดือนที่พิมพ์<br>Publication date</label>
						<!--<div class="col-md-6">
							<input type="text" class="form-control" name="pre_year">
						</div><br>-->
							<div class="col-xs-3">
								<select name="pro_month" class="form-control" id="pro_month" >
									<option value="0" selected >กรุณาเลือกเดือน(ถ้ามี)</option>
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
							<label class="col-sm-1 control-label">ค.ศ. <span class='required'>*</span><br>A.D.</label>
							<div class="col-xs-2">
								<input required type="number" class="form-control" name="pro_year" id="pro_year" placeholder="ค.ศ." min="1900" max="2100"  validate>
							</div>
						</div>
						<div class="form-group"><!--บทคัดย่อ-->
							<label for="txtarea1" class="col-sm-3 control-label">บทคัดย่อ <span class='required'>*</span><br>Abstract</label>
							<div class="col-md-6">
								<textarea required  type="txtarea1" cols="20" rows="2" class="form-control" name="pro_intro" id="pro_intro" placeholder="บทคัดย่อ(เฉพาะภาษาอังกฤษ)" validate></textarea>
							</div>
						</div><!--บทคัดย่อ-->
						<div style="margin-bottom:10px;" class="form-group"><!--key-->
							<label class="col-sm-3 control-label">คำสำคัญ <span class='required'>*</span><br>Key Words</label>
							<div id="add_key_p"></div>
							<div id="add_key_pp"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">เอกสารต้นฉบับ <span class='required'>*</span><br> Paper </label>
							<div class="col-md-6">
								<input type="file" id="pos_paper1" name="pos_paper1" >
								<!--
								<div class="fileinput fileinput-new" data-provides="fileinput">
									<div class="input-group">
										<div class="form-control uneditable-input" data-trigger="fileinput">
											<i class="fa fa-file fileinput-exists"></i>&nbsp;<span class="fileinput-filename"></span>
										</div>
										<span class="input-group-btn">
											<a href="#" class="btn btn-default fileinput-exists" data-dismiss="fileinput">ลบ</a>
											<span class="btn btn-default btn-file">
												<span class="fileinput-new">เลือก</span>
												<span class="fileinput-exists">เปลี่ยน</span>
												<input type="file" id="pos_paper1" name="pos_paper1" >
											</span>
										</span>
										<div class="col-sm-12">
											<p class="help-block">ขนาดไม่เกิน <?php echo $this->config->item('max_file_size_pdf_mb'); ?> MB</p>
										</div>
									</div>
									<span id="demo1"> </span>
								</div>
								-->
							</div>
						</div> <!--End paper-->
						<div class="row"><!--ปุ่ม-->
							<div class="col-md-12">
								<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
								<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic"?>"></a>
								<input type="hidden" name="st_id" id="st_id" value="">
								<a class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" onclick="check_form('insert_project','P')" ><?php echo $this->config->item("txt_save")?></a>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function(){
	txt = "<h5 style=\"color:red\">กรุณากดเลือกเพื่ออัพโหลดไฟล์</h5>";
	//document.getElementById("demo").innerHTML = txt;
	//document.getElementById("demo1").innerHTML = txt;

	$('form > input').keyup(function() {
        var empty = false;
        $('form > input[required]').each(function() {
            if ($(this).val() == '') {
                empty = true;
            } /*check file insert*/
        });

        if (empty) {
            $('#register').attr('disabled', 'disabled');
        } else {
            $('#register').removeAttr('disabled');
        }
    })/*end check file insert*/
	form_insert();
	form_insert_pro();
});

/*
* Upload_paper
* upload file paper
* @input -
* @output insert file
* @author Thud,Khemjira Sirikeasaechon
* @Create Date 2560-10-18
* @Update Date 2562-01-14
*/
function Upload_paper(){
    var x = document.getElementById("pos_paper"); // get id of pos_paper
    var txt = "";
    if ('files' in x) {
        if (x.files.length == 0) {
            txt = "<h5 style=\"color:red\">กรุณากดเลือกเพื่ออัพโหลดไฟล์</h5>";
        }/*check file empty*/
         else {
            for (var i = 0; i < x.files.length; i++) {
                var file = x.files[i];
                if ('size' in file) {
					var mb = file.size/1024/1024; //size file upload
					var mb1 = mb.toFixed(2);
					if(mb1 > <?php echo $this->config->item('max_file_size_pdf_mb'); ?>){
						var str = "ไฟล์มีขนาดใหญ่เกินไป";
						var result = str.fontcolor("red");
						txt += result;
					}
					else{
						var str = "สามารถอัพโหลดได้";
						var result = str.fontcolor("green");
						txt += result;
					}
					txt += "  ขนาด : " + mb1 + " MB <br>";
                }
            }
        }
    }
    else {
        if (x.value == "") {
            txt += "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
        } else {
            txt += "The files property is not supported by your browser!";
            txt  += "<br>The path of the selected file: " + x.value; // If the browser does not support the files property, it will return the path of the selected file instead.
        }
    }/*END check file empty*/
    document.getElementById("demo").innerHTML = txt;
}

/*
* insert_paper
* upload file paper
* @input -
* @output insert file
* @author Thud,Khenjira Sirikeasaechon
* @Create Date 2560-10-18
* @Update Date 2562-01-14
*/

function insert_paper(){
    var x = document.getElementById("pos_paper1");
    var txt = "";
    if ('files' in x) {
        if (x.files.length == 0) {
            txt = "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
        }/*check file empty*/ else {
            for (var i = 0; i < x.files.length; i++) {
                var file = x.files[i];
                if ('size' in file) {
					var mb = file.size/1024/1024;
					var mb1 = mb.toFixed(2);
					if(mb1 > <?php echo $this->config->item('max_file_size_pdf_mb'); ?>){
						var str = "ไฟล์มีขนาดใหญ่เกินไป";
						var result = str.fontcolor("red");
						txt += result;
					}
					else{
						var str = "สามารถอัพโหลดได้";
						var result = str.fontcolor("green");
						txt += result;
					}
					txt += "  ขนาด : " + mb1 + " MB <br>";
                }
            }
        }
    }else {
        if (x.value == "") {
            txt += "กรุณากดเลือกเพื่ออัพโหลดไฟล์";
        } else {
            txt += "The files property is not supported by your browser!";
            txt  += "<br>The path of the selected file: " + x.value; // If the browser does not support the files property, it will return the path of the selected file instead.
        }
    }/*END check file empty*/
    document.getElementById("demo1").innerHTML = txt;
}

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
    }/*check insert value*/
  	});
  	cb(matches);
    };
  };
</script>
