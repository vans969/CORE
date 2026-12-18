<center>
    <h3><?= $data['metric'] ?> <?= $data['project']['nama_project'] ?> From <?= $data['start'] ?> To <?= $data['end'] ?> </h3>
</center>

<?php if ($data['metric'] == 'Active Power') {
?>
    <table>
        <tr>
            <th>Date</th>
            <th>Active Power</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created'] ?></td>
                    <td><?= $c['daya_aktif'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Voltage') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Voltage A</th>
            <th>Voltage B</th>
            <th>Voltage C</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created'] ?></td>
                    <td><?= $c['tegangan_r'] ?></td>
                    <td><?= $c['tegangan_s'] ?></td>
                    <td><?= $c['tegangan_t'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Current') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Current A</th>
            <th>Current B</th>
            <th>Current C</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created'] ?></td>
                    <td><?= $c['arus_r'] ?></td>
                    <td><?= $c['arus_s'] ?></td>
                    <td><?= $c['arus_t'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Export') {
?>
    <table>
        <tr>
            <th>Date</th>
            <th>Export</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created'] ?></td>
                    <td><?= $c['kwh_export'] / 1000 ?></td>

                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Import') { ?>
    <table>
        <tr>
            <th>Date</th>
            <th>Import</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created'] ?></td>
                    <td><?= $c['kwh_import'] / 1000 ?></td>

                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } ?>