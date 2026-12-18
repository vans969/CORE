<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .table thead th {
        color: #858585;
        font-weight: 500;
        font-size: 12px;
        line-height: 18px;
        padding: 27px 10px;
        text-align: center;
    }

    .table tbody tr td {
        font-weight: 500;
        font-size: 12px;
        padding: 17px 10px;
        color: #FFFFFF;
        line-height: 18px;
        background-color: #0b0b0d;
    }

    .table tbody tr td:first-child {
        text-align: center;
        vertical-align: middle;
    }

    .table-dark-custom {
        background-color: #1c1c1c;
    }

    .table-dark-custom th,
    .table-dark-custom td {
        vertical-align: middle;
        color: #ddd;
    }

    h1 {
        font-weight: 700;
        font-size: 32px;
    }
</style>

<div class="row ">
    <div class="col-md-12">
        <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
            <div class="d-md-flex">
                <div class="k-pica card" style="<?= ($no == 1) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('reference/glossary') ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span style="font-weight: 500;">Glossary</span>
                    </a>
                </div>
                <div class="k-pica card" style="<?= ($no == 2) ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                    <a class="content" href="<?= base_url('reference/formula') ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no == 2) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                        <span>Formula</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-start">
            <div class="header-dashboard">
                <h1 class="text-white" style="margin:18px 0;">
                    <?= $subtitle ?>
                </h1>
            </div>
            <div class="card card-pica d-inline-block d-md-block" style="padding: 8px; border-radius: 8px;width:max-content;background-color:rgba(21, 20, 24, 1);">
                <div class="d-md-flex">
                    <div class="k-pica card" style="<?= ($no_ == 'en') ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>  ;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= base_url('reference/glossary/index/en') ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no_ == 'en') ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span style="font-weight: 500;">English</span>
                        </a>
                    </div>
                    <div class="k-pica card" style="<?= ($no_ == 'id') ? 'border:1px solid #0B0B0D;background: #0B0B0D' : 'border: 0;'; ?>   ;padding: 5px 10px; border-radius: 10px;">
                        <a class="content" href="<?= base_url('reference/glossary/index/id') ?>" style="display: block; width: 100%; font-size: 12px;<?= ($no_ == 'id') ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
                            <span>Indonesia</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="card p-0" style="background: none;border:1px solid #E9EAEB1A;border-radius: 10px 10px 0 0;margin-bottom:200px">
        <?php if ($no_ == 'en'): ?>
            <div class="table-responsive" style="border-radius: 10px 10px 0 0;">
                <table class="table table-bordered align-center m-0" style="border: 1px #E9EAEB1A;">
                    <thead style="background-color:#1E201E;">
                        <tr>
                            <th>No.</th>
                            <th>Parameter</th>
                            <th>Definition</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Equivalent Availability Factor (EAF)</td>
                            <td>Power plant readiness factor. EAF is the ratio obtained from the readiness of the power plant to operate (either in standby or operational conditions) divided by time.</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Equivalent Forced Outage Rate (EFOR)</td>
                            <td>The level of unpreparedness of the generating unit due to forced outages caused by equipment failure and derating.</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Planned Outage Hour (POH)</td>
                            <td>The ratio of the number of hours of planned outages to the total number of hours in a given period. This figure shows the percentage of power plant units affected by maintenance, inspection, and overhaul during a given period.</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Maintenance Outage Hour (MOH)</td>
                            <td>The ratio of the number of hours of planned power plant outages (maintenance outages) to the total number of hours in a given period. This figure shows the percentage of power plant conditions resulting from repairs carried out during a given period.</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Forced Outage Hour (FOH)</td>
                            <td>The ratio of the number of forced out-of-service hours (FOH) to the total number of hours in a given period.</td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>Period Hour (PH)</td>
                            <td>This is the number of hours the generator operates within a certain period.</td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>Service Hour (SH)</td>
                            <td>This is the number of hours that the active generator has been in operation, used by RSH or Outage.</td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>Reserve Shutdown Hour (RSH)</td>
                            <td>This is the number of power plants that are not operating because they are not permitted to connect to the grid for economic or other reasons.</td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td>Unavailable Hour (UH)</td>
                            <td>This is the number of hours that the power plant is not operating due to forced outages, maintenance outages, and/or planned outages.</td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td>Performance Ratio (PR)</td>
                            <td>Production Energy Ratio to theoretical energy potential calculations.</td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td>Capacity Factor (CF)</td>
                            <td>The ratio between total net production and the net capacity of the generating unit multiplied by the hours of a specific period.</td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td>Mean Time Between Failure (MTBF)</td>
                            <td>The average time between failures that occur in repairable components.</td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td>Mean Time to Repair (MTTR)</td>
                            <td>The average time required to repair a component from the moment it breaks down until it is back in normal operation.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php elseif ($no_ == 'id'): ?>
            <div class="table-responsive" style="border-radius: 10px 10px 0 0;">
                <table class="table table-bordered align-center m-0" style="border: 1px #E9EAEB1A;">
                    <thead style="background-color:#1E201E;">
                        <tr>
                            <th>No.</th>
                            <th>Parameter</th>
                            <th>Definisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Equivalent Availability Factor (EAF)</td>
                            <td>Faktor kesiapan pembangkit listrik. EAF adalah rasio yang diperoleh dari tingkat kesiapan pembangkit listrik untuk beroperasi (baik dalam kondisi siaga maupun operasional) dibagi dengan waktu.</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Equivalent Forced Outage Rate (EFOR)</td>
                            <td>Tingkat ketidaksiapan unit pembangkit akibat pemadaman paksa yang disebabkan oleh kegagalan peralatan dan penurunan kapasitas.</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Planned Outage Hour (POH)</td>
                            <td>Rasio antara jumlah jam pemadaman terjadwal dengan jumlah jam total dalam periode tertentu. Angka ini menunjukkan persentase unit pembangkit listrik yang terkena dampak pemeliharaan, inspeksi, dan perbaikan besar selama periode tertentu.</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Maintenance Outage Hour (MOH)</td>
                            <td>Rasio antara jumlah jam pemadaman pembangkit listrik yang direncanakan (pemadaman untuk pemeliharaan) dengan jumlah jam total dalam periode tertentu. Angka ini menunjukkan persentase waktu operasional pembangkit listrik yang disebabkan oleh kegiatan perbaikan yang dilakukan selama periode tersebut.</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Forced Outage Hour (FOH)</td>
                            <td>Rasio antara jumlah jam pemeliharaan paksa (FOH) dengan jumlah total jam dalam periode tertentu.</td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>Period Hour (PH)</td>
                            <td>Ini adalah jumlah jam pengoperasian generator dalam periode tertentu.</td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>Service Hour (SH)</td>
                            <td>Ini adalah jumlah jam generator yang aktif telah beroperasi, baik digunakan oleh RSH maupun saat terjadi pemadaman.</td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>Reserve Shutdown Hour (RSH)</td>
                            <td>Ini adalah jumlah pembangkit listrik yang tidak beroperasi karena tidak diizinkan untuk terhubung ke jaringan listrik, baik karena alasan ekonomi maupun alasan lain.</td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td>Unavailable Hour (UH)</td>
                            <td>Ini adalah jumlah jam di mana pembangkit listrik tidak beroperasi akibat pemadaman paksa, pemadaman untuk pemeliharaan, dan/atau pemadaman terjadwal.</td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td>Performance Ratio (PR)</td>
                            <td>Perbandingan Energi Produksi dengan perhitungan potensi energi teoretis.</td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td>Capacity Factor (CF)</td>
                            <td>Rasio antara produksi bersih total dan kapasitas bersih unit pembangkit yang dikalikan dengan jumlah jam pada periode tertentu.</td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td>Mean Time Between Failure (MTBF)</td>
                            <td>Waktu rata-rata antara terjadinya kegagalan pada komponen yang dapat diperbaiki.</td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td>Mean Time to Repair (MTTR)</td>
                            <td>Waktu rata-rata yang dibutuhkan untuk memperbaiki suatu komponen, mulai dari saat komponen tersebut mengalami kerusakan hingga kembali beroperasi secara normal.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>






<?= $this->endSection(); ?>