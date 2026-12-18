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
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['active_power'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Load') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Load</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['power'] ?></td>
                    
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
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['phasa_a_voltage'] ?></td>
                    <td><?= $c['phasa_b_voltage'] ?></td>
                    <td><?= $c['phasa_c_voltage'] ?></td>
                    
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
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['grid_phasa_a_current'] ?></td>
                    <td><?= $c['grid_phasa_b_current'] ?></td>
                    <td><?= $c['grid_phasa_c_current'] ?></td>
                    
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } ?>