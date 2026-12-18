    <?= $this->extend('layout/template') ?>

    <?= $this->section('content'); ?>
<?php helper('volex'); ?>

    <style>
        .btn-upload {
            border-radius: 5px;
            font-weight: 400;
            font-size: 12px;
            color: white;
            background-color: #2C65EB;
            padding: 10px 12px;
        }

        .card {
            border: none;
        }

        .btn-filter {
            background: transparent;
            border: 1px solid #ffffff1a;
            color: #fff;
            font-size: 12px;
            padding: 9px 13px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }


        /* Pagination di tengah */
        /*#table-style_wrapper .dataTables_paginate {*/
        /*    text-align: center !important;*/
        /*    float: none !important;*/
        /*    margin-top: 20px;*/
        /*    color: white;*/
        /*}*/

        /*.table> :not(:last-child)> :last-child>* {*/
        /*    border-bottom-color: #1D2129 !important;*/
        /*}*/

        /* Tombol pagination */
        /*#table-style_wrapper .dataTables_paginate .paginate_button {*/
        /*    display: inline-block;*/
        /*    min-width: 32px;*/
        /*    padding: 6px 12px;*/
        /*    margin: 2px;*/
        /*    text-align: center;*/
        /*    border-radius: 6px;*/
        /*    background: transparent;*/
        /*    color: #fff !important;*/
        /*    font-size: 12px;*/
        /*    transition: all 0.2s;*/
        /*    cursor: pointer;*/
        /*}*/

        /* Hover effect */
        /*#table-style_wrapper .dataTables_paginate .paginate_button:hover {*/
        /*    background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;*/
        /*    color: #fff !important;*/
        /*}*/

        /* Tombol aktif */
        /*#table-style_wrapper .dataTables_paginate .paginate_button.current {*/
        /*    background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;*/
        /*    color: #fff !important;*/
        /*    font-weight: bold;*/
        /*}*/

        /* Disabled */
        /*#table-style_wrapper .dataTables_paginate .paginate_button.disabled {*/
        /*    color: #888 !important;*/
        /*    background: transparent !important;*/
        /*    cursor: not-allowed;*/
        /*}*/
        table.dataTable {
            border-collapse: collapse !important;
        }

        .table> :not(:last-child)> :last-child>* {
            border-bottom-color: #1D2129 !important;
        }

        /* Pagination di tengah */
        .table-responsive .dataTables_paginate {
            text-align: center !important;
            float: none !important;
            margin-top: 20px;
            color: white;
        }

        /* Tombol pagination */
        .table-responsive .dataTables_paginate .paginate_button {
            display: inline-block;
            min-width: 32px;
            padding: 6px 12px;
            margin: 2px;
            text-align: center;
            border-radius: 6px;
            background: transparent;
            color: #fff !important;
            font-size: 12px;
            transition: all 0.2s;
            cursor: pointer;
        }

        /* Hover effect */
        .table-responsive .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
            color: #fff !important;
        }

        /* Tombol aktif */
        .table-responsive .dataTables_paginate .paginate_button.current {
            background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
            color: #fff !important;
            font-weight: bold;
        }

        /* Disabled */
        .table-responsive .dataTables_paginate .paginate_button.disabled {
            color: #888 !important;
            background: transparent !important;
            cursor: not-allowed;
        }

        .modal-content {
            background-color: #161616;
            color: #fff;
            border-radius: 10px;
            border: 1px solid #FFFFFF1A;
        }


        .table thead th {
            color: #858585;
            font-weight: 500;
            font-size: 12px;
            line-height: 18px;
            padding: 13px 18px;
            text-align: left;
            vertical-align: middle;

        }

        .table tbody tr td {
            font-weight: 500;
            font-size: 12px;
            padding: 27px 18px;
            color: #FFFFFF;
            line-height: 18px;
            vertical-align: middle;
            text-align: left;

        }

        .table tbody tr {
            background-color: #16171B;
        }

        .title {
            font-weight: 600;
            font-size: 24px;
            color: #F8FAFC;
        }

        .sub-title {
            font-weight: 500;
            font-size: 14px;
            color: #F8FAFC;

        }

        .card-custom-weather {
            background-color: #151418;
            border: 1px solid #1D2129;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .rotate-90 {
            transform: rotate(90deg);
        }

        .rotate-270 {
            transform: rotate(270deg);
        }

        .badge-status {
            font-weight: 500;
            font-size: 14px;
            padding: 7px 9px;
            border-radius: 8px;
        }

        #datePickerModal .btn-outline-light:hover {
            background-color: blue;
        }


        #table-alarm_wrapper .dataTables_paginate {
            text-align: center !important;
            float: none !important;
            margin-top: 20px !important;
            color: white !important;
        }

        #table-alarm_wrapper .dataTables_paginate .paginate_button {
            display: inline-block !important;
            min-width: 32px !important;
            padding: 6px 12px !important;
            margin: 2px !important;
            text-align: center !important;
            border-radius: 6px !important;
            background: transparent !important;
            color: #666 !important;
            font-size: 12px !important;
            transition: all 0.2s !important;
            cursor: pointer !important;
            border: none !important;
        }

        #table-alarm_wrapper .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
            color: #fff !important;
            border: none !important;
        }

        #table-alarm_wrapper .dataTables_paginate .paginate_button.current,
        #table-alarm_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
            color: #fff !important;
            font-weight: bold !important;
            border: none !important;
        }

        #table-alarm_wrapper .dataTables_paginate .paginate_button.disabled,
        #table-alarm_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            color: #888 !important;
            background: transparent !important;
            cursor: not-allowed !important;
            border: none !important;
        }
    </style>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="header-dashboard">
                    <h1 class="text-white mb-2 title">
                        <?= $project['nama_project'] ?>
                    </h1>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
                <div class="d-md-flex">
                    <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('assettracking', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span style="font-weight: 500;">Asset Tracking</span>
                        </a>
                    </div>
                    <div class="k-pica card" style="<?= ($no == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('stringcheck', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span>String Check</span>
                        </a>
                    </div>
                    <div class="k-pica card" style="<?= ($no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('alarmlogging', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 3) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span>Alarm Logging</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-header d-print-none">
        <!-- line 1 -->
        <div class="row">
            <div class="col-12">
                <div class="card-custom-weather">
                    <div class="body">
                        <div class="head d-flex justify-content-between align-items-center" style="margin-bottom: 18px;">
                            <span style="font-size:18px; color:#F8FAFC;font-weight:600;">Alarm</span>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                    <div class="body p-3">
                                        <div class="body d-flex gap-2 align-items-center">
                                            <img src="<?= base_url('public/assets/icon/content/icon-active-alarm.svg') ?>" alt="" height="40px" width="40px" style="object-fit:cover">
                                            <div class="text" style="margin-top: 6px;">
                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Active alarm</p>
                                                <span style="font-size: 24px; font-weight: 600; color: #fff;">
                                                    <?= $total_alarm ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col">
                                <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                    <div class="body p-3">
                                        <div class="body d-flex gap-2 align-items-center">
                                            <img src="<?= base_url('public/assets/icon/content/icon-pending-alarm.svg') ?>" alt="" height="40px" width="40px" style="object-fit:cover">
                                            <div class="text" style="margin-top: 6px;">

                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Pending alarm</p>

                                                <span style="font-size: 24px; font-weight: 600; color: #fff;">
                                                    $total_alarm_pending ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col">
                                <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                    <div class="body p-3">
                                        <div class="body d-flex gap-2 align-items-center">
                                            <img src="<?= base_url('public/assets/icon/content/icon-total-history-alarm.svg') ?>" alt="" height="40px" width="40px" style="object-fit:cover">
                                            <div class="text" style="margin-top: 6px;">

                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Total History Alarm</p>

                                                <span style="font-size: 24px; font-weight: 600; color: #fff;">
                                                    <?= number_format($total_alarm_history, 0, ',', '.'); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-2  my-table" style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">
        <div class="d-flex justify-content-between" style="margin:18px">
            <h3 style="font-weight: 500;font-size: 16px;color:#FFFFFF;">Active Alarm</h3>

            <button class="bg-transparent toggle-acc" id="btnToggleAlarm" style="border: 1px solid #FFFFFF1A;width: 24px;height: 24px;border-radius: 4px;">
                <img id="iconToggleAlarm" src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-breadcrumbs.svg"
                    alt="" style="transition: 0.3s;transform: rotate(90deg);">
            </button>

        </div>
        <div class="card pb-0 rounded-0" id="contentAcc" style="display: none;">
            <div class="table-responsive">
                <table class="table table-bordered m-0" style="border: 1px #E9EAEB1A;">
                    <thead style="background-color:#101015;">
                        <tr>
                            <th>Assets ID</th>
                            <th>Device Type</th>
                            <th>Date</th>
                            <th>Alarm Title</th>
                            <th>Alarm Severity</th>
                            <th>Clearance Duration</th>
                            <th>Clearance Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        use Config\Database;

                        foreach ($data_alarm as $da) :
                            $this->dbsmart = Database::connect('database_smart');
                            $device = $this->dbsmart->table('tb_devices')->where('sn', $da['sn'])->get()->getRowArray();
                        ?>

                            <tr>
                                <td>
                                    <?= $device['asset_id'] ?? '' ?>
                                </td>
                                <td>
                                    <?= $url_akses === '3huKI9' ? esc($device['device_name'] ?? '') : $device['device_type'] ?>
                                </td>
                                <td><?= bulan_indo(date('Y-m-d', strtotime($da['created_at']))) . ' ' . date('H:i', strtotime($da['created_at']))  ?></td>
                                <td>
                                    <?= $da['code_response'] ?>
                                    (<?= esc($da['code']) ?>)
                                </td>
                                <td>
                                    <?php
                                    $severity = trim((string) ($da['severity'] ?? ''));
                                    $severityLabel = $severity !== '' ? $severity : 'Unclassified';

                                    $border = '#85858580';
                                    $bg     = '#85858533';
                                    $dot    = '#858585';

                                    if ($severity === 'Critical') {
                                        $border = '#E8171F80';
                                        $bg     = '#E8171F33';
                                        $dot    = '#E8171F';
                                    } elseif ($severity === 'Major') {
                                        $border = '#F9A60280';
                                        $bg     = '#F9A60233';
                                        $dot    = '#F9A602';
                                    } elseif ($severity === 'Minor') {
                                        $border = '#FB9A6A80';
                                        $bg     = '#FB9A6A33';
                                        $dot    = '#FB9A6A';
                                    } elseif ($severity === 'Warning') {
                                        $border = '#FDB81380';
                                        $bg     = '#FDB81333';
                                        $dot    = '#FDB813';
                                    }
                                    ?>
                                    <span class="badge text-white badge-status"
                                        style="border: 1px solid <?= $border ?>; background-color: <?= $bg ?>;">
                                        <span style="color: <?= $dot ?>;">●</span>
                                        <?= esc($severityLabel) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    if ($da['status'] == 1) {
                                        echo bulan_indo(date('Y-m-d', strtotime($da['clearance_time']))) . ' ' . date('H:i', strtotime($da['clearance_time']));
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if ($da['status'] == 1) {
                                        if ($da['clearance_type'] == 0) {
                                            echo 'Manual';
                                        } else {
                                            echo 'Otomatis';
                                        }
                                    }
                                    ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-2  my-table" style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">
        <div class="d-flex justify-content-between" style="margin:18px">
            <h3 style="font-weight: 500;font-size: 16px;color:#FFFFFF;">Total Alarm</h3>
            <div>
                <button class="bg-transparent" style="border: 1px solid #FFFFFF1A;width: 24px;height: 24px;border-radius: 4px; padding: inherit;" data-bs-toggle="modal"
                    data-bs-target="#datePickerModal">
                    <img id="iconToggleTotalAlarm" src="<?= base_url('public/assets/icon/content/icon-filter-1.svg') ?>"
                        alt="" style="transition: 0.3s;transform: rotate(90deg);">
                </button>
                <button class="bg-transparent toggle-acc" id="btnToggleTotalAlarm" style="border: 1px solid #FFFFFF1A;width: 24px;height: 24px;border-radius: 4px;">
                    <img id="iconToggleTotalAlarm" src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-breadcrumbs.svg"
                        alt="" style="transition: 0.3s;transform: rotate(90deg);">
                </button>
            </div>

        </div>
        <div class="card pb-0 rounded-0" id="contentTotalAlarm" style="display: none;">
            <div class="table-responsive">
                <table class="table table-bordered m-0" style="border: 1px #E9EAEB1A;" id="table-alarm">
                    <thead style="background-color:#101015;">
                        <tr>
                            <th>Assets ID</th>
                            <th>Device Type</th>
                            <th>Date</th>
                            <th>Alarm Title</th>
                            <th>Alarm Severity</th>
                            <th>Clearance Duration</th>
                            <th>Clearance Type</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="datePickerModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-white p-3 rounded-3" style="border: 1px solid #FFFFFF33;background-color:#161616;">
                <div>
                    <h4 class="m-0" style="font-weight: 600;font-size: 14px;color:#fff">Filter Data Total Alarm</h4>
                    <p class="m-0" style="font-weight: 400;font-size: 12px;color:#808692">Fill out this form to filter data</p>
                </div>
                <div class="d-flex justify-content-between gap-3">

                    <!-- Start Year -->
                    <div class="mt-3" style="width:80%">
                        <label class="form-label font-weight-bold custom-label">Start Year</label>
                        <div class="input-group" style="border:1px solid #DEE6ED1A;height:36px;background:#151418;border-radius:5px;align-content:center;">
                            <input type="text" id="startYearInput" readonly="" value="<?= esc($filter['start_date'] ?? '') ?>" class="form-control custom-form-control white-calendar bg-transparent border-0">
                            <span class="icon">
                                <img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-calender-2.svg" alt="calendar">
                            </span>
                        </div>
                        <div id="startYearContainer" style="padding: 9px; background: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button id="prevYearStart" class="btn btn-sm btn-outline-light border-0">&lt;</button>
                                <h5 id="yearDisplayStart" class="mb-0" style="font-size:16px">2023</h5>
                                <button id="nextYearStart" class="btn btn-sm btn-outline-light border-0">&gt;</button>
                            </div>
                            <div id="yearGridStart" class="d-grid gap-2 mb-3" style="grid-template-columns:repeat(7,1fr);"><button class="btn btn-outline-light border-0 text-white p-0">2020</button><button class="btn btn-outline-light border-0 text-white">2021</button><button class="btn btn-outline-light border-0 text-white">2022</button><button class="btn btn-outline-light border-0 text-white active">2023</button><button class="btn btn-outline-light border-0 text-white">2024</button><button class="btn btn-outline-light border-0 text-white">2025</button><button class="btn btn-outline-light border-0 text-white">2026</button></div>
                        </div>
                    </div>

                    <!-- End Year -->
                    <div class="mt-3" style="width:80%">
                        <label class="form-label font-weight-bold custom-label">End Year</label>
                        <div class="input-group" style="border:1px solid #DEE6ED1A;height:36px;background:#151418;border-radius:5px;align-content:center;">
                            <input type="text" id="endYearInput" readonly="" value="<?= esc($filter['end_date'] ?? '') ?>" class="form-control custom-form-control white-calendar bg-transparent border-0">
                            <span class="icon">
                                <img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-calender-2.svg" alt="calendar">
                            </span>
                        </div>
                        <div id="endYearContainer" style="padding: 9px; background: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button id="prevYearEnd" class="btn btn-sm btn-outline-light border-0">&lt;</button>
                                <h5 id="yearDisplayEnd" class="mb-0" style="font-size:16px">2023</h5>
                                <button id="nextYearEnd" class="btn btn-sm btn-outline-light border-0">&gt;</button>
                            </div>
                            <div id="yearGridEnd" class="d-grid gap-2 mb-3" style="grid-template-columns:repeat(7,1fr);"><button class="btn btn-outline-light border-0 text-white">2020</button><button class="btn btn-outline-light border-0 text-white">2021</button><button class="btn btn-outline-light border-0 text-white">2022</button><button class="btn btn-outline-light border-0 text-white active">2023</button><button class="btn btn-outline-light border-0 text-white">2024</button><button class="btn btn-outline-light border-0 text-white">2025</button><button class="btn btn-outline-light border-0 text-white">2026</button></div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="d-flex justify-content-between mt-3">
                    <button class="btn btn-outline-secondary border-0" id="resetYears" style="color:#2C65EB;font-weight:400;font-size:12px;">Reset</button>
                    <div>
                        <button class="btn btn-outline-secondary border-0" style="color:#808592;font-weight:400;font-size:12px;" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="submitYears" class="btn btn-primary border-0" style="background-color:#2C65EB;color:#FFFFFF;font-weight:400;font-size:12px;padding:13px 28px;border-radius:10px;">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form id="yearFilterForm" method="GET" action="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>">
        <?php if (isset($volex_alarm_cluster)): ?>
            <input type="hidden" name="id_cluster" value="<?= esc($volex_alarm_cluster) ?>">
        <?php endif; ?>
        <input type="hidden" name="start_year" id="formStartYear">
        <input type="hidden" name="end_year" id="formEndYear">
    </form>



    <script>
        $(document).ready(function() {
            $('#table-alarm').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                pageLength: 5,
                lengthChange: false,
                info: false,
                searching: false,
                autoWidth: false,
                dom: 'lrtip',
                order: [
                    [2, 'desc']
                ],
                ajax: {
                    url: <?= json_encode(base_url('site/analysis/alarmHistoryAjax/' . rawurlencode($url_akses))) ?>,
                    type: 'GET',
                    data: function(d) {
                        d.id_cluster = <?= json_encode($info['id_cluster_selected'] ?? 'all') ?>;
                        // Filter yang telah diterapkan di URL (bukan pilihan belum disubmit)
                        d.start_year = <?= json_encode($filter['start_date'] ?? '') ?>;
                        d.end_year = <?= json_encode($filter['end_date'] ?? '') ?>;
                    },
                    error: function(xhr) {
                        console.error('Alarm history AJAX error:', xhr.status, xhr.responseText);
                    }
                },
                columns: [{
                        data: 'asset_id',
                        orderable: false
                    },
                    {
                        data: 'device_type',
                        orderable: false
                    },
                    {
                        data: 'date_label',
                        orderable: true
                    },
                    {
                        data: 'alarm_title',
                        orderable: false
                    },
                    {
                        data: 'severity_badge',
                        orderable: false,
                        render: function(data, type, row) {
                            // AJAX sudah mengirim HTML badge jika severity tersedia.
                            // Jika kosong / hanya titik, tampilkan Unclassified.
                            const raw = data == null ? '' : String(data);
                            const plainText = $('<div>').html(raw).text()
                                .replace(/[●•\s]/g, '').trim();

                            if (plainText !== '') {
                                return raw;
                            }

                            return '<span class="badge text-white badge-status" ' +
                                'style="border: 1px solid #85858580; background-color: #85858533;">' +
                                '<span style="color:#858585;">●</span> Unclassified</span>';
                        }
                    },
                    {
                        data: 'clearance_duration',
                        orderable: false
                    },
                    {
                        data: 'clearance_type_label',
                        orderable: false
                    }
                ],
                language: {
                    paginate: {
                        previous: 'Previous',
                        next: 'Next'
                    },
                    processing: 'Loading...'
                }
            });
        });
    </script>

    <script>
        const btn = document.getElementById('btnToggleAlarm');
        const icon = document.getElementById('iconToggleAlarm');
        const content = document.getElementById('contentAcc');

        btn.addEventListener('click', function() {
            if (content.style.display === "none") {

                content.style.display = "block";
                icon.classList.remove('rotate-270');
                icon.classList.add('rotate-90');
            } else {
                content.style.display = "none";
                icon.classList.remove('rotate-90');
                icon.classList.add('rotate-270');
            }

        });
    </script>

    <script>
        const btnTotal = document.getElementById('btnToggleTotalAlarm');
        const iconTotal = document.getElementById('iconToggleTotalAlarm');
        const contentTotal = document.getElementById('contentTotalAlarm');

        btnTotal.addEventListener('click', function() {
            if (contentTotal.style.display === "none") {
                console.log('clicked');

                contentTotal.style.display = "block";
                iconTotal.classList.remove('rotate-270');
                iconTotal.classList.add('rotate-90');
            } else {
                contentTotal.style.display = "none";
                iconTotal.classList.remove('rotate-90');
                iconTotal.classList.add('rotate-270');
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // ===================== // YEAR PICKER (CUSTOME) // =====================
            function setupDatePicker(inputId, containerId, displayId, prevBtnId, nextBtnId, gridId) {

                let selectedDate = new Date(); // default today

                const input = document.getElementById(inputId);
                const container = document.getElementById(containerId);
                const display = document.getElementById(displayId);
                const prevBtn = document.getElementById(prevBtnId);
                const nextBtn = document.getElementById(nextBtnId);
                const grid = document.getElementById(gridId);

                function updateDisplay() {
                    display.textContent = selectedDate.toLocaleDateString("en-US", {
                        month: "long",
                        year: "numeric"
                    });
                }

                function updateInput(day) {
                    const y = selectedDate.getFullYear();
                    const m = String(selectedDate.getMonth() + 1).padStart(2, "0");
                    const d = String(day).padStart(2, "0");
                    input.value = `${y}-${m}-${d}`;
                }

                function daysInMonth(year, month) {
                    return new Date(year, month + 1, 0).getDate();
                }

                function generateGrid() {
                    grid.innerHTML = "";

                    const year = selectedDate.getFullYear();
                    const month = selectedDate.getMonth();
                    const totalDays = daysInMonth(year, month);

                    for (let day = 1; day <= totalDays; day++) {
                        const btn = document.createElement("button");
                        btn.textContent = day;
                        btn.className = "btn btn-outline-light border-0 text-white p-0";
                        btn.style.fontSize = "12px";
                        btn.addEventListener("click", () => {
                            updateInput(day);
                            container.style.display = "none";
                        });

                        grid.appendChild(btn);
                    }
                }

                prevBtn.addEventListener("click", () => {
                    selectedDate.setMonth(selectedDate.getMonth() - 1);
                    updateDisplay();
                    generateGrid();
                });

                nextBtn.addEventListener("click", () => {
                    selectedDate.setMonth(selectedDate.getMonth() + 1);
                    updateDisplay();
                    generateGrid();
                });

                function show() {
                    container.style.display = "block";
                    updateDisplay();
                    generateGrid();
                }

                input.addEventListener("click", show);
                input.parentElement.querySelector(".icon img")
                    ?.addEventListener("click", show);

                return {
                    reset: () => {
                        input.value = "";
                        selectedDate = new Date();
                        container.style.display = "none";
                    },
                    getValue: () => input.value
                };
            }
            const startDatePicker = setupDatePicker(
                "startYearInput",
                "startYearContainer",
                "yearDisplayStart",
                "prevYearStart",
                "nextYearStart",
                "yearGridStart"
            );

            const endDatePicker = setupDatePicker(
                "endYearInput",
                "endYearContainer",
                "yearDisplayEnd",
                "prevYearEnd",
                "nextYearEnd",
                "yearGridEnd"
            );
            document.getElementById("resetYears").addEventListener("click", () => {
                startDatePicker.reset();
                endDatePicker.reset();
            });
            // ===================== // SUBMIT BUTTON // =====================
            document.getElementById("submitYears").addEventListener("click", () => {
                document.getElementById("formStartYear").value = startDatePicker.getValue();
                document.getElementById("formEndYear").value = endDatePicker.getValue();
                document.getElementById("yearFilterForm").submit();
            });
        });
    </script>







    <?= $this->endSection(); ?>
