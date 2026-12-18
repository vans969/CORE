<center>
    <h3><?= $data['metric'] ?> <?= $data['project']['nama_project'] ?> From <?= $data['start'] ?> To <?= $data['end'] ?> </h3>
</center>

<?php if ($data['metric'] == 'Power') {
?>
    <table>
        <tr>
            <th>Date</th>
            <th>Power</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['value'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'SOH') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>SOH</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['value'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>

<?php } elseif ($data['metric'] == 'Voltage') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Voltage</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['value'] ?></td>
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Current') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Current</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['value'] ?></td>
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'SOC') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>SOC</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['value'] ?></td>
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'temperature') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Highest</th>
            <th>Lowest</th>
            <th>Maximum</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['high'] ?></td>
                    <td><?= $c['low'] ?></td>
                    <td><?= $c['maxi'] ?></td>
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } ?>