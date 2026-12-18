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

.tooltip-Inverter,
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

$InvSnMap = [
    1  => '1901209374',
    2  => '1901232899',
    3  => '1901231484',
    4  => '1901232105',
    5  => '1901230652',
    6  => '1901230319',
    7  => '1901233175',
    8  => '1901232341',
    9  => '1901233292',
    10 => '1901230655',
    11 => '1901233308',
    12 => '1901231487',
    13 => '1901230468',
    14 => '1901231076',
    15 => '1901231976',
    16 => '1980530115',
    17 => '1901231875',
    18 => '1901232351',
    19 => '1901231674',
    20 => '1901230628',
    21 => '1901230464',
    22 => '1901232340',
    23 => '1901232333',
    24 => '1901233233',
    25 => '1901232106',
    26 => '1901233268',
    27 => '1901232329',
    28 => '1901231957',
    // 29 => '1901232081',
    29 => '1901231674',
    30 => '1901232323',
    31 => '1901231528',
    32 => '1901232886',
    33 => '1901232322',
    34 => '1901230294',
    35 => '1901230667',
    36 => '1901232350',
    37 => '1901231891',
    38 => '1901232352',
    39 => '1901232805',
    40 => '1901233291',
    41 => '1901230428',
    42 => '1901232897',
    43 => '1901230665',
    44 => '1901233319',
];

$pvStrings = ['PV1', 'PV2'];
$prValues = [];
foreach ($InvSnMap as $InvNo => $sn) {
    $prValues[$sn] = [];

    foreach ($pvStrings as $pvString) {
        $avgpr = $this->string->get_average_pr($url, $sn, $date, $pvString);
		$pr = $avgpr->average_pr ?? 0;
		if($pr>100){
			$pr =100;
		}
        $prValues[$sn][$pvString] = $pr;
    }
}


$leftSortText = "
Inv 16 str 1
Inv 1 str 1
Inv 16 str 2
Inv 1 str 2
Inv 15 str 1
Inv 17 str 2
Inv 17 str 1
Inv 15 str 2
Inv 2 str 1
Inv 2 str 2
Inv 14 str 1
Inv 18 str 1
Inv 18 str 2
Inv 3 str 1
Inv 14 str 2
Inv 19 str 1
Inv 19 str 2
Inv 3 str 2
Inv 13 str 1
Inv 20 str 1
Inv 20 str 2
Inv 4 str 1
Inv 13 str 2
Inv 20 str 1
Inv 21 str 1
Inv 21 str 2
Inv 4 str 2
Inv 12 str 1
Inv 22 str 1
Inv 22 str 2
Inv 5 str 1
Inv 12 str 2
Inv 23 str 1
Inv 23 str 2
Inv 5 str 2
Inv 11 str 1
Inv 24 str 1
Inv 24 str 2
Inv 6 str 1
Inv 11 str 2
Inv 25 str 1
Inv 25 str 2
Inv 6 str 2
Inv 10 str 1
Inv 7 str 1
Inv 10 str 2
Inv 7 str 2
Inv 9 str 1
Inv 8 str 1
Inv 9 str 2
Inv 8 str 2
";

$rightSortText = "
Inv 44 str 1
Inv 44 str 2
Inv 43 str 1
Inv 43 str 2
Inv 42 str 1
Inv 42 str 2
Inv 41 str 1
Inv 41 str 2
Inv 39 str 2
Inv 40 str 1
Inv 40 str 2
Inv 39 str 1
Inv 38 str 1
Inv 38 str 2
Inv 36 str 2
Inv 37 str 1
Inv 37 str 2
Inv 36 str 1
Inv 35 str 1
Inv 35 str 2
Inv 33 str 2
Inv 34 str 1
Inv 34 str 2
Inv 33 str 1
Inv 32 str 1
Inv 32 str 2
Inv 30 str 2
Inv 31 str 1
Inv 31 str 2
Inv 29 str 1
Inv 29 str 2
Inv 30 str 1
Inv 27 str 2
Inv 28 str 2
Inv 28 str 1
Inv 27 str 1
Inv 26 str 2
Inv 26 str 1
";
?>
<?php
$stringData = [];


// =========================
// BLOK KIRI
// =========================
$leftShape = [
    [1, 1],
    [1, 2], [2, 2],
    [1, 3], [2, 3],
    [1, 4], [2, 4], [3, 4],[4, 4],
    [1, 5], [2, 5], [3, 5],[4, 5],
    [1, 6], [2, 6], [3, 6],[4, 6],
    [1, 7], [2, 7], [3, 7],[4, 7],
    [1, 8], [2, 8], [3, 8],[4, 8],[5, 8],
    [1, 9], [2, 9], [3, 9],[4, 9],
    [1, 10], [2, 10], [3, 10],[4, 10],
    [1, 11], [2, 11], [3, 11],[4, 11],
    [1, 12], [2, 12], [3, 12],[4, 12],
	[1, 13], [2, 13],
    [1, 14], [2, 14],
    [1, 15], [2, 15],
    [1, 16], [2, 16],
    [1, 17],
];

$leftStringData = buildStringDataFromSort(
    $leftSortText,
    $leftShape,
    $InvSnMap,
    $prValues
);

// =========================
// BLOK KANAN
// =========================
$rightShape = [
    [15, 1],
    [15, 2],
    [14, 3],[15, 3],
    [14, 4],[15, 4],
    [13, 5],[14, 5],
    [13, 6],[14, 6],[15, 6],
    [13, 7],[14, 7],[15, 7],
    [13, 8],[14, 8],[15, 8],
    [13, 9],[14, 9],[15, 9],
    [13, 10],[14, 10],[15, 10],
    [13, 11],[14, 11],[15, 11],
    [13, 12],[14, 12],[15, 12],
    [13, 13],[14, 13],[15, 13],
    [13, 14],[14, 14],[15, 14],
	[13, 15],[14, 15],
	[13, 16],
	
];

$rightStringData = buildStringDataFromSort(
    $rightSortText,
    $rightShape,
    $InvSnMap,
    $prValues
);



function buildStringDataFromSort($sortText, $shape, $InvSnMap, $prValues)
{
    $result = [];

    preg_match_all('/Inv\s*(\d+)\s*str\s*(\d+)/i', $sortText, $matches, PREG_SET_ORDER);

    foreach ($matches as $index => $match) {
        if (!isset($shape[$index])) {
            break;
        }

        $InvNo = (int) $match[1];
        $strNo = (int) $match[2];

        $sn = $InvSnMap[$InvNo] ?? null;
        $strKey = 'PV' . $strNo;
		// var_dump($strKey); die;

        if (!$sn) {
            continue;
        }

        $result[] = [
            'Inverter' => 'Inverter ' . $InvNo,
            'sn'       => $sn,
            'string'   => 'String ' . $strNo,
            'pr'       => $prValues[$sn][$strKey] ?? 0,
            'col'      => $shape[$index][0],
            'row'      => $shape[$index][1],
        ];
    }

    return $result;
}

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
                                <div class="tooltip-Inverter"><?= esc($item['Inverter']) ?></div>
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
