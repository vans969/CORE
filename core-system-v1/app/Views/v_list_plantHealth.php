<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .btn-modal {
        background: transparent;
        border: 2px solid #ffffff1a;
        color: #929498;
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 6px;
        height: 36px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .btn-blue {
        background-color: #2C65EB;
        /* biru default, bisa kamu ganti */
        color: #fff;
        font-size: 14px;
        padding: 8px 16px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s ease-in-out;
        border: none;
    }

    .btn-blue:hover {
        background-color: #1d4ed8;
        /* biru lebih gelap saat hover */
    }

    .pagination {
        /* background-color: #111; */
        /* warna bg sama seperti container */
        border: none;
    }

    .pagination .page-link {
        background-color: #1c1c1c;
        color: #ddd;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        /* kontrol ukuran tombol */
        min-width: 40px;
        /* biar semua sama lebar */
        text-align: center;
    }

    .pagination .page-item.active .page-link {
        background-color: #444;
        /* warna berbeda */
        color: #fff;
        border: 1px solid #666;
        box-shadow: none;
        /* hilangkan efek shadow */
        transform: none;
        /* hilangkan efek scaling */
    }




    .table thead th {
        color: #858585;
        font-weight: 600;
        font-style: SemiBold;
        font-size: 12px;
        line-height: 18px;
        letter-spacing: 0%;
    }

    .table tbody tr td {
        font-weight: 600;
        font-style: SemiBold;
        font-size: 12px;
        padding: 20px;
        color: rgba(255, 255, 255, 1);
        line-height: 18px;
        letter-spacing: 0%;

    }


    /* Pagination di tengah */
    #table-style-ok_wrapper .dataTables_paginate {
        text-align: center !important;
        float: none !important;
        margin-top: 20px;
        color: white;
    }

    /* Tombol pagination */
    #table-style-ok_wrapper .dataTables_paginate .paginate_button {
        display: inline-block;
        min-width: 32px;
        padding: 6px 12px;
        margin: 2px;
        text-align: center;
        border-radius: 6px;
        background: transparent;
        color: #fff !important;
        font-size: 12px;
        transition: all 0.2s;
        cursor: pointer;
    }

    /* Hover effect */
    #table-style-ok_wrapper .dataTables_paginate .paginate_button:hover {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
    }

    /* Tombol aktif */
    #table-style-ok_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(360deg, #222126 0%, #111115 100%) !important;
        color: #fff !important;
        font-weight: bold;
    }

    /* Disabled */
    #table-style-ok_wrapper .dataTables_paginate .paginate_button.disabled {
        color: #888 !important;
        background: transparent !important;
        cursor: not-allowed;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        background: #0A0D120D;
        color: #ffff;
        padding: 4px 12px;
        border-radius: 6px;
        border: 1px solid #FFFFFF1A;
        font-size: 12px;
        font-weight: 500;
        gap: 5px;
    }

    .badge-status .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
</style>

<div class="page-header d-print-none">
    <div class="row mb-3">
        <div class="col-12">
            <nav class="breadcrumb-nav" style="display: flex; align-items: center; gap: 6px; font-size: 12px;">
                <a href="<?= base_url('Home') ?>" style="text-decoration: none; color: #535862;">Dashboard</a>
                <img src="<?= base_url('public/icon/csms/ic-chevron-putih.svg') ?>" alt="">
                <a href="#" style="text-decoration: none; color: #ffff;">Plant Health List</a>
            </nav>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <div class="row align-items-center">
                    <div class="col-8">
                        <span style="font-size: 28px; color: #ffff; font-weight: 600; line-height: 54px; margin-bottom: 0px; display: flex; align-items: center; gap: 10px;">
                            Plant Health List
                        </span>
                        <p class="sub-title">
                            <?php if ($filterInfo['filter_by'] === 'Yearly'): ?>
                                This page contains Plant Health data for
                                <?= esc($filterInfo['year']) ?>
                            <?php else: ?>
                                This page contains Plant Health data for the period
                                <?= esc($filterInfo['start_year']) ?>–<?= esc($filterInfo['end_year']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-4 d-flex justify-content-end align-items-center mt-5 gap-3">

                        <!-- BUTTON EXPORT -->
                        <a href="<?= base_url(
                                        'Home/exportPlantHealth?filter_by=' . ($filterInfo['filter_by'] ?? 'Yearly') .
                                            (
                                                ($filterInfo['filter_by'] ?? 'Yearly') === 'Custom'
                                                ? '&start_year=' . ($filterInfo['start_year'] ?? '') . '&end_year=' . ($filterInfo['end_year'] ?? '')
                                                : '&year=' . ($filterInfo['year'] ?? date('Y'))
                                            )
                                    ) ?>" target="_blank"
                            class="btn btn-sm btn-outline-light d-flex align-items-center gap-2"
                            style="background: linear-gradient(135deg, #222126, #111115); 
                                   border: 1px solid #FFFFFF29; 
                                   color: #FFFFFF; 
                                   padding: 0 12px; 
                                   border-radius: 6px; 
                                   font-size: 12px;
                                   font-weight: 500;
                                   height: 38px;
                                   transition: 0.3s;">

                            <span>Export to Excel</span>

                            <img src="<?= base_url('public/assets/icon/navbar/ic-export.svg') ?>"
                                alt="Export"
                                style="width:16px; height:16px;" />
                        </a>

                        <!-- BUTTON FILTER -->
                        <button class="btn btn-sm btn-outline-light"
                            style="background: linear-gradient(135deg, #222126, #111115); 
                                   border: 1px solid #FFFFFF29; 
                                   color: #FFFFFF; 
                                   padding: 0; 
                                   border-radius: 6px; 
                                   font-size: 12px;
                                   font-weight: 500;
                                   width: 38px;
                                   height: 38px;
                                   display: flex;
                                   justify-content: center;
                                   align-items: center;
                                   transition: 0.3s;"
                            data-bs-toggle="modal"
                            data-bs-target="#filterModal">

                            <img src="<?= base_url('public/assets/icon/navbar/ic-filter.svg') ?>"
                                alt="Filter"
                                style="width:18px; height:18px;" />
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="line-class">
    <div class="col-12 mt-3">
        <div class="card card-custom mb-2 mt-2 border-0 p-0" style="background: transparent;">
            <div class="card pb-0" style="background: transparent;">
                <div class="table-responsive" style="border-radius: 0 0 8px 8px;">
                    <table class="table align-middle"
                        style="border-collapse: collapse; width: 100%; border: 1px solid #1D2129;">
                        <thead>
                            <tr>
                                <th style="width: 322px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Site Name</th>
                                <!--<th style="width: 140px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Reliability</th>-->
                                <th style="width: 200px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Energy Achievement</th>
                                <th style="width: 140px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">PR</th>
                                <th style="width: 140px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">EAF</th>

                                <th style="width: 200px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Health Percentage</th>
                                <th style="width: 200px; background:#101015; color:#717680; height:44px; font-size:12px; font-weight:500; text-align:left; vertical-align:middle; border:1px solid #1D2129;">Health Category</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $i = 0;
                            foreach ($plantHealthdatafix as $d):
                                $bg = ($i % 2 == 0) ? "#121316" : "#16171B";
                                $score  = (float) ($d['plant_health'] ?? 0);
                                $status = plantHealthStatus($score);
                            ?>
                                <tr style="background: <?= $bg ?>; cursor:pointer;"
                                    onmouseover="this.style.backgroundColor='#2A2A30';"
                                    onmouseout="this.style.backgroundColor='<?= $bg ?>';"
                                    onclick="window.location='<?= base_url('site/overview/index/' . $d['url_akses']) ?>'">
                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= $d["nama_project"] ?></td>

                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= formatDecimal($d["energy_achievement"]) ?>%</td>
                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= formatDecimal($d['pr']) ?>%</td>
                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= formatDecimal($d["eaf"]) ?>%</td>
                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;"><?= formatDecimal($d["plant_health"]) ?>%</td>
                                    <td style="text-align:left;font-weight:500;height:64px;font-size:12px;color:#fff;border:1px solid #1D2129;">
                                        <span class="badge-status">
                                            <span class="dot" style="background-color: <?= esc($status['color']) ?>;">
                                            </span>
                                            <?= esc($status['label']) ?>
                                        </span>
                                    </td>

                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 677px;">
        <div class="modal-content" style="background-color: #161616; border: 1px solid #FFFFFF1A; border-radius: 8px; padding: 24px;">
            <form action="<?= base_url('Home/plantHealth') ?>" method="post">
                <p class="mb-0" style="font-size: 18px; font-weight: 600; color: #FFFFFF;">Filter Data</p>
                <p class="mb-4" style="font-size: 14px; color: #8A8A8A;">Fill out this form to filter data</p>

                <!--<div class="mb-3">-->
                <!--    <label class="form-label text-white" style="font-size: 14px;">Filter By</label>-->
                <!--    <select class="form-select custom-form-control" id="filterBy" name="filter_by" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">-->
                <!--        <option value="Yearly">Yearly</option>-->
                <!--        <option value="Custom">Custom</option>-->
                <!--    </select>-->
                <!--</div>-->

                <!--<div id="formYearly" class="mb-3">-->
                <!--    <label class="form-label text-white" style="font-size: 14px;">Select Year</label>-->
                <!--    <select class="form-select custom-form-control" id="selectYear" name="year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">-->
                <!--    </select>-->
                <!--</div>-->

                <!--<div id="formCustom" class="mb-3 d-none">-->
                <!--    <div class="row">-->
                <!--        <div class="col-6">-->
                <!--            <label class="form-label text-white" style="font-size: 14px;">Start Year</label>-->
                <!--            <select class="form-select custom-form-control select-start-year" name="start_year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">-->
                <!--            </select>-->
                <!--        </div>-->
                <!--        <div class="col-6">-->
                <!--            <label class="form-label text-white" style="font-size: 14px;">End Year</label>-->
                <!--            <select class="form-select custom-form-control select-end-year" name="end_year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">-->
                <!--            </select>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->

                <!--<div class="d-flex justify-content-between align-items-center mt-4">-->
                <!--    <button type="reset" id="btnReset" style="background: none; border: none; color: #2C65EB; font-size: 14px;">Reset</button>-->
                <!--    <div>-->
                <!--        <button type="button" class="btn text-secondary me-2" data-bs-dismiss="modal">Cancel</button>-->
                <!--        <button type="submit" class="btn btn-primary" style="background: #2C65EB; border: none; padding: 8px 32px; border-radius: 8px;">Submit</button>-->
                <!--    </div>-->
                <!--</div>-->

                <div id="formYearly" class="mb-3">
                    <label class="form-label text-white" style="font-size: 14px;">Select Year</label>
                    <select class="form-select custom-form-control" id="selectYear" name="year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">
                    </select>
                </div>

                <div id="formCustom" class="mb-3 d-none">
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label text-white" style="font-size: 14px;">Start Year</label>
                            <select class="form-select custom-form-control select-start-year" name="start_year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white" style="font-size: 14px;">End Year</label>
                            <select class="form-select custom-form-control select-end-year" name="end_year" style="background-color: #1c1c1c; color: white; border: 1px solid #333;">
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <button type="reset" id="btnReset" style="background: none; border: none; color: #2C65EB; font-size: 14px;">Reset</button>
                    <div>
                        <button type="button" class="btn text-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="background: #2C65EB; border: none; padding: 8px 32px; border-radius: 8px;">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBy = document.getElementById('filterBy');
        const formYearly = document.getElementById('formYearly');
        const formCustom = document.getElementById('formCustom');

        const selectYear = document.getElementById('selectYear');
        const selectStart = document.querySelector('.select-start-year');
        const selectEnd = document.querySelector('.select-end-year');
        const btnReset = document.getElementById('btnReset');

        // 1. Fungsi Generate Tahun (5 tahun ke belakang)
        function populateYears() {
            const currentYear = new Date().getFullYear();
            let options = '';
            for (let i = 0; i < 5; i++) {
                const year = currentYear - i;
                options += `<option value="${year}">${year}</option>`;
            }

            if (selectYear) selectYear.innerHTML = options;
            if (selectStart) selectStart.innerHTML = options;
            if (selectEnd) selectEnd.innerHTML = options;
        }

        populateYears();

        // 2. Logika Toggle Form: hanya aktif jika filterBy tersedia
        // (pada tampilan sekarang, elemen filterBy masih dikomentari)
        if (filterBy && formYearly && formCustom) {
            filterBy.addEventListener('change', function() {
                if (this.value === 'Yearly') {
                    formYearly.classList.remove('d-none');
                    formCustom.classList.add('d-none');
                } else {
                    formYearly.classList.add('d-none');
                    formCustom.classList.remove('d-none');
                }
            });
        }

        // 3. Logika Reset: tetap berjalan meski filterBy tidak tersedia
        if (btnReset) {
            btnReset.addEventListener('click', function() {
                if (filterBy) filterBy.value = 'Yearly';
                if (formYearly) formYearly.classList.remove('d-none');
                if (formCustom) formCustom.classList.add('d-none');
            });
        }
    });
</script>

<?= $this->endSection(); ?>