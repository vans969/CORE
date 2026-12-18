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

$url = $url;

$pvStrings = [
    'PV1',
    'PV2',
    'PV3',
    'PV4',
    'PV5',
    'PV6',
    'PV7',
    'PV8',
    'PV9',
    'PV10',
    'PV11',
    'PV12',
    'PV13',
    'PV14',
    'PV15',
    'PV16',
    'PV17',
    'PV18',
    'PV19',
    'PV20',
    'PV21'
];
$this->string = new \App\Models\StringModel();

$InvSnMap = [
    1  => 'GR2559086540',
    2  => 'GR2559086581',
    3  => 'GR2559086538',
    4  => 'GR2559086632',
    5  => 'GR2559086570'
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

$stringData = [];


$leftSortText = "
Inv 1 str 1 pv 1
Inv 1 str 3 pv 4
Inv 1 str 4 pv 8
Inv 1 str 6 pv 10
Inv 1 str 2 pv 3
Inv 1 str 10 pv 16
Inv 1 str 5 pv 9
Inv 1 str 7 pv 12
Inv 1 str 8 pv 13
Inv 1 str 11 pv 18
Inv 1 str 12 pv 19
Inv 2 str 14 pv 1
Inv 1 str 9 pv 15
Inv 2 str 18 pv 8
Inv 2 str 12 pv 21
Inv 2 str 15 pv 3
Inv 2 str 16 pv 4
Inv 2 str 19 pv 9
Inv 2 str 20 pv 10
Inv 2 str 22 pv 13
Inv 2 str 17 pv 6
Inv 2 str 26 pv 19
Inv 2 str 21 pv 12
Inv 2 str 23 pv 15
Inv 2 str 24 pv 16
Inv 2 str 27 pv 21
Inv 3 str 28 pv 1
Inv 3 str 30 pv 4
Inv 2 str 25 pv 18
Inv 3 str 34 pv 10
Inv 3 str 29 pv 3
Inv 3 str 31 pv 6
Inv 3 str 32 pv 8
Inv 3 str 35 pv 12
Inv 3 str 36 pv 13
Inv 3 str 38 pv 16
Inv 3 str 33 pv 9
Inv 4 str 42 pv 1
Inv 3 str 37 pv 15
Inv  3 str 39 pv 18
Inv 3 str 40 pv 19
Inv 4 str 42 pv 1
Inv 4 str 44 pv 13
Inv 4 str 46 pv 6
Inv 3 str 41 pv 21
Inv 1 str 43 pv 6
Inv 4 str 45 pv 4
Inv 4 str 47 pv 8
Inv 4 str 48 pv 9
Inv 4 str 50 pv 3
Inv 4 str 52 pv 15
Inv 4 str 54 pv 18
Inv 4 str 49 pv 10
Inv 5 str 51 pv 19
Inv 4 str 53 pv 16
Inv 4 str 54 pv 18
Inv 4 str 55 pv 19
Inv 5 str 57 pv 1
Inv 5 str 59 pv 4
Inv 4 str 56 pv 21
Inv 5 str 58 pv 3
Inv 5 str 60 pv 6
Inv 5 str 61 pv 8
Inv 5 str 63 pv 10
Inv 5 str 62 pv 9
Inv 5 str 64 pv 12
Inv 5 str 65 pv 13
Inv 5 str 67 pv 16
Inv 5 str 66 pv 15
Inv 5 str 68 pv 18
Inv 5 str 69 pv 19
Inv 4 str 70 pv 12
";


$siteShape = [
    // BARIS 1
    [1,1],[2,1],[3,1],[4,1],

    // BARIS 2
    [1,2],[2,2],[3,2],[4,2],

    // BARIS 3
    [1,3],[2,3],[3,3],[4,3],

    // BARIS 4
    [1,4],[2,4],[3,4],[4,4],

    // BARIS 5
    [1,5],[2,5],[3,5],[4,5],

    // BARIS 6
    [1,6],[2,6],[3,6],[4,6],

    // BARIS 7
    [1,7],[2,7],[3,7],[4,7],

    // BARIS 8
    [1,8],[2,8],[3,8],[4,8],

    // BARIS 9
    [1,9],[2,9],[3,9],[4,9],

    // BARIS 10
    [1,10],[2,10],[3,10],[4,10],

    // BARIS 11
    [1,11],[2,11],[3,11],[4,11],

    // BARIS 12
    [1,12],[2,12],[3,12],[4,12],

    // BARIS 13
    [1,13],[2,13],[3,13],[4,13],

    // BARIS 14
    [1,14],[2,14],[3,14],[4,14],

    // BARIS 18
    [1,15],[2,15],[3,15],

    // BARIS 19
    [1,16],[2,16],[3,16],

    // BARIS 20
    [2,17],[3,17],

    // BARIS 21
    [2,18],[3,18],
	// BARIS 20
    [2,19],[3,19],

    // BARIS 21
    [2,20],[3,20],

    // BARIS 22
    [2,21],

    // BARIS 23
    [2,21],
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
        $strKey = 'PV' . $pvNo;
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
