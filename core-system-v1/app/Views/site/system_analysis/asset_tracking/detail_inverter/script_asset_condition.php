<script>
/**
 * ✅ EDIT AMAN: hanya nambah fitur "garis kelihatan walau nilainya sama"
 * TANPA ngerusak controller lain:
 * - default: TIDAK aktif
 * - aktif kalau response server kirim:  res.meta.visual_offset === true
 *
 * Cara pakai:
 *   di controller acInverter() (atau metric tertentu) tambahin:
 *     'meta' => ['visual_offset' => true]
 */
 function indoNumberSmart(value) {
  if (value === null || value === undefined || value === '') return '0';

  const num = Number(value);
  if (isNaN(num)) return '0';

  const isInteger = Number.isInteger(num);

  return num.toLocaleString('id-ID', {
    minimumFractionDigits: isInteger ? 0 : 2,
    maximumFractionDigits: 2
  });
}

const ctx = document.getElementById('graph');

/* =========================
 *  PLUGIN UNIT LABEL (punyamu, tetap)
 * ========================= */
const unitAxisLabelPlugin = {
  id: 'unitAxisLabelPlugin',
  afterDraw(chart) {
    const { ctx, scales: { y, y1 }, options } = chart;
    const unit = options.unitLabel;
    if (!unit) return;

    ctx.save();
    ctx.font = '12px Poppins';
    ctx.fillStyle = '#BFBFBF';
    ctx.textBaseline = 'bottom';

    // CASE 1: STRING → y saja
    if (typeof unit === 'string' && y) {
      ctx.textAlign = 'left';
      ctx.fillText(unit, y.left, y.top - 10);
    }

    // CASE 2: OBJECT → y & y1
    if (typeof unit === 'object') {
      if (unit.y && y) {
        ctx.textAlign = 'left';
        ctx.fillText(unit.y, y.left, y.top - 10);
      }
      if (unit.y1 && y1) {
        ctx.textAlign = 'right';
        ctx.fillText(unit.y1, y1.right, y1.top - 10);
      }
    }

    ctx.restore();
  }
};

/* =========================
 *  VISUAL OFFSET HELPERS
 *  (dibuat aman: cuma jalan kalau res.meta.visual_offset === true)
 * ========================= */
function applyVisualOffset(arr, offset) {
  return (arr || []).map(v => (v === null || v === undefined) ? v : (Number(v) + offset));
}

// offset kecil supaya 3 garis beda tipis tapi TOOLTIP tetap pakai nilai asli
function getOffsetByLabel(label, yAxisID) {
  const s = String(label || '').toLowerCase();

  // current (A) → kecil banget
  if (yAxisID === 'y1') {
    if (s.includes('current b')) return 0.05;
    if (s.includes('current c')) return 0.10;
    return 0;
  }

  // voltage (V) → sedikit lebih besar
  if (yAxisID === 'y') {
    if (s.includes('voltage b')) return 0.20;
    if (s.includes('voltage c')) return 0.40;
    return 0;
  }

  return 0;
}

/* =========================
 *  CHART INIT (punyamu, tetap)
 * ========================= */
const myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: [],
    datasets: [],
    times: [] // custom property utk tooltip
  },
  plugins: [unitAxisLabelPlugin],
  options: {
    unitLabel: null,
    responsive: true,
    maintainAspectRatio: false,
    layout: {
      padding: { top: 25 } // punyamu
    },
    interaction: {
        mode: 'index',
        intersect: false
    },
    plugins: {
      legend: { display: false },
      tooltip: {
        enabled: false,
        external: function(context) {
          const chart = context.chart;
          const tooltip = context.tooltip;

          let tooltipEl = document.getElementById('custom-tooltip');

          if (!tooltipEl) {
            tooltipEl = document.createElement('div');
            tooltipEl.id = 'custom-tooltip';
            tooltipEl.style.position = 'absolute';
            tooltipEl.style.background = '#1E201E';
            tooltipEl.style.border = '1px solid #FFFFFF33';
            tooltipEl.style.borderRadius = '8px';
            tooltipEl.style.padding = '10px';
            tooltipEl.style.color = '#fff';
            tooltipEl.style.fontSize = '12px';
            tooltipEl.style.pointerEvents = 'none';
            tooltipEl.style.transition = 'all .1s ease';
            tooltipEl.style.opacity = '1';
            tooltipEl.style.zIndex = '9999';
            document.body.appendChild(tooltipEl);
          }

          if (tooltip.opacity === 0) {
            tooltipEl.style.opacity = 0;
            return;
          }

          if (tooltip.dataPoints) {
            const index = tooltip.dataPoints[0].dataIndex;
const times = chart.data.times?.[index] ?? '';
let html = `<div style="font-weight:600;margin-bottom:6px">${times}</div>`;

if (isAcDcMetric()) {
  // ✅ AC/DC: tampilkan semua dataset pada jam itu
  chart.data.datasets.forEach((ds, dsIndex) => {
     if (!chart.isDatasetVisible(dsIndex)) return;
    // ambil nilai raw biar offset visual gak ngaruh tooltip
    const rawArr = ds.rawData ?? ds.data ?? [];
    const rawVal = rawArr[index];

    // OPTIONAL: kalau kamu mau hanya yang visible saja, aktifkan ini:
    // if (!chart.isDatasetVisible(dsIndex)) return;

    html += `
      <div style="display:flex;align-items:center;gap:6px">
      <span style="
          width:10px;height:10px;border-radius:50%;
          background:${ds.borderColor || ds.backgroundColor};
        "></span>
        <span>${ds.label} : ${rawVal == null ? 'No Data' : indoNumber(rawVal)}</span>
      </div>
    `;
  });
} else {
  // ✅ selain AC/DC: behavior lama (yang ke-hover saja)
  tooltip.dataPoints.forEach(dp => {
    const ds = chart.data.datasets[dp.datasetIndex];
    const rawVal = (ds.rawData && ds.rawData[index] !== undefined) ? ds.rawData[index] : dp.raw;

    html += `
      <div style="display:flex;align-items:center;gap:6px">
        <span style="
          width:10px;height:10px;border-radius:50%;
          background:${ds.borderColor || ds.backgroundColor};
        "></span>
        <span>${ds.label} : ${rawVal == 0 ? 'No Data' : indoNumber(rawVal)}</span>
      </div>
    `;
  });
}


            tooltipEl.innerHTML = html;
          }

        //   const { left, top } = chart.canvas.getBoundingClientRect();
        //   tooltipEl.style.left = left + window.scrollX + tooltip.caretX + 'px';
        //   tooltipEl.style.top = top + window.scrollY + tooltip.caretY + 'px';
            const canvasRect = chart.canvas.getBoundingClientRect();
            tooltipEl.style.opacity = 1;
    
    
            // posisi awal tooltip
            let tooltipLeft = canvasRect.left + window.scrollX + tooltip.caretX + 12;
            let tooltipTop  = canvasRect.top + window.scrollY + tooltip.caretY;
            
            // ukuran tooltip
            const tooltipWidth  = tooltipEl.offsetWidth;
            const tooltipHeight = tooltipEl.offsetHeight;
            
            // batas kanan layar
            const maxLeft = window.scrollX + window.innerWidth - tooltipWidth - 12;
            
            // kalau kepotong kanan, pindahkan ke kiri titik
            if (tooltipLeft > maxLeft) {
              tooltipLeft = canvasRect.left + window.scrollX + tooltip.caretX - tooltipWidth - 12;
            }
            
            // batas kiri
            if (tooltipLeft < window.scrollX + 8) {
              tooltipLeft = window.scrollX + 8;
            }
            
            // batas atas
            if (tooltipTop < window.scrollY + 8) {
              tooltipTop = window.scrollY + 8;
            }
            
            tooltipEl.style.left = tooltipLeft + 'px';
            tooltipEl.style.top  = tooltipTop + 'px';
        }
      }
    },
    scales: {
      x: { grid: { color: '#ffffff1a' }, ticks: { color: '#fff' } },
      y: {
        beginAtZero: true,
        grid: { color: '#ffffff1a' },
        ticks: { color: '#fff', autoSkip: false, maxRotation: 0, minRotation: 0,callback: function(value) {return indoNumberSmart(value);} }
      },
      y1: {
        type: 'linear',
        position: 'right',
        beginAtZero: true,
        grid: { color: '#ffffff1a', drawOnChartArea: false },
        ticks: { color: '#fff',callback: function(value) {return indoNumberSmart(value);} }
      }
    }
  }
});
</script>

<script>
const periodText1 = document.getElementById('periodText');
const dateInput1  = document.getElementById('dateInput');

// trigger saat radio berubah
document.querySelectorAll('.chart-metric').forEach(radio => {
  radio.addEventListener('change', fetchChartData);
});

// ✅ BUG FIX kecil (punyamu ada salah var): pakai dateInput1, bukan dateInput
dateInput1.addEventListener('change', fetchChartData);

// trigger saat period diganti
document.querySelectorAll('.period-option').forEach(item => {
  item.addEventListener('click', () => setTimeout(fetchChartData, 50));
});

let __lastMetric = null;

function isAcDcMetric() {
  const m = String(__lastMetric || '').toLowerCase();
  return m === 'ac' || m === 'dc';
}

function fetchChartData() {
  const metric = document.querySelector('.chart-metric:checked')?.value;
  if (!metric) return;

  __lastMetric = metric; // ✅ simpan

  const period = periodText1.textContent.toLowerCase();
  const snInverter = document.getElementById('sn_inverter')?.value;
  const url_akses = document.getElementById('url_akses')?.value;

  const payload = { metric, period,
    date:  period === 'daily' ? dateInput1.value : null,
    month: period === 'monthly' ? dateInput1.value : null,
    sn: snInverter,
    url_akses:url_akses
  };

  fetch('<?= base_url('site/analysis/chartAssetCondition') ?>', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(updateChart)
  .catch(err => console.error(err));
}

function updateChart(res) {
  myChart.config.type = res.type;
  myChart.data.labels = res.labels;
  myChart.data.times  = res.times;

  // unit label
  if (typeof res.unit_label === 'string') {
    myChart.options.unitLabel = { y: res.unit_label };
  } else if (typeof res.unit_label === 'object' && res.unit_label !== null) {
    myChart.options.unitLabel = res.unit_label;
  } else {
    myChart.options.unitLabel = null;
  }

  myChart.options.scales.x.stacked = !!res.stacked;
  myChart.options.scales.y.stacked = !!res.stacked;

  // y1 show/hide
  myChart.options.scales.y1.display = !!res.use_y1;
  
  const currentMetric = String(__lastMetric || '').toLowerCase();

if (currentMetric === 'frequency') {
  myChart.options.scales.y.beginAtZero = false;
  myChart.options.scales.y.min = 40; // atau 45
  myChart.options.scales.y.max = 60;
} else {
  myChart.options.scales.y.beginAtZero = true;
  delete myChart.options.scales.y.min;
  delete myChart.options.scales.y.max;
}
  
  myChart._legendVisibleOnly = !!res?.meta?.dc_selector;

  // visual offset
  const enableVisualOffset = !!res.meta?.visual_offset;

  myChart.data.datasets = (res.datasets || []).map(ds => {
    const yAxisID = ds.yAxisID || 'y';
    const rawData = ds.data;

    let displayData = rawData;
    if (enableVisualOffset) {
      const off = getOffsetByLabel(ds.label, yAxisID);
      if (off !== 0) displayData = applyVisualOffset(rawData, off);
    }

    const isAcDc = isAcDcMetric();

// deteksi line yang lebih aman (kadang res.chart_type tidak "line")
const isLine =
  (String(ds.type || '').toLowerCase() === 'line') ||
  (String(res.chart_type || '').toLowerCase() === 'line') ||
  (String(res.type || '').toLowerCase() === 'line');

return {
  // kalau backend pakai mixed chart, jaga-jaga tetap bawa type
  ...(ds.type ? { type: ds.type } : {}),

  label: ds.label,
  data: displayData,
  rawData: rawData,

  pv_key: ds.pv_key,

  backgroundColor: ds.color,
  borderColor: ds.color,
  stack: ds.stack ?? undefined,
  yAxisID: yAxisID,

  // ===== LINE SETTING =====
  fill: isLine ? false : true,
  tension: isLine ? 0.35 : 0,

  // ✅ INI KUNCINYA: matikan titik khusus AC/DC
  // taruh DI LUAR kondisi res.chart_type supaya pasti kepakai
  ...(isLine && {
    pointRadius: isAcDc ? 0 : 1,
    pointHoverRadius: isAcDc ? 0 : 3,

    // optional: biar tooltip tetap gampang meski titik hilang
    pointHitRadius: isAcDc ? 10 : 6,

    pointBackgroundColor: '#fff',
    pointBorderColor: '#fff',

    borderWidth: 2,
    spanGaps: false,
  }),
};
  });

  myChart.update();

  document.getElementById('chartTitle').innerText = res.title;
  createAssetConditionLegend(myChart);

  // ✅ selector PV
  initDcLegendSelector(myChart, res);
 
}
function createAssetConditionLegend(chart) {
  const container = document.getElementById("assetConditionLegend");
  if (!container) return;
  container.innerHTML = "";

//   const visibleOnly = !!chart._legendVisibleOnly;

  // hitung visible untuk rule grid (>4)
  let visibleCount = 0;
  chart.data.datasets.forEach((_, i) => {
    if (chart.isDatasetVisible(i)) visibleCount++;
  });

  chart.data.datasets.forEach((ds, i) => {
    const isVisible = chart.isDatasetVisible(i);

    // ✅ kalau mode visibleOnly aktif (dc selector), skip yang hidden
    // if (visibleOnly && !isVisible) return;

    const item = document.createElement("div");
    item.className = "custom-legend-item d-flex align-items-center me-3";
    item.style.cursor = "pointer";
    // kalau visibleOnly: gak perlu opacity 0.5 karena hidden memang gak dirender
    // if (!visibleOnly) item.style.opacity = isVisible ? "1" : "0.5";
    item.style.opacity = isVisible ? "1" : "0.5";

    item.innerHTML = `
      <div class="custom-legend-color me-2"
           style="width:12px;height:12px;border-radius:50%;background-color:${ds.backgroundColor}">
      </div>
      <span style="color:#BFBFBF;font-size:12px;">${ds.label}</span>
    `;

    

    item.onclick = () => {
      chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
      chart.update();
      createAssetConditionLegend(chart); // refresh
    };

    container.appendChild(item);
  });

  // ✅ grid hanya kalau yang visible > 4
//   container.classList.toggle("legend-grid", visibleCount > 4);
const isDcMode = !!chart._legendVisibleOnly;

// hitung total dataset (bukan visible)
const totalCount = chart.data.datasets.length;

// rule:
// - kalau DC → pakai total dataset
// - selain DC → pakai visibleCount (existing behavior)
const useGrid = isDcMode
  ? totalCount > 4
  : visibleCount > 4;

container.classList.toggle("legend-grid", useGrid);
}
</script>

<!--<script>-->
<!--const periodText = document.getElementById('periodText');-->
<!--const dateInput = document.getElementById('dateInput');-->
<!--const dateWrapper = document.getElementById('dateWrapper');-->
<!--const monthBadge = document.getElementById('monthBadge');-->
<!--const monthText = document.getElementById('monthText');-->
<!--const closeMonth = document.getElementById('closeMonth');-->

<!--document.querySelectorAll('.period-option').forEach(item => {-->
<!--  item.addEventListener('click', function() {-->
<!--    const value = this.dataset.value;-->
<!--    periodText.textContent = value === 'daily' ? 'Daily' : 'Monthly';-->

<!--    monthBadge.classList.add('d-none');-->
<!--    dateWrapper.classList.remove('d-none');-->
<!--    dateInput.value = '';-->

<!--    dateInput.type = (value === 'daily') ? 'date' : 'month';-->
<!--  });-->
<!--});-->

<!--dateInput.addEventListener('change', function() {-->
<!--  if (!this.value) return;-->

<!--  let text = this.value;-->
<!--  if (this.type === 'date') {-->
<!--    const d = new Date(this.value);-->
<!--    text = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });-->
<!--  }-->

<!--  monthText.textContent = text;-->
<!--  dateWrapper.classList.add('d-none');-->
<!--  monthBadge.classList.remove('d-none');-->
<!--});-->

<!--closeMonth.addEventListener('click', function() {-->
<!--  monthBadge.classList.add('d-none');-->
<!--  dateWrapper.classList.remove('d-none');-->
<!--  dateInput.value = '';-->
<!--});-->

<!--document.addEventListener('DOMContentLoaded', () => {-->
<!--  periodText.textContent = 'Daily';-->
<!--  dateInput.type = 'date';-->

<!--  const today = new Date();-->
<!--  const yyyy = today.getFullYear();-->
<!--  const mm = String(today.getMonth() + 1).padStart(2, '0');-->
<!--  const dd = String(today.getDate()).padStart(2, '0');-->
<!--  dateInput.value = `${yyyy}-${mm}-${dd}`;-->

<!--  monthText.textContent = today.toLocaleDateString('id-ID', {-->
<!--    day: '2-digit', month: 'short', year: 'numeric'-->
<!--  });-->

<!--  dateWrapper.classList.add('d-none');-->
<!--  monthBadge.classList.remove('d-none');-->

<!--  const defaultRadio = document.querySelector('.chart-metric[value="daily_energy"]');-->
<!--  if (defaultRadio) defaultRadio.checked = true;-->

<!--  fetchChartData();-->
<!--});-->

<!--function indoNumber(value, decimal = 2) {-->
<!--  if (value === null || value === undefined) return '-';-->
<!--  return Number(value).toLocaleString('id-ID', {-->
<!--    minimumFractionDigits: decimal,-->
<!--    maximumFractionDigits: decimal-->
<!--  });-->
<!--}-->
<!--</script>-->
<script>
const periodText = document.getElementById('periodText');
const dateInput = document.getElementById('dateInput');
const monthText = document.getElementById('monthText');
const badgeTrigger = document.getElementById('badgeTrigger');
const prevDateBtn = document.getElementById('prevDateBtn');
const nextDateBtn = document.getElementById('nextDateBtn');

function formatBadgeText(value, type) {
    if (!value) return '';

    if (type === 'month') {
        const [year, month] = value.split('-');
        const d = new Date(Number(year), Number(month) - 1, 1);
        return d.toLocaleDateString('id-ID', {
            month: 'short',
            year: 'numeric'
        });
    }

    const d = new Date(value + 'T00:00:00');
    return d.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function refreshBadgeText() {
    monthText.textContent = formatBadgeText(dateInput.value, dateInput.type);
}

function openDatePicker() {
    if (typeof dateInput.showPicker === 'function') {
        dateInput.showPicker();
    } else {
        dateInput.focus();
        dateInput.click();
    }
}

function shiftDate(step) {
    if (!dateInput.value) return;

    if (dateInput.type === 'month') {
        const [year, month] = dateInput.value.split('-').map(Number);
        const d = new Date(year, month - 1 + step, 1);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');

        dateInput.value = `${yyyy}-${mm}`;
    } else {
        const d = new Date(dateInput.value + 'T00:00:00');
        d.setDate(d.getDate() + step);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        dateInput.value = `${yyyy}-${mm}-${dd}`;
    }

    refreshBadgeText();
    fetchChartData();
}

document.querySelectorAll('.period-option').forEach(item => {
    item.addEventListener('click', function() {
        const value = this.dataset.value;
        periodText.textContent = value === 'daily' ? 'Daily' : 'Monthly';

        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');

        dateInput.type = value === 'daily' ? 'date' : 'month';
        dateInput.value = value === 'daily'
            ? `${yyyy}-${mm}-${dd}`
            : `${yyyy}-${mm}`;

        refreshBadgeText();
        fetchChartData();
    });
});

badgeTrigger.addEventListener('click', function() {
    openDatePicker();
});

dateInput.addEventListener('change', function() {
    if (!this.value) return;
    refreshBadgeText();
    fetchChartData();
});

prevDateBtn.addEventListener('click', function() {
    shiftDate(-1);
});

nextDateBtn.addEventListener('click', function() {
    shiftDate(1);
});

document.addEventListener('DOMContentLoaded', () => {
    periodText.textContent = 'Daily';
    dateInput.type = 'date';

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');

    dateInput.value = `${yyyy}-${mm}-${dd}`;
    refreshBadgeText();

    fetchChartData();
});
function indoNumber(value, decimal = 2) {
  if (value === null || value === undefined) return 0;
  return Number(value).toLocaleString('id-ID', {
    minimumFractionDigits: decimal,
    maximumFractionDigits: decimal
    });
}
</script>
<script>
  // ===== DC LEGEND SELECTOR ADD-ON (PV MODE) =====
  const dcSelectorWrap = document.getElementById('dcLegendSelector');
  const btnDcLegend    = document.getElementById('btnDcLegend');
  const dcLegendMenu   = document.getElementById('dcLegendMenu');
  const dcLegendList   = document.getElementById('dcLegendList');
  const btnDcApply     = document.getElementById('btnDcApply');
  const btnDcReset     = document.getElementById('btnDcReset');

  btnDcLegend?.addEventListener('click', () => {
    if (!dcLegendMenu) return;
    dcLegendMenu.style.display =
      (dcLegendMenu.style.display === 'none' || !dcLegendMenu.style.display) ? 'block' : 'none';
  });

  document.addEventListener('click', (e) => {
    if (!dcLegendMenu || !btnDcLegend) return;
    const isInside = dcLegendMenu.contains(e.target) || btnDcLegend.contains(e.target);
    if (!isInside) dcLegendMenu.style.display = 'none';
  });

  function shouldShowDcSelector(res) {
    return res?.meta?.dc_selector === true;
  }

  function getPvKeyFromDataset(ds) {
  const direct = ds?.pv_key;
  if (direct) return String(direct);

  const label = String(ds?.label || '');
  const m = label.match(/(PV|MPPT)[\s\-]*0*(\d+)/i);
  if (!m) return null;
  return `${m[1].toUpperCase()} ${parseInt(m[2], 10)}`;
}

  function sortPv(list) {
    return list.sort((a, b) => {
      const na = parseInt(String(a).match(/\d+/)?.[0] || '0', 10);
      const nb = parseInt(String(b).match(/\d+/)?.[0] || '0', 10);
      return na - nb;
    });
  }

  function initDcLegendSelector(chart, res) {
    if (!dcSelectorWrap || !dcLegendList) return;

    const show = shouldShowDcSelector(res);
    dcSelectorWrap.classList.toggle('d-none', !show);
    if (!show) return;

    let pvList = Array.isArray(res?.meta?.pv_list) ? res.meta.pv_list.slice() : [];

    if (!pvList.length) {
      const set = new Set();
      chart.data.datasets.forEach(ds => {
        const pv = getPvKeyFromDataset(ds);
        if (pv) set.add(pv);
      });
      pvList = Array.from(set);
    }

    pvList = sortPv(pvList);

    dcLegendList.innerHTML = '';
    pvList.forEach(pv => {
      const anyVisible = chart.data.datasets.some((ds, i) => {
        const key = getPvKeyFromDataset(ds);
        return key === pv && chart.isDatasetVisible(i);
      });

      const row = document.createElement('label');
      row.className = 'dc-legend-item';
      row.innerHTML = `
        <input type="checkbox" data-pv="${pv}" ${anyVisible ? 'checked' : ''}>
        <span>${pv}</span>
      `;
      dcLegendList.appendChild(row);
    });

    // ✅ APPLY: PV yang dicentang saja yang tampil (Voltage+Current ikut)
    btnDcApply.onclick = () => {
      const checks = dcLegendList.querySelectorAll('input[type="checkbox"]');
      const selected = new Set();

      checks.forEach(chk => {
        if (chk.checked) selected.add(chk.dataset.pv);
      });

      chart.data.datasets.forEach((ds, i) => {
        const key = getPvKeyFromDataset(ds);
        if (!key) return;
        chart.setDatasetVisibility(i, selected.has(key));
      });

      chart.update();
      createAssetConditionLegend(chart);
      dcLegendMenu.style.display = 'none';
    };

    btnDcReset.onclick = () => {
      const checks = dcLegendList.querySelectorAll('input[type="checkbox"]');
      checks.forEach(chk => chk.checked = true);

      chart.data.datasets.forEach((_, i) => chart.setDatasetVisibility(i, true));
      chart.update();
      createAssetConditionLegend(chart);
    };
  }
</script>
<script>
    let startDatePicker;
    let endDatePicker;
    document.addEventListener("DOMContentLoaded", function () {

    function setupDatePicker(inputId, containerId, displayId, prevBtnId, nextBtnId, gridId) {

        let selectedDate = new Date();

        const input = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        const display = document.getElementById(displayId);
        const prevBtn = document.getElementById(prevBtnId);
        const nextBtn = document.getElementById(nextBtnId);
        const grid = document.getElementById(gridId);

        function updateDisplay() {
            display.textContent = selectedDate.toLocaleDateString("id-ID", {
                month: "long",
                year: "numeric"
            });
        }

        function updateInput(day) {
            const y = selectedDate.getFullYear();
            const m = String(selectedDate.getMonth() + 1).padStart(2, "0");
            const d = String(day).padStart(2, "0");
            input.value = `${y}-${m}-${d}`;
        }

        function daysInMonth(y, m) {
            return new Date(y, m + 1, 0).getDate();
        }

        function generateGrid() {
            grid.innerHTML = "";

            const year = selectedDate.getFullYear();
            const month = selectedDate.getMonth();
            const total = daysInMonth(year, month);

            for (let i = 1; i <= total; i++) {
                const btn = document.createElement("button");
                btn.textContent = i;
                btn.className = "btn btn-outline-light border-0 p-0";
                btn.style.fontSize = "12px";
                btn.onclick = () => {
                    updateInput(i);
                    container.style.display = "none";
                };
                grid.appendChild(btn);
            }
        }

        prevBtn.onclick = () => {
            selectedDate.setMonth(selectedDate.getMonth() - 1);
            updateDisplay();
            generateGrid();
        };

        nextBtn.onclick = () => {
            selectedDate.setMonth(selectedDate.getMonth() + 1);
            updateDisplay();
            generateGrid();
        };

        input.onclick = () => {
            container.style.display = "block";
            updateDisplay();
            generateGrid();
        };

        return {
            getValue: () => input.value,
            reset: () => {
                input.value = "";
                selectedDate = new Date();
                container.style.display = "none";
            }
        };
    }

    // 🔥 INIT PICKER (GLOBAL)
    startDatePicker = setupDatePicker(
        "startYearInput",
        "startYearContainer",
        "yearDisplayStart",
        "prevYearStart",
        "nextYearStart",
        "yearGridStart"
    );

    endDatePicker = setupDatePicker(
        "endYearInput",
        "endYearContainer",
        "yearDisplayEnd",
        "prevYearEnd",
        "nextYearEnd",
        "yearGridEnd"
    );

    document.getElementById("resetYears").onclick = () => {
        startDatePicker.reset();
        endDatePicker.reset();
    };
});
    document.getElementById("submitYears").addEventListener("click", () => {

    if (!startDatePicker || !endDatePicker) {
        alert("Date picker not ready");
        return;
    }

    const start = startDatePicker.getValue();
    const end   = endDatePicker.getValue();

    if (!start || !end) {
        alert("Start date & end date must be filled");
        return;
    }

    const metric = document.querySelector('.chart-metric:checked')?.value;
    const sn = document.getElementById('sn_inverter')?.value;
    const url_akses = document.getElementById('url_akses')?.value;

    const url = new URL("<?= base_url('site/analysis/exportInverter') ?>");

    url.searchParams.set("metric", metric);
    url.searchParams.set("start_date", start);
    url.searchParams.set("end_date", end);
    url.searchParams.set("sn", sn);
    url.searchParams.set("url_akses", url_akses);

    window.location.href = url.toString();
});

</script>