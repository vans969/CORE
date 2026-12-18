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
</style>
<div class="page-header d-print-none">
    <!-- line 1 -->
    <div class="col-12" style="margin-top: 18px;">
        <div class="card-custom">
            <div class="body">
                <div class="head d-flex justify-content-between align-items-center mb-3">
                    <span style="font-size:24px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Overview</span>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 137px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-energy-deliverd.svg') ?>"
                                        alt=""
                                        width="24"
                                        height="24">
                                    <span>Energy Delivered</span>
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

                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        49.298 <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">Kwh</span>
                                    </span>
                                    <div class="d-flex align-items-center" style="margin-top: 8px;">
                                        <span style="font-size: 10px; font-weight: 400; color: #774F0A; display: inline-flex; align-items: center; gap: 4px;">
                                            <img src="<?= base_url('public/icon/dashboard/ic-up-delivery.svg') ?>"
                                                alt=""
                                                width="12"
                                                height="12">
                                            <span>+5.2% vs yesterday</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 137px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-energy-achievement.svg') ?>"
                                        alt=""
                                        width="24"
                                        height="24">
                                    <span>Energy Achievement</span>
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
                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        149.298 / 200.502 <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">Kwh</span>
                                    </span>
                                </div>
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <span style="font-size: 10px; color: #808692;">86%</span>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>14%</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px;">
                                            <div class="w-100 mt-1" style="background-color: #C74605; border-radius: 10px; height: 4px;">
                                                <div class="w3" style="height:4px; width:86%; background: #2C65EB; border-radius: 10px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card" style="background: #0B0B0D; border-radius: 6px; padding: 18px; height: 137px;">
                            <div class="body">
                                <span style="font-size: 16px; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                                    <img src="<?= base_url('public/icon/dashboard/ic-accumulative-achievement.svg') ?>"
                                        alt=""
                                        width="24"
                                        height="24">
                                    <span>Accumulative Achievement</span>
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
                                <div class="text" style="margin-top: 10px;">
                                    <span style="font-size: 18px; font-weight: 600; color: #fff; margin-right: 4px;">
                                        250.251 / 500.502 <span class="mb-0" style="font-size: 14px; font-weight: 600; color: #696969;">Kwh</span>
                                    </span>
                                </div>
                                <div class="body" style="flex-direction: column;">
                                    <div class="row">
                                        <div class="col">
                                            <span style="font-size: 10px; color: #808692;">86%</span>
                                        </div>
                                        <div class="col-auto align-items-center d-flex">
                                            <div class="value" style="font-size: 10px; color: #808692;">
                                                <span>14%</span>
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top: 1px;">
                                            <div class="w-100 mt-1" style="background-color: #C74605; border-radius: 10px; height: 4px;">
                                                <div class="w3" style="height:4px; width:86%; background: #2C65EB; border-radius: 10px;"></div>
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
                    <div class="row">
                        <div class="col-3">
                            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">
                                <div class="body">
                                    <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                                        <img src="<?= base_url('public/icon/overview/ic-critical.svg') ?>" alt="" width="24" height="24">
                                        <span>Critical</span>
                                        <span style="font-size: 18px; color: #fff; font-weight: 600;">1</span>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Total electrical energy delivered by all monitored sites."
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">
                                <div class="body">
                                    <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                                        <img src="<?= base_url('public/icon/overview/ic-critical.svg') ?>" alt="" width="24" height="24">
                                        <span>Critical</span>
                                        <span style="font-size: 18px; color: #fff; font-weight: 600;">1</span>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Total electrical energy delivered by all monitored sites."
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">
                                <div class="body">
                                    <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                                        <img src="<?= base_url('public/icon/overview/ic-warning.svg') ?>" alt="" width="24" height="24">
                                        <span>Critical</span>
                                        <span style="font-size: 18px; color: #fff; font-weight: 600;">1</span>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Total electrical energy delivered by all monitored sites."
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card" style="background: #0B0B0D; border-radius: 8px; padding: 8px; width: 129px; height: 43px; position: relative;">
                                <div class="body">
                                    <span style="font-size: 12px; color: #fff; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                                        <img src="<?= base_url('public/icon/overview/ic-warning.svg') ?>" alt="" width="24" height="24">
                                        <span>Critical</span>
                                        <span style="font-size: 18px; color: #fff; font-weight: 600;">1</span>
                                    </span>

                                    <img src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Total electrical energy delivered by all monitored sites."
                                        width="10"
                                        height="10"
                                        style="cursor: pointer; position: absolute; top: 8px; right: 8px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flow-diagram p-0" style="display: flex; justify-content: center; background: #121212;">
                        <svg viewBox="0 0 900 650" width="100%" height="450">
                            <defs>
                                <style>
                                    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

                                    .flow-line {
                                        fill: none;
                                        stroke: #4a4a4a;
                                        stroke-width: 2.5;
                                        stroke-dasharray: 10;
                                        animation: flow 2s linear infinite;
                                    }

                                    @keyframes flow {
                                        from {
                                            stroke-dashoffset: 20;
                                        }

                                        to {
                                            stroke-dashoffset: 0;
                                        }
                                    }

                                    .label {
                                        fill: #6b6b6b;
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
                                        fill: #6b6b6b;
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
                                        stroke: #6b6b6b;
                                        stroke-width: 1.5;
                                    }
                                </style>
                            </defs>

                            <line x1="220" y1="460" x2="400" y2="240" class="flow-line" />
                            <line x1="680" y1="460" x2="500" y2="240" class="flow-line" />
                            <path d="M220 490 Q450 620 680 490" class="flow-line" />

                            <g transform="translate(335, 95)">
                                <text x="0" y="0" class="value">300.297</text>
                                <text x="85" y="0" class="unit">kW</text>
                                <line x1="115" y1="-18" x2="115" y2="5" class="separator" />
                                <text x="125" y="0" class="label">Current Power</text>
                            </g>

                            <g transform="translate(20, 420)">
                                <text x="0" y="0" class="value">--</text>
                                <text x="30" y="0" class="unit">kW</text>
                                <line x1="60" y1="-18" x2="60" y2="5" class="separator" />
                                <text x="70" y="0" class="label">Output Power</text>
                            </g>

                            <g transform="translate(680, 420)">
                                <text x="0" y="0" class="value">300.297</text>
                                <text x="85" y="0" class="unit">kW</text>
                                <line x1="115" y1="-18" x2="115" y2="5" class="separator" />
                                <text x="125" y="0" class="label">Current Power</text>
                            </g>

                            <image href="<?= base_url('public/icon/overview/ic-load.svg') ?>" x="370" y="110" width="150" height="150" />
                            <text x="365" y="225" text-anchor="end" class="node-label">Load</text>

                            <image href="<?= base_url('public/icon/overview/ic-pv.svg') ?>" x="120" y="390" width="150" height="150" />
                            <text x="195" y="555" text-anchor="middle" class="node-label">PV</text>

                            <image href="<?= base_url('public/icon/overview/ic-grid.svg') ?>" x="640" y="355" width="150" height="150" />
                            <text x="715" y="520" text-anchor="middle" class="node-label">Grid</text>

                        </svg>
                    </div>
                    <div class="row justify-content-center" style="gap: 12px;">

                        <!-- Performance Ratio -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px; width:231px; height:40px; display:flex; align-items:center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/overview/ic-pr.svg') ?>" width="24" height="24">
                                    <span style="font-size:12px;color:#858585;font-weight:500;">
                                        Performance Ratio
                                    </span>
                                    <span style="font-size:16px; color: #fff; font-weight:500; margin-left:12px;">
                                        51,7%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- EAF -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px; width:140px; height:40px; display: flex; align-items: center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/overview/ic-eaf.svg') ?>" width="24" height="24">
                                    <span style="font-size:12px;color:#858585;font-weight:500;">
                                        EAF
                                    </span>
                                    <span style="font-size:16px;color:#fff;font-weight:500;margin-left:12px;">
                                        51,7%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Reliability -->
                        <div class="col-auto">
                            <div class="card"
                                style="background: #0B0B0D; border-radius:8px; padding:8px 12px; width:162px; height:40px; display:flex; align-items:center;">
                                <div style="display:flex;align-items:center;gap:8px;white-space:nowrap;">
                                    <img src="<?= base_url('public/icon/overview/ic-reability.svg') ?>" width="24" height="24">
                                    <span style="font-size:12px;color:#858585;font-weight:500;">
                                        Reliability
                                    </span>
                                    <span style="font-size:16px;color:#fff;font-weight:500;margin-left:12px;">
                                        51,7%
                                    </span>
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
                        <div>
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">Energy Tracker</span>
                        </div>

                        <div class="d-flex">
                            <div id="energy-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="daily">Daily</button>
                                <button class="btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="EnergyTrackerChart" width="566" height="172"></canvas>
                    </div>
                    <div id="energyLegend" class="custom-legend"></div>
                </div>
            </div>
            <div class="card-custom" style="height: 305px;">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center">
                        <div>
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Performance Insight</span>
                        </div>

                        <div class="d-flex">
                            <div id="system-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col mt-3 d-flex justify-content-center">
                    <canvas id="SystemPerformanceInsightChart" width="566" height="172"></canvas>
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
                        <div>
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Availability Tracker</span>
                        </div>

                        <div class="d-flex">
                            <div id="system-availability-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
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
                        <div>
                            <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Period Hours Tracker</span>
                        </div>

                        <div class="d-flex">
                            <div id="system-period-hours-filter"
                                style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                                <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                                <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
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
                    <div>
                        <span style="font-size: 20px; color: #fff; font-weight:600; line-height: 100%; letter-spacing: 0.2px;">System Reliability Insight</span>
                    </div>

                    <div class="d-flex">
                        <div id="System-Reliability-Insight-filter"
                            style="border: 1px solid #E9EAEB0D; border-radius: 6px; padding:4px; background-color: #151418; margin-right:12px;">
                            <button class="btn-epc-cost-filter active-btn-epc-cost-filter" data-filter="monthly">Monthly</button>
                            <button class="btn-epc-cost-filter" data-filter="annual">Annual</button>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>




<script>
    const energyFilterData = {
        daily: {
            labels: ["06.00", "07.00", "08.00", "09.00", "10.00", "11.00", "12.00", "13.00", "14.00", "15.00", "16.00", "17.00", "18.00"],
            datasets: [{
                    label: "Energy Delivered",
                    type: "line",
                    data: [40, 25, 32, 12, 42, 20, 10, 28, 48, 47, 52, 50, 22],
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
                    pointRadius: 5,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#0057EB"
                },
                {
                    label: "Energy Potential",
                    type: "line",
                    data: [78, 50, 45, 30, 72, 45, 20, 38, 78, 60, 85, 82, 38],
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
                    pointRadius: 5,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#F95607"
                }
            ]
        },

        monthly: {
            labels: Array.from({
                length: 31
            }, (_, i) => i + 1),
            datasets: [{
                    label: "Production Energy",
                    type: "line",
                    data: [45, 52, 48, 60, 55, 40, 35, 50, 58, 62, 55, 48, 50, 53, 55, 60, 65, 58, 50, 45, 48, 52, 55, 60, 58, 55, 50, 48, 52, 55, 50],
                    borderColor: "#A05344",
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#A05344",
                    tension: 0.45
                },
                {
                    label: "Min Delivered Energy",
                    type: "line",
                    data: [10, 5, 12, 8, 4, 5, 50, 20, 12, 23, 12, 39, 12, 23, 23, 23, 23, 2, 10, 20, 23, 12, 34, 24, 34, 56, 54, 23, 12, 23, 45],
                    borderColor: "#1EFF00",
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#1EFF00",
                    tension: 0.45
                },
                {
                    label: "Energy Delivered",
                    type: "bar",
                    data: Array.from({
                        length: 31
                    }, () => Math.floor(Math.random() * 80)),
                    backgroundColor: "#0057EB"
                },
                {
                    label: "Energy Potential",
                    type: "bar",
                    data: Array.from({
                        length: 31
                    }, () => Math.floor(Math.random() * 90)),
                    backgroundColor: "#F95607"
                }
            ]
        },

        annual: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                    label: "Energy Delivered",
                    type: "bar",
                    data: [200, 180, 210, 190, 230, 240, 250, 260, 245, 230, 220, 210],
                    backgroundColor: "#0057EB"
                },
                {
                    label: "Energy Potential",
                    type: "bar",
                    data: [220, 200, 230, 210, 260, 270, 290, 300, 280, 260, 250, 240],
                    backgroundColor: "#F95607"
                },
                {
                    label: "Energy Target",
                    type: "line",
                    data: Array(12).fill(240),
                    borderColor: "#FFD41D",
                    tension: 0.4
                }
            ]
        }
    };

    /* =====================
       UNIT LABEL PLUGIN
    ===================== */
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

    /* =====================
       CHART INSTANCE
    ===================== */
    let EnergyTrackerChart = null;

    /* =====================
       RENDER FUNCTION
    ===================== */
    function renderEnergyChart(filter) {
        const canvas = document.getElementById("EnergyTrackerChart");
        const cfg = energyFilterData[filter];
        if (!canvas || !cfg) return;

        if (EnergyTrackerChart) {
            EnergyTrackerChart.destroy();
        }

        EnergyTrackerChart = new Chart(canvas, {
            type: "line",
            data: {
                labels: cfg.labels,
                datasets: cfg.datasets
            },
            plugins: [unitLabelPlugin],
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
                            stepSize: 20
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
                        callbacks: {
                            label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y} kWh`
                        }
                    }
                }
            }
        });

        function createEnergyLegend(chart) {
            const container = document.getElementById("energyLegend");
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


        createEnergyLegend(EnergyTrackerChart);
    }


    /* =====================
       FILTER BUTTON
    ===================== */
    document.querySelectorAll('#energy-filter .btn-epc-cost-filter')
        .forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#energy-filter .btn-epc-cost-filter')
                    .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));

                btn.classList.add('active-btn-epc-cost-filter');
                renderEnergyChart(btn.dataset.filter);
            });
        });

    /* =====================
       INIT (DEFAULT DAILY)
    ===================== */
    renderEnergyChart('daily');
</script>


<script>
    const performanceFilterData = {
        monthly: {
            labels: Array.from({
                    length: 28
                }, (_, i) =>
                String(i + 1).padStart(2, "0")
            ),
            datasets: [{
                    label: "Actual Performance Ratio",
                    data: [
                        60, 55, 60, 55, 35, 75, 55, 45, 55, 60, 85, 55, 60, 70,
                        75, 95, 60, 78, 90, 60, 78, 45, 85, 82, 65, 20, 35, 65
                    ],
                    borderColor: "#4D8FFF",
                    fill: false,
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#4D8FFF",
                    pointBorderWidth: 2
                },
                {
                    label: "Target Performance Ratio",
                    data: [
                        35, 40, 10, 45, 15, 22, 42, 35, 28, 30, 30, 15, 25, 20,
                        20, 42, 28, 40, 55, 28, 25, 18, 42, 25, 20, 12, 8, 22
                    ],
                    borderColor: "#FFD41D",
                    fill: false,
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2
                }
            ]
        },

        annual: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                    label: "Actual Performance Ratio",
                    data: [60, 55, 60, 55, 35, 75, 55, 45, 55, 60, 85, 55],
                    borderColor: "#4D8FFF",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#4D8FFF",
                    pointBorderWidth: 2
                },
                {
                    label: "Target Performance Ratio",
                    data: [35, 40, 10, 45, 15, 22, 42, 35, 28, 30, 30, 15],
                    borderColor: "#FFD41D",
                    borderWidth: 2,
                    tension: 0.45,
                    fill: false,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#FFD41D",
                    pointBorderWidth: 2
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
            ctx.fillText("Rate", y.left, y.top - 10);
            ctx.restore();
        }
    };

    /* =====================
       CHART INSTANCE
    ===================== */
    let SystemPerformanceInsightChart = null;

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

        SystemPerformanceInsightChart = new Chart(canvas, {
            type: "line",
            data: {
                labels: cfg.labels,
                datasets: cfg.datasets
            },
            plugins: [rateLabelPlugin],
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
                            stepSize: 20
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
                        callbacks: {
                            // Mengubah kWh menjadi % karena ini adalah Performance Ratio
                            label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y}%`
                        }
                    }
                }
            }
        });

        // FUNGSI LEGEND HARUS DIPANGGIL DENGAN NAMA YANG SAMA
        createSystemPerformanceLegend(SystemPerformanceInsightChart);
    }

    // Pindahkan fungsi ini ke luar atau pastikan namanya konsisten
    function createSystemPerformanceLegend(chart) {
        const container = document.getElementById("systemPerformanceLegend");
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


    /* =====================
       FILTER BUTTON
    ===================== */
    document.querySelectorAll('#system-filter .btn-epc-cost-filter')
        .forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#system-filter .btn-epc-cost-filter')
                    .forEach(b => b.classList.remove('active-btn-epc-cost-filter'));

                btn.classList.add('active-btn-epc-cost-filter');
                renderSystemPerformanceInsightChart(btn.dataset.filter);
            });
        });

    /* =====================
       INIT (DEFAULT DAILY)
    ===================== */
    renderSystemPerformanceInsightChart('monthly');
</script>




<script>
    const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    /* ==========================================
       1. DATA & FILTER CONFIG (System Period Hours)
       ========================================== */
    const SystemPeriodHoursDatafilters = {
        monthly: {
            labels: Array.from({
                length: 28
            }, (_, i) => String(i + 1).padStart(2, "0")),
            datasets: [{
                    label: "AH",
                    data: Array(28).fill(0).map(() => Math.floor(Math.random() * 50) + 40),
                    backgroundColor: "#F2E713",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "UAH",
                    data: Array(28).fill(0).map(() => Math.floor(Math.random() * 20) + 10),
                    backgroundColor: "#DD4B0C",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "RSH",
                    data: Array(28).fill(0).map(() => Math.floor(Math.random() * 10) + 5),
                    backgroundColor: "#A12424",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        annual: {
            labels: months,
            datasets: [{
                    label: "AH",
                    data: [15, 28, 20, 15, 20, 18, 25, 15, 15, 15, 15, 18],
                    backgroundColor: "#F2E713",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "UAH",
                    data: [20, 32, 24, 18, 22, 20, 28, 18, 18, 18, 18, 20],
                    backgroundColor: "#DD4B0C",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "RSH",
                    data: [22, 32, 24, 16, 22, 20, 28, 22, 20, 20, 20, 20],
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
            labels: Array.from({
                length: 28
            }, (_, i) => String(i + 1).padStart(2, "0")),
            datasets: [{
                    label: "EAF",
                    data: Array(28).fill(0).map(() => Math.floor(Math.random() * 30) + 60),
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: Array(28).fill(0).map(() => Math.floor(Math.random() * 10)),
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
        },
        annual: {
            labels: months,
            datasets: [{
                    label: "EAF",
                    data: [30, 45, 35, 25, 32, 28, 40, 28, 28, 28, 28, 28],
                    backgroundColor: "#00CBF5",
                    stack: 'stack1',
                    borderRadius: 2
                },
                {
                    label: "EFOR",
                    data: [30, 48, 35, 25, 35, 30, 42, 30, 30, 30, 30, 30],
                    backgroundColor: "#E62727",
                    stack: 'stack1',
                    borderRadius: 2
                }
            ]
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
            ctx.fillText("Hours", y.left, y.top - 15);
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
            ctx.fillText("%", y.left, y.top - 15);
            ctx.restore();
        }
    };

    /* =====================
       RENDER FUNCTIONS
    ===================== */
    let periodChartInstance = null;
    let availabilityChartInstance = null;

    function renderPeriodChart(filter) {
        const ctx = document.getElementById("SystemPeriodHourshart");
        if (periodChartInstance) periodChartInstance.destroy();

        periodChartInstance = new Chart(ctx, {
            type: 'bar',
            data: SystemPeriodHoursDatafilters[filter],
            plugins: [hoursPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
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
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true, // AKTIFKAN tooltip bawaan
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
                        callbacks: {
                            // Kustomisasi teks di dalam tooltip default
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y + ' Hours';
                                }
                                return label;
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
        if (availabilityChartInstance) availabilityChartInstance.destroy();

        availabilityChartInstance = new Chart(ctx, {
            type: 'bar',
            data: SystemAvailabilityTrackerDatafilters[filter],
            plugins: [percentPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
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
                        grid: {
                            color: "rgba(255,255,255,0.1)",
                            borderDash: [6, 6]
                        },
                        ticks: {
                            color: "#BFBFBF",
                            callback: (v) => v + '%'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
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
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}%`;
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
       FILTER EVENT LISTENERS
    ===================== */
    // Listener untuk System Availability
    document.querySelectorAll('#system-availability-filter .btn-epc-cost-filter').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#system-availability-filter .btn-epc-cost-filter').forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            btn.classList.add('active-btn-epc-cost-filter');
            renderAvailabilityChart(btn.dataset.filter);
        });
    });

    // Listener untuk System Period Hours
    document.querySelectorAll('#system-period-hours-filter .btn-epc-cost-filter').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#system-period-hours-filter .btn-epc-cost-filter').forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
            btn.classList.add('active-btn-epc-cost-filter');
            renderPeriodChart(btn.dataset.filter);
        });
    });

    /* =====================
       INITIALIZE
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
            labels: Array.from({
                length: 28
            }, (_, i) => String(i + 1).padStart(2, "0")),
            tech: Array.from({
                length: 28
            }, () => Math.floor(Math.random() * 50) + 50),
            failures: Array.from({
                length: 28
            }, () => Math.floor(Math.random() * 20)),
            reliability: Array.from({
                length: 28
            }, () => Math.floor(Math.random() * 40) + 60)
        },
        annual: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            tech: [45, 62, 88, 80, 50, 100, 40, 55, 80, 15, 25, 18],
            failures: [32, 42, 12, 10, 52, 35, 12, 98, 75, 58, 18, 35],
            reliability: [65, 100, 78, 55, 72, 65, 90, 63, 63, 63, 63, 63]
        }
    };

    /* ======================================================
       === 2. PLUGIN LABEL SUMBU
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
            ctx.fillText("%", y.left, y.top - 15);
            ctx.textAlign = 'right';
            ctx.fillText("Failures", y1.right, y1.top - 15);
            ctx.restore();
        }
    };

    /* ======================================================
       === 3. INIT CHART (Set to Monthly by Default)
       ====================================================== */
    const ctxReliability = document.getElementById("SystemReliabilityInsightchart");
    const SystemReliabilityInsightchart = new Chart(ctxReliability, {
        type: 'bar',
        data: {
            // MENGGUNAKAN DATA MONTHLY UNTUK TAMPILAN AWAL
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
                    yAxisID: 'y'
                },
                {
                    type: 'line',
                    label: "No of Failures",
                    data: reliabilityFilterData.monthly.failures,
                    borderColor: "#A1112D",
                    backgroundColor: "#A1112D",
                    tension: 0,
                    pointRadius: 4,
                    pointBackgroundColor: "#fff",
                    pointBorderWidth: 2,
                    yAxisID: 'y1'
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
                    top: 30,
                    right: 20
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#BFBFBF",
                        font: {
                            size: 10
                        }
                    }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: 20
                    },
                    grid: {
                        color: "rgba(255,255,255,0.1)",
                        borderDash: [5, 5]
                    }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: 20
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(20, 20, 20, 0.9)',
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            let unit = context.datasetIndex === 1 ? '' : '%';
                            return ` ${label}: ${context.parsed.y}${unit}`;
                        }
                    }
                }
            }
        }
    });

    /* ======================================================
       === 4. CUSTOM LEGEND
       ====================================================== */
    function createReliabilityLegend(chart) {
        const container = document.getElementById("ReliabilityLegend");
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

    createReliabilityLegend(SystemReliabilityInsightchart);

    /* ======================================================
       === 5. FILTER LOGIC
       ====================================================== */
    document.addEventListener('DOMContentLoaded', () => {
        const filterWrapper = document.getElementById('System-Reliability-Insight-filter');
        if (!filterWrapper) return;

        const buttons = filterWrapper.querySelectorAll('.btn-epc-cost-filter');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                buttons.forEach(b => b.classList.remove('active-btn-epc-cost-filter'));
                btn.classList.add('active-btn-epc-cost-filter');

                const filterMode = btn.dataset.filter;
                const newData = reliabilityFilterData[filterMode];

                // Update data secara dinamis
                SystemReliabilityInsightchart.data.labels = newData.labels;
                SystemReliabilityInsightchart.data.datasets[0].data = newData.tech;
                SystemReliabilityInsightchart.data.datasets[1].data = newData.failures;
                SystemReliabilityInsightchart.data.datasets[2].data = newData.reliability;

                SystemReliabilityInsightchart.update();
                // Legend di-refresh agar sinkron jika ada dataset yang sedang disembunyikan
                createReliabilityLegend(SystemReliabilityInsightchart);
            });
        });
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




<?= $this->endSection(); ?>