<div class="detail" style="margin-top: 18px;">
    <h3 style="font-weight: 600;font-size: 18px;color:#F8FAFC">PV System Information</h3>
    <div class="col-md-12" style="margin-top: 18px;">
        <div class="table-responsive" style="border-radius: 5px;">
            <table class="table table-bordered m-0 detail-inverter" style="border: 1px  solid #FFFFFF1A; border-radius: 10px;">
                <tbody>
                    <tr>
                        <td>
                            <h5>Power Plant Name</h5>
                            <span><?= $project['detail_nama'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Site ID</h5>
                            <span><?= $project['initial'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>Commercial Operation Date</h5>
                            <span><?= date('d/m/Y', strtotime($project['cod']?? '-')) ?></span>
                        </td>
                        <!--<td>-->
                        <!--    <h5>Site Area (m²)</h5>-->
                        <!--    <span><?= $project['site_area'] ?? '-' ?></span>-->
                        <!--</td>-->
                      <td>
                        <h5>Module Area (m²)</h5>
                        <span>
                            <?= isset($project['modul_area']) && is_numeric($project['modul_area']) 
                                ? number_format($project['modul_area'], 2, ',', '.') 
                                : '-' ?>
                        </span>
                    </td>
                        <td>
                            <h5>Coordinate</h5>
                            <span>
                                <?= $project['latitude'] ?? '-' ?>, <?= $project['longitude'] ?? '-' ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="5">
                            <h5>Address</h5>
                            <span>
                                <?= $project['address'] ?? '-' ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Power Plant Capacity</h5>
                            <span><?= isset($project['pv_capacity']) ? number_format((float)$project['pv_capacity'], 2, ',', '.') . ' kWp' : '-' ?></span>
                        </td>
                        <td>
                            <h5>PV System Type</h5>
                            <span><?= $project['pv_system'] ?? '-' ?></span>
                        </td>
                        <td>
                            <h5>PV Mounting Information</h5>
                            <!-- <span>Roof Mounted @ SOEASY</span> -->
                            <span><?= $project['mounting_system'] ?? '-' ?></span>
                        </td>
                        <td colspan="2">
                            <h5>PV Module Information</h5>
                            <!-- <span>453 pcs @ Trinasolar 665 Wp</span> -->
                            <span><?= $project['solar_module'] ?? '-' ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <h5>Inverter Information</h5>
                            <span>
                                <!-- 2 pcs @ Huawei SUN2000 100 KTL<br>
                                1 pcs @ Huawei SUN2000 50 KTL -->
                                <?= $project['inverter_type'] ?? '-' ?>
                            </span>
                        </td>
                        <td colspan="2">
                            <h5>Total Inverter Capacity</h5>
                            <span><?= number_format($project['inverter_capacity'], 2, ',', '.').' kWac' ?? '-' ?></span>
                        </td>
                    </tr>
                    <?php if ($pv_system == 'Hybrid'): ?>
                        <tr>
                            <td colspan="3">
                                <h5>BESS Information</h5>
                                <span>
                                    <?= $project['bess_information'] ?? '-' ?>
                                </span>
                            </td>
                            <td colspan="2">
                                <h5>Total BESS Capacity</h5>
                                <span>
                                    <?php
                                        $value = $project['bess_capacity'] ?? null;

                                        if (!empty($value)) {

                                            // ambil angka saja
                                            preg_match('/[\d.]+/', $value, $match);
                                            $number = isset($match[0]) ? (float)$match[0] : 0;

                                            // format angka
                                            $formatted = number_format($number, 2, ',', '.');

                                            // cek unit
                                            // if (stripos($value, 'kwh') !== false) {
                                            //     echo $formatted . ' kWh';
                                            // } else {
                                                echo $formatted .' kWh'; // kalau memang tidak ada unit
                                            // }

                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($user_operator)): ?>
    <div class="row" style="margin-top: 25px;">
        <?php foreach ($user_operator as $op): ?>
            <div class="col-4">
                <div class="card-custom">
                    <div class="body d-flex align-items-center">
                        <div style="margin-right: 24px;">
                            <img src="<?= base_url('public/icon/general-project/ic-avatar-operator.svg') ?>" alt="Operator Icon" style="width: 50px; height: auto;">
                        </div>
                        <div>
                            <p style="color: #858585; font-size: 12px; font-weight: 500;margin: 0;">Operator Name</p>
                            <span style="display: block; color: #FFFFFF; font-size: 12px; font-weight: 500;margin-top: 8px;">
                                <?= $op['nama_user'] ?>
                            </span>
                            <span style="display: block; color: #858585; font-size: 10px; font-weight: 400;margin-top: 3px;">
                                <?= ($op['id_jabatan']==12) ? 'Head Operator' : 'Staff Operator' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>