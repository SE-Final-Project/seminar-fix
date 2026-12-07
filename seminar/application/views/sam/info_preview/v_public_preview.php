<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>สืบค้นบทความสัมมนา | Software Engineering - BUU</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no">
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/demo/favicon.ico">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link type="text/css" href="<?php echo base_url();?>assets/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link type="text/css" href="<?php echo base_url();?>assets/fonts/themify-icons/themify-icons.css" rel="stylesheet">
    <link type="text/css" href="<?php echo base_url();?>assets/css/styles.css" rel="stylesheet">
    <link type="text/css" href="<?php echo base_url();?>assets/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet">

    <style>
        html, body {
            min-height: 100% !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        body {
            font-family: 'Sarabun', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f6f9 !important;
            color: #333;
            display: flex !important;
            flex-direction: column !important;
            position: relative !important;
        }
        .main-wrapper {
            flex: 1 0 auto !important;
            width: 100% !important;
        }
        .public-navbar {
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-bottom: 2px solid #00838f;
            padding: 12px 0;
            margin-bottom: 25px;
        }
        .navbar-brand-custom {
            font-size: 20px;
            font-weight: 700;
            color: #00838f !important;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
        }
        .navbar-brand-custom i {
            margin-right: 10px;
            font-size: 26px;
        }
        .navbar-brand-custom span {
            font-size: 14px;
            font-weight: 400;
            color: #607d8b;
            margin-left: 8px;
        }
        .hero-header {
            background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
            color: #ffffff;
            padding: 30px 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 131, 143, 0.2);
        }
        .hero-header h1 {
            font-size: 26px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 8px;
            color: #ffffff;
        }
        .hero-header p {
            font-size: 15px;
            margin-bottom: 0;
            opacity: 0.9;
        }
        .search-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 25px;
            border-top: 3px solid #00838f;
        }
        .content-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 40px;
            clear: both;
        }
        .content-card:after,
        .tab-content:after,
        .tab-pane:after,
        .table-responsive:after {
            content: "";
            display: table;
            clear: both;
        }
        .nav-tabs > li > a {
            font-size: 16px;
            font-weight: 600;
            padding: 12px 24px;
            color: #555;
            border-radius: 6px 6px 0 0;
        }
        .nav-tabs > li.active > a,
        .nav-tabs > li.active > a:hover,
        .nav-tabs > li.active > a:focus {
            color: #00838f;
            border-top: 3px solid #00838f;
            font-weight: 700;
        }
        .badge-count {
            background-color: #00838f;
            color: #fff;
            margin-left: 6px;
            font-size: 13px;
            padding: 4px 8px;
            border-radius: 10px;
        }
        .badge-count-pro {
            background-color: #e65100;
            color: #fff;
            margin-left: 6px;
            font-size: 13px;
            padding: 4px 8px;
            border-radius: 10px;
        }
        .table > thead > tr > th,
        .table thead th,
        table.dataTable thead th,
        table.dataTable thead > tr > th {
            background-color: #eceff1 !important;
            color: #263238 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            text-align: center !important;
            vertical-align: middle !important;
            border-bottom: 2px solid #b0bec5 !important;
        }
        table.dataTable thead .sorting,
        table.dataTable thead .sorting_asc,
        table.dataTable thead .sorting_desc {
            color: #263238 !important;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f8e9;
        }
        .article-title {
            font-size: 15px;
            font-weight: 600;
            color: #1a237e;
            line-height: 1.5;
        }
        .article-source {
            font-size: 13px;
            color: #546e7a;
            margin-top: 4px;
        }
        .btn-login {
            background-color: #ffffff;
            color: #00838f;
            border: 2px solid #00838f;
            font-weight: 600;
            padding: 7px 18px;
            border-radius: 20px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #00838f;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 131, 143, 0.3);
        }
        footer, .footer-public, .public-page-footer {
            position: static !important;
            bottom: auto !important;
            height: auto !important;
            flex-shrink: 0 !important;
            width: 100% !important;
            text-align: center !important;
            padding: 30px 0 !important;
            color: #78909c !important;
            font-size: 13px !important;
            border-top: 1px solid #e0e0e0 !important;
            background: #ffffff !important;
            margin-top: 40px !important;
            clear: both !important;
            display: block !important;
        }
    </style>
</head>
<body>

    <div class="main-wrapper">
        <!-- Navbar -->
        <header class="public-navbar">
            <div class="container">
                <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
                    <div class="col-xs-8 col-sm-8">
                        <a href="<?php echo base_url();?>index.php/sam/public_preview" class="navbar-brand-custom">
                            <i class="fa fa-graduation-cap"></i>
                            SE - BUU Seminar
                            <span class="hidden-xs">| ระบบสืบค้นบทความสัมมนา</span>
                        </a>
                    </div>
                    <div class="col-xs-4 col-sm-4 text-right">
                        <a href="<?php echo base_url();?>index.php/gear" class="btn btn-login">
                            <i class="fa fa-sign-in"></i> เข้าสู่ระบบ
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="container">
            <!-- Hero Header -->
            <div class="hero-header">
                <div class="row">
                    <div class="col-md-9">
                        <h1><i class="fa fa-book"></i> คลังบทความสัมมนาวิชาการ</h1>
                        <p>หลักสูตรวิทยาศาสตรบัณฑิต สาขาวิชาวิศวกรรมซอฟต์แวร์ คณะวิทยาการสารสนเทศ มหาวิทยาลัยบูรพา</p>
                    </div>
                    <div class="col-md-3 text-right hidden-xs hidden-sm" style="padding-top: 10px;">
                        <span style="font-size: 45px; opacity: 0.3;"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="search-card">
                <form action="<?php echo base_url();?>index.php/sam/public_preview" method="GET" class="form-horizontal">
                    <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
                        <label class="col-sm-2 control-label text-right" for="ps_year" style="font-size: 15px; font-weight: 600;">
                            เลือกปีการศึกษา:
                        </label>
                        <div class="col-sm-4">
                            <select class="form-control input-lg" id="ps_year" name="ps_year" style="font-size: 15px; border-radius: 6px;">
                                <option value="all" <?php echo ($search_year == 'all') ? 'selected' : ''; ?>>-- แสดงทั้งหมด (ทุกปีการศึกษา) --</option>
                                <?php
                                if($rs_year->num_rows() > 0){
                                    foreach ($rs_year->result() as $y) {
                                        $selected = ($y->ps_year == $search_year) ? 'selected' : '';
                                        echo '<option value="'.$y->ps_year.'" '.$selected.'>ปีการศึกษา '.($y->ps_year + 543).' (ค.ศ. '.$y->ps_year.')</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-teal btn-lg" style="border-radius: 6px; padding: 9px 24px;">
                                <i class="fa fa-database"></i> ดึงข้อมูล
                            </button>
                        </div>
                        <div class="col-sm-3 text-right">
                            <span class="text-muted" style="font-size: 13px;">
                                <i class="fa fa-info-circle"></i> ค้นหาชื่อบทความได้ทันทีในช่อง Search
                            </span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tabs & Tables -->
            <div class="content-card">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#tab-journal" role="tab" data-toggle="tab">
                            <i class="fa fa-bookmark"></i> บทความวารสาร (Journal)
                            <span class="badge badge-count"><?php echo $rs_jn->num_rows(); ?></span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-proceeding" role="tab" data-toggle="tab">
                            <i class="fa fa-file-text-o"></i> บทความการประชุมวิชาการ (Proceedings)
                            <span class="badge badge-count-pro"><?php echo $rs_pc->num_rows(); ?></span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content" style="padding-top: 25px;">
                    <!-- TAB 1: JOURNAL -->
                    <div class="tab-pane fade in active" id="tab-journal">
                        <div class="table-responsive">
                            <table id="table-journal" class="table table-striped table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th width="6%" class="text-center">ลำดับ</th>
                                        <th width="60%">ชื่อบทความ (Article Title)</th>
                                        <th width="18%">แหล่งตีพิมพ์ / Index</th>
                                        <th width="8%" class="text-center">ปีที่พิมพ์</th>
                                        <th width="8%" class="text-center">ปีการศึกษา</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($rs_jn->num_rows() > 0){
                                        $no = 1;
                                        foreach($rs_jn->result() as $row){
                                            $pub_year = (!empty($row->jou_year) && $row->jou_year != 0) ? $row->jou_year : 'N/A';
                                            $acad_year = (!empty($row->ps_year)) ? ($row->ps_year + 543) : '-';
                                            $source = (!empty($row->jou_source)) ? htmlspecialchars($row->jou_source) : ((!empty($row->jou_index)) ? htmlspecialchars($row->jou_index) : '-');
                                    ?>
                                            <tr>
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td>
                                                    <div class="article-title"><?php echo htmlspecialchars($row->jou_title); ?></div>
                                                </td>
                                                <td>
                                                    <div class="article-source"><?php echo $source; ?></div>
                                                </td>
                                                <td class="text-center"><span class="badge" style="background:#546e7a;"><?php echo $pub_year; ?></span></td>
                                                <td class="text-center"><b><?php echo $acad_year; ?></b></td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: PROCEEDINGS -->
                    <div class="tab-pane fade" id="tab-proceeding">
                        <div class="table-responsive">
                            <table id="table-proceeding" class="table table-striped table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th width="6%" class="text-center">ลำดับ</th>
                                        <th width="60%">ชื่อบทความ (Article Title)</th>
                                        <th width="18%">การประชุมวิชาการ (Conference)</th>
                                        <th width="8%" class="text-center">ปีที่พิมพ์</th>
                                        <th width="8%" class="text-center">ปีการศึกษา</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($rs_pc->num_rows() > 0){
                                        $no = 1;
                                        foreach($rs_pc->result() as $row){
                                            $pub_year = (!empty($row->pro_year) && $row->pro_year != 0) ? $row->pro_year : 'N/A';
                                            $acad_year = (!empty($row->ps_year)) ? ($row->ps_year + 543) : '-';
                                            $source = (!empty($row->pro_name)) ? htmlspecialchars($row->pro_name) : ((!empty($row->pro_source)) ? htmlspecialchars($row->pro_source) : '-');
                                    ?>
                                            <tr>
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td>
                                                    <div class="article-title"><?php echo htmlspecialchars($row->pro_title); ?></div>
                                                </td>
                                                <td>
                                                    <div class="article-source"><?php echo $source; ?></div>
                                                </td>
                                                <td class="text-center"><span class="badge" style="background:#e65100;"><?php echo $pub_year; ?></span></td>
                                                <td class="text-center"><b><?php echo $acad_year; ?></b></td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- .main-wrapper -->

    <!-- Footer -->
    <div class="public-page-footer">
        <div class="container">
            <p style="margin-bottom: 5px; font-weight: 500; color: #546e7a;">ระบบสัมมนาวิชาการ | สาขาวิชาวิศวกรรมซอฟต์แวร์ คณะวิทยาการสารสนเทศ มหาวิทยาลัยบูรพา</p>
            <p style="margin-bottom: 0; color: #78909c;">&copy; <?php echo date('Y') + 543; ?> Software Engineering, Faculty of Informatics, Burapha University</p>
        </div>
    </div>

    <!-- Scripts -->
    <script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery-1.10.2.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/datatables/jquery.dataTables.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/datatables/dataTables.bootstrap.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            var dtOptions = {
                "language": {
                    "lengthMenu": "แสดง _MENU_ รายการต่อหน้า",
                    "zeroRecords": "<center class='text-muted' style='padding:20px;'><i class='fa fa-info-circle'></i> ไม่พบบทความที่ตรงกับคำค้นหา</center>",
                    "info": "แสดงรายการที่ _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
                    "infoEmpty": "ไม่มีข้อมูลบทความ",
                    "infoFiltered": "(กรองจากบทความทั้งหมด _MAX_ รายการ)",
                    "paginate": {
                        "first": "หน้าแรก",
                        "last": "หน้าสุดท้าย",
                        "next": "ถัดไป",
                        "previous": "ย้อนกลับ"
                    },
                    "search": "ค้นหาบทความ: ",
                    "searchPlaceholder": "พิมพ์ชื่อบทความ หรือ แหล่งตีพิมพ์..."
                },
                "pageLength": 25,
                "order": []
            };

            $('#table-journal').DataTable(dtOptions);
            $('#table-proceeding').DataTable(dtOptions);

            // Adjust columns on tab switch
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
            });
        });
    </script>
</body>
</html>
