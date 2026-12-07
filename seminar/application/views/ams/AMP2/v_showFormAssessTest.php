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
			       		<b style="font-size: 130%; color: #ffffff">สร้างแบบประเมิน</b>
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

							<button class="btn-success btn pull-right">บันทึก</button>


					</div>
					<?php echo form_close();?>
			</div>
		</div>
		</div>

	<div class="col-md-12">
			<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">	
						<h1><b style="font-size: 130%; color: #ffffff">รายการข้อมูลแบบประเมิน</b></h1>
						
				</div>
          
				<div class="panel-body" >
					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
							<div class="panel-ctrls" class="dataTables_filter pull-right" class="panel-ctrls-center" ></div>
								<thead>
									<tr>
										<th style="text-align:center;">ลำดับ</th>
										<th style="text-align:center;width:64%;"><b>รายการ</b></th>
										<th style="text-align:center;width:16%;"><b>วันที่ปรับปรุง</b></th>
										<th style="text-align:center;width:20%;"><b>เครื่องมือ</b></th>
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
											<a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>c_formAssess/showExAss/<?php echo $row->af_id;?>" target="_blank">
												<img title="ตัวอย่าง" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>magnifier.png' /></a>&nbsp;

											<img onclick="onEvent('<?php echo $row->af_id;?>','edit');" title="แก้ไข" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>application_edit.png' />&nbsp;

											<img onclick="onEvent('<?php echo $row->af_id;?>','copy');" title="คัดลอก" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>page_2_copy.png' />&nbsp;
											<a href="<?php echo site_url().'/'.$this->config->item('amp_path')."c_sequen_weight/showSequenSA/".$row->af_id;?>" ><img title="จัดลำดับ" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>plugin.png' /></a>&nbsp;
										<?php if($row->af_confirm == 0){ ?>
											<img onclick="onEvent('<?php echo $row->af_id;?>','confirm');" title="การใช้งาน" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>accept.png' />&nbsp;
										<?php } else { ?>
											<img class="da-tooltip-s dont" src='<?php echo base_url().$this->config->item('amp_image');?>accept_dark.png' />&nbsp;
										<?php } ?>

										<?php if(is_null($row->dfp_id) && is_null($row->asr_id)){ ?>
											<img title="ลบ" onclick="onEvent('<?php echo $row->af_id;?>','delete');" class="da-tooltip-s link" src='<?php echo base_url().$this->config->item('icon_color');?>bin_closed.png' />
										<?php } else { ?>
											<img class="da-tooltip-s dont" src='<?php echo base_url().$this->config->item('amp_image');?>bin_dark.png' />
										<?php } ?>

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
    </script>
