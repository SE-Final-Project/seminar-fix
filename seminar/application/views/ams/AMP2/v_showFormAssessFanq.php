<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.css" media="screen" />
<script type="text/javascript">
	function openExample() {
		var myWindow = window.open("", "openExample", "width=1000, height=350");
		myWindow.document.write('<center><img src="<?php echo base_url();?>images/AMP/assessform_example.png" alt="" /></center>');
	}
	function onEvent(id,method){
		switch(method){
			case "edit" :
				if(confirm("ต้องการแก้ไขใช่หรือไม่?")){
					var url = "<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/showFormAssess";
					sendForm(url,{afId:id},'post');
				}
			break;
			case "delete" :
				if(confirm("ยืนยันการลบใช่หรือไม่?")){
					var url = "<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/delete_formAssess";
					sendForm(url,{afId:id},'post');
				}
			break;
			case "confirm" :
				if(confirm("ยืนยันการใช้งานใช่หรือไม่?")){
					var url = "<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/confirmFormAssess";
					sendForm(url,{afId:id},'post');
				}
			break;
			case "copy" :
				if(confirm("ต้องการคัดลอกใช่หรือไม่?")){
					var url = "<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/copyFormAssess";
					sendForm(url,{afId:id},'post');
				}
			break;
			case "checkname" :
				if(confirm("")){
					var url = "<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/insert_formAssess";
					sendForm(url,{afId:id},'post');
				}
		}
	}
	/*$(document).ready(function (){
		$("#body").animate({scrollTop: $("#myform").offset().top});
	});*/
</script>

<style>
a {
    color: blue;
    outline: medium none;
    text-decoration: none;
	font-weight:bold;
}

a, a[class*="fancy"], a[class*="da-tooltip"] {
    color: blue;
}
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
</style>
<?php
	$id = $topic = $name = $explains = $detail = $tsId = $cf = $show = null;
	if(isset($data) && $data->num_rows() == 1){
		$data = $data->row();

		$id = $data->af_id;
		$topic = $data->af_topic;
		$name = $data->af_name;
		$cf = $data->af_confirm;
		$show = $data->af_show;
		$explains = $data->af_explains;
		$detail = $data->af_detail;
		$tsId = $data->af_ts_id;
	}
?>
<style>
.info-tile .tile-heading  {
	font-family: "TH SarabunPSK";
	font-size: 24px;
	margin-bottom: 20px;
	margin-top: 10px;
	position: relative;
}
.panel-body  {
	font-family: "TH SarabunPSK";
	font-size: 26px;
}

b {
  font-size: 40px;
  font-family: "TH SarabunPSK";
}

td {
  font-size: 25px;
  font-family: "TH SarabunPSK";
}

th {
  font-size: 30px;
  font-family: "TH SarabunPSK";
}
.form-group {
  font-size: 20px;
  font-family: "TH SarabunPSK";
}

.btn {
  font-size: 20px;
  font-family: "TH SarabunPSK";
}

.panel-heading{
	color: #000000;
}

.form-control {
	 width: 100%;
    height: 36px;
	font-family: "TH SarabunPSK";
  font-size: 24px;
    padding: 12px;
}

.control-label {
	font-family: "TH SarabunPSK";
    font-size: 28px;
    padding: 10px;
}

h1{
	font-family: "TH SarabunPSK";
}

.info-tile{
	border: 1px solid #62cccc;
    margin-bottom: 20px;
    margin-top: 20px;
    position: relative;
    border-radius: 3px;
    transition: all 100ms ease-out 0s;
    box-shadow: #C8C8C8 0.1em 0.1em 0.1em 0.1em;
}
</style>

	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
			         <h1>
			       		
						<i class="fa fa-pencil-square-o" style="color: #FFFFFF"><b> &nbsp&nbsp สร้างแบบประเมิน </b></i>
			    	</h1>
				</div>

				<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>
							<?php echo form_open($this->config->item("amp_path")."c_formAssess/insert_formAssess", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal"));?>
								<div class="form-group">
									<label for="afTopic" class="col-sm-2 control-label"><strong > ชื่อที่ใช้แสดง</strong>
									<span class="required link" onclick='openExample();' style="color: #dd191d;" >*</span></label>
									<div class="col-sm-8">
										<input type="text" class="form-control" name="afTopic"  id="afTopic" placeholder="ชื่อแบบประเมินที่ใช้แสดงบนหัวกระดาษประเมิน.." value="<?php echo $topic;?>">
										<?php if(isset($data)){ ?>
									<input type="hidden" name="cf" value="<?php echo $cf;?>" />
									<input type="hidden" name="show" value="<?php echo $show;?>" />
								<?php } ?>
									</div>
									</div>
									<div class="form-group">
									<label for="afName" class="col-sm-2 control-label"><strong > ชื่อตามรายงาน</strong>
									<span style="color: #dd191d;" >*</span></label>
									<div class="col-sm-8">
										<input type="text" class="form-control" name="afName"  id="afName" placeholder="ชื่อแบบประเมินตามเอกสารรายงาน.." value="<?php echo $name;?>">
									</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label"><strong> รายละเอียด</strong><span style="color: #dd191d;" >*</span></label>
										<div class="col-sm-8">
											<textarea name="afDetail" class="form-control autosize" placeholder="รายละเอียดของแบบประเมิน.." id="afDetail"><?php echo $detail;?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label"><strong> คำชี้แจง</strong><span style="color: #dd191d;" >*</span></label>
										<div class="col-sm-8">
											<textarea name="afExplains" class="form-control autosize" placeholder="รายละเอียดของประเมิน.." id="summernote"><?php echo $explains;?>
											</textarea>
										</div>
									</div>


				<div class="form-group">
					<label class="col-sm-2 control-label">คำขึ้นต้นส่วน <span style="color: #dd191d;" >*</span></label>
					<div class="col-sm-8">
						<?php
									echo form_dropdown('tsId',$ts,$tsId," id='el' class='populate'");
						?>
					</div>
				</div>


					<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
							<button type="reset" class="btn-inverse btn pull-left">เคลียร์ข้อมูล</button>	<?php if(isset($data)){ ?>
								<input type="hidden" name="afId" value="<?php echo $id;?>" />
								&emsp;&emsp;&emsp;<a href="<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/showFormAssess"><button class="btn btn-danger btn pull-right">ยกเลิก</button>

							<?php } ?>

							<button class="btn pull-right" id="submit" >บันทึกmmmm</button>


					</div>
					<?php echo form_close();?>
			</div>
		</div>
		</div>

	<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
						<h1><i class="fa fa-tasks" style="color: #ffffff"> &nbsp&nbsp<b>รายการข้อมูลเกณฑ์วัดผล</b></i></h1>

				</div>

				<div class="panel-body" >
					<table id="example" class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
							<div class="panel-ctrls" class="dataTables_filter pull-right" class="panel-ctrls-center" ></div>
								<thead>
									<tr>
										<th style="text-align:center;">ลำดับ</th>
										<th style="text-align:center;width:50%;"><b style="font-size: 80%";>รายการ</b></th>
										<th style="text-align:center;width:15%;"><b style="font-size: 80%">วันที่ปรับปรุง</b></th>
										<th style="text-align:center;width:25%;"><b style="font-size: 80%">จัดการ</b></th>
						
										<th style="text-align:center;width:10%;"><b style="font-size: 80%">ตัวอย่างแบบประเมิน</b> </th>
									</tr>
								</thead>
								<tbody>
								<?php $i=0;foreach($af->result() as $row){ ?>
									<tr>
										<td style="text-align:center;"><?php echo ++$i;?></td>
										<td>
											<a class="da-tooltip-s" title="คลิกเพื่อสร้างรูปแบบการประเมิน" href="<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $row->af_id;?>" >
											<?php echo $row->af_name." - ".$row->af_topic;?>
											</a>
										</td>
										<td style="text-align:center;"><?php echo transDate($row->af_date);?></td>

										<td>
										<center>

										<button class="btn  btn-warning  btn-xs" > <i class="fa <?php echo $this->config->item('ams_bt_edit');?> link" onclick="onEvent('<?php echo $row->af_id;?>','edit');"title="แก้ไข"  ></i></button>&nbsp;

										<button class="btn  btn-btn btn-primary  btn-xs" > <i class="fa <?php echo $this->config->item('ams_bt_copy');?> link" onclick="onEvent('<?php echo $row->af_id;?>','copy');"title="คัดลอก" ></i></button>&nbsp;
												
										  <button class="btn  btn-btn  btn-inverse btn-xs" ><a href="<?php echo site_url().'/'.$this->config->item('amp_path')."c_sequen_weight/showSequenSA/".$row->af_id;?>" ><span style="color: #ffffff;" ><i title="จัดลำดับ" class="fa <?php echo $this->config->item('ams_bt_puzz');?> link"  /></i></span>  </a>
										</button> &nbsp;&nbsp;  
										
										

										<?php if($row->af_confirm == 0){ ?>
											<button class="btn btn-success btn-xs" onclick="onEvent('<?php echo $row->af_id;?>','confirm');" title="การใช้งาน"  /> <i class="fa <?php echo $this->config->item('ams_bt_ch');?>" ></i></button>&nbsp;
										<?php } else { ?>
											<i class="fa <?php echo $this->config->item('ams_bt_chsq');?>" ></i>&nbsp;
										<?php } ?>

										<?php if(is_null($row->dfp_id) && is_null($row->asr_id)){ ?>

											<button class="btn btn-danger btn-xs" title="ลบ" onclick="onEvent('<?php echo $row->af_id;?>','delete');" class="da-tooltip-s link" ><i class="ti ti-close"></i></button>
										<?php } else { ?>
											<button class="btn disabled btn-danger btn-xs" > <i class="ti ti-close"></i></button>
										<?php } ?>

										</center>
										</td>
										<td>
										<center>
										<a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>c_formAssess/showExAss/<?php echo $row->af_id;?>" target="_blank">
												
												<div class="col-md-3 col-sm-4">
													<button class="btn btn-info-alt" title="ตัวอย่าง" class="da-tooltip-s link" />
														<span class="ti ti-search"></span>
														<span class="icon-name"> แสดงตัวอย่าง</span> 
													</button>
												
												</div>
												</a>
										</center>
										</td>
									</tr>
								<?php } ?>
								</tbody>
							</table>
						<!--</div>-->
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

    <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.min.js"></script>

    <script type="text/javascript">
       $(document).ready(function(){
			$("#el").select2({width: '100%'});
			$('#summernote').summernote({
				height: "300px"
			});
	   });
	   
	   $(document).ready(function () {
	//jquery start here
	$("#submit").on('click',function(event){
		alert("sadasd");
		event.preventDefault();
		//jquery ajax request start here it call calback function
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/ams/AMP2/c_formAssessFanq/checkName";?>", 
		  method: "POST", 
		  //$(this).val = current select value
		  data: { afName : $("#afName").val() }, 
		  dataType: "html"
		});
		 
		request.done(function( msg ) { //if request success data will return from controller 
		  console.log(msg);
		});
		 
		request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
		  alert( "Request failed: " + textStatus );
		  return false;
		});
	});
	   });
    </script>
