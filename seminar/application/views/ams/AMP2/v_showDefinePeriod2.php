<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css" media="screen" />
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
<?php
	$dis = "";
	$path = site_url().'/'.$this->config->item("amp_path");

	$dfpId = $afId = $acYId = $tmId = $numdoc = $edition  = $ssYId = $ssDId = $ssGpId = null;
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

		$ssYId = $data->ss_year;
		$ssDId = $data->ss_date;
		$ssGpId = $data->ss_gp_id;
		//วันที่เก็บในฐานข้อมูลมาแปลงเป็น พ.ศ.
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
<div class="row">
	<div class="col-md-12">

		<div class="panel panel-teal" data-widget='{"draggable": "false"}'>
			<div class="panel-heading">
				<h1><b  style="font-size: 80%; color: #ffffff">กำหนดช่วงเวลาประเมิน</b></h1>
			</div> <!-- head -->

		<div class="panel-body" style=" border: 1px solid #fafafa; font-size: 26px;">
			<div class="da-form-row">

				<div class="col-md-12">
					<label for="selector" class="col-sm-3 control-label" style="margin-left:3em;" ><b>ลักษณะ</b><span style="color: #dd191d;" > *</span></label>
						<div class="col-sm-6">
							<select name="selector" class="form-control"  onchange="onchange_trigger(this)" >
								<option value="0"> --------------------------------------------- เลือก --------------------------------------------- </option>
								<option value="1">แบบประเมินสัมนาที่อาจารย์ประเมินนิสิต</option>
								<option value="1">แบบประเมินสัมนาที่อาจารย์ประเมินพิธีกร</option>
								<option value="2">แบบประเมินสัมนาที่อาจารย์ที่ปรึกษาประเมินนิสิต</option>
								<option value="2">แบบประเมินสัมนาที่นิสิตประเมินอาจารย์ที่ปรึกษา</option>
							</select>
						</div>

				</div>

				<div class="col-md-12">
					<label class="col-sm-3 control-label" style="margin-left:3em;" ><b>แบบประเมิน</b><span style="color: #dd191d;" > *</span></label>
						<div class="col-sm-6">
							<?php echo form_dropdown('afId',$af,$afId,'class="form-control" id="source"');?>
							</select>
						</div>

				</div>

				<div class="col-md-12">
					<label class="col-sm-3 control-label" style="margin-left:3em;" ><b>ปีการศึกษา</b><span style="color: #dd191d;" > *</span></label>
						<div class="col-sm-6">
							<?php echo form_dropdown('ssYId',$ssY,$ssYId,'class="form-control" id="year"');?>
							
						</div>

				</div>

				<div class="col-md-12">
					<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
				</div>
				<div class="col-md-12">
					<div  id="dynamic_obj1" style="display:none;" >
						<label for="selector1"  class="col-sm-3 control-label" style="margin-left:3em;" ><b>รอบที่ </b><span style="color: #dd191d;" > *</span></label>
						<div class="col-sm-6" id="selector1" class="form-control select_ajax" >
								<?php echo form_dropdown('ssDId',$ssD,$ssDId,'class="form-control" id="round"');?>
						</div>
					</div>
				</div>		
				<div class="col-md-12" id='name'>
				
				</div>

				<div class="col-md-12"><!--test-->
				<br>
				<div  id="dynamic_obj2" style="display:none;" >
					<label for="selector2" class="col-sm-3 control-label" style="margin-left:3em;" ><b>กลุ่ม</b><span style="color: #dd191d;" > *</span></label>
						<div class="col-sm-6" >
							<?php echo form_dropdown('ssGpId',$ssGp,$ssGpId,'class="form-control" id="group"');?>
							</select>
						</div>




				</div>

			</div>



		</div><!-- body -->
		</div> <!--test-->



				<div class="col-md-12">
					<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
				</div>
			<div class="row">
				<div class="col-md-4">
					<label style="margin-left:6em;" ><b>วันเริ่มต้น</b></label>

				</div>

				<div class="col-md-4">
					<label style="margin-left:3em;" ><b>วันที่สิ้นสุด ( แสดงผล )</b></label>

				</div>

				<div class="col-md-4">
					<label style="margin-left:1em;" ><b>วันที่สิ้นสุด ( ใช้งาน )</b></label>
				</div>
			</div>
			<div class = "row">
				<div class="input-daterange input-group" id="datepicker-range">
					<div class="col-md-3">
						<input style="margin-left:3em;"  type="text" class="input-small form-control" name="start" />
					</div>
					<div class="col-md-3">
						<input style="margin-left:5em;"  type="text" class="input-small form-control" name="end_show" />
					</div>
					<div class="col-md-3">
						<input style="margin-left:7em;"   type="text" class="input-small form-control" name="end" />
					</div>
				</div>
			</div>
			<br>

				<div class="col-md-12">
					<hr style="height:1px;margin-top:1px;background-color:#F0F0F0 ;">
				</div>

				<div class="btn-toolbar" style=" padding: 10px; background-color: #fafafa;border-radius: 0 0 2px 2px;">
							<button type="reset" class="btn-inverse btn pull-left">เคลียร์ข้อมูล</button>
							<button class="btn-success btn pull-right">บันทึก</button>
				</div>

			</div>
			</form>
		</div><!-- body -->


		</div> <!-- part 1 -->






















		<div class="info-tile tile-info md-3" > <!-- กำหนดกรอบสีฟ้าทั้งกรอบ-->
        <div class="col-md-12">
        <div class="info-tile tile-info md-3" >


          <div class="tile-heading">
                <span class="da-panel-title" >
                  <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
              <strong  style="font-size: 130%;">แสดงรายการ<br/></strong>
            </span>
          </div>

              <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
          <div class="panel-body" style=" border: 1px solid #fafafa;">
          <br/>
            <table id="example" class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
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
                      <?php $image = "";?>
                    <td style="text-align:center;" class="da-tooltip-s" title="คลิกเพื่อจับคู่นิสิต" a >
                      <?php echo $image;?>
                      <a class="fancy" href="<?php echo $path."c_define_SR/showListDefinePeriod/$rdfp->dfp_id";?>">
                      <?php echo $rdfp->af_topic;?>
                      <?php echo "<br/>( ".(($rdfp->dfp_pre_assess==0)?"หลังเรียน":"ตามช่วงเวลา")." - ".transDate($rdfp->dfp_date_start)." - ".transDate($rdfp->dfp_date_end)." <sup>".transDate($rdfp->dfp_date_close)."</sup> )"; ?>
                      </a>
                    </td>
                    <td style="text-align:center;">
                      <img style='margin-right:8px;' onclick='update_definePeriod("<?php echo $rdfp->dfp_id;?>");' title='แก้ไข' class='da-tooltip-s link' src='<?php echo base_url().$this->config->item('icon_color');?>application_edit.png'/>
                      <img title='ลบ' class='da-tooltip-s link' onclick='delete_definePeriod("<?php echo $rdfp->dfp_id;?>");' src='<?php echo base_url().$this->config->item('icon_color');?>bin_closed.png'/>
                    </td>
                  </tr>
                <?php }?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
		</div>
	</div> <!-- col head-->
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
	});/*
	function getStudent(){
		var request = $.ajax({
		  url: "<?php echo base_url();?>index.php/ams/AMP2/c_define_SR/test_ajax",
		  type: "POST",
		  data: { acY : '' },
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
		$("#radio1").click(function() {
			getStudent();
		});
	});

	*/
function onchange_trigger(e){
	select_value = $(e).val();
	if(select_value==1){
		$(".dynamic").hide();
		$("#dynamic_obj1").show();
	}else if(select_value==2){
		$(".dynamic").hide();
		$("#dynamic_obj2").show();
	}
}

$(document).ready(function () {
	
	//ส่วนของ year
	
	$("#year").change(function(){
		var year_id = 	$(this).val();
		$.ajax({
			url: "<?php echo base_url()."index.php/ams/AMP2/c_define_SR/round_session";?>",
			type: "post",
			//dataType: "json",
			data: { year:year_id },
			success: function(data){
				$("#round").html(data);
			}
		});
		
	});
	$("#round").change(function(){
		var round_id = 	$(this).val();
		$.ajax({
			url: "<?php echo base_url()."index.php/ams/AMP2/c_define_SR/round_session_person";?>",
			type: "post",
			//dataType: "json",
			data: { round:round_id },
			success: function(data){
				$("#name").html(data);
			}
		});
		
	});
	
	
	
	//ปิดส่วน year
	//jquery start here
	$("#selector1").on('change',function(){
		//jquery ajax request start here it call calback function
		$( "#container_div" ).html( "Loading ..." );
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/ams/c_base_data/ajax_data";?>", //path to controller that you want to get some data in this sample = 10.51.4.15/segroup/index.php/ams/c_base_data/ajax_data
		  method: "POST",
		  //$(this).val = current select value
		  data: { id : $(this).val() , select_id : 1 }, //data and payload that you want to send to controller  { _name : _value, ... }
		  dataType: "html"
		});

		request.done(function( msg ) { //if request success data will return from controller
		  $( "#container_div" ).html( msg ); //use returned data to replace html code
		});

		request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
		  alert( "Request failed: " + textStatus );
		});
	});

	$("#selector2").on('change',function(){
		//jquery ajax request start here it call calback function
		$( "#container_div" ).html( "Loading ..." );
		var request = $.ajax({
		  url: "<?php echo base_url()."index.php/ams/c_base_data/ajax_data2";?>", //path to controller that you want to get some data in this sample = 10.51.4.15/segroup/index.php/ams/c_base_data/ajax_data
		  method: "POST",
		  //$(this).val = current select value
		  data: { id : $(this).val() , select_id : 2 }, //data and payload that you want to send to controller  { _name : _value, ... }
		  dataType: "html"
		});

		request.done(function( msg ) { //if request success data will return from controller
		  $( "#container_div" ).html( msg ); //use returned data to replace html code
		});

		request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
		  alert( "Request failed: " + textStatus );
		});
	});
});

</script>
