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
        background-color: #1A1A1A !important; /* Warna gelap */
        border: 1px solid #333 !important;   /* Border halus */
        border-radius: 8px !important;
        padding: 10px !important;
    }
    
    /* Mengatur panah popover agar ikut berwarna gelap */
    .bs-popover-top .popover-arrow::after, .bs-popover-bottom .popover-arrow::after {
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
        color: #F6F8FA; /* Warna abu terang agar kontras */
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
        padding: 4px 12px;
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
        max-width: 1057px; /* Gunakan max-width agar responsif */
        width: 100%;
        margin: 1.75rem auto;
    }

    .modal-content-custom {
        min-height: 617px; /* Gunakan min-height agar konten tidak terpotong */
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
        height: 450px; /* Tinggi area grafik */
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
    .bs-popover-top > .popover-arrow::after {
        border-top-color: #1E201E !important;
    }
    
    .bs-popover-bottom > .popover-arrow::after {
        border-bottom-color: #1E201E !important;
    }
    
    .bs-popover-start > .popover-arrow::after {
        border-left-color: #1E201E !important;
    }
    
    .bs-popover-end > .popover-arrow::after {
        border-right-color: #1E201E !important;
    }
    
    /* Arrow Border */
    .bs-popover-top > .popover-arrow::before {
        border-top-color: #FFFFFF33 !important;
    }
    
    .bs-popover-bottom > .popover-arrow::before {
        border-bottom-color: #FFFFFF33 !important;
    }
    
    .bs-popover-start > .popover-arrow::before {
        border-left-color: #FFFFFF33 !important;
    }
    
    .bs-popover-end > .popover-arrow::before {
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

                if ($diffMinutes <= 30) {
                    if ($diffMinutes <= 1) {
                        $lastUpdateText = 'Just now';
                    } else {
                        $lastUpdateText = $diffMinutes . ' minutes ago';
                    }
                } else {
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

                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        <?= rupiah2($total_e) ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
                                    </span>
                                    <?php if (isset($compare_yesterday) && $compare_yesterday['status'] != 'neutral'): ?>
                                        <div class="d-flex align-items-center" style="margin-top: 8px;">
                                            <span style="font-size: 10px; font-weight: 400; color: <?= $compare_yesterday['status'] == 'up' ? '#009970' : '#D90000' ?>; display: inline-flex; align-items: center; gap: 4px;">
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
                                        <div class="d-flex align-items-center" style="margin-top: 8px;">
                                            <span style="font-size: 10px; font-weight: 400; color: #696969;">0% vs yesterday</span>
                                        </div>
                                    <?php endif; ?>
                                     <?php /*
                                    <div class="d-flex justify-content-between align-items-center" style="margin-top: 4px;">
                                        <span style="font-size: 11px; color: #8A8A8A; font-weight: 400; letter-spacing: 5%;">
                                            Plant Health
                                        </span>
                                    
                                        <?php
                                        $status = powerPlantMatrix(
                                            $PowerPlantHealth['eaf'],
                                            $PowerPlantHealth['reliability']
                                        );
                                        ?>
                                    
                                        <span class="badge-status-plant d-inline-flex align-items-center gap-1"
                                            style="background: <?= $status['color']; ?>33; color: #fff;">
                                            <?= esc($status['label']); ?>
                                            <span class="dot" style="background-color: <?= $status['color']; ?>;"></span>
                                        </span>
                                    </div>
                                    */ ?>
                                    
                                    <div class="d-flex justify-content-between align-items-center" style="margin-top: 4px;">
                                        <span style="font-size: 11px; color: #8A8A8A; font-weight: 400; letter-spacing: 5%;">
                                            Plant Health
                                        </span>
                                    
                                        <?php
                                        if (!empty($plantHealthToday)) {
                                    
                                            $score = (float) ($plantHealthToday['plant_health'] ?? 0);
                                    
                                            if ($score >= 90) {
                                                $status = [
                                                    'label' => 'Excellent',
                                                    'color' => '#27D07D',
                                                ];
                                            } elseif ($score >= 80) {
                                                $status = [
                                                    'label' => 'Good',
                                                    'color' => '#6BCF63',
                                                ];
                                            } elseif ($score >= 60) {
                                                $status = [
                                                    'label' => 'Moderate',
                                                    'color' => '#FFD600',
                                                ];
                                            } elseif ($score >= 40) {
                                                $status = [
                                                    'label' => 'Poor',
                                                    'color' => '#FF9F1C',
                                                ];
                                            } else {
                                                $status = [
                                                    'label' => 'Critical',
                                                    'color' => '#E63946',
                                                ];
                                            }
                                    
                                        } else {
                                    
                                            // fallback logic lama
                                            $status = powerPlantMatrix(
                                                $PowerPlantHealth['eaf'] ?? 0,
                                                $PowerPlantHealth['reliability'] ?? 0
                                            );
                                        }
                                        ?>
                                    
                                        <span class="badge-status-plant d-inline-flex align-items-center gap-1"
                                            style="background: <?= $status['color']; ?>33; color: #fff;">
                                    
                                            <?= esc($status['label']); ?>
                                    
                                            <span class="dot"
                                                style="background-color: <?= $status['color']; ?>;">
                                            </span>
                                        </span>
                                    </div>
                                    
                                    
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
                                        data-bs-content="Total energy delivered by <?= $project['nama_project'] ?> during the selected month , along with the percentage comparison against the defined monthly energy target."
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
                                            
                                            <div id="energyTooltipPPA" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:284px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">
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
                                        data-bs-content="Total energy delivered year-to-date by <?= $project['nama_project'] ?>, along with the percentage comparison against the defined annual energy target."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>
                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        <?= $accumulative_total_e ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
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
                        <img src="<?= base_url('public/img/overview/ic-energy-flow-diagram.svg') ?>"
                            alt="Energy Flow Diagram"
                            style="width: 570px; height: 404px;">
                    </div> -->
                    
                    <?php
                    $pvPowerFloat   = (float) ($totalActivePower ?? 0);
                    $gridPowerFloat = (float) ($gridPower ?? 0);
                    
                    
                    if ($project['category'] === 'IPP') {
                    
                        // Tambahkan PV ke grid untuk tampilan
                        $gridPowerFloat += $pvPowerFloat;
                    
                        // Jika hasilnya ada nilai, grid tidak error
                        if ($gridPowerFloat > 0) {
                            $gridHasError = false;
                        }
                    }
                    
                    ?>

                    <div class="flow-diagram" style="border-radius: 8px; padding: 18px;">
                        <svg viewBox="0 0 900 650" width="100%" height="400">
                            <defs>
                                <style>
                                    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

                                    /* Jalur statis (Garis tipis di belakang titik) */
                                    .flow-path-bg {
                                        fill: none;
                                        stroke: #333;
                                        stroke-width: 1.5;
                                    }

                                    .flow-path-error {
                                        fill: none;
                                        stroke: #ff3b3b;
                                        stroke-width: 1.5;
                                    }


                                    /* Garis bawah PV ke Grid (Statis tanpa animasi) */
                                    .static-line {
                                        fill: none;
                                        stroke: #333;
                                        stroke-width: 2;
                                    }

                                    /* Animasi Satu Titik (Single Dot) */
                                    .flow-dot {
                                        fill: #ffffff;
                                        filter: drop-shadow(0 0 5px #fff);
                                    }

                                    /* Jalur PV -> Load */
                                    .dot-pv-load {
                                        offset-path: path("M 220 460 L 450 150");
                                        animation: move-single-dot 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                                    }

                                    /* Jalur Grid -> Load */
                                    .dot-grid-load {
                                        offset-path: path("M 700 520 L 450 150");
                                        animation: move-single-dot 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                                    }
                                    
                                    /* Jalur PV -> Grid (khusus IPP) */
                                    .dot-pv-grid {
                                        offset-path: path("M 220 500 Q 460 630 700 550");
                                        animation: move-single-dot 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                                    }


                                    @keyframes move-single-dot {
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

                                    /* Styling Teks */
                                    .label {
                                        fill: #888;
                                        font-size: 14px;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .value {
                                        fill: #ffffff;
                                        font-size: 20px;
                                        font-weight: 600;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .unit {
                                        fill: #888;
                                        font-size: 14px;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .node-label {
                                        fill: #ffffff;
                                        font-size: 16px;
                                        font-weight: 500;
                                        font-family: 'Poppins', sans-serif;
                                    }

                                    .separator {
                                        stroke: #FFFFFF;
                                        fill: #FFFFFF;
                                        stroke-width: 1.5;
                                    }
                                </style>
                            </defs>
                            
                            <?php if ($project['category'] != 'IPP'): ?>
                                <!-- NORMAL (PV -> LOAD) -->
                                <path d="M 220 460 L 450 150" class="<?= $pvHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />
                            <?php else: ?>
                                <!-- IPP (PV -> GRID) -->
                                <path d="M 220 500 Q 460 630 700 550" class="<?= $pvHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />
                            <?php endif; ?>
                            
                            
                            <!-- Grid -> load -->
                            <!-- <path d="M 700 520 L 450 150" class="flow-path-bg" /> -->
                            <path d="M 700 520 L 450 150" class="<?= $gridHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />


                            <!-- pv -> grid -->
                            <path d="M 220 500 Q 460 630 700 550" class="<?= $pvHasError ? 'flow-path-error' : 'flow-path-bg' ?>" />

                            <!-- <circle r="5" class="flow-dot dot-pv-load" /> -->
                            <?php if (!$pvHasError): ?>

                                <?php if ($project['category'] == 'IPP'): ?>
                                    <!-- IPP animasi ke GRID -->
                                    <circle r="5" class="flow-dot dot-pv-grid" />
                                <?php else: ?>
                                    <!-- Normal animasi ke LOAD -->
                                    <circle r="5" class="flow-dot dot-pv-load" />
                                <?php endif; ?>

                            <?php endif; ?>
                            
                            
                            

                            <?php if (!$gridHasError): ?>
                                <circle r="5" class="flow-dot dot-grid-load" />
                            <?php endif; ?>
                            
                            
                            
                            
                            <?php
                            $powerText  = number_format($current_power, 2);
                            // $pvPowerFloat   = (float) ($pvPower ?? 0);
                            // $gridPowerFloat = (float) ($gridPower ?? 0);
                            
                            
                            // TOTAL CURRENT POWER (LOAD)
                            if ($project['category'] === 'IPP') {
                                $current_power_data = $gridPowerFloat; 
                            } else {
                                $current_power_data = $totalActivePower + $gridPowerFloat;
                            }


                            $charWidth  = 12;   // estimasi lebar 1 karakter (px)
                            $gap        = 6;    // jarak antar elemen
                            $unitX      = strlen($powerText) * $charWidth + $gap;
                            $sepX       = $unitX + 28;
                            $labelX     = $sepX + 10;
                            ?>

                            <g transform="translate(360, 30)">
                                <text x="0" y="0" class="value"><?= number_format($current_power_data, 2, ',', '.') ?></text>
                                <text x="<?= $unitX ?>" y="0" class="unit">kW</text>
                                <line x1="<?= $sepX ?>" y1="-18" x2="<?= $sepX ?>" y2="5" class="separator" />
                                <text x="<?= $labelX ?>" y="0" class="label">Current Power</text>
                            </g>
                            <image href="<?= base_url('public/icon/overview/ic-load.svg') ?>" x="375" y="50" width="150" height="150" />
                            <text x="360" y="130" text-anchor="end" class="node-label">Load</text>

                           
                            <?php
                            $pvText = number_format($totalActivePower, 2, ',', '.');
                            $charWidth = 12;
                            $basePadding = 6;

                            $sepX = strlen($pvText) * $charWidth + $basePadding + 24;
                            ?>
                            <g transform="translate(20, 380)">
                                <text x="0" y="0" class="value">
                                    <?= $pvText ?>
                                    <tspan dx="6" class="unit">kW</tspan>
                                </text>

                                <line x1="<?= $sepX ?>" y1="-18" x2="<?= $sepX ?>" y2="5" class="separator" />
                                <text x="<?= $sepX + 10 ?>" y="0" class="label">Output Power</text>
                            </g>


                            <?php if ($project['category'] != 'IPP' && $pvHasError): ?>
                                <g transform="translate(335, 300)">
                                    <circle r="18" fill="#ff3b3b" />
                                    <line x1="-8" y1="-8" x2="8" y2="8" stroke="#fff" stroke-width="3" />
                                    <line x1="-8" y1="8" x2="8" y2="-8" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>

                            <image href="<?= base_url('public/icon/overview/ic-pv.svg') ?>" x="120" y="390" width="160" height="160" />
                            <text x="298" y="520" text-anchor="middle" class="node-label">PV</text>

                            <?php if ($project['category'] == 'IPP' && $pvPowerFloat <= 0): ?>
                                <g transform="translate(420, 580)">
                                    <circle r="16" fill="#ff3b3b" />
                                    <line x1="-7" y1="-7" x2="7" y2="7" stroke="#fff" stroke-width="3" />
                                    <line x1="-7" y1="7" x2="7" y2="-7" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>

                            <?php if ($gridHasError): ?>
                                <g transform="translate(575, 335)">
                                    <circle r="16" fill="#ff3b3b" />
                                    <line x1="-7" y1="-7" x2="7" y2="7" stroke="#fff" stroke-width="3" />
                                    <line x1="-7" y1="7" x2="7" y2="-7" stroke="#fff" stroke-width="3" />
                                </g>
                            <?php endif; ?>


                            <?php
                            if ($project['category'] === 'IPP') {
                                $displayGridPower = formatDecimal($gridPowerFloat);
                            } else {
                                $displayGridPower = is_numeric($gridPower)
                                    ? number_format((float)$gridPower, 2, ',', '.')
                                    : '-';
                            }
                            
                            $charWidth = 12;
                            $gap = 6;
                            $unitX  = strlen($displayGridPower) * $charWidth + $gap;
                            $sepX   = $unitX + 28;
                            $labelX = $sepX + 10;
                            ?>
                            
                            <g transform="translate(600, 480)">
                                <text x="0" y="0" class="value"><?= $displayGridPower ?></text>
                            
                                <text x="<?= $unitX ?>" y="0" class="unit">kW</text>
                            
                                <line x1="<?= $sepX ?>" y1="-18" x2="<?= $sepX ?>" y2="5" class="separator" />
                            
                                <text x="<?= $labelX ?>" y="0" class="label">Current Power</text>
                            </g>
                            
                            <image href="<?= base_url('public/icon/overview/ic-grid.svg') ?>" x="660" y="500" width="160" height="160" />
                            <text x="820" y="648" text-anchor="middle" class="node-label">Grid</text>
                            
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
            <div class="card-custom" style="height: 305px;">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Energy Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-html="true"
                                data-bs-title="Energy Tracker"
                                data-bs-content="Comparison of energy production, potential, and target in <?= $project['nama_project'] ?>."
                                style="cursor:pointer;">
                        </div>

                        <!--<div class="d-flex">-->
                        <!--    <div id="energy-filter"-->
                        <!--        style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">-->
                        <!--        <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="daily">Daily</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="monthly">Monthly</button>-->
                        <!--        <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="d-flex">
                            <div id="energy-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">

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
                            <!--<img-->
                            <!--    id="energyDetailBtn"-->
                            <!--    src="<?= base_url('public/assets/icon/content/ic-detail.svg') ?>"-->
                            <!--    width="30"-->
                            <!--    height="30"-->
                            <!--    style="cursor:pointer;"-->
                            <!--    data-bs-toggle="modal"-->
                            <!--    data-bs-target="#detailModalenergy">-->
                            <img
                              id="energyDetailBtn"
                              src="<?= base_url('public/assets/icon/content/ic-detail.svg') ?>"
                              width="30"
                              height="30"
                              style="cursor:pointer;"
                              data-bs-toggle="modal">

                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="EnergyTrackerChart" width="566" height="190"></canvas>
                    </div>
                    <div id="energyLegend" class="custom-legend"></div>
                </div>
            </div>
            <div class="card-custom" style="height: 305px;">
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
                        </div>

                    </div>
                </div>
                <div class="col mt-3 d-flex justify-content-center">
                    <canvas id="SystemPerformanceInsightChart" width="566" height="190"></canvas>
                </div>
                <div id="systemPerformanceLegend" class="custom-legend"></div>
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
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemAvailabilityTrackerchart" width="568" height="246"></canvas>
                    </div>
                    <div id="SystemAvailabilityTrackerLegend" class="custom-legend"></div>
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

    <!-- line 4 -->
    <div class="col-12">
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
                    </div>

                </div>
                <div class="col mt-3 d-flex justify-content-center">
                    <canvas id="SystemReliabilityInsightchart" width="1190" height="246"></canvas>
                </div>
                <div id="ReliabilityLegend" class="custom-legend"></div>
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

            <div class="text-center" style="margin-bottom: 20px;">
                <h4 style="color: white; font-weight: 600; font-family: 'Poppins', sans-serif;">Daily Energy</h4>
            </div>

            <div style="position: relative; height: 380px; width: 100%;">
                <canvas id="EnergyTrackerChartdetail"></canvas>
            </div>

            <div id="energyLegenddetail" class="d-flex justify-content-center gap-4" style="margin-top: 25px; padding-bottom: 10px;"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="detailModalenergyMonthly" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-size-custom">
        <div class="modal-content modal-content-custom">
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                <h5 style="color: #fff; margin:0; font-family: 'Poppins', sans-serif;">Overview</h5>
                <button id="btnBackDetail" class="btn-back" data-bs-dismiss="modal">
                     <span style="color: white; font-size: 24px;">&times;</span>
                </button>
            </div>

            <div class="text-center" style="margin-bottom: 10px;">
                <h4 style="color: white; font-weight: 600; font-family: 'Poppins', sans-serif;">Monthly Energy</h4>
            </div>

            <div style="position: relative; height: 450px; width: 100%;">
                <canvas id="EnergyTrackerChartdetailMonthly"></canvas>
            </div>

            <div id="energyLegenddetailMonthly" class="d-flex justify-content-center gap-4" style="margin-top: 25px; padding-bottom: 10px;"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="detailModalenergyAnnual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-size-custom">
        <div class="modal-content modal-content-custom">
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                <h5 style="color: #fff; margin:0; font-family: 'Poppins', sans-serif;">Overview</h5>
                <button id="btnBackDetail" class="btn-back" data-bs-dismiss="modal">
                     <span style="color: white; font-size: 24px;">&times;</span>
                </button>
            </div>

            <div class="text-center" style="margin-bottom: 10px;">
                <h4 style="color: white; font-weight: 600; font-family: 'Poppins', sans-serif;">Annual Energy</h4>
            </div>

            <div style="position: relative; height: 450px; width: 100%;">
                <canvas id="EnergyTrackerChartdetailAnnual"></canvas>
            </div>

            <div id="energyLegenddetailAnnual" class="d-flex justify-content-center gap-4" style="margin-top: 25px; padding-bottom: 10px;"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="detailModalenergyRange" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-size-custom">
        <div class="modal-content modal-content-custom">
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                <h5 style="color: #fff; margin:0; font-family: 'Poppins', sans-serif;">Overview</h5>
                <button id="btnBackDetail" class="btn-back" data-bs-dismiss="modal">
                     <span style="color: white; font-size: 24px;">&times;</span>
                </button>
            </div>

            <div class="text-center" style="margin-bottom: 10px;">
                <h4 style="color: white; font-weight: 600; font-family: 'Poppins', sans-serif;">Energy <?= $fiscal_label ?></h4>
            </div>

            <div style="position: relative; height: 450px; width: 100%;">
                <canvas id="EnergyTrackerChartdetailRange"></canvas>
            </div>

            <div id="energyLegenddetailRange" class="d-flex justify-content-center gap-4" style="margin-top: 25px; padding-bottom: 10px;"></div>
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
    function formatDecimal(value) {
        if (isNaN(value) || value === null) return '0,00';

        // 2 angka di belakang koma + pakai koma
        return Number(value)
            .toFixed(2)
            .replace('.', ',');
    }
</script>


<script>
    function initFilterModal() {
        const modalEl = document.getElementById('filteroverview');
        if (!modalEl) return;

        // Query ulang setiap kali modal dibuka -> hindari stale reference
        const filterType   = modalEl.querySelector('#filterType');
        const filterByCol  = modalEl.querySelector('#filterByCol');
        const rightCol     = modalEl.querySelector('#rightCol');
        const filterInput  = modalEl.querySelector('#filterInput');

        const dailyInput   = modalEl.querySelector('#dailyInput');
        const monthlyInput = modalEl.querySelector('#monthlyInput');
        const yearlyInput  = modalEl.querySelector('#yearlyInput');
        const fiscalInput  = modalEl.querySelector('#fiscalInput');

        const dailyWrapper   = modalEl.querySelector('#dailyWrapper');
        const monthlyWrapper = modalEl.querySelector('#monthlyWrapper');
        const yearlyWrapper  = modalEl.querySelector('#yearlyWrapper');
        const fiscalWrapper  = modalEl.querySelector('#fiscalWrapper');

        const filterBadge = modalEl.querySelector('#filterBadge');
        const badgeText    = modalEl.querySelector('#badgeText');
        const removeBtn    = modalEl.querySelector('#removeFilter');

        const filterTypeInput  = modalEl.querySelector('#filter_type');
        const filterValueInput = modalEl.querySelector('#filter_value');
        const fiscalLabelInput = modalEl.querySelector('#fiscal_label');

        // Pakai onchange = (overwrite), bukan addEventListener (numpuk)
        filterType.onchange = function() {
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
        };

        if (dailyInput) {
            dailyInput.onchange = function() {
                if (this.value) renderBadge('daily', this.value, this.value);
            };
        }

        if (monthlyInput) {
            monthlyInput.onchange = function() {
                if (this.value) {
                    const [year, month] = this.value.split('-');
                    renderBadge('monthly', `${month}/${year}`, this.value);
                }
            };
        }

        if (yearlyInput) {
            yearlyInput.onchange = function() {
                if (this.value) renderBadge('yearly', this.value, this.value);
            };
        }

        if (fiscalInput) {
            fiscalInput.onchange = function() {
                if (this.value) {
                    const selected = this.options[this.selectedIndex];
                    const label = selected.dataset.label || selected.text;

                    renderBadge('fiscal_year', label, this.value);

                    if (fiscalLabelInput) {
                        fiscalLabelInput.value = label;
                    }
                }
            };
        }

        function renderBadge(type, label, value) {
            filterInput.classList.add('d-none');
            filterBadge.classList.remove('d-none');
            badgeText.textContent = label;
            filterTypeInput.value = type;
            filterValueInput.value = value;
        }

        if (removeBtn) {
            removeBtn.onclick = function() {
                resetAll(true);
            };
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
    }

    // Re-init setiap kali modal dibuka, bukan cuma sekali saat page load
    document.getElementById('filteroverview')
        ?.addEventListener('shown.bs.modal', initFilterModal);

    // Jalankan sekali juga di awal, untuk jaga-jaga kalau modal sudah open by default
    document.addEventListener('DOMContentLoaded', initFilterModal);
</script>

<!-- chart -->
<script>
    let selected = [];

    function toggleDropdown() {
        document.getElementById("dropdownOptions").classList.toggle("d-none");
    }

    function selectOption(checkbox) {
        const id = checkbox.value;
        const nama = checkbox.dataset.nama;

        if (checkbox.checked) {
            if (!selected.some(item => item.id === id)) {
                selected.push({
                    id,
                    nama
                });
            }
        } else {
            selected = selected.filter(item => item.id !== id);
        }
        renderBadges();
    }

    function renderBadges() {
        const container = document.getElementById("selectedOptions");
        container.innerHTML = '';

        selected.forEach(item => {
            const badge = document.createElement("span");
            badge.className = "badge bg-secondary d-flex align-items-center gap-1";
            badge.innerHTML = `${item.nama} <span style="cursor:pointer;">&times;</span>`;
            badge.querySelector("span").onclick = () => removeBadge(item.id);
            container.appendChild(badge);
        });

        // hidden input biar id_user tetep terkirim ke form
        document.getElementById("parameter").value = selected.map(item => item.id).join(",");
    }

    function removeBadge(id) {
        selected = selected.filter(item => item.id !== id);
        document.querySelector(`#dropdownOptions input[value="${id}"]`).checked = false;
        renderBadges();
    }
    document.addEventListener("DOMContentLoaded", function() {
        // ambil semua checkbox yang sudah dicentang saat load
        document.querySelectorAll('#dropdownOptions input[type="checkbox"]:checked').forEach(cb => {
            selected.push({
                id: cb.value,
                nama: cb.dataset.nama
            });
        });

        // render badge untuk data existing
        renderBadges();
    });
</script>



<!-- scrip chart & data -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<?php
$labelTarget = ($category != 'IPP') ? 'Energy Target' : 'Company Target';
$labelMinTarget = ($category != 'IPP') ? 'Min. Energy Target' : 'PPA Target';
?>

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
    // ===============================
    // SHADOW PLUGIN
    // ===============================
    const multiShadowPluginDetail = {
        id: 'multiShadowPluginDetail',
        beforeDatasetDraw(chart, args) {
            const dataset = chart.data.datasets[args.index];
            if (dataset.type !== 'line' && chart.config.type !== 'line') return;
            if (!dataset.shadowLayers) return;

            const ctx = chart.ctx;
            ctx.save();

            dataset.shadowLayers.forEach(layer => {
                ctx.save();
                ctx.shadowColor = layer.color;
                ctx.shadowBlur = layer.blur;
                ctx.shadowOffsetX = layer.offsetX || 0;
                ctx.shadowOffsetY = layer.offsetY || 0;
                chart.getDatasetMeta(args.index).dataset.draw(ctx);
                ctx.restore();
            });

            ctx.restore();
        }
    };

    // ===============================
    // UNIT LABEL PLUGIN
    // ===============================
    const unitLabelPluginDetail = {
        id: "unitLabelDetail",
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
            ctx.fillText("kWh", y.left, y.top - 10);
            ctx.restore();
        }
    };

    // ===============================
    // GLOBAL VARIABLES
    // ===============================
    let EnergyTrackerChartDetailInstance = null;
    let dailyChartData = null;

    // ===============================
    // RENDER FUNCTION
    // ===============================
    function renderDailyChartDetail(labels, delivered, potential) {

        const canvasDetail = document.getElementById('EnergyTrackerChartdetail');
        if (!canvasDetail) return;

        const ctxDetail = canvasDetail.getContext('2d');

        if (EnergyTrackerChartDetailInstance) {
            EnergyTrackerChartDetailInstance.destroy();
        }

        EnergyTrackerChartDetailInstance = new Chart(ctxDetail, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                        label: "Energy Delivered",
                        data: delivered,
                        borderColor: "#0057EB",
                        backgroundColor: context => {
                            const g = context.chart.ctx.createLinearGradient(0, 0, 0, 350);
                            g.addColorStop(0, "rgba(0,87,235,.35)");
                            g.addColorStop(1, "rgba(0,87,235,0)");
                            return g;
                        },
                        fill: true,
                        tension: 0.45,
                        borderWidth: 2,
                        pointRadius: 2,
                        pointBackgroundColor: "#fff",
                        pointBorderColor: "#0057EB",
                        shadowLayers: [{
                            color: '#0057EB',
                            blur: 15
                        }]
                    },
                    {
                        label: "Energy Potential",
                        data: potential,
                        borderColor: "#F95607",
                        backgroundColor: context => {
                            const g = context.chart.ctx.createLinearGradient(0, 0, 0, 350);
                            g.addColorStop(0, "rgba(249,86,7,.4)");
                            g.addColorStop(1, "rgba(249,86,7,0)");
                            return g;
                        },
                        fill: true,
                        tension: 0.45,
                        borderWidth: 2,
                        pointRadius: 2,
                        pointBackgroundColor: "#fff",
                        pointBorderColor: "#F95607",
                        shadowLayers: [{
                            color: '#F95607',
                            blur: 15
                        }]
                    }
                ]
            },
            plugins: [unitLabelPluginDetail, multiShadowPluginDetail],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    x: {
                        ticks: {
                            color: "#BFBFBF",
                            font: {
                                size: 11
                            },
                            maxTicksLimit: 10
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        ticks: {
                            color: "#BFBFBF",
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: "rgba(255,255,255,.15)",
                            borderDash: [5, 5]
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#101015',
                        borderColor: '#1D2129',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                let value = context.raw ?? 0;

                                value = Math.floor(value * 1000) / 1000;

                                return context.dataset.label + ': ' +
                                    value.toLocaleString('id-ID', {
                                        minimumFractionDigits: 3,
                                        maximumFractionDigits: 3
                                    }) + ' kWh';
                            }
                        }
                    }

                }
            }
        });

        createEnergyLegendDetail(EnergyTrackerChartDetailInstance);
    }

    // ===============================
    // CUSTOM LEGEND
    // ===============================
    function createEnergyLegendDetail(chart) {
        const container = document.getElementById("energyLegenddetail");
        if (!container) return;

        container.innerHTML = "";

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.style.display = "flex";
            item.style.alignItems = "center";
            item.style.gap = "10px";
            item.style.cursor = "pointer";

            item.innerHTML = `
                <div style="width:12px;height:12px;border-radius:3px;background:${ds.borderColor}"></div>
                <span style="color:#BFBFBF;font-size:13px;font-family:'Poppins'">${ds.label}</span>
            `;

            item.onclick = () => {
                const isVisible = chart.isDatasetVisible(i);
                chart.setDatasetVisibility(i, !isVisible);
                chart.update();
                item.style.opacity = isVisible ? "0.3" : "1";
            };

            container.appendChild(item);
        });
    }

    // ===============================
    // FETCH DATA (STORE ONLY) — sudah pakai fetchChartData
    // ===============================
    const urlDailydetail = "<?= base_url("site/Overview/getdatachartEnergyTrackerdetail/daily/$filter_value/$url_akses") ?>";

    fetchChartData(urlDailydetail).then(res => {
        if (!res) return; // fetch gagal total setelah retry, jangan timpa data lama
        dailyChartData = {
            labels: res.labels,
            delivered: res.energy_delivered,
            potential: res.energy_potential
        };
    });

    // ===============================
    // RENDER WHEN MODAL SHOWN
    // ===============================
    document.addEventListener('DOMContentLoaded', () => {

        const myModalDetail = document.getElementById('detailModalenergy');

        if (myModalDetail) {

            myModalDetail.addEventListener('shown.bs.modal', function() {

                if (!dailyChartData) return;

                renderDailyChartDetail(
                    dailyChartData.labels,
                    dailyChartData.delivered,
                    dailyChartData.potential
                );

                setTimeout(() => {
                    if (EnergyTrackerChartDetailInstance) {
                        EnergyTrackerChartDetailInstance.resize();
                    }
                }, 200);

            });

        }

    });
</script>



<script>
    function formatKwh(value) {
        if (value === null || value === undefined || value === '') return '0,00';
        let valueString = Number(value).toFixed(2);
        let parts = valueString.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return parts.join(',');
    }

    function getDisplayLabel(dsLabel) {
        if (dsLabel === "Min Delivered Energy") return "PPA Target";
        return dsLabel;
    }
    
    function isDailyPointVisible(value) {
        if (
            value === null ||
            value === undefined ||
            value === '' ||
            String(value).trim().toLowerCase() === 'null'
        ) {
            return false;
        }
    
        const numberValue = Number(value);
    
        return Number.isFinite(numberValue) && numberValue !== 0;
    }

    const tooltipOrder = {
        daily: ["Energy Delivered", "Energy Potential"],
        monthly: ["Energy Delivered", "Energy Potential", "Min Delivered Energy", "Company Target"],
        annual: ["Energy Delivered", "Energy Potential", "Energy Target"],
        range: ["Energy Delivered", "Energy Potential", "Energy Target"],
    };

    const rangeYearLabelPlugin = {
        id: 'rangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.rangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;
    
            const yearLabels = chart?.config?.options?.plugins?.rangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;
    
            const { ctx, chartArea } = chart;
            if (!chartArea) return;
    
            const firstYear = yearLabels[0]?.year || '';
            const lastYear  = yearLabels[yearLabels.length - 1]?.year || '';
    
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";
    
            // turunkan sedikit lagi
            const yPos = chartArea.bottom + 24;
    
            // geser ke luar area chart supaya tidak nabrak Jan / Dec
            const leftX  = chartArea.left - 4;
            const rightX = chartArea.right + 4;
    
            // kiri
            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);
    
            // kanan
            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);
    
            ctx.restore();
        }
    };

    function sortTooltipItems(items, filter) {
        const order = tooltipOrder[filter] || [];
        const rank = (label) => {
            const i = order.indexOf(label);
            return i === -1 ? 999 : i;
        };
        return [...items].sort((a, b) => rank(a.dataset.label) - rank(b.dataset.label));
    }

    function getLegendOrder(filter) {
        return tooltipOrder[filter] || [];
    }

    function sortLegendDatasets(chart, filter) {
        const order = getLegendOrder(filter);
        const rank = (label) => {
            const i = order.indexOf(label);
            return i === -1 ? 999 : i;
        };

        const items = chart.data.datasets.map((ds, idx) => ({
            ds,
            idx
        }));
        items.sort((a, b) => rank(a.ds.label) - rank(b.ds.label));
        return items;
    }

    const multiShadowPlugin = {
        id: 'multiShadowPlugin',
        beforeDatasetDraw(chart, args) {
            const dataset = chart.data.datasets[args.index];
            if (dataset.type !== 'line' || !dataset.shadowLayers) return;

            const ctx = chart.ctx;
            ctx.save();
            dataset.shadowLayers.forEach(layer => {
                ctx.save();
                ctx.shadowColor = layer.color;
                ctx.shadowBlur = layer.blur;
                ctx.shadowOffsetX = layer.offsetX || 0;
                ctx.shadowOffsetY = layer.offsetY || 0;
                chart.getDatasetMeta(args.index).dataset.draw(ctx);
                ctx.restore();
            });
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
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.fillText("kWh", y.left, y.top - 10);
            ctx.restore();
        }
    };

    const energyFilterData = {
        daily: {
            labels: [],
            datasets: [
                {
                    label: "Energy Delivered",
                    type: "line",
                    data: [],
                    borderColor: "#0057EB",
                    backgroundColor: ctx => {
                        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
                        g.addColorStop(0, "rgba(0,87,235,.35)");
                        g.addColorStop(1, "rgba(0,87,235,0)");
                        return g;
                    },
                    fill: true,
                    tension: .45,
                    borderWidth: 2,
        
                    // Dot hanya muncul jika nilai bukan null dan bukan 0
                    pointRadius: context => isDailyPointVisible(context.raw) ? 5 : 0,
                    pointHoverRadius: context => isDailyPointVisible(context.raw) ? 7 : 0,
                    pointHitRadius: context => isDailyPointVisible(context.raw) ? 5 : 0,
        
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#0057EB",
                    pointBorderWidth: 2
                },
                {
                    label: "Energy Potential",
                    type: "line",
                    data: [],
                    borderColor: "#F95607",
                    backgroundColor: ctx => {
                        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
                        g.addColorStop(0, "rgba(249,86,7,.4)");
                        g.addColorStop(1, "rgba(249,86,7,0)");
                        return g;
                    },
                    fill: true,
                    tension: .45,
                    borderWidth: 2,
        
                    // Dot hanya muncul jika nilai bukan null dan bukan 0
                    pointRadius: context => isDailyPointVisible(context.raw) ? 5 : 0,
                    pointHoverRadius: context => isDailyPointVisible(context.raw) ? 7 : 0,
                    pointHitRadius: context => isDailyPointVisible(context.raw) ? 5 : 0,
        
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#F95607",
                    pointBorderWidth: 2
                }
            ]
        },

        monthly: {
            labels: [],
            datasets: [{
                    label: "<?= $labelTarget ?>",
                    type: "line",
                    data: [],
                    borderColor: "#A05344",
                    borderWidth: 2,
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#A05344",
                    pointBorderWidth: 2,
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
                    data: [],
                    borderColor: "#1EFF00",
                    borderWidth: 2,
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#1EFF00",
                    pointBorderWidth: 2,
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
                },
                {
                    label: "Energy Delivered",
                    type: "bar",
                    data: [],
                    backgroundColor: "#064CC2"
                },
                {
                    label: "Energy Potential",
                    type: "bar",
                    data: [],
                    backgroundColor: "#CD4B0C"
                }
            ]
        },

        annual: {
            labels: [],
            datasets: [{
                    label: "<?= $labelTarget ?>",
                    type: "line",
                    data: [],
                    borderColor: "#FFD41D",
                    borderWidth: 2,
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2,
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
                },
                {
                    label: "Energy Delivered",
                    type: "bar",
                    data: [],
                    backgroundColor: "#064CC2"
                },
                {
                    label: "Energy Potential",
                    type: "bar",
                    data: [],
                    backgroundColor: "#CD4B0C"
                }
            ]
        },

        range: {
            labels: [],
            yearLabels: [],
            datasets: [{
                    label: "<?= $labelTarget ?>",
                    type: "line",
                    data: [],
                    borderColor: "#FFD41D",
                    borderWidth: 2,
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2,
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
                },
                {
                    label: "Energy Delivered",
                    type: "bar",
                    data: [],
                    backgroundColor: "#064CC2"
                },
                {
                    label: "Energy Potential",
                    type: "bar",
                    data: [],
                    backgroundColor: "#CD4B0C"
                }
            ]
        }



    };

    function indoNumberSmart(value) {
        if (value === null || value === undefined || value === '') return '0';

        const num = Number(value);
        if (isNaN(num)) return '0';

        const isInteger = Number.isInteger(num);

        return num.toLocaleString('id-ID', {
            minimumFractionDigits: isInteger ? 0 : 2,
            maximumFractionDigits: 2
        });
    }

    // =========================
    // DYNAMIC Y AXIS HELPER
    // =========================
    function getAllDatasetValues(filter) {
        const cfg = energyFilterData[filter];
        if (!cfg || !cfg.datasets) return [];

        let values = [];

        cfg.datasets.forEach(ds => {
            if (!Array.isArray(ds.data)) return;

            ds.data.forEach(v => {
                const num = Number(v);
                if (!isNaN(num) && isFinite(num)) {
                    values.push(num);
                }
            });
        });

        return values;
    }

    function niceNumber(range, round) {
        if (range <= 0) return 1;

        const exponent = Math.floor(Math.log10(range));
        const fraction = range / Math.pow(10, exponent);

        let niceFraction;

        if (round) {
            if (fraction < 1.5) niceFraction = 1;
            else if (fraction < 3) niceFraction = 2;
            else if (fraction < 7) niceFraction = 5;
            else niceFraction = 10;
        } else {
            if (fraction <= 1) niceFraction = 1;
            else if (fraction <= 2) niceFraction = 2;
            else if (fraction <= 5) niceFraction = 5;
            else niceFraction = 10;
        }

        return niceFraction * Math.pow(10, exponent);
    }

    function getDynamicYAxisConfig(filter) {
        const values = getAllDatasetValues(filter);

        if (!values.length) {
            return {
                min: 0,
                max: 100,
                stepSize: 20
            };
        }

        const maxValue = Math.max(...values);
        const minValue = Math.min(...values);

        // karena chart kamu kebanyakan kWh dan start dari 0
        const min = 0;

        // target jumlah garis/label biar rapih
        let targetTickCount = 6;

        // kalau range kecil, boleh agak rapat sedikit
        if (maxValue <= 100) targetTickCount = 5;
        else if (maxValue <= 1000) targetTickCount = 6;
        else targetTickCount = 7;

        const range = Math.max(maxValue - minValue, maxValue, 1);
        let stepSize = niceNumber(range / targetTickCount, true);

        // jaga supaya step tidak terlalu kecil
        if (stepSize <= 0) stepSize = 1;

        const max = Math.ceil(maxValue / stepSize) * stepSize;

        return {
            min: min,
            max: max,
            stepSize: stepSize
        };
    }

    function getEnergyChartOptions(filter) {
        const yAxis = getDynamicYAxisConfig(filter);

        return {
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
                        color: "#BFBFBF"
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    min: yAxis.min,
                    max: yAxis.max,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: yAxis.stepSize,
                        callback: function(value) {
                            return indoNumberSmart(value);
                        }
                    },
                    grid: {
                        color: "rgba(255,255,255,.15)",
                        borderDash: [5, 5]
                    }
                }
            },
            plugins: {
                __energyFilter: filter,
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    itemSort: function(a, b) {
                        const order = tooltipOrder[filter] || [];
                        const idx = (label) => {
                            const i = order.indexOf(label);
                            return i === -1 ? 999 : i;
                        };
                        return idx(a.dataset.label) - idx(b.dataset.label);
                    },
                    usePointStyle: true,
                    callbacks: {
                        labelPointStyle: function(context) {
                            return {
                                pointStyle: 'circle',
                                rotation: 0
                            };
                        },
                        labelColor: function(context) {
                            const ds = context.dataset;
                            const finalColor = (ds.type === 'bar') ? ds.backgroundColor : ds.borderColor;

                            return {
                                borderColor: finalColor,
                                backgroundColor: finalColor,
                                borderWidth: 0
                            };
                        },
                        label: function(context) {
                            const showLabel = getDisplayLabel(context.dataset.label);
                            return `${showLabel}: ${formatKwh(context.raw)} kWh`;
                        }
                    }
                },
                rangeYearLabelPlugin: {
                    filterType: filter,
                    yearLabels: (energyFilterData[filter] && energyFilterData[filter].yearLabels) ?
                        energyFilterData[filter].yearLabels : []
                }
            }
        };
    }



    function createEnergyLegendOrdered(chart, containerId, filter) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = "";
        container.classList.add("custom-legend-container");

        const ordered = sortLegendDatasets(chart, filter);

        ordered.forEach(({
            ds,
            idx
        }) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            const color = ds.type === 'line' ? (ds.borderColor || ds.backgroundColor) : ds.backgroundColor;

            item.innerHTML = `
                <div class="custom-legend-color" style="background:${color}"></div>
                <span class="custom-legend-label">${getDisplayLabel(ds.label)}</span>
            `;

            item.onclick = () => {
                const visible = chart.isDatasetVisible(idx);
                chart.setDatasetVisibility(idx, !visible);
                chart.update();
                item.classList.toggle("hidden", visible);
            };

            container.appendChild(item);
        });
    }
    
    
    function renderEnergyChartWhenReady(filter) {
        if (energyDataLoaded[filter]) {
            renderEnergyChart(filter);
            return;
        }

        if (energyDataPromise[filter]) {
            energyDataPromise[filter].then(() => {
                renderEnergyChart(filter);
            });
        }
    }

    let EnergyTrackerChart = null;
    
    const energyDataLoaded = {
        daily: false,
        monthly: false,
        annual: false,
        range: false
    };

    const energyDataPromise = {
        daily: null,
        monthly: null,
        annual: null,
        range: null
    };

    function renderEnergyChart(filter) {
        const canvas = document.getElementById("EnergyTrackerChart");
        const cfg = energyFilterData[filter];
        if (!canvas || !cfg) return;

        if (EnergyTrackerChart) EnergyTrackerChart.destroy();

        EnergyTrackerChart = new Chart(canvas, {
            type: "line",
            data: {
                labels: cfg.labels,
                datasets: cfg.datasets
            },
            plugins: [unitLabelPlugin, multiShadowPlugin, rangeYearLabelPlugin],
            options: getEnergyChartOptions(filter)
        });

        createEnergyLegendOrdered(EnergyTrackerChart, "energyLegend", filter);
    }

    // =========================
    // FETCH DATA — sudah pakai fetchChartData (retry otomatis)
    // =========================
    const urlDaily = "<?= base_url("site/Overview/getdatachartEnergyTracker/daily/$filter_value/$url_akses/$id_cluster") ?>";
    energyDataPromise.daily = fetchChartData(urlDaily).then(res => {
        if (!res) return; // gagal total setelah retry, jangan timpa chart yang sudah ada
        energyFilterData.daily.labels = (res.labels || []).map(v => v.toString());
        energyFilterData.daily.datasets[0].data = res.energy_delivered || [];
        energyFilterData.daily.datasets[1].data = res.energy_potential || [];
        energyDataLoaded.daily = true;

        const filterStatus = "<?= $filter_active ?>";
        if (filterStatus === 'daily' || filterStatus === '') renderEnergyChart('daily');
    });

    const urlMonthly = "<?= base_url("site/Overview/getdatachartEnergyTracker/monthly/$filter_value/$url_akses/$id_cluster") ?>";
    energyDataPromise.monthly = fetchChartData(urlMonthly).then(res => {
        if (!res) return;
        energyFilterData.monthly.labels = (res.labels || []).map(v => v.toString());
        energyFilterData.monthly.datasets[0].data = res.company_target || [];
        energyFilterData.monthly.datasets[1].data = res.min_delivered_energy || [];
        energyFilterData.monthly.datasets[2].data = res.energy_delivered || [];
        energyFilterData.monthly.datasets[3].data = res.energy_potential || [];
        energyDataLoaded.monthly = true;

        if ("<?= $filter_active ?>" === 'monthly') renderEnergyChart('monthly');
    });

    const urlAnnual = "<?= base_url("site/Overview/getdatachartEnergyTracker/yearly/$filter_value/$url_akses/$id_cluster") ?>";
    energyDataPromise.annual = fetchChartData(urlAnnual).then(res => {
        if (!res) return;
        energyFilterData.annual.labels = res.labels || [];
        energyFilterData.annual.datasets[0].data = res.production_energy || [];
        energyFilterData.annual.datasets[1].data = res.energy_delivered || [];
        energyFilterData.annual.datasets[2].data = res.energy_potential || [];
        energyDataLoaded.annual = true;

        if ("<?= $filter_active ?>" === 'yearly') renderEnergyChart('annual');
    });

    const urlRange = "<?= base_url("site/Overview/getdatachartEnergyTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";
    energyDataPromise.range = fetchChartData(urlRange).then(res => {
        if (!res) return;
        energyFilterData.range.labels = res.labels || [];
        energyFilterData.range.yearLabels = res.year_labels || [];
        energyFilterData.range.datasets[0].data = res.production_energy || [];
        energyFilterData.range.datasets[1].data = res.energy_delivered || [];
        energyFilterData.range.datasets[2].data = res.energy_potential || [];
        energyDataLoaded.range = true;

        if ("<?= $filter_active ?>" === 'fiscal_year') renderEnergyChart('range');
    });

    document.addEventListener('DOMContentLoaded', () => {
        const filterActiveFromPHP = "<?= $filter_active ?? '' ?>";
        const energyFilter = document.getElementById('energy-filter');
        const detailBtn = document.getElementById('energyDetailBtn');

        let currentEnergyFilter =
            (filterActiveFromPHP === 'yearly') ? 'annual' :
            (filterActiveFromPHP === 'fiscal_year') ? 'range' :
            (filterActiveFromPHP || 'daily');

        const modalMap = {
            daily: '#detailModalenergy',
            monthly: '#detailModalenergyMonthly',
            annual: '#detailModalenergyAnnual',
            range: '#detailModalenergyRange'
        };

        function setDetailModalTarget(filter) {
            if (!detailBtn) return;
            detailBtn.setAttribute('data-bs-toggle', 'modal');
            detailBtn.setAttribute('data-bs-target', modalMap[filter] || modalMap.daily);
        }

        setDetailModalTarget(currentEnergyFilter);

        if (energyFilter) {
            energyFilter.querySelectorAll('.btn-epc-cost-filter').forEach(btn => {
                btn.addEventListener('click', () => {
                    energyFilter.querySelectorAll('.btn-epc-cost-filter')
                        .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));

                    const selectedFilter = btn.dataset.filter;
                    btn.classList.add('active-btn-epc-cost-filter');

                    currentEnergyFilter = selectedFilter;
                    setDetailModalTarget(currentEnergyFilter);
                    renderEnergyChartWhenReady(currentEnergyFilter);
                });
            });
        }

        // renderEnergyChartWhenReady sudah menunggu promise (energyDataPromise[filter])
        // sampai fetch benar-benar selesai sebelum render, jadi setTimeout paksa tidak diperlukan lagi
        if (filterActiveFromPHP && filterActiveFromPHP !== '') {
            const targetFilter =
                filterActiveFromPHP === 'yearly' ? 'annual' :
                filterActiveFromPHP === 'fiscal_year' ? 'range' :
                filterActiveFromPHP;

            currentEnergyFilter = targetFilter;
            setDetailModalTarget(currentEnergyFilter);
            renderEnergyChartWhenReady(currentEnergyFilter);
        } else {
            currentEnergyFilter = 'daily';
            setDetailModalTarget(currentEnergyFilter);
            renderEnergyChartWhenReady('daily');
        }
    });

    let EnergyTrackerChartModalMonthly = null;
    let EnergyTrackerChartModalAnnual = null;
    let EnergyTrackerChartModalRange = null;

    function renderEnergyChartModal(filter, canvasId, legendId, which) {
        const canvas = document.getElementById(canvasId);
        const cfg = energyFilterData[filter];
        if (!canvas || !cfg) return;
    
        if (which === 'monthly' && EnergyTrackerChartModalMonthly) {
            EnergyTrackerChartModalMonthly.destroy();
            EnergyTrackerChartModalMonthly = null;
        }
        if (which === 'annual' && EnergyTrackerChartModalAnnual) {
            EnergyTrackerChartModalAnnual.destroy();
            EnergyTrackerChartModalAnnual = null;
        }
        if (which === 'range' && EnergyTrackerChartModalRange) {
            EnergyTrackerChartModalRange.destroy();
            EnergyTrackerChartModalRange = null;
        }
    
        const inst = new Chart(canvas, {
            type: "line",
            data: {
                labels: cfg.labels,
                datasets: cfg.datasets
            },
            plugins: [unitLabelPlugin, multiShadowPlugin, rangeYearLabelPlugin],
            options: getEnergyChartOptions(filter)
        });
    
        createEnergyLegendOrdered(inst, legendId, filter);
    
        if (which === 'monthly') EnergyTrackerChartModalMonthly = inst;
        if (which === 'annual') EnergyTrackerChartModalAnnual = inst;
        if (which === 'range') EnergyTrackerChartModalRange = inst;
    }    

    document.addEventListener('DOMContentLoaded', () => {
        const modalMonthly = document.getElementById('detailModalenergyMonthly');
        if (modalMonthly) {
            modalMonthly.addEventListener('shown.bs.modal', () => {
                renderEnergyChartModal(
                    'monthly',
                    'EnergyTrackerChartdetailMonthly',
                    'energyLegenddetailMonthly',
                    'monthly'
                );
            });
        }
    
        const modalAnnual = document.getElementById('detailModalenergyAnnual');
        if (modalAnnual) {
            modalAnnual.addEventListener('shown.bs.modal', () => {
                renderEnergyChartModal(
                    'annual',
                    'EnergyTrackerChartdetailAnnual',
                    'energyLegenddetailAnnual',
                    'annual'
                );
            });
        }
    
        const modalRange = document.getElementById('detailModalenergyRange');
        if (modalRange) {
            modalRange.addEventListener('shown.bs.modal', () => {
                renderEnergyChartModal(
                    'range',
                    'EnergyTrackerChartdetailRange',
                    'energyLegenddetailRange',
                    'range'
                );
            });
        }
    });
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
            datasets: [
                {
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
    
            const { ctx, chartArea } = chart;
            if (!chartArea) return;
    
            const firstYear = yearLabels[0]?.year || '';
            const lastYear  = yearLabels[yearLabels.length - 1]?.year || '';
    
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";
    
            // naikin posisi biar tidak ketutup
            const yPos = chartArea.bottom + 24;
    
            const leftX  = chartArea.left - 8;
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
                        yearLabels: (performanceFilterData[filter] && performanceFilterData[filter].yearLabels)
                            ? performanceFilterData[filter].yearLabels
                            : []
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        usePointStyle: true, // Membuat ikon di tooltip jadi bulat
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

    /* =====================
       FETCH DATA — sudah pakai fetchChartData (retry otomatis)
    ===================== */
    const urlPerformanceMonthly =
        "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/monthly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlPerformanceMonthly).then(res => {
        if (!res) return; // gagal total setelah retry, jangan timpa chart yang sudah ada
        performanceFilterData.monthly.labels = res.labels.map(v => v.toString());
        performanceFilterData.monthly.datasets[0].data = res.target_pr;
        performanceFilterData.monthly.datasets[1].data = res.actual_pr;

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'monthly' || filterPHP === 'daily' || filterPHP === '') {
            renderSystemPerformanceInsightChart('monthly');
        }
    });

    const urlPerformanceAnnual =
        "<?= base_url("site/Overview/getdatachartSystemPerformanceInsight/yearly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlPerformanceAnnual).then(res => {
        if (!res) return;
        performanceFilterData.annual.labels = res.labels;
        performanceFilterData.annual.datasets[0].data = res.target_pr;
        performanceFilterData.annual.datasets[1].data = res.actual_pr;

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'yearly' || filterPHP === 'annual') {
            renderSystemPerformanceInsightChart('annual');
        }
    });

    const urlPerformanceRange =
        "<?= base_url("site/Overview/getdatachartSystemPerformanceInsightRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    fetchChartData(urlPerformanceRange).then(res => {
        if (!res) return;
        performanceFilterData.range.labels = res.labels || [];
        performanceFilterData.range.yearLabels = res.year_labels || [];
        performanceFilterData.range.datasets[0].data = res.target_pr || [];
        performanceFilterData.range.datasets[1].data = res.actual_pr || [];

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'fiscal_year') {
            renderSystemPerformanceInsightChart('range');
        }
    });

    /* =====================
       FILTER BUTTON & INIT
       (setTimeout paksa render dihapus — render sudah otomatis
       dipanggil di dalam masing-masing fetchChartData(...).then(...) di atas
       sesuai targetFilter yang cocok dengan filter_active dari PHP)
    ===================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterFromPHP = "<?= $filter_active ?? '' ?>";
        const filterWrapper = document.getElementById('system-filter');

        // LOGIKA KLIK MANUAL
        if (filterWrapper) {
            const buttons = filterWrapper.querySelectorAll('.btn-epc-cost-filter');
            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    renderSystemPerformanceInsightChart(this.dataset.filter);
                });
            });
        }

        // Sinkronkan tombol aktif sesuai filter dari PHP (tanpa perlu render ulang di sini)
        let targetFilter = 'monthly';
        if (filterFromPHP === 'yearly' || filterFromPHP === 'annual') {
            targetFilter = 'annual';
        } else if (filterFromPHP === 'fiscal_year') {
            targetFilter = 'range';
        }

        const activeBtn = document.querySelector(`#system-filter .btn-epc-cost-filter[data-filter="${targetFilter}"]`);
        if (activeBtn && filterWrapper) {
            filterWrapper.querySelectorAll('.btn-epc-cost-filter')
                .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            activeBtn.classList.add('active-btn-epc-cost-filter');
        }
    });

    /* =====================
       INIT (skeleton kosong dulu, langsung di-replace begitu
       fetchChartData di atas selesai dan sesuai filter aktif)
    ===================== */
    renderSystemPerformanceInsightChart('monthly');
</script>




<script>
    const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    
    // Label bulan versi Inggris SESUAI yang dikirim backend (Jan..Dec), 
    // beda dengan array `months` display yang pakai "Mei"
    const monthAbbrEN = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    
    function getCurrentYearMonth() {
        const now = new Date();
        return { year: now.getFullYear(), month: now.getMonth() + 1 }; // month: 1-12
    }
    
    // Set index yang bulannya "belum aktif" (di masa depan) jadi null
    // di semua array data yang dikasih, tanpa mengubah index/label lain
    function nullifyFutureRangeData(labels, yearLabels, dataArrays) {
        if (!Array.isArray(yearLabels) || !yearLabels.length) return;
        const { year: curYear, month: curMonth } = getCurrentYearMonth();
    
        labels.forEach((lbl, idx) => {
            const yearInfo = yearLabels.find(yl => idx >= yl.startIndex && idx <= yl.endIndex);
            if (!yearInfo) return;
    
            const y = parseInt(yearInfo.year, 10);
            const m = monthAbbrEN.indexOf(lbl) + 1; // 0 kalau label tidak match
            if (!m) return;
    
            const isFuture = (y > curYear) || (y === curYear && m > curMonth);
            if (isFuture) {
                dataArrays.forEach(arr => {
                    if (Array.isArray(arr) && idx < arr.length) arr[idx] = null;
                });
            }
        });
    }

    /* ==========================================
       1. DATA & FILTER CONFIG (System Period Hours)
       ========================================== */
    const SystemPeriodHoursDatafilters = {
        monthly: {
            labels: [],
            datasets: [
                { label: "SH",  data: [], backgroundColor: "#F2E713", stack: 'stack1', borderRadius: 2 },
                { label: "UAH", data: [], backgroundColor: "#DD4B0C", stack: 'stack1', borderRadius: 2 },
                { label: "RSH", data: [], backgroundColor: "#A12424", stack: 'stack1', borderRadius: 2 }
            ]
        },
        annual: {
            labels: months,
            datasets: [
                { label: "SH",  data: [], backgroundColor: "#F2E713", stack: 'stack1', borderRadius: 2 },
                { label: "UAH", data: [], backgroundColor: "#DD4B0C", stack: 'stack1', borderRadius: 2 },
                { label: "RSH", data: [], backgroundColor: "#A12424", stack: 'stack1', borderRadius: 2 }
            ]
        },
        range: {
            labels: [],
            yearLabels: [],
            datasets: [
                { label: "SH",  data: [], backgroundColor: "#F2E713", stack: 'stack1', borderRadius: 2 },
                { label: "UAH", data: [], backgroundColor: "#DD4B0C", stack: 'stack1', borderRadius: 2 },
                { label: "RSH", data: [], backgroundColor: "#A12424", stack: 'stack1', borderRadius: 2 }
            ]
        }
    };

    /* ==========================================
       2. DATA & FILTER CONFIG (System Availability)
       ========================================== */
    const SystemAvailabilityTrackerDatafilters = {
        monthly: {
            labels: [],
            datasets: [
                { label: "EAF", data: [], backgroundColor: "#00CBF5", stack: 'stack1', borderRadius: 2 },
                { label: "EFOR", data: [], backgroundColor: "#E62727", stack: 'stack1', borderRadius: 2 }
            ]
        },
        annual: {
            labels: [],
            datasets: [
                { label: "EAF", data: [], backgroundColor: "#00CBF5", stack: 'stack1', borderRadius: 2 },
                { label: "EFOR", data: [], backgroundColor: "#E62727", stack: 'stack1', borderRadius: 2 }
            ]
        },
        range: {
            labels: [],
            yearLabels: [],
            datasets: [
                { label: "EAF", data: [], backgroundColor: "#00CBF5", stack: 'stack1', borderRadius: 2 },
                { label: "EFOR", data: [], backgroundColor: "#E62727", stack: 'stack1', borderRadius: 2 }
            ]
        }
    };
    
    
    const availabilityRangeYearLabelPlugin = {
        id: 'availabilityRangeYearLabelPlugin',
        afterDraw(chart) {
            const filter = chart?.config?.options?.plugins?.availabilityRangeYearLabelPlugin?.filterType;
            if (filter !== 'range') return;
    
            const yearLabels = chart?.config?.options?.plugins?.availabilityRangeYearLabelPlugin?.yearLabels || [];
            if (!yearLabels.length) return;
    
            const { ctx, chartArea } = chart;
            if (!chartArea) return;
    
            const firstYear = yearLabels[0]?.year || '';
            const lastYear  = yearLabels[yearLabels.length - 1]?.year || '';
    
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";
    
            const yPos = chartArea.bottom + 24;
            const leftX  = chartArea.left - 1;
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
    
            const { ctx, chartArea } = chart;
            if (!chartArea) return;
    
            const firstYear = yearLabels[0]?.year || '';
            const lastYear  = yearLabels[yearLabels.length - 1]?.year || '';
    
            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";
    
            const yPos = chartArea.bottom + 24;
            const leftX  = chartArea.left - 1;
            const rightX = chartArea.right + 1;
    
            ctx.textAlign = "left";
            ctx.fillText(firstYear, leftX, yPos);
    
            ctx.textAlign = "right";
            ctx.fillText(lastYear, rightX, yPos);
    
            ctx.restore();
        }
    };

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
            ctx.fillText("hours", y.left, y.top - 15);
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

    /* =====================
       RENDER FUNCTIONS
    ===================== */
    let periodChartInstance = null;
    let availabilityChartInstance = null;
    let systemPeriodHoursRawFilter = {
        monthly: { SH: [], UAH: [], RSH: [] },
        annual:  { SH: [], UAH: [], RSH: [] },
        range:   { SH: [], UAH: [], RSH: [] }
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
                        top: 35,
                        bottom: 8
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
    
                                const percentTxt = (percentValue === null || percentValue === undefined || isNaN(percentValue))
                                    ? '0,00'
                                    : Number(percentValue).toFixed(2).replace('.', ',');
    
                                let hours = 0;
    
                                if (datasetLabel === 'SH') {
                                    hours = systemPeriodHoursRawFilter[filter].SH[idx] ?? 0;
                                } else if (datasetLabel === 'UAH') {
                                    hours = systemPeriodHoursRawFilter[filter].UAH[idx] ?? 0;
                                } else if (datasetLabel === 'RSH') {
                                    hours = systemPeriodHoursRawFilter[filter].RSH[idx] ?? 0;
                                }
    
                                const hoursTxt = (hours === null || hours === undefined || isNaN(hours))
                                    ? '0,00'
                                    : Number(hours).toFixed(2).replace('.', ',');
    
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
                        top: 35,
                        bottom: 8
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
                                const formatted = (value === null || value === undefined || isNaN(value))
                                    ? '0,00'
                                    : Number(value).toFixed(2).replace('.', ',');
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

    /* =====================
       FETCH DATA — sudah pakai fetchChartData (retry otomatis)
    ===================== */
    const urlAvailabilityMonthly =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTracker/monthly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlAvailabilityMonthly).then(res => {
        if (!res) return;

        // LABEL (01–31)
        SystemAvailabilityTrackerDatafilters.monthly.labels = res.labels;

        // DATASET
        SystemAvailabilityTrackerDatafilters.monthly.datasets[0].data = res.eaf;
        SystemAvailabilityTrackerDatafilters.monthly.datasets[1].data = res.efor;

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'monthly' || filterPHP === 'daily' || filterPHP === '') {
            renderAvailabilityChart('monthly');
        }
    });

    const urlAvailabilityAnnual =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTracker/yearly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlAvailabilityAnnual).then(res => {
        if (!res) return;
        SystemAvailabilityTrackerDatafilters.annual.labels = res.labels;
        SystemAvailabilityTrackerDatafilters.annual.datasets[0].data = res.eaf;
        SystemAvailabilityTrackerDatafilters.annual.datasets[1].data = res.efor;

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'yearly' || filterPHP === 'annual') {
            renderAvailabilityChart('annual');
        }
    });

    const urlAvailabilityRange =
        "<?= base_url("site/Overview/getdatachartSystemAvailabilityTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    // fetchChartData(urlAvailabilityRange).then(res => {
    //     if (!res) return;
    //     SystemAvailabilityTrackerDatafilters.range.labels = res.labels || [];
    //     SystemAvailabilityTrackerDatafilters.range.yearLabels = res.year_labels || [];
    //     SystemAvailabilityTrackerDatafilters.range.datasets[0].data = res.eaf || [];
    //     SystemAvailabilityTrackerDatafilters.range.datasets[1].data = res.efor || [];

    //     if ("<?= $filter_active ?>" === 'fiscal_year') {
    //         renderAvailabilityChart('range');
    //     }
    // });
    
    fetchChartData(urlAvailabilityRange).then(res => {
        if (!res) return;
        SystemAvailabilityTrackerDatafilters.range.labels = res.labels || [];
        SystemAvailabilityTrackerDatafilters.range.yearLabels = res.year_labels || [];
        SystemAvailabilityTrackerDatafilters.range.datasets[0].data = res.eaf || [];
        SystemAvailabilityTrackerDatafilters.range.datasets[1].data = res.efor || [];
    
        // >>> tambahan
        nullifyFutureRangeData(
            SystemAvailabilityTrackerDatafilters.range.labels,
            SystemAvailabilityTrackerDatafilters.range.yearLabels,
            [
                SystemAvailabilityTrackerDatafilters.range.datasets[0].data,
                SystemAvailabilityTrackerDatafilters.range.datasets[1].data
            ]
        );
        // <<< tambahan
    
        if ("<?= $filter_active ?>" === 'fiscal_year') {
            renderAvailabilityChart('range');
        }
    });



    const urlPeriodHoursMonthly =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTracker/monthly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlPeriodHoursMonthly).then(res => {
        if (!res) return;
        systemPeriodHoursRawFilter.monthly.SH  = res.SH ?? [];
        systemPeriodHoursRawFilter.monthly.UAH = res.UAH ?? [];
        systemPeriodHoursRawFilter.monthly.RSH = res.RSH ?? [];

        SystemPeriodHoursDatafilters.monthly.labels = res.labels ?? [];
        SystemPeriodHoursDatafilters.monthly.datasets[0].data = res.SH_percent ?? [];
        SystemPeriodHoursDatafilters.monthly.datasets[1].data = res.UAH_percent ?? [];
        SystemPeriodHoursDatafilters.monthly.datasets[2].data = res.RSH_percent ?? [];

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'monthly' || filterPHP === 'daily' || filterPHP === '') {
            renderPeriodChart('monthly');
        }
    });

    const urlPeriodHoursAnnual =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTracker/yearly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlPeriodHoursAnnual).then(res => {
        if (!res) return;
        systemPeriodHoursRawFilter.annual.SH  = res.SH ?? [];
        systemPeriodHoursRawFilter.annual.UAH = res.UAH ?? [];
        systemPeriodHoursRawFilter.annual.RSH = res.RSH ?? [];

        SystemPeriodHoursDatafilters.annual.labels = res.labels ?? [];
        SystemPeriodHoursDatafilters.annual.datasets[0].data = res.SH_percent ?? [];
        SystemPeriodHoursDatafilters.annual.datasets[1].data = res.UAH_percent ?? [];
        SystemPeriodHoursDatafilters.annual.datasets[2].data = res.RSH_percent ?? [];

        const filterPHP = "<?= $filter_active ?>";
        if (filterPHP === 'yearly' || filterPHP === 'annual') {
            renderPeriodChart('annual');
        }
    });

    const urlPeriodHoursRange =
        "<?= base_url("site/Overview/getdatachartSystemPeriodHoursTrackerRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    // fetchChartData(urlPeriodHoursRange).then(res => {
    //     if (!res) return;
    //     systemPeriodHoursRawFilter.range.SH  = res.SH ?? [];
    //     systemPeriodHoursRawFilter.range.UAH = res.UAH ?? [];
    //     systemPeriodHoursRawFilter.range.RSH = res.RSH ?? [];

    //     SystemPeriodHoursDatafilters.range.labels = res.labels ?? [];
    //     SystemPeriodHoursDatafilters.range.yearLabels = res.year_labels || [];
    //     SystemPeriodHoursDatafilters.range.datasets[0].data = res.SH_percent ?? [];
    //     SystemPeriodHoursDatafilters.range.datasets[1].data = res.UAH_percent ?? [];
    //     SystemPeriodHoursDatafilters.range.datasets[2].data = res.RSH_percent ?? [];

    //     if ("<?= $filter_active ?>" === 'fiscal_year') {
    //         renderPeriodChart('range');
    //     }
    // });
    
    fetchChartData(urlPeriodHoursRange).then(res => {
        if (!res) return;
        systemPeriodHoursRawFilter.range.SH  = res.SH ?? [];
        systemPeriodHoursRawFilter.range.UAH = res.UAH ?? [];
        systemPeriodHoursRawFilter.range.RSH = res.RSH ?? [];
    
        SystemPeriodHoursDatafilters.range.labels = res.labels ?? [];
        SystemPeriodHoursDatafilters.range.yearLabels = res.year_labels || [];
        SystemPeriodHoursDatafilters.range.datasets[0].data = res.SH_percent ?? [];
        SystemPeriodHoursDatafilters.range.datasets[1].data = res.UAH_percent ?? [];
        SystemPeriodHoursDatafilters.range.datasets[2].data = res.RSH_percent ?? [];
    
        // >>> tambahan
        nullifyFutureRangeData(
            SystemPeriodHoursDatafilters.range.labels,
            SystemPeriodHoursDatafilters.range.yearLabels,
            [
                SystemPeriodHoursDatafilters.range.datasets[0].data,
                SystemPeriodHoursDatafilters.range.datasets[1].data,
                SystemPeriodHoursDatafilters.range.datasets[2].data,
                systemPeriodHoursRawFilter.range.SH,
                systemPeriodHoursRawFilter.range.UAH,
                systemPeriodHoursRawFilter.range.RSH
            ]
        );
        // <<< tambahan
    
        if ("<?= $filter_active ?>" === 'fiscal_year') {
            renderPeriodChart('range');
        }
    });

    /* =====================
       FILTER EVENT LISTENERS
       (setTimeout paksa render dihapus — render sudah otomatis
       dipanggil di dalam masing-masing fetchChartData(...).then(...) di atas
       sesuai filter yang cocok dengan filter_active dari PHP)
    ===================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterFromPHP = "<?= $filter_active ?? '' ?>";

        // 1. LOGIKA UNTUK SYSTEM AVAILABILITY
        const availabilityWrapper = document.getElementById('system-availability-filter');
        if (availabilityWrapper) {
            const btns = availabilityWrapper.querySelectorAll('.btn-epc-cost-filter');
            btns.forEach(btn => {
                btn.addEventListener('click', function() {
                    btns.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    renderAvailabilityChart(this.dataset.filter);
                });
            });
        }

        // 2. LOGIKA UNTUK SYSTEM PERIOD HOURS
        const periodWrapper = document.getElementById('system-period-hours-filter');
        if (periodWrapper) {
            const btns = periodWrapper.querySelectorAll('.btn-epc-cost-filter');
            btns.forEach(btn => {
                btn.addEventListener('click', function() {
                    btns.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                    this.classList.add('active-btn-epc-cost-filter');
                    renderPeriodChart(this.dataset.filter);
                });
            });
        }

        // 3. SINKRONISASI TOMBOL AKTIF SESUAI PHP (tanpa render paksa)
        let targetFilter =
            (filterFromPHP === 'yearly' || filterFromPHP === 'annual') ? 'annual' :
            (filterFromPHP === 'fiscal_year') ? 'range' :
            'monthly';

        const activeBtnAv = document.querySelector(`#system-availability-filter .btn-epc-cost-filter[data-filter="${targetFilter}"]`);
        if (activeBtnAv) {
            document.querySelectorAll('#system-availability-filter .btn-epc-cost-filter').forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            activeBtnAv.classList.add('active-btn-epc-cost-filter');
        }

        const activeBtnPe = document.querySelector(`#system-period-hours-filter .btn-epc-cost-filter[data-filter="${targetFilter}"]`);
        if (activeBtnPe) {
            document.querySelectorAll('#system-period-hours-filter .btn-epc-cost-filter').forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            activeBtnPe.classList.add('active-btn-epc-cost-filter');
        }
    });

    /* =====================
       INITIALIZE (skeleton kosong dulu, langsung di-replace begitu
       fetchChartData di atas selesai dan sesuai filter aktif)
    ===================== */
    renderPeriodChart('monthly');
    renderAvailabilityChart('monthly');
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

        let yMin = (maxRateRaw === 100 && minRateRaw === 100)
            ? 20
            : Math.floor(minRateRaw - 5);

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
                scales: { y, y1 }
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

            const { ctx, chartArea } = chart;
            if (!chartArea) return;

            const firstYear = yearLabels[0]?.year || '';
            const lastYear  = yearLabels[yearLabels.length - 1]?.year || '';

            ctx.save();
            ctx.fillStyle = "#BFBFBF";
            ctx.font = "12px Poppins";
            ctx.textBaseline = "top";

            const yPos   = chartArea.bottom + 24;
            const leftX  = chartArea.left - 8;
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
            datasets: [
                {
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

                            const formatted = (value === null || value === undefined || isNaN(value))
                                ? '0,00'
                                : Number(value).toFixed(2).replace('.', ',');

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
       === 6. FETCH DATA — sudah pakai fetchChartData (retry otomatis)
       ====================================================== */
    const urlReliabilityAnnual =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsight/yearly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlReliabilityAnnual).then(res => {
        if (!res) return;
        reliabilityFilterData.annual.labels = res.labels || [];
        reliabilityFilterData.annual.tech = res["Technical+Availability"] || [];
        reliabilityFilterData.annual.failures = res["No_of_Failures"] || [];
        reliabilityFilterData.annual.reliability = res["Reliability"] || [];

        const filterStatus = "<?= $filter_active ?>";
        if (filterStatus === 'yearly' || filterStatus === 'annual') {
            updateReliabilityChart('annual');
        }
    });

    const urlReliabilityMonthly =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsight/monthly/$filter_value/$url_akses/$id_cluster") ?>";

    fetchChartData(urlReliabilityMonthly).then(res => {
        if (!res) return;
        reliabilityFilterData.monthly.labels = res.labels || [];
        reliabilityFilterData.monthly.tech = res["Technical+Availability"] || [];
        reliabilityFilterData.monthly.failures = res["No_of_Failures"] || [];
        reliabilityFilterData.monthly.reliability = res["Reliability"] || [];

        const filterStatus = "<?= $filter_active ?>";
        if (filterStatus === 'monthly' || filterStatus === 'daily' || filterStatus === '') {
            updateReliabilityChart('monthly');
        }
    });

    const urlReliabilityRange =
        "<?= base_url("site/overview/getdatachartSystemReliabilityInsightRange/$start_month/$end_month/$url_akses/$id_cluster") ?>";

    fetchChartData(urlReliabilityRange).then(res => {
        if (!res) return;
        reliabilityFilterData.range.labels = res.labels || [];
        reliabilityFilterData.range.yearLabels = res.year_labels || [];
        reliabilityFilterData.range.tech = res["Technical+Availability"] || [];
        reliabilityFilterData.range.failures = res["No_of_Failures"] || [];
        reliabilityFilterData.range.reliability = res["Reliability"] || [];

        const filterStatus = "<?= $filter_active ?>";
        if (filterStatus === 'fiscal_year') {
            updateReliabilityChart('range');
        }
    });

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
                    updateReliabilityChart(btn.dataset.filter);
                });
            });
        }

        let targetFilter = 'monthly';
        if (filterFromPHP === 'yearly' || filterFromPHP === 'annual') {
            targetFilter = 'annual';
        } else if (filterFromPHP === 'fiscal_year') {
            targetFilter = 'range';
        }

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