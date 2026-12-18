<style>
    .avatar {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 50%;
        background: #7C35FA;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 500;
        color: #fff;
        overflow: hidden;
    }
    
    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
<aside id="sidebar" class="expand">
    <?php
    $session = session();
    $id_user = $session->get('id_user');
    helper('core_access');
    $allowedPlants = coreUserPlants($id_user);
    $id_unit = $session->get('id_unit');
    
    $userModel = new \App\Models\UserModel();
    $user = $userModel->getUserById($id_user);
    
    $initialName = !empty($user['nama_user'])
        ? strtoupper(substr(trim($user['nama_user']), 0, 2))
        : 'US';
    
    // URL foto profil dari API RISE
   $profileImageUrl = 'https://service.solar-archipelago.id/api/rise/internal-resources/'
    . rawurlencode((string) $id_user)
    . '/photo/thumbnail';
    ?>
    <div class="d-flex flex-profile" style="cursor:pointer" onclick="window.location.href='<?= base_url('UserProfile/index/edit_profile')?>'">
        <div class="avatar">
            <img
                src="<?= esc($profileImageUrl, 'attr') ?>"
                alt="Profile Image"
                width="40"
                height="40"
                decoding="async"
                onerror="
                    this.onerror = null;
                    this.style.display = 'none';
                    this.nextElementSibling.style.display = 'flex';
                "
            >
        
            <span class="avatar-initial" style="display: none;">
                <?= esc($initialName) ?>
            </span>
        </div>
        
        <div class="sidebar-logo">
            <p><?= $user['nama_unit'] ?></p>
            <a href="#"><?= $user['nama_user'] ?></a>
        </div>
    </div>
    <hr class="sidebar-hr">
    <ul class="sidebar-nav">
        <?php
        $uri = service('uri');
        $segment1 = strtolower($uri->getSegment(1));
        $active = 'home';
        if ($segment1 == "") {
            $active = $active;
        } else {
            $active = $segment1;
        }
        ?>

        <?php if ($allowedPlants === null): ?>
        <li class="sidebar-item">
            <a href="<?= base_url('home') ?>" class="sidebar-link <?= ($side_title === 'Dashboard') ? 'active' : '' ?>">
                <img src="<?= base_url('public/assets/icon/sidebar/icon-dashboard.svg') ?>"
                    class="<?= ($side_title === 'Dashboard') ? 'd-none' : 'd-inline-block' ?>" />
                <img src="<?= base_url('public/assets/icon/sidebar/icon-dashboard-active.svg') ?>"
                    class="<?= ($side_title === 'Dashboard') ? 'd-inline-block' : 'd-none' ?>" />
                <span>Dashboard</span>
            </a>
        </li>
        <?php endif; ?>
        <li class="sidebar-item text-center" style="pointer-events: none; cursor: default;">
            <div class="sidebar-link sidebar-section-ref">
                <span class="om-short" style="font-size: 12px; color: #858585; font-weight: 500;">Site ID</span>
                <span class="om-long" style="font-size: 12px; color: #858585; font-weight: 500;">Site ID</span>

            </div>
        </li>
        <?php

        use Config\Database;

        $this->dbsmart = Database::connect('database_smart');

        $projectQuery = $this->dbsmart->table('tb_project')
            ->where('is_sesna', 1);

        if ($allowedPlants !== null) {
            $projectQuery->whereIn('url_akses', $allowedPlants);
        }

        $project_sidebar = $projectQuery
            ->orderBy('cod','ASC')
            ->orderBy('id_project', 'ASC')
            ->get()
            ->getResultArray();
        ?>
        <?php foreach ($project_sidebar as $ps) : ?>
            <?php
            $isVolexMenu = $ps['url_akses'] === '3huKI9';
            $isVolexPage = $side_title === '3huKI9';
            if ($isVolexMenu) {
                helper('volex');
                $sidebarCluster = $isVolexPage ? volexCluster($side_title) : 'all';
            }
            $menuActive = $side_title === $ps['url_akses'];
            ?>
            <li class="sidebar-item has-submenu">
                <a href="javascript:void(0)" class="sidebar-link d-flex justify-content-between align-items-center <?= $menuActive ? 'active' : '' ?>">
                    <div class="menu-left">
                        <img src="<?= base_url('public/assets/icon/sidebar/icon-site.svg') ?>"
                            class="<?= $menuActive ? 'd-none' : 'd-inline-block' ?>" />
                        <img src="<?= base_url('public/assets/icon/sidebar/icon-site.svg') ?>"
                            class="<?= $menuActive ? 'd-inline-block' : 'd-none' ?>" />
                        <span><?= $ps['initial'] ?></span>
                    </div>
                    <img class="submenu-toggle" src="https://dev.solar-archipelago.id/ieps/public/assets/icon/navbar/icon-breadcrumbs.svg"
                        alt="" style="transition: 0.3s;transform: rotate(90deg);">
                </a>
                <ul class="submenu">
                    <li><a href="<?= $isVolexMenu ? volexPageUrl('site/overview/index', $sidebarCluster) : base_url('site/overview/index/' . $ps['url_akses']) ?>">Overview</a></li>
                    <li><a href="<?= $isVolexMenu ? volexPageUrl('site/analysis/assettracking', $sidebarCluster) : base_url('site/analysis/assettracking/' . $ps['url_akses']) ?>">Analysis</a></li>
                    <li><a href="<?= $isVolexMenu ? volexPageUrl('site/generalinformation/index', $sidebarCluster) : base_url('site/generalinformation/index/' . encrypt_url($ps['url_akses'])) ?>">General Information</a></li>
                    <li><a href="<?= $isVolexMenu ? volexPageUrl('site/weather/index', $sidebarCluster) : base_url('site/weather/index/' . $ps['url_akses']) ?>">Weather Information</a></li>
                    <li><a href="<?= $isVolexMenu ? volexPageUrl('site/report/index', $sidebarCluster) : base_url('site/report/index/' . $ps['url_akses']) ?>">Report</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
        <li class="sidebar-item text-center" style="pointer-events: none; cursor: default;">
            <div class="sidebar-link sidebar-section-ref">
                <span class="om-short" style="font-size: 12px; color: #858585; font-weight: 500;">Def</span>
                <span class="om-long" style="font-size: 12px; color: #858585; font-weight: 500;text-align:left">Definitions</span>

            </div>
        </li>
        <li class="sidebar-item">
            <a href="<?= base_url('reference/glossary') ?>" class="sidebar-link <?= ($side_title  === 'glossary') ? 'active' : '' ?>">
                <img src="<?= base_url('public/assets/icon/sidebar/icon-glossary.svg') ?>"
                    class="<?= ($side_title  === 'glossary') ? 'd-none' : 'd-inline-block' ?>" />
                <img src="<?= base_url('public/assets/icon/sidebar/icon-glossary-active.svg') ?>"
                    class="<?= ($side_title  === 'glossary') ? 'd-inline-block' : 'd-none' ?>" />
                <span>Reference</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="https://ieps.solar-archipelago.id/Dashboard" class="sidebar-link">
            <img src="<?= base_url('public/assets/icon/sidebar/icon-universe.svg') ?>" class="lni lni-exit" />
            <span>Back To Universe</span>
        </a>
    </div>
</aside>
