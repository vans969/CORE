<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .string-site-card {
        background: #0B0B0D;
        border: 1px solid #3B3B3B;
        border-radius: 8px;
        padding: 35px 40px;
        /* margin-top: 24px; */
    }

    .string-site-map {
        display: grid;
        grid-template-columns: repeat(12, 36px);
        grid-template-rows: repeat(14, 18px);
        gap: 8px;
        justify-content: center;
        position: relative;
        overflow: visible;
    }

    .string-item {
        width: 40px;
        height: 28px;
        /* border: 0.1px solid #DCE8FF; */
        border-radius: 3px;
        background: #DCE8FF;
        padding: 1.5px;
        position: relative;
        cursor: pointer;
        z-index: 2;
    }

    .string-item:hover {
        z-index: 999;
        /* transform: scale(1.15); */
    }

    .string-panel {
        width: 100%;
        height: 100%;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        grid-template-rows: repeat(4, 1fr);
        position: relative;
        overflow: hidden;
    }

    .string-cell {
        /* border: 0.05px solid rgba(255,255,255,0.45); */
    }

    .string-dots {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .string-dot {
        width: 1px;
        height: 1px;
        background: rgba(255, 255, 255, 0.85);
        border-radius: 50%;
        position: absolute;
        transform: translate(-50%, -50%);
    }

    .string-fault .string-cell {
        background: #FF2D2D;
    }

    .string-under .string-cell {
        background: #FFF500;
    }

    .string-meet .string-cell {
        background: #0A347A;
    }

    .string-over .string-cell {
        background: #32F23A;
    }


    .string-tooltip {
        position: absolute;
        top: 50%;
        left: 110%;
        transform: translateY(-50%);
        width: 240px;
        background: #F4F7FB;
        border-radius: 8px;
        padding: 14px 16px;
        color: #111827;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        z-index: 9999;

        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .string-item:hover .string-tooltip {
        opacity: 1;
        visibility: visible;
    }

    .string-tooltip-left {
        left: auto !important;
        right: 110% !important;
    }

    .tooltip-row {
        display: flex;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .tooltip-label {
        width: 80px;
        color: #D0D0D0;
    }

    .tooltip-separator {
        width: 12px;
        color: #D0D0D0;
    }

    .tooltip-value {
        flex: 1;
        color: #FFFFFF;
        font-weight: 500;
    }

    .tooltip-status {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        font-size: 12px;
        font-weight: 500;
    }

    .tooltip-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .legend-string {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .legend-item-string {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #FFFFFF;
        font-size: 12px;
    }

    .legend-color-string {
        width: 14px;
        height: 14px;
        border-radius: 4px;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .string-analysis-card {
            padding: 24px 16px;
        }

        .string-grid {
            gap: 16px;
            justify-content: flex-start;
        }

        .string-tooltip {
            left: 50%;
            top: 105%;
            transform: translateX(-50%);
        }
    }

    .tooltip-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .tooltip-inverter,
    .tooltip-sn {
        font-size: 12px;
        font-weight: 700;
        color: #111111;
        white-space: nowrap;
    }

    .tooltip-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .tooltip-string {
        display: flex;
        align-items: center;
        gap: 18px;
        font-size: 12px;
        font-weight: 500;
        color: #202124;
    }

    .tooltip-box {
        width: 24px;
        height: 24px;
        border-radius: 5px;
        display: inline-block;
    }

    .tooltip-pr {
        font-size: 12px;
        font-weight: 500;
        color: #202124;
    }
</style>

<?php
$url = $project['url_akses'];
$id_cluster_selected = $info['id_cluster_selected'];

$this->string = new \App\Models\StringModel();

$pvStrings = [
    'STR1',
    'STR2',
    'STR3',
    'STR4',
    'STR5',
    'STR6',
    'STR7',
    'STR8',
    'STR9',
    'STR10',
    'STR11',
    'STR12',
    'STR13',
    'STR14',
    'STR15',
    'STR16',
    'STR17',
    'STR18'
];

$prValues = [
    'A2140605677' => [], // inv 1
    'A2140605681' => [], // inv 2
    'A2140605669' => [], // inv 3
    'A2140204048' => [], // inv 4
];

// INVERTER 1
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140605677', $date, $pvString);
    $prValues['A2140605677'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv1_string1 = $prValues['A2140605677']['STR1'];
$pr_inv1_string2 = $prValues['A2140605677']['STR2'];
$pr_inv1_string3 = $prValues['A2140605677']['STR3'];
$pr_inv1_string4 = $prValues['A2140605677']['STR4'];
$pr_inv1_string5 = $prValues['A2140605677']['STR5'];
$pr_inv1_string6 = $prValues['A2140605677']['STR6'];
$pr_inv1_string7 = $prValues['A2140605677']['STR7'];
$pr_inv1_string8 = $prValues['A2140605677']['STR8'];
$pr_inv1_string9 = $prValues['A2140605677']['STR9'];

// INVERTER 2
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140605681', $date, $pvString);
    $prValues['A2140605681'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv2_string1 = $prValues['A2140605681']['STR1'];
$pr_inv2_string2 = $prValues['A2140605681']['STR2'];
$pr_inv2_string3 = $prValues['A2140605681']['STR3'];
$pr_inv2_string4 = $prValues['A2140605681']['STR4'];
$pr_inv2_string5 = $prValues['A2140605681']['STR5'];
$pr_inv2_string6 = $prValues['A2140605681']['STR6'];
$pr_inv2_string7 = $prValues['A2140605681']['STR7'];
$pr_inv2_string8 = $prValues['A2140605681']['STR8'];
$pr_inv2_string9 = $prValues['A2140605681']['STR9'];

// INVERTER 3
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140605669', $date, $pvString);
    $prValues['A2140605669'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv3_string1 = $prValues['A2140605669']['STR1'];
$pr_inv3_string2 = $prValues['A2140605669']['STR2'];
$pr_inv3_string3 = $prValues['A2140605669']['STR3'];
$pr_inv3_string4 = $prValues['A2140605669']['STR4'];
$pr_inv3_string5 = $prValues['A2140605669']['STR5'];
$pr_inv3_string6 = $prValues['A2140605669']['STR6'];
$pr_inv3_string7 = $prValues['A2140605669']['STR7'];
$pr_inv3_string8 = $prValues['A2140605669']['STR8'];
$pr_inv3_string9 = $prValues['A2140605669']['STR9'];

// INVERTER 4
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140204048', $date, $pvString);
    $prValues['A2140204048'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv4_string1 = $prValues['A2140204048']['STR1'];
$pr_inv4_string2 = $prValues['A2140204048']['STR2'];
?>

<?php
$stringData = [];

function addString(&$data, $col, $row, $pr, $inverter, $sn, $stringName)
{
    $data[] = [
        'inverter' => $inverter,
        'sn'       => $sn,
        'string'   => $stringName,
        'pr'       => $pr,
        'col'      => $col,
        'row'      => $row,
    ];
}

function addGroup(&$data, $shape, $offsetCol, $offsetRow)
{
    foreach ($shape as $pos) {
        addString(
            $data,
            $pos[0] + $offsetCol,
            $pos[1] + $offsetRow,
            $pos[2],
            $pos[3],
            $pos[4],
            $pos[5]
        );
    }
}

$block2x2 = [
    [1, 1, 95],
    [2, 1, 95],
    [1, 2, 95],
    [2, 2, 95],
];

$block2x3 = [
    [1, 1, 95],
    [2, 1, 95],
    [1, 2, 95],
    [2, 2, 95],
    [1, 3, 95],
    [2, 3, 95],
];

$block3x4 = [
    [1, 1, 95],
    [2, 1, 95],
    [3, 1, 95],
    [4, 1, 95],
    [5, 1, 95],
    [6, 1, 95],
    [1, 2, 95],
    [2, 2, 115],
    [3, 2, 95],
    [4, 2, 95],
    [5, 2, 95],
    [6, 2, 95],
    [1, 3, 95],
    [2, 3, 95],
    [3, 3, 95],
    [4, 3, 95],
    [5, 3, 95],
    [6, 3, 95],
    [1, 4, 95],
    [2, 4, 95],
    [3, 4, 95],
    [4, 4, 95],
    [5, 4, 95],
    [6, 4, 95],
];

$blockRightTop = [
    [1, 1, 95],
    [2, 1, 95],
    [3, 1, 115],
    [4, 1, 115],
    [1, 2, 82],
    [2, 2, 95],
    [3, 2, 95],
    [4, 2, 95],
];

$inv1 = 'A2140605677';
$inv2 = 'A2140605681';
$inv3 = 'A2140605669';
$inv4 = 'A2140204048';

/*
|--------------------------------------------------------------------------
| GROUP KIRI ATAS
|--------------------------------------------------------------------------
*/
$topLeftBlock1 = [
    [1, 1, $pr_inv3_string9, 'Inverter 3', $inv3, 'String-9'],
    [2, 1, $pr_inv3_string9, 'Inverter 3', $inv3, 'String-9'],
    [1, 2, $pr_inv3_string7, 'Inverter 3', $inv3, 'String-7'],
    [2, 2, $pr_inv3_string8, 'Inverter 3', $inv3, 'String-8'],
];

$topLeftBlock2 = [
    [1, 1, $pr_inv3_string5, 'Inverter 3', $inv3, 'String-5'],
    [2, 1, $pr_inv3_string5, 'Inverter 3', $inv3, 'String-5'],
    [1, 2, $pr_inv3_string6, 'Inverter 3', $inv3, 'String-6'],
    [2, 2, $pr_inv3_string4, 'Inverter 3', $inv3, 'String-4'],
    [1, 3, $pr_inv3_string3, 'Inverter 3', $inv3, 'String-3'],
    [2, 3, $pr_inv3_string4, 'Inverter 3', $inv3, 'String-4'],
];

$topLeftBlock3 = [
    [1, 1, $pr_inv3_string1, 'Inverter 3', $inv3, 'String-1'],
    [2, 1, $pr_inv3_string2, 'Inverter 3', $inv3, 'String-2'],
    [1, 2, $pr_inv2_string9, 'Inverter 2', $inv2, 'String-9'],
    [2, 2, $pr_inv3_string3, 'Inverter 3', $inv3, 'String-3'],
];

$topLeftBlock4 = [
    [1, 1, $pr_inv2_string7, 'Inverter 2', $inv2, 'String-7'],
    [2, 1, $pr_inv2_string7, 'Inverter 2', $inv2, 'String-7'],
    [1, 2, $pr_inv2_string8, 'Inverter 2', $inv2, 'String-8'],
    [2, 2, $pr_inv2_string6, 'Inverter 2', $inv2, 'String-6'],
    [1, 3, $pr_inv2_string9, 'Inverter 2', $inv2, 'String-9'],
];

addGroup($stringData, $topLeftBlock1, 1, 1);
addGroup($stringData, $topLeftBlock2, 4, 1);
addGroup($stringData, $topLeftBlock3, 7, 1);
addGroup($stringData, $topLeftBlock4, 10, 1);


/*
|--------------------------------------------------------------------------
| GROUP KIRI BAWAH
|--------------------------------------------------------------------------
*/
$bottomSmall = [
    [1, 1, $pr_inv2_string3, 'Inverter 2', $inv2, 'String-3'],
    [2, 1, $pr_inv2_string3, 'Inverter 2', $inv2, 'String-3'],
    [3, 1, $pr_inv2_string3, 'Inverter 2', $inv2, 'String-3'],
    [1, 2, $pr_inv2_string5, 'Inverter 2', $inv2, 'String-5'],
    [2, 2, $pr_inv2_string5, 'Inverter 2', $inv2, 'String-5'],
    [3, 2, $pr_inv2_string4, 'Inverter 2', $inv2, 'String-4'],
];

addGroup($stringData, $bottomSmall, 8, 12);


/*
|--------------------------------------------------------------------------
| GROUP TENGAH
|--------------------------------------------------------------------------
*/
$centerBlock1 = [
    [1, 1, $pr_inv1_string1, 'Inverter 1', $inv1, 'String-1'],
    [2, 1, $pr_inv1_string1, 'Inverter 1', $inv1, 'String-1'],
    [3, 1, $pr_inv1_string1, 'Inverter 1', $inv1, 'String-1'],
    [4, 1, $pr_inv1_string1, 'Inverter 1', $inv1, 'String-1'],
    [5, 1, $pr_inv2_string2, 'Inverter 2', $inv2, 'String-2'],
    [6, 1, $pr_inv2_string2, 'Inverter 2', $inv2, 'String-2'],

    [1, 2, $pr_inv1_string3, 'Inverter 1', $inv1, 'String-3'],
    [2, 2, $pr_inv1_string3, 'Inverter 1', $inv1, 'String-3'],
    [3, 2, $pr_inv4_string1, 'Inverter 4', $inv4, 'String-1'],
    [4, 2, $pr_inv4_string1, 'Inverter 4', $inv4, 'String-1'],
    [5, 2, $pr_inv2_string2, 'Inverter 2', $inv2, 'String-2'],
    [6, 2, $pr_inv2_string2, 'Inverter 2', $inv2, 'String-2'],

    [1, 3, $pr_inv1_string4, 'Inverter 1', $inv1, 'String-4'],
    [2, 3, $pr_inv1_string4, 'Inverter 1', $inv1, 'String-4'],
    [3, 3, $pr_inv2_string1, 'Inverter 2', $inv2, 'String-1'],
    [4, 3, $pr_inv2_string1, 'Inverter 2', $inv2, 'String-1'],
    [5, 3, $pr_inv2_string1, 'Inverter 2', $inv2, 'String-1'],
    [6, 3, $pr_inv2_string1, 'Inverter 2', $inv2, 'String-1'],
];

addGroup($stringData, $centerBlock1, 18, 8);


/*
|--------------------------------------------------------------------------
| GROUP KANAN ATAS
|--------------------------------------------------------------------------
*/
$rightTopBlock = [
    [1, 1, $pr_inv1_string6, 'Inverter 1', $inv1, 'String-6'],
    [2, 1, $pr_inv1_string7, 'Inverter 1', $inv1, 'String-7'],
    [3, 1, $pr_inv1_string8, 'Inverter 1', $inv1, 'String-8'],

    [1, 2, $pr_inv1_string5, 'Inverter 1', $inv1, 'String-5'],
    [2, 2, $pr_inv4_string2, 'Inverter 4', $inv4, 'String-2'],
    [3, 2, $pr_inv1_string9, 'Inverter 1', $inv1, 'String-9'],
];

addGroup($stringData, $rightTopBlock, 32, 1);

function getStringStatus($pr)
{
    if ($pr < 70) {
        return ['label' => 'Fault', 'color' => '#FF2D2D', 'class' => 'string-fault'];
    } elseif ($pr < 90) {
        return ['label' => 'Under Target', 'color' => '#FFF500', 'class' => 'string-under'];
    } elseif ($pr <= 110) {
        return ['label' => 'Meet Target', 'color' => '#0A347A', 'class' => 'string-meet'];
    } else {
        return ['label' => 'Over Target', 'color' => '#32F23A', 'class' => 'string-over'];
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <h1 class="text-white mb-2 title-big">
                    <?= $project['nama_project'] ?>
                </h1>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
            <div class="d-md-flex">
                <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/analysis/assettracking/' . $url_akses) ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span style="font-weight: 500;">Asset Tracking</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/analysis/stringcheck/' . $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>String Check</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/analysis/alarmlogging/' . $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 3) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>Alarm Logging</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="string-site-card">
            <div class="string-site-map">
                <?php foreach ($stringData as $item): ?>
                    <?php $status = getStringStatus($item['pr']); ?>
                    <div class="string-item <?= $status['class'] ?>"
                        style="grid-column: <?= $item['col'] ?>; grid-row: <?= $item['row'] ?>;">
                        <div class="string-panel">
                            <?php for ($i = 1; $i <= 24; $i++): ?>
                                <div class="string-cell"></div>
                            <?php endfor; ?>

                            <div class="string-dots">
                                <?php for ($row = 1; $row < 4; $row++): ?>
                                    <?php for ($col = 1; $col < 6; $col++): ?>
                                        <span class="string-dot"
                                            style="left: <?= ($col / 6) * 100 ?>%; top: <?= ($row / 4) * 100 ?>%;"></span>
                                    <?php endfor; ?>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="string-tooltip">
                            <div class="tooltip-top">
                                <div class="tooltip-inverter"><?= esc($item['inverter']) ?></div>
                                <div class="tooltip-sn"><?= esc($item['sn']) ?></div>
                            </div>

                            <div class="tooltip-bottom">
                                <div class="tooltip-string">
                                    <span class="tooltip-box" style="background: <?= $status['color'] ?>;"></span>
                                    <span><?= esc($item['string']) ?></span>
                                </div>

                                <div class="tooltip-pr">
                                    <?= number_format($item['pr'], 2, ',', '.') ?>%
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            </div>
        </div>
        <div class="legend-string mb-4">
            <div class="legend-item-string">
                <span class="legend-color-string" style="background:#FF2D2D;"></span>
                Fault
            </div>
            <div class="legend-item-string">
                <span class="legend-color-string" style="background:#FFF500;"></span>
                Under Target
            </div>
            <div class="legend-item-string">
                <span class="legend-color-string" style="background:#0A347A;"></span>
                Meet Target
            </div>
            <div class="legend-item-string">
                <span class="legend-color-string" style="background:#32F23A;"></span>
                Over Target
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.string-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            const tooltip = this.querySelector('.string-tooltip');

            tooltip.classList.remove('string-tooltip-left');

            const tooltipWidth = tooltip.offsetWidth;
            const itemRect = this.getBoundingClientRect();
            const rightPosition = itemRect.right + tooltipWidth + 20;

            if (rightPosition > window.innerWidth) {
                tooltip.classList.add('string-tooltip-left');
            }
        });
    });
</script>

<?= $this->endSection(); ?>