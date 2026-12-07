<?php 
/*
echo "<script type=\"text/javascript\">";
			echo "$( document ).ready(function () {
			var dataTable = $(\"#data_table_project".$plan_id.$yearbudget."\").dataTable({ 
					sPaginationType: 'full_numbers',
					pageLength: 10 ,
					bSort: false,
					bRetrieve: true,
					bJQueryUI: false,
					bProcessing: true,
					bDestroy: true
				});			   
			});
			</script>";
			*/
/* icons */
$imgAdd = array(
   "src" => base_url().$this->config->item("img_add"),
    "width" => "16",
    "height" => "16"   
);

$imgEdit = array(
   "src" => base_url().$this->config->item("img_edit"),
    "width" => "16",
    "height" => "16"   
);
$imgDel = array(
   "src" => base_url().$this->config->item("img_delete"),
    "width" => "16",
    "height" => "16"
);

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
		isBuddhist: true,  // แสดงภาษาไทย  
		format: "dd/mm/yyyy",
		inline:true  
	});
	var lid = 1;
	var row ="<tr id=\"tr"+lid+"\">";
       	row +="<td width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";
		//คำนำหน้าชื่อ
       	row +="<td><select id=\"pre_name"+ (lid) +"\" name=\"pre_name[]\" required class=\"form-control\"  >";
		row += "<option  value=\"\" ></option>";
		row+="</select></td>";	
		//ชื่อพนักงาน
       	row +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"ระบุชื่อพนักงาน\"  required class=\"form-control\"  value=\"\" ></td>";
		
		//วันที่เริ่มทำงาน
       	row +="<td><input type=\"text\" name=\"date_in[]\" id=\"date_in"+ (lid) +"\" required class=\"form-control datepicker\" placeholder=\"ระบุวันที่เข้าทำงาน\" value=\"\"></td>";
		
		//ค่าตอบแทน
       	row +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"salary[]\" placeholder=\"ระบุค่าตอบแทน\" class=\"form-control\" onKeyPress=\"return Numbers(event)\" value=\"\"></td>";
		row +="<td style=\"text-align:center;\">";
		row +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><?php echo addslashes(img($imgDel));?></a>";
		row +="</td>"; 
   		row +="</tr>";
		
   		$("#tb_person tbody:first").append(row);
		 $(".datepicker").datepicker('refresh');
   		lid +=1;
		
});
   
function addsub(){
	var lid = document.getElementsByName("pre_name[]").length+1;
	//console.log("add lid: "+lid);
	var sub ="<tr id=\"tr"+lid+"\">";
	sub += "<td width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";
	//คำนำหน้าชื่อ
   	sub +="<td><select id=\"pre_name"+ (lid) +"\" name=\"pre_name[]\" required class=\"form-control\"  >";
	sub += "<option  value=\"\" ></option>";
		
	sub+="</select></td>";	
	//ชื่อพนักงาน
   	sub +="<td><input type=\"text\" name=\"first_name[]\" placeholder=\"ระบุชื่อพนักงาน\"  required class=\"form-control\"  value=\"\"></td>";
	
	//วันที่เริ่มทำงาน
   	sub +="<td><input type=\"text\" name=\"date_in[]\" id=\"date_in"+ (lid) +"\" required class=\"form-control datepicker\" placeholder=\"ระบุวันที่เข้าทำงาน\" value=\"\"></td>";
	
	//ค่าตอบแทน
   	sub +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"salary[]\" placeholder=\"ระบุค่าตอบแทน\" class=\"form-control\" onKeyPress=\"return Numbers(event)\" value=\"\"></td>";
	sub +="<td style=\"text-align:center;\">";
	sub +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><?php echo addslashes(img($imgDel));?></a>";
	sub +="</td>"; 
	sub +="</tr>";
		$("#tb_person tbody:first").append(sub);
	  lid +=1;	
	  $(".datepicker").datepicker('refresh');
}
	
	
  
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

</script>


<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default">
			<div class="panel-heading" >
				<h2>Example Form Dynamic</h2>
				<code>ตัวอย่างที่ :: <?php echo $this->config->item("sms_folder")."example/frm_dynamic";?></code>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body">
				
				<form name="frm_save" id="validate-form"  method="post" action="#" class="form-horizontal row-border" data-parsley-validate>
					<div class="panel-body no-padding">				
						<table id="tb_person" class="table table-striped table-bordered" cellspacing="0" width="100%">
							<thead>
								<tr class="info">
								<th style="width:3%"><center>ลำดับ</center></th>
								<th><center>คำนำหน้า</center></th>
								<th><center>ชื่อ - นามสกุล</center></th> 
								<th><center>วันที่</center></th> 
								<th><center>ค่าตอบแทน</center></th> 
								<th style="width:5%;text-align:center;cursor:pointer;"><img src="<?php echo base_url().$this->config->item("img_add");?>" class="tooltips" data-trigger="hover" title="เพิ่ม" onClick="addsub()"/></th>
								</tr>
							</thead>                              
							<tbody>
							</tbody>                              
						</table>
					</div>
					<div class="form-group">
						<div class="col-xs-12">
							<button style="margin:5px" type="reset" class="btn-default btn">เคลียร์</button>
							<button style="margin:5px" class="btn-danger btn pull-right">ยกเลิก</button>
							<button style="margin:5px" type="submit" class="btn-success btn pull-right">บันทึก</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	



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

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default">
			<div class="panel-heading" >
				<h2>Drag drop</h2>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body">
				<form id="frm_gragdrop" class="form-horizontal" >
				
				<div class="drag_drop_scope" >
					<?php 
					for($round=0;$round<= 5;$round++){
					?>
					<div class="panel-heading" style="background:<?php echo $this->config->item("background")?>;border: 2px solid <?php echo $this->config->item("border")?>;">
						<div class="portlet-header">
							<i class="ti ti-user"></i>&nbsp; 
							<font color="white"><strong><?php echo "ชื่อ".$round;?></strong></font>
							<input type="hidden"  name="temp[]" value="<?php echo $round;?>">
						</div>
		            </div>
					<?php } ?>
				</div>
				</form>
				<div class="col-sm-8 col-sm-offset-2">
					<button class="btn-success btn" onclick="seq_person()">Submit</button>
				</div>
			</div>
		</div>
	</div>
</div>