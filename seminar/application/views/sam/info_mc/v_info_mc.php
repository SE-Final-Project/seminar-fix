<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 8-9-2016
 */
	$this->load->helper("date_helper.php");
?>
<!--<script language="javascript" src="js/jquery-1.4.1.min.js"></script>
<script type="text/javascript">
$(function(){
    $("#addRow").click(function(){
        $("#myTbl").append($("#firstTr").clone());
    });
    $("#removeRow").click(function(){
        if($("#myTbl tr").size()>1){
            $("#myTbl tr:last").remove();
        }else{
            alert("ต้องมีรายการข้อมูลอย่างน้อย 1 รายการ");
        }
    });
});
</script>-->
<?php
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

function call_modal(){
	var date = document.getElementById("date").value;
	if(date != ""){
	console.log("Date: " + date);
		//alert_message();

		$.ajax({

			type: 'POST',
			url: '<?php echo base_url() ?>index.php/sam/mc/check_person',
			dataType: "json",
			data: {date : date},
			success : function(data){
				$("#tallModal").modal({
				  "backdrop"  : "static",
				  "keyboard"  : true,
				  "show"      : true				  // ensure the modal is shown immediately


				});


				$("#tablemc").html("") ;

				$.each(data,function(){
					var tr1 = "";
					var cent = $("<center>");
					var td1 = $("<td>");
					var input1 = $("<input>").attr({
					 "type" : "checkbox" ,
					 "class" : "checkbox icheck checkSt" ,
					 "name" : "ps_name" ,

					 "data-ps-id" : this.ps_id,
					 "data-st-id" : this.st_id,
					 "data-ss-id" : this.ss_id



					}).change(function(){
						checkSt = $(".checkSt:checked").length;
							//if(checkSt > 4){
							//	$(this).prop('checked',false) ;
								//alert("เกินจำนวนที่ระบุไว้");
							//}//Make sure that no more than four people at a time
					});

					td1.append(cent).append(input1);

					var td2 = $("<td>").append(cent).text(this.ps_name);
					var td3 = $("<td>").append(cent).text(this.ps_code);
					tr1 = $("<tr>").append(td1).append(td3).append(td2);
					$("#tablemc").append(tr1) ;
					console.log(td2);
				});

			}
		});//end ajax
	}else{
		document.getElementById("hide_tb").innerHTML = "";

		document.getElementById("demo").innerHTML = "กรุณาเลือกวันที่";
	}
}//call_modal
$(document).ready(function(){
	$("#btnSave").click(function(){

		var data_mc1 = new Array();
		//var data_mc2 = new Array();
		//var data_mc3 = new Array();

		$(".checkSt:checked").each(function(){
			//console.log($(this));
			data_mc1.push($(this).data("ps-id"));
			//data_mc2.push($(this).data("st-id"));
			//data_mc3.push($(this).data("ss-id"));

		});

		//var mc_dur_id = $('#duration').find(':selected').text();
		var mc_dur_id = $('#duration').val();
		//alert(mc_dur_id);
		//var ss_date = $('#date').find(':selected').text();
		var ss_date = $('#date').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo base_url() ?>index.php/sam/mc/insert_mc',

			data: {'date' : ss_date,
			'mc_dur_id' : mc_dur_id,
			'data_mc1' : data_mc1},
			success : function(result){
				var temp = JSON.parse(result);
				/*if(temp.status){
					alert("insert Successful.");
				}else{
					alert("insert Failed.");
				}
				setTimeout(function () {
			        location.reload()
			    }, 50);*/////
				//window.location.reload();
				//window.location.replace('<?php //echo base_url() ?>index.php/sam/mc');
				window.location.href = '<?php echo base_url() ?>index.php/sam/mc';
			}

		});

	});


});
</script>

<html >
<!-- select info -->
	<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
			  <div class="panel-heading">
					<h2>จัดการรายชื่อพิธีกร</h2>
			  </div>
			  <div class="panel-body">

			  	<div class="tab-content">
					<div class="tab-pane active" id="domwizard">
						<form action="" id="basicwizard" class="form-horizontal" id="validate-form" data-parsley-validate>
							<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">


							<div class="form-group">
								<label class="col-sm-4 control-label">วันที่</label>
							    <div class="col-sm-6">
									<select name="date" id="date" class="form-control">
											<option disabled selected value="">กรุณาเลือกวันที่</option>
											<?php
												foreach($rs_date->result() as $row)  {

												$part = explode('-',$row->ss_date);
												$date = "$part[0]-$part[1]-$part[2]";
												$Y = $part[0]+543;
												$month = $part[1];
												$D = $part[2];
												$M = convertMonthNumberToString($month);
												//$dateS = "$D $M $Y";
												if($row->ss_date == "0000-00-00"){
													$dateS = 'ไม่ระบุ';

												}else{
													$dateS = "$D $M $Y";
												}
											?>
												<option value="<?php echo $row->ss_id;?>"><?php echo $dateS;?></option>



											<?php }?>
									</select>

								</div>
							</div>
							<div class="form-group">
							  <label class="col-sm-4 control-label">ช่วงเวลา</label>
							  <div class="col-md-6">
								<select name="duration" id="duration" class="form-control" >
									<option disabled selected value="">กรุณาเลือกช่วงเวลา</option>
									<?php
										foreach($rs_du->result() as $row){
											$dur = $row->mc_duration;
									?>
									<option value="<?php echo $row->mc_dur_id; ?>"><?php echo $dur; ?></option>
										<?php } ?>
								</select>
							  </div>
							</div>
							<div class="row">
								<label class="col-sm-4 control-label">รายชื่อพิธีกร</label>
							<div class="col-md-6">

							<a data-toggle="modal" href="#tallModal">
							<button class="btn btn-block btn-default btn-lg"  onclick="call_modal()"> +  เพิ่มรายชื่อพิธีกร  </button>
							</a>

							</div>

							</div>

							<br>

									<div class="row">

									<div class="col-md-1"></div>
									<!--<div class="col-md-3">
										<button title="clear" type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
									</div>-->
									<div class="col-md-8"></div>
									<!--<div class="col-md-2">
										<button title="submit" type="submit" class="btn btn-block btn-success btn-lg">บันทึก</button>
									</div>-->
									<div class="col-md-1"></div>
									<div class="col-md-1"></div>
									</div>
									<br>

							</fieldset>


					</form>
				</div>


	<div class="tab-pane" id="codewizard">
	<pre class="prettyprint linenums"></pre>
	</div>
	</div>

			  </div>
			</div>

	</div>

<!-- show info -->
	<br>
	<div class="col-md-12">
	<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray">
				<div class="panel-heading">
					<h2>รายชื่อพิธีกร</h2>
					<div class="panel-ctrls"></div>
				</div>
				<div class="panel-body no-padding">

					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr class="info">
								<th><center>ลำดับ</center></th>
								<th><center>วันที่</center></th>
								<th><center>ช่วงเวลา</center></th>
								<th><center>ชื่อ-นามสกุล</center></th>
								<th><center>ลบ</center></th>

							</tr>
						</thead>
						<tbody>
						<?php
							if($rs_mc->num_rows() > 0){
								$i = 0;

								foreach($rs_mc->result() as $row){
									$i++;
									$part = explode('-',$row->mc_date);
									$Y = $part[0]+543;
									$month = $part[1];
									$M = convertMonthNumberToString($month);
									$dateS = "$part[2] $M $Y";


						?>
							<tr class="odd gradeX">
								<td><center><?php echo $i;?></center></td>
								<td><center><?php echo $dateS;?></center></td>
								<td><center><?php echo $row->mc_duration;?></center></td>
								<td><center><?php echo $row->ps_name;?></center></td>
								<td class="center" align="center">
									<a href="<?php echo site_url()."/".$this->config->item('sms_folder')."mc/delete/".$row->mc_id;?>" onclick="return confirm('คุณต้องการลบพิธีกรคนนี้ใช่หรือไม่')">
										<button class="btn btn-danger btn-ml" title="ลบข้อมูล"  class="da-tooltip-s link" ><i class="ti ti-close"></i></button>
									</a>
								</td>

							   </tr>
							<?php


								}//foreach
							}
							?>
						</tbody>
					</table>

				</div>
				<div class="panel-footer"></div>
			</div>
		</div>
		</div>
	</div>
</div>

<!--modal for insert-->
<div class="modal fade" id="tallModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
								<h2 class="modal-title">เพิ่มรายชื่อพิธีกร</h2>
							</div>

							<div class="modal-body" id="data_list">
							<table id="hide_tb"class="table table-striped table-bordered" cellspacing="0" width="100%">
								<thead>
								<tr >
									<th style="text-align:center">เลือก</th>
									<th style="text-align:center">รหัสนิสิต</th>
									<th style="text-align:center">รายชื่อ</th>
								</tr>
								</thead>
								<tbody id="tablemc">
									<div>

									</div>
								</tbody>
							</table>
							<h2 align="center" id="demo"></h2>
							</div>
							<span id="demo"></span>
							<div class="modal-footer">
								<span id="demo"></span>
								<button id="btnSave" type="submit" class="btn btn-success" >ยืนยัน</button>
							</div>
						</div><!-- /.modal-content -->

					</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->

<!-- ****************************************************************************************************************************************************** -->

<!-- ****************************************************************************************************************************************************** -->

</html>
