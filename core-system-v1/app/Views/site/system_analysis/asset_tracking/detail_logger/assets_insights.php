<style>
    /* Membuat legend custom */
    .custom-legend-item.hidden {
        opacity: 0.5;
        /* Membuat item legenda sedikit pudar */
        text-decoration: line-through;
        /* Menambahkan garis coret pada teks */
    }

    .custom-legend {
        display: flex;
        justify-content: center;
        gap: 18px;
        margin-top: 18px;
        /* jarak dari chart = mt-3 */
    }

    .custom-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        /* ⬅ ubah ukuran teks legend */
        color: #C6C6C6;
        /* ⬅ ubah warna teks legend */
        cursor: pointer;
        transition: all 0.2s;
    }

    .custom-legend-color {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        /* ⬅ bulat */
    }
</style>
<div class="row mt-5 mb-10">
    <div class="col-md-12 mb-5">
        <div class="card" style="border-radius: 5px; background-color: #151418;padding:0">
            <div class="row">
                <div class="col-md-3" style="border-right:1px solid #FFFFFF1A; overflow-y:auto">
                    <div class="card" style="min-height:400px; padding :18px 14px">
                        <h5 style="color:#F8FAFC;font-weight: 500;font-size: 14px;">Asset Condition</h5>
                        <input type="hidden" id="sn_inverter" value="<?= $sn ?>">
                        <input type="hidden" id="url_akses" value="<?= $url_akses ?>">
                        <input type="hidden" id="id_device" value="<?= $get_device['id_device'] ?>"> <!-- <small>Select a maximum 2 Options</small> -->
                        <div class="row">
                            <div class="col-md-6">
                                <label for="date" class="custom-label">Select an Option</label>
                                <div class="dropdown">
                                    <div class="dropdown">
                                        <button class="btn-filter" type="button" id="btnPeriod" data-bs-toggle="dropdown" aria-expanded="true" style="color: #858585;border: 1px solid #FFFFFF1A;background: #16171B;font-size: 10px;padding: 7px 10px;border-radius: 6px;height: 32px;display: flex;align-items: center;gap: 4px;">
                                            <span id="periodText">Daily</span>
                                            <img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/bible/icon-filter.svg">
                                        </button>
                                        <ul class="dropdown-menu p-2 " style="background-color: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px);" data-popper-placement="bottom-start">
                                            <li><a class="dropdown-item period-option" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;" data-value="daily">Daily</a></li>
                                            <li><a class="dropdown-item period-option" data-value="monthly" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;">Monthly</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <!--<div class="col-md-6" style="align-content: flex-end;">-->
                            <!--    <div id="dateWrapper">-->
                            <!--        <label for="date" class="custom-label"> </label>-->
                            <!--        <input type="date" name="date" id="dateInput" class="form-control custom-form-control">-->
                            <!--    </div>-->

                            <!--    <div id="monthBadge" class="d-none">-->
                            <!--        <label for="date" class="custom-label"> </label>-->
                            <!--        <span class="badge bg-dark text-white p-2">-->
                            <!--            <span id="monthText">2025-01</span>-->
                            <!--            <span id="closeMonth" style="cursor:pointer;margin-left:6px;">✕</span>-->
                            <!--        </span>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-md-6" style="align-content:flex-end;">
                                <label class="custom-label"></label>

                                <div id="badgeDateArea" class="badge bg-dark" style="position:relative;display:flex;align-items:center;gap:8px;">

                                    <button type="button" id="prevDateBtn" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">‹</button>

                                    <div id="badgeTrigger" style="position:relative;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
                                        <span id="monthText">07 Apr 2026</span>
                                        <input type="date" name="date" id="dateInput" style="position:absolute;inset:0;opacity:0;width:100%;height:100%;border:0;">
                                    </div>
                                    <button type="button" id="nextDateBtn" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">
                                        ›
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check mb-2 mt-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Active Power" checked>
                                    <label class="form-check-label label-radio" for="active_power">
                                        Active Power
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9" style="padding:18px;">
                    <h4 id="chartTitle" style="font-weight: 600;font-size: 24px;color:#F8FAFC;text-align:center;">Active Power</h4>
                    <div>
                        <canvas id="graph" style="width:100%; height:350px"></canvas>
                    </div>
                    <div class="mt-3 d-flex justify-content-center align-items-center flex-wrap"
                        style="font-size: 12px; color: #858585; gap:10px;">
                        <div id="assetConditionLegend" class="custom-legend"></div>
                    </div>
                </div>


            </div>

        </div>
    </div>
    <div class="col-md-12  mb-5">
        <div class="card" style="border-radius:5px;background:#151418;padding:0">
            <div class="row">

                <!-- FILTER -->
                <div class="col-md-3" style="border-right:1px solid #FFFFFF1A;overflow-y:auto">
                    <div class="card" style="min-height:400px;padding:18px 14px">
                        <h5 style="color:#F8FAFC;font-weight: 500;font-size:14px;">Asset Performance</h5>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="custom-label">Select an Option</label>
                                <div class="dropdown">
                                    <button class="btn-filter" id="btnPeriodPerformance"
                                        data-bs-toggle="dropdown" aria-expanded="true" style="color: #858585;border: 1px solid #FFFFFF1A;background: #16171B;font-size: 10px;padding: 7px 10px;border-radius: 6px;height: 32px;display: flex;align-items: center;gap: 4px;">
                                        <span id="periodTextPerformance">Daily</span><img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/bible/icon-filter.svg">
                                    </button>
                                    <ul class="dropdown-menu p-2" style="background-color: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px);" data-popper-placement="bottom-start">
                                        <li><a class="dropdown-item period-option-performance" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;"
                                                data-value="daily">Daily</a></li>
                                        <li><a class="dropdown-item period-option-performance" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;"
                                                data-value="monthly">Monthly</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!--<div class="col-md-6" style="align-content: flex-end;">-->
                            <!--    <div id="dateWrapperPerformance">-->
                            <!--        <input type="date" id="dateInputPerformance"-->
                            <!--            class="form-control custom-form-control">-->
                            <!--    </div>-->

                            <!--    <div id="monthBadgePerformance" class="d-none">-->
                            <!--        <span class="badge bg-dark p-2">-->
                            <!--            <span id="monthTextPerformance"></span>-->
                            <!--            <span id="closeMonthPerformance"-->
                            <!--                style="cursor:pointer;">✕</span>-->
                            <!--        </span>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-md-6" style="align-content:flex-end;">
                                <label class="custom-label"></label>

                                <div id="badgeDateAreaPerformance" class="badge bg-dark" style="position:relative;display:flex;align-items:center;gap:8px;">

                                    <button type="button" id="prevDateBtnPerformance" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">‹</button>

                                    <div id="badgeTriggerPerformance" style="position:relative;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">

                                        <span id="monthTextPerformance">07 Apr 2026</span>

                                        <input type="date" id="dateInputPerformance" style="position:absolute;inset:0;opacity:0;width:100%;height:100%;border:0;">
                                    </div>

                                    <button type="button" id="nextDateBtnPerformance" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">›</button>
                                </div>
                            </div>

                            <div class="col-md-12">


                                <div class="form-check">
                                    <input class="form-check-input chart-metric-performance"
                                        type="radio"
                                        name="metric_performance"
                                        value="eaf_efor" checked>
                                    <label class="label-radio">EAF & EFOR</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CHART -->
                <div class="col-md-9" style="padding:18px;">
                    <h4 id="chartTitlePerformance"
                        style="font-weight: 600;font-size: 24px;color:#F8FAFC;text-align:center;"></h4>
                    <div>
                        <canvas id="graphPerformance" style="width:100%; height:350px"></canvas>
                    </div>

                    <div class="mt-3 d-flex justify-content-center align-items-center flex-wrap"
                        style="font-size: 12px; color: #858585; gap:10px;">
                        <div id="assetPerformanceLegend" class="custom-legend"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!--<div class="col-md-12  mb-5">-->
    <!--    <div class="card" style="border-radius:5px;background:#151418;padding:0">-->
    <!--        <div class="row">-->

                <!-- FILTER -->
    <!--            <div class="col-md-3" style="border-right:1px solid #FFFFFF1A;overflow-y:auto">-->
    <!--                <div class="card" style="min-height:400px;padding:18px 14px">-->
    <!--                    <h5 style="color:#F8FAFC;font-weight: 500;font-size:14px;">Asset Reliability</h5>-->

    <!--                    <div class="row">-->
    <!--                        <div class="col-md-6">-->
    <!--                            <label class="custom-label">Select an Option</label>-->
    <!--                            <div class="dropdown">-->
    <!--                                <button class="btn-filter" id="btnPeriodReliability"-->
    <!--                                    data-bs-toggle="dropdown" aria-expanded="true" style="color: #858585;border: 1px solid #FFFFFF1A;background: #16171B;font-size: 10px;padding: 7px 10px;border-radius: 6px;height: 32px;display: flex;align-items: center;gap: 4px;">-->
    <!--                                    <span id="periodTextReliability">Daily</span><img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/bible/icon-filter.svg">-->
    <!--                                </button>-->
    <!--                                <ul class="dropdown-menu p-2" style="background-color: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px);" data-popper-placement="bottom-start">-->
    <!--                                    <li><a class="dropdown-item period-option-reliability" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;"-->
    <!--                                            data-value="daily">Daily</a></li>-->
    <!--                                    <li><a class="dropdown-item period-option-reliability" style="font-weight: 400;font-size: 12px;letter-spacing: 1%;color: #929498;"-->
    <!--                                            data-value="monthly">Monthly</a></li>-->
    <!--                                </ul>-->
    <!--                            </div>-->
    <!--                        </div>-->

                            <!--<div class="col-md-6" style="align-content: flex-end;">-->
                            <!--    <div id="dateWrapperReliability">-->
                            <!--        <input type="date" id="dateInputReliability"-->
                            <!--            class="form-control custom-form-control">-->
                            <!--    </div>-->

                            <!--    <div id="monthBadgeReliability" class="d-none">-->
                            <!--        <span class="badge bg-dark p-2">-->
                            <!--            <span id="monthTextReliability"></span>-->
                            <!--            <span id="closeMonthReliability"-->
                            <!--                style="cursor:pointer;">✕</span>-->
                            <!--        </span>-->
                            <!--    </div>-->
                            <!--</div>-->
    <!--                        <div class="col-md-6" style="align-content:flex-end;">-->
    <!--                            <label class="custom-label"></label>-->

    <!--                            <div id="badgeDateAreaReliability" class="badge bg-dark" style="position:relative;display:flex;align-items:center;gap:8px;">-->

    <!--                                <button type="button" id="prevDateBtnReliability" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">‹</button>-->

    <!--                                <div id="badgeTriggerReliability" style="position:relative;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;"> -->
    <!--                                    <span id="monthTextReliability">07 Apr 2026</span>-->
    <!--                                    <input type="date" id="dateInputReliability"style="position:absolute;inset:0;opacity:0;width:100%;height:100%;border:0;">-->
    <!--                                </div>-->

    <!--                                <button type="button" id="nextDateBtnReliability" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">›</button>-->
    <!--                            </div>-->
    <!--                        </div>-->

    <!--                        <div class="col-md-12">-->
    <!--                            <div class="form-check">-->
    <!--                                <input class="form-check-input chart-metric-reliability mb-2 mt-2"-->
    <!--                                    type="radio"-->
    <!--                                    name="metric_reliability"-->
    <!--                                    value="tech_availability"-->
    <!--                                    checked>-->
    <!--                                <label class="label-radio">Tech Availability</label>-->
    <!--                            </div>-->

    <!--                            <div class="form-check">-->
    <!--                                <input class="form-check-input chart-metric-reliability"-->
    <!--                                    type="radio"-->
    <!--                                    name="metric_reliability"-->
    <!--                                    value="reliability">-->
    <!--                                <label class="label-radio">Reliability</label>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->

                <!-- CHART -->
    <!--            <div class="col-md-9" style="padding:18px;">-->
    <!--                <h4 id="chartTitleReliability"-->
    <!--                    style="font-weight: 600;font-size: 24px;color:#F8FAFC;text-align:center;"></h4>-->
    <!--                <div>-->
    <!--                    <canvas id="graphReliability" style="width:100%; height:350px"></canvas>-->
    <!--                </div>-->

    <!--                <div class="mt-3 d-flex justify-content-center align-items-center flex-wrap"-->
    <!--                    style="font-size: 12px; color: #858585; gap:10px;">-->
    <!--                    <div id="assetReliabilityLegend" class="custom-legend"></div>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php echo $this->include('site/system_analysis/asset_tracking/detail_logger/script_asset_condition'); ?>
<?php echo $this->include('site/system_analysis/asset_tracking/detail_logger/script_asset_performance'); ?>
<!-- echo $this->include('site/system_analysis/asset_tracking/detail_logger/script_asset_reliability'); ?>-->