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
    justify-content:start;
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
    'PV10'
];
$this->string = new \App\Models\StringModel();
$snList = [
    '1102200202421034',
    '1102200202321034',
    '1102200202921034',
    '1102200200721034',
    '1102200200221034',
    // '1102200203021034',
    '1102400104421038',
    '1102200202021034',
    '1102200202821034',
    '1102200202721034',
    '1102200200321034',
];


$InvSnMap = [
    1  => '1102200202421034',
    2  =>  '1102200202321034',
    3  =>  '1102200202921034',
    4  => '1102200200721034',
    5  =>  '1102200200221034',
    6  => '1102400104421038',
    7  =>  '1102200202021034',
    8  =>  '1102200202821034',
    9  => '1102200202721034',
    10 => '1102200200321034'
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
Inv 9 str 1
Inv 9 str 2
Inv 9 str 3
Inv 9 str 4
Inv 9 str 5
Inv 9 str 6
Inv 9 str 7
Inv 9 str 8
Inv 9 str 9
Inv 9 str 1
Inv 9 str 2
Inv 9 str 3
Inv 9 str 4
Inv 9 str 5
Inv 9 str 6
Inv 9 str 7
Inv 9 str 8
Inv 9 str 9
Inv 9 str 1
Inv 9 str 2
Inv 9 str 3
Inv 9 str 4
Inv 9 str 5
Inv 9 str 6
Inv 9 str 7
Inv 9 str 8
Inv 9 str 9
Inv 9 str 1
Inv 9 str 2
Inv 9 str 3
Inv 9 str 4
Inv 9 str 5
Inv 9 str 6
Inv 9 str 7
Inv 9 str 8
Inv 9 str 9
Inv 9 str 1
Inv 9 str 2
Inv 9 str 3
Inv 9 str 4
Inv 9 str 5
Inv 9 str 6
Inv 9 str 7
Inv 9 str 8
Inv 9 str 9
Inv 8 str 1
Inv 8 str 2
Inv 8 str 3
Inv 8 str 4
Inv 8 str 5
Inv 8 str 6
Inv 8 str 7
Inv 8 str 8
Inv 8 str 9
Inv 8 str 1
Inv 8 str 2
Inv 8 str 3
Inv 8 str 4
Inv 8 str 5
Inv 8 str 6
Inv 8 str 7
Inv 8 str 8
Inv 8 str 9
Inv 8 str 1
Inv 8 str 2
Inv 8 str 3
Inv 8 str 4
Inv 8 str 5
Inv 8 str 6
Inv 8 str 7
Inv 8 str 8
Inv 8 str 9
Inv 8 str 1
Inv 8 str 2
Inv 8 str 3
Inv 8 str 4
Inv 8 str 5
Inv 8 str 6
Inv 8 str 7
Inv 8 str 8
Inv 8 str 9
Inv 8 str 1
Inv 8 str 2
Inv 8 str 3
Inv 8 str 4
Inv 8 str 5
Inv 8 str 6
Inv 8 str 7
Inv 8 str 8
Inv 8 str 9
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 7
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 7
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 7
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 5
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 6
Inv 7 str 7

Inv 9 str 10
Inv 10 str 1
Inv 10 str 1
Inv 10 str 1
Inv 10 str 1
Inv 10 str 1
Inv 10 str 1
Inv 10 str 1
Inv 9 str 10
Inv 10 str 1
Inv 10 str 1
Inv 10 str 3
Inv 10 str 3
Inv 10 str 3
Inv 10 str 2
Inv 10 str 2
Inv 10 str 2
Inv 9 str 10
Inv 10 str 6
Inv 10 str 6
Inv 10 str 3
Inv 10 str 3
Inv 10 str 3
Inv 10 str 2
Inv 10 str 2
Inv 10 str 2
Inv 9 str 10
Inv 10 str 6
Inv 10 str 6
Inv 10 str 5
Inv 10 str 5
Inv 10 str 5
Inv 10 str 4
Inv 10 str 4
Inv 10 str 4
Inv 9 str 10
Inv 10 str 6
Inv 10 str 6
Inv 10 str 5
Inv 10 str 5
Inv 10 str 5
Inv 10 str 4
Inv 10 str 4
Inv 10 str 4
Inv 9 str 10
Inv 10 str 7
Inv 10 str 8
Inv 8 str 10
Inv 10 str 7
Inv 10 str 8
Inv 8 str 10
Inv 10 str 7
Inv 10 str 8
Inv 8 str 10
Inv 10 str 7
Inv 10 str 8
Inv 8 str 10
Inv 10 str 7
Inv 10 str 8
Inv 10 str 9
Inv 10 str 9
Inv 10 str 9
Inv 10 str 9
Inv 10 str 9
Inv 10 str 9
Inv 8 str 10
Inv 10 str 7
Inv 10 str 8
Inv 10 str 9
Inv 10 str 10
Inv 10 str 10
Inv 10 str 10
Inv 7 str 10
Inv 7 str 10
Inv 8 str 10
Inv 7 str 8
Inv 7 str 8
Inv 7 str 8
Inv 10 str 10
Inv 10 str 10
Inv 10 str 10
Inv 7 str 10
Inv 7 str 10
Inv 7 str 7
Inv 7 str 7
Inv 7 str 7
Inv 7 str 8
Inv 7 str 9
Inv 7 str 9
Inv 7 str 9
Inv 7 str 10
Inv 7 str 10
Inv 7 str 7
Inv 7 str 7
Inv 7 str 7
Inv 7 str 8
Inv 7 str 9
Inv 7 str 9
Inv 7 str 9
Inv 7 str 9
";

$rightSortText = "
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 1
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 6 str 10
Inv 6 str 10
Inv 6 str 10
Inv 5 str 4
Inv 5 str 4
Inv 5 str 4
Inv 4 str 7
Inv 4 str 7
Inv 4 str 7
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 5 str 10
Inv 5 str 10
Inv 5 str 10
Inv 5 str 3
Inv 5 str 3
Inv 5 str 3
Inv 4 str 6
Inv 4 str 6
Inv 4 str 6
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 5 str 9
Inv 5 str 9
Inv 5 str 9
Inv 5 str 2
Inv 5 str 2
Inv 5 str 2
Inv 4 str 5
Inv 4 str 5
Inv 4 str 5
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 5 str 8
Inv 5 str 8
Inv 5 str 8
Inv 5 str 1
Inv 5 str 1
Inv 5 str 1
Inv 4 str 4
Inv 4 str 4
Inv 4 str 4
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 5 str 7
Inv 5 str 7
Inv 5 str 7
Inv 4 str 10
Inv 4 str 10
Inv 4 str 10
Inv 4 str 3
Inv 4 str 3
Inv 4 str 3
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 6 str 8
Inv 6 str 9
Inv 5 str 6
Inv 5 str 6
Inv 5 str 6
Inv 4 str 9
Inv 4 str 9
Inv 4 str 9
Inv 4 str 2
Inv 4 str 2
Inv 4 str 2
Inv 7 str 4
Inv 7 str 3
Inv 7 str 2
Inv 7 str 8
Inv 6 str 9
Inv 5 str 5
Inv 5 str 5
Inv 5 str 5
Inv 4 str 8
Inv 4 str 8
Inv 4 str 8
Inv 4 str 1
Inv 4 str 1
Inv 4 str 1
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 10
Inv 3 str 10
Inv 3 str 10
Inv 2 str 10
Inv 2 str 10
Inv 2 str 10
Inv 1 str 10
Inv 1 str 10
Inv 1 str 10
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 9
Inv 3 str 9
Inv 3 str 9
Inv 2 str 9
Inv 2 str 9
Inv 2 str 9
Inv 1 str 9
Inv 1 str 9
Inv 1 str 9
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 8
Inv 3 str 8
Inv 3 str 8
Inv 2 str 8
Inv 2 str 8
Inv 2 str 8
Inv 1 str 8
Inv 1 str 8
Inv 1 str 8
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 7
Inv 3 str 7
Inv 3 str 7
Inv 2 str 7
Inv 2 str 7
Inv 2 str 7
Inv 1 str 7
Inv 1 str 7
Inv 1 str 7
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 6
Inv 3 str 6
Inv 3 str 6
Inv 2 str 6
Inv 2 str 6
Inv 2 str 6
Inv 1 str 6
Inv 1 str 6
Inv 1 str 6
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 5
Inv 3 str 5
Inv 3 str 5
Inv 2 str 5
Inv 2 str 5
Inv 2 str 5
Inv 1 str 5
Inv 1 str 5
Inv 1 str 5
Inv 7 str 4
Inv 6 str 4
Inv 6 str 5
Inv 6 str 6
Inv 6 str 7
Inv 3 str 4
Inv 3 str 4
Inv 3 str 4
Inv 2 str 4
Inv 2 str 4
Inv 2 str 4
Inv 1 str 4
Inv 1 str 4
Inv 1 str 4
Inv 7 str 4
Inv 7 str 4
Inv 6 str 2
Inv 6 str 2
Inv 6 str 2
Inv 3 str 3
Inv 3 str 3
Inv 3 str 3
Inv 2 str 3
Inv 2 str 3
Inv 2 str 3
Inv 1 str 3
Inv 1 str 3
Inv 1 str 3
Inv 6 str 2
Inv 6 str 2
Inv 6 str 2
Inv 6 str 2
Inv 6 str 1
Inv 3 str 2
Inv 3 str 2
Inv 3 str 2
Inv 2 str 2
Inv 2 str 2
Inv 2 str 2
Inv 1 str 2
Inv 1 str 2
Inv 1 str 2
Inv 6 str 1
Inv 6 str 1
Inv 6 str 1
Inv 6 str 1
Inv 6 str 1
Inv 3 str 1
Inv 3 str 1
Inv 3 str 1
Inv 2 str 1
Inv 2 str 1
Inv 2 str 1
Inv 1 str 1
Inv 1 str 1
Inv 1 str 1
";


$leftShape = [
    // KIRI BLOK ATAS
    [1,1],[2,1],[3,1],[4,1],[5,1],[6,1],[7,1],[8,1],[9,1],
    [1,2],[2,2],[3,2],[4,2],[5,2],[6,2],[7,2],[8,2],[9,2],
    [1,3],[2,3],[3,3],[4,3],[5,3],[6,3],[7,3],[8,3],[9,3],
    [1,4],[2,4],[3,4],[4,4],[5,4],[6,4],[7,4],[8,4],[9,4],
    [1,5],[2,5],[3,5],[4,5],[5,5],[6,5],[7,5],[8,5],[9,5],

    // KIRI BLOK TENGAH
    [1,6],[2,6],[3,6],[4,6],[5,6],[6,6],[7,6],[8,6],[9,6],
    [1,7],[2,7],[3,7],[4,7],[5,7],[6,7],[7,7],[8,7],[9,7],
    [1,8],[2,8],[3,8],[4,8],[5,8],[6,8],[7,8],[8,8],[9,8],
    [1,9],[2,9],[3,9],[4,9],[5,9],[6,9],[7,9],[8,9],[9,9],
    [1,10],[2,10],[3,10],[4,10],[5,10],[6,10],[7,10],[8,10],[9,10],

    // KIRI BLOK BAWAH
    [1,11],[2,11],[3,11],[4,11],[5,11],[6,11],[7,11],[8,11],[9,11],
    [1,12],[2,12],[3,12],[4,12],[5,12],[6,12],[7,12],[8,12],[9,12],
    [1,13],[2,13],[3,13],[4,13],[5,13],[6,13],[7,13],[8,13],[9,13],
    [1,14],[2,14],[3,14],[4,14],[5,14],[6,14],[7,14],[8,14],[9,14],

    // TENGAH KIRI
    [12,1],[13,1],[14,1],[15,1],[16,1],[17,1],[18,1],[19,1],
    [12,2],[13,2],[14,2],[15,2],[16,2],[17,2],[18,2],[19,2],[20,2],
    [12,3],[13,3],[14,3],[15,3],[16,3],[17,3],[18,3],[19,3],[20,3],
    [12,4],[13,4],[14,4], [15,4],[16,4],[17,4],[18,4],[19,4],[20,4],
    [12,5],[13,5],[14,5],[15,5],[16,5],[17,5],[18,5],[19,5],[20,5],
    [12,6],[13,6],[14,6],
    [12,7],[13,7],[14,7],
    [12,8],[13,8],[14,8],
    [12,9],[13,9],[14,9],
    [12,10],[13,10],[14,10], [15,10],[16,10],[17,10],[18,10],[19,10],[20,10],
    [12,11],[13,11],[14,11],[15,11],[16,11],[17,11],[18,11],[19,11],[20,11],
    [12,12],[13,12],[14,12], [15,12],[16,12],[17,12],[18,12],[19,12],[20,12],
    [12,13],[13,13],[14,13], [15,13],[16,13],[17,13],[18,13],[19,13],[20,13],
    [12,14],[13,14],[14,14], [15,14],[16,14],[17,14],[18,14],[19,14],[20,14],
    
];


$leftStringData = buildStringDataFromSort(
    $leftSortText,
    $leftShape,
    $InvSnMap,
    $prValues
);

$rightShape = [
    // KANAN KIRI TINGGI
    [24,6],[25,6],[26,6],[27,6],
    [24,7],[25,7],[26,7],[27,7],
    [24,8],[25,8],[26,8],[27,8],[28,8],[29,8],[30,8],[31,8],[32,8],[33,8],[34,8],[35,8],[36,8],[37,8],
    [24,9],[25,9],[26,9],[27,9], [28,9],[29,9],[30,9],[31,9],[32,9],[33,9],[34,9],[35,9],[36,9],[37,9],
    [24,10],[25,10],[26,10],[27,10],[28,10],[29,10],[30,10],[31,10],[32,10],[33,10],[34,10],[35,10],[36,10],[37,10],
    [24,11],[25,11],[26,11],[27,11],[28,11],[29,11],[30,11],[31,11],[32,11],[33,11],[34,11],[35,11],[36,11],[37,11],
    [24,12],[25,12],[26,12],[27,12],  [28,12],[29,12],[30,12],[31,12],[32,12],[33,12],[34,12],[35,12],[36,12],[37,12],
    [24,13],[25,13],[26,13],[27,13], [28,13],[29,13],[30,13],[31,13],[32,13],[33,13],[34,13],[35,13],[36,13],[37,13],
    [24,14],[25,14],[26,14],[27,14],  [28,14],[29,14],[30,14],[31,14],[32,14],[33,14],[34,14],[35,14],[36,14],[37,14],

    // KANAN ATAS

    // KANAN BAWAH BESAR
    [24,16],[25,16],[26,16],[27,16],[28,16],[29,16],[30,16],[31,16],[32,16],[33,16],[34,16],[35,16],[36,16],[37,16],
    [24,17],[25,17],[26,17],[27,17],[28,17],[29,17],[30,17],[31,17],[32,17],[33,17],[34,17],[35,17],[36,17],[37,17],
    [24,18],[25,18],[26,18],[27,18],[28,18],[29,18],[30,18],[31,18],[32,18],[33,18],[34,18],[35,18],[36,18],[37,18],
    [24,19],[25,19],[26,19],[27,19],[28,19],[29,19],[30,19],[31,19],[32,19],[33,19],[34,19],[35,19],[36,19],[37,19],
    [24,20],[25,20],[26,20],[27,20],[28,20],[29,20],[30,20],[31,20],[32,20],[33,20],[34,20],[35,20],[36,20],[37,20],
    [24,21],[25,21],[26,21],[27,21],[28,21],[29,21],[30,21],[31,21],[32,21],[33,21],[34,21],[35,21],[36,21],[37,21],
    [24,22],[25,22],[26,22],[27,22],[28,22],[29,22],[30,22],[31,22],[32,22],[33,22],[34,22],[35,22],[36,22],[37,22],
    [24,23],[25,23],[26,23],[27,23],[28,23],[29,23],[30,23],[31,23],[32,23],[33,23],[34,23],[35,23],[36,23],[37,23],
    [24,24],[25,24],[26,24],[27,24],[28,24],[29,24],[30,24],[31,24],[32,24],[33,24],[34,24],[35,24],[36,24],[37,24],
    [24,25],[25,25],[26,25],[27,25],[28,25],[29,25],[30,25],[31,25],[32,25],[33,25],[34,25],[35,25],[36,25],[37,25],
    [24,26],[25,26],[26,26],[27,26],[28,26],[29,26],[30,26],[31,26],[32,26],[33,26],[34,26],[35,26],[36,26],[37,26],
    [24,27],[25,27],[26,27],[27,27],[28,27],[29,27],[30,27],[31,27],[32,27],[33,27],[34,27],[35,27],[36,27],[37,27],
    [24,28],[25,28],[26,28],[27,28],[28,28],[29,28],[30,28],[31,28],[32,28],[33,28],[34,28],[35,28],[36,28],[37,28],
    [24,29],[25,29],[26,29],[27,29],[28,29],[29,29],[30,29],[31,29],[32,29],[33,29],[34,29],[35,29],[36,29],[37,29],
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
