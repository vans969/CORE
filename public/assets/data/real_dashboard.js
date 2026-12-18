let plantStatusChart = null;

// ====== TOOLTIP DATA (GLOBAL) ======
let plantTooltipDetails = {
  counts: { normal: 0, abnormal: 0, offline: 0, total: 0 },
  initials: { normal: [], abnormal: [], offline: [] },
};

function padRight(text, targetLen = 18) {
  const s = String(text);
  return s + "\u00A0".repeat(Math.max(1, targetLen - s.length));
}

function isSingleFull(data) {
  const total = data.reduce((a, b) => a + b, 0);
  const nonZero = data.filter((v) => v > 0).length;
  return total === 100 && nonZero === 1;
}

function getOrCreateTooltipEl(chart) {
  let el = chart.canvas.parentNode.querySelector(".plant-tooltip");
  if (!el) {
    el = document.createElement("div");
    el.className = "plant-tooltip";
    el.style.position = "absolute";
    el.style.pointerEvents = "none";
    el.style.opacity = 0;
    el.style.transition = "opacity .12s ease";
    el.style.zIndex = 9999;
    chart.canvas.parentNode.style.position = "relative";
    chart.canvas.parentNode.appendChild(el);
  }
  return el;
}

function externalTooltipHandler(context) {
  const { chart, tooltip } = context;
  const tooltipEl = getOrCreateTooltipEl(chart);

  // Hide
  if (tooltip.opacity === 0) {
    tooltipEl.style.opacity = 0;
    return;
  }

  // Data (dari SSE yang sudah kamu isi)
  const c = plantTooltipDetails.counts;
  const lists = plantTooltipDetails.initials;

  const row = (color, label, count, items) => {
    const itemsHtml = (items && items.length)
      ? items.map(x => `<div style="margin-left:20px; margin-top:6px; font-size:10px; color:#BFBFBF;">${x}</div>`).join("")
      : `<div style="margin-left:20px; margin-top:6px; font-size:10px; color:#BFBFBF;">-</div>`;

    return `
      <div style="margin-top:14px;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:20px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <span style="width:10px; height:10px; border-radius:2px; background:${color}; display:inline-block;"></span>
            <span style="font-size:12px; color:#FFFFFF; font-weight:500;">${label}</span>
          </div>
          <span style="font-size:12px; color:#FFFFFF; font-weight:500;">${count}</span>
        </div>
        ${itemsHtml}
      </div>
    `;
  };

  // Build HTML (1 tooltip saja)
  tooltipEl.innerHTML = `
    <div style="
      background:#1E201E;
      border:1px solid #FFFFFF33;
      border-radius:6px;
      padding:18px;
      min-width:260px;
      box-shadow:0 8px 24px rgba(0,0,0,0.45);
    ">
      <div style="font-size:12px; font-weight:600; color:#FFFFFF; margin-bottom:10px;">
        Total Plant
      </div>

      ${row("#009970", "Normal Plant", c.normal, lists.normal)}
      ${row("#E8171F", "Abnormal Plant", c.abnormal, lists.abnormal)}
      ${row("#BDBDBD", "Offline Plant", c.offline, lists.offline)}
    </div>
  `;

  
const canvasRect = chart.canvas.getBoundingClientRect();
const parentRect = chart.canvas.parentNode.getBoundingClientRect();

tooltipEl.style.left =
  canvasRect.left - parentRect.left + canvasRect.width / 2 + "px";

tooltipEl.style.top =
  canvasRect.top - parentRect.top + canvasRect.height / 2 + "px";

tooltipEl.style.transform = "translate(-50%, -50%)";
tooltipEl.style.opacity = 1;
}

function initPlantStatusChart() {
  const canvas = document.getElementById("PlanstatusChart");
  if (!canvas) return;

  const ctx = canvas.getContext("2d");

  plantStatusChart = new Chart(ctx, {
    type: "doughnut",
    data: {
      labels: ["Normal Plant", "Abnormal Plant", "Offline Plant"],
      datasets: [
        {
          data: [0, 0, 0],
          backgroundColor: ["#009970", "#E8171F", "#BDBDBD"],
          borderWidth: 0,
          borderRadius: 2,
          spacing: 2,
        },
      ],
    },
    options: {
      cutout: "60%",
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "nearest", intersect: true }, // hover segmen mana pun -> tooltip tetap 1

      plugins: {
        legend: { display: false },

        tooltip: {
          enabled: false,              
          external: externalTooltipHandler,
        },
      },
    },
  });
}

function renderCompare(compareEl, cmp) {
  if (!compareEl || !cmp) return;

  if (cmp.status === "neutral" || cmp.previous_value === 0) {
    compareEl.style.display = "none";
    return;
  }

  const isUp = cmp.status === "up";
  const color = isUp ? "#33FFC9" : "#D90000";
  const icon = isUp ? "ic-up-delivery-green.svg" : "ic-down-delivery.svg";

  compareEl.innerHTML = `
    <span style="
      font-size:12px;
      font-weight:400;
      letter-spacing: 5%;
      color:${color};
      display:inline-flex;
      align-items:center;
      gap:4px;
    ">
      <img src="/public/icon/dashboard/${icon}" width="12" height="12">
      <span>${isUp ? "+" : "-"}${cmp.percent}% vs ${cmp.label}</span>
    </span>
  `;
  compareEl.style.display = "flex";
}

document.addEventListener("DOMContentLoaded", function () {
  const is_sesna = document.getElementById("is_sesna")?.value;
  const filterDate = document.getElementById("filter_date")?.value;
  const id_project = document.getElementById("filter_project")?.value;
  const startMonth = document.getElementById("startMonthValue")?.value || "";
  const endMonth   = document.getElementById("endMonthValue")?.value || "";

  initPlantStatusChart();

  const todayStr = new Date().toISOString().slice(0, 10);
  const lockTodayCard = filterDate && filterDate !== todayStr;

  const noteEl = document.getElementById("unaffected_note");
  if (noteEl) noteEl.style.display = lockTodayCard ? "block" : "none";

  const todayValueEl = document.getElementById("today_delivered_value");
  const compareEl = document.getElementById("compare_delivery");

  // SSE 1: ikut filter (chart, PR, status)
  let overviewUrl =
    `https://core.solar-archipelago.id/Sse/overviewDashboard/${is_sesna}?date=${filterDate}&id_project=${id_project}`;
  
   if (startMonth && endMonth) {
        overviewUrl += `&start_month=${encodeURIComponent(startMonth)}&end_month=${encodeURIComponent(endMonth)}`;
    }
    
    const overview = new EventSource(overviewUrl);



  overview.onmessage = function (event) {
    const res = JSON.parse(event.data);

    let total_normal = 0;
    let total_abnormal = 0;
    let total_offline = 0;

    // reset tooltip list
    plantTooltipDetails.initials.normal = [];
    plantTooltipDetails.initials.abnormal = [];
    plantTooltipDetails.initials.offline = [];

    res.projects.forEach((p) => {
      const is_online = Number(p.is_online);
      const td = Number(p.today_delivered || 0);
      const initial = (p.initial || "").toString().trim();

      if (is_online === 1 && td > 0) {
        total_normal++;
        if (initial) plantTooltipDetails.initials.normal.push(initial);
      } else if (is_online === 1 && td === 0) {
        total_abnormal++;
        if (initial) plantTooltipDetails.initials.abnormal.push(initial);
      } else {
        total_offline++;
        if (initial) plantTooltipDetails.initials.offline.push(initial);
      }
    });

    // simpan counts untuk tooltip
    plantTooltipDetails.counts.normal = total_normal;
    plantTooltipDetails.counts.abnormal = total_abnormal;
    plantTooltipDetails.counts.offline = total_offline;
    plantTooltipDetails.counts.total =
      total_normal + total_abnormal + total_offline;

    // const prEl = document.getElementById("pr_value");
    // if (prEl) {
    //   prEl.innerText = Number(res.avg_pr).toLocaleString("id-ID", {
    //     minimumFractionDigits: 2,
    //     maximumFractionDigits: 2
    //   }) + " %";
    // }

    const total_cluster = total_normal + total_abnormal + total_offline || 1;
    const normal_pct = Math.round((total_normal / total_cluster) * 100);
    const abnormal_pct = Math.round((total_abnormal / total_cluster) * 100);
    const offline_pct = Math.round((total_offline / total_cluster) * 100);

    if (plantStatusChart) {
      const chartData = [normal_pct, abnormal_pct, offline_pct];
      const singleFull = isSingleFull(chartData);

      plantStatusChart.data.datasets[0].data = chartData;
      plantStatusChart.data.datasets[0].spacing = singleFull ? 0 : 2;
      plantStatusChart.data.datasets[0].borderRadius = singleFull ? 0 : 2;
      plantStatusChart.update();
    }

    const elTotalCluster = document.getElementById("total_cluster");
    if (elTotalCluster) elTotalCluster.innerText = total_cluster + " Plant";

    const elNormal = document.getElementById("total_normal");
    if (elNormal) elNormal.innerText = total_normal + " Plant";

    const elAbnormal = document.getElementById("total_abnormal");
    if (elAbnormal) elAbnormal.innerText = total_abnormal + " Plant";

    const elOffline = document.getElementById("total_offline");
    if (elOffline) elOffline.innerText = total_offline + " Plant";
  };

//   overview.onerror = (err) => console.error("SSE error (filter)", err);
    overview.onerror = function () {
        console.warn("SSE filter disconnected");
    };

  // SSE 2: selalu hari ini (today_delivered + compare vs yesterday)
  const overviewToday = new EventSource(
    `https://core.solar-archipelago.id/Sse/overviewDashboard/${is_sesna}?date=${todayStr}&id_project=${id_project}`,
  );

  overviewToday.onmessage = function (event) {
    const res = JSON.parse(event.data);

    let today_total = 0;
    res.projects.forEach((p) => {
      today_total += Number(p.today_delivered || 0);
    });

    if (todayValueEl) {
      todayValueEl.innerText = today_total.toLocaleString("id-ID", {
        maximumFractionDigits: 2,
      });
    }

    renderCompare(compareEl, res.compare);
  };

  overviewToday.onerror = (err) => console.error("SSE error (today)", err);
});
