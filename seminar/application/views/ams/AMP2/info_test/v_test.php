<div class="panel panel-default" data-widget='{"draggable": "false"}'>
  <div class="panel-heading">
    <h2>ฟอร์ม</h2>
  </div>
  <div class="panel-editbox" data-widget-controls=""></div>
  <div class="panel-body">
    <div class="col-md-5">
    <form action="c_test/add" method="post" class="form-horizontal row-border">
      <div class="form-group">
        <label class="col-sm-2 control-label">ชื่อ</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" placeholder="กรอกชื่อ-นามสกุล" name="name">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-2 control-label">เพศ</label>
        <div class="col-sm-8">
          <label class="radio-inline icheck">
            <input type="radio" id="inlineradio1" value="ชาย" name="sex" > ชาย
          </label>
          <label class="radio-inline icheck">
            <input type="radio" id="inlineradio2" value="หญิง" name="sex" > หญิง
          </label>
        </div>
      </div>
      <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5">
          <button class="btn-default btn" type="reset">เคลียร์</button>
        </div>
        <div class="col-md-5">
          <button class="btn-primary btn" type="submit">บันทึก</button>
        </div>
        <div class="col-md-1"></div>
      </div>
    </div>

    <div class="col-md-7">
      <div data-widget-group="group1">
      	<div class="row">
      		<div class="col-md-12">
      			<div class="panel panel-default">
      				<div class="panel-heading">
      					<h2>Data Tables</h2>
      					<div class="panel-ctrls"></div>
      				</div>
      				<div class="panel-body no-padding">
      					<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
      						<thead>
      							<tr>
                      <th style="text-align:center">ลำดับ</th>
                      <th style="text-align:center">ชื่อ</th>
                      <th style="text-align:center">เพศ</th>
                      <th style="text-align:center">แก้ไข</th>
                      <th style="text-align:center">ลบ</th>
      							</tr>
      						</thead>
      						<tbody>
                    <?php
                      if ($rs_t->num_rows()> 0){
                        $i = 0;
                        foreach ($rs_t->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
                          $i++; ?>
                    <tr>
                      <td style="text-align:center"><?php echo $i;?></td>
                      <td><?php echo $row->name;?></td>
                      <td style="text-align:center"><?php echo $row->sex;?></td>
                        <td style="text-align:center">
                          <a href = "<?php echo site_url('sms/c_test/get_update/'.$row->id); ?>">
                            <img src = "<?php echo base_url().$this->config->item('img_edit');?>">
                          </a>
                        </td>
                        <td style="text-align:center">
                          <a href = "#">
                            <!--ส่งการลบไปที่ controller อะไร ฟังก์ชันอะไร-->
                            <img src = "<?php echo base_url().$this->config->item('img_delete');?>">
                          </a>
                        </td>
                    </tr>
                    <?php
                      }
                    } ?>
      						</tbody>
      					</table>
      				</div>
      				<div class="panel-footer"></div>
      			</div>
      		</div>
      	</div>
      </div>
    </div>
  </div>
</div>

<!--<div class="panel-ctrls"></div>-->
<?php /*
      <!--
      <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <tr>
          <th style="text-align:center">ลำดับ</th>
          <th style="text-align:center">ชื่อ</th>
          <th style="text-align:center">เพศ</th>
          <th style="text-align:center">แก้ไข</th>
          <th style="text-align:center">ลบ</th>
        </tr>

        <?php
          if ($rs_t->num_rows > 0){
            $i = 0;
            foreach ($rs_t->result() as $row){ // ลูปเพื่อเอาค่าข้อมูลทีละ row
            $i++; ?>
        <tr>
          <td style="text-align:center"><?php echo $i;?></td>
          <td><?php echo $row->name;?></td>
          <td style="text-align:center"><?php echo $row->sex;?></td>
            <td style="text-align:center">
              <a href = "<?php echo site_url('sms/c_test/get_update/'.$row->id); ?>">
                <img src = "<?php echo base_url().$this->config->item('img_edit');?>">
              </a>
            </td>
            <td style="text-align:center">
              <a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."c_test/delete/".$row->id; ?>">
                <!--ส่งการลบไปที่ controller อะไร ฟังก์ชันอะไร-->
                <img src = "<?php echo base_url().$this->config->item('img_delete');?>">
              </a>
            </td>
        </tr>
        <?php
          }
        } ?>
      </table>
    </div> -->

    */?>
