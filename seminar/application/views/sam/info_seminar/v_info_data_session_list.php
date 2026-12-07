<!-- 
	* v_info_book_session
	* Display input for booking Seminars
	* @input Array of controller Seminar_session_book
	* @output Show Data form database Seminars System
	* @author Chanyapat Arponhirun
	* @Create Date 2566-06-02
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
    //ปุ่มบันทึกข้อมูลวันสัมมนา
    $(document).ready(function() {
        document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            swal({
                    title: "บันทึกสำเร็จ !",
                    text: "บันทึกข้อมูลวันสัมมนาเรียบร้อย",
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

    //button not success data table seminar
    //ปุ่มแจ้งเตือนข้อมูลบันทึกไม่สำเร็จ
    $(document).ready(function() {
        document.querySelector('#form_swal').addEventListener('submit', function(e) {
            var form = this;
            e.preventDefault();
            swal({
                    title: "บันทึกสำเร็จ !",
                    text: "บันทึกข้อมูลวันสัมมนาเรียบร้อย",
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

    }); //END button bot success

    //button delete data table seminar
    //ปุ่มลบข้อมูลในตารางจัดการวันสัมมนา
    $(document).ready(function() {
        $('.delete_data').on('click', function(e) {
            var delete_btn = this;
            e.preventDefault();
            swal({
                    title: "ต้องการลบข้อมูลใช่หรือไม่ ?",
                    text: "คุณต้องการลบข้อมูลวันสัมมนาใช่หรือไม่ !",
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
                            text: 'ลบข้อมูลวันสัมมนาเรียบร้อย',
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
                    text: "คุณต้องการแก้ไขข้อมูลวันสัมมนาใช่หรือไม่ !",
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
                    text: "คุณต้องการยกเลิกการแก้ไขข้อมูลวันสัมมนาใช่หรือไม่ !",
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
</script>
<?php
$this->load->helper('date_helper.php'); //helper for format date
$num1 = 1;
$num2 = 1;
$row = (isset($bk_ss)) ? $bk_ss->row() : null; //data row 
$ps = (isset($ps)) ? $ps->row() : null; //data row
$ps_id = "";
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
            <div class="panel-heading panel_table_iserl">
                <div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
                </div>
                <h2>ตารางแสดงข้อมูลผู้ที่จองเป็นผู้สัมมนา</h2>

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
                        <div class="row">
                            <div class="col-md-12">
                                <?php if ($ss_year_return->result() == NULL) {
                                    echo "<center>ไม่มีรายการวันสัมมนา</center>";
                                } else { ?> <!-- if check non data confirm-->
                                    <?php foreach ($ss_year_return->result() as $key => $row_year) {
                                        foreach ($date_year->result() as $check_year) {
                                    ?> <!-- Loop year data -->
                                            <?php if ($check_year->year + 543 == $row_year->ss_year + 543) { ?>
                                                <table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
                                                    <thead>
                                                        <tr class="info" role="row">
                                                            <th style="width:10%">
                                                                <center>ลำดับ</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>วันที่สัมมนา</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>ชื่อ</center>
                                                            </th>
                                                            <th style="width:15%">
                                                                <center>สถานะ</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>หัวข้อสัมมนา</center>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach ($seminar[$key]->result() as $row_seminar) {
                                                        ?> <!-- Show date in table seminar -->
                                                            <tr>
                                                                <td>
                                                                    <center><?php echo $num1; ?></center>
                                                                </td>
                                                                <td>
                                                                    <center><?php echo fullDateTH3($row_seminar->ss_date); ?> <!-- Show date seminar --></center>
                                                                </td>
                                                                <td>
                                                                    <center><?php echo $row_seminar->ps_name; ?> </center>
                                                                </td>
                                                                <td>
                                                                    <center> ผู้สัมมนา </center>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <?php
                                                                        $theme_title = "";
                                                                        foreach ($thm->result() as $theme) {
                                                                            if ($row_seminar->ps_thm_id == $theme->thm_id) {
                                                                                $theme_title = $theme->thm_title;
                                                                                break;
                                                                            }
                                                                        }
                                                                        echo  $theme_title;
                                                                        ?>
                                                                    </center>
                                                                </td>
                                                            </tr>
                                                            <?php $num1++; ?>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>

                    </div>
                    <div class=" tab-pane" id="codewizard">
                        <pre class="prettyprint linenums"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
            <div class="panel-heading panel_table_iserl">
                <div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
                </div>
                <h2>ตารางแสดงข้อมูลผู้ที่จองเป็นพิธีกร</h2>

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
                        <div class="row">
                            <div class="col-md-12">
                                <?php if ($ss_year_return->result() == NULL) {
                                    echo "<center>ไม่มีรายการวันสัมมนา</center>";
                                } else { ?> <!-- if check non data confirm-->
                                    <?php foreach ($ss_year_return->result() as $key => $row_year) {
                                        foreach ($date_year->result() as $check_year) {
                                    ?> <!-- Loop year data -->
                                            <?php if ($check_year->year + 543 == $row_year->ss_year + 543) { ?>
                                                <table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
                                                    <thead>
                                                        <tr class="info" role="row">
                                                            <th style="width:10%">
                                                                <center>ลำดับ</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>วันที่สัมมนา</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>ชื่อ</center>
                                                            </th>
                                                            <th style="width:15%">
                                                                <center>สถานะ</center>
                                                            </th>
                                                            <th style="width:25%">
                                                                <center>หัวข้อสัมมนา</center>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach ($mc[$key]->result() as $row_mc) {
                                                        ?> <!-- Show date in table seminar -->
                                                            <tr>
                                                                <td>
                                                                    <center><?php echo $num2; ?></center>
                                                                </td>
                                                                <td>
                                                                    <center><?php echo fullDateTH3($row_mc->ss_date); ?> <!-- Show date seminar --></center>
                                                                </td>
                                                                <td>
                                                                    <center> <?php echo $row_mc->ps_name; ?> </center>
                                                                </td>
                                                                <td>
                                                                    <?php if ($row_mc->sst_mc_duration != 0) {
                                                                        $mc_status = "";
                                                                        if ($row_mc->sst_mc_duration == 1) {
                                                                            $mc_status = "ช่วงครึ่งแรก";
                                                                        }
                                                                        if ($row_mc->sst_mc_duration == 2) {
                                                                            $mc_status = "ช่วงครึ่งหลัง";
                                                                        }
                                                                    } ?>
                                                                    <center> พิธีกร / <?php echo $mc_status; ?> </center>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <?php
                                                                        echo  "-";
                                                                        ?>
                                                                    </center>
                                                                </td>
                                                            </tr>
                                                            <?php $num2++; ?>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class=" tab-pane" id="codewizard">
                        <pre class="prettyprint linenums"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>