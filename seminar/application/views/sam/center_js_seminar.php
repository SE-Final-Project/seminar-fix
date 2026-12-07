<!-- ใช้เรียกไฟล์ js กรณีไม่มีในเทมเพลต  -->
<!-- Validate Plugin / Parsley -->
<script type="text/javascript" src="<?php echo base_url()."js/".$this->config->item("sms_folder");?>validate_parsley.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/demo/demo-formvalidation.js"></script>

<style>
  .drag_drop_scope {
    width: 90%;
    float: left;
    padding-bottom: 100px;
    cursor:move;
  }
  .portlet-header {
    position: relative;
	  background: transparent ;
  }
</style>

<script>
  $(function() {
    $( ".drag_drop_scope" ).sortable({
      connectWith: ".drag_drop_scope",
      handle: ".portlet-header"

    }).disableSelection();
  });

  function seq_person(){
	  var arr_person = document.getElementsByName("temp[]");
	  for(var i=0; i<=arr_person.length;i++){
		  console.log("seq["+ i +"]" + arr_person[i].value);
	  }
  }

</script>


<script type="text/javascript">
<!------------------ตรวจสอบให้ใส่ภาษาอังกฤษ------------------------>
function isEnglishchar(str,obj){
   	var orgi_text="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890 ._-";
   	var str_length=str.length;
   	var str_length_end=str_length-1;
   	var isEnglish=true;
   	var Char_At="";
   	for(i=0;i<str_length;i++){
   		Char_At=str.charAt(i);
   		if(orgi_text.indexOf(Char_At)==-1){
   			isEnglish=false;
   		}
   	}
   	if(str_length>=1){
   		if(isEnglish==false){
   			obj.value=str.substr(0,str_length_end);

   		}
   	}
   	return isEnglish;
}


/*
การใช้ ::  monthNames[monthIndex]
*/
function get_month(index){
	var monthNames = [
	  "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
	];
	return monthNames[index];

}
</script>
