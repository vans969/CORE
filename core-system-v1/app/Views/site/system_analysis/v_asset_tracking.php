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
        padding: 27px 18px;
        text-align: left;
        vertical-align: middle;

    }

    .table tbody tr td {
        font-weight: 500;
        font-size: 12px;
        padding: 17px 10px;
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

    .sub-title {
        font-weight: 500;
        font-size: 16px;
        color: #858585;

    }

    .badge-status {
        font-weight: 500;
        font-size: 14px;
        padding: 7px 9px;
        border-radius: 8px;
    }
    
    
    .btn-create-asset {
        background-color: #2C65EB;
        color: #fff;
        border: 1px solid #4B7DFF;
        border-radius: 5px;
        padding: 14px 12px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        line-height: 1;
    }

    .btn-create-asset:hover {
        background-color: #2457d6;
        color: #fff;
    }

    .btn-create-asset .plus-icon {
        font-size: 26px;
        font-weight: 300;
        line-height: 12px;
        margin-top: -2px;
    }

    .form-create-asset label {
        font-size: 12px;
        color: #858585;
        margin-bottom: 6px;
    }

    .form-create-asset .form-control,
    .form-create-asset .form-select {
        background-color: #0B0B0D;
        border: 1px solid #FFFFFF1A;
        color: #fff;
        border-radius: 8px;
        font-size: 13px;
        padding: 10px 12px;
    }

    .form-create-asset .form-control:focus,
    .form-create-asset .form-select:focus {
        background-color: #0B0B0D;
        color: #fff;
        border-color: #2C65EB;
        box-shadow: none;
    }

    .form-create-asset .form-control::placeholder {
        color: #666;
    }

    .btn-close-modal {
        background: transparent;
        border: 1px solid #FFFFFF1A;
        color: #fff;
        border-radius: 6px;
        padding: 10px 16px;
        font-size: 13px;
    }

    .btn-save-asset {
        background-color: #2C65EB;
        border: 1px solid #4B7DFF;
        color: #fff;
        border-radius: 6px;
        padding: 10px 16px;
        font-size: 13px;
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
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
                <div class="d-md-flex">
                    <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('assettracking', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span style="font-weight: 500;">Asset Tracking</span>
                        </a>
                    </div>

                    <div class="k-pica card" style="<?= ($no == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('stringcheck', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span>String Check</span>
                        </a>
                    </div>

                    <div class="k-pica card" style="<?= ($no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= volexAnalysisUrl('alarmlogging', $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 3) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span>Alarm Logging</span>
                        </a>
                    </div>
                </div>
            </div>

            <!--<button type="button" class="btn-create-asset" data-bs-toggle="modal" data-bs-target="#modalCreateAsset">-->
            <!--    <span>Create Asset</span>-->
            <!--    <span class="plus-icon">+</span>-->
            <!--</button>-->
            <?php if ((int) session()->get('id_unit') === 24 && empty($volex_assets_combined)): ?>
                <button type="button" class="btn-create-asset" data-bs-toggle="modal" data-bs-target="#modalCreateAsset">
                    <span>Create Asset</span>
                    <span class="plus-icon">+</span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card card-custom mb-2 border-0 rounded-0 my-table">
    <div class="card p-0" style="background: none;border:1px solid #E9EAEB1A;border-radius: 10px 10px 0 0;">
        <div class="table-responsive">
            <table class="table table-bordered m-0" style="border: 1px #E9EAEB1A;">
                <thead style="background-color:#1E201E;">
                    <tr>
                        <th>Assets ID</th>
                        <th>Device Name</th>
                        <th>Performance Ratio</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    function timezoneByUrlAkses($url_akses)
                    {
                        $map = [
                            'EgAczJ'         => 'Asia/Jakarta',   // Cilegon, Banten - WIB
                            'b7ZRTA'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                            '3huKI8'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                            '3huKI9'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                    
                            'plnHambapraing' => 'Asia/Makassar',  // Sumba, NTT - WITA
                            'plnWairbleler'  => 'Asia/Makassar',  // Maumere, NTT - WITA
                            'plnWewaria'     => 'Asia/Makassar',  // Ende, NTT - WITA
                            'RLbTfs'         => 'Asia/Makassar',  // Morowali, Sulteng - WITA
                            'kja'            => 'Asia/Makassar',  // Paser, Kaltim - WITA
                            'sPSKJ2'         => 'Asia/Makassar',  // Paser, Kaltim - WITA
                        ];
                    
                        return $map[$url_akses] ?? 'Asia/Jakarta';
                    }

                    $timezone = timezoneByUrlAkses($url_akses);
                    $todaySite = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
                    use Config\Database;
                    foreach ($devices as $d) :
                        $deviceProjectUrl = $url_akses;
                    ?>
                        <tr onclick="window.location.href='<?= base_url('site/analysis/' . statusAssetTracking($d['device_type']) . '/' . $deviceProjectUrl . '/' . encrypt_url($d['id_device']) . '/1') ?>'">
                            <td><?= $d['asset_id'] ?></td>
                            <td>
                                <?php if ($url_akses === '3huKI9'): ?>
                                    <?= esc($d['device_name']) ?>
                                <?php elseif ($d['device_type'] == "Sensor"): ?>
                                    <?= $d['device_name'] . ' - ' . $d['device_model'] ?>
                                <?php else: ?>
                                    <?= $d['device_name'] ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $pr = 0;
                                    if ($d['device_type'] == "Inverter") {
                                        $energy = new \App\Models\EnergyModel();
                                        $energyPotensial = (float) $energy->getTodayEnergyPotential(date('Y-m-d'), $deviceProjectUrl, $d['id_cluster'] ?? null);
                                        $dailyEnergi = (float) $energy->getTodayCummulativeEnergyInverter(date('Y-m-d'),$d['sn'],$deviceProjectUrl);
                                        if ($energyPotensial > 0) {
                                            $pr = round(($dailyEnergi / $energyPotensial) * 100, 2);
                                        }
                                    }
                                ?>
                                
                                <?php if ($d['device_type'] == "Inverter"): ?>
                                    <?php if ($pr > 100): ?>
                                        abnormal data
                                    <?php elseif ($pr > 0): ?>
                                    
                                        <?= number_format($pr,2,',','.') ?>%
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                                
                            </td>
                            <td>
                                <?php if ($d['device_type'] == "Inverter"): ?>

                                    <span class="badge text-white badge-status" style="border: 1px solid <?= statusColorInverter($d['status']) ?>80;background-color: <?= statusColorInverter($d['status']) ?>33;"><span style="color: <?= statusColorInverter($d['status']) ?>;">●</span> <?= ($d['brand'] != "Sungrow") ? statusInverter($d['status']) : statusInverterSungrow($d['status']) ?></span>
                                <?php elseif ($d['device_type'] == "Power Meter"): ?>
                                    <?php
                                    $dbload = Database::connect('database_load');
                                    $status = $dbload
                                        ->table('tb_power_meter_data')
                                        ->where('sn', $d['sn'])
                                        ->where('date(created_at)', $todaySite)
                                        ->orderBy('id_data_power_meter', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $status2 = $dbload
                                        ->table('tb_load_customer')
                                        ->where('url_akses', $project['url_akses'])
                                        ->where($url_akses === '3huKI9' ? ['id_cluster' => $d['id_cluster']] : [])
                                        ->where('date(created_at)', $todaySite)
                                        ->orderBy('id_data', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $isOnline1 = !empty($status) && isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
                                    $isOnline2 = !empty($status2) && isDeviceOnlineByLastUpdate($status2['created_at'], $timezone, 15);
                                    
                                    $isOnline = $isOnline1 || $isOnline2;
                                    ?>
                                    
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent">
                                        <?= ($isOnline) ? 'Online' : 'Offline' ?>
                                    </span>
                                <?php elseif ($d['device_type'] == "Datalogger"): ?>
                                    <?php
                                    $dbload = Database::connect('database_load');
                                    $status = $dbload
                                        ->table('tb_pv_power')
                                        ->where('url_akses', $deviceProjectUrl)
                                        ->where($url_akses === '3huKI9' ? ['id_cluster' => $d['id_cluster']] : [])
                                        ->where('date(created_at)', $todaySite)
                                        ->orderBy('id_data', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $isOnline = !empty($status)&& isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($isOnline) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Energy Meter"): ?>
                                    <?php
                                    $dbmeter = Database::connect('database_meter');
                                    $status = $dbmeter
                                        ->table('tbl_monitoring_kwh')
                                        ->where('kode_project', $deviceProjectUrl)
                                        ->where($url_akses === '3huKI9' ? ['id_cluster' => $d['id_cluster']] : [])
                                        ->where('date', $todaySite)
                                        ->orderBy('id_monitoring', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $isOnline = !empty($status)&& isDeviceOnlineByLastUpdate($status['created'], $timezone, 15);
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($isOnline) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Sensor"): ?>
                                    <?php
                                    $dbsmart = Database::connect('database_smart');
                                    $status = $dbsmart
                                        ->table('tbl_detail_cuaca')
                                        ->where('mac_address', $d['sn'])
                                        ->where('date_new', $todaySite)
                                        ->orderBy('id_detail_cuaca', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $isOnline = !empty($status)&& isDeviceOnlineByLastUpdate($status['date'], $timezone, 15);
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Battery"): ?>
                                    <?php
                                    $dbbattery = Database::connect('database_battery');
                                    $status = $dbbattery
                                        ->table('tb_power_battery')
                                        ->where('sn', $d['sn'])
                                        ->where('DATE(created_at)', $todaySite)
                                        ->orderBy('created_at', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    $isOnline = !empty($status)&& isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Genset"): ?>
                                    <?php
                                    $dbdg = Database::connect('database_dg');
                                    $status = $dbdg
                                        ->table('tb_dg1 a')
                                        ->select('
                                            a.created_at,
                                            MAX(a.power) AS power_dg1,
                                            MAX(b.power) AS power_dg2
                                        ')
                                        ->join('tb_dg2 b', 'a.created_at = b.created_at AND a.url_akses = b.url_akses', 'left')
                                        ->where('a.url_akses', $deviceProjectUrl)
                                        ->where('DATE(a.created_at)', date('Y-m-d'))
                                        ->groupBy('a.created_at')
                                        ->orderBy('a.created_at', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    
                                    $powerKey = ($d['sn'] === 'G-001') ? 'power_dg1' : 'power_dg2';
                                    
                                    $isOnline = !empty($status)
                                        && isset($status[$powerKey])
                                        && $status[$powerKey] !== null
                                        && (float)$status[$powerKey] > 0
                                        && isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= $isOnline ? 'Online' : 'Offline' ?></span>
                                <?php else: ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent">-</span>
                                <?php endif; ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCreateAsset" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:693px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/analysis/addDevice/' . $url_akses) ?>" method="post">
                <input type="hidden" name="id_cluster" value="<?= esc($id_cluster ?? '') ?>">
                <div class="p-4">
                    <h5 class="text-white mb-1">Create Asset</h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Fill out this form to create new asset</p>

                    <div class="col-md-12 mt-3" id="">
                        <label class="form-label font-weight-bold custom-label">Asset id</label>
                        <input type="text" class="form-control custom-form-control" name="asset_id" placeholder="Input..." required>
                    </div>
                    <div class="col-md-12 mt-3" id="filterByCol">
                        <label class="form-label font-weight-bold custom-label">Device Category</label>
                        <select class="form-control custom-form-filter" name="device_type" id="filterType" style="background-color: #1D1D21; color: white; border: 1px solid #FFFFFF1A;">
                            <option value="">Choose your option</option>
                            <option value="Datalogger">Datalogger</option>
                            <option value="Inverter">Inverter</option>
                            <option value="Power Meter">Power Meter</option>
                            <option value="Energy Meter">Energy Meter</option>
                            <option value="Sensor">Sensor</option>
                            <option value="Battery">Battery</option>
                            <option value="Genset">Genset</option>
                            <option value="Scada">Scada</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Device Name</label>
                        <input type="text" class="form-control custom-form-control" name="device_name" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Brand</label>
                        <input type="text" class="form-control custom-form-control" name="brand" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Device Model</label>
                        <input type="text" class="form-control custom-form-control" name="device_model" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Serial Number</label>
                        <input type="text" class="form-control custom-form-control" name="sn" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Operation Start Time</label>
                        <input type="date" class="form-control custom-form-control" name="operation_start_time" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Warranty Date</label>
                        <input type="date" class="form-control custom-form-control" name="warranty" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Warranty Number</label>
                        <input type="text" class="form-control custom-form-control" name="warranty_number" placeholder="Input..." required>
                    </div>
                    
                    <div class="col-md-12 mt-3" id="capacityField" style="display: none;">
                        <label class="form-label font-weight-bold custom-label">
                            Capacity (kW)
                        </label>
                    
                        <input
                            type="number"
                            class="form-control custom-form-control"
                            name="capacity"
                            id="capacityInput"
                            min="0"
                            step="1"
                            placeholder="Input..."
                            disabled
                        >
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
    document.addEventListener('DOMContentLoaded', function () {
        const deviceType = document.getElementById('filterType');
        const capacityField = document.getElementById('capacityField');
        const capacityInput = document.getElementById('capacityInput');

        function toggleCapacity() {
            const isInverter = deviceType.value === 'Inverter';

            capacityField.style.display = isInverter ? 'block' : 'none';
            capacityInput.disabled = !isInverter;
            capacityInput.required = isInverter;

            if (!isInverter) {
                capacityInput.value = '';
            }
        }

        deviceType.addEventListener('change', toggleCapacity);
        toggleCapacity();
    });
</script>



<?= $this->endSection(); ?>
