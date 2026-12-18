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
    <div class="col-md-10 mt-3" style="margin-bottom: 300px;">
        <iframe src="<?= base_url('site/report/preview/' . encrypt_url($report['id_report'])) . '/preview' ?>" width="100%" height="900px" frameborder="0"></iframe>
    </div>

    <div class="col-md-8 mt-3" style="margin-bottom: 250px;padding:18px;">
        <div class="card fixed-bottom p-3 " style="z-index: 3;background-color: #000000;">
            <input type="hidden" class="form-control" name="number" value="<?= $number ?>">
            <div class="d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary" style="background-color: #2C65EB;font-size: 14px;font-weight: 600;padding: 13.5px 18.5px;border-radius: 10px;border:none" onclick="window.location.href='<?= base_url('site/report/preview/' . encrypt_url($report['id_report'])) . '/preview' ?>'">Download</button>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>