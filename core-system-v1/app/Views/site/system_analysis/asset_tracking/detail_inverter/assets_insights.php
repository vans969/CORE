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
  .dc-legend-item {
    display:flex;
    align-items:center;
    gap:8px;
    padding:6px 4px;
    color:#C6C6C6;
    font-size:12px;
  }
  .dc-legend-item input { transform: translateY(1px); }
  /* =========================
   ONLY FOR ASSET CONDITION LEGEND
   ========================= */
#assetConditionLegend.legend-grid {
  display: grid !important;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 10px 14px;
  width: 100%;
  justify-items: start;
}

#assetConditionLegend.legend-grid .custom-legend-item {
  min-width: 0;
}

#assetConditionLegend.legend-grid .custom-legend-item span {
  white-space: normal;
  word-break: break-word;
  line-height: 1.2;
}

/* opsional biar legend gak "ketiban" canvas */
#assetConditionLegend {
  position: relative;
  z-index: 5;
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
                        <input type="hidden" id="id_device" value="<?= $get_device['id_device'] ?>">
                        <!-- <small>Select a maximum 2 Options</small> -->
                        <!-- DC Legend Selector (hidden by default) -->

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
                                <label for="date" class="custom-label"> </label>

                                <div id="badgeDateArea" class="badge bg-dark" style="position:relative;display:flex;align-items:center;gap:8px;justify-content:flex-start;">
                                    <button type="button" id="prevDateBtn" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">‹</button>
                                   
                                    <div id="badgeTrigger" style="position:relative;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;">
                                        <span id="monthText">07 Apr 2026</span>

                                        <input type="date" name="date" id="dateInput" style="position:absolute;inset:0;opacity:0;pointer-events:none;width:100%;height:100%;border:0;">
                                    </div>

                                    <button type="button" id="nextDateBtn" style="width:28px;height:28px;color:#fff;background:transparent;border:none;">›</button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check mb-2 mt-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Daily" checked>

                                    <label class="form-check-label label-radio" for="dailye">
                                        Cummulative Energy
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Cummulative">

                                    <label class="form-check-label label-radio" for="cummulative">
                                        Daily Energy
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Active Power">
                                    <label class="form-check-label label-radio" for="active_power">
                                        Active Power
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Ac">
                                    <label class="form-check-label label-radio" for="ac">
                                        AC System
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Dc">
                                    <label class="form-check-label label-radio" for="dc">
                                        DC System
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Frequency">
                                    <label class="form-check-label label-radio" for="frequency">
                                        Frequency
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input chart-metric" type="radio" name="metric" value="Temperature">
                                    <label class="form-check-label label-radio" for="tempt">
                                        Temperature
                                    </label>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div>
                        <button class="btn" id="btnExportData" style="background-color:#2C65EB;color:#FFFFFF;font-weight: 500;font-size: 12px;width: 100%;"data-bs-toggle="modal"data-bs-target="#datePickerModal">
                        Export Data
                        </button>
                    </div>
                </div>
                <div class="col-md-9" style="padding:18px;">
                    
                    <h4 id="chartTitle" style="font-weight: 600;font-size: 24px;color:#F8FAFC;text-align:center;">Daily Energy</h4>
                    <div id="dcLegendSelector" class="d-none" style="display:flex;justify-content:flex-end;margin-bottom:10px;">
  <div class="dropdown" style="position:relative;">
    <button id="btnDcLegend" type="button"
      style="color:#858585;border:1px solid #FFFFFF1A;background:#16171B;font-size:10px;padding:7px 10px;border-radius:6px;height:32px;display:flex;align-items:center;gap:6px;">
      Select String
      <span style="opacity:.8">▾</span>
    </button>

    <div id="dcLegendMenu"
      style="display:none; position:absolute; right:0; top:36px; z-index:9999;
             width:220px; padding:10px; background:#161616; border:1px solid #FFFFFF33; border-radius:10px;">
      <div id="dcLegendList" style="max-height:220px; overflow:auto; padding-right:4px;"></div>

      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
        <button type="button" id="btnDcReset"
          style="background:transparent;border:1px solid #FFFFFF33;color:#C6C6C6;padding:6px 10px;border-radius:8px;font-size:11px;">
          Reset
        </button>
        <button type="button" id="btnDcApply"
          style="background:#2C65EB;border:0;color:#fff;padding:6px 12px;border-radius:8px;font-size:11px;">
          Submit
        </button>
      </div>
    </div>
  </div>
</div>
                     <div class="canvas-wrap">
                        <canvas id="graph" style="width:100%; height:350px"></canvas>
                    </div>
                    <div class="mt-3" style="font-size:12px;color:#858585;">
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
                                        value="performance_ratio" checked>
                                    <label class="label-radio">Performance Ratio</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input chart-metric-performance"
                                        type="radio"
                                        name="metric_performance"
                                        value="eaf_efor">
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
<div class="modal fade" id="datePickerModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-white p-3 rounded-3" style="border: 1px solid #FFFFFF33;background-color:#161616;">
            <div>
                <h4 class="m-0" style="font-weight: 600;font-size: 14px;color:#fff">Filter Data</h4>
                <p class="m-0" style="font-weight: 400;font-size: 12px;color:#808692">Fill out this form to filter data</p>
            </div>
            <div class="d-flex justify-content-between gap-3">

                <!-- Start Year -->
                <div class="mt-3" style="width:80%">
                    <label class="form-label font-weight-bold custom-label">Start Date</label>
                    <div class="input-group" style="border:1px solid #DEE6ED1A;height:36px;background:#151418;border-radius:5px;align-content:center;">
                        <input type="text" id="startYearInput" readonly="" value="<?= esc($filter['start_date'] ?? '') ?>" class="form-control custom-form-control white-calendar bg-transparent border-0">
                        <span class="icon">
                            <img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-calender-2.svg" alt="calendar">
                        </span>
                    </div>
                    <div id="startYearContainer" style="padding: 9px; background: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button id="prevYearStart" class="btn btn-sm btn-outline-light border-0">&lt;</button>
                            <h5 id="yearDisplayStart" class="mb-0" style="font-size:16px">2023</h5>
                            <button id="nextYearStart" class="btn btn-sm btn-outline-light border-0">&gt;</button>
                        </div>
                        <div id="yearGridStart" class="d-grid gap-2 mb-3" style="grid-template-columns:repeat(7,1fr);"><button class="btn btn-outline-light border-0 text-white p-0">2020</button><button class="btn btn-outline-light border-0 text-white">2021</button><button class="btn btn-outline-light border-0 text-white">2022</button><button class="btn btn-outline-light border-0 text-white active">2023</button><button class="btn btn-outline-light border-0 text-white">2024</button><button class="btn btn-outline-light border-0 text-white">2025</button><button class="btn btn-outline-light border-0 text-white">2026</button></div>
                    </div>
                </div>

                <!-- End Year -->
                <div class="mt-3" style="width:80%">
                    <label class="form-label font-weight-bold custom-label">End Date</label>
                    <div class="input-group" style="border:1px solid #DEE6ED1A;height:36px;background:#151418;border-radius:5px;align-content:center;">
                        <input type="text" id="endYearInput" readonly="" value="<?= esc($filter['end_date'] ?? '') ?>" class="form-control custom-form-control white-calendar bg-transparent border-0">
                        <span class="icon">
                            <img src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-calender-2.svg" alt="calendar">
                        </span>
                    </div>
                    <div id="endYearContainer" style="padding: 9px; background: rgb(22, 22, 22); border: 1px solid rgba(255, 255, 255, 0.2); display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button id="prevYearEnd" class="btn btn-sm btn-outline-light border-0">&lt;</button>
                            <h5 id="yearDisplayEnd" class="mb-0" style="font-size:16px">2023</h5>
                            <button id="nextYearEnd" class="btn btn-sm btn-outline-light border-0">&gt;</button>
                        </div>
                        <div id="yearGridEnd" class="d-grid gap-2 mb-3" style="grid-template-columns:repeat(7,1fr);"><button class="btn btn-outline-light border-0 text-white">2020</button><button class="btn btn-outline-light border-0 text-white">2021</button><button class="btn btn-outline-light border-0 text-white">2022</button><button class="btn btn-outline-light border-0 text-white active">2023</button><button class="btn btn-outline-light border-0 text-white">2024</button><button class="btn btn-outline-light border-0 text-white">2025</button><button class="btn btn-outline-light border-0 text-white">2026</button></div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-outline-secondary border-0" id="resetYears" style="color:#2C65EB;font-weight:400;font-size:12px;">Reset</button>
                <div>
                    <button class="btn btn-outline-secondary border-0" style="color:#808592;font-weight:400;font-size:12px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="submitYears" class="btn btn-primary border-0" style="background-color:#2C65EB;color:#FFFFFF;font-weight:400;font-size:12px;padding:13px 28px;border-radius:10px;">Submit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<form id="yearFilterForm" method="GET" action="<?= current_url() ?>">
    <input type="hidden" name="start_year" id="formStartYear" value="<?= esc($filter['start_date'] ?? '') ?>">
    <input type="hidden" name="end_year" id="formEndYear" value="<?= esc($filter['end_date'] ?? '') ?>">
</form>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php echo $this->include('site/system_analysis/asset_tracking/detail_inverter/script_asset_condition'); ?>
<?php echo $this->include('site/system_analysis/asset_tracking/detail_inverter/script_asset_performance'); ?>
<!-- echo $this->include('site/system_analysis/asset_tracking/detail_inverter/script_asset_reliability'); ?>-->