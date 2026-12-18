let plantStatusChart = null;

function isSingleFull(data) {
  const total = data.reduce((a, b) => a + b, 0);
  const nonZero = data.filter(v => v > 0).length;
  return total === 100 && nonZero === 1;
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
          data: [0, 0, 0], // persen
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
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: (ctx) => `${ctx.raw}%`,
          },
        },
      },
    },
  });
}

document.addEventListener("DOMContentLoaded", function () {
  const is_sesna = document.getElementById("is_sesna")?.value;
  const date = document.getElementById("filter_date")?.value;
  const id_project = document.getElementById("filter_project")?.value;

  initPlantStatusChart();

  const overview = new EventSource(
    `https://core.solar-archipelago.id/Sse/overviewDashboard/${is_sesna}?date=${date}&id_project=${id_project}`,
  );

//   overview.onmessage = function (event) {
//     const res = JSON.parse(event.data);

//     let total_normal = 0;
//     let total_abnormal = 0;
//     let total_offline = 0;
//     let today_total = 0;

//     res.projects.forEach((p) => {
//       const is_online = Number(p.is_online);
//       const today_delivered = Number(p.today_delivered || 0);

//       today_total += today_delivered;

//       // === LOGIKA STATUS (SAMA DENGAN TABLE LAMA) ===
//       if (is_online === 1 && today_delivered > 0) {
//         total_normal++;
//       } else if (is_online === 1 && today_delivered === 0) {
//         total_abnormal++;
//       } else {
//         total_offline++;
//       }
//     });

//     // ====== TEXT (TETAP ADA) ======
//     document.getElementById("today_delivered_value").innerText =
//       today_total.toLocaleString("id-ID", { maximumFractionDigits: 2 });

//     document.getElementById("pr_value").innerText =
//       res.avg_pr.toFixed(2) + " %";

//     const total_cluster = total_normal + total_abnormal + total_offline || 1;

//     // ====== PERSENTASE ======
//     const normal_pct = Math.round((total_normal / total_cluster) * 100);
//     const abnormal_pct = Math.round((total_abnormal / total_cluster) * 100);
//     const offline_pct = Math.round((total_offline / total_cluster) * 100);

//     // ====== UPDATE CHART (AMAN) ======
//     if (plantStatusChart) {
//       const chartData = [normal_pct, abnormal_pct, offline_pct];
    
//       const singleFull = isSingleFull(chartData);
    
//       plantStatusChart.data.datasets[0].data = chartData;
//       plantStatusChart.data.datasets[0].spacing = singleFull ? 0 : 2;
//       plantStatusChart.data.datasets[0].borderRadius = singleFull ? 0 : 2;
    
//       plantStatusChart.update();
//     }


//     // ====== UPDATE TEXT JUMLAH ======
//     document.getElementById("total_cluster").innerText =
//       total_cluster + " Plant";
//     document.getElementById("total_normal").innerText = total_normal + " Plant";
//     document.getElementById("total_abnormal").innerText =
//       total_abnormal + " Plant";
//     document.getElementById("total_offline").innerText =
//       total_offline + " Plant";
//   };

overview.onmessage = function (event) {
  const res = JSON.parse(event.data);

  let total_normal = 0;
  let total_abnormal = 0;
  let total_offline = 0;
  let today_total = 0;

  res.projects.forEach((p) => {
    const is_online = Number(p.is_online);
    const today_delivered = Number(p.today_delivered || 0);

    today_total += today_delivered;

    if (is_online === 1 && today_delivered > 0) {
      total_normal++;
    } else if (is_online === 1 && today_delivered === 0) {
      total_abnormal++;
    } else {
      total_offline++;
    }
  });

  // ====== TEXT ======
  document.getElementById("today_delivered_value").innerText =
    today_total.toLocaleString("id-ID", { maximumFractionDigits: 2 });

  document.getElementById("pr_value").innerText =
    res.avg_pr.toFixed(2) + " %";

  // =======================
  // ====== COMPARE ========
  // =======================
  const compareEl = document.getElementById("compare_delivery");

  if (compareEl && res.compare) {
    const cmp = res.compare;

    if (cmp.status === "neutral" || cmp.previous_value === 0) {
      compareEl.style.display = "none";
    } else {
      const isUp = cmp.status === "up";
      const color = isUp ? "#33FFC9" : "#D90000";
      const icon = isUp
        ? "ic-up-delivery-green.svg"
        : "ic-down-delivery.svg";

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
          <img 
            src="/public/icon/dashboard/${icon}" 
            width="12" 
            height="12"
          >
          <span>
            ${isUp ? "+" : "-"}${cmp.percent}% vs ${cmp.label}
          </span>
        </span>
      `;

      compareEl.style.display = "flex";
    }
  }

  // ====== CHART ======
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

  // ====== TOTAL TEXT ======
  document.getElementById("total_cluster").innerText =
    total_cluster + " Plant";
  document.getElementById("total_normal").innerText =
    total_normal + " Plant";
  document.getElementById("total_abnormal").innerText =
    total_abnormal + " Plant";
  document.getElementById("total_offline").innerText =
    total_offline + " Plant";
};


  overview.onerror = (err) => console.error("SSE error", err);
});




