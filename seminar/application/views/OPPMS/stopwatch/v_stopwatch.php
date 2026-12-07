<?php
	/*
		Description for Controller/Model/View : View แสดงหน้าจอจับเวลา
		Last Update By : Phakhanan Thongmee
		Last Update : 30/10/2560
	*/
?>
<!DOCTYPE html>
<head>
<title>Stopwatch</title>
<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css"/>
<!-- Chosen Plugin -->
</head>
<style>
  #upload_wraper {

  }
  .uploads_file_programs {
    height: 400px;
    border: 2px dashed #65b9ff;
    cursor: pointer;
    overflow: auto;
    z-index: -10000;
  }
	.uploads_file_programs2 {
		width: 45%;
    height: 400px;
    border: 2px dashed #65b9ff;
    cursor: pointer;
    overflow: auto;
    z-index: -10000;
		display: inline-block;
  }
  .dz-hidden-input {
    z-index: 10000;
  }
  .fileprogram {
    margin: 10px;
    width: 140px;
    height: 150px;
  }
  .dz-filename {
    overflow: hidden;
  }
  .delete_file{
    opacity: 0;
    position: absolute;
    font-weight: bold;
    background-color: red;
    padding: 7px;
    padding-left: 15px;
    padding-right: 15px;
    border-radius: 100%;
  }
  .delete_file:hover{
    opacity: 0.9;
    cursor: pointer;
  }
</style>
<style>
table{
	width: 80%;
}
.tab{
//	height: 200px;
}
.info_h{
	font-size: 16px;
//	font-weight: bold;
}

.pic-load {
	width: 40%;
	height: 100%;
	animation: load 3s linear infinite;
}

/* Chrome, Safari, Opera */
@-webkit-keyframes load {
	0%{
		transform: rotate(360deg);
	}
	100%{
		transform: rotate(0deg);
	}
}

/* Standard syntax */
@keyframes load {
    0%{
		transform: rotate(360deg);
	}
	100%{
		transform: rotate(0deg);
	}
}
</style>
<script src="<?php echo base_url("dropzone/dropzone.js"); ?>"></script>
<script>

	$(document).ready(function(){
			
			$("#uploads_file_program").dropzone({
			url: "<?php echo base_url("index.php/OPPMS/File_controller/input_file/".$pg_id); ?>",
			paramName: "file",
			clickable : true,
			createImageThumbnails : false,
			previewTemplate : $("#preview_file").html(),
			init : function(){
				var myDropzone = this;
				var filedata = <?php echo json_encode($filedata->result()); ?>;
				$.each(filedata,function(index){
					myDropzone.emit("addedfile", this);
					$(myDropzone.element).children().last().find(".delete_file").attr("data-fileid",this.id);
				});
			},
			success : function(element,response){
				var data = JSON.parse(response);
				$(element.previewTemplate).find(".delete_file").attr("data-fileid",data.id);
			},
			uploadprogress :function(element,progress){
				var myprogress = $(element.previewTemplate).find(".fileprogress").progressbar({
					value: progress
				});
				if(progress == 100){
					$(myprogress).remove();
				}
			},
			removedfile : function(element){
				var id = $(element.previewTemplate).find(".delete_file").data("fileid");
				$.ajax({
					url : "<?php echo base_url("index.php/OPPMS/File_controller/remove_file"); ?>",
					type : "post",
					data : {
						id : id,
						pg_id : <?php echo $pg_id; ?>
					},
					dataType: "json",
					success : function(response){
						$(element.previewTemplate).remove();
					},
					error : function(err){
						console.log(err);
					}
				});
			}
		});   

		/* $("#uploads_file_program").modal({
			autoOpen: false,
			title: "อัปโหลดไฟล์โปรแกรม",
			modal: true,
			width: "95%",
			height: "600",
			resizable: false,
			buttons: [{
					text: "ปิด",
					click: function() {
						$( this ).modal( "close" );
			}}]
		}); */
	});
		function uploads_file_program(){
			$('#modal_uploads_file_program').modal();
		}
</script>
<script>
	function Stopwatch(sec,id){
		function Time(seconds){
			this.seconds = seconds;
			this.GetTimerSec = function(){
				return this.seconds;
			}
			this.GetHours = function(){
				if(this.seconds >= 3600){
					return parseInt(((this.seconds / 3600)).toString());
				}else{
					return 0;
				}
			}
			this.GetMinutes = function(){
				if(this.seconds >= 60){
					return parseInt(((this.seconds / 60)%60).toString());
				}else{
					return 0;
				}
			}
			this.GetSeconds = function(){
				return this.seconds % 60;
			}
			this.GetTextHTML = function(){
				return ("0"+this.GetHours()).slice(-2) +":"+ ("0"+this.GetMinutes()).slice(-2) +":"+ ("0"+this.GetSeconds()).slice(-2);
			}
			this.RunTime = function(){
				this.seconds += 1;
			}
			this.GetInstanceObject = function(){
				return this;
			}
		}
		this.obj_time = new Time(sec);
		this.control_time = 0;
		this.status = true;
		this.id_html = id;
		$("#"+id).html(this.obj_time.GetTextHTML());
		this.RunTime = function(){
			if(this.status){
				this.control_time = setInterval(this.do,1000,this.obj_time.GetInstanceObject(),this.id_html);
			}
			this.status = false;
		}
		this.do = function(obj,id){
			obj.RunTime();
			$("#"+id).html(obj.GetTextHTML());
		}
		this.StopRunTime = function(){
			clearInterval(this.control_time);
			this.status = true;
		}
		this.SetTime = function(sec){
			this.obj_time.seconds = sec;
		}
	}

	function Defect(){
		function defect_obj(){
			this.index =0;
			this.id = 0;
			this.type = "";
			this.inject = "";
			this.remove = "";
			this.time_obj = 0;
			this.ref = "-";
			this.status = "";
			this.desc = "";
		};
		this.array_defect = [];
		this.num = 0;
		this.status_time = true;
		this.dfh_id = 0;
		this.insertDefect = function(d1,d2,d3,d4,d5,d6,d7,d8){
			this.num = this.array_defect.push(new defect_obj()) - 1;
			this.array_defect[this.num].index = this.num;
			this.array_defect[this.num].id = d1;
			this.array_defect[this.num].type = d2;
			this.array_defect[this.num].inject = d3;
			this.array_defect[this.num].remove = d4;
			this.array_defect[this.num].status = d7;
			this.array_defect[this.num].desc = d8;
			this.array_defect[this.num].time_obj = new Stopwatch(d5,"defect_show_time_no_"+this.num);
			if(d6 != 0){
				this.array_defect[this.num].ref = d6;
			}
			return this.num;
		};
		this.GenButtonStartDefect = function(n){
			var str = "<button class='myButton_blue_small' onclick='startdefect("+n+")' >เริ่ม</button>";
			return str;
		};
		this.GenButtonStopDefect = function(n){
			var str = "<button class='myButton_danger_small' onclick='stopdefect("+n+")' >หยุด</button>";
			return str;
		};
		this.GenButtonSuccessDefect = function(n){
			var str = "<button class='myButton_success_small' onclick='successdefect("+n+")' >แก้ไขสำเร็จ</button>";
			return str;
		};
		this.GenButtonSubDefect = function(n){
			var str = "<button class='myButton_small' onclick='subdefect("+n+")' >บัคบัค</button>";
			return str;
		};
		this.GenDescDefect = function(n){
			var str = "<textarea id='defect_desc_"+n+"' style='width:100%;height:250px;resize: none;' onchange='updatedescdefect("+n+")' >"+this.array_defect[n].desc+"</textarea>";
			return str;
		};
		this.GenTimeShow = function(n){
			return "<div id='defect_show_time_no_"+n+"' style='font-size:30px;'>"+this.array_defect[n].time_obj.obj_time.GetTextHTML()+"</div>";
		};
		this.Start = function(n){
			this.array_defect[n].time_obj.RunTime();
			this.status_time = false;
			return "<button class='myButton_danger_small' onclick='stopdefect("+n+")' >หยุด</button>";
		};
		this.Stop = function(n){
			this.array_defect[n].time_obj.StopRunTime();
			this.status_time = true;
			return "<button class='myButton_blue_small' onclick='startdefect("+n+")' >เริ่ม</button>";
		};
		this.SetDfhId = function(id){
			this.dfh_id = id;
		};
		this.GetDfhId = function(){
			return this.dfh_id;
		};
		this.GetIndexByDefectId = function(id){
			var i = 0;
			for(i=0;i < this.array_defect.length;i++){
				if(this.array_defect[i].id == id){
					return this.array_defect[i].index;
				}
			}
		}
		this.GenTableDefect = function(){
			var i,j = 0;
			var face_ref = 0;
			var val_html = "";
			for(i=0;i < this.array_defect.length;i++){
				if(this.array_defect[i].ref != "-"){
					for(j=0;j < this.array_defect.length;j++){
						if(this.array_defect[j].id == this.array_defect[i].ref){
							face_ref = this.array_defect[j].index + 1;
						}
					}
				}else{
					face_ref = "-";
				}
				if(this.array_defect[i].status == "No"){
					val_html = "<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+this.array_defect[i].index+")'>ต่อ</button>";
				}else{
					val_html = "เสร็จสิ้น";
				}
				$("#table_defect").append(
					"<tr id='row_defect_"+this.array_defect[i].index+"' >"+
						"<td><center>"+(this.array_defect[i].index+1)+"</center></td>"+
						"<td id='defect_type_"+this.array_defect[i].index+"' >"+this.array_defect[i].type+"</td>"+
						"<td id='inject_"+this.array_defect[i].index+"' >"+this.array_defect[i].inject+"</td>"+
						"<td id='remove_"+this.array_defect[i].index+"' >"+this.array_defect[i].remove+"</td>"+
						"<td id='fix_time_"+this.array_defect[i].index+"' ><center>"+this.array_defect[i].time_obj.obj_time.GetTextHTML()+"</center></td>"+
						"<td>"+face_ref+"</td>"+
						"<td class='tools' align='center'>"+val_html+"</td>"+
					"</tr>"
				);
			}
		};
		this.GetStatusManageDefect = function(){
			return this.status_time;
		};
		this.GetIdDefect = function(n){
			return this.array_defect[n].id;
		}
		this.GenLastRecordDefect = function(){
			if(this.array_defect[this.num].ref != "-"){
				for(j=0;j < this.array_defect.length;j++){
					if(this.array_defect[j].id == this.array_defect[this.num].ref){
						face_ref = this.array_defect[j].index + 1;
						break;
					}
				}
			}else{
				face_ref = "-";
			}
			if(this.array_defect[this.num].status == "No"){
				val_html = "<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+this.array_defect[this.num].index+")'>ต่อ</button>";
			}else{
				val_html = "เสร็จสิ้น";
			}
			$("#table_defect").append(
					"<tr id='row_defect_"+this.array_defect[this.num].index+"'>"+
						"<td><center>"+(this.array_defect[this.num].index+1)+"</center></td>"+
						"<td id='defect_type_"+this.array_defect[this.num].index+"' >"+this.array_defect[this.num].type+"</td>"+
						"<td id='inject_"+this.array_defect[this.num].index+"' >"+this.array_defect[this.num].inject+"</td>"+
						"<td id='remove_"+this.array_defect[this.num].index+"' >"+this.array_defect[this.num].remove+"</td>"+
						"<td id='fix_time_"+this.array_defect[this.num].index+"' >"+this.array_defect[this.num].time_obj.obj_time.GetTextHTML()+"</td>"+
						"<td>"+face_ref+"</td>"+
						"<td class='tools' >"+val_html+"</td>"+
					"</tr>"
			);
		};
	}
	manage_defect = new Defect();
	<?php

		foreach($defectlog as $rowd){
			if($rowd->dft_name == NULL){
				$dft = "-";
			}else{
				$dft = $rowd->dft_name;
			}
			if($rowd->inject == NULL){
				$inj = "-";
			}else{
				$inj = $rowd->inject;
			}
			if($rowd->remove == NULL){
				$rem = "-";
			}else{
				$rem = $rowd->remove;
			}
			if($rowd->tim == NULL){
				$tim = 0;
			}else{
				$tim = $rowd->tim;
			}
			if($rowd->dfl_dfl_id == NULL){
				$ref = 0;
			}else{
				$ref = $rowd->dfl_dfl_id;
			}
			if($rowd->dfl_desc == NULL){
				$desc = "'-'";
			}else{
				$desc = json_encode($rowd->dfl_desc);
			}
			echo "manage_defect.insertDefect(".$rowd->dfl_id.",'".$dft."','".$inj."','".$rem."',".$tim.",".$ref.",'".$rowd->dfl_status."',".$desc.");";
		}
	?>
</script>

		
	<div class="col-md-8">
		<div class="panel">
			<div class="panel-body">
				<div class="form-group">
					<center>
						<span id="runtime" style="font-size:100px;"></span>
					<hr>
						<div id="start_stop" style="display:inline;">
							<button class="myButton_blue" onclick="start()">เริ่ม</button>
						</div>

						<div style="display:inline;" id="face-bt" >
							<button class="myButton_blue" ><img class="pic-load"  src="https://10.51.4.17/TSP58/se/application/views/OPPMS/1382361697_Streamline-78.png" /></button>
						</div>
						<div id="Defect" style="display:inline;">
							<button class="myButton" id="Defect_btn" type="submit" style="cursor:not-allowed;" disabled>BUG</button>
						</div>
						<div id="phase" style="display:inline;">
							<select id="select_phase" style="font-size: 100%;height: 49px;width:130px;"
									onchange="phs_pos(<?php echo $detail->pspt_id;?>)">
								<?php foreach($phase as $rowp){ ?>
									<option value="<?php echo $rowp->pphs_phs_id; ?>"><?php echo $rowp->phs_name; ?></option>
								<?php } ?>
							</select>
						</div>
						<div id="AFK" style="display:inline;">
							<button class="myButton" id="AFK_btn" type="submit" style="cursor:not-allowed;" disabled>AFK</button>
						</div>
						<br><br>

						<hr style="border:none;">
						<textarea id="time_log_comment" style="max-width:665px;width:100%;min-height:50px;height:50px;resize:none;" placeholder="ความคิดเห็น" onchange="updatedesctimelog()" disabled>-</textarea>
					</center>
				</div>
			</div>

		</div>
	</div>		

	<div class="col-md-4">
		<div class="panel panel-blue">
			<div class="panel-body">
				<div class="form-group">
					<fieldset class="da-form-inline">
					<legend style="border-bottom:1px solid #ccc;width: 100%;">เครื่องมือ PSP</legend>
					<br>
						<!-- button task -->
						<?php
							if($detail->pspt_id >= 4){
						?>
							<!--<div id ='task_planning_btn' style="display:inline;" >
								<button class="myButton" id="schedule_btn" >วางกำหนดการ</button>
								<button class="myButton" id="task_btn" >วางแผนงาน</button>
							</div>-->
						<?php } ?>
						<!-- end task -->
						<br><br>
							<div style="display:inline;">
								<button type = "button" id="button_uploads_file_program" class="myButton" onclick="uploads_file_program()">อัปโหลดไฟล์โปรแกรม</button>
							</div>
							
							<!-- Nutchapon ไม่ใช้แล้ว
							<div id ='loc_number' style="display:inline;">
								<button class="myButton" id = "loc_btn" onclick="Actual_Line_Of_Code(<?php echo $detail->pspt_id;?>)" >บันทึกบรรทัด</button>
							</div>
							-->
							<!--<div id ='Part_block' style="display:inline;">
								<button class="myButton" id = "Part_btn" >บันทึก Part</button>
							</div>-->
							<?php
								if($detail->pspt_id >= 4){
							?>
							<br><br>
							<legend style="border-bottom:1px solid #ccc;width: 100%;">กิจกรรม</legend>
							<br>
							<div id="task_submit" style="display:inline;">
								<select id="select_task_id"  style="font-size: 100%;height: 49px;width: 100%;" >
									<option val="0">ไม่มี</option>
								</select>
							</div>
					<?php } ?>
					<br><br>
					<!-- End Nutchapon-->
					<div id="Finish" style="display:inline; width: 100%">
						<button class="myButton_success" id="Finish_btn" type="submit">สิ้นสุดการจับเวลา</button>
					</div>
					</fieldset>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="Finish_modal" role="dialog" aria-labelledby="myModalLabel"  style="display: none;">
	<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h2 class="modal-title">ยืนยันการสิ้นสุด</h2>
				</div>
				<div class="modal-body">
				<ul><label style="color:red;">กดยืนยันเมื่อคุณมั่นใจว่าทำสิ่งเหล่านี้ครบแล้ว</label>
					<li><label>กดหยุดเวลาในเฟส Postmotem เรียบร้อยแล้ว</label></li>
					<li><label>อัพโหลดไฟล์ทั้งหมดเรียบร้อย และถูกต้องแล้ว</label></li>
				</ul>
				</div>
				<div class="modal-footer">
				<div class="col-md-2">
					<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
					</div>
					<div class="col-md-10">
						<button type="button" class="btn btn-success" id="btn-confirm-finish">ยืนยัน</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="col-md-12">
		<div class="panel panel-blue" >
				<div class="panel-heading">
					<div class="options pull-left">
						<ul class="nav nav-tabs"> 
							<li class="dropdown" id="i_tab"><a href="#tab_info" data-toggle="tab" ><b>รายละเอียด</b></a></li>
							<li class="dropdown"><a href="#tab_time" data-toggle="tab"><b>ตารางบันทึกเวลา</b></a></li>
							<li class="dropdown" id="d_tab"><a href="#tab_defect" data-toggle="tab"><b>ตารางข้อบกพร่อง</b></a></li>
						</ul>
					</div>
				</div>
			<div class="panel-body">
				<div class="tab-content">
					<div class="tab-pane" id="tab_info">
								<center>
									<table class="table table-bordered">
										<tr>
											<td>
												<span class="info_h">ชื่อ-นามสกุล :  <td><?php echo $this->session->userdata('UsName'); ?></td>
											
											</td>
											<td>
												<span class="info_h">วันที่สร้าง:  <td><?php echo abbreDate($detail->date_start); ?></td>
											</td>
										</tr>
										<tr>
											<td>
												<span class="info_h">ชื่อโปรเจค:   <td><?php echo $detail->pj_name; ?></td>
											</td>
											<td>
												<span class="info_h">ชื่อโปรแกรม:  <td><?php echo $detail->pg_name; ?></td>
											</td>
										</tr>
										<tr>
											<td>
												<span class="info_h">อาจารย์ผู้สอน:  <td> - </td>
											</td>
											<td>
												<span class="info_h">ภาษา:  <td>	<?php
																					foreach($language as $row){
																						echo $row->lang_name."  ";
																					}
																				?>
																		  </td>
											</td>
										</tr>
										<tr>
											<td>
												<span class="info_h">ชนิดของโปรแกรม:  <td colspan="3"><?php echo $detail->pspt_name; ?></td>
											</td>
										</tr>
									</table>
								</center>
							</div>
						<div class="tab-pane" id="tab_defect">
								<table class="table table-bordered m-n table-hover">
									<thead>
										<tr class="info">
											<th><center>ลำดับ</center></th>
											<th><center>ชนิดข้อบกพร่อง</center></th>
											<th><center>เฟสที่พบ</center></th>
											<th><center>เฟสที่แก้ไข</center></th>
											<th><center>เวลาที่แก้ไข</center></th>
											<th><center>อ้างอิง</center></th>
											<th><center>ดำเนินการ</center></th>
										</tr>
									</thead>
									<tbody id="table_defect">

									</tbody>
								</table>
							</div>
					<div class="tab-pane" id="tab_time">
						<table  class="table table-bordered m-n table-hover">
							<thead>
								<tr class="info">	
									<th><center>ลำดับ</center></th>
									<th><center>เฟส</center></th>
									<th><center>เวลาที่เริ่ม</center></th>
									<th><center>เวลาที่หยุด</center></th>
									<th><center>ถูกขัดจังหวะ</center></th>
									<th><center>เวลาจริงที่ใช้</center></th>
									<th><center>ความคิดเห็น</center></th>
								</tr>
							</thead>
						<tbody id="table_time_log">
							<?php
								$index = 1;
								foreach($timelog as $row){
							?>
							<tr>
								<td><center><?php echo $index; ?></center></td>
								<td><?php echo $row->phs_name; ?></td>
								<td><center><?php echo abbreDate($row->day_start)." ". $row->time_start; ?></center></td>
								<td><center><?php
									if($row->timl_status != 0){
										echo abbreDate($row->day_stop)." ". $row->time_stop;
									}else{
										echo "-";
									}
									?>
								</center>
								</td>
								<td>
									<center>
										<?php
											if($row->timl_status != 0){
												echo $row->afk_time;
											}else{
												echo "-";
											}
											?>
									</center>
								</td>
								<td>
								<center>
									<?php
										if($row->timl_status != 0){
											echo $row->delta_time;
										}else{
											echo "-";
										}
									?>
								</center>
								</td>
								<td><?php echo $row->timl_desc; ?></td>
							</tr>
								<?php
									$sum += $row->second;
									$index++;
									}
								?>
						</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!--End Content wrap-->

	<!-- Dialog uploadfile-->
	<div id="preview_file" style="display: none;">
	  <div class="fileprogram grid_1">
	    <span class="delete_file" data-dz-remove>X</span>
	    <div class="dz-preview dz-file-preview">
	      <div class="img_file"><center><img src="<?php echo base_url("dropzone/temp.png"); ?>" /></center></div>
	      <div class="fileprogress blue"></div>
	      <div class="dz-details">
	        <center><div class="dz-filename"><span data-dz-name>aaa.php</span></div></center>
	      </div>
	    </div>
	  </div>
	</div>
	
	<div id="modal_uploads_file_program" class="modal fade">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h2 class="modal-title">อัปโหลดไฟล์โปรแกรม</h2>
				</div>
				<div class="modal-body">
				<?php
					if($detail->pg_pg_id != 0 && isset($program_before->pg_name)){
				?>
					<div class="row">
						<div class="">
							<center>
							<strong>ไฟล์โปรแกรมก่อนหน้า</strong>
							</center>
						</div>
						<div class="">
							<center>
							<strong>ไฟล์โปรแกรม</strong>
							</center>
						</div>
					</div>
					<center>
						<div id="" class="uploads_file_programs2" style="background-color: #ececec;cursor: no-drop;">
					<?php foreach($file_programbefore as $row_programfile){ ?>
					
					  <div class="fileprogram grid_1">
					    <div class="dz-preview dz-file-preview">
					      <div class="img_file"><center><img src="<?php echo base_url("dropzone/temp.png"); ?>" /></center></div>
					      <div class="fileprogress blue"></div>
					      <div class="dz-details">
					        <center><div class="dz-filename"><span data-dz-name><?php echo $row_programfile->name; ?></span></div></center>
					      </div>
					    </div>
					  </div>
					
					<?php } ?>
			  </div>
						<!--<div id="uploads_file_program" class="uploads_file_programs2" style=""></div>-->
						<div id="uploads_file_program" class="uploads_file_programs2" style=""></div>
					</center>
					<br>
					<div class="col-md-12">
					<div class = "pull-right">
						<button id="calculate_programfile" class="<?php echo $this->config->item('cls_ok');?>  btn">คำนวณ</button>
					</div>
					</div>
					<br>
					<br>
					<br>
					<div class="col-md-12">
						<div class="panel panel-blue" >
							<div class="panel-heading">
								<div class="options pull-left">
									<ul class="nav nav-tabs"> 
										ตารางรายละเอียดโดยภาพรวมของโปรแกรม <?php echo $detail->pg_name; ?>
									</ul>
								</div>
							</div>
							<div class="panel-body">
									<table class="table table-bordered m-n table-hover">
										<thead>
											<tr class="info">
												<th><center>ภาษา (Language)</center></th>
												<th><center>จำนวนไฟล์ (Files)</center></th>
												<th><center>จำนวนบรรทัดของโค้ด (LOC)</center></th>
												<th><center>จำนวนบรรทัดว่างเปล่า (Blank)</center></th>
												<th><center>จำนวนบรรทัดหมายเหตุ (Comment)</center></th>
											</tr>
										</thead>
										<tbody id="detail_programfile">
											<tr>
												<td colspan="5"><center>ยังไม่ได้ประมวล</center></td>
											</tr>
										</tbody>
									</table>
							</div>
						</div>
						<div class="panel panel-blue" >
							<div class="panel-heading">
								<div class="options pull-left">
									<ul class="nav nav-tabs"> 
										ตารางเปรียบเทียบการเพิ่มเติม ปรับปรุงแก้ไข นำกลับมาใช้ใหม่ และการลบของจำนวนบรรทัด (LOC) ระหว่าง <?php echo $detail->pg_name; ?> และ <?php echo $program_before->pg_name; ?>
									</ul>
								</div>
							</div>
							<div id="diff_table">

							</div>
						</div>
					</div>
				<?php }else{ ?>
				<div id="uploads_file_program" class="uploads_file_programs" style="">

				</div>
					<!--<div id="uploads_file_program" class="uploads_file_programs" style="">

					</div>-->
					<br>
					

					<div class = "pull-right">
						<button id="calculate_programfile" class="<?php echo $this->config->item('cls_ok');?>  btn">คำนวณ</button>
					</div>
					<br>
					<br>
					
					<div class="col-md-12">
						<div class="panel panel-blue" >
							<div class="panel-heading">
								<div class="options pull-left">
									<ul class="nav nav-tabs"> 
										ตารางรายละเอียดโดยภาพรวมของโปรแกรม <?php echo $detail->pg_name; ?>
									</ul>
								</div>
							</div>
						
						
						<div>
							<table class="table table-bordered m-n table-hover">
								<thead>
									<tr class="info">
										<th><center>ภาษา (Language)</center></th>
										<th><center>จำนวนไฟล์ (Files)</center></th>
										<th><center>จำนวนบรรทัดของโค้ด (LOC)</center></th>
										<th><center>จำนวนบรรทัดว่างเปล่า (Blank)</center></th>
										<th><center>จำนวนบรรทัดหมายเหตุ (Comment)</center></th>
									</tr>
								</thead>
								<tbody id="detail_programfile">
									<tr>
										<td colspan="5"><center>ยังไม่ได้ประมวล</center></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				<?php } ?>
					</div>
					<div class="modal-footer">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End uploadfile -->

	<div class="modal fade" id="modal_create_AFK" role="dialog" aria-labelledby="myModalLabel"  style="display: none;">
		<div  class="modal-dialog">
			<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">เวลาที่ถูกขัดจังหวะ</h2>
					</div>
					<div class="modal-body form-horizontal row-border">
						<div class="form-group">
							<div class="col-md-12">
								<div class="form-group">
									&nbsp;
									<label class="col-md-3 control-label">ชั่วโมง:</label>  
										<input id="afk_hour" type="number" style="width:150px;"></input>
									&nbsp; &nbsp;
									<label>นาที:  </label>&nbsp; &nbsp;
										<input id="afk_min" type="number" style="width:150px;"></input>
								</div>
									<hr>
									<label class="col-md-3 control-label">ความคิดเห็น:</label>
									<textarea id="afk_desc" style="max-width:365px;width:100%;resize: none; height:100px;"></textarea>
							</div>
						</div>
					</div>
					<div class="modal-footer form-horizontal row-border">
					<div class="col-md-2">
					<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
					</div>
					<div class="col-md-10">
						<button type="button" class="btn btn-success" id="btn-save_afk">บันทึก</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Modal Create Defect-->

	<div class="modal fade" id="modal_start_defect_first" role="dialog" aria-labelledby="myModalLabel"  style="display: none;">
		<div  class="modal-dialog">
			<div class="modal-content">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">สร้างข้อบกพร่อง</h2>
					</div>
					<div class="modal-body form-horizontal row-border">
						<center><button class="myButton_blue" onclick="createdefect()" >เริ่มสร้างบัค</button></center>
					</div>
			</div>
		</div>
	</div><!-- End Create Defect -->

	<!-- Dialog Processing in Defect log -->
	<div class="modal fade" id="modal_process_defect"  role="dialog" aria-labelledby="myModalLabel" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">เริ่มแก้ไขข้อบกพร่อง</h2>
			</div>
			<div class="modal-body form-horizontal row-border">
				<center>
					<div id="show_time_defect" style="font-size:50px;display: inline;" >

					</div>

					<div id="sub_defect" style="display: inline;" >

					</div>
					<div id="start_stop_defect" style="display: inline;" >

					</div>
				</center>
			<hr>
			<div class="da-form-row">
			<center>
				<div id="desc_defect" >

				</div>
			</div>
			<div class="modal-footer form-horizontal row-border">
				<div id="success_defect">

				</div>
			</center>
				<div id="st" style="display: none"></div>
			</div>
			</div>
		</div>
	</div><!-- End Dialog -->

	<!-- Dialog Success Defect -->
	<div class="modal fade" id="modal_success_defect" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<form class="form-group" id="def_success">
					<div class="modal-header bg-info">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						<h2 class="modal-title">บันทึกรูปแบบข้อบกพร่อง</h2>
					</div>
					<div class = "modal-body form-horizontal row-border">
						<div class="form-group">
							<div class="col-md-8">
								<label class="col-md-4 control-label">Defect Type:</label>		
								<select id="select_defect_type" >
									<?php foreach($defecttype as $rowd){ ?>
										<option value="<?php echo $rowd->dft_id; ?>"><?php echo $rowd->dft_name; ?></option>
									<?php } ?>
								</select>	
							</div>
						</div>
						<div class="form-group">
							<div class="col-md-8">
								<label class="col-md-4 control-label">Inject:</label>		
								<select id="select_phase_inject" >
									<?php foreach($phase as $rowp){ ?>
										<option value="<?php echo $rowp->pphs_phs_id; ?>"><?php echo $rowp->phs_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<div class="col-md-8">
								<label class="col-md-4 control-label">Remove:</label>	
								<select id="select_phase_remove" >
									<?php foreach($phase as $rowp){ ?>
										<option value="<?php echo $rowp->pphs_phs_id; ?>"><?php echo $rowp->phs_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-group" id="defect_num_found">
							<div class="col-md-8">
								<label class="col-md-4 control-label">จำนวน Defect:  </label>		
								<input type="number" id="num_defect" name="defect_number"></input>	
							</div>
						</div>
					</div>	
					<div class="modal-footer form-horizontal row-border">
						<div class="pull-left">
							<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
						</div>
						<div class="pull-right">
							<button type="button" class="btn btn-success" id="btn-save_defect_success">บันทึก</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div><!-- End Dialog -->
	<!-- Relation LOC-->
	<!-- Dialog Count LOC -->
	<div id="modal_LOC" style="display: none;">
		<input type="button" class="da-button blue small added-part" value="เพิ่มไฟล์" style="cursor:pointer;">

		<form enctype="multipart/form-data" class="da-form upload-form">
			<div class="da-form-row">
				<div id="" style="display:inline;">
					<div class="da-form-col-8-8">
						<div class="file-append"><!-- เป็นส่วนเพิ่มไฟล์ -->
							<div class="evasion1">
								<input type="file" id="uploaded" name="cpp-file1" autofocus><span>จำนวนบรรทัด</span>
								<input type="text" name="line1" value="0" style="border:0px;background-color:lightgray;width:100px;text-align:center;border-radius:2px;" readonly/>
								<button style="border: 0; background: transparent; cursor:pointer;" class="eop-tooltip form-delete-upload" name="del1" data="ลบไฟล์นี้" field="1"><img src="<?php echo base_url();?>images/icons/color/cross.png"></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<br>
			<div class="da-form-row">
					<div id="file-totalsize">
						<div class="da-form-item"><label>จำนวนบรรทัดทั้งหมด</label><input type="text" class="total" value="0" style="border:0px;background-color:lightgray;width:100px;border-radius:2px;" readonly=""></div>
					</div>
			</div>
		</form>
	</div>
	<!-- End Dialog -->
		<div id="type-error" style="display:none;">
				กรุณาอัพไฟล์ชนิด <b style="color:red;">(*.cpp, *.c, *.hpp, *.h)</b> เท่านั้น
		</div>
		<div style="display:none;" id="zero-cpp-modal">
			กรุณาอัฟไฟล์เพื่อ<b style="color:red;">นับบรรทัด</b> และบันทึก หรือไม่อัพไฟล์ที่ไม่สามารถคำนวณเลขบรรทัดได้
		</div>
		<div style="display:none;" id="repeat-name-modal">
				ไม่สามารถ<b style="color:red;">นับบรรทัด</b>จากไฟล์ที่เคยถูกนับไปแล้วได้
		</div>
	<!--End Relation LOC-->
	<!-- PSP 0.1 Dialog-->
		<div id = "totalsizepsp01" style="display: none;">
			<form class="da-form">
				<div class="da-form-row ">
					<label>จำนวนบรรทัดโปรแกรม PSP 0</label>
					<div class="da-form-item medium">
						<input class = "totals" id="last_Program_loc" name="last_psp_name" type="text" disabled>
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดที่ลบ <span style="color:red">*</span></label>
					<div class="da-form-item medium">
						<input class = "totals" id="del_loc_total_size" name="last_psp_name" value = "0" type="text">
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดที่ปรับปรุง <span style="color:red">*</span></label>
					<div class="da-form-item medium">
						<input class = "totals" id="edit_loc_total_size" name="last_psp_name" value = "0" type="text">
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดที่เพิ่ม </label>
					<div class="da-form-item medium">
						<input class = "totals" id="add_loc_total_size" name="last_psp_name" value = "0" type="text" disabled>
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดที่เพิ่ม+ปรับปรุง </label>
					<div class="da-form-item medium">
						<input class = "totals" id="ae_loc_total_size" name="last_psp_name"  value = "0" type="text" disabled>
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดในโปรแกรมนี้ </label>
					<div class="da-form-item medium">
						<div class="da-form-col-1-8">
							<input  id="to_loc_psp"  class = "totals" name="last_psp_name" type="text" value = "0"  disabled>
						</div>
						<div class="da-form-col-1-8">
							<input type="button"  id="sum_loc_psp01" class="da-button gray hold-me" style="color:black;" value="เพิ่มไฟล์">
						</div>
					</div>
				</div>
				<div class="da-form-row ">
					<label>จำนวนบรรทัดที่ประยุกต์ใช้  <span style="color:red">*</span></label>
					<div class="da-form-item medium">
						<input class = "totals" id="reuse_loc_total_size" name="last_psp_name"  value = "0" type="text">
					</div>
				</div>
			</form>
		</div>
	<!-- End PSP 0.1 Dialog -->

	<!-- Parts Additions-->
		<div class = "modal fade" id = "Part_Addition_Actual">
			<div class = "modal-content">
				<div class="modal-header bg-info">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h2 class="modal-title" >Parts Additions Estimate</h2>
				</div>
			</div>
		</div>

		
<!-- task planning -->
	<!-- Dialog schedule -->
	<div id="modal_schedule" style="display: none;">
		<div class="row">
			<button id="AddSchedule" style="float:right;">เพิ่มกำหนดการ</button>
		</div>
		</br>
		</br>
		<form id="form_schedule">
		<div class="row">
			<table class="da-table ppms_table">
				<thead>
					<th>Week</th>
					<th>Date start</th>
					<th>Date stop</th>
					<th style="width: 15%;">Plan hour</th>
					<th style="width: 5%;"> </th>
				</thead>
				<tbody id="table_schedule">

				</tbody>
			</table>
		</div>
		</form>
	</div>
	<!-- End Dialog -->
	<!-- Dialog task -->
	<div id="modal_task" style="display: none;">
		<div class="row">
			<button id="AddTask" style="float:right;">เพิ่มงาน</button>
		</div>
		</br>
		</br>
		<form id="form_task">
		<div class="row">
			<table class="da-table ppms_table">
				<thead>
					<th style="width: 20%;">Phase</th>
					<th>Task</th>
					<th style="width: 15%;">Plan week</th>
					<th style="width: 15%;">Plan hour</th>
					<th style="width: 5%;"> </th>
				</thead>
				<tbody id="table_task">

				</tbody>
			</table>
		</div>
		</form>
	</div>
	<!-- End Dialog -->
<!-- task planning -->
<script>
	$(document).ready(function(){
			var th_month = new Array("ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
			var week = 1;
			var img_c = "";
			var date_start_arr = new Array();
			var date_stop_arr = new Array();
			date = new Date(<?php echo date("Y")+543; ?>,
							<?php echo date("m")-1 ?>,
							<?php echo date("d") ?>,
							<?php echo date("H") ?>,
							<?php echo date("i") ?>,
							<?php echo date("s") ?>,
							0);
			$(document).ready(function(){
				$('#Finish_btn').click(function(){
					$('#Finish_modal').modal();
				});
				$('#btn-confirm-finish').click(function(){
					console.log(1);
						window.location="<?php echo base_url();?>"+"/index.php/OPPMS/Program/EditStatusProgram/"+<?php echo $pg_id; ?>+"/3";
				});
			});

			$("#schedule_btn").click(function(){
				$("#table_schedule").html("");
				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/planning/GetScheduleById",
					type : "post",
					data : {
						pg_id : <?php echo $pg_id; ?>
					},
					dataType: "json",
					success : function(result){
						var data = result;
						$.each(data,function(index){
							var table_schedule = $("#table_schedule");
							var row = $("<tr>");
							table_schedule.append(row);
							row.append($("<td>").html(this.sch_week).css("text-align","center"));
							row.append($("<td>").html(this.day_start+" "+th_month[this.month_start-1]+" "+(parseInt(this.year_start) + 543)).css("text-align","center"));
							row.append($("<td>").html(this.day_stop+" "+th_month[this.month_stop-1]+" "+(parseInt(this.year_stop) + 543)).css("text-align","center"));
							row.append($("<td>").html(this.sch_ph).css("text-align","center"));
							row.append($("<td>").html("").addClass("not_move"));
							week = parseInt(this.sch_week)+1;
							date = new Date(parseInt(this.year_stop)+543,parseInt(this.month_stop)-1,parseInt(this.day_stop),0,0,0,0);
						});
					}
				});
				$("#modal_schedule").modal({
					resizable: false,
					modal: true,
					title:'วางกำหนดการ',
					width: 1200,
					height: 600,
					buttons:{
						"บันทึก" : function(){

								ph_arr = new Array();
								week_arr = new Array();
								$("input[name='ph[]']").each(function(){
									ph_arr.push($(this).val());
								});
								$(".sch_week").each(function(){
									week_arr.push($(this).text());
								});
								$.ajax({
									url : "<?php echo base_url(); ?>index.php/OPPMS/planning/InsertSchedule",
									type : "post",
									data : {
										pg_id : <?php echo $pg_id; ?>,
										pj_id : <?php echo $detail->pj_id; ?>,
										week : week_arr,
										ph : ph_arr,
										date_start : date_start_arr,
										date_stop : date_stop_arr
									},
									success : function(result){
										$("#modal_schedule").modal("close");
									}
								});
						}
					}
				});
			});
			$("#AddSchedule").click(function(){
				var table_schedule = $("#table_schedule");
				var row = $("<tr>");
				var ele_input = $("<input>").attr("name","ph[]");
				if($("#table_schedule").children().length != 0){
					var days = 1;
					date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
				}
				table_schedule.append(row);
				row.append($("<td class='sch_week'>").html(week).css("text-align","center"));
				row.append($("<td>").html(date.getDate()+" "+th_month[date.getMonth()]+" "+(date.getFullYear())).css("text-align","center"));
				date_start_arr.push((date.getFullYear()-543)+"-"+(date.getMonth()+1)+"-"+date.getDate());
				days = 7;
				date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
				row.append($("<td>").html(date.getDate()+" "+th_month[date.getMonth()]+" "+(date.getFullYear())).css("text-align","center"));
				date_stop_arr.push((date.getFullYear()-543)+"-"+(date.getMonth()+1)+"-"+date.getDate());
				row.append($("<td>").html(ele_input.css("width","70%")).append(" ชม.").css("width","15%"));
				if(img_c != ""){
					img_c.remove();
				}
				var img = $("<img>").attr("src","<?php echo base_url();?>/images/icons/color/cross.png").on("click",function(){
					var index_tr = $(this).parent().parent().parent().children().length - 2;
					var index_td = $(this).parent().parent().parent().children().eq(index_tr).children().length-1;
					var img = $(this);
					if(!$(this).parent().parent().parent().children().eq(index_tr).children().eq(index_td).hasClass("not_move")){
						$(this).prependTo($(this).parent().parent().parent().children().eq(index_tr).children().eq(index_td));
					}
					$(this).parent().parent().parent().children().eq(index_tr+1).remove();
					days = 8;
					date.setTime(date.getTime() - (days * 24 * 60 * 60 * 1000));
					week--;
					date_start_arr.pop();
					date_stop_arr.pop();
				});
				img_c = img;
				row.append($("<td>").html(img));
				week++;
			});
			// task
			var data_sch;
			$("#task_btn").click(function(){
				var table_task = $("#table_task");
				table_task.html("");

				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/planning/GetScheduleById",
					type : "post",
					data : {
						pg_id : <?php echo $pg_id; ?>
					},
					dataType: "json",
					success : function(result){
						data_sch = result;
					}
				});

				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/planning/GetTaskById",
					type : "post",
					data : {
						pg_id : <?php echo $pg_id; ?>
					},
					dataType : "json",
					success : function(result){
						$.each(result,function(){
							var row = $("<tr>");
							var phase = $("<td>").html(this.phs_name);
							var task_name = $("<td>").html(this.task_name);
							var task_week = $("<td>").html(this.task_week).css("text-align","center");
							var task_ph = $("<td>").html(this.task_ph).append(" ชม.").css("text-align","center");
							var tools = $("<td>").html("").addClass("not_move");
							row.append(phase).append(task_name).append(task_week).append(task_ph).append(tools);
							table_task.append(row);
						});
					},
					error : function(err){

					}
				});
				$("#modal_task").modal({
					resizable: false,
					modal: true,
					title:'วางกำหนดการ',
					width: 1200,
					height: 600,
					buttons:{
						"บันทึก" : function(){
							var task_phase_arr = Array();
							var task_name_arr = Array();
							var task_week_arr = Array();
							var task_sch_id = Array();
							var task_ph_arr = Array();
							$(".task_phase").each(function(){
								task_phase_arr.push($(this).val());
							});
							$(".task_name").each(function(){
								task_name_arr.push($(this).val());
							});
							$(".task_week").each(function(){
								task_week_arr.push($(this).children().filter(":selected").html());
								task_sch_id.push($(this).val());
							});
							$(".task_ph").each(function(){
								task_ph_arr.push($(this).val());
							});
							$.ajax({
								url : "<?php echo base_url(); ?>index.php/OPPMS/planning/InsertTask",
								type : "post",
								data:{
									pg_id : <?php echo $pg_id; ?>,
									pj_id : <?php echo $detail->pj_id; ?>,
									task_phase : task_phase_arr,
									task_name : task_name_arr,
									task_week : task_week_arr,
									task_sch_id : task_sch_id,
									task_ph : task_ph_arr
								},
								success : function(){
									<?php if($detail->pspt_id >= 4){ ?>
										GetTask();
									<?php } ?>
									$("#modal_task").modal("close");
								}
							});
						}
					}
				});
			});
			$("#AddTask").click(function(){
				var table_task = $("#table_task");
				var row = $("<tr>");
				var phase = JSON.parse('<?php echo json_encode($phase); ?>');
				var sl_ph = $("<select>").attr("class","task_phase").css("width","100%");
				$.each(phase,function(){
					var op = $("<option>").val(this.pphs_phs_id).text(this.phs_name);
					sl_ph.append(op);
				});
				var input_name_ele = $("<input>").attr("class","task_name").css("width","100%");
				var input_week_ele = $("<select>").attr("class","task_week").css("width","100%");
				$.each(data_sch,function(){
					var op_sch = $("<option>").val(this.sch_id).html(this.sch_week);
					input_week_ele.append(op_sch);
				});
				var input_plan_hour_ele = $("<input>").attr("class","task_ph").css("width","70%");
				table_task.append(row);
				row.append($("<td>").html(sl_ph).css("width","20%"));
				row.append($("<td>").html(input_name_ele));
				row.append($("<td>").html(input_week_ele));
				row.append($("<td>").html(input_plan_hour_ele).append(" ชม."));
				if(img_c != ""){
					img_c.remove();
				}
				var img = $("<img>").attr("src","<?php echo base_url();?>/images/icons/color/cross.png").on("click",function(){
					var index_tr = $(this).parent().parent().parent().children().length - 2;
					var index_td = $(this).parent().parent().parent().children().eq(index_tr).children().length-1;
					var img = $(this);
					if(!$(this).parent().parent().parent().children().eq(index_tr).children().eq(index_td).hasClass("not_move")){
						$(this).prependTo($(this).parent().parent().parent().children().eq(index_tr).children().eq(index_td));
					}
					$(this).parent().parent().parent().children().eq(index_tr+1).remove();
				});
				img_c = img;
				row.append($("<td>").html(img));
			});
	});
	<?php if($detail->pspt_id >= 4){ ?>
	function GetTask(){
		var phs_id = $("#select_phase").val();
		$.ajax({
			url : "<?php echo base_url(); ?>index.php/OPPMS/planning/GetTaskByIdAndPhs",
			type : "post",
			data : {
				pg_id : <?php echo $pg_id; ?>,
				phs_id : phs_id
			},
			dataType : "json",
			success : function(result){
				$("#select_task_id").children().each(function(){
					if($(this).hasClass("task_can_remove")){
						$(this).remove();
					};
				});
				$.each(result,function(){
					var op_task_s = $("<option>").val(this.task_id).html(this.task_name).addClass("task_can_remove");
					$("#select_task_id").append(op_task_s);
				});

			},
			error : function(err){

			}
		});
	}
	<?php } ?>

</script>
<!-- end task planning -->
<script>
	$(document).ready(function(){
		phs_pos(<?php echo $detail->pspt_id;?>);
	});
	//Nutchapon PSP0.1
	var totalSize = 0;
	var total_psp0=0;
	var index =1;
	var part_num = 1;
	var part_reuse_num = 1;
	$('#Finish').hide();
	$('#task_planning_btn').hide();
	$('#task_planning_btn').prop('disabled',true);
	$('#loc_number').hide();
	$('#loc_btn').prop('disabled',true);
	$('#Part_block').hide();
	$('#Part_btn').prop('disabled',true);
	<?php
		if($detail->pspt_id >= 4){
	?>
	//$('#schedule_btn').prop('disabled',true);
	//$('#task_btn').prop('disabled',true);
	<?php } ?>

		function phs_pos(pid){
			$('#Finish').hide();
			<?php if($detail->pspt_id >= 4){ ?>
			GetTask();
			<?php } ?>
			if($('#select_phase').val() == 1){
				if(pid == 4){
					$('#task_planning_btn').show();
				}else if(pid == 5){
					$('#task_planning_btn').show();
				}else if(pid == 6){
					$('#task_planning_btn').show();
				}
			}else{
				if(pid == 4){
					$('#task_planning_btn').hide();
				}else if(pid == 5){
					$('#task_planning_btn').hide();
				}else if(pid == 6){
					$('#task_planning_btn').hide();
				}
			}

			if($('#select_phase').val()==6){
				$('#Finish').show();
				$('#Finish_btn').prop('disabled',false);
				if(pid == 1){
					$('#loc_number').show();
					$('#loc_btn').prop('disabled',false);
				}
				else if(pid == 2){
					$('#loc_number').show();
					$('#loc_btn').prop('disabled',false);
				}
				else if(pid == 3){
					$('#loc_number').show();
					$('#Part_block').show();
					$('#loc_btn').prop('disabled',false);
				//	$('#Part_btn').prop('disabled',false);
				}else if(pid == 4){
					$('#loc_number').show();
					$('#Part_block').show();
					$('#loc_btn').prop('disabled',false);
				//	$('#Part_btn').prop('disabled',false);
				}else if(pid == 5){
					$('#loc_number').show();
					$('#Part_block').show();
					$('#loc_btn').prop('disabled',false);
				//	$('#Part_btn').prop('disabled',false);
				}else if(pid == 6){
					$('#loc_number').show();
					$('#Part_block').show();
					$('#loc_btn').prop('disabled',false);
				//	$('#Part_btn').prop('disabled',false);
				}
			}else{
				if(pid==1){
					$('#loc_number').hide();
				}
				else if(pid == 2){
					$('#loc_number').hide();
				}
				else if(pid == 3){
					$('#loc_number').hide();
					$('#Part_block').hide();
				}
				else if(pid == 4){
					$('#loc_number').hide();
					$('#Part_block').hide();
				}else if(pid == 5){
					$('#loc_number').hide();
					$('#Part_block').hide();
				}else if(pid == 6){
					$('#loc_number').hide();
					$('#Part_block').hide();
				}

			}
		}


		function Actual_Line_Of_Code(id){
			if(id == 1){
				Count_LOC();
				$('#Finish').show();
			}

			else if(id==2){
				$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/GetLOCTotalSize",
						type : "post",
						data : {
							pg_id : <?php echo $pg_id; ?>
						},
					   success : function(result){
					   $('#last_Program_loc').val(result);
						$("#totalsizepsp01").modal({
							resizable: false,
							modal: true,
							title:'Total Size PSP 0.1',
							width: 600,
							height:550,
							hide: 'fade',
							buttons: {
									"บันทึก" : function(){
										//alert( <?php echo $pg_id; ?>);
										$.ajax({

											url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOCTotalSize",
											type : "post",
											data : {
												pg_id : <?php echo $pg_id; ?>,
												reuse :	$('#reuse_loc_total_size').val(),
												add :	$('#add_loc_total_size').val(),
												edit : 	$('#edit_loc_total_size').val(),
												del :	$('#del_loc_total_size').val()
											},success : function(resulta){/*alert(resulta);*/}
										});
										$(this).modal("close");
									},
									"ยกเลิก" : function(){
										$(this).modal("close");

									}
							}
						});

						$('#Finish').fadeIn(3000);
					   }

					});

			}
			else if(id==3){
					$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/GetLOCTotalSize",
						type : "post",
						data : {
							pg_id : <?php echo $pg_id; ?>
						},
					   success : function(result){
					   //alert(result);
					   //console.log(result);
					   $('#last_Program_loc').val(result);
						$("#totalsizepsp01").modal({
							resizable: false,
							modal: true,
							title:'Total Size PSP 0.1',
							width: 800,
							height:800,
							hide: 'fade',
							buttons: {
									"บันทึก" : function(){
										$.ajax({

											url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOCTotalSize",
											type : "post",
											data : {
												pg_id : <?php echo $pg_id; ?>,
												reuse :	$('#reuse_loc_total_size').val(),
												addedit: $('#ae_loc_total_size').val(),
												add :	$('#add_loc_total_size').val(),
												edit : 	$('#edit_loc_total_size').val(),
												del :	$('#del_loc_total_size').val()

											}
										});
										$(this).modal("close");
									},
									"ยกเลิก" : function(){
										$(this).modal("close");

									}
							}
						});

						$('#Finish').fadeIn(3000);
					   }

					});
			}else if(id==4){

					$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/GetLOCTotalSize",
						type : "post",
						data : {
							pg_id : <?php echo $pg_id; ?>
						},
					   success : function(result){
					   //alert(result);
					   //console.log(result);
					   $('#last_Program_loc').val(result);
						$("#totalsizepsp01").modal({
							resizable: false,
							modal: true,
							title:'Total Size PSP 0.1',
							width: 800,
							height:800,
							hide: 'fade',
							buttons: {
									"บันทึก" : function(){
										$.ajax({

											url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOCTotalSize",
											type : "post",
											data : {
												pg_id : <?php echo $pg_id; ?>,
												reuse :	$('#reuse_loc_total_size').val(),
												addedit: $('#ae_loc_total_size').val(),
												add :	$('#add_loc_total_size').val(),
												edit : 	$('#edit_loc_total_size').val(),
												del :	$('#del_loc_total_size').val()

											}
										});
										$(this).modal("close");
									},
									"ยกเลิก" : function(){
										$(this).modal("close");

									}
							}
						});

						$('#Finish').fadeIn(3000);
					   }

					});
			}else if(id==5){

					$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/GetLOCTotalSize",
						type : "post",
						data : {
							pg_id : <?php echo $pg_id; ?>
						},
					   success : function(result){
					   //alert(result);
					   //console.log(result);
					   $('#last_Program_loc').val(result);
						$("#totalsizepsp01").modal({
							resizable: false,
							modal: true,
							title:'Total Size PSP 0.1',
							width: 800,
							height:800,
							hide: 'fade',
							buttons: {
									"บันทึก" : function(){
										$.ajax({

											url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOCTotalSize",
											type : "post",
											data : {
												pg_id : <?php echo $pg_id; ?>,
												reuse :	$('#reuse_loc_total_size').val(),
												addedit: $('#ae_loc_total_size').val(),
												add :	$('#add_loc_total_size').val(),
												edit : 	$('#edit_loc_total_size').val(),
												del :	$('#del_loc_total_size').val()

											}
										});
										$(this).modal("close");
									},
									"ยกเลิก" : function(){
										$(this).modal("close");

									}
							}
						});

						$('#Finish').fadeIn(3000);
					   }

					});
			}else if(id==6){

					$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/GetLOCTotalSize",
						type : "post",
						data : {
							pg_id : <?php echo $pg_id; ?>
						},
					   success : function(result){
					   //alert(result);
					   //console.log(result);
					   $('#last_Program_loc').val(result);
						$("#totalsizepsp01").modal({
							resizable: false,
							modal: true,
							title:'Total Size PSP 0.1',
							width: 800,
							height:800,
							hide: 'fade',
							buttons: {
									"บันทึก" : function(){
										$.ajax({

											url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOCTotalSize",
											type : "post",
											data : {
												pg_id : <?php echo $pg_id; ?>,
												reuse :	$('#reuse_loc_total_size').val(),
												addedit: $('#ae_loc_total_size').val(),
												add :	$('#add_loc_total_size').val(),
												edit : 	$('#edit_loc_total_size').val(),
												del :	$('#del_loc_total_size').val()

											}
										});
										$(this).modal("close");
									},
									"ยกเลิก" : function(){
										$(this).modal("close");

									}
							}
						});

						$('#Finish').fadeIn(3000);
					   }

					});
			}

		}//end function Actual_Line_Of_Code
		
		function Calculate_Size_Total(){
				var a = parseInt($('#to_loc_psp').val()) - parseInt($('#last_Program_loc').val())
					+ parseInt($('#del_loc_total_size').val()) - parseInt($('#reuse_loc_total_size').val());
							var b = a + parseInt($('#edit_loc_total_size').val());
							$('#add_loc_total_size').val(a);
							$('#ae_loc_total_size').val(b);
		}//ENd
	 	function DeletePart(index){
			$(".row_part_"+index).remove();
			part_num--;
		}//Delete Parts Addition Actual
		function DeletePartReuse(index){
			$(".row_part_reuse_"+index).remove();
			part_reuse_num--;
		}
		function AddActualPartCal(){
			$("#local_addition").append("<div class='row_part_"+part_num+"'><br><div class='da-form-col-2-8'><input  type='text' class='name_actual_add'></div>"+"<div class='da-form-col-2-8'><input type='text' class ='item_actual_add' value='0' ></div>"+"<div class='da-form-col-2-8'><input type='text' class ='size_actual_add' value='0'><input type='hidden' class ='part_psp_id_add' value = '<?php echo $psp->psp_id;?>'></div>"+"<img src='<?php echo base_url();?>/images/icons/color/cross.png' onclick='DeletePart("+part_num+")'><br><div class='clear'></div>");
			part_num++;

		}
		function AddActualReusedCal(){
			$("#re_addition").append("<div class='row_part_reuse_"+part_reuse_num+"'><br><div class='da-form-col-2-8'><input  type='text'  class='resuse_actual_add'></div>"+"<div class='da-form-col-2-8'><input type='text'  class='size_resuse_actual_add' value='0'><input type='hidden' class ='reused_psp_id_add' value = '<?php echo $psp->psp_id;?>'></div>"+"<img src='<?php echo base_url();?>/images/icons/color/cross.png' onclick='DeletePartReuse("+part_reuse_num+")'><br><div class='clear'></div>");
			part_reuse_num++;

		}
		$(document).ready(function(){
			/* $('#def_success').validate({
				rules:{
					defect_number:{
							required: true,
							number: true,
							min: 1,
							digits: true
					}
				}
			}); */
			$('#sum_loc_psp01').click(function(){
				Count_LOC();
			});
			$('.totals').blur(function(){
				Calculate_Size_Total();
			});
			$("#add_addition").click(function(){
				AddActualPartCal();
			});
			$('#reused_addition').click(function(){
				AddActualReusedCal();
			});
		});
//end Nutchapon
</script>

<?php
	
	if($timelog==NULL){
		$sum = 0;
	}
	else if(end($timelog)->timl_status == 0 && $timelog != NULL ){
		$sum += time() - strtotime(end($timelog)->timl_start);
	}
	
?>
<script>
$("#face-bt").hide();
console.log("SUM :: "+"<?php echo $sum; ?>"+"  Minute");
var time_log_obj = new Stopwatch(<?php echo $sum; ?>,"runtime");

var timl_id = 0;
var timl_start = 0;
var timl_interp = 0;
var start_btn = '<button class="myButton_blue" onclick="start()" style="height:49px;">เริ่ม</button>';
var stop_btn = '<button id="Stop_btn" class="myButton_danger" onclick="stop()" style="height:49px;" >หยุด</button>';
manage_defect.GenTableDefect();
$(".tools").each(function(row){
	if(manage_defect.array_defect[row].status == "Yes"){
		$(".tools").eq(row).html("เสร็จสิ้น");
	}else{
		$(".tools").eq(row).html("ยังไม่พร้อมใช้งาน");
	}
});
<?php
	if($timelog==NULL){
		
		echo "$('#start_stop').html(start_btn);";
		echo "$('#Defect_btn').prop('disabled',true);";
		echo "$('#Defect_btn').css('cursor','pointer');";
		echo "$('#select_phase').prop('disabled',false);";
		
		//echo "$('#schedule_btn').prop('disabled',false);";
		//echo "$('#task_btn').prop('disabled',false);";
	
		echo "$('#AFK_btn').prop('disabled',true);";
		echo "$('#AFK_btn').css('cursor','pointer');";
		echo "$('#time_log_comment').prop('disabled',true);";
		echo "strdesc = '-';";
		echo "$('#time_log_comment').val(strdesc);";

?>
	$(".tools").each(function(row){
			if(manage_defect.array_defect[row].status == "Yes"){
				$(".tools").eq(row).html("เสร็จสิ้น");
			}else{
				$(".tools").eq(row).html("<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+row+")'>ต่อ</button>");
			}
		});
<?php 
	}
	else if(end($timelog)->timl_status == 0 && $timelog != NULL){
		echo "time_log_obj.RunTime();";
		echo "timl_id = ".end($timelog)->timl_id.";";
		echo "timl_start = '".end($timelog)->timl_start."';";
		echo "timl_interp = '".end($timelog)->afk_second."';";
		echo "$('#start_stop').html(stop_btn);";
		echo "$('#Defect_btn').prop('disabled',false);";
		echo "$('#Defect_btn').css('cursor','pointer');";
		echo "$('#select_phase').prop('disabled',true);";
		echo "$('#select_phase').css('background-color','#D4D4D4');";
		//echo "$('#schedule_btn').prop('disabled',false);";
		//echo "$('#task_btn').prop('disabled',false);";
		echo "$('#select_phase').css('cursor','not-allowed');";
		echo "$('#AFK_btn').prop('disabled',false);";
		echo "$('#AFK_btn').css('cursor','pointer');";
		echo "$('#time_log_comment').prop('disabled',false);";
		echo "strdesc = ".json_encode(end($timelog)->timl_desc).";";
		echo "$('#time_log_comment').val(strdesc);";
?>
		
		
		$(".tools").each(function(row){
			if(manage_defect.array_defect[row].status == "Yes"){
				$(".tools").eq(row).html("เสร็จสิ้น");
			}else{
				$(".tools").eq(row).html("<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+row+")'>ต่อ</button>");
			}
		});
<?php
	}
?>
<?php
	$sum2 = 0;
	if($currentdefect==NULL){
		$sum2 = 0;
	}
	else if($currentdefect != NULL){
		$sum2 += time()-strtotime($currentdefect->dfh_start);
		
		echo "manage_defect.array_defect[manage_defect.GetIndexByDefectId(".$currentdefect->dfl_id.")].time_obj.SetTime(".$sum2."+manage_defect.array_defect[manage_defect.GetIndexByDefectId(".$currentdefect->dfl_id.")].time_obj.obj_time.GetTimerSec());";
		echo "continuedefect(manage_defect.GetIndexByDefectId(".$currentdefect->dfl_id."));";
		echo "startdefectnoajax(manage_defect.GetIndexByDefectId(".$currentdefect->dfl_id."),".$currentdefect->dfh_id.");";

	}
?>
// Start Stop Pakkaphon
function start(){
	phase_id = $("#select_phase").val();
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/Stopwatch/StartTimelog",
		type: "post",
		data: {
			pg_id : <?php echo $pg_id; ?>,
			phs_id : phase_id
		},
		success : function(result){
			$("#face-bt").hide();
			var obj = JSON.parse(result);
			timl_id = obj.timl_id;
			time_log_obj.RunTime();
			<?php if($detail->pspt_id == 4){ ?>
				//$('#schedule_btn').prop('disabled',false);
				//$('#task_btn').prop('disabled',false);
			<?php } ?>
			<?php if($detail->pspt_id == 5){ ?>
				//$('#schedule_btn').prop('disabled',false);
				//$('#task_btn').prop('disabled',false);
			<?php } ?>
			$('#Defect_btn').prop('disabled',false);
			$('#Defect_btn').css('cursor','pointer');
			$('#select_phase').prop('disabled',true);
			$('#select_phase').css('background-color','#D4D4D4');
			$('#select_phase').css('cursor','not-allowed');
			$('#AFK_btn').prop('disabled',false);
			$('#AFK_btn').css('cursor','pointer');
			$('#time_log_comment').prop('disabled',false);
			$('#start_stop').html(stop_btn);
			$("#start_stop").show();
			var num = $("#table_time_log tr").length + 1;
			var phase_name = $('#select_phase').find(":selected").text();
			timl_start = obj.timl_start;
			$("#table_time_log").append(
				"<tr>"+
					"<td><center>"+num+"</center></td>"+
					"<td>"+phase_name+"</td>"+
					"<td><center>"+obj.now_date+" "+obj.now_time+"</center></td>"+
					"<td><center>"+"-"+"</center></td>"+
					"<td><center>"+"-"+"</center></td>"+
					"<td><center>"+"-"+"</center></td>"+
					"<td>"+"-"+"</td>"+
				"</tr>"
			);
			$(".tools").each(function(row){
				if(manage_defect.array_defect[row].status == "Yes"){
				$(".tools").eq(row).html("เสร็จสิ้น");
				}else{
					$(".tools").eq(row).html("<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+row+")'>ต่อ</button>");
				}
			});
		},
		beforeSend: function(){
			$("#start_stop").hide();
			$("#face-bt").show();

		},
		error : function(err){
			console.log(err.abort());
		}
	});
}
function stop(){
	$('#start_stop').html(start_btn);
	var task_id = 0;
	<?php if($detail->pspt_id >= 4){ ?>
		task_id = $("#select_task_id").val();
	<?php } ?>
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/Stopwatch/StopTimelog",
		type: "post",
		data: {
			pg_id : <?php echo $pg_id; ?>,
			timl_id : timl_id,
			timl_start: timl_start,
			timl_interp: timl_interp,
			task_id : task_id
		},
		success : function(result){
			time_log_obj.StopRunTime();
			$('#Defect_btn').prop('disabled',true);
			$('#Defect_btn').css('cursor','not-allowed');
			$('#select_phase').prop('disabled',false);
			$('#select_phase').css('background-color','#FFFFFF');
			$('#select_phase').css('cursor','pointer');
			<?php if($detail->pspt_id >= 4){ ?>
			//$('#task_btn').prop('disabled',true);
			//$('#schedule_btn').prop('disabled',true);
			<?php } ?>
			$('#AFK_btn').prop('disabled',true);
			$('#AFK_btn').css('cursor','not-allowed');
			 
			var obj = JSON.parse(result);
			
			$("#table_time_log tr").last().children().eq(3).html("<center>"+obj.now_date+" "+obj.now_time+"</center>");
			$("#table_time_log tr").last().children().eq(4).html("<center>"+obj.AFK+"</center>");
			$("#table_time_log tr").last().children().eq(5).html("<center>"+obj.delta_time+"</center>");
			$("#table_time_log tr").last().children().eq(6).html($('#time_log_comment').val()); 
			$('#time_log_comment').prop('disabled',true);
			timl_interp = 0;
			$('#time_log_comment').val("-");
			$(".tools").each(function(row){
				if(manage_defect.array_defect[row].status == "Yes"){
					$(".tools").eq(row).html("เสร็จสิ้น");
				}else if(manage_defect.array_defect[row].status == "No"){
					$(".tools").eq(row).html("ยังไม่พร้อมใช้งาน");
				}
			});
			$("#modal_process_defect").modal('hide');
		},
		error : function(err){
			console.log(err.abort());
		}
	});
}
function createdefect(){
	$("#modal_start_defect_first").modal('toggle');
	var json_data_defect = 0;
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/CreateDefect",
		type : "post",
		data : {
			pg_id : <?php echo $pg_id; ?>,
			timl_id : timl_id,
			dfl_dfl_id : 0
		},
		success : function(result){
			json_data_defect = JSON.parse(result);
			var temp = manage_defect.insertDefect(json_data_defect.dfl_id,"-","-","-",0,0,"No","-");
			$("#start_stop_defect").html(manage_defect.GenButtonStartDefect(temp));
			$("#show_time_defect").html(manage_defect.GenTimeShow(temp));
			$("#sub_defect").html(manage_defect.GenButtonSubDefect(temp));
			$("#desc_defect").html(manage_defect.GenDescDefect(temp));
			$("#success_defect").html(manage_defect.GenButtonSuccessDefect(temp));
			manage_defect.GenLastRecordDefect();
			$("#modal_process_defect").modal();
		},
		error : function(err){
			console.log(err.abort);
		}
	});

}

function continuedefect(index){
	var temp_btn = "";
	if(manage_defect.GetStatusManageDefect()){
		temp_btn = manage_defect.GenButtonStartDefect(index);
	}else{
		temp_btn = manage_defect.GenButtonStopDefect(index);
	}
	$("#start_stop_defect").html(temp_btn);
	$("#show_time_defect").html(manage_defect.GenTimeShow(index));
	$("#sub_defect").html(manage_defect.GenButtonSubDefect(index));
	$("#desc_defect").html(manage_defect.GenDescDefect(index));
	$("#success_defect").html(manage_defect.GenButtonSuccessDefect(index));
	$("#modal_process_defect").modal();
	/* $("#modal_process_defect").dialog({
		title : "Defect "+(index+1),
		resizable : false,
		width: 400,
		height: 465,
		show: 'fade',
		beforeClose: function(){
			if($("#st").text() == "Y"){
				return true;
			}else if($("#st").text() == "X"){
				$.jGrowl("กรุณาหยุดเวลาข้อผิดพลาด", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
				return false;
			}
		}
	}); */
}
function subdefect(n){
	var json_data_defect = 0;
	var dfl_id = manage_defect.array_defect[n].id;
	var ref = manage_defect.array_defect[n].index;
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/CreateDefect",
		type : "post",
		data : {
			pg_id : <?php echo $pg_id; ?>,
			timl_id : timl_id,
			dfl_dfl_id : dfl_id
		},
		success : function(result){
			json_data_defect = JSON.parse(result);
			var temp = manage_defect.insertDefect(json_data_defect.dfl_id,"-","-","-",0,dfl_id,"No","-");
			stopdefect(n);
			manage_defect.GenLastRecordDefect();
		},
		error : function(err){
			console.log(err.abort);
		}
	});
}

function startdefect(n){
	var id = manage_defect.GetIdDefect(n);
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/StartDefect",
		type : "post",
		data : {
			dfl_id :  id
		},
		success : function(result){
			var json_dfh = JSON.parse(result);
			manage_defect.SetDfhId(json_dfh.dfh_id);
			var str = manage_defect.Start(n);
			$("#st").html("X");
			$("#start_stop_defect").html(str);
			$("#success_defect").children().eq(0).attr("onclick","");
			$('#Defect_btn').prop('disabled',true);
			$("#Stop_btn").prop('disabled',true);
			$("#success_defect button").prop("disabled",true);
			$(".tools").each(function(row){
				if(row != n && (manage_defect.array_defect[row].status == "No")){
					$(".tools").eq(row).html("-");
				}
			});
		},
		error : function(){

		}
	});
}
function startdefectnoajax(n,id){
	var str = manage_defect.Start(n);
	manage_defect.SetDfhId(id);
	$("#st").html("X");
	$("#start_stop_defect").html(str);
	$("#success_defect").children().eq(0).attr("onclick","");
	$('#Defect_btn').prop('disabled',true);
	$("#Stop_btn").prop('disabled',true);
	$("#success_defect button").prop("disabled",true);
	$(".tools").each(function(row){
		if(row != n && (manage_defect.array_defect[row].status == "No")){
			$(".tools").eq(row).html("-");
		}
	});
}

function stopdefect(n){
	var id = manage_defect.GetDfhId();
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/StopDefect",
		type : "post",
		data : {
			dfh_id :  id
		},
		success : function(result){
			var str = manage_defect.Stop(n);
			$("#st").html("Y");
			$("#start_stop_defect").html(str);
			$("#fix_time_"+n).html(manage_defect.array_defect[n].time_obj.obj_time.GetTextHTML());
			$("#success_defect").children().eq(0).attr("onclick","successdefect("+n+")");
			$('#Defect_btn').prop('disabled',false);
			$("#Stop_btn").prop('disabled',false);
			$("#success_defect button").prop("disabled",false);
			$(".tools").each(function(row){
				if(row != n && (manage_defect.array_defect[row].status == "No")){
					$(".tools").eq(row).html("<button class='continue' style='width:100%;cursor:pointer;' onclick='continuedefect("+row+")'>ต่อ</button>");
				}
			});
		},
		error : function(){

		}
	});
}
function notics_error(){
new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลผิดพลาด',
		type: 'error',
		icon: 'ti ti-close',
		styling: 'fontawesome'
	}); 
}
function notics_succuess_save(){
	////console.log("success");
	 new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลเสร็จสมบูรณ์',
		type: 'success',
		icon: 'ti ti-check',
		styling: 'fontawesome'
	}); 
}
function successdefect(index){
	/* $("#modal_process_defect").modal("hide");

		 */
	$("#modal_success_defect").modal();
	$("#btn-save_defect_success").click(function() {
		
				var id = manage_defect.array_defect[index].id;
				var dft_id = $("#select_defect_type").val();
				var inj_id = $("#select_phase_inject").val();
				var rem_id = $("#select_phase_remove").val();
				var num_def = $("#num_defect").val();
			if(id != '' && dft_id != '' && inj_id != '' && rem_id != '' && num_def != ''){	
				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/SuccessDefect",
					type : "post",
					data : {
						dfl_id :  id,
						dfl_dft_id : dft_id,
						dfl_num_def : num_def,
						dfl_inject_phs_id : inj_id,
						dfl_remove_phs_id : rem_id
					},
					success : function(result){
							/* $('#modal_success_defect').validate({
								rules: {
									defect_number: {
										required: true,
										number: true,
										min: 1,
										digits: true
									}
								}
							}); */
						$("#defect_type_"+index).html($('#select_defect_type').find(":selected").text());
						$("#inject_"+index).html($('#select_phase_inject').find(":selected").text());
						$("#remove_"+index).html($('#select_phase_remove').find(":selected").text());
						$(".tools").eq(index).html("เสร็จสิ้น");
						manage_defect.array_defect[index].status = "Yes";
						notics_succuess_save();
						$("#modal_success_defect").modal("hide");
						$("#modal_process_defect").modal("hide");
					},
					error : function(){

					}
				});
			}
			else{
				alert("Input all data.");
			}
	});
	/* buttons : {
			"บันทึก" : function(){
				if($('#def_success').valid()){
				var id = manage_defect.array_defect[index].id;
				var dft_id = $("#select_defect_type").val();
				var inj_id = $("#select_phase_inject").val();
				var rem_id = $("#select_phase_remove").val();
				var num_def = $("#num_defect").val();
				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/SuccessDefect",
					type : "post",
					data : {
						dfl_id :  id,
						dfl_dft_id : dft_id,
						dfl_num_def : num_def,
						dfl_inject_phs_id : inj_id,
						dfl_remove_phs_id : rem_id
					},
					success : function(result){
							/* $('#modal_success_defect').validate({
								rules: {
									defect_number: {
										required: true,
										number: true,
										min: 1,
										digits: true
									}
								}
							}); 
						$("#defect_type_"+index).html($('#select_defect_type').find(":selected").text());
						$("#inject_"+index).html($('#select_phase_inject').find(":selected").text());
						$("#remove_"+index).html($('#select_phase_remove').find(":selected").text());
						$(".tools").eq(index).html("เสร็จสิ้น");
						manage_defect.array_defect[index].status = "Yes";
						$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
						$("#modal_success_defect").modal('toggle');
					},
					error : function(){

					}
				});
			}
			},
			"ยกเลิก" : function(){
				$(this).modal('hide');
			}
		} */
}
function updatedescdefect(n){
	var desc = $("#defect_desc_"+n).val();
	manage_defect.array_defect[n].desc = desc;
	var id = manage_defect.array_defect[n].id;
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/UpdateDefectDesc",
		type : "post",
		data : {
			dfl_id :  id,
			dfl_desc : desc
		}
	});
}
function updatedesctimelog(){
	$.ajax({
		url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/UpdateDescTimelog",
		type : "post",
		data : {
			timl_id :  timl_id,
			timl_desc : $("#time_log_comment").val()
		}
	});
}
$("#Defect_btn").click(function(){
	$("#modal_start_defect_first").modal();
});

$("#AFK_btn").click(function(){
	$("#modal_create_AFK").modal();
});
$("#btn-save_afk").click(function(){
	if($("#afk_hour").val() != '' && $("#afk_min").val() !=''){
	$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/InsertInterrupt",
					type: "post",
					data: {
						titp_seq : 0,
						hour : $("#afk_hour").val(),
						min : $("#afk_min").val(),
						titp_desc : $("#afk_desc").val(),
						titp_timl_id : timl_id,
						timl_start : timl_start
					},
					dataType : "json",
					success : function(result){
						if(result.status){
							timl_interp += $("#afk_hour").val() * 3600;
							timl_interp += $("#afk_min").val() * 60;
							console.log("AFK"+timl_interp);
							notics_succuess_save();
						}else{
							notics_error();
						}
					},
					error : function(){
						notics_error();
					}
				});
				$("#modal_create_AFK").modal('toggle');
				$("#afk_hour").val('');
				$("#afk_min").val('');
				$("#afk_desc").html(" ");
				/* $(".da-form").reset(); */
			}
		else{
			alert("Input atlest hour and minute(s) that you've been afk.");
		}
});
/* {
			"บันทึก": function(){
				$.ajax({
					url : "<?php echo base_url(); ?>index.php/OPPMS/stopwatch/InsertInterrupt",
					type: "post",
					data: {
						titp_seq : 0,
						hour : $("#afk_hour").val(),
						min : $("#afk_min").val(),
						titp_desc : $("#afk_desc").val(),
						titp_timl_id : timl_id,
						timl_start : timl_start
					},
					dataType : "json",
					success : function(result){
						if(result.status){
							timl_interp += $("#afk_hour").val() * 3600;
							timl_interp += $("#afk_min").val() * 60;
							console.log("AFK"+timl_interp);
							$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
						}else{
							$.jGrowl("เวลามากเกินไป", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
						}
					},
					error : function(err){
						console.log(err.abort());
					}
				});
				$(this).dialog("close");
				$("#afk_hour").val('');
				$("#afk_min").val('');
				$("#afk_desc").html(" ");
				$(".da-form").reset();
			},
			"ยกเลิก" : function(){
				$(this).dialog("close");
				$("#afk_hour").val('');
				$("#afk_min").val('');
				$("#afk_desc").html(" ");
				$(".da-form").reset();
			}
		} */

</script>


<!-- <script>	/* อัพโหลดไฟล์ by max 30/07/2557 =>Modified By Anupun 26/10/2558 เดะค่อยทำต่อ*/
function Count_LOC(){
	$("#modal_LOC").modal({
		title : "นับบรรทัด",
		resizable : false,
		modal: true,
		hide: 'fade',
		width: 640,
		buttons:{
			"บันทึก": function(){

				var x = $(":input.total").val();
				if( x == 0 || x == "0" ) {
					$("#zero-cpp-modal").modal({
						closeOnEscape: false,
						width: '400px',
						autoOpen: false,
						resizable:false,
						title:"หมายเหตุ",
						modal:true,
						buttons: {
							"ปิด" :
								function() {
									$( this ).modal( "close" );
								}
						}
					});
					$("#zero-cpp-modal").modal("open");
				}
				else{
					//alert(totalSize);
					$.ajax({
						url : "<?php echo base_url(); ?>index.php/OPPMS/estimate/EditLOC",
						type : "post",
						data : {
							total_size :  totalSize,
							pg_id : <?php echo $pg_id; ?>
						}

					});
					//alert(totalSize);
					$('#Finish_btn').prop('disabled',false);//enable
					$(this).modal("close");
				//window.location="<?php echo base_url();?>"+"/index.php/OPPMS/program/EditStatusProgram/"+<?php echo $pg_id; ?>+"/3";
				//alert(totalSize);
				}
			},
			"ยกเลิก" : function(){
				$(this).modal("close");
			}
		}
	});
}
	/* นับบรรทัด >----------------------- */
	var easyAjax = function( filename ) {
		var formData = new FormData($('form.upload-form')[0]);
		var isPerfectUpload = true;	/* เป็นตัวแปรที่จะตรวจสอบว่านับบรรทัดได้หรือไม่ : true = นับได้ : false = นับไม่ได้ :*/
		var numberRepeater = 0;

		/* เช็คชื่อซ้ำ >------------------------------------ */
		$.each($('form.upload-form')[0], function( index, vals ) {

			var tempName = $(":input[name='cpp-file"+(index+1)+"']").val();
			if ( tempName !== undefined && tempName != "") {
				if (tempName == filename)
					numberRepeater++;
			}
		})

		if( numberRepeater >= 2 ) {
			isPerfectUpload = false;
			$("#repeat-name-modal").modal({
				modal:true,
				title:"แจ้งเตือน",
				buttons:[{
					text:"ปิด",
					id:"repeater-close",
					click:function( event ) {
						$(this).modal("close");
					},
				}],

			});
		}
		/* -------------------------------------------------< เช็คชื่อซ้ำ */

		if( isPerfectUpload ) {
			$.ajax({
				url:"<?php echo base_url();?>index.php/OPPMS/test/linecode/calLOC/",
				type: 'POST',
				success: function( arrayOfResult ) {
					var result = $(":input[name='line[]']").toArray();
				    totalSize = 0;
					$.each(arrayOfResult, function( a,b ) {
						$(":input[name='line"+(a+1)+"']").val(b);
						totalSize+=b;
					})
					total_psp0=$(":input.total").val(totalSize);
					total_psp0=$('#to_loc_psp').val(totalSize);
					Calculate_Size_Total();
				},
				data: formData,
				dataType: "JSON",
				cache: false,
				contentType: false,
				processData: false
			});
		}
		return false;
	};
	/* ---------------------------------< นับบรรทัด */

	var i = 2;

	/* อัพโหลด และตรวจสอบ ไฟล์ */
	$(document).on("change", ":input#uploaded", function( event ) {
		var ext = $(this).val().split('.').pop().toLowerCase();
		var name = $(this).val();
		if($.inArray(ext, ['c','h','hpp','cpp','html','php']) == -1) {
			$("#type-error").modal({
				closeOnEscape: false,
				width: '400px',
				autoOpen: false,
				resizable:false,
				title:"หมายเหตุ",
				modal:true,
				buttons: [ {
									text: "ปิด",
									click: function( ) {
										$( this ).modal( "close" );
										$(".ui-modal-titlebar-close").css('visibility','visible');
									},
								}
							],
			});
			$(".ui-modal-titlebar-close").css('visibility','hidden');
			$("#type-error").modal("open");
			$(this).val('');
			return false;
		}
		else {
			easyAjax(name);	// Perfect Loc counter
		}
	});

	/* เพิ่มช่องในการอัพไฟล์เพื่อนับบรรทัดทีละ หลายๆ ไฟล์ */
	$(document).on("click", "input.added-part[type='button']'", function( event ) {
		$("div.file-append").append('<div class="evasion'+i+'">'
		+'<input type="file" id="uploaded" name="cpp-file'+i+'">'
		+'<span>จำนวนบรรทัด </span><input type="text" name="line'+i+'" value="0" style="border:0px;background-color:lightgray;width:100px;text-align:center;border-radius:2px;" readonly/>'
		+' <button style="border: 0;  background: transparent; cursor:pointer;" class="eop-tooltip form-delete-upload" name="del'+i+'" data="ลบไฟล์นี้" field="'+i+'">'
		+'<img src="<?php echo base_url();?>images/icons/color/cross.png"></button></div>');
		i++;
	});

	/* ลบไฟล์ที่จะนับบรรทัด */
	$(document).on("click", ".form-delete-upload", function( event ) {
		var currentClick = $(this).attr("field");
		var result = $(":input[name='line"+currentClick+"']").val();
	 	totalSize = $(":input.total").val();
		totalSize = totalSize - result;
		$(":input.total").val(totalSize);

		var reset = 0;
		$(":input[name='line"+currentClick+"']").val(reset);
		$(":input[name='cpp-file"+currentClick+"']").val('');

		$("div.evasion"+currentClick).hide();
		return false;
	});
	//ปุ่มเสร็จสิ้นการทำงานอันใหม่
	$(document).ready(function(){
		$('#Finish_btn').click(function(){
			console.log(1);
				window.location="<?php echo base_url();?>"+"/index.php/OPPMS/program/EditStatusProgram/"+<?php echo $pg_id; ?>+"/3";
		});
	});
	//จบปุ่มเส็จ

	$('#Defect_btn').click(function(){
		$( '#da-ex-tabs' ).tabs();
		$( '#da-ex-tabs' ).tabs({ selected: 2});
	});

</script> -->



<!-- คำนวณไฟล์โปรแกรม -->
<script>
	$(document).ready(function(){
		$("#calculate_programfile").click(function(){
			$.ajax({
				url : "<?php echo base_url("/index.php/OPPMS/Program/calculate_programfile_not_save"); ?>",
				type : "POST",
				dataType : "JSON",
				data : {
					pg_id : <?php echo $pg_id; ?>
				},
				success : function(res){
					$("#detail_programfile").html("");
					$.each(res,function(index){
						if(index != "header"){
							var tr = $("<tr>")
													.append($("<td>").text(index))
													.append($("<td>").text(this.nFiles).css("text-align","right"))
													.append($("<td>").text(this.code).css("text-align","right"))
													.append($("<td>").text(this.blank).css("text-align","right"))
													.append($("<td>").text(this.comment).css("text-align","right"));

							$("#detail_programfile").append(tr);
						}
					});
				},
				error : function(){

				}
			});
			<?php
				if($detail->pg_pg_id != 0){
		 	?>
			$.ajax({
				url : "<?php echo base_url("/index.php/OPPMS/program/calculate_diff_programfile_not_save"); ?>",
				type : "POST",
				dataType : "JSON",
				data : {
					pg_id : <?php echo $pg_id; ?>,
					pg_id_before : <?php echo $detail->pg_pg_id; ?>
				},
				success : function(res){
					// console.log(res);
					var table = $("<table class='da-table' style='border:1px solid #ccc'>"
													+"<thead>"
														+"<tr id='language'>"
															+"<th colspan='2'></th>"
														+"</tr>"
													+"</thead>"
													+"<tbody>"
														+"<tr>"
															+"<td rowspan='4'>เพิ่มเติม</td>"
															+"<td>จำนวนไฟล์ (Files)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดของโค้ด (LOC)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดว่างเปล่า (Blank)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดหมายเหตุ (Comment)</td>"
														+"</tr>"

														+"<tr>"
															+"<td rowspan='4'>ปรับปรุงแก้ไข้</td>"
															+"<td>จำนวนไฟล์ (Files)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดของโค้ด (LOC)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดว่างเปล่า (Blank)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดหมายเหตุ (Comment)</td>"
														+"</tr>"

														+"<tr>"
															+"<td rowspan='4'>นำกลับมาใช้ใหม่</td>"
															+"<td>จำนวนไฟล์ (Files)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดของโค้ด (LOC)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดว่างเปล่า (Blank)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดหมายเหตุ (Comment)</td>"
														+"</tr>"

														+"<tr>"
															+"<td rowspan='4'>ลบ</td>"
															+"<td>จำนวนไฟล์ (Files)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดของโค้ด (LOC)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดว่างเปล่า (Blank)</td>"
														+"</tr>"
														+"<tr>"
															+"<td>จำนวนบรรทัดหมายเหตุ (Comment)</td>"
														+"</tr>"
													+"</tbody>"
												+"</table>");
					console.log(res);
					var i = 0;
					$.each(res.added,function(language){
						$(table).find("#language").append("<th><center>"+language+"</center></th>");
						$(table).find("tbody tr").append("<td class='ln"+i+"'>0</td>");
						i++;
					});
					var j = 0;
					$.each(res.added,function(language){
							$(table).find(".ln"+j).eq(0).html(res.added[language].nFiles);
							$(table).find(".ln"+j).eq(1).html(res.added[language].code);
							$(table).find(".ln"+j).eq(2).html(res.added[language].blank);
							$(table).find(".ln"+j).eq(3).html(res.added[language].comment);
							j++;
					});

					j = 0;
					$.each(res.modified,function(language){
							$(table).find(".ln"+j).eq(4).html(res.modified[language].nFiles);
							$(table).find(".ln"+j).eq(5).html(res.modified[language].code);
							$(table).find(".ln"+j).eq(6).html(res.modified[language].blank);
							$(table).find(".ln"+j).eq(7).html(res.modified[language].comment);
							j++;
					});

					j = 0;
					$.each(res.same,function(language){
							$(table).find(".ln"+j).eq(8).html(res.same[language].nFiles);
							$(table).find(".ln"+j).eq(9).html(res.same[language].code);
							$(table).find(".ln"+j).eq(10).html(res.same[language].blank);
							$(table).find(".ln"+j).eq(11).html(res.same[language].comment);
							j++;
					});

					j = 0;
					$.each(res.removed,function(language){
							$(table).find(".ln"+j).eq(12).html(res.removed[language].nFiles);
							$(table).find(".ln"+j).eq(13).html(res.removed[language].code);
							$(table).find(".ln"+j).eq(14).html(res.removed[language].blank);
							$(table).find(".ln"+j).eq(15).html(res.removed[language].comment);
							j++;
					});

					console.log(j);
					$.each(res,function(index){
						if(index != "header"){
							$.each(this,function(language){
								// console.log(this);
							});
						}
					});
					$("#diff_table").html(table);
				},
				error : function(){

				}
			});
			<?php } ?>
		});
	});
</script>

<!-- คำนวณไฟล์โปรแกรม -->
<!-- อัปโหลดไฟล์โปรแกรม -->


<!-- จบอัปโหลดไฟล์โปรแกรม -->
