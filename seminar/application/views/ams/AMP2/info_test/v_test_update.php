<div class="panel panel-default" data-widget='{"draggable": "false"}'>
  <div class="panel-heading">
    <h2>ฟอร์ม</h2>
    <div class="panel-ctrls"></div>
  </div>
  <div class="panel-editbox" data-widget-controls=""></div>
  <div class="panel-body">
    <?php
      foreach ($rs_t->result() as $row) { ?>
    <div class="col-md-6">
    <form action="<?php echo site_url('sms/c_test/update')?>" method="post" class="form-horizontal row-border">
      <input type="hidden" name = "id" value="<?php echo $row->id;?>">
      <div class="form-group">
        <label class="col-sm-2 control-label">ชื่อ</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" placeholder="กรอกชื่อ-นามสกุล" name="name" value= "<?php echo $row->name;?>">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-2 control-label">เพศ</label>
        <div class="col-sm-8">
          <label class="radio-inline icheck">
            <input type="radio" id="inlineradio1" value="ชาย" name="sex" <?php echo ($row->sex == 'ชาย') ? 'checked' : '';?>> ชาย
          </label>
          <label class="radio-inline icheck">
            <input type="radio" id="inlineradio2" value="หญิง" name="sex" <?php echo ($row->sex == 'หญิง') ? 'checked' : '';?>> หญิง
          </label>
        </div>
      </div>
      <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5">
          <button class="btn-default btn">ยกเลิก</button>
        </div>
        <div class="col-md-6">
          <button class="btn-primary btn" type="submit">บันทึก</button>
        </div>
        <div class="col-md-1"></div>
      </div>
    </form>
    </div>
    <?php } ?>
    </div>
</div>
