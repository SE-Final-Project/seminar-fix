<!-- 
	* v_info_book_range_session
	* Display input form set date for booking Seminars
	* @input Array of controller Seminar_session_book_range
	* @output Show Data form database Seminars System
	* @author Chanyapat Arponhirun
	* @Create Date 2566-05-25
-->

<!-- include swal -->
<?PHP
include(dirname(dirname(__FILE__)) . "/v_sam_main.php");
?>
<!-- end include -->

<style>
    /*tab color on data seminar*/
    .h_row {}

    /*tab color on data seminar*/
    .h_row:hover {
        background-color: rgb(232, 232, 232);
        border-style: solid;
    }

    /*tab undetline on tab year data seminar*/
    li.active {
        text-decoration: underline;
    }
</style>

<script>
    //button success data table seminar
    //ปุ่มบันทึกข้อมูลการเปิดจองวันสัมมนา
    $(document).ready(function() {
        document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            swal({
                    title: "บันทึกสำเร็จ !",
                    text: "บันทึกข้อมูลการเปิดจองวันสัมมนาเรียบร้อย",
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

    }); //END button success

    //button delete data table seminar
    //ปุ่มลบข้อมูลในตารางจัดการวันสัมมนา
    $(document).ready(function() {
        $('.delete_data').on('click', function(e) {
            var delete_btn = this;
            e.preventDefault();
            swal({
                    title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                    text: "คุณต้องการลบข้อมูลการเปิดจองวันสัมมนาใช่หรือไม่ !",
                    type: "error",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: "ยกเลิก",
                    closeOnConfirm: false,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        swal({
                            title: 'ลบข้อมูลสำเร็จ!',
                            text: 'ลบข้อมูลการเปิดจองวันสัมมนาเรียบร้อย',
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
    }); //END button Delete table session_seminar

    //button edit data table seminar
    //ปุ่มแก้ไขข้อมูลในตารางจัดการวันสัมมนา
    $(document).ready(function() {
        $('.edit_data').on('click', function(e) {
            var edit_btn = this;
            e.preventDefault();
            swal({
                    title: "ต้องการแก้ไขข้อมูลใช่หรือไม่ ?",
                    text: "คุณต้องการแก้ไขข้อมูลการเปิดจองวันสัมมนาใช่หรือไม่ !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#FFD000',
                    confirmButtonText: 'แก้ไข',
                    cancelButtonText: "ยกเลิก",
                    closeOnConfirm: false,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        // alert (edit_btn.href);
                        window.location = edit_btn.href;

                    } else {
                        swal("ยกเลิกการแก้ไขข้อมูล", "คุณได้ยกเลิกการแก้ไขข้อมูลเรียบร้อย", "");
                    }
                });
        });
    }); //END button Edit table session_seminar

    //button return edit data table seminar
    //ปุ่มย้อนกลับหน้าแก้ไขข้อมูล
    $(document).ready(function() {
        $('#return_edit').on('click', function(e) {
            var return_btn = this;
            e.preventDefault();
            swal({
                    title: "ต้องการย้อนกลับใช่หรือไม่ ?",
                    text: "คุณต้องการยกเลิกการแก้ไขข้อมูลการเปิดจองวันสัมมนาใช่หรือไม่ !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#98D041',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: "ยกเลิก",
                    closeOnConfirm: false,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        window.location = return_btn.href;

                    } else {
                        swal("ยกเลิกการย้อนกลับข้อมูล", "คุณได้ยกเลิกย้อนกลับเรียบร้อย", "");
                    }
                });
        });
    }); //END button return edit table session_seminar

    $(document).ready(function() {


        $('#datepicker-range2').datepicker({
            todayHighlight: true,

        });

    });
</script>
<?php
$this->load->helper('date_helper.php'); //helper for format date
$row = (isset($edit_ssr)) ? $edit_ssr->row() : null; //data row 
$attributes = array('class' => 'form-horizontal tabular-form', 'role' => 'form', 'id' => 'form_swal'); //Store data to save. 
echo form_open($this->config->item("sms_folder") . 'seminar_session_book_range/update', $attributes); //open tag form
$id_ssr = 0; //Check if you want to fix it.
$num = 1;
?>
<div class="col-md-12">
    <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
        <div class="panel-heading panel_table_iserl">
            <div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
            </div>
            <?php if ($ssr_ss == NULL) { ?><!-- Check edit data ? -->
                <h2>จัดการกำหนดการจองสัมมนา</h2>
            <?php } else { ?>
                <h2>แก้ไขข้อมูล จัดการกำหนดการจองสัมมนา</h2>
            <?php } ?><!-- Check edit data ? -->
        </div>
        <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane active" id="domwizard">
                    <div class="row">
                        <label class="col-sm-3 control-label" style="text-align:right">ปีการศึกษา : </label>
                        <div class="col-md-7">
                            <?php foreach ($date_year->result() as $row_year) { ?>
                                <input type="text" class="form-control" name="ssr_year" value="<?php echo $row_year->year + 543; ?>" disabled>
                                <input type="hidden" id="ssr_year" name="ssr_year" value="<?php echo $row_year->year; ?>">
                            <?php } ?>
                        </div>
                    </div>
                    <br>

                    <br>
                    <div class="row">
                        <div class="form-group">
                            <label class="col-sm-3 control-label" style="text-align:right">กำหนดวันการจองสัมมนา<label style="color:red"><span class='required'>*</span></label> : </label>
                            <div class="col-md-7">
                                <div class="input-daterange input-group" id="datepicker-range2">
                                    <?php
                                    if ((isset($row->ssr_date_start))) {
                                        $parts = explode('-', $row->ssr_date_start); //เก็บค่า date ที่ถูกโหลดจาก data base ส่วนการแก้ไข //Stores the date that was loaded from the data base
                                        $ssr_date_start = "$parts[1]/$parts[2]/$parts[0]"; //นำค่า date มาตัด string //Bring the date value to the string break.

                                    }
                                    ?><!-- Select Date  -->
                                    <input type="text" class="input-small form-control" name="ssr_date_start" id="ssr_date_start" value="<?php echo (isset($ssr_date_start)) ? $ssr_date_start : ""; ?>" required />
                                    <span class="input-group-addon">ถึง</span>
                                    <?php
                                    if ((isset($row->ssr_date_end))) {
                                        $parts = explode('-', $row->ssr_date_end); //เก็บค่า date ที่ถูกโหลดจาก data base ส่วนการแก้ไข //Stores the date that was loaded from the data base
                                        $ssr_date_end = "$parts[1]/$parts[2]/$parts[0]"; //นำค่า date มาตัด string //Bring the date value to the string break.

                                    }
                                    ?><!-- Select Date  -->
                                    <input type="text" class="input-small form-control" name="ssr_date_end" id="ssr_date_end" value="<?php echo (isset($ssr_date_end)) ? $ssr_date_end : ""; ?>" required />
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($all_ssr->num_rows() > 0) { //check bk_ssr > 0
                        foreach ($edit_ssr->result() as $row) { ?>
                            <input type="hidden" name="ssr_id" id="ssr_id" value="<?php echo $row->ssr_id; ?>">
                    <?php }
                    } ?>

                    <div class="row">
                        <?php if ($ssr_ss == NULL) { ?>
                            <div class="col-md-3">
                                <button class="btn btn-inverse btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อเคลียร์ข้อมูล" type="reset"><span>เคลียร์</span></button>
                            </div>
                        <?php } else { ?>
                            <div class="col-md-3">
                                <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book_range/"; ?> " id="return_edit">
                                    <input type="submit" class="btn btn-danger btn_iserl tooltips pull-left" title="คลิกปุ่มเพื่อยกเลิกข้อมูล" value="ยกเลิก">
                                </a>
                            </div>
                        <?php } ?><!-- Check edit data ? -->
                        <div class="col-md-7"></div>
                        <div class="col-md-2">
                            <input class="btn btn-success btn_iserl tooltips pull-right" title="คลิกปุ่มเพื่อบันทึกข้อมูล" type="submit" id="" value="บันทึก">
                        </div>
                        <div class="col-md-1"></div>
                        <div class="col-md-1"></div>
                    </div>

                </div>
                <?php
                echo form_close(); //tax form close
                ?>
                <div class="tab-pane" id="codewizard">
                    <pre class="prettyprint linenums"></pre>
                </div>
            </div>

        </div>
    </div>
</div>
<br>
<div class="col-md-12">
    <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
        <div class="panel-heading panel_table_iserl">
            <h2>ตารางข้อมูลกำหนดการจองสัมมนา</h2>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">

                    <div class="panel-body no-padding">
                        <div class="panel-body">
                            <table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
                                <thead>
                                    <tr class="info">
                                        <th style="width:10%">
                                            <center>ลำดับที่</center>
                                        </th>
                                        <th style="width:15%">
                                            <center>วันที่เริ่มการจองสัมมนา</center>
                                        </th>
                                        <th style="width:15%">
                                            <center>วันที่สิ้นสุดการจองสัมมนา</center>
                                        </th>
                                        <th style="width:15%">
                                            <center>ปีการศึกษา</center>
                                        </th>
                                        <th style="width:10%">
                                            <center>ดำเนินการ</center>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $num = 1;
                                    $check_year = '';
                                    foreach ($date_year->result() as $row_year) {
                                        $check_year = $row_year->year;
                                    }
                                    foreach ($all_ssr->result() as $ssr) {
                                        $textDis_action = '';
                                        if ($ssr->ssr_year < $check_year) {
                                            $textDis_action = "Disabled";
                                        } else {
                                            if ($ssr->ssr_year == $row->ssr_year) {
                                                $textDis_action = "Disabled";
                                            } else {
                                                $textDis_action = "";
                                            }
                                        }
                                    ?> <!-- Show date in table seminar -->
                                        <tr class="<?php echo $ssr->ssr_id; ?>">
                                            <td>
                                                <center><?php echo $num; ?></center>
                                            </td><!-- ลำดับที่ --> <!-- Number -->
                                            <td>
                                                <center><?php echo fullDateTH3($ssr->ssr_date_start); ?></center>
                                            </td><!-- วันที่เริ่มการจองสัมมนา -->
                                            <td>
                                                <center><?php echo fullDateTH3($ssr->ssr_date_end); ?></center>
                                            </td><!-- วันที่สิ้นสุดการจองสัมมนา -->
                                            <td>
                                                <center><?php echo $ssr->ssr_year + 543; ?></center>
                                            </td><!-- ปีการศึกษา PK -->

                                            <td class="center" align="center">
                                                <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book_range/edit_form/" . $ssr->ssr_id; ?>" class="edit_data btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" <?php echo $textDis_action; ?>>
                                                    <!-- Edit data to row -->
                                                </a>
                                                <a href=" <?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book_range/delete/" . $ssr->ssr_id; ?>" class="delete_data btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" <?php echo $textDis_action; ?>>
                                                    <!-- Delete data to row -->
                                                </a>
                                            </td>
                                        </tr>
                                        <?php $num++; ?>
                                    <?php } ?>
                                    <!-- foreach year -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>