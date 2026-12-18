<style>
.table-scroll-x{
  overflow-x: auto;
  overflow-y: hidden;
  width: 100%;
}

/* kunci ukuran biar kolom nggak “geser/ketekan” */
.table-fixed{
  table-layout: fixed;
  border-collapse: collapse;
}

.table-fixed th,
.table-fixed td{
  white-space: nowrap;
  text-align: center;
  vertical-align: middle;
}
 .table-scroll-x table{
    min-width: 100%;
    width: max-content;   /* kalau kolom banyak, baru melebar dan scroll muncul */
  }
.table-scroll-x::-webkit-scrollbar{
    height: 10px;
  }
  .table-scroll-x::-webkit-scrollbar-track{
    background: #151418;
  }
  .table-scroll-x::-webkit-scrollbar-thumb{
    background: #2a2f3a;
    border-radius: 10px;
  }
  .table-scroll-x::-webkit-scrollbar-thumb:hover{
    background: #3a4252;
  }
  
   .basic-info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        margin-top: 18px;
    }

    .basic-info-action {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .btn-icon-action {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-icon-action img {
        width: 16px;
        height: 16px;
        object-fit: contain;
    }

    .btn-trash-action {
        background-color: rgba(255, 0, 76, 0.12);
    }

    .btn-edit-action {
        background-color: rgba(44, 101, 235, 0.15);
    }

    .btn-trash-action:hover {
        background-color: rgba(255, 0, 76, 0.22);
    }

    .btn-edit-action:hover {
        background-color: rgba(44, 101, 235, 0.25);
    }
</style>
<div class="d-flex justify-content-between align-items-center">
    <h3 style="font-weight: 600;font-size: 18px;color:#F8FAFC">
        Real-Time Device Data
    </h3>

    <span style="font-size:12px;color:#8A8A8A;">
        Last Update :
        <?php
            $lastUpdateText = '-';
            
            if (!empty($get_data_inverter['created_at'])) {
                $lastUpdate = strtotime($get_data_inverter['created_at']);
                $now = time();
            
                if ($lastUpdate > $now) {
                    $lastUpdateText = 'Just Now';
                } else {
                    $lastUpdateText = date('d M Y H:i', $lastUpdate);
                }
            }
        ?>
        <?= $lastUpdateText  ?>
    </span>
</div>
<?php
$energy = new \App\Models\EnergyModel();
?>
<div class="row mb-4">
    <div class="col-md-4">
        <!-- line 1 -->
        <div class="card-custom-weather">
            <div class="body text-center" style="justify-self: center;">
                <div class="head">
                    <span style="font-size:18px; color:#F8FAFC;font-weight:600;">Overall Progress</span>
                </div>
                <div class="card bg-transparent align-items-center" style="padding:9px">
                    <canvas id="gaugeChart" style="margin-top: 0px; width:100%;height:100%;max-height:82px;max-width:162px;"></canvas>
                </div>
                <div class="card" style="margin-top: -38px; background:transparent; border:none; text-align:center; font-size:20px; font-weight:400;line-height:36px; color:#FFFFFF;">
                    
                    <span><?= number_format(!empty($get_device['capacity']) ? (($get_data_inverter['active_power'] ?? 0) / $get_device['capacity']) * 100 : 0, 2, ',', '.') ?>%</span>
                </div>
                <div class="card d-flex" style="margin-top: -2px; background:transparent; border:none; text-align:center; font-size:10px;color:#F8FAFC;font-weight:400;line-height:14px;flex-direction: row;padding: 0px;gap: 22px;justify-content: center;">
                    <span>Low</span>
                    <span>Active Power</span>
                    <span>High</span>
                </div>
            </div>
        </div>
    </div>
    <?php 
$stringsCut = [];
foreach ($strings as $s) {
    $name = $s['string_name'] ?? '';
    // if (preg_match('/^MPPT/i', $name)) continue; // skip MPPT
    if (preg_match('/^STR/i', $name)) continue; // skip STR
    $stringsCut[] = $s;
}

usort($stringsCut, function ($a, $b) {
    return strnatcasecmp($a['string_name'] ?? '', $b['string_name'] ?? '');
});

$colCount    = count($stringsCut);
$needScrollX = $colCount > 2;

// width rule
$wNo     = 60;
$wString = 352;
$wCol    = 144;

$tableWidthPx = $wNo + $wString + ($colCount * $wCol);
?>

<div class="col-md-8">
  <div class="card card-custom mb-2" style="background-color:#151418;border:1px solid #1D2129;border-radius:5px">

    <div class="<?= $needScrollX ? 'table-scroll-x' : '' ?>" style="border-radius:5px;">
      <table class="table table-bordered m-0 table-fixed"
             style="border:1px solid #FFFFFF1A;border-radius:5px; <?= $needScrollX ? 'width:'.$tableWidthPx.'px;' : 'width:100%;' ?>">

        <colgroup>
          <col style="width:<?= $wNo ?>px">
          <col style="width:<?= $wString ?>px">
          <?php foreach ($stringsCut as $s): ?>
            <col style="width:<?= $wCol ?>px">
          <?php endforeach; ?>
        </colgroup>

        <thead style="background-color:#151418;">
          <tr>
            <th>No.</th>
            <th>String</th>
            <?php foreach ($stringsCut as $s): ?>
              <th><?= esc($s['string_name']) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>1</td>
            <td>Input Voltage (V)</td>
            <?php foreach ($stringsCut as $s): ?>
              <?php $getStringValue = $energy->getStringValueLates($sn, $s['string_name']); ?>
              <td><?= isset($getStringValue['pv_voltage']) ? number_format(round($getStringValue['pv_voltage'], 2), 2, ',', '.') : '' ?></td>
            <?php endforeach; ?>
          </tr>

          <tr>
            <td>2</td>
            <td>Input Current (A)</td>
            <?php foreach ($stringsCut as $s): ?>
              <?php $getStringValue = $energy->getStringValueLates($sn, $s['string_name']); ?>
              <td><?= isset($getStringValue['pv_current']) ? number_format(round($getStringValue['pv_current'], 2), 2, ',', '.') : '' ?></td>
            <?php endforeach; ?>
          </tr>
        </tbody>

      </table>
    </div>

  </div>
</div>
    <div class="col-md-12">
        <div class="card card-custom mb-2 " style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">

            <div class="table-responsive" style="border-radius: 5px;">
                <table class="table table-bordered m-0 detail-inverter" style="border: 1px  solid #FFFFFF1A;    border-radius: 5px;">

                    <tbody>
                        <tr>
                            <td>
                                <h5>Inverter Status</h5>
                                <span><?= ($url_akses != "RLbTfs") ? statusInverter($get_data_inverter['inverter_status']) : statusInverterSungrow($get_data_inverter['inverter_status']) ?></span>
                            </td>
                            <td>
                                <h5>Daily Energy</h5>
                                <span><?= number_format(round($get_data_inverter['daily_energi'], 2), 2, ',', '.') ?> kWh</span>
                            </td>
                            <td>
                                <h5>Cummulative Energy</h5>
                                <span><?= number_format(round($get_data_inverter['cummulative_energi'], 2), 2, ',', '.') ?> kWh</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Active Power</h5>
                                <span><?= number_format(round($get_data_inverter['active_power'], 2), 2, ',', '.') ?> kW</span>
                            </td>
                            <td>
                                <h5>Output Reactive Power</h5>
                                <span><?= number_format(round($get_data_inverter['reactive_power'], 2), 2, ',', '.') ?> kvar</span>
                            </td>
                            <td>
                                <h5>Inverter Rated Power</h5>
                                <span><?= number_format(round($get_data_inverter['inverter_rated_power'], 2), 2, ',', '.') ?> kW</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Power Factor</h5>
                                <span><?= number_format($get_data_inverter['power_factor'] / 1000, 2, ',', '.') ?></span>
                            </td>
                            <td>
                                <h5>Grid Frequency</h5>
                                <span><?= number_format(round($get_data_inverter['grid_frequency'], 2), 2, ',', '.') ?> Hz</span>
                            </td>
                            <td>
                                <h5>-</h5>
                                <span>-</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Grid Phase A Current</h5>
                                <span><?= number_format(round($get_data_inverter['phase_a_current'], 2), 2, ',', '.') ?> A</span>
                            </td>
                            <td>
                                <h5>Grid Phase B Current</h5>
                                <span><?= number_format(round($get_data_inverter['phase_b_current'], 2), 2, ',', '.') ?> A</span>
                            </td>
                            <td>
                                <h5>Grid Phase C Current</h5>
                                <span><?= number_format(round($get_data_inverter['phase_c_current'], 2), 2, ',', '.') ?> A</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Grid Phase A Voltage</h5>
                                <span><?= number_format(round($get_data_inverter['phase_a_voltage'], 2), 2, ',', '.') ?> V</span>
                            </td>
                            <td>
                                <h5>Grid Phase B Voltage</h5>
                                <span><?= number_format(round($get_data_inverter['phase_b_voltage'], 2), 2, ',', '.') ?> V</span>
                            </td>
                            <td>
                                <h5>Grid Phase C Voltage</h5>
                                <span><?= number_format(round($get_data_inverter['phase_c_voltage'], 2), 2, ',', '.') ?> V</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Internal Temprature</h5>
                                <span><?= number_format(round($get_data_inverter['internal_temperature'], 2), 2, ',', '.') ?> °C</span>
                            </td>
                            <td>
                                <!--<h5>Inverter Startup Time</h5>-->
                                <!--<span>< round($get_data_inverter['inverter_startup_time'], 2) ?></span>-->
                            </td>
                            <td>
                                <!--<h5>Inverter Shutdown Time</h5>-->
                                <!--<span> round($get_data_inverter['inverter_shutdown_time'], 2) ?></span>-->
                            </td>
                            
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="basic-info-header">
        <h3 style="font-weight: 600;font-size: 18px;color:#F8FAFC;margin:0;">
            Basic Information
        </h3>
        <?php if ((int) session()->get('id_unit') === 24): ?>
            <div class="basic-info-action">
            <?php
            $assetLabel = trim(($get_device['device_type'] ?? 'Asset') . ' - ' . ($get_device['asset_id'] ?? ''));
            ?>

            <a
                class="btn-icon-action btn-trash-action btn-delete-confirm"
                href="<?= base_url('site/analysis/deleteasset/' . $url_akses . '/' . encrypt_url($get_device['id_device'])) ?>"
                data-title="Delete Data"
                data-message="<?= esc('You’re going to delete the Asset “' . $assetLabel . '”. Are you sure?', 'attr') ?>">
                <img src="<?= base_url('public/icon/detail-assets/ic-delete.svg') ?>" alt="Delete">
            </a>
            <button
                type="button"
                class="btn-icon-action btn-edit-action"
                data-bs-toggle="modal"
                data-bs-target="#modalEditAsset">
                <img src="<?= base_url('public/icon/detail-assets/ic-edit.svg') ?>" alt="Edit">
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-12">
        <div class="card card-custom mb-2 " style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">

            <div class="table-responsive" style="border-radius: 5px;">
                <table class="table table-bordered m-0 detail-inverter" style="border: 1px  solid #FFFFFF1A;border-radius: 5px;">

                    <tbody>
                        <tr>
                            <td>
                                <h5>Device Name</h5>
                                <span><?= $get_device['device_name'] ?></span>
                            </td>
                            <td>
                                <h5>Brand</h5>
                                <span><?= $get_device['brand'] ?> - <?= $get_device['device_model'] ?></span>
                            </td>
                            <td>
                                <h5>Warranty Date</h5>
                                <span>
                                    <?=
                                    !empty($get_device['warranty'])
                                        && $get_device['warranty'] !== '0000-00-00'
                                        ? date('Y-m-d', strtotime($get_device['warranty']))
                                        : '-'
                                    ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Serial Number</h5>
                                <span><?= $get_device['sn'] ?></span>
                            </td>
                            <td>
                                <h5>Operation Start Time</h5>
                                <span><?=
                                        !empty($get_device['operation_start_time'])
                                            && $get_device['operation_start_time'] !== '0000-00-00'
                                            ? date('Y-m-d', strtotime($get_device['operation_start_time']))
                                            : '-'
                                        ?></span>
                            </td>
                            <td>
                                <h5>Warranty Number</h5>
                                <span><?= $get_device['warranty_number'] ?></span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditAsset" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:693px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/analysis/editasset/' . $url_akses . '/' . encrypt_url($get_device['id_device'])) ?>" method="post">
                <div class="p-4">
                    <h5 class="text-white mb-1">Edit Asset</h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Update this asset information</p>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Asset id</label>
                        <input type="text" class="form-control custom-form-control" name="asset_id" value="<?= esc($get_device['asset_id']) ?>" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Device Category</label>
                        <select class="form-control custom-form-filter" name="device_type" style="background-color: #1D1D21; color: white; border: 1px solid #FFFFFF1A;" required>
                            <option value="">Choose your option</option>
                            <option value="Datalogger" <?= $get_device['device_type'] == 'Datalogger' ? 'selected' : '' ?>>Datalogger</option>
                            <option value="Inverter" <?= $get_device['device_type'] == 'Inverter' ? 'selected' : '' ?>>Inverter</option>
                            <option value="Power Meter" <?= $get_device['device_type'] == 'Power Meter' ? 'selected' : '' ?>>Power Meter</option>
                            <option value="Energy Meter" <?= $get_device['device_type'] == 'Energy Meter' ? 'selected' : '' ?>>Energy Meter</option>
                            <option value="Sensor" <?= $get_device['device_type'] == 'Sensor' ? 'selected' : '' ?>>Sensor</option>
                            <option value="Battery" <?= $get_device['device_type'] == 'Battery' ? 'selected' : '' ?>>Battery</option>
                            <option value="Genset" <?= $get_device['device_type'] == 'Genset' ? 'selected' : '' ?>>Genset</option>
                            <option value="Scada" <?= $get_device['device_type'] == 'Scada' ? 'selected' : '' ?>>Scada</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Device Name</label>
                        <input type="text" class="form-control custom-form-control" name="device_name" value="<?= esc($get_device['device_name']) ?>" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Brand</label>
                        <input type="text" class="form-control custom-form-control" name="brand" value="<?= esc($get_device['brand'] ?? '') ?>" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Device Model</label>
                        <input type="text" class="form-control custom-form-control" name="device_model" value="<?= esc($get_device['device_model']) ?>" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Serial Number</label>
                        <input type="text" class="form-control custom-form-control" name="sn" value="<?= esc($get_device['sn']) ?>" placeholder="Input..." required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Operation Start Time</label>
                        <input type="date" class="form-control custom-form-control" name="operation_start_time" value="<?= esc($get_device['operation_start_time']) ?>" required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Warranty Date</label>
                        <input type="date" class="form-control custom-form-control" name="warranty" value="<?= esc($get_device['warranty']) ?>" required>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Warranty Number</label>
                        <input type="text" class="form-control custom-form-control" name="warranty_number" value="<?= esc($get_device['warranty_number']) ?>" placeholder="Input..." required>
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <label class="form-label font-weight-bold custom-label">Capacity (kW)</label>
                    
                        <input type="number" class="form-control custom-form-control" name="capacity" value="<?= esc($get_device['capacity'] ?? '') ?>" min="0" step="1" placeholder="Input..." required>
                    </div>

                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: transparent; border: none; color: #808592;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px;">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    var data2 = {
        value: <?= $get_data_inverter['active_power'] ?>,
        max: <?= $get_device['capacity'] ?>,
        label: "Progress"
    };

    var config2 = {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [data2.value, data2.max - data2.value],
                backgroundColor: ['#2C65EB', '#fff'],
                borderColor: '#FFFFFF', // warna “jarak”
                borderWidth: 2, // ketebalan jarak
                borderAlign: 'inner', // biar masuk ke dalam
                // borderRadius: 6

            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            // 🔥 INI KUNCINYA
            radius: '98%', // ← perkecil jari-jari luar
            cutout: '70%',
            rotation: -90,
            circumference: 180,
            tooltips: {
                enabled: false
            },
            legend: {
                display: false
            }
        }
    };

    var chartCtx = document.getElementById('gaugeChart').getContext('2d');
    var gaugeChart = new Chart(chartCtx, config2);
</script>