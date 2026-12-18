<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
    .card-custom {
        background-color: #151418;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .popover-body {
        color: white;
        background: #282828;
        padding: 10px;
        font-weight: 400;
        font-size: 12px;
    }

    .popover-arrow {
        background: transparent;
    }

    .bs-popover-end>.popover-arrow::after {
        border-right-color: #282828;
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

    .badge-status {
        display: inline-flex;
        align-items: center;
        background: #0A0D120D;
        color: #ffff;
        padding: 4px 12px;
        border-radius: 6px;
        border: 1px solid #FFFFFF1A;
        font-size: 12px;
        font-weight: 500;
        gap: 5px;
    }

    .badge-status .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }


    .dropdown-filter {
        background: #1E1D22;
        border: 1px solid #29292E;
        border-radius: 8px;
        padding: 6px 0;
        position: absolute;
        margin-top: 6px;
        min-width: 140px;
        display: none;
        z-index: 200;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
    }

    .dropdown-filter .filter-item {
        display: block;
        width: 100%;
        background: transparent;
        border: none;
        padding: 8px 14px;
        font-size: 12px;
        color: #CFCFCF;
        text-align: left;
        cursor: pointer;
    }

    .dropdown-filter .filter-item:hover {
        background: #2A2A30;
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
    
    
    /* Menentukan lebar scrollbar */
    #project-health-list::-webkit-scrollbar {
        width: 6px;
    }
    
    /* Menentukan tampilan track (jalur scroll) */
    #project-health-list::-webkit-scrollbar-track {
        background: #1A1A1C; /* Warna latar jalur */
        border-radius: 10px;
    }
    
    /* Menentukan tampilan handle (batang scroll) */
    #project-health-list::-webkit-scrollbar-thumb {
        background: #3F3F44; /* Warna batang scroll */
        border-radius: 10px;
    }
    
    /* Warna saat hover agar lebih interaktif */
    #project-health-list::-webkit-scrollbar-thumb:hover {
        background: #55555A;
    }
    
    /* Untuk Firefox */
    #project-health-list {
        scrollbar-width: thin;
        scrollbar-color: #3F3F44 #1A1A1C;
    }
    
    
    
   .outage-legend{
      display: grid;
      grid-template-columns: repeat(12, 1fr);
      gap: 0;                 /* rapet kaya gambar */
      margin-top: 5px;
    }
    
    .outage-legend .legend-block{
      height: 18px;
      border: 1px solid var(--legend-border, rgba(255,255,255,0.25)); /* bisa diubah */
      cursor: pointer;
      opacity: 1;
    }
    
    .outage-legend .legend-label{
      text-align: center;
      font-size: 10px;
      color: #BFBFBF;
      margin-top: 4px;
    }
</style>


<div class="page-header d-print-none">
    <input type="text" name="is_sesna" id="is_sesna" value="<?= $filter ?>" hidden>
    <input type="text" name="filter_date" id="filter_date" value="<?= $date ?>" hidden>
    <input type="text" name="filter_project" id="filter_project" value="<?= $id_project ?>" hidden>
    <!-- line 1 -->
    <div class="col-12" style="margin-top: 18px;">
        <div class="card-custom">
            <div class="body">
                <div class="head d-flex justify-content-between align-items-center mb-2">
                    <span style="font-size:24px; color: #fff; font-weight:600;">Overview</span>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 179px;">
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
                                        data-bs-content="Total electrical energy delivered by all monitored sites."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>

                                <div class="text" style="margin-top: 12px;">
                                    <span style="font-size:32px; font-weight:600; color:#fff; margin-right:4px; letter-spacing: 1%;">
                                        <span id="today_delivered_value"></span>
                                        <span class="mb-0" style="font-size:15px; font-weight:600; color:#696969;">kWh</span>
                                    </span>
                                    
                                    <div class="d-flex align-items-center" style="margin-top: 2px;" id="compare_delivery"></div>
                                    <!--<span id="unaffected_note" style="display:none; font-size:10px; font-weight:400; color:#858585; letter-spacing: 5%;">-->
                                    <!--  *This card is unaffected by the selected filter.-->
                                    <!--</span>-->
                                   <?php if (!empty($start_month)): ?>
                                        <div style="margin-top: 6px;">
                                            <span style="font-size: 10px; color: #858585; font-weight: 400; letter-spacing: 5%;">
                                                *This card is unaffected by the selected filter.
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    <!-- <div class="d-flex justify-content-between align-items-center" style="margin-top: 12px;">-->
                                    <!--    <span style="font-size: 10px; color: #696969; font-weight: 400;">-->
                                    <!--        Total monitored sites-->
                                    <!--    </span>-->

                                    <!--    <span class="badge-status-plant d-inline-flex align-items-center gap-1">-->
                                    <!--        <?= $totalPowerPlantHealth ?>-->
                                    <!--        <span class="dot" style="background-color: #009970;"></span>-->
                                    <!--    </span>-->
                                    <!--</div>-->

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 179px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; letter-spacing: 1%;">
                                    <img src="<?= base_url('public/icon/dashboard/ic_energy_achievement_1.svg') ?>"
                                        alt=""
                                        width="40"
                                        height="40">
                                    <span>Energy Achievement</span>
                                    <?php
                                        $filterText = '';
                                        
                                        if (!empty($start_month) && !empty($end_month)) {
                                            $startObj = DateTime::createFromFormat('Y-m', $start_month);
                                            $endObj   = DateTime::createFromFormat('Y-m', $end_month);
                                        
                                            if ($startObj && $endObj) {
                                                $filterText = $startObj->format('F Y') . ' - ' . $endObj->format('F Y');
                                            }
                                        
                                        } elseif (!empty($start_month)) {
                                            $startObj = DateTime::createFromFormat('Y-m', $start_month);
                                        
                                            if ($startObj) {
                                                $filterText = $startObj->format('F Y');
                                            }
                                        
                                        } else {
                                            $filterText = date('F Y');
                                        }
                                    ?>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Total energy delivered during <?= $filterText ?>, along with the percentage comparison against the defined monthly energy target."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>
                                <div class="text" style="margin-top: 2px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        <?= $energy_deliverd_month ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
                                    </span>
                                </div>
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                Company Target (Energy Target)
                                            </span>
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
                                                <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                    Company Target (Energy Target)
                                                </div>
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
                                            <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                PPA Target (Min. Energy Target)
                                            </span>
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
                                                <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                    PPA Target (Min. Energy Target)
                                                </div>
                                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                                    <div style="display:flex; align-items:center; gap:6px;">
                                                        <div style="width:10px; height:10px; background: #C74605; border-radius:2px;"></div>
                                                        <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Minimal Energy Delivered</span>
                                                    </div>
                                                    <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $pln_target ?> kWh (<?= formatDecimal($pln_percent) ?>%)</b></span>
                                                </div>
                                            </div>

                                            <!--<div id="energyTooltipPPA" style="position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background: #1E201E; color: #ffffff; padding:10px 12px; border: 1px solid #FFFFFF33; border-radius:6px; min-width:264px; box-shadow:0 4px 12px rgba(0,0,0,0.35); display:none; z-index:9999;">-->
                                            <!--    <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">-->
                                            <!--        PPA Target (Min. Energy Target)-->
                                            <!--    </div>-->
                                            <!--    <div style="display:flex; justify-content:space-between; align-items:center;">-->
                                            <!--        <div style="display:flex; align-items:center; gap:6px;">-->
                                            <!--            <div style="width:10px; height:10px; background: #C74605; border-radius:2px;"></div>-->
                                            <!--            <span style="font-size: 9px; font-weight:400; letter-spacing: 0px;">Minimal Energy Delivered</span>-->
                                            <!--        </div>-->
                                            <!--        <span style="font-size: 9px; font-weight:500; letter-spacing: 0px;"><b><?= $pln_target ?> kWh (<?= formatDecimal($pln_percent) ?>%)</b></span>-->
                                            <!--    </div>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 179px;">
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
                                        data-bs-content="Total energy delivered year-to-date, along with the percentage comparison against the defined annual energy target."
                                        width="12"
                                        height="12"
                                        style="cursor: pointer;">
                                </span>
                                <div class="text" style="margin-top: 2px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        <?= $accumulative_total_e ?> <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">kWh</span>
                                    </span>
                                </div>
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                Company Target (Energy Target)
                                            </span>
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
                                                <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                    Company Target (Energy Target)
                                                </div>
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
                                            <span style="font-size: 10px; color: #696969; font-weight: 400;">
                                                PPA Target (Min. Energy Target)
                                            </span>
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
                                                <div style="font-size:10px; font-weight:500; margin-bottom:14px; letter-spacing: 5%;">
                                                    PPA Target (Min. Energy Target)
                                                </div>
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
    <div class="row" style="margin-top: 18px;">
        <div class="col-3">
            <div class="card-custom d-flex flex-column" style="height: 370px;">
                <div class="body d-flex flex-column h-100">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">Power Plant Perfomance</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview of key indicators reflecting the plant’s performance, availability, and reliability."
                                width="12"
                                height="12"
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="body" style="margin-top: 18px;">
                        <div class="row">
                            <div class="col-12">
                                <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:12px; width:100%; height: 76px;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-pr-1.svg') ?>"
                                        alt="Logo"
                                        style="width:40px; height:40px; border-radius:5px; object-fit:cover; margin-right:10px;">
                                    <div>
                                        <span style="display:block; font-size:12px; font-weight:400; color: #858585; letter-spacing: 5%;">
                                            Performance Ratio <img
                                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                alt="info"
                                                data-bs-toggle="popover"
                                                data-bs-trigger="hover focus"
                                                data-bs-content="Production Energy Ratio to theoretical energy potential calculations."
                                                style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                        </span>
                                        <!--<span style="font-size:20px; font-weight:600; color: #fff; (!empty($start_month) && !empty($end_month)) ? 'display:none':'display:block;'?>" id="pr_value">-->
                                        <!--        0-->
                                        <!--</span>-->
                                        <span style="font-size:20px; font-weight:600; color: #fff;" >
                                                <?= number_format((float)$avg_pr, 2, ',', '.') ?>%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12" style="margin-top: 27px;">
                                
                                    <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:12px; width:100%; height: 76px;">
                                        <img src="<?= base_url('public/icon/dashboard/ic-eaf-new.svg') ?>"
                                            alt="Logo"
                                            style="width:40px; height:40px; border-radius:5px; object-fit:cover; margin-right:10px;">
                                        <div>
                                            <span style="display:flex; align-items:center; font-size:12px; font-weight:400; color:#858585; letter-spacing:5%; white-space:nowrap;">
                                                Equivalent Avaibiliity Factor
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="EAF is the ratio obtained from the readiness of the power plant to operate (either in standby or operational conditions) divided by time."
                                                    style="margin-left:6px; width:12px; height:12px; cursor:pointer;">
                                            </span>
                                            <span style="font-size:20px; font-weight:600; color: #fff;">
                                                <?= number_format((float)$eaf_persentase, 2, ',', '.') ?>%
                                            </span>
                                        </div>
                                    </div>
                                
                            </div>
                            <div class="col-12" style="margin-top: 27px;">
                               
                                    <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:12px; width:100%; height: 76px;">
                                        <img src="<?= base_url('public/icon/dashboard/ic-reability-1.svg') ?>"
                                            alt="Logo"
                                            style="width:40px; height:40px; border-radius:5px; object-fit:cover; margin-right:10px; ">
                                        <div>
                                            <span style="display:block; font-size:12px; font-weight:400; color: #858585; letter-spacing: 5%;">
                                                Reliability <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Reliability reflects the ability of the systems to operate continuously without failures over the selected period."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </span>
                                            <span style="font-size:20px; font-weight:600; color: #fff;">
                                                <?= number_format((float)$reliability_score, 2, ',', '.') ?>%
                                            </span>
                                        </div>
                                    </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-custom d-flex flex-column" style="height: 370px;">
                <div class="body d-flex flex-column h-100">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">Power Plant Health</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Summary of each plant's health status accumulated from perfomance and availabilty indicators"
                                style="cursor: pointer;">
                        </div>
                        <a href="<?= base_url('Home/plantHealth') ?>">
                            <img src="<?= base_url('public/assets/icon/content/ic-detail-plant.svg') ?>" style="width:28px; height:28px; cursor:pointer;">
                        </a>
                    </div>
        
                    <div id="project-health-list" class="body" style="flex:1; overflow-y:auto; margin-top:18px;">
                        <div class="col-12 text-center text-muted" id="plant-health-loading">
                            Loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const container = document.getElementById('project-health-list');
            
                // ambil filter dari view
                const year = <?= json_encode(!empty($date) ? date('Y', strtotime($date)) : date('Y')) ?>;
                const startMonth = <?= json_encode($start_month ?? '') ?>;
                const endMonth = <?= json_encode($end_month ?? '') ?>;
            
                let url = "<?= base_url('home/powerPlantHealthCardJson') ?>";
                const params = new URLSearchParams();
            
                if (startMonth && endMonth) {
                    params.append('start_month', startMonth);
                    params.append('end_month', endMonth);
                } else {
                    params.append('year', year);
                }
            
                fetch(url + '?' + params.toString())
                    .then(response => response.json())
                    .then(res => {
                        container.innerHTML = '';
            
                        if (!res.data || !res.data.length) {
                            container.innerHTML = `
                                <div class="col-12 text-center text-muted">
                                    No data available
                                </div>
                            `;
                            return;
                        }
            
                        res.data.forEach(ph => {
                            const label = ph.status_label || 'Poor';
                            const color = ph.status_color || '#F04438';
                        
                            container.innerHTML += `
                                <div class="col-12 mt-2">
                                    <a href="<?= base_url('site/overview/index/') ?>${ph.url_akses}" class="text-decoration-none">
                                        <div class="d-flex align-items-center"
                                            style="background:#0B0B0D; border:none; border-radius:10px;padding:4px 4px 8px 8px; width:100%;">
                                            <div>
                                                <span style="font-size:12px; color:#FFFFFF; font-weight:500; display:block;">
                                                    ${escapeHtml(ph.nama_project ?? '-')}
                                                </span>
                                                <span style="font-size:14px; font-weight:400; color: #535862;">
                                                    ${escapeHtml(ph.initial ?? '-')}
                                                </span>
                                            </div>
                        
                                            <div class="ms-auto">
                                                <span style="background: #0B0B0D; color: #FFFFFF; border: 1px solid #FFFFFF1A; padding:4px 10px; font-size:10px; font-weight:500; border-radius:12px; display:flex; align-items:center; gap:6px;">
                                                    <span style="width:8px; height:8px; border-radius:50%; background:${color};"></span>
                                                    ${label}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            `;
                        });
                    })
                    .catch(error => {
                        console.error('Power Plant Health load error:', error);
                        container.innerHTML = `
                            <div class="col-12 text-center text-danger">
                                Failed to load data
                            </div>
                        `;
                    });
            
                function escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = text ?? '';
                    return div.innerHTML;
                }
            });
            </script>
        <div class="col-3">
            <div class="card-custom d-flex flex-column" style="height: 370px;">
                <div class="body d-flex flex-column h-100">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">Plant Status</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overall number of plant condition between normal, abnormal and off."
                                width="12"
                                height="12"
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="body" style="margin-top:18px;">
                        <div class="col d-flex justify-content-center">
                            <canvas id="PlanstatusChart" width="160" height="160"></canvas>
                        </div>
                        <div style="margin-top:20px; padding:0 10px;">
                            <!-- Total -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Total Plant</span>
                                <span id="total_cluster" style="font-size:12px; color:#F8FAFC; font-weight:500;">
                                    0 Plant
                                </span>
                            </div>

                            <!-- Normal -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center" style="gap:10px;">
                                    <span style="width:20px; height:20px; background:#009970; border-radius:3px;"></span>
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Normal Plant</span>
                                </div>
                                <span id="total_normal" style="font-size:12px; color:#F8FAFC;">
                                    0 Plant
                                </span>
                            </div>

                            <!-- Abnormal -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center" style="gap:10px;">
                                    <span style="width:20px; height:20px; background:#E8171F; border-radius:3px;"></span>
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Abnormal Plant</span>
                                </div>
                                <span id="total_abnormal" style="font-size:12px; color:#F8FAFC;">
                                    0 Plant
                                </span>
                            </div>

                            <!-- Offline -->
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center" style="gap:10px;">
                                    <span style="width:20px; height:20px; background:#BDBDBD; border-radius:3px;"></span>
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Offline Plant</span>
                                </div>
                                <span id="total_offline" style="font-size:12px; color:#F8FAFC;">
                                    0 Plant
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-custom d-flex flex-column" style="height: 370px;">
                <div class="body d-flex flex-column h-100">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Unavailability</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overall rate of internal and external trip occurrence in all sites"
                                width="12"
                                height="12"
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="body">
                        <div class="body" style="margin-top:18px;">
                            <div class="col d-flex justify-content-center">
                                <canvas id="SystemAvailabilityChart" width="160" height="160"></canvas>
                            </div>
                            <div style="margin-top:20px; padding:0 10px;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Unavailability Rate</span>
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Rate</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center" style="gap:10px;">
                                        <span style="width:20px; height:20px; background: #F69022; border-radius:3px;"></span>
                                        <span style="font-size:12px; color:#F8FAFC; font-weight:500;">Internal PV</span>
                                    </div>
                                    <span style="font-size:12px; color:#F8FAFC;"><?= formatDecimal($availabilityInternal) ?>%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center" style="gap:10px;">
                                        <span style="width:20px; height:20px; background: #6145DC; border-radius:3px;"></span>
                                        <span style="font-size:12px; color:#F8FAFC; font-weight:500;">External PV</span>
                                    </div>
                                    <span style="font-size:12px; color:#F8FAFC; font-weight:500;"><?= formatDecimal($availabilityExternal) ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- line 3 -->
    <div class="col-12" style="margin-top: 10px;">
        <div class="card-custom">
            <div class="body">
                <div class="head d-flex justify-content-between align-items-center mb-2">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">Energy Tracker All Site</span>
                         <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Comparison of energy production, potential, and target across all sites."
                                style="cursor: pointer;">
                    </div>
                </div>
                <div class="col mt-3 d-flex justify-content-center">
                    <canvas id="EnergyTrackerChart" width="1190" height="300"></canvas>
                    <div id="chart-tooltip"></div>
                </div>
                <div id="EnergyTrackerLegend" class="custom-legend"></div>
            </div>

        </div>
    </div>

    <!-- line 4 -->
    <div class="row" style="margin-top: 10px;">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Performance Insight</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview of power plant performance across all sites."
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemPerformanceChart" width="568" height="300"></canvas>
                    </div>
                    <div id="SystemPerformanceLegend" class="custom-legend"></div>

                </div>

            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center ">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Outage Hours Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview outage hours breakdown by category across all sites."
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="mb-2 col d-flex justify-content-center">
                        <canvas id="SystemOutageHoursTrackerChart" width="568" height="300"></canvas>
                    </div>
                    <!--<div id="OutageLegend" class="d-flex flex-wrap justify-content-center mt-3"></div>-->
                    <div id="OutageLegend" class="outage-legend"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- line 5 -->
    <div class="row" style="margin-top: 10px;">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Availability Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview of system availability across all sites, considering internal and external system outages."
                                style="cursor: pointer;">
                        </div>
                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="SystemAvailabilityTrackerchart" width="568" height="300"></canvas>
                    </div>
                    <div id="SystemAvailabilityTrackerLegend" class="custom-legend"></div>

                </div>

            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Period Hours Tracker</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview of total hour of system able or unable served energy"
                                style="cursor: pointer;">
                        </div>
                    </div>
                </div>
                <div class="col mt-3 d-flex justify-content-center">
                    <canvas id="SystemPeriodHourshart" width="568" height="300"></canvas>
                </div>
                <div id="SystemPeriodHoursLegend" class="custom-legend"></div>
            </div>
        </div>
    </div>

    <!-- line 6 -->
    <div class="col-12" style="margin-top: 10px;">
        <div class="card-custom">
            <div class="body">
                <div class="head d-flex justify-content-between align-items-center mb-2">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <span style="font-size:18px; color:#fff; font-weight:600; letter-spacing: 1%;">System Reliability Insight</span>
                        <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Overview of reliability across all sites based on internal system outages only."
                                style="cursor: pointer;">
                    </div>

                </div>
                <div class="col d-flex justify-content-center">
                    <canvas id="SystemReliabilityInsightchart" width="1190" height="360"></canvas>
                </div>
                <div id="ReliabilityLegend" class="custom-legend"></div>
            </div>

        </div>
    </div>




</div>

<?php
  // ambil dari controller (pastikan controller mengirim start_month & end_month ke view)
  $qs = [];
  if (!empty($start_month)) $qs['start_month'] = $start_month;
  if (!empty($end_month))   $qs['end_month']   = $end_month;
  $queryString = $qs ? ('?' . http_build_query($qs)) : '';
?>





<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!--<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">-->
<!--<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>-->
<!-- FullCalendar v6 -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script>
    function formatDecimal(value) {
        if (isNaN(value) || value === null) return '0,00';
    
        // 2 angka di belakang koma + pakai koma
        return Number(value)
            .toFixed(2)
            .replace('.', ',');
    }
</script>

<!--<script>-->
<!--    let internalRate = <?= $availabilityInternal ?? 0 ?>;-->
<!--    let externalRate = <?= $availabilityExternal ?? 0 ?>;-->
<!--    let availabilityRate = <?= $availability_rate ?? 0 ?>;-->

<!--    const isAllZero = internalRate == 0 && externalRate == 0;-->

<!--    const noDataPlugin = {-->
<!--        id: 'noDataText',-->
<!--        afterDraw(chart) {-->
<!--            const {-->
<!--                ctx,-->
<!--                width,-->
<!--                height-->
<!--            } = chart;-->
<!--            ctx.save();-->
<!--            ctx.font = "500 12px Poppins";-->
<!--            ctx.fillStyle = "#FFFFFF";-->
<!--            ctx.textAlign = "center";-->
<!--            ctx.textBaseline = "middle";-->
<!--            ctx.fillText("No Trip Data", width / 2, height / 2);-->
<!--            ctx.restore();-->
<!--        }-->
<!--    };-->

<!--    new Chart(document.getElementById("SystemAvailabilityChart"), {-->
<!--        type: 'doughnut',-->
<!--        data: {-->
<!--            labels: isAllZero ? ["No Data"] : ["Availability","Internal PV", "External PV"],-->
<!--            datasets: [{-->
<!--                data: isAllZero ? [1] : [availabilityRate,internalRate, externalRate],-->
<!--                backgroundColor: isAllZero ? ["#0B0B0D"] : ["#47B2D6","#F69022", "#6145DC"],-->
<!--                backgroundColor: isAllZero ? ["#0B0B0D"] : ["#F69022", "#6145DC"],-->
<!--                borderColor: isAllZero ? "transparent" : "transparent",-->
<!--                borderWidth: isAllZero ? 1 : 0,-->
<!--                borderRadius: isAllZero ? 0 : 1,-->
<!--                spacing: isAllZero ? 0 : 2-->
<!--            }]-->
<!--        },-->
<!--        options: {-->
<!--            cutout: '60%',-->
<!--            responsive: true,-->
<!--            maintainAspectRatio: false,-->
<!--            plugins: {-->
<!--                legend: {-->
<!--                    display: false-->
<!--                },-->
<!--                tooltip: {-->
<!--                    enabled: !isAllZero,-->
<!--                    callbacks: {-->
<!--                        label: function(context) {-->
<!--                            const label = context.label || '';-->
<!--                            const value = context.raw || 0;-->
<!--                            return label + ': ' + formatDecimal(value) + '%';-->
<!--                        }-->
<!--                    }-->
<!--                }-->
<!--            }-->
<!--        },-->
<!--        plugins: isAllZero ? [noDataPlugin] : []-->
<!--    });-->
<!--</script>-->

<script>
    let internalRate = <?= json_encode((float)($availabilityInternal ?? 0)) ?>;
    let externalRate = <?= json_encode((float)($availabilityExternal ?? 0)) ?>;

    // console.log('internalRate:', internalRate);
    // console.log('externalRate:', externalRate);

    let rawLabels = ["Internal PV", "External PV"];
    let rawData   = [internalRate, externalRate];
    let rawColors = ["#F69022", "#6145DC"];

    let labels = [];
    let data = [];
    let colors = [];

    rawData.forEach((val, i) => {
        if (Number(val) > 0) {
            labels.push(rawLabels[i]);
            data.push(Number(val));
            colors.push(rawColors[i]);
        }
    });

    const isAllZero = data.length === 0;
    const isSingleData = data.length === 1;

    if (isAllZero) {
        labels = ["No Data"];
        data = [1];
        colors = ["#0B0B0D"];
    }

    const noDataPlugin = {
        id: 'noDataText',
        afterDraw(chart) {
            const { ctx, width, height } = chart;
            ctx.save();
            ctx.font = "500 12px Poppins";
            ctx.fillStyle = "#FFFFFF";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText("No Trip Data", width / 2, height / 2);
            ctx.restore();
        }
    };

    const chartEl = document.getElementById("SystemAvailabilityChart");

    if (chartEl) {
        new Chart(chartEl, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: "transparent",
                    borderWidth: 0,
                    borderRadius: isSingleData || isAllZero ? 0 : 1,
                    spacing: isSingleData || isAllZero ? 0 : 2
                }]
            },
            options: {
                cutout: '60%',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: !isAllZero,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = Number(context.raw || 0);
                                return label + ': ' + value.toFixed(2).replace('.', ',') + '%';
                            }
                        }
                    }
                }
            },
            plugins: isAllZero ? [noDataPlugin] : []
        });
    } else {
        console.error("Canvas SystemAvailabilityChart tidak ditemukan");
    }
</script>


<script>
    const ctx = document.getElementById("EnergyTrackerChart");

/* =========================
   LABEL Y AXIS
========================= */
const kwhLabelPlugin = {
    id: 'kwhLabelPlugin',
    afterDraw(chart) {
        const { ctx, scales: { y } } = chart;
        ctx.save();
        ctx.font = '12px Poppins';
        ctx.fillStyle = '#BFBFBF';
        ctx.fillText("kWh", y.left, y.top - 15);
        ctx.restore();
    }
};

/* =========================
   MULTI SHADOW LINE
========================= */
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

/* =========================
   YEAR EDGE (optional)
========================= */
const YearEdgePluginEnergy = {
    id: 'YearEdgePluginEnergy',
    afterDraw(chart, args, opts) {

        const x = chart.scales?.x;
        if (!x) return;
        if (opts?.left == null || opts?.right == null) return;

        const { ctx, chartArea } = chart;

        ctx.save();
        ctx.fillStyle = "#BFBFBF";
        ctx.font = "12px Poppins";
        ctx.textBaseline = "top";

        const y = x.bottom + 8;

        ctx.textAlign = "left";
        ctx.fillText(String(opts.left), chartArea.left, y);

        ctx.textAlign = "right";
        ctx.fillText(String(opts.right), chartArea.right, y);

        ctx.restore();
    }
};

/* =========================
   URL FETCH (support filter)
========================= */

const urlDaily = "<?= base_url("home/getdatachartEnergyTracker/yearly/$date/$url_akses/all") . $queryString ?>";


/* =========================
   FETCH DATA
========================= */

fetch(urlDaily)
.then(res => res.json())
.then(res => {

    if(!res) return;

    /* =========================
       LABELS
    ========================= */

    energyChart.data.labels = res.labels ?? [];

    /* =========================
       DATASETS
    ========================= */

    energyChart.data.datasets[0].data = res.energy_target ?? [];
    energyChart.data.datasets[1].data = res.energy_potential ?? [];
    energyChart.data.datasets[2].data = res.energy_delivered ?? [];

    /* =========================
       YEAR EDGE
    ========================= */

    if(res.year_left && res.year_right){

        energyChart.options.plugins.YearEdgePluginEnergy = {
            left : res.year_left,
            right: res.year_right
        };

    }

    energyChart.update();
    createCustomLegend(energyChart);

})
.catch(err => console.error('EnergyTracker chart error:', err));


/* =========================
   CUSTOM LEGEND
========================= */

function createCustomLegend(chart) {

    const container = document.getElementById("EnergyTrackerLegend");
    if (!container) return;

    container.innerHTML = "";

    chart.data.datasets.forEach((ds, i) => {

        const item = document.createElement("div");
        item.className = "custom-legend-item";

        if (!chart.isDatasetVisible(i))
            item.classList.add("hidden");

        item.innerHTML = `
            <div class="custom-legend-color"
                 style="background:${ds.type === 'line'
                    ? ds.borderColor
                    : ds.backgroundColor}">
            </div>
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


/* =========================
   INIT CHART
========================= */

const energyChart = new Chart(ctx, {

    data: {

        labels: [],

        datasets: [

            {
                type: 'line',
                label: "Energy Target",
                data: [],
                borderColor: "#FFD41D",
                spanGaps: false,
                borderWidth: 3,
                tension: 0,

                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#FFD41D",
                pointBorderWidth: 2,

                shadowLayers: [
                    { color:'rgba(255,212,29,0.4)', blur:3, offsetY:3 },
                    { color:'rgba(255,212,29,0.4)', blur:9, offsetY:6 },
                    { color:'rgba(255,212,29,0.4)', blur:18, offsetY:9 }
                ]
            },

            {
                type: 'line',
                label: "Energy Potential",
                data: [],
                borderColor: "#F95607",
                spanGaps: false,
                borderWidth: 3,
                tension: 0,

                pointRadius: 4,
                pointBackgroundColor: "#fff",
                pointBorderColor: "#F95607",
                pointBorderWidth: 2,

                shadowLayers: [
                    { color:'#F9560766', blur:3, offsetY:3 },
                    { color:'#F9560766', blur:9, offsetY:6 },
                    { color:'#F9560766', blur:18, offsetY:9 }
                ]
            },

            {
                type: 'bar',
                label: "Energy Delivered",
                data: [],
                backgroundColor: "#0057EB",

                barThickness: 'flex',
                maxBarThickness: 24,

                categoryPercentage: 0.7,
                barPercentage: 1.0,

                borderRadius: 2
            }

        ]
    },

    plugins: [
        kwhLabelPlugin,
        multiShadowPlugin,
        YearEdgePluginEnergy
    ],

    options: {

        responsive: true,
        maintainAspectRatio: false,

        interaction: {
            mode: 'index',
            intersect: false,
        },

        layout: {
            padding: {
                top: 30,
                bottom: 30
            }
        },

        scales: {

            x: {
                grid: { display: false },
                ticks: { color: "#BFBFBF" }
            },

            y: {

                beginAtZero: true,

                ticks: {
                    color: "#BFBFBF",
                    stepSize: 200000,
                    callback: function(value){
                        if(value===0) return '0';
                        return indoNumberSmart(value/1000)+'K';
                    }
                },

                grid:{
                    color:"rgba(255,255,255,0.1)",
                    borderDash:[6,6]
                }

            }
        },

        plugins: {

            legend: { display:false },

            tooltip: {

                enabled:false,

                external:function(context){

                    const tooltipEl=document.getElementById('chart-tooltip');
                    if(!tooltipEl) return;

                    const tooltipModel=context.tooltip;

                    if(tooltipModel.opacity===0){
                        tooltipEl.style.opacity=0;
                        return;
                    }

                    if(tooltipModel.body){

                        const title=tooltipModel.title[0]||'';
                        let innerHtml=`<div class="tooltip-title">${title}</div>`;

                        tooltipModel.dataPoints.forEach((body)=>{

                            const dataset=context.chart.data.datasets[body.datasetIndex];

                            const color=
                                dataset.type==='line'
                                ? dataset.borderColor
                                : dataset.backgroundColor;

                            const formattedValue=new Intl.NumberFormat('id-ID',{
                                minimumFractionDigits:2,
                                maximumFractionDigits:2
                            }).format(body.raw);

                            innerHtml+=`
                                <div class="tooltip-row">
                                    <div class="tooltip-left">
                                        <div class="tooltip-color"
                                             style="background:${color}">
                                        </div>
                                        <span>${dataset.label}</span>
                                    </div>
                                    <div class="tooltip-right">
                                        ${formattedValue} kWh
                                    </div>
                                </div>`;
                        });

                        tooltipEl.innerHTML=innerHtml;
                    }

                    const chart = context.chart;
const position = chart.canvas.getBoundingClientRect();
const area = chart.chartArea;

// X tetap ngikut hover (biar tetap di bulan itu)
const x = tooltipModel.caretX;

// Y dibuat FIXED (misal 8px dari atas area chart)
const y = area.top + 8;

tooltipEl.style.opacity = 1;
tooltipEl.style.left = (position.left + window.pageXOffset + x) + 'px';
tooltipEl.style.top  = (position.top  + window.pageYOffset + y) + 'px';

// karena Y sudah fixed, transform cukup kecil (nggak perlu -105%)
tooltipEl.style.transform = 'translate(-50%, 0)';
                }
            }

        }

    }

});

createCustomLegend(energyChart);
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
</script>





<script>
  const perfCtx = document.getElementById("SystemPerformanceChart");

// ✅ ikut queryString yg sama seperti benchmark kamu
const urlDataPR = "<?= base_url("home/prYearlyOverview/$date/$id_project") . $queryString ?>";

const monthMap = {
  "01": "Jan","02": "Feb","03": "Mar","04": "Apr","05": "May","06": "Jun",
  "07": "Jul","08": "Aug","09": "Sep","10": "Oct","11": "Nov","12": "Dec"
};

function getBlueTone(index) {
  const tones = ["#3E33FF","#5E55FF","#7B61FF","#9D8CFF","#B8AFFF","#4A90E2","#357ABD","#2C3E50","#5DADE2","#85C1E9"];
  return tones[index % tones.length];
}

/* =========================
   LABEL "Rate" di atas Y
========================= */
const conditionLabelPlugin = {
  id: 'LabelPersentplugin',
  afterDraw(chart) {
    const { ctx, scales: { y } } = chart;
    ctx.save();
    ctx.font = '12px Poppins';
    ctx.fillStyle = '#BFBFBF';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'bottom';
    ctx.fillText('Rate', y.left, y.top - 15);
    ctx.restore();
  }
};

/* =========================
   YEAR EDGE (kiri/kanan) - BENCHMARK STYLE
========================= */
const YearEdgePluginPR = {
  id: 'YearEdgePluginPR',
  afterDraw(chart, args, opts) {
    const x = chart.scales?.x;
    if (!x) return;
    if (opts?.left == null || opts?.right == null) return;

    const { ctx, chartArea } = chart;
    ctx.save();
    ctx.fillStyle = "#BFBFBF";
    ctx.font = "12px Poppins";
    ctx.textBaseline = "top";

    const y = chartArea.bottom + 26; // ✅ sejajar label bulan (atur kalau butuh)
    ctx.textAlign = "left";
    ctx.fillText(String(opts.left), chartArea.left, y);

    ctx.textAlign = "right";
    ctx.fillText(String(opts.right), chartArea.right, y);
    ctx.restore();
  }
};

/* =========================
   DASHED GRID (H + V) - pakai panjang kolom dinamis
========================= */
const dashedGridPlugin = {
  id: "dashedGridPlugin",
  afterDraw: (chart) => {
    const { ctx, chartArea, scales } = chart;
    const { x, y } = scales;
    if (!x || !y) return;

    const colCount = chart?.$meta?.colCount ?? 12;

    ctx.save();
    ctx.strokeStyle = "rgba(255,255,255,0.15)";
    ctx.lineWidth = 1;
    ctx.setLineDash([6, 6]);

    // Horizontal
    y.ticks.forEach((tick) => {
      const yPix = y.getPixelForValue(tick.value);
      ctx.beginPath();
      ctx.moveTo(chartArea.left, yPix);
      ctx.lineTo(chartArea.right, yPix);
      ctx.stroke();
    });

    // Vertical boundaries 0..colCount
    for (let i = 0; i <= colCount; i++) {
      const xPix = x.getPixelForValue(i);
      ctx.beginPath();
      ctx.moveTo(xPix, chartArea.top);
      ctx.lineTo(xPix, chartArea.bottom);
      ctx.stroke();
    }

    ctx.restore();
  }
};

/* =========================
   X LABELS (bulan) centered - dinamis
========================= */
const monthCenteredLabelPlugin = {
  id: "monthCenteredLabelPlugin",
  afterDraw: (chart) => {
    const { ctx, chartArea, scales: { x } } = chart;
    if (!x) return;

    const labels = chart?.$meta?.labels ?? ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

    ctx.save();
    ctx.font = "12px Poppins";
    ctx.fillStyle = "#BFBFBF";
    ctx.textAlign = "center";
    ctx.textBaseline = "top";

    const yPos = chartArea.bottom + 8;

    for (let i = 0; i < labels.length; i++) {
      const centerX = x.getPixelForValue(i + 0.5);
      ctx.fillText(labels[i], centerX, yPos);
    }

    ctx.restore();
  }
};

/* =========================
   INIT CHART
========================= */
const performanceChart = new Chart(perfCtx, {
  type: "bubble",
  data: { datasets: [] },
  plugins: [conditionLabelPlugin, dashedGridPlugin, monthCenteredLabelPlugin, YearEdgePluginPR],
  options: {
    responsive: true,
    maintainAspectRatio: false,

    // ✅ kasih ruang bawah utk bulan + tahun
    layout: { padding: { top: 30, bottom: 60 } },

    scales: {
      x: {
        type: "linear",
        min: 0,
        max: 12,              // ✅ default, nanti diupdate sesuai response
        ticks: { display: false, stepSize: 1 },
        grid: { display: false }
      },
      y: {
        min: 20,
        max: 100,
        ticks: {
          stepSize: 20,
          color: "#BFBFBF",
          callback: (v) => v + "%"
        },
        grid: { display: false }
      }
    },

    plugins: {
      legend: { display: false },
      tooltip: {
        usePointStyle: true,
        boxWidth: 8,
        boxHeight: 8,
        callbacks: {
          title(ctx) {
            return ctx[0].raw.monthLabel || "";
          },
          label(ctx) {
            const pr = Number(ctx.raw.y || 0).toLocaleString("id-ID", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            return `${ctx.dataset.label}: ${pr}%`;
          },
          labelPointStyle: () => ({ pointStyle: 'circle', rotation: 0 })
        }
      }
    }
  }
});

/* =========================
   FETCH & UPDATE (support 2 mode response)
========================= */
const defaultKeys   = ["01","02","03","04","05","06","07","08","09","10","11","12"];
const defaultLabels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
fetch(urlDataPR)
  .then(r => r.json())
  .then(json => {
    if (!json?.status || !json?.data) return;

    // ✅ tentuin mode:
    // - MODE RANGE: json.months = ["2025-10","2025-11",...], json.labels = ["Oct","Nov",...]
    // - MODE DEFAULT: monthly keys "01".."12"
    const isRange = Array.isArray(json.months) && Array.isArray(json.labels);

    const labels = isRange ? json.labels : ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    const months  = isRange ? json.months : defaultKeys;

    // simpan meta ke chart untuk plugin (grid+label)
    performanceChart.$meta = {
      labels,
      colCount: labels.length
    };

    // update x max sesuai jumlah kolom
    performanceChart.options.scales.x.max = labels.length;

    // ✅ year edge
    performanceChart.options.plugins.YearEdgePluginPR = {
      left: json.year_left,
      right: json.year_right 
    };

    const totalProject = json.data.length;
    const centerIndex = (totalProject - 1) / 2;

    // offset adaptif: makin sedikit kolom, offset makin kecil (biar ga keluar kolom)
    const OFFSET_STEP = Math.min(0.10, 0.35 / Math.max(totalProject, 1));

    const newDatasets = json.data.map((item, index) => {
      const offsetX = (index - centerIndex) * OFFSET_STEP;

      const bubbleData = months.map((key, idx) => {
  let prVal = 0;
  let titleMonth = "";
  let xIndex = idx; // fallback

  if (isRange) {
    // key = "YYYY-MM"
    prVal = Number(item.monthly?.[key]?.pr || 0);
    titleMonth = labels[idx] || "";

    // ✅ xIndex = idx aman karena months=monthsYM sudah urut dari controller
    xIndex = idx;
  } else {
    // key = "01".."12"
    prVal = Number(item.monthly?.[key]?.pr || 0);

    // ✅ ini yang penting: mapping bulan -> kolom
    xIndex = parseInt(key, 10) - 1; // "01"->0, "04"->3 (Apr)
    titleMonth = defaultLabels[xIndex] || (monthMap[key] || "");
  }

  return {
    x: (xIndex + 0.5) + offsetX,   // ✅ posisi selalu sesuai bulan
    y: prVal,
    r: prVal > 0 ? 6 : 0,
    monthLabel: titleMonth
  };
});

      return {
        label: item.project,
        backgroundColor: getBlueTone(index),
        data: bubbleData
      };
    });

    performanceChart.data.datasets = newDatasets;
    performanceChart.update();

    createPerformanceLegend(performanceChart);
  })
  .catch(console.error);

/* =========================
   CUSTOM LEGEND
========================= */
function createPerformanceLegend(chart) {
  const container = document.getElementById("SystemPerformanceLegend");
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
</script>
// <script>
    //     const perfCtx = document.getElementById("SystemPerformanceChart");

    //     /* ===============================
    //       LABEL % DI ATAS Y AXIS
    //     ================================ */
    //     const conditionLabelPlugin = {
    //         id: 'LabelPersentplugin',
    //         afterDraw(chart) {
    //             const {
    //                 ctx,
    //                 scales: {
    //                     y
    //                 }
    //             } = chart;
    //             ctx.save();
    //             ctx.font = '12px Poppins';
    //             ctx.fillStyle = '#BFBFBF';
    //             ctx.textAlign = 'left';
    //             ctx.textBaseline = 'bottom';
    //             ctx.fillText('%', y.left, y.top - 15);
    //             ctx.restore();
    //         }
    //     };

    //     /* ===============================
    //       CHART
    //     ================================ */
    //     const performanceChart = new Chart(perfCtx, {
    //         type: 'bubble',
    //         data: {
    //             labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
    //             datasets: [{
    //                     label: "THT",
    //                     backgroundColor: "#3E33FF",
    //                     data: [{
    //                             x: "Jan",
    //                             y: 25,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Feb",
    //                             y: 18,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Mar",
    //                             y: 35,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Apr",
    //                             y: 50,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Mei",
    //                             y: 58,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Jun",
    //                             y: 28,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Jul",
    //                             y: 90,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Aug",
    //                             y: 56,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Sep",
    //                             y: 82,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Oct",
    //                             y: 92,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Nov",
    //                             y: 68,
    //                             r: 8
    //                         }
    //                     ]
    //                 },
    //                 {
    //                     label: "HBP",
    //                     backgroundColor: "#7B61FF",
    //                     data: [{
    //                             x: "Jul",
    //                             y: 92,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Oct",
    //                             y: 90,
    //                             r: 8
    //                         },
    //                         {
    //                             x: "Nov",
    //                             y: 95,
    //                             r: 8
    //                         }
    //                     ]
    //                 }
    //             ]
    //         },
    //         plugins: [conditionLabelPlugin],
    //         options: {
    //             responsive: true,
    //             maintainAspectRatio: false,
    //             layout: {
    //                 padding: {
    //                     top: 30 // ⬅️ beri ruang untuk label %
    //                 }
    //             },
    //             scales: {
    //                 x: {
    //                     type: 'category',
    //                     grid: {
    //                         display: false
    //                     },
    //                     ticks: {
    //                         color: "#BFBFBF"
    //                     }
    //                 },
    //                 y: {
    //                     min: 0,
    //                     max: 100,
    //                     ticks: {
    //                         stepSize: 20,
    //                         color: "#BFBFBF",
    //                         callback: v => v + "%"
    //                     },
    //                     grid: {
    //                         color: "rgba(255,255,255,0.1)",
    //                         borderDash: [6, 6]
    //                     }
    //                 }
    //             },
    //             plugins: {
    //                 legend: {
    //                     display: false
    //                 },
    //                 tooltip: {
    //                     callbacks: {
    //                         title(ctx) {
    //                             return ctx[0].raw.x; // bulan
    //                         },
    //                         label(ctx) {
    //                             return `${ctx.dataset.label}: ${ctx.raw.y}%`;
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     });

    //     /* ===============================
    //       CUSTOM LEGEND
    //     ================================ */
    //     function createPerformanceLegend(chart) {
    //         const container = document.getElementById("SystemPerformanceLegend");
    //         if (!container) return;
    //         container.innerHTML = "";
    //         chart.data.datasets.forEach((ds, i) => {
    //             const item = document.createElement("div");
    //             item.className = "custom-legend-item";
    //             item.innerHTML = `
    //             <div class="custom-legend-color" style="background:${ds.backgroundColor}"></div>
    //             <span>${ds.label}</span>
    //         `;
    //             item.onclick = () => {
    //                 chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
    //                 chart.update();
    //                 item.classList.toggle("hidden");
    //             };
    //             container.appendChild(item);
    //         });
    //     }

    //     createPerformanceLegend(performanceChart);
    // 
</script>




<script>
    const ctxSystemPeriodHours = document.getElementById("SystemPeriodHourshart");
    const urlSystemPeriodHours =
        "<?= base_url("home/getdatachartSystemPeriodHoursTracker/$date/$id_project"). $queryString ?>";

    /* ==========================================
       PLUGIN: LABEL "Hours"
    ========================================== */
    const SystemPeriodHoursLabelPlugin = {
        id: 'SystemPeriodHoursLabelPlugin',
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
    const YearEdgePluginSPH = {
      id: 'YearEdgePluginSPH',
      afterDraw(chart, args, opts) {
        const x = chart.scales?.x;
        if (!x) return;
        if (opts?.left == null || opts?.right == null) return;
    
        const { ctx, chartArea } = chart;
        ctx.save();
        ctx.fillStyle = "#BFBFBF";
        ctx.font = "12px Poppins";
        ctx.textBaseline = "top";
    
        const y = x.bottom + 8; // posisinya di bawah axis X
        ctx.textAlign = "left";
        ctx.fillText(String(opts.left), chartArea.left, y);
    
        ctx.textAlign = "right";
        ctx.fillText(String(opts.right), chartArea.right, y);
        ctx.restore();
      }
    };
    
    const fmtComma = (num, decimals = 2) => {
      const n = Number(num);
    
      if (!isFinite(n)) return '0,00';
    
      return n
        .toFixed(decimals)
        .replace('.', ',');
    };
    
    let systemPeriodHoursRaw = {
        SH: [],
        UAH: [],
        RSH: []
    };
    
    


    /* ==========================================
       INITIALIZE CHART
    ========================================== */
    const SystemPeriodHoursChart = new Chart(ctxSystemPeriodHours, {
        type: 'bar',
        data: {
            labels: [],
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
        plugins: [SystemPeriodHoursLabelPlugin,YearEdgePluginSPH],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            layout: {
                padding: {
                    top: 30,bottom:40
                }
            },
            scales: {
                x: {
                    stacked: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#BFBFBF"
                    }
                },
                // y: {
                //     stacked: true,
                //     beginAtZero: true,
                //     ticks: {
                //         color: "#BFBFBF",
                //         stepSize: 20,
                //         callback: (v) => v + ' h'
                //     },
                //     grid: {
                //         color: "rgba(255,255,255,0.1)",
                //         borderDash: [6, 6]
                //     }
                // }
                
                y: {
                  stacked: true,
                  beginAtZero: true,
                  max: 100,
                  ticks: {
                      color: "#BFBFBF",
                      stepSize: 20,
                      callback: function(v) {
                                return Math.round(v) + '%';
                            }
                    },
                  grid: {
                    color: "rgba(255,255,255,0.1)",
                    borderDash: [6, 6]
                  }
                }

            },
            plugins: {
                legend: {
                    display: false
                },
                // tooltip: {
                //     backgroundColor: 'rgba(0,0,0,0.8)',
                //     padding: 12,
                //     callbacks: {
                //         label: (ctx) =>
                //             `${ctx.dataset.label}: ${ctx.parsed.y} Hours`
                //     }
                // }
               tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    displayColors: true,
                    usePointStyle: true,
                    itemSort: function(a, b) {
                        const order = { SH: 0, UAH: 1, RSH: 2 };
                        return order[a.dataset.label] - order[b.dataset.label];
                    },
                    callbacks: {
                        label: (ctx) => {
                            const idx = ctx.dataIndex;
                
                            const percentTxt = fmtComma(ctx.parsed.y, 2);
                
                            let hours = 0;
                            if (ctx.dataset.label === 'SH') hours = systemPeriodHoursRaw.SH[idx] ?? 0;
                            else if (ctx.dataset.label === 'UAH') hours = systemPeriodHoursRaw.UAH[idx] ?? 0;
                            else if (ctx.dataset.label === 'RSH') hours = systemPeriodHoursRaw.RSH[idx] ?? 0;
                
                            const hoursTxt = fmtComma(hours, 2);
                
                            return `${ctx.dataset.label}: ${percentTxt}% (${hoursTxt} h)`;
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
    fetch(urlSystemPeriodHours)
        .then(res => res.json())
        .then(res => {
            if (!res) return;

            // Labels
            SystemPeriodHoursChart.data.labels = res.labels;
            
            systemPeriodHoursRaw.SH  = res.SH;
            systemPeriodHoursRaw.UAH = res.UAH;
            systemPeriodHoursRaw.RSH = res.RSH;

            // Dataset mapping (INI PENTING)
            // SystemPeriodHoursChart.data.datasets[0].data = res.SH;
            // SystemPeriodHoursChart.data.datasets[1].data = res.UAH;
            // SystemPeriodHoursChart.data.datasets[2].data = res.RSH;
            SystemPeriodHoursChart.data.datasets[0].data = res.SH_percent;
            SystemPeriodHoursChart.data.datasets[1].data = res.UAH_percent;
            SystemPeriodHoursChart.data.datasets[2].data = res.RSH_percent;

            SystemPeriodHoursChart.options.plugins.YearEdgePluginSPH = {
                left: res.year_left,
                right: res.year_right
            };
            
            SystemPeriodHoursChart.update();

            createCustomLegendType(SystemPeriodHoursChart);
        })
        .catch(err => console.error(err));

        function createCustomLegendType(chart) {
            const container = document.getElementById("SystemPeriodHoursLegend");
            if (!container) return;
        
            container.innerHTML = "";
        
            chart.data.datasets.forEach((ds, index) => {
                const item = document.createElement("div");
                item.className = "custom-legend-item";
                item.innerHTML = `
                    <div class="custom-legend-color" style="background:${ds.backgroundColor}"></div>
                    <span>${ds.label}</span>
                `;
        
                item.onclick = () => {
                    chart.setDatasetVisibility(index, !chart.isDatasetVisible(index));
                    chart.update();
                    item.classList.toggle("hidden");
                };
        
                container.appendChild(item);
            });
        }


    
    const ctxSystemAvailabilityTracker = document.getElementById("SystemAvailabilityTrackerchart");
    const urlSystemAvailability = "<?= base_url("home/getdatachartSystemAvailabilityTracker/$date/$id_project"). $queryString ?>";

    /* ==========================================
       PLUGIN: LABEL "Rate" DI ATAS Y-AXIS
    ========================================== */
    const SystemAvailabilityTrackerLabelPlugin = {
        id: 'SystemAvailabilityTrackerLabelPlugin',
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
            ctx.fillText("Rate", y.left, y.top - 25);
            ctx.restore();
        }
    };
    
   const YearEdgePlugin = {
      id: 'YearEdgePlugin',
      afterDraw(chart, args, opts) {
        const x = chart.scales?.x;
        if (!x) return;
        if (opts?.left == null || opts?.right == null) return;
    
        const { ctx, chartArea } = chart;
        ctx.save();
        ctx.fillStyle = "#BFBFBF";
        ctx.font = "12px Poppins";
        ctx.textBaseline = "top";
    
        const y = x.bottom + 8; // posisinya di bawah axis X
        ctx.textAlign = "left";
        ctx.fillText(String(opts.left), chartArea.left, y);
    
        ctx.textAlign = "right";
        ctx.fillText(String(opts.right), chartArea.right, y);
        ctx.restore();
      }
    };
    

    function formatDecimalJs(value) {
        if (isNaN(value) || value === null || value === undefined || value === '') {
            return '0,00';
        }
    
        return Number(value)
            .toFixed(2)
            .replace('.', ',');
    }
    /* ==========================================
       INITIALIZE CHART
    ========================================== */
    const SystemAvailabilityTrackerChart = new Chart(ctxSystemAvailabilityTracker, {
        type: 'bar',
        data: {
            labels: [], // Akan diisi dari fetch
            datasets: [
                {
                    label: "EAF",
                    data: [], // Akan diisi dari fetch
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: [], // Akan diisi dari fetch
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
                
            ]
        },
        plugins: [SystemAvailabilityTrackerLabelPlugin, YearEdgePlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            layout: {
                padding: {
                    top: 45,bottom: 30 
                }
            },
            scales: {
                x: {
                    stacked: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#BFBFBF"
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: 20,
                        callback: (value) => value + '%'
                    },
                    grid: {
                        color: "rgba(255,255,255,0.1)",
                        borderDash: [6, 6]
                    }
                }
            },
            plugins: {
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
                        usePointStyle: true, // ⬅️ biar bisa bulat
                    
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
                                    pointStyle: 'circle', // ⬅️ bulat
                                    rotation: 0
                                };
                            }
                        }
                    }
            }
        }
    });
    /* ==========================================
       FETCH DATA & UPDATE CHART
    ========================================== */
    fetch(urlSystemAvailability)
        .then(response => response.json())
        .then(res => {
            if (res) {
                // 1. Update Labels
                SystemAvailabilityTrackerChart.data.labels = res.labels;

                // 2. Perhatikan KEY nya: gunakan 'efor' dan 'eaf' sesuai JSON
                SystemAvailabilityTrackerChart.data.datasets[0].data = res.eaf;
                SystemAvailabilityTrackerChart.data.datasets[1].data = res.efor;
                
                SystemAvailabilityTrackerChart.options.plugins.YearEdgePlugin = {
                    left: res.year_left,
                    right: res.year_right
                };
                

                // 3. Render Chart 
                SystemAvailabilityTrackerChart.update(); 
                // 4. Generate Legend 
                createCustomLegendTypeForSystemAvailabilityTracker(SystemAvailabilityTrackerChart);
            }
        })
        .catch(error => console.error('Error:', error));

    /* ==========================================
       CUSTOM LEGEND FUNCTION
    ========================================== */
    function createCustomLegendTypeForSystemAvailabilityTracker(chart) {
        const container = document.getElementById("SystemAvailabilityTrackerLegend");
        if (!container) return;
    
        container.innerHTML = "";
    
        // ✅ pakai urutan asli dataset (tanpa reverse)
        chart.data.datasets.forEach((ds, index) => {
    
            const item = document.createElement("div");
            item.className = "custom-legend-item";
    
            item.innerHTML = `
                <div class="custom-legend-color" style="background:${ds.backgroundColor}"></div>
                <span>${ds.label}</span>
            `;
    
            item.onclick = () => {
                chart.setDatasetVisibility(index, !chart.isDatasetVisible(index));
                chart.update();
                item.classList.toggle("hidden");
            };
    
            container.appendChild(item);
        });
    }
</script>


<script>
/* ======================================================
   SYSTEM RELIABILITY INSIGHT (FULL - FIXED)
   - Axis title: "Rate" & "No of Failure"
   - Y left ticks: percent (%)
   - Y right ticks: cases
   - Tooltip Failures: cases
   ====================================================== */

fetch("<?= base_url("home/getdatachartSystemReliabilityInsight/$date/$id_project") . $queryString  ?>")
  .then(res => res.json())
  .then(result => {

    const labels               = result.labels ?? [];
    const techAvailabilityData = result["Technical+Availability"] ?? [];
    const noOfFailuresData     = result["No_of_Failures"] ?? [];
    const reliabilityData      = result["Reliability"] ?? [];

    const cleanNums = (arr) =>
      (arr ?? [])
        .filter(v => v !== null && v !== '' && !Number.isNaN(Number(v)))
        .map(Number);

    const rateAll = [...cleanNums(techAvailabilityData), ...cleanNums(reliabilityData)];
    const caseAll = cleanNums(noOfFailuresData);

    const maxRateRaw = rateAll.length ? Math.max(...rateAll) : 100;
    const nonZeroRate = rateAll.filter(v => v > 0);
    const minRateRaw = nonZeroRate.length ? Math.min(...nonZeroRate) : 20;

    const minCaseRaw = caseAll.length ? Math.min(...caseAll) : 0;
    const maxCaseRaw = caseAll.length ? Math.max(...caseAll) : 0;

    const tickCount = 6;

    let yMin = maxRateRaw === 100 && minRateRaw === 100
      ? 20
      : Math.floor(minRateRaw - 5);

    let rateStep = 1;
    const rateRange = 100 - yMin;
    if (rateRange > 8)  rateStep = 2;
    if (rateRange > 20) rateStep = 5;

    let yMax = 100;

    let y1Min = Math.max(0, Math.floor(minCaseRaw));

    let caseStep = Math.ceil((maxCaseRaw - y1Min) / tickCount);
    const niceSteps = [1, 2, 5, 10, 20, 50, 100];
    caseStep = niceSteps.find(s => s >= caseStep) ?? Math.max(1, caseStep);

    let y1Max = y1Min + (caseStep * tickCount);
    while (y1Max < maxCaseRaw) y1Max += caseStep;

    function formatDecimal(value) {
      if (isNaN(value) || value === null) return '0,00';
      return Number(value).toFixed(2).replace('.', ',');
    }

    const reliabilityAxisLabelPlugin = {
      id: 'reliabilityAxisLabelPlugin',
      afterDraw: (chart) => {
        const { ctx, scales: { y, y1 } } = chart;
        if (!y || !y1) return;

        ctx.save();
        ctx.font = '12px Poppins';
        ctx.fillStyle = '#BFBFBF';

        ctx.textAlign = 'left';
        ctx.fillText("Rate", y.left, y.top - 20);

        ctx.textAlign = 'right';
        ctx.fillText("No of Failure", y1.right, y1.top - 20);

        ctx.restore();
      }
    };

    const ctxReliability = document.getElementById("SystemReliabilityInsightchart");
    if (!ctxReliability) {
      console.error("Canvas #SystemReliabilityInsightchart tidak ditemukan");
      return;
    }

    const SystemReliabilityInsightchart = new Chart(ctxReliability, {
      data: {
        labels: labels,
        datasets: [
          {
            type: 'line',
            label: "Tech Availability",
            data: techAvailabilityData,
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
            label: "Failures",
            data: noOfFailuresData,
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
            data: reliabilityData,
            backgroundColor: "#11B3A5",
            barThickness: 42,
            maxBarThickness: 42,
            categoryPercentage: 0.7,
            barPercentage: 1.0,
            borderRadius: 2,
            yAxisID: 'y'
          }
        ]
      },
      plugins: [reliabilityAxisLabelPlugin],
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        layout: {
          padding: {
            top: 60,
            right: 20,
            bottom: 25
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: "#BFBFBF", font: { size: 10 } }
          },
          y: {
          beginAtZero: false,
          min: yMin,
          max: yMax,
          ticks: {
            color: "#BFBFBF",
            stepSize: rateStep,
            callback: (v) => `${Math.round(v)}%`
          },
          grid: {
            color: "rgba(255,255,255,0.1)",
            borderDash: [5,5]
          }
        },
          y1: {
            position: 'right',
            beginAtZero: false,
            min: y1Min,
            max: y1Max,
            ticks: {
              color: "#BFBFBF",
              stepSize: caseStep,
              callback: (v) => `${v} cases`
            },
            grid: { drawOnChartArea: false }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
              usePointStyle: true,
              itemSort: function(a, b) {
                const order = {
                  "Reliability": 0,
                  "Failures": 1,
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
                    borderColor: context.dataset.backgroundColor,
                    backgroundColor: context.dataset.backgroundColor,
                    borderWidth: 0   // 🔥 ini penting biar gak ada outline
                  };
                },
                label: (ctx) => {
                  const label = ctx.dataset.label;
                  const val = ctx.parsed.y;
            
                  if (label === "Failures") {
                    return `${label}: ${val} cases`;
                  }
            
                  return `${label}: ${formatDecimal(val)}%`;
                }
              }
            }
        }
      }
    });

    function createReliabilityLegend(chart) {
      const container = document.getElementById("ReliabilityLegend");
      if (!container) return;
      container.innerHTML = "";

      [...chart.data.datasets].reverse().forEach((ds, i) => {
        const realIdx = chart.data.datasets.length - 1 - i;

        const item = document.createElement("div");
        item.className = "custom-legend-item";

        const color = ds.type === 'line' ? ds.borderColor : ds.backgroundColor;

        item.innerHTML = `
          <div class="custom-legend-color" style="background:${color}"></div>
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
  })
  .catch(err => {
    console.error("System Reliability Insight Error:", err);
  });
</script>




<script>
/* ======================================================
   SYSTEM OUTAGE HOURS TRACKER (REVISED)
   - Data per bulan tampil sebagai stacked segment
   - X axis dinamis mengikuti total terbesar
   - Legend tetap per bulan
   ====================================================== */

/* =========================
   1) WARNA
========================= */
const outageColors = [
  '#60000080', '#6E0303', '#7D0707', '#8B0A0A',
  '#9A0D0D', '#A81111', '#B71414', '#C51818',
  '#D41B1B', '#E21E1E', '#F12222', '#FF2525'
];

/* =========================
   2) PLUGIN GARIS DASHED DI ATAS X AXIS
========================= */
const dashedXAxisTopPlugin = {
  id: "dashedXAxisTopPlugin",
  afterDraw(chart, args, opts) {
    const { ctx, chartArea } = chart;
    if (!chartArea) return;

    ctx.save();
    ctx.strokeStyle = (opts && opts.color) ? opts.color : "rgba(255,255,255,0.15)";
    ctx.lineWidth   = (opts && opts.lineWidth) ? opts.lineWidth : 1;
    ctx.setLineDash((opts && opts.dash) ? opts.dash : [6, 6]);

    const yPix = chartArea.bottom;
    ctx.beginPath();
    ctx.moveTo(chartArea.left, yPix);
    ctx.lineTo(chartArea.right, yPix);
    ctx.stroke();

    ctx.restore();
  }
};

/* =========================
   3) PLUGIN YEAR EDGE (kiri/kanan)
========================= */
const YearEdgePluginOutage = {
  id: 'YearEdgePluginOutage',
  afterDraw(chart, args, opts) {
    if (!opts || !opts.show) return;
    if (opts.left == null || opts.right == null) return;

    const { ctx, chartArea, scales } = chart;
    const x = scales?.x;
    if (!chartArea || !x) return;

    ctx.save();
    ctx.fillStyle = "#BFBFBF";
    ctx.font = "12px Poppins";
    ctx.textBaseline = "top";

    const y = x.bottom + 10;
    const inset = 14;

    ctx.textAlign = "left";
    ctx.fillText(String(opts.left), chartArea.left + inset, y);

    ctx.textAlign = "right";
    ctx.fillText(String(opts.right), chartArea.right - inset, y);

    ctx.restore();
  }
};

Chart.register(dashedXAxisTopPlugin, YearEdgePluginOutage);

/* =========================
   4) INIT CHART
========================= */
const canvasOutage = document.getElementById('SystemOutageHoursTrackerChart');

if (!canvasOutage) {
  console.error("Canvas #SystemOutageHoursTrackerChart tidak ditemukan");
} else {
  const ctxOutage = canvasOutage.getContext('2d');

  const SystemOutageHoursTrackerChart = new Chart(ctxOutage, {
    type: 'bar',
    data: {
      labels: ['FOH', 'MOH', 'POH'],
      datasets: []
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: {
          bottom: 55
        }
      },
      scales: {
        x: {
          stacked: true,
          min: 0,
          max: 100,
          ticks: {
            color: '#BFBFBF',
            stepSize: 10,
            callback: (value) => String(value).padStart(2, '0')
          },
          grid: {
            display: false,
            drawOnChartArea: false
          },
          border: { display: false }
        },
        y: {
          stacked: true,
          ticks: { color: '#BFBFBF' },
          grid: { display: false },
          border: { display: false }
        }
      },
      plugins: {
        dashedXAxisTopPlugin: {
          color: "#A8A6A6",
          dash: [6, 6],
          lineWidth: 1
        },
        YearEdgePluginOutage: {
          show: false,
          left: null,
          right: null
        },
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(ctx) {
              const value = Number(ctx.raw ?? 0);
              const formatted = value.toFixed(2).replace('.', ',');
              return `${ctx.dataset.label}: ${formatted} Hours`;
            }
          }
        }
      }
    }
  });

  /* =========================
     5) ALIGN LEGEND
  ========================= */
  function alignLegendToChart() {
    const legend = document.getElementById('OutageLegend');
    const chartArea = SystemOutageHoursTrackerChart.chartArea;
    if (!legend || !chartArea) return;

    legend.style.width = (chartArea.right - chartArea.left) + 'px';
    legend.style.marginLeft = chartArea.left + 'px';
  }

  /* =========================
     6) CUSTOM LEGEND
  ========================= */
  function generateOutageLegend(monthList) {
    const legendContainer = document.getElementById('OutageLegend');
    if (!legendContainer) return;

    legendContainer.innerHTML = "";

    const isFewMonths = monthList.length <= 11;

    if (!isFewMonths) {
      monthList.forEach((month, i) => {
        const block = document.createElement('div');
        block.className = 'legend-block';
        block.style.background = outageColors[i] || outageColors[outageColors.length - 1];

        block.onclick = () => {
          const meta = SystemOutageHoursTrackerChart.getDatasetMeta(i);
          meta.hidden = !meta.hidden;
          block.style.opacity = meta.hidden ? '0.35' : '1';
          SystemOutageHoursTrackerChart.update();
        };

        legendContainer.appendChild(block);
      });

      const labelRow = document.createElement('div');
      labelRow.style.gridColumn = "1 / -1";
      labelRow.style.display = "grid";
      labelRow.style.gridTemplateColumns = `repeat(${monthList.length}, 1fr)`;
      labelRow.style.marginTop = "4px";

      monthList.forEach((month) => {
        const lbl = document.createElement('div');
        lbl.className = 'legend-label';
        lbl.textContent = (month || "").slice(0, 3);
        labelRow.appendChild(lbl);
      });

      legendContainer.appendChild(labelRow);
      return;
    }

    const blockRow = document.createElement('div');
    blockRow.style.gridColumn = "1 / -1";
    blockRow.style.display = "grid";
    blockRow.style.gridTemplateColumns = `repeat(${monthList.length}, 1fr)`;
    blockRow.style.width = "100%";

    monthList.forEach((month, i) => {
      const block = document.createElement('div');
      block.className = 'legend-block';
      block.style.background = outageColors[i] || outageColors[outageColors.length - 1];
      block.style.width = "100%";
      block.style.maxWidth = "unset";

      block.onclick = () => {
        const meta = SystemOutageHoursTrackerChart.getDatasetMeta(i);
        meta.hidden = !meta.hidden;
        block.style.opacity = meta.hidden ? '0.35' : '1';
        SystemOutageHoursTrackerChart.update();
      };

      blockRow.appendChild(block);
    });

    legendContainer.appendChild(blockRow);

    const labelRow = document.createElement('div');
    labelRow.style.gridColumn = "1 / -1";
    labelRow.style.display = "grid";
    labelRow.style.gridTemplateColumns = `repeat(${monthList.length}, 1fr)`;
    labelRow.style.gap = "24px";
    labelRow.style.marginTop = "4px";
    labelRow.style.width = "100%";

    monthList.forEach((month) => {
      const lbl = document.createElement('div');
      lbl.className = 'legend-label';
      lbl.textContent = (month || "").slice(0, 3);
      lbl.style.textAlign = "center";
      lbl.style.width = "100%";
      labelRow.appendChild(lbl);
    });

    legendContainer.appendChild(labelRow);
  }

  /* =========================
     7) FETCH DATA
  ========================= */
  const urlOutage = "<?= base_url("home/getdatachartSystemOutageHoursTracker/$date/$id_project") . $queryString ?>";

  fetch(urlOutage)
    .then(res => res.json())
    .then(res => {
      const monthLabels = res.months ?? [];
      const len = monthLabels.length;
      const colors = outageColors.slice(0, len);

      // dataset per bulan -> ditumpuk ke FOH/MOH/POH
      const datasets = monthLabels.map((month, i) => ({
        label: month,
        data: [
          Number(res.FOH?.[i] ?? 0),
          Number(res.MOH?.[i] ?? 0),
          Number(res.POH?.[i] ?? 0)
        ],
        backgroundColor: colors[i] || outageColors[outageColors.length - 1],
        hoverBackgroundColor: colors[i] || outageColors[outageColors.length - 1],
        barThickness: 25,
        stack: 'outage'
      }));

      // hitung total per row untuk max axis
      const totalFOH = (res.FOH ?? []).reduce((sum, val) => sum + (Number(val) || 0), 0);
      const totalMOH = (res.MOH ?? []).reduce((sum, val) => sum + (Number(val) || 0), 0);
      const totalPOH = (res.POH ?? []).reduce((sum, val) => sum + (Number(val) || 0), 0);

      const rowMax = Math.max(totalFOH, totalMOH, totalPOH, 10);

      let stepSize = 2;
      if (rowMax > 20) stepSize = 5;
      if (rowMax > 50) stepSize = 10;
      if (rowMax > 100) stepSize = 20;

      const xMax = Math.ceil(rowMax / stepSize) * stepSize;

      SystemOutageHoursTrackerChart.options.scales.x.max = xMax;
      SystemOutageHoursTrackerChart.options.scales.x.ticks.stepSize = stepSize;
      SystemOutageHoursTrackerChart.data.datasets = datasets;

      const showYearEdge =
        res.year_left != null &&
        res.year_right != null &&
        String(res.year_left) !== "" &&
        String(res.year_right) !== "" &&
        String(res.year_left) !== String(res.year_right);

      SystemOutageHoursTrackerChart.options.plugins.YearEdgePluginOutage = {
        show: showYearEdge,
        left: res.year_left,
        right: res.year_right
      };

      SystemOutageHoursTrackerChart.update();

      generateOutageLegend(monthLabels);
      setTimeout(() => alignLegendToChart(), 0);
    })
    .catch(err => console.error("System Outage Hours Tracker Error:", err));

  window.addEventListener('resize', () => {
    setTimeout(() => alignLegendToChart(), 0);
  });
}

</script>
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