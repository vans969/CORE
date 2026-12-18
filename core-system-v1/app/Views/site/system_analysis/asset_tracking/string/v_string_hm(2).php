<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<?php

$url = $project['url_akses'];
$id_cluster_selected = $info['id_cluster_selected'];


?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    .baris-panel {
        display: flex;
        gap: 8px;
        margin-bottom: 1px;
    }

    .blok-panel {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .panel-panel {
        gap: 1px;
    }

    .panel {
        width: 3.7px;
        height: 5.7px;
        background-color: #7399F2;
    }

    .bg-plant {
        background: url('https://smart.solar-archipelago.id/uploads/img/hm.png') center center / cover no-repeat;
        height: 700px !important;
    }

    .fault {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #F42929;
        margin-right: 4px;
    }

    .bad {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #F9FB07;
        margin-right: 4px;
    }

    .enough {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #09225D;
        margin-right: 4px;
    }

    .good {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #41FB3A;
        margin-right: 4px;
    }

    .vgood {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #0D338C;
        margin-right: 4px;
    }

    .title {
        font-size: 12px;
        color: #282828;
    }

    .title-big {
        font-weight: 700;
        font-size: 26px;
    }

    .img-wrapper {
        position: relative;
        width: 100%;
    }

    .img-wrapper img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* 🔴 SATU-SATUNYA ABSOLUTE */
    .panel-anchor {
        position: absolute;

        transform: translate(-50%, -50%);
    }

    /* ROTASI SEKALI */
    .panel-rotate {
        transform: rotate(102.8deg);
    }

    /* ISI PANEL NORMAL FLOW */
    .blok-panel {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .panel-panel {
        display: flex;
        gap: 1px;
    }

    .panel {
        width: 3.7px;
        height: 5.7px;
    }
</style>

<?php

$url = $url;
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
    'A2140605677' => [], //inv 1
    'A2140605681' => [], //inv 2
    'A2140605669' => [], //inv 3
    'A2140204048' => [], //inv 4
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
// $pr_inv1_string10 = $prValues['A2140605677']['STR10'];
// $pr_inv1_string11 = $prValues['A2140605677']['STR11'];
// $pr_inv1_string12 = $prValues['A2140605677']['STR12'];
// $pr_inv1_string13 = $prValues['A2140605677']['STR13'];
// $pr_inv1_string14 = $prValues['A2140605677']['STR14'];
// $pr_inv1_string15 = $prValues['A2140605677']['STR15'];
// $pr_inv1_string16 = $prValues['A2140605677']['STR16'];
// $pr_inv1_string17 = $prValues['A2140605677']['STR17'];
// $pr_inv1_string18 = $prValues['A2140605677']['STR18'];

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
// $pr_inv2_string10 = $prValues['A2140605681']['STR10'];
// $pr_inv2_string11 = $prValues['A2140605681']['STR11'];
// $pr_inv2_string12 = $prValues['A2140605681']['STR12'];
// $pr_inv2_string13 = $prValues['A2140605681']['STR13'];
// $pr_inv2_string14 = $prValues['A2140605681']['STR14'];
// $pr_inv2_string15 = $prValues['A2140605681']['STR15'];
// $pr_inv2_string16 = $prValues['A2140605681']['STR16'];
// $pr_inv2_string17 = $prValues['A2140605681']['STR17'];
// $pr_inv2_string18 = $prValues['A2140605681']['STR18'];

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
// $pr_inv3_string10 = $prValues['A2140605669']['STR10'];
// $pr_inv3_string11 = $prValues['A2140605669']['STR11'];
// $pr_inv3_string12 = $prValues['A2140605669']['STR12'];
// $pr_inv3_string13 = $prValues['A2140605669']['STR13'];
// $pr_inv3_string14 = $prValues['A2140605669']['STR14'];
// $pr_inv3_string15 = $prValues['A2140605669']['STR15'];
// $pr_inv3_string16 = $prValues['A2140605669']['STR16'];
// $pr_inv3_string17 = $prValues['A2140605669']['STR17'];
// $pr_inv3_string18= $prValues['A2140605669']['STR18'];

// INVERTER 4
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140204048', $date, $pvString);
    $prValues['A2140204048'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv4_string1 = $prValues['A2140204048']['STR1'];
$pr_inv4_string2 = $prValues['A2140204048']['STR2'];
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
<div class="container-fluid ">
    <div class="img-wrapper">
        <img src="https://smart.solar-archipelago.id/uploads/img/hm.png" alt="hm">

        <div class="panel-anchor papua" style="top: 31%;left: 7%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">

                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <!-- inverter 3 string 9 -->
                                <!-- inverter 3 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 9 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string9; ?>" class="panel inverter-3-string-9" style="background: black;"></div>
                                <!-- inverter 3 string 9 -->
                                <!-- inverter 3 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <!-- inverter 3 string 7 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string8; ?>" class="panel inverter-3-string-8" style="background: lightgreen;"></div>
                                <!-- inverter 3 string 8 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string7; ?>" class="panel inverter-3-string-7" style="background: violet;"></div>
                                <!-- inverter 3 string 7 -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor borneo" style="top: 34.5%;left: 15%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 5 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <!-- inverter 3 string 5 -->
                                <!-- inverter 3 string 4 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <!-- inverter 3 string 4 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 5 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string5; ?>" class="panel inverter-3-string-5" style="background: darkmagenta;"></div>
                                <!-- inverter 3 string 5 -->
                                <!-- inverter 3 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <!-- inverter 3 string 6 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 4 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string4; ?>" class="panel inverter-3-string-4" style="background: darkolivegreen;"></div>
                                <!-- inverter 3 string 4 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string6; ?>" class="panel inverter-3-string-6" style="background: cadetblue;"></div>
                                <!-- inverter 3 string 6 -->
                                <!-- inverter 3 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <!-- inverter 3 string 3 -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor java" style="top: 37%;left: 22%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <!-- inverter 3 string 2 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <!-- inverter 3 string 1 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: saddlebrown;"></div>
                                <!-- inverter 3 string 2 -->
                                <!-- inverter 3 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string3; ?>" class="panel inverter-3-string-3" style="background: lavender;"></div>
                                <!-- inverter 3 string 3 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 3 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: gold;"></div>
                                <!-- inverter 3 string 1 -->
                                <!-- inverter 2 string 9 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <!-- inverter 2 string 9 -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor andalas" style="top: 40.5%;left: 28%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <!-- inverter 2 string 7 -->
                                <!-- inverter 2 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <!-- inverter 2 string 6 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string7; ?>" class="panel inverter-2-string-7" style="background: honeydew;"></div>
                                <!-- inverter 2 string 7 -->
                                <!-- inverter 2 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <!-- inverter 2 string 8 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string6; ?>" class="panel inverter-2-string-6"></div>
                                <!-- inverter 2 string 6 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string8; ?>" class="panel inverter-2-string-8" style="background: khaki;"></div>
                                <!-- inverter 2 string 8 -->
                                <!-- inverter 2 string 9 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string9; ?>" class="panel inverter-2-string-9" style="background: darkgoldenrod;"></div>
                                <!-- inverter 2 string 9 -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor celebes" style="top: 73%;left: 31%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                <!-- inverter 2 string 3 -->
                                <!-- inverter 2 string 4 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string4; ?>" class="panel inverter-2-string-4" style="background: fuchsia;"></div>
                                <!-- inverter 2 string 4 -->
                            </div>
                        </div>
                        <div class="blok-panel">
                            <div class="baris-panel">
                                <div class="panel-panel">
                                    <!-- inverter 2 string 3 -->
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <!-- inverter 2 string 3 -->
                                    <!-- inverter 2 string 5 -->
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <!-- inverter 2 string 5 -->
                                </div>
                            </div>
                            <div class="baris-panel">
                                <div class="panel-panel">
                                    <div class="panel" style="background: none !important;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <!-- inverter 2 string 3 -->
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <!-- inverter 2 string 3 -->
                                    <div class="panel" style="background: none !important;"></div>
                                    <!-- inverter 2 string 3 -->
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string3; ?>" class="panel inverter-2-string-3" style="background: purple;"></div>
                                    <!-- inverter 2 string 3 -->
                                    <!-- inverter 2 string 5 -->
                                    <div class="panel" style="background: none !important;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string5; ?>" class="panel inverter-2-string-5" style="background: cadetblue;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <div class="panel" style="background: none !important;"></div>
                                    <!-- inverter 2 string 5 -->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor kitchen" style="top: 47%;left: 49%;">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <!-- inverter 2 string 2 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <!-- inverter 2 string 2 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">

                                <!-- inverter 2 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <!-- inverter 2 string 2 -->
                                <!-- inverter 2 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <!-- inverter 2 string 1 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 2 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: gray;"></div>
                                <!-- inverter 2 string 2 -->
                                <!-- inverter 2 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen"></div>
                                <!-- inverter 2 string 1 -->

                            </div>
                        </div>
                    </div>
                </div>


                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <!-- inverter 1 string 1 -->
                                <!-- inverter 4 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <!-- inverter 4 string 1 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <div class="panel" style="background: none !important;"></div>
                                <div class="panel" style="background: none !important;"></div>
                                <!-- inverter 1 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <!-- inverter 1 string 1 -->
                                <!-- inverter 4 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <!-- inverter 4 string 1 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 4 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <!-- inverter 4 string 1 -->
                                <!-- inverter 2 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <!-- inverter 2 string 1 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 4 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: salmon;"></div>
                                <!-- inverter 4 string 1 -->
                                <!-- inverter 2 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: forestgreen;"></div>
                                <!-- inverter 2 string 1 -->

                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2" style="margin-top: 10px;">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <!-- inverter 1 string 1 -->
                                <!-- inverter 1 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <!-- inverter 1 string 3 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 1 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: darkred;"></div>
                                <!-- inverter 1 string 1 -->
                                <!-- inverter 1 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <!-- inverter 1 string 3 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <!-- inverter 1 string 3 -->
                                <!-- inverter 1 string 4 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <!-- inverter 1 string 4 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 3 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string3; ?>" class="panel inverter-1-string-3" style="background: darkblue;"></div>
                                <!-- inverter 1 string 3 -->
                                <!-- inverter 1 string 4 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string4; ?>" class="panel inverter-1-string-4" style="background: cyan;"></div>
                                <!-- inverter 1 string 4 -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-anchor workshop" style="top: 11%;right: 4%;transform: rotate(79deg);">
            <div class="panel-rotate">
                <div class="d-flex gap-1">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 9 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <!-- inverter 1 string 9 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 9 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string9; ?>" class="panel inverter-1-string-9" style="background: tomato;"></div>
                                <!-- inverter 1 string 9 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 4 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <!-- inverter 4 string 2 -->
                                <!-- inverter 1 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <!-- inverter 1 string 7 -->
                                <div class="panel" style="background: none !important;"></div>
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 4 string 2 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: palevioletred;"></div>
                                <!-- inverter 4 string 2 -->
                                <!-- inverter 1 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <!-- inverter 1 string 7 -->
                                <div class="panel" style="background: none !important;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 5 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <!-- inverter 1 string 5 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 5 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string5; ?>" class="panel inverter-1-string-5" style="background: burlywood;"></div>
                                <!-- inverter 1 string 5 -->
                            </div>
                        </div>
                    </div>

                </div>
                <div class="d-flex gap-1" style="    margin-top: 10px;">
                    <!-- BLOK KIRI -->
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <!-- inverter 1 string 8 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 8 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string8; ?>" class="panel inverter-1-string-8" style="background: darkorchid;"></div>
                                <!-- inverter 1 string 8 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <!-- inverter 1 string 7 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 7 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string7; ?>" class="panel inverter-1-string-7" style="background: yellowgreen;"></div>
                                <!-- inverter 1 string 7 -->
                            </div>
                        </div>
                    </div>
                    <div class="blok-panel">
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <!-- inverter 1 string 6 -->
                            </div>
                        </div>
                        <div class="baris-panel">
                            <div class="panel-panel">
                                <!-- inverter 1 string 6 -->
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string6; ?>" class="panel inverter-1-string-6" style="background: yellow;"></div>
                                <!-- inverter 1 string 6 -->
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="row">



        <div class="col-2 kitchen" style="position: absolute !important; transform: rotate(103deg); margin-left: 491px; margin-top: 347px;">
            <
                </div>
                <div class="col-2 workshop" style="position: absolute !important; margin-left:948px; margin-top: 54px; transform: rotate(1.5deg);">

                    <div class="blok-panel">
                        <div class="baris-panel" style="margin-bottom: 2px; gap:11px">
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                        </div>
                        <div class="baris-panel" style="gap:11px">
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                            <div class="blok-panel">
                                <div class="panel-panel d-flex">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>

    </div>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-4" style="margin-bottom: 20px;">
                <div class="label-legend d-flex align-items-center justify-content-between">
                    <div class="fault-lebel d-flex align-items-center">
                        <div class="fault"></div>
                        <div class="title">Fault</div>
                    </div>
                    <div class="bad-lebel d-flex align-items-center">
                        <div class="bad"></div>
                        <div class="title">Under Target</div>
                    </div>
                    <div class="enough-lebel d-flex align-items-center">
                        <div class="enough"></div>
                        <div class="title">Meet Target</div>
                    </div>
                    <div class="good-lebel d-flex align-items-center">
                        <div class="good"></div>
                        <div class="title">Over Target</div>
                    </div>
                    <!--<div class="vgood-lebel d-flex align-items-center">-->
                    <!--    <div class="vgood"></div>-->
                    <!--    <div class="title">Very Good</div>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    </div>


    <div id="modalPR" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; ">
    <div style="background: white; padding: 20px; width: 280px; border-radius: 10px; text-align: center; position: relative;">
        <h4 id="modalHeader" style="font-size: 16px;">Data PR</h4>
        <div id="modalContent" style="margin-top: 20px; text-align: left;">
            <div style="display: flex; align-items: center; justify-content: center;">
                <div id="colorBox" style="width: 20px; height: 20px; margin-right: 10px; border-radius: 5px;"></div>
                <p style="margin: 0;"><strong>Performance Ratio:</strong> <span id="prValue"></span>%</p>
            </div>
        </div>
    </div>
</div>


    <script>
        function indoNumber(value, decimal = 2) {
        if (value === null || value === undefined) return '-';
            return Number(value).toLocaleString('id-ID', {
            minimumFractionDigits: decimal,
            maximumFractionDigits: decimal
         });
    }
        document.addEventListener('DOMContentLoaded', function() {
    const panels = document.querySelectorAll('.panel');
    const modal = document.getElementById('modalPR');
    const modalHeader = document.getElementById('modalHeader');
    const modalContent = document.getElementById('modalContent');
    const inverterSNList = <?= json_encode(array_keys($prValues)) ?>;
    const PR_TARGET = parseFloat(<?= json_encode($pr_target ?? 0) ?>);


    panels.forEach(panel => {
        panel.addEventListener('mouseenter', function(e) {
            const prValue = panel.getAttribute('data-pr');
            const classList = panel.className;
            const cls = [...panel.classList].find(c => c.startsWith('inverter-'));
            let inverter = '-', inverterNo = null, stringNo = '-';

            if (cls) {
                const parts = cls.split('-');
                inverterNo = parseInt(parts[1], 10);
                inverter = `Inverter ${parts[1]}`;
                stringNo = `String ${parts[3]}`;
            }

            let sn = '-';
            if (inverterNo !== null && inverterSNList[inverterNo - 1]) {
                sn = inverterSNList[inverterNo - 1];
            }

            // Set modal content
            modalHeader.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span>${inverter}</span>
                    <span>${sn}</span>
                </div>
            `;

            modalContent.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <div id="colorBox" style="width: 20px; height: 20px; border-radius: 5px; background-color: ${getColorByPR(prValue)};"></div>
                        <strong>${stringNo}</strong>
                    </div>
                    <div>
                        <p style="margin: 0;">${indoNumber(Math.min(parseFloat(prValue), 100))}%</p>
                    </div>
                </div>
            `;

            // Set posisi modal di dekat panel
            const rect = panel.getBoundingClientRect();
            modal.style.position = 'absolute';
            modal.style.top = `${rect.bottom + window.scrollY + 5}px`; // 5px bawah panel
            modal.style.left = `${rect.left + window.scrollX}px`;
            modal.style.display = 'block';
        });

        panel.addEventListener('mouseleave', function() {
            modal.style.display = 'none';
        });
    });

            // Function to get the color based on PR value
            function getColorByPR(prValue) {
                if (prValue == 0) {
                    return '#F42929'; // Fault
                } else if (prValue < PR_TARGET) {
                    return '#F9FB07'; // Bad
                } else if (prValue === PR_TARGET) {
                    return '#09225D'; // enough
                } else if (prValue > PR_TARGET ) {
                    return '#41FB3A'; // Good
                } 
                // else if (prValue >= 91) {
                //     return '#09225D'; // Very Good
                // }
                return '#FFFFFF'; // Default color
            }

            // Update panel background colors based on "data-pr" values
            const inverterPanels = document.querySelectorAll('#inverter-pr');
            inverterPanels.forEach(panel => {
                const inverterValue = parseFloat(panel.getAttribute('data-pr'), 10);
                if (inverterValue === 0) {
                    panel.style.background = '#F42929'; // Fault
                } else if (inverterValue < PR_TARGET) {
                    panel.style.background = '#F9FB07'; // Bad
                } else if (inverterValue === PR_TARGET) {
                    panel.style.background = '#09225D'; //enough
                } else if (inverterValue > PR_TARGET) {
                    panel.style.background = '#41FB3A'; // Good
                } 
                // else if (inverterValue >= 91) {
                //     panel.style.background = '#09225D'; // Very Good
                // }
            });
        });
    </script>

    <?= $this->endSection(); ?>