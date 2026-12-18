<center>
    <h3><?= $data['metric'] ?> <?= $data['project']['nama_project'] ?> From <?= $data['start'] ?> To <?= $data['end'] ?> </h3>
</center>

<?php if ($data['metric'] == 'Irradiance') {
?>
    <table>
        <tr>
            <th>Date</th>
            <th>Irradiance</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td><?= $c['solarradiation'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'ModuleTemperature') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Module Temperature</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td><?= $c['module_temp'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'AmbientTemperature') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Ambient Temperature</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td><?= $c['tempf'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'Windspeed') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Wind Speed</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td><?= $c['windspeedmph'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } elseif ($data['metric'] == 'WindDirection') {?>
    <table>
        <tr>
            <th>Date</th>
            <th>Wind Direction</th>
        </tr>
        <tbody>
            <?php foreach ($data['graph'] as $c) {
            ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td><?= $c['winddir'] ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php } ?>
