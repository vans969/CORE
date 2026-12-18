<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
    .card-custom {
        background-color: #151418;
        border: 1px solid #1D2129;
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


    /* ========== WRAPPER CALENDAR ========== */
    .calendar-dark {
        background: #101015;
        border: 1px solid transparent;
        width: 100%;
        height: 650px;
        padding: 5px;
        box-sizing: border-box;
        overflow: hidden;
    }

    /* FullCalendar menyesuaikan wrapper */
    #calendar_detail {
        width: 100%;
        height: 100%;
    }

    /* Header hari (Sun–Sat) */
    .fc-col-header-cell-cushion {
        color: #ffffff !important;
        font-weight: 600;
    }


    /* ========== GARIS BORDER GRID ========== */
    .fc-theme-standard td,
    .fc-theme-standard th {
        border: 1px solid #1D2129 !important;
        /* --> warna sama semua */
    }

    /* Cell hari */
    .fc-daygrid-day {
        background: #121316 !important;
    }

    /* Angka tanggal */
    .fc-daygrid-day-number {
        color: #A0A3A8 !important;
        font-weight: 600;
    }


    /* ========== HIGHLIGHT FULL BLOCK JIKA ADA EVENT ========== */
    .fc-day-has-event {
        background: #191128 !important;
    }


    /* ========== EVENT DEFAULT FC DIMATIKAN ========== */
    .fc-daygrid-event-harness .fc-event {
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        box-shadow: none !important;
    }


    /* ========== CUSTOM EVENT CARD ========== */
    .my-event-card {
        background: #F7F8FA1A;
        border: 0.5px solid #DEE6ED1A;
        padding: 8px;
        border-radius: 8px;
        color: #ffffff;
        font-size: 11px;
        margin-top: 4px;
    }

    .my-event-label {
        color: #7a7a7a;
        font-size: 9px;
        margin-bottom: 2px;
    }



    /* ---- Calendar wrapper layout ---- */
    .calendar-wrapper {
        display: block;
        margin-bottom: 10px;
    }

    /* ---- Calendar base ---- */
    #calendar {
        color: #fff;
        font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    /* ---- Header weekday ---- */
    .calendar-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        margin-bottom: 6px;
    }

    .calendar-weekdays .weekday {
        font-size: 11px;
        color: #B9B9C3;
        text-align: center;
    }

    /* ---- Grid utama kalender ---- */
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
    }

    /* ---- Setiap kotak hari ---- */
    .calendar-day {
        position: relative;
        background: #1C1B20;
        border: 1px solid #FFFFFF14;
        border-radius: 5px;
        min-height: 34px;
        padding: 4px;
        cursor: default;
        transition: border-color 0.15s ease, transform 0.06s ease;
    }

    .calendar-day:hover {
        border-color: #6C5DD3;
    }

    .calendar-day .date-number {
        font-size: 11px;
        color: #EAEAF2;
        font-weight: 500;
    }

    .calendar-day.out-month .date-number {
        color: #7A7A85;
    }

    .calendar-day.today {
        border-color: #6C5DD3;
        box-shadow: 0 0 0 1px #6C5DD3 inset;
    }

    /* ---- Titik event ---- */
    .calendar-day.has-events .event-dot {
        position: absolute;
        right: 4px;
        bottom: 4px;
        width: 4px;
        height: 4px;
        background: #40C4FF;
        border-radius: 50%;
    }

    /* ---- Tooltip ---- */
    /* ---- Tooltip Baru (Berada di Body) ---- */
    .tooltip {
        position: fixed;
        background: #24232A;
        color: #fff;
        padding: 5px 6px;
        border-radius: 5px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.35);
        font-size: 10px;
        line-height: 1.25;
        min-width: 120px;
        max-width: 160px;
        text-align: left;
        display: none;
        opacity: 0;
        transition: opacity 0.15s ease-in-out;
        z-index: 9999;
        width: max-content;
        max-width: 200px;
        box-sizing: border-box;
    }

    .tooltip::after {
        content: "";
        position: absolute;
        top: 100%;
        /* Panah di bawah tooltip box */
        left: 50%;
        transform: translateX(-50%);
        border-width: 4px;
        border-style: solid;
        border-color: #24232A transparent transparent transparent;
    }

    .calendar-day:hover .tooltip {
        display: block;
        opacity: 1;
    }

    /* Panah bawah tooltip */
    .tooltip::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-width: 4px;
        border-style: solid;
        border-color: #24232A transparent transparent transparent;
    }

    /* ---- Isi tooltip ---- */
    .tooltip-title {
        font-weight: 600;
        margin-bottom: 3px;
        font-size: 10px;
        color: #00BCD4;
        text-align: center;
    }

    .tooltip-item {
        margin-bottom: 3px;
        border-bottom: 1px solid #333;
        padding-bottom: 2px;
    }

    .tooltip-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .tooltip-item .time {
        color: #00BCD4;
        margin-right: 4px;
        font-weight: 500;
    }

    .tooltip-item .title {
        font-size: 10px;
        font-weight: 500;
    }

    .tooltip-item .desc {
        font-size: 9px;
        color: #aaa;
        margin-top: 1px;
    }

    /* Tooltip geser ke kiri di Sabtu/Minggu biar gak kepotong */
    .calendar-day.col-6 .tooltip,
    .calendar-day.col-7 .tooltip {
        left: auto;
        right: 4px;
    }

    .calendar-day.col-6 .tooltip::after,
    .calendar-day.col-7 .tooltip::after {
        left: auto;
        right: 10px;
    }


    /* ---- Konten bawah (scrollable) ---- */
    .calendar-content {
        max-height: 120px;
        overflow-y: auto;
        border-top: 1px solid #FFFFFF1A;
        padding-top: 8px;
    }

    .calendar-content::-webkit-scrollbar {
        width: 6px;
    }

    .calendar-content::-webkit-scrollbar-thumb {
        background: #2A2930;
        border-radius: 4px;
    }

    .calendar-content::-webkit-scrollbar-track {
        background: #1C1B20;
    }

    .content-placeholder {
        color: #B9B9C3;
        font-size: 10px;
    }

    .content-section-title {
        color: #EAEAF2;
        font-size: 10px;
        font-weight: 600;
        margin-bottom: 6px;
    }



    .modal-size-custom {
        max-width: 1302px !important;
        width: 1302px !important;
        margin: auto;
    }

    .modal-content-custom {
        height: 757px !important;
        background-color: #101015;
        border: 1px solid #1D2129;
        border-radius: 12px;
        padding: 20px;
    }


    .modal-plant {
        max-width: 1118px !important;
        width: 1118px !important;
        margin: auto;
    }

    /* Header tetap rapih */
    .modal-plant .calendar-header {
        padding: 16px 20px !important;
        /* bisa disesuaikan */
    }

    .modal-plant .modal-content {
        padding: 0 !important;
        margin: 0 !important;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .modal-plant-content-custom {
        height: 522px !important;
        background-color: #101015;
        border: 1px solid #1D2129;
        border-radius: 12px;
        padding: 20px;
    }

    /* Bagian tabel harus fill area modal */
    .modal-plant .table-responsive {
        flex: 1;
        padding: 0 !important;
        margin: 0 !important;
        overflow-y: auto;
        max-height: calc(552px - 64px);
        /* 64px = header modal */
    }

    /* Card dan wrapper tanpa padding */
    .modal-plant .card,
    .modal-plant .card-custom {
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        border: none !important;
    }

    #plant-tooltip {
        position: absolute;
        background: #111;
        color: #fff;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 12px;
        opacity: 0;
        pointer-events: none;
        transition: 0.1s ease;
        border: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 999;
    }

    #plant-tooltip .title {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    #plant-tooltip .row-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    #plant-tooltip .legend {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    #plant-tooltip .legend .box {
        width: 10px;
        height: 10px;
        border-radius: 3px;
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

    .chart-filter {
        position: relative;
        display: inline-block;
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



    .fc-custom-popover {
        position: absolute;
        background: #0B0B0D;
        border: 0.5px solid #FFFFFF80;
        border-radius: 4px;
        padding: 14px;
        width: 496px;
        z-index: 99999;
    }

    /* Arrow (segi tiga) */
    .fc-custom-popover::before {
        content: "";
        position: absolute;
        top: -10px;
        /* posisi arrow di atas popover */
        left: 20px;
        /* geser ke kiri/kanan sesuka kamu */
        width: 0;
        height: 0;
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-bottom: 10px solid #1a1a1a;
    }

    .fc-custom-popover::after {
        content: "";
        position: absolute;
        top: -12px;
        left: 20px;
        width: 0;
        height: 0;
        border-left: 11px solid transparent;
        border-right: 11px solid transparent;
        border-bottom: 11px solid #333;
        /* border untuk arrow */
    }

    .fc-daygrid-event {
        cursor: pointer !important;
    }

    .my-event-card {
        cursor: pointer !important;
    }

    .calendar-day.range-day {
        background: rgba(78, 139, 255, 0.15);
        border-radius: 6px;
    }
</style>
<div class="page-header d-print-none">
    <!-- line 1 -->
    <div class="row">
        <div class="col-10">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size:16px;color:#fff;font-weight:500;">Work Order</span>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body">
                                        <img src="<?= base_url('public/icon/dashboard/ic-total-raised.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Total Raised</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Qty of total work order raised."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                                <?= $totalWO ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body">
                                        <img src="<?= base_url('public/icon/dashboard/ic-total-solved.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Total Solved</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Qty of total work order solved."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                                <?= $totalWOSolved ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body">
                                        <img src="<?= base_url('public/icon/dashboard/ic-total-overdue.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Total Overdue</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Qty of total work order that exceeds the due date or 'Total Overdue work order'."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                                <?= $total_overdue ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body">
                                        <img src="<?= base_url('public/icon/dashboard/ic-work-progres.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Work Progress</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Qty of work order on progress by maintenance team."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                                <?= $total_progres ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body">
                                        <img src="<?= base_url('public/icon/dashboard/ic-total-overdue.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Work Overdue</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Qty of work order in progress that exceeds the due date."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                                <?= $overdue_in_progress ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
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
        <div class="col-2">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size:16px;color:#fff;font-weight:500;">Work Request</span>
                    </div>
                    <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                        <div class="body p-3">
                            <div class="body">
                                <img src="<?= base_url('public/icon/dashboard/ic-wr.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                                <div class="text" style="margin-top: 6px;">
                                    <div class="d-flex align-items-center" style="margin-right: 8px;">
                                        <p class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Open</p>
                                        <img
                                            src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                            alt="info"
                                            data-bs-toggle="popover"
                                            data-bs-trigger="hover focus"
                                            data-bs-content="Qty of work requests that haven’t been assigned to the maintenance team."
                                            style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                    </div>
                                    <span style="font-size: 18px; font-weight: 700; color: #fff;">
                                        <?= $totwr ?? 0 ?> <span class="mb-0" style="font-size: 12px; font-weight: 400; color: #858585;">Task</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Line 2 -->
    <div class="row mt-2">
        <div class="col-3">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Power Plant Health</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Power plant conditions to consider routine inspection & corrective actions."
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modalPlantList">
                            <img src="<?= base_url('public/icon/dashboard/ic-calender-detail.svg') ?>"
                                alt="Edit"
                                style="width:24px;height:24px;">
                        </a> -->
                        <a href="<?= base_url('Home/plantHealth') ?>">
                            <img src="<?= base_url('public/icon/dashboard/ic-calender-detail.svg') ?>"
                                alt="Edit"
                                style="width:24px;height:24px;">
                        </a>
                    </div>
                    <div class="body mt-3" style="height: 223px; overflow-y: auto;">
                        <div class="row">

                            <?php if (!empty($PowerPlantHealth)): ?>
                                <?php foreach ($PowerPlantHealth as $ph): ?>
                                    <?php
                                    $status = powerPlantMatrix($ph['eaf'], $ph['reliability']);
                                    ?>
                                    <div class="col-12 mt-2">
                                        <a href="#" class="text-decoration-none">
                                            <div class="d-flex align-items-center"
                                                style="background:#0B0B0D; border:none; border-radius:10px;padding:4px 4px 8px 8px; width:100%;">
                                                <div>
                                                    <span style="font-size:12px; color:#FFFFFF; font-weight:500; display:block;">
                                                        <?= esc($ph['project_name']) ?>
                                                    </span>
                                                    <span style="font-size:14px; font-weight:400; color: #535862;">
                                                        <?= esc($ph['initial']) ?>
                                                    </span>
                                                </div>

                                                <div class="ms-auto">
                                                    <span style="background: #0B0B0D; color: #FFFFFF; border: 1px solid #FFFFFF1A; padding:4px 10px; font-size:10px; font-weight:500; border-radius:12px; display:flex; align-items:center; gap:6px;">
                                                        <span style="width:8px; height:8px; border-radius:50%; background: <?= $status['color'] ?>;"></span>
                                                        <?= $status['label'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-center text-muted">
                                    No data available
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="row">
                <div class="col">
                    <div class="card" style="background: #151418; border: 1px solid #FFFFFF1A; border-radius: 6px; width:145,25px; height:142px;">
                        <div class="body" style="padding:10px 8px 12px 12px;">
                            <img src="<?= base_url('public/icon/dashboard/ic-runing-down.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                            <div class="text" style="margin-top: 6px;">
                                <div class="d-flex align-items-center" style="margin-right: 8px;">
                                    <p class="mb-0" style="font-size: 13px; font-weight: 500; color: #fff;">Running Assets</p>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Percent of total hours running asset / total assets periode hours."
                                        style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                </div>
                                <span style="font-size: 22px; font-weight: 600; color: #2D51F3;">
                                    <?= $running_percent ?> %</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card" style="background: #151418; border: 1px solid #FFFFFF1A; border-radius: 6px; width:145,25px; height:142px;">
                        <div class="body" style="padding:10px 10px 12px 12px;">
                            <img src="<?= base_url('public/icon/dashboard/ic-runing-up.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                            <div class="text" style="margin-top: 6px;">
                                <div class="d-flex align-items-center" style="margin-right: 8px;">
                                    <p class="mb-0" style="font-size: 13px; font-weight: 500; color: #fff;">Down Assets</p>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Percent of total hours outage time of asset / total assets periode hours."
                                        style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                </div>
                                <span style="font-size: 22px; font-weight: 600; color: #F95607;">
                                    <?= $down_percent ?> %</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col">
                    <div class="card" style="background: #151418; border: 1px solid #FFFFFF1A; border-radius: 6px; width:145,25px; height:142px;">
                        <div class="body" style="padding:10px 10px 12px 12px;">
                            <img src="<?= base_url('public/icon/dashboard/ic-total-raised.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                            <div class="text" style="margin-top: 6px;">
                                <div class="d-flex align-items-center" style="margin-right: 8px;">
                                    <p class="mb-0" style="font-size: 13px; font-weight: 500; color: #fff;">WO Raised</p>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Percent of new WO raised/ total WO raised."
                                        style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                </div>
                                <span style="font-size: 22px; font-weight: 600; color: #6E1EFA;">
                                    <?= $wo_raised_percent ?> %</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card" style="background: #151418; border: 1px solid #FFFFFF1A; border-radius: 6px; width:145,25px; height:142px;">

                        <div class="body" style="padding:10px 10px 12px 12px;">
                            <img src="<?= base_url('public/icon/dashboard/ic-total-solved.svg') ?>" alt="" height="34" width="34" style="margin-bottom: 6px;">
                            <div class="text" style="margin-top: 6px;">
                                <div class="d-flex align-items-center" style="margin-right: 8px;">
                                    <p class="mb-0" style="font-size: 13px; font-weight: 500; color: #fff;">WO Solved</p>
                                    <img
                                        src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                        alt="info"
                                        data-bs-toggle="popover"
                                        data-bs-trigger="hover focus"
                                        data-bs-content="Percent of total WO solved/ total WO raised."
                                        style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                </div>
                                <span style="font-size: 22px; font-weight: 600; color: #15AE6F;">
                                    <?= $wo_solved_percent ?> %</span>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-3">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Invoice</span>
                        </div>
                    </div>
                    <div class="body mt-3" style="height: 223px;">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="text-decoration-none" style="display:block;">
                                    <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:8px; width:100%; ">
                                        <img src="<?= base_url('public/icon/dashboard/ic-work-progres.svg') ?>"
                                            alt="Logo"
                                            style="width:34px; height:34px; border-radius:5px; object-fit:cover; margin-right:10px;">
                                        <div>
                                            <span style="display:block;font-size:14px; font-weight:500; color: #858585;">
                                                Internal Progress <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Invoice created and progressing on internal AM."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </span>
                                            <span style="font-size:20px; font-weight:700; color: #fff;">
                                                <?= $invoice_interprogres ?? 0 ?> <span style="font-size:14px; font-weight:700; color: #858585;">Invoice</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12 mt-3">
                                <a href="" class="text-decoration-none" style="display:block;">
                                    <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:8px; width:100%; ">
                                        <img src="<?= base_url('public/icon/dashboard/ic-approval-flag.svg') ?>"
                                            alt="Logo"
                                            style="width:34px; height:34px; border-radius:5px; object-fit:cover; margin-right:10px;">
                                        <div>
                                            <span style="display:block;font-size:14px; font-weight:500; color: #858585;">
                                                Client Approval <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Invoice submitted and approved by Client."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </span>
                                            <span style="font-size:20px; font-weight:700; color: #fff;">
                                                <?= $invoice_ClientApproval ?? 0 ?> <span style="font-size:14px; font-weight:700; color: #858585;">Invoice</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12 mt-3">
                                <a href="" class="text-decoration-none" style="display:block;">
                                    <div style="display:flex; align-items:center; background: #0B0B0D; border-radius:10px; padding:8px; width:100%; ">
                                        <img src="<?= base_url('public/icon/dashboard/ic-total-solved.svg') ?>"
                                            alt="Logo"
                                            style="width:34px; height:34px; border-radius:5px; object-fit:cover; margin-right:10px;">
                                        <div>
                                            <span style="display:block;font-size:14px; font-weight:500; color: #858585;">
                                                Paid <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Invoice has been Paid."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </span>
                                            <span style="font-size:20px; font-weight:700; color: #fff;">
                                                <?= $invoice_paid ?? 0 ?> <span style="font-size:14px; font-weight:700; color: #858585;">Invoice</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-3 d-flex">
            <div class="card flex-fill" style="background:#151418; border:1px solid #FFFFFF1A; border-radius:6px; max-height:300px;">
                <div class="body" style="padding:18px; display:flex; flex-direction:column; height:100%;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <button id="prevMonth" style="background:none;border:none;color:#fff;font-size:18px;margin-right:8px;">&#10094;</button>
                            <span id="calendar-title" style="font-size:16px;color:#fff;font-weight:500;">Month 2025</span>
                            <button id="nextMonth" style="background:none;border:none;color:#fff;font-size:18px;margin-left:8px;">&#10095;</button>
                        </div>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalCalendarDetail">
                            <img src="<?= base_url('public/assets/icon/dashboard/ic-calender-detail.svg') ?>" alt="Edit" style="width:24px;height:24px;">
                        </a>
                    </div>

                    <div class="flex-grow-1 overflow-auto">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Line 3 -->
    <div class="row mt-2">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Plant Health</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Power plant conditions to consider routine inspection & corrective actions recap throughout the year."
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <div class="chart-filter" id="filter-PlantHealthChart">
                            <a href="#" class="btn-filter-chart" data-chart="PlantHealthChart">
                                <img src="<?= base_url('public/icon/dashboard/ic-filter-chart.svg') ?>" style="width:68px;height:30px;">
                            </a>

                            <div class="dropdown-filter">
                                <button class="filter-item" data-value="ALL">All Project</button>
                                <?php foreach ($project as $p) { ?>
                                    <button class="filter-item" data-value="<?= $p['initial'] ?>"><?= $p['initial'] ?></button>
                                <?php } ?>
                            </div>
                        </div>

                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="PlantHealthChart" width="605" height="310"></canvas>
                    </div>
                    <div id="customLegend" class="custom-legend"></div>
                </div>

            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Total Work Order</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Combination graph of work raised, in progress, solved & overdue throughout the year."
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <div class="chart-filter" id="filter-WorkOrderChart">
                            <a href="#" class="btn-filter-chart" data-chart="WorkOrderChart">
                                <img src="<?= base_url('public/icon/dashboard/ic-filter-chart.svg') ?>" style="width:68px;height:30px;">
                            </a>

                            <div class="dropdown-filter">
                                <button class="filter-item" data-value="ALL">All Project</button>
                                <?php foreach ($project as $p) { ?>
                                    <button class="filter-item" data-value="<?= $p['initial'] ?>"><?= $p['initial'] ?></button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="WorkOrderChart" width="605" height="310"></canvas>
                    </div>
                    <div id="woLegend" class="custom-legend"></div>

                </div>

            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Task Priority</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Combination graph of categorized priority of task throughout the year."
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <div class="chart-filter" id="filter-TaskPriorityChart">
                            <a href="#" class="btn-filter-chart" data-chart="TaskPriorityChart">
                                <img src="<?= base_url('public/icon/dashboard/ic-filter-chart.svg') ?>" style="width:68px;height:30px;">
                            </a>

                            <div class="dropdown-filter">
                                <button class="filter-item" data-value="ALL">All Project</button>
                                <?php foreach ($project as $p) { ?>
                                    <button class="filter-item" data-value="<?= $p['initial'] ?>"><?= $p['initial'] ?></button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="TaskPrioritychart" width="605" height="310"></canvas>
                    </div>
                    <div id="TaskPriorityLegend" class="custom-legend"></div>

                </div>

            </div>
        </div>
        <div class="col-6">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Work Order by Type</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Combination graph type of maintenance"
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <div class="chart-filter" id="filter-wotypechart">
                            <a href="#" class="btn-filter-chart" data-chart="wotypechart">
                                <img src="<?= base_url('public/icon/dashboard/ic-filter-chart.svg') ?>" style="width:68px;height:30px;">
                            </a>

                            <div class="dropdown-filter">
                                <button class="filter-item" data-value="ALL">All Project</button>
                                <?php foreach ($project as $p) { ?>
                                    <button class="filter-item" data-value="<?= $p['initial'] ?>"><?= $p['initial'] ?></button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="wotypechart" width="605" height="310"></canvas>
                    </div>
                    <div id="WOTypeLegend" class="custom-legend"></div>

                </div>

            </div>
        </div>
    </div>


    <div class="mt-2">
        <div class="col-12">
            <div class="card-custom">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center mb-2">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="font-size:16px;color:#fff;font-weight:500;">Invoice Chart</span>
                            <img
                                src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                alt="info"
                                data-bs-toggle="popover"
                                data-bs-trigger="hover focus"
                                data-bs-content="Duration Invoice from created to being paid"
                                style="width:12px;height:12px;cursor:pointer;">
                        </div>
                        <div class="dropdown-filter">
                            <button class="filter-item" data-value="ALL">All Project</button>
                            <?php foreach ($project as $p) { ?>
                                <button class="filter-item" data-value="<?= $p['initial'] ?>"><?= $p['initial'] ?></button>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="col mt-3 d-flex justify-content-center">
                        <canvas id="invoicechartdays" width="605" height="310"></canvas>
                    </div>
                    <div id="invoicechartdaysLegend" class="custom-legend"></div>


                </div>

            </div>
        </div>
    </div>

</div>



<!-- Modal -->
<div class="modal fade" id="modalCalendarDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-size-custom">
        <div class="modal-content modal-content-custom">
            <!-- HEADER -->
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center;">

                <!-- Title -->
                <div style="display:flex; align-items:center; gap:8px;">
                    <h5 id="calendarTitle" style="color: #fff; margin:0;"></h5>

                    <!-- Prev -->
                    <button id="btnPrev" class="btn-back">
                        <img src="<?= base_url('public/icon/dashboard/ic-prev.svg') ?>" style="width:20px;">
                    </button>

                    <!-- Next -->
                    <button id="btnNext" class="btn-back">
                        <img src="<?= base_url('public/icon/dashboard/ic-next.svg') ?>" style="width:20px;">
                    </button>
                </div>

                <!-- Back (close modal) -->
                <button id="btnBack" class="btn-back" data-bs-dismiss="modal">
                    <img id="iconBack" src="<?= base_url('public/icon/dashboard/ic-back.svg') ?>" alt="back">
                </button>

            </div>


            <!-- KALENDER -->
            <div class="calendar-dark mt-3">
                <div id="calendar_detail"></div>
            </div>


        </div>

    </div>
</div>

<div class="modal fade" id="modalPlantList" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-plant">
        <div class="modal-content modal-plant-content-custom">
            <div class="calendar-header" style="display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <h5 style="color: #fff; margin:0;">List Plant</h5>
                </div>
                <button id="btnBack" class="btn-back" data-bs-dismiss="modal">
                    <img id="iconBack" src="<?= base_url('icon/dashboard/ic-back.svg') ?>" alt="back">
                </button>
            </div>
            <div class="mt-3">
                <div class="card card-custom mb-2 mt-2 border-0 p-0" style="background: transparent;">
                    <div class="card pb-0" style="background: transparent;">
                        <div class="table-responsive" style="border-radius: 0 0 8px 8px;">
                            <table class="table align-middle"
                                style="border-collapse: collapse; width: 100%; border: 1px solid #1D2129;">
                                <thead>
                                    <tr>
                                        <th style="width: 226px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Site Name</th>
                                        <th style="width: 151px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">OEE</th>
                                        <th style="width: 151px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">AF</th>
                                        <th style="width: 151px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">MTBF</th>
                                        <th style="width: 151px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">MTTF</th>
                                        <th style="width: 151px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">percentage Health</th>
                                        <th style="width: 137px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:600; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Category Health</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $dummy = [
                                        [
                                            "site" => "Indorama Polypet",
                                            "oee" => "78%",
                                            "af" => "89%",
                                            "mtbf" => "152 Hours",
                                            "mttf" => "97 Hours",
                                            "health" => "84%",
                                            "category" => "Good"
                                        ],
                                        [
                                            "site" => "IPP Expansion Sumba",
                                            "oee" => "65%",
                                            "af" => "72%",
                                            "mtbf" => "121 Hours",
                                            "mttf" => "86 Hours",
                                            "health" => "70%",
                                            "category" => "Critical"
                                        ],
                                        [
                                            "site" => "PT IndoWaste Energy",
                                            "oee" => "92%",
                                            "af" => "95%",
                                            "mtbf" => "210 Hours",
                                            "mttf" => "134 Hours",
                                            "health" => "93%",
                                            "category" => "Excellent"
                                        ],
                                        [
                                            "site" => "PLTU Jeranjang",
                                            "oee" => "55%",
                                            "af" => "60%",
                                            "mtbf" => "88 Hours",
                                            "mttf" => "54 Hours",
                                            "health" => "58%",
                                            "category" => "Poor"
                                        ],
                                        [
                                            "site" => "PLTS Cirata Floating",
                                            "oee" => "82%",
                                            "af" => "90%",
                                            "mtbf" => "167 Hours",
                                            "mttf" => "101 Hours",
                                            "health" => "88%",
                                            "category" => "Moderate"
                                        ],
                                    ];


                                    $i = 0;
                                    foreach ($dummy as $d):
                                        $bg = ($i % 2 == 0) ? "#121316" : "#16171B";
                                    ?>
                                        <tr style="background: <?= $bg ?>; cursor:pointer;"
                                            onmouseover="this.style.backgroundColor='#2A2A30';"
                                            onmouseout="this.style.backgroundColor='<?= $bg ?>';"
                                            onclick="window.location='<?= base_url('Workmanagement/Worklist/detailWorkRequest') ?>'">

                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["site"] ?></td>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["oee"] ?></td>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["af"] ?></td>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["mtbf"] ?></td>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["mttf"] ?></td>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["health"] ?></td>
                                            <?php
                                            $colorMap = [
                                                "Excellent" => "#27D07D",
                                                "Good"      => "#0057EB",
                                                "Moderate"  => "#FFD700",
                                                "Poor"      => "#F95607",
                                                "Critical"  => "#BB114A",
                                            ];

                                            $dotColor = $colorMap[$d['category']] ?? "#FFFFFF";
                                            ?>
                                            <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;">
                                                <span class="badge-status">
                                                    <span class="dot" style="background-color: <?= $dotColor ?>;">
                                                    </span>
                                                    <?= $d['category'] ?>
                                                </span>
                                            </td>

                                        </tr>
                                    <?php
                                        $i++;
                                    endforeach;
                                    ?>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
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
    // 1. Definisi Plugin dengan teks "Condition"
    const conditionLabelPlugin = {
        id: 'conditionLabelPlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;

            const text = "Condition"; // Teks diubah menjadi Condition

            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'bottom';
            // Melukis teks di atas sumbu Y
            ctx.fillText(text, y.left, y.top - 15);
            ctx.restore();
        }
    };

    const rawDataPHP = <?php echo json_encode($plantHealthData); ?>;
    const labelsPHP = <?php echo json_encode($plantHealthLabels); ?>;

    const categories = ["Excellent", "Good", "Moderate", "Poor", "Critical"];

    const projectKeys = Object.keys(rawDataPHP);
    const chartDataGroups = projectKeys.map((project, index) => {

        // Rumus offset: memberikan jarak antar titik agar tidak menumpuk tepat di tengah garis
        const offset = (index - (projectKeys.length / 2)) * 0.12;

        const formattedData = labelsPHP.map((month, i) => {
            const statusLabel = rawDataPHP[project][i];
            const baseValue = categories.indexOf(statusLabel); // Mencari index (0-4)

            return {
                x: month,
                y: baseValue !== -1 ? baseValue + offset : null, // Memberikan offset pada nilai Y
                realStatus: statusLabel // Disimpan untuk keperluan Tooltip
            };
        });

        // Daftar warna untuk tiap project
        // const colors = ["#8AB4FF", "#4E8BFF", "#77A6FF", "#1C68FF", "#003CFF", "#FF8A8A", "#FF4E4E"];
        // Daftar warna untuk tiap project (8 warna, full biru)
        const colors = [
            "#E3F2FF", // biru sangat muda
            "#BFDFFF",
            "#8AB4FF",
            "#5F9BFF",
            "#4E8BFF",
            "#1C68FF",
            "#003CFF",
            "#002B99"  // biru tua
        ];


        return {
            label: project,
            data: formattedData,
            backgroundColor: colors[index % colors.length],
            borderColor: colors[index % colors.length],
            pointRadius: 6,
            showLine: false // Tetap scatter-style agar titik tidak berantakan oleh garis
        };
    });

    const PlantHealthChart = new Chart(document.getElementById("PlantHealthChart"), {
        type: "line",
        // 2. Daftarkan plugin di sini
        plugins: [conditionLabelPlugin],
        data: {
            datasets: chartDataGroups // Menggunakan hasil transformasi data PHP
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            // 3. Tambahkan padding top agar teks Condition tidak menempel ke atas
            layout: {
                padding: {
                    top: 30
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        // Mengembalikan teks asli (Excellent/Good) ke dalam Tooltip
                        label: function(context) {
                            return context.dataset.label + ": " + context.raw.realStatus;
                        }
                    }
                }
            },
            scales: {
                x: {
                    type: "category",
                    labels: labelsPHP,
                    ticks: {
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.05)"
                    }
                },
                y: {
                    type: "linear",
                    min: -0.5,
                    max: categories.length - 0.5, // 4.5 jika ada 5 kategori
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            // value bisa desimal (offset), dibulatkan dulu
                            return categories[Math.round(value)] || "";
                        },
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.05)"
                    }
                }
            }
        }
    });

    // --- Fungsi Legend dan Filter (Tetap Sama) ---
    function createCustomLegend(chart) {
        const legendContainer = document.getElementById("customLegend");
        if (!legendContainer) return;
        legendContainer.innerHTML = "";
        chart.data.datasets.forEach((ds, index) => {
            const isVisible = chart.isDatasetVisible(index);
            const item = document.createElement("div");
            item.className = "custom-legend-item";
            if (!isVisible) item.classList.add('hidden');
            const color = document.createElement("div");
            color.className = "custom-legend-color";
            color.style.background = ds.borderColor || ds.backgroundColor;
            const label = document.createElement("span");
            label.textContent = ds.label;
            item.appendChild(color);
            item.appendChild(label);
            legendContainer.appendChild(item);
            item.onclick = function() {
                chart.setDatasetVisibility(index, !chart.isDatasetVisible(index));
                chart.update();
                item.classList.toggle('hidden');
            };
        });
    }

    createCustomLegend(PlantHealthChart);

    const chartObjects = {
        PlantHealthChart: PlantHealthChart
    };
    document.addEventListener("click", function(e) {
        if (!e.target.classList.contains("filter-item")) return;
        const filterBox = e.target.closest(".chart-filter");
        if (!filterBox) return;
        const chartId = filterBox.querySelector(".btn-filter-chart").dataset.chart;
        const selected = e.target.dataset.value;
        const chart = chartObjects[chartId];
        if (!chart) return;
        if (selected === "ALL") {
            chart.data.datasets.forEach((ds, i) => chart.setDatasetVisibility(i, true));
        } else {
            chart.data.datasets.forEach((ds, i) => {
                chart.setDatasetVisibility(i, ds.label === selected);
            });
        }
        chart.update();
        createCustomLegend(chart);
    });
</script>

<!-- <script>
    // 1. Ambil data asli dari PHP (Bukan data dummy)
    const rawDataPHP = <?php echo json_encode($plantHealthData); ?>;
    const labelsPHP = <?php echo json_encode($plantHealthLabels); ?>;

    // Urutan kategori tetap diperlukan untuk menentukan posisi index sumbu Y
    const categories = ["Excellent", "Good", "Moderate", "Poor", "Critical"];

    // 2. Transformasi Data dengan Jitter (Offset)
    // Menggunakan nama variabel chartDataGroups sesuai permintaan (bukan 'datasets')
    const projectKeys = Object.keys(rawDataPHP);
    const chartDataGroups = projectKeys.map((project, index) => {

        // Rumus offset: memberikan jarak antar titik agar tidak menumpuk tepat di tengah garis
        const offset = (index - (projectKeys.length / 2)) * 0.12;

        const formattedData = labelsPHP.map((month, i) => {
            const statusLabel = rawDataPHP[project][i];
            const baseValue = categories.indexOf(statusLabel); // Mencari index (0-4)

            return {
                x: month,
                y: baseValue !== -1 ? baseValue + offset : null, // Memberikan offset pada nilai Y
                realStatus: statusLabel // Disimpan untuk keperluan Tooltip
            };
        });

        // Daftar warna untuk tiap project
        const colors = ["#8AB4FF", "#4E8BFF", "#77A6FF", "#1C68FF", "#003CFF", "#FF8A8A", "#FF4E4E"];

        return {
            label: project,
            data: formattedData,
            backgroundColor: colors[index % colors.length],
            borderColor: colors[index % colors.length],
            pointRadius: 6,
            showLine: false // Tetap scatter-style agar titik tidak berantakan oleh garis
        };
    });

    // 3. Inisialisasi Chart
    const PlantHealthChart = new Chart(document.getElementById("PlantHealthChart"), {
        type: "line",
        data: {
            datasets: chartDataGroups // Menggunakan hasil transformasi data PHP
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        // Mengembalikan teks asli (Excellent/Good) ke dalam Tooltip
                        label: function(context) {
                            return context.dataset.label + ": " + context.raw.realStatus;
                        }
                    }
                }
            },
            scales: {
                x: {
                    type: "category",
                    labels: labelsPHP,
                    ticks: {
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.05)"
                    }
                },
                y: {
                    type: "linear",
                    min: -0.5,
                    max: categories.length - 0.5, // 4.5 jika ada 5 kategori
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            // value bisa desimal (offset), dibulatkan dulu
                            return categories[Math.round(value)] || "";
                        },
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.05)"
                    }
                }

            }
        }
    });

    // 4. Fungsi Custom Legend Anda (Tetap Dipertahankan Sesuai Permintaan)
    function createCustomLegend(chart) {
        const legendContainer = document.getElementById("customLegend");
        if (!legendContainer) return;
        legendContainer.innerHTML = "";

        chart.data.datasets.forEach((ds, index) => {
            const isVisible = chart.isDatasetVisible(index);
            const item = document.createElement("div");
            item.className = "custom-legend-item";
            if (!isVisible) item.classList.add('hidden');

            const color = document.createElement("div");
            color.className = "custom-legend-color";
            color.style.background = ds.borderColor || ds.backgroundColor;

            const label = document.createElement("span");
            label.textContent = ds.label;

            item.appendChild(color);
            item.appendChild(label);
            legendContainer.appendChild(item);

            item.onclick = function() {
                const currentVisibility = chart.isDatasetVisible(index);
                chart.setDatasetVisibility(index, !currentVisibility);
                chart.update();
                item.classList.toggle('hidden');
            };
        });
    }

    createCustomLegend(PlantHealthChart);

    // 5. Logika Filter Anda (Tetap Dipertahankan)
    const chartObjects = {
        PlantHealthChart: PlantHealthChart
    };

    document.addEventListener("click", function(e) {
        if (!e.target.classList.contains("filter-item")) return;
        const filterBox = e.target.closest(".chart-filter");
        if (!filterBox) return;

        const chartId = filterBox.querySelector(".btn-filter-chart").dataset.chart;
        const selected = e.target.dataset.value;
        const chart = chartObjects[chartId];
        if (!chart) return;

        if (selected === "ALL") {
            chart.data.datasets.forEach((ds, i) => chart.setDatasetVisibility(i, true));
        } else {
            chart.data.datasets.forEach((ds, i) => {
                chart.setDatasetVisibility(i, ds.label === selected);
            });
        }

        chart.update();
        createCustomLegend(chart);
    });
</script> -->






<script>
    /* ======================================================
   === 1. DATA DARI BACKEND
   ====================================================== */
    const woRawData = <?= json_encode($chartWO) ?>;

    // clone data awal (untuk reset ALL)
    const originalWOData = JSON.parse(JSON.stringify(woRawData));

    /* ======================================================
       === 2. PLUGIN LABEL "TOTAL"
       ====================================================== */
    const totalLabelPlugin = {
        id: 'totalLabelPlugin',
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
            ctx.fillText("Total", y.left, y.top - 15);
            ctx.restore();
        }
    };

    /* ======================================================
       === 3. INIT CHART
       ====================================================== */
    const WorkOrderChart = new Chart(
        document.getElementById("WorkOrderChart"), {
            type: 'bar',
            data: {
                labels: woRawData.labels,
                datasets: [{
                        label: "Total WO Overdue",
                        data: woRawData.total.totalOverdue,
                        type: "line",
                        borderColor: "#FFC000",
                        backgroundColor: "#FFC000",
                        borderDash: [5, 5],
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: "#FFC000",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2
                    },
                    {
                        label: "WO Raised",
                        data: woRawData.total.raised,
                        type: "line",
                        yAxisID: 'yLine',
                        borderColor: "#2D51F3",
                        borderWidth: 3,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: "#2D51F3",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2
                    },
                    {
                        label: "WO Progress",
                        data: woRawData.total.progress,
                        backgroundColor: "#F9580780",
                        borderColor: "#F95807",
                        borderWidth: 1,
                        borderRadius: 3,
                        stack: 'stack1'
                    },
                    {
                        label: "WO Solved",
                        data: woRawData.total.solved,
                        backgroundColor: "#29BE7A80",
                        borderColor: "#29BE7A",
                        borderWidth: 1,
                        borderRadius: 3,
                        stack: 'stack1'
                    },
                    {
                        label: "WO Overdue",
                        data: woRawData.total.overdue,
                        backgroundColor: "#BB114A80",
                        borderColor: "#BB114A",
                        borderWidth: 1,
                        borderRadius: 3,
                        stack: 'stack2'
                    }
                ]
            },
            plugins: [totalLabelPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 30
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        ticks: {
                            color: "#BFBFBF"
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        stacked: true,
                        ticks: {
                            color: "#BFBFBF",
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: "rgba(255,255,255,0.15)",
                            borderDash: [4, 4]
                        }
                    },
                    yLine: {
                        display: false,
                        stacked: false
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        }
    );

    /* ======================================================
       === 4. CUSTOM LEGEND
       ====================================================== */
    function createLegend(chart) {
        const legend = document.getElementById("woLegend");
        if (!legend) return;

        legend.innerHTML = "";

        chart.data.datasets.forEach((ds, index) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            if (!chart.isDatasetVisible(index)) {
                item.classList.add("hidden");
            }

            item.innerHTML = `
            <div class="custom-legend-color"
                 style="background:${ds.borderColor ?? ds.backgroundColor}">
            </div>
            <span>${ds.label}</span>
        `;

            item.onclick = () => {
                chart.setDatasetVisibility(index, !chart.isDatasetVisible(index));
                chart.update();
                item.classList.toggle("hidden");
            };

            legend.appendChild(item);
        });
    }
    createLegend(WorkOrderChart);

    /* ======================================================
       === 5. APPLY FILTER PROJECT
       ====================================================== */
    function applyWOProjectFilter(project) {

        // Ambil source sesuai project
        let source =
            project === "ALL" ?
            originalWOData.total :
            originalWOData.data[project];

        // Jika tidak ada data, buat array default 0 sepanjang labels
        if (!source) {
            const len = woRawData.labels.length;
            source = {
                raised: Array(len).fill(0),
                solved: Array(len).fill(0),
                progress: Array(len).fill(0),
                overdue: Array(len).fill(0),
                totalOverdue: Array(len).fill(0)
            };
        }

        // Update dataset
        WorkOrderChart.data.datasets.forEach(ds => {
            switch (ds.label) {
                case "WO Progress":
                    ds.data = source.progress;
                    break;
                case "WO Solved":
                    ds.data = source.solved;
                    break;
                case "WO Overdue":
                    ds.data = source.overdue;
                    break;
                case "Total WO Overdue":
                    ds.data = source.totalOverdue;
                    break;
                case "WO Raised":
                    ds.data = source.raised;
                    break;
            }
        });

        WorkOrderChart.update();
    }


    /* ======================================================
       === 6. DROPDOWN FILTER EVENT
       ====================================================== */
    document
        .getElementById("filter-WorkOrderChart")
        .addEventListener("click", function(e) {

            const btn = e.target.closest(".filter-item");
            if (!btn) return;

            e.preventDefault();
            applyWOProjectFilter(btn.dataset.value);
        });
</script>




<script>
    const ctxHealth = document.getElementById("TaskPrioritychart");

    // ==========================================================
    // === 1. DATA DARI BACKEND
    // ==========================================================
    const detailData = <?= json_encode($taskPriorityChart) ?>;

    const timeLabels = detailData.labels; // ✅ renamed
    const priorities = detailData.priorities;
    const projectsTask = detailData.initials;
    const breakdown = detailData.breakdown;

    // clone data awal (untuk reset filter ALL)
    const originalData = JSON.parse(JSON.stringify(detailData));

    const getCategoryData = (colIndex) =>
        detailData.dataMatrix.map(row => row[colIndex]);

    // ==========================================================
    // === 2. PLUGIN LABEL "Qty"
    // ==========================================================
    const qtyLabelPlugin = {
        id: 'qtyLabelPlugin',
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText("Qty", y.left, y.top - 15);
            ctx.restore();
        }
    };

    // ==========================================================
    // === 3. DATASET
    // ==========================================================
    const datasets = [{
            label: "Low",
            color: "#29BE7A"
        },
        {
            label: "Medium",
            color: "#FFC000"
        },
        {
            label: "High",
            color: "#F95607"
        },
        {
            label: "Critical",
            color: "#BB114A"
        }
    ].map((cfg, i) => ({
        label: cfg.label,
        data: getCategoryData(i),
        backgroundColor: cfg.color + "80",
        borderColor: cfg.color,
        borderWidth: 1,
        stack: 'stack1'
    }));

    // ==========================================================
    // === 4. TOOLTIP
    // ==========================================================
    const customTooltipCallback = {
        callbacks: {
            title(items) {
                return `${timeLabels[items[0].dataIndex]} - ${items[0].dataset.label}`;
            },
            label(context) {
                const label = timeLabels[context.dataIndex];
                const priority = context.dataset.label;
                const detail = breakdown[label][priority];

                let total = 0;
                const lines = [];

                projectsTask.forEach(p => {
                    const val = detail[p];
                    total += val;
                    lines.push(`${p} : ${val}`);
                });

                return [`Total : ${total}`, ...lines];
            }
        }
    };

    // ==========================================================
    // === 5. INIT CHART
    // ==========================================================
    const TaskPrioritychart = new Chart(ctxHealth, {
        type: 'bar',
        data: {
            labels: timeLabels,
            datasets
        },
        plugins: [qtyLabelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 30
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
                    ticks: {
                        color: "#BFBFBF",
                        stepSize: 1
                    },
                    grid: {
                        color: "rgba(255,255,255,0.15)"
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: customTooltipCallback
            }
        }
    });

    // ==========================================================
    // === 6. CUSTOM LEGEND
    // ==========================================================
    function createCustomLegend(chart) {
        const container = document.getElementById("TaskPriorityLegend");
        if (!container) return;

        container.innerHTML = "";
        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";
            if (!chart.isDatasetVisible(i)) item.classList.add("hidden");

            item.innerHTML = `
                <div class="custom-legend-color" style="background:${ds.borderColor}"></div>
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
    createCustomLegend(TaskPrioritychart);

    // ==========================================================
    // === 7. FILTER PROJECT
    // ==========================================================
    function applyProjectFilter(project) {
        TaskPrioritychart.data.datasets.forEach((ds, pIndex) => {
            ds.data = timeLabels.map((label, idx) =>
                project === "ALL" ?
                originalData.dataMatrix[idx][pIndex] :
                originalData.breakdown[label][ds.label][project]
            );
        });
        TaskPrioritychart.update();
    }

    document
        .getElementById("filter-TaskPriorityChart")
        .addEventListener("click", function(e) {
            const btn = e.target.closest(".filter-item");
            if (!btn) return;
            e.preventDefault();
            applyProjectFilter(btn.dataset.value);
        });
</script>




<!-- <script>
    // Konstanta yang sudah ada (bulan dan proyek)
    // const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const projects = ["IPP", "HBP", "WWR", "WRB", "HM"];
    const ctxWOType = document.getElementById("wotypechart"); // ID Chart baru: wotypechart

    // ==========================================================
    // === 1. DEFINISI DATA KOMPLEKS (WO TYPE) ===
    // ==========================================================
    const woTypeDetailData = {
        // Contoh data detail untuk Tooltip di bulan Januari
        "Jan": {
            "Preventive": {
                "HM": 8,
                "HBP": 2,
                "IPP": 1,
                "WWR": 0,
                "WRB": 0
            }, // Total 11
            "Predictive": {
                "IPP": 4,
                "HM": 3,
                "HBP": 0,
                "WWR": 1,
                "WRB": 0
            }, // Total 8
            "Corrective": {
                "WWR": 6,
                "WRB": 5,
                "IPP": 0,
                "HM": 0,
                "HBP": 0
            } // Total 11
        },
        // Data total untuk batang bar (dibuat mirip gambar referensi)
        "dataMatrixType": [
            // [Preventive, Predictive, Corrective]
            [11, 8, 15], // Jan (Total 34)
            [8, 10, 24], // Feb (Total 42)
            [12, 12, 50], // Mar (Total 74)
            [40, 5, 40], // Apr (Total 85)
            [25, 12, 25], // Mei (Total 62)
            [60, 15, 25], // Jun (Total 100)
            [10, 10, 22], // Jul (Total 42)
            [30, 10, 32], // Aug (Total 72)
            [15, 30, 40], // Sep (Total 85)
            [5, 15, 22], // Oct (Total 42)
            [15, 12, 60], // Nov (Total 87)
            [15, 15, 70] // Dec (Total 100)
        ]
    };

    const getWOTypeData = (colIndex) =>
        woTypeDetailData.dataMatrixType.map(row => row[colIndex]);

    // ==========================================================
    // === 2. CUSTOM PLUGIN UNTUK LABEL "Qty" (REUSE) ===
    // ==========================================================
    const totalwoLabelPlugin = {
        /* ... (Plugin Qty sama, tidak perlu diulang) ... */
        id: 'totalwoLabelPlugin',
        afterDraw: (chart) => {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            const text = "Total";
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'bottom';
            ctx.fillText(text, y.left, y.top - 15);
            ctx.restore();
        }
    };

    // ==========================================================
    // === 3. KONFIGURASI DATASETS (WO TYPE) & TOOLTIP CALLBACK ===
    // ==========================================================
    const woTypeDatasets = [{
            label: "Preventive",
            data: getWOTypeData(0),
            backgroundColor: "#0057EB80", // Warna biru
            borderColor: "#0057EB",
            borderWidth: 1,
            stack: 'stack1'
        },
        {
            label: "Predictive",
            data: getWOTypeData(1),
            backgroundColor: "#00B38380", // Warna hijau
            borderColor: "#00B383",
            borderWidth: 1,
            stack: 'stack1'
        },
        {
            label: "Corrective",
            data: getWOTypeData(2),
            backgroundColor: "#BB114A80", // Warna merah maroon
            borderColor: "#BB114A",
            borderWidth: 1,
            stack: 'stack1'
        }
    ];

    const customTooltipTypeCallback = {
        callbacks: {
            title: function(tooltipItems) {
                const month = months[tooltipItems[0].dataIndex];
                const type = tooltipItems[0].dataset.label;
                return `${month} - ${type}`;
            },
            label: function(context) {
                const type = context.dataset.label;
                const monthIndex = context.dataIndex;
                const monthName = months[monthIndex];

                // Akses data detail WO Type
                const monthDetail = woTypeDetailData[monthName];

                if (monthDetail && monthDetail[type]) {
                    const detail = monthDetail[type];
                    let projectDetails = [];
                    let total = 0;

                    projects.forEach(proj => {
                        const count = detail[proj] || 0;
                        if (count > 0) {
                            projectDetails.push(`   ${proj}   ${count}`);
                            total += count;
                        }
                    });

                    if (projectDetails.length > 0) {
                        return [
                            `Total: ${total}`,
                            ...projectDetails
                        ];
                    }
                }

                return `${context.dataset.label}: ${context.raw}`;
            }
        }
    };


    // ==========================================================
    // === 4. INISIASI CHART WO Type ===
    // ==========================================================
    const WOTypeChart = new Chart(ctxWOType, {
        type: 'bar',
        data: {
            labels: months,
            datasets: woTypeDatasets
        },

        plugins: [totalwoLabelPlugin], // Menggunakan plugin Qty yang sama

        options: {
            responsive: true,
            maintainAspectRatio: false,

            layout: {
                padding: {
                    top: 30,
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
                    ticks: {
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.15)"
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Matikan legenda bawaan Chart.js
                },
                tooltip: customTooltipTypeCallback // Tooltip khusus WO Type
            }
        }
    });


    // ==========================================================
    // === 5. CUSTOM LEGEND DENGAN FUNGSI TOGGLE (REUSE) ===
    // ==========================================================
    function createCustomLegendType(chart) {
        // Menggunakan ID legend yang berbeda agar tidak bentrok
        const legendContainer = document.getElementById("WOTypeLegend");
        if (!legendContainer) return;
        legendContainer.innerHTML = "";

        chart.data.datasets.forEach((ds, index) => {
            const isVisible = chart.isDatasetVisible(index);

            const item = document.createElement("div");
            item.className = "custom-legend-item";

            if (!isVisible) {
                item.classList.add('hidden');
            }

            const color = document.createElement("div");
            color.className = "custom-legend-color";
            color.style.background = ds.borderColor || ds.backgroundColor;

            const label = document.createElement("span");
            label.textContent = ds.label;

            item.appendChild(color);
            item.appendChild(label);
            legendContainer.appendChild(item);

            // Tambahkan fungsi klik (Toggle)
            item.onclick = function() {
                const currentVisibility = chart.isDatasetVisible(index);
                chart.setDatasetVisibility(index, !currentVisibility);
                chart.update();
                item.classList.toggle('hidden');
            };
        });
    }

    // Panggil fungsi Custom Legend untuk chart WO Type
    createCustomLegendType(WOTypeChart);
</script> -->


<script>
    const woTypeRaw = <?= json_encode($wotypechart, JSON_NUMERIC_CHECK) ?>;

    const woTypeLabels = woTypeRaw.labels; // ⬅️ FIX
    const woTypeTypes = woTypeRaw.types;
    const woTypeProjects = woTypeRaw.projects;
    const woTypeMatrix = woTypeRaw.dataMatrix;
    const woTypeBreakdown = woTypeRaw.breakdown;

    const woTypeCtx = document.getElementById('wotypechart');


    /* ==========================================================
       1. HELPER – BUILD MATRIX BY PROJECT FILTER
    ========================================================== */
    function buildWOTypeMatrixByProject(projectInitial = 'ALL') {
        return woTypeLabels.map(label => {
            return woTypeTypes.map(type => {
                if (projectInitial === 'ALL') {
                    return Object.values(woTypeBreakdown[label][type])
                        .reduce((a, b) => a + b, 0);
                }
                return woTypeBreakdown[label][type][projectInitial] || 0;
            });
        });
    }


    /* ==========================================================
       2. DATASET CONFIG
    ========================================================== */
    const woTypeDatasetConfig = [{
            label: 'Preventive',
            bg: '#0057EB80',
            br: '#0057EB'
        },
        {
            label: 'Predictive',
            bg: '#00B38380',
            br: '#00B383'
        },
        {
            label: 'Corrective',
            bg: '#BB114A80',
            br: '#BB114A'
        }
    ];

    let woTypeCurrentMatrix = buildWOTypeMatrixByProject('ALL');

    const woTypeDatasets = woTypeDatasetConfig.map((cfg, idx) => ({
        label: cfg.label,
        data: woTypeCurrentMatrix.map(row => row[idx]),
        backgroundColor: cfg.bg,
        borderColor: cfg.br,
        borderWidth: 1,
        stack: 'stack1'
    }));

    /* ==========================================================
       3. PLUGIN TOTAL LABEL
    ========================================================== */
    const woTypeTotalLabelPlugin = {
        id: 'woTypeTotalLabelPlugin',
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText('Total', y.left, y.top - 15);
            ctx.restore();
        }
    };

    /* ==========================================================
       4. TOOLTIP DETAIL (BREAKDOWN)
    ========================================================== */
    const woTypeTooltipConfig = {
        callbacks: {
            title(items) {
                const label = woTypeLabels[items[0].dataIndex];
                return `${label} - ${items[0].dataset.label}`;
            },
            label(ctx) {
                const label = woTypeLabels[ctx.dataIndex];
                const type = ctx.dataset.label;
                const detail = woTypeBreakdown[label][type];

                let total = 0;
                const rows = [];

                woTypeProjects.forEach(p => {
                    const val = Number(detail[p] || 0);
                    total += val;
                    rows.push(`${p} : ${val}`);
                });

                return [`Total : ${total}`, ...rows];
            }
        }
    };



    /* ==========================================================
       5. INIT CHART
    ========================================================== */
    const woTypeChartInstance = new Chart(woTypeCtx, {
        type: 'bar',
        data: {
            labels: woTypeLabels, // ⬅️ FIX UTAMA
            datasets: woTypeDatasets
        },
        plugins: [woTypeTotalLabelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 30
                }
            },
            scales: {
                x: {
                    stacked: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#BFBFBF'
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        color: '#BFBFBF',
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.15)',
                        borderDash: [10, 10]
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: woTypeTooltipConfig
            }
        }
    });


    /* ==========================================================
       6. CUSTOM LEGEND
    ========================================================== */
    function renderWOTypeLegend(chart) {
        const legendEl = document.getElementById('WOTypeLegend');
        legendEl.innerHTML = '';

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement('div');
            item.className = 'custom-legend-item';
            item.innerHTML = `
            <div class="custom-legend-color" style="background:${ds.borderColor}"></div>
            <span>${ds.label}</span>
        `;
            item.onclick = () => {
                chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
                chart.update();
                item.classList.toggle('hidden');
            };
            legendEl.appendChild(item);
        });
    }
    renderWOTypeLegend(woTypeChartInstance);

    /* ==========================================================
       7. FILTER BY PROJECT (TANPA querySelectorAll GLOBAL)
    ========================================================== */
    const woTypeFilterContainer = document.getElementById('filter-wotypechart');
    const woTypeFilterButtons = woTypeFilterContainer.getElementsByClassName('filter-item');

    for (let i = 0; i < woTypeFilterButtons.length; i++) {
        woTypeFilterButtons[i].addEventListener('click', function(e) {
            e.preventDefault();
            const projectInitial = this.dataset.value;

            const newMatrix = buildWOTypeMatrixByProject(projectInitial);

            woTypeChartInstance.data.datasets.forEach((ds, idx) => {
                ds.data = newMatrix.map(row => row[idx]);
            });

            woTypeChartInstance.update();
        });
    }
</script>





// <script>
//     // Konstanta yang diperlukan
//     const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
//     // const projects = ["IPP", "HBP", "WWR", "WRB", "HM"];
//     const ctxInvoice = document.getElementById("invoicechartdays"); // ID Chart: invoicechartdays

//     // ==========================================================
//     // === 1. DEFINISI WARNA BARU ===
//     // ==========================================================
//     const projectColors = {
//         // Menggunakan IPP/IPPI dan warna biru baru
//         "IPP": "#8AB4FF",
//         "HBP": "#4E8BFF",
//         "WWR": "#77A6FF",
//         "WRB": "#1C68FF",
//         "HM": "#003CFF"
//     };

//     // Data dummy untuk setiap proyek (meniru penempatan titik pada gambar)
//     const invoiceDatasets = <?= json_encode($invoiceDatasets) ?>;

//     // Inject warna & style (tetap pakai konfigurasi kamu)
//     invoiceDatasets.forEach(ds => {
//         const color = projectColors[ds.label] ?? "#999";

//         ds.backgroundColor = color;
//         ds.borderColor = color;
//         ds.pointRadius = 6;
//         ds.pointHoverRadius = 8;
//         ds.showLine = false;
//     });

//     // ==========================================================
//     // === 2. CUSTOM PLUGIN UNTUK LABEL "Days" ===
//     // ==========================================================
//     const daysLabelPlugin = {
//         id: 'daysLabelPlugin',
//         afterDraw: (chart) => {
//             const {
//                 ctx,
//                 scales: {
//                     y
//                 }
//             } = chart;

//             const text = "Days";

//             ctx.save();
//             ctx.font = '12px Poppins';
//             ctx.fillStyle = '#BFBFBF';
//             ctx.textAlign = 'left';
//             ctx.textBaseline = 'bottom';
//             ctx.fillText(text, y.left, y.top - 15);
//             ctx.restore();
//         }
//     };

//     // ==========================================================
//     // === 3. KONFIGURASI TOOLTIP CALLBACK (Disesuaikan) ===
//     // ==========================================================
//     const customInvoiceTooltipCallback = {
//         callbacks: {
//             title: function(tooltipItems) {
//                 // Mengambil nama bulan dari X-axis
//                 return months[tooltipItems[0].dataIndex];
//             },
//             label: function(context) {
//                 const project = context.dataset.label;
//                 const days = context.parsed.y;

//                 // Format sesuai permintaan: [Project] [Days] Days
//                 return `${project} ${days} Days`;
//             }
//         }
//     };


//     // ==========================================================
//     // === 4. INISIASI CHART SCATTER ===
//     // ==========================================================
//     const InvoiceDaysChart = new Chart(ctxInvoice, {
//         type: 'scatter',
//         data: {
//             labels: months,
//             datasets: invoiceDatasets
//         },
//         plugins: [daysLabelPlugin],
//         options: {
//             responsive: true,
//             maintainAspectRatio: false,
//             layout: {
//                 padding: {
//                     top: 30,
//                 }
//             },
//             scales: {
//                 x: {
//                     type: 'category',
//                     labels: months,
//                     grid: {
//                         color: "rgba(255,255,255,0.05)"
//                     },
//                     ticks: {
//                         color: "#BFBFBF"
//                     }
//                 },
//                 y: {
//                     beginAtZero: true,
//                     max: 100,
//                     grid: {
//                         color: "rgba(255,255,255,0.15)",
//                         borderDash: [5, 5]
//                     },
//                     ticks: {
//                         color: "#BFBFBF"
//                     }
//                 }
//             },
//             plugins: {
//                 legend: {
//                     display: false // MATIKAN LEGENDA BAWAAN CHART.JS
//                 },
//                 tooltip: customInvoiceTooltipCallback
//             }
//         }
//     });

//     // ==========================================================
//     // === 5. CUSTOM LEGEND DENGAN FUNGSI TOGGLE (REVISI ID) ===
//     // ==========================================================
//     function createCustomLegend(chart) {
//         // Asumsi ID elemen HTML untuk legenda kustom adalah 'invoicechartdaysLegend'
//         const legendContainer = document.getElementById("invoicechartdaysLegend");
//         if (!legendContainer) return;
//         legendContainer.innerHTML = "";

//         chart.data.datasets.forEach((ds, index) => {

//             const isVisible = chart.isDatasetVisible(index);

//             const item = document.createElement("div");
//             item.className = "custom-legend-item";

//             if (!isVisible) {
//                 item.classList.add('hidden');
//             }

//             const color = document.createElement("div");
//             color.className = "custom-legend-color";

//             // Scatter chart menggunakan backgroundColor dan borderColor yang sama
//             color.style.background = ds.backgroundColor;

//             const label = document.createElement("span");
//             label.textContent = ds.label;

//             item.appendChild(color);
//             item.appendChild(label);
//             legendContainer.appendChild(item);

//             // Fungsi klik (Toggle)
//             item.onclick = function() {
//                 const currentVisibility = chart.isDatasetVisible(index);
//                 chart.setDatasetVisibility(index, !currentVisibility);
//                 chart.update();
//                 item.classList.toggle('hidden');
//             };
//         });
//     }

//     // Panggil fungsi Custom Legend setelah chart dibuat
//     createCustomLegend(InvoiceDaysChart);
// </script>

<script>
    const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const ctxInvoice = document.getElementById("invoicechartdays");

    const projectColors = [
        "#E3F2FF", // biru sangat muda
        "#BFDFFF",
        "#8AB4FF",
        "#5F9BFF",
        "#4E8BFF",
        "#1C68FF",
        "#003CFF",
        "#002B99"  // biru tua
    ];

    const invoiceDatasets = <?= json_encode($invoiceDatasets) ?>;

    // inject warna
    invoiceDatasets.forEach((ds, i) => {
        const color = projectColors[i % projectColors.length];
        ds.backgroundColor = color;
        ds.borderColor = color;
        ds.pointRadius = 6;
        ds.pointHoverRadius = 8;
        ds.showLine = false;
    });

    // label "Days"
    const daysLabelPlugin = {
        id: 'daysLabelPlugin',
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                }
            } = chart;
            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.fillText('Days', y.left, y.top - 10);
            ctx.restore();
        }
    };

    const InvoiceDaysChart = new Chart(ctxInvoice, {
        type: 'scatter',
        data: {
            labels: months,
            datasets: invoiceDatasets
        },
        plugins: [daysLabelPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    type: 'category',
                    labels: months,
                    ticks: {
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.05)"
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: "#BFBFBF"
                    },
                    grid: {
                        color: "rgba(255,255,255,0.15)",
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
                        title: (items) => months[items[0].parsed.x],
                        label: (ctx) =>
                            `${ctx.dataset.label} : ${ctx.parsed.y} Days`
                    }
                }
            }
        }
    });

    // ================= CUSTOM LEGEND =================
    function createCustomLegend(chart) {
        const container = document.getElementById("invoicechartdaysLegend");
        if (!container) return;
        container.innerHTML = "";

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement("div");
            item.className = "custom-legend-item";

            const color = document.createElement("div");
            color.className = "custom-legend-color";
            color.style.background = ds.backgroundColor;

            const label = document.createElement("span");
            label.innerText = ds.label;

            item.append(color, label);
            container.appendChild(item);

            item.onclick = () => {
                chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
                chart.update();
                item.classList.toggle('hidden');
            };
        });
    }

    createCustomLegend(InvoiceDaysChart);
</script>



<!-- <script>
    // --- Data acara: sesuaikan sendiri ---
    const eventsData = {
        "2025-10-24": [{
                title: "Kickoff Project Alpha",
                time: "09:00",
                desc: "Rapat awal tim & pembagian tugas."
            },
            {
                title: "Sync Marketing",
                time: "14:00",
                desc: "Bahas materi kampanye Q4."
            }
        ],
        "2025-10-27": [{
            title: "User Interview",
            time: "10:30",
            desc: "Wawancara batch 2 untuk fitur baru."
        }],
        "2025-12-03": [{
            title: "Sprint Planning",
            time: "15:00",
            desc: "Rencanakan backlog & estimasi."
        }]
    };

    // --- Util: tanggal ke string ISO ---
    const toISO = (year, monthIndex, day) => {
        const d = new Date(year, monthIndex, day);
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${dd}`;
    };

    // --- State kalender ---
    let current = new Date();
    current.setDate(1);

    const calendarEl = document.getElementById('calendar');
    const titleEl = document.getElementById('calendar-title');
    const prevBtn = document.getElementById('prevMonth');
    const nextBtn = document.getElementById('nextMonth');
    const contentEl = document.getElementById('calendar-content');

    // --- Render judul Bulan ---
    function renderTitle() {
        const formatter = new Intl.DateTimeFormat('id-ID', {
            month: 'long',
            year: 'numeric'
        });
        titleEl.textContent = formatter.format(current);
    }

    // --- Render nama-nama hari ---
    function renderWeekdays() {
        const weekdays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        const row = document.createElement('div');
        row.className = 'calendar-weekdays';
        weekdays.forEach(w => {
            const span = document.createElement('div');
            span.className = 'weekday';
            span.textContent = w;
            row.appendChild(span);
        });
        calendarEl.appendChild(row);
    }

    // --- Fungsi bantu index hari (Sen = 0) ---
    const mondayFirstIndex = date => (date.getDay() + 6) % 7;

    // --- Render grid tanggal ---
    function renderGrid() {
        const grid = document.createElement('div');
        grid.className = 'calendar-grid';

        const year = current.getFullYear();
        const month = current.getMonth();

        const firstDayIdx = mondayFirstIndex(current);
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        // Hari dari bulan sebelumnya
        for (let i = 0; i < firstDayIdx; i++) {
            const dayNum = daysInPrevMonth - firstDayIdx + i + 1;
            grid.appendChild(createDayCell(year, month - 1, dayNum, true, (i + 1)));
        }

        // Hari bulan ini
        for (let day = 1; day <= daysInMonth; day++) {
            const colIndex = ((firstDayIdx + day - 1) % 7) + 1;
            grid.appendChild(createDayCell(year, month, day, false, colIndex));
        }

        // Hari dari bulan berikutnya
        const totalCells = firstDayIdx + daysInMonth;
        const trailing = (Math.ceil(totalCells / 7) * 7) - totalCells;
        for (let j = 1; j <= trailing; j++) {
            const colIndex = ((firstDayIdx + daysInMonth + j - 1) % 7) + 1;
            grid.appendChild(createDayCell(year, month + 1, j, true, colIndex));
        }

        calendarEl.appendChild(grid);
    }

    // --- Buat satu cell tanggal ---
    function createDayCell(year, monthIndex, day, outMonth = false, colIndex = 1) {
        const cell = document.createElement('div');
        cell.className = 'calendar-day' + (outMonth ? ' out-month' : '');

        const iso = toISO(year, monthIndex, day);

        const num = document.createElement('div');
        num.className = 'date-number';
        num.textContent = day;
        cell.appendChild(num);

        // Tandai hari ini
        const today = new Date();
        if (!outMonth &&
            year === today.getFullYear() &&
            monthIndex === today.getMonth() &&
            day === today.getDate()) {
            cell.classList.add('today');
        }

        // Acara
        const events = eventsData[iso] || [];
        if (events.length) {
            cell.classList.add('has-events');

            // Titik indikator
            const dot = document.createElement('span');
            dot.className = 'event-dot';
            cell.appendChild(dot);

            // Tooltip isi acara
            const tip = document.createElement('div');
            tip.className = 'tooltip';
            const tipTitle = document.createElement('div');
            tipTitle.className = 'tooltip-title';
            tipTitle.textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long'
            }).format(new Date(iso));
            tip.appendChild(tipTitle);

            events.forEach(ev => {
                const item = document.createElement('div');
                item.className = 'tooltip-item';
                item.innerHTML = `<span class="time">${ev.time || '-'}</span><span class="title">${ev.title}</span>${ev.desc ? `<div class="desc">${ev.desc}</div>` : ''}`;
                tip.appendChild(item);
            });

            cell.appendChild(tip);

            // Tooltip Sabtu/Minggu digeser agar tidak keluar layar
            // if (colIndex === 6 || colIndex === 7) {
            //     tip.style.left = 'auto';
            //     tip.style.right = '4px';
            //     tip.style.transform = 'none';
            // }
            // Tooltip Sabtu/Minggu digeser agar tidak keluar layar
            if (colIndex === 6 || colIndex === 7) {
                // Untuk sisi Kanan (Sabtu & Minggu): geser ke Kiri
                tip.style.left = 'auto';
                tip.style.right = '4px';
                tip.style.transform = 'none';
            } else if (colIndex === 1) {
                // Untuk sisi Kiri (Senin): geser ke Kanan
                tip.style.left = '4px'; // Sesuaikan posisi ke kanan dari batas kiri cell
                tip.style.right = 'auto';
                tip.style.transform = 'none';
            }

            // Klik tanggal: tampilkan detail
            cell.style.cursor = 'pointer';
            cell.addEventListener('click', () => renderContentForDate(iso));
        } else {
            // Klik tanggal tanpa acara
            cell.addEventListener('click', () => renderContentForDate(iso));
        }

        return cell;
    }

    // --- Render konten bawah kalender ---
    function renderContentForDate(isoDate) {
        const d = new Date(isoDate);
        const title = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(d);
        const events = eventsData[isoDate] || [];

        contentEl.innerHTML = '';
        const sectionTitle = document.createElement('div');
        sectionTitle.className = 'content-section-title';
        sectionTitle.textContent = `Kegiatan • ${title}`;
        contentEl.appendChild(sectionTitle);

        if (!events.length) {
            const empty = document.createElement('div');
            empty.className = 'content-placeholder';
            empty.textContent = 'Tidak ada kegiatan untuk tanggal ini.';
            contentEl.appendChild(empty);
            return;
        }

        events.forEach(ev => {
            const item = document.createElement('div');
            item.className = 'event-item';
            item.innerHTML = `
                <div class="event-title">${ev.title}</div>
                <div class="event-time">${ev.time || '-'}</div>
                ${ev.desc ? `<div class="event-desc">${ev.desc}</div>` : ''}
            `;
            contentEl.appendChild(item);
        });
    }

    // --- Render ulang kalender ---
    function renderCalendar() {
        calendarEl.innerHTML = '';
        renderTitle();
        renderWeekdays();
        renderGrid();
    }

    // --- Navigasi bulan ---
    prevBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() - 1);
        renderCalendar();
    });

    nextBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() + 1);
        renderCalendar();
    });

    // --- Inisialisasi ---
    renderCalendar();
</script> -->


<!-- <script>
    const eventsData = [{
            title: "Work Order (Multi-hari)",
            desc: "Perbaikan alat berat",
            startDate: "2025-12-02",
            endDate: "2025-12-05", // Range 2 sampai 5 Des
            time: "08:00"
        },
        {
            title: "Meeting Singkat (1 Hari)",
            desc: "Evaluasi mingguan",
            startDate: "2025-12-07",
            endDate: null, // End date kosong = hanya muncul di tanggal 7
            time: "10:00"
        },
        {
            title: "Deadline Project",
            desc: "Kirim laporan akhir",
            startDate: "2025-12-10",
            // Tanpa properti endDate sama sekali juga bisa
            time: "23:59"
        }
    ];


    // --- Util: tanggal ke string ISO ---
    const toISO = (year, monthIndex, day) => {
        const d = new Date(year, monthIndex, day);
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${dd}`;
    };

    // --- State kalender ---
    let current = new Date();
    current.setDate(1);

    const calendarEl = document.getElementById('calendar');
    const titleEl = document.getElementById('calendar-title');
    const prevBtn = document.getElementById('prevMonth');
    const nextBtn = document.getElementById('nextMonth');
    const contentEl = document.getElementById('calendar-content');

    // --- Render judul Bulan ---
    function renderTitle() {
        const formatter = new Intl.DateTimeFormat('id-ID', {
            month: 'long',
            year: 'numeric'
        });
        titleEl.textContent = formatter.format(current);
    }

    // --- Render nama-nama hari ---
    function renderWeekdays() {
        const weekdays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        const row = document.createElement('div');
        row.className = 'calendar-weekdays';
        weekdays.forEach(w => {
            const span = document.createElement('div');
            span.className = 'weekday';
            span.textContent = w;
            row.appendChild(span);
        });
        calendarEl.appendChild(row);
    }

    // --- Fungsi bantu index hari (Sen = 0) ---
    const mondayFirstIndex = date => (date.getDay() + 6) % 7;

    // --- Render grid tanggal ---
    function renderGrid() {
        const grid = document.createElement('div');
        grid.className = 'calendar-grid';

        const year = current.getFullYear();
        const month = current.getMonth();

        const firstDayIdx = mondayFirstIndex(current);
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        // Hari dari bulan sebelumnya
        for (let i = 0; i < firstDayIdx; i++) {
            const dayNum = daysInPrevMonth - firstDayIdx + i + 1;
            grid.appendChild(createDayCell(year, month - 1, dayNum, true, (i + 1)));
        }

        // Hari bulan ini
        for (let day = 1; day <= daysInMonth; day++) {
            const colIndex = ((firstDayIdx + day - 1) % 7) + 1;
            grid.appendChild(createDayCell(year, month, day, false, colIndex));
        }

        // Hari dari bulan berikutnya
        const totalCells = firstDayIdx + daysInMonth;
        const trailing = (Math.ceil(totalCells / 7) * 7) - totalCells;
        for (let j = 1; j <= trailing; j++) {
            const colIndex = ((firstDayIdx + daysInMonth + j - 1) % 7) + 1;
            grid.appendChild(createDayCell(year, month + 1, j, true, colIndex));
        }

        calendarEl.appendChild(grid);
    }

    // --- Buat satu cell tanggal ---
    function createDayCell(year, monthIndex, day, outMonth = false, colIndex = 1) {
        const cell = document.createElement('div');
        cell.className = 'calendar-day' + (outMonth ? ' out-month' : '');

        const iso = toISO(year, monthIndex, day);

        const num = document.createElement('div');
        num.className = 'date-number';
        num.textContent = day;
        cell.appendChild(num);

        // Tandai hari ini
        const today = new Date();
        if (!outMonth &&
            year === today.getFullYear() &&
            monthIndex === today.getMonth() &&
            day === today.getDate()) {
            cell.classList.add('today');
        }

        // Acara
        const events = eventsData[iso] || [];
        if (events.length) {
            cell.classList.add('has-events');

            // Titik indikator
            const dot = document.createElement('span');
            dot.className = 'event-dot';
            cell.appendChild(dot);

            // Tooltip isi acara
            const tip = document.createElement('div');
            tip.className = 'tooltip';
            const tipTitle = document.createElement('div');
            tipTitle.className = 'tooltip-title';
            tipTitle.textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long'
            }).format(new Date(iso));
            tip.appendChild(tipTitle);

            events.forEach(ev => {
                const item = document.createElement('div');
                item.className = 'tooltip-item';
                item.innerHTML = `
            <span class="time">${ev.time || '-'}</span>
            <span class="title">${ev.title}</span>
            ${ev.desc ? `<div class="desc">${ev.desc}</div>` : ''}
        `;
                tip.appendChild(item);
            });

            // PENTING: tooltip pindah ke body agar tidak terpotong
            document.body.appendChild(tip);

            // === EVENT UNTUK POSISI TOOLTIP (tambahan) ===
            cell.addEventListener('mouseenter', () => {
                tip.style.display = 'block';
                tip.style.opacity = '1';

                const rect = cell.getBoundingClientRect();
                const tipRect = tip.getBoundingClientRect();

                // posisi default (di atas cell)
                let left = rect.left + (rect.width / 2) - (tipRect.width / 2);
                let top = rect.top - tipRect.height - 8;

                // cegah keluar kiri
                if (left < 10) left = 10;

                // cegah keluar kanan
                if (left + tipRect.width > window.innerWidth - 10) {
                    left = window.innerWidth - tipRect.width - 10;
                }

                // jika terlalu atas → taruh di bawah cell
                if (top < 10) {
                    top = rect.bottom + 8;
                }

                tip.style.left = `${left}px`;
                tip.style.top = `${top}px`;
            });

            cell.addEventListener('mouseleave', () => {
                tip.style.opacity = '0';
                setTimeout(() => tip.style.display = 'none', 150);
            });

            // Klik tanggal: tampilkan detail
            cell.style.cursor = 'pointer';
            cell.addEventListener('click', () => renderContentForDate(iso));

        } else {
            // Klik tanggal tanpa acara
            cell.addEventListener('click', () => renderContentForDate(iso));
        }

        return cell;

    }

    // --- Render konten bawah kalender ---
    function renderContentForDate(isoDate) {
        const d = new Date(isoDate);
        const title = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(d);
        const events = eventsData[isoDate] || [];

        contentEl.innerHTML = '';
        const sectionTitle = document.createElement('div');
        sectionTitle.className = 'content-section-title';
        sectionTitle.textContent = `Kegiatan • ${title}`;
        contentEl.appendChild(sectionTitle);

        if (!events.length) {
            const empty = document.createElement('div');
            empty.className = 'content-placeholder';
            empty.textContent = 'Tidak ada kegiatan untuk tanggal ini.';
            contentEl.appendChild(empty);
            return;
        }

        events.forEach(ev => {
            const item = document.createElement('div');
            item.className = 'event-item';
            item.innerHTML = `
                <div class="event-title">${ev.title}</div>
                <div class="event-time">${ev.time || '-'}</div>
                ${ev.desc ? `<div class="event-desc">${ev.desc}</div>` : ''}
            `;
            contentEl.appendChild(item);
        });
    }

    // --- Render ulang kalender ---
    function renderCalendar() {
        calendarEl.innerHTML = '';
        renderTitle();
        renderWeekdays();
        renderGrid();
    }

    // --- Navigasi bulan ---
    prevBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() - 1);
        renderCalendar();
    });

    nextBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() + 1);
        renderCalendar();
    });

    // --- Inisialisasi ---
    renderCalendar();
</script> -->

<script>
    const eventsData = <?= json_encode($calendarEvents) ?>;

    // --- Util: tanggal ke string ISO (YYYY-MM-DD) ---
    const toISO = (year, monthIndex, day) => {
        const d = new Date(year, monthIndex, day);
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${dd}`;
    };

    // --- State kalender ---
    let current = new Date();
    current.setDate(1);

    const calendarEl = document.getElementById('calendar');
    const titleEl = document.getElementById('calendar-title');
    const prevBtn = document.getElementById('prevMonth');
    const nextBtn = document.getElementById('nextMonth');
    const contentEl = document.getElementById('calendar-content');

    // --- Render judul Bulan ---
    function renderTitle() {
        const formatter = new Intl.DateTimeFormat('id-ID', {
            month: 'long',
            year: 'numeric'
        });
        titleEl.textContent = formatter.format(current);
    }

    // --- Render nama-nama hari ---
    function renderWeekdays() {
        const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        const row = document.createElement('div');
        row.className = 'calendar-weekdays';
        weekdays.forEach(w => {
            const span = document.createElement('div');
            span.className = 'weekday';
            span.textContent = w;
            row.appendChild(span);
        });
        calendarEl.appendChild(row);
    }

    const mondayFirstIndex = date => (date.getDay() + 6) % 7;

    // --- Render grid tanggal ---
    function renderGrid() {
        const grid = document.createElement('div');
        grid.className = 'calendar-grid';

        const year = current.getFullYear();
        const month = current.getMonth();

        const firstDayIdx = mondayFirstIndex(current);
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        for (let i = 0; i < firstDayIdx; i++) {
            const dayNum = daysInPrevMonth - firstDayIdx + i + 1;
            grid.appendChild(createDayCell(year, month - 1, dayNum, true));
        }

        for (let day = 1; day <= daysInMonth; day++) {
            grid.appendChild(createDayCell(year, month, day, false));
        }

        const totalCells = firstDayIdx + daysInMonth;
        const trailing = (Math.ceil(totalCells / 7) * 7) - totalCells;
        for (let j = 1; j <= trailing; j++) {
            grid.appendChild(createDayCell(year, month + 1, j, true));
        }

        calendarEl.appendChild(grid);
    }

    // --- Buat satu cell tanggal ---
    function createDayCell(year, monthIndex, day, outMonth = false) {
        const cell = document.createElement('div');
        cell.className = 'calendar-day' + (outMonth ? ' out-month' : '');

        const iso = toISO(year, monthIndex, day);
        const cellDate = new Date(iso);
        cellDate.setHours(0, 0, 0, 0);

        const num = document.createElement('div');
        num.className = 'date-number';
        num.textContent = day;
        cell.appendChild(num);

        const today = new Date();
        if (!outMonth &&
            year === today.getFullYear() &&
            monthIndex === today.getMonth() &&
            day === today.getDate()) {
            cell.classList.add('today');
        }

        // LOGIKA BARU: Filter event berdasarkan range
        const events = eventsData.filter(ev => {
            const start = new Date(ev.start);
            const end = ev.end ? new Date(ev.end) : new Date(ev.start);

            start.setHours(0, 0, 0, 0);
            end.setHours(0, 0, 0, 0);

            return cellDate >= start && cellDate <= end;
        });

        // 🔥 2. DI SINI TEMPATNYA
        if (events.some(ev => ev.end && ev.end !== ev.start)) {
            cell.classList.add('range-day');
        }

        // 3. render dot / isi cell
        events.forEach(ev => {
            const dot = document.createElement('span');
            dot.classList.add('event-dot');
            cell.appendChild(dot);
        });

        if (events.length) {
            cell.classList.add('has-events');
            const dot = document.createElement('span');
            dot.className = 'event-dot';
            cell.appendChild(dot);

            const tip = document.createElement('div');
            tip.className = 'tooltip';
            const tipTitle = document.createElement('div');
            tipTitle.className = 'tooltip-title';
            tipTitle.textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long'
            }).format(cellDate);
            tip.appendChild(tipTitle);

            events.forEach(ev => {
                const item = document.createElement('div');
                item.className = 'tooltip-item';
                item.innerHTML = `
                    <span class="title">${ev.title}</span>
                    ${ev.desc ? `<div class="desc">${ev.desc}</div>` : ''}
                `;
                tip.appendChild(item);
            });

            document.body.appendChild(tip);

            cell.addEventListener('mouseenter', () => {
                tip.style.display = 'block';
                tip.style.opacity = '1';
                const rect = cell.getBoundingClientRect();
                const tipRect = tip.getBoundingClientRect();
                let left = rect.left + (rect.width / 2) - (tipRect.width / 2);
                let top = rect.top - tipRect.height - 8;
                if (left < 10) left = 10;
                if (left + tipRect.width > window.innerWidth - 10) left = window.innerWidth - tipRect.width - 10;
                if (top < 10) top = rect.bottom + 8;
                tip.style.left = `${left}px`;
                tip.style.top = `${top}px`;
            });

            cell.addEventListener('mouseleave', () => {
                tip.style.opacity = '0';
                setTimeout(() => tip.style.display = 'none', 150);
            });
        }

        cell.style.cursor = 'pointer';
        cell.addEventListener('click', () => renderContentForDate(iso));

        return cell;
    }

    // --- Render konten detail di bawah kalender ---
    function renderContentForDate(isoDate) {
        const d = new Date(isoDate);
        d.setHours(0, 0, 0, 0);

        const title = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(d);

        // Filter event untuk detail bawah (Logic Range sama)
        const events = eventsData.filter(ev => {
            const start = new Date(ev.tDate);
            const end = ev.Date ? new Date(ev.Date) : new Date(ev.tDate);
            start.setHours(0, 0, 0, 0);
            end.setHours(0, 0, 0, 0);
            return d >= start && d <= end;
        });

        contentEl.innerHTML = '';
        const sectionTitle = document.createElement('div');
        sectionTitle.className = 'content-section-title';
        sectionTitle.textContent = `Kegiatan • ${title}`;
        contentEl.appendChild(sectionTitle);

        if (!events.length) {
            const empty = document.createElement('div');
            empty.className = 'content-placeholder';
            empty.textContent = 'Tidak ada kegiatan untuk tanggal ini.';
            contentEl.appendChild(empty);
            return;
        }

        events.forEach(ev => {
            const item = document.createElement('div');
            item.className = 'event-item';

            // Tambahan label jika event berlangsung lama
            const durationText = (ev.Date && ev.Date !== ev.Date) ?
                `<small style="display:block; color:#666;">Periode: ${ev.Date} s/d ${ev.Date}</small>` :
                '';

            item.innerHTML = `
                <div class="event-title">${ev.title}</div>
                <div class="event-time">${ev.time || '-'}</div>
                ${durationText}
                ${ev.desc ? `<div class="event-desc">${ev.desc}</div>` : ''}
            `;
            contentEl.appendChild(item);
        });
    }

    function renderCalendar() {
        // Bersihkan tooltip lama yang menempel di body sebelum render ulang
        document.querySelectorAll('.tooltip').forEach(t => t.remove());

        calendarEl.innerHTML = '';
        renderTitle();
        renderWeekdays();
        renderGrid();
    }

    prevBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() - 1);
        renderCalendar();
    });

    nextBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() + 1);
        renderCalendar();
    });

    renderCalendar();
</script>




<script>
    const eventsDatadetail = <?= json_encode($DetailcalendarEvents) ?>;
    const fcEvents = eventsDatadetail.map(evd => {
        let endDate = null;

        if (evd.end) {
            const d = new Date(evd.end);
            d.setDate(d.getDate() + 1); // end exclusive
            endDate = d.toISOString().slice(0, 10);
        }

        return {
            title: evd.title,
            start: evd.start,
            end: endDate,
            extendedProps: {
                desc: evd.desc
            }
        };
    });


    document.addEventListener('DOMContentLoaded', function() {

        let activePopover = null;

        var calendarEl = document.getElementById('calendar_detail');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: false,
            titleFormat: {
                year: 'numeric',
                month: 'long'
            },

            events: fcEvents,

            // CARD EVENT
            eventContent: function(arg) {
                return {
                    html: `
                        <div class="my-event-card">
                            <div class="my-event-label">Event</div>
                            ${arg.event.title}
                        </div>
                    `
                };
            },

            // MARK DAY
            dayCellDidMount: function(info) {
                const cellDate = info.date.toLocaleDateString('en-CA');
                const events = info.view.calendar.getEvents();

                const hasEvent = events.some(ev => {
                    const eventDate = ev.start.toLocaleDateString('en-CA');
                    return eventDate === cellDate;
                });

                if (hasEvent) {
                    info.el.classList.add("fc-day-has-event");
                }
            },

            // =============================
            // 🚀 POPUP ON CLICK
            // =============================
            eventClick: function(info) {

                // Hapus popover sebelumnya
                if (activePopover) {
                    activePopover.remove();
                    activePopover = null;
                }

                // Buat popover
                const pop = document.createElement('div');
                pop.className = "fc-custom-popover";

                pop.innerHTML = `
    <div class="label" style="color:#858585; font-weight:400; font-size:8px;">
        Event
    </div>

    <div class="event-title" 
         style="color:#FFFFFF; font-weight:400; font-size:10px; margin-top:4px;">
        ${info.event.title}
    </div>

    <div class="event-desc" 
         style="color:#858585; font-weight:500; font-size:10px; margin-top:6px;">
        ${info.event.extendedProps.desc || 'No description available.'}
    </div>
`;


                document.body.appendChild(pop);

                // Posisi popover (bawah event-card)
                const rect = info.el.getBoundingClientRect();

                pop.style.top = (rect.bottom + window.scrollY + 10) + "px";
                pop.style.left = (rect.left + window.scrollX) + "px";

                activePopover = pop;
            }
        });

        // RENDER SETELAH MODAL DIBUKA
        $('#modalCalendarDetail').on('shown.bs.modal', function() {
            calendar.render();
            document.getElementById('calendarTitle').innerText = calendar.view.title;
        });

        // PREV
        document.getElementById('btnPrev').addEventListener('click', function() {
            calendar.prev();
            calendar.updateSize();
            calendar.render();
            document.getElementById('calendarTitle').innerText = calendar.view.title;
        });

        // NEXT
        document.getElementById('btnNext').addEventListener('click', function() {
            calendar.next();
            document.getElementById('calendarTitle').innerText = calendar.view.title;
        });

        // BACK
        document.getElementById('btnBack').addEventListener('click', function() {
            $('#modalCalendarDetail').modal('hide');
        });

        // CLOSE POPOVER WHEN CLICK OUTSIDE
        document.addEventListener('click', function(e) {
            if (activePopover && !activePopover.contains(e.target) && !e.target.closest('.fc-event')) {
                activePopover.remove();
                activePopover = null;
            }
        });

    });
</script>

<script>
    document.addEventListener("click", function(e) {

        // Jika klik tombol filter → toggle dropdown
        if (e.target.closest(".btn-filter-chart")) {
            e.preventDefault();
            const parent = e.target.closest(".chart-filter");
            const dropdown = parent.querySelector(".dropdown-filter");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
            return;
        }

        // Klik di luar → tutup semua dropdown
        document.querySelectorAll(".dropdown-filter").forEach(d => d.style.display = "none");
    });
</script>

<?= $this->endSection(); ?>