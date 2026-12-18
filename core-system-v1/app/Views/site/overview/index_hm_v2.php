<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
    .card-custom {
        background-color: #151418;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }

    /*.popover-body {*/
    /*    color: white;*/
    /*    background: #282828;*/
    /*    padding: 10px;*/
    /*    font-weight: 400;*/
    /*    font-size: 12px;*/
    /*}*/

    /*.popover-arrow {*/
    /*    background: transparent;*/
    /*}*/

    /*.bs-popover-end>.popover-arrow::after {*/
    /*    border-right-color: #282828;*/
    /*}*/


    /* Mengatur kotak utama popover */
    .popover {
        background-color: #1A1A1A !important;
        /* Warna gelap */
        border: 1px solid #333 !important;
        /* Border halus */
        border-radius: 8px !important;
        padding: 10px !important;
    }

    /* Mengatur panah popover agar ikut berwarna gelap */
    .bs-popover-top .popover-arrow::after,
    .bs-popover-bottom .popover-arrow::after {
        border-top-color: #1A1A1A !important;
        border-bottom-color: #1A1A1A !important;
    }

    /* Menghapus background putih bawaan body popover */
    .popover-body {
        color: #fff !important;
        padding: 0 !important;
    }

    /* Style untuk teks Judul (Major Alarm) */
    .popover-title {
        font-size: 10px;
        font-weight: 500;
        color: #FFFFFF;
        margin-bottom: 4px;
    }

    /* Style untuk teks Deskripsi (High impact...) */
    .popover-desc {
        font-size: 10px;
        font-weight: 400;
        color: #F6F8FA;
        /* Warna abu terang agar kontras */
    }

    .fc-theme-standard .fc-scrollgrid {
        border: 1px solid transparent !important;
    }

    .btn-back {
        background: transparent;
        border: none;
        cursor: pointer;
    }

    .btn-back img {
        width: 60px;
        height: 32px;
    }


    #chart-tooltip {
        opacity: 0;
        position: absolute;
        background: #1A1A1A;
        color: white;
        border-radius: 8px;
        padding: 12px;
        pointer-events: none;
        transition: all .1s ease;
        min-width: 220px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.5);
        font-family: 'Poppins', sans-serif;
        z-index: 100;
    }

    .tooltip-title {
        font-weight: bold;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .tooltip-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 12px;
    }

    .tooltip-left {
        display: flex;
        align-items: center;
    }

    .tooltip-color {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        margin-right: 10px;
    }

    .tooltip-right {
        font-weight: 500;
        margin-left: 20px;
        color: #E0E0E0;
    }



    /* Membuat legend custom */
    .custom-legend-item.hidden {
        opacity: 0.5;
        /* Membuat item legenda sedikit pudar */
        text-decoration: line-through;
        /* Menambahkan garis coret pada teks */
    }

    .custom-legend {
        display: flex;
        justify-content: center;
        gap: 18px;
        margin-top: 18px;
        /* jarak dari chart = mt-3 */
    }

    .custom-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        /* ⬅ ubah ukuran teks legend */
        color: #C6C6C6;
        /* ⬅ ubah warna teks legend */
        cursor: pointer;
        transition: all 0.2s;
    }

    .custom-legend-color {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        /* ⬅ bulat */
    }

    .note-btn,
    .note-btn-group,
    .note-toolbar,
    .note-dropdown-menu {
        background: transparent !important;
        border: 0 !important;
    }

    .note-editor {
        border: 1px solid rgba(222, 230, 237, 0.1) !important;
        border-radius: 5px !important;
    }

    .note-btn,
    .note-editable {
        color: #fff !important;
    }

    .filter-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #1E201E;
        color: #fff;
        padding: 7px 6px;
        border-radius: 5px;
        font-size: 10px;
    }

    .filter-badge button {
        background: transparent;
        border: 0;
        color: #fff;
        cursor: pointer;
    }

    .badge-status-plant {
        display: inline-flex;
        align-items: center;
        background: #00997033;
        color: #ffff;
        padding: 4px 6px;
        border-radius: 6px;
        border: 1px solid #FFFFFF1A;
        font-size: 12px;
        font-weight: 500;
        gap: 5px;
    }

    .badge-status-plant .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }



    .modal-size-custom {
        max-width: 1057px;
        width: 100%;
        margin: 1.75rem auto;
    }

    .modal-content-custom {
        min-height: 617px;
        background-color: #101015;
        border: 1px solid #1D2129;
        border-radius: 12px;
        padding: 30px;
    }

    .detail-header h5 {
        font-size: 26px;
        font-weight: 500;
    }

    .btn-back {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }

    .chart-container {
        position: relative;
        margin-top: 20px;
        height: 450px;
        /* Tinggi area grafik */
        width: 100%;
    }


    .custom-form-filter {
        width: 100%;
        height: 36px;
        background: #161616;
        border: 1px solid #FFFFFF1A;
        color: #7E7E7E !important;
        padding: 8px 35px 8px 12px;
        border-radius: 6px;

        /* Matikan panah bawaan */
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;

        /* Ikon Chevron Down */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%237E7E7E'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        background-size: 16px !important;
    }

    /* Keadaan saat Select diklik/fokus */
    .custom-form-filter:focus {
        background-color: transparent;
        border: 1px solid #dee6ed1a;
        outline: none;
        box-shadow: none;

        /* Ganti ke Ikon Chevron Up */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23FFFFFF'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 15l7-7 7 7'%3E%3C/path%3E%3C/svg%3E") !important;
    }

    /* Tetap menjaga list option berwarna gelap */
    .custom-form-filter option {
        background-color: #161616;
        color: #FFFFFF;
    }


    /* Container untuk input yang disembunyikan tapi bisa diklik */
    /* Container untuk menumpuk tombol dan input asli */
    .input-wrapper {
        position: relative;
        width: 100%;
    }

    /* Tombol tiruan yang cantik */
    .custom-select-trigger {
        background: #1D1D21;
        border: 1px solid #FFFFFF1A;
        color: #7E7E7E;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        height: 38px;
        width: 100%;
    }

    /* Input asli dibuat transparan dan diletakkan di atas tombol */
    .hidden-input-ghost {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        /* Tidak terlihat tapi bisa diklik */
        cursor: pointer;
        z-index: 10;
    }

    /* Memastikan picker kalender browser muncul saat area mana saja diklik */
    input::-webkit-calendar-picker-indicator {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        cursor: pointer;
    }



    /* Mengatur lebar modal agar lebar (1057px) */
    .modal-size-custom {
        max-width: 1057px;
        /* Gunakan max-width agar responsif */
        width: 100%;
        margin: 1.75rem auto;
    }

    .modal-content-custom {
        min-height: 617px;
        /* Gunakan min-height agar konten tidak terpotong */
        background-color: #101015;
        border: 1px solid #1D2129;
        border-radius: 12px;
        padding: 30px;
    }

    .detail-header h5 {
        font-size: 26px;
        font-weight: 500;
    }

    .btn-back {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }

    /* Container Chart */
    .chart-container {
        position: relative;
        margin-top: 20px;
        height: 450px;
        /* Tinggi area grafik */
        width: 100%;
    }

    .metric-summary-cards {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .metric-summary-cards::-webkit-scrollbar {
        height: 6px;
    }

    .metric-summary-cards>div {
        flex: 0 0 auto;
    }




    /* Global Popover Style */
    .popover {
        background: #1E201E !important;
        border: 1px solid #FFFFFF33 !important;
        border-radius: 6px !important;
        width: max-content !important;
        max-width: 260px !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18) !important;
        overflow: hidden;
    }

    /* Header / Title */
    .popover-header {
        background: #1E201E !important;
        color: #FFFFFF !important;
        border-bottom: none !important;

        padding: 8px 10px 8px !important;
        margin: 0 !important;

        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 500;
        line-height: 1.4;
        letter-spacing: 0;
    }

    /* Body */
    .popover-body {
        background: #1E201E !important;
        color: #F6F8FA !important;

        padding: 0 10px 8px !important;
        margin: 0 !important;

        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.4;
        letter-spacing: 0;

        white-space: normal;
        word-break: break-word;
    }

    /* Remove default bootstrap spacing */
    .popover-header:empty {
        display: none;
    }

    .popover-body p:last-child,
    .popover-body div:last-child {
        margin-bottom: 0 !important;
    }

    /* Arrow Background */
    .bs-popover-top>.popover-arrow::after {
        border-top-color: #1E201E !important;
    }

    .bs-popover-bottom>.popover-arrow::after {
        border-bottom-color: #1E201E !important;
    }

    .bs-popover-start>.popover-arrow::after {
        border-left-color: #1E201E !important;
    }

    .bs-popover-end>.popover-arrow::after {
        border-right-color: #1E201E !important;
    }

    /* Arrow Border */
    .bs-popover-top>.popover-arrow::before {
        border-top-color: #FFFFFF33 !important;
    }

    .bs-popover-bottom>.popover-arrow::before {
        border-bottom-color: #FFFFFF33 !important;
    }

    .bs-popover-start>.popover-arrow::before {
        border-left-color: #FFFFFF33 !important;
    }

    .bs-popover-end>.popover-arrow::before {
        border-right-color: #FFFFFF33 !important;
    }
</style>
<div class="page-header d-print-none">

    <div class="d-flex justify-content-end mb-2">
        <?php
        $lastUpdateText = '-';

        if (!empty($pvLastUpdate)) {
            $lastTime = strtotime($pvLastUpdate);
            $now      = time();

            $diffMinutes = floor(($now - $lastTime) / 60);

            // ✅ CASE 1: data dari masa depan (timezone beda / delay sistem)
            if ($lastTime > $now) {
                $lastUpdateText = date('d M Y, H:i', $lastTime);
            }
            // ✅ CASE 2: normal (<= 30 menit)
            elseif ($diffMinutes <= 30) {
                if ($diffMinutes <= 1) {
                    $lastUpdateText = 'Just now';
                } else {
                    $lastUpdateText = $diffMinutes . ' minutes ago';
                }
            }
            // ✅ CASE 3: lebih dari 30 menit
            else {
                $lastUpdateText = date('d M Y, H:i', $lastTime);
            }
        }
        ?>
        <span style="font-size: 12px; color: #7E7E7E; white-space: nowrap;">
            Last Update : <?= $lastUpdateText ?>
        </span>
    </div>
    <!-- line 1 -->
    <div class="col-12" style="margin-top: 18px;">
        <div class="card-custom">
            <div class="body">
                <div class="head d-flex justify-content-between align-items-center mb-3">
                    <span style="font-size:24px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Overview</span>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 180px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; letter-spacing: 1%;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-energy-deliverd.svg') ?>"
                                        alt=""
                                        width="40"
                                        height="40">
                                    <span>Today Energy Delivered</span>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-title="Today Energy Delivered"
                                        data-bs-content="Total electrical energy delivered by <?= $project['nama_project'] ?>"
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>

                                <div class="text" style="margin-top: 18px;">
                                    <span style="font-size: 20px; font-weight: 600; color: #fff; margin-right: 4px; letter-spacing: 1%;">
                                        <?= rupiah2($total_e) ?> <span class="mb-0" style="font-size: 20px; font-weight: 600; color: #696969; letter-spacing: 1%;">kWh</span>
                                    </span>
                                    <?php if (isset($compare_yesterday) && $compare_yesterday['status'] != 'neutral'): ?>
                                        <div class="d-flex align-items-center" style="margin-top: 20px;">
                                            <span style="font-size: 12px; font-weight: 400; color: <?= $compare_yesterday['status'] == 'up' ? '#009970' : '#D90000' ?>; display: inline-flex; align-items: center; gap: 4px; letter-spacing: 5%;">
                                                <?php if ($compare_yesterday['status'] == 'up'): ?>
                                                    <img src="<?= base_url('public/icon/dashboard/ic-up-delivery-green.svg') ?>" alt="up" width="12" height="12">
                                                <?php else: ?>
                                                    <img src="<?= base_url('public/icon/dashboard/ic-down-delivery.svg') ?>" alt="down" width="12" height="12">
                                                <?php endif; ?>

                                                <span>
                                                    <?= ($compare_yesterday['status'] == 'up' ? '+' : '-') . $compare_yesterday['percent'] ?>% vs yesterday
                                                </span>
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <div class="d-flex align-items-center" style="margin-top: 20px;">
                                            <span style="font-size: 10px; font-weight: 400; color: #696969;">0% vs yesterday</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (isset($filter_by) && $filter_by != 'daily'): ?>
                                        <div style="margin-bottom: 6px;">
                                            <span style="font-size: 10px; color: #858585; font-weight: 400; letter-spacing: 5%;">
                                                *This card is unaffected by the selected filter.
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 180px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; letter-spacing: 1%;">
                                    <img src="<?= base_url('public/icon/dashboard/ic_energy_achievement_1.svg') ?>"
                                        alt=""
                                        width="40"
                                        height="40">
                                    <span>Energy Achievement</span>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-title="Energy Achievement"
                                        data-bs-content="Percentage comparison between actual energy delivered and the defined monthly energy target."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>
                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        <?= $energy_deliverd_month ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
                                    </span>
                                </div>
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <?php if ($category != 'IPP'): ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Energy Target
                                                </span>
                                            <?php else: ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Company Target
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>(<?= formatDecimal($company_percent) ?>% / 100,00%)</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px; position:relative;" onmouseenter="showEnergyTooltip('energyTooltipCompany')" onmouseleave="hideEnergyTooltip('energyTooltipCompany')">
                                            <div class="w-100" style="margin-top: 2px; background-color: #FFFFFF36; border-radius: 6px; height: 2px;">
                                                <div class="w3" style="height:2px; width: <?= min(100, $company_percent) ?>%; background: #2C65EB; border-radius: 6px;"></div>
                                            </div>

                                            <div id="energyTooltipCompany" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:264px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">
                                                <?php if ($category != 'IPP'): ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Energy Target
                                                    </div>
                                                <?php else: ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Company Target
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Energy Delivered -->
                                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                                    <div style="display:flex; align-items:center; gap:6px;">
                                                        <div style="width:10px; height:10px; background: #2C65EB; border-radius:2px;"></div>
                                                        <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Company Target</span>
                                                    </div>
                                                    <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $company_target ?> kWh (<?= formatDecimal($company_percent) ?>%)</b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 8px;">
                                        <div class="col">
                                            <?php if ($category != 'IPP'): ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Min. Energy Target
                                                </span>
                                            <?php else: ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    <!--PPA Target (Min. Energy Target)-->
                                                    PPA Target
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>(<?= formatDecimal($pln_percent) ?>% / 100,00%)</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px; position:relative;" onmouseenter="showEnergyTooltip('energyTooltipPPA')" onmouseleave="hideEnergyTooltip('energyTooltipPPA')">
                                            <div class="w-100" style="margin-top: 2px; background-color: #FFFFFF36; border-radius: 6px; height: 2px;">
                                                <div class="w3" style="height:2px; width: <?= min(100, $pln_percent) ?>%; background: #C74605; border-radius: 6px;"></div>
                                            </div>

                                            <div id="energyTooltipPPA" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:264px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">
                                                <?php if ($category != 'IPP'): ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Min. Energy Target
                                                    </div>
                                                <?php else: ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        <!--PPA Target (Min. Energy Target)-->
                                                        PPA Target
                                                    </div>
                                                <?php endif; ?>
                                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                                    <div style="display:flex; align-items:center; gap:6px;">
                                                        <div style="width:10px; height:10px; background: #C74605; border-radius:2px;"></div>
                                                        <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Minimal Energy Delivered</span>
                                                    </div>
                                                    <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $pln_target ?> kWh (<?= formatDecimal($pln_percent) ?>%)</b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 180px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; letter-spacing: 1%">

                                    <img src="<?= base_url('public/icon/dashboard/ic_accumulative_achievement_1.svg') ?>"
                                        alt=""
                                        width="40"
                                        height="40">
                                    <span>Accumulative Achievement</span>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-title="Accumulative Achievement"
                                        data-bs-content="Cumulative percentage comparison between total energy delivered year-to-date and the annual energy target."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>
                                <div class="row align-items-center">
                                    <div class="col-6 text" style="margin-top: 10px;">
                                        <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                            <?= $accumulative_total_e ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
                                        </span>
                                    </div>
                                    
                                    <!-- Penambahan class d-flex dan justify-content-end untuk menggeser ke pojok kanan -->
                                    <div class="col-6 d-flex justify-content-end">
                                        <?php
                                            $score = (float) ($plantHealthCategory['plant_health'] ?? 0);
                                    
                                            // pakai helper yang sama
                                            $status = plantHealthStatus($score);
                                        ?>
                                    
                                        <span class="badge-status-plant d-inline-flex align-items-center gap-1"
                                            style="background: <?= esc($status['color']); ?>33; color: #fff;">
                                    
                                            <?= esc($status['label']); ?>
                                    
                                            <span class="dot"
                                                style="background-color: <?= esc($status['color']); ?>;">
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                <!--<div class="text" style="margin-top: 10px;">-->
                                <!--    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">-->
                                <!--        <?= $accumulative_total_e ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>-->
                                <!--    </span>-->
                                <!--</div>-->
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <?php if ($category != 'IPP'): ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Energy Target
                                                </span>
                                            <?php else: ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Company Target
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>(<?= formatDecimal($accumulative_company_percent) ?>% / 100,00%)</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px; position:relative;" onmouseenter="showEnergyTooltip('energyTooltipCompanyacumulative')" onmouseleave="hideEnergyTooltip('energyTooltipCompanyacumulative')">
                                            <div class="w-100" style="margin-top: 2px; background-color: #FFFFFF36; border-radius: 6px; height: 2px;">
                                                <div class="w3" style="height:2px; width: <?= min(100, $accumulative_company_percent) ?>%; background: #2C65EB; border-radius: 6px;"></div>
                                            </div>
                                            <div id="energyTooltipCompanyacumulative" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:264px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">
                                                <?php if ($category != 'IPP'): ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Energy Target
                                                    </div>
                                                <?php else: ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Company Target
                                                    </div>
                                                <?php endif; ?>
                                                <!-- Energy Delivered -->
                                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                                    <div style="display:flex; align-items:center; gap:6px;">
                                                        <div style="width:10px; height:10px; background: #2C65EB; border-radius:2px;"></div>
                                                        <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Company Target</span>
                                                    </div>
                                                    <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $accumulative_company_target ?> kWh (<?= formatDecimal($accumulative_company_percent) ?>%)</b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 8px;">
                                        <div class="col">
                                            <?php if ($category != 'IPP'): ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    Min. Energy Target
                                                </span>
                                            <?php else: ?>
                                                <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                    <!--PPA Target (Min. Energy Target)-->
                                                    PPA Target
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>(<?= formatDecimal($accumulative_pln_percent) ?>% / 100,00%)</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px; position:relative;" onmouseenter="showEnergyTooltip('energyTooltipPPAacumulative')" onmouseleave="hideEnergyTooltip('energyTooltipPPAacumulative')">
                                            <div class="w-100" style="margin-top: 2px; background-color: #FFFFFF36; border-radius: 6px; height: 2px;">
                                                <div class="w3" style="height:2px; width: <?= min(100, $accumulative_pln_percent) ?>%; background: #C74605; border-radius: 6px;"></div>
                                            </div>
                                            <div id="energyTooltipPPAacumulative" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:284px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">
                                                <?php if ($category != 'IPP'): ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        Min. Energy Target
                                                    </div>
                                                <?php else: ?>
                                                    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                        <!--PPA Target (Min. Energy Target)-->
                                                        PPA Target
                                                    </div>
                                                <?php endif; ?>
                                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                                    <div style="display:flex; align-items:center; gap:6px;">
                                                        <div style="width:10px; height:10px; background: #C74605; border-radius:2px;"></div>
                                                        <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Minimal Energy Delivered</span>
                                                    </div>
                                                    <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $accumulative_pln_target ?> kWh (<?= formatDecimal($accumulative_pln_percent) ?>%)</b></span>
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
    </div>

    <!-- line 2 -->
    <div class="row">
        <div class="col-6">
            <div class="card-custom" style="height: 628px;">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size: 24px; color: #F8FAFC; font-weight: 600; line-height: 100%; letter-spacing: 0.2px;">Energy Flow Diagram</span>
                    </div>
                    <!--<div class="row">-->
                    <!--    <div class="col-3">-->
                    <!--         <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">-->
                    <!--            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">-->
                    <!--            <div class="body">-->
                    <!--                <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">-->
                    <!--                    <img src="<?= base_url('public/icon/overview/ic-critical-new.svg') ?>" alt="" width="24" height="24">-->
                    <!--                    <span>Critical</span>-->
                    <!--                    <span style="font-size: 18px; color: #fff; font-weight: 600;"><?= $alarm_critical ?></span>-->
                    <!--                </span>-->

                    <!--                <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"-->
                    <!--                     alt="info"-->
                    <!--                     data-bs-toggle="popover"-->
                    <!--                     data-bs-trigger="hover focus"-->
                    <!--                     data-bs-html="true" -->
                    <!--                     data-bs-content="<div class='popover-title'>Critical Alarm</div><div class='popover-desc'>Immediate action required</div>"-->
                    <!--                     width="10"-->
                    <!--                     height="10"-->
                    <!--                     style="cursor: pointer; position: absolute; top: 8px; right: 8px;">-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--    <div class="col-3">-->
                    <!--        <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">-->
                    <!--            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">-->
                    <!--            <div class="body">-->
                    <!--                <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">-->
                    <!--                    <img src="<?= base_url('public/icon/overview/ic-major-new.svg') ?>" alt="" width="24" height="24">-->
                    <!--                    <span>Major</span>-->
                    <!--                    <span style="font-size: 18px; color: #fff; font-weight: 600;"><?= $alarm_major ?></span>-->
                    <!--                </span>-->
                    <!--                <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"-->
                    <!--                     alt="info"-->
                    <!--                     data-bs-toggle="popover"-->
                    <!--                     data-bs-trigger="hover focus"-->
                    <!--                     data-bs-html="true" -->
                    <!--                     data-bs-content="<div class='popover-title'>Major Alarm</div><div class='popover-desc'>High impact, action needed</div>"-->
                    <!--                     width="10"-->
                    <!--                     height="10"-->
                    <!--                     style="cursor: pointer; position: absolute; top: 8px; right: 8px;">-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--    <div class="col-3">-->
                    <!--        <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">-->
                    <!--            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">-->
                    <!--            <div class="body">-->
                    <!--                <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">-->
                    <!--                    <img src="<?= base_url('public/icon/overview/ic-minor-new.svg') ?>" alt="" width="24" height="24">-->
                    <!--                    <span>Minor</span>-->
                    <!--                    <span style="font-size: 18px; color: #fff; font-weight: 600;"><?= $alarm_minor ?></span>-->
                    <!--                </span>-->

                    <!--                <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"-->
                    <!--                     alt="info"-->
                    <!--                     data-bs-toggle="popover"-->
                    <!--                     data-bs-trigger="hover focus"-->
                    <!--                     data-bs-html="true" -->
                    <!--                     data-bs-content="<div class='popover-title'>Minor Alarm</div><div class='popover-desc'>Moderate impact</div>"-->
                    <!--                     width="10"-->
                    <!--                     height="10"-->
                    <!--                     style="cursor: pointer; position: absolute; top: 8px; right: 8px;">-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--    <div class="col-3">-->
                    <!--        <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">-->
                    <!--            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">-->
                    <!--            <div class="body">-->
                    <!--                <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">-->
                    <!--                    <img src="<?= base_url('public/icon/overview/ic-warning-new.svg') ?>" alt="" width="24" height="24">-->
                    <!--                    <span>Warning</span>-->
                    <!--                    <span style="font-size: 18px; color: #fff; font-weight: 600;"><?= $alarm_warning ?></span>-->
                    <!--                </span>-->

                    <!--                <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"-->
                    <!--                     alt="info"-->
                    <!--                     data-bs-toggle="popover"-->
                    <!--                     data-bs-trigger="hover focus"-->
                    <!--                     data-bs-html="true" -->
                    <!--                     data-bs-content="<div class='popover-title'>Warning Alarm</div><div class='popover-desc'>Monitor condition</div>"-->
                    <!--                     width="10"-->
                    <!--                     height="10"-->
                    <!--                     style="cursor: pointer; position: absolute; top: 8px; right: 8px;">-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <div class="row g-3">
                        <!-- Critical -->
                        <div class="col-3">
                            <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">
                                <div style="
                                    background:#0B0B0D;
                                    border-radius:8px;
                                    height:44px;
                                    padding:0 10px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:space-between;
                                    position:relative;
                                ">
                                    <!-- Left Content -->
                                    <div style="display:flex; align-items:center; gap:4px;">
                                        <img src="<?= base_url('public/icon/overview/ic-critical-new.svg') ?>" width="24" height="24" alt="">
                                        <span style="
                                            font-size:11px;
                                            color:#FFFFFF;
                                            font-weight:500;
                                            line-height:1;
                                        ">
                                            Critical
                                        </span>
                                    </div>

                                    <!-- Right Number -->
                                    <span style="
                                        font-size:16px;
                                        color:#FFFFFF;
                                        font-weight:600;
                                        line-height:1;
                                        margin-right:16px;
                                    ">
                                        <?= $alarm_critical ?>
                                    </span>

                                    <!-- Info -->
                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Critical Alarm</div><div class='popover-desc'>Severely impacts the system and requires immediate corrective action.</div>"
                                        width="10"
                                        height="10"
                                        style="position:absolute; top:7px; right:7px; cursor:pointer;">
                                </div>
                            </a>
                        </div>

                        <!-- Major -->
                        <div class="col-3">
                            <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">
                                <div style="
                                    background:#0B0B0D;
                                    border-radius:8px;
                                    height:44px;
                                    padding:0 10px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:space-between;
                                    position:relative;
                                ">
                                    <div style="display:flex; align-items:center; gap:4px;">
                                        <img src="<?= base_url('public/icon/overview/ic-major-new.svg') ?>" width="24" height="24" alt="">
                                        <span style="font-size:11px; color:#FFFFFF; font-weight:500; line-height:1;">
                                            Major
                                        </span>
                                    </div>

                                    <span style="font-size:16px; color:#FFFFFF; font-weight:600; line-height:1; margin-right:16px;">
                                        <?= $alarm_major ?>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Major Alarm</div><div class='popover-desc'>High impact to the system and requires immediate corrective action.</div>"
                                        width="10"
                                        height="10"
                                        style="position:absolute; top:7px; right:7px; cursor:pointer;">
                                </div>
                            </a>
                        </div>

                        <!-- Minor -->
                        <div class="col-3">
                            <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">
                                <div style="
                                    background:#0B0B0D;
                                    border-radius:8px;
                                    height:44px;
                                    padding:0 10px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:space-between;
                                    position:relative;
                                ">
                                    <div style="display:flex; align-items:center; gap:4px;">
                                        <img src="<?= base_url('public/icon/overview/ic-minor-new.svg') ?>" width="24" height="24" alt="">
                                        <span style="font-size:11px; color:#FFFFFF; font-weight:500; line-height:1;">
                                            Minor
                                        </span>
                                    </div>

                                    <span style="font-size:16px; color:#FFFFFF; font-weight:600; line-height:1; margin-right:16px;">
                                        <?= $alarm_minor ?>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Minor Alarm</div><div class='popover-desc'>Low impact to the system and requires corrective action.</div>"
                                        width="10"
                                        height="10"
                                        style="position:absolute; top:7px; right:7px; cursor:pointer;">
                                </div>
                            </a>
                        </div>

                        <!-- Warning -->
                        <div class="col-3">
                            <a href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="text-decoration:none;">
                                <div style="
                                    background:#0B0B0D;
                                    border-radius:8px;
                                    height:44px;
                                    padding:0 10px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:space-between;
                                    position:relative;
                                ">
                                    <div style="display:flex; align-items:center; gap:4px;">
                                        <img src="<?= base_url('public/icon/overview/ic-warning-new.svg') ?>" width="24" height="24" alt="">
                                        <span style="font-size:11px; color:#FFFFFF; font-weight:500; line-height:1;">
                                            Warning
                                        </span>
                                    </div>

                                    <span style="font-size:16px; color:#FFFFFF; font-weight:600; line-height:1; margin-right:16px;">
                                        <?= $alarm_warning ?>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Warning Alarm</div><div class='popover-desc'>Fully monitored and requires further mitigation for preventive and predictive action.</div>"
                                        width="10"
                                        height="10"
                                        style="position:absolute; top:7px; right:7px; cursor:pointer;">
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- <div class="flow-diagram" style="margin-top: 25px; text-align: center;">
                        <img src="<?= base_url('public/img/overview/ic-energy-flow-diagram-hm.svg') ?>"
                            alt="Energy Flow Diagram"
                            style="width: 570px; height: 404px;">
                    </div> -->



                    <div class="flow-diagram" style="border-radius: 8px; padding: 18px;">
                        <?php
                        function flowTextLayout($numberText, $charWidth = 11, $gap1 = 12, $gap2 = 14)
                        {
                            $valueWidth = strlen((string)$numberText) * $charWidth;

                            return [
                                'unitX'      => $valueWidth + $gap1,
                                'separatorX' => $valueWidth + $gap1 + 30,
                                'labelX'     => $valueWidth + $gap1 + 40,
                            ];
                        }
                        ?>
                        <svg viewBox="0 0 900 650" width="100%" height="400">
                            <defs>
                                <style>
                                    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

                                    .flow-path-bg {
                                        fill: none;
                                        stroke: #333;
                                        stroke-width: 2;
                                    }

                                    .flow-path-error {
                                        fill: none;
                                        stroke: #ff3b3b;
                                        stroke-width: 1.5;
                                    }

                                    .flow-dot {
                                        fill: #ffffff;
                                        filter: drop-shadow(0 0 6px #fff);
                                    }

                                    /* ================= ANIMATION ================= */
                                    .dot-pv-load {
                                        offset-path: path("M 680 500 C 520 420, 360 260, 220 180");
                                        animation: move-dot 3s linear infinite;
                                    }

                                    .dot-grid-load {
                                        offset-path: path("M 680 180 C 520 220, 360 220, 220 180");
                                        animation: move-dot 3s linear infinite;
                                    }

                                    /*.dot-pv-battery {*/
                                    /*    offset-path: path("M 680 500 C 520 460, 360 460, 220 500");*/
                                    /*    animation: move-dot 3s linear infinite;*/
                                    /*}*/

                                    /* PV -> Battery (Charging) */
                                    .dot-pv-battery-forward {
                                        offset-path: path("M 680 500 C 520 460, 360 460, 220 500");
                                        animation: move-dot 3s linear infinite;
                                    }

                                    /* Battery -> PV (Discharging) */
                                    .dot-pv-battery-reverse {
                                        offset-path: path("M 680 500 C 520 460, 360 460, 220 500");
                                        animation: move-dot-reverse 3s linear infinite;
                                    }

                                    @keyframes move-dot-reverse {
                                        0% {
                                            offset-distance: 100%;
                                            opacity: 0;
                                        }

                                        10% {
                                            opacity: 1;
                                        }

                                        90% {
                                            opacity: 1;
                                        }

                                        100% {
                                            offset-distance: 0%;
                                            opacity: 0;
                                        }
                                    }


                                    @keyframes move-dot {
                                        0% {
                                            offset-distance: 0%;
                                            opacity: 0;
                                        }

                                        10% {
                                            opacity: 1;
                                        }

                                        90% {
                                            opacity: 1;
                                        }

                                        100% {
                                            offset-distance: 100%;
                                            opacity: 0;
                                        }
                                    }

                                    /* ================= TEXT ================= */
                                    .label {
                                        fill: #888;
                                        font-size: 13px;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .value {
                                        fill: #ffffff;
                                        font-size: 18px;
                                        font-weight: 600;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .unit {
                                        fill: #888;
                                        font-size: 13px;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .node-label {
                                        fill: #ffffff;
                                        font-size: 15px;
                                        font-weight: 500;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .separator {
                                        stroke: #fff;
                                        fill: #fff;
                                        stroke-width: 1.5;
                                    }
                                </style>
                            </defs>

                            <!-- ================= FLOW LINES (CURVED LIKE IMAGE) ================= -->

                            <!-- Grid -> Load -->
                            <path d="M 680 180 C 520 220, 360 220, 220 180" class="<?= $gridHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />

                            <!-- PV -> Load -->
                            <path d="M 680 500 C 520 420, 360 260, 220 180" class="<?= $pvHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />


                            <?php
                            $power = $battery['power'] ?? 0;

                            // aktif kalau current positif
                            $batteryToLoadError = !($power > 0);
                            ?>



                            <?php
                            $power = (float) ($battery['power'] ?? 0);

                            // error hanya jika idle
                            $BatteryError = ($power == 0);
                            ?>


                            <!-- PV -> Battery -->
                            <path d="M 680 500 C 520 460, 360 460, 220 500" class="<?= $BatteryError ? 'flow-path-error' : 'flow-path-bg' ?>" />


                            <!-- ================= ANIMATION DOTS ================= -->
                            <?php if (!$pvHasError): ?>
                                <circle r="4" class="flow-dot dot-pv-load" />
                            <?php endif; ?>

                            <?php if (!$gridHasError): ?>
                                <circle r="4" class="flow-dot dot-grid-load" />
                            <?php endif; ?>

                            <?php if ($power < 0): ?>
                                <!-- Charging: PV -> Battery -->
                                <circle r="4" class="flow-dot dot-pv-battery-forward" />
                            <?php elseif ($power > 0): ?>
                                <!-- Discharging: Battery -> PV -->
                                <circle r="4" class="flow-dot dot-pv-battery-reverse" />
                            <?php endif; ?>



                            <!-- ================= LOAD ================= -->

                            <?php
                            $totalPowerload = $gridPower + $battery['power'] + $totalActivePower;
                            $loadText = formatDecimal($totalPowerload);
                            $loadPos  = flowTextLayout($loadText);
                            ?>

                            <g transform="translate(30, 100)">
                                <text x="0" y="0" class="value"><?= $loadText ?></text>
                                <text x="<?= $loadPos['unitX'] ?>" y="0" class="unit">kW</text>
                                <line x1="<?= $loadPos['separatorX'] ?>" y1="-16" x2="<?= $loadPos['separatorX'] ?>" y2="4" class="separator" />
                                <text x="<?= $loadPos['labelX'] ?>" y="0" class="label">Current Power</text>
                            </g>
                            <?php if ($pvHasError): ?>
                                <g transform="translate(430, 340)">
                                    <circle r="18" fill="#ff3b3b" />
                                    <line x1="-8" y1="-8" x2="8" y2="8" stroke="#fff" stroke-width="3" />
                                    <line x1="-8" y1="8" x2="8" y2="-8" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>


                            <image href="<?= base_url('public/icon/overview/ic-load.svg') ?>" x="140" y="110" width="130" height="130" />
                            <text x="130" y="180" text-anchor="end" class="node-label">Load</text>

                            <!-- ================= Genset ================= -->
                            <?php
                            $gridText = formatDecimal($gridPower);
                            $gridPos  = flowTextLayout($gridText);

                            ?>

                            <g transform="translate(650, 80)">
                                <text x="0" y="0" class="value"><?= $gridText ?></text>
                                <text x="<?= $gridPos['unitX'] ?>" y="0" class="unit">kW</text>
                                <line x1="<?= $gridPos['separatorX'] ?>" y1="-16" x2="<?= $gridPos['separatorX'] ?>" y2="4" class="separator" />
                                <text x="<?= $gridPos['labelX'] ?>" y="0" class="label">Current Power</text>
                            </g>
                            <?php if ($gridHasError): ?>
                                <g transform="translate(450, 210)">
                                    <circle r="18" fill="#ff3b3b" />
                                    <line x1="-8" y1="-8" x2="8" y2="8" stroke="#fff" stroke-width="3" />
                                    <line x1="-8" y1="8" x2="8" y2="-8" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>

                            <image href="<?= base_url('public/icon/overview/ic-genset.svg') ?>" x="620" y="100" width="130" height="130" />
                            <text x="760" y="180" text-anchor="start" class="node-label">Genset</text>

                            <!-- ================= BATTERY ================= -->
                            <?php
                            $battPowerText = formatDecimal((float)($battery['power'] ?? 0));
                            $battPowerPos  = flowTextLayout($battPowerText);

                            $battSocText = formatDecimal((float)($battery['soc'] ?? 0));
                            $battSocPos  = flowTextLayout($battSocText, 10, 10, 12);
                            ?>

                            <g transform="translate(30, 420)">
                                <text x="0" y="0" class="value"><?= $battPowerText ?></text>
                                <text x="<?= $battPowerPos['unitX'] ?>" y="0" class="unit">kW</text>
                                <line x1="<?= $battPowerPos['separatorX'] ?>" y1="-16" x2="<?= $battPowerPos['separatorX'] ?>" y2="4" class="separator" />
                                <text x="<?= $battPowerPos['labelX'] ?>" y="0" class="label">Current Power</text>

                                <text x="0" y="30" class="value"><?= $battSocText ?></text>
                                <text x="<?= $battSocPos['unitX'] - 5 ?>" y="30" class="unit">%</text>
                                <line x1="<?= $battSocPos['separatorX'] - 5 ?>" y1="14" x2="<?= $battSocPos['separatorX'] - 5 ?>" y2="34" class="separator" />
                                <text x="<?= $battSocPos['labelX'] - 5 ?>" y="30" class="label">SOC</text>
                            </g>

                            <?php
                            $batteryIdle = ($power == 0);
                            ?>

                            <?php if ($batteryIdle): ?>
                                <g transform="translate(460, 470)">
                                    <circle r="18" fill="#ff3b3b" />
                                    <line x1="-8" y1="-8" x2="8" y2="8" stroke="#fff" stroke-width="3" />
                                    <line x1="-8" y1="8" x2="8" y2="-8" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>


                            <image href="<?= base_url('public/icon/overview/ic-battery.svg') ?>" x="140" y="430" width="120" height="120" />
                            <text x="130" y="500" text-anchor="end" class="node-label">Battery</text>

                            <!-- ================= PV ================= -->

                            <?php
                            $pvDisplayPower = $totalActivePower;
                            if ($power > 0) {
                                $pvDisplayPower += $power;
                            }

                            $pvText = formatDecimal($pvDisplayPower);
                            $pvPos  = flowTextLayout($pvText);
                            ?>

                            <g transform="translate(650, 420)">
                                <text x="0" y="0" class="value" id="pv-value"><?= $pvText ?></text>
                                <text x="<?= $pvPos['unitX'] ?>" y="0" class="unit">kW</text>
                                <line x1="<?= $pvPos['separatorX'] ?>" y1="-16" x2="<?= $pvPos['separatorX'] ?>" y2="4" class="separator" />
                                <text x="<?= $pvPos['labelX'] ?>" y="0" class="label">Output Power</text>
                            </g>

                            <image href="<?= base_url('public/icon/overview/ic-pv.svg') ?>" x="620" y="430" width="140" height="140" />

                            <text x="770" y="500" text-anchor="start" class="node-label">PV</text>

                        </svg>
                    </div>


                    <div class="row justify-content-center" style="margin-top: 25px; gap: 12px;">

                        <!-- Performance Ratio -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px; width:221px; height:40px; display:flex; align-items:center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-pr-1.svg') ?>" width="24" height="24">
                                    <span style="font-size:11px; color:#858585; font-weight:500; letter-spacing: 5%;">
                                        Performance Ratio
                                    </span>
                                    <span style="font-size:13px; color: #fff; font-weight:600; letter-spacing: 1%; margin-right: 20px;">
                                        <?= formatDecimal($pr) ?>%
                                    </span>
                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Performance Ratio</div><div class='popover-desc'>Represents the overall system efficiency of <?= $project['nama_project'] ?> site, calculated by comparing total actual energy output to the total theoretical maximum output.</div>"
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>

                        <!-- EAF -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px; width:130px; height:40px; display: flex; align-items: center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-eaf-new.svg') ?>" width="24" height="24">
                                    <span style="font-size:11px; color:#858585; font-weight:500; letter-spacing: 5%;">
                                        EAF
                                    </span>
                                    <span style="font-size:13px; color: #fff; font-weight:600; letter-spacing: 1%; margin-right: 20px;">
                                        <?= round($eaf_persentase, 2) ?>%
                                    </span>
                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Equivalent Availability Factor (EAF)</div><div class='popover-desc'>EAF is the ratio obtained from the readiness of the power plant to operate (either in standby or operational conditions) divided by time.</div>"
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>

                        <!-- Reliability -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px 12px; width:160px; height:40px; display:flex; align-items:center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-reability-1.svg') ?>" width="24" height="24">
                                    <span style="font-size:11px; color:#858585; font-weight:500; letter-spacing: 5%;">
                                        Reliability
                                    </span>
                                    <span style="font-size:13px; color: #fff; font-weight:600; letter-spacing: 1%; margin-right: 20px;">
                                        <?= $reliability_score ?>%
                                    </span>
                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-html="true"
                                        data-bs-content="<div class='popover-title'>Reliability</div><div class='popover-desc'>Reliability reflects the ability of the systems to operate continuously without failures over the selected period.</div>"
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom" style="height: 256px;">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-4">
                        <span style="font-size: 20px; color: #F8FAFC; font-weight: 600; line-height: 100%; letter-spacing: 0.2px;">Battery Status</span>
                    </div>

                    <div class="d-flex align-items-center">
                        <?php
                        $soc = round($battery['soc'] ?? 0, 2);
                        $soh = round($battery['soh'], 2);

                        $upper = 80;
                        $lower = 20;

                        /* default = merah (critical) */
                        // if ($soc <= $lower) {
                        //     $barColor = "#FF4D4D"; // merah
                        // } elseif ($soc < $upper) {
                        //     $barColor = "#FFD700"; // kuning
                        // } else {
                        //     $barColor = "#4AD84A"; // hijau
                        // }
                        if ($soc <= $lower) {
                            $barColor = "#FF4D4D"; // merah
                        } elseif ($soc < $upper) {
                            $barColor = "#FFD700"; // kuning
                        } else {
                            $barColor = "#4AD84A"; // hijau
                        }
                        ?>
                        <!--<div style="position: relative; width: 100px; height: 172px; margin-right: 32px; flex-shrink: 0;">-->
                        <div
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="SoC : <?= formatDecimal($soc) ?>%"
                            style="position: relative; width: 100px; height: 172px; margin-right: 32px; flex-shrink: 0;">
                            <?php if ($soc <= 0): ?>

                                <!-- ================= BATTERY NULL ================= -->
                                <img src="<?= base_url('public/img/overview/battery_null.svg') ?>"
                                    style="width: 100%; height: 100%; object-fit: contain;">

                            <?php else: ?>

                                <!-- ================= BATTERY FRAME ================= -->
                                <img src="<?= base_url('public/img/overview/battery_empty.png') ?>"
                                    style="width: 100%; height: 100%; position: absolute; top: 0; left: 0; z-index: 3; object-fit: contain; pointer-events: none;">

                                <?php
                                $upper = 80;
                                $lower = 20;

                                $max_height = 145;
                                $bottom_offset = 12;

                                $fillHeight = ($soc / 100) * $max_height;
                                $upperLine = ($upper / 100) * $max_height + $bottom_offset;
                                $lowerLine = ($lower / 100) * $max_height + $bottom_offset;

                                // WARNA
                                if ($soc < $lower) {
                                    $barColor = "#FF4D4D"; // Merah
                                } elseif ($soc < $upper) {
                                    $barColor = "#FFD700"; // Kuning
                                } else {
                                    $barColor = "#4AD84A"; // Hijau
                                }
                                ?>

                                <!-- ================= BATTERY FILL ================= -->
                                <div style="position: absolute; bottom: <?= $bottom_offset ?>px; left: 12px; width: 76px; height: <?= $max_height ?>px; overflow: hidden; z-index: 1; border-radius: 0 0 5px 5px;">
                                    <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: <?= $fillHeight ?>px; background-color: <?= $barColor ?>; transition: height 0.5s ease, background-color 0.5s ease;"></div>
                                </div>

                                <!-- ================= LIMIT LINE ================= -->
                                <div style="position: absolute; bottom: <?= $upperLine ?>px; left: 10px; width: 80px; height: 2px; background-color: #FF4D4D; z-index: 4; opacity: 0.8;"></div>
                                <div style="position: absolute; bottom: <?= $lowerLine ?>px; left: 10px; width: 80px; height: 2px; background-color: #FF4D4D; z-index: 4; opacity: 0.8;"></div>

                            <?php endif; ?>
                        </div>

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');

                                tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                                    new bootstrap.Tooltip(tooltipTriggerEl);
                                });
                            });
                        </script>

                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">State of Charge</p>
                                        <p style="color: <?= $barColor ?>; font-size: 14px; font-weight: 500; margin-bottom: 0;"><?= formatDecimal($soc) ?>%</p>
                                    </div>
                                    <div>
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">Max SoC</p>
                                        <p style="color: #F8FAFC; font-size: 14px; font-weight: 500; margin-bottom: 0;"><?= formatDecimal($battery_max_soc) ?></p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">BESS Status</p>
                                        <p style="color: #F8FAFC; font-size: 14px; font-weight: 500; margin-bottom: 0;">--</p>
                                    </div>
                                    <div>
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">Min SoC</p>
                                        <p style="color: #F8FAFC; font-size: 14px; font-weight: 500; margin-bottom: 0px;"><?= formatDecimal($battery_min_soc) ?></p>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">BESS State</p>
                                        <p style="color: #F8FAFC; font-size: 14px; font-weight: 500; margin-bottom: 0;">--</p>
                                    </div>
                                    <!--<div>-->
                                    <!--    <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">State of Health</p>-->
                                    <!--    <p style="color: #2ECC71; font-size: 14px; font-weight: 500; margin-bottom: 0;">Good (<?= round($battery['soh'], 2) ?>%)</p>-->
                                    <!--</div>-->
                                    <?php
                                    $soh = round($battery['soh'], 2);

                                    if ($soh >= 50) {
                                        $color = '#2ECC71'; // hijau
                                    } elseif ($soh >= 20) {
                                        $color = '#F39C12'; // orange
                                    } else {
                                        $color = '#E74C3C'; // merah
                                    }
                                    ?>

                                    <div>
                                        <p style="color: #697565; font-size: 12px; margin-bottom: 4px;">
                                            State of Health
                                        </p>
                                        <p style="color: <?= $color ?>; font-size: 14px; font-weight: 500; margin-bottom: 0;">
                                            <?= formatDecimal($soh) ?>%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-custom" style="height: 350px;">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Power Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="Power Tracker"
                                data-bs-content="Displays real-time energy flow, including generation, storage, and consumption."
                                style="cursor:pointer;">
                        </div>

                        <div class="d-flex">
                            <div id="energy-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <!--<button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="daily">Daily</button>-->
                                <!--<button class="btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                                <!--<button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="daily">Daily</button>
                                    <button class="btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'daily') {
                                        $filterText = date('d F Y', strtotime($filter_value));
                                    } elseif ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <img
                                id="energyDetailBtn"
                                src="<?= base_url('public/assets/icon/content/ic-detail.svg') ?>"
                                width="30"
                                height="30"
                                style="cursor:pointer;">
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="EnergyTrackerChart" width="568" height="216"></canvas>
                    </div>
                    <div id="energyLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
    </div>


    <!-- line 3 -->
    <div class="row">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Load Track</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="Load Track"
                                data-bs-content="Displays the minimum, average, and maximum system load (kW) over time to help monitor load fluctuations."
                                style="cursor:pointer;">
                        </div>

                        <div class="d-flex">
                            <div id="load-track-filter" style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="daily">Daily</button>
                                <button class="btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="LoadTrackChart" width="568" height="246"></canvas>
                    </div>
                    <div id="loadLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Performance Insight</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="System Performance Insight"
                                data-bs-content="Overview of power plant performance in <?= $project['nama_project'] ?>."
                                style="cursor: pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="system-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <div class="d-flex">
                            <div id="system-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">

                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemPerformanceInsightChart" width="568" height="246"></canvas>
                    </div>
                    <div id="systemPerformanceLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- line 4 -->
    <div class="row">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Service Hours</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="Service Hours"
                                data-bs-content="This is the number of hours that the active generator has been in operation, used by RSH or Outage."
                                style="cursor: pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="service-hours-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <div class="d-flex">
                            <div id="service-hours-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">

                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="ServiceHourschart" width="568" height="246"></canvas>
                    </div>
                    <div id="ServiceHoursLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Period Hours Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="System Period Hours Tracker"
                                data-bs-content="Overview of total hour of system able or unable served energy."
                                style="cursor: pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="system-period-hours-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <div class="d-flex">
                            <div id="system-period-hours-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">

                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemPeriodHourshart" width="568" height="246"></canvas>
                    </div>
                    <div id="SystemPeriodHoursLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- line 5 -->
    <div class="row">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Reliability Insight</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="System Reliability Insight"
                                data-bs-content="Overview of reliability in <?= $project['nama_project'] ?> based on internal system outages only."
                                style="cursor: pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="System-Reliability-Insight-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <div class="d-flex">
                            <div id="System-Reliability-Insight-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemReliabilityInsightchart" width="568" height="246"></canvas>
                    </div>
                    <div id="ReliabilityLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Availability Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="System Availability Tracker"
                                data-bs-content="Overview of system availability in <?= $project['nama_project'] ?>, considering internal and external system outages."
                                style="cursor: pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="system-availability-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <div class="d-flex">
                            <div id="system-availability-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">

                                <?php if (empty($filter_active)) : ?>
                                    <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                    <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                                <?php else : ?>
                                    <?php
                                    // Format teks filter
                                    $filterText = '';
                                    if ($filter_active === 'monthly') {
                                        $year  = substr($filter_value, 0, 4);
                                        $month = substr($filter_value, 5, 2);
                                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                                        $filterText = $year . ' ' . $monthName;
                                    } elseif ($filter_active === 'yearly') {
                                        $filterText = $filter_value;
                                    } elseif ($filter_active === 'fiscal_year') {
                                        $filterText = $fiscal_label ?? '';
                                    }
                                    ?>
                                    <div style="height:36px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:12px; color:#fff;">
                                        <span><?= esc($filterText) ?></span>
                                        <a href="<?= current_url() ?>" style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                            &times;
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemAvailabilityTrackerchart" width="568" height="246"></canvas>
                    </div>
                    <div id="SystemAvailabilityTrackerLegend" class="custom-legend"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- modal -->

<div class="modal fade" id="detailModalenergy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-size-custom">
        <div class="modal-content modal-content-custom">
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                <h5 style="color: #fff; margin:0; font-family: 'Poppins', sans-serif;">Overview</h5>
                <button id="btnBackDetail" class="btn-back" data-bs-dismiss="modal">
                    <span style="color: white; font-size: 24px;">&times;</span>
                </button>
            </div>

            <div class="text-center" style="margin-bottom: 10px;">
                <h4 style="color: white; font-weight: 600; font-family: 'Poppins', sans-serif;">Detail Power Tracker</h4>
            </div>

            <div style="position: relative; height: 450px; width: 100%;">
                <canvas id="EnergyTrackerChartDetail"></canvas>
            </div>

            <div id="energyLegendDetail" class="d-flex justify-content-center gap-4" style="margin-top: 25px; padding-bottom: 10px;"></div>
        </div>
    </div>
</div>




<div class="modal fade" id="filteroverview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:693px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/Overview/index' . '/' . $url_akses) ?>" method="post">
                <div class="p-4">
                    <h5 class="text-white mb-1">Filter Data</h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Fill out this form to filter data</p>
                    <div class="row">
                        <div class="col-md-12" id="filterByCol">
                            <label class="form-label font-weight-bold custom-label">Filter By</label>
                            <select class="form-control custom-form-filter" name="filter" id="filterType" style="background-color: #1D1D21; color: white; border: 1px solid #FFFFFF1A;">
                                <option value="">Choose your option</option>
                                <option value="daily">Daily</option>
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>

                                <option value="fiscal_year">Fiscal Year</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-none" id="rightCol">
                            <label class="form-label font-weight-bold custom-label">&nbsp;</label>

                            <div id="filterInput" class="d-none">
                                <div id="dailyWrapper" class="input-wrapper d-none">
                                    <div class="custom-select-trigger">
                                        <img src="<?= base_url('public/assets/icon/content/icon-calender-white.svg') ?>" width="16">
                                        <span>Select Date</span>
                                    </div>
                                    <input type="date" id="dailyInput" class="hidden-input-ghost">
                                </div>

                                <div id="monthlyWrapper" class="input-wrapper d-none">
                                    <div class="custom-select-trigger">
                                        <img src="<?= base_url('public/assets/icon/content/icon-calender-white.svg') ?>" width="16">
                                        <span>Select Month</span>
                                    </div>
                                    <input type="month" id="monthlyInput" class="hidden-input-ghost">
                                </div>

                                <div id="yearlyWrapper" class="input-wrapper d-none">
                                    <select id="yearlyInput" class="form-control custom-form-control" style="background-color: #1D1D21; color: white; border: 1px solid #FFFFFF1A;">
                                        <option value="" disabled selected>Select Year</option>
                                        <?php
                                        $currentYear = date('Y');
                                        for ($y = $currentYear; $y >= $currentYear - 10; $y--) {
                                            echo "<option value='{$y}'>{$y}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div id="fiscalWrapper" class="input-wrapper d-none">
                                    <select id="fiscalInput" class="form-select custom-form-control" style="background-color: #1D1D21; color: white; border: 1px solid #FFFFFF1A;">
                                        <option value="">Select Fiscal Year</option>
                                        <?php foreach ($fiscal_year_list as $fy): ?>
                                            <option
                                                value="<?= esc($fy['fiscal_value']) ?>"
                                                data-label="<?= esc($fy['fiscal_label']) ?>">
                                                <?= esc($fy['fiscal_label']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div id="filterBadge" class="d-none filter-badge">
                                <img src="<?= base_url('public/assets/icon/content/icon-calender-white.svg') ?>" width="18px" height="18px" />
                                <span id="badgeText" class="text-white ms-2"></span>
                                <button type="button" id="removeFilter" class="ms-2" style="background:none; border:none; color:white;">✕</button>
                            </div>
                        </div>

                        <input type="hidden" name="filter_by" id="filter_type">
                        <input type="hidden" name="filter_value" id="filter_value">
                        <input type="hidden" name="fiscal_label" id="fiscal_label">
                    </div>

                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: transparent; border: none; color: #808592;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px;">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    async function fetchChartData(url, retries = 2, delay = 400) {
        for (let attempt = 0; attempt <= retries; attempt++) {
            try {
                const res = await fetch(url);
                if (!res.ok) throw new Error(`HTTP ${res.status} on ${url}`);
                return await res.json();
            } catch (err) {
                if (attempt === retries) {
                    console.error(`Gagal load chart data setelah ${retries + 1} percobaan:`, url, err);
                    return null;
                }
                await new Promise(r => setTimeout(r, delay * (attempt + 1)));
            }
        }
    }
</script>


<script>
    function formatDecimal(value) {
        if (isNaN(value) || value === null) return '0,00';

        // 2 angka di belakang koma + pakai koma
        return Number(value)
            .toFixed(2)
            .replace('.', ',');
    }
</script>
<script>
    const filterType = document.getElementById('filterType');
    const filterByCol = document.getElementById('filterByCol');
    const rightCol = document.getElementById('rightCol');
    const filterInput = document.getElementById('filterInput');

    const dailyInput = document.getElementById('dailyInput');
    const monthlyInput = document.getElementById('monthlyInput');
    const yearlyInput = document.getElementById('yearlyInput');
    const fiscalInput = document.getElementById('fiscalInput');

    const dailyWrapper = document.getElementById('dailyWrapper');
    const monthlyWrapper = document.getElementById('monthlyWrapper');
    const yearlyWrapper = document.getElementById('yearlyWrapper');
    const fiscalWrapper = document.getElementById('fiscalWrapper');

    const filterBadge = document.getElementById('filterBadge');
    const badgeText = document.getElementById('badgeText');
    const removeBtn = document.getElementById('removeFilter');

    const filterTypeInput = document.getElementById('filter_type');
    const filterValueInput = document.getElementById('filter_value');
    const fiscalLabelInput = document.getElementById('fiscal_label');

    filterType.addEventListener('change', function() {
        resetAll(false);

        if (!this.value) {
            filterByCol.classList.remove('col-md-6');
            filterByCol.classList.add('col-md-12');
            rightCol.classList.add('d-none');
            return;
        }

        filterByCol.classList.remove('col-md-12');
        filterByCol.classList.add('col-md-6');

        rightCol.classList.remove('d-none');
        rightCol.classList.remove('col-md-4', 'col-md-8', 'col-md-9');
        rightCol.classList.add('col-md-6');

        filterInput.classList.remove('d-none');

        if (this.value === 'daily' && dailyWrapper) {
            dailyWrapper.classList.remove('d-none');
        }

        if (this.value === 'monthly' && monthlyWrapper) {
            monthlyWrapper.classList.remove('d-none');
        }

        if (this.value === 'yearly' && yearlyWrapper) {
            yearlyWrapper.classList.remove('d-none');
        }

        if (this.value === 'fiscal_year' && fiscalWrapper) {
            fiscalWrapper.classList.remove('d-none');
        }
    });

    if (dailyInput) {
        dailyInput.addEventListener('change', function() {
            if (this.value) renderBadge('daily', this.value, this.value);
        });
    }

    if (monthlyInput) {
        monthlyInput.addEventListener('change', function() {
            if (this.value) {
                const [year, month] = this.value.split('-');
                renderBadge('monthly', `${month}/${year}`, this.value);
            }
        });
    }

    if (yearlyInput) {
        yearlyInput.addEventListener('change', function() {
            if (this.value) renderBadge('yearly', this.value, this.value);
        });
    }

    if (fiscalInput) {
        fiscalInput.addEventListener('change', function() {
            if (this.value) {
                const selected = this.options[this.selectedIndex];
                const label = selected.dataset.label || selected.text;

                renderBadge('fiscal_year', label, this.value);

                if (fiscalLabelInput) {
                    fiscalLabelInput.value = label;
                }
            }
        });
    }

    function renderBadge(type, label, value) {
        filterInput.classList.add('d-none');
        filterBadge.classList.remove('d-none');
        badgeText.textContent = label;
        filterTypeInput.value = type;
        filterValueInput.value = value;
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            resetAll(true);
        });
    }

    function resetAll(fullReset) {
        [dailyWrapper, monthlyWrapper, yearlyWrapper, fiscalWrapper].forEach(el => {
            if (el) el.classList.add('d-none');
        });

        if (dailyInput) dailyInput.value = '';
        if (monthlyInput) monthlyInput.value = '';
        if (yearlyInput) yearlyInput.value = '';
        if (fiscalInput) fiscalInput.value = '';
        if (fiscalLabelInput) fiscalLabelInput.value = '';

        filterBadge.classList.add('d-none');

        if (fullReset) {
            filterInput.classList.add('d-none');
            rightCol.classList.add('d-none');

            filterByCol.classList.remove('col-md-6');
            filterByCol.classList.add('col-md-12');

            filterType.value = '';
            filterTypeInput.value = '';
            filterValueInput.value = '';
        } else {
            filterInput.classList.remove('d-none');
        }
    }
</script>



<!-- Chart -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!--<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">-->
<!--<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>-->
<!-- FullCalendar v6 -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<?php
$labelTarget = ($category != 'IPP') ? 'Energy Target' : 'Company Target';
$labelMinTarget = ($category != 'IPP') ? 'Min. Energy Target' : 'PPA Target';
?>

<script>
    const FILTER_BY_RAW = "<?= $filter_by ?>";
    const FILTER_VALUE = "<?= $filter_value ?>";
    const URL_AKSES = "<?= $url_akses ?>";

    function normalizeFilter(filter) {
        if (!filter) return 'daily';
        if (filter === 'yearly') return 'annual';
        if (filter === 'fiscal_year') return 'range';
        return filter;
    }

    const ACTIVE_FILTER = normalizeFilter(FILTER_BY_RAW);

    let EnergyTrackerChart = null;
    let EnergyTrackerDetailChart = null;
    let currentEnergyFilter = ACTIVE_FILTER;

    const urlEnergyDaily =
        "<?= base_url("site/overview/getdatachartEnergyTrackerHM/daily/$filter_value/$url_akses") ?>";
    const urlEnergyMonthly =
        "<?= base_url("site/overview/getdatachartEnergyTrackerHM/monthly/$filter_value/$url_akses") ?>";
    const urlEnergyAnnual =
        "<?= base_url("site/overview/getdatachartEnergyTrackerHM/annual/$filter_value/$url_akses") ?>";
    const urlEnergyRange =
        "<?= base_url("site/overview/getdatachartEnergyTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    const energyDataLoaded = {
        daily: false,
        monthly: false,
        annual: false,
        range: false
    };

    const energyUrlMap = {
        daily: urlEnergyDaily,
        monthly: urlEnergyMonthly,
        annual: urlEnergyAnnual,
        range: urlEnergyRange
    };

    const energyApiData = {
        daily: null,
        monthly: null,
        annual: null,
        range: null
    };

    function getUnitByFilter(filter) {
        return filter === 'daily' ? 'kW' : 'kWh';
    }

    function getEnergyTitleByFilter(filter) {
        filter = normalizeFilter(filter);
        if (filter === 'monthly') return 'Monthly Energy';
        if (filter === 'annual') return 'Annual Energy';
        if (filter === 'range') return 'Range Energy';
        return 'Daily Energy';
    }

    const rangeYearLabelPlugin = {
        id: 'rangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.rangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.rangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos = chartArea.bottom + 24;
            const leftX = chartArea.left - 4;
            const rightX = chartArea.right + 4;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    const unitLabelPlugin = {
        id: "unitLabel",
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            const unit = chart?.options?.plugins?.unitLabelPlugin?.unit || 'kW';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.fillText(unit, y.left, y.top - 10);
            ctx.restore();
        }
    };

    function getNiceStepFromRange(range) {
        if (range <= 10) return 2;
        if (range <= 20) return 5;
        if (range <= 50) return 10;
        if (range <= 100) return 20;
        if (range <= 200) return 50;
        if (range <= 500) return 100;
        if (range <= 1000) return 200;
        if (range <= 2000) return 500;
        if (range <= 5000) return 1000;
        if (range <= 10000) return 2000;
        return 5000;
    }

    function getAxisConfigFromDatasets(datasets) {
        const allValues = datasets
            .flatMap(ds => ds.data || [])
            .filter(v => v !== null && v !== undefined && !isNaN(v));

        if (!allValues.length) {
            return {
                min: 0,
                max: 100,
                stepSize: 20
            };
        }

        const minValue = Math.min(...allValues);
        const maxValue = Math.max(...allValues);
        const rawRange = maxValue - minValue || 1;
        const stepSize = getNiceStepFromRange(rawRange / 6);

        let yMin = Math.floor(minValue / stepSize) * stepSize;
        let yMax = Math.ceil(maxValue / stepSize) * stepSize;

        yMin -= stepSize;
        yMax += stepSize;

        if (minValue >= 0) {
            yMin = 0;
        }

        return {
            min: yMin,
            max: yMax,
            stepSize: stepSize
        };
    }

    const shadowLinePlugin = {
        id: 'shadowLinePlugin',
        beforeDatasetDraw(chart, args) {
            const dataset = chart.data.datasets[args.index];
            const ctx = chart.ctx;

            if (dataset.type !== 'line' || !dataset.shadowLayers) return;

            ctx.save();

            dataset.shadowLayers.forEach(layer => {
                ctx.shadowColor = layer.color;
                ctx.shadowBlur = layer.blur;
                ctx.shadowOffsetX = 0;
                ctx.shadowOffsetY = layer.offsetY;
            });
        },
        afterDatasetDraw(chart, args) {
            const dataset = chart.data.datasets[args.index];
            if (dataset.type !== 'line' || !dataset.shadowLayers) return;
            chart.ctx.restore();
        }
    };

    function buildEnergyChart(canvasId, legendId, filter, apiData) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return null;

        filter = normalizeFilter(filter);
        if (!apiData) return null;

        const unit = getUnitByFilter(filter);
        const datasets = generateDatasetsByFilter(filter, apiData);
        const axisCfg = getAxisConfigFromDatasets(datasets);

        const cfg = {
            labels: apiData.labels || [],
            datasets: datasets
        };

        const chart = new Chart(canvas, {
            type: "bar",
            data: cfg,
            plugins: [unitLabelPlugin, shadowLinePlugin, rangeYearLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 20,
                        bottom: filter === 'range' ? 24 : 0
                    }
                },
                interaction: {
                    mode: "index",
                    intersect: false
                },
                scales: {
                    x: {
                        stacked: false,
                        ticks: {
                            color: "#BFBFBF",
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 0
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        min: axisCfg.min,
                        max: axisCfg.max,
                        ticks: {
                            color: "#BFBFBF",
                            stepSize: axisCfg.stepSize,
                            callback: function(value) {
                                return new Intl.NumberFormat('id-ID', {
                                    maximumFractionDigits: 0
                                }).format(value);
                            }
                        },
                        grid: {
                            color: "rgba(255,255,255,.15)",
                            borderDash: [5, 5]
                        }
                    }
                },
                plugins: {
                    unitLabelPlugin: {
                        unit: unit
                    },
                    rangeYearLabelPlugin: {
                        filterType: filter,
                        yearLabels: apiData.year_labels || []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        usePointStyle: true,
                        callbacks: {
                            label: function(ctx) {
                                const value = ctx.parsed.y ?? 0;

                                const formatted = new Intl.NumberFormat('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }).format(value);

                                return `${ctx.dataset.label}: ${formatted} ${unit}`;
                            },
                            labelPointStyle: function() {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0
                                };
                            },
                            labelColor: function(ctx) {
                                return {
                                    borderColor: ctx.dataset.borderColor || ctx.dataset.backgroundColor,
                                    backgroundColor: ctx.dataset.borderColor || ctx.dataset.backgroundColor,
                                    borderWidth: 2,
                                    borderRadius: 50
                                };
                            }
                        }
                    }
                }
            }
        });

        createEnergyLegend(chart, legendId);
        return chart;
    }

    function renderEnergyChart(filter) {
        currentEnergyFilter = normalizeFilter(filter);

        const apiData = energyApiData[currentEnergyFilter];
        if (!apiData) return;

        if (EnergyTrackerChart) {
            EnergyTrackerChart.destroy();
            EnergyTrackerChart = null;
        }

        EnergyTrackerChart = buildEnergyChart(
            "EnergyTrackerChart",
            "energyLegend",
            currentEnergyFilter,
            apiData
        );
    }

    async function loadAndRenderEnergy(filter) {
        filter = normalizeFilter(filter);

        if (!energyUrlMap[filter]) {
            console.error('Energy filter tidak tersedia:', filter);
            return;
        }

        if (energyDataLoaded[filter]) {
            renderEnergyChart(filter);
            return;
        }

        const res = await fetchChartData(energyUrlMap[filter]);
        if (!res) return;

        energyApiData[filter] = res;
        energyDataLoaded[filter] = true;
        renderEnergyChart(filter);
    }

    function openEnergyDetailModal() {
        const apiData = energyApiData[currentEnergyFilter];
        if (!apiData) return;

        const titleEl = document.getElementById("energyDetailTitle");
        if (titleEl) {
            titleEl.textContent = getEnergyTitleByFilter(currentEnergyFilter);
        }

        if (EnergyTrackerDetailChart) {
            EnergyTrackerDetailChart.destroy();
            EnergyTrackerDetailChart = null;
        }

        EnergyTrackerDetailChart = buildEnergyChart(
            "EnergyTrackerChartDetail",
            "energyLegendDetail",
            currentEnergyFilter,
            apiData
        );

        const modalEl = document.getElementById("detailModalenergy");
        if (!modalEl) return;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function createEnergyLegend(chart, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = "";
        container.classList.add("custom-legend-container");

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            item.innerHTML = `
                <div class="custom-legend-color"
                     style="background:${ds.borderColor || ds.backgroundColor}">
                </div>
                <span class="custom-legend-label">${ds.label}</span>
            `;

            item.onclick = () => {
                const visible = chart.isDatasetVisible(i);
                chart.setDatasetVisibility(i, !visible);
                chart.update();
                item.classList.toggle("hidden", visible);
            };

            container.appendChild(item);
        });
    }

    function generateDatasetsByFilter(filter, apiData) {
        if (filter === 'monthly') {
            return generateEnergyMonthlyDatasets(apiData);
        }

        if (filter === 'annual') {
            return generateEnergyAnnualDatasets(apiData);
        }

        if (filter === 'range') {
            return generateEnergyRangeDatasets(apiData);
        }

        return generateEnergyDailyDatasets(apiData);
    }

    function generateEnergyDailyDatasets(apiData) {
        return [{
                label: "BESS",
                type: "bar",
                data: apiData.bess || [],
                backgroundColor: "#08AEEA",
                borderRadius: 2
            },
            {
                label: "PV Energy",
                type: "line",
                data: apiData.pv_energy || [],
                borderColor: "#FFE136",
                borderWidth: 2,
                tension: 0.4,
                pointRadius: 0,
                fill: false
            },
            {
                label: "Energy Needs",
                type: "line",
                data: apiData.energy_need || [],
                borderColor: "#A51545",
                borderWidth: 2,
                tension: 0,
                pointRadius: 0,
                fill: false
            },
            {
                label: "Genset",
                type: "line",
                data: apiData.genset || [],
                borderColor: "#EB7409",
                borderWidth: 2,
                tension: 0,
                pointRadius: 0,
                fill: false
            }
        ];
    }

    function generateEnergyMonthlyDatasets(apiData) {
        return [{
                label: "Energy Delivered",
                type: "bar",
                data: apiData.energy_delivered || [],
                backgroundColor: "#064CC2",
                borderRadius: 2
            },
            {
                label: "Energy Potential",
                type: "bar",
                data: apiData.energy_potential || [],
                backgroundColor: "#CD4B0C",
                borderRadius: 2
            },
            {
                label: "<?= $labelTarget ?>",
                type: "line",
                data: apiData.company_target || [],
                borderColor: "#A05344",
                borderWidth: 2,
                tension: 0,
                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#A05344",
                pointBorderWidth: 2,
                fill: false,
                shadowLayers: [{
                        color: '#8501DD66',
                        blur: 3,
                        offsetY: 3
                    },
                    {
                        color: '#8501DD66',
                        blur: 9,
                        offsetY: 6
                    },
                    {
                        color: '#8501DD66',
                        blur: 18,
                        offsetY: 9
                    }
                ]
            },
            {
                label: "<?= $labelMinTarget ?>",
                type: "line",
                data: apiData.min_delivered_energy || [],
                borderColor: "#1EFF00",
                borderWidth: 2,
                tension: 0,
                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#1EFF00",
                pointBorderWidth: 2,
                fill: false,
                shadowLayers: [{
                        color: '#1EFF0066',
                        blur: 3,
                        offsetY: 3
                    },
                    {
                        color: '#1EFF0066',
                        blur: 9,
                        offsetY: 6
                    },
                    {
                        color: '#1EFF0066',
                        blur: 18,
                        offsetY: 9
                    }
                ]
            }
        ];
    }

    function generateEnergyAnnualDatasets(apiData) {
        return [{
                label: "Energy Delivered",
                type: "bar",
                data: apiData.energy_delivered || [],
                backgroundColor: "#064CC2",
                borderRadius: 2
            },
            {
                label: "Energy Potential",
                type: "bar",
                data: apiData.energy_potential || [],
                backgroundColor: "#CD4B0C",
                borderRadius: 2
            },
            {
                label: "<?= $labelTarget ?>",
                type: "line",
                data: apiData.energy_target || [],
                borderColor: "#FFD41D",
                borderWidth: 2,
                tension: 0,
                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#FFD41D",
                pointBorderWidth: 2,
                fill: false,
                shadowLayers: [{
                        color: '#FFD41D66',
                        blur: 3,
                        offsetY: 3
                    },
                    {
                        color: '#FFD41D66',
                        blur: 9,
                        offsetY: 6
                    },
                    {
                        color: '#FFD41D66',
                        blur: 18,
                        offsetY: 9
                    }
                ]
            }
        ];
    }


    function generateEnergyRangeDatasets(apiData) {
        return [{
                label: "Energy Delivered",
                type: "bar",
                data: apiData.energy_delivered || [],
                backgroundColor: "#064CC2",
                borderRadius: 2
            },
            {
                label: "Energy Potential",
                type: "bar",
                data: apiData.energy_potential || [],
                backgroundColor: "#CD4B0C",
                borderRadius: 2
            },
            {
                label: "<?= $labelTarget ?>",
                type: "line",
                data: apiData.energy_target || apiData.production_energy || [],
                borderColor: "#FFD41D",
                borderWidth: 2,
                tension: 0,
                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#FFD41D",
                pointBorderWidth: 2,
                fill: false,
                shadowLayers: [{
                        color: '#FFD41D66',
                        blur: 3,
                        offsetY: 3
                    },
                    {
                        color: '#FFD41D66',
                        blur: 9,
                        offsetY: 6
                    },
                    {
                        color: '#FFD41D66',
                        blur: 18,
                        offsetY: 9
                    }
                ]
            }
        ];
    }

    document.querySelectorAll('#energy-filter .btn-epc-cost-filter')
        .forEach(btn => {
            btn.addEventListener('click', async () => {
                document.querySelectorAll('#energy-filter .btn-epc-cost-filter')
                    .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));

                btn.classList.add('active-btn-epc-cost-filter');
                await loadAndRenderEnergy(btn.dataset.filter);
            });
        });

    document.getElementById('energyDetailBtn')?.addEventListener('click', function() {
        openEnergyDetailModal();
    });

    loadAndRenderEnergy(ACTIVE_FILTER);
</script>

<script>
    const GLOBAL_FILTER = "<?= $filter_active ?>";

    /* =========================================
       DATA UNTUK LOAD TRACK CHART
    ========================================= */
    const loadFilterData = {
        daily: {
            labels: [],
            datasets: []
        },
        monthly: {
            labels: [],
            datasets: []
        }
    };

    function isLoadTrackPlaceholderMode() {
        const filterType = (GLOBAL_FILTER || '').toLowerCase();
        return filterType === 'yearly' || filterType === 'fiscal_year';
    }

    /* =========================================
       PLUGINS
    ========================================= */
    const kwLabelPlugin = {
        id: "kwLabel",
        afterDraw(chart) {
            if (isLoadTrackPlaceholderMode()) return;

            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            if (!y) return;

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.fillText("kW", y.left, y.top - 10);
            ctx.restore();
        }
    };

    const multiShadowPlugin = {
        id: 'multiShadowPlugin',
        beforeDatasetDraw(chart, args) {
            if (isLoadTrackPlaceholderMode()) return;

            const dataset = chart.data.datasets[args.index];
            if (dataset.type !== 'line' || !dataset.shadowLayers) return;

            const ctx = chart.ctx;
            const meta = chart.getDatasetMeta(args.index);

            ctx.save();
            dataset.shadowLayers.forEach(layer => {
                ctx.save();
                ctx.shadowColor = layer.color;
                ctx.shadowBlur = layer.blur;
                ctx.shadowOffsetX = layer.offsetX || 0;
                ctx.shadowOffsetY = layer.offsetY || 0;
                meta.dataset.draw(ctx);
                ctx.restore();
            });
            ctx.restore();
        }
    };

    const loadTrackPlaceholderPlugin = {
        id: 'loadTrackPlaceholderPlugin',
        afterDraw(chart) {
            if (!isLoadTrackPlaceholderMode()) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const {
                left,
                top,
                right,
                bottom,
                width,
                height
            } = chartArea;

            ctx.save();

            // background hanya di area chart
            ctx.fillStyle = "#050608";
            ctx.fillRect(left, top, width, height);

            // text di tengah chart
            ctx.fillStyle = "#7A7A7A";
            ctx.font = "400 14px Poppins";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText(
                "*This chart is unaffected by the selected filter.",
                (left + right) / 2,
                (top + bottom) / 2
            );

            ctx.restore();
        }
    };

    /* =========================================
       DATASET GENERATOR (FROM DB)
    ========================================= */
    function generateLoadDatasetsFromDB(apiData) {
        const configs = [{
                label: "Max Load",
                color: "#FF3434",
                shadow: "#FF343466",
                data: apiData.max
            },
            {
                label: "Average Load",
                color: "#989898",
                shadow: "#98989866",
                data: apiData.avg
            },
            {
                label: "Min Load",
                color: "#07F98C",
                shadow: "#07F98C66",
                data: apiData.min
            }
        ];

        return configs.map(cfg => ({
            label: cfg.label,
            type: "line",
            data: cfg.data,
            borderColor: cfg.color,
            borderWidth: 2,
            tension: 0,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: cfg.color,
            pointBorderColor: "#fff",
            shadowLayers: [{
                    color: cfg.shadow,
                    blur: 4,
                    offsetY: 3
                },
                {
                    color: cfg.shadow,
                    blur: 10,
                    offsetY: 6
                },
                {
                    color: cfg.shadow,
                    blur: 20,
                    offsetY: 10
                }
            ]
        }));
    }

    /* =========================================
       FETCH DATA DAILY (CONTROLLER)
    ========================================= */
    const urlLoadDaily =
        `<?= base_url() ?>site/overview/getdatachartLoadTrack/daily/${encodeURIComponent(FILTER_VALUE)}/${URL_AKSES}`;
    const urlLoadMonthly =
        `<?= base_url() ?>site/overview/getdatachartLoadTrack/monthly/${encodeURIComponent(FILTER_VALUE)}/${URL_AKSES}`;

    const loadDataLoaded = {
        daily: false,
        monthly: false
    };

    const loadUrlMap = {
        daily: urlLoadDaily,
        monthly: urlLoadMonthly
    };

    /* =========================================
       CHART INSTANCE & RENDER
    ========================================= */
    let LoadTrackChart = null;

    function renderLoadTrackChart(filter) {
        const canvas = document.getElementById("LoadTrackChart");
        if (!canvas) return;

        if (LoadTrackChart) {
            LoadTrackChart.destroy();
        }

        let labels = [];
        let datasets = [];

        // Pada filter yearly/fiscal year chart tetap ditampilkan sebagai placeholder.
        if (isLoadTrackPlaceholderMode()) {
            labels = ['06.00', '07.00', '08.00', '09.00', '10.00', '11.00', '12.00', '13.00', '14.00', '15.00', '16.00', '17.00', '18.00'];
            datasets = [];
        } else {
            const cfg = loadFilterData[filter];
            if (!cfg) return;

            labels = cfg.labels;
            datasets = cfg.datasets;
        }

        LoadTrackChart = new Chart(canvas, {
            type: "line",
            data: {
                labels: labels,
                datasets: datasets
            },
            plugins: [kwLabelPlugin, multiShadowPlugin, loadTrackPlaceholderPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 20
                    }
                },
                interaction: {
                    mode: "index",
                    intersect: false
                },
                events: isLoadTrackPlaceholderMode() ?
                    [] :
                    ['mousemove', 'mouseout', 'click', 'touchstart', 'touchmove'],
                scales: {
                    x: {
                        ticks: {
                            color: "#BFBFBF"
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        ticks: {
                            color: "#BFBFBF",
                            display: !isLoadTrackPlaceholderMode()
                        },
                        grid: isLoadTrackPlaceholderMode() ?
                            {
                                display: false
                            } :
                            {
                                color: "rgba(255,255,255,.1)",
                                borderDash: [5, 5]
                            }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: isLoadTrackPlaceholderMode() ?
                        {
                            enabled: false
                        } :
                        {
                            usePointStyle: true,
                            displayColors: true,
                            callbacks: {
                                labelPointStyle: function() {
                                    return {
                                        pointStyle: 'circle',
                                        rotation: 0
                                    };
                                },
                                label: function(ctx) {
                                    const value = ctx.parsed?.y;
                                    const formatted = (value === null || value === undefined || isNaN(value)) ?
                                        '0,00' :
                                        Number(value).toLocaleString('id-ID', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });

                                    return `${ctx.dataset.label}: ${formatted} kW`;
                                }
                            }
                        }
                }
            }
        });

        createLoadLegend(LoadTrackChart);
    }

    async function loadAndRenderLoadTrack(filter) {
        if (isLoadTrackPlaceholderMode()) {
            renderLoadTrackChart(filter);
            return;
        }

        if (!loadUrlMap[filter]) {
            console.error('Load Track filter tidak tersedia:', filter);
            return;
        }

        if (loadDataLoaded[filter]) {
            renderLoadTrackChart(filter);
            return;
        }

        const res = await fetchChartData(loadUrlMap[filter]);
        if (!res) return;

        loadFilterData[filter].labels = res.labels || [];
        loadFilterData[filter].datasets = generateLoadDatasetsFromDB(res);
        loadDataLoaded[filter] = true;

        renderLoadTrackChart(filter);
    }

    /* =========================================
       CUSTOM LEGEND
    ========================================= */
    function createLoadLegend(chart) {
        const container = document.getElementById("loadLegend");
        if (!container) return;

        container.innerHTML = "";
        container.classList.add("custom-legend-container");

        const legendItems = isLoadTrackPlaceholderMode() ?
            [{
                    label: "Min Load",
                    color: "#07F98C"
                },
                {
                    label: "Average Load",
                    color: "#989898"
                },
                {
                    label: "Max Load",
                    color: "#FF3434"
                }
            ] :
            chart.data.datasets.map(ds => ({
                label: ds.label,
                color: ds.borderColor
            }));

        legendItems.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            item.innerHTML = `
                <div class="custom-legend-color" style="background:${ds.color}"></div>
                <span class="custom-legend-label">${ds.label}</span>
            `;

            if (!isLoadTrackPlaceholderMode()) {
                item.onclick = () => {
                    const visible = chart.isDatasetVisible(i);
                    chart.setDatasetVisibility(i, !visible);
                    chart.update();
                    item.classList.toggle("hidden", visible);
                };
            }

            container.appendChild(item);
        });
    }

    /* =========================================
       FILTER BUTTON EVENT
    ========================================= */
    document.querySelectorAll('#load-track-filter .btn-epc-cost-filter')
        .forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#load-track-filter .btn-epc-cost-filter')
                    .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));

                btn.classList.add('active-btn-epc-cost-filter');
                loadAndRenderLoadTrack(btn.dataset.filter);
            });
        });

    // Init pertama
    loadAndRenderLoadTrack('daily');
</script>



<script>
    const performanceFilterData = {
        monthly: {
            labels: [],
            datasets: [{
                    label: "Target Performance Ratio",
                    data: [],
                    borderColor: "#FFD41D",
                    fill: false,
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2,
                    clip: false
                },
                {
                    label: "Actual Performance Ratio",
                    data: [],
                    borderColor: "#4D8FFF",
                    fill: false,
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#4D8FFF",
                    pointBorderWidth: 2,
                    clip: false
                }

            ]
        },

        annual: {
            labels: [],
            datasets: [{
                    label: "Target Performance Ratio",
                    data: [],
                    borderColor: "#FFD41D",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2,
                    clip: false
                },
                {
                    label: "Actual Performance Ratio",
                    data: [],
                    borderColor: "#4D8FFF",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#4D8FFF",
                    pointBorderWidth: 2,
                    clip: false
                }
            ]
        },

        range: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "Target Performance Ratio",
                    data: [],
                    borderColor: "#FFD41D",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2,
                    clip: false
                },
                {
                    label: "Actual Performance Ratio",
                    data: [],
                    borderColor: "#4D8FFF",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#4D8FFF",
                    pointBorderWidth: 2,
                    clip: false
                }
            ]
        }
    };

    /* =====================
       UNIT LABEL PLUGIN
    ===================== */
    const rateLabelPlugin = {
        id: "rateLabel",
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.fillText("Rate", y.left, y.top - 25);
            ctx.restore();
        }
    };


    const performanceRangeYearLabelPlugin = {
        id: 'performanceRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.performanceRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.performanceRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            // naikin posisi biar tidak ketutup
            const yPos = chartArea.bottom + 24;

            const leftX = chartArea.left - 8;
            const rightX = chartArea.right + 8;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    /* =====================
       CHART INSTANCE
    ===================== */
    let SystemPerformanceInsightChart = null;

    function getDynamicPercentYAxis(datasets) {
        const values = datasets
            .flatMap(ds => ds.data || [])
            .map(v => Number(v))
            .filter(v => !isNaN(v) && v !== null);

        if (!values.length) {
            return {
                min: 0,
                max: 100,
                stepSize: 10
            };
        }

        const minVal = Math.min(...values);
        const maxVal = Math.max(...values);

        // kalau semua data sama
        if (minVal === maxVal) {
            if (minVal === 0) {
                return {
                    min: 0,
                    max: 10,
                    stepSize: 2
                };
            }

            const pad = minVal <= 10 ? 2 : 5;
            return {
                min: Math.max(0, minVal - pad),
                max: Math.min(100, maxVal + pad),
                stepSize: pad
            };
        }

        const range = maxVal - minVal;

        // target jumlah garis/tick biar rapih
        const targetTicks = 6;

        // step mentah
        const rawStep = range / targetTicks;

        // pilihan step yang rapih
        const niceSteps = [1, 2, 5, 10, 15, 20, 25];

        let stepSize = niceSteps.find(step => rawStep <= step) || 25;

        let finalMin = minVal <= 0 ? 0 : Math.floor(minVal / stepSize) * stepSize;
        let finalMax = Math.ceil(maxVal / stepSize) * stepSize;

        // kasih padding sedikit kalau range terlalu mepet
        if (finalMax === maxVal) {
            finalMax += stepSize;
        }

        // batasi maksimum persen
        if (finalMax > 100) {
            finalMax = 100;
        }

        // kalau min > 0 tapi terlalu mepet, kasih ruang bawah sedikit
        if (finalMin > 0 && (minVal - finalMin) < (stepSize * 0.3)) {
            finalMin = Math.max(0, finalMin - stepSize);
        }

        return {
            min: finalMin,
            max: finalMax,
            stepSize: stepSize
        };
    }

    /* =====================
       RENDER FUNCTION
    ===================== */
    function renderSystemPerformanceInsightChart(filter) {
        const canvas = document.getElementById("SystemPerformanceInsightChart");
        const cfg = performanceFilterData[filter];
        if (!canvas || !cfg) return;

        if (SystemPerformanceInsightChart) {
            SystemPerformanceInsightChart.destroy();
        }

        const yAxisConfig = getDynamicPercentYAxis(cfg.datasets);

        SystemPerformanceInsightChart = new Chart(canvas, {
            type: "line",
            data: {
                labels: cfg.labels,
                datasets: cfg.datasets
            },
            plugins: [rateLabelPlugin, performanceRangeYearLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 35,
                        bottom: 8
                    }
                },
                interaction: {
                    mode: "index",
                    intersect: false
                },
                scales: {
                    x: {
                        ticks: {
                            color: "#BFBFBF",
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 0,
                            font: function(context) {
                                const width = context.chart.width;
                                const size = width < 500 ? 8 : 10;
                                return {
                                    size: size,
                                    family: 'Poppins'
                                };
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        min: yAxisConfig.min,
                        max: yAxisConfig.max,
                        ticks: {
                            stepSize: yAxisConfig.stepSize,
                            color: "#BFBFBF",
                            callback: v => v + "%"
                        },
                        grid: {
                            color: "rgba(255,255,255,0.1)",
                            borderDash: [6, 6]
                        }
                    }
                },
                plugins: {
                    performanceRangeYearLabelPlugin: {
                        filterType: filter,
                        yearLabels: (performanceFilterData[filter] && performanceFilterData[filter].yearLabels) ?
                            performanceFilterData[filter].yearLabels :
                            []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        usePointStyle: true, 
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 5,
                        callbacks: {
                            label: ctx => {
                                const val = formatDecimal(ctx.parsed.y);
                                return `${ctx.dataset.label}: ${val}%`;
                            }
                        }
                    }
                }
            }
        });

        // FUNGSI LEGEND HARUS DIPANGGIL DENGAN NAMA YANG SAMA
        createSystemPerformanceLegend(SystemPerformanceInsightChart);
    }

    function createSystemPerformanceLegend(chart) {
        const container = document.getElementById("systemPerformanceLegend");
        if (!container) return;

        container.innerHTML = "";
        container.classList.add("custom-legend-container");

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            // Logika untuk mengecek apakah dataset sedang tersembunyi
            const isHidden = !chart.isDatasetVisible(i);

            item.innerHTML = `
            <div class="custom-legend-color"
                 style="
                    width: 12px; 
                    height: 12px; 
                    border-radius: 50%; 
                    border: 2px solid ${ds.borderColor}; 
                    background: #fff; 
                    display: inline-block;
                    margin-right: 8px;
                 ">
            </div>
            <span class="custom-legend-label" 
                  style="
                    font-size: 12px; 
                    color: #BFBFBF; 
                    text-decoration: ${isHidden ? 'line-through' : 'none'};
                  ">
                ${ds.label}
            </span>
        `;

            // Tambahkan class 'hidden' jika perlu (untuk CSS tambahan jika ada)
            if (isHidden) item.classList.add("hidden");

            item.onclick = () => {
                const visible = chart.isDatasetVisible(i);
                chart.setDatasetVisibility(i, !visible);
                chart.update();

                // Panggil ulang fungsi ini untuk update tampilan (termasuk coretan)
                createSystemPerformanceLegend(chart);
            };

            container.appendChild(item);
        });
    }

    // const urlPerformanceMonthly =
    //     "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/monthly/$filter_value/$url_akses/$id_cluster") ?>";

    // fetch(urlPerformanceMonthly)
    //     .then(res => res.json())
    //     .then(res => {
    //         performanceFilterData.monthly.labels = res.labels.map(v => v.toString());
    //         performanceFilterData.monthly.datasets[0].data = res.target_pr;
    //         performanceFilterData.monthly.datasets[1].data = res.actual_pr;
    //         const filterPHP = "<?= $filter_active ?>";
    //         if (filterPHP === 'monthly' || filterPHP === 'daily' || filterPHP === '') {
    //             renderSystemPerformanceInsightChart('monthly');
    //         }
    //     })
    //     .catch(err => console.error('Performance Monthly error:', err));

    // const urlPerformanceAnnual =
    //     "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/yearly/$filter_value/$url_akses/$id_cluster") ?>";

    // fetch(urlPerformanceAnnual)
    //     .then(res => res.json())
    //     .then(res => {
    //         performanceFilterData.annual.labels = res.labels;
    //         performanceFilterData.annual.datasets[0].data = res.target_pr;
    //         performanceFilterData.annual.datasets[1].data = res.actual_pr;


    //         // PERBAIKAN DI SINI: Definisikan filterPHP di dalam blok ini
    //         const filterPHP = "<?= $filter_active ?>";
    //         if (filterPHP === 'yearly' || filterPHP === 'annual') {
    //             renderSystemPerformanceInsightChart('annual');
    //         }
    //     })
    //     .catch(err => console.error('Performance Annual error:', err));


    // const urlPerformanceRange =
    // "<?= base_url("site/Overview/getdatachartSystemPerformanceInsightRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    // fetch(urlPerformanceRange)
    //     .then(res => res.json())
    //     .then(res => {
    //         performanceFilterData.range.labels = res.labels || [];
    //         performanceFilterData.range.yearLabels = res.year_labels || [];
    //         performanceFilterData.range.datasets[0].data = res.target_pr || [];
    //         performanceFilterData.range.datasets[1].data = res.actual_pr || [];

    //         const filterPHP = "<?= $filter_active ?>";
    //         if (filterPHP === 'fiscal_year') {
    //             renderSystemPerformanceInsightChart('range');
    //         }
    //     })
    //     .catch(err => console.error('Performance Range error:', err));


    const urlPerformanceMonthly = "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/monthly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlPerformanceAnnual = "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/yearly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlPerformanceRange = "<?= base_url("site/Overview/getdatachartSystemPerformanceInsightRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    const performanceDataLoaded = {
        monthly: false,
        annual: false,
        range: false
    };
    const performanceUrlMap = {
        monthly: urlPerformanceMonthly,
        annual: urlPerformanceAnnual,
        range: urlPerformanceRange
    };

    async function loadAndRenderPerformance(filter) {
        if (performanceDataLoaded[filter]) {
            renderSystemPerformanceInsightChart(filter);
            return;
        }

        const res = await fetchChartData(performanceUrlMap[filter]);
        if (!res) return;

        if (filter === 'monthly') {
            performanceFilterData.monthly.labels = (res.labels || []).map(v => v.toString());
            performanceFilterData.monthly.datasets[0].data = res.target_pr || [];
            performanceFilterData.monthly.datasets[1].data = res.actual_pr || [];
        } else if (filter === 'annual') {
            performanceFilterData.annual.labels = res.labels || [];
            performanceFilterData.annual.datasets[0].data = res.target_pr || [];
            performanceFilterData.annual.datasets[1].data = res.actual_pr || [];
        } else if (filter === 'range') {
            performanceFilterData.range.labels = res.labels || [];
            performanceFilterData.range.yearLabels = res.year_labels || [];
            performanceFilterData.range.datasets[0].data = res.target_pr || [];
            performanceFilterData.range.datasets[1].data = res.actual_pr || [];
        }

        performanceDataLoaded[filter] = true;
        renderSystemPerformanceInsightChart(filter);
    }


    /* =====================
    FILTER BUTTON & INIT
===================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterFromPHP = "<?= $filter_active ?? '' ?>";
        const filterWrapper = document.getElementById('system-filter');

        if (filterWrapper) {
            const buttons = filterWrapper.querySelectorAll('.btn-epc-cost-filter');
            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    loadAndRenderPerformance(this.dataset.filter);
                });
            });
        }

        let targetFilter = 'monthly';
        if (filterFromPHP === 'yearly' || filterFromPHP === 'annual') {
            targetFilter = 'annual';
        } else if (filterFromPHP === 'fiscal_year') {
            targetFilter = 'range';
        }

        // HANYA load filter yang aktif — TIDAK load 3 sekaligus
        loadAndRenderPerformance(targetFilter);

        const activeBtn = document.querySelector(`#system-filter .btn-epc-cost-filter[data-filter="${targetFilter}"]`);
        if (activeBtn && filterWrapper) {
            filterWrapper.querySelectorAll('.btn-epc-cost-filter')
                .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            activeBtn.classList.add('active-btn-epc-cost-filter');
        }
    });
</script>





<script>
    const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    /* ==========================================
       1. DATA & FILTER CONFIG (System Period Hours)
       ========================================== */
    const SystemPeriodHoursDatafilters = {
        monthly: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "SH",
                    data: [],
                    backgroundColor: "#F2E713",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "UAH",
                    data: [],
                    backgroundColor: "#DD4B0C",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "RSH",
                    data: [],
                    backgroundColor: "#A12424",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        annual: {
            labels: months,
            yearLabels: [],
            datasets: [{
                    label: "SH",
                    data: [],
                    backgroundColor: "#F2E713",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "UAH",
                    data: [],
                    backgroundColor: "#DD4B0C",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "RSH",
                    data: [],
                    backgroundColor: "#A12424",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        range: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "SH",
                    data: [],
                    backgroundColor: "#F2E713",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "UAH",
                    data: [],
                    backgroundColor: "#DD4B0C",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "RSH",
                    data: [],
                    backgroundColor: "#A12424",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        }
    };

    /* ==========================================
       2. DATA & FILTER CONFIG (System Availability)
       ========================================== */
    const SystemAvailabilityTrackerDatafilters = {
        monthly: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "EAF",
                    data: [],
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: [],
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        annual: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "EAF",
                    data: [],
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: [],
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        range: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "EAF",
                    data: [],
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: [],
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        }
    };

    const serviceHoursFilterData = {
        monthly: {
            labels: [],
            yearLabels: [],
            datasets: []
        },
        annual: {
            labels: [],
            yearLabels: [],
            datasets: []
        },
        range: {
            labels: [],
            yearLabels: [],
            datasets: []
        }
    };

    function generateServiceHoursDatasets(apiData) {
        return [{
                label: "PV Off-grid",
                data: apiData.pv,
                backgroundColor: "#E3AE3B",
                stack: "stack1",
                borderRadius: 2
            },
            {
                label: "Hybrid",
                data: apiData.hybrid,
                backgroundColor: "#C77D14",
                stack: "stack1",
                borderRadius: 2
            }
        ];
    }

    /* =====================
       PLUGINS (Hours & %)
    ===================== */
    const hoursPlugin = {
        id: 'hoursPlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText("Hours", y.left, y.top - 15);
            ctx.restore();
        }
    };

    const ratePlugin = {
        id: 'ratePlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText("Rate", y.left, y.top - 15);
            ctx.restore();
        }
    };

    const percentPlugin = {
        id: 'percentPlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText("Rate", y.left, y.top - 15);
            ctx.restore();
        }
    };

    /* =====================
       RANGE YEAR LABEL PLUGINS
    ===================== */
    const availabilityRangeYearLabelPlugin = {
        id: 'availabilityRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.availabilityRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.availabilityRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos = chartArea.bottom + 24;
            const leftX = chartArea.left - 1;
            const rightX = chartArea.right + 1;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    const periodRangeYearLabelPlugin = {
        id: 'periodRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.periodRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.periodRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos = chartArea.bottom + 24;
            const leftX = chartArea.left - 1;
            const rightX = chartArea.right + 1;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    const serviceHoursRangeYearLabelPlugin = {
        id: 'serviceHoursRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.serviceHoursRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.serviceHoursRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos = chartArea.bottom + 24;
            const leftX = chartArea.left - 1;
            const rightX = chartArea.right + 1;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    /* =====================
       RENDER FUNCTIONS
    ===================== */
    let periodChartInstance = null;
    let availabilityChartInstance = null;
    let serviceHoursChartInstance = null;

    let systemPeriodHoursRawFilter = {
        monthly: {
            SH: [],
            UAH: [],
            RSH: []
        },
        annual: {
            SH: [],
            UAH: [],
            RSH: []
        },
        range: {
            SH: [],
            UAH: [],
            RSH: []
        }
    };

    function renderPeriodChart(filter) {
        const ctx = document.getElementById("SystemPeriodHourshart");
        if (!ctx || !SystemPeriodHoursDatafilters[filter]) return;

        if (periodChartInstance) periodChartInstance.destroy();

        periodChartInstance = new Chart(ctx, {
            type: 'bar',
            data: SystemPeriodHoursDatafilters[filter],
            plugins: [ratePlugin, periodRangeYearLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                layout: {
                    padding: {
                        top: 25,
                        bottom: filter === 'range' ? 24 : 0
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        ticks: {
                            color: "#BFBFBF",
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 0,
                            font: function(context) {
                                const width = context.chart.width;
                                const size = width < 500 ? 8 : 10;
                                return {
                                    size: size,
                                    family: 'Poppins'
                                };
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: "rgba(255,255,255,0.1)",
                            borderDash: [6, 6]
                        },
                        ticks: {
                            stepSize: 20,
                            color: "#BFBFBF",
                            callback: function(v) {
                                return Math.round(v) + '%';
                            }
                        }
                    }
                },
                plugins: {
                    periodRangeYearLabelPlugin: {
                        filterType: filter,
                        yearLabels: SystemPeriodHoursDatafilters[filter]?.yearLabels || []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            family: 'Poppins',
                            size: 14
                        },
                        bodyFont: {
                            family: 'Poppins',
                            size: 12
                        },
                        padding: 12,
                        displayColors: true,
                        usePointStyle: true,
                        callbacks: {
                            title: function(context) {
                                return context[0]?.label || '';
                            },
                            label: function(context) {
                                const idx = context.dataIndex;
                                const datasetLabel = context.dataset.label || '';
                                const percentValue = context.parsed?.y;

                                const percentTxt = (percentValue === null || percentValue === undefined || isNaN(percentValue)) ?
                                    '0,00' :
                                    Number(percentValue).toFixed(2).replace('.', ',');

                                let hours = 0;

                                if (datasetLabel === 'SH') {
                                    hours = systemPeriodHoursRawFilter[filter].SH[idx] ?? 0;
                                } else if (datasetLabel === 'UAH') {
                                    hours = systemPeriodHoursRawFilter[filter].UAH[idx] ?? 0;
                                } else if (datasetLabel === 'RSH') {
                                    hours = systemPeriodHoursRawFilter[filter].RSH[idx] ?? 0;
                                }

                                const hoursTxt = (hours === null || hours === undefined || isNaN(hours)) ?
                                    '0,00' :
                                    Number(hours).toFixed(2).replace('.', ',');

                                return `${datasetLabel}: ${percentTxt}% (${hoursTxt} h)`;
                            },
                            labelPointStyle: function() {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0
                                };
                            }
                        }
                    }
                }
            }
        });

        createCustomLegend("SystemPeriodHoursLegend", periodChartInstance);
    }

    function renderAvailabilityChart(filter) {
        const ctx = document.getElementById("SystemAvailabilityTrackerchart");
        if (!ctx || !SystemAvailabilityTrackerDatafilters[filter]) return;

        if (availabilityChartInstance) availabilityChartInstance.destroy();

        availabilityChartInstance = new Chart(ctx, {
            type: 'bar',
            data: SystemAvailabilityTrackerDatafilters[filter],
            plugins: [ratePlugin, availabilityRangeYearLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 23,
                        bottom: filter === 'range' ? 24 : 0
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: "#BFBFBF",
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 0,
                            font: function(context) {
                                const width = context.chart.width;
                                const size = width < 500 ? 8 : 10;
                                return {
                                    size: size,
                                    family: 'Poppins'
                                };
                            }
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: "rgba(255,255,255,0.1)",
                            borderDash: [6, 6]
                        },
                        ticks: {
                            stepSize: 20,
                            color: "#BFBFBF",
                            callback: (v) => v + '%'
                        }
                    }
                },
                plugins: {
                    availabilityRangeYearLabelPlugin: {
                        filterType: filter,
                        yearLabels: SystemAvailabilityTrackerDatafilters[filter]?.yearLabels || []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            family: 'Poppins',
                            size: 14
                        },
                        bodyFont: {
                            family: 'Poppins',
                            size: 12
                        },
                        padding: 12,
                        displayColors: true,
                        usePointStyle: true,
                        callbacks: {
                            title: function(context) {
                                return context[0]?.label || '';
                            },
                            label: function(context) {
                                const value = context.parsed?.y;

                                const formatted = (value === null || value === undefined || isNaN(value)) ?
                                    '0,00' :
                                    Number(value).toFixed(2).replace('.', ',');

                                return `${context.dataset.label}: ${formatted}%`;
                            },
                            labelPointStyle: function() {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0
                                };
                            }
                        }
                    }
                }
            }
        });

        createCustomLegend("SystemAvailabilityTrackerLegend", availabilityChartInstance);
    }

    function renderServiceHoursChart(filter) {
        const canvas = document.getElementById("ServiceHourschart");
        const cfg = serviceHoursFilterData[filter];

        if (!canvas || !cfg) return;

        if (serviceHoursChartInstance) {
            serviceHoursChartInstance.destroy();
        }

        serviceHoursChartInstance = new Chart(canvas, {
            type: "bar",
            data: cfg,
            plugins: [hoursPlugin, serviceHoursRangeYearLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 30,
                        bottom: filter === 'range' ? 24 : 0
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: "#BFBFBF",
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 0
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        grid: {
                            color: "rgba(255,255,255,0.1)",
                            borderDash: [6, 6]
                        },
                        ticks: {
                            color: "#BFBFBF"
                        }
                    }
                },
                plugins: {
                    serviceHoursRangeYearLabelPlugin: {
                        filterType: filter,
                        yearLabels: serviceHoursFilterData[filter]?.yearLabels || []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        displayColors: true,
                        usePointStyle: true,
                        callbacks: {
                            title: function(context) {
                                return context[0]?.label || '';
                            },
                            label: function(ctx) {
                                const value = ctx.parsed?.y;

                                const formatted = (value === null || value === undefined || isNaN(value)) ?
                                    '0,00' :
                                    Number(value).toFixed(2).replace('.', ',');

                                return `${ctx.dataset.label}: ${formatted} Hours`;
                            },
                            labelPointStyle: function() {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0
                                };
                            }
                        }
                    }
                }
            }
        });

        createCustomLegend("ServiceHoursLegend", serviceHoursChartInstance);
    }

    /* =====================
       CUSTOM LEGEND GENERATOR
    ===================== */
    function createCustomLegend(containerId, chart) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.innerHTML = "";
        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";
            item.innerHTML = `
                <div class="custom-legend-color" style="background:${ds.backgroundColor}"></div>
                <span>${ds.label}</span>
            `;
            item.onclick = () => {
                chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
                chart.update();
                item.classList.toggle("hidden");
            };
            container.appendChild(item);
        });
    }

    const urlAvailabilityMonthly =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTracker/monthly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlAvailabilityAnnual =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTracker/yearly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlAvailabilityRange =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    const availabilityDataLoaded = {
        monthly: false,
        annual: false,
        range: false
    };

    const availabilityUrlMap = {
        monthly: urlAvailabilityMonthly,
        annual: urlAvailabilityAnnual,
        range: urlAvailabilityRange
    };

    async function loadAndRenderAvailability(filter) {
        if (availabilityDataLoaded[filter]) {
            renderAvailabilityChart(filter);
            return;
        }

        const res = await fetchChartData(availabilityUrlMap[filter]);
        if (!res) return;

        const cfg = SystemAvailabilityTrackerDatafilters[filter];
        cfg.labels = res.labels || [];
        cfg.yearLabels = res.year_labels || [];
        cfg.datasets[0].data = res.eaf || [];
        cfg.datasets[1].data = res.efor || [];

        availabilityDataLoaded[filter] = true;
        renderAvailabilityChart(filter);
    }

    const urlPeriodHoursMonthly =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTracker/monthly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlPeriodHoursAnnual =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTracker/yearly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlPeriodHoursRange =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    const periodHoursDataLoaded = {
        monthly: false,
        annual: false,
        range: false
    };

    const periodHoursUrlMap = {
        monthly: urlPeriodHoursMonthly,
        annual: urlPeriodHoursAnnual,
        range: urlPeriodHoursRange
    };

    async function loadAndRenderPeriodHours(filter) {
        if (periodHoursDataLoaded[filter]) {
            renderPeriodChart(filter);
            return;
        }

        const res = await fetchChartData(periodHoursUrlMap[filter]);
        if (!res) return;

        systemPeriodHoursRawFilter[filter].SH = res.SH ?? [];
        systemPeriodHoursRawFilter[filter].UAH = res.UAH ?? [];
        systemPeriodHoursRawFilter[filter].RSH = res.RSH ?? [];

        const cfg = SystemPeriodHoursDatafilters[filter];
        cfg.labels = res.labels ?? [];
        cfg.yearLabels = res.year_labels || [];
        cfg.datasets[0].data = res.SH_percent ?? [];
        cfg.datasets[1].data = res.UAH_percent ?? [];
        cfg.datasets[2].data = res.RSH_percent ?? [];

        periodHoursDataLoaded[filter] = true;
        renderPeriodChart(filter);
    }

    const SERVICE_HOURS_RANGE_VALUE = "<?= $start_month . '__' . $end_month ?>";

    const urlServiceHoursMonthly =
        `<?= base_url() ?>site/overview/getServiceHours/monthly/${encodeURIComponent(FILTER_VALUE)}/${URL_AKSES}`;
    const urlServiceHoursAnnual =
        `<?= base_url() ?>site/overview/getServiceHours/annual/${encodeURIComponent(FILTER_VALUE)}/${URL_AKSES}`;
    const urlServiceHoursRange =
        `<?= base_url() ?>site/overview/getServiceHours/range/${encodeURIComponent(SERVICE_HOURS_RANGE_VALUE)}/${URL_AKSES}`;

    const serviceHoursDataLoaded = {
        monthly: false,
        annual: false,
        range: false
    };

    const serviceHoursUrlMap = {
        monthly: urlServiceHoursMonthly,
        annual: urlServiceHoursAnnual,
        range: urlServiceHoursRange
    };

    async function loadAndRenderServiceHours(filter) {
        if (serviceHoursDataLoaded[filter]) {
            renderServiceHoursChart(filter);
            return;
        }

        const res = await fetchChartData(serviceHoursUrlMap[filter]);
        if (!res) return;

        serviceHoursFilterData[filter].labels = res.labels || [];
        serviceHoursFilterData[filter].yearLabels = res.year_labels || [];
        serviceHoursFilterData[filter].datasets = generateServiceHoursDatasets(res);

        serviceHoursDataLoaded[filter] = true;
        renderServiceHoursChart(filter);
    }

    /* =====================
       FILTER EVENT LISTENERS
    ===================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterFromPHP = "<?= $filter_active ?? '' ?>";

        const availabilityWrapper = document.getElementById('system-availability-filter');
        if (availabilityWrapper) {
            const buttons = availabilityWrapper.querySelectorAll('.btn-epc-cost-filter');

            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    loadAndRenderAvailability(this.dataset.filter);
                });
            });
        }

        const periodWrapper = document.getElementById('system-period-hours-filter');
        if (periodWrapper) {
            const buttons = periodWrapper.querySelectorAll('.btn-epc-cost-filter');

            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    loadAndRenderPeriodHours(this.dataset.filter);
                });
            });
        }

        const serviceWrapper = document.getElementById('service-hours-filter');
        if (serviceWrapper) {
            const buttons = serviceWrapper.querySelectorAll('.btn-epc-cost-filter');

            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    loadAndRenderServiceHours(this.dataset.filter);
                });
            });
        }

        let targetFilter = 'monthly';

        if (filterFromPHP === 'yearly' || filterFromPHP === 'annual') {
            targetFilter = 'annual';
        } else if (filterFromPHP === 'fiscal_year') {
            targetFilter = 'range';
        }

        // Hanya mengambil data filter yang aktif.
        loadAndRenderAvailability(targetFilter);
        loadAndRenderPeriodHours(targetFilter);
        loadAndRenderServiceHours(targetFilter);

        [
            'system-availability-filter',
            'system-period-hours-filter',
            'service-hours-filter'
        ].forEach(wrapperId => {
            const wrapper = document.getElementById(wrapperId);
            if (!wrapper) return;

            const activeButton = wrapper.querySelector(
                `.btn-epc-cost-filter[data-filter="${targetFilter}"]`
            );

            if (!activeButton) return;

            wrapper.querySelectorAll('.btn-epc-cost-filter')
                .forEach(button => button.classList.remove('active-btn-epc-cost-filter'));

            activeButton.classList.add('active-btn-epc-cost-filter');
        });
    });
</script>





<script>
    /* ======================================================
       === 1. DATA CONFIG
       ====================================================== */
    const reliabilityFilterData = {
        monthly: {
            labels: [],
            yearLabels: [],
            tech: [],
            failures: [],
            reliability: []
        },
        annual: {
            labels: [],
            yearLabels: [],
            tech: [],
            failures: [],
            reliability: []
        },
        range: {
            labels: [],
            yearLabels: [],
            tech: [],
            failures: [],
            reliability: []
        }
    };

    /* ======================================================
       === 2. HELPER SCALE DINAMIS
       ====================================================== */
    function getReliabilityScales(dataSource) {
        const cleanNums = (arr) =>
            (arr ?? [])
            .filter(v => v !== null && v !== '' && !Number.isNaN(Number(v)))
            .map(Number);

        const rateAll = [
            ...cleanNums(dataSource.tech),
            ...cleanNums(dataSource.reliability)
        ];
        const failureAll = cleanNums(dataSource.failures);

        const maxRateRaw = rateAll.length ? Math.max(...rateAll) : 100;
        const nonZeroRate = rateAll.filter(v => v > 0);
        const minRateRaw = nonZeroRate.length ? Math.min(...nonZeroRate) : 20;

        const minFailureRaw = failureAll.length ? Math.min(...failureAll) : 0;
        const maxFailureRaw = failureAll.length ? Math.max(...failureAll) : 0;

        const tickCount = 6;

        let yMin = (maxRateRaw === 100 && minRateRaw === 100) ?
            20 :
            Math.floor(minRateRaw - 5);

        if (yMin < 0) yMin = 0;
        if (yMin >= 100) yMin = 20;

        let rateStep = 1;
        const rateRange = 100 - yMin;
        if (rateRange > 8) rateStep = 2;
        if (rateRange > 20) rateStep = 5;
        if (rateRange > 50) rateStep = 10;

        let yMax = 100;

        let y1Min = Math.max(0, Math.floor(minFailureRaw));
        let caseStep = Math.ceil((maxFailureRaw - y1Min) / tickCount);

        const niceSteps = [1, 2, 5, 10, 20, 50, 100];
        caseStep = niceSteps.find(s => s >= caseStep) ?? Math.max(1, caseStep);

        let y1Max = y1Min + (caseStep * tickCount);
        while (y1Max < maxFailureRaw) y1Max += caseStep;

        if (maxFailureRaw === 0) {
            y1Min = 0;
            y1Max = 6;
            caseStep = 1;
        }

        return {
            yMin,
            yMax,
            rateStep,
            y1Min,
            y1Max,
            caseStep
        };
    }

    /* ======================================================
       === 3. PLUGIN LABEL SUMBU
       ====================================================== */
    const reliabilityAxisLabelPlugin = {
        id: 'reliabilityAxisLabelPlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y,
                    y1
                }
            } = chart;
            if (!y || !y1) return;

            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';

            ctx.textAlign = 'left';
            ctx.fillText("Rate", y.left, y.top - 15);

            ctx.textAlign = 'right';
            ctx.fillText("Number of Failure", y1.right, y1.top - 15);

            ctx.restore();
        }
    };

    /* ======================================================
       === 4. PLUGIN LABEL TAHUN RANGE
       ====================================================== */
    const reliabilityRangeYearLabelPlugin = {
        id: 'reliabilityRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.reliabilityRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;

            const yearLabels = chart?.config?.options?.plugins?.reliabilityRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;

            const {
                ctx,
                chartArea
            } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos = chartArea.bottom + 24;
            const leftX = chartArea.left - 8;
            const rightX = chartArea.right + 8;

            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);

            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);

            ctx.restore();
        }
    };

    /* ======================================================
       === 5. INIT CHART
       ====================================================== */
    const ctxReliability = document.getElementById("SystemReliabilityInsightchart");
    const defaultScale = getReliabilityScales(reliabilityFilterData.monthly);

    const SystemReliabilityInsightchart = new Chart(ctxReliability, {
        type: 'bar',
        data: {
            labels: reliabilityFilterData.monthly.labels,
            datasets: [{
                    type: 'line',
                    label: "Tech Availability",
                    data: reliabilityFilterData.monthly.tech,
                    borderColor: "#0047FF",
                    backgroundColor: "#0047FF",
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderWidth: 2,
                    yAxisID: 'y',
                    clip: false
                },
                {
                    type: 'line',
                    label: "Number of Failure",
                    data: reliabilityFilterData.monthly.failures,
                    borderColor: "#A1112D",
                    backgroundColor: "#A1112D",
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderWidth: 2,
                    yAxisID: 'y1',
                    clip: false
                },
                {
                    type: 'bar',
                    label: "Reliability",
                    data: reliabilityFilterData.monthly.reliability,
                    backgroundColor: "#11B3A5",
                    borderRadius: 2,
                    yAxisID: 'y'
                }
            ]
        },
        plugins: [reliabilityAxisLabelPlugin, reliabilityRangeYearLabelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            layout: {
                padding: {
                    top: 30,
                    right: 20,
                    bottom: 8
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#BFBFBF",
                        autoSkip: false,
                        maxRotation: 90,
                        minRotation: 0,
                        font: {
                            size: 10
                        }
                    }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: false,
                    min: defaultScale.yMin,
                    max: defaultScale.yMax,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: defaultScale.rateStep,
                        callback: (value) => value + '%'
                    },
                    grid: {
                        color: "rgba(255,255,255,0.1)",
                        borderDash: [5, 5]
                    }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: false,
                    min: defaultScale.y1Min,
                    max: defaultScale.y1Max,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: defaultScale.caseStep,
                        callback: (value) => value + ' cases'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            },
            plugins: {
                reliabilityRangeYearLabelPlugin: {
                    filterType: 'monthly',
                    yearLabels: []
                },
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    usePointStyle: true,
                    backgroundColor: 'rgba(20, 20, 20, 0.9)',
                    itemSort: function(a, b) {
                        const order = {
                            "Reliability": 0,
                            "Number of Failure": 1,
                            "Tech Availability": 2
                        };

                        return (order[a.dataset.label] ?? 99) - (order[b.dataset.label] ?? 99);
                    },
                    callbacks: {
                        labelPointStyle: function(context) {
                            return {
                                pointStyle: 'circle',
                                rotation: 0
                            };
                        },
                        labelColor: function(context) {
                            return {
                                borderColor: context.dataset.borderColor || context.dataset.backgroundColor,
                                backgroundColor: context.dataset.borderColor || context.dataset.backgroundColor,
                                borderWidth: 0
                            };
                        },
                        label: function(context) {
                            const label = context.dataset.label || '';
                            const value = context.parsed?.y;

                            const formatted = (value === null || value === undefined || isNaN(value)) ?
                                '0,00' :
                                Number(value).toFixed(2).replace('.', ',');

                            if (label === 'Number of Failure') {
                                return `${label}: ${formatted} cases`;
                            }

                            return `${label}: ${formatted}%`;
                        }
                    }
                }
            }
        }
    });

    /* ======================================================
       === 6. URL MAP & LAZY LOAD DATA
       ====================================================== */
    const urlReliabilityMonthly =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsight/monthly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlReliabilityAnnual =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsight/yearly/$filter_value/$url_akses/$id_cluster") ?>";
    const urlReliabilityRange =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsightRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    const reliabilityDataLoaded = {
        monthly: false,
        annual: false,
        range: false
    };

    const reliabilityUrlMap = {
        monthly: urlReliabilityMonthly,
        annual: urlReliabilityAnnual,
        range: urlReliabilityRange
    };

    async function loadAndRenderReliability(filter) {
        if (reliabilityDataLoaded[filter]) {
            updateReliabilityChart(filter);
            return;
        }

        const res = await fetchChartData(reliabilityUrlMap[filter]);
        if (!res) return;

        reliabilityFilterData[filter].labels = res.labels || [];
        reliabilityFilterData[filter].yearLabels = res.year_labels || [];
        reliabilityFilterData[filter].tech = res["Technical+Availability"] || [];
        reliabilityFilterData[filter].failures = res["No_of_Failures"] || [];
        reliabilityFilterData[filter].reliability = res["Reliability"] || [];

        reliabilityDataLoaded[filter] = true;
        updateReliabilityChart(filter);
    }

    /* ======================================================
       === 7. CUSTOM LEGEND
       ====================================================== */
    function createReliabilityLegend(chart) {
        const container = document.getElementById("ReliabilityLegend");
        if (!container) return;
        container.innerHTML = "";

        [...chart.data.datasets].reverse().forEach((ds, i) => {
            const realIdx = chart.data.datasets.length - 1 - i;
            const item = document.createElement("div");
            item.className = "custom-legend-item";
            item.innerHTML = `
                <div class="custom-legend-color" style="background:${ds.backgroundColor}"></div>
                <span>${ds.label}</span>
            `;
            item.onclick = () => {
                chart.setDatasetVisibility(realIdx, !chart.isDatasetVisible(realIdx));
                chart.update();
                item.classList.toggle("hidden");
            };
            container.appendChild(item);
        });
    }

    createReliabilityLegend(SystemReliabilityInsightchart);

    /* ======================================================
       === 8. UPDATE CHART
       ====================================================== */
    function updateReliabilityChart(filterMode) {
        const newData = reliabilityFilterData[filterMode];
        if (!newData || !SystemReliabilityInsightchart) return;

        const newScale = getReliabilityScales(newData);

        SystemReliabilityInsightchart.data.labels = newData.labels;
        SystemReliabilityInsightchart.data.datasets[0].data = newData.tech;
        SystemReliabilityInsightchart.data.datasets[1].data = newData.failures;
        SystemReliabilityInsightchart.data.datasets[2].data = newData.reliability;

        SystemReliabilityInsightchart.options.scales.y.min = newScale.yMin;
        SystemReliabilityInsightchart.options.scales.y.max = newScale.yMax;
        SystemReliabilityInsightchart.options.scales.y.ticks.stepSize = newScale.rateStep;

        SystemReliabilityInsightchart.options.scales.y1.min = newScale.y1Min;
        SystemReliabilityInsightchart.options.scales.y1.max = newScale.y1Max;
        SystemReliabilityInsightchart.options.scales.y1.ticks.stepSize = newScale.caseStep;

        SystemReliabilityInsightchart.options.plugins.reliabilityRangeYearLabelPlugin.filterType = filterMode;
        SystemReliabilityInsightchart.options.plugins.reliabilityRangeYearLabelPlugin.yearLabels = newData.yearLabels || [];

        SystemReliabilityInsightchart.options.layout.padding.bottom = (filterMode === 'range') ? 24 : 8;

        SystemReliabilityInsightchart.update();
        createReliabilityLegend(SystemReliabilityInsightchart);
    }

    /* ======================================================
       === 9. INIT FILTER
       ====================================================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterFromPHP = "<?= $filter_active ?? '' ?>";
        const filterWrapper = document.getElementById('System-Reliability-Insight-filter');

        if (filterWrapper) {
            const buttons = filterWrapper.querySelectorAll('.btn-epc-cost-filter');
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    btn.classList.add('active-btn-epc-cost-filter');
                    loadAndRenderReliability(btn.dataset.filter);
                });
            });
        }

        let targetFilter = 'monthly';
        if (filterFromPHP === 'yearly' || filterFromPHP === 'annual') {
            targetFilter = 'annual';
        } else if (filterFromPHP === 'fiscal_year') {
            targetFilter = 'range';
        }

        // Hanya mengambil data filter yang aktif.
        loadAndRenderReliability(targetFilter);

        const activeBtn = document.querySelector(`#System-Reliability-Insight-filter .btn-epc-cost-filter[data-filter="${targetFilter}"]`);
        if (activeBtn) {
            document.querySelectorAll('#System-Reliability-Insight-filter .btn-epc-cost-filter')
                .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            activeBtn.classList.add('active-btn-epc-cost-filter');
        }
    });
</script>

<!-- untuk btn filter chart -->
<script>
    document.addEventListener('DOMContentLoaded', () => {

        function initFilterToggle(wrapperId) {
            const wrapper = document.getElementById(wrapperId);
            if (!wrapper) return;

            const buttons = wrapper.querySelectorAll('.btn-epc-cost-filter');

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b =>
                        b.classList.remove('active-btn-epc-cost-filter')
                    );
                    btn.classList.add('active-btn-epc-cost-filter');

                    console.log(wrapperId, 'filter:', btn.dataset.filter);
                });
            });
        }

        // init per card
        initFilterToggle('energy-filter');
        initFilterToggle('system-filter');
        initFilterToggle('system-availability-filter');
        initFilterToggle('system-period-hours-filter');
        initFilterToggle('System-Reliability-Insight-filter');
        initFilterToggle('load-track-filter');

    });
</script>


<script>
    function showEnergyTooltip(id) {
        document.getElementById(id).style.display = 'block';
    }

    function hideEnergyTooltip(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>


<?= $this->endSection(); ?>