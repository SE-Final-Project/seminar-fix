<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<script type="text/javascript">
$( document ).ready(function() {
  $("#year").val(<?php echo $ps_year;?>);

  $("#ps_year").on("change", function () {
    var ps_year = document.getElementById("ps_year").value;
    $("#year").val(ps_year);
  });

/*check by checkall*/
  $("input.all").on("ifToggled", function (event) {
      var chkToggle;
      $(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
      $("input.selector:not(.all)").iCheck(chkToggle);
  });
});

/*Getting personId that checked in table.*/
/*Clicked by edit button*/
function get_check(send_type){
  var list_check = document.getElementsByName("check_ps[]");
  var arr_person = [];
  for(var seq=0; seq<list_check.length; seq++){
    element = list_check[seq].value;
    if( list_check[seq].checked == true ){
      console.log("seq:"+seq+" , ps:"+element);
      arr_person.push(element);
    }
  }//end loop for
  $("#ps").val(arr_person);
  $("#send_type").val(send_type);

}//end fn get_check


/* function */
function reset_check(){
/*check by checkall*/
if($("#checkall").is(":checked")){
  $("#checkall").iCheck("uncheck");
}
var chkToggle;
$(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
$("input.selector:not(.all)").iCheck(chkToggle);
}//end fn reset_check

$(function () {
  //Checkbox
  $("input").iCheck({
    checkboxClass: "icheckbox_minimal-blue"
  });


  /*check by checkall*/
    $("input.all").on("ifToggled", function (event) {
        var chkToggle;
        $(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
        $("input.selector:not(.all)").iCheck(chkToggle);
    });


});

</script>
