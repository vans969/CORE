<center>
    <h3><?= $data['metric'] ?> <?= $data['project']['nama_project'] ?> From <?= $data['start'] ?> To <?= $data['end'] ?> </h3>
</center>

<?php if ($data['metric'] == 'Daily') {
?>
    <table>
        <tr>
            <th>Date</th>
            <th>Cummulative Energy</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['daily_energi'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Cummulative') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Daily Energy</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['cummulative_energi'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>

<?php } elseif ($data['metric'] == 'Frequency') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Frequency</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['grid_frequency'] ?></td>
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Temperature') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Temperature</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['internal_temperature'] ?></td>
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Active Power') {?>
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
            <?php   } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Dc') {?>
    <!--<table>-->
    <!--    <tr>-->
    <!--        <th>Date</th>-->
    <!--        <th>String Name</th>-->
    <!--        <th>Current</th>-->
    <!--        <th>Voltage</th>-->
    <!--    </tr>-->
    <!--    <tbody>-->
    <!--        < foreach ($data['graph'] as $c) {-->
    <!--        >-->
    <!--            <tr>-->
    <!--                <td>< $c['created_at'] ?></td>-->
    <!--                <td>< $c['string_name'] ?></td>-->
    <!--                <td>< $c['pv_current'] ?></td>-->
    <!--                <td>< $c['pv_voltage'] ?></td>-->
    <!--            </tr>-->
    <!--        <   } ?>-->
    <!--    </tbody>-->
    <!--</table>-->
     <table>
        <tr>
            <th>Date</th>
            <?php foreach ($data['strings'] as $stringName) { ?>
                <th><?= $stringName ?> Current</th>
                <th><?= $stringName ?> Voltage</th>
            <?php } ?>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) { ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>

                    <?php foreach ($data['strings'] as $stringName) { ?>
                        <td><?= $c[$stringName . '_current'] ?? '' ?></td>
                        <td><?= $c[$stringName . '_voltage'] ?? '' ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Ac') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Voltage A</th>
            <th>Voltage B</th>
            <th>Voltage C</th>
            <th>Current A</th>
            <th>Current B</th>
            <th>Current C</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['phase_a_voltage'] ?></td>
                    <td><?= $c['phase_b_voltage'] ?></td>
                    <td><?= $c['phase_c_voltage'] ?></td>
                    <td><?= $c['phase_a_current'] ?></td>
                    <td><?= $c['phase_b_current'] ?></td>
                    <td><?= $c['phase_c_current'] ?></td>
                </tr>
            <?php   } ?>
        </tbody>
    </table>
<?php } ?>