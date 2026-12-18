<script>
    const ctxReliability = document.getElementById('graphReliability');

    const unitLabelPluginRe = {
        id: 'unitLabelPluginRe',
        afterDraw(chart) {
            const { ctx, scales: { y }, options } = chart;
            const unit = options.unitLabel;
            if (!unit) return;

            ctx.save();
            ctx.font = '12px Poppins';
            ctx.fillStyle = '#BFBFBF';
            ctx.textBaseline = 'bottom';
            ctx.textAlign = 'left';
            ctx.fillText(unit, y.left, y.top - 8);
            ctx.restore();
        }
    };

    const reliabilityChart = new Chart(ctxReliability, {
        type: 'bar',
        data: {
            labels: [],
            datasets: []
        },
        plugins: [unitLabelPluginRe],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 25 } },
            plugins: {
                legend: { display: false },
                unitLabel: '',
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

                        const { left, top } = chart.canvas.getBoundingClientRect();
                        tooltipEl.style.opacity = 1;
                        tooltipEl.style.left = left + window.scrollX + tooltip.caretX + 'px';
                        tooltipEl.style.top = top + window.scrollY + tooltip.caretY + 'px';
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: '#ffffff1a' },
                    ticks: { color: '#fff' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#ffffff1a' },
                    ticks: {
                        color: '#fff',
                        autoSkip: false,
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
    const periodTextReliability = document.getElementById('periodTextReliability');
    const dateInputReliability = document.getElementById('dateInputReliability');

    document
        .querySelectorAll('.chart-metric-reliability')
        .forEach(r => r.addEventListener('change', fetchReliabilityChart));

    dateInputReliability.addEventListener('change', fetchReliabilityChart);

    document
        .querySelectorAll('.period-option-reliability')
        .forEach(el => el.addEventListener('click', () => setTimeout(fetchReliabilityChart, 50)));

    function fetchReliabilityChart() {
        const metric = document.querySelector('.chart-metric-reliability:checked')?.value;
        if (!metric) return;

        const period = periodTextReliability.textContent.toLowerCase();
        const url_akses = document.getElementById('url_akses')?.value;
        const idDevice = document.getElementById('id_device')?.value;
        const snInverter = document.getElementById('sn_inverter')?.value;

        fetch('<?= base_url('site/analysis/chartAssetReliability') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                metric,
                period,
                date: period === 'daily' ? dateInputReliability.value : null,
                month: period === 'monthly' ? dateInputReliability.value : null,
                url_akses: url_akses,
                id_device: idDevice,
                sn: snInverter
            })
        })
        .then(res => res.json())
        .then(updateReliabilityChart)
        .catch(console.error);
    }

    function getMinMaxFromDatasets(datasets) {
        const values = [];

        datasets.forEach(ds => {
            (ds.data || []).forEach(v => {
                const n = Number(v);
                if (v !== null && v !== undefined && !Number.isNaN(n)) values.push(n);
            });
        });

        if (values.length === 0) return { min: null, max: null };

        return {
            min: Math.min(...values),
            max: Math.max(...values),
        };
    }

    function updateReliabilityChart(res) {
        const metric = document.querySelector('.chart-metric-reliability:checked')?.value;

        reliabilityChart.config.type = res.type;
        reliabilityChart.data.labels = res.labels;
        reliabilityChart.data.times = res.times;
        reliabilityChart.options.unitLabel = res.unit_label ?? '';
        reliabilityChart.options.scales.x.stacked = !!res.stacked;
        reliabilityChart.options.scales.y.stacked = !!res.stacked;

        reliabilityChart.data.datasets = res.datasets.map(ds => ({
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

        // =========================
        // ✅ KHUSUS TECH AVAILABILITY: Y MIN/Y MAX + TICKS 10an
        // =========================
        if (metric === 'tech_availability') {
    const { min, max } = getMinMaxFromDatasets(reliabilityChart.data.datasets);

    let yMin = 95;
    let yMax = 100;

    if (min !== null && max !== null) {
        if (min === 100 && max === 100) {
            // kalau semua 100
            yMin = 95;
        } else {
            // min = nilai terkecil pada chart
            yMin = Math.floor(min);
        }
    }

    reliabilityChart.options.scales.y.beginAtZero = false;
    reliabilityChart.options.scales.y.min = yMin;
    reliabilityChart.options.scales.y.max = yMax;
    reliabilityChart.options.scales.y.ticks.stepSize = 1;

} else {
    reliabilityChart.options.scales.y.beginAtZero = true;
    delete reliabilityChart.options.scales.y.min;
    delete reliabilityChart.options.scales.y.max;
    delete reliabilityChart.options.scales.y.ticks.stepSize;
}

        reliabilityChart.update();

        document.getElementById('chartTitleReliability').innerText = res.title;
        createReliabilityLegend(reliabilityChart);
    }

    function createReliabilityLegend(chart) {
        const container = document.getElementById('assetReliabilityLegend');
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
                item.style.opacity = chart.isDatasetVisible(i) ? '1' : '0.4';
            };

            container.appendChild(item);
        });
    }
    function indoNumber(value, decimal = 2) {
  if (value === null || value === undefined) return 0;
  return Number(value).toLocaleString('id-ID', {
    minimumFractionDigits: decimal,
    maximumFractionDigits: decimal
  });
}
</script>

<!--<script>-->
<!--    const periodTextReliability1 = document.getElementById('periodTextReliability');-->
<!--    const dateInputReliability1 = document.getElementById('dateInputReliability');-->
<!--    const dateWrapperReliability = document.getElementById('dateWrapperReliability');-->
<!--    const monthBadgeReliability = document.getElementById('monthBadgeReliability');-->
<!--    const monthTextReliability = document.getElementById('monthTextReliability');-->
<!--    const closeMonthReliability = document.getElementById('closeMonthReliability');-->

<!--    document.querySelectorAll('.period-option-reliability').forEach(item => {-->
<!--        item.addEventListener('click', function() {-->
<!--            const value = this.dataset.value;-->
<!--            periodTextReliability1.textContent = value === 'daily' ? 'Daily' : 'Monthly';-->

<!--            monthBadgeReliability.classList.add('d-none');-->
<!--            dateWrapperReliability.classList.remove('d-none');-->
<!--            dateInputReliability1.value = '';-->

<!--            dateInputReliability1.type = value === 'daily' ? 'date' : 'month';-->
<!--        });-->
<!--    });-->

<!--    dateInputReliability1.addEventListener('change', function() {-->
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

<!--        monthTextReliability.textContent = text;-->
<!--        dateWrapperReliability.classList.add('d-none');-->
<!--        monthBadgeReliability.classList.remove('d-none');-->
<!--    });-->

<!--    closeMonthReliability.addEventListener('click', function() {-->
<!--        monthBadgeReliability.classList.add('d-none');-->
<!--        dateWrapperReliability.classList.remove('d-none');-->
<!--        dateInputReliability.value = '';-->
<!--    });-->
<!--</script>-->

<!--<script>-->
<!--    document.addEventListener('DOMContentLoaded', () => {-->
<!--        periodTextReliability.textContent = 'Daily';-->
<!--        dateInputReliability.type = 'date';-->

<!--        const today = new Date();-->
<!--        const yyyy = today.getFullYear();-->
<!--        const mm = String(today.getMonth() + 1).padStart(2, '0');-->
<!--        const dd = String(today.getDate()).padStart(2, '0');-->
<!--        const todayValue = `${yyyy}-${mm}-${dd}`;-->

<!--        dateInputReliability.value = todayValue;-->

<!--        monthTextReliability.textContent = today.toLocaleDateString('id-ID', {-->
<!--            day: '2-digit',-->
<!--            month: 'short',-->
<!--            year: 'numeric'-->
<!--        });-->

<!--        dateWrapperReliability.classList.add('d-none');-->
<!--        monthBadgeReliability.classList.remove('d-none');-->

<!--        const defaultRadioReliability = document.querySelector(-->
<!--            '.chart-metric-reliability[value="tech_availability"]'-->
<!--        );-->
<!--        if (defaultRadioReliability) {-->
<!--            defaultRadioReliability.checked = true;-->
<!--        }-->

<!--        fetchReliabilityChart();-->
<!--    });-->
<!--</script>-->
<script>
const monthTextReliability = document.getElementById('monthTextReliability');
const badgeTriggerReliability = document.getElementById('badgeTriggerReliability');
const prevDateBtnReliability = document.getElementById('prevDateBtnReliability');
const nextDateBtnReliability = document.getElementById('nextDateBtnReliability');

function formatBadgeTextReliability(value, type) {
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

function refreshBadgeReliability() {
    monthTextReliability.textContent = formatBadgeTextReliability(
        dateInputReliability.value,
        dateInputReliability.type
    );
}

function openPickerReliability() {
    if (typeof dateInputReliability.showPicker === 'function') {
        dateInputReliability.showPicker();
    } else {
        dateInputReliability.focus();
        dateInputReliability.click();
    }
}

function shiftDateReliability(step) {
    if (!dateInputReliability.value) return;

    if (dateInputReliability.type === 'month') {
        const [year, month] = dateInputReliability.value.split('-').map(Number);
        const d = new Date(year, month - 1 + step, 1);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');

        dateInputReliability.value = `${yyyy}-${mm}`;
    } else {
        const d = new Date(dateInputReliability.value + 'T00:00:00');
        d.setDate(d.getDate() + step);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        dateInputReliability.value = `${yyyy}-${mm}-${dd}`;
    }

    refreshBadgeReliability();
    fetchReliabilityChart();
}

document.querySelectorAll('.period-option-reliability').forEach(item => {
    item.addEventListener('click', function () {
        const value = this.dataset.value;

        periodTextReliability.textContent = value === 'daily' ? 'Daily' : 'Monthly';
        dateInputReliability.type = value === 'daily' ? 'date' : 'month';

        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');

        dateInputReliability.value = value === 'daily'
            ? `${yyyy}-${mm}-${dd}`
            : `${yyyy}-${mm}`;

        refreshBadgeReliability();
        fetchReliabilityChart();
    });
});

badgeTriggerReliability.addEventListener('click', openPickerReliability);

dateInputReliability.addEventListener('change', function () {
    if (!this.value) return;

    refreshBadgeReliability();
    fetchReliabilityChart();
});

prevDateBtnReliability.addEventListener('click', () => shiftDateReliability(-1));
nextDateBtnReliability.addEventListener('click', () => shiftDateReliability(1));

document.addEventListener('DOMContentLoaded', () => {
    periodTextReliability.textContent = 'Daily';
    dateInputReliability.type = 'date';

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');

    dateInputReliability.value = `${yyyy}-${mm}-${dd}`;
    refreshBadgeReliability();

    const defaultRadioReliability = document.querySelector(
        '.chart-metric-reliability[value="tech_availability"]'
    );
    if (defaultRadioReliability) {
        defaultRadioReliability.checked = true;
    }

    fetchReliabilityChart();
});
</script>