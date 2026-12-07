<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<style>
  #col1{
    color: #e6e6e6;
  }
  #col2{

      }
  #col3{
    color: #e6e6e6;
  }
  #col4{
    color: #e6e6e6;
  }
</style>

<script>
  function myFunction() {
      if (confirm("คุณต้องการส่งคำขอขึ้นสัมมนาใช่หรือไม่?")) {
          return true;
      } else {
          return false;
      }
  }
</script>


<div class="panel panel-bluegray">
  <!--<div class="panel-heading">
    <h2>ขั้นตอนการสัมมนา</h2>
    <div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
  </div>-->
  <div class="panel-editbox" ></div>
  <div class="panel-body">
    <div class="row">
      <label class="col-sm-3 control-label" id="col1">
        <b>ขั้นตอนที่ 1</b><br>
        เสนอเรื่องสัมมนา
      </label>
      <label class="col-sm-3 control-label" id="col2">
        <b>ขั้นตอนที่ 2</b><br>
        ส่งคำขอขึ้นสัมมนา
      </label>
      <label class="col-sm-3 control-label" id="col3">
        <b>ขั้นตอนที่ 3</b><br>
        ส่งเอกสารหลังการสัมมนา
      </label>
      <label class="col-sm-3 control-label" id="col4">
        <b>ขั้นตอนที่ 4</b><br>
        ดูผลการศึกษา
      </label>
    </div>
  </div>
</div>

    <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
      <div class="panel-heading">
        <h2>ส่งคำขอขึ้นสัมมนา</h2>
        <div class="panel-ctrls" data-actions-container="" ></div>
      </div>
      <div class="panel-editbox" data-widget-controls=""></div>
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12" style="text-align:center">
            <label style="color: red">*</label>
            <label>กรุณากดปุ่มหากคุณพร้อมสำหรับการขึ้นสัมมนา ผู้จัดการรายวิชาจะนำชื่อของคุณไปจัดลำดับการขึ้นสัมมนาในลำดับถัดไป</label>
          </div>
          </div>
          <br>
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <a href="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."doc_post_document"; ?>">
              <button onclick="return myFunction();" class="btn btn-default btn-block" id="bootbox-demo-3">ส่งคำขอขึ้นสัมมนา</button>
            </a>
          </div>
          <div class="col-md-2"></div>
        </div>
  </div>
</div>
