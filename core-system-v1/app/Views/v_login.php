<!DOCTYPE html>

<html lang="en">
<!--begin::Head-->

<head>
    <meta charset="utf-8" />
    <title>Login</title>
    <meta name="description" content="Login page" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="canonical" href="https://keenthemes.com/metronic" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Page Custom Styles(used by this page)-->
    <link href="<?= base_url('') ?>/assets-back/css/pages/login/login-2.css" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles-->
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="<?= base_url('') ?>/assets-back/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('') ?>/assets-back/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('') ?>/assets-back/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="<?= base_url('') ?>/assets-back/css/themes/layout/header/base/light.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('') ?>/assets-back/css/themes/layout/header/menu/light.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('') ?>/assets-back/css/themes/layout/brand/dark.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('') ?>/assets-back/css/themes/layout/aside/dark.css" rel="stylesheet" type="text/css" />
    <!--recaptcha-->
    <script src="https://www.google.com/recaptcha/api.js?hl=en" async defer></script>
    <!--end::Layout Themes-->
    <!-- <link rel="shortcut icon" href="<?= base_url('') ?>assets-back/media/logos/favicon.ico" /> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

        * {
            font-family: "Montserrat", sans-serif;
        }

        .card-custom {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(40px);
            /* border: 2px solid white !important; */
        }

        .text-sm-off {
            font-size: 14px;
            color: #808692;
        }

        .text-sm-on {
            font-size: 14px;
            color: #282828;
        }

        .text-xl {
            font-size: 24px;
            font-weight: 700;
            color: #282828;
        }

        @media (max-width: 780px) {
            body::before {
                content: "";
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                left: 0;
                background-color: rgba(0, 0, 0, 0.8);
                z-index: -10;
            }

            .row {
                width: 100%;
                justify-content: center;
                margin: 0;
            }

            .card-custom {
                display: none;
            }

            .card-login {
                margin: 0 !important;
                background: none;
            }

            body {
                background-image: url('uploads/img/bg-login.svg');
                background-repeat: no-repeat;
                width: 100%;
                height: auto;
                display: block;
                background-size: cover;
            }

            .bg {
                display: none;
            }

            .text-sm-off {
                font-size: 14px;
                color: white;
                margin-top: 4px !important;
            }

            .text-sm-on {
                font-size: 14px;
                color: white !important;
            }

            .text-xl {
                font-size: 24px;
                font-weight: 700;
                color: white;
                line-height: 24px;
            }

            .form-check-label {
                color: white;
            }

            .form-control {
                color: white !important;
            }
        }

        .card-custom {
            background-color: rgba(40, 40, 40, 0.2);
            backdrop-filter: blur(5px);
            border: 2px solid white !important;
        }

        .login-img {
            width: 100%;
            height: auto;
        }

        .input-group-text {
            border-left: none;
            /* Remove the left border of the eye icon */
        }

        .input-group-text.highlight {
            border-color: red;
            /* Set the border color when the input is filled */
        }

        .bg {
            background: url('<?= base_url('uploads/') ?>img/bg-login.svg') no-repeat;
            background-size: 100%;
            background-position: center;
        }
    </style>

</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading bg-white" style="overflow: hidden;">
    <!--begin::Main-->
    <div class="container-fluid px-0">
        <img src="<?= base_url('public/assets-back/sesna-logo-768x165.png') ?>" class="" alt="Logo Sesna" width="162px" height="34px" />
        <div class="row align-items-center" style="height: 100vh;">
            <div class="col-10 col-md-6 px-0">
                <div class="card border-0 card-login" style="margin: 0 60px;">
                    <form action="<?= base_url('backoffice/login') ?>" method="POST">
                        <img src="<?= base_url('public/uploads/img/sesna-sm.svg') ?>" alt="" style="margin-bottom: 14px;">
                        <div class="title" style="margin-bottom: 24px;">
                            <span class="text-xl">Welcome to Goals Apps</span>
                            <p class="mb-0 text-sm-off" style="margin-top: -4px;">Please login to your account</p>
                        </div>
                        <?= session()->getFlashdata('message'); ?>
                        <div class="form-group mb-2">
                            <label class="text-sm-on">Username</label>
                            <input class="form-control form-control-solid" required placeholder="Enter Your Username" id="username" type="text" name="username" autocomplete="off" style="background: none; border: 1px solid #DEE6ED; border-radius: 4px;" />
                        </div>
                        <div class="form-group mb-8">
                            <label class="text-sm-on">Password</label>
                            <input type="password" id="id_password" required class="form-control form-control-solid" name="password" placeholder="Enter Your password" autocomplete="off" style="background: none; border: 1px solid #DEE6ED; border-radius: 4px;">
                        </div>
                        <div class="form-outline" style="margin-bottom: 24px;">
                            <div class="row">
                                <div class="col">
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" value="lsRememberMe" id="rememberMe" />
                                        <span class="form-check-label">Remember me</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" onclick="lsRememberMe()" class="btn font-weight-bolder font-size-h6 px-8 py-4 my-3" style="background-color: #2C66EB;color:#FFFFFF; width:100%">Login</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-6 px-0 bg">
                <div class="row justify-content-center align-items-end" style="height: 100vh;">
                    <div class="col-10">
                        <div class="card card-custom" style="padding: 18px 28px; margin-bottom: 18px;">
                            <p class="mb-0" style="font-size: 16px; font-weight: bold; letter-spacing: 2%; color: #fff;">Goals App</p>
                            <span style="font-size: 12px; letter-spacing: 2%; color: #fff;">Monitor and Manage Your Construction Projects with Ease, from Planning to Completion, All in One Platform</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Main-->

    <!--begin::Global Theme Bundle(used by all pages)-->
    <script src="<?= base_url('') ?>/assets-back/plugins/global/plugins.bundle.js"></script>
    <script src="<?= base_url('') ?>/assets-back/plugins/custom/prismjs/prismjs.bundle.js"></script>
    <script src="<?= base_url('') ?>/assets-back/js/scripts.bundle.js"></script>
    <!--end::Global Theme Bundle-->
    <!--begin::Page Scripts(used by this page)-->
    <script src="<?= base_url('') ?>/assets-back/js/pages/custom/login/login-general.js"></script>
    <!--end::Page Scripts-->

    <script>
        const password = document.querySelector('#id_password');
        const rmCheck = document.getElementById("rememberMe"),
            username = document.getElementById("username");

        if (localStorage.checkbox && localStorage.checkbox !== "") {
            rmCheck.setAttribute("checked", "checked");
            username.value = localStorage.username;
            password.value = localStorage.password;
        } else {
            rmCheck.removeAttribute("checked");
            username.value = "";
            password.value = "";
        }

        function lsRememberMe() {
            if (rmCheck.checked && username.value !== "" && password.value !== "") {
                localStorage.username = username.value;
                localStorage.password = password.value;
                localStorage.checkbox = rmCheck.value;
            } else {
                localStorage.username = "";
                localStorage.password = "";
                localStorage.checkbox = "";
            }
        }
    </script>



</body>
<!--end::Body-->

</html>