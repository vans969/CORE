<?php if ($invoice['initial'] == 'IPP-HMB') {
?>

    <body style="font-family:'Open Sans',sans-serif; margin:-5px;">
        <div class="content" style="margin-left: 5px; margin-right:5px;">
            <div class="inv">
                <table border="0">
                    <tr>
                        <td style="width: 100%; margin-bottom: 60px;">
                            <img src="<?= base_url('public/assets/images/sumba2.png') ?>" width="auto" height="auto">
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </body>

<?php  } else {
?>

    <body style="font-family:'Open Sans',sans-serif; margin:-5px;">
        <div class="content" style="margin-left: 5px; margin-right:5px;">
            <div class="inv">
                <table border="0">
                    <tr>
                        <td style="width: 100%; margin-bottom: 60px;">
                            <img src="<?= base_url('public/assets/images/header_2_indosol.jpg') ?>" width="auto" height="auto">
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </body>

<?php } ?>