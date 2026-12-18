<style>
    .volex-cluster-filter {
        position: relative;
    }

    .volex-cluster-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #FFFFFF29;
        border-radius: 8px;
        color: #fff;
        font-size: 13px;
        white-space: nowrap;
        cursor: pointer;
        list-style: none;
    }

    .volex-cluster-trigger::-webkit-details-marker {
        display: none;
    }

    .volex-cluster-menu {
        position: absolute;
        z-index: 1060;
        inset: calc(100% + 6px) auto auto 0;
        min-width: 100%;
        padding: 4px;
        border: 1px solid #FFFFFF29;
        border-radius: 8px;
        background: #16171B;
    }

    .volex-cluster-option {
        display: block;
        width: 100%;
        padding: 6px 8px;
        border: 0;
        border-radius: 4px;
        background: transparent;
        color: #fff;
        font-size: 13px;
        text-align: left;
        text-decoration: none;
        white-space: nowrap;
    }

    .volex-cluster-option:hover,
    .volex-cluster-option:focus-visible,
    .volex-cluster-option.active {
        background: #FFFFFF19;
        color: #fff;
    }

    .base-content {
        display: inline-block;
        background: #16171B !important;
        /* bg utama card */
        border-radius: 8px;
        padding: 4px 6px;
        /* lebih rapat */
    }

    .content {
        display: flex;
    }

    input[type="date"],
    input[type="month"] {
        color-scheme: dark;
    }

    .kategori-items-active {
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        /* perkecil ukuran font */
        padding: 6px 10px;
        background: linear-gradient(180deg, #222126, #111115);
        border-radius: 6px;
        text-decoration: none;
        border: 1px solid #FFFFFF33;
    }

    .kategori-items-deactive {
        color: #808692;
        font-size: 13px;
        /* sama kecil */
        padding: 6px 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .kategori-items-deactive:hover {
        color: #fff;
    }

    /* Posisi floating pojok kanan atas */
    .modal-dialog-notif-top-end {
        position: fixed;
        top: 20px;
        right: 20px;
        /* sebelumnya mungkin 0 atau terlalu kecil */
        margin: 0;
        pointer-events: none;
        max-width: calc(100% - 40px);
        /* cegah overflow ke kanan */
    }

    .modal-dialog-notif-top-end .modal-content {
        pointer-events: auto;
    }

    /* Styling modal */
    #notifModal .modal-content {
        width: 428px !important;
        background: #151418 !important;
        border: 1px solid #FFFFFF1A !important;
        border-radius: 12px;
        padding: 20px;
    }
</style>


<nav class="navbar navbar-expand px-4 py-3 expand">
    <form action="#" class="d-none d-sm-inline-block">

    </form>
    <button class="toggle-btn" type="button">
        <img src="<?= base_url('public/assets/icon/sidebar/icon-open-sidebar.svg') ?>" class="default-icon" />
        <img src="<?= base_url('public/assets/icon/sidebar/icon-close-sidebar.svg') ?>" class="active-icon" />

    </button>
    <?php
    $session = session();
    $id_user = session()->get('id_user');
    $userModel = new \App\Models\UserModel();
    $user = $userModel->getUserById($id_user);
    $uri = service('uri');
    $segment1 = strtolower($uri->getSegment(1));
    $volexSite = $segment1 === 'site' && ($url_akses ?? null) === '3huKI9';
    $volexPage = $volexSite ? 'site/' . strtolower($uri->getSegment(2, '') . '/' . $uri->getSegment(3, '')) : '';
    $volexPages = ['site/overview/index', 'site/analysis/assettracking',
        'site/analysis/alarmlogging', 'site/analysis/stringcheck', 'site/weather/index'];
    if ($volexSite) {
        helper('volex');
        $volexSelection = isset($volex_clusters) ? (string) $id_cluster : volexCluster($url_akses);
        $volexLabels = ['all' => 'All', '14' => 'VLX-B1', '15' => 'VLX-B2'];
    }
    // var_dump($alarmsProject); die;
    ?>
    <div class="title-admin">
        <?php if ($title == 'Dashboard'): ?>
            <span style="font-size: 16px; color: #AEAEAE; font-weight:500;">Hi, <?= $user['nama_user'] ?></span>
            <br>
            <span style="font-size: 24px; color: #fff; font-weight:600;">Welcome Back</span>
        <?php elseif ($segment1 == 'site') : ?>
            <?php
            $projectModel = new \App\Models\ProjectModel();
            $project = $projectModel->getProjectByUrl($url_akses);
            ?>
            <span style="font-size: 16px; color: #AEAEAE; font-weight:500;"><?= $volexSite ? 'PLTS Atap PT Volex Indonesia' : $project['nama_project'] ?></span>
            <br>
            <span style="font-size: 24px; color: #fff; font-weight:600;"><?= $subtitle ?></span>
        <?php else: ?>
            <span><?= isset($title) ? $title : 'Dashboard' ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="navbar-collapse collapse">
        <?php if ($volexSite && in_array($volexPage, $volexPages, true)): ?>
            <details class="volex-cluster-filter ms-auto me-2">
                <summary class="volex-cluster-trigger" id="volexClusterFilter">
                    <?= esc($volexSelection === 'all' ? 'All Plant' : $volexLabels[$volexSelection]) ?>
                    <img src="<?= base_url('public/assets/icon/navbar/icon-filter.svg') ?>" alt="" width="18" height="18">
                </summary>
                <div class="volex-cluster-menu">
                    <?php if ($volexPage === 'site/overview/index'): ?>
                        <form action="<?= base_url('site/overview/index/3huKI9') ?>" method="post">
                            <?php if (!empty($filter_active)): ?>
                                <input type="hidden" name="filter_by" value="<?= esc($filter_active, 'attr') ?>">
                                <input type="hidden" name="filter_value" value="<?= esc($filter_value, 'attr') ?>">
                                <?php if ($filter_active === 'fiscal_year'): ?>
                                    <input type="hidden" name="fiscal_label" value="<?= esc(substr($fiscal_label, strlen('Fiscal - ')), 'attr') ?>">
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php foreach ($volexLabels as $cluster => $label): ?>
                                <button class="volex-cluster-option<?= $volexSelection === (string) $cluster ? ' active' : '' ?>"
                                    type="submit" name="id_cluster" value="<?= esc((string) $cluster, 'attr') ?>"><?= esc($label) ?></button>
                            <?php endforeach; ?>
                        </form>
                    <?php else: ?>
                        <?php foreach ($volexLabels as $cluster => $label): ?>
                            <a class="volex-cluster-option<?= $volexSelection === (string) $cluster ? ' active' : '' ?>"
                                href="<?= esc(volexPageUrl($volexPage, (string) $cluster), 'attr') ?>"><?= esc($label) ?></a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </details>
        <?php endif; ?>
        <?php
        $month = date('Y-m');
        $uri = service('uri');
        $segment1 = strtolower($uri->getSegment(1));
        $active = 'home';
        if ($segment1 == "") {
            $active = $active;
        } else {
            $active = $segment1;
        }
        ?>
        <?php if ($title == 'Dashboard'): ?>

            <ul class="navbar-nav ms-auto">
                <?php if (empty($filter_active_dashboard)) : ?>
                    <?php
                    $filterText = '';

                    if (!empty($start_month) && !empty($end_month)) {

                        $startObj = DateTime::createFromFormat('!Y-m', $start_month);
                        $endObj   = DateTime::createFromFormat('!Y-m', $end_month);

                        if ($startObj && $endObj) {
                            $filterText =
                                $startObj->format('M Y')
                                . ' - ' .
                                $endObj->format('M Y');
                        }
                    } elseif (!empty($start_month)) {

                        $startObj = DateTime::createFromFormat('!Y-m', $start_month);

                        if ($startObj) {
                            $filterText = $startObj->format('M Y');
                        }
                    } else {

                        $filterText = date('Y');
                    }
                    ?>

                    <li class="nav-item filter-date">
                        <div
                            data-bs-toggle="modal"
                            data-bs-target="#filterDashboard"
                            style="height:40px; padding:0 12px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; color:#fff; cursor:pointer;">
                            <span style="font-size:13px; color:#fff;">
                                <?= esc($filterText) ?>
                            </span>
                            <img src="<?= base_url('public/assets/icon/navbar/icon-filter.svg') ?>" alt="search"
                                style="width:18px;height:18px;object-fit:contain;" />
                        </div>
                    </li>

                <?php else : ?>
                    <?php
                    $filterText = '';

                    if ($filter_active_dashboard === 'daily') {
                        $filterText = date('d F Y', strtotime($filter_value));
                    } elseif ($filter_active_dashboard === 'monthly') {
                        $year  = substr($filter_value, 0, 4);
                        $month = substr($filter_value, 5, 2);
                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                        $filterText = $year . ' ' . $monthName;
                    } elseif ($filter_active_dashboard === 'yearly') {
                        $filterText = $filter_value;
                    }
                    ?>

                    <li class="nav-item filter-date">
                        <div
                            style="height:40px; padding:0 10px; border:1px solid #FFFFFF29; border-radius:5px; display:flex; align-items:center; gap:8px; font-size:13px; color:#fff;">
                            <span><?= esc($filterText) ?></span>

                            <a href="<?= current_url() ?>"
                                style="color: #FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                &times;
                            </a>
                        </div>
                    </li>
                <?php endif; ?>

                <li class="nav-item filter-date">
                    <div data-bs-toggle="modal" data-bs-target="#notifModal" style="width:40px;height:40px; border:1px solid #FFFFFF29;border-radius:5px;display:flex;justify-content:center;align-items:center;cursor:pointer;">
                        <?php if (!empty($alarmsProject)): ?>
                            <img src="<?= base_url('public/assets/icon/navbar/ic-notif-active.svg') ?>" alt="notif"
                                style="width:19px; height:19px; object-fit:contain;" />
                        <?php else: ?>
                            <img src="<?= base_url('public/assets/icon/navbar/icon-notif.svg') ?>" alt="notif"
                                style="width:18px;height:18px;object-fit:contain;" />
                        <?php endif; ?>
                    </div>
                </li>
            </ul>
        <?php elseif ($title == 'Overview') : ?>
            <ul class="navbar-nav<?= $volexSite ? '' : ' ms-auto' ?>">
                <?php
                $filterText = '';

                if (empty($filter_active)) {
                    // default tampil seperti daily
                    // pakai hari ini, atau kalau ada variabel tanggal aktif dari data bisa ganti ke situ
                    $filterText = date('F Y');
                } else {
                    if ($filter_active === 'daily') {
                        $filterText = date('d F Y', strtotime($filter_value));
                    } elseif ($filter_active === 'monthly') {
                        $year  = substr($filter_value, 0, 4);
                        $month = substr($filter_value, 5, 2);
                        $monthName = date('F', strtotime($year . '-' . $month . '-01'));
                        $filterText = $monthName . ' ' . $year;
                    } elseif ($filter_active === 'yearly') {
                        $filterText = $filter_value;
                    } elseif ($filter_active === 'fiscal_year') {
                        $filterText = $fiscal_label ?? '';
                    }
                }
                // var_dump($alarmsProject); die;
                ?>

                <?php if (empty($filter_active)) : ?>
                    <li class="nav-item filter-date">
                        <div
                            data-bs-toggle="modal"
                            data-bs-target="#filteroverview"
                            style="height:40px; padding:0 12px; border:1px solid #FFFFFF29; border-radius:8px; display:flex; align-items:center; gap:10px; font-size:13px; color:#fff; cursor:pointer;">

                            <span><?= esc($filterText) ?></span>

                            <img src="<?= base_url('public/assets/icon/navbar/icon-filter.svg') ?>"
                                alt="filter"
                                style="width:18px;height:18px;object-fit:contain;" />
                        </div>
                    </li>

                <?php else : ?>
                    <li class="nav-item filter-date">
                        <div
                            style="height:40px; padding:0 12px; border:1px solid #FFFFFF29; border-radius:8px; display:flex; align-items:center; gap:8px; font-size:13px; color:#fff;">

                            <span><?= esc($filterText) ?></span>

                            <a href="<?= current_url() ?>"
                                style="color:#FFFDF6; font-size:18px; text-decoration:none; line-height:1;">
                                &times;
                            </a>
                        </div>
                    </li>
                <?php endif; ?>
                <?php
                $session = \Config\Services::session();
                $id_user = $session->get('id_user');
                $kode_project = $url_akses ?? 'all';

                $hasNotification = false;

                $notificationIconUrl = 'https://service.solar-archipelago.id/api/notification-core?' . http_build_query([
                    'user_id'      => $id_user,
                    'kode_project' => $kode_project,
                ]);

                $chNotifIcon = curl_init($notificationIconUrl);

                curl_setopt_array($chNotifIcon, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT        => 10,
                ]);

                $responseNotifIcon = curl_exec($chNotifIcon);
                curl_close($chNotifIcon);

                if (!empty($responseNotifIcon)) {
                    $notifIconResponse = json_decode($responseNotifIcon, true);

                    if (!empty($notifIconResponse['status']) && !empty($notifIconResponse['data'])) {
                        $hasNotification = true;
                    }
                }
                ?>
                <!--<li class="nav-item filter-date">-->
                <!--    <div data-bs-toggle="modal" data-bs-target="#notifModal" style="width:40px;height:40px; border:1px solid #FFFFFF29;border-radius:5px;display:flex;justify-content:center;align-items:center;cursor:pointer;">-->
                <!--         <?php if (!empty($alarmsProject)): ?>-->
                <!--            <img src="&lt;?= base_url('public/assets/icon/navbar/ic-notif-active.svg') ?>" alt="notif"-->
                <!--                style="width:19px; height:19px; object-fit:contain;" />-->
                <!--        <?php else: ?>-->
                <!--            <img src="&lt;?= base_url('public/assets/icon/navbar/icon-notif.svg') ?>" alt="notif"-->
                <!--                style="width:18px;height:18px;object-fit:contain;" />-->
                <!--        <?php endif; ?>-->
                <!--    </div>-->
                <!--</li>-->
                <li class="nav-item filter-date">
                    <div data-bs-toggle="modal" data-bs-target="#notifModal" style="width:40px;height:40px;border:1px solid #FFFFFF29;border-radius:5px;display:flex;justify-content:center;align-items:center;cursor:pointer;">
                        <?php if ($hasNotification): ?>
                            <img src="<?= base_url('public/assets/icon/navbar/ic-notif-active.svg') ?>" alt="notif" style="width:19px;height:19px;object-fit:contain;">
                        <?php else: ?>
                            <img src="<?= base_url('public/assets/icon/navbar/icon-notif.svg') ?>" alt="notif" style="width:18px;height:18px;object-fit:contain;">
                        <?php endif; ?>
                    </div>
                </li>
            </ul>

            <!--        <div class="modal fade notif-modal" id="notifModal" tabindex="-1"-->
            <!--    aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">-->

            <!--    <div class="modal-dialog modal-sm modal-dialog-notif-top-end">-->
            <!--        <div class="modal-content">-->

            <!--            <h5 style="color:#fff;font-size:16px;font-weight:600;margin-bottom:16px;">-->
            <!--                Notifications-->
            <!--            </h5>-->

            <!--            <button type="button" class="btn-close" data-bs-dismiss="modal" style="position:absolute;top:12px;right:12px;filter:invert(1);"></button>-->
            <!--            <div id="notifListContainer" style="max-height: 300px; overflow-y: auto; padding-right: 15px;">-->

            <!--                php foreach ($alarmsProject as $n):-->
            <!--                    $ProjectModel = new \App\Models\ProjectModel();-->
            <!--                    $project = $ProjectModel->getProjectByUrl($n['kode_project']);-->
            <!--                ?>-->
            <!--                    <div style="display:flex;gap:12px;margin-bottom:16px;border-bottom:1px solid #1D2129;padding-bottom:16px;">-->
            <!--                        <div class="symbol symbol-40 mr-5">-->

            <!--                            php-->
            <!--                            $severity = strtolower($n['severity']);-->

            <!--                            $color = '#ccc';-->
            <!--                            $bg    = 'rgba(255,255,255,0.05)';-->
            <!--                            $icon  = base_url('assets/icon/default.svg');-->

            <!--                            switch ($severity) {-->
            <!--                                case 'critical':-->
            <!--                                    $bg = '#E8171F1A';-->
            <!--                                    $color    = '#DC0000';-->
            <!--                                    $icon  = base_url('public/icon/overview/alarm-critical.svg');-->
            <!--                                    break;-->

            <!--                                case 'major':-->
            <!--                                    $bg = '#C746051A';-->
            <!--                                    $color    = '#F95607';-->
            <!--                                    $icon  = base_url('public/icon/overview/alarm-major.svg');-->
            <!--                                    break;-->

            <!--                                case 'minor':-->
            <!--                                    $bg = '#FB9A6A1A';-->
            <!--                                    $color    = '#FB9A6A';-->
            <!--                                    $icon  = base_url('public/icon/overview/alarm-monor.svg');-->
            <!--                                    break;-->

            <!--                                case 'warning':-->
            <!--                                    $bg = '#FDB8131A';-->
            <!--                                    $color    = '#FDC500';-->
            <!--                                    $icon  = base_url('public/icon/overview/alarm-warning.svg');-->
            <!--                                    break;-->
            <!--                            }-->
            <!--                            ?>-->

            <!--                            <a href="&lt;?= base_url('site/overview/index/' . $n['kode_project']) ?>#nav-alarm"-->
            <!--                                style="text-decoration:none;">-->

            <!--                                <div style="display:flex; align-items:center; gap:8px; padding:6px 12px; border-radius:10px; font-size:12px; font-weight:600; background:&lt;?= $bg ?>; color:&lt;?= $color ?>; width:fit-content;">-->

            <!--                                    <img src="&lt;?= $icon ?>"-->
            <!--                                        width="16"-->
            <!--                                        height="16"-->
            <!--                                        style="object-fit:contain;">-->

            <!--                                    &lt;?= ucfirst($severity) ?>-->

            <!--                                </div>-->

            <!--                            </a>-->

            <!--                        </div>-->

            <!--                        <div>-->
            <!--                            <p style="color:#fff;font-size:14px;margin:0;">-->
            <!--                                <b>&lt;?= $project['nama_project'] ?></b><br>-->
            <!--                                <span style="color:#7B8CA9;">&lt;?= $n['code_response'] ?></span>-->
            <!--                            </p>-->
            <!--                        </div>-->
            <!--                    </div>-->

            <!--                php endforeach; ?>-->


            <!--            </div>-->

            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <div class="modal fade notif-modal" id="notifModal" tabindex="-1"
                aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">

                <div class="modal-dialog modal-sm modal-dialog-notif-top-end">
                    <div class="modal-content">

                        <h5 style="color:#fff;font-size:16px;font-weight:600;margin-bottom:16px;">
                            Notifications
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            style="position:absolute;top:12px;right:12px;filter:invert(1);"></button>

                        <div id="notifListContainer"
                            style="max-height:300px; overflow-y:auto; padding-right:15px; scrollbar-width:none;">

                            <?php
                            $session = \Config\Services::session();
                            $id_user = $session->get('id_user');
                            $kode_project = $url_akses ?? 'all';

                            // =============================
                            // SERVICE ENDPOINT
                            // =============================
                            $notificationServiceUrl = "https://service.solar-archipelago.id/api/notification-core?user_id={$id_user}&kode_project={$kode_project}";

                            $notif = [];

                            $ch = curl_init($notificationServiceUrl);

                            curl_setopt_array($ch, [
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_TIMEOUT        => 10,
                            ]);

                            $response = curl_exec($ch);
                            curl_close($ch);

                            $notifResponse = json_decode($response, true);

                            if (!empty($notifResponse['status'])) {
                                $notif = $notifResponse['data'] ?? [];
                            }
                            // var_dump($notif);die;
                            ?>

                            <?php if (!empty($notif)): ?>

                                <?php foreach ($notif as $n): ?>

                                    <?php
                                    $notifLink   = !empty($n['action_link']) ? $n['action_link'] : '#';
                                    $isCoreAlarm = !empty($n['kode_project']) && !empty($n['severity']);

                                    $iconUrl = !empty($n['icon_url'])
                                        ? $n['icon_url']
                                        : 'https://solar-archipelago.id/goals/assets-back/media/users/blank.png';

                                    $severity = '';
                                    $sevBg    = 'rgba(255,255,255,0.05)';
                                    $sevColor = '#ccc';

                                    if ($isCoreAlarm) {
                                        $severity = strtolower($n['severity']);

                                        switch ($severity) {
                                            case 'critical':
                                                $sevBg    = '#E8171F1A';
                                                $sevColor = '#DC0000';
                                                $iconUrl  = base_url('public/icon/overview/alarm-critical.svg');
                                                break;

                                            case 'major':
                                                $sevBg    = '#C746051A';
                                                $sevColor = '#F95607';
                                                $iconUrl  = base_url('public/icon/overview/alarm-major.svg');
                                                break;

                                            case 'minor':
                                                $sevBg    = '#FB9A6A1A';
                                                $sevColor = '#FB9A6A';
                                                $iconUrl  = base_url('public/icon/overview/alarm-minor.svg');
                                                break;

                                            case 'warning':
                                                $sevBg    = '#FDB8131A';
                                                $sevColor = '#FDC500';
                                                $iconUrl  = base_url('public/icon/overview/alarm-warning.svg');
                                                break;
                                        }
                                    }

                                    $date = new DateTime($n['created_at'], new DateTimeZone('UTC'));
                                    $timeIndo = $date->format('d F Y • H:i');

                                    $notifTitle   = !empty($n['subject']) ? $n['subject'] : 'Notification';
                                    $notifMessage = !empty($n['message']) ? $n['message'] : '';
                                    ?>

                                    <a href="javascript:void(0);"
                                        onclick="handleNotificationClick(
                                <?= $n['id_notification'] ?>,
                                '<?= esc($notifLink, 'js') ?>',
                                <?= !empty($n['kode_project']) ? 'true' : 'false' ?>
                            )"
                                        style="text-decoration:none; color:inherit; display:block;">

                                        <div style="
                                display:flex;
                                gap:14px;
                                align-items:flex-start;
                                padding:0 0 14px 0;
                                margin-bottom:14px;
                                border-bottom:1px solid #1D2129;
                            ">

                                            <?php if ($isCoreAlarm): ?>

                                                <div style="
                                        display:flex;
                                        align-items:center;
                                        gap:8px;
                                        padding:6px 12px;
                                        border-radius:10px;
                                        font-size:12px;
                                        font-weight:600;
                                        background:<?= $sevBg ?>;
                                        color:<?= $sevColor ?>;
                                        width:fit-content;
                                        flex-shrink:0;
                                        margin-top:2px;
                                    ">
                                                    <img src="<?= esc($iconUrl, 'attr') ?>"
                                                        width="16"
                                                        height="16"
                                                        style="object-fit:contain;">

                                                    <?= ucfirst($severity) ?>
                                                </div>

                                            <?php else: ?>

                                                <img src="<?= esc($iconUrl, 'attr') ?>"
                                                    style="
                                            width:44px;
                                            height:44px;
                                            border-radius:10px;
                                            object-fit:contain;
                                            flex-shrink:0;
                                            margin-top:2px;
                                        " />

                                            <?php endif; ?>

                                            <div style="flex:1; min-width:0;">
                                                <p style="
                                        color:#FFFFFF;
                                        font-size:14px;
                                        font-weight:600;
                                        line-height:1.35;
                                        margin:0 0 2px 0;
                                    ">
                                                    <?= esc($notifTitle) ?>:
                                                </p>

                                                <p style="
                                        color:#C5C9D3;
                                        font-size:13px;
                                        font-weight:400;
                                        line-height:1.35;
                                        margin:0 0 8px 0;
                                    ">
                                                    <?= esc($notifMessage) ?>
                                                </p>

                                                <span style="
                                        color:#8FA0BC;
                                        font-size:12px;
                                        font-weight:400;
                                        line-height:1;
                                    ">
                                                    <?= $timeIndo ?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div style="text-align:center; padding:20px 0;">
                                    <p style="color:#7B8CA9; margin:0;">
                                        No notifications available
                                    </p>
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>

            <script>
                function markNotificationRead(id) {
                    fetch("https://service.solar-archipelago.id/api/notifications/" + id + "/read", {
                        method: "POST"
                    }).catch(err => console.log(err));
                }

                function handleNotificationClick(id, link, isCoreAlarm) {
                    if (isCoreAlarm) {
                        window.location.href = link;
                        return;
                    }
                    console.log(id);
                    fetch("https://service.solar-archipelago.id/api/notifications/" + id + "/read", {
                            method: "POST"
                        })
                        .catch(err => console.log(err))
                        .finally(() => {
                            window.location.href = link;
                        });
                }
            </script>
        <?php endif; ?>

    </div>
</nav>

<style>
    .month-btn.active {
        background: white !important;
        color: #0E0E0F !important;
        font-weight: bold;
    }

    #searchModalSCM #searchInput:focus {
        background-color: transparent;
        color: #fff;
        outline: none;
    }

    /* Fade animation */
    .fade-in {
        animation: fadeIn .3s ease forwards;
    }

    .fade-out {
        animation: fadeOut .3s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(5px);
        }
    }

    /* Spinner */
    .loader {
        border: 3px solid #333;
        border-top: 3px solid #ffffff;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        animation: spin 0.6s linear infinite;
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

<?php if ($segment1 == 'home') : ?>

<?php endif; ?>

<?php if ($title == 'Dashboard') { ?>
    <!--<div class="modal fade" id="searchModalSCM" tabindex="-1" aria-hidden="true">-->
    <!--    <div class="modal-dialog modal-lg modal-dialog-centered">-->
    <!--        <div class="modal-content p-3"-->
    <!--            style="background-color: transparent !important;box-shadow: none; ">-->
    <!--            <div class="modal-body">-->
    <!--                <div class="card" style="background: #161616; border: 1px solid #FFFFFF1A; border-radius: 10px; padding: 12px;">-->
    <!--                    <form method="post" action="&lt;?= base_url('Home') ?>">-->

    <!--                        <div class="title-btn d-flex align-items-center justify-content-between">-->
    <!--                            <div>-->
    <!--                                <span style="font-size: 12px; font-weight: 400; color: #fff;">Advanced Search</span>-->
    <!--                            </div>-->
    <!--                            <button-->
    <!--                                type="submit"-->
    <!--                                style="background:#6E1EFA; border:none; color:#fff; font-size:10px; font-weight:500; padding:8px 18px; border-radius:5px;">-->
    <!--                                Search-->
    <!--                            </button>-->

    <!--                        </div>-->
    <!--                        <div class="d-flex flex-wrap gap-2 mt-3">-->
    <!--                            <input type="hidden" name="id_project" id="site_id">-->

    <!--                            <div class="data-filter">-->
    <!--                                <a href="#"-->
    <!--                                    class="btn-filter-chart btn-site"-->
    <!--                                    data-default="Site ID"-->
    <!--                                    style="background:#161616; border:1px solid #FFFFFF1A; border-radius:6px; padding:8px 14px; font-size:12px; color:#fff; display:flex; align-items:center; gap:6px; cursor:pointer;">-->

    <!--                                    <span class="text-value">Site ID</span>-->

    <!-- tombol X (hidden by default) -->
    <!--                                    <span class="clear-site d-none"-->
    <!--                                        style="font-size:12px; cursor:pointer;">✕</span>-->

    <!--                                    <img src="&lt;?= base_url('public/assets/icon/navbar/ic-filter.svg') ?>"-->
    <!--                                        style="width:12px; height:12px;">-->
    <!--                                </a>-->

    <!--                                <div class="dropdown-filter">-->
    <!--                                    <?php foreach ($project as $p) { ?>-->
    <!--                                        <button-->
    <!--                                            type="button"-->
    <!--                                            class="filter-item"-->
    <!--                                            data-value="&lt;?= $p['id_project'] ?>"-->
    <!--                                            data-label="&lt;?= $p['initial'] ?>">-->
    <!--                                            &lt;?= $p['initial'] ?>-->
    <!--                                        </button>-->

    <!--                                    <?php } ?>-->
    <!--                                </div>-->
    <!--                            </div>-->

    <!--                            <input type="hidden" name="year" id="year_value">-->

    <!--                            <div class="data-filter">-->
    <!--                                <a href="#"-->
    <!--                                    class="btn-filter-chart btn-year"-->
    <!--                                    data-default="Year"-->
    <!--                                    style="background:#161616; border:1px solid #FFFFFF1A; border-radius:6px; padding:8px 14px; font-size:12px; color:#fff; display:flex; align-items:center; gap:6px; cursor:pointer;">-->

    <!--                                    <span class="text-value">Year</span>-->

    <!--                                    <span class="clear-year d-none"-->
    <!--                                        style="font-size:12px; cursor:pointer;">✕</span>-->

    <!--                                    <img src="&lt;?= base_url('public/assets/icon/navbar/ic-filter.svg') ?>"-->
    <!--                                        style="width:12px; height:12px;">-->
    <!--                                </a>-->

    <!--                                <div class="dropdown-filter year-dropdown"></div>-->
    <!--                            </div>-->


    <!--                            <input type="hidden" name="month" id="month_value">-->

    <!--                            <div class="data-filter">-->
    <!--                                <a href="#"-->
    <!--                                    class="btn-filter-chart btn-month"-->
    <!--                                    data-default="Month"-->
    <!--                                    style="background:#161616; border:1px solid #FFFFFF1A; border-radius:6px; padding:8px 14px; font-size:12px; color:#fff; display:flex; align-items:center; gap:6px; cursor:pointer;">-->

    <!--                                    <span class="text-value">Month</span>-->

    <!--                                    <span class="clear-month d-none"-->
    <!--                                        style="font-size:12px; cursor:pointer;">✕</span>-->

    <!--                                    <img src="&lt;?= base_url('public/assets/icon/navbar/ic-filter.svg') ?>"-->
    <!--                                        style="width:12px; height:12px;">-->
    <!--                                </a>-->

    <!--                                <div class="dropdown-filter month-dropdown"></div>-->
    <!--                            </div>-->


    <!--                            <input type="hidden" name="filter_by" id="filter_by">-->

    <!--                            <input type="hidden" name="start_year" id="start_year">-->
    <!--                            <input type="hidden" name="end_year" id="end_year">-->
    <!--                            <input type="hidden" name="start_month" id="start_month">-->
    <!--                            <input type="hidden" name="end_month" id="end_month">-->

    <!--                            <div class="data-filter">-->
    <!--                                <a href="#"-->
    <!--                                    class="btn-filter-chart btn-custom"-->
    <!--                                    data-default="Custom"-->
    <!--                                    style="background:#161616; border:1px solid #FFFFFF1A; border-radius:6px; padding:8px 14px; font-size:12px; color:#fff; display:flex; align-items:center; gap:6px; cursor:pointer;">-->

    <!--                                    <span class="text-value">Custom</span>-->

    <!--                                    <span class="clear-custom d-none"-->
    <!--                                        style="font-size:12px; cursor:pointer;">✕</span>-->

    <!--                                    <img src="&lt;?= base_url('public/assets/icon/navbar/ic-filter.svg') ?>" style="width:12px;">-->
    <!--                                </a>-->

    <!--                                <div class="dropdown-filter custom-dropdown">-->
    <!--                                    <button type="button" class="filter-item" data-value="yearly" data-label="Yearly">-->
    <!--                                        Yearly-->
    <!--                                    </button>-->
    <!--                                    <button type="button" class="filter-item" data-value="monthly" data-label="Monthly">-->
    <!--                                        Monthly-->
    <!--                                    </button>-->
    <!--                                </div>-->
    <!--                            </div>-->

    <!-- container untuk dropdown dinamis -->
    <!--                            <div id="custom-range-wrapper" class="d-flex gap-2"></div>-->


    <!--                        </div>-->
    <!--                    </form>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- New modal version -->
    <div class="modal fade" id="filterDashboard" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-filter-dialog">
            <div class="modal-content modal-filter">
                <form action="<?= base_url('Home') ?>" method="post">

                    <div class="filter-head">
                        <div class="filter-title">Filter Data</div>
                        <div class="filter-subtitle">Fill out this form to filter data up to 12 month</div>
                    </div>

                    <div class="filter-grid">
                        <!-- Start Month -->
                        <div class="filter-field">
                            <label class="filter-label">Start Month</label>

                            <div class="month-input" data-target="start">
                                <span class="month-ico" aria-hidden="true">
                                    <!-- calendar icon -->
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 2v3M17 2v3M3.5 9h17M5 5h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    </svg>
                                </span>

                                <span class="month-value" id="startMonthText">Select Month</span>

                                <button type="button" class="month-clear" id="startMonthClear" aria-label="Clear" hidden>&times;</button>
                            </div>

                            <input type="hidden" name="start_month" id="startMonthValue" value="<?= esc($start_month ?? '') ?>">
                        </div>

                        <!-- End Month -->
                        <div class="filter-field">
                            <label class="filter-label">End Month</label>

                            <div class="month-input" data-target="end">
                                <span class="month-ico" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 2v3M17 2v3M3.5 9h17M5 5h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    </svg>
                                </span>

                                <span class="month-value" id="endMonthText">Select Month</span>

                                <button type="button" class="month-clear" id="endMonthClear" aria-label="Clear" hidden>&times;</button>
                            </div>

                            <input type="hidden" name="end_month" id="endMonthValue" value="<?= esc($end_month ?? '') ?>">
                        </div>
                    </div>
                    <div id="rangeError" class="range-error" hidden>
                        Range month exceeds 12 months
                    </div>

                    <!-- Picker popup (1 komponen, dipakai untuk start/end) -->
                    <div class="month-picker" id="monthPicker" hidden>
                        <div class="mp-head">
                            <button type="button" class="mp-nav" id="mpPrev" aria-label="Prev year">&#x2039;</button>
                            <div class="mp-year" id="mpYear">2025</div>
                            <button type="button" class="mp-nav" id="mpNext" aria-label="Next year">&#x203A;</button>
                        </div>

                        <div class="mp-grid" id="mpGrid"></div>
                    </div>

                    <div class="filter-actions">
                        <button type="button" class="btn-reset" id="btnReset">Reset</button>

                        <div class="filter-actions-right">
                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style>
        .modal-filter-dialog {
            max-width: 480px;
            width: 100%;
        }

        .modal-filter {
            background: #151418;
            border: 1px solid #FFFFFF1A;
            border-radius: 8px;
            padding: 22px 22px 18px;
            color: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.55);
        }

        .filter-head {
            margin-bottom: 18px;
        }

        .filter-title {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1%;
        }

        .filter-subtitle {
            font-size: 12px;
            font-weight: 400;
            color: #F4F4F4;
            margin-top: 2px;
            letter-spacing: 1%;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 14px;
        }

        .filter-label {
            display: block;
            font-size: 10px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 10px;
        }

        .month-input {
            height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
            cursor: pointer;
            user-select: none;
        }

        .month-input:focus-within,
        .month-input.is-open {
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.06);
        }

        .month-ico {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
        }

        .month-value {
            flex: 1;
            font-weight: 400;
            font-size: 10px;
            color: rgba(255, 255, 255, 0.75);
        }

        .month-input.has-value .month-value {
            color: rgba(255, 255, 255, 0.95);
        }

        .month-clear {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 0;
            background: transparent;
            color: rgba(255, 255, 255, 0.8);
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .month-clear:hover {
            color: #fff;
        }

        .filter-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 22px;
        }

        .btn-reset {
            border: 0;
            background: transparent;
            color: #2F6BFF;
            font-size: 15px;
            padding: 10px 0;
            cursor: pointer;
        }

        .btn-reset:hover {
            text-decoration: underline;
        }

        .filter-actions-right {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-cancel {
            height: 44px;
            padding: 0 18px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.55);
            background: transparent;
            color: #fff;
        }

        .btn-submit {
            height: 44px;
            padding: 0 22px;
            border-radius: 12px;
            border: 0;
            background: #2F6BFF;
            color: #fff;
            font-weight: 600;
        }

        .btn-cancel:hover {
            border-color: #fff;
        }

        .btn-submit:hover {
            filter: brightness(1.05);
        }

        .month-picker {
            margin-top: 14px;
            background: rgba(20, 22, 24, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 18px;
            padding: 18px 16px 16px;
            width: 420px;
            max-width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.55);
        }

        .mp-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 6px 12px;
        }

        .mp-year {
            font-size: 22px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.95);
        }

        .mp-nav {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 0;
            background: transparent;
            color: rgba(255, 255, 255, 0.75);
            font-size: 26px;
            cursor: pointer;
        }

        .mp-nav:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        .mp-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px 18px;
            padding: 8px 8px 6px;
        }

        .mp-month {
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.9);
            cursor: pointer;
            user-select: none;
        }

        .mp-month:hover {
            background: rgba(255, 255, 255, 0.06);
        }

        .mp-month.is-selected {
            outline: 2px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.07);
        }

        /* responsive kecil */
        @media (max-width: 640px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .month-picker {
                width: 100%;
            }
        }

        .range-error {
            margin-top: 10px;
            font-size: 10px;
            color: #FF4D4D;
            letter-spacing: 1%;
        }

        .btn-submit:disabled {
            opacity: .45;
            cursor: not-allowed;
            filter: none;
        }
    </style>

    <script>
        (function() {
            const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            const startText = document.getElementById('startMonthText');
            const endText = document.getElementById('endMonthText');
            const startVal = document.getElementById('startMonthValue');
            const endVal = document.getElementById('endMonthValue');
            const startClear = document.getElementById('startMonthClear');
            const endClear = document.getElementById('endMonthClear');

            const startInput = document.querySelector('.month-input[data-target="start"]');
            const endInput = document.querySelector('.month-input[data-target="end"]');

            const picker = document.getElementById('monthPicker');
            const mpGrid = document.getElementById('mpGrid');
            const mpYearEl = document.getElementById('mpYear');
            const mpPrev = document.getElementById('mpPrev');
            const mpNext = document.getElementById('mpNext');

            const btnReset = document.getElementById('btnReset');
            const submitBtn = document.querySelector('#filterDashboard .btn-submit');
            const rangeError = document.getElementById('rangeError');

            let activeTarget = null; // 'start' | 'end'
            let viewYear = new Date().getFullYear();

            function monthIndex(ym) {
                // ym: "YYYY-MM"
                if (!ym) return null;
                const y = Number(ym.slice(0, 4));
                const m = Number(ym.slice(5, 7)); // 1..12
                if (!y || !m) return null;
                return y * 12 + (m - 1);
            }

            function validateRange() {
                if (!submitBtn || !rangeError) return;

                const s = startVal.value;
                const e = endVal.value;

                // belum lengkap → tidak error, submit aktif
                if (!s || !e) {
                    rangeError.hidden = true;
                    submitBtn.disabled = false;
                    return;
                }

                const sIdx = monthIndex(s);
                const eIdx = monthIndex(e);

                if (sIdx === null || eIdx === null) {
                    rangeError.hidden = true;
                    submitBtn.disabled = false;
                    return;
                }

                // end < start
                if (eIdx < sIdx) {
                    rangeError.textContent = "End Month must be greater than Start Month";
                    rangeError.hidden = false;
                    submitBtn.disabled = true;
                    return;
                }

                // inklusif: Jan–Jan = 1 bulan
                const monthsCount = (eIdx - sIdx) + 1;

                if (monthsCount > 12) {
                    rangeError.textContent = "Range month exceeds 12 months";
                    rangeError.hidden = false;
                    submitBtn.disabled = true;
                    return;
                }

                rangeError.hidden = true;
                submitBtn.disabled = false;
            }

            function showPicker(target) {
                activeTarget = target;
                picker.hidden = false;

                startInput.classList.toggle('is-open', target === 'start');
                endInput.classList.toggle('is-open', target === 'end');

                const current = (target === 'start') ? startVal.value : endVal.value; // YYYY-MM
                if (current) viewYear = Number(current.slice(0, 4));
                mpYearEl.textContent = viewYear;

                renderMonths();
            }

            function hidePicker() {
                picker.hidden = true;
                startInput.classList.remove('is-open');
                endInput.classList.remove('is-open');
                activeTarget = null;
            }

            function renderMonths() {
                mpGrid.innerHTML = "";

                const curVal = (activeTarget === 'start') ? startVal.value : endVal.value;
                const curYear = curVal ? Number(curVal.slice(0, 4)) : null;
                const curMonth = curVal ? Number(curVal.slice(5, 7)) : null;

                MONTHS.forEach((m, idx) => {
                    const mm = String(idx + 1).padStart(2, '0');
                    const btn = document.createElement('div');
                    btn.className = 'mp-month';
                    btn.textContent = m;

                    if (curYear === viewYear && curMonth === (idx + 1)) {
                        btn.classList.add('is-selected');
                    }

                    btn.addEventListener('click', () => {
                        const value = `${viewYear}-${mm}`;
                        const text = `${m} ${viewYear}`;

                        if (activeTarget === 'start') {
                            startVal.value = value;
                            startText.textContent = text;
                            startInput.classList.add('has-value');
                            startClear.hidden = false;
                        } else {
                            endVal.value = value;
                            endText.textContent = text;
                            endInput.classList.add('has-value');
                            endClear.hidden = false;
                        }

                        validateRange(); // ✅ penting: cek range tiap pilih
                        hidePicker();
                    });

                    mpGrid.appendChild(btn);
                });
            }

            // open picker
            startInput.addEventListener('click', () => showPicker('start'));
            endInput.addEventListener('click', () => showPicker('end'));

            // nav year
            mpPrev.addEventListener('click', () => {
                viewYear -= 1;
                mpYearEl.textContent = viewYear;
                renderMonths();
            });
            mpNext.addEventListener('click', () => {
                viewYear += 1;
                mpYearEl.textContent = viewYear;
                renderMonths();
            });

            // clear start
            startClear.addEventListener('click', (e) => {
                e.stopPropagation();
                startVal.value = '';
                startText.textContent = 'Select Month';
                startInput.classList.remove('has-value');
                startClear.hidden = true;
                validateRange(); // ✅
            });

            // clear end
            endClear.addEventListener('click', (e) => {
                e.stopPropagation();
                endVal.value = '';
                endText.textContent = 'Select Month';
                endInput.classList.remove('has-value');
                endClear.hidden = true;
                validateRange(); // ✅
            });

            // reset
            btnReset.addEventListener('click', () => {
                startVal.value = '';
                endVal.value = '';
                startText.textContent = 'Select Month';
                endText.textContent = 'Select Month';
                startInput.classList.remove('has-value');
                endInput.classList.remove('has-value');
                startClear.hidden = true;
                endClear.hidden = true;
                hidePicker();
                validateRange(); // ✅
            });

            // klik luar picker
            document.addEventListener('click', (e) => {
                if (picker.hidden) return;

                const insidePicker = picker.contains(e.target);
                const insideStart = startInput.contains(e.target);
                const insideEnd = endInput.contains(e.target);

                if (!insidePicker && !insideStart && !insideEnd) hidePicker();
            });

            // saat modal ditutup → bersihin popup + error
            const modalEl = document.getElementById('filterDashboard');
            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', () => {
                    hidePicker();
                    if (rangeError) rangeError.hidden = true;
                    if (submitBtn) submitBtn.disabled = false;
                });
            }

            // init state
            validateRange();
        })();
    </script>



    <div class="modal fade" id="searchModalSCM" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:693px; width:100%;">
            <div class="modal-content" style="background-color:#101015; border: 1px solid #1D2129; border-radius:12px;">
                <form action="<?= base_url('Home') ?>" method="post" enctype="multipart/form-data">
                    <div class="p-4">
                        <h5 class="text-white mb-1">Filter Data</h5>
                        <p class="text-muted mb-2" style="font-size:14px;">Fill out this form to filter data</p>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label font-weight-bold custom-label">Project</label>
                                <select class="form-control custom-form-control" name="id_project">
                                    <option value="">Choose your option</option>
                                    <?php foreach ($project as $p): ?>
                                        <option value="<?= $p['id_project'] ?>"><?= $p['initial'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-12" id="filterByCol">
                                <label class="form-label font-weight-bold custom-label">Filter By</label>
                                <select class="form-control custom-form-control" name="filter" id="filterType">
                                    <option value="">Choose your option</option>
                                    <option value="daily">Daily</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                            <!-- RIGHT COLUMN -->
                            <div class="col-md-3 d-none" id="rightCol">
                                <label class="form-label font-weight-bold custom-label"></label>
                                <!-- INPUT -->
                                <div id="filterInput" class="d-none">
                                    <input type="date" id="dailyInput" class="form-control custom-form-control d-none">
                                    <input type="month" id="monthlyInput" class="form-control custom-form-control d-none">

                                    <select id="yearlyInput" class="form-control custom-form-control d-none">
                                        <?php
                                        $currentYear = date('Y');
                                        for ($y = $currentYear; $y >= $currentYear - 10; $y--) {
                                            echo "<option value='{$y}'>{$y}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>


                                <!-- BADGE -->
                                <div id="filterBadge" class="d-none filter-badge">
                                    <img src="<?= base_url('public/assets/icon/content/icon-calender-white.svg') ?>" width="18px" height="18px" />
                                    <span id="badgeText"></span>
                                    <button type="button" id="removeFilter">✕</button>
                                </div>

                            </div>

                            <!-- HIDDEN INPUT -->
                            <input type="hidden" name="filter_by" id="filter_type">
                            <input type="hidden" name="filter_value" id="filter_value">

                        </div>
                        <!-- Button -->
                        <div class="d-flex justify-content-end p-3 mt-2">
                            <button type="button" class="btn-cancel me-2" style="background: trasperant; border: none; color: #808592; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-submit" style="background: #2C65EB; border:none; color: #FFFFFF; padding:8px 16px; border-radius:8px; font-size: 12px; font-weight: 400;">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script>
        const filterType = document.getElementById('filterType');
        const filterByCol = document.getElementById('filterByCol');
        const rightCol = document.getElementById('rightCol');
        const filterInput = document.getElementById('filterInput');

        const dailyInput = document.getElementById('dailyInput');
        const monthlyInput = document.getElementById('monthlyInput');
        const yearlyInput = document.getElementById('yearlyInput');

        const filterBadge = document.getElementById('filterBadge');
        const badgeText = document.getElementById('badgeText');
        const removeBtn = document.getElementById('removeFilter');

        const filterTypeInput = document.getElementById('filter_type');
        const filterValueInput = document.getElementById('filter_value');

        /* ===============================
           FILTER TYPE CHANGE
        ================================ */
        filterType.addEventListener('change', function() {
            resetAll();
            if (!this.value) return;

            filterByCol.classList.replace('col-md-12', 'col-md-9');
            rightCol.classList.remove('d-none');
            filterInput.classList.remove('d-none');

            if (this.value === 'daily') {
                dailyInput.classList.remove('d-none');
            } else if (this.value === 'monthly') {
                monthlyInput.classList.remove('d-none');
            } else if (this.value === 'yearly') {
                yearlyInput.classList.remove('d-none');
            }
        });

        /* ===============================
           DAILY
        ================================ */
        dailyInput.addEventListener('change', function() {
            renderBadge('daily', this.value, this.value);
        });

        /* ===============================
           MONTHLY
        ================================ */
        monthlyInput.addEventListener('change', function() {
            const [year, month] = this.value.split('-');
            renderBadge('monthly', `${month}/${year}`, this.value);
        });

        /* ===============================
           YEARLY
        ================================ */
        yearlyInput.addEventListener('change', function() {
            renderBadge('yearly', this.value, this.value);
        });

        /* ===============================
           RENDER BADGE
        ================================ */
        function renderBadge(type, label, value) {
            filterInput.classList.add('d-none');
            filterBadge.classList.remove('d-none');

            badgeText.textContent = label;
            filterTypeInput.value = type;
            filterValueInput.value = value;
        }

        /* ===============================
           REMOVE / RESET
        ================================ */
        removeBtn.addEventListener('click', resetAll);

        function resetAll() {
            dailyInput.classList.add('d-none');
            monthlyInput.classList.add('d-none');
            yearlyInput.classList.add('d-none');

            dailyInput.value = '';
            monthlyInput.value = '';
            yearlyInput.value = '';

            filterInput.classList.add('d-none');
            filterBadge.classList.add('d-none');
            rightCol.classList.add('d-none');

            filterByCol.classList.replace('col-md-9', 'col-md-12');

            filterTypeInput.value = '';
            filterValueInput.value = '';
        }
    </script>

    <!--<div class="modal fade notif-modal" id="notifModal" tabindex="-1"-->
    <!--    aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">-->

    <!--    <div class="modal-dialog modal-sm modal-dialog-notif-top-end">-->
    <!--        <div class="modal-content">-->

    <!--            <h5 style="color:#fff;font-size:16px;font-weight:600;margin-bottom:16px;">-->
    <!--                Notifications-->
    <!--            </h5>-->

    <!--            <button type="button" class="btn-close" data-bs-dismiss="modal" style="position:absolute;top:12px;right:12px;filter:invert(1);"></button>-->
    <!--            <div id="notifListContainer" style="max-height: 300px; overflow-y: auto; padding-right: 15px;">-->

    <!--                php foreach ($alarmsProject as $n):-->

    <!--                    $ProjectModel = new \App\Models\ProjectModel();-->
    <!--                    $project = $ProjectModel->getProjectByUrl($n['kode_project']);-->
    <!--                ?>-->
    <!--                    <div style="display:flex;gap:12px;margin-bottom:16px;border-bottom:1px solid #1D2129;padding-bottom:16px;">-->
    <!--                        <div class="symbol symbol-40 mr-5">-->

    <!--                            php-->
    <!--                            $severity = strtolower($n['severity']);-->

    <!--                            $color = '#ccc';-->
    <!--                            $bg    = 'rgba(255,255,255,0.05)';-->
    <!--                            $icon  = base_url('assets/icon/default.svg');-->

    <!--                            switch ($severity) {-->
    <!--                                case 'critical':-->
    <!--                                    $bg = '#E8171F1A';-->
    <!--                                    $color    = '#DC0000';-->
    <!--                                    $icon  = base_url('public/icon/overview/alarm-critical.svg');-->
    <!--                                    break;-->

    <!--                                case 'major':-->
    <!--                                    $bg = '#C746051A';-->
    <!--                                    $color    = '#F95607';-->
    <!--                                    $icon  = base_url('public/icon/overview/alarm-major.svg');-->
    <!--                                    break;-->

    <!--                                case 'minor':-->
    <!--                                    $bg = '#FB9A6A1A';-->
    <!--                                    $color    = '#FB9A6A';-->
    <!--                                    $icon  = base_url('public/icon/overview/alarm-monor.svg');-->
    <!--                                    break;-->

    <!--                                case 'warning':-->
    <!--                                    $bg = '#FDB8131A';-->
    <!--                                    $color    = '#FDC500';-->
    <!--                                    $icon  = base_url('public/icon/overview/alarm-warning.svg');-->
    <!--                                    break;-->
    <!--                            }-->
    <!--                            ?>-->

    <!--                            <a href="&lt;?= base_url('site/overview/index/' . $n['kode_project']) ?>#nav-alarm"-->
    <!--                                style="text-decoration:none;">-->

    <!--                                <div style="display:flex; align-items:center; gap:8px; padding:6px 12px; border-radius:10px; font-size:12px; font-weight:600; background:&lt;?= $bg ?>; color:&lt;?= $color ?>; width:fit-content;">-->

    <!--                                    <img src="&lt;?= $icon ?>"-->
    <!--                                        width="16"-->
    <!--                                        height="16"-->
    <!--                                        style="object-fit:contain;">-->

    <!--                                    &lt;?= ucfirst($severity) ?>-->

    <!--                                </div>-->

    <!--                            </a>-->

    <!--                        </div>-->

    <!--                        <div>-->
    <!--                            <p style="color:#fff;font-size:14px;margin:0;">-->
    <!--                                <b>&lt;?= $project['nama_project'] ?></b><br>-->
    <!--                                <span style="color:#7B8CA9;">&lt;?= $n['code_response'] ?></span>-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->

    <!--                php endforeach; ?>-->


    <!--            </div>-->

    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="modal fade notif-modal" id="notifModal" tabindex="-1"
        aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">

        <div class="modal-dialog modal-sm modal-dialog-notif-top-end">
            <div class="modal-content">

                <h5 style="color:#fff;font-size:16px;font-weight:600;margin-bottom:16px;">
                    Notifications
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    style="position:absolute;top:12px;right:12px;filter:invert(1);"></button>

                <div id="notifListContainer"
                    style="max-height:300px; overflow-y:auto; padding-right:15px; scrollbar-width:none;">

                    <?php
                    $session = \Config\Services::session();
                    $id_user = $session->get('id_user');
                    $kode_project = $url_akses ?? 'all';
                    // var_dump($kode_project);

                    // =============================
                    // SERVICE ENDPOINT
                    // =============================
                    $notificationServiceUrl = "https://service.solar-archipelago.id/api/notification-core?user_id={$id_user}&kode_project={$kode_project}";

                    $notif = [];

                    $ch = curl_init($notificationServiceUrl);

                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT        => 10,
                    ]);

                    $response = curl_exec($ch);
                    curl_close($ch);

                    $notifResponse = json_decode($response, true);

                    if (!empty($notifResponse['status'])) {
                        $notif = $notifResponse['data'] ?? [];
                    }
                    ?>

                    <?php if (!empty($notif)): ?>

                        <?php foreach ($notif as $n): ?>

                            <?php
                            $notifLink   = !empty($n['action_link']) ? $n['action_link'] : '#';
                            $isCoreAlarm = !empty($n['kode_project']) && !empty($n['severity']);

                            $iconUrl = !empty($n['icon_url'])
                                ? $n['icon_url']
                                : 'https://solar-archipelago.id/goals/assets-back/media/users/blank.png';

                            $severity = '';
                            $sevBg    = 'rgba(255,255,255,0.05)';
                            $sevColor = '#ccc';

                            if ($isCoreAlarm) {
                                $severity = strtolower($n['severity']);

                                switch ($severity) {
                                    case 'critical':
                                        $sevBg    = '#E8171F1A';
                                        $sevColor = '#DC0000';
                                        $iconUrl  = base_url('public/icon/overview/alarm-critical.svg');
                                        break;

                                    case 'major':
                                        $sevBg    = '#C746051A';
                                        $sevColor = '#F95607';
                                        $iconUrl  = base_url('public/icon/overview/alarm-major.svg');
                                        break;

                                    case 'minor':
                                        $sevBg    = '#FB9A6A1A';
                                        $sevColor = '#FB9A6A';
                                        $iconUrl  = base_url('public/icon/overview/alarm-minor.svg');
                                        break;

                                    case 'warning':
                                        $sevBg    = '#FDB8131A';
                                        $sevColor = '#FDC500';
                                        $iconUrl  = base_url('public/icon/overview/alarm-warning.svg');
                                        break;
                                }
                            }

                            $date = new DateTime($n['created_at'], new DateTimeZone('UTC'));
                            $timeIndo = $date->format('d F Y • H:i');

                            $notifTitle   = !empty($n['subject']) ? $n['subject'] : 'Notification';
                            $notifMessage = !empty($n['message']) ? $n['message'] : '';
                            ?>

                            <a href="javascript:void(0);"
                                onclick="handleNotificationClick(
                                <?= $n['id_notification'] ?>,
                                '<?= esc($notifLink, 'js') ?>',
                                <?= !empty($n['kode_project']) ? 'true' : 'false' ?>
                            )"
                                style="text-decoration:none; color:inherit; display:block;">

                                <div style="
                                display:flex;
                                gap:14px;
                                align-items:flex-start;
                                padding:0 0 14px 0;
                                margin-bottom:14px;
                                border-bottom:1px solid #1D2129;
                            ">

                                    <?php if ($isCoreAlarm): ?>

                                        <div style="
                                        display:flex;
                                        align-items:center;
                                        gap:8px;
                                        padding:6px 12px;
                                        border-radius:10px;
                                        font-size:12px;
                                        font-weight:600;
                                        background:<?= $sevBg ?>;
                                        color:<?= $sevColor ?>;
                                        width:fit-content;
                                        flex-shrink:0;
                                        margin-top:2px;
                                    ">
                                            <img src="<?= esc($iconUrl, 'attr') ?>"
                                                width="16"
                                                height="16"
                                                style="object-fit:contain;">

                                            <?= ucfirst($severity) ?>
                                        </div>

                                    <?php else: ?>

                                        <img src="<?= esc($iconUrl, 'attr') ?>"
                                            style="
                                            width:44px;
                                            height:44px;
                                            border-radius:10px;
                                            object-fit:contain;
                                            flex-shrink:0;
                                            margin-top:2px;
                                        " />

                                    <?php endif; ?>

                                    <div style="flex:1; min-width:0;">
                                        <p style="
                                        color:#FFFFFF;
                                        font-size:14px;
                                        font-weight:600;
                                        line-height:1.35;
                                        margin:0 0 2px 0;
                                    ">
                                            <?= esc($notifTitle) ?>:
                                        </p>

                                        <p style="
                                        color:#C5C9D3;
                                        font-size:13px;
                                        font-weight:400;
                                        line-height:1.35;
                                        margin:0 0 8px 0;
                                    ">
                                            <?= esc($notifMessage) ?>
                                        </p>

                                        <span style="
                                        color:#8FA0BC;
                                        font-size:12px;
                                        font-weight:400;
                                        line-height:1;
                                    ">
                                            <?= $timeIndo ?>
                                        </span>
                                    </div>
                                </div>
                            </a>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div style="text-align:center; padding:20px 0;">
                            <p style="color:#7B8CA9; margin:0;">
                                No notifications available
                            </p>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <script>
        function markNotificationRead(id) {
            fetch("https://service.solar-archipelago.id/api/notifications/" + id + "/read", {
                method: "POST"
            }).catch(err => console.log(err));
        }

        function handleNotificationClick(id, link, isCoreAlarm) {
            if (isCoreAlarm) {
                window.location.href = link;
                return;
            }
            console.log(id);
            fetch("https://service.solar-archipelago.id/api/notifications/" + id + "/read", {
                    method: "POST"
                })
                .catch(err => console.log(err))
                .finally(() => {
                    window.location.href = link;
                });
        }
    </script>
<?php } ?>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ===================== SITE ID ===================== */
        const btnSite = document.querySelector('.btn-site');
        const dropdownSite = btnSite?.nextElementSibling ?? null;
        const textSite = btnSite?.querySelector('.text-value') ?? null;
        const clearSite = btnSite?.querySelector('.clear-site') ?? null;
        const inputSite = document.getElementById('site_id');

        if (btnSite && dropdownSite && textSite && clearSite && inputSite) {
            btnSite.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownSite.style.display =
                    dropdownSite.style.display === 'block' ? 'none' : 'block';
            });

            dropdownSite.addEventListener('click', function(e) {
                if (!e.target.classList.contains('filter-item')) return;

                inputSite.value = e.target.dataset.value;
                textSite.textContent = e.target.dataset.label;
                clearSite.classList.remove('d-none');
                dropdownSite.style.display = 'none';
            });

            clearSite.addEventListener('click', function(e) {
                e.stopPropagation();
                inputSite.value = '';
                textSite.textContent = btnSite.dataset.default;
                clearSite.classList.add('d-none');
            });

        }

        /* ===================== YEAR ===================== */
        const btnYear = document.querySelector('.btn-year');
        const dropdownYear = document.querySelector('.year-dropdown');
        const textYear = btnYear?.querySelector('.text-value') ?? null;
        const clearYear = btnYear?.querySelector('.clear-year') ?? null;
        const inputYear = document.getElementById('year_value');

        const currentYear = new Date().getFullYear();

        if (btnYear && dropdownYear && textYear && clearYear && inputYear) {

            for (let i = 0; i < 5; i++) {
                const year = currentYear - i;
                dropdownYear.innerHTML += `
            <button type="button"
                class="filter-item"
                data-value="${year}"
                data-label="${year}">
                ${year}
            </button>`;
            }

            btnYear.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownYear.style.display =
                    dropdownYear.style.display === 'block' ? 'none' : 'block';
            });

            dropdownYear.addEventListener('click', function(e) {
                if (!e.target.classList.contains('filter-item')) return;

                inputYear.value = e.target.dataset.value;
                textYear.textContent = e.target.dataset.label;
                clearYear.classList.remove('d-none');
                dropdownYear.style.display = 'none';
            });

            clearYear.addEventListener('click', function(e) {
                e.stopPropagation();
                inputYear.value = '';
                textYear.textContent = btnYear.dataset.default;
                clearYear.classList.add('d-none');
            });

        }

        /* ===================== MONTH ===================== */
        const btnMonth = document.querySelector('.btn-month');
        const dropdownMonth = document.querySelector('.month-dropdown');
        const textMonth = btnMonth?.querySelector('.text-value') ?? null;
        const clearMonth = btnMonth?.querySelector('.clear-month') ?? null;

        if (btnMonth && dropdownMonth && textMonth && clearMonth && inputMonth) {
            const inputMonth = document.getElementById('month_value');

            const months = [{
                    label: 'January',
                    value: 1
                },
                {
                    label: 'February',
                    value: 2
                },
                {
                    label: 'March',
                    value: 3
                },
                {
                    label: 'April',
                    value: 4
                },
                {
                    label: 'May',
                    value: 5
                },
                {
                    label: 'June',
                    value: 6
                },
                {
                    label: 'July',
                    value: 7
                },
                {
                    label: 'August',
                    value: 8
                },
                {
                    label: 'September',
                    value: 9
                },
                {
                    label: 'October',
                    value: 10
                },
                {
                    label: 'November',
                    value: 11
                },
                {
                    label: 'December',
                    value: 12
                }
            ];

            months.forEach(m => {
                dropdownMonth.innerHTML += `
            <button type="button"
                class="filter-item"
                data-value="${m.value}"
                data-label="${m.label}">
                ${m.label}
            </button>`;
            });

            btnMonth.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownMonth.style.display =
                    dropdownMonth.style.display === 'block' ? 'none' : 'block';
            });

            dropdownMonth.addEventListener('click', function(e) {
                if (!e.target.classList.contains('filter-item')) return;

                inputMonth.value = e.target.dataset.value;
                textMonth.textContent = e.target.dataset.label;
                clearMonth.classList.remove('d-none');
                dropdownMonth.style.display = 'none';
            });

            clearMonth.addEventListener('click', function(e) {
                e.stopPropagation();
                inputMonth.value = '';
                textMonth.textContent = btnMonth.dataset.default;
                clearMonth.classList.add('d-none');
            });

        }
    });



    /* ===================== CUSTOM ===================== */
    const btnCustom = document.querySelector('.btn-custom');
    const dropdownCustom = document.querySelector('.custom-dropdown');

    const textCustom = btnCustom?.querySelector('.text-value') ?? null;
    const clearCustom = btnCustom?.querySelector('.clear-custom') ?? null;

    const inputFilterBy = document.getElementById('filter_by');

    const wrapper = document.getElementById('custom-range-wrapper');

    const currentYear = new Date().getFullYear();
    const monthsList = [{
            label: 'January',
            value: 1
        },
        {
            label: 'February',
            value: 2
        },
        {
            label: 'March',
            value: 3
        },
        {
            label: 'April',
            value: 4
        },
        {
            label: 'May',
            value: 5
        },
        {
            label: 'June',
            value: 6
        },
        {
            label: 'July',
            value: 7
        },
        {
            label: 'August',
            value: 8
        },
        {
            label: 'September',
            value: 9
        },
        {
            label: 'October',
            value: 10
        },
        {
            label: 'November',
            value: 11
        },
        {
            label: 'December',
            value: 12
        }
    ];

    if (btnCustom && dropdownCustom && textCustom && clearCustom && inputFilterBy && wrapper) {
        btnCustom.addEventListener('click', function(e) {
            e.preventDefault();
            dropdownCustom.style.display =
                dropdownCustom.style.display === 'block' ? 'none' : 'block';
        });

        dropdownCustom.addEventListener('click', function(e) {
            if (!e.target.classList.contains('filter-item')) return;

            const type = e.target.dataset.value;
            const label = e.target.dataset.label;

            inputFilterBy.value = type;
            textCustom.textContent = label;
            clearCustom.classList.remove('d-none');
            dropdownCustom.style.display = 'none';

            wrapper.innerHTML = ''; // reset dulu

            if (type === 'yearly') {
                wrapper.innerHTML = `
            ${createYearDropdown('Start Year', 'start_year')}
            ${createYearDropdown('End Year', 'end_year')}
        `;
            }

            if (type === 'monthly') {
                wrapper.innerHTML = `
            ${createMonthDropdown('Start Month', 'start_month')}
            ${createMonthDropdown('End Month', 'end_month')}
        `;
            }
        });

        clearCustom.addEventListener('click', function(e) {
            e.stopPropagation();

            inputFilterBy.value = '';
            textCustom.textContent = btnCustom.dataset.default;
            clearCustom.classList.add('d-none');
            wrapper.innerHTML = '';

            const startYearEl = document.getElementById('start_year');
            if (startYearEl) startYearEl.value = '';
            const endYearEl = document.getElementById('end_year');
            if (endYearEl) endYearEl.value = '';
            const startMonthEl = document.getElementById('start_month');
            if (startMonthEl) startMonthEl.value = '';
            const endMonthEl = document.getElementById('end_month');
            if (endMonthEl) endMonthEl.value = '';
        });

    }

    /* ===== helper ===== */
    function createYearDropdown(title, inputId) {
        let buttons = '';
        for (let i = 0; i < 5; i++) {
            const year = currentYear - i;
            buttons += `
            <button type="button"
                class="filter-item"
                data-value="${year}"
                data-label="${year}">
                ${year}
            </button>`;
        }

        return `
    <input type="hidden" id="${inputId}" name="${inputId}">
    <div class="data-filter">
        <a href="#" class="btn-filter-chart btn-dynamic"
           data-default="${title}"
           style="background:#161616;border:1px solid #FFFFFF1A;border-radius:6px;
                  padding:8px 14px;font-size:12px;color:#fff;
                  display:flex;align-items:center;gap:6px;">

            <span class="text-value">${title}</span>
            <span class="clear-filter d-none"
                style="cursor:pointer;font-size:12px;">✕</span>
        </a>

        <div class="dropdown-filter">
            ${buttons}
        </div>
    </div>`;
    }


    function createMonthDropdown(title, inputId) {
        let buttons = '';
        monthsList.forEach(m => {
            buttons += `
            <button type="button"
                class="filter-item"
                data-value="${m.value}"
                data-label="${m.label}">
                ${m.label}
            </button>`;
        });

        return `
    <input type="hidden" id="${inputId}" name="${inputId}">
    <div class="data-filter">
        <a href="#" class="btn-filter-chart btn-dynamic"
           data-default="${title}"
           style="background:#161616;border:1px solid #FFFFFF1A;border-radius:6px;
                  padding:8px 14px;font-size:12px;color:#fff;
                  display:flex;align-items:center;gap:6px;">

            <span class="text-value">${title}</span>
            <span class="clear-filter d-none"
                style="cursor:pointer;font-size:12px;">✕</span>
        </a>

        <div class="dropdown-filter">
            ${buttons}
        </div>
    </div>`;
    }


    document.addEventListener('click', function(e) {

        if (!wrapper) return;
        const btn = e.target.closest('.btn-dynamic');

        if (btn) {
            e.preventDefault();

            const dropdown = btn.nextElementSibling;
            if (!dropdown) return;

            // tutup dropdown lain
            document.querySelectorAll('.dropdown-filter').forEach(d => {
                if (d !== dropdown) d.style.display = 'none';
            });

            dropdown.style.display =
                dropdown.style.display === 'block' ? 'none' : 'block';
        }

    });

    document.addEventListener('click', function(e) {

        if (!wrapper || !wrapper.contains(e.target)) return;

        /* ===== pilih item dropdown ===== */
        const item = e.target.closest('.dropdown-filter .filter-item');

        if (item) {
            const itemButton = item.closest('.data-filter')?.querySelector('.btn-dynamic');
            if (!itemButton) return;
            const dropdown = item.closest('.dropdown-filter');
            const wrapper = dropdown.closest('.data-filter');
            const btn = itemButton;
            const text = btn.querySelector('.text-value');
            const clear = btn.querySelector('.clear-filter');
            if (!text || !clear) return;

            const hiddenInput = wrapper.previousElementSibling;

            if (!hiddenInput) return;
            hiddenInput.value = item.dataset.value;
            text.textContent = item.dataset.label;
            clear.classList.remove('d-none');

            dropdown.style.display = 'none';
            return;
        }

        /* ===== clear (X) ===== */
        const clearBtn = e.target.closest('.clear-filter');

        if (clearBtn) {
            e.stopPropagation();

            const btn = clearBtn.closest('.btn-dynamic');
            const wrapper = btn.closest('.data-filter');
            const hiddenInput = wrapper.previousElementSibling;
            const text = btn?.querySelector('.text-value');
            if (!hiddenInput || !text) return;

            hiddenInput.value = '';
            text.textContent = btn.dataset.default;
            clearBtn.classList.add('d-none');

            return;
        }
    });
</script>
