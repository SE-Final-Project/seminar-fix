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
$textDis_action = '';

// foreach ($bk_ss->result() as $row_booking) {
//     if ($ps->ps_id == $row_booking->sst_ps_id) {
//         foreach ($bk_ssr->result() as $row_ssr) {
//             if ($row_ssr->ssr_year == $ps->ps_year) {
//                 $today = date('Y-m-d');
//                 $today = date('Y-m-d', strtotime($today));

//                 $stratDate = date('Y-m-d', strtotime($row_ssr->ssr_date_start));
//                 $endDate = date('Y-m-d', strtotime($row_ssr->ssr_date_end));

//                 if (($today >= $stratDate) && ($today <= $endDate)) {
//                     $textDis_action = "";
//                 } else {
//                     $textDis_action = "Disabled";
//                 }
//                 break;
//             } else {
//                 $textDis_action = "Disabled";
//             }
//         }
//         break;
//     }
// }
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
            <div class="panel-heading panel_table_iserl">
                <div class="tooltips panel_tap_iserl" title='คลิกเพื่อแสดงข้อมูล' data-actions-container="" data-action-collapse='{"target": ".panel-body"}'>
                </div>
                <h2>ตารางแสดงข้อมูลการจอง</h2>

            </div>
            <div class="panel-body">
                <div class="tab-content">
                    <div class="tab-pane active" id="domwizard">
                        <?php if ($bk_ss->result() == NULL) {
                            echo "<center>ไม่มีรายการวันสัมมนา</center>";
                        } else { ?> <!-- if check non data confirm-->
                            <table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" role="grid" aria-describedby="example_info"> <!-- Show Seminar table -->
                                <thead>
                                    <tr class="info" role="row">
                                        <th style="width:10%">
                                            <center>ลำดับ</center>
                                        </th>
                                        <th style="width:35%">
                                            <center>วันที่สัมมนา</center>
                                        </th>
                                        <th style="width:30%">
                                            <center>สถานะ</center>
                                        </th>
                                        <th style="width:25%">
                                            <center>ดำเนินการ</center>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($bk_ss->result() as $row_booking) {
                                        if ($row_booking->sst_ps_id == $ps->ps_id) {
                                            foreach ($rs_ss->result() as $row_session) {
                                                if ($row_booking->sst_ss_id == $row_session->ss_id) {
                                    ?> <!-- Show date in table seminar -->
                                                    <tr>
                                                        <td>
                                                            <center><?php echo $num2; ?></center>
                                                        </td>
                                                        <td>
                                                            <center><?php echo fullDateTH3($row_session->ss_date); ?> <!-- Show date seminar --></center>
                                                        </td>
                                                        <td>
                                                            <?php $status = "seminar"; ?>
                                                            <center> ผู้สัมมนา </center>
                                                        </td>
                                                        <td>
                                                            <center>
                                                                <!-- <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/edit_form/" . $row_booking->sst_id . "/" . $row_booking->sst_ss_id . "/" . $status; ?>" class="edit_data btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" <?php echo  $textDis_action; ?>> -->
                                                                <!-- Edit data to row -->
                                                                <!-- </a> -->
                                                                <a href=" <?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/delete/" . $row_booking->sst_id . "/" . $row_booking->sst_ss_id . "/" . $status; ?>" class="delete_data btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" <?php echo  $textDis_action; ?>>
                                                                    <!-- Delete data to row -->
                                                                </a>
                                                            </center>
                                                        </td>
                                                    </tr>
                                                    <?php $num2++; ?>
                                                    <?php } else if ($row_booking->sst_mc_ss_id != 0) {
                                                    if ($row_booking->sst_mc_ss_id == $row_session->ss_id) { ?>
                                                        <tr>
                                                            <td>
                                                                <center><?php echo $num2; ?></center>
                                                            </td>
                                                            <td>
                                                                <center><?php echo fullDateTH3($row_session->ss_date); ?> <!-- Show date seminar --></center>
                                                            </td>
                                                            <td>
                                                                <?php if ($row_booking->sst_mc_duration != 0) {
                                                                    $mc_status = "";
                                                                    $status = "mc";
                                                                    if ($row_booking->sst_mc_duration == 1) {
                                                                        $mc_status = "ช่วงครึ่งแรก";
                                                                    }
                                                                    if ($row_booking->sst_mc_duration == 2) {
                                                                        $mc_status = "ช่วงครึ่งหลัง";
                                                                    }
                                                                } ?>
                                                                <center> พิธีกร / <?php echo $mc_status; ?> </center>
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <!-- <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/edit_form/" . $row_booking->sst_id . "/" . $row_booking->sst_mc_ss_id . "/" . $status; ?>" class="edit_data btn btn-orange btn_check_iserl tooltips ti ti-pencil" title="คลิกปุ่มเพื่อแก้ไขข้อมูล" <?php echo  $textDis_action; ?>> -->
                                                                    <!-- Edit data to row -->
                                                                    <!-- </a> -->
                                                                    <a href=" <?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/delete/" . $row_booking->sst_id . "/" . $row_booking->sst_mc_ss_id . "/" . $status; ?>" class="delete_data btn btn-danger btn_check_iserl tooltips ti ti-close" title="คลิกปุ่มเพื่อลบข้อมูล" <?php echo  $textDis_action; ?>>
                                                                        <!-- Delete data to row -->
                                                                    </a>
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php $num2++; ?>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } ?>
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
                <h2>ตารางการจองสัมมนา</h2>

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
                                                            <th style="width:35%">
                                                                <center>วันที่สัมมนา</center>
                                                            </th>
                                                            <th style="width:55%">
                                                                <center>จำนวนผู้ที่จอง/จำนวนผู้สัมมนา</center>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach ($semianr_count[$key]->result() as $booking) {
                                                        ?> <!-- Show date in table seminar -->
                                                            <tr>
                                                                <td>
                                                                    <center><?php echo $num1; ?></center>
                                                                </td>
                                                                <td>
                                                                    <center><?php echo fullDateTH3($booking->ss_date); ?> <!-- Show date seminar --></center>
                                                                </td>
                                                                <td>
                                                                    <center><?php
                                                                            if ($booking->count_normal == NULL) {
                                                                                $booking->count_normal = 0;
                                                                            }
                                                                            if ($booking->count_mc_1 == NULL) {
                                                                                $booking->count_mc_1 = 0;
                                                                            }
                                                                            if ($booking->count_mc_2 == NULL) {
                                                                                $booking->count_mc_2 = 0;
                                                                            }
                                                                            $mc_duration_1 = 1;
                                                                            $mc_duration_2 = 2;
                                                                            $textDis_action = "";
                                                                            // if ($booking->ss_pre_num != 0) {
                                                                            if ($booking->ss_pre_num > $booking->count_normal) { //check bk_ssr > 0
                                                                                $textDis_action = "";
                                                                                // } else if ($booking->count_normal == $booking->ss_pre_num) {
                                                                                //     $textDis_action = "disabled";
                                                                            }
                                                                            // } else {
                                                                            //     $textDis_action = "disabled";
                                                                            // }
                                                                            if ($booking->ss_mc_num_fh != 0) {
                                                                                if ($booking->ss_mc_num_fh > $booking->count_mc_1) { //check bk_ssr > 0
                                                                                    $textDis_action = "";
                                                                                } else if ($booking->count_mc_1 == $booking->ss_mc_num_fh) {
                                                                                    $textDis_action = "disabled";
                                                                                }
                                                                            }
                                                                            // } else {
                                                                            //     $textDis_action = "disabled";
                                                                            // }
                                                                            if ($booking->ss_mc_num_sh != 0) {
                                                                                if ($booking->ss_mc_num_sh > $booking->count_mc_2) { //check bk_ssr > 0
                                                                                    $textDis_action = "";
                                                                                } else if ($booking->count_mc_2 == $booking->ss_mc_num_sh) {
                                                                                    $textDis_action = "disabled";
                                                                                }
                                                                            }
                                                                            // } else {
                                                                            //     $textDis_action = "disabled";
                                                                            // }

                                                                            ?>
                                                                        &emsp;
                                                                        <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/get_seminar/" . $ps->ps_id . "/" . $booking->ss_id; ?>" class="btn btn-social btn-google btn_iserl tooltips" title="" onclick="" data-original-title="จองเป็นผู้สัมมนา" <?php echo  $textDis_action; ?>>จองเป็นผู้สัมมนา <?php echo $booking->count_normal . "/" . $booking->ss_pre_num; ?></a>
                                                                        <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/get_first_mc/" . $ps->ps_id . "/" . $booking->ss_id . "/" . $mc_duration_1; ?>" class="btn btn-social btn-google btn_iserl tooltips" title="" onclick="" data-original-title="จองเป็นพิธีกรช่วงครึ่งแรก" <?php echo  $textDis_action; ?>>จองเป็นพิธีกรช่วงครึ่งแรก <?php echo $booking->count_mc_1 . "/" . $booking->ss_mc_num_fh; ?></a>
                                                                        <a href="<?php echo site_url() . "/" . $this->config->item('sms_folder') . "seminar_session_book/get_second_mc/" . $ps->ps_id . "/" . $booking->ss_id . "/" . $mc_duration_2; ?>" class="btn btn-social btn-google btn_iserl tooltips" title="" onclick="" data-original-title="จองเป็นพิธีกรช่วงครึ่งหลัง" <?php echo  $textDis_action; ?>>จองเป็นพิธีกรช่วงครึ่งหลัง <?php echo $booking->count_mc_2 . "/" . $booking->ss_mc_num_sh; ?></a>
                                                                    </center>
                                                                </td>
                                                            </tr>
                                                        <?php $num1++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="codewizard">
                        <pre class="prettyprint linenums"></pre>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>