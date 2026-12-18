<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>
<style>
    .add-container {
        border-radius: 5px;
        margin-top: 28px;
    }

    .note-btn,
    .note-btn-group,
    .note-toolbar,
    .note-dropdown-menu {
        background: transparent !important;
        border: 0 !important;
    }

    .note-editor {
        border: 1px solid rgba(222, 230, 237, 0.1) !important;
        border-radius: 5px !important;
    }

    .note-btn,
    .note-editable {
        color: #fff !important;
    }
</style>

<div class="row mt-3 justify-content-center mb-5">

    <?php echo view('site/report/step_indicator'); ?>

    <div class="col-md-8 mt-3" style="margin-bottom: 250px;padding:18px;background-color:#000;">
        <form action="<?= base_url(
                            'site/report/manageReport/' . $url_akses . '/2/edit/' . encrypt_url($report['id_report'])
                        ) ?>" method="post" enctype="multipart/form-data" class="form1">
            <div class="add-container m-0">
                <div class="row">
                    <?php if (in_array('System Overview', $step1Parameter)) : ?>
                        <div class="col-md-12 mt-3">
                            <label class="form-label font-weight-bold custom-label">System Overview</label>

                            <div class="form-control custom-form-control d-flex flex-wrap align-items-center p-2"
                                style="cursor:pointer;height:36px;color:#858585;font-size:10px;"
                                onclick="toggleDropdownOverview()">

                                <div id="selectedOverview" class="d-flex flex-wrap gap-2"></div>
                                <div class="ms-auto">
                                    <i class="bi bi-chevron-down text-white"></i>
                                </div>
                            </div>

                            <div id="dropdownOverview" class="mt-1 p-2 rounded d-none"
                                style="border:1px solid #FFFFFF1A;color:#858585;">

                                <div>
                                    <input type="checkbox"
                                        value="Energy Tracker"
                                        data-nama="Energy Tracker"
                                        onchange="selectOverview(this)">
                                    Energy Tracker
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="System Performance Insight"
                                        data-nama="System Performance Insight"
                                        onchange="selectOverview(this)">
                                    System Performance Insight
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="System Availability Tracker"
                                        data-nama="System Availability Tracker"
                                        onchange="selectOverview(this)">
                                    System Availability Tracker
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="System Period Hours Tracker"
                                        data-nama="System Period Hours Tracker"
                                        onchange="selectOverview(this)">
                                    System Period Hours Tracker
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="System Reliability Insight"
                                        data-nama="System Reliability Insight"
                                        onchange="selectOverview(this)">
                                    System Reliability Insight
                                </div>
                                <input type="hidden" name="system_overview" id="system_overview">
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (in_array('System Analysis', $step1Parameter)) : ?>
                        <div class="col-md-12 mt-3">
                            <label class="form-label font-weight-bold custom-label">System Analysis</label>

                            <div class="form-control custom-form-control d-flex flex-wrap align-items-center p-2" style="cursor:pointer;height:36px;color:#858585;font-size:10px;"
                                onclick="toggleDropdownAnalysis()">

                                <div id="selectedAnalysis" class="d-flex flex-wrap gap-2"></div>
                                <div class="ms-auto"><i class="bi bi-chevron-down text-white"></i></div>
                            </div>

                            <div id="dropdownAnalysis" class="mt-1 p-2 rounded d-none" style="border:1px solid #FFFFFF1A;color:#858585;">
                                <div>
                                    <input type="checkbox"
                                        value="Asset Tracking"
                                        data-nama="Asset Tracking"
                                        onchange="selectAnalysis(this)">
                                    Asset Tracking
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="String Check"
                                        data-nama="String Check"
                                        onchange="selectAnalysis(this)">
                                    String Check
                                </div>
                                <div>
                                    <input type="checkbox"
                                        value="Alarm Logging"
                                        data-nama="Alarm Logging"
                                        onchange="selectAnalysis(this)">
                                    Alarm Logging
                                </div>
                                <input type="hidden" name="system_analysis" id="system_analysis">
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (in_array('General Information', $step1Parameter)) : ?>

                        <div class="col-md-12 mt-3">
                            <label class="form-label font-weight-bold custom-label">General Information</label>

                            <div class="form-control custom-form-control d-flex flex-wrap align-items-center p-2"
                                style="cursor:pointer;height:36px;color:#858585;font-size:10px;"
                                onclick="toggleDropdownGeneral()">

                                <div id="selectedGeneral" class="d-flex flex-wrap gap-2"></div>
                                <div class="ms-auto">
                                    <i class="bi bi-chevron-down text-white"></i>
                                </div>
                            </div>

                            <div id="dropdownGeneral" class="mt-1 p-2 rounded d-none"
                                style="border:1px solid #FFFFFF1A;color:#858585;">

                                <div>
                                    <input type="checkbox"
                                        value="Site Information"
                                        data-nama="Site Information"
                                        onchange="selectGeneral(this)">
                                    Site Information
                                </div>

                                <div>
                                    <input type="checkbox"
                                        value="Target"
                                        data-nama="Target"
                                        onchange="selectGeneral(this)">
                                    Target
                                </div>
                                <input type="hidden" name="general_information" id="general_information">
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (in_array('Weather Information', $step1Parameter)) : ?>
                        <div class="col-md-12 mt-3">
                            <label class="form-label font-weight-bold custom-label">Weather Information</label>

                            <div class="form-control custom-form-control d-flex flex-wrap align-items-center p-2"
                                style="cursor:pointer;height:36px;color:#858585;font-size:10px;"
                                onclick="toggleDropdownWeather()">

                                <div id="selectedWeather" class="d-flex flex-wrap gap-2"></div>
                                <div class="ms-auto">
                                    <i class="bi bi-chevron-down text-white"></i>
                                </div>
                            </div>

                            <div id="dropdownWeather" class="mt-1 p-2 rounded d-none"
                                style="border:1px solid #FFFFFF1A;color:#858585;">

                                <!--<div>-->
                                <!--    <input type="checkbox"-->
                                <!--        value="Environmental Benefit"-->
                                <!--        data-nama="Environmental Benefit"-->
                                <!--        onchange="selectWeather(this)">-->
                                <!--    Environmental Benefit-->
                                <!--</div>-->

                                <div>
                                    <input type="checkbox"
                                        value="Weather Forecast"
                                        data-nama="Weather Forecast"
                                        onchange="selectWeather(this)">
                                    Weather Forecast
                                </div>

                                <!-- <div>
                                    <input type="checkbox"
                                        value="Wind History"
                                        data-nama="Wind History"
                                        onchange="selectWeather(this)">
                                    Wind History
                                </div> -->
                                <input type="hidden" name="weather_information" id="weather_information">

                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
            <div class="card fixed-bottom p-3 " style="z-index: 3;background-color: #000000;">
                <input type="hidden" class="form-control" name="number" value="<?= $number ?>">
                <div class="d-flex justify-content-end gap-2">
                    <button class="btn btn-outline-secondary" style="background-color:transparent;border: 1px solid #FFFFFF;color: #FFFFFF;font-size: 14px;font-weight: 600; border-radius: 10px;padding: 13.5px 12px;" onclick="">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #2C65EB;font-size: 14px;font-weight: 600;padding: 13.5px 18.5px;border-radius: 10px;border:none" onclick="document.getElementById('submit_type').value='continue'">Save &amp; Continue</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    let selectedWeather = [];

    function toggleDropdownWeather() {
        document.getElementById('dropdownWeather').classList.toggle('d-none');
    }

    function selectWeather(cb) {
        const id = cb.value;
        const nama = cb.dataset.nama;

        if (cb.checked) {
            if (!selectedWeather.some(i => i.id === id)) {
                selectedWeather.push({
                    id,
                    nama
                });
            }
        } else {
            selectedWeather = selectedWeather.filter(i => i.id !== id);
        }

        renderWeather();
    }

    function renderWeather() {
        const container = document.getElementById('selectedWeather');
        container.innerHTML = '';

        selectedWeather.forEach(item => {
            const badge = document.createElement('span');
            badge.className = 'badge bg-secondary d-flex align-items-center gap-1';
            badge.innerHTML = `${item.nama} <span style="cursor:pointer;">&times;</span>`;
            badge.querySelector('span').onclick = () => removeWeather(item.id);
            container.appendChild(badge);
        });

        // ✅ HIDDEN INPUT
        document.getElementById('weather_information').value =
            selectedWeather.map(i => i.nama).join(',');
    }

    function removeWeather(id) {
        selectedWeather = selectedWeather.filter(i => i.id !== id);
        document.querySelector(`#dropdownWeather input[value="${id}"]`).checked = false;
        renderWeather();
    }
</script>
<script>
    let selectedGeneral = [];

    function toggleDropdownGeneral() {
        document.getElementById('dropdownGeneral').classList.toggle('d-none');
    }

    function selectGeneral(cb) {
        const id = cb.value;
        const nama = cb.dataset.nama;

        if (cb.checked) {
            if (!selectedGeneral.some(i => i.id === id)) {
                selectedGeneral.push({
                    id,
                    nama
                });
            }
        } else {
            selectedGeneral = selectedGeneral.filter(i => i.id !== id);
        }

        renderGeneral();
    }

    function renderGeneral() {
        const container = document.getElementById('selectedGeneral');
        container.innerHTML = '';

        selectedGeneral.forEach(item => {
            const badge = document.createElement('span');
            badge.className = 'badge bg-secondary d-flex align-items-center gap-1';
            badge.innerHTML = `${item.nama} <span style="cursor:pointer;">&times;</span>`;
            badge.querySelector('span').onclick = () => removeGeneral(item.id);
            container.appendChild(badge);
        });

        // ✅ HIDDEN INPUT
        document.getElementById('general_information').value =
            selectedGeneral.map(i => i.nama).join(',');
    }

    function removeGeneral(id) {
        selectedGeneral = selectedGeneral.filter(i => i.id !== id);
        document.querySelector(`#dropdownGeneral input[value="${id}"]`).checked = false;
        renderGeneral();
    }
</script>
<script>
    let selectedAnalysis = [];

    function toggleDropdownAnalysis() {
        document.getElementById('dropdownAnalysis').classList.toggle('d-none');
    }

    function selectAnalysis(cb) {
        const id = cb.value;
        const nama = cb.dataset.nama;

        cb.checked ?
            selectedAnalysis.push({
                id,
                nama
            }) :
            selectedAnalysis = selectedAnalysis.filter(i => i.id !== id);

        renderAnalysis();
    }

    function renderAnalysis() {
        const c = document.getElementById('selectedAnalysis');
        c.innerHTML = '';

        selectedAnalysis.forEach(i => {
            const b = document.createElement('span');
            b.className = 'badge bg-secondary d-flex align-items-center gap-1';
            b.innerHTML = `${i.nama} <span style="cursor:pointer;">&times;</span>`;
            b.querySelector('span').onclick = () => removeAnalysis(i.id);
            c.appendChild(b);
        });

        // ✅ HIDDEN INPUT
        document.getElementById('system_analysis').value =
            selectedAnalysis.map(i => i.nama).join(',');
    }

    function removeAnalysis(id) {
        selectedAnalysis = selectedAnalysis.filter(i => i.id !== id);
        document.querySelector(`#dropdownAnalysis input[value="${id}"]`).checked = false;
        renderAnalysis();
    }
</script>
<script>
    let selectedOverview = [];

    function toggleDropdownOverview() {
        document.getElementById('dropdownOverview').classList.toggle('d-none');
    }

    function selectOverview(checkbox) {
        const id = checkbox.value;
        const nama = checkbox.dataset.nama;

        if (checkbox.checked) {
            if (!selectedOverview.some(i => i.id === id)) {
                selectedOverview.push({
                    id,
                    nama
                });
            }
        } else {
            selectedOverview = selectedOverview.filter(i => i.id !== id);
        }

        renderOverview();
    }

    function renderOverview() {
        const container = document.getElementById('selectedOverview');
        container.innerHTML = '';

        selectedOverview.forEach(item => {
            const badge = document.createElement('span');
            badge.className = 'badge bg-secondary d-flex align-items-center gap-1';
            badge.innerHTML = `${item.nama} <span style="cursor:pointer;">&times;</span>`;
            badge.querySelector('span').onclick = () => removeOverview(item.id);
            container.appendChild(badge);
        });

        // ✅ SIMPAN KE HIDDEN INPUT
        document.getElementById('system_overview').value =
            selectedOverview.map(i => i.nama).join(',');
    }

    function removeOverview(id) {
        selectedOverview = selectedOverview.filter(i => i.id !== id);
        document.querySelector(`#dropdownOverview input[value="${id}"]`).checked = false;
        renderOverview();
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const prefill = (data, selector, targetArray, renderFn) => {
            const dropdown = document.querySelector(selector);
        
            // kalau section-nya tidak tampil, skip
            if (!dropdown) return;
        
            if (!Array.isArray(data)) return;
        
            data = data
                .map(v => String(v).trim())
                .filter(v => v !== '');
        
            data.forEach(val => {
                const cb = dropdown.querySelector(`input[value="${CSS.escape(val)}"]`);
        
                if (cb && !targetArray.some(i => i.id === val)) {
                    cb.checked = true;
                    targetArray.push({
                        id: val,
                        nama: cb.dataset.nama || val
                    });
                }
            });
        
            renderFn();
        };
    
        prefill(
            <?= json_encode(json_decode($report['system_overview'] ?? '[]', true) ?: []) ?>,
            '#dropdownOverview',
            selectedOverview,
            renderOverview
        );
    
        prefill(
            <?= json_encode(json_decode($report['system_analysis'] ?? '[]', true) ?: []) ?>,
            '#dropdownAnalysis',
            selectedAnalysis,
            renderAnalysis
        );
    
        prefill(
            <?= json_encode(json_decode($report['general_information'] ?? '[]', true) ?: []) ?>,
            '#dropdownGeneral',
            selectedGeneral,
            renderGeneral
        );
    
        prefill(
            <?= json_encode(json_decode($report['weather_information'] ?? '[]', true) ?: []) ?>,
            '#dropdownWeather',
            selectedWeather,
            renderWeather
        );
    });
</script>



<?= $this->endSection(); ?>