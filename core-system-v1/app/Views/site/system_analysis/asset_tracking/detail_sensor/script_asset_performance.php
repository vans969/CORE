<script>
    const ctxPerformance = document.getElementById('graphPerformance');
    const unitLabelPlugin = {
        id: 'unitLabelPlugin',
        afterDraw(chart) {
            const {
                ctx,
                scales: {
                    y
                },
                options
            } = chart;
            const unit = options.unitLabel;

            if (!unit) return;

            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.textBaseline = 'bottom';
            ctx.textAlign = 'left';

            // 🔥 posisi: tepat di atas scale Y
            ctx.fillText(unit, y.left, y.top - 8);
            ctx.restore();
        }
    };
    const performanceChart = new Chart(ctxPerformance, {
        type: 'bar',
        data: {
            labels: [],
            datasets: []
        },
        plugins: [unitLabelPlugin], // 👈 WAJIB
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 25 // 👈 kasih ruang
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                unitLabel: '', // 👈 custom option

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
                            document.body.appendChild(tooltipEl);
                        }

                        if (tooltip.opacity === 0) {
                            tooltipEl.style.opacity = 0;
                            return;
                        }

                        if (tooltip.dataPoints) {
                            const index = tooltip.dataPoints[0].dataIndex;
                            const label = chart.data.labels[index];
                            const times = chart.data.times?.[index] ?? '';

                            let html = `<div style="font-weight:600;margin-bottom:6px">${times}</div>`;

                            tooltip.dataPoints.forEach(dp => {
                                const ds = chart.data.datasets[dp.datasetIndex];
                                const value = dp.raw;

                                html += `
                        <div style="display:flex;align-items:center;gap:6px">
                            <span style="
                                width:10px;
                                height:10px;
                                border-radius:50%;
                                background:${ds.borderColor || ds.backgroundColor};
                            "></span>
                            <span>${ds.label} : ${value == 0 ? 'No Data' : indoNumber(value)}%</span>
                        </div>
                    `;
                            });

                            tooltipEl.innerHTML = html;
                        }

                        const {
                            left,
                            top
                        } = chart.canvas.getBoundingClientRect();

                        tooltipEl.style.opacity = 1;
                        tooltipEl.style.left = left + window.scrollX + tooltip.caretX + 'px';
                        tooltipEl.style.top = top + window.scrollY + tooltip.caretY + 'px';
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: '#ffffff1a'
                    },
                    ticks: {
                        color: '#fff'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#ffffff1a'
                    },
                    ticks: {
                        color: '#fff',
                        autoSkip: false, // PENTING → kita kontrol sendiri labelnya
                        maxRotation: 0,
                        minRotation: 0,
                        callback: function(value) {
                            return indoNumberSmart(value)+ '%';
                        }
                    }
                }
            }
        }
    });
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
</script>
<script>
    const periodTextPerformance = document.getElementById('periodTextPerformance');
    const dateInputPerformance = document.getElementById('dateInputPerformance');

    document
        .querySelectorAll('.chart-metric-performance')
        .forEach(r => r.addEventListener('change', fetchPerformanceChart));

    dateInputPerformance.addEventListener('change', fetchPerformanceChart);

    document
        .querySelectorAll('.period-option-performance')
        .forEach(el =>
            el.addEventListener('click', () => setTimeout(fetchPerformanceChart, 50))
        );

    function fetchPerformanceChart() {
        const metric = document.querySelector(
            '.chart-metric-performance:checked'
        )?.value;

        if (!metric) return;

        const period = periodTextPerformance.textContent.toLowerCase();
        const url_akses = document.getElementById('url_akses')?.value;
        const idDevice = document.getElementById('id_device')?.value;
        const snInverter = document.getElementById('sn_inverter')?.value;


        fetch('<?= base_url('site/analysis/chartAssetPerformance') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    metric,
                    period,
                    date: period === 'daily' ? dateInputPerformance.value : null,
                    month: period === 'monthly' ? dateInputPerformance.value : null,
                    url_akses: url_akses,
                    id_device: idDevice,
                    sn: snInverter

                })
            })
            .then(res => res.json())
            .then(updatePerformanceChart)
            .catch(console.error);
    }

    function updatePerformanceChart(res) {
        performanceChart.config.type = res.type;
        performanceChart.data.labels = res.labels;
        performanceChart.data.times = res.times;
        performanceChart.options.unitLabel = res.unit_label ?? '';
        performanceChart.options.scales.x.stacked = !!res.stacked;
        performanceChart.options.scales.y.stacked = !!res.stacked;
        performanceChart.options.unitLabel = res.unit_label ?? '';
        performanceChart.data.datasets = res.datasets.map(ds => ({
            label: ds.label,
            data: ds.data,
            backgroundColor: ds.color,
            borderColor: ds.color,
            stack: ds.stack ?? undefined,
            fill: res.chart_type === 'line' ? false : true,
            tension: res.chart_type === 'line' ? 0.35 : 0,
            ...(res.chart_type === 'line' && {
                pointBackgroundColor: '#fff',
                pointBorderColor: '#fff',
                pointRadius: 1,
                pointHoverRadius: 3,
                borderWidth: 2,
                spanGaps: false,
            })

        }));

        performanceChart.update();

        document.getElementById('chartTitlePerformance').innerText = res.title;
        createPerformanceLegend(performanceChart);
    }

    function createPerformanceLegend(chart) {
        const container = document.getElementById('assetPerformanceLegend');
        container.innerHTML = '';

        chart.data.datasets.forEach((ds, i) => {
            const item = document.createElement('div');
            item.className = 'd-flex align-items-center me-3';
            item.style.cursor = 'pointer';

            item.innerHTML = `
            <div style="width:12px;height:12px;border-radius:50%;
                        background:${ds.backgroundColor};
                        margin-right:6px"></div>
            <span style="color:#BFBFBF;font-size:12px;">
                ${ds.label}
            </span>
        `;

            item.onclick = () => {
                chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
                chart.update();
                item.style.opacity =
                    chart.isDatasetVisible(i) ? '1' : '0.4';
            };

            container.appendChild(item);
        });
    }
</script>

<script>

const monthTextPerformance = document.getElementById('monthTextPerformance');

const badgeTriggerPerformance = document.getElementById('badgeTriggerPerformance');
const prevDateBtnPerformance = document.getElementById('prevDateBtnPerformance');
const nextDateBtnPerformance = document.getElementById('nextDateBtnPerformance');

function formatBadgeTextPerformance(value, type) {
    if (!value) return '';

    if (type === 'month') {
        const [year, month] = value.split('-');
        const d = new Date(year, month - 1, 1);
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

function refreshBadgePerformance() {
    monthTextPerformance.textContent = formatBadgeTextPerformance(
        dateInputPerformance.value,
        dateInputPerformance.type
    );
}

function openPickerPerformance() {
    if (typeof dateInputPerformance.showPicker === 'function') {
        dateInputPerformance.showPicker();
    } else {
        dateInputPerformance.focus();
        dateInputPerformance.click();
    }
}

function shiftDatePerformance(step) {
    if (!dateInputPerformance.value) return;

    if (dateInputPerformance.type === 'month') {
        const [year, month] = dateInputPerformance.value.split('-').map(Number);
        const d = new Date(year, month - 1 + step, 1);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');

        dateInputPerformance.value = `${yyyy}-${mm}`;
    } else {
        const d = new Date(dateInputPerformance.value + 'T00:00:00');
        d.setDate(d.getDate() + step);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        dateInputPerformance.value = `${yyyy}-${mm}-${dd}`;
    }

    refreshBadgePerformance();
    fetchPerformanceChart();
}

document.querySelectorAll('.period-option-performance').forEach(item => {
    item.addEventListener('click', function () {
        const value = this.dataset.value;

        periodTextPerformance.textContent = value === 'daily' ? 'Daily' : 'Monthly';
        dateInputPerformance.type = value === 'daily' ? 'date' : 'month';

        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');

        dateInputPerformance.value = value === 'daily'
            ? `${yyyy}-${mm}-${dd}`
            : `${yyyy}-${mm}`;

        refreshBadgePerformance();
        fetchPerformanceChart();
    });
});

badgeTriggerPerformance.addEventListener('click', openPickerPerformance);

dateInputPerformance.addEventListener('change', function () {
    if (!this.value) return;

    refreshBadgePerformance();
    fetchPerformanceChart();
});

prevDateBtnPerformance.addEventListener('click', () => shiftDatePerformance(-1));
nextDateBtnPerformance.addEventListener('click', () => shiftDatePerformance(1));

document.addEventListener('DOMContentLoaded', () => {
    periodTextPerformance.textContent = 'Daily';
    dateInputPerformance.type = 'date';

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');

    dateInputPerformance.value = `${yyyy}-${mm}-${dd}`;
    refreshBadgePerformance();

    const defaultRadio = document.querySelector(
        '.chart-metric-performance[value="performance_ratio"]'
    );
    if (defaultRadio) defaultRadio.checked = true;

    fetchPerformanceChart();
});
function indoNumber(value, decimal = 2) {
  if (value === null || value === undefined) return 0;
  return Number(value).toLocaleString('id-ID', {
    minimumFractionDigits: decimal,
    maximumFractionDigits: decimal
  });
}
</script>

<!--<script>-->
<!--    const periodTextPerformance1 = document.getElementById('periodTextPerformance');-->
<!--    const dateInputPerformance1 = document.getElementById('dateInputPerformance');-->
<!--    const dateWrapperPerformance = document.getElementById('dateWrapperPerformance');-->
<!--    const monthBadgePerformance = document.getElementById('monthBadgePerformance');-->
<!--    const monthTextPerformance = document.getElementById('monthTextPerformance');-->
<!--    const closeMonthPerformance = document.getElementById('closeMonthPerformance');-->

<!--    document.querySelectorAll('.period-option-performance').forEach(item => {-->
<!--        item.addEventListener('click', function() {-->
<!--            const value = this.dataset.value;-->
<!--            periodTextPerformance1.textContent =-->
<!--                value === 'daily' ? 'Daily' : 'Monthly';-->

<!--            monthBadgePerformance.classList.add('d-none');-->
<!--            dateWrapperPerformance.classList.remove('d-none');-->
<!--            dateInputPerformance1.value = '';-->

<!--            dateInputPerformance1.type =-->
<!--                value === 'daily' ? 'date' : 'month';-->
<!--        });-->
<!--    });-->

<!--    dateInputPerformance1.addEventListener('change', function() {-->
<!--        if (!this.value) return;-->

<!--        let text = this.value;-->
<!--        if (this.type === 'date') {-->
<!--            const d = new Date(this.value);-->
<!--            text = d.toLocaleDateString('id-ID', {-->
<!--                day: '2-digit',-->
<!--                month: 'short',-->
<!--                year: 'numeric'-->
<!--            });-->
<!--        }-->

<!--        monthTextPerformance.textContent = text;-->
<!--        dateWrapperPerformance.classList.add('d-none');-->
<!--        monthBadgePerformance.classList.remove('d-none');-->
<!--    });-->

<!--    closeMonthPerformance.addEventListener('click', function() {-->
<!--        monthBadgePerformance.classList.add('d-none');-->
<!--        dateWrapperPerformance.classList.remove('d-none');-->
<!--        dateInputPerformance.value = '';-->
<!--    });-->
<!--</script>-->
<!--<script>-->
<!--    document.addEventListener('DOMContentLoaded', () => {-->
<!--        periodTextPerformance.textContent = 'Daily';-->
<!--        dateInputPerformance.type = 'date';-->

<!--        const today = new Date();-->
<!--        const yyyy = today.getFullYear();-->
<!--        const mm = String(today.getMonth() + 1).padStart(2, '0');-->
<!--        const dd = String(today.getDate()).padStart(2, '0');-->
<!--        const todayValue = `${yyyy}-${mm}-${dd}`;-->

<!--        dateInputPerformance.value = todayValue;-->

<!--        monthTextPerformance.textContent = today.toLocaleDateString('id-ID', {-->
<!--            day: '2-digit',-->
<!--            month: 'short',-->
<!--            year: 'numeric'-->
<!--        });-->

<!--        dateWrapperPerformance.classList.add('d-none');-->
<!--        monthBadgePerformance.classList.remove('d-none');-->

<!--        const defaultRadioPerformance = document.querySelector(-->
<!--            '.chart-metric-performance[value="performance_ratio"]'-->
<!--        );-->
<!--        if (defaultRadioPerformance) {-->
<!--            defaultRadioPerformance.checked = true;-->
<!--        }-->

<!--        fetchPerformanceChart();-->
<!--    });-->
<!--</script>-->