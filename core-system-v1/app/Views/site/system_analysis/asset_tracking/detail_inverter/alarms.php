<style>
    .pica-alarm.active-tab {
        border: 1px solid #0B0B0D;
        background: #0B0B0D
    }

    .pica-alarm {
        border: 0;
    }

    .active-tab .content {
        color: #fff;
    }

    .content {
        color: #7E7E7E;
    }

    a:hover {
        color: inherit;
    }

    .dataTables_length label {
        color: #fff;
        font-size: 12px;
    }

    .dataTables_length select {
        background: #151418;
        color: #fff;
        border-radius: 6px;
        border: 1px solid #FFFFFF1A;
    }

    #table-alarm_wrapper .dataTables_paginate .paginate_button {
        color: #fff !important;
    }
</style>
<div class="row mb-4">
    <div class="col-md-12">

        <div class="card card-custom mb-2 " style="background-color: #151418; border: 1px solid #1D2129;border-radius:5px">
            <div class="head" style="background-color: #0B0B0D;padding:16px 12px;">
                <h5 style="font-weight: 500;font-size: 16px;color: #F8FAFC;margin-bottom:32px">Alarm Information</h5>
                <div class="d-flex justify-content-between">


                    <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
                        <div class="d-md-flex">
                            <div class="k-pica card pica-alarm active-tab" style="padding: 5px 10px; border-radius: 10px;" data-status="0">
                                <a class="content" href="javascript:void(0)" style="display: block; width: 100%; font-size: 12px;">
                                    <span style="font-weight: 500;">Active</span>
                                </a>
                            </div>
                            <div class="k-pica card pica-alarm" style="padding: 5px 10px; border-radius: 10px;" data-status="2">
                                <a class="content" href="javascript:void(0)" style="display: block; width: 100%; font-size: 12px;">
                                    <span>Pending</span>
                                </a>
                            </div>
                            <div class="k-pica card pica-alarm" style="padding: 5px 10px; border-radius: 10px;" data-status="1">
                                <a class="content" href="javascript:void(0)" style="display: block; width: 100%; font-size: 12px;">
                                    <span>History</span>
                                </a>
                            </div>
                        </div>

                    </div>
                    <button class="bg-transparent" style="align-self: anchor-center;border: 1px solid #FFFFFF1A;width: 24px;height: 24px;border-radius: 4px; padding: inherit;" data-bs-toggle="modal"
                        data-bs-target="#datePickerModal">
                        <img id="iconToggleTotalAlarm" src="<?= base_url('public/assets/icon/content/icon-filter-1.svg') ?>"
                            alt="" style="transition: 0.3s;transform: rotate(90deg);">
                    </button>
                </div>
            </div>
            <div class="table-responsive" style="border-radius: 5px;">
                <table id="table-alarm" class="table table-bordered m-0" style="border: 1px  solid #FFFFFF1A;border-radius: 5px;">
                    <thead style="background-color:#151418;">
                        <tr>
                            <th>Date</th>
                            <th>Alarm Title</th>
                            <th>Alarm Severity</th>
                            <th>Clearance Duration</th>
                            <th>Clearance Type</th>
                            <th style="display:none;">Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>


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
<div class="modal fade" id="correctiveModalInverter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="padding:18px">
            <div class="modal-header border-0 p-0">
                <h5 class="modal-title text-white" id="alarmDetailTitle">Detail Alarm</h5>
            </div>
            <form id="alarmClearForm" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div><label class="form-label font-weight-bold custom-label">Code</label><input id="alarmCode" type="text" class="form-control custom-form-control" readonly></div>
                    <div class="mt-3"><label class="form-label font-weight-bold custom-label">Cause</label><input id="alarmCause" type="text" class="form-control custom-form-control" readonly></div>
                    <div class="mt-3"><label class="form-label font-weight-bold custom-label">Suggestions</label><input id="alarmSuggestion" type="text" class="form-control custom-form-control" readonly></div>
                    <div class="mt-3"><label class="form-label font-weight-bold custom-label">Corrective Action</label><textarea id="alarmCorrection" name="correction_alarm" required class="form-control custom-form-control"></textarea></div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn border-0 btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="alarmClearButton" class="btn btn-danger">Clear Alarm</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(function() {
        var alarmRows = {};
        var selectedStatus = '0';
        var csrfName = <?= json_encode(csrf_token()) ?>;
        var csrfHash = <?= json_encode(csrf_hash()) ?>;

        function safe(v) {
            return $('<span>').text(v == null ? '' : String(v)).html();
        }

        // function badge(row) {
        //     var colors = {
        //         Critical: ['#E8171F80', '#E8171F33', '#E8171F'],
        //         Major: ['#F9A60280', '#F9A60233', '#F9A602'],
        //         Minor: ['#FB9A6A80', '#FB9A6A33', '#FB9A6A'],
        //         Warning: ['#FDB81380', '#FDB81333', '#FDB813']
        //     };
        //     var c = colors[row.severity] || ['#FFFFFF33', '#FFFFFF10', '#FFFFFF'];
        //     return '<button type="button" class="badge text-white badge-status alarm-open-modal" data-id="' + safe(row.id_alarm) + '" style="border:1px solid ' + c[0] + ';background:' + c[1] + ';cursor:pointer"><span style="color:' + c[2] + '">●</span> ' + safe(row.severity) + '</button>';
        // }
        
        function badge(row) {
            var colors = {
                Critical: ['#E8171F80', '#E8171F33', '#E8171F'],
                Major: ['#F9A60280', '#F9A60233', '#F9A602'],
                Minor: ['#FB9A6A80', '#FB9A6A33', '#FB9A6A'],
                Warning: ['#FDB81380', '#FDB81333', '#FDB813']
            };
        
            // Jika severity NULL atau kosong, tampilkan Unclassified
            var severity = row.severity == null
                ? ''
                : String(row.severity).trim();
        
            var severityLabel = severity !== ''
                ? severity
                : 'Unclassified';
        
            // Warna default abu-abu
            var c = colors[severity] || [
                '#85858580',
                '#85858533',
                '#858585'
            ];
        
            return '<button type="button" ' +
                'class="badge text-white badge-status alarm-open-modal" ' +
                'data-id="' + safe(row.id_alarm) + '" ' +
                'style="border:1px solid ' + c[0] +
                ';background:' + c[1] +
                ';cursor:pointer">' +
                '<span style="color:' + c[2] + '">●</span> ' +
                safe(severityLabel) +
                '</button>';
        }
        var table = $('#table-alarm').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            pageLength: 5,
            lengthMenu: [5, 25, 50, 100],
            lengthChange: true,
            info: false,
            autoWidth: false,
            order: [
                [0, 'desc']
            ],
            dom: 't<"dt-bottom"<"dt-length"l><"dt-pagination"p>>',
            ajax: {
                url: <?= json_encode(base_url('site/analysis/detailInverterAlarmAjax/' . $url_akses . '/' . encrypt_url($get_device['id_device']))) ?>,
                type: 'GET',
                data: function(d) {
                    d.status = selectedStatus;
                    d.start_year = <?= json_encode($filter['start_date'] ?? '') ?>;
                    d.end_year = <?= json_encode($filter['end_date'] ?? '') ?>;
                },
                dataSrc: function(json) {
                    alarmRows = {};
                    (json.data || []).forEach(function(r) {
                        alarmRows[String(r.id_alarm)] = r;
                    });
                    return json.data || [];
                }
            },
            columns: [{
                    data: 'created_at',
                    render: function(v, t, row) {
                        return t === 'display' ? safe(row.date_formatted) : v;
                    }
                },
                {
                    data: 'code_response',
                    // render: function(v) {
                    //     return safe(v);
                    // },
                     render: function(v, t, row) {
                        var code = row.code != null ? String(row.code).trim() : '';
                
                        return safe(v) + (code !== '' ? ' (' + safe(code) + ')' : '');
                    },
                    orderable: false
                },
                {
                    data: null,
                    render: function(v, t, row) {
                        return badge(row);
                    },
                    orderable: false
                },
                {
                    data: 'clearance_time',
                    render: function(v, t, row) {
                        return t === 'display' ? safe(row.clearance_formatted) : v;
                    },
                    orderable: false
                },
                {
                    data: 'clearance_type_label',
                    render: function(v) {
                        return safe(v);
                    },
                    orderable: false
                },
                {
                    data: 'status',
                    visible: false,
                    searchable: false,
                    orderable: false
                }
            ],
            language: {
                paginate: {
                    previous: 'Previous',
                    next: 'Next'
                }
            }
        });
        $('.pica-alarm').on('click', function() {
            $('.pica-alarm').removeClass('active-tab');
            $(this).addClass('active-tab');
            selectedStatus = String($(this).data('status'));
            table.page('first').draw('page');
        });
        $('#table-alarm').on('click', '.alarm-open-modal', function() {
            var row = alarmRows[String($(this).attr('data-id'))];
            if (!row) return;
            $('#alarmDetailTitle').text('Detail Alarm (' + (row.sn || '') + ')');
            $('#alarmCode').val(row.code || '');
            $('#alarmCause').val(row.cause || '');
            $('#alarmSuggestion').val(row.suggestion || '');
            $('#alarmCorrection').val(row.correction_alarm || '');
            $('#alarmClearForm').attr('action', row.clear_url || '');
            $('#alarmClearButton').toggle(Number(row.status) !== 1);
            $('#alarmCorrection').prop('required', Number(row.status) !== 1);
            if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(document.getElementById('correctiveModalInverter')).show();
            else $('#correctiveModalInverter').modal('show');
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // ===================== // YEAR PICKER (CUSTOME) // =====================
        function setupDatePicker(inputId, containerId, displayId, prevBtnId, nextBtnId, gridId) {

            let selectedDate = new Date(); // default today

            const input = document.getElementById(inputId);
            const container = document.getElementById(containerId);
            const display = document.getElementById(displayId);
            const prevBtn = document.getElementById(prevBtnId);
            const nextBtn = document.getElementById(nextBtnId);
            const grid = document.getElementById(gridId);

            function updateDisplay() {
                display.textContent = selectedDate.toLocaleDateString("en-US", {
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

            function daysInMonth(year, month) {
                return new Date(year, month + 1, 0).getDate();
            }

            function generateGrid() {
                grid.innerHTML = "";

                const year = selectedDate.getFullYear();
                const month = selectedDate.getMonth();
                const totalDays = daysInMonth(year, month);

                for (let day = 1; day <= totalDays; day++) {
                    const btn = document.createElement("button");
                    btn.textContent = day;
                    btn.className = "btn btn-outline-light border-0 text-white p-0";
                    btn.style.fontSize = "12px";
                    btn.addEventListener("click", () => {
                        updateInput(day);
                        container.style.display = "none";
                    });

                    grid.appendChild(btn);
                }
            }

            prevBtn.addEventListener("click", () => {
                selectedDate.setMonth(selectedDate.getMonth() - 1);
                updateDisplay();
                generateGrid();
            });

            nextBtn.addEventListener("click", () => {
                selectedDate.setMonth(selectedDate.getMonth() + 1);
                updateDisplay();
                generateGrid();
            });

            function show() {
                container.style.display = "block";
                updateDisplay();
                generateGrid();
            }

            input.addEventListener("click", show);
            input.parentElement.querySelector(".icon img")
                ?.addEventListener("click", show);

            return {
                reset: () => {
                    input.value = "";
                    selectedDate = new Date();
                    container.style.display = "none";
                },
                getValue: () => input.value
            };
        }
        const startDatePicker = setupDatePicker(
            "startYearInput",
            "startYearContainer",
            "yearDisplayStart",
            "prevYearStart",
            "nextYearStart",
            "yearGridStart"
        );

        const endDatePicker = setupDatePicker(
            "endYearInput",
            "endYearContainer",
            "yearDisplayEnd",
            "prevYearEnd",
            "nextYearEnd",
            "yearGridEnd"
        );
        document.getElementById("resetYears").addEventListener("click", () => {
            startDatePicker.reset();
            endDatePicker.reset();
        });
        // ===================== // SUBMIT BUTTON // =====================
        document.getElementById("submitYears").addEventListener("click", () => {
            document.getElementById("formStartYear").value = startDatePicker.getValue();
            document.getElementById("formEndYear").value = endDatePicker.getValue();
            document.getElementById("yearFilterForm").submit();
        });
    });
</script>