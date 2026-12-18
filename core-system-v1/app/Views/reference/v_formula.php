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
        vertical-align: middle;
        text-align: center;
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
                    <a class="content" href="<?= base_url('reference/glossary/index/en') ?>" style="display: block; width: 100%; font-size: 12px; <?= ($no == 1) ? 'color: #fff;' : 'color: #7E7E7E;' ?> ">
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
        </div>
    </div>
</div>

<div class="row">
    <div class="card p-0" style="background: none;border:1px solid #E9EAEB1A;border-radius: 10px 10px 0 0;margin-bottom:200px;">
        <div class="table-responsive" style="border-radius: 10px 10px 0 0;">
            <table class="table table-bordered  m-0" style="border: 1px #E9EAEB1A;">
                <thead style="background-color:#1E201E;">
                    <tr>
                        <th>No.</th>
                        <th>Parameter</th>
                        <th style="width: 70%;">Definition</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>PR</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_pr.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>CF</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_cf.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>UH</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_uh.png') ?>" alt="PR" style="height:15px;max-height:15px;"></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>SH</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_sh.png') ?>" alt="PR" style="height:15px;max-height:15px;"></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>EAF</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_eaf.png') ?>" alt="PR" style="height:35px;max-height:35px;"></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>EFOR</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_efor.png') ?>" alt="PR" style="height:20px;max-height:20px;"></td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Mean Time Between Failure</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_mtbf.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Mean Time To Repair (MTTR)</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_mttr.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Failure Rate</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_fr.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>Inherent / Technical Availability</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_ta.png') ?>" alt="PR" style="height:40px;max-height:40px;"></td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>Reability</td>
                        <td><img src="<?= base_url('public/assets/icon/formula/formula_reability.png') ?>" alt="PR" style="height:20px;max-height:20px;"></td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>






<?= $this->endSection(); ?>