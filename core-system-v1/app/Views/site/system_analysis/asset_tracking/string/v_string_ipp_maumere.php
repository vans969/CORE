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
    grid-template-rows: repeat(23, 22px);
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
    background: rgba(255,255,255,0.85);
    border-radius: 50%;
    position: absolute;
    transform: translate(-50%, -50%);
}

.string-fault .string-cell { background: #FF2D2D; }
.string-under .string-cell { background: #FFF500; }
.string-meet .string-cell { background: #0A347A; }
.string-over .string-cell { background: #32F23A; }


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


?>

<?php
$this->string = new \App\Models\StringModel();
$url = $url;
$pvStrings = ['PV1', 'PV2'];
// $pvStrings = ['PV1', 'PV2', 'PV3', 'PV4'];

$invSnMap = [
    1  => '1980531702',
    2  => '1901374854',
    3  => '1901231628',
    4  => '1901233108',
    5  => '1901232339',
    6  => '1901232347',
    7  => '1901233221',
    8  => '1901232238',
    9  => '1901232353',
    10 => '1901233201',
    11 => '1901232895',
    12 => '1901232348',
    13 => '1901231483',
    14 => '1901231946',
    15 => '1901231897',
    16 => '1901231689',
    17 => '1901231673',
    18 => '1901232260',
    19 => '1901230463',
    20 => '1901231945',
    21 => '1901231951',
    22 => '1901232020',
    23 => '1901233193',
    24 => '1901230622',
    25 => '1901231895',
    26 => '1901231020',
    27 => '1901230435',
    28 => '1901230504',
    29 => '1901230433',
    30 => '1901230984',
    31 => '1901230165',
    32 => '1901230286',
    33 => '1901231491',
    34 => '1901230455',
    35 => '1901231701',
    36 => '1901231917',
    37 => '1901231874',
    38 => '1901231648',
    39 => '1901231993',
    40 => '1901231676',
    41 => '1901230462',
    42 => '1901231892',
    43 => '1901230487',
    // 44 => '1901232024',
    44 => '1980463849',
];

$prValues = [];
foreach ($invSnMap as $invNo => $sn) {
    $prValues[$sn] = [];

    foreach ($pvStrings as $pvString) {
        $avgpr = $this->string->get_average_pr($url, $sn, $date, $pvString);
		// var_dump($avgpr); die;
		$pr = $avgpr->average_pr ?? 0;
		if($pr>100){
			$pr =100;
		}
        $prValues[$sn][$pvString] = $pr;
    }

    // mapping string ke PV
    $prValues[$sn]['STR1'] = $prValues[$sn]['PV1'];
    $prValues[$sn]['STR2'] = $prValues[$sn]['PV1'];

    $prValues[$sn]['STR3'] = $prValues[$sn]['PV2'];
    $prValues[$sn]['STR4'] = $prValues[$sn]['PV2'];
}

function buildStringDataFromSort($sortText, $shape, $invSnMap, $prValues)
{
    $result = [];

    preg_match_all('/inv\s*(\d+)\s*str\s*(\d+)/i', $sortText, $matches, PREG_SET_ORDER);

    foreach ($matches as $index => $match) {
        if (!isset($shape[$index])) {
            break;
        }

        $invNo = (int) $match[1];
        $strNo = (int) $match[2];

        $sn = $invSnMap[$invNo] ?? null;
        $strKey = 'STR' . $strNo;

        if (!$sn) {
            continue;
        }

        $result[] = [
            'inverter' => 'Inverter ' . $invNo,
            'sn'       => $sn,
            'string'   => 'String ' . $strNo,
            'pr'       => $prValues[$sn][$strKey] ?? 0,
            'col'      => $shape[$index][0],
            'row'      => $shape[$index][1],
        ];
    }

    return $result;
}

$leftSortText = "
Inv 1 str 2
Inv 1 str 1
Inv 1 str 4
Inv 1 str 3
Inv 2 str 2
Inv 2 str 1
Inv 2 str 4
Inv 2 str 3
Inv 4 str 1
Inv 3 str 2
Inv 3 str 1
Inv 4 str 2
Inv 3 str 4
Inv 3 str 3
Inv 5 str 4
Inv 5 str 3
Inv 5 str 2
Inv 5 str 1
Inv 6 str 4
Inv 6 str 3
Inv 6 str 2
Inv 6 str 1
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 7 str 1
Inv 8 str 4
Inv 8 str 3
Inv 8 str 2
Inv 8 str 1
Inv 4 str 3
Inv 9 str 4
Inv 9 str 3
Inv 9 str 2
Inv 9 str 1
Inv 4 str 4
Inv 10 str 4
Inv 10 str 3
Inv 10 str 2
Inv 10 str 1
Inv 15 str 1
Inv 11 str 4
Inv 11 str 3
Inv 11 str 2
Inv 11 str 1
Inv 14 str 2
Inv 14 str 1
Inv 12 str 4
Inv 12 str 3
Inv 12 str 1
Inv 14 str 4
Inv 14 str 3
Inv 13 str 4
Inv 13 str 3
Inv 13 str 2
Inv 13 str 1
Inv 15 str 4
Inv 15 str 3
Inv 15 str 2
Inv 16 str 2
Inv 16 str 1
Inv 17 str 2
Inv 17 str 1
Inv 16 str 4
Inv 16 str 3
Inv 17 str 4
Inv 17 str 3
Inv 18 str 2
Inv 18 str 1
Inv 20 str 1
Inv 18 str 4
Inv 18 str 3
Inv 19 str 2
Inv 19 str 1
Inv 19 str 4
Inv 19 str 3
Inv 20 str 2
";

$rightSortText = "
inv 44 str 2
inv 44 str 1
inv 44 str 4
inv 44 str 3
inv 43 str 1
inv 43 str 4
inv 43 str 3
inv 43 str 2
inv 42 str 4
inv 42 str 3
inv 42 str 2
inv 42 str 1
inv 41 str 4
inv 41 str 3
inv 41 str 2
inv 41 str 1
inv 40 str 4
inv 40 str 3
inv 40 str 2
inv 40 str 1
inv 39 str 4
inv 39 str 3
inv 39 str 2
inv 39 str 1
inv 37 str 4
inv 37 str 3
inv 37 str 2
inv 37 str 1
inv 38 str 1
inv 36 str 4
inv 36 str 3
inv 36 str 2
inv 36 str 1
inv 38 str 2
inv 35 str 4
inv 35 str 3
inv 35 str 2
inv 35 str 1
inv 38 str 3
inv 34 str 4
inv 34 str 3
inv 34 str 2
inv 34 str 1
inv 38 str 4
inv 32 str 4
inv 32 str 3
inv 32 str 2
inv 32 str 1
inv 33 str 1
inv 31 str 4
inv 31 str 3
inv 31 str 2
inv 31 str 1
inv 33 str 2
inv 30 str 4
inv 30 str 3
inv 30 str 2
inv 30 str 1
inv 33 str 3
inv 29 str 4
inv 29 str 3
inv 29 str 2
inv 29 str 1
inv 33 str 4
inv 28 str 4
inv 28 str 3
inv 28 str 2
inv 28 str 1
inv 27 str 4
inv 27 str 3
inv 27 str 2
inv 27 str 1
inv 26 str 4
inv 26 str 3
inv 26 str 2
inv 26 str 1
inv 25 str 4
inv 25 str 3
inv 25 str 2
inv 25 str 1
inv 24 str 4
inv 24 str 3
inv 24 str 2
inv 24 str 1
inv 24 str 2
inv 24 str 1
inv 23 str 1
inv 24 str 4
inv 24 str 3
inv 23 str 2
inv 21 str 2
inv 21 str 1
inv 23 str 3
inv 21 str 4
inv 21 str 3
inv 23 str 4
inv 20 str 4
inv 20 str 3
";


?>
<?php
$stringData = [];

// helper tambah data
function addString(&$data, $col, $row, $pr = 95, $inverter = 'Inverter 1', $sn = 'SUN2000-50KTL-M3')
{
    $no = count($data) + 1;

    $data[] = [
        'inverter' => $inverter,
        'sn'       => $sn,
        'string'   => 'String-' . $no,
        'pr'       => $pr,
        'col'      => $col,
        'row'      => $row,
    ];
}

// =========================
// BLOK KIRI
// =========================
$leftShape = [
    [5, 1], [6, 1],
    [5, 2], [6, 2],
    [5, 3], [6, 3],
    [5, 4], [6, 4],
    [4, 5], [5, 5], [6, 5],
    [4, 6], [5, 6], [6, 6],
    [3, 7], [4, 7], [5, 7], [6, 7],
    [3, 8], [4, 8], [5, 8], [6, 8],
    [3, 9], [4, 9], [5, 9], [6, 9],
    [3, 10], [4, 10], [5, 10], [6, 10],
    [2, 11], [3, 11], [4, 11], [5, 11], [6, 11],
    [2,12], [3,12], [4,12], [5,12], [6,12],
    [2,13], [3,13], [4,13], [5,13], [6,13],
    [1,14], [2,14], [3,14], [4,14], [5,14], [6,14],
    [1,15], [2,15], [3,15], [4,15], [5,15], [6,15],
    [3,16], [4,16], [5,16], [6,16],
    [3,17], [4,17], [5,17], [6,17],
    [4,18], [5,18], [6,18],
    [5,19], [6,19],
    [5,20], [6,20],
    [6,21],
];

$leftStringData = buildStringDataFromSort(
    $leftSortText,
    $leftShape,
    $invSnMap,
    $prValues
);

// =========================
// BLOK KANAN
// =========================
$rightShape = [
    [8, 1], [9, 1],
    [8, 2], [9, 2], [10, 2],
    [8, 3], [9, 3], [10, 3],
    [8, 4], [9, 4], [10, 4], [11, 4],
    [8, 5], [9, 5], [10, 5], [11, 5],
    [8, 6], [9, 6], [10, 6], [11, 6],
    [8, 7], [9, 7], [10, 7], [11, 7],
    [8, 8], [9, 8], [10, 8], [11, 8], [12, 8],
    [8, 9], [9, 9], [10, 9], [11, 9], [12, 9],
    [8,10], [9,10], [10,10], [11,10], [12,10],
    [8,11], [9,11], [10,11], [11,11], [12,11],
    [8,12], [9,12], [10,12], [11,12], [12,12],
    [8,13], [9,13], [10,13], [11,13], [12,13],
    [8,14], [9,14], [10,14], [11,14], [12,14],
	[8,15], [9,15], [10,15], [11,15], [12,15],
    [8,16], [9,16], [10,16], [11,16],
	[8,17], [9,17], [10,17], [11,17],
    [8,18], [9,18], [10,18], [11,18],
    [8,19], [9,19], [10,19], [11,19],
    [8,20], [9,20], [10,20], [11,20],
    [8,21], [9,21], [10,21],
    [8,22], [9,22], [10,22],
    [8,23], [9,23], [10,23],
    [8,24], [9,24], [10,24],
    [8,25], [9,25],
];

$rightStringData = buildStringDataFromSort(
    $rightSortText,
    $rightShape,
    $invSnMap,
    $prValues
);
$stringData = array_merge($leftStringData, $rightStringData);



function getStringStatus($pr,$pr_target)
{
    if ($pr == 0) {
        return ['label' => 'Fault', 'color' => '#FF2D2D', 'class' => 'string-fault'];
    } elseif ($pr < $pr_target) {
        return ['label' => 'Under Target', 'color' => '#FFF500', 'class' => 'string-under'];
    } elseif ($pr == $pr_target) {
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
                    <?php $status = getStringStatus($item['pr'],$pr_target); ?>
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
    item.addEventListener('mouseenter', function () {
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
