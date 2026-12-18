<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
	.string-site-card {
     background: #0B0B0D;
        border: 1px solid #3B3B3B;
        border-radius: 8px;
        padding: 35px 40px;
		text-align: center;
        /* margin-top: 24px; */
}
.site-string-card {
    background:#0B0B0D;
    border:1px solid #3B3B3B;
    border-radius:8px;
    padding:20px;
    overflow:auto;
}

.string-site-map {
    display:grid;
    grid-template-columns:repeat(35, 26px);
    grid-template-rows:repeat(30, 18px);
    gap:4px;
    justify-content:center;
    position:relative;
    min-width:max-content;
}

.string-item {
    width:26px;
    height:18px;
    border:0.1px solid #DCE8FF;
    border-radius:3px;
    background:#DCE8FF;
    padding:1px;
    position:relative;
}

.string-panel {
    width:100%;
    height:100%;
    display:grid;
    grid-template-columns:repeat(6, 1fr);
    grid-template-rows:repeat(4, 1fr);
    overflow:hidden;
}

.string-cell {
    /* border:0.3px solid rgba(255,255,255,.45); */
}

.string-green .string-cell { background:#32F23A; }
.string-yellow .string-cell { background:#FFF500; }
.string-blue .string-cell { background:#0A347A; }
.string-red .string-cell { background:#FF2D2D; }
.string-dots {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.string-dot {
    width: 0.5px;
    height: 0.5px;
    background: rgba(255,255,255,0.85);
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
    box-shadow: 0 12px 30px rgba(0,0,0,0.35);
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

.tooltip-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.tooltip-Inverter,
.tooltip-sn {
    font-size: 12px;
    font-weight: 700;
    color: #111;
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
    gap: 10px;
    font-size: 12px;
    color: #202124;
}

.tooltip-box {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    display: inline-block;
}

.tooltip-pr {
    font-size: 12px;
    color: #202124;
}

.legend-string {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 24px;
    margin-top: 18px;
    margin-bottom: 24px;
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
}
</style>

<?php
$url = $project['url_akses'];
$id_cluster_selected = $info['id_cluster_selected'];
$pvStrings = [
    'MPPT1',
    'MPPT2',
    'MPPT3',
    'MPPT4',
    'MPPT5',
    'MPPT6',
    'MPPT7',
    'MPPT8',
    'MPPT9'
];
$this->string = new \App\Models\StringModel();

$InvSnMap = [
    1  => 'A2009094926',
    2  => 'A2009094932',
    3  => 'A2009111170',
];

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


?>

<?php
/*
|--------------------------------------------------------------------------
| HELPER STATUS
|--------------------------------------------------------------------------
*/
function getStringStatus($pr, $pr_target = 90)
{
    if ($pr < 70) {
        return ['label' => 'Fault', 'color' => '#FF2D2D', 'class' => 'string-fault'];
    } elseif ($pr < $pr_target) {
        return ['label' => 'Under Target', 'color' => '#FFF500', 'class' => 'string-under'];
    } elseif ($pr <= 110) {
        return ['label' => 'Meet Target', 'color' => '#0A347A', 'class' => 'string-meet'];
    } else {
        return ['label' => 'Over Target', 'color' => '#32F23A', 'class' => 'string-over'];
    }
}



$leftSortText = "
Inv 1 str 1 pv 1
Inv 1 str 1 pv 1
Inv 1 str 1 pv 1
Inv 1 str 1 pv 1

Inv 1 str 2 pv 2
Inv 1 str 2 pv 2
Inv 1 str 2 pv 2
Inv 1 str 2 pv 2

Inv 1 str 3 pv 3
Inv 1 str 3 pv 3
Inv 1 str 3 pv 3
Inv 1 str 3 pv 3

Inv 1 str 4 pv 4
Inv 1 str 4 pv 4
Inv 1 str 4 pv 4
Inv 1 str 4 pv 4

Inv 1 str 5 pv 5
Inv 1 str 5 pv 5
Inv 1 str 5 pv 5
Inv 1 str 5 pv 5

Inv 1 str 6 pv 6
Inv 1 str 6 pv 6
Inv 1 str 6 pv 6
Inv 1 str 6 pv 6

Inv 1 str 7 pv 7
Inv 1 str 7 pv 7
Inv 1 str 7 pv 7
Inv 1 str 7 pv 7

Inv 2 str 1 pv 1
Inv 2 str 1 pv 1
Inv 2 str 1 pv 1
Inv 2 str 1 pv 1

Inv 2 str 2 pv 2
Inv 2 str 2 pv 2
Inv 2 str 2 pv 2
Inv 2 str 2 pv 2

Inv 2 str 3 pv 3
Inv 2 str 3 pv 3
Inv 2 str 3 pv 3
Inv 2 str 3 pv 3

Inv 2 str 5 pv 5
Inv 2 str 5 pv 5
Inv 2 str 5 pv 5
Inv 2 str 5 pv 5

Inv 2 str 4 pv 4
Inv 2 str 4 pv 4
Inv 2 str 4 pv 4
Inv 2 str 4 pv 4

Inv 2 str 6 pv 6
Inv 2 str 6 pv 6
Inv 2 str 6 pv 6
Inv 2 str 6 pv 6

Inv 2 str 7 pv 7
Inv 2 str 7 pv 7
Inv 3 str 9 pv 9
Inv 3 str 9 pv 9

Inv 3 str 1 pv 1
Inv 3 str 1 pv 1

Inv 3 str 1 pv 1
Inv 3 str 2 pv 2
Inv 3 str 1 pv 1
Inv 3 str 2 pv 2

Inv 3 str 2 pv 2
Inv 3 str 3 pv 3
Inv 3 str 2 pv 2
Inv 3 str 3 pv 3

Inv 3 str 3 pv 3
Inv 3 str 4 pv 4
Inv 3 str 3 pv 3
Inv 3 str 4 pv 4

Inv 3 str 4 pv 4
Inv 3 str 5 pv 5
Inv 3 str 4 pv 4
Inv 3 str 5 pv 5

Inv 3 str 5 pv 5
Inv 3 str 6 pv 6
Inv 3 str 5 pv 5
Inv 3 str 6 pv 6

Inv 3 str 6 pv 6
Inv 3 str 6 pv 6

Inv 3 str 7 pv 7
Inv 3 str 7 pv 7
Inv 3 str 7 pv 7
Inv 3 str 7 pv 7

Inv 3 str 8 pv 8
Inv 3 str 8 pv 8
Inv 3 str 8 pv 8
Inv 3 str 8 pv 8

Inv 2 str 7 pv 7
Inv 2 str 8 pv 8
Inv 2 str 7 pv 7
Inv 2 str 8 pv 8

Inv 2 str 7 pv 7
Inv 2 str 8 pv 8
Inv 2 str 7 pv 7
Inv 2 str 8 pv 8

Inv 2 str 7 pv 7
Inv 2 str 8 pv 8
Inv 2 str 7 pv 7
Inv 2 str 8 pv 8

Inv 2 str 9 pv 9
Inv 2 str 9 pv 9
Inv 2 str 9 pv 9
Inv 2 str 9 pv 9

Inv 2 str 9 pv 9
Inv 2 str 9 pv 9
Inv 2 str 9 pv 9

Inv 1 str 8 pv 8
Inv 1 str 8 pv 8
Inv 1 str 8 pv 8
Inv 1 str 8 pv 8

Inv 1 str 8 pv 8
Inv 1 str 8 pv 8
Inv 1 str 8 pv 8
Inv 1 str 8 pv 8

Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9

Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9

Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
Inv 1 str 9 pv 9
";

$stringData = [];
$siteShape = [
  
    [7,1], [8,1],
    [7,2], [8,2],
    [7,3], [8,3],
    [7,4], [8,4],
    [7,5], [8,5],
    [7,6], [8,6],
    [7,7], [8,7],
    [7,8], [8,8],
	[7,9], [8,9],
	[7,10], [8,10],

    [10,1], [11,1],
    [10,2], [11,2],
    [10,3], [11,3],
    [10,4], [11,4],
    [10,5], [11,5],
    [10,6], [11,6],
    [10,7], [11,7],
    [10,8], [11,8],
	[10,9], [11,9],
	[10,10], [11,10],

	[13,7], [14,7],
    [13,8], [14,8],
	[13,9], [14,9],
	[13,10], [14,10],

	[15,7], [16,7],
    [15,8], [16,8],
	[15,9], [16,9],
	[15,10], [16,10],

	[19,5],
	[19,6],
    [18,7], [19,7],
	[18,8], [19,8],
	[18,9], [19,9],
	[18,10], [19,10],

	[20,5],[21,5],
	[20,6],[21,6],
    [20,7], [21,7],
	[20,8], [21,8],
	[20,9], [21,9],
	[20,10], [21,10],

	[22,5],
	[22,6],
    [22,7], [23,7],
	[22,8], [23,8],
	[22,9], [23,9],
	[22,10], [23,10],


    // =========================
    // GROUP BAWAH TENGAH 
    // =========================
    [7,13], [8,13],
    [7,14], [8,14],
	[7,15], [8,15],
    [7,16], [8,16],
	[7,17], [8,17],
    [7,18], [8,18],

	[9,13],
    [9,14], 
	[9,15],
    [9,16], 
	[9,17],
    [9,18], [10,18],

	[12,13], [13,13],
    [13,14], 
	[13,15],
    [13,16], 
	[13,17],
    [12,18], [13,18],

	[14,13], [15,13],
    [14,14], [15,14],
	[14,15], [15,15],
    [14,16], [15,16],
	[14,17], [15,17],
    [14,18], [15,18],

	
];


$leftStringData = buildStringDataFromSort(
    $leftSortText,
    $siteShape,
    $InvSnMap,
    $prValues
);

function buildStringDataFromSort($sortText, $shape, $InvSnMap, $prValues)
{
    $result = [];
   preg_match_all(
    '/Inv\s*(\d+)\s*str\s*(\d+)\s*pv\s*(\d+)/i',
    $sortText,
    $matches,
    PREG_SET_ORDER
);
    foreach ($matches as $index => $match) {
        if (!isset($shape[$index])) {
            break;
        }
        $InvNo = (int) $match[1];
        $strNo = (int) $match[2];
        $pvNo  = (int) $match[3];
		// var_dump($InvNo); die;

        $sn = $InvSnMap[$InvNo] ?? null;
        $strKey = 'MPPT' . $pvNo;
		// var_dump($strKey); die;
        if (!$sn) {
            continue;
        }
        $result[] = [
            'Inverter' => 'Inverter ' . $InvNo,
            'sn'       => $sn,
            'string'   => 'MPPT ' . $strNo,
            'pr'       => $prValues[$sn][$strKey] ?? 0,
            'col'      => $shape[$index][0],
            'row'      => $shape[$index][1],
        ];
    }
    return $result;
}

$stringData =$leftStringData;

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
    <div class="col-md-12" style="z-index:2;">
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
			<center>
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
			</center>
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
