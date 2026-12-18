<?php
$overviewSections = array_values(array_filter([
    in_array('Energy Tracker', $system_overview) ? 'Energy Tracker' : null,
    in_array('System Reliability Insight', $system_overview) ? 'System Reliability Insight' : null,
    in_array('System Availability Tracker', $system_overview) ? 'System Availability Tracker' : null,
    in_array('System Period Hours Tracker', $system_overview) ? 'System Period Hours Tracker' : null,
    in_array('System Performance Insight', $system_overview) ? 'System Performance Insight' : null,
]));

$lastOverviewSection = end($overviewSections);
?>
<div class="title" style="font-family: Calibri, Candara, Segoe, " Segoe UI", Optima, Arial, sans-serif;">
    <?php if (in_array('Energy Tracker', $system_overview)) : ?>

        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">Energy Tracker</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:10px 29px;">Date</th>
                        <th style="color:#fff;padding:10px 29px;">Energy Delivered</th>
                        <th style="color:#fff;padding:10px 29px;">Energy Potential</th>
                        <?php if ($report['periode_type'] === 'Monthly' ||$report['periode_type'] === 'Annual'):?>
                            <?php if (in_array($url_akses, ['plnHambapraing', 'plnWewaria', 'plnWairbleler'])): ?>
                                <th style="color:#fff;padding:10px 29px;">Company Target</th>
                            <?php else: ?>
                                <th style="color:#fff;padding:10px 29px;">Energy Target</th>
                            <?php endif; ?>
                        <?php elseif ($report['periode_type'] === 'Annual'):?>
                            <?php if (in_array($url_akses, ['plnHambapraing', 'plnWewaria', 'plnWairbleler'])): ?>
                                <th style="color:#fff;padding:10px 29px;">PPA Target</th>
                            <?php else: ?>
                                <th style="color:#fff;padding:10px 29px;">Min. Energy Target</th>
                            <?php endif; ?>
                        <?php endif?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($tableEnergy  as $row) :
                    ?>
                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $row['time'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($row['energy_delivered'], 2,',','.').' kWh' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($row['energy_potential'], 2,',','.').' kWh' ?></td>
                            <?php if ($report['periode_type'] === 'Annual'||$report['periode_type'] === 'Monthly' ):?>
                                <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($row['company_target'], 2,',','.').' kWh' ?></td>
                            <?php elseif ($report['periode_type'] === 'Annual'):?>
                                <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($row['pln_target'], 2,',','.').' kWh' ?></td>
                                
                            <?php endif?>
                             
                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($lastOverviewSection !== 'Energy Tracker'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>
    <?php endif; ?>
    <?php if (in_array('System Reliability Insight', $system_overview)) : ?>

        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">System Reliability Insight</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">Reliability</th>
                        <th style="color:#fff;padding:27px 29px;">Tech. Availability</th>
                        <th style="color:#fff;padding:27px 29px;">No of Failures</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($systemReliable as $sr): ?>
                        <tr>number_format($row['energy_delivered'], 2,',','.')
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $sr['day'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sr['reliability'], 2,',','.').'%' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sr['ta'], 2,',','.').'%' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $sr['failure'] ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
        
        <?php if ($lastOverviewSection !== 'System Reliability Insight'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>

    <?php endif; ?>
    <?php if (in_array('System Availability Tracker', $system_overview)) : ?>

        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">System Availability Tracker</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">EAF</th>
                        <th style="color:#fff;padding:27px 29px;">EFOR</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($systemAvail as $sa): ?>
                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $sa['date'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sa['eaf'], 2,',','.').'%' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sa['efor'], 2,',','.').'%' ?></td>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
        
        <?php if ($lastOverviewSection !== 'System Availability Tracker'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>

    <?php endif; ?>
    <?php if (in_array('System Period Hours Tracker', $system_overview)) : ?>

        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">System Period Hours Tracker</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">SH</th>
                        <th style="color:#fff;padding:27px 29px;">UAH</th>
                        <th style="color:#fff;padding:27px 29px;">RSH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($systemPeriod as $sp): ?>
                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $sp['date'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sp['sh'], 2,',','.').' Hours' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sp['uh'], 2,',','.').' Hours' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sp['rsh'], 2,',','.').' Hours' ?></td>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <?php if ($lastOverviewSection !== 'System Period Hours Tracker'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>    
    <?php endif; ?>
    <?php if (in_array('System Performance Insight', $system_overview)) : ?>
        <div class="content5" style="margin-top: -200px;">
            <h3 style="font-weight: 500;font-size: 23px;">System Performance Insight</h3>
            <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
                <thead style="background-color:#1E201E;">
                    <tr style="font-weight: 500;font-size: 12px;text-align: center;padding:27px 29px;background-color:#1E201E;">
                        <th style="color:#fff;padding:27px 29px;">Date</th>
                        <th style="color:#fff;padding:27px 29px;">Actual Performance Ratio</th>
                        <th style="color:#fff;padding:27px 29px;">Target Performance Ratio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($systemPerformance as $sp): ?>
                        <tr>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= $sp['date'] ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sp['actual_pr'], 2,',','.').'%' ?></td>
                            <td style="font-weight: 500;font-size: 12px;text-align: center;padding:17px 29px;"><?= number_format($sp['target_pr'], 2,',','.').'%' ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <?php if ($lastOverviewSection !== 'System Performance Insight'): ?>
            <div class="page_break" style="page-break-before: always;"></div>
        <?php endif; ?>    
    <?php endif; ?>






</div>