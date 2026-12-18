<div class="detail" style="margin-top: 18px;">
    <div class="col-md-12">
        <div class="card card-custom" style="background-color: #151418; border: 1px solid #1D2129; border-radius:10px">
            <!-- <div class="head" style="background-color: #0B0B0D; padding: 18px;"> -->
            <!-- <h5 style="font-weight: 500;font-size: 16px;color: #F8FAFC;">Yearly Overview</h5> -->
            <!-- </div> -->
            <div class="col-md-3">
                <button class="btn" style="background: #2C65EB; border: none; color: #FFFFFF; padding: 0 14px; height: 28px; display: flex; justify-content: center; align-items: center; border-radius: 6px; font-size: 10px; font-weight: 500; gap: 8px; transition: 0.2s; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModal" fdprocessedid="03hx2s">
                    Add Data
                    <img src="https://core.solar-archipelago.id/public/icon/WorkMS/ic-add.svg" style="width: 12px; height: 12px;">
                </button>
            </div>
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
                                                    <select class="form-control custom-form-control" name="year" required>
                                                        <option value="">Select Year</option>
                                                        <?php
                                                        $startYear   = 2015;
                                                        $currentYear = date('Y');
                                                        $endYear     = $currentYear + 10;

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
                        <select class="form-control custom-form-control" name="year" required>
                            <option value="">Select Year</option>
                            <?php
                            $startYear = 2015;
                            $currentYear = date('Y');
                            $endYear = $currentYear + 10;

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