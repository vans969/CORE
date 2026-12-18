<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<?php

$url = $project['url_akses'];
$id_cluster_selected = $info['id_cluster_selected'];


?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    .plant-wrapper {
        position: relative;
        width: 1377px;
        max-width: 1377px;
        height: 554px;
        max-height: 554px;
    }

    .plant-image {
        width: 100%;
        height: 100%;
        display: block;
    }

    .plant-overlay {
        position: absolute;
        inset: 0;
    }

    /* BLOK PANEL NEMPEL KE GAMBAR */
    .blok-panel {
        position: absolute;
        left: var(--x);
        top: var(--y);
        transform: translate(-50%, -50%);
    }

    /* PANEL ASLI KAMU */
    .panel {
        width: 3.7px;
        height: 5.7px;
    }

    .fault {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #D61354;
        margin-right: 4px;
    }

    .bad {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #7399F2;
        margin-right: 4px;
    }

    .enough {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #4577ED;
        margin-right: 4px;
    }

    .good {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        background: #2C65EB;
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
</style>

<?php

$url = $url;
$this->string = new \App\Models\StringModel();


$pvStrings = [
    'PV1',
    'PV2',
    'PV3',
    'PV4',
    'PV5',
    'PV6',
    'PV7',
    'PV8',
    'PV9'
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

$pr_inv1_string1 = $prValues['A2140605677']['PV1'];
$pr_inv1_string2 = $prValues['A2140605677']['PV2'];
$pr_inv1_string3 = $prValues['A2140605677']['PV3'];
$pr_inv1_string4 = $prValues['A2140605677']['PV4'];
$pr_inv1_string5 = $prValues['A2140605677']['PV5'];
$pr_inv1_string6 = $prValues['A2140605677']['PV6'];
$pr_inv1_string7 = $prValues['A2140605677']['PV7'];
$pr_inv1_string8 = $prValues['A2140605677']['PV8'];
$pr_inv1_string9 = $prValues['A2140605677']['PV9'];

// INVERTER 2
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140605681', $date, $pvString);
    $prValues['A2140605681'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv2_string1 = $prValues['A2140605681']['PV1'];
$pr_inv2_string2 = $prValues['A2140605681']['PV2'];
$pr_inv2_string3 = $prValues['A2140605681']['PV3'];
$pr_inv2_string4 = $prValues['A2140605681']['PV4'];
$pr_inv2_string5 = $prValues['A2140605681']['PV5'];
$pr_inv2_string6 = $prValues['A2140605681']['PV6'];
$pr_inv2_string7 = $prValues['A2140605681']['PV7'];
$pr_inv2_string8 = $prValues['A2140605681']['PV8'];
$pr_inv2_string9 = $prValues['A2140605681']['PV9'];

// INVERTER 3
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140605669', $date, $pvString);
    $prValues['A2140605669'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv3_string1 = $prValues['A2140605669']['PV1'];
$pr_inv3_string2 = $prValues['A2140605669']['PV2'];
$pr_inv3_string3 = $prValues['A2140605669']['PV3'];
$pr_inv3_string4 = $prValues['A2140605669']['PV4'];
$pr_inv3_string5 = $prValues['A2140605669']['PV5'];
$pr_inv3_string6 = $prValues['A2140605669']['PV6'];
$pr_inv3_string7 = $prValues['A2140605669']['PV7'];
$pr_inv3_string8 = $prValues['A2140605669']['PV8'];
$pr_inv3_string9 = $prValues['A2140605669']['PV9'];

// INVERTER 4
foreach ($pvStrings as $pvString) {
    $avgpr = $this->string->get_average_pr($url, 'A2140204048', $date, $pvString);
    $prValues['A2140204048'][$pvString] = $avgpr->average_pr ?? 0;
}

$pr_inv4_string1 = $prValues['A2140204048']['PV1'];
$pr_inv4_string2 = $prValues['A2140204048']['PV2'];
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <h1 class="text-white mb-2 title">
                    <?= $subtitle ?>
                </h1>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
            <div class="d-md-flex">
                <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('') ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span style="font-weight: 500;">Asset Tracking</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('site/analysis/stringcheck/' . $url_akses) ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>String Check</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 3) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('') ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 3) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>Alarm Logging</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="plant-wrapper">

    <!-- SVG AS BASE -->
    <img
        src="https://smart.solar-archipelago.id/uploads/img/hm.png"
        class="plant-image"
        alt="">

    <!-- PANEL MANUAL KAMU (TIDAK DIUBAH STRUKTURNYA) -->
    <div class="plant-overlay">
        <div class="blok-panel" style="--x: 5.5%;--y: 23%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 8 -->
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string8 ?>"
                        class="panel inverter-3-string-8"
                        style="background: lightgreen;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 8 -->
                <!-- inverter 3 string 9 -->
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string9 ?>"
                        class="panel inverter-3-string-9"
                        style="background: black;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 9 -->

            </div>
        </div>
        <div class="blok-panel" style="--x: 4.3%;--y: 23%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 9 -->
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string9 ?>"
                        class="panel inverter-3-string-9"
                        style="background: black;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 9 -->
                <!-- inverter 3 string 7 -->
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string7 ?>"
                        class="panel inverter-3-string-7"
                        style="background: violet;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 7 -->

            </div>
        </div>
        <div class="blok-panel" style="--x: 4.3%;--y: 23%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 9 -->
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string9 ?>"
                        class="panel inverter-3-string-9"
                        style="background: black;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 9 -->
                <!-- inverter 3 string 7 -->
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string7 ?>"
                        class="panel inverter-3-string-7"
                        style="background: violet;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 7 -->

            </div>
        </div>
        <div class="blok-panel" style="--x: 3.3%;--y: 40%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 8 -->
                <?php for ($i = 1; $i <= 17; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string8 ?>"
                        class="panel inverter-3-string-8"
                        style="background: lightgreen;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 8 -->
            </div>
        </div>
        <div class="blok-panel" style="--x: 2.2%;--y: 40%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 7 -->
                <?php for ($i = 1; $i <= 17; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string7 ?>"
                        class="panel inverter-3-string-7"
                        style="background: black;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 7 -->
            </div>
        </div>
        <div class="blok-panel borneo" style="--x: 13%;--y: 25%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 5 -->
                <?php for ($i = 1; $i <= 16; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string5 ?>"
                        class="panel inverter-3-string-5"
                        style="background: darkmagenta;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 5 -->
                <!-- inverter 3 string 4 -->
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string4 ?>"
                        class="panel inverter-3-string-4"
                        style="background: darkolivegreen;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 4 -->
            </div>
        </div>
        <div class="blok-panel borneo" style="--x: 11.5%;--y: 24%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 5 -->
                <?php for ($i = 1; $i <= 9; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string5 ?>"
                        class="panel inverter-3-string-5"
                        style="background: darkmagenta;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 5 -->
                <!-- inverter 3 string 6 -->
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string6 ?>"
                        class="panel inverter-3-string-6"
                        style="background: cadetblue;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 6 -->
            </div>
        </div>
        <div class="blok-panel borneo" style="--x: 9%;--y: 45%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 4 -->
                <?php for ($i = 1; $i <= 20; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string4 ?>"
                        class="panel inverter-3-string-4"
                        style="background: darkolivegreen;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 4 -->
            </div>
        </div>
        <div class="blok-panel borneo" style="--x: 10.5%;--y: 45%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 6 -->
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string6 ?>"
                        class="panel inverter-3-string-6"
                        style="background: cadetblue;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 6 -->
                <!-- inverter 3 string 3 -->
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string3 ?>"
                        class="panel inverter-3-string-3"
                        style="background: lavender;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 3 -->
            </div>
        </div>
        <div class="blok-panel java" style="--x: 20%;--y: 27%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 2 -->
                <?php for ($i = 1; $i <= 20; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string2 ?>"
                        class="panel inverter-3-string-2"
                        style="background: saddlebrown;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 2 -->
            </div>
        </div>
        <div class="blok-panel java" style="--x: 18.9%;--y: 27%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 1 -->
                <?php for ($i = 1; $i <= 20; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string1 ?>"
                        class="panel inverter-3-string-1"
                        style="background: gold;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 1 -->
            </div>
        </div>
        <div class="blok-panel java" style="--x: 16%;--y: 46.5%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 2 -->
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string2 ?>"
                        class="panel inverter-3-string-2"
                        style="background: saddlebrown;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 2 -->
                <!-- inverter 3 string 3 -->
                <?php for ($i = 1; $i <= 16; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string3 ?>"
                        class="panel inverter-3-string-3"
                        style="background: lavender;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 3 -->
            </div>
        </div>
        <div class="blok-panel java" style="--x: 17.5%;--y: 47%;transform: rotate(107deg);">
            <div class="panel-panel d-flex" style="gap:1px">
                <!-- inverter 3 string 1 -->
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv3_string1 ?>"
                        class="panel inverter-3-string-1"
                        style="background: gold;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 3 string 1 -->
                <!-- inverter 2 string 9 -->
                <?php for ($i = 1; $i <= 16; $i++): ?>
                    <div
                        id="inverter-pr"
                        data-pr="<?= $pr_inv2_string9 ?>"
                        class="panel inverter-2-string-9"
                        style="background: darkgoldenrod;">
                    </div>
                <?php endfor; ?>
                <!-- inverter 2 string 9 -->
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
                    <div class="title">Bad</div>
                </div>
                <div class="enough-lebel d-flex align-items-center">
                    <div class="enough"></div>
                    <div class="title">Enough</div>
                </div>
                <div class="good-lebel d-flex align-items-center">
                    <div class="good"></div>
                    <div class="title">Good</div>
                </div>
                <div class="vgood-lebel d-flex align-items-center">
                    <div class="vgood"></div>
                    <div class="title">Very Good</div>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="modalPR" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5);">
    <div style="background: white; padding: 20px; margin: 100px auto; width: 280px; border-radius: 10px; text-align: center; position: relative;">
        <button id="closeModal" style="position: absolute; top: 10px; right: 10px; border: none; background: transparent; font-size: 18px; color: #333;">&times;</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        const panels = document.querySelectorAll('.panel');
        const modal = document.getElementById('modalPR');
        const modalHeader = document.getElementById('modalHeader');
        const modalContent = document.getElementById('modalContent');
        const closeModal = document.getElementById('closeModal');
        panels.forEach(panel => {
            panel.addEventListener('click', function() {
                const prValue = panel.getAttribute('data-pr');
                const classList = panel.className;
                const inverterInfo = panel.getAttribute('data-inverter') || classList;

                modalHeader.innerHTML = inverterInfo;

                modalContent.innerHTML = `
                <div style="display: flex; align-items: center; justify-content: center;">
                    <div id="colorBox" style="width: 20px; height: 20px; margin-right: 10px; border-radius: 5px; background-color: ${getColorByPR(prValue)};"></div>
                    <p style="margin: 0;"><strong>Performance Ratio:</strong> ${prValue}%</p>
                </div>
            `;
                modal.style.display = 'block';
            });
        });

        // Close modal functionality
        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        // Close modal when clicking outside the modal content
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Function to get the color based on PR value
        function getColorByPR(prValue) {
            if (prValue == 0) {
                return '#D61354'; // Fault
            } else if (prValue >= 1 && prValue <= 40) {
                return '#A2BBF6'; // Bad
            } else if (prValue >= 41 && prValue <= 60) {
                return '#4577ED'; // enough
            } else if (prValue >= 61 && prValue <= 90) {
                return '#1244BA'; // Good
            } else if (prValue >= 91) {
                return '#09225D'; // Very Good
            }
            return '#FFFFFF'; // Default color
        }

        // Update panel background colors based on "data-pr" values
        const inverterPanels = document.querySelectorAll('#inverter-pr');
        inverterPanels.forEach(panel => {
            const inverterValue = parseInt(panel.getAttribute('data-pr'), 10);
            if (inverterValue === 0) {
                panel.style.background = '#D61354'; // Fault
            } else if (inverterValue >= 1 && inverterValue <= 40) {
                panel.style.background = '#A2BBF6'; // Bad
            } else if (inverterValue >= 41 && inverterValue <= 60) {
                panel.style.background = '#4577ED'; //enough
            } else if (inverterValue >= 61 && inverterValue <= 90) {
                panel.style.background = '#1244BA'; // Good
            } else if (inverterValue >= 91) {
                panel.style.background = '#09225D'; // Very Good
            }
        });
    });
</script>


<?= $this->endSection(); ?>