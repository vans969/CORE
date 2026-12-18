<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .string-analysis-card {
        background: #0B0B0D;
        border: 1px solid #3B3B3B;
        border-radius: 8px;
        padding: 35px 40px;
        margin-top: 24px;
    }

    .string-grid {
    display: grid;
    grid-template-columns: repeat(13, 68px);
    column-gap: 16px;
    row-gap: 22px;
    justify-content: flex-start;
    align-items: flex-start;
}

    .string-item {
        position: relative;
        width: 68px;
        height: 128px;
        border-radius: 5px;
        border: 1px solid #DCE8FF;
        padding: 4px;
        cursor: pointer;
        background: #DCE8FF;
        transition: 0.2s ease;
    }

    .string-item:hover {
        /* transform: translateY(-4px); */
        box-shadow: 0 0 18px rgba(255, 255, 255, 0.25);
        z-index: 10;
    }

    .string-panel {
    width: 100%;
    height: 100%;
    border-radius: 2px;
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(10, 1fr);
    overflow: hidden;
    position: relative;
}

.string-cell {
    border: 0.5px solid rgba(255, 255, 255, 0.45);
    position: relative;
}

/* hapus dot lama */
.string-cell::after {
    display: none;
}

/* layer dot */
.string-dots {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.string-dot {
    width: 3px;
    height: 3px;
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
?>
<?php
$this->string = new \App\Models\StringModel();


$url = $url;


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

<?php


$pvStrings = [
    'PV2',
    'PV4',
    'PV6',
    'PV8',
    'PV10',
    'PV12',
    'PV14',
    'PV16',
    'PV18',
    'PV20'
];

$pvStringsInv3 = [
    'PV1',
    'PV3',
    'PV5',
    'PV7',
];

$prValues = [
    '6T24A9010088' => [],
    '6T24A9010129' => [],
    '6T2469053598' => [],
];

// Loop untuk mengambil PR untuk inverter 6T24A9010088
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '6T24A9010088', $date, $pvString);
    $prValues['6T24A9010088'][$pvString] = $avgpr->average_pr ?? 0;
}

// Loop untuk mengambil PR untuk inverter 6T24A9010129
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '6T24A9010129', $date, $pvString);
    $prValues['6T24A9010129'][$pvString] = $avgpr->average_pr ?? 0;
}

// INVERETER 3
// Loop untuk mengambil PR untuk inverter 6T24A9010129
foreach ($pvStringsInv3 as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '6T2469053598', $date, $pvString);
    $prValues['6T2469053598'][$pvString] = $avgpr->average_pr ?? 0;
}

$stringOrder = [
    // INV 2
    ['inv' => '6T24A9010129', 'pv' => 'PV4','stringName' => 'String 2'],
    ['inv' => '6T24A9010129', 'pv' => 'PV6','stringName' => 'String 3'],
    ['inv' => '6T24A9010129', 'pv' => 'PV8','stringName' => 'String 4'],
    ['inv' => '6T24A9010129', 'pv' => 'PV10','stringName' => 'String 5'],
    ['inv' => '6T24A9010129', 'pv' => 'PV12','stringName' => 'String 6'],
    ['inv' => '6T24A9010129', 'pv' => 'PV14','stringName' => 'String 7'],
    ['inv' => '6T24A9010129', 'pv' => 'PV16','stringName' => 'String 8'],
    ['inv' => '6T24A9010129', 'pv' => 'PV18','stringName' => 'String 9'],
    ['inv' => '6T24A9010129', 'pv' => 'PV20','stringName' => 'String 10'],

    // INV 3
    ['inv' => '6T2469053598', 'pv' => 'PV1','stringName' => 'String 1'],
    ['inv' => '6T2469053598', 'pv' => 'PV3','stringName' => 'String 2'],
    ['inv' => '6T2469053598', 'pv' => 'PV5','stringName' => 'String 3'],
    ['inv' => '6T2469053598', 'pv' => 'PV7','stringName' => 'String 4'],

    // INV 2 terakhir
    ['inv' => '6T24A9010129', 'pv' => 'PV2','stringName' => 'String 1'],
    // INV 1
    ['inv' => '6T24A9010088', 'pv' => 'PV2','stringName' => 'String 1'],
    ['inv' => '6T24A9010088', 'pv' => 'PV4','stringName' => 'String 2'],
    ['inv' => '6T24A9010088', 'pv' => 'PV6','stringName' => 'String 3'],
    ['inv' => '6T24A9010088', 'pv' => 'PV8','stringName' => 'String 4'],
    ['inv' => '6T24A9010088', 'pv' => 'PV10','stringName' => 'String 5'],
    ['inv' => '6T24A9010088', 'pv' => 'PV12','stringName' => 'String 6'],
    ['inv' => '6T24A9010088', 'pv' => 'PV14','stringName' => 'String 7'],
    ['inv' => '6T24A9010088', 'pv' => 'PV16','stringName' => 'String 8'],
    ['inv' => '6T24A9010088', 'pv' => 'PV18','stringName' => 'String 9'],
    ['inv' => '6T24A9010088', 'pv' => 'PV20','stringName' => 'String 10'],
];
$stringData = [];

$invName = [
    '6T24A9010088' => 'Inverter 1',
    '6T24A9010129' => 'Inverter 2',
    '6T2469053598' => 'Inverter 3',
];

foreach ($stringOrder as $item) {

    $sn = $item['inv'];
    $pv = $item['pv'];
	$stringName = $item['stringName'];

    $stringData[] = [
        'inverter' => $invName[$sn],
        'sn'       => $sn,
        'string'   => $stringName ,
        'pr'       => $prValues[$sn][$pv] ?? 0,
    ];
}

function getStringStatus($pr,$pr_target)
{
    if ($pr ==0) {
        return [
            'label' => 'Fault',
            'color' => '#FF2D2D',
            'class' => 'string-fault'
        ];
    } elseif ($pr < $pr_target) {
        return [
            'label' => 'Under Target',
            'color' => '#FFF500',
            'class' => 'string-under'
        ];
    } elseif ($pr == $pr_target) {
        return [
            'label' => 'Meet Target',
            'color' => '#0A347A',
            'class' => 'string-meet'
        ];
    } else {
        return [
            'label' => 'Over Target',
            'color' => '#32F23A',
            'class' => 'string-over'
        ];
    }
}
?>


<div class="row">
    <div class="col-md-12">
        <div class="string-analysis-card">
            <div class="string-grid">
                <?php foreach ($stringData as $item): ?>
                    <?php $status = getStringStatus($item['pr'],$pr_target); ?>
                    <div class="string-item <?= $status['class'] ?>">
                        <div class="string-panel">
							<?php for ($i = 1; $i <= 60; $i++): ?>
								<div class="string-cell"></div>
							<?php endfor; ?>

							<div class="string-dots">
								<?php for ($row = 1; $row < 10; $row++): ?>
									<?php for ($col = 1; $col < 6; $col++): ?>
										<span
											class="string-dot"
											style="left: <?= ($col / 6) * 100 ?>%;top: <?= ($row / 10) * 100 ?>%;"></span>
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
		 <div class="legend-string">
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

        const rightPosition = itemRect.right + (itemRect.width * 0.10) + tooltipWidth;

        if (rightPosition > window.innerWidth) {
            tooltip.classList.add('string-tooltip-left');
        }
    });
});
</script>


<?= $this->endSection(); ?>
