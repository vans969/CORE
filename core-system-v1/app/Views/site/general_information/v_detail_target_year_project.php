<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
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
    #table-style_wrapper .dataTables_paginate {
        text-align: center !important;
        float: none !important;
        margin-top: 20px;
        color: white;
    }

    /* Tombol pagination */
    #table-style_wrapper .dataTables_paginate .paginate_button {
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
    #table-style_wrapper .dataTables_paginate .paginate_button:hover {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
    }

    /* Tombol aktif */
    #table-style_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
        font-weight: bold;
    }

    /* Disabled */
    #table-style_wrapper .dataTables_paginate .paginate_button.disabled {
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
        padding: 27px 0;
        text-align: center;
        vertical-align: middle;

    }

    .table tbody tr td {
        font-weight: 500;
        font-size: 12px;
        padding: 17px 0;
        color: #FFFFFF;
        line-height: 18px;
        vertical-align: middle;
        text-align: center;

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
        transition: .2s ease;
    }

    .rotate-270 {
        transform: rotate(270deg);
        transition: .2s ease;
    }

    .badge-status {
        font-weight: 500;
        font-size: 14px;
        padding: 7px 9px;
        border-radius: 8px;
    }

    .detail-inverter tbody tr td {
        text-align: left;
        padding: 8px 18px;
    }

    .detail-inverter tbody tr td h5 {
        font-weight: 400;
        font-size: 14px;
        color: #858585;
        margin-bottom: 4px;
    }

    .detail-inverter {
        table-layout: fixed;
    }

    .detail-inverter tbody tr td span {
        font-weight: 400;
        font-size: 12px;
        color: #FFFDF6;
    }

    .label-radio {
        font-weight: 400;
        font-size: 12px;
        color: #F8FAFC
    }
    .pagination .page-link {
        background-color: #1c1c1c;
        color: #ddd;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        /* kontrol ukuran tombol */
        min-width: 40px;
        /* biar semua sama lebar */
        text-align: center;
    }

    .pagination .page-item.active .page-link {
        background-color: #444;
        /* warna berbeda */
        color: #fff;
        border: 1px solid #666;
        box-shadow: none;
        /* hilangkan efek shadow */
        transform: none;
        /* hilangkan efek scaling */
    }
    
    .dataTables_paginate.paging_simple_numbers{
        background: #16171B !important;
        border-radius: 0 0 8px 8px!important;
        width: 100%!important;
        text-align: center!important;
    }
    #prTable_next::after{
        content: '→' !important;
    }
    #prTable_previous::before{
        content: '←' !important;
    }
    #prTable_wrapper .paginate_button.next{
        float: right!important;
    }
    #prTable_wrapper .paginate_button.previous{
        float: left!important;
    }
    
    #prTable_wrapper .paginate_button {
        color:#fff!important;
    }
    table.dataTable tbody th, table.dataTable tbody td{
        padding: 17px 0 !important;
    }
    .table-bordered > :not(caption) > * > * {
        border-width: 1px 1px !important;
    }
    .table > :not(:last-child) > :last-child > * {
        border-bottom-color: rgba(0, 0, 0, 0.3) !important;
    }
    table.dataTable thead th{
        text-align: center!important;
    }
</style>
<div class="page-header d-print-none">
    <div class="col-md-12" style="margin-top: 18px;">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <span class="text-white mb-2 title">
                    <?= $project['nama_project'] ?>
                </span>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 18px;">
        <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
            <div class="d-md-flex">
                <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/1') ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span style="font-weight: 500;">Site Information</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 2 || $no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/2') ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>Target</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="detail" style="margin-top: 18px;">
        <div class="col-7 d-flex align-items-center">
            <nav class="breadcrumb-nav" style="display: flex; align-items: center; gap: 6px;">
                <a href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/2') ?>" style="text-decoration: none; color: #7E7E7E; font-size: 16px; font-weight: 500;">Yearly Overview</a>
                <img src="<?= base_url('public/icon/csms/ic-chevron-putih.svg') ?>" width="10px" height="10px" alt="">
                <a href="#" style="text-decoration: none; color: #F8FAFC; font-size: 16px; font-weight: 500;"><?= esc($breadcrumb_label) ?></a>
            </nav>
        </div>
        <div class="col-md-12">
            <div class="card card-custom" style="background-color: #151418; border: 1px solid #1D2129; border-radius:10px">
                <div class="head" style="background-color: #0B0B0D; padding: 18px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="font-weight:600;font-size:16px;color:#F8FAFC;margin:0;">Energy Target</h4>

                        <div class="d-flex align-items-center gap-2">
                            <button class="btn"
                                style="background: #2C65EB; border: none; color: #FFFFFF; padding: 0 14px; height: 28px; display: flex; justify-content: center; align-items: center; border-radius: 6px; font-size: 10px; font-weight: 500; gap: 8px;"
                                data-bs-toggle="modal"
                                data-bs-target="#addModal">
                                Add Data
                                <img src="<?= base_url('public/icon/WorkMS/ic-add.svg') ?>" style="width: 12px; height: 12px;" />
                            </button>

                            <button type="button"
                                onclick="toggleSection('energyTargetContent','energyTargetIcon')"
                                style="background:transparent;border:1px solid #FFFFFF1A;width:32px;height:32px;border-radius:6px;">
                                <img id="energyTargetIcon" src="<?= base_url('public/icon/csms/ic-chevron-putih.svg') ?>" width="12" height="12" class="rotate-90">
                            </button>
                        </div>
                    </div>
                </div>

                <div id="energyTargetContent">
                    <div class="table-responsive">
                        <table class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;">
                            <thead style="background-color:#151418;">
                                <tr>
                                    <th>Month</th>
                                    <th>Project</th>
                                    <?php if (in_array($project['initial'], ['HBP', 'WWR', 'WRB'])): ?>
                                        <th>PPA Target</th>
                                        <th>Company Target</th>
                                    <?php else: ?>
                                        <th>Min. Energy Target</th>
                                        <th>Energy Target</th>
                                    <?php endif; ?>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($target as $t) : ?>
                                    <tr>
                                        <td scope="row">
                                            <a href="#" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#detail<?= $t['id_target'] ?>">
                                                <?= date('F Y', strtotime($t['tahun'])) ?>
                                            </a>
                                        </td>
                                        <td><?= $t['nama_project'] ?></td>
                                        <td><?= rupiah2($t['total_pln']) ?></td>
                                        <td><?= rupiah2($t['total_company']) ?></td>
                                        <td style="display:flex; align-items:center; justify-content:center;">
                                            <div class="option" style="display:flex; gap:10px;">
                                                <img src="<?= base_url('public/assets/icon/navbar/ic-edit.svg') ?>"
                                                    style="width:18px; height:18px; cursor:pointer;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#exampleModal<?= $t['id_target'] ?>"
                                                    title="edit">

                                                <span style="color:#FFFFFF66;">|</span>

                                                <a href="<?= base_url('site/Generalinformation/deleteTarget/' . $url_akses . '/' . $t['tahun']) ?>"
                                                    class="btn-done-confirm"
                                                    data-title="Delete Target"
                                                    data-message="You’re about to delete this target data. This action cannot be undone. Do you want to continue?">
                                                    <img src="<?= base_url('public/assets/icon/navbar/ic-trash.svg') ?>"
                                                        style="width:18px; height:18px; cursor:pointer;"
                                                        title="Delete Target">
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="detail" style="margin-top: 18px;">
        <div class="col-md-12">
            <div class="card card-custom" style="background-color: #151418; border: 1px solid #1D2129; border-radius:10px">
                <div class="head" style="background-color: #0B0B0D; padding: 18px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="font-weight:600;font-size:16px;color:#F8FAFC;margin:0;">Performance Ratio Target</h4>

                        <div class="d-flex align-items-center gap-2">
                            <button class="btn"
                                style="background: #2C65EB; border: none; color: #FFFFFF; padding: 0 14px; height: 28px; display: flex; justify-content: center; align-items: center; border-radius: 6px; font-size: 10px; font-weight: 500; gap: 8px;"
                                data-bs-toggle="modal"
                                data-bs-target="#exampleModal">
                                Add Data
                                <img src="<?= base_url('public/icon/WorkMS/ic-add.svg') ?>" style="width: 12px; height: 12px;" />
                            </button>

                            <button type="button"
                                onclick="toggleSection('prTargetContent','prTargetIcon')"
                                style="background:transparent;border:1px solid #FFFFFF1A;width:32px;height:32px;border-radius:6px;">
                                <img id="prTargetIcon" src="<?= base_url('public/icon/csms/ic-chevron-putih.svg') ?>" width="12" height="12" class="rotate-270">
                            </button>
                        </div>
                    </div>
                </div>

                <div id="prTargetContent" style="display: none;">
                    <div class="table-responsive">
                        <table id="prTable" class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;">
                            <thead style="background-color:#151418;">
                                <tr>
                                    <th>Year</th>
                                    <th>PR Target</th>
                                    <!--<th>Up</th>-->
                                    <!--<th>Down</th>-->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pr)): ?>
                                    <?php foreach ($pr as $p): ?>
                                        <tr>
                                            <td>
                                                <?= $p['tahun'] ?>
                                            </td>
                                            <td><?= rupiah2($p['pr']) ?></td>
                                            <!--<td> rupiah2($p['up']) ?></td>-->
                                            <!--<td> rupiah2($p['down']) ?></td>-->
                                            <td style="display:flex; align-items:center; justify-content:center;">
                                                <div class="option" style="display:flex; gap:10px;">
                                                    <img src="<?= base_url('public/assets/icon/navbar/ic-edit.svg') ?>"
                                                        style="width:18px; height:18px; cursor:pointer;"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal<?= $p['id_reference'] ?>"
                                                        title="edit">

                                                    <span style="color:#FFFFFF66;">|</span>

                                                    <a href="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/delete/' . $p['id_reference']) ?>"
                                                        class="btn-done-confirm"
                                                        data-title="Delete PR"
                                                        data-message="You’re about to delete this PR Target data. This action cannot be undone. Do you want to continue?">

                                                        <img src="<?= base_url('public/assets/icon/navbar/ic-trash.svg') ?>"
                                                            style="width:18px; height:18px; cursor:pointer;"
                                                            title="Delete PR">
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal<?= $p['id_reference'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
                                                <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
                                                    <form action="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/edit/' . $p['id_reference']) ?>" method="post" enctype="multipart/form-data">
                                                        <input type="text" value="<?= $url_akses ?>" name="url_akses" hidden>
                                                        <input type="text" value="<?= $p['id_reference'] ?>" name="id_reference" hidden>
                                                        <div class="p-4">
                                                            <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                                                            <p class="text-muted mb-2" style="font-size:14px;">Edit your PR Target for this project</p>
                                                            <div class="mb-3">
                                                                <label class="form-label font-weight-bold custom-label">Tahun</label>
                                                                <select class="form-control custom-form-control" name="year" required>
                                                                    <option value="">Select Year</option>
                                                                    <?php
                                                                    $startYear   = 2015;
                                                                    $currentYear = date('Y');
                                                                    $endYear     = $currentYear + 30;

                                                                    $selectedYear = isset($p['tahun']) ? $p['tahun'] : '';

                                                                    for ($year = $startYear; $year <= $endYear; $year++):
                                                                    ?>
                                                                        <option value="<?= $year ?>" <?= ($year == $selectedYear ? 'selected' : '') ?>>
                                                                            <?= $year ?>
                                                                        </option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label font-weight-bold custom-label">PR Target</label>
                                                                <input type="text"
                                                                    class="form-control custom-form-control only-num-dot"
                                                                    inputmode="decimal"
                                                                    autocomplete="off"
                                                                    name="pr"
                                                                    value="<?= isset($p['pr']) ? $p['pr'] : '' ?>"
                                                                    required
                                                                    placeholder="Example : 27.85">
                                                            </div>
                                                            <!--<div class="mb-3">-->
                                                            <!--    <label class="form-label font-weight-bold custom-label">Up</label>-->
                                                            <!--    <input type="text"-->
                                                            <!--        class="form-control custom-form-control only-num-dot"-->
                                                            <!--        inputmode="decimal"-->
                                                            <!--        autocomplete="off"-->
                                                            <!--        name="up"-->
                                                            <!--        value=" isset($p['up']) ? $p['up'] : '' ?>"-->
                                                            <!--        required-->
                                                            <!--        placeholder="Example : 27.85">-->
                                                            <!--</div>-->
                                                            <!--<div class="mb-3">-->
                                                            <!--    <label class="form-label font-weight-bold custom-label">Down</label>-->
                                                            <!--    <input type="text"-->
                                                            <!--        class="form-control custom-form-control only-num-dot"-->
                                                            <!--        inputmode="decimal"-->
                                                            <!--        autocomplete="off"-->
                                                            <!--        name="down"-->
                                                            <!--        value=" isset($p['down']) ? $p['down'] : '' ?>"-->
                                                            <!--        required-->
                                                            <!--        placeholder="Example : 27.85">-->
                                                            <!--</div>-->

                                                            <div class="d-flex justify-content-end p-3 mt-2">
                                                                <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal Edit -->
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/Generalinformation/addTarget') ?>" method="post" enctype="multipart/form-data">
                <input type="text" value="<?= $url_akses ?>" name="url_akses" hidden>
                <div class="p-4">
                    <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Set your target for this project</p>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Month</label>
                        <input type="month" class="form-control custom-form-control" name="month" required placeholder="Input...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">PLN Target (Min. Delivered) Daily</label>
                        <input type="text" class="form-control custom-form-control number-id" name="pln_target" required placeholder="Example : 27.854,00" inputmode="decimal" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Company Target (Energy Production) Daily</label>
                        <input type="text" class="form-control custom-form-control number-id" name="company_target" required placeholder="Example : 35.347,00" inputmode="decimal" autocomplete="off">                    </div>
                    <!--<div class="mb-3">-->
                    <!--    <label class="form-label font-weight-bold custom-label">Daily Target Company</label>-->
                    <!--    <input type="text" class="form-control custom-form-control" name="daily_target" required placeholder="Example : 930,00">-->
                    <!--</div>-->
                    <!-- Button -->
                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<?php

use Config\Database;

$db = Database::connect();
foreach ($target as $t) :
    $month = date('Y-m', strtotime($t['tahun']));

    $load_target = $db->query(
        "SELECT 
            SUM(pln_target) AS pln_target,
            daily_target,
            SUM(company_target) AS company_target
         FROM tbl_energy_target
         WHERE id_project = ?
         AND DATE_FORMAT(tahun, '%Y-%m') = ?",
        [$url_akses, $month]
    )->getRowArray();
?>

    <div class="modal fade" id="exampleModal<?= $t['id_target'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
            <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
                <form action="<?= base_url('site/Generalinformation/editTarget') ?>" method="post" enctype="multipart/form-data">
                    <input type="text" value="<?= $url_akses ?>" name="url_akses" hidden>
                    <div class="p-4">
                        <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                        <p class="text-muted mb-2" style="font-size:14px;">Edit your target for this project</p>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold custom-label">Month</label>
                            <input type="month" class="form-control custom-form-control" value="<?= $month ?>" name="month" required placeholder="Input...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold custom-label">PLN Target (Min. Delivered) Daily</label>
                            <input type="text" class="form-control custom-form-control number-id" value="<?= number_format((float)$load_target['pln_target'], 2, ',', '.') ?>" name="pln_target" required placeholder="Example : 27.854,00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold custom-label">Company Target (Energy Production) Daily</label>
                            <input type="text" class="form-control custom-form-control number-id" value="<?= number_format((float)$load_target['company_target'], 2, ',', '.') ?>" name="company_target" required placeholder="Example : 27.854,00">
                        </div>
                        <!--<div class="mb-3">-->
                        <!--    <label class="form-label font-weight-bold custom-label">Daily Target Company</label>-->
                        <!--    <input type="text" class="form-control custom-form-control" value="round($load_target['daily_target'], 0) ?>" name="daily_target" required placeholder="Example : 27.854,00">-->
                        <!--</div>-->
                        <!-- Button -->
                        <div class="d-flex justify-content-end p-3 mt-2">
                            <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
<?php endforeach; ?>


<?php
$db = Database::connect();

foreach ($target as $t) :
    $month = date('Y-m', strtotime($t['tahun']));

    $load_target = $db->query("
        SELECT * 
        FROM tbl_energy_target 
        WHERE id_project = ?
        AND DATE_FORMAT(tahun, '%Y-%m') = ?
    ", [$url_akses, $month])->getResultArray();
?>
    <div class="modal fade" id="detail<?= $t['id_target'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:800px; width:100%;">
            <div class="modal-content" style="border: 1px solid #1D2129; border-radius:12px; padding: 18px; background-color: #0B0B0D;">
                <div class="table-responsive">
                    <table class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;">
                        <thead style="background-color:#151418;">
                            <tr>
                                <th>Date</th>
                                <?php if (in_array($project['initial'], ['HBP', 'WWR', 'WRB'])): ?>
                                    <th>PPA Target</th>
                                    <th>Company Target</th>
                                <?php else: ?>
                                    <th>Min. Energy Target</th>
                                    <th>Energy Target</th>
                                <?php endif; ?>

                                <!--<th>Daily Target Company</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($load_target as $lt) : ?>
                                <tr>
                                    <td><?= $lt['tahun'] ?></td>
                                    <td><?= rupiah2(round($lt['pln_target'], 2)) ?></td>
                                    <td><?= rupiah2(round($lt['company_target'], 2)) ?></td>
                                    <!--<td> round($lt['daily_target'], 2) ?></td>-->
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<script>
    function toggleSection(contentId, iconId) {
        const content = document.getElementById(contentId);
        const icon = document.getElementById(iconId);

        if (!content || !icon) return;

        const isHidden = content.style.display === 'none';

        content.style.display = isHidden ? '' : 'none';

        if (isHidden) {
            icon.classList.remove('rotate-270');
            icon.classList.add('rotate-90');
        } else {
            icon.classList.remove('rotate-90');
            icon.classList.add('rotate-270');
        }
    }
</script>
<script>
    document.querySelectorAll('.number-id').forEach((input) => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/[^\d,]/g, '');

            const firstCommaIndex = value.indexOf(',');
            let integerPart = value;
            let decimalPart = '';

            if (firstCommaIndex !== -1) {
                integerPart = value.substring(0, firstCommaIndex);
                decimalPart = value.substring(firstCommaIndex + 1).replace(/,/g, '');
            }

            if (integerPart !== '') {
                integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            this.value = firstCommaIndex !== -1
                ? integerPart + ',' + decimalPart
                : integerPart;
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', function() {
            this.querySelectorAll('.number-id').forEach((el) => {
                el.value = el.value.replace(/\./g, '').replace(',', '.');
            });
        });
    });
</script>

<!-- Modal Add -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/add') ?>" method="post" enctype="multipart/form-data">
                <!-- <input type="text" value=" $url_akses ?>" name="url_akses" hidden> -->
                <div class="p-4">
                    <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Add your PR Target for this project</p>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Tahun</label>
                        <select class="form-control custom-form-control" name="year" required>
                            <option value="">Select Year</option>
                            <?php
                            $startYear = 2015;
                            $currentYear = date('Y');
                            $endYear = $currentYear + 30;

                            for ($year = $startYear; $year <= $endYear; $year++):
                            ?>
                                <option value="<?= $year ?>" <?= ($year == $currentYear ? 'selected' : '') ?>>
                                    <?= $year ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">PR Target</label>
                        <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" value="" name="pr" required placeholder="Example : 27.85">
                    </div>
                    <!--<div class="mb-3">-->
                    <!--    <label class="form-label font-weight-bold custom-label">Up</label>-->
                    <!--    <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" value="" name=" up" required placeholder="Example : 27.85">-->
                    <!--</div>-->
                    <!--<div class="mb-3">-->
                    <!--    <label class="form-label font-weight-bold custom-label">Down</label>-->
                    <!--    <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" name="down" required placeholder="Example : 27.85">-->
                    <!--</div>-->

                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- Modal Add -->

<script>
    $(document).ready(function () {
        const table = $('#prTable').DataTable({
            paging: true,
            pageLength: 10,
            displayStart: 0,
            searching: true,
            info: false,
            lengthChange: false,
            ordering: false,
            dom: 'rtp'
        });
    
        
    });
    let alertCooldown = false;

    function showAlert() {
        if (!alertCooldown) {
            alert("Only numbers (0–9) and a dot (.) are allowed.");
            alertCooldown = true;
            setTimeout(() => alertCooldown = false, 800);
        }
    }

    document.addEventListener('input', function(e) {
        if (!e.target.classList.contains('only-num-dot')) return;

        let original = e.target.value;

        // Hapus karakter selain angka dan titik
        let cleaned = original.replace(/[^0-9.]/g, '');

        // Cegah lebih dari 1 titik
        let parts = cleaned.split('.');
        if (parts.length > 2) {
            cleaned = parts[0] + '.' + parts.slice(1).join('');
        }

        // Jika ada perubahan (berarti ada karakter salah)
        if (original !== cleaned) {
            showAlert();
            e.target.value = cleaned;
        }
    });
</script>


<?= $this->endSection(); ?>