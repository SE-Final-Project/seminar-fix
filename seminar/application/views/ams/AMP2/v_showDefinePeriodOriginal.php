<!-- for amis -->
 <link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/form-select2/select2.css" rel="stylesheet"> 
	<link type="text/css" href="https://10.51.4.15/segroup/assets/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet">        <!-- Font Awesome -->
    <link type="text/css" href="https://10.51.4.15/segroup/assets/fonts/themify-icons/themify-icons.css" rel="stylesheet">              <!-- Themify Icons -->
    <link type="text/css" href="https://10.51.4.15/segroup/assets/css/styles.css" rel="stylesheet">                                     <!-- Core CSS with all styles -->
	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/form-multiselect/css/multi-select.css" rel="stylesheet">           <!-- Multiselect -->
	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/form-fseditor/fseditor.css" rel="stylesheet">                      <!-- FullScreen Editor -->
	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/bootstrap-tokenfield/css/bootstrap-tokenfield.css" rel="stylesheet">   <!-- Tokenfield -->

	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" rel="stylesheet"> <!-- Touchspin -->

	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/iCheck/skins/minimal/_all.css" rel="stylesheet">                   <!-- Custom Checkboxes / iCheck -->
	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/iCheck/skins/flat/_all.css" rel="stylesheet">
	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/iCheck/skins/square/_all.css" rel="stylesheet">

	<link type="text/css" href="https://10.51.4.15/segroup/assets/plugins/card/lib/css/card.css" rel="stylesheet"> 

<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<!--script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script-->
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen" />

<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery-ui-1.8.10.offset.datepicker.min.js"></script>
<style>
table.clickable tbody tr:hover {
    background: none repeat scroll 0 0 #cacaca;
}
a {
    color: blue;
    outline: medium none;
    text-decoration: none;
	font-weight:bold;
}

a, a[class*="fancy"], a[class*="da-tooltip"] {
    color: blue;
}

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

<script type="text/javascript">
	function update_definePeriod(dfpId){
		if(confirm("ต้องการแก้ไขใช่หรือไม่?")){
			var url = "<?php echo site_url().$this->config->item('amp_path');?>c_define_SR/showDefinePeriod";
			sendForm(url,{dfpId:dfpId},"post");
		}
	}
	function delete_definePeriod(dfpId){
		if(confirm("ยืนยันการลบใช่หรือไม่?")){
			var url = "<?php echo site_url().$this->config->item('amp_path');?>c_define_SR/delete_definePeriod";
			sendForm(url,{dfpId:dfpId},"post");
		}
	}
</script>
<?php 
	$dis = "";
	$path = site_url().$this->config->item("amp_path");

	$dfpId = $afId = $acYId = $tmId = $numdoc = $edition = null;
	$flag = 6;
	$flag2 = 1;
	$preAss = 1;
	$dstart = $dend = $dclose = $denforce =  getNowDateBuddish();
	if(isset($data)){
		$dis = " disabled='disabled' ";
		
		$dfpId = $data->dfp_id;
		$afId = $data->dfp_af_id;
		$flag = $data->dfp_flag;
		$flag2 = $data->dfp_flag2;
		$preAss = $data->dfp_pre_assess;
		$acYId = $data->dfp_year;
		$tmId = $data->dfp_tm_id;
		$numdoc = $data->dfp_number;
		$edition = $data->dfp_edition;
		
		
		$date = preg_split("[/|\-]", $data->dfp_date_start);
		$dstart = $date['2']."/".$date['1']."/".(intval($date['0'])+543);
		
		$date = preg_split("[/|\-]", $data->dfp_date_end);
		$dend = $date['2']."/".$date['1']."/".(intval($date['0'])+543);
		
		$date = preg_split("[/|\-]", $data->dfp_date_close);
		$dclose = $date['2']."/".$date['1']."/".(intval($date['0'])+543);
		
		$date = preg_split("[/|\-]", $data->dfp_date_enforce);
		$denforce = $date['2']."/".$date['1']."/".(intval($date['0'])+543);
	}
?>
<!-- Main Content Wrapper -->
<div id="da-content-wrap" class="clearfix">

	<!-- Content Area -->

	<div class="row"> 
	<div class="col-md-12">
			<div class="info-tile tile-info md-3" >
				<div class="tile-heading">
			        <span class="da-panel-title" >
						<img src="<?php echo base_url();?>images/icons/black/32/cog_5.png" alt="Panel" />
						<strong  style="font-size: 130%;">กำหนดช่วงเวลาประเมิน<br/></strong>
					</span> 
				</div>
            <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
			
				<div class="panel-body" style=" border: 1px solid #fafafa;">
				<br/>
							<?php echo form_open($this->config->item("amp_path")."c_textSection/insert_textSection", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "form-horizontal row-border"));?>
								
								<!--div class="da-form-row">	
									<div style="width:100%;float:left;">
									
									<label style="width:22%;margin-left:3em;"><b>แบบประเมิน</b><span style="color: #dd191d;" >*</span></label>
	
					
											<?php echo form_dropdown('afId',$af,$afId," ".$dis);?>
										<br>
										<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
									</div>
									
								</div-->
								<div class="form-group">
								<label class="col-sm-2 control-label"><b>แบบประเมิน</b><span style="color: #dd191d;" >*</span></label>
								<div class="col-sm-8">
										<?php echo form_dropdown('afId',$af,$afId,'class="form-control" id="source"');?>
									</select>
								</div>
							</div>
						<div class="da-form-row">
							<div style="width:65%;float:left;">
								<label style="width:22%;margin-left:3em;"><b>ลักษณะ</b></label>
								
								<div class="da-form-col-4-8" >
									<table >
											<tbody>
												<tr>
													<td><label><input type="radio" name="flag1" value="1" id="flag_1" <?php echo (($flag2==1)?"checked='checked' ":"").$dis;?>/>&nbsp;แบบประเมินสัมนาที่อาจารย์ประเมินนิสิต</label></div><br>
													<div id="stu">
													</div>
													</td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag1" value="2" <?php echo (($flag2==2)?"checked='checked' ":"").$dis;?>/>&nbsp;แบบประเมินสัมนาที่อาจารย์ประเมินพิธีกร</label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag1" value="3" <?php echo (($flag2==3)?"checked='checked' ":"").$dis;?>/>&nbsp;แบบประเมินสัมนาที่นิสิตประเมินอาจารย์</label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag1" value="4" <?php echo (($flag2==4)?"checked='checked' ":"").$dis;?>/>&nbsp;แบบประเมินสัมนาที่อาจารย์ที่ปรึกษาประเมินนิสิต</label></td>
												</tr>
												
																								
											</tbody>
										</table>
									
								</div>
								<input type="hidden" name="flag" value="6"/ >
							</div>
								
						</div>
							
							<div style="width:35%;float:left;">
								<label style="width:70%;"><b>รายชื่ออาจารย์ที่ประเมิน</b></label>
								<div class="da-form-col-4-8">
									<table >
											<tbody>
												<tr>
													<td><label><input type="radio" name="flag2" value="1" <?php echo (($flag2==1)?"checked='checked' ":"").$dis;?>/>&nbsp;ดร.ทัศนีย์ เจริญพร </label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag2" value="2" <?php echo (($flag2==2)?"checked='checked' ":"").$dis;?>/>&nbsp;อาจารย์อธิตา อ่อนเอื้อน</label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag2" value="3" <?php echo (($flag2==3)?"checked='checked' ":"").$dis;?>/>&nbsp;ผู้ช่วยศาสตราจารย์นวลศรี เด่นวัฒนา</label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag2" value="4" <?php echo (($flag2==4)?"checked='checked' ":"").$dis;?>/>&nbsp;อาจารย์พีระศักดิ์ เพียรประสิทธิ์</label></td>
												</tr>
												
																								
											</tbody>
										</table>
									<?php if(isset($data)){ ?>
										<input type="hidden" name="preAss" value="<?php echo $preAss; ?>" />
									<?php } ?>
								</div>
							</div>
							

						
							<div class="da-form-row">
							<div style="width:100%;float:left;">
							
								<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
								<label style="width:10%;margin-left:3em;"><b>ปีการศึกษา<span style="color: #dd191d;" >*</span></label></label>
								<div class="da-form-col-2-8" style="width:600px;">
									<!-- ?php echo form_dropdown("acY",$acY/*,$stu_year_coop*/,"class='chzn-select' style='width:300px;'".$dis);? -->
									<select name="acY" id="acY"  <?php echo $dis;?>>
										<?php foreach($acY->result() as $index => $val){ ?>
										<option value="<?php echo $val->tc_id;?>"><span style="text-align:center;"><?php echo $val->tc_name;?></span></option>		
										<?php } ?>
									</select>
								</div>
								<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
							</div>
							
							</div>	
							<div class="da-form-row">
							
					
							<table style="width:100%;">
							
								<thead>
									<tr>
										<th style="text-align:center;">วันที่เริ่มต้น</th>
										<th style="text-align:center;">วันที่สิ้นสุด ( แสดงผล )</th>
										<th style="text-align:center;">วันที่สิ้นสุด ( ใช้งาน )</th>
									</tr>
									
								</thead>
								<tbody>
									<tr>
										<td><center><input type="text" name="dstart" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dstart;?>" <?php echo $dis;?>/></center></td>
										<td><center><input type="text" name="dend" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dend;?>" <?php echo $dis;?>/></center></td>
										<td><center><input type="text" name="dfinish" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dclose;?>" /></center></td>
									</tr>
								</tbody>
								
							</table><br/>
							<table style="width:100%;">
							
								<thead>
									<tr>
										<th style="text-align:center;">ในกรณีที่ต้องการขยายเวลา</th>
										<th style="text-align:center;">วันที่สิ้นสุด ( แสดงผล )</th>
										
										
									</tr>
									
								</thead>
								<tbody>
									<tr>
										
										<td><center><input type="text" name="dendadd" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dend;?>" <?php echo $dis;?>/></center></td>
										
									</tr>
								</tbody>
								
								
							</table>
							<br/>
							<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
						</div>	
								
			
					<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
							<button type="reset" class="btn-inverse btn pull-left">เคลียร์ข้อมูล</button>
							<button class="btn-success btn pull-right">บันทึก</button>
					</div>
					<?php echo form_close();?>
			</div>
		</div>
	
</div>	
	

	
	
	
	
	
	
	
	
	
	

				
		<div class="grid_4_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src= " <?php echo base_url();?>images/icons/black/16/list.png" alt="" />
                        <b>กำหนดช่วงเวลาประเมิน</b>
                    </span>
                </div>
				<div class="da-panel-content">
					<?php echo form_open($this->config->item("amp_path")."c_define_SR/insert_definePeriod", array("method"=>"POST","name" => "myform", "id" => "myform", "class" => "da-form"));?>
						<div class="da-form-row">
							<label style="width:10%;margin-left:3em;"><b>แบบประเมิน<span class="required link" onclick='openExample();'>*</span></b></label>
							<div class="da-form-col-5-8">
								<?php echo form_dropdown('afId',$af,$afId," ".$dis);?>
							</div>
						</div>
						<div class="da-form-row">
							<div style="width:70%;float:left;">
								<label style="width:22%;margin-left:3em;"><b>ลักษณะ</b></label>
								<div class="da-form-col-4-8" style="width: 600px;">
									<ul class="da-form-list">
										<!--li><input type="radio" name="flag" value="3" <?php echo (($flag==3)?"checked='checked' ":"").$dis;?>/><label>หลักสูตร/ชั้นปี</label></li>
										<li><input type="radio" name="flag" value="2" <?php echo (($flag==2)?"checked='checked' ":"").$dis;?>/><label>ชั้นปี</label></li-->
										<table class="clickable">
											<tbody>
												<tr>
													<td><label><input type="radio" name="flag2" value="1" <?php echo (($flag2==1)?"checked='checked' ":"").$dis;?>/>Buu_wil_Co-op 05 - แบบประเมินงานสหกิจศึกษา (พนักงานที่ปรึกษา / พี่เลี้ยง)</label></td>
												</tr>
												<tr>			
													<td><label><input type="radio" name="flag2" value="2" <?php echo (($flag2==2)?"checked='checked' ":"").$dis;?>/>Buu_wil_Co-op 06 - แบบประเมินเล่มสหกิจศึกษา (พนักงานที่ปรึกษา / พี่เลี้ยง)</label></td>
												</tr>
												<tr>
												<td><label><input type="radio" name="flag2" value="3" <?php echo (($flag2==3)?"checked='checked' ":"").$dis;?>/>Buu_wil_Co-op 08 - แบบบันทึกการนิเทศงานสหกิจศึกษา (อาจารย์ที่ปรึกษา)</label></td>
												</tr>	
												<tr>
													<td><label><input type="radio" name="flag2" value="4" <?php echo (($flag2==4)?"checked='checked' ":"").$dis;?>/>แบบประเมินสถานที่ฝึกงาน (นิสิตสหกิจศึกษา)</label></td>
												</tr>
												<tr>
													<td><label><input type="radio" name="flag2" value="5" <?php echo (($flag2==5)?"checked='checked' ":"").$dis;?>/>แบบประเมินอื่นๆ</label></td>
												</tr>												
											</tbody>
										</table>
										
										
										<!--li><input type="radio" name="flag" value="5" <?php echo (($flag==5)?"checked='checked' ":"").$dis;?>/><label>ภาพรวมวิชา ( รวมทุกวิชา )</label></li>
										<li><input type="radio" name="flag" value="4" <?php echo (($flag==3)?"checked='checked' ":"").$dis;?>/><label>บุคลากร/เจ้าหน้าที่/อาจารย์</label></li>
										<li><input type="radio" name="flag" value="8" <?php echo (($flag==8)?"checked='checked' ":"").$dis;?>/><label>อาจารย์ผู้สอน ( รายคน )</label></li>
										<li><input type="radio" name="flag" value="0" <?php echo (($flag==0)?"checked='checked' ":"").$dis;?>/><label>อาจารย์ผู้สอน ( รวมทุกคน )</label></li>
										<!--<li><input type="radio" name="flag" value="7" <?php //echo (($flag==7)?"checked='checked' ":"").$dis;?>/><label>รายสัปดาห์</label></li>-->
										<!--li><input type="radio" name="flag" value="9" <?php echo (($flag==9)?"checked='checked' ":"").$dis;?>/><label>แหล่งฝึก</label></li>
										<li><input type="radio" name="flag" value="12" <?php echo (($flag==12)?"checked='checked' ":"").$dis;?>/><label>อาจารย์ประเมินรายวิชา</label></li-->
									</ul>
								</div>
								<input type="hidden" name="flag" value="6"/>
							</div>
							<div style="width:30%;float:left;">
								<label style="width:40%;"><b>รูปแบบ</b></label>
								<div class="da-form-col-4-8">
									<ul class="da-form-list">
										<li><input type="radio" name="preAss" value="1" <?php echo (($preAss==1)?"checked='checked' ":"").$dis;?>/><label>ประเมินตามช่วงเวลา</label></li>
										<!--li><input type="radio" name="preAss" value="0" <?php echo (($preAss==0)?"checked='checked' ":"").$dis;?>/><label>ประเมินหลังเรียน <i><font style="color:red;">!</font></i></label></li-->
										<!--i><font style="color:red;font-size:14px;">! แสดงแบบประเมินหลังสิ้นสุดการเรียน </font></i-->
									</ul>
									<?php if(isset($data)){ ?>
										<input type="hidden" name="preAss" value="<?php echo $preAss; ?>" />
									<?php } ?> 
								</div>
							</div>
							<div style="width:30%;float:left;">
								<label style="width:40%;"><b>หมายเลขเอกสาร</b></label>
								<div class="da-form-col-4-8">
									<input type="text" name="numdoc" placeholder="BUU_Wil_Co-op 05" value="<?php echo $numdoc; ?>" />
								</div>
							</div>			
							<div style="width:30%;float:left;">
							<br><label style="width:40%;"><b>พิมพ์ครั้งที่</b></label>
								<div class="da-form-col-4-8">
									<input type="number" name="edition" placeholder="1" style="width:100%;" value="<?php echo $edition; ?>" />
								</div>
							</div>	
							<div style="width:30%;float:left;">
							<br><label style="width:40%;"><b>วันที่บังคับใช้</b></label>
								<div class="da-form-col-4-8">
									<input type="text" name="enforce" placeholder="28 สิงหาคม พ.ศ.2559"  style="text-align:center;" class="datepicker" value="<?php echo $denforce; ?>"/>
								</div>
							</div>									
						</div>
						<div class="da-form-row">
							<div style="width:100%;float:left;">
								<label style="width:10%;margin-left:3em;"><b>ปีการศึกษา<span class="required">*</span></label>
								<div class="da-form-col-2-8" style="width:600px;">
									<?php //echo form_dropdown("acY",$acY,$stu_year_coop,"class='chzn-select' style='width:300px;'".$dis);?>
									<select name="acY" id="acY"  <?php echo $dis;?>>
										<?php foreach($acY->result() as $index => $val){ ?>
										<option value="<?php echo $val->yearId;?>"><span style="text-align:center;"><?php echo $val->year;?></span></option>		
										<?php } ?>
									</select>
								</div>
							</div>
							<!--div style="width:50%;float:left;">
								<label style="width:20%;"><b>นักศึกษา<span class="required">*</span></label>
								<div class="da-form-col-2-8" style="width:350px;">
									<?php //echo form_dropdown("acY",$acY,$stu_year_coop,"class='chzn-select' style='width:300px;'".$dis);?>
										<ul id="stu" >

										</ul>
								</div-->
							</div>
							<!--div style="width:50%;float:left;">
								<label style="width:20%;"><b><span class="required">*</span></label>
								<div class="da-form-item">
									<?php //echo form_dropdown("tmId",$tm,$tmId,"class='chzn-select' style='width:300px;'".$dis);?>
								</div>
							</div-->
				</div>
						<div class="da-form-row">
							<table style="width:100%;">
								<thead>
									<tr>
										<th style="text-align:center;">วันที่เริ่มต้น</th>
										<th style="text-align:center;">วันที่สิ้นสุด ( แสดงผล )</th>
										<th style="text-align:center;">วันที่สิ้นสุด ( ใช้งาน )</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><center><input type="text" name="dstart" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dstart;?>" <?php echo $dis;?>/></center></td>
										<td><center><input type="text" name="dend" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dend;?>" <?php echo $dis;?>/></center></td>
										<td><center><input type="text" name="dfinish" style="width:40%;text-align:center;" class="datepicker" value="<?php echo $dclose;?>" /></center></td>
									</tr>
								</tbody>
							</table>
						</div>

						<div class="da-button-row">
							<input type="reset" value="เคลียร์" id="clear" name="clear" title="คลิกเพื่อเคลียร์ข้อมูล" class="da-button red-clean da-tooltip-s left" style="height:50px; font-size:20px;" />
                            <input type="submit"  value="บันทึก" id="submit" name="submit" class="da-button green-clean da-tooltip-s" style="height:50px; font-size:20px" title="คลิกเพื่อบันทึก"  />
							<?php if(isset($data)){ ?>
								<input type="hidden" name="dfpId" value="<?php echo $dfpId;?>" />
								<a href="<?php echo $path;?>c_define_SR/showDefinePeriod"><input type="button" class="da-button white right da-tooltip-s" name="cancel" value="ยกเลิก" title="คลิกเพื่อยกเลิก" style="height:50px; font-size:20px"/></a>
							<?php } ?>
							
                        </div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>
		
		<div class="grid_4_center">
            <div class="da-panel collapsible">
                <div class="da-panel-header">
                    <span class="da-panel-title">
                        <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
                        <b>แสดงรายการ</b>
                    </span>
                </div>
				
				<div class="da-panel-content">
					<table id="da-ex-datatable-numberpaging" class="da-table clickable">
						<thead>
							<tr>
								<th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
								<th style="text-align:center;width:15%;"><b>ปีการศึกษา</b></th>
								<th style="text-align:center;width:70%;"><b>รายการ ( ช่วงเวลา )</b></th>
								<th style="text-align:center;width:10%;"><b>เครื่องมือ</b></th>
							</tr>
						</thead>
						<tbody>
						<?php $nDfp=0;foreach($dfp->result() as $rdfp){ ?>
							<tr>
								<td style="text-align:center;"><?php echo ++$nDfp;?></td>
								<td style="text-align:center;"><?php echo $rdfp->dfp_year+543?></td>
							<?php $image = "";
								// switch($rdfp->dfp_flag){
									// case 0 : 
									// break;
									// case 2 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='ชั้นปี' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."star_1.png"."'/>";
									// break;
									// case 3 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='หลักสูตร' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."bookmark_book.png"."'/>";
									// break;
									// case 5 : 
									// break;
									// case 6 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='รายวิชา' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."book_open.png"."'/>";
									// break;
									// case 7 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='รายสัปดาห์' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."weather_sun.png"."'/>";
									// break;
									// case 8 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='รายอาจารย์' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."user_black_female.png"."'/>";
									// break;
									// case 9 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='แหล่งฝึก' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."house.png"."'/>";
									// break;
									// case 10 : 
										// $image = "<img style='float:left;height:20px;width:20px' title='รายวิชา' class='da-tooltip-s' src='".base_url().$this->config->item('icon_color')."book_open.png"."'/>";
									// break;
									// default : break;
								// } 
							?>
							<?php if(is_null($rdfp->asr_id)){ ?>
							
								<td style="text-align:center;" class="da-tooltip-s" title="คลิกเพื่อจับคู่นิสิต" a >
									<?php //echo $image;?>
									<a class="fancy" href="<?php echo $path."c_define_SR/showListDefinePeriod/$rdfp->dfp_id";?>">
									<?php echo $rdfp->af_topic;?>
									<?php echo "<br/>( ".(($rdfp->dfp_pre_assess==0)?"หลังเรียน":"ตามช่วงเวลา")." - ".transDate($rdfp->dfp_date_start)." - ".transDate($rdfp->dfp_date_end)." <sup>".transDate($rdfp->dfp_date_close)."</sup> )"; ?>
									</a>
								</td>
								<td style="text-align:center;">
									<img style='margin-right:8px;' onclick='update_definePeriod("<?php echo $rdfp->dfp_id;?>");' title='แก้ไข' class='da-tooltip-s link' src='<?php echo base_url().$this->config->item('icon_color');?>application_edit.png'/>
									<img title='ลบ' class='da-tooltip-s link' onclick='delete_definePeriod("<?php echo $rdfp->dfp_id;?>");' src='<?php echo base_url().$this->config->item('icon_color');?>bin_closed.png'/>
								</td>
							<?php }else{ ?>
								<td style="text-align:center;" class="da-tooltip-s" title="ทำการประเมินเรียบร้อยแล้ว">
									<?php echo $image;?>
									<?php echo $rdfp->af_topic;?>
									<?php echo "<br/>( ".transDate($rdfp->dfp_date_start)." - ".transDate($rdfp->dfp_date_end)." <sup>".transDate($rdfp->dfp_date_close)."</sup> )"; ?>
								</td>
								<td style="text-align:center;">
									<img style='margin-right:8px;' onclick='update_definePeriod("<?php echo $rdfp->dfp_id;?>");' title='แก้ไข' class='da-tooltip-s link' src='<?php echo base_url().$this->config->item('icon_color');?>application_edit.png'/>
									<img class='da-tooltip-s dont' src='<?php echo base_url().$this->config->item('amp_image');?>bin_dark.png'/>
								</td>
							<?php	} ?>
							</tr>
						<?php } ?>
						</tbody>	
					</table>

				</div>
			</div>
		</div>

	</div>
</div>
<script type="text/javascript">
	var d = new Date();
	var toDay = d.getDate() + '/' + (d.getMonth() + 1) + '/' + (d.getFullYear()+543);
	$(".datepicker").datepicker({
		changeMonth: true,changeYear: true,
		dateFormat: 'dd/mm/yy', 
		isBuddhist: true, 
		defaultDate: toDay, 
		dayNames: ['อาทิตย์', 'จันทร์', 'อังคาร', 'พุธ', 'พฤหัสบดี', 'ศุกร์', 'เสาร์'],
		dayNamesMin: ['อา.','จ.','อ.','พ.','พฤ.','ศ.','ส.'],
		monthNames: ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'],
		monthNamesShort: ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'],
		minDate: 'today'
		//maxDate: '+28D'
	});
	
	$(".datepicker").change(function (){
		//console.log($(this).val());
		var sval = $(this).val();
		switch($(this).attr("name")){
			case "dstart" : 
				$("input[name=dend]").datepicker('option', {minDate:sval});
				$("input[name=dfinish]").datepicker('option', {minDate:$("input[name=dend]").val()});
			break;
			case "dend" : 
				$("input[name=dfinish]").datepicker('option', {minDate:sval});
			break;
			default : break;
		}
	});
	
<?php if(isset($data)){ ?>
	$("input[name=dfinish]").datepicker('option', {minDate:"<?php echo $dend;?>"});
<?php } ?>

	$(".fancy").fancybox({
		height 			: '100%',
		width			: '100%',
		padding			: '0',
		transitionIn	: 'none',
		transitionOut	: 'none',
		type			: 'iframe',
		topRatio    	: '0',
		afterShow		: function(){
			
		},
		onClosed		: function(){
			//window.location.reload();
		}
	});
	function getStudent(){
		var request = $.ajax({
		  url: "<?php echo base_url();?>index.php/ams/AMP2/c_define_SR/test_ajax",
		  type: "POST",
		  data: { acY : '2558' },
		  dataType: "html"
		});
		 
		request.done(function( msg ) {
		  $("#stu").html(msg);	
		 //$("#stu").trigger("chosen:updated");
		});
		 
		request.fail(function( jqXHR, textStatus ) {
		  alert( "Request failed: " + textStatus );
		});
	}
	$(document).ready(function(){
		//getStudent();
		$("#acY").change(function(){
			getStudent();
		});
		$("#flag_1").click(function() {
			getStudent();
		});
	});
</script>