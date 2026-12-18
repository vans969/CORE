<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .btn-upload {
        border-radius: 5px;
        font-weight: 400;
        font-size: 12px;
        color: white;
        background-color: #2C65EB;
        padding: 10px 12px;
    }

    .card {
        border: none;
    }

    .btn-filter {
        background: transparent;
        border: 1px solid #ffffff1a;
        color: #fff;
        font-size: 12px;
        padding: 9px 13px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }


    /* Pagination di tengah */
    #table-style_wrapper .dataTables_paginate {
        text-align: center !important;
        float: none !important;
        margin-top: 20px;
        color: white;
    }

    /* Tombol pagination */
    #table-style_wrapper .dataTables_paginate .paginate_button {
        display: inline-block;
        min-width: 32px;
        padding: 6px 12px;
        margin: 2px;
        text-align: center;
        border-radius: 6px;
        background: transparent;
        color: #fff !important;
        font-size: 12px;
        transition: all 0.2s;
        cursor: pointer;
    }

    /* Hover effect */
    #table-style_wrapper .dataTables_paginate .paginate_button:hover {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
    }

    /* Tombol aktif */
    #table-style_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
        font-weight: bold;
    }

    /* Disabled */
    #table-style_wrapper .dataTables_paginate .paginate_button.disabled {
        color: #888 !important;
        background: transparent !important;
        cursor: not-allowed;
    }

    .modal-content {
        background-color: #161616;
        color: #fff;
        border-radius: 10px;
        border: 1px solid #FFFFFF1A;
    }


    .table thead th {
        color: #858585;
        font-weight: 500;
        font-size: 12px;
        line-height: 18px;
        padding: 27px 0;
        text-align: center;
        vertical-align: middle;

    }

    .table tbody tr td {
        font-weight: 500;
        font-size: 12px;
        padding: 17px 0;
        color: #FFFFFF;
        line-height: 18px;
        vertical-align: middle;
        text-align: center;

    }

    .table tbody tr {
        background-color: #0b0b0d;
    }

    .title {
        font-weight: 600;
        font-size: 24px;
        color: #F8FAFC;
    }

    .sub-title {
        font-weight: 500;
        font-size: 14px;
        color: #F8FAFC;

    }

    .card-custom-weather {
        background-color: #151418;
        border: 1px solid #1D2129;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .popover-body {
        background: #1E201E;
        border: 1px solid #FFFFFF33;
        font-weight: 400;
        font-size: 10px;
        color: #fff;
    }

    .popover .popover-arrow {
        display: none !important;
    }
</style>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <h1 class="mb-2 title">
                    Weather <?= $project['nama_project'] ?>
                </h1>
                <p class="sub-title">
                    <?= $spantitle ?>
                </p>
            </div>

        </div>
    </div>
</div>

<div class="page-header d-print-none">
    <!-- line 1 -->
    <div class="row">
        <div class="col-12">
            <div class="card-custom-weather">
                <div class="body">
                    <div class="head d-flex justify-content-between align-items-center" style="margin-bottom: 18px;">
                        <span style="font-size:20px; color:#F8FAFC;font-weight:600;">Environmental Metrics</span>
                    </div>
                    <div class="row">
                        <input type="text" name="url_akses" id="url_akses" value="<?= $project['url_akses'] ?>" hidden
                            <?php if (isset($volex_sensor_url)): ?>data-enviro-url="<?= esc($volex_sensor_url, 'attr') ?>" <?php endif; ?>>
                        <input type="text" id="mac" value="<?= $project['mac_address'] ?>" hidden>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body d-flex gap-2 align-items-center">
                                        <img src="<?= base_url('public/assets/icon/content/icon-irridiance.svg') ?>" alt="" height="47px" width="47px" style="object-fit:cover">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Irradiance</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Amount of solar energy received per square meter. Higher values mean stronger sunlight for power generation."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 24px; font-weight: 600; color: #fff;" id="env_irradiance">
                                                <?= isset($volex_sensor_url) ? '—' : '' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body d-flex gap-2 align-items-center">
                                        <img src="<?= base_url('public/assets/icon/content/icon-windspeed.svg') ?>" alt="" height="47px" width="47px" style="object-fit:cover">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Wind Speed</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Current wind speed measured at site level. High wind may impact operations and safety."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 24px; font-weight: 600; color: #fff;" id="env_wind">
                                                <?= isset($volex_sensor_url) ? '—' : '' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                <div class="body p-3">
                                    <div class="body d-flex gap-2 align-items-center">
                                        <img src="<?= base_url('public/assets/icon/content/ic-temprature.svg') ?>" alt="" height="47px" width="47px" style="object-fit:cover">
                                        <div class="text" style="margin-top: 6px;">
                                            <div class="d-flex align-items-center" style="margin-right: 8px;">
                                                <p class="mb-0" style="font-size: 12px; margin-right:8px;font-weight: 400; color: #FFFFFF;">Temperature</p>
                                                <img
                                                    src="<?= base_url('public/assets/icon/content/ic-info-das.svg') ?>"
                                                    alt="info"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-content="Displays the current temperature recorded by the sensor. Higher readings indicate hotter conditions."
                                                    style="margin-left:5px; width: 12px; height: 12px; cursor: pointer;">
                                            </div>
                                            <span style="font-size: 24px; font-weight: 600; color: #fff;" id="env_temp">
                                                <?= isset($volex_sensor_url) ? '—' : '' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $url_forcasting = $project_selected['url_forcasting'] ?? '';

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url_forcasting,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                "Accept: application/json"
            ]
        ]);

        $response = !empty($url_forcasting)
            ? curl_exec($curl)
            : false;

        $curlError = curl_errno($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        $cuaca = [];
        $date = [];
        $nearestForecast = null;

        if (
            !$curlError &&
            $response !== false &&
            $httpCode === 200
        ) {
            $dataArray = json_decode($response, true);

            $cuaca = $dataArray['data'][0]['cuaca'] ?? [];

            if (!is_array($cuaca)) {
                $cuaca = [];
            }
        }

        // Use the controller's saved forecast if the direct API request fails.
        if (empty($cuaca) && !empty($weather_forecast)) {
            $cuaca = [array_map(static function (array $forecast): array {
                return [
                    'local_datetime' => $forecast['local_datetime'],
                    'weather_desc_en' => $forecast['weather_desc'],
                    't' => $forecast['temprature'],
                    'image' => $forecast['image'],
                ];
            }, $weather_forecast)];
        }

        if (!empty($cuaca) && !empty($sensor['date'])) {

            $cuacaForecast = $cuaca;
            $sensorTime = strtotime($sensor['date']);
            $sensorDate = date('Y-m-d', $sensorTime);
            $minDiff = PHP_INT_MAX;

            foreach ($cuacaForecast as $group) {

                foreach ($group as $item) {

                    if (!empty($item['local_datetime'])) {

                        $forecastDate = date(
                            'Y-m-d',
                            strtotime($item['local_datetime'])
                        );

                        if ($forecastDate === $sensorDate) {

                            $forecastTime = strtotime(
                                $item['local_datetime']
                            );

                            $diff = abs($forecastTime - $sensorTime);

                            if ($diff < $minDiff) {
                                $minDiff = $diff;
                                $nearestForecast = $item;
                            }
                        }
                    }
                }
            }
        }

        // Pertahankan blok tampilan existing
        if (true) {
        ?>
            <div class="col-3">
                <div class="card-custom-weather" style="height: -webkit-fill-available;">
                    <div class="body">
                        <div class="head d-flex justify-content-between align-items-center">
                            <span style="font-size:16px; color:#F8FAFC;font-weight:500;"><?= $project_selected['initial'] ?></span>
                            <span style="font-size:16px; color:#F8FAFC;font-weight:500;"><?= ($sensor) ? date("H:i", strtotime($sensor['date']))   : 'Offline' ?></span>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;margin:24px 0;">
                                    <div class="body" style="padding:35px 0;align-self: anchor-center;">
                                        <?php if (!empty($nearestForecast['image'])): ?>
                                            <img src="<?= $nearestForecast['image'] ?>" alt="weather icon" height="140px" width="140px" style="object-fit:contain">
                                        <?php else: ?>
                                            <img src="<?= base_url('public/assets/images/matahari.webp') ?>" alt="default weather" height="140px" width="140px" style="object-fit:contain">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <!--<img src=" base_url('public/assets/icon/content/icon-humid.svg') ?>" alt="" height="19px" width="19px" style="object-fit:cover"><span style="color:#fff;font-size:16px;font-weight:500;margin-left:6px">-->
                                        <!--     ($sensor) ? $sensor['humidity']   : '-' ?>-->
                                        <!--</span>-->
                                    </div>
                                    <div>
                                        <!--<img src=" base_url('public/assets/icon/content/icon-temp.svg') ?>" alt="" height="19px" width="19px" style="object-fit:cover"> <span style="color:#fff;font-size:16px;font-weight:500;margin-left:6px">-->

                                        <!--  var_dump($sensor['tempf']); die;-->
                                        <!-- if ($sensor) {-->
                                        <!--     if ($sensor['tempf'] > 40) {-->
                                        <!--         $celcius = ($sensor['tempf'] - 32) * 5 / 9;-->
                                        <!--     } else {-->
                                        <!--         $celcius = ($sensor['tempf']);-->
                                        <!--     }-->
                                        <!-- } else {-->
                                        <!--     $celcius = 0;-->
                                        <!-- }-->

                                        <!-- $celcius = round($celcius, 2);-->


                                        <!-- ($celcius < 0) ? '0' : $celcius ?> °C-->
                                        </span>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            foreach ($cuaca as $c) {
                foreach ($c as $cc) {
                    $datetime = $cc['local_datetime'];
                    array_push($date, date(
                        "Y-m-d",
                        strtotime($datetime)
                    ));
                }
            }
            $date_1 = array_unique($date);

            ?>
            <?php foreach ($date_1 as $d): ?>

                <div class="col-3">
                    <div class="card-custom-weather" style="max-height:345px;height:345px;">
                        <div class="body">
                            <div class="head d-flex justify-content-between align-items-center" style="margin-bottom: 18px;">
                                <span style="font-size:12px; color:#F8FAFC;font-weight:500;">
                                    <?php
                                    $now = date('Y-m-d');
                                    if ($now == $d) {
                                        echo 'Today';
                                    } else {
                                        $timestamp = strtotime($d);
                                        $day = date('l', $timestamp);
                                        echo $day;
                                    }
                                    ?>
                                </span>
                                <span style="font-size:12px; color:#F8FAFC;font-weight:500;"><?= bulan_indo($d) ?></span>
                            </div>
                            <div class="row gap-2" style="overflow: auto;height: 270px;">
                                <?php
                                foreach ($cuaca as $c) {
                                    foreach ($c as $cc) {
                                        $datetime = date("Y-m-d", strtotime($cc['local_datetime']));

                                        if ($d == $datetime) {
                                ?>
                                            <div class="col">
                                                <div class="card" style="background: #0B0B0D; border: 1px solid #1D2129; border-radius: 6px;max-height:418px;">
                                                    <div class="body" style="padding:12px 18px;">
                                                        <div class="body d-flex gap-2 justify-content-between align-items-center">
                                                            <div class="align-items-center">
                                                                <p style="font-size: 10px; font-weight: 400; color: #FFFFFF;margin-bottom:6px;"><?= date("H:i: A", strtotime($cc['local_datetime'])) ?></p>
                                                                <p style="font-size: 10px; font-weight: 600; color: #fff;margin-bottom:0">
                                                                    <?= $cc["weather_desc_en"] ?>
                                                                </p>
                                                            </div>
                                                            <img src="<?= $cc["image"] ?>" alt="" height="36px" width="36px" style="object-fit:cover">
                                                            <div class="align-items-center">
                                                                <p style="font-size: 14px; font-weight: 600; color: #FFFFFF;margin-bottom:0"><?= $cc["t"] ?> °C</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                <?php   } else {
                                            continue;
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php   } ?>
    </div>
</div>
<!-- <h3 style="font-weight: 500;font-size: 16px;color:#fff;margin:14px 0;">Weather History</h3>
<div class="card card-custom mb-2 border-0 rounded-0 my-table">
    <div class="card p-0" style="background: none;border:1px solid #E9EAEB1A;border-radius: 10px 10px 0 0;">
        <div class="table-responsive">
            <table class="table table-bordered m-0" style="border: 1px #E9EAEB1A;">
                <thead style="background-color:#151418;">
                    <tr>
                        <th>Date</th>
                        <th>Weather</th>
                        <th>Temperature</th>
                        <th>Irridiance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2025-12-01</td>
                        <td>Sunny</td>
                        <td>32</td>
                        <td>821 w/m2</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div> -->








<?= $this->endSection(); ?>
