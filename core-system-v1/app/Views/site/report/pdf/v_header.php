<!-- ================= HEADER PAGE ================= -->

    <table width="100%" height="100%" cellpadding="0" cellspacing="0"
       style="font-family: Arial, sans-serif;">

    <!-- ================= HEADER ================= -->
    <tr>
        <td>

            <table width="100%" cellpadding="10" cellspacing="0"
                   style="border:1px solid #000; border-collapse:collapse;">
                <tr>
                    <td width="25%" style="border-right:1px solid #000;">
                        <?php if ($url_akses=='plnHambapraing'):?>
                            <img src="<?=base_url('public/besp - ipp sumba.png')?>" width="120">
                        <?php elseif ($url_akses=='plnWairbleler'||$url_akses=='plnWewaria'):?>
                            <img src="<?=base_url('public/indosol -  ipp maumere dan ende.png')?>" width="120">
                        <?php elseif ($url_akses=='EgAczJ'):?>
                            <img src="<?=base_url('public/ippi - psn.png')?>" width="120" >
                        <?php else:?>
                            <img src="https://engineering.solar-archipelago.id/uploads/logo-sesna.jpg" width="120">
                        <?php endif;?>
                    </td>
                    <td width="50%" align="center"
                        style="font-weight:bold; border-right:1px solid #000;">
                        REPORT MONITORING SYSTEM
                    </td>
                    <td width="25%" align="right">
                        <?php if ($url_akses=='plnHambapraing'):?>
                            <img src="<?=base_url('public/besp - ipp sumba.png')?>" width="120">
                        <?php elseif ($url_akses=='plnWairbleler'||$url_akses=='plnWewaria'):?>
                            <img src="<?=base_url('public/indosol -  ipp maumere dan ende.png')?>" width="120">
                        <?php elseif ($url_akses=='EgAczJ'):?>
                            <img src="<?=base_url('public/ippi - psn.png')?>" width="120">
                        <?php else:?>
                            <img src="https://engineering.solar-archipelago.id/uploads/logo-sesna.jpg" width="120">
                        <?php endif;?>
                    </td>
                </tr>
            </table>

        </td>
    </tr>

    <!-- ===== SPACER ATAS (PUSH KE TENGAH) ===== -->
    <tr>
        <td height="350"></td>
    </tr>

    <!-- ================= TENGAH ================= -->
    <tr>
        <td align="center">

            <table cellpadding="12">
                <tr>
                    <td style="font-size:16px;">
                        General Info
                    </td>
                </tr>
                <tr>
                    <td style="font-size:28px; font-weight:bold;">
                        <?=$project_info['nama_project']?>
                    </td>
                </tr>
            </table>

        </td>
    </tr>

    <!-- ===== SPACER BAWAH (BALANCE) ===== -->
    <tr>
        <td height="300"></td>
    </tr>

    <!-- ================= BOTTOM ================= -->
    <tr>
        <td valign="bottom">

            <table width="100%" cellpadding="8"
                   style="border-top:1px solid #333;">
                <tr>
                    <td width="30%">System Capacity</td>
                    <td width="5%" align="center">:</td>
                    <td width="65%"><?=number_format($project_info['pv_capacity'],2,',','.').' kWp'?></td>
                </tr>
                <tr>
                    <td>Inverter Type</td>
                    <td align="center">:</td>
                    <td><?=$project_info['inverter_type']?></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td align="center">:</td>
                    <td><?=$project_info['address']?></td>
                </tr>
                <tr>
                    <td>Mounting System</td>
                    <td align="center">:</td>
                    <td><?=$project_info['mounting_system']?></td>
                </tr>
                <tr>
                    <td>Commision Date</td>
                    <td align="center">:</td>
                    <td><?=$project_info['cod'] ?? '-'?></td>
                </tr>
            </table>

        </td>
    </tr>

</table>



<!-- PAGE BREAK -->
