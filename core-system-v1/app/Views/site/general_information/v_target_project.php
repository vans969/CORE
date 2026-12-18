<style>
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
    
    .dataTables_paginate.paging_simple_numbers{
        background: #16171B !important;
        border-radius: 0 0 8px 8px!important;
        width: 100%!important;
        text-align: center!important;
    }
    #targetTable_next::after{
        content: '→' !important;
    }
    #targetTable_previous::before{
        content: '←' !important;
    }
    #targetTable_wrapper .paginate_button.next{
        float: right!important;
    }
    #targetTable_wrapper .paginate_button.previous{
        float: left!important;
    }
    
    #targetTable_wrapper .paginate_button {
        color:#fff!important;
    }
    table.dataTable tbody th, table.dataTable tbody td{
        padding: 17px 0 !important;
    }
    .table-bordered > :not(caption) > * > * {
        border-width: 1px 1px !important;
    }
    .table > :not(:last-child) > :last-child > * {
        border-bottom-color: rgba(0, 0, 0, 0.3) !important;
    }
    table.dataTable thead th{
        text-align: center!important;
    }
</style>
<div class="detail" style="margin-top: 18px;">
    <div class="col-md-12">
        <div class="card card-custom" style="background-color: #151418; border: 1px solid #1D2129; border-radius:10px">
            <div class="head" style="background-color: #0B0B0D; padding: 18px;">
                <h5 style="font-weight: 500;font-size: 16px;color: #F8FAFC;">Yearly Overview</h5>

            </div>

            <div class="table-responsive">
                <table class="table table-bordered m-0" style="border: 1px solid #FFFFFF1A; border-radius: 10px;" id='targetTable'>
                    <thead style="background-color:#151418;">
                        <tr>
                            <th>Fiscal Year</th>
                            <th>Min. Energy Target</th>
                            <th>Energy Target</th>
                            <th>PR Target</th>
                            <!--<th>Up</th>-->
                            <!--<th>Down</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($yearly_overview ?? []) as $row): ?>
                            <tr onclick="window.location.href='<?= base_url(
                                                                    'site/Generalinformation/detail_target_roject/' .
                                                                        encrypt_url($url_akses) . '/' .
                                                                        $row['no'] . '/' .
                                                                        $row['year']
                                                                ) ?>'" style="cursor:pointer">
                                <td><?= esc($row['fiscal_label']) ?></td>
                                <td><?= $row['min_energy_target'] !== null ? rupiah2($row['min_energy_target']) : '-' ?></td>
                                <td><?= $row['energy_target'] !== null ? rupiah2($row['energy_target']) : '-' ?></td>
                                <td><?= $row['pr_target'] !== null ? rupiah2($row['pr_target']) : '-' ?></td>
                                <!--<td> $row['up'] !== null ? rupiah2($row['up']) : '-' ?></td>-->
                                <!--<td> $row['down'] !== null ? rupiah2($row['down']) : '-' ?></td>-->
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<script>
     $(document).ready(function () {
        const table = $('#targetTable').DataTable({
            paging: true,
            pageLength: 10,
            displayStart: 0,
            searching: true,
            info: false,
            lengthChange: false,
            ordering: false,
            dom: 'rtp'
        });
    
        
    });
</script>