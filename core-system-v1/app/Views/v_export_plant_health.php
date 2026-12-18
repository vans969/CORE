<?php
if (!function_exists('plantHealthStatusExport')) {
    function plantHealthStatusExport($score)
    {
        $score = (float) $score;

        if ($score >= 80) {
            return 'Excellent';
        } elseif ($score >= 60) {
            return 'Good';
        } elseif ($score >= 40) {
            return 'Warning';
        }

        return 'Critical';
    }
}

if (!function_exists('exportPercentValue')) {
    function exportPercentValue($value, $decimals = 2)
    {
        return number_format((float) $value, $decimals, '.', '');
    }
}
?>

<center>
    <h3><?= esc($exportTitle) ?></h3>
</center>

<br>

<table border="1" style="border-collapse: collapse; width:100%;">
    <thead>
        <tr>
            <th>Site Name</th>
            <th>Energy Achievement</th>
            <th>PR</th>
            <th>EAF</th>
            <th>Health Percentage</th>
            <th>Health Category</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($plantHealthdatafix)): ?>
            <?php foreach ($plantHealthdatafix as $d): ?>
                <tr>
                    <td><?= esc($d['nama_project'] ?? '-') ?></td>
                    <td><?= exportPercentValue($d['energy_achievement'] ?? 0, 2) ?>%</td>
                    <td><?= exportPercentValue($d['pr'] ?? 0, 2) ?>%</td>
                    <td><?= exportPercentValue($d['eaf'] ?? 0, 2) ?>%</td>
                    <td><?= exportPercentValue($d['plant_health'] ?? 0, 2) ?>%</td>
                    <td><?= esc(plantHealthStatusExport($d['plant_health'] ?? 0)) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">No data available</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>