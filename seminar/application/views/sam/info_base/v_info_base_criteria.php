<?PHP
/*
* v_info_base_criteria
* Display input form manage criteria
* @Input Array of controller Base_criteria
* @Output Show data form database Seminars System
* @Author Wachiraporn
* @Create Date 2562-02-15
*/
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?><!-- END include -->

﻿<!-- Call JS Main -->
<script type="text/javascript" src="<?php echo base_url()."js/".$this->config->item("sms_folder")."seminar_js.js"; ?>"></script>
<?php include ("application/views/".$this->config->item("sms_folder")."/center_js_seminar.php"); ?>
<!-- END Call JS Main -->

<?php
/* icons */
$yearCell=1;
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

$imgDel1 = array(
	"src" => "https://10.51.4.17/TSP57/SEMs/images/icons/color/cross.png",
	"width" => "16",
	"height" => "16"
);
?>

<!-- Start script -->
<script type="text/javascript">
$( document ).ready(function() {
	$('.datepicker').datepicker({
		isBuddhist: true,  // Show thai language
		format: "dd/mm/yyyy",
		inline:true
	});

	var lid = 1;
	var row ="<tr id=\"tr"+lid+"\">";
       	row +="<td width=\"3%\"><center><span style=\"text-align:center;\" class =\"chk_list\">"+ (lid) +"</center></td>";
		//Evaluation Criteria
       	row +="<td><input type=\"text\" id=\"mea_title[]\" required name=\"mea_title[]\" placeholder=\"ระบุเกณฑ์การประเมิน\"   class=\"form-control\"  value=\"\" ></td>";
		//Highest score
       	row +="<td><input style=\"text-align:right;\" name=\"mea_maxpoint[]\" type=\"text\" id=\"\" required  placeholder=\"ระบุคะแนนสูงสุด\" class=\"form-control\"  onKeyPress=\"return Numbers(event)\" onkeyup=\"check_zero()\" value=\"\"></td>";

		//Score criteria (%)
       	row +="<td><input style=\"text-align:right;\" name=\"mea_percent[]\" type=\"text\" id=\"\" required placeholder=\"ระบุเกณฑ์คะเเนน (%)\" class=\"form-control max-100\" onKeyPress=\"return Numbers(event)\"  onkeyup=\"check_percent()\" value=\"\"></td>";
		row +="<td style=\"text-align:center;\">";
		row +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><button class='btn btn-danger btn_check_iserl tooltips ti ti-close' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltip-s link' ></i></button></a>";
		row +="</td>";
   		row +="</tr>";

   		$("#tb_person tbody:first").append(row);
		 $(".datepicker").datepicker('refresh');
   		lid +=1;

	//addsub();
	$(document).on('focusout','.max-100',function(){
		var sum = 0;
		$('.max-100').each(function(){
			sum+=parseInt($(this).val());
		})
		if(sum != 100){
			$('#submit-naja').prop('disabled',true);
		}else{
			$('#submit-naja').prop('disabled',false);
		} // End else if
	})
});

// Start addsub
function addsub(){

	<?php $yearCell++; ?>

	var lid = document.getElementsByName("mea_title[]").length+1;
	//console.log("add lid: "+lid);
	/*var input1 = $("<input>");
	input1.attr("name","mea_title[]").attr("placeholder","ระบุเกณฑ์การประเมิน").attr("style","width:100%").attr("required","required");
	var input2 = $("<input>");
	input2.attr("name","mea_maxpoint[]").attr("placeholder","ระบุคะแนนสูงสุด").attr("style","width:100%").attr("required","required").attr("required","required");
	var input3 = $("<input>");
	input3.attr("name","mea_percent[]").attr("placeholder","ระบุเกณฑ์คะเเนน (%)").attr("style","width:100%").attr("required","required").attr("required","required");
	var numrow = $("#table_mea tr").length;
	var tr = $("<tr>");
	var td1 = $("<td style=\"text-align:center\">").text(numrow+1).attr("class","mea_seq");
	var td2 = $("<td style=\"text-align:center\">").html(input1);
	var td3 = $("<td style=\"text-align:center\">").html(input2);
	var td4 = $("<td style=\"text-align:center\">").html(input3);
	var td5 = $("<td style=\"text-align:center\">").html("<?php echo addslashes(img($imgDel));?>").click(function(){
		$(this).parent().remove();
		$("#table_mea tr").each(function(index){
			$(this).children().each(function(){
				if($(this).hasClass("mea_seq")){
					$(this).text(index+1);
				}
			});
		});
	});
	$(tr).append(td1).append(td2).append(td3).append(td4).append(td5);
	$("#tb_person").append(tr);*/


	var sub ="<tr id=\"tr"+lid+"\">";
	sub += "<td width=\"3%\"><span class =\"chk_list\">"+ (lid) +"</td>";
	//เกณฑ์การประเมิน
   	sub +="<td><input type=\"text\" name=\"mea_title[]\" placeholder=\"ระบุเกณฑ์การประเมิน\"  required class=\"form-control\"  value=\"\" ></td>";

	//คะแนนสูงสุด
   	sub +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"mea_maxpoint[]\" placeholder=\"ระบุคะแนนสูงสุด\" class=\"form-control\"  onKeyPress=\"return Numbers(event)\" onkeyup=\"check_zero()\" value=\"\"></td>";
	//เกณฑ์คะแนน
   	sub +="<td><input style=\"text-align:right;\" type=\"text\" required name=\"mea_percent[]\" placeholder=\"ระบุเกณฑ์คะเเนน (%)\" class=\"form-control max-100\" onKeyPress=\"return Numbers(event)\"  onkeyup=\"check_percent()\" value=\"\"></td>" ;
	sub +="<td style=\"text-align:center;\">";
	sub +="<a href =\"javascript:void(0);\" onclick=\"delsub("+lid+")\"><button class='btn btn-danger btn_check_iserl tooltips ti ti-close' title='คลิกปุ่มเพื่อลบข้อมูล'  class='da-tooltip-s link' ></button></a>";

	sub +="</td>";
	sub +="</tr>";
		$("#tb_person tbody:first").append(sub);
	  lid +=1;
	  $(".datepicker").datepicker('refresh');

}// End addsub


// Start delsub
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
}// End delsub

//Start check_zero
function check_zero(){
	//alert("XXX");
	var arr_zero = document.getElementsByName("mea_maxpoint[]");

	//console.log(arr_percent.length);
	var zero =0;
	for(var i=0; i<arr_zero.length;i++){
		//console.log(arr_percent[i].value);

		zero += parseFloat(arr_zero[i].value);
		if(zero >150){
			document.getElementById("warning_danger").style.display = "";
			document.getElementById("txt").innerHTML = "<strong>คะเเนนสูงสุดต้องไม่เกิน150!</strong>&nbsp; กรุณาระบุคะแนนสูงสุดใหม่";
			$(arr_zero[i]).val("");
		}
		if(zero <1){
			document.getElementById("warning_danger").style.display = "";
			document.getElementById("txt").innerHTML = "<strong>คะเเนนสูงสุดเป็น 0!</strong>&nbsp; กรุณาระบุคะแนนสูงสุดใหม่";
			$(arr_zero[i]).val("");
		}

	}
}// End check_zero


//Start check_percent
function check_percent(){
	//alert("XXX");
	var arr_percent = document.getElementsByName("mea_percent[]");
	//console.log(arr_percent.length);
	var percent =0;
	for(var i=0; i<arr_percent.length;i++){
		//console.log(arr_percent[i].value);
		percent += parseFloat(arr_percent[i].value);
		if(percent >100){
			document.getElementById("warning_danger").style.display = "";
			document.getElementById("txt").innerHTML = "<strong>เกณฑ์คะเเนนมีค่าเกินกำหนด!</strong>&nbsp; กรุณาระบุให้ผลรวมของเกณฑ์คะแนนครบ 100%";
			$(arr_percent[i]).val("");
		}else if(percent <100 && percent >1){
			document.getElementById("warning_danger").style.display = "";
			document.getElementById("txt").innerHTML = "<strong>เกณฑ์คะเเนนมีค่าน้อยกว่ากำหนด!</strong>&nbsp; กรุณาระบุให้ผลรวมของเกณฑ์คะแนนครบ 100%";
		}
		else if(percent <1){
			document.getElementById("warning_danger").style.display = "";
			document.getElementById("txt").innerHTML = "<strong>เกณฑ์คะเเนนมีค่าเป็น 0%!</strong>&nbsp; กรุณาระบุเกณฑ์คะแนนใหม่";
			$(arr_percent[i]).val("");
		}else{
			document.getElementById("warning_danger").style.display = "none";
		}

	}

	console.log("sum:" + percent);
}//end check_percent

</script><!-- End script -->

<!-- Form panel 1 Manage seminar evaluation criteria -->
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-primary">
			<div class="panel-heading panel_heading_iserl">
				<h2>จัดการเกณฑ์ประเมินผลวิชาสัมมนา</h2>
			</div>
			<div class="panel-body">
					<form name="" id="validate-form"  method="post" action="base_criteria/insert" class="form-horizontal row-border" data-parsley-validate>
						<div class="panel-body no-padding">
							<div class="form-group">
							<label class="col-sm-4 control-label">ปีการศึกษา</label>
							<div class="col-md-6">
							<!--<select name="mea_year" id="mea_year" class="form-control" required ></select>-->
							<select class="form-control" id="year" name="mea_year">
									<option value="2556" <?php echo (isset($row->mea_year ) == "2556" ) ? 'checked':''; ?>>2556</option>
									<option value="2557" <?php echo (isset($row->mea_year ) == "2557" ) ? 'checked':''; ?>>2557</option>
									<option value="2558" <?php echo (isset($row->mea_year ) == "2558" ) ? 'checked':''; ?>>2558</option>
									<option value="2559" selected <?php echo (isset($row->mea_year ) == "2559" ) ? 'checked':''; ?>>2559</option>
									<option value="2560" <?php echo (isset($row->mea_year ) == "2560" ) ? 'checked':''; ?>>2560</option>
									<option value="2561" <?php echo (isset($row->mea_year ) == "2561" ) ? 'checked':''; ?>>2561</option>
									<option value="2562" <?php echo (isset($row->mea_year ) == "2562" ) ? 'checked':''; ?>>2562</option>
							</select>
							</div>
							</div>


							<table id="tb_person" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
								<thead>
									<tr class="info">
									<th style="width:3%"><center>ลำดับ</center></th>
									<th><center>เกณฑ์การประเมิน</center></th>
									<th><center>คะแนนสูงสุด (150 คะแนน)</center></th>
									<th><center>เกณฑ์คะเเนน (100%)</center></th>

									<th style="width:5%;text-align:center;cursor:pointer;">
										<!-- <button class="btn btn-primary tooltips" title="เพิ่ม" onclick="addsub()"><i class="fa fa-plus-circle fa-2x"></i></button> -->
										<button class="btn btn-social btn-google btn_iserl tooltips fa fa-plus" title="คลิกปุ่มเพื่อเพิ่มข้อมูล" ><span> เพิ่มข้อมูล</span></button>
									</th>

									</tr>
								</thead>
								<tbody id="table_mea">
								</tbody>
							</table>
							<br>
								<button style="margin:5px" type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
								<button style="margin:5px" type="submit" class="btn btn-success btn_iserl btn pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" id="submit-naja" disabled>บันทึก</button>
								<!--<button style="margin:5px" type="reset" class="btn-danger btn pull-right">ยกเลิก</button> -->
							
							<div class="alert alert-dismissable alert-danger" id="warning_danger" style="display:none;">
									<i class="ti ti-close"></i>&nbsp;<span id="txt" />
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
							</div>
						</div>
						
					</form>
		</div>
		</div>
		</div>
</div>
<!-- End Form panel 1 Manage seminar evaluation criteria -->

<!-- Form panel 2 List of seminar evaluation criteria -->
<div class="panel panel-primary">
    <div class="panel-heading panel_heading_iserl">
      	<h2>รายการเกณฑ์ประเมินผลวิชาสัมมนา</h2>
    <div class="panel-ctrls"></div>
    </div>
    <div class="panel-body">
      	<table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
      		<thead>
      			<tr class="info">
                    <th style="text-align:center" width="3%">ลำดับ</th>
                    <th style="text-align:center" width="20%">เกณฑ์การประเมิน</th>
					<th style="text-align:center" width="5%">คะเเนนสูงสุด</th>
					<th style="text-align:center" width="5%">เกณฑ์คะเเนน</th>
					<th style="text-align:center" width="5%">ปีการศึกษา</th>

					<th style="text-align:center" width="6%">วัน-เวลาที่บันทึก</th>
					<th style="text-align:center" width="3%">ดำเนินการ</th>
      			</tr>
      		</thead>
      		<tbody>

				<?php
					$year_n = array();
					$year_c = array();
					// foreach ($rs_msm2->result() as $key => $value) {
					// 	# code...
					// 	array_push($year_n,$value->mea_year);
					// 	array_push($year_c,$value->c_mea_year);
					// 	//echo $value->c_mea_year;
					// }
					$a=0;
                    if ($rs_msm->num_rows() > 0){
                        $i =0;
                        //echo "<pre>";
                        //print_r($rs_msm->result_array());
                        //echo "</pre>";
                        foreach ($rs_msm->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
                        	//echo $row->aa;
                        $i++;
						?>

                <tr>
                    <td style="text-align:center"><?php echo $i;?></td>
                    <td ><?php echo $row->mea_title;?></td>
					<td style="text-align:center"><?php echo $row->mea_maxpoint;?></td>
					<td style="text-align:center"><?php echo $row->mea_percent;?></td>
					<?php $buddhayear = $row->mea_year ;?>
					<td style="text-align:center"><?php echo $buddhayear;?></td>
					<td style="text-align:center"><?php echo $row->mea_datetime;?></td>

				<?php  if($i>100){ ?>
					<td style="text-align:center">
						<a href="<?php echo site_url()."/".$this->config->item('sms_folder').
						"base_criteria/update/".$row->mea_id/*."/".$row->mea_title."/".$row->mea_maxpoint."/".$row->mea_percent."/".$row->mea_year*/;?>">
							<button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"></button>
							<!-- <button class="btn  btn-warning  btn-ml" > <i class="fa <?php echo $this->config->item('ams_bt_edit');?> data-trigger="hover" title="แก้ไขสถานะ" ></i></button> -->
						</a>
					<!-- <td style="text-align:center">-->
						<a data-toggle="modal" href="#delModal" id="Modal_1" value="<?php echo $row->mea_year;?>">
							<button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล"  class="da-tooltip-s link" ></button>
							<input id="myear" type="hidden" name="year">
						</a>
					<!-- </td> -->
					</td> <?php }
					else{ ?>
					<td style="text-align:center">
						<a href="<?php echo site_url()."/".$this->config->item('sms_folder').
						"base_criteria/update/".$row->mea_id/*."/".$row->mea_title."/".$row->mea_maxpoint."/".$row->mea_percent."/".$row->mea_year*/;?>">
							<button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล"></button>
						</a>
						<a data-toggle="modal" href="#delModal" id="Modal_1" value="<?php echo $row->mea_year;?>">
							<button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล"  class="da-tooltip-s link" ></button>
							<input id="myear" type="hidden" name="year">
						</a>
					</td> <?php } ?>
                </tr>
			<?php
						}
                    } ?>
            </tbody>
      	</table>
    </div>
</div>
<!-- End Form panel 2 List of seminar evaluation criteria -->

<!-- Start script -->
<script>
 $(document).ready(function(){
	  $.ajax({
		url : '<?php echo site_url()."/sms/base_criteria/get_year"; ?>',
		success : function(data){
			//alert(data);
			$("#mea_year").html(data);
		}

	 });

     $(document).on('click', '#Modal_1', function() {
		 var y1 = $(this).attr('value');
		 $('#myear2').val(y1);
	 });


});
</script>
<!-- End script -->

<!--modal -->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="delModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			<h2 class="modal-title">ลบข้อมูลเกณฑ์การประเมิน</h2>
		</div>
		<div class="modal-body">
			<center><p>หากกดยืนยัน ข้อมูลในปีเดียวกันทั้งหมด จะหายไป</p><br>
			<p>ต้องการทำรายการต่อไปหรือไม่?</p></center><br><br>
			<form name="frm_del" id="validate-form"  method="post" action = "<?php echo base_url()."index.php/".$this->config->item("sms_folder")."base_criteria/delete/" ?>"" class="form-horizontal row-border" data-parsley-validate>
			<div class="form-group">
            <div class="col-xs-12">
              <input id="myear2" type="hidden" name="year2" value="">
              <button style="margin:5px" type="submit" class="btn-success btn pull-right"  >ยืนยัน</button>

			  <button style="margin:5px" type="reset" class="btn-danger btn pull-right" data-dismiss="modal" aria-hidden="true">ยกเลิก</button>
            </div>
          </div><br>
		  </form>
		</div>

    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
