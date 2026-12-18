<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<?php

$url = $project['url_akses'];
$id_cluster_selected = $info['id_cluster_selected'];
?>

<style>
.string-site-card {
     background: #0B0B0D;
        border: 1px solid #3B3B3B;
        border-radius: 8px;
        padding: 35px 40px;
        /* margin-top: 24px; */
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


.string-site-map {
    display: grid;
	/* border: 1px solid red; */
    grid-template-columns: repeat(5, 100px);
    grid-template-rows: repeat(10, 28px);
    gap: 7px;
    justify-content: center;
    position: relative;
    overflow: visible;
}

.string-item {
    width: 100px;
    height: 28px;
    border-radius: 3px;
    background: #DCE8FF;
    padding: 1.5px;
    position: relative;
    cursor: pointer;
    z-index: 2;
}
</style>

<?php
$this->string = new \App\Models\StringModel();
/*
|--------------------------------------------------------------------------
| LAYOUT SITE BARU
|--------------------------------------------------------------------------
| Format [col, row, pr]
| col = posisi kanan/kiri
| row = posisi atas/bawah
|--------------------------------------------------------------------------
*/
$siteShape = [
    // =========================
    // AREA ATAS KIRI
    // =========================
    [1, 1, 5], [2, 1, 5], [3, 1, 95],
    [1, 2, 82], [2, 2, 2], [3, 2, 82],
    [1, 3, 95], [2, 3, 68], [3, 3, 95],
    [1, 4, 82], [2, 4, 82], [3, 4, 82],
    [1, 5, 95], [2, 5, 68], [3, 5, 95],
    [1, 6, 82], [2, 6, 82], [3, 6, 82],
    [1, 7, 95], [2, 7, 68], [3, 7, 95],
    [1, 8, 82], [2, 8, 82], [3, 8, 82],
    [1, 9, 82], [2, 9, 82], [3, 9, 82],
    [1, 10, 82], [2, 10, 82], [3, 10, 82],

    // =========================
    // AREA ATAS TENGAH
    // =========================
    [4, 3, 95],
    [4, 4, 82], [5, 4, 2],
    [4, 5, 95], [5, 5, 68],
    [4, 6, 82], [5, 6, 82],
    [4, 7, 95], [5, 7, 68],
    [4, 8, 82], [5, 8, 82],
    [4, 9, 82], [5, 9, 82],
    [4, 10, 82],[5, 10, 2],

    [6, 5, 95], [7, 6, 82],
    [6, 6, 82], [7, 7, 82],
    [6, 7, 95], [7, 8, 68],
    [6, 8, 82], [7, 9, 82],
    [6, 9, 82], [7, 10, 20],
    [6, 10, 2],

    // AREA BAWAH KIRI
	[1, 14, 82], [2, 14, 82], [3, 14, 82], [4, 14, 82],
	[1, 15, 95], [2, 15, 68], [3, 15, 95], [4, 15, 68],
	[1, 16, 65], [2, 16, 65], [3, 16, 82], [4, 16, 82],
	[1, 17, 65], [2, 17, 65], [3, 17, 95], [4, 17, 68],
	// AREA BAWAH TENGAH
	[5, 14, 82], [6, 14, 82], [7, 14, 82], [8, 14, 82],
	[5, 15, 95], [6, 15, 68], [7, 15, 95], [8, 15, 68],
	[5, 16, 82], [6, 16, 82], [7, 16, 65], [8, 16, 65],
	[5, 17, 95], [6, 17, 68], [7, 17, 65], [8, 17, 65],
	];

	$invSnMap = [
    1  => '1900754403',
    2  => '1900750169',
    3  => '1900753990',
    4  => '1900754470',
    5  => '1900754413',
    6  => '1900754274',
    7  => '1900754449',
    8  => '1900754063',
    9  => '1900752837',
    10 => '1900754318',
    11 => '1900750204',
    12 => '1900754368',
    13 => '1900753184',
    14 => '1900754433',
    15 => '1900750348',
    16 => '1900750128',
    17 => '1900750196',
    18 => '1900754069',
    19 => '1900754285',
    20 => '1900752531',
    21 => '1900750674',
    22 => '1900750475',
    23 => '1900754288',
    24 => '1900754310',
    25 => '1900753452',
    26 => '1900754304',
    27 => '1901335162',
    28 => '1900750325',
    29 => '1901334061',
    30 => '1900753986',
    31 => '1900754303',
    32 => '1900754367',
    33 => '1900754037',
    34 => '1900754558',
    35 => '1900754166',
    36 => '1900754345',
    37 => '1901325188',
    38 => '1900754521',
    39 => '1900754511',
    40 => '1900752834',
    41 => '1900754453',
    42 => '1900754512',
    43 => '1900754563',
    44 => '1900750839',
];

$pvStrings = ['PV1', 'PV2'];

$prValues = [];

foreach ($invSnMap as $invNo => $sn) {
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

$sortText = "
inv 16 str 1
inv 21 str 1
inv 26 str 1
inv 16 str 2
inv 21 str 2
inv 26 str 2
inv 17 str 1
inv 22 str 1
inv 27 str 1
inv 17 str 2
inv 22 str 2
inv 27 str 2
inv 18 str 1
inv 23 str 1
inv 28 str 1
inv 18 str 2
inv 23 str 2
inv 27 str 2
inv 19 str 1
inv 24 str 1
inv 29 str 1
inv 19 str 2
inv 24 str 2
inv 29 str 2
inv 20 str 1
inv 25 str 1
inv 30 str 1
inv 20 str 2
inv 25 str 2
inv 30 str 2
inv 31 str 1
inv 31 str 2
inv 35 str 1
inv 32 str 1
inv 35 str 2
inv 32 str 2
inv 36 str 1
inv 33 str 1
inv 36 str 2
inv 33 str 2
inv 37 str 1
inv 34 str 1
inv 37 str 2
inv 34 str 2
inv 38 str 1
inv 38 str 2
inv 39 str 1
inv 41 str 2
inv 39 str 2
inv 42 str 1
inv 40 str 1
inv 42 str 2
inv 40 str 2
inv 43 str 1
inv 41 str 1
inv 43 str 2
inv 2 str 2
inv 4 str 2
inv 6 str 2
inv 8 str 2
inv 2 str 1
inv 4 str 1
inv 6 str 1
inv 8 str 1
inv 1 str 2
inv 3 str 2
inv 5 str 2
inv 7 str 2
inv 1 str 1
inv 3 str 1
inv 5 str 1
inv 7 str 1
inv 10 str 2
inv 12 str 2
inv 14 str 2
inv 44 str 2
inv 10 str 1
inv 12 str 1
inv 14 str 1
inv 44 str 1
inv 9 str 2
inv 11 str 2
inv 13 str 2
inv 15 str 2
inv 9 str 1
inv 11 str 1
inv 13 str 1
inv 15 str 1
";

function buildStringDataFromSort($sortText, $siteShape, $invSnMap, $prValues)
{
    $result = [];

    preg_match_all('/inv\s*(\d+)\s*str\s*(\d+)/i', $sortText, $matches, PREG_SET_ORDER);

    foreach ($matches as $index => $match) {
        if (!isset($siteShape[$index])) {
            break;
        }

        $invNo = (int) $match[1];
        $strNo = (int) $match[2];

        $sn = $invSnMap[$invNo] ?? null;
        $pv = 'PV' . $strNo;

        if (!$sn) {
            continue;
        }

        $result[] = [
            'inverter' => 'Inverter ' . $invNo,
            'sn'       => $sn,
            'string'   => 'String ' . $strNo,
            'pr'       => $prValues[$sn][$pv] ?? 0,
            'col'      => $siteShape[$index][0],
            'row'      => $siteShape[$index][1],
        ];
    }

    return $result;
}

$stringData = buildStringDataFromSort(
    $sortText,
    $siteShape,
    $invSnMap,
    $prValues
);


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
                        <span>Alarm Logging </span>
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
