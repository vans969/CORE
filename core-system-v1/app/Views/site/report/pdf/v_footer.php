<?php
if ($invoice['initial'] == 'IPP-MAU' || $invoice['initial'] == 'IPP-WEA') {
?>

    <div style="position: absolute; bottom: 0; left: 220; right: 0; width: 100%; margin:auto; padding:0;">
        <img src="<?= base_url('public/assets/images/footer_indosol.jpeg') ?>" style="width:90%; height:auto; display:block; margin:0; padding:0;">
    </div>

<?php } elseif ($invoice['initial'] == 'IPPI') {
?>

    <div style="position: absolute; bottom: 0; left: 0; right: 0; width: 100%; margin:0; padding:0;">
        <img src="<?= base_url('public/assets/images/footer-ippi.png') ?>" style="width:100%; height:auto; display:block; margin:0; padding:0;">
    </div>



<?php } elseif ($invoice['initial'] == 'HJM') {
?>
    <div class="content" style="margin-left: 5px; margin-right:5px;">
        <div class="inv">
            <table border="0">
                <tr>
                    <td style="width: 100%; margin-bottom: 60px;">
                        <img src="<?= base_url('public/assets/images/sesna_footer.png') ?>" width="auto" height="auto">
                    </td>
                </tr>
            </table>

        </div>
    </div>


<?php } elseif ($invoice['initial'] == 'THT') {
?>
    <div class="content" style="margin-left: 5px; margin-right:5px;">
        <div class="inv">
            <table border="0">
                <tr>
                    <td style="width: 100%; margin-bottom: 60px;">
                        <img src="<?= base_url('public/assets/images/sesna_footer.png') ?>" width="auto" height="auto">
                    </td>
                </tr>
            </table>

        </div>
    </div>


<?php } elseif ($invoice['initial'] == 'IPP-HMB') {
?>
    <div style="position: absolute; bottom: 0; left: 220; right: 0; margin:auto; padding:0; margin-left: -200px; margin-top: -100px;">
        <img src="<?= base_url('public/assets/images/footer_smb.jpg') ?>" style="height:auto; display:block; margin:0; padding:0;">
    </div>
<?php } ?>