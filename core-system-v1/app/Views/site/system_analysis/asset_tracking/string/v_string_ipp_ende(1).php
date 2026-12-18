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
        gap: 1.5px;
        margin-bottom: 2px;
    }

    .baris-panel-khusus {
        display: flex;
        gap: 6px;
        margin-bottom: 2px;
        justify-content: flex-end;
    }

    .blok-panel {
        display: flex;
        flex-direction: column;
        gap: 1.5px;
    }

    .panel-panel {
        gap: 1.5px;
    }

    .panel {
        width: 3.9px;
        height: 6.9px;
        background-color: #7399F2;
    }

    .bg-plant {
        background: url('https://smart.solar-archipelago.id/uploads/img/ipp_wewaria.svg') center center / cover no-repeat;
        height: 710px !important;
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
</style>

<?php

$url = $url;
$this->string = new \App\Models\StringModel();


$pvStrings = [
    'PV1',
    'PV2',
];

$prValues = [
    '1901209374' => [],
    '1901232899' => [],
    '1901231484' => [],
    '1901232105' => [],
    '1901230652' => [],
    '1901230319' => [],
    '1901233175' => [],
    '1901232341' => [],
    '1901233292' => [],
    '1901230655' => [],
    '1901233308' => [],
    '1901231487' => [],
    '1901230468' => [],
    '1901231076' => [],
    '1901231976' => [],
    '1980530115' => [],
    '1901232351' => [],
    '1901231674' => [],
    '1901230628' => [],
    '1901230464' => [],
    '1901232340' => [],
    '1901232333' => [],
    '1901232333' => [],
    '1901232106' => [],
    '1901233268' => [],
    '1901232329' => [],
    '1901231957' => [],
    '1901232081' => [],
    '1901232323' => [],
    '1901231528' => [],
    '1901232886' => [],
    '1901232322' => [],
    '1901230294' => [],
    '1901230667' => [],
    '1901232350' => [],
    '1901231891' => [],
    '1901232352' => [],
    '1901232805' => [],
    '1901232805' => [],
    '1901230428' => [],
    '1901232897' => [],
    '1901230665' => [],
    '1901233319' => [],
    '1901233233' => [],
];

// INVERTER 1
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901209374', $date, $pvString);
    $prValues['1901209374'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv1_string1 = $prValues['1901209374']['PV1'];
$pr_inv1_string2 = $prValues['1901209374']['PV2'];

// INVERTER 2
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232899', $date, $pvString);
    $prValues['1901232899'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv2_string1 = $prValues['1901232899']['PV1'];
$pr_inv2_string2 = $prValues['1901232899']['PV2'];

// INVERTER 3
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231484', $date, $pvString);
    $prValues['1901231484'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv3_string1 = $prValues['1901231484']['PV1'];
$pr_inv3_string2 = $prValues['1901231484']['PV2'];

// INVERTER 4
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232105', $date, $pvString);
    $prValues['1901232105'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv4_string1 = $prValues['1901232105']['PV1'];
$pr_inv4_string2 = $prValues['1901232105']['PV2'];

// INVERTER 5
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230652', $date, $pvString);
    $prValues['1901230652'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv5_string1 = $prValues['1901230652']['PV1'];
$pr_inv5_string2 = $prValues['1901230652']['PV2'];

// INVERTER 6
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230319', $date, $pvString);
    $prValues['1901230319'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv6_string1 = $prValues['1901230319']['PV1'];
$pr_inv6_string2 = $prValues['1901230319']['PV2'];

// INVERTER 7
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233175', $date, $pvString);
    $prValues['1901233175'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv7_string1 = $prValues['1901233175']['PV1'];
$pr_inv7_string2 = $prValues['1901233175']['PV2'];

// INVERTER 8
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232341', $date, $pvString);
    $prValues['1901232341'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv8_string1 = $prValues['1901232341']['PV1'];
$pr_inv8_string2 = $prValues['1901232341']['PV2'];

// INVERTER 9
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233292', $date, $pvString);
    $prValues['1901233292'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv9_string1 = $prValues['1901233292']['PV1'];
$pr_inv9_string2 = $prValues['1901233292']['PV2'];

// INVERTER 10
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230655', $date, $pvString);
    $prValues['1901230655'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv10_string1 = $prValues['1901230655']['PV1'];
$pr_inv10_string2 = $prValues['1901230655']['PV2'];

// INVERTER 11
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233308', $date, $pvString);
    $prValues['1901233308'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv11_string1 = $prValues['1901233308']['PV1'];
$pr_inv11_string2 = $prValues['1901233308']['PV2'];

// INVERTER 12
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231487', $date, $pvString);
    $prValues['1901231487'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv12_string1 = $prValues['1901231487']['PV1'];
$pr_inv12_string2 = $prValues['1901231487']['PV2'];

// INVERTER 13
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230468', $date, $pvString);
    $prValues['1901230468'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv13_string1 = $prValues['1901230468']['PV1'];
$pr_inv13_string2 = $prValues['1901230468']['PV2'];

// INVERTER 14
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231076', $date, $pvString);
    $prValues['1901231076'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv14_string1 = $prValues['1901231076']['PV1'];
$pr_inv14_string2 = $prValues['1901231076']['PV2'];

// INVERTER 15
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231976', $date, $pvString);
    $prValues['1901231976'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv15_string1 = $prValues['1901231976']['PV1'];
$pr_inv15_string2 = $prValues['1901231976']['PV2'];

// INVERTER 16
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1980530115', $date, $pvString);
    $prValues['1980530115'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv16_string1 = $prValues['1980530115']['PV1'];
$pr_inv16_string2 = $prValues['1980530115']['PV2'];

// INVERTER 17
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232351', $date, $pvString);
    $prValues['1901232351'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv17_string1 = $prValues['1901232351']['PV1'];
$pr_inv17_string2 = $prValues['1901232351']['PV2'];

// INVERTER 18
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231674', $date, $pvString);
    $prValues['1901231674'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv18_string1 = $prValues['1901231674']['PV1'];
$pr_inv18_string2 = $prValues['1901231674']['PV2'];

// INVERTER 19
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230628', $date, $pvString);
    $prValues['1901230628'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv19_string1 = $prValues['1901230628']['PV1'];
$pr_inv19_string2 = $prValues['1901230628']['PV2'];


// INVERTER 20
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230464', $date, $pvString);
    $prValues['1901230464'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv20_string1 = $prValues['1901230464']['PV1'];
$pr_inv20_string2 = $prValues['1901230464']['PV2'];

// INVERTER 21
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232340', $date, $pvString);
    $prValues['1901232340'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv21_string1 = $prValues['1901232340']['PV1'];
$pr_inv21_string2 = $prValues['1901232340']['PV2'];

// INVERTER 22
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232333', $date, $pvString);
    $prValues['1901232333'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv22_string1 = $prValues['1901232333']['PV1'];
$pr_inv22_string2 = $prValues['1901232333']['PV2'];

// INVERTER 23
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232333', $date, $pvString);
    $prValues['1901232333'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv23_string1 = $prValues['1901232333']['PV1'];
$pr_inv23_string2 = $prValues['1901232333']['PV2'];

// INVERTER 24
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232106', $date, $pvString);
    $prValues['1901232106'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv24_string1 = $prValues['1901232106']['PV1'];
$pr_inv24_string2 = $prValues['1901232106']['PV2'];

// INVERTER 25
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233268', $date, $pvString);
    $prValues['1901233268'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv25_string1 = $prValues['1901233268']['PV1'];
$pr_inv25_string2 = $prValues['1901233268']['PV2'];

// INVERTER 26
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232329', $date, $pvString);
    $prValues['1901232329'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv26_string1 = $prValues['1901232329']['PV1'];
$pr_inv26_string2 = $prValues['1901232329']['PV2'];

// INVERTER 27
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231957', $date, $pvString);
    $prValues['1901231957'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv27_string1 = $prValues['1901231957']['PV1'];
$pr_inv27_string2 = $prValues['1901231957']['PV2'];


// INVERTER 28
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232081', $date, $pvString);
    $prValues['1901232081'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv28_string1 = $prValues['1901232081']['PV1'];
$pr_inv28_string2 = $prValues['1901232081']['PV2'];

// INVERTER 29
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232323', $date, $pvString);
    $prValues['1901232323'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv29_string1 = $prValues['1901232323']['PV1'];
$pr_inv29_string2 = $prValues['1901232323']['PV2'];

// INVERTER 30
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231528', $date, $pvString);
    $prValues['1901231528'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv30_string1 = $prValues['1901231528']['PV1'];
$pr_inv30_string2 = $prValues['1901231528']['PV2'];

// INVERTER 31
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232886', $date, $pvString);
    $prValues['1901232886'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv31_string1 = $prValues['1901232886']['PV1'];
$pr_inv31_string2 = $prValues['1901232886']['PV2'];

// INVERTER 32
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232322', $date, $pvString);
    $prValues['1901232322'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv32_string1 = $prValues['1901232322']['PV1'];
$pr_inv32_string2 = $prValues['1901232322']['PV2'];

// INVERTER 33
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230294', $date, $pvString);
    $prValues['1901230294'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv33_string1 = $prValues['1901230294']['PV1'];
$pr_inv33_string2 = $prValues['1901230294']['PV2'];


// INVERTER 34
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230667', $date, $pvString);
    $prValues['1901230667'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv34_string1 = $prValues['1901230667']['PV1'];
$pr_inv34_string2 = $prValues['1901230667']['PV2'];

// INVERTER 35
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232350', $date, $pvString);
    $prValues['1901232350'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv35_string1 = $prValues['1901232350']['PV1'];
$pr_inv35_string2 = $prValues['1901232350']['PV2'];

// INVERTER 36
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901231891', $date, $pvString);
    $prValues['1901231891'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv36_string1 = $prValues['1901231891']['PV1'];
$pr_inv36_string2 = $prValues['1901231891']['PV2'];

// INVERTER 37
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232352', $date, $pvString);
    $prValues['1901232352'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv37_string1 = $prValues['1901232352']['PV1'];
$pr_inv37_string2 = $prValues['1901232352']['PV2'];

// INVERTER 38
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232805', $date, $pvString);
    $prValues['1901232805'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv38_string1 = $prValues['1901232805']['PV1'];
$pr_inv38_string2 = $prValues['1901232805']['PV2'];

// INVERTER 39
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232805', $date, $pvString);
    $prValues['1901232805'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv39_string1 = $prValues['1901232805']['PV1'];
$pr_inv39_string2 = $prValues['1901232805']['PV2'];

// INVERTER 40
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230428', $date, $pvString);
    $prValues['1901230428'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv40_string1 = $prValues['1901230428']['PV1'];
$pr_inv40_string2 = $prValues['1901230428']['PV2'];

// INVERTER 41
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901232897', $date, $pvString);
    $prValues['1901232897'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv41_string1 = $prValues['1901232897']['PV1'];
$pr_inv41_string2 = $prValues['1901232897']['PV2'];

// INVERTER 42
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901230665', $date, $pvString);
    $prValues['1901230665'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv42_string1 = $prValues['1901230665']['PV1'];
$pr_inv42_string2 = $prValues['1901230665']['PV2'];

// INVERTER 43
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233319', $date, $pvString);
    $prValues['1901233319'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv43_string1 = $prValues['1901233319']['PV1'];
$pr_inv43_string2 = $prValues['1901233319']['PV2'];

// INVERTER 44
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, '1901233233', $date, $pvString);
    $prValues['1901233233'][$pvString] = $avgpr->average_pr ?? 0;
}
$pr_inv44_string1 = $prValues['1901233233']['PV1'];
$pr_inv44_string2 = $prValues['1901233233']['PV2'];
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

<div class="content d-flex flex-column flex-column-fluid" id="kt_content" style="padding: 0px 0px;">
    
    <div class="container-fluid bg-plant" >
        <div class="row">
            <div class="col-7" style="padding-top: 185px;padding-left:40px">
                <div class="row">
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 16 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 16 string 1 -->
                            <!-- inverter 16 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string1; ?>" class="panel inverter-16-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 16 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 1 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 1 string 1 -->
                            <!-- inverter 1 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string1; ?>" class="panel inverter-1-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 1 string 2 -->
                            <!-- inverter 16 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 16 string 3 -->
                            <!-- inverter 16 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv16_string2; ?>" class="panel inverter-16-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 16 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 9px;">
                        <div class="baris-panel">
                            <!-- inverter 1 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 1 string 3 -->
                            <!-- inverter 1 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv1_string2; ?>" class="panel inverter-1-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 1 string 4 -->
                            <!-- inverter 15 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 15 string 1 -->
                            <!-- inverter 15 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string1; ?>" class="panel inverter-15-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 15 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 9px;">
                        <div class="baris-panel">
                            <!-- inverter 2 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 2 string 1 -->
                            <!-- inverter 2 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string1; ?>" class="panel inverter-2-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 2 string 2 -->
                            <!-- inverter 15 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 15 string 3 -->
                            <!-- inverter 15 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv15_string2; ?>" class="panel inverter-15-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 15 string 4 -->
                            <!-- inverter 17 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 17 string 1 -->
                            <!-- inverter 17 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string1; ?>" class="panel inverter-17-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 17 string 2 -->
                            <!-- inverter 17 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 17 string 3 -->
                            <!-- inverter 17 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv17_string2; ?>" class="panel inverter-17-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 17 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 2 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 2 string 3 -->
                            <!-- inverter 2 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv2_string2; ?>" class="panel inverter-2-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 2 string 4 -->
                            <!-- inverter 14 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 14 string 1 -->
                            <!-- inverter 14 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string1; ?>" class="panel inverter-14-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 14 string 2 -->
                            <!-- inverter 18 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 18 string 1 -->
                            <!-- inverter 18 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string1; ?>" class="panel inverter-18-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 18 string 2 -->
                            <!-- inverter 18 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 18 string 3 -->
                            <!-- inverter 18 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv18_string2; ?>" class="panel inverter-18-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 18 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 3 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 3 string 1 -->
                            <!-- inverter 3 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string1; ?>" class="panel inverter-3-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 3 string 2 -->
                            <!-- inverter 14 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 14 string 3 -->
                            <!-- inverter 14 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv14_string2; ?>" class="panel inverter-14-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 14 string 4 -->
                            <!-- inverter 19 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 19 string 1 -->
                            <!-- inverter 19 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string1; ?>" class="panel inverter-19-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 19 string 2 -->
                            <!-- inverter 19 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 19 string 3 -->
                            <!-- inverter 19 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv19_string2; ?>" class="panel inverter-19-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 19 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 3 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 3 string 3 -->
                            <!-- inverter 3 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv3_string2; ?>" class="panel inverter-3-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 3 string 4 -->
                            <!-- inverter 13 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 13 string 1 -->
                            <!-- inverter 13 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string1; ?>" class="panel inverter-13-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 13 string 2 -->
                            <!-- inverter 20 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 20 string 1 -->
                            <!-- inverter 20 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string1; ?>" class="panel inverter-20-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 20 string 2 -->
                            <!-- inverter 20 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 20 string 3 -->
                            <!-- inverter 20 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv20_string2; ?>" class="panel inverter-20-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 20 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 4 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 4 string 1 -->
                            <!-- inverter 4 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string1; ?>" class="panel inverter-4-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 4 string 2 -->
                            <!-- inverter 13 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 13 string 3 -->
                            <!-- inverter 13 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv13_string2; ?>" class="panel inverter-13-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 13 string 4 -->
                            <!-- inverter 21 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 21 string 1 -->
                            <!-- inverter 21 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string1; ?>" class="panel inverter-21-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 21 string 2 -->
                            <!-- inverter 21 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 21 string 3 -->
                            <!-- inverter 21 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv21_string2; ?>" class="panel inverter-21-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 21 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 4 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 4 string 3 -->
                            <!-- inverter 4 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv4_string2; ?>" class="panel inverter-4-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 4 string 4 -->
                            <!-- inverter 12 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 12 string 1 -->
                            <!-- inverter 12 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string1; ?>" class="panel inverter-12-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 12 string 2 -->
                            <!-- inverter 22 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 22 string 1 -->
                            <!-- inverter 22 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string1; ?>" class="panel inverter-22-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 22 string 2 -->
                            <!-- inverter 22 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 22 string 3 -->
                            <!-- inverter 22 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv22_string2; ?>" class="panel inverter-22-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 22 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 5 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 5 string 1 -->
                            <!-- inverter 5 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string1; ?>" class="panel inverter-5-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 5 string 2 -->
                            <!-- inverter 12 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 12 string 3 -->
                            <!-- inverter 12 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv12_string2; ?>" class="panel inverter-12-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 12 string 4 -->
                            <!-- inverter 23 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 23 string 1 -->
                            <!-- inverter 23 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string1; ?>" class="panel inverter-23-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 23 string 2 -->
                            <!-- inverter 23 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 23 string 3 -->
                            <!-- inverter 23 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv23_string2; ?>" class="panel inverter-23-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 23 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 5 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 5 string 3 -->
                            <!-- inverter 5 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv5_string2; ?>" class="panel inverter-5-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 5 string 4 -->
                            <!-- inverter 11 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 11 string 1 -->
                            <!-- inverter 11 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string1; ?>" class="panel inverter-11-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 11 string 2 -->
                            <!-- inverter 24 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 24 string 1 -->
                            <!-- inverter 24 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string1; ?>" class="panel inverter-24-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 24 string 2 -->
                            <!-- inverter 24 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 24 string 3 -->
                            <!-- inverter 24 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv24_string2; ?>" class="panel inverter-24-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 24 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 6 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 6 string 1 -->
                            <!-- inverter 6 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string1; ?>" class="panel inverter-6-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 6 string 2 -->
                            <!-- inverter 11 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 11 string 3 -->
                            <!-- inverter 11 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv11_string2; ?>" class="panel inverter-11-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 11 string 4 -->
                            <!-- inverter 25 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 25 string 1 -->
                            <!-- inverter 25 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string1; ?>" class="panel inverter-25-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 25 string 2 -->
                            <!-- inverter 25 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 25 string 3 -->
                            <!-- inverter 25 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv25_string2; ?>" class="panel inverter-25-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 25 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 6 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 6 string 3 -->
                            <!-- inverter 6 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv6_string2; ?>" class="panel inverter-6-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 6 string 4 -->
                            <!-- inverter 10 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 10 string 1 -->
                            <!-- inverter 10 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string1; ?>" class="panel inverter-10-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 10 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 7 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 7 string 1 -->
                            <!-- inverter 7 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string1; ?>" class="panel inverter-7-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 7 string 2 -->
                            <!-- inverter 10 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 10 string 3 -->
                            <!-- inverter 10 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv10_string2; ?>" class="panel inverter-10-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 10 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 7 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 7 string 3 -->
                            <!-- inverter 7 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv7_string2; ?>" class="panel inverter-7-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 7 string 4 -->
                            <!-- inverter 9 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 9 string 1 -->
                            <!-- inverter 9 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string1; ?>" class="panel inverter-9-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 9 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 8 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 8 string 1 -->
                            <!-- inverter 8 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string1; ?>" class="panel inverter-8-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 8 string 2 -->
                            <!-- inverter 9 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 9 string 3 -->
                            <!-- inverter 9 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv9_string2; ?>" class="panel inverter-9-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 9 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 8 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 8 string 3 -->
                            <!-- inverter 8 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv8_string2; ?>" class="panel inverter-8-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 8 string 4 -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-5" style="padding: 30px 0 0 30px;">
                <div class="row">
                    <div class="col-12">
                        <div class="baris-panel justify-content-center">
                            <!-- inverter 44 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 44 string 1 -->
                            <!-- inverter 44 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string1; ?>" class="panel inverter-44-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 44 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel justify-content-center">
                            <!-- inverter 44 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 44 string 3 -->
                            <!-- inverter 44 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv44_string2; ?>" class="panel inverter-44-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 44 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 4px;">
                        <div class="baris-panel justify-content-center">
                            <!-- inverter 43 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 43 string 1 -->
                            <!-- inverter 43 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string1; ?>" class="panel inverter-43-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 43 string 2 -->
                            <!-- inverter 43 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 43 string 3 -->
                            <!-- inverter 43 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv43_string2; ?>" class="panel inverter-43-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 43 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 4px;">
                        <div class="baris-panel justify-content-center">
                            <!-- inverter 42 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 42 string 1 -->
                            <!-- inverter 42 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string1; ?>" class="panel inverter-42-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 42 string 2 -->
                            <!-- inverter 42 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 42 string 3 -->
                            <!-- inverter 42 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv42_string2; ?>" class="panel inverter-42-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 42 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 41 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 41 string 1 -->
                            <!-- inverter 41 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string1; ?>" class="panel inverter-41-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 41 string 2 -->
                            <!-- inverter 41 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 41 string 3 -->
                            <!-- inverter 41 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv41_string2; ?>" class="panel inverter-41-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 41 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 8px;">
                        <div class="baris-panel">
                            <!-- inverter 39 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 39 string 3 -->
                            <!-- inverter 39 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string2; ?>" class="panel inverter-39-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 39 string 4 -->
                            <!-- inverter 40 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 40 string 1 -->
                            <!-- inverter 40 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string1; ?>" class="panel inverter-40-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 40 string 2 -->
                            <!-- inverter 40 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 40 string 3 -->
                            <!-- inverter 40 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv40_string2; ?>" class="panel inverter-40-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 40 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 39 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 39 string 1 -->
                            <!-- inverter 39 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv39_string1; ?>" class="panel inverter-39-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 39 string 2 -->
                            <!-- inverter 38 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 38 string 1 -->
                            <!-- inverter 38 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string1; ?>" class="panel inverter-38-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 38 string 2 -->
                            <!-- inverter 38 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 38 string 3 -->
                            <!-- inverter 38 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv38_string2; ?>" class="panel inverter-38-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 38 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 36 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 36 string 3 -->
                            <!-- inverter 36 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string2; ?>" class="panel inverter-36-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 36 string 4 -->
                            <!-- inverter 37 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 37 string 1 -->
                            <!-- inverter 37 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string1; ?>" class="panel inverter-37-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 37 string 2 -->
                            <!-- inverter 37 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 37 string 3 -->
                            <!-- inverter 37 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv37_string2; ?>" class="panel inverter-37-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 37 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 36 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 36 string 1 -->
                            <!-- inverter 36 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv36_string1; ?>" class="panel inverter-36-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 36 string 2 -->
                            <!-- inverter 35 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 35 string 1 -->
                            <!-- inverter 35 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string1; ?>" class="panel inverter-35-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 35 string 2 -->
                            <!-- inverter 35 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 35 string 3 -->
                            <!-- inverter 35 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv35_string2; ?>" class="panel inverter-35-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 35 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 33 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 33 string 3 -->
                            <!-- inverter 33 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string2; ?>" class="panel inverter-33-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 33 string 4 -->
                            <!-- inverter 34 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 34 string 1 -->
                            <!-- inverter 34 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string1; ?>" class="panel inverter-34-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 34 string 2 -->
                            <!-- inverter 34 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 34 string 3 -->
                            <!-- inverter 34 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv34_string2; ?>" class="panel inverter-34-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 34 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 33 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 33 string 1 -->
                            <!-- inverter 33 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv33_string1; ?>" class="panel inverter-33-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 33 string 2 -->
                            <!-- inverter 32 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 32 string 1 -->
                            <!-- inverter 32 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string1; ?>" class="panel inverter-32-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 32 string 2 -->
                            <!-- inverter 32 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 32 string 3 -->
                            <!-- inverter 32 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv32_string2; ?>" class="panel inverter-32-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 32 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 30 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 30 string 3 -->
                            <!-- inverter 30 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string2; ?>" class="panel inverter-30-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 30 string 4 -->
                            <!-- inverter 31 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 31 string 1 -->
                            <!-- inverter 31 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string1; ?>" class="panel inverter-31-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 31 string 2 -->
                            <!-- inverter 31 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 31 string 3 -->
                            <!-- inverter 31 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv31_string2; ?>" class="panel inverter-31-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 31 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 4px;">
                        <div class="baris-panel">
                            <!-- inverter 29 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 29 string 1 -->
                            <!-- inverter 29 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string1; ?>" class="panel inverter-29-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 29 string 2 -->
                            <!-- inverter 29 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 29 string 3 -->
                            <!-- inverter 29 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv29_string2; ?>" class="panel inverter-29-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 29 string 4 -->
                            <!-- inverter 30 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 30 string 1 -->
                            <!-- inverter 30 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv30_string1; ?>" class="panel inverter-30-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 30 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 27 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 27 string 3 -->
                            <!-- inverter 27 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string2; ?>" class="panel inverter-27-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 27 string 4 -->
                            <!-- inverter 28 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 28 string 3 -->
                            <!-- inverter 28 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string2; ?>" class="panel inverter-28-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 28 string 4 -->
                            <!-- inverter 28 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 28 string 1 -->
                            <!-- inverter 28 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv28_string1; ?>" class="panel inverter-28-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 28 string 2 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 27 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 27 string 1 -->
                            <!-- inverter 27 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv27_string1; ?>" class="panel inverter-27-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 27 string 2 -->
                            <!-- inverter 26 string 3 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #F3729D;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 26 string 3 -->
                            <!-- inverter 26 string 4 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string2; ?>" class="panel inverter-26-string-2" style="background: #FBD0DE;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 26 string 4 -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-top: 6px;">
                        <div class="baris-panel">
                            <!-- inverter 26 string 1 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div class="panel" style="background: none !important;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #8D0C37;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 26 string 1 -->
                            <!-- inverter 26 string 2 -->
                            <div class="blok-panel">
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                                <div class="baris-panel">
                                    <div class="panel-panel d-flex">
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                        <div id="inverter-pr" data-pr="<?php echo $pr_inv26_string1; ?>" class="panel inverter-26-string-1" style="background: #D61354;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- inverter 26 string 2 -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center" style="margin-top: 80px;">
            <div class="col-4" style="margin-bottom: 20px;">
                <div class="label-legend d-flex align-items-center justify-content-between">
                    <div class="fault-lebel d-flex align-items-center">
                        <div class="fault"></div>
                        <div class="title text-white">Fault</div>
                    </div>
                    <div class="bad-lebel d-flex align-items-center">
                        <div class="bad"></div>
                        <div class="title text-white">Under Target</div>
                    </div>
                    <div class="enough-lebel d-flex align-items-center">
                        <div class="enough"></div>
                        <div class="title text-white">Meet Target</div>
                    </div>
                    <div class="good-lebel d-flex align-items-center">
                        <div class="good"></div>
                        <div class="title text-white">Over Target</div>
                    </div>
                    <!--<div class="vgood-lebel d-flex align-items-center">-->
                    <!--    <div class="vgood"></div>-->
                    <!--    <div class="title">Very Good</div>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    </div>
</div>




<!-- Modal -->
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
            } else if (prValue > PR_TARGET) {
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