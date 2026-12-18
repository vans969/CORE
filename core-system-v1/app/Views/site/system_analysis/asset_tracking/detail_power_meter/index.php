<style>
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
            
            if (!empty($get_power_meter['created_at'])) {
                $lastUpdate = strtotime($get_power_meter['created_at']);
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
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-custom mb-2 " style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">

            <div class="table-responsive" style="border-radius: 5px;">
                <table class="table table-bordered m-0 detail-inverter" style="border: 1px  solid #FFFFFF1A;    border-radius: 5px;">

                    <tbody>
                        <tr>
                            <td>
                                <h5>Status</h5>
                                <span><?= ($status) ? 'Online' : 'Offline' ?></span>
                            </td>
                            <td>
                                <h5>Active Power</h5>
                                <span><?= isset($get_power_meter['active_power']) ? number_format(round($get_power_meter['active_power'], 2), 2, ',', '.') . ' W' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Reactive Power</h5>
                                <span><?= isset($get_power_meter['reaktive_power']) ? number_format(round($get_power_meter['reaktive_power'], 2), 2, ',', '.') . ' kWh' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Power Factor</h5>
                                <span><?= isset($get_power_meter['power_factor']) ? number_format(round($get_power_meter['power_factor'], 2), 2, ',', '.') : '-' ?></span>
                            </td>
                            <td>
                                <h5>Reverse Active Energy</h5>
                                <span><?= isset($get_power_meter['reverse_active_energi']) ? number_format(round($get_power_meter['reverse_active_energi'], 2), 2, ',', '.') . ' kWh' : '-' ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Total Apparent Power</h5>
                                <span><?= isset($get_power_meter['total_apparent_power']) ? number_format(round($get_power_meter['total_apparent_power'], 2), 2, ',', '.') . ' kVA' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Total Positive Active Electricity</h5>
                                <span><?= isset($get_power_meter['total_positif_active_energi']) ? number_format(round($get_power_meter['total_positif_active_energi'], 2), 2, ',', '.') . '  kWh' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Reverse Reactive Energy</h5>
                                <span><?= isset($get_power_meter['reverse_reactive_energi']) ? number_format(round($get_power_meter['reverse_reactive_energi'], 2), 2, ',', '.') . ' kvarh' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Total Positive Active Electricity</h5>
                                <span><?= isset($get_power_meter['total_positif_reactive']) ? number_format(round($get_power_meter['total_positif_reactive'], 2), 2, ',', '.') . ' kvarh' : '-' ?></span>
                            </td>

                        </tr>
                        <tr>
                            <td>
                                <h5>Grid AB Line Voltage</h5>
                                <span><?= isset($get_power_meter['grid_ab_line_voltage']) ? number_format($get_power_meter['grid_ab_line_voltage'], 2, ',', '.') . ' V' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid BC Line Voltage</h5>
                                <span><?= isset($get_power_meter['grid_bc_line_voltage']) ? number_format($get_power_meter['grid_bc_line_voltage'], 2, ',', '.')  . ' V' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid BC Line Voltage</h5>
                                <span><?= isset($get_power_meter['grid_ca_line_voltage']) ? number_format($get_power_meter['grid_ca_line_voltage'], 2, ',', '.')  . ' V' : '-' ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Grid Phase A Current</h5>
                                <span><?= isset($get_power_meter['grid_phasa_a_current']) ? number_format(round($get_power_meter['grid_phasa_a_current'], 2), 2, ',', '.') . ' A' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid Phase B Current</h5>
                                <span><?= isset($get_power_meter['grid_phasa_b_current']) ? number_format(round($get_power_meter['grid_phasa_b_current'], 2), 2, ',', '.'). ' A' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid Phase C Current</h5>
                                <span><?= isset($get_power_meter['grid_phasa_c_current']) ? number_format(round($get_power_meter['grid_phasa_c_current'], 2), 2, ',', '.') . ' A' : '-' ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5>Grid Phase A Voltage</h5>
                                <span><?= isset($get_power_meter['phasa_a_voltage']) ? number_format(round($get_power_meter['phasa_a_voltage'], 2), 2, ',', '.') . ' V' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid Phase B Voltage</h5>
                                <span><?= isset($get_power_meter['phasa_b_voltage']) ? number_format(round($get_power_meter['phasa_b_voltage'], 2), 2, ',', '.') . ' V' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Grid Phase C Voltage</h5>
                                <span><?= isset($get_power_meter['phasa_c_voltage']) ? number_format(round($get_power_meter['phasa_c_voltage'], 2), 2, ',', '.') . ' V'  : '-' ?></span>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <h5>Active Power Pa</h5>
                                <span><?= isset($get_power_meter['active_power_pa']) ? number_format(round($get_power_meter['active_power_pa'], 2), 2, ',', '.') . ' kW' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Active Power Pb</h5>
                                <span><?= isset($get_power_meter['active_power_pb']) ? number_format(round($get_power_meter['active_power_pb'], 2), 2, ',', '.') . ' kW' : '-' ?></span>
                            </td>
                            <td>
                                <h5>Active Power Pc</h5>
                                <span><?= isset($get_power_meter['active_power_pc']) ? number_format(round($get_power_meter['active_power_pc'], 2), 2, ',', '.') . ' kW' : '-' ?></span>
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
                                <span><?= isset($get_device['device_name']) ? $get_device['device_name'] : '-' ?></span>
                            </td>
                            <td>
                                <h5>Brand</h5>
                                <span><?= isset($get_device['brand']) ? $get_device['brand'] : '-' ?> - <?= isset($get_device['device_model']) ? $get_device['device_model'] : '-' ?></span>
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
                                <span><?= isset($get_device['sn']) ? $get_device['sn'] : '-' ?></span>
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
                                <span><?= isset($get_device['warranty_number']) ? $get_device['warranty_number'] : '-' ?></span>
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

                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: transparent; border: none; color: #808592;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px;">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>