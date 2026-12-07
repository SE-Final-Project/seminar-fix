<!-- include swal -->
<!-- [START] include swal -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js" integrity="sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js" integrity="sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" integrity="sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" integrity="sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js" integrity="sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=" crossorigin="anonymous"></script>
<!-- [END] include swal -->
<!-- end include -->

<!-- SE seminar and assess management system
 * Create by: Kamonchanok Khotudor
 * Date: 27-9-2016
 -->
  <!--
  * v_showDefinePeriod
  * @input 
  * @output -
  * @author patipan jeerararuensuk
  * @Create Date 2561-02-01
-->
<script>
	$(document).ready(function(){
	 	document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            console.log("safdasfdsdf");
            e.preventDefault();
            swal({
                title: "บันทึกสำเร็จ !",
                text: "บันทึกข้อมูลกำหนดช่วงเวลาประเมินเรียบร้อย",
                type: "success",
                showCancelButton: false,
                confirmButtonText: 'ตกลง',
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm) {
                form.submit();
            });
        });

	 });//END button success
	$(document).ready(function(){
	 	$('.delete_data').on('click', function(e) {
            var delete_btn = this;
            e.preventDefault();
            swal({
                title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                text: "คุณต้องการลบข้อมูลกำหนดช่วงเวลาประเมินใช่หรือไม่ !",
                type: "error",
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'ตกลง',
                cancelButtonText: "ยกเลิก",
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm) {
                if (isConfirm) { //ลบข้อมูล
                    swal({
                        title: 'ลบข้อมูลสำเร็จ!',
                        text: 'ลบข้อมูลกำหนดช่วงเวลาประเมินเรียบร้อย',
                        type: 'success'
                    }, function() {
                    	// alert (delete_btn.href);
                        window.location = delete_btn.href;
                    });

                } else {
                    swal("ยกเลิกการลบข้อมูล", "คุณได้ยกเลิกการลบข้อมูลเรียบร้อย", "");
                }
            });
        });
	 });//END button Delete table session_seminar
</script>
<?php
	$flag_name = array('แบบประเมินสัมนาที่อาจารย์ประเมินนิสิต','แบบประเมินสัมนาที่อาจารย์ประเมินพิธีกร','แบบประเมินสัมนาที่อาจารย์ที่ปรึกษาประเมินนิสิต','แบบประเมินสัมนาที่นิสิตประเมินอาจารย์ที่ปรึกษา');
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

		<div class="panel panel-primary" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_table_iserl">
				<h2><b>กำหนดช่วงเวลาประเมิน</b></h2>

						<div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' 
							data-actions-container="" 
							data-action-collapse='{"target": ".panel-body"}'>
					</div>

			</div> <!-- head -->

		<div class="panel-body" style=" border: 1px solid #fafafa;">
			<form class="form-horizontal tabular-form" method="POST" id="form_swal" action="<?php echo site_url("ams/AMP2/Evaluation_period/insert_define_period");?>">
			<div class="form-group">
				<label for="selector1" class="col-sm-2 control-label">ลักษณะ</label>
				<div class="col-sm-8 tabular-border"><select name="flag" id="selector1" class="form-control">
					<option value="0">เลือก</option>
					<option value="1">แบบประเมินสัมนาที่อาจารย์ประเมินนิสิต</option>
					<option value="2">แบบประเมินสัมนาที่อาจารย์ประเมินพิธีกร</option>
					<option value="3">แบบประเมินสัมนาที่อาจารย์ที่ปรึกษาประเมินนิสิต</option>
					<!-- <option value="4">แบบประเมินสัมนาที่นิสิตประเมินอาจารย์ที่ปรึกษา</option> -->
				</select></div>
			</div>
			<div class="form-group">
				<label for="selector1" class="col-sm-2 control-label">แบบประเมิน</label>
				<div class="col-sm-8 tabular-border">
				<select name="afId" class="form-control">
				<option>เลือก</option>
				 <?php
					foreach ($dfpp->result() as $value){ //เลือกแบบประเมิน
				 ?>
				 <option id ="<?php echo $value->af_id; ?>" value = "<?php echo $value->af_id; ?>" name="afId"><?php echo $value->af_name; ?> </option>

				 <?php
					}
				 ?>
				 </select>
 				</div>
			</div>
			<div class="form-group">
				<label for="selector1" class="col-sm-2 control-label">ปีการศึกษา</label>
				<div class="col-sm-2 tabular-border">
				<select name="ssYId" class="form-control">
				<option>เลือก</option>
				 <?php
					foreach($ss_y -> result() as $key=>$value){ //year

				 ?>
				 <option id ="<?php echo $value->ss_id; ?>" value = "<?php echo $value->ss_year; ?>" name="ssYId"><?php echo $value->ss_year+543; ?></option>

				 <?php

				}
				 ?>
				 </select>
				</div>
			
				<label  class="col-sm-2 control-label">รอบที่</label>
				<div class="col-sm-4 tabular-border">
				<div class="input-group">
					<select name="ssDId" class="form-control" id="ss_input" required="true">
						<option value="">เลือก</option>
						<?php foreach ($ss_d->result() as $key => $value) { //รอบที่
							// if($value->ss_year == date("Y"))
							echo "<option value='$value->ss_id'>".fullDateTH3($value->ss_date)."</option>";
						}?>
					</select>
					<?php //print_r($ss_d->result())?>
					<div class="input-group-btn">
					<button type="button" class="btn btn-info" id="search_button"><i class="ti  ti-search"></i></button>
					</div>
				</div>
				</div>
			</div>

			<div class="form-group">
				<label for="focusedinput" class="col-sm-2 control-label">วันเริ่มต้น</label>
				<div class="col-sm-2 tabular-border">
					<input type="text" name="start" class="form-control datepicker_me" id="start" required="true">
				</div>
				<div class="col-sm-2">
					<p class="help-block">วันที่เริ่มการประเมิน</p>
				</div>
			
				<label for="focusedinput" class="col-sm-2 control-label">วันที่สิ้นสุด ( แสดงผล )</label>
				<div class="col-sm-2 tabular-border">
					<input type="text" name="end_show" class="form-control datepicker_me" id="end_show" required="true">
				</div>
				<div class="col-sm-2">
					<p class="help-block">เฉพาะแสดงผล</p>
				</div>
			</div>

			<div class="form-group">
				<label for="focusedinput" class="col-sm-2 control-label">วันที่สิ้นสุด ( ใช้งาน )</label>
				<div class="col-sm-2 tabular-border">
					<input type="text" name="end" class="form-control datepicker_me" id="end" required="true">
				</div>
				<div class="col-sm-2">
					<p class="help-block">วันสิ้นสุด</p>
				</div>
			</div>
			
				<div class="btn-toolbar" style=" padding: 10px; border-radius: 0 0 2px 2px;">
					<button type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" >เคลียร์</button>
					<button type="submit" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" >บันทึก</button>
				</div>
			
		</form>
		</div> <!-- part 1 -->
	</div> <!-- col head-->
</div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary" data-widget='{"draggable": "false"}'>


          <div class="panel-heading panel_table_iserl">
              <h2>รายการกำหนดช่วงเวลาประเมิน</h2>
              <div class="panel-ctrls"></div>
          </div>

          <div class="panel-body" style=" border: 1px solid #fafafa;">
            <table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
              <thead>
                  <tr class="info">
                    <th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
                    <th style="text-align:center;width:15%;"><b>ปีการศึกษา</b></th>
                    <th style="text-align:center;width:70%;"><b>รายการ ( ช่วงเวลา )</b></th>
                    <th style="text-align:center;width:10%;"><b>เครื่องมือ</b></th>
                  </tr>
                </thead>
                <tbody>


                  <?php $nDfp=0;foreach($dfp->result() as $rdfp){ //ckeck year ?>
                  <?php if($rdfp->dfp_year > 2015){ ?>
                  <tr>
                        <td style="text-align:center;"><?php echo ++$nDfp;?></td>
                        <td style="text-align:center;"><?php echo $rdfp->dfp_year+543?></td>
                      <?php $image = "";?>
                    <td style="text-align:left;" class="da-tooltip-s" title="คลิกเพื่อจับคู่นิสิต" a >
                      <?php echo $image;?>
                      <a class="fancy" href="<?php echo $path."Evaluation_period/show_list_define_period/$rdfp->dfp_id";?>">
                      <?php echo $rdfp->af_topic;?>
                      </a>
                    </td>
                    <td><center>
						<!-- <a href="<?php echo base_url()."index.php/".$this->config->item('amp_path')."Evaluation_period/editDefinePreiod/".$rdfp->dfp_id?>" name="edit_data">
							<button class="btn  btn-warning  btn-ml"> <i class="fa fa-edit" data-trigger="hover" title="แก้ไขหัวข้อสัมนา"></i></button>
						</a> -->
						<a href="<?php echo base_url()."index.php/".$this->config->item('amp_path')."Evaluation_period/delete_define_Period/".$rdfp->dfp_id?>" class="delete_data">
							<button class="btn btn-danger btn_check_iserl tooltips ti ti-close" title="ลบ">
								
							</button>
						<!--<img src="" class="tooltips" name="del" id="del" data-trigger="hover"  title="ลบหัวข้อสัมมนา"  /> --></a></center>
						</td>
                  </tr>
                <?php } ?>
                <?php }?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
</div>


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">รายชื่อผู้สัมนา</h4>
      </div>
      <div class="modal-body" id="body_content">

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">


<?php if(isset($data)){ ?>
	$("input[name=dfinish]").datepicker('option', {minDate:"<?php echo $dend;?>"});
<?php } ?>


function onchange_trigger(e){
	select_value = $(e).val();
	if(select_value==1){ // onchange_trigger
		$(".dynamic").hide();
		$("#dynamic_obj1").show();
	}else if(select_value==2){
		$(".dynamic").hide();
		$("#dynamic_obj2").show();
	}
}

$(document).ready(function () {
	$('#search_button').on('click', function(){
		var url = "<?php echo site_url("ams/AMP2/Evaluation_period/get_std_by_ss");?>";
		var ss_input = $('#ss_input').val();
		if(ss_input){
			$.post(url, {ssId:ss_input} , function(data, textStatus) {
				var list_me = $('<ol/>');
			  	if(data.status){ //เลือกรอบ
			  		$.each(data.data,function(index,val){
			  			list_me.append($('<li/>', {text: val.ps_name }));
			  		});
			  	}else{
			  		list_me.append($('<li/>', {text: 'ไม่พบข้อมูล' }));
			  	}
			  	$('#body_content').html(list_me);
			}, "json");
			$('#myModal').modal('show');
		}else{
			alert("กรุณาเลือกรอบที่");
		}

	});
	var d = new Date();
	var toDay = d.getDate() + '/' + (d.getMonth() + 1) + '/' + (d.getFullYear()+543);
	$(".datepicker_me").datepicker({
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

	$(".datepicker_me").change(function (){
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
	//ส่วนของ year

	$("#year").change(function(){
		var year_id = 	$(this).val();
		$.ajax({
			url: "<?php echo base_url()."index.php/ams/AMP2/Evaluation_period/round_session";?>",
			type: "post",
			//dataType: "json",
			data: { year:year_id },
			success: function(data){
				$("#round").html(data);
			}
		});

	});
	$("#round").change(function(){ // ส่วนของรอบ
		var round_id = 	$(this).val();
		$.ajax({
			url: "<?php echo base_url()."index.php/ams/AMP2/Evaluation_period/round_session_person";?>",
			type: "post",
			//dataType: "json",
			data: { round:round_id },
			success: function(data){
				$("#name").html(data);
			}
		});

	});
	$("#round").change(function(){
		var round_id = 	$(this).val();
		$.ajax({
			url: "<?php echo base_url()."index.php/ams/AMP2/Evaluation_period/round_session_group";?>",
			type: "post",
			//dataType: "json",
			data: { round:round_id },
			success: function(data){
				$("#group").html(data);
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
// end
});

</script>
