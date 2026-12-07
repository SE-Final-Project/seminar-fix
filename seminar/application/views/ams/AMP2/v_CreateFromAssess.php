



<style type="text/css">
        .chosen-container { width: 300px !important; }
</style>
<!-- 
<div class="grid_1">
        <div class="da-panel-widget" style="border-top-left-radius:40px; border-bottom-left-radius:40px;">
            <h2 style="margin-bottom: 0px;"> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;"> ตัวเลือกแบบประเมิน</b></h2>
            <div style="text-align:left;border-bottom: solid 2px;"></div>
            <div style="text-align:left;border-bottom: solid 2px;"></div>   
            
            </br>
            
            <ul class="da-summary-stat">
                <li>
                    <a href="<?php echo base_url();?>index.php/AMP/regist/c_FormAssess/fa_input">
                        <span class="da-summary-icon" style="background-color:#FF8C00;">
                            <img src="<?php echo base_url();?>images/icons/white/32/documents_1.png" />
                        </span>
                        <span class="da-summary-text" onclick="createf()">
                            <span class="value">สร้างแบบประเมิน</span>
                        </span>
                            &nbsp;&nbsp;<label style="color:black">Create Assessment</label>
                        </br>
                    </a>
                </li>
            </ul>

            <ul class="da-summary-stat">
                <li>
                   <a href="<?php echo base_url();?>index.php/AMP/regist/c_FormAssess/fa_list">
                        <span class="da-summary-icon" style="background-color:#8B4513;">
                            <img src="<?php echo base_url();?>images/icons/white/32/list.png" />
                        </span>
                        <span class="da-summary-text" onclick="createf()">
                            <span class="value">รายการแบบประเมิน</span>
                        </span>
                            &nbsp;&nbsp;<label style="color:black">List Assessment</label>
                        </br>
                    </a>
                </li>
            </ul>
        </br>
        </div>
    </div> -->

        <!-- DETAIL -->
        
        <div class="col-md-12">
            <div class="panel panel-teal" data-widget='{"draggable": "false"}'>
            <h1 style="margin-bottom: 0px;"> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b> สร้างแบบการประเมิน</b></h1>
            <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
             <div class="da-panel ">
                
                <?php echo form_open($this->config->item("amp_path_regist")."c_FormAssess/fa_insert","class='da-form'");?>
                   
                    <section id="sec1">
                    <fieldset class="da-form-inline" style="border-color:#3399cc;">
                    <legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>ข้อมูลแบบประเมิน</b></legend>
                    <div class="da-form-row">
                        <label  style="width:250px" > <b>ชื่อแบบประเมินตามรายงาน <span class="required"> :</span> <br> <span style="margin: 2px; font-weight: bold; color: #0000FF;" > (ผู้สร้างแบบประเมินเป็นผู้เห็น) </span></b> </label>
                            <div class="da-form-item small">
                                <input name="nameInformol" type="text" class="da-tooltip-s required" placeholder="เช่น ว.03 ว.04" original-title="กรุณากรอกชื่อแบบประเมิน">
                            </div>
                    </div>

                    <div class="da-form-row">
                        <label  style="width:250px" > <b>ชื่อแบบประเมินสำหรับผู้ตอบ <span class="required"> :</span> <br> <span style="margin: 2px; font-weight: bold; color: #0000FF;" > (ผู้ตอบแบบประเมินเป็นผู้เห็น)</span></b> </label>
                            <div class="da-form-item small">
                                <input name="nameformol" type="text" class="da-tooltip-s required" placeholder="เช่น แบบประเมินผลการจัดการเรียนการสอนรายวิชา " original-title="กรุณากรอกชื่อแบบประเมินที่เป็นทางการ">
                            </div>
                    </div>

                    <div class="da-form-row">
                        <label  style="width:250px" > <b> คำชี้แจง <span class="required"> :</b> </label>
                            <div class="da-form-item small">
                                  <textarea name="rule" class="da-tooltip-s required" placeholder="อธิบายคำชี้แจงการทำแบบประเมิน" original-title="กรุณากรอกคำชี้แจงของแบบประเมิน"></textarea>
                            </div>
                       </div>

                    <div class="da-form-row">
                        <label  style="width:250px" > <b> รายละเอียด  :</b> </label>
                            <div class="da-form-item small">
                                <textarea name="detail" class="da-tooltip-s required" placeholder="อธิบายรายละเอียดการทำแบบประเมิน" original-title="กรุณากรอกรายละเอียดของแบบประเมิน"></textarea>
                            </div>
                    </div>
                    <div class="da-form-row">
                        <label  style="width:250px" > <b> คำขึ้นต้นองค์ประกอบ :</b> </label>
                            <div class="da-form-item small">
                                <?php
                                    $js = "id=\"ts_id\" class=\"required\"";
                                     echo form_dropdown('ts_id', $data,"aaa", "class='chzn-select'  style='width:10%;' ",$js);
                                ?>

                            </div>
                       </div>
                     

                    <div class="da-panel-content" >
                    <div class="da-button-row">
                        <input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="บันทึก" />
                        <input type="reset" id="clear"  class="da-button left gray" name="clear" value="เคลียร์ข้อมูล" />
                    </div>
                    </div>
                </section > 
               
                <?php echo form_close();?>
            </div>


                
