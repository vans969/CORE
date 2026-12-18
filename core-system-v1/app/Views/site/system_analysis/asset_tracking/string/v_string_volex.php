<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php
// Page 1 of VLX EL-001-008 and EL-002-008.
// Group: horizontal offset, inverter number, strings from left to right.
// Repeated positions refer to the same physical string.
$statusColor = static function (float $pr) use ($pr_target): string {
    if ($pr < 70) {
        return 'red';
    }
    if ($pr < $pr_target) {
        return 'yellow';
    }
    return $pr <= 110 ? 'blue' : 'green';
};

$buildings = [
    14 => [
        'name' => 'Building 1',
        'rows' => [
            [[0, 1, range(1, 3)], [3.6, 1, range(4, 9)], [10.2, 2, range(1, 5)]],
            [[0, 1, range(10, 15)], [11.2, 2, range(9, 6)]],
            [[0.25, 4, [7, 8, 9, 12, 13]], [11.2, 2, [11, 10]]],
            [[0.25, 4, range(7, 1)], [7.25, 3, range(6, 1)], [13.25, 2, range(12, 16)]],
            [[0.25, 4, range(16, 14)], [9.25, 3, range(15, 7)]],
            [[0.25, 4, [16, 15, 14, 11, 10]], [8.25, 3, range(16, 7)]],
        ],
    ],
    15 => [
        'name' => 'Building 2',
        'rows' => [
            [[0, 1, range(1, 15)], [15, 2, range(1, 4)]],
            [[0.5, 3, [12, 11, 10, 7, 7, 6, 5, 2, 2, 1]], [10.5, 2, [14, 11, 11, 10, 9, 6, 6, 5]]],
            [[0.5, 3, [12, 11, 9, 9, 8, 8, 4, 4, 3, 3]], [10.5, 2, [13, 13, 12, 12, 9, 8, 7, 7]]],
        ],
    ],
];
?>

<style>
    .volex-analysis-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        padding: 8px;
        border-radius: 8px;
        background: #151418;
    }

    .volex-analysis-tabs a {
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 12px;
        color: #7e7e7e;
    }

    .volex-analysis-tabs a[aria-current="page"] {
        background: #0b0b0d;
        color: #fff;
    }

    .volex-string-card {
        background: #0b0b0d;
        border: 1px solid #3b3b3b;
        border-radius: 8px;
        padding: clamp(16px, 2.5vw, 35px) clamp(16px, 3vw, 40px);
        margin-bottom: 24px;
        overflow-x: auto;
    }

    .volex-string-card h2 {
        color: white;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .volex-string-row {
        position: relative;
        container-type: inline-size;
        min-width: 570px;
        aspect-ratio: 570 / 18;
        margin-top: 0.88%;
    }

    .volex-string-card[data-cluster="14"] .volex-string-row:nth-of-type(2),
    .volex-string-card[data-cluster="14"] .volex-string-row:nth-of-type(4) {
        margin-top: 2.1%;
    }

    .volex-string-card[data-cluster="14"] .volex-string-row:nth-of-type(3) {
        margin-top: 4.74%;
    }

    .volex-string-group {
        position: absolute;
        display: flex;
        height: 100%;
        gap: calc(100cqw * 4 / 570);
    }

    .volex-string-card .string-item {
        width: calc(100cqw * 26 / 570);
        height: 100%;
        border: 0.1px solid #dce8ff;
        border-radius: 3px;
        background: #dce8ff;
        padding: 1px;
        position: relative;
    }

    .volex-string-card .string-panel {
        height: 100%;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        grid-template-rows: repeat(4, 1fr);
        overflow: hidden;
    }

    .volex-string-card .string-cell { background: var(--panel-color); }
    .volex-string-map {
        padding-bottom: 32px;
    }

    .volex-string-map .string-blue { --panel-color: #0a347a; }
    .volex-string-map .string-green { --panel-color: #32f23a; }
    .volex-string-map .string-yellow { --panel-color: #fff500; }
    .volex-string-map .string-red { --panel-color: #ff2d2d; }

    .volex-string-legend {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px 24px;
        color: white;
        font-size: 12px;
    }

    .volex-string-legend span::before {
        content: '';
        display: inline-block;
        width: 14px;
        height: 14px;
        margin-right: 8px;
        border-radius: 4px;
        vertical-align: middle;
        background: var(--panel-color);
    }

    #volex-string-tooltip {
        position: fixed;
        z-index: 9999;
        pointer-events: none;
        width: min(240px, calc(100vw - 16px));
        padding: 14px 16px;
        border-radius: 8px;
        background: #f4f7fb;
        color: #111827;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .35);
        font-size: 12px;
    }

    #volex-string-tooltip strong {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    #volex-string-tooltip .string-color {
        display: inline-block;
        vertical-align: middle;
        width: 18px;
        height: 18px;
        margin-right: 10px;
        border-radius: 4px;
    }

    .volex-string-card .string-dot {
        position: absolute;
        width: max(1px, 0.09cqw);
        height: max(1px, 0.09cqw);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.85);
        transform: translate(-50%, -50%);
    }
</style>

<div class="header-dashboard">
    <h1 class="text-white mb-2 title-big"> <?= esc($project['nama_project']) ?></h1>
</div>

<nav class="volex-analysis-tabs mb-4" aria-label="System Analysis">
    <a href="<?= esc(volexAnalysisUrl('assettracking', $url_akses), 'attr') ?>">Asset Tracking</a>
    <a href="<?= esc(volexAnalysisUrl('stringcheck', $url_akses), 'attr') ?>" aria-current="page">String Check</a>
    <a href="<?= esc(volexAnalysisUrl('alarmlogging', $url_akses), 'attr') ?>">Alarm Logging</a>
</nav>

<div class="volex-string-map">
<?php foreach ($buildings as $cluster => $building): ?>
    <?php if ($id_cluster !== 'all' && (int) $id_cluster !== $cluster) continue; ?>
    <section class="volex-string-card" data-cluster="<?= $cluster ?>">
        <h2><?= esc($building['name']) ?></h2>
        <?php foreach ($building['rows'] as $groups): ?>
            <div class="volex-string-row">
                <?php foreach ($groups as [$offset, $inverter, $strings]): ?>
                    <?php $device = $inverters[$cluster][$inverter] ?? null; ?>
                    <div class="volex-string-group" style="left: <?= $offset * 100 / 19 ?>%;">
                        <?php foreach ($strings as $string): ?>
                            <?php $pr = $device['pr']['STR' . $string] ?? $device['pr']['PV' . $string] ?? 0; ?>
                            <div class="string-item string-<?= $statusColor($pr) ?>"
                                 data-sn="<?= esc($device['sn'] ?? '', 'attr') ?>"
                                 data-pr="<?= number_format($pr, 2, ',', '.') . '%' ?>"
                                 data-inverter="<?= esc($device['name'] ?? 'Inverter ' . $inverter, 'attr') ?>" data-string="S<?= $string ?>" tabindex="0"
                                 aria-label="<?= esc($building['name'], 'attr') ?> Inverter <?= $inverter ?> String <?= $string ?>">
                                <div class="string-panel">
                                    <?php for ($cell = 0; $cell < 24; $cell++): ?>
                                        <div class="string-cell"></div>
                                    <?php endfor; ?>
                                    <?php for ($row = 1; $row < 4; $row++): ?>
                                        <?php for ($col = 1; $col < 6; $col++): ?>
                                            <span class="string-dot" style="left: <?= $col / 6 * 100 ?>%; top: <?= $row * 25 ?>%;"></span>
                                        <?php endfor; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php endforeach; ?>
    <div class="volex-string-legend mb-4">
        <span class="string-red">Fault</span>
        <span class="string-yellow">Under Target</span>
        <span class="string-blue">Meet Target</span>
        <span class="string-green">Over Target</span>
    </div>
</div>

<div id="volex-string-tooltip" role="tooltip" hidden>
    <strong>
        <span><span class="inverter-number">—</span></span>
        <span class="inverter-sn">—</span>
    </strong>
    <div class="d-flex align-items-center">
        <span class="string-color"></span>
        <span class="string-name"></span>
        <b class="ms-auto string-pr">—</b>
    </div>
</div>

<script>
(() => {
    const tooltip = document.getElementById('volex-string-tooltip');
    document.body.appendChild(tooltip);

    function showTooltip(event) {
        const item = event.currentTarget;
        tooltip.querySelector('.inverter-number').textContent = item.dataset.inverter || '—';
        tooltip.querySelector('.inverter-sn').textContent = item.dataset.sn || '—';
        tooltip.querySelector('.string-name').textContent = 'String ' + item.dataset.string.slice(1);
        tooltip.querySelector('.string-pr').textContent = item.dataset.pr || '—';
        tooltip.querySelector('.string-color').style.backgroundColor =
            getComputedStyle(item).getPropertyValue('--panel-color');
        tooltip.hidden = false;

        const rect = item.getBoundingClientRect();
        const width = tooltip.offsetWidth;
        const height = tooltip.offsetHeight;
        const left = rect.right + width + 16 <= window.innerWidth
            ? rect.right + 8
            : rect.left - width - 8;
        const top = rect.top + (rect.height - height) / 2;
        tooltip.style.left = Math.max(8, left) + 'px';
        tooltip.style.top = Math.max(8, Math.min(top, window.innerHeight - height - 8)) + 'px';
    }

    function hideTooltip() {
        tooltip.hidden = true;
    }

    document.querySelectorAll('.volex-string-card .string-item').forEach(item => {
        item.addEventListener('mouseenter', showTooltip);
        item.addEventListener('mouseleave', hideTooltip);
        item.addEventListener('focus', showTooltip);
        item.addEventListener('blur', hideTooltip);
    });
    document.addEventListener('scroll', hideTooltip, true);
    window.addEventListener('resize', hideTooltip);
})();
</script>

<?= $this->endSection() ?>
