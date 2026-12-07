<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->
<div data-widget-group="group1">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" data-widget='{"draggable": "false"}'>
                <div class="panel-heading">
                    <h2>อนุมัติเรื่องที่สัมมนา </h2> <!--หัวข้อ-->
                </div>
          <div class="panel-body">
            		<div class="form-group">
                    <div class="row">
                      <div class="col-md-7">
                        <h5>ชื่อหัวข้อเรื่อง</h5> <!--เรื่อง-->
                      </div>
                      <div class="col-md-4">
                        <h5>ธีม</h5>
                      </div>
                    </div><!-- row -->
                      <div class="col-md-7">
						                  <input type="text" class="form-control" id="focusedinput" placeholder="Default Input" disabled="" >
                      </div>
