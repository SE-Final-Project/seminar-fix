<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<?php
/*
* script
* Display input form v_insert_person, v_info_group
* @input Array of controller Group
* @output Show Data form database Seminars System
* @author Pitchsirin
* @Create Date 2560-09-05
*/
?>

<script type="text/javascript">
$( document ).ready(function() {
/*$('#frm_save').parsley({
    successClass: "has-success",
    errorClass: "has-error",
    classHandler: function (el) {
      return el.$element.parents(".form-control");
    },
    errorsWrapper: "<span class='help-block'></span>",
    errorTemplate: "<td></td>"
  });*/

	// datapicker
	$('.datepicker').datepicker({
		isBuddhist: true,  // show thai language
		format: "dd/mm/yyyy",
		inline:true
	});
	var lid = 1;
	var row ="<tr id=\"tr"+lid+"\">";
       	row +="<td  width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";

		//employee name
       	row +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"กรอก ชื่อ-นามสกุล\"  required class=\"form-control\"  value=\"\" ></td>";

		row +="<td style=\"text-align:center;\">";
		row +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><?php echo addslashes(img($imgDel));?></a>";
		row +="</td>";
   		row +="</tr>";

   		$("#tb_person tbody:first").append(row);
		 $(".datepicker").datepicker('refresh');
   		lid +=1;

});

/*
 * addsub
 * Add subject group
 * @input -
 * @output Add subject group
 * @author Pitchsirin
 * @Create Date 2560-09-05
 */
function addsub(){
	var lid = document.getElementsByName("pre_name[]").length+1;
	//console.log("add lid: "+lid);
	var sub ="<tr id=\"tr"+lid+"\">";
	sub += "<td  width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";

	//employee name
   	sub +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"กรอก ชื่อ-นามสกุล\"  required class=\"form-control\"  value=\"\"></td>";


	sub +="<td style=\"text-align:center;\">";
	sub +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><?php echo addslashes(img($imgDel));?></a>";
	sub +="</td>";
	sub +="</tr>";
		$("#tb_person tbody:first").append(sub);
	  lid +=1;
	  $(".datepicker").datepicker('refresh');
}

/*
 * delsub
 * Delete subject group
 * @input -
 * @output Delete subject group
 * @author Pitchsirin
 * @Create Date 2560-09-05
 */
function delsub(lid){
	//console.log("del lid: "+lid);
	if(!confirm("คุณต้องการลบใช่หรือไม่")){
		return false;
	}

	$("#tr"+ lid).remove();
	$("span.chk_list").each(function (num){
  		$(this).html(""+(num+1)+"");
	});
	lid -=1;
}

    /*
 	* swal Delete
 	* Swal Delete Alert box
 	* @input -
 	* @output Delete subject group
 	* @author Pitchsirin
 	* @Create Date 2560-09-05
 	*/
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

    /*
 	* swal Change
 	* Swal Change Alert box
 	* @input -
 	* @output Change subject group
 	* @author Pitchsirin
 	* @Create Date 2560-09-05
 	*/
    // [START] change ranking in session btn
    $('#chenge_seminar_rank_status').text('บันทึก');
    $('#chenge_seminar_rank_btn').on('click', function(){
      $('#chenge_seminar_rank_status').text('กำลังบันทึก');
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

</script>
