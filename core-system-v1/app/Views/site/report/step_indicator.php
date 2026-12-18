<style>
    .circle-inactive {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 30px;
        border: 1px solid #A8A6A633;
        color: #404040;
        background: #000000;
        font-size: 14px;
        font-weight: 400 !important;
        padding: 11px 15px;
        z-index: 1;
        position: relative;

    }

    .circle-active {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 30px;
        border: 1.5px solid #fff;
        color: #1A1A19;
        background: #fff;
        font-size: 14px;
        font-weight: 400 !important;
        padding: 11px 15px;
        z-index: 1;
        position: relative;
    }

    .progress-steps {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        margin: auto;
        gap: 18px;
    }

    .progress-steps::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2px;
        background: #A8A6A6;
        z-index: 0;
    }

    .circle-active a,
    .circle-inactive a {
        color: #fff;
    }

    .circle-active .label-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        /* jarak angka & label */
        white-space: nowrap;
        /* <<< cegah teks turun */
    }
</style>



<div class="col-12">
    <nav class="breadcrumb-nav" style="display: flex; align-items: center; gap: 6px; font-size: 12px;">
        <a href="<?= base_url('site/report/index/' . $url_akses) ?>" style="text-decoration: none; color: #858585;">Report</a>
        <img src="<?= base_url('public/icon/csms/ic-chevron-putih.svg') ?>" alt="">
        <a href="#" style="text-decoration: none; color: #ffff;">Create Report</a>
    </nav>
</div>


<?php
$totalSteps = 3;
$labels = [
    1 => "Select Parameter",
    2 => "Select Content",
    3 => "Preview"
];


?>
<div class="col-md-12 text-center mt-3">
    <p class="mb-0 text-head" style="font-size: 20px; font-weight: 600; color:#fff">
        Create Report</p>
    <span class="text-subhead" style="font-size: 14px; color: #858585; font-weight:400">
        Follow this step-by-step guide to create a Report.
    </span>
</div>
<div class="col-md-6" style="margin-top: 42px;">

    <div class="group d-flex justify-content-center progress-steps">
        <?php for ($i = 1; $i <= $totalSteps; $i++): ?>

            <?php $isActive = ($i == $currentStep);
            $idReportEnc = isset($report['id_report']) ? '/' . encrypt_url($report['id_report']) : '';
            $locked = ($i > 1 && empty($report['id_report']));
            ?>
            
            <a href="<?= $locked ? 'javascript:void(0)' : base_url('site/report/create/' . $url_akses . '/' . $i . $idReportEnc ) ?>" style="text-decoration:none;">

                <?php if ($isActive): ?>
                    <!-- ACTIVE STYLE -->
                    <div class="circle-active">
                        <div class="label-wrap" style="cursor:pointer">
                            <span><?= $i ?>.</span>
                            <span><?= $labels[$i] ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- INACTIVE STYLE -->
                    <div class="circle-inactive">
                        <div class="label-wrap" style="cursor:pointer" onclick="<?= base_url('site/report/create/' . $url_akses . '/' . $i . $idReportEnc) ?>">
                            <span><?= $i ?>.</span>
                            <span><?= $labels[$i] ?></span>
                        </div>
                    </div>
                <?php endif; ?>

            </a>
        <?php endfor; ?>
    </div>
</div>