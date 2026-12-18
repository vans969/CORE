<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
    .card-custom {
        background-color: #151418;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 20px;
    }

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
                <?php if (in_array(session()->get('role_app'), ['U', 'P'], true)): ?>
                <div class="k-pica card" style="<?= ($no == 2 || $no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/2/1') ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>Target</span>
                    </a>
                </div>
                <?php endif; ?>
                <!--<div class="k-pica card" style=" ($no == 4) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">-->
                <!--    <a class="content" href=" base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/4') ?>" style="display: block; width: 100%; font-size: 12px; ($no == 4) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">-->
                <!--        <span>PR Target</span>-->
                <!--    </a>-->
                <!--</div>-->
            </div>
        </div>
    </div>
    <?php if ($no == 1) {
        echo $this->include('site/general_information/v_detail_information');
    } elseif ($no == 2) {
        echo $this->include('site/general_information/v_target_project');
    }
    // elseif ($no == 4) {
    //     echo $this->include('site/general_information/v_pr');
    // } 
    else {
        echo $this->include('site/general_information/v_target_project');
    }
    ?>

</div>




<?= $this->endSection(); ?>