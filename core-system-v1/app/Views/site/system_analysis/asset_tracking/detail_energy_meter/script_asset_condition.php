<script>
    const ctx = document.getElementById('graph');
    const unitLabelPluginCo = {
        id: 'unitLabelPluginCo',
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

    function indoNumber(value, decimal = 2) {
        if (value === null || value === undefined || value === '') return 0;
        return Number(value).toLocaleString('id-ID', {
            minimumFractionDigits: decimal,
            maximumFractionDigits: decimal
        });
    }

    function isGroupedTooltipMetric(metricTitle, unitLabel) {
        const title = String(metricTitle || '').toLowerCase();
        const unit = String(unitLabel || '').toLowerCase();

        return title.includes('current') || title.includes('voltage') || unit === 'a' || unit === 'v';
    }

    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [],
            times: []
        },
        plugins: [unitLabelPluginCo],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            layout: {
                padding: {
                    top: 25 // 👈 kasih ruang
                }
            },
            plugins: {
                legend: {
                    display: false
                },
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
                            tooltipEl.style.opacity = '1';
                            tooltipEl.style.zIndex = '9999';
                            document.body.appendChild(tooltipEl);
                        }

                        if (tooltip.opacity === 0) {
                            tooltipEl.style.opacity = 0;
                            return;
                        }

                        if (tooltip.dataPoints && tooltip.dataPoints.length) {
                            const index = tooltip.dataPoints[0].dataIndex;
                            const times = chart.data.times?.[index] ?? '';
                            const groupedMode = isGroupedTooltipMetric(
                                document.getElementById('chartTitle')?.innerText,
                                chart.options.unitLabel
                            );

                            let html = `<div style="font-weight:600;margin-bottom:6px">${times}</div>`;

                            if (groupedMode) {
                                chart.data.datasets.forEach((ds, dsIndex) => {
                                    const rawArr = ds.rawData ?? ds.data ?? [];
                                    const rawVal = rawArr[index];

                                    if (!chart.isDatasetVisible(dsIndex)) return;

                                    html += `
                                        <div style="display:flex;align-items:center;gap:6px">
                                            <span style="
                                                width:10px;
                                                height:10px;
                                                border-radius:50%;
                                                background:${ds.borderColor || ds.backgroundColor};
                                            "></span>
                                            <span>${ds.label} : ${indoNumber(rawVal)}</span>
                                        </div>
                                    `;
                                });
                            } else {
                                tooltip.dataPoints.forEach(dp => {
                                    const ds = chart.data.datasets[dp.datasetIndex];
                                    const rawVal = (ds.rawData && ds.rawData[index] !== undefined) ?
                                        ds.rawData[index] :
                                        dp.raw;

                                    html += `
                                        <div style="display:flex;align-items:center;gap:6px">
                                            <span style="
                                                width:10px;
                                                height:10px;
                                                border-radius:50%;
                                                background:${ds.borderColor || ds.backgroundColor};
                                            "></span>
                                            <span>${ds.label} : ${indoNumber(rawVal)}</span>
                                        </div>
                                    `;
                                });
                            }

                            tooltipEl.innerHTML = html;
                        }

                        // const { left, top } = chart.canvas.getBoundingClientRect();

                        // tooltipEl.style.opacity = 1;
                        // tooltipEl.style.left = left + window.scrollX + tooltip.caretX + 'px';
                        // tooltipEl.style.top = top + window.scrollY + tooltip.caretY + 'px';
                        const canvasRect = chart.canvas.getBoundingClientRect();

                        tooltipEl.style.opacity = 1;

                        // posisi awal tooltip
                        let tooltipLeft = canvasRect.left + window.scrollX + tooltip.caretX + 12;
                        let tooltipTop = canvasRect.top + window.scrollY + tooltip.caretY;

                        // ukuran tooltip
                        const tooltipWidth = tooltipEl.offsetWidth;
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
                        tooltipEl.style.top = tooltipTop + 'px';
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255,255,255,0.03)',
                        drawBorder: false,
                        display: false,
                    },
                    ticks: {
                        color: '#fff',
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 45
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#ffffff1a'
                    },
                    ticks: {
                        color: '#fff',
                        autoSkip: true, // PENTING → kita kontrol sendiri labelnya
                        maxRotation: 0,
                        minRotation: 0,
                        maxTicksLimit: 8,
                        padding: 8,
                        callback: function(value) {
                            return indoNumberSmart(value);
                        }
                    }
                },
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
    const periodText1 = document.getElementById('periodText');
    const dateInput1 = document.getElementById('dateInput');

    // 🔁 trigger saat radio berubah
    document.querySelectorAll('.chart-metric').forEach(radio => {
        radio.addEventListener('change', fetchChartData);
    });

    // 🔁 trigger saat date / month berubah
    dateInput1.addEventListener('change', fetchChartData);

    // 🔁 trigger saat period diganti
    document.querySelectorAll('.period-option').forEach(item => {
        item.addEventListener('click', () => {
            setTimeout(fetchChartData, 50);
        });
    });

    function fetchChartData() {
        const metric = document.querySelector('.chart-metric:checked')?.value;
        if (!metric) return;

        const period = periodText1.textContent.trim().toLowerCase();
        const url_akses = document.getElementById('url_akses')?.value;

        const payload = {
            metric: metric,
            period: period,
            date: period === 'daily' ? dateInput1.value : null,
            month: period === 'monthly' ? dateInput1.value : null,
            url_akses: url_akses
        };

        // Tambahan khusus Volex
        if (url_akses === '3huKI9') {
            payload.id_device = document.getElementById('id_device')?.value;
        }

        fetch('<?= base_url('site/analysis/chartAssetConditionEnergyMeter') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            })
            .then(async res => {
                if (!res.ok) {
                    throw new Error(await res.text());
                }

                return res.json();
            })
            .then(updateChart)
            .catch(err => console.error('Energy Meter:', err));
    }

    function updateChart(res) {
        myChart.config.type = res.type;
        myChart.data.labels = res.labels;
        myChart.data.times = res.times;
        myChart.options.unitLabel = res.unit_label ?? '';
        myChart.options.scales.x.stacked = !!res.stacked;
        myChart.options.scales.y.stacked = !!res.stacked;

        const currentTitle = String(res.title || '').toLowerCase();
        const currentUnit = String(res.unit_label || '').toLowerCase();
        const isCurrentOrVoltage =
            currentTitle.includes('current') ||
            currentTitle.includes('voltage') ||
            currentUnit === 'a' ||
            currentUnit === 'v';

        myChart.data.datasets = res.datasets.map(ds => ({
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
                pointRadius: isCurrentOrVoltage ? 0 : 1,
                pointHoverRadius: isCurrentOrVoltage ? 0 : 3,
                pointHitRadius: isCurrentOrVoltage ? 10 : 6,
                borderWidth: 2,
                spanGaps: false,
            })
        }));


        const allValues = myChart.data.datasets
            .flatMap(ds => ds.data)
            .filter(v => v !== null && v !== '' && !isNaN(v))
            .map(Number);

        if (allValues.length > 0 && res.chart_type === 'line') {
            const minVal = Math.min(...allValues);
            const maxVal = Math.max(...allValues);
            const range = maxVal - minVal;

            const isExportImport =
                String(res.title || '').toLowerCase().includes('export') ||
                String(res.title || '').toLowerCase().includes('import');

            let stepSize;

            if (isExportImport) {
                if (range <= 1) {
                    stepSize = 0.1;
                } else if (range <= 2) {
                    stepSize = 0.25;
                } else if (range <= 5) {
                    stepSize = 0.5;
                }

                // 🔥 logic lama tetap jalan
                else {
                    stepSize = range <= 1000 ? 250 : 500;
                }
            } else if (range <= 1) {
                stepSize = 0.2;
            } else if (range <= 2) {
                stepSize = 0.5;
            } else if (range <= 5) {
                stepSize = 1;
            } else if (range <= 10) {
                stepSize = 2;
            } else if (range <= 20) {
                stepSize = 5;
            } else if (range <= 50) {
                stepSize = 10;
            } else if (range <= 100) {
                stepSize = 20;
            } else {
                stepSize = 50;
            }

            const yMin = Math.floor(minVal / stepSize) * stepSize;
            const yMax = Math.ceil(maxVal / stepSize) * stepSize;

            myChart.options.scales.y.beginAtZero = false;
            myChart.options.scales.y.min = yMin;
            myChart.options.scales.y.max = yMax;
            myChart.options.scales.y.ticks.stepSize = stepSize;
            myChart.options.scales.y.ticks.maxTicksLimit = 8;
            myChart.options.scales.y.ticks.autoSkip = true;
        } else {
            myChart.options.scales.y.beginAtZero = true;
            delete myChart.options.scales.y.min;
            delete myChart.options.scales.y.max;
            delete myChart.options.scales.y.ticks.stepSize;
        }

        myChart.update();

        // update title text di UI
        document.getElementById('chartTitle').innerText = res.title;
        createAssetConditionLegend(myChart);

    }

    function createAssetConditionLegend(chart) {
        const container = document.getElementById("assetConditionLegend");
        if (!container) return;
        container.innerHTML = "";

        chart.data.datasets.forEach((ds, i) => {

            const item = document.createElement("div");
            item.className = "custom-legend-item d-flex align-items-center me-3";
            item.style.cursor = "pointer";

            item.innerHTML = `
                <div class="custom-legend-color me-2" 
                     style="width:12px; height:12px; border-radius:50%; background-color:${ds.backgroundColor}">
                </div>
                <span style="color:#BFBFBF; font-size:12px;">${ds.label}</span>
            `;

            item.onclick = () => {
                chart.setDatasetVisibility(i, !chart.isDatasetVisible(i));
                chart.update();
                item.style.opacity = chart.isDatasetVisible(i) ? "1" : "0.5";
            };
            container.appendChild(item);
        });
    }
</script>



<!--<script>-->
<!--    const periodText = document.getElementById('periodText');-->
<!--    const dateInput = document.getElementById('dateInput');-->
<!--    const dateWrapper = document.getElementById('dateWrapper');-->
<!--    const monthBadge = document.getElementById('monthBadge');-->
<!--    const monthText = document.getElementById('monthText');-->
<!--    const closeMonth = document.getElementById('closeMonth');-->

<!--    document.querySelectorAll('.period-option').forEach(item => {-->
<!--        item.addEventListener('click', function() {-->
<!--            const value = this.dataset.value;-->

<!--            periodText.textContent = value === 'daily' ? 'Daily' : 'Monthly';-->

<!--            monthBadge.classList.add('d-none');-->
<!--            dateWrapper.classList.remove('d-none');-->
<!--            dateInput.value = '';-->

<!--            if (value === 'daily') {-->
<!--                dateInput.type = 'date';-->
<!--            } else {-->
<!--                dateInput.type = 'month';-->
<!--            }-->
<!--        });-->
<!--    });-->

<!--    dateInput.addEventListener('change', function() {-->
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

<!--        monthText.textContent = text;-->
<!--        dateWrapper.classList.add('d-none');-->
<!--        monthBadge.classList.remove('d-none');-->
<!--    });-->

<!--    closeMonth.addEventListener('click', function() {-->
<!--        monthBadge.classList.add('d-none');-->
<!--        dateWrapper.classList.remove('d-none');-->
<!--        dateInput.value = '';-->
<!--    });-->
<!--</script>-->
<!--<script>-->
<!--    document.addEventListener('DOMContentLoaded', () => {-->
<!--        periodText.textContent = 'Daily';-->
<!--        dateInput.type = 'date';-->

<!--        const today = new Date();-->
<!--        const yyyy = today.getFullYear();-->
<!--        const mm = String(today.getMonth() + 1).padStart(2, '0');-->
<!--        const dd = String(today.getDate()).padStart(2, '0');-->
<!--        const todayValue = `${yyyy}-${mm}-${dd}`;-->

<!--        dateInput.value = todayValue;-->

<!--        monthText.textContent = today.toLocaleDateString('id-ID', {-->
<!--            day: '2-digit',-->
<!--            month: 'short',-->
<!--            year: 'numeric'-->
<!--        });-->

<!--        dateWrapper.classList.add('d-none');-->
<!--        monthBadge.classList.remove('d-none');-->

<!--        const defaultRadio = document.querySelector(-->
<!--            '.chart-metric[value="daily_energy"]'-->
<!--        );-->
<!--        if (defaultRadio) defaultRadio.checked = true;-->

<!--        fetchChartData();-->
<!--    });-->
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
            dateInput.value = value === 'daily' ?
                `${yyyy}-${mm}-${dd}` :
                `${yyyy}-${mm}`;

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

        const defaultRadio = document.querySelector('.chart-metric[value="daily_energy"]');
        if (defaultRadio) defaultRadio.checked = true;

        fetchChartData();
    });
</script>
<script>
    let startDatePicker;
    let endDatePicker;
    document.addEventListener("DOMContentLoaded", function() {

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
        const end = endDatePicker.getValue();

        if (!start || !end) {
            alert("Start date & end date must be filled");
            return;
        }

        const metric = document.querySelector('.chart-metric:checked')?.value;
        const sn = document.getElementById('sn_inverter')?.value;
        const url_akses = document.getElementById('url_akses')?.value;

        const url = new URL("<?= base_url('site/analysis/exportEnergyMeter') ?>");

        url.searchParams.set("metric", metric);
        url.searchParams.set("start_date", start);
        url.searchParams.set("end_date", end);
        url.searchParams.set("sn", sn);
        url.searchParams.set("url_akses", url_akses);

        window.location.href = url.toString();
    });
</script>
