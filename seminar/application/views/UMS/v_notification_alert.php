<div class="container-fluid">
    <div data-widget-group="group1">
        <div class="row" >
            <div class="col-sm-12" >
                <div class="panel panel-default" data-widget='{"draggable": "false"}'>
                    <div class="panel-heading">
                        <h2>แจ้งเตือนผู้ใช้</h2>
                        <div>
                            <span data-actions-container="" data-action-collapse='{"target": ".panel-body"}' style="float:right"></span>
                        </div>
                    </div>

                    <div class="panel-body">
                        <form class="form-horizontal" id="ns-ums-form" method="post" >
                            <div class="form-group">
                                <label for="blood_name" class="col-sm-3 control-label"> แจ้งเตือนจนถึง</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control datetimepicker1" id="checkin" name="checkin" placeholder="" value="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="state_name" class="col-sm-3 control-label"> หัวเรื่องที่แจ้ง</label>
                                <div class="col-sm-6">
                                    <textarea id="state_name" name="state_name" class="form-control" maxlength="250"></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="blood_name_en" class="col-sm-3 control-label"> ข้อความ</label>
                                <div class="col-sm-6">
                                    <textarea id="message" name="message" class="form-control" maxlength="250"></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="blood_name_en" class="col-sm-3 control-label"> ข้อความส่วนแจ้งเตือนเวลา</label>
                                <div class="col-sm-6">
                                    <textarea id="text_count_down" name="text_count_down" class="form-control" maxlength="250"></textarea>
                                </div>
                            </div>

                            <input type="hidden" id="no_usid" name="no_usid" value="<?php echo $this->session->userdata('UsID');?>">
                            <div class="row">
                                <div class="col-sm-6">
                                    <button class="<?php echo $this->config->item('cls_clear');?> btn" type="reset"><?php echo $this->config->item('txt_clear');?></button>
                                    <?php ?>
                                    <a href="<?php echo site_url();?>" class="<?php echo $this->config->item('cls_cancel');?> btn"><?php echo $this->config->item('txt_cancel');?></a>
                                    <?php ?>
                                </div>
                                <div class="col-sm-6">
                                    <button class="<?php echo $this->config->item('cls_save');?> btn pull-right" ><?php echo $this->config->item('txt_save');?></button>
                                </div>

                            </div>
                        </form>
                    </div><!--panel-body-->
                </div><!--panel-default-->
            </div><!--col-sm-12-->
        </div><!--row-->
    </div><!--group1-->
</div><!--container-fluid-->


<script type="text/javascript">
    $(function () {
        $('.datetimepicker1').datetimepicker();
    });
</script>