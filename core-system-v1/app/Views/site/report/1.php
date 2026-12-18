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

    .filter-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #1E201E;
        color: #fff;
        padding: 7px 6px;
        border-radius: 5px;
        font-size: 10px;
    }

    .filter-badge button {
        background: transparent;
        border: 0;
        color: #fff;
        cursor: pointer;
    }
</style>

<div class="row mt-3 justify-content-center mb-5">

    <?php echo view('site/report/step_indicator'); ?>

    <div class="col-md-8 mt-3" style="margin-bottom: 250px;padding:18px;background-color:#000;">
        <?php
        if (!empty($report)) {
            $action = 'edit';
            $id_report = encrypt_url($report['id_report']);
        } else {
            $action = 'add';
            $id_report = '';
        }
        ?>
        <form action="<?= base_url(
                            'site/report/manageReport/' . $url_akses . '/1/' . $action . '/' . $id_report
                        ) ?>" method="post" enctype="multipart/form-data" class="form1">
            <div class="add-container m-0">
                <div class="row">
                    <div class="col-md-12" id="filterByCol">
                        <label class="form-label font-weight-bold custom-label">Filter By</label>
                        <select class="form-control custom-form-control" id="filterType">
                            <option value="">Choose your option</option>
                            <option value="Daily" <?= ($existingFilterType == 'Daily') ? 'selected' : '' ?>>Daily</option>
                            <option value="Monthly" <?= ($existingFilterType == 'Monthly') ? 'selected' : '' ?>>Monthly</option>
                            <option value="Annual" <?= ($existingFilterType == 'Annual') ? 'selected' : '' ?>>Annual</option>
                        </select>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-md-3 d-none" id="rightCol">
                        <label class="form-label font-weight-bold custom-label"></label>
                        <!-- INPUT -->
                        <div id="filterInput" class="d-none ">
                            <input type="date" id="dailyInput" class="form-control custom-form-control d-none">
                            <input type="month" id="monthlyInput" class="form-control custom-form-control d-none">
                            <select id="annualInput" class="form-control custom-form-control d-none"></select>
                        </div>

                        <!-- BADGE -->
                        <div id="filterBadge" class="d-none filter-badge">
                            <img src="<?= base_url('public/assets/icon/content/icon-calender-white.svg') ?>" width="18px" height="18px" />
                            <span id="badgeText"></span>
                            <button type="button" id="removeFilter">✕</button>
                        </div>

                    </div>

                    <!-- HIDDEN INPUT -->
                    <input type="hidden" name="filter_type" id="filter_type">
                    <input type="hidden" name="filter_value" id="filter_value">

                    <div class="col-md-12 mt-3">
                        <label for="" class="form-label font-weight-bold custom-label">Select Parameter</label>
                        <div class="form-control  custom-form-control d-flex flex-wrap align-items-center p-2"
                            style="cursor:pointer;height:36px;color:#858585;font-size:10px;" onclick="toggleDropdown()">
                            <div id="selectedOptions" class="d-flex flex-wrap gap-2"></div>
                            <div class="ms-auto">
                                <i class="bi bi-chevron-down text-white"></i>
                            </div>
                        </div>

                        <!-- Dropdown -->
                        <div id="dropdownOptions" class="mt-1 p-2 rounded d-none"
                            style="z-index: 10; width: 100%; border: 1px solid #FFFFFF1A;background-color:transparent;color:#858585;">
                            <!-- php
                            $selected_names = array_column($namaPics, 'nama_user'); // data nama yang sudah dipilih
                            foreach ($eng_staf as $staff):
                                $isChecked = in_array($staff['nama_user'], $selected_names) ? 'checked' : '';
                            ?> -->
                            <div>
                                <input type="checkbox"
                                    name="parameter[]"
                                    value="System Overview"
                                    data-nama="System Overview"
                                    onchange="selectOption(this)">
                                System Overview
                            </div>
                            <div>
                                <input type="checkbox"
                                    name="parameter[]"
                                    value="System Analysis"
                                    data-nama="System Analysis"
                                    onchange="selectOption(this)">
                                System Analysis
                            </div>
                            <div>
                                <input type="checkbox"
                                    name="parameter[]"
                                    value="General Information"
                                    data-nama="General Information"
                                    onchange="selectOption(this)">
                                General Information
                            </div>
                            <div>
                                <input type="checkbox"
                                    name="parameter[]"
                                    value="Weather Information"
                                    data-nama="Weather Information"
                                    onchange="selectOption(this)">
                                Weather Information
                            </div>
                            <!-- endforeach; ?> -->
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="parameter" id="parameter">

            <div class="card fixed-bottom p-3 " style="z-index: 3;background-color: #000000;">
                <input type="hidden" class="form-control" name="number" value="<?= $number ?>">
                <div class="d-flex justify-content-end gap-2">
                    <button class="btn btn-outline-secondary" style="background-color:transparent;border: 1px solid #FFFFFF;color: #FFFFFF;font-size: 14px;font-weight: 600; border-radius: 10px;padding: 13.5px 12px;" onclick="window.location.href='<?= base_url('site/report/' . $url_akses)  ?>'">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #2C65EB;font-size: 14px;font-weight: 600;padding: 13.5px 18.5px;border-radius: 10px;border:none" onclick="document.getElementById('submit_type').value='continue'">Save &amp; Continue</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    function generateAnnualOptions() {
        const select = document.getElementById('annualInput');
        select.innerHTML = '<option value="">Select Year</option>';

        const currentYear = new Date().getFullYear();
        for (let i = 0; i < 10; i++) {
            const year = currentYear - i;
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            select.appendChild(option);
        }
    }

    generateAnnualOptions();
</script>
<script>
    const filterType = document.getElementById('filterType');
    const filterByCol = document.getElementById('filterByCol');
    const rightCol = document.getElementById('rightCol');

    const filterInput = document.getElementById('filterInput');

    const dailyInput = document.getElementById('dailyInput');
    const monthlyInput = document.getElementById('monthlyInput');
    const annualInput = document.getElementById('annualInput');

    const filterBadge = document.getElementById('filterBadge');
    const badgeText = document.getElementById('badgeText');
    const removeBtn = document.getElementById('removeFilter');

    /* ===============================
       FILTER CHANGE
    ================================ */
    filterType.addEventListener('change', function() {
        resetAll();

        if (!this.value) return;

        // layout
        filterByCol.classList.remove('col-md-12');
        filterByCol.classList.add('col-md-9');
        rightCol.classList.remove('d-none');
        filterInput.classList.remove('d-none');

        if (this.value === 'Daily') {
            dailyInput.classList.remove('d-none');
        }

        if (this.value === 'Monthly') {
            monthlyInput.classList.remove('d-none');
        }

        if (this.value === 'Annual') {
            annualInput.classList.remove('d-none');
        }
    });

    /* ===============================
       DAILY
    ================================ */
    dailyInput.addEventListener('change', function() {
        renderBadge(
            'Daily',
            `${this.value}`,
            this.value
        );
    });

    /* ===============================
       MONTHLY
    ================================ */
    monthlyInput.addEventListener('change', function() {
        const [year, month] = this.value.split('-');
        renderBadge(
            'Monthly',
            `${month}/${year}`,
            this.value
        );
    });

    /* ===============================
       ANNUAL
    ================================ */
    annualInput.addEventListener('change', function() {
        if (!this.value) return;
        renderBadge(
            'Annual',
            this.value,
            this.value
        );

    });

    /* ===============================
       BADGE
    ================================ */
    function renderBadge(type, label, value) {
        filterInput.classList.add('d-none');
        filterBadge.classList.remove('d-none');

        badgeText.textContent = label;

        document.getElementById('filter_type').value = type;
        document.getElementById('filter_value').value = value;
    }

    /* ===============================
       REMOVE BADGE
    ================================ */
    removeBtn.addEventListener('click', function() {
        filterBadge.classList.add('d-none');
        filterInput.classList.remove('d-none');

        dailyInput.value = '';
        monthlyInput.value = '';
        annualInput.value = '';

        document.getElementById('filter_type').value = '';
        document.getElementById('filter_value').value = '';
    });

    /* ===============================
       RESET
    ================================ */
    function resetAll() {
        dailyInput.classList.add('d-none');
        monthlyInput.classList.add('d-none');
        annualInput.classList.add('d-none');

        dailyInput.value = '';
        monthlyInput.value = '';
        annualInput.value = '';

        filterInput.classList.add('d-none');
        filterBadge.classList.add('d-none');

        rightCol.classList.add('d-none');
        filterByCol.classList.remove('col-md-9');
        filterByCol.classList.add('col-md-12');
    }
</script>


<script>
    let selected = [];

    function toggleDropdown() {
        document.getElementById("dropdownOptions").classList.toggle("d-none");
    }

    function selectOption(checkbox) {
        const id = checkbox.value;
        const nama = checkbox.dataset.nama;

        if (checkbox.checked) {
            if (!selected.some(item => item.id === id)) {
                selected.push({
                    id,
                    nama
                });
            }
        } else {
            selected = selected.filter(item => item.id !== id);
        }
        renderBadges();
    }

    function renderBadges() {
        const container = document.getElementById("selectedOptions");
        container.innerHTML = '';

        selected.forEach(item => {
            const badge = document.createElement("span");
            badge.className = "badge bg-secondary d-flex align-items-center gap-1";
            badge.innerHTML = `${item.nama} <span style="cursor:pointer;">&times;</span>`;
            badge.querySelector("span").onclick = () => removeBadge(item.id);
            container.appendChild(badge);
        });

        // simpan sebagai string (buat DB)
        document.getElementById("parameter").value =
            selected.map(item => item.nama).join(', ');
    }

    function removeBadge(id) {
        selected = selected.filter(item => item.id !== id);
        document.querySelector(`#dropdownOptions input[value="${id}"]`).checked = false;
        renderBadges();
    }
    document.addEventListener("DOMContentLoaded", function() {
        const existing = "<?= esc($existingParameter ?? '') ?>";

        if (existing) {
            const values = existing.split(',').map(v => v.trim());

            document.querySelectorAll('#dropdownOptions input[type="checkbox"]').forEach(cb => {
                if (values.includes(cb.value)) {
                    cb.checked = true;
                    selected.push({
                        id: cb.value,
                        nama: cb.dataset.nama
                    });
                }
            });

            renderBadges();
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const type = "<?= esc($existingFilterType ?? '') ?>";
        const value = "<?= esc($existingFilterValue ?? '') ?>";

        if (type && value) {
            filterType.value = type;
            filterType.dispatchEvent(new Event('change'));

            if (type === 'Daily') {
                dailyInput.value = value;
                dailyInput.dispatchEvent(new Event('change'));
            }

            if (type === 'Monthly') {
                monthlyInput.value = value;
                monthlyInput.dispatchEvent(new Event('change'));
            }

            if (type === 'Annual') {
                annualInput.value = value;
                annualInput.dispatchEvent(new Event('change'));
            }
        }
    });
</script>



<?= $this->endSection(); ?>