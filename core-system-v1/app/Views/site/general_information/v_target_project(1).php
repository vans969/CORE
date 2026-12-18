<div class="detail" style="margin-top: 18px;">
    <div class="col-md-12">
        <div class="card card-custom" style="background-color: #151418; border: 1px solid #1D2129; border-radius:10px">
            <div class="head" style="background-color: #0B0B0D; padding: 18px;">
                <h5 style="font-weight: 500;font-size: 16px;color: #F8FAFC;">Yearly Overview</h5>
                <div class="d-flex justify-content-between ">
                    <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
                        <div class="d-md-flex">
                            <div class="k-pica card" style="<?= ($no_0 == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                                <a href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/2/1') ?>" class="content" style="display: block; width: 100%; font-size: 12px;<?= ($no_0 == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                                    <span>Target</span>
                                </a>
                            </div>
                            <div class="k-pica card" style="<?= ($no_0 == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                                <a href="<?= base_url('site/Generalinformation/index/' . encrypt_url($url_akses) . '/2/2') ?>" class="content" style="display: block; width: 100%; font-size: 12px;<?= ($no_0 == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                                    <span>PR Target</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php if ($no_0 == 2): ?>
                        <button class="btn" style="background: #2C65EB; border: none; color: #FFFFFF; padding: 0 14px; height: 28px; display: flex; justify-content: center; align-items: center; border-radius: 6px; font-size: 10px; font-weight: 500; gap: 8px; transition: 0.2s; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModal" fdprocessedid="03hx2s">
                            Add Data
                            <img src="https://core.solar-archipelago.id/public/icon/WorkMS/ic-add.svg" style="width: 12px; height: 12px;">
                        </button>
                    <?php endif;  ?>

                </div>
            </div>

            <?php if ($no_0 == 1): ?>
                <div class="table-responsive">
                    <table class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;">
                        <thead style="background-color:#151418;">
                            <tr>
                                <th>Fiscal Year</th>
                                <th>Year</th>
                                <th>Energy target</th>
                                <th>Min. Energy Target</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // gunakan data baru dari controller
                            $rowsTarget = $get_target_year ?? [];

                            // =========================================================
                            // 0️⃣ RANGE TAHUN: dari COD project sampai tahun sekarang
                            // =========================================================
                            $cod_year     = (int) date('Y', strtotime($project['cod'] ?? date('Y-m-d')));
                            $current_year = (int) date('Y');

                            // =========================================================
                            // 1️⃣ Ambil semua tanggal (fallback kalau fiscal tidak ada)
                            // =========================================================
                            $dates = array_column($rowsTarget, 'tanggal');
                            sort($dates);

                            $base_date  = $dates[0] ?? ($project['cod'] ?? date('Y-m-d'));
                            $base_month = (int) date('m', strtotime($base_date));
                            $base_year  = (int) date('Y', strtotime($base_date));

                            // =========================================================
                            // 2️⃣ Tentukan fiscal start asli (ambil dari row target paling awal yang punya fiscal)
                            // =========================================================
                            $fiscal_start_year  = null;
                            $fiscal_start_month = null;

                            foreach ($rowsTarget as $row) {
                                if (!empty($row['fiscal'])) {
                                    $parts = explode('-', $row['fiscal']); // contoh: 2017-11
                                    $fiscal_start_year  = (int) ($parts[0] ?? 0);
                                    $fiscal_start_month = (int) ($parts[1] ?? 0);
                                    break;
                                }
                            }

                            // Kalau tidak ada fiscal, pakai base sebagai fallback
                            if (!$fiscal_start_year || !$fiscal_start_month) {
                                $fiscal_start_year  = $base_year;
                                $fiscal_start_month = $base_month;
                            }

                            // =========================================================
                            // 3️⃣ Mapping target by tahun (lookup cepat)
                            // =========================================================
                            $targetYearMap = [];
                            foreach ($rowsTarget as $row) {
                                $targetYearMap[(int) $row['tahun']] = $row;
                            }

                            // =========================================================
                            // 4️⃣ RULE fiscal:
                            // - b7ZRTA & RLbTfs => fiscal 12 bulan (Nov–Oct)
                            // - lainnya         => split (Nov–Dec, lalu Jan–Dec)
                            // =========================================================
                            $isSpecialFiscal = in_array($url_akses, ['b7ZRTA', 'RLbTfs'], true);

                            // FIX: untuk non-special, jangan sampai fiscal jadi 0 karena fiscal_start_year > cod_year
                            if (!$isSpecialFiscal && $fiscal_start_year > $cod_year) {
                                $fiscal_start_year = $cod_year;
                            }

                            // =========================================================
                            // 5️⃣ Loop tampil: dari tahun sekarang turun sampai COD year
                            // =========================================================
                            $no = 1;

                            for ($year = $current_year; $year >= $cod_year; $year--):

                                $t = $targetYearMap[$year] ?? null; // null kalau tidak ada target tahun tsb

                                // fiscal number mulai dari 1
                                // $fiscal_number = ($year - $fiscal_start_year) + 1;


                                // label periode fiscal
                                if ($isSpecialFiscal) {
                                    $fiscal_number = ($year - $fiscal_start_year) + 1;
                                    // SPECIAL: fiscal 12 bulan (contoh Nov 2025 – Oct 2026)
                                    $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                                    $end_date    = strtotime('+11 months', $start_date);
                                    $start_label = date('M Y', $start_date);
                                    $end_label   = date('M Y', $end_date);
                                } else {
                                    $fiscal_number = ($year - $fiscal_start_year);
                                    // OTHERS: split fiscal
                                    if ($year === $fiscal_start_year) {
                                        // contoh: Nov 2025 – Dec 2025
                                        $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                                        $end_date    = strtotime($year . '-12-01');
                                        $start_label = date('M Y', $start_date);
                                        $end_label   = date('M Y', $end_date);
                                    } else {
                                        // contoh: Jan 2026 – Dec 2026
                                        $start_label = 'Jan ' . $year;
                                        $end_label   = 'Dec ' . $year;
                                    }
                                }

                                // isi target: kalau tidak ada data => "-"
                                $plnTarget     = is_array($t) ? rupiah2($t['total_pln']) : '-';
                                $companyTarget = is_array($t) ? rupiah2($t['total_company']) : '-';
                            ?>
                                <tr onclick="window.location.href='<?= base_url('site/Generalinformation/detail_target_roject/'
                                                                        . encrypt_url($url_akses) . '/'
                                                                        . $no . '/'
                                                                        . $year) ?>'"
                                    style="cursor:pointer">

                                    <td><?= $fiscal_number ?> (<?= $start_label ?> – <?= $end_label ?>)</td>
                                    <td><?= $year ?></td>
                                    <td><?= $plnTarget ?></td>
                                    <td><?= $companyTarget ?></td>
                                </tr>
                            <?php
                                $no++;
                            endfor;
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($no_0 == 2): ?>
                <div class="table-responsive">
                    <table class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;">
                        <thead style="background-color:#151418;">
                            <tr>
                                <th>Year</th>
                                <th>PR Target</th>
                                <th>Up</th>
                                <th>Down</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pr as $p): ?>
                                <tr>
                                    <td>
                                        <?= $p['tahun'] ?>
                                    </td>
                                    <td><?= rupiah2($p['pr']) ?></td>
                                    <td><?= rupiah2($p['up']) ?></td>
                                    <td><?= rupiah2($p['down']) ?></td>
                                    <td style="display:flex; align-items:center; justify-content:center;">
                                        <div class="option" style="display:flex; gap:10px;">
                                            <img src="<?= base_url('public/assets/icon/navbar/ic-edit.svg') ?>"
                                                style="width:18px; height:18px; cursor:pointer;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal<?= $p['id_reference'] ?>"
                                                title="edit">

                                            <span style="color:#FFFFFF66;">|</span>

                                            <a href="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/delete/' . $p['id_reference']) ?>"
                                                class="btn-done-confirm"
                                                data-title="Delete PR"
                                                data-message="You’re about to delete this PR Target data. This action cannot be undone. Do you want to continue?">

                                                <img src="<?= base_url('public/assets/icon/navbar/ic-trash.svg') ?>"
                                                    style="width:18px; height:18px; cursor:pointer;"
                                                    title="Delete PR">
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="editModal<?= $p['id_reference'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
                                        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
                                            <form action="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/edit/' . $p['id_reference']) ?>" method="post" enctype="multipart/form-data">
                                                <input type="text" value="<?= $url_akses ?>" name="url_akses" hidden>
                                                <input type="text" value="<?= $p['id_reference'] ?>" name="id_reference" hidden>
                                                <div class="p-4">
                                                    <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                                                    <p class="text-muted mb-2" style="font-size:14px;">Edit your PR Target for this project</p>
                                                    <div class="mb-3">
                                                        <label class="form-label font-weight-bold custom-label">Tahun</label>
                                                        <select class="form-control custom-form-control" name="year" required style="max-height: 100px;overflow-y: auto;">
                                                            <option value="">Select Year</option>
                                                            <?php
                                                            $startYear   = 2015;
                                                            $currentYear = date('Y');
                                                            $endYear     = $currentYear + 30;

                                                            $selectedYear = isset($p['tahun']) ? $p['tahun'] : '';

                                                            for ($year = $startYear; $year <= $endYear; $year++):
                                                            ?>
                                                                <option value="<?= $year ?>" <?= ($year == $selectedYear ? 'selected' : '') ?>>
                                                                    <?= $year ?>
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label font-weight-bold custom-label">PR Target</label>
                                                        <input type="text"
                                                            class="form-control custom-form-control only-num-dot"
                                                            inputmode="decimal"
                                                            autocomplete="off"
                                                            name="pr"
                                                            value="<?= isset($p['pr']) ? $p['pr'] : '' ?>"
                                                            required
                                                            placeholder="Example : 27.85">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label font-weight-bold custom-label">Up</label>
                                                        <input type="text"
                                                            class="form-control custom-form-control only-num-dot"
                                                            inputmode="decimal"
                                                            autocomplete="off"
                                                            name="up"
                                                            value="<?= isset($p['up']) ? $p['up'] : '' ?>"
                                                            required
                                                            placeholder="Example : 27.85">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label font-weight-bold custom-label">Down</label>
                                                        <input type="text"
                                                            class="form-control custom-form-control only-num-dot"
                                                            inputmode="decimal"
                                                            autocomplete="off"
                                                            name="down"
                                                            value="<?= isset($p['down']) ? $p['down'] : '' ?>"
                                                            required
                                                            placeholder="Example : 27.85">
                                                    </div>

                                                    <div class="d-flex justify-content-end p-3 mt-2">
                                                        <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal Edit -->
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Modal Add -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:551px; width:100%;">
        <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
            <form action="<?= base_url('site/Generalinformation/managePR/' . $url_akses . '/add') ?>" method="post" enctype="multipart/form-data">
                <!-- <input type="text" value=" $url_akses ?>" name="url_akses" hidden> -->
                <div class="p-4">
                    <h5 class="text-white mb-1"><?= $project['nama_project'] ?></h5>
                    <p class="text-muted mb-2" style="font-size:14px;">Add your PR Target for this project</p>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Tahun</label>
                        <select class="form-control custom-form-control" name="year" required style="max-height: 100px;overflow-y: auto;">
                            <option value="">Select Year</option>
                            <?php
                            $startYear = 2015;
                            $currentYear = date('Y');
                            $endYear = $currentYear + 30;

                            for ($year = $startYear; $year <= $endYear; $year++):
                            ?>
                                <option value="<?= $year ?>" <?= ($year == $currentYear ? 'selected' : '') ?>>
                                    <?= $year ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">PR Target</label>
                        <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" value="" name="pr" required placeholder="Example : 27.85">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Up</label>
                        <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" value="" name=" up" required placeholder="Example : 27.85">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold custom-label">Down</label>
                        <input type="text" class="form-control custom-form-control only-num-dot" inputmode="decimal" autocomplete="off" name="down" required placeholder="Example : 27.85">
                    </div>

                    <div class="d-flex justify-content-end p-3 mt-2">
                        <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- Modal Add -->

<script>
    let alertCooldown = false;

    function showAlert() {
        if (!alertCooldown) {
            alert("Only numbers (0–9) and a dot (.) are allowed.");
            alertCooldown = true;
            setTimeout(() => alertCooldown = false, 800);
        }
    }

    document.addEventListener('input', function(e) {
        if (!e.target.classList.contains('only-num-dot')) return;

        let original = e.target.value;

        // Hapus karakter selain angka dan titik
        let cleaned = original.replace(/[^0-9.]/g, '');

        // Cegah lebih dari 1 titik
        let parts = cleaned.split('.');
        if (parts.length > 2) {
            cleaned = parts[0] + '.' + parts.slice(1).join('');
        }

        // Jika ada perubahan (berarti ada karakter salah)
        if (original !== cleaned) {
            showAlert();
            e.target.value = cleaned;
        }
    });
</script>