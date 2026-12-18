<?php
$analysisSections = array_values(array_filter([
    in_array('Asset Tracking', $system_analysis) ? 'Asset Tracking' : null,
    in_array('String Check', $system_analysis) ? 'String Check' : null,
    in_array('Alarm Logging', $system_analysis) ? 'Alarm Logging' : null
]));

$lastAnalysisSection = end($analysisSections);
?>
<div class="title" style="font-family: Calibri, Candara, Segoe, " Segoe UI", Optima, Arial, sans-serif;">
    <?php if (in_array('Asset Tracking', $system_analysis)) : ?>
        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">Asset Tracking</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Assets ID</th>
                        <th style="color:#fff;padding:27px 29px;">Device Name</th>
                        <th style="color:#fff;padding:27px 29px;">Performance Ratio</th>
                        <th style="color:#fff;padding:27px 29px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($devices as $d) :
                    ?>
                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $d['asset_id'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $d['device_name'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                            <?php if ($d['device_type'] == "Inverter") {
                                    $energy = new \App\Models\EnergyModel();
                                    $energyPotensial = (float) $energy->getEnergyPotentialByRange($start_date_at, $end_date_at, $url_akses);
                                    $dailyEnergi = (float) $energy->getEnergiInverterByRange($d['sn'],$start_date_at,$end_date_at);
                                    if ($energyPotensial > 0) {
                                        $pr = round(($dailyEnergi / $energyPotensial) * 100, 2);
                                    } else {
                                        $pr = 0;
                                    }
                                } else {
                                    $pr = 0;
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
                                <!-- ($pr != 0) ? number_format($pr, 2,',','.') . '%' : '' ?>-->
                            </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php if ($d['device_type'] == "Inverter"): ?>

                                    <span class="badge text-white badge-status" style="border: 1px solid <?= statusColorInverter($d['status']) ?>80;background-color: <?= statusColorInverter($d['status']) ?>33;"><span style="color: <?= statusColorInverter($d['status']) ?>;">●</span> <?= ($project_info['url_akses'] != "RLbTfs") ? statusInverter($d['status']) : statusInverterSungrow($d['status']) ?></span>
                                <?php elseif ($d['device_type'] == "Power Meter"): ?>
                                    <?php
                                    $dbload = \Config\Database::connect('database_load');
                                    $status = $dbload
                                        ->table('tb_power_meter_data')
                                        ->where('sn', $d['sn'])
                                        ->where('date(created_at)', date('Y-m-d'))
                                        ->orderBy('id_data_power_meter', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Energy Meter"): ?>
                                    <?php
                                    $dbmeter = \Config\Database::connect('database_meter');
                                    $status = $dbmeter
                                        ->table('tbl_monitoring_kwh')
                                        ->where('kode_project', $url_akses)
                                        ->where('date', date('Y-m-d'))
                                        ->orderBy('id_monitoring', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Sensor"): ?>
                                    <?php
                                    $dbsmart = \Config\Database::connect('database_smart');
                                    $status = $dbsmart
                                        ->table('tbl_detail_cuaca')
                                        ->where('mac_address', $d['sn'])
                                        ->where('date_new', date('Y-m-d'))
                                        ->orderBy('id_detail_cuaca', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Battery"): ?>
                                    <?php
                                    $dbbattery = \Config\Database::connect('database_battery');
                                    $status = $dbbattery
                                        ->table('tb_power_battery')
                                        ->where('sn', $d['sn'])
                                        ->where('DATE(created_at)', date('Y-m-d'))
                                        ->orderBy('created_at', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                    ?>
                                    <span class="badge text-white badge-status" style="border: 1px solid #FFFFFF1A;background-color: transparent"><?= ($status != NULL) ? 'Online' : 'Offline' ?></span>
                                <?php elseif ($d['device_type'] == "Genset"): ?>
                                    <?php
                                    $dbdg = \Config\Database::connect('database_dg');
                                    $status = $dbdg
                                        ->table('tb_dg1 a')
                                        ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
                                        ->join('tb_dg2 b', 'a.created_at = b.created_at')
                                        ->where('a.url_akses', $url_akses)
                                        ->where('DATE(a.created_at)', date('Y-m-d'))
                                        ->orderBy('created_at', 'DESC')
                                        ->limit(1)
                                        ->get()
                                        ->getRowArray();
                                     $powerKey = ($d['sn'] === 'G-001') ? 'power_dg1' : 'power_dg2';

                                    $isOnline = !empty($status) && isset($status[$powerKey]) && $status[$powerKey] !== null;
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

        <?php if ($lastAnalysisSection !== 'Asset Tracking'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>

    <?php endif; ?>
    <?php if (in_array('String Check', $system_analysis)) : ?>
        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">String Check</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">SN</th>
                        <th style="color:#fff;padding:27px 29px;">Inverter </th>
                        <th style="color:#fff;padding:27px 29px;">String </th>
                        <th style="color:#fff;padding:27px 29px;">Performance Ratio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stringReport as $row): ?>

                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= esc($row['date']) ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= esc($row['sn']) ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= inverterName($row['sn'], $url_akses) ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= esc($row['string_name']) ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format(round(esc($row['pr']), 2), 2,',','.') ?> %
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <?php if ($lastAnalysisSection !== 'String Check'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>
    <?php endif; ?>



    <?php if (in_array('Alarm Logging', $system_analysis)) : ?>
        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">Active Alarm</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead>
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Assets ID</th>
                        <th style="color:#fff;padding:27px 29px;">Device Type</th>
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">Alarm Title</th>
                        <th style="color:#fff;padding:27px 29px;">Alarm Severity</th>
                        <th style="color:#fff;padding:27px 29px;">Clereance Duration</th>
                        <th style="color:#fff;padding:27px 29px;">Clereance Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($data_alarm as $da) :
                        $this->dbsmart = Config\Database::connect('database_smart');
                        $device = $this->dbsmart->table('tb_devices')->where('sn', $da['sn'])->get()->getRowArray();
                    ?>

                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?= $device['asset_id'] ?> </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?= $device['device_type'] ?>
                            </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= bulan_indo(date('Y-m-d', strtotime($da['created_at']))) . ' ' . date('H:i', strtotime($da['created_at']))  ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $da['code_response'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php if ($da['severity'] == 'Critical') {
                                    $border = '#E8171F80';
                                    $bg = '#E8171F33';
                                    $dot = '#E8171F';
                                } elseif ($da['severity'] == 'Major') {
                                    $border = '#F9A60280';
                                    $bg = '#F9A60233';
                                    $dot = '#F9A602';
                                } elseif ($da['severity'] == 'Minor') {
                                    $border = '#FB9A6A80';
                                    $bg = '#FB9A6A33';
                                    $dot = '#FB9A6A';
                                } elseif ($da['severity'] == 'Warning') {
                                    $border = '#FDB81380';
                                    $bg = '#FDB81333';
                                    $dot = '#FDB813';
                                }
                                ?>

                                <span class="badge text-white badge-status" style="border: 1px solid <?= $border ?>;background-color: <?= $bg ?>;font-weight: 500;display: inline-block;font-size: 14px;padding: 7px 9px;border-radius: 8px;text-align: center;white-space: nowrap;vertical-align: baseline;"> <?= $da['severity'] ?></span>
                            </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php
                                if ($da['status'] == 1) {
                                    echo bulan_indo(date('Y-m-d', strtotime($da['clearance_time']))) . ' ' . date('H:i', strtotime($da['clearance_time']));
                                }
                                ?>
                            </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php
                                if ($da['status'] == 1) {
                                    if ($da['clearance_type'] == 0) {
                                        echo 'Manual';
                                    } else {
                                        echo 'Otomatis';
                                    }
                                }
                                ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <div class="content5" style="margin-top: 100px;">
            <h3 style="font-weight: 500;font-size: 23px;">Total History Alarm</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#101015;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Assets ID</th>
                        <th style="color:#fff;padding:27px 29px;">Device Type</th>
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">Alarm Title</th>
                        <th style="color:#fff;padding:27px 29px;">Alarm Severity</th>
                        <th style="color:#fff;padding:27px 29px;">Clereance Duration</th>
                        <th style="color:#fff;padding:27px 29px;">Clereance Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($data_alarm_history as $da) :
                        $this->dbsmart = Config\Database::connect('database_smart');
                        $device = $this->dbsmart->table('tb_devices')->where('sn', $da['sn'])->get()->getRowArray();
                    ?>

                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?= $device['asset_id'] ?? '-' ?> </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?= $device['device_type'] ?? '-' ?>
                            </td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= bulan_indo(date('Y-m-d', strtotime($da['created_at']))) . ' ' . date('H:i', strtotime($da['created_at']))  ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $da['code_response'] ?? '-' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php if ($da['severity'] == 'Critical') {
                                    $border = '#E8171F80';
                                    $bg = '#E8171F33';
                                    $dot = '#E8171F';
                                } elseif ($da['severity'] == 'Major') {
                                    $border = '#F9A60280';
                                    $bg = '#F9A60233';
                                    $dot = '#F9A602';
                                } elseif ($da['severity'] == 'Minor') {
                                    $border = '#FB9A6A80';
                                    $bg = '#FB9A6A33';
                                    $dot = '#FB9A6A';
                                } elseif ($da['severity'] == 'Warning') {
                                    $border = '#FDB81380';
                                    $bg = '#FDB81333';
                                    $dot = '#FDB813';
                                }
                                ?>

                                <span class="badge text-white badge-status" style="border: 1px solid <?= $border ?>;background-color: <?= $bg ?>;"> <?= $da['severity'] ?? '-' ?></span>
                            </td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;">
                                <?php
                                if ($da['status'] == 1) {
                                    echo bulan_indo(date('Y-m-d', strtotime($da['clearance_time']))) . ' ' . date('H:i', strtotime($da['clearance_time']));
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($da['status'] == 1) {
                                    if ($da['clearance_type'] == 0) {
                                        echo 'Manual';
                                    } else {
                                        echo 'Otomatis';
                                    }
                                }
                                ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <?php if ($lastAnalysisSection !== 'Alarm Logging'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>

    <?php endif; ?>




</div>