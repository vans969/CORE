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



    .line-class {
        margin: 28px 0;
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
        padding: 13px 18px;
        text-align: left;
        vertical-align: middle;

    }

    .table tbody tr td {
        font-weight: 500;
        font-size: 12px;
        padding: 21px 18px;
        color: #FFFFFF;
        line-height: 18px;
        vertical-align: middle;
        text-align: left;

    }

    .table tbody tr {
        background-color: #0b0b0d;
        cursor: pointer;
    }

    .title {
        font-weight: 700;
        font-size: 26px;
    }

    .table tbody tr:nth-child(odd) {
        background-color: #16171B;
        /* row ganjil merah */
    }

    .sub-title {
        font-weight: 500;
        font-size: 16px;
        color: #858585;

    }
</style>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <h1 class="text-white mb-2 title">
                    <?= $subtitle ?>
                </h1>
                <p class="sub-title">
                    <?= $spantitle ?>
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-upload text-white" onclick="window.location.href='<?= base_url('site/report/create/' . $url_akses . '/1') ?> '">Create Report</button>
            </div>

        </div>
    </div>
</div>
<hr class="line-class">

<div class="card card-custom mb-2 border-0 rounded-0 my-table">
    <div class="card p-0" style="background: none;border:1px solid #E9EAEB1A;border-radius: 10px 10px 0 0;">
        <div class="table-responsive">
            <table class="table table-bordered m-0" style="border: 1px #E9EAEB1A;">
                <thead style="background-color:#101015;">
                    <tr>
                        <th>Created Date</th>
                        <th>Period Type</th>
                        <th>Reporting Period</th>
                        <th>Parameter</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report as $r): ?>
                        <tr onclick="window.location.href='<?= base_url('site/report/create/' . $url_akses . '/3/' . encrypt_url($r['id_report'])) ?>'">
                            <td><?= date('Y-m-d', strtotime($r['created_at'])) ?></td>
                            <td><?= $r['periode_type'] ?></td>
                            <td>
                                <?php if($r['periode_type'] == 'Monthly'):?>
                                    <?= date('F Y', strtotime($r['date'])) ?>
                                <?php elseif($r['periode_type'] == 'Daily'):?>
                                    <?= date('d F Y', strtotime($r['date'])) ?>
                                <?php elseif($r['periode_type'] == 'Annual'):?>
                                    <?= date('Y', strtotime($r['date'])) ?>
                                <?php endif;?>
                            </td>
                            <td><?= $r['parameter'] ?></td>
                        </tr>
                    <?php endforeach; ?>



                </tbody>
            </table>
        </div>
    </div>
</div>








<?= $this->endSection(); ?>
