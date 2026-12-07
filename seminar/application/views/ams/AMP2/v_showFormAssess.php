<?PHP
/*
* v_showFormAssess
* Display show detail assess form
* @author	Wanichaya
* @Create Date 2562-02-07
*/
?>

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
      // sendForm(url,{afId:id},'post');
      $('#ex-frm').prop('action',url);
      $('<input>').attr({
        type: 'hidden',
        name: 'afId',
        value: id
      }).appendTo('#ex-frm');
      $('#ex-frm').submit();
    }
    break;
    case "delete" :
    if(confirm("ยืนยันการลบใช่หรือไม่?")){
      var url = "<?php $this->config->item('amp_path').'v_showFormAssess/delete_formAssess';?>";
      sendForm(url,{afId:id},'post');
    }
    break;
    //ในฟั่งชั่น onEvent
    //เคสนี้ ถ้า ทำการกดปุ่ม จะแจ้ง ยืนยันการใช้งานใช่หรือไม่ แล้ว เก็บชื่อ path และ url ส่งไปที่ controllo ใน method
    //confirmFormAssess ไว้ที่ตัวแปร url
    //ส่ง url แบบ post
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
$(document).ready(function(){




  $('.id_del').on('click',function(){
    if(confirm("ต้องกาลบใช่หรือไม่?")){
      $.post("<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/delete_formAssess",{afId:$(this).val()},function(data,b){
        console.log("<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/delete_formAssess");
      });
      location.reload();
    }
  });
  $('.c_edit').on('click',function(){
    if(confirm("ต้องการแก้ไขใช่หรือไม่?")){
      var id = $(this).val();
      $.post("<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/showFormAssess",{afId:id},function(data){
      })
    }
  })
  $('.c_copy').on('click',function(){
    if(confirm("ต้องการคัดลอกใช่หรือไม่?")){
      var id = $(this).val();
      $.post('<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/copyFormAssess',{afId:id},function(data){
      })
      location.reload();
    }
  })
  $('.c_use').on('click',function(){
    if(confirm("ยืนยันการใช้งานใช่หรือไม่?")){
      var id = $(this).val();
      $.post('<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/confirmFormAssess',{afId:id},function(data){
        alert(data);
      })
      //location.reload();
    }
  })
});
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

<script type="text/javascript">
$(function() {
  $("#afTopic").on('keyup', function() {
    $("#div_afTopic").removeClass("has-error");
  });
  $("#afName").on('keyup', function() {
    $("#div_afName").removeClass("has-error");
  });
  $("#afDetail").on('keyup', function() {
    $("#div_afDetail").removeClass("has-error");
  });
  $("#summernote").on('keyup', function() {
    $("#div_summernote").removeClass("has-error");
  });
  $("#el").on('keyup', function() {
    $("#div_el").removeClass("has-error");
  });


  /*Reset data in form "btn_reset"*/
  $("#btn_reset").on('click', function() {
    $("#afTopic").val();
    $("#afName").val();
    $("#afDetail").val();
    $("#summernote").val();
    $("#el").val();

    document.getElementById("alert-info").style.display = "none";
  });
});

function chk_validation(){
  var form = document.getElementById("frm_save");
  var chk_valid =0;
  if(form.afTopic.value == "" ) {
    $("#div_afTopic").addClass("has-error");
    chk_valid++;
  }

  if(form.afName.value == "" ) {
    $("#div_afName").addClass("has-error");
    chk_valid++;
  }

  if(form.afDetail.value == "" ) {
    $("#div_afDetail").addClass("has-error");
    chk_valid++;
  }

  if(form.summernote.value == "" ) {
    $("#div_summernote").addClass("has-error");
    chk_valid++;
  }

  if(form.el.value == "" ) {
    $("#div_el").addClass("has-error");
    chk_valid++;
  }
  if(chk_valid == 0){
    console.log('year!!');
    return true;
  }else{
    return false;
  }
}//end chk_validation

</script>


  <div class="col-md-12">
    <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
      <!-- สร้างแบบประเมินหัวข้อ-->
      <div class="panel-heading panel_table_iserl" style="font-weight:bold">
        สร้างแบบประเมิน
      </div>
      <!-- หัวข้อแบบประเมิน จบ-->

      <!-- สร้างแบบประเมินหัวข้อ-->
	<div class="panel-body">
      <br/>
      <form class="form-horizontal row-border" id="frm_save"  method="post" action="<?php echo base_url() ?>index.php/<?php echo $this->config->item("amp_path");?>/c_formAssess/insert_formAssess" >

        <div class="col-md-12" id="div_afTopic">
          <label for="afTopic" class="col-sm-2 control-label">  ชื่อที่ใช้แสดง
            <span class='required' onclick='openExample();' style="color: #dd191d;" >*</span></label>
            <div class="col-sm-8">
              <input type="text" class="form-control" name="afTopic"  id="div_tsName" placeholder="ชื่อแบบประเมินที่ใช้แสดงบนหัวกระดาษประเมิน.." value="<?php echo $topic;?>">
              <?php if(isset($data)){ ?>
                <input type="hidden" name="cf" value="<?php echo $cf;?>" />
                <input type="hidden" name="show"  value="<?php echo $show;?>" />
                <input type="hidden" name="afId" value="<?php echo $id;?>" />
              <?php } ?>
            </div>
          </div>
		  <div class="col-md-12"><br></div>

          <div class="col-md-12" id="div_afName">
            <label for="afName" class="col-sm-2 control-label"> ชื่อตามรายงาน
              <span class='required' style="color: #dd191d;" >*</span></label>
              <div class="col-sm-8">
                <input type="text" class="form-control" name="afName"  id="afName" placeholder="ชื่อแบบประเมินตามเอกสารรายงาน.." value="<?php echo $name;?>">
              </div>
          </div>
		  <div class="col-md-12"><br></div>
			
            <div class="col-md-12" id="div_afDetail">
              <label class="col-sm-2 control-label"> รายละเอียด<span class='required' style="color: #dd191d;" >*</span></label>
              <div class="col-sm-8">
                <textarea name="afDetail" class="form-control autosize" placeholder="รายละเอียดของแบบประเมิน.." id="afDetail"><?php echo $detail;?></textarea>
              </div>
            </div>
			<div class="col-md-12"><br></div>
			
            <div class="col-md-12" id="div_summernote">
              <label class="col-sm-2 control-label"> คำชี้แจง<span class='required' style="color: #dd191d;" >*</span></label>
              <div class="col-sm-8">
                <textarea name="afExplains" class="form-control autosize" placeholder="รายละเอียดของประเมิน.." id="summernote"><?php echo $explains;?>
                </textarea>
              </div>
            </div>
			<div class="col-md-12"><br></div>

            <div class="col-md-12" id="div_el">
              <label class="col-sm-2 control-label">คำขึ้นต้นส่วน <span class='required' style="color: #dd191d;" >*</span></label>
              <div class="col-sm-8">
                <?php
                echo form_dropdown('tsId',$ts,$tsId," id='el' class='populate'");
                ?>
              </div>
            </div>
			<div class="col-md-12"><br></div>
              <div class="col-xs-12">
                <button style="margin:5px" type="reset" class="btn btn-inverse btn_iserl tooltips" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล">เคลียร์</button>
                <button style="margin:5px" type="button" class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" id="submit_btn">บันทึก</button>
              </div>
			<br><br>

          </form>
		  </div>
        </div><!-- <div class="panel-body" style=" border: 1px solid #fafafa;"> จบ-->



        </div>

      <div class="col-md-12">
        <div class="panel panel-bluegray" data-widget-group="group1" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
          <div class="panel-heading panel_table_iserl" style="font-weight:bold">
            รายการแบบประเมิน
            <div class="panel-ctrls"></div>
          </div>

          <div class="panel-body" >
            <table id="example" class="table table-striped table-bordered table_iserl no-footer table-hover dataTable-Export" cellspacing="0" width="100%">
              <thead>
                <tr class="info">
                  <th style="text-align:center;">ลำดับ</th>
                  <th style="text-align:center;width:50%;">รายการ</th>
                  <th style="text-align:center;width:15%;">วันที่ปรับปรุง</th>
                  <th style="text-align:center;width:25%;">ดำเเนินการ</th>
                  <th style="text-align:center;width:10%;">ตัวอย่างแบบประเมิน </th>
                </tr>
              </thead>
              <tbody>
                <?php $i=0;foreach($af->result() as $row){ ?>
                  <tr>
                    <td style="text-align:center;"><?php echo ++$i;?></td>
                    <td >
                      <a class="da-tooltip-s" title="คลิกเพื่อสร้างรูปแบบการประเมิน" href="<?php echo site_url().'/'.$this->config->item('amp_path');?>c_formAssess/defineAssessForm/<?php echo $row->af_id;?>" >
                        <?php echo $row->af_name." - ".$row->af_topic;?>
                      </a>
                    </td>
                    <td style="text-align:center;"><?php echo transDate($row->af_date);?></td>

                    <td>
                      <center>

                        <button class="btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" onclick="onEvent('<?php echo $row->af_id ;?>','edit')" value="<?php echo $row->af_id ;?>"></button>&nbsp;

                        <button class="btn btn-social btn-google btn_iserl tooltips fa fa-clipboard" title="คลิกปุ่มเพื่อคัดลอกข้อมูล" value="<?php echo $row->af_id ;?>"></button>&nbsp;

                        <!-- <button class="btn  btn-btn  btn-inverse btn-xs" > <a href="<?php echo site_url().'/'.$this->config->item('amp_path')."c_sequen_weight/showSequenSA/".$row->af_id?>" ><span style="color: #ffffff;" ><i title="จัดลำดับ" class="fa <?php echo $this->config->item('ams_bt_puzz');?> link"  /></i></span>  </a>
                        </button>--> &nbsp;&nbsp;







                        <?php if($row->af_confirm == 0){ ?>

                          <!-- ถ้า confirm == 0 ให้ส่งค่าไปที่ confirmAssessForm  -->
                          <!-- สถานะ = 0 คือ ยังไม่ประเมิน  -->
                          <!-- มันก็จะส่งค่าไปยัง js ผ่าน onEvent -->
                          <!-- ปุ่มติ๊กถูกเขียว -->
                          <button class="btn btn-success btn-xs c_use" value="<?php echo $row->af_id ;?>" title="การใช้งาน"  /> <i class="fa <?php echo $this->config->item('ams_bt_ch');?>" ></i></button>&nbsp;
                        <?php } else { ?>
                          <!-- ถ้าไม่ != 0 ให้แสดง ว่ายังไม่ประเมิน -->
                          <!-- แสดงปุ่มทีบ-->
                          <i class="fa <?php echo $this->config->item('ams_bt_chsq');?>" ></i>&nbsp;
                        <?php } ?>
                        <!-- จบ -->
                        <!-- +++ -->
                        <!-- +++ -->






                        <?php if(is_null($row->dfp_id) && is_null($row->asr_id)){ ?>
                          <button class="btn btn-danger btn-ml" title="ลบ" class="da-tooltip-s link"
                          value="<?php echo $row->af_id; ?>" ><i class="ti ti-close"></i></button>
                        <?php } else { ?>
                          <button class="btn disabled btn-danger btn-ml" > <i class="ti ti-close"></i></button>
                        <?php } ?>

                      </center>
                    </td>
                    <td>
                      <center>
                        <a href="<?php echo site_url().'/'.$this->config->item("amp_path");?>c_formAssess/showExAss/<?php echo $row->af_id;?>" target="_blank">

                            <button class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" title="คลิกปุ่มเพื่อดูรายละเอียด" />
                          </button>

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
<form id="ex-frm" method="post">
</form>
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
  $("#el").select2({width: '100%'});
  $('#summernote').summernote({
    height: "300px"
  });
});
var flag = false;
$(document).ready(function(){
  $("#submit_btn").on('click',function(event){
    if(chk_validation()){
      //jquery ajax request start here it call calback function
      var request = $.ajax({
        url: "<?php echo base_url()."index.php/ams/AMP2/c_formAssess/checkName";?>",
        method: "POST",
        //$(this).val = current select value
        data: { afName : $("#afName").val() },
        dataType: "html"
      });

      request.done(function( msg ) { //if request success data will return from controller
        console.log(msg);
        if ( msg.trim() == "true"){
          if(confirm("ตรวจพบชื่อแบบประเมินซ้ำ ต้องการบันทึกใช่หรือไม่?")){
            $("#frm_save").submit();
            flag = true;
          }else{
            flag = false;
          }

        }else{
          $("#frm_save").submit();
        }

      });

      request.fail(function( jqXHR, textStatus ) { // if cannot request to controller
      });
    }

  });
});
</script>
