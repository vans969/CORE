<center>
    <h3><?= $data['metric'] ?> <?= $data['project']['nama_project'] ?> From <?= $data['start'] ?> To <?= $data['end'] ?> </h3>
</center>

<?php if ($data['metric'] == 'Active Power') {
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
                    <?php
                        $dg1 = (isset($c['power_dg1'])) ? (float)  $c['power_dg1'] : 0;  
                        $dg2 = (isset($c['power_dg2'])) ? (float)  $c['power_dg2'] : 0; 
                        
                        $dg=$dg1+$dg2;
                    ?>
                    <td><?= $dg ?></td>
                    
                </tr>
            <?php    } ?>
        </tbody>
    </table>
<?php }?>
    
