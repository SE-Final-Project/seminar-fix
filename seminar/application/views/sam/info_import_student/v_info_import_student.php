<?php
/*
* v_info_import_student
* List of students
* @Input name student in data
* @Output -
* @Author Kamonchanok ,Tiptara ,Wachiraporn
* @Create Date 2559-09-27
* @Update Date 2562-02-15
*/

		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js\" integrity=\"sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=\" crossorigin=\"anonymous\"></script>";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js\" integrity=\"sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=\" crossorigin=\"anonymous\"></script>";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css\" integrity=\"sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=\" crossorigin=\"anonymous\" />";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css\" integrity=\"sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=\" crossorigin=\"anonymous\" />";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js\" integrity=\"sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=\" crossorigin=\"anonymous\"></script>";
		
?>
<!-- Start script -->
<script type="text/javascript">
	
	function subb(){
		var path = $("#btnsubb").val();
		swal({
  			title: "คุณต้องการลบใช่หรือไม่?",
  			text: "",
  			type: "warning",
  			showCancelButton: true,
 		 	confirmButtonClass: "btn-danger",
  			confirmButtonText: "บันทึก",
		  	cancelButtonText: "ยกเลิก",
		  	closeOnConfirm: false
			},
			function(){
				
				
				window.location = path;
 		 		
			});	
	}//end subb

$( document ).ready(function() {

    $('.example').dataTable({
    	"language": {
    		"lengthMenu": "_MENU_"
    	}
    });
    //$('.dataTables_filter input').attr('placeholder','Search...');
    //DOM Manipulation to move datatable elements integrate to panel
	//$('.panel-ctrls').append($('.dataTables_filter').addClass("pull-right")).find("label").addClass("panel-ctrls-center");
	//$('.panel-ctrls').append("<i class='separator'></i>");
	//$('.panel-ctrls').append($('.dataTables_length').addClass("pull-left")).find("label").addClass("panel-ctrls-center");

	//$('.panel-footer').append($(".dataTable+.row"));
	//$('.dataTables_paginate>ul.pagination').addClass("pull-right m-n");

  $("#year").val(<?php echo $ps_year;?>);// show year

  $("#ps_year").on("change", function () {
    var ps_year = document.getElementById("ps_year").value;
    $("#year").val(ps_year);
  });

/*check by checkall*/
  $("input.all").on("ifToggled", function (event) {
      var chkToggle;

      $("input.selector:not(.all)").iCheck(chkToggle);
  });
});

/*Getting personId that checked in table.*/
/*Clicked by edit button*/
  /*
* get_check
* check name student in database
* @input -
* @output  -
* @author Tiptara Akaboon
* @Review Date 2561-01-29
*/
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
  /*
* reset_check
* check tatus student
* @input -
* @output  -
* @author Tiptara Akaboon
* @Review Date 2561-01-29
*/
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
  var dataTable = $("#tb_personUM").dataTable({
        bDestroy: true,
        "language": {
          "lengthMenu": "_MENU_"
        }
      });

    var dataTable2 = $("#tb_personSMS").dataTable({
        bDestroy: true,
        "language": {
          "lengthMenu": "_MENU_"
        }
      });

  $('.dataTable').each(function(index, el) {
    $('.dataTables_filter input').eq(index).attr('placeholder','Search...');
    $('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
    $('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
    $('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
    $('.dataTables_paginate>ul.pagination').eq(index).addClass("pull-right m-n pagination-sm");
  });
  //Checkbox
  $("input").iCheck({
    checkboxClass: "icheckbox_minimal-blue"
  });
  $('body').on('ifChanged','input', function(event){
    console.log( this.value );
    var state = $(this).prop('checked');
    if(state){ //check tatus student
      $('#test_add_std').append('<li id="std_'+this.value+'">'+this.value+'<input type="hidden" name="ps[]" value="'+this.value+'"/></li>');
      $('#arr_ps').append('<input type="hidden" id="ps_'+this.value+'" name="ps[]" value="'+this.value+'"/>');
    }else{
      $('#std_'+this.value).remove();
      $('#ps_'+this.value).remove();
    }
  });

  /*check by checkall*/
  $("input.all").on("ifToggled", function (event) {
      var allPages = dataTable.fnGetNodes();
      var chkToggle;
      console.log(allPages);
      $(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
       if (chkToggle=="check") {
          $(allPages).find('input').iCheck('check');
        } else {
          $(allPages).find('input').iCheck('uncheck');
        }
      //var chkToggle;
      //$(this).is(":checked") ? chkToggle = "check" : chkToggle = "uncheck";
      //$("input.selector:not(.all)").iCheck(chkToggle);
  });
});

</script>
<!-- End script -->

<!-- Start style -->
<style>
.tooltips{
  top: '-2px';
  left : '10px';
  display: : block;
}
</style>
<!-- End style -->

<!-- Form panel 1 Manage student information -->
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-primary" data-widget='{"draggable": "false"}'>
    		<div class="panel-heading panel_heading_iserl">
    			<h2>จัดการข้อมูลนิสิต</h2>
          <!--  ปุ่มเปิด/ปิด panel -->
            <div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
              data-actions-container=""
              data-action-collapse='{"target": ".panel-body"}'>
            </div>
          <!-- -->
    		</div>
    		<div class="panel-editbox" data-widget-controls=""></div>
    		<div class="panel-body">
          <form  action="<?php echo site_url()."/".$this->config->item("sms_folder");?>import_student/search_student" method="POST" class="form-horizontal row-border">
            <div class="form-group">
    					<label class="col-sm-4 control-label">ปีการศึกษา </label>
    					<div class="col-md-4">
    						<select class="form-control" id="ps_year" name="ps_year">
                  <?php
                  if($rs_year->num_rows()>0){ //check student in year
                  foreach ($rs_year->result() as $value) {
                    $active = ""; 
                    if($ps_year == $value->ps_year){
                      $active = "selected";
                    }
                  ?>
    							  <option <?php echo $active;?> value="<?php echo $value->ps_year; ?>"><?php echo $value->ps_year+543; ?></option>
                  <?php }
                }?>
    						</select>
    					</div>
              <div class="col-md-2">
                <button class="btn btn-social btn-google btn_iserl tooltips" title="คลิกปุ่มเพื่อค้นหาข้อมูล">ค้นหา</button>
              </div>
    				</div>
          </form>
        </div>
      </div>
    </div>
  </div>
<!-- End Form panel 1 Manage student information -->

<?php
  if ($rs_std != ''){ //show name student
    $show = '';
  }else{
    $show="none";
  }

  if($rs_std != ''){


?>

<!-- Form panel 2 Student information -->
<div class="row" style="display:<?php echo $show;?>">

  <div class="col-md-6">
    <div class="panel panel-primary" >
      <div class="panel-heading panel_heading_iserl">

        <h2>ข้อมูลนิสิต</h2>
        <div class="panel-ctrls"></div>

      </div>
      <div class="panel-body" style=" border: 1px solid #fafafa;">
        <form action="<?php echo site_url()."/".$this->config->item("sms_folder");?>import_student/save_person" method="POST" class="form-horizontal row-border">
          <input type="hidden" name="year" id="year" />
          <div class="panel-body no-padding">

            <table id="tb_personUM" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%" >
              <thead class="tooltips" style="left: 0px;" \>
                <tr class="info">
                  <th style="width:5%;">
                    <label class="checkbox-inline icheck" ata-trigger="hover"  title="คลิกเพื่อเลือกทั้งหมด">
                      <input type="checkbox" name="checkall" id="checkall" class="selector all"  />
                  	</label>
                  </th>
                  <th style="text-align:center;width:45%;">รหัสนิสิต</th>
                  <th style="text-align:center;width:50%;">ชื่อ - นามสกุล</th>
                </tr>
              </thead>
              <tbody>
              <?php
          			if($rs_std->num_rows() > 0){
                $i = 0;
                  foreach ($rs_std->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
                $i++;
              ?>
                <tr>
                  <!--<input type="hidden" value="<?php echo $row->UsID;?>" name="UsID">-->
                  <td style="text-align:center">
                    <div class="checkbox blue icheck">
                      <label style="text-align:center" title="เลือก">
                        <input type="checkbox" name="check_ps[]" id="check" class="selector" value=" <?php echo $row->UsID;?>" />
                      </label>
                    </div>
                  </td>
                  <td style="text-align:center"><?php echo $row->UsPsCode;?></td>
                  <td><?php echo $row->UsName;?></td>
                </tr>
              <?php
                    }
                }
              ?>
              </tbody>
            </table>
          </div>
        <!-- personId and send_type is data that send to submit -->
        <input type="hidden" name="send_type" id="send_type" value="" />
        <input type="hidden" name="arr_person[]" id="ps" />
        <div id="arr_ps"></div>
        <button class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" onclick="reset_check()">เคลียร์</button>
        <button class="btn btn-success btn_iserl btn pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" onclick="get_check('save')"><?php echo $this->config->item('tt_save')?></button>
      </div>
    
     <!--  <div class="row">
          <div class="col-md-1"></div>
            <div class="col-md-3">
              <button class="btn btn-inverse btn_iserl tooltips  btn-lg " title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" onclick="reset_check()">เคลียร์</button>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-3">

              <button class="btn btn-success btn_iserl btn pull-right btn-lg" title="คลิกปุ่มเพื่อบันทึกข้อมูล" onclick="get_check('save')"><?php echo $this->config->item('tt_save')?></button>
            </div>
            <div class="col-md-1"></div>

        </div><br> -->
		</form>
  </div>
</div>
<!-- End Form panel 2 Student information -->

<!-- Form panel 3 Student information in the system -->
<div class="col-md-6" >
  <div class="panel panel-primary">
    <div class="panel-heading panel_heading_iserl">
      <h2>ข้อมูลนิสิตในระบบ</h2>
      <div class="panel-ctrls"></div>
    </div>

    <div class="panel-body " style=" border: 1px solid #fafafa;">
      <table id="tb_personSMS" class="table table-striped table-bordered table_iserl no-footer table-hover example" cellspacing="0" width="100%">
        <thead >
          <tr class="info">
            <th style="text-align:center">รหัสนิสิต</th>
            <th style="text-align:center">ชื่อ - นามสกุล</th>
            <th style="text-align:center">ลบ</th>
          </tr>
        </thead>
        <tbody>
          <?php
            if ($rs_ps_std->num_rows() > 0){
              $i = 0;
              foreach ($rs_ps_std->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
                $i++; ?>
              <tr>
                <td style="text-align:center"><?php echo $row->ps_code;?></td>
                <td><?php echo $row->ps_name;?></td>
      		     
				 <td align="center"><button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล"  class="da-tooltip-s link" id="btnsubb" onclick="subb();" value="<?php echo site_url()."/".$this->config->item('sms_folder')."import_student/delete_person/".$row->ps_id;?>"></button> </td>
      		    </tr>
          <?php
              }
            }
          ?>
        </tbody>
      </table>

    </div>
    
  </div>
</div>
<!-- End Form panel 3 Student information in the system -->

<!--<div class="col-md-6">
  <div class="panel panel-bluegray">
    <div class="panel-heading">
      <h2>ข้อมูลนิสิตในระบบ</h2>
      <div class="panel-ctrls"></div>
    </div>
    <div class="panel-body no-padding">
    <form  action="<?php echo site_url()."/".$this->config->item("sms_folder");?>import_student/test_add_std" method="POST">
      <ul id="test_add_std">
      </ul>
      <input type="submit" class="btn-success"/>
    </form>
    </div>
  </div>
</div>
<!- </div> -->
<!--<?php } ?>
</div>-->
<script type="text/javascript">

</script> <!-- end -->

<!-- ++++++++++++++++++++++++++++++++++++++ -->
