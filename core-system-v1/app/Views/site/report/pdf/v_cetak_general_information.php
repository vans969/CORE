<?php
$generalSections = array_values(array_filter([
    in_array('Site Information', $general_information) ? 'Site Information' : null,
    in_array('Target', $general_information) ? 'Target' : null,
    
]));

$lastGeneralSection = end($generalSections);
?>
<div class="title" style="font-family: Calibri, Candara, Segoe, " Segoe UI", Optima, Arial, sans-serif;">
    <?php if (in_array('Site Information', $general_information)) : ?>
        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">General Information</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <tbody>
                    <tr>
                        <td>
                            <h5>Power Plant Name</h5>
                            <span><?= $project['detail_nama'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Site ID</h5>
                            <span><?= $project['initial'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Commercial Operation Date</h5>
                            <span><?= $project['cod'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Site Area (m²)</h5>
                            <span><?= $project['site_area'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Coordinate</h5>
                            <span>
                                <?= $project['latitude'] ?? '-' ?>, <?= $project['longitude'] ?? '-' ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="5">
                            <h5>Address</h5>
                            <span>
                                <?= $project['address'] ?? '-' ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Power Plant Capacity</h5>
                            <span><?= number_format($project['pv_capacity'],2,',','.').' kWp' ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>PV System Type</h5>
                            <span><?= $project['pv_system'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>PV Mounting Information</h5>
                            <!-- <span>Roof Mounted @ SOEASY</span> -->
                            <span><?= $project['mounting_system'] ?? '-' ?></span>
                        </td>
                        <td colspan="2">
                            <h5>PV Module Information</h5>
                            <!-- <span>453 pcs @ Trinasolar 665 Wp</span> -->
                            <span><?= $project['solar_module'] ?? '-' ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <h5>Inverter Information</h5>
                            <span>
                                <!-- 2 pcs @ Huawei SUN2000 100 KTL<br>
                                1 pcs @ Huawei SUN2000 50 KTL -->
                                <?= $project['inverter_type'] ?? '-' ?>
                            </span>
                        </td>
                        <td colspan="2">
                            <h5>Total Inverter Capacity</h5>
                            <span><?= number_format($project['inverter_capacity'],2,',','.').' kWac' ?? '-' ?></span>
                        </td>
                    </tr>
                    <?php if ($project['pv_system'] == 'Hybrid'): ?>
                        <tr>
                            <td colspan="3">
                                <h5>BESS Information</h5>
                                <span>
                                    <?= $project['bess_information'] ?? '-' ?>
                                </span>
                            </td>
                            <td colspan="2">
                                <h5>Total BESS Capacity</h5>
                                <span><?= number_format($project['bess_capacity'],2,',','.').' kWh' ?? '-' ?></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <?php if (in_array('Target', $general_information)) : ?>
        <div class="content5">
            <h3 style="font-weight: 500;font-size: 23px;">Target</h3>
    
            <table border="1" style="width:100%; margin-top:0px; border-collapse:collapse;">
                <thead style="background-color:#101015;">
                    <tr style="font-weight:500;font-size:12px;text-align:center;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;"><?= $targetMinLabel ?? 'Min. Energy Target' ?></th>
                        <th style="color:#fff;padding:27px 29px;"><?= $targetEnergyLabel ?? 'Energy Target' ?></th>
                        <th style="color:#fff;padding:27px 29px;">PR Target</th>
                    </tr>
                </thead>
    
                <tbody>
                    <?php foreach (($targetReportRows ?? []) as $t): ?>
                        <tr>
                            <td style="font-weight:500;font-size:12px;text-align:center;padding:17px 29px;">
                                <?= $t['date'] ?? '-' ?>
                            </td>
    
                            <td style="font-weight:500;font-size:12px;text-align:center;padding:17px 29px;">
                                <?= isset($t['min_energy_target']) ? rupiah2($t['min_energy_target']) . ' kWh' : '-' ?>
                            </td>
    
                            <td style="font-weight:500;font-size:12px;text-align:center;padding:17px 29px;">
                                <?= isset($t['energy_target']) ? rupiah2($t['energy_target']) . ' kWh' : '-' ?>
                            </td>
    
                            <td style="font-weight:500;font-size:12px;text-align:center;padding:17px 29px;">
                                <?= $t['pr_target'] !== null ? rupiah2($t['pr_target']) . '%' : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    
        <?php if ($lastGeneralSection !== 'Target'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>
    <?php endif; ?>
</div>