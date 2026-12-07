<link href="<?php echo base_url();?>assets/plugins/form-select2/select2.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-select2/select2.min.js"></script> 

<script type="text/javascript">
var count = 0;

$( document ).ready(function(){
	$("#std_code").focus();
	$("#std_code").select2();
	$("tr").each(function(){
			count++;
	});
	count--;
	
	$("#std_count").text(count);
	$('#std_table').DataTable({
		"order" : [[4,'desc']],
		"pageLength": 5,
		"paging": true,
		"lengthChange": false,
		"searching": false,
		"language": {
			"lengthMenu": "_MENU_",
			"zeroRecords": "ไม่พบรายการ",
			"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
			"infoEmpty": "ไม่พบรายการ",
			"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
			"paginate": {
			  "next": "หน้าต่อไป",
			  "previous": "ก่อนหน้า"
			}
		}
	});
	
	$('#std_code').keypress(function (e) {
            var keycode = (e.keyCode ? e.keyCode : e.which);
            if (keycode == '13') {
                add();
            }
    });
	$('input[name=fsch_tran]').change(function () {
        $("#btn_add").focus();   
    });
	
});

function add(){
	var fsch_tran = "";
	var std_code = $("#std_code").val();
	$("input[name=fsch_tran]:checked").each(function(){
		fsch_tran = $(this).val();
		//alert(fsch_tran);
	});
	if(std_code==""){
		alert("โปรดเลือกนักเรียน");
	}else if(fsch_tran==""){
		alert("โปรดเลือกการเดินทาง");
	}else{
		var time = new Date();
		var i = checkTime(time.getMinutes());
		var s = checkTime(time.getSeconds());
		var fullTime = time.getHours()+":"+i+":"+s;
		var fullDate = time.getFullYear()+"-"+checkTime(time.getMonth()+1)+"-"+checkTime(time.getDate())+" "+fullTime;
		
		/* check img student */
		
		if($('#div_img_1 img').attr('src')==undefined){ //เช็คส่งครั้งที่ 1 เพื่อดึงรูปรูปที่ 1
			var arr_img = []; 
			var arr_info = []; 
		}else{
			if($('#div_img_2 img').attr('src')==undefined){//เช็คส่งครั้งที่ 2 เพื่อเพิ่มรูป รูปที่ 2
				var arr_img = [$('#div_img_1 img').attr('src')];
				var arr_info = [$('#div_img_1 p').html()];
			}else{
				if($('#div_img_3 img').attr('src')==undefined){//เช็คส่งครั้งที่ 3 เพื่อเพิ่มรูป รูปที่ 3
					var arr_img = [$('#div_img_2 img').attr('src'),$('#div_img_1 img').attr('src')];
					var arr_info = [$('#div_img_2 p').html(),$('#div_img_1 p').html()];
				}else{ //เช็คส่งครั้งที่ 4,5,6,..... เพื่อนำรูปแรกออกและเพิ่มรูปใหม่
					var arr_img = [$('#div_img_3 img').attr('src'),$('#div_img_2 img').attr('src'),$('#div_img_1 img').attr('src')];
					var arr_info = [$('#div_img_3 p').html(),$('#div_img_2 p').html(),$('#div_img_1 p').html()];
				}
			}
		}
		/* end check img student */
		
		//console.log(arr_img);
		$.ajax({
			type: "POST",
			url: "<?php echo site_url($this->config->item("seps_folder")."attend/Finish_school/add_finish");?>",
			data: {std_code:$("#std_code").val(),
					fsch_datetime:fullDate,
					fullTime:fullTime,
					arr_img:arr_img,
					arr_info:arr_info,
					fsch_tran:$("input[name=fsch_tran]:checked").val()
			},
			dataType : "json",
			success : function(data){
				
				//console.log(data);
				if(data['rs_finish']!=null){
					$('#std_table').DataTable().destroy();
					var mytable = $('#std_table').DataTable({
						"order" : [[4,'desc']],
						"pageLength": 5,
						"paging": true,
						"lengthChange": false,
						"searching": false,
						"language": {
							"lengthMenu": "_MENU_",
							"zeroRecords": "ไม่พบรายการ",
							"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
							"infoEmpty": "ไม่พบรายการ",
							"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
							"paginate": {
							  "next": "หน้าต่อไป",
							  "previous": "ก่อนหน้า"
							}
						}
					});
					var room = data['rs_finish']['sy_th_abbr']+"/"+data['rs_finish']['std_sg_name'];
					mytable.row.add([data['rs_finish']["std_code"], data['rs_finish']['std_name_th'],data['rs_finish']['std_nname_th'],room, fullTime]); 
					mytable.draw();
					$("td:nth-child(1)").attr("width","20%");
					$("td:nth-child(2)").attr("width","35%");
					$("td:nth-child(3)").attr("width","15%");
					$("td:nth-child(4)").attr("width","10%");
					$("td:nth-child(5)").attr("width","20%"); 			
					
					//$("td:last-child").attr("align","center");
					//$("#example tr:first").after("<tr class='std_row'><td>"+data["std_code"]+"</td><td>"+data['std_fname_th']+" "+data['std_lname_th']+"</td><td align='center'>"+fullTime+"</td></tr>");	
					count++;
					$("#std_count").text(count);
					
					/* check img student FOR CHANGE IMG */
					if(data['arr_img'].length == 1){
						$('#div_img_1').append('<center><img class="img-responsive" id="img_1" src="'+data['arr_img'][0]+'" width="200px" height="200px"></center>');
						$('#div_img_1').append('<center><p id="sp_info1">'+data['arr_info'][0]+'</p></center>');
					}else if(data['arr_img'].length == 2){
						$('#img_1').attr('src',data['arr_img'][1]);
						$('#div_img_2').append('<center><img class="img-responsive" id="img_2" src="'+data['arr_img'][0]+'" width="150px" height="150px"></center>');
						$('#sp_info1').html(data['arr_info'][1]);
						$('#div_img_2').append('<center><p id="sp_info2">'+data['arr_info'][0]+'</p></center>');
					}else if(data['arr_img'].length == 3){
						$('#img_1').attr('src',data['arr_img'][2]);
						$('#img_2').attr('src',data['arr_img'][1]);
						$('#sp_info1').html(data['arr_info'][2]);
						$('#sp_info2').html(data['arr_info'][1]);
						if($('#img_3').attr('src')==undefined){
							$('#div_img_3').append('<center><img class="img-responsive" id="img_3" src="'+data['arr_img'][0]+'" width="150px" height="150px"></center>');
							$('#div_img_3').append('<center><p id="sp_info3">'+data['arr_info'][0]+'</p></center>');
						}else{
							$('#img_3').attr('src',data['arr_img'][0]);
							$('#sp_info3').html(data['arr_info'][0]);
						}
					}
					/* check img student FOR CHANGE IMG */
					
				}else{
					alert("ไม่พบนักเรียนรหัสประจำตัว "+$("#std_code").val());
					//call_notice("แจ้งเตือน","ไม่พบรหัสนิสิต","danger");
				}
				//$("#std_code").val("");
				$('#std_code').select2('open');
				$("#std_code").focus();
			}//end success
		});//end ajax
	}
}//end fn add

function startTime() {
    var today = new Date();
    var h = today.getHours();
    var m = today.getMinutes();
    var s = today.getSeconds();
    m = checkTime(m);
    s = checkTime(s);
    document.getElementById('txt').innerHTML =
    h + ":" + m + ":" + s;
    var t = setTimeout(startTime, 500);
	
}
function checkTime(i) {
    if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}

function std_change() {
   $("#btn_add").focus();
}
</script>
<head>

<style>
.frame {
    height: 200px;
	vertical-align:middle;
	line-height:22px;
}

.frame img {
	vertical-align:middle;
	line-height:22px;
}

#sp_info1 {
	margin-top: 10px;
}
#sp_info2 {
	margin-top: 10px;
}
#sp_info3 {
	margin-top: 10px;
}



</style>
</head>
<!-- ......................................................................................................... -->

<body onload="startTime()">
<div class="row">
	<div class="col-md-6">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>เช็คชื่อนักเรียนเลิกโรงเรียน</h2>
			</div>
			<div class="panel-body">
				<div class="row" >
					<div class="col-md-5">
						<center>
						<h4>วันที่ <?php echo fullDateTH3(date("Y-m-d")); ?></h4>
						<h2 style="color:blue;font-weight:bold;">ออก</h2>
						<h2 style="color:blue;font-weight:bold;">เวลา <span id="txt"></span> น.</h2>
 
						</center>
					</div><!-- col-md-5 -->
					<div class="col-md-7">
						<br> 
						<div class="row" >
							<div class="col-md-12">
						<label align="left">กรอกเลขประจำตัว / ชื่อนักเรียน</label>
						<center>
						<select id="std_code" name="std_code" onchange="std_change()" class="col-md-12">
							<option value="" selected>เลขประจำตัว/ชื่อนักเรียน</option>
								<?php foreach($rs_std as $val){ 
								?>
									<option value="<?php echo $val->ps_code; ?>"><?php echo $val->ps_name; ?></option> 
								<?php } ?>
						</select>
							</center></div><!-- col-md-12 -->
						</div><!-- row -->	
						<br> 
						<div class="row" >
							<div class="col-md-12">
								<label align="left">การเดินทาง</label>
								&emsp;
									<label><input type="radio" class="fsch_tran" name="fsch_tran" value="1"> รถโรงเรียน</label>
								&emsp;
									<label><input type="radio" class="fsch_tran" name="fsch_tran" value="2"> รถส่วนตัว</label>
								
							</div><!-- col-md-12 -->
						</div><!-- row -->	
						<br> 	
						<div class="row" >
							<div class="col-md-12"><center>
						<button class="btn-lg btn btn-success btn_iserl tooltips" id="btn_add" onclick="add();" type="submit">ลงเวลา</button>
							</center></div><!-- col-md-12 -->
						</div><!-- row -->
					</div><!-- col-md-7 -->					
				</div><!-- row -->
				<br>
				<!-- แสดงรูป -->
				<div class="row" >
					<div class="col-md-5">	
						<div id="div_img_1"  > </div>
					</div><!-- col-md-5 -->
					<div class="col-md-7">	
						<br><br>
						<div class="row" >
							<div class="col-md-12"><center>
								<div id="div_img_2" class="col-md-6">	</div>
								<div id="div_img_3" class="col-md-6">	</div>
							</center></div><!-- col-md-12 -->
						</div><!-- row -->							
					</div><!-- col-md-7 -->					
				</div><!-- row -->				
			</div>
			<!--<div class="panel-footer"></div>-->
		</div>
	</div>

	<div class="col-md-6">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<div style="float:right;"><h2>จำนวนนักเรียน <span id="std_count"></span>&nbsp;คน</h2> 
						<div  class="panel-ctrls"></div>
					</div>
			</div>
			<div class="panel-body">
			<table id="std_table" class="table table-striped table-bordered  no-footer table-hover" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th style="text-align:center;" width = "20%">เลขประจำ</th>
						<th style="text-align:center;" width = "35%">ชื่อ-สกุล</th>
						<th style="text-align:center;" width = "15%">ชื่อเล่น</th>
						<th style="text-align:center;" width = "10%">ชั้น</th>
						<th style="text-align:center;" width = "20%">เวลา</th>
					</tr>
				</thead>
				<tbody id="table_body">
				<?php if(!empty($rs_finish)){
						foreach($rs_finish as $val_finish){ ?>
						<tr>
							<td><?php echo $val_finish->std_code; ?></td>
							<td><?php echo $val_finish->std_name_th; ?></td>
							<td><?php echo $val_finish->std_nname_th; ?></td> 
							<td><?php echo $val_finish->sy_th_abbr.'/'.$val_finish->std_sg_name; ?></td>  
							<td><?php echo substr($val_finish->fsch_datetime,11); ?></td>
						</tr>
				<?php
						}
					}
				?>
				</tbody>
			</table>
			</div>
			<div class="panel-footer"></div>
		</div>
	</div>
</div>
</body>