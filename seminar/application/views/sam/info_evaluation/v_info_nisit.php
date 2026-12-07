<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!--
* v_info_nisit
* Display Seminar result
* @input
* @output Seminar result
* @author Siwakorn
* @Create Date 2560-8-24
-->

<style>
  #col1{
    color: #e6e6e6;
  }
  #col2{
    color: #e6e6e6;
  }
  #col3{
	color: #e6e6e6;
      }
  #col4{

  }
  #col5{
    color: red;
  }
</style>

<div class="panel panel-bluegray">
  <!--<div class="panel-heading">
    <h2>ขั้นตอนการสัมมนา</h2>
    <div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
  </div>-->
  <div class="panel-editbox" ></div>
  <div class="panel-body">
    <div class="row">
      <label class="col-sm-4 control-label" id="col1">
        <b>ขั้นตอนที่ 1</b><br>
        เสนอเรื่องสัมมนา
      </label>
      <label class="col-sm-4 control-label" id="col2">
        <b>ขั้นตอนที่ 2</b><br>
        ส่งคำขอขึ้นสัมมนา
      </label>
    <!--
      <label class="col-sm-4 control-label" id="col3">
        <b>ขั้นตอนที่ 3</b><br>
        ส่งเอกสารหลังการสัมมนา
      </label>
    -->
      <label class="col-sm-4 control-label" id="">
        <b>ขั้นตอนที่ 3</b><br>
        ดูผลการศึกษา
      </label>
    </div>
  </div>
</div>

    <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
      <div class="panel-heading">
        <h2>ดูผลการศึกษา</h2>
        <div class="panel-ctrls" data-actions-container="" ></div>
      </div>
      <div class="panel-editbox" data-widget-controls=""></div>
      <div class="panel-body">

    <form action="" class="form-horizontal row-border">
		<h1 id="col5"><center>รอผลการศึกษา</center></h1>
    </form>
  </div>
</div>
